<?php

namespace App\Filament\Reception\Pages;

use App\Filament\Reception\Widgets\MonthlyOverview;
use App\Filament\Reception\Widgets\RevenueByDayChart;
use App\Filament\Reception\Widgets\ServiceBreakdown;
use Filament\Pages\Page;

/**
 * Статистика ресепшена за выбранный месяц: выручка, посетители, разбивка
 * по услугам и способу оплаты. Выбор месяца — публичное свойство $month,
 * прокидывается в виджеты через #[Reactive] (см. виджеты в Widgets/).
 */
class Statistics extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationLabel = 'Статистика';
    protected static ?string $title = 'Статистика';
    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.reception.pages.statistics';

    public string $month;

    public function mount(): void
    {
        $this->month = now()->format('Y-m');
    }

    /**
     * Последние 12 месяцев, подписи в родительном... в именительном падеже
     * («Август 2026») — этого достаточно для выбора в списке.
     *
     * @return array<string, string>
     */
    public function monthOptions(): array
    {
        $options = [];

        for ($i = 0; $i < 12; $i++) {
            $date = now()->startOfMonth()->subMonths($i);
            $label = $date->locale('ru')->translatedFormat('F Y');
            $label = mb_strtoupper(mb_substr($label, 0, 1)).mb_substr($label, 1);
            $options[$date->format('Y-m')] = $label;
        }

        return $options;
    }

    /**
     * @return array<class-string>
     */
    public function getWidgets(): array
    {
        return [
            MonthlyOverview::class,
            RevenueByDayChart::class,
            ServiceBreakdown::class,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function getWidgetsData(): array
    {
        return ['month' => $this->month];
    }
}
