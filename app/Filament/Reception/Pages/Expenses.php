<?php

namespace App\Filament\Reception\Pages;

use App\Models\Expense;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

/**
 * Расходы — свой учёт трат, отдельный от кассы (Sale) и бронирований:
 * супер-админ вручную вписывает сумму и описание. Видна и доступна
 * только роли admin (владелец/супер-админ) — кассир (role=reception)
 * эту страницу не видит и не может открыть по прямой ссылке, см.
 * canAccess()/shouldRegisterNavigation() ниже.
 */
class Expenses extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-trending-down';
    protected static ?string $navigationLabel = 'Расходы';
    protected static ?string $title = 'Расходы';
    protected static ?int $navigationSort = 2;

    protected static string $view = 'filament.reception.pages.expenses';

    /** @var array<string, mixed> */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        return Auth::user()?->isAdmin() ?? false;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return static::canAccess();
    }

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('amount')
                    ->label('Сумма')
                    ->numeric()
                    ->prefix('₽')
                    ->minValue(0)
                    ->required(),

                Forms\Components\Textarea::make('description')
                    ->label('Описание')
                    ->placeholder('На что потрачено')
                    ->required()
                    ->rows(2),
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        $data = $this->form->getState();
        $author = Auth::user();

        $expense = Expense::create([
            'amount'          => $data['amount'],
            'description'     => $data['description'],
            'created_by'      => $author?->id,
            'created_by_name' => $author?->name,
        ]);

        Notification::make()
            ->title('Расход записан')
            ->body("{$expense->amountFormatted} · {$expense->description}")
            ->success()
            ->send();

        $this->form->fill();
    }

    public function delete(int $expenseId): void
    {
        Expense::whereKey($expenseId)->delete();

        Notification::make()
            ->title('Запись удалена')
            ->success()
            ->send();
    }

    public function expenses(): Collection
    {
        return Expense::latest()->limit(100)->get();
    }

    public function total(): int
    {
        return (int) Expense::sum('amount');
    }
}
