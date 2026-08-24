<?php

namespace App\Filament\Reception\Widgets;

use App\Models\Sale;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Reactive;

/**
 * Столбчатый график выручки по дням выбранного месяца.
 */
class RevenueByDayChart extends ChartWidget
{
    #[Reactive]
    public ?string $month = null;

    protected static ?string $heading = 'Выручка по дням';

    protected int|string|array $columnSpan = 'full';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $month = Carbon::createFromFormat('Y-m', $this->month ?? now()->format('Y-m'))->startOfMonth();

        $revenueByDay = Sale::forMonth($month)
            ->selectRaw('DATE(created_at) as day, SUM(amount) as revenue')
            ->groupBy('day')
            ->pluck('revenue', 'day');

        $labels = [];
        $data = [];

        for ($day = 1; $day <= $month->daysInMonth; $day++) {
            $date = $month->copy()->day($day);
            $labels[] = $date->format('d');
            $data[] = (int) ($revenueByDay[$date->format('Y-m-d')] ?? 0);
        }

        return [
            'datasets' => [
                [
                    'label'           => 'Выручка, ₽',
                    'data'            => $data,
                    'backgroundColor' => '#ee6c4d',
                    'borderRadius'    => 4,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => ['beginAtZero' => true],
            ],
            'plugins' => [
                'legend' => ['display' => false],
            ],
        ];
    }
}
