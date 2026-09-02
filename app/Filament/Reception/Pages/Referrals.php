<?php

namespace App\Filament\Reception\Pages;

use App\Models\ReferralSource;
use App\Models\ReferralVisit;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

/**
 * «Источники» — учёт того, откуда к нам приходят люди. Сотрудник ресепшена
 * сам заводит источники (Инстаграм, ВК, Телеграм, лифт, баннер…) и в течение
 * смены отмечает пришедших кнопками +1 / +2 / +5 по каждому. Счётчик на
 * карточке — сумма за сегодняшний день (смену); «всего» — за всё время.
 *
 * Доступна всем пользователям панели ресепшена (и кассиру, и админу) —
 * в отличие от «Расходов», это ежедневная работа смены.
 */
class Referrals extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-megaphone';
    protected static ?string $navigationLabel = 'Источники';
    protected static ?string $title = 'Откуда узнали о нас';
    protected static ?int $navigationSort = 3;

    protected static string $view = 'filament.reception.pages.referrals';

    /** @var array<string, mixed> */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Название источника')
                    ->placeholder('Инстаграм, ВК, Телеграм, лифт, баннер…')
                    ->required()
                    ->maxLength(60),
            ])
            ->statePath('data');
    }

    public function addSource(): void
    {
        $data = $this->form->getState();
        $name = trim((string) $data['name']);

        if ($name === '') {
            return;
        }

        $duplicate = ReferralSource::whereRaw('LOWER(name) = ?', [mb_strtolower($name)])->exists();

        if ($duplicate) {
            Notification::make()->title('Такой источник уже есть')->warning()->send();

            return;
        }

        $author = Auth::user();

        ReferralSource::create([
            'name'            => $name,
            'sort'            => (int) ReferralSource::max('sort') + 1,
            'created_by'      => $author?->id,
            'created_by_name' => $author?->name,
        ]);

        Notification::make()->title('Источник добавлен')->body($name)->success()->send();

        $this->form->fill();
    }

    public function deleteSource(int $sourceId): void
    {
        // cascadeOnDelete в миграции убирает связанные referral_visits.
        ReferralSource::whereKey($sourceId)->delete();

        Notification::make()->title('Источник удалён')->success()->send();
    }

    /**
     * Отметить пришедших людей по источнику. $count — 1 / 2 / 5 с кнопок.
     */
    public function add(int $sourceId, int $count = 1): void
    {
        $source = ReferralSource::find($sourceId);

        if (! $source) {
            return;
        }

        $author = Auth::user();

        $source->visits()->create([
            'visitors_count'  => max(1, $count),
            'created_by'      => $author?->id,
            'created_by_name' => $author?->name,
        ]);
    }

    /**
     * Убрать последнюю сегодняшнюю отметку по источнику — на случай промаха.
     */
    public function undoLast(int $sourceId): void
    {
        ReferralVisit::where('referral_source_id', $sourceId)
            ->whereDate('created_at', today())
            ->latest('id')
            ->first()
            ?->delete();
    }

    public function deleteVisit(int $visitId): void
    {
        ReferralVisit::whereKey($visitId)->delete();
    }

    /**
     * Источники с посчитанными «сегодня» и «всего».
     *
     * @return \Illuminate\Support\Collection<int, object{id:int,name:string,today:int,total:int}>
     */
    public function sources(): \Illuminate\Support\Collection
    {
        return ReferralSource::query()
            ->orderBy('sort')
            ->orderBy('id')
            ->get()
            ->map(fn (ReferralSource $s): object => (object) [
                'id'    => $s->id,
                'name'  => $s->name,
                'today' => (int) $s->visits()->whereDate('created_at', today())->sum('visitors_count'),
                'total' => (int) $s->visits()->sum('visitors_count'),
            ]);
    }

    /**
     * Отметки за сегодняшнюю смену — для контроля и отмены ошибочных.
     *
     * @return Collection<int, ReferralVisit>
     */
    public function todayVisits(): Collection
    {
        return ReferralVisit::with('source')
            ->whereDate('created_at', today())
            ->latest('id')
            ->limit(100)
            ->get();
    }

    public function todayTotal(): int
    {
        return (int) ReferralVisit::whereDate('created_at', today())->sum('visitors_count');
    }
}
