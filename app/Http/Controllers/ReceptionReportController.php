<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Печатная версия статистики ресепшена за выбранный месяц. Открывается
 * кнопкой «Распечатать статистику» на странице
 * App\Filament\Reception\Pages\Statistics в новой вкладке и сразу вызывает
 * диалог печати. Цифры те же, что в виджетах панели, но без дельт
 * «% к прошлому месяцу» — на бумаге проценты не нужны.
 */
class ReceptionReportController extends Controller
{
    public function statistics(Request $request): View
    {
        // Только для залогиненного персонала (та же сессия, что и в панели).
        abort_unless(Auth::check(), 403);

        $raw = (string) $request->query('month', now()->format('Y-m'));

        $month = preg_match('/^\d{4}-\d{2}$/', $raw) === 1
            ? Carbon::createFromFormat('Y-m', $raw)->startOfMonth()
            : now()->startOfMonth();

        $sales = Sale::forMonth($month);

        $revenue  = (int) (clone $sales)->sum('amount');
        $visitors = (int) (clone $sales)->sum('visitors_count');
        $count    = (clone $sales)->count();
        $avgCheck = $count > 0 ? intdiv($revenue, $count) : 0;

        $serviceRows = Sale::forMonth($month)
            ->selectRaw('service_name, COUNT(*) as sales_count, SUM(visitors_count) as visitors, SUM(amount) as revenue')
            ->groupBy('service_name')
            ->orderByDesc('revenue')
            ->get();

        $paymentRaw = Sale::forMonth($month)
            ->selectRaw('payment_method, COUNT(*) as sales_count, SUM(amount) as revenue')
            ->groupBy('payment_method')
            ->get()
            ->keyBy('payment_method');

        $payments = [];
        foreach (Sale::PAYMENT_METHODS as $key => $label) {
            $row = $paymentRaw->get($key);
            $payments[] = [
                'label'       => $label,
                'sales_count' => (int) ($row->sales_count ?? 0),
                'revenue'     => (int) ($row->revenue ?? 0),
            ];
        }

        $revenueByDay = Sale::forMonth($month)
            ->selectRaw('DATE(created_at) as day, SUM(amount) as revenue')
            ->groupBy('day')
            ->pluck('revenue', 'day');

        $days = [];
        for ($d = 1; $d <= $month->daysInMonth; $d++) {
            $date = $month->copy()->day($d);
            $days[] = [
                'date'    => $date->format('d.m'),
                'weekday' => $date->locale('ru')->isoFormat('dd'),
                'revenue' => (int) ($revenueByDay[$date->format('Y-m-d')] ?? 0),
            ];
        }

        $monthLabel = $month->locale('ru')->translatedFormat('F Y');
        $monthLabel = mb_strtoupper(mb_substr($monthLabel, 0, 1)).mb_substr($monthLabel, 1);

        return view('reception.reports.statistics', compact(
            'monthLabel',
            'revenue',
            'visitors',
            'count',
            'avgCheck',
            'serviceRows',
            'payments',
            'days',
        ));
    }
}
