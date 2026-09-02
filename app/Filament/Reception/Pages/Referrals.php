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
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Url;

/**
 * «Источники» — учёт того, откуда к нам приходят люди. Сотрудник ресепшена
 * сам заводит источники (Инстаграм, ВК, Телеграм, лифт, баннер…) и отмечает
 * пришедших кнопками +1 / +2 / +5 по каждому.
 *
 * Отметки хранятся в базе постоянно и никогда не сбрасываются — период
 * просмотра (сегодня / 7 дней / 30 дней / всё время) переключается на самой
 * странице через $period. По умолчанию открывается «сегодня» — рабочий
 * режим смены.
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

    /** Периоды просмотра: ключ => подпись. */
    public const PERIODS = [
        'today' => 'Сегодня',
        'week'  => '7 дней',
        'month' => '30 дней',
        'all'   => 'Всё время',
    ];

    /** Выбранный период; сохраняется в query-строку, чтобы переживал перезагрузку. */
    #[Url]
    public string $period = 'today';

    /** @var array<string, mixed> */
    public ?array $data = [];

    public function mount(): void
    {
        if (! array_key_exists($this->period, self::PERIODS)) {
            $this->period = 'today';
        }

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

    public function setPeriod(string $period): void
    {
        if (array_key_exists($period, self::PERIODS)) {
            $this->period = $period;
        }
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
     * Убрать последнюю отметку по источнику в пределах выбранного периода —
     * на случай промаха.
     */
    public function undoLast(int $sourceId): void
    {
        $this->applyPeriod(
            ReferralVisit::where('referral_source_id', $sourceId)->latest('id')
        )->first()?->delete();
    }

    public function deleteVisit(int $visitId): void
    {
        ReferralVisit::whereKey($visitId)->delete();
    }

    /**
     * Источники с суммой посетителей за выбранный период и за всё время.
     *
     * @return \Illuminate\Support\Collection<int, object{id:int,name:string,count:int,total:int}>
     */
    public function sources(): \Illuminate\Support\Collection
    {
        $start = $this->periodStart();

        return ReferralSource::query()
            ->orderBy('sort')
            ->orderBy('id')
            ->get()
            ->map(fn (ReferralSource $s): object => (object) [
                'id'    => $s->id,
                'name'  => $s->name,
                'count' => (int) $s->visits()
                    ->when($start, fn ($q) => $q->where('created_at', '>=', $start))
                    ->sum('visitors_count'),
                'total' => (int) $s->visits()->sum('visitors_count'),
            ]);
    }

    /**
     * Отметки за выбранный период — для контроля и отмены ошибочных.
     *
     * @return Collection<int, ReferralVisit>
     */
    public function periodVisits(): Collection
    {
        return $this->applyPeriod(
            ReferralVisit::with('source')->latest('id')->limit(200)
        )->get();
    }

    public function periodTotal(): int
    {
        return (int) $this->applyPeriod(ReferralVisit::query())->sum('visitors_count');
    }

    /** @return array<string, string> */
    public function periods(): array
    {
        return self::PERIODS;
    }

    public function periodLabel(): string
    {
        return self::PERIODS[$this->period] ?? self::PERIODS['today'];
    }

    /**
     * Начало выбранного периода; null — «всё время» (без ограничения по дате).
     */
    protected function periodStart(): ?Carbon
    {
        return match ($this->period) {
            'today' => today(),
            'week'  => today()->subDays(6),
            'month' => today()->subDays(29),
            default => null,
        };
    }

    /**
     * Навесить фильтр по периоду на любой билдер запроса к referral_visits.
     *
     * @template T
     * @param  T  $query
     * @return T
     */
    protected function applyPeriod($query)
    {
        $start = $this->periodStart();

        return $start ? $query->where('created_at', '>=', $start) : $query;
    }
}
