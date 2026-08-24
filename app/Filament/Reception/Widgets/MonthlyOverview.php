<?php

namespace App\Filament\Reception\Widgets;

use App\Models\Sale;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Reactive;

/**
 * Карточки «Выручка / Посетители / Продажи / Средний чек» за месяц,
 * выбранный на странице Statistics, с дельтой к предыдущему месяцу.
 */
class MonthlyOverview extends BaseWidget
{
    #[Reactive]
    public ?string $month = null;

    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
    {
        $month = Carbon::createFromFormat('Y-m', $this->month ?? now()->format('Y-m'))->startOfMonth();
        $previousMonth = $month->copy()->subMonth();

        $current = Sale::forMonth($month);
        $previous = Sale::forMonth($previousMonth);

        $revenue = (int) (clone $current)->sum('amount');
        $previousRevenue = (int) (clone $previous)->sum('amount');

        $visitors = (int) (clone $current)->sum('visitors_count');
        $previousVisitors = (int) (clone $previous)->sum('visitors_count');

        $count = (clone $current)->count();
        $previousCount = (clone $previous)->count();

        $avgCheck = $count > 0 ? intdiv($revenue, $count) : 0;
        $previousAvgCheck = $previousCount > 0 ? intdiv($previousRevenue, $previousCount) : 0;

        return [
            Stat::make('Выручка за месяц', number_format($revenue, 0, ',', ' ').' ₽')
                ->description($this->deltaLabel($revenue, $previousRevenue))
                ->descriptionIcon($this->deltaIcon($revenue, $previousRevenue))
                ->color($this->deltaColor($revenue, $previousRevenue)),

            Stat::make('Посетителей', $visitors)
                ->description($this->deltaLabel($visitors, $previousVisitors))
                ->descriptionIcon($this->deltaIcon($visitors, $previousVisitors))
                ->color($this->deltaColor($visitors, $previousVisitors)),

            Stat::make('Продаж (чеков)', $count)
                ->description($this->deltaLabel($count, $previousCount))
                ->descriptionIcon($this->deltaIcon($count, $previousCount))
                ->color($this->deltaColor($count, $previousCount)),

            Stat::make('Средний чек', number_format($avgCheck, 0, ',', ' ').' ₽')
                ->description($this->deltaLabel($avgCheck, $previousAvgCheck))
                ->descriptionIcon($this->deltaIcon($avgCheck, $previousAvgCheck))
                ->color($this->deltaColor($avgCheck, $previousAvgCheck)),
        ];
    }

    private function deltaLabel(int $current, int $previous): string
    {
        if ($previous === 0) {
            return $current > 0 ? 'Нет данных за прошлый месяц' : 'Пока нет продаж';
        }

        $percent = (int) round((($current - $previous) / $previous) * 100);

        if ($percent === 0) {
            return 'На уровне прошлого месяца';
        }

        return ($percent > 0 ? '+' : '').$percent.'% к прошлому месяцу';
    }

    private function deltaIcon(int $current, int $previous): string
    {
        return $current >= $previous ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down';
    }

    private function deltaColor(int $current, int $previous): string
    {
        if ($previous === 0 || $current === $previous) {
            return 'gray';
        }

        return $current > $previous ? 'success' : 'danger';
    }
}
