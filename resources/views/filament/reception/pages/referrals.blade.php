<x-filament-panels::page>
    {{--
        Панель ресепшена подключает только базовый CSS Filament (без кастомной
        Tailwind-темы), поэтому произвольные утилиты — aspect-square, grid-cols-*,
        адаптивные sm:/lg: — в собранный CSS не попадают. Структуру страницы
        задаём напрямую здесь; цвета берём из палитры панели (#ee6c4d).
    --}}
    <style>
        .rf-submit { margin-top: 1.5rem; }

        .rf-head {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }
        .rf-periods {
            display: flex;
            flex-wrap: wrap;
            gap: 0.375rem;
            overflow-x: auto;
        }
        .rf-period {
            flex-shrink: 0;
            border-radius: 0.5rem;
            padding: 0.375rem 0.75rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: rgb(75 85 99);
            background: rgb(243 244 246);
            transition: background-color .15s, color .15s;
        }
        .rf-period:hover { background: rgb(229 231 235); }
        .rf-period--active {
            color: #fff;
            background: #ee6c4d;
            box-shadow: 0 1px 2px rgb(0 0 0 / 0.1);
        }
        .dark .rf-period { color: rgb(212 212 216); background: rgb(255 255 255 / 0.05); }
        .dark .rf-period:hover { background: rgb(255 255 255 / 0.1); }
        .dark .rf-period--active { color: #fff; background: #ee6c4d; }

        .rf-total {
            display: flex;
            flex-wrap: wrap;
            align-items: baseline;
            gap: 0.25rem 0.75rem;
            margin-bottom: 1.25rem;
            padding: 1rem;
            border: 1px solid rgb(229 231 235);
            border-radius: 0.75rem;
        }
        .dark .rf-total { border-color: rgb(255 255 255 / 0.1); }
        .rf-total__label {
            font-size: 0.75rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: rgb(107 114 128);
        }
        .dark .rf-total__label { color: rgb(156 163 175); }
        .rf-total__value { font-size: 1.5rem; font-weight: 700; font-variant-numeric: tabular-nums; }

        /* Сетка карточек: квадраты, по 3 в ряд; неполный последний ряд центрируется. */
        .rf-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 1rem;
        }
        .rf-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            width: 100%;
            max-width: 24rem;
            padding: 1rem;
            border: 1px solid rgb(229 231 235);
            border-radius: 0.75rem;
        }
        .dark .rf-card { border-color: rgb(255 255 255 / 0.1); }
        @media (min-width: 640px) {
            .rf-card {
                width: calc(50% - 0.5rem);
                max-width: none;
                aspect-ratio: 1 / 1;
            }
        }
        @media (min-width: 1024px) {
            .rf-card { width: calc(33.333% - 0.667rem); }
        }

        .rf-card__head { display: flex; align-items: flex-start; justify-content: space-between; gap: 0.5rem; }
        .rf-card__name { min-width: 0; font-weight: 600; line-height: 1.25; overflow-wrap: anywhere; }
        .rf-card__body {
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.25rem;
            padding: 0.75rem 0;
            text-align: center;
        }
        .rf-card__count { font-size: 2.25rem; line-height: 1; font-weight: 700; font-variant-numeric: tabular-nums; color: #ee6c4d; }
        .rf-card__hint { font-size: 0.75rem; color: rgb(107 114 128); }
        .dark .rf-card__hint { color: rgb(156 163 175); }

        /* Кнопки +1 / +2 / +5 — ряд с воздухом между ними. */
        .rf-actions { display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.75rem; }
        .rf-undo {
            display: block;
            width: 100%;
            margin-top: 0.75rem;
            font-size: 0.75rem;
            text-align: center;
            color: rgb(156 163 175);
            transition: color .15s;
        }
        .rf-undo:hover { color: rgb(239 68 68); }

        .rf-del { flex-shrink: 0; color: rgb(209 213 219); transition: color .15s; }
        .rf-del:hover { color: rgb(239 68 68); }

        .rf-history-table { overflow-x: auto; }
        .rf-history-list  { display: none; }
        @media (max-width: 639px) {
            .rf-history-table { display: none; }
            .rf-history-list  { display: block; }
        }
        .rf-history-list li {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.75rem;
            border: 1px solid rgb(229 231 235);
            border-radius: 0.5rem;
        }
        .dark .rf-history-list li { border-color: rgb(255 255 255 / 0.1); }
        .rf-history-list li + li { margin-top: 0.5rem; }
        .rf-history-list li > div:first-child { min-width: 0; overflow: hidden; }
        .rf-history-list li > div:first-child > div:first-child { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    </style>

    <form wire:submit="addSource">
        <x-filament::section heading="Новый источник">
            <p class="mb-4 text-sm text-gray-500 dark:text-gray-400">
                Инстаграм, ВК, Телеграм, лифт, баннер — что угодно. Отметки хранятся
                постоянно и не сбрасываются; период просмотра переключается ниже.
            </p>

            {{ $this->form }}

            <div class="rf-submit">
                <x-filament::button type="submit" icon="heroicon-o-plus-circle" class="w-full sm:w-auto">
                    Добавить источник
                </x-filament::button>
            </div>
        </x-filament::section>
    </form>

    @php($sources = $this->sources())

    <x-filament::section>
        <x-slot name="heading">
            <div class="rf-head">
                <span>Посетители по источникам</span>

                <div class="rf-periods">
                    @foreach ($this->periods() as $key => $label)
                        <button
                            type="button"
                            wire:click="setPeriod('{{ $key }}')"
                            class="rf-period @if ($period === $key) rf-period--active @endif"
                        >{{ $label }}</button>
                    @endforeach
                </div>
            </div>
        </x-slot>

        <div class="rf-total">
            <span class="rf-total__label">Итого · {{ $this->periodLabel() }}</span>
            <span class="rf-total__value">{{ $this->periodTotal() }}&nbsp;чел.</span>
        </div>

        @if ($sources->isEmpty())
            <p class="text-sm text-gray-500 dark:text-gray-400">Пока нет ни одного источника — добавьте первый выше.</p>
        @else
            <div class="rf-grid">
                @foreach ($sources as $s)
                    <div class="rf-card">
                        <div class="rf-card__head">
                            <span class="rf-card__name">{{ $s->name }}</span>
                            <button
                                type="button"
                                wire:click="deleteSource({{ $s->id }})"
                                wire:confirm="Удалить источник «{{ $s->name }}» вместе со всей его статистикой?"
                                class="rf-del"
                                title="Удалить источник"
                            >
                                <x-filament::icon icon="heroicon-o-x-mark" class="h-5 w-5" />
                            </button>
                        </div>

                        <div class="rf-card__body">
                            <span class="rf-card__count">{{ $s->count }}</span>
                            <span class="rf-card__hint">
                                {{ mb_strtolower($this->periodLabel()) }}@if ($period !== 'all') · {{ $s->total }} всего @endif
                            </span>
                        </div>

                        <div>
                            <div class="rf-actions">
                                <x-filament::button size="sm" wire:click="add({{ $s->id }}, 1)" class="w-full justify-center">+1</x-filament::button>
                                <x-filament::button size="sm" color="gray" wire:click="add({{ $s->id }}, 2)" class="w-full justify-center">+2</x-filament::button>
                                <x-filament::button size="sm" color="gray" wire:click="add({{ $s->id }}, 5)" class="w-full justify-center">+5</x-filament::button>
                            </div>

                            <button type="button" wire:click="undoLast({{ $s->id }})" class="rf-undo">
                                Убрать последнюю отметку
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </x-filament::section>

    @php($visits = $this->periodVisits())

    <x-filament::section heading="История отметок" :description="$this->periodLabel()" collapsible collapsed>
        @if ($visits->isEmpty())
            <p class="text-sm text-gray-500 dark:text-gray-400">За выбранный период отметок нет.</p>
        @else
            <div class="rf-history-table">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 text-left text-xs font-medium uppercase tracking-wide text-gray-500 dark:border-white/10 dark:text-gray-400">
                            <th class="py-2 pr-4">Дата</th>
                            <th class="py-2 pr-4">Источник</th>
                            <th class="py-2 pr-4">Человек</th>
                            <th class="py-2 pr-4">Кто отметил</th>
                            <th class="py-2"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($visits as $v)
                            <tr class="border-b border-gray-100 dark:border-white/5">
                                <td class="py-2 pr-4 text-gray-600 dark:text-gray-300">{{ $v->created_at->format('d.m.Y H:i') }}</td>
                                <td class="py-2 pr-4 text-gray-950 dark:text-white">{{ $v->source?->name ?? '— удалён —' }}</td>
                                <td class="py-2 pr-4 font-medium text-gray-950 dark:text-white">+{{ $v->visitors_count }}</td>
                                <td class="py-2 pr-4 text-gray-600 dark:text-gray-300">{{ $v->created_by_name }}</td>
                                <td class="py-2 text-right">
                                    <button
                                        type="button"
                                        wire:click="deleteVisit({{ $v->id }})"
                                        wire:confirm="Удалить эту отметку?"
                                        class="text-gray-400 transition hover:text-danger-500"
                                        title="Удалить"
                                    >
                                        <x-filament::icon icon="heroicon-o-trash" class="h-4 w-4" />
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <ul class="rf-history-list">
                @foreach ($visits as $v)
                    <li>
                        <div class="min-w-0">
                            <div class="truncate font-medium text-gray-950 dark:text-white">{{ $v->source?->name ?? '— удалён —' }}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                {{ $v->created_at->format('d.m.Y H:i') }}@if ($v->created_by_name) · {{ $v->created_by_name }} @endif
                            </div>
                        </div>
                        <div class="flex shrink-0 items-center gap-3">
                            <span class="font-semibold text-gray-950 dark:text-white">+{{ $v->visitors_count }}</span>
                            <button
                                type="button"
                                wire:click="deleteVisit({{ $v->id }})"
                                wire:confirm="Удалить эту отметку?"
                                class="text-gray-400 transition hover:text-danger-500"
                                title="Удалить"
                            >
                                <x-filament::icon icon="heroicon-o-trash" class="h-4 w-4" />
                            </button>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif

        @if ($visits->count() >= 200)
            <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">Показаны последние 200 отметок за период.</p>
        @endif
    </x-filament::section>
</x-filament-panels::page>
