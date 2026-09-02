<x-filament-panels::page>
    <form wire:submit="addSource">
        <x-filament::section heading="Новый источник">
            <p class="mb-4 text-sm text-gray-500 dark:text-gray-400">
                Инстаграм, ВК, Телеграм, лифт, баннер — что угодно. Отметки хранятся
                постоянно и не сбрасываются; период просмотра переключается ниже.
            </p>

            {{ $this->form }}

            <div class="mt-4">
                <x-filament::button type="submit" icon="heroicon-o-plus-circle" class="w-full sm:w-auto">
                    Добавить источник
                </x-filament::button>
            </div>
        </x-filament::section>
    </form>

    @php($sources = $this->sources())

    <x-filament::section>
        <x-slot name="heading">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <span>Посетители по источникам</span>

                <div class="-mx-1 flex gap-1.5 overflow-x-auto px-1 pb-0.5 sm:mx-0 sm:flex-wrap sm:px-0">
                    @foreach ($this->periods() as $key => $label)
                        <button
                            type="button"
                            wire:click="setPeriod('{{ $key }}')"
                            @class([
                                'shrink-0 rounded-lg px-3 py-1.5 text-xs font-semibold transition',
                                'bg-primary-600 text-white shadow-sm' => $period === $key,
                                'bg-gray-100 text-gray-600 hover:bg-gray-200 dark:bg-white/5 dark:text-gray-300 dark:hover:bg-white/10' => $period !== $key,
                            ])
                        >{{ $label }}</button>
                    @endforeach
                </div>
            </div>
        </x-slot>

        <div class="mb-5 flex flex-wrap items-baseline gap-x-3 gap-y-1 rounded-xl border border-gray-200 p-4 dark:border-white/10">
            <span class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">
                Итого · {{ $this->periodLabel() }}
            </span>
            <span class="text-2xl font-bold tabular-nums text-gray-950 dark:text-white">{{ $this->periodTotal() }}&nbsp;чел.</span>
        </div>

        @if ($sources->isEmpty())
            <p class="text-sm text-gray-500 dark:text-gray-400">Пока нет ни одного источника — добавьте первый выше.</p>
        @else
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($sources as $s)
                    <div class="flex flex-col rounded-xl border border-gray-200 p-4 dark:border-white/10">
                        <div class="flex items-start justify-between gap-2">
                            <span class="min-w-0 break-words font-semibold text-gray-950 dark:text-white">{{ $s->name }}</span>
                            <button
                                type="button"
                                wire:click="deleteSource({{ $s->id }})"
                                wire:confirm="Удалить источник «{{ $s->name }}» вместе со всей его статистикой?"
                                class="shrink-0 text-gray-300 transition hover:text-danger-500"
                                title="Удалить источник"
                            >
                                <x-filament::icon icon="heroicon-o-x-mark" class="h-5 w-5" />
                            </button>
                        </div>

                        <div class="mt-1 flex items-baseline gap-2">
                            <span class="text-4xl font-bold tabular-nums text-primary-600 dark:text-primary-400">{{ $s->count }}</span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">
                                {{ mb_strtolower($this->periodLabel()) }}@if ($period !== 'all') · {{ $s->total }} всего @endif
                            </span>
                        </div>

                        <div class="mt-4 grid grid-cols-3 gap-2">
                            <x-filament::button wire:click="add({{ $s->id }}, 1)" class="w-full justify-center">+1</x-filament::button>
                            <x-filament::button wire:click="add({{ $s->id }}, 2)" color="gray" class="w-full justify-center">+2</x-filament::button>
                            <x-filament::button wire:click="add({{ $s->id }}, 5)" color="gray" class="w-full justify-center">+5</x-filament::button>
                        </div>

                        <button
                            type="button"
                            wire:click="undoLast({{ $s->id }})"
                            class="mt-2 self-start text-xs text-gray-400 transition hover:text-danger-500"
                        >
                            Убрать последнюю отметку
                        </button>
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
            {{-- Таблица для планшета/десктопа --}}
            <div class="hidden overflow-x-auto sm:block">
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
                                <td class="whitespace-nowrap py-2 pr-4 text-gray-600 dark:text-gray-300">{{ $v->created_at->format('d.m.Y H:i') }}</td>
                                <td class="py-2 pr-4 text-gray-950 dark:text-white">{{ $v->source?->name ?? '— удалён —' }}</td>
                                <td class="whitespace-nowrap py-2 pr-4 font-medium tabular-nums text-gray-950 dark:text-white">+{{ $v->visitors_count }}</td>
                                <td class="whitespace-nowrap py-2 pr-4 text-gray-600 dark:text-gray-300">{{ $v->created_by_name }}</td>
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

            {{-- Карточки для телефона --}}
            <ul class="space-y-2 sm:hidden">
                @foreach ($visits as $v)
                    <li class="flex items-center justify-between gap-3 rounded-lg border border-gray-200 p-3 dark:border-white/10">
                        <div class="min-w-0">
                            <div class="truncate font-medium text-gray-950 dark:text-white">{{ $v->source?->name ?? '— удалён —' }}</div>
                            <div class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                                {{ $v->created_at->format('d.m.Y H:i') }}@if ($v->created_by_name) · {{ $v->created_by_name }} @endif
                            </div>
                        </div>
                        <div class="flex shrink-0 items-center gap-3">
                            <span class="font-semibold tabular-nums text-gray-950 dark:text-white">+{{ $v->visitors_count }}</span>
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
