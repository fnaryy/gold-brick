<?php

namespace App\Filament\Reception\Widgets;

use App\Models\Sale;
use Filament\Widgets\Widget;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Reactive;

/**
 * Разбивка выручки выбранного месяца по услугам и по способу оплаты
 * (нал/карта) — своя Blade-разметка, т.к. это не график и не CRUD-таблица.
 */
class ServiceBreakdown extends Widget
{
    #[Reactive]
    public ?string $month = null;

    protected static string $view = 'filament.reception.widgets.service-breakdown';

    protected int|string|array $columnSpan = 'full';

    private function month(): Carbon
    {
        return Carbon::createFromFormat('Y-m', $this->month ?? now()->format('Y-m'))->startOfMonth();
    }

    public function getServiceRows(): array
    {
        return Sale::forMonth($this->month())
            ->selectRaw('service_name, COUNT(*) as sales_count, SUM(visitors_count) as visitors, SUM(amount) as revenue')
            ->groupBy('service_name')
            ->orderByDesc('revenue')
            ->get()
            ->all();
    }

    public function getPaymentRows(): array
    {
        $rows = Sale::forMonth($this->month())
            ->selectRaw('payment_method, COUNT(*) as sales_count, SUM(amount) as revenue')
            ->groupBy('payment_method')
            ->get()
            ->keyBy('payment_method');

        return [
            'cash' => $rows->get('cash'),
            'card' => $rows->get('card'),
        ];
    }
}
