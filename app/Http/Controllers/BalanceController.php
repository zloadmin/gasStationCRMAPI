<?php

namespace App\Http\Controllers;

use App\Enums\PaymentType;
use App\Http\Requests\BalanceRequest;
use App\Models\Service;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BalanceController extends Controller
{
    public function index(BalanceRequest $request)
    {

        $filters = $request->validated();

        $dateFrom = !empty($filters['date_from'])
            ? Carbon::parse($filters['date_from'])->startOfDay()
            : null;

        $dateTo = !empty($filters['date_to'])
            ? Carbon::parse($filters['date_to'])->endOfDay()
            : null;

        if ($dateFrom && $dateTo && $dateFrom->gt($dateTo)) {
            throw ValidationException::withMessages([
                'date_from' => 'Дата начала не может быть больше даты окончания.',
            ]);
        }


        $serviceId = $filters['service_id'] ?? null;
        $paymentType = $filters['payment_type'] ?? null;

        $paymentTypes = PaymentType::values();

        /*
        * 1. Список марок топлива
        */
        $services = Service::query()
            ->when($serviceId, fn($query) => $query->where('id', $serviceId))
            ->orderBy('id')
            ->get([
                'id',
                'name'
            ]);


        $openingArrivals = DB::table('fuel_arrivals')
            ->select(
                'service_id',
                'payment_type',
                DB::raw('SUM(volume_liters) as total')
            )
            ->when($dateFrom, fn($query) => $query->where('date', '<', $dateFrom))
            ->when($serviceId, fn($query) => $query->where('service_id', $serviceId))
            ->when($paymentType, fn($query) => $query->where('payment_type', $paymentType))
            ->groupBy('service_id', 'payment_type')
            ->get()
            ->keyBy(fn($item) => "{$item->service_id}_{$item->payment_type}");

        $openingSales = DB::table('transactions')
            ->select(
                'service_id',
                'payment_type',
                DB::raw('SUM(amount_dispensed) as total')
            )
            ->whereNotNull('service_id')
            ->when($dateFrom, fn($query) => $query->where('remote_created_at', '<', $dateFrom))
            ->when($serviceId, fn($query) => $query->where('service_id', $serviceId))
            ->when($paymentType, fn($query) => $query->where('payment_type', $paymentType))
            ->groupBy('service_id', 'payment_type')
            ->get()
            ->keyBy(fn($item) => "{$item->service_id}_{$item->payment_type}");


        /*
        * 3. Приход топлива за выбранный период
        */
        $incoming = DB::table('fuel_arrivals')
            ->select(
                'service_id',
                'payment_type',
                DB::raw('SUM(volume_liters) as total')
            )
            ->when($dateFrom, fn($query) => $query->where('date', '>=', $dateFrom))
            ->when($dateTo, fn($query) => $query->where('date', '<=', $dateTo))
            ->when($serviceId, fn($query) => $query->where('service_id', $serviceId))
            ->when($paymentType, fn($query) => $query->where('payment_type', $paymentType))
            ->groupBy('service_id', 'payment_type')
            ->get()
            ->keyBy(fn($item) => "{$item->service_id}_{$item->payment_type}");


        /*
        * 4. Продажи топлива за выбранный период
        */
        $sold = DB::table('transactions')
            ->select(
                'service_id',
                'payment_type',
                DB::raw('SUM(amount_dispensed) as total')
            )
            ->whereNotNull('service_id')
            ->when($dateFrom, fn($query) => $query->where('remote_created_at', '>=', $dateFrom))
            ->when($dateTo, fn($query) => $query->where('remote_created_at', '<=', $dateTo))
            ->when($serviceId, fn($query) => $query->where('service_id', $serviceId))
            ->when($paymentType, fn($query) => $query->where('payment_type', $paymentType))
            ->groupBy('service_id', 'payment_type')
            ->get()
            ->keyBy(fn($item) => "{$item->service_id}_{$item->payment_type}");

        /*
        * 5. Формирование остатков
        */
        $fuelBalances = [];

        foreach ($services as $service) {
            foreach ($paymentTypes as $type) {
                if ($paymentType && $paymentType !== $type) {
                    continue;
                }

                $key = "{$service->id}_{$type}";

                $opening = (float)($openingArrivals[$key]->total ?? 0)
                    - (float)($openingSales[$key]->total ?? 0);

                $arrival = (float)($incoming[$key]->total ?? 0);
                $sales = (float)($sold[$key]->total ?? 0);

                $fuelBalances[] = [
                    'service_id'      => (int)$service->id,
                    'service_name'    => $service->name,
                    'payment_type'    => $type,
                    'opening_balance' => round($opening, 3),
                    'incoming'        => round($arrival, 3),
                    'sold'            => round($sales, 3),
                    'closing_balance' => round($opening + $arrival - $sales, 3),
                ];
            }
        }

        /*
         * 6. Денежные продажи
         *
         * price - price_returned = фактическая сумма продаж.
         * payment_type берётся из transactions.
         */
        $sales = DB::table('transactions')
            ->select(
                'payment_type',
                DB::raw('SUM(profit_revenue) as total')
            )
            ->when($dateFrom, fn($query) => $query->where('remote_created_at', '>=', $dateFrom))
            ->when($dateTo, fn($query) => $query->where('remote_created_at', '<=', $dateTo))
            ->when($paymentType, fn($query) => $query->where('payment_type', $paymentType))
            ->groupBy('payment_type')
            ->get()
            ->keyBy('payment_type');

        /*
        * 7. Фискализации
        */
        $fiscalizations = DB::table('fiscalizations')
            ->select(
                'type',
                DB::raw('SUM(amount) as total')
            )
            ->when($dateFrom, fn($query) => $query->where('date', '>=', $dateFrom))
            ->when($dateTo, fn($query) => $query->where('date', '<=', $dateTo))
            ->when($paymentType, fn($query) => $query->where('type', $paymentType))
            ->groupBy('type')
            ->get()
            ->keyBy('type');

        /*
         * 8. Сводка продаж и фискализаций
         */
        $fiscalizationSummary = [];

        foreach ($paymentTypes as $type) {
            if ($paymentType && $paymentType !== $type) {
                continue;
            }

            $totalSales = (float)($sales[$type]->total ?? 0);
            $totalFiscalizations = (float)($fiscalizations[$type]->total ?? 0);

            $fiscalizationSummary[] = [
                'payment_type'   => $type,
                'sales'          => round($totalSales, 2),
                'fiscalizations' => round($totalFiscalizations, 2),
                'difference'     => round($totalSales - $totalFiscalizations, 2),
            ];
        }

        /*
        * 9. Ежедневные продажи
        */
        $dailySales = DB::table('transactions')
            ->select(
                DB::raw('DATE(remote_created_at) as date'),
                'payment_type',
                DB::raw('SUM(profit_revenue) as total')
            )
            ->when($dateFrom, fn($query) => $query->where('remote_created_at', '>=', $dateFrom))
            ->when($dateTo, fn($query) => $query->where('remote_created_at', '<=', $dateTo))
            ->when($paymentType, fn($query) => $query->where('payment_type', $paymentType))
            ->groupBy(DB::raw('DATE(remote_created_at)'), 'payment_type')
            ->get();

        /*
        * 10. Ежедневные фискализации
        */
        $dailyFiscalizations = DB::table('fiscalizations')
            ->select(
                DB::raw('DATE(date) as date'),
                'type',
                DB::raw('SUM(amount) as total')
            )
            ->when($dateFrom, fn($query) => $query->where('date', '>=', $dateFrom))
            ->when($dateTo, fn($query) => $query->where('date', '<=', $dateTo))
            ->when($paymentType, fn($query) => $query->where('type', $paymentType))
            ->groupBy(DB::raw('DATE(date)'), 'type')
            ->get();

        /*
       * 11. Объединение ежедневной статистики
       */
        $daily = [];

        foreach ($dailySales as $item) {
            $date = (string)$item->date;

            $daily[$date] ??= [
                'date'                    => $date,
                'cash_sales'              => 0,
                'cash_fiscalizations'     => 0,
                'cashless_sales'          => 0,
                'cashless_fiscalizations' => 0,
            ];

            $field = $item->payment_type === 'cash'
                ? 'cash_sales'
                : 'cashless_sales';

            $daily[$date][$field] = round((float)$item->total, 2);
        }

        foreach ($dailyFiscalizations as $item) {
            $date = (string)$item->date;

            $daily[$date] ??= [
                'date'                    => $date,
                'cash_sales'              => 0,
                'cash_fiscalizations'     => 0,
                'cashless_sales'          => 0,
                'cashless_fiscalizations' => 0,
            ];

            $field = $item->type === 'cash'
                ? 'cash_fiscalizations'
                : 'cashless_fiscalizations';

            $daily[$date][$field] = round((float)$item->total, 2);
        }


        /*
         * 12. Заполнение пропущенных дней нулями
         */
        if ($dateFrom && $dateTo) {
            foreach (CarbonPeriod::create(
                $dateFrom->copy()->startOfDay(),
                $dateTo->copy()->startOfDay()
            ) as $date) {
                $key = $date->format('Y-m-d');

                $daily[$key] ??= [
                    'date' => $key,
                    'cash_sales' => 0,
                    'cash_fiscalizations' => 0,
                    'cashless_sales' => 0,
                    'cashless_fiscalizations' => 0,
                ];
            }
        }

        krsort($daily);
        return response()->json([
            'data' => [
                'fuel_balances' => $fuelBalances,
                'fiscalizations' => $fiscalizationSummary,
                'daily' => array_values($daily),
            ],
        ]);

    }
}
