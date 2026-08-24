<?php

namespace App\Filament\Reception\Pages;

use App\Models\Event;
use App\Models\Sale;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

/**
 * Касса ресепшена — единственное, что должен уметь сотрудник: выбрать
 * услугу, взять деньги у посетителя и пробить оплату. Первый пункт
 * навигации (navigationSort 0) — панель без Dashboard редиректит /reception
 * сюда автоматически (Panel::getUrl() берёт первый элемент навигации).
 */
class Cashier extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-calculator';
    protected static ?string $navigationLabel = 'Касса';
    protected static ?string $title = 'Касса';
    protected static ?int $navigationSort = 0;

    protected static string $view = 'filament.reception.pages.cashier';

    /** @var array<string, mixed> */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'visitors_count' => 1,
            'payment_method' => Sale::PAYMENT_CASH,
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('event_id')
                    ->label('Услуга')
                    ->options(fn () => Event::active()->visibleOnReception()->orderBy('order')->pluck('title', 'id'))
                    ->searchable()
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (Forms\Set $set, Forms\Get $get, $state) {
                        $event = Event::find($state);
                        $set('amount', $event ? $event->price * max(1, (int) $get('visitors_count')) : null);
                    }),

                Forms\Components\TextInput::make('visitors_count')
                    ->label('Количество посетителей')
                    ->numeric()
                    ->default(1)
                    ->minValue(1)
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (Forms\Set $set, Forms\Get $get, $state) {
                        $event = Event::find($get('event_id'));
                        if ($event) {
                            $set('amount', $event->price * max(1, (int) $state));
                        }
                    }),

                Forms\Components\TextInput::make('amount')
                    ->label('Сумма к оплате')
                    ->numeric()
                    ->prefix('₽')
                    ->minValue(0)
                    ->required()
                    ->helperText('Подставляется автоматически по цене услуги, можно скорректировать вручную (скидка, акция).'),

                Forms\Components\Radio::make('payment_method')
                    ->label('Способ оплаты')
                    ->options(Sale::PAYMENT_METHODS)
                    ->default(Sale::PAYMENT_CASH)
                    ->inline()
                    ->required(),
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        $data = $this->form->getState();

        $event = Event::find($data['event_id']);
        $cashier = Auth::user();

        $sale = Sale::create([
            'event_id'       => $event?->id,
            'service_name'   => $event->title ?? 'Услуга',
            'unit_price'     => $event->price ?? 0,
            'visitors_count' => $data['visitors_count'],
            'amount'         => $data['amount'],
            'payment_method' => $data['payment_method'],
            'cashier_id'     => $cashier?->id,
            'cashier_name'   => $cashier?->name,
        ]);

        Notification::make()
            ->title('Оплата пробита')
            ->body("«{$sale->service_name}» · {$sale->visitors_count} чел. · {$sale->amountFormatted}")
            ->success()
            ->send();

        $this->form->fill([
            'visitors_count' => 1,
            'payment_method' => Sale::PAYMENT_CASH,
        ]);
    }

    /**
     * Последние продажи сегодняшнего дня — для контроля кассира, что уже
     * пробито, без ухода на отдельную страницу истории.
     */
    public function todaySales(): Collection
    {
        return Sale::whereDate('created_at', today())
            ->latest()
            ->limit(15)
            ->get();
    }

    public function todaySummary(): array
    {
        $today = Sale::whereDate('created_at', today());

        return [
            'count'    => (clone $today)->count(),
            'visitors' => (int) (clone $today)->sum('visitors_count'),
            'revenue'  => (int) (clone $today)->sum('amount'),
        ];
    }
}
