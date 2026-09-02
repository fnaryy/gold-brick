<x-filament-panels::page>
    <form wire:submit="addSource">
        <x-filament::section heading="Новый источник">
            <p class="mb-4 text-sm text-gray-500 dark:text-gray-400">
                Инстаграм, ВК, Телеграм, лифт, баннер — что угодно. По каждому источнику счётчик
                ведётся за текущий день (смену), «всего» — за всё время.
            </p>

            {{ $this->form }}

            <div class="mt-4">
                <x-filament::button type="submit" icon="heroicon-o-plus-circle">
                    Добавить источник
                </x-filament::button>
            </div>
        </x-filament::section>
    </form>

    @php($sources = $this->sources())

    <x-filament::section heading="Сегодня, {{ now()->locale('ru')->translatedFormat('d F') }}">
        <div class="mb-4 flex items-baseline gap-3 rounded-lg border border-gray-200 p-4 dark:border-white/10">
            <span class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">Всего за смену</span>
            <span class="text-2xl font-bold text-gray-950 dark:text-white">{{ $this->todayTotal() }} чел.</span>
        </div>

        @if ($sources->isEmpty())
            <p class="text-sm text-gray-500 dark:text-gray-400">Пока нет ни одного источника — добавьте первый выше.</p>
        @else
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($sources as $s)
                    <div class="rounded-xl border border-gray-200 p-4 dark:border-white/10">
                        <div class="flex items-start justify-between gap-2">
                            <div class="font-semibold text-gray-950 dark:text-white">{{ $s->name }}</div>
                            <button
                                type="button"
                                wire:click="deleteSource({{ $s->id }})"
                                wire:confirm="Удалить источник «{{ $s->name }}» вместе со всей его статистикой?"
                                class="text-gray-300 hover:text-danger-500"
                                title="Удалить источник"
                            >
                                <x-filament::icon icon="heroicon-o-x-mark" class="h-4 w-4" />
                            </button>
                        </div>

                        <div class="mt-2 flex items-baseline gap-2">
                            <span class="text-3xl font-bold text-primary-600 dark:text-primary-400">{{ $s->today }}</span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">сегодня · {{ $s->total }} всего</span>
                        </div>

                        <div class="mt-3 flex flex-wrap gap-2">
                            <x-filament::button size="sm" wire:click="add({{ $s->id }}, 1)">+1</x-filament::button>
                            <x-filament::button size="sm" color="gray" wire:click="add({{ $s->id }}, 2)">+2</x-filament::button>
                            <x-filament::button size="sm" color="gray" wire:click="add({{ $s->id }}, 5)">+5</x-filament::button>
                            <x-filament::button
                                size="sm"
                                color="gray"
                                outlined
                                wire:click="undoLast({{ $s->id }})"
                                title="Убрать последнюю запись за сегодня"
                            >
                                &minus;
                            </x-filament::button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </x-filament::section>

    @php($visits = $this->todayVisits())

    @if ($visits->isNotEmpty())
        <x-filament::section heading="Записи за смену" collapsible collapsed>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 text-left text-xs font-medium uppercase tracking-wide text-gray-500 dark:border-white/10 dark:text-gray-400">
                            <th class="py-2 pr-4">Время</th>
                            <th class="py-2 pr-4">Источник</th>
                            <th class="py-2 pr-4">Человек</th>
                            <th class="py-2 pr-4">Кто отметил</th>
                            <th class="py-2"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($visits as $v)
                            <tr class="border-b border-gray-100 dark:border-white/5">
                                <td class="whitespace-nowrap py-2 pr-4 text-gray-600 dark:text-gray-300">{{ $v->created_at->format('H:i') }}</td>
                                <td class="py-2 pr-4 text-gray-950 dark:text-white">{{ $v->source?->name ?? '— удалён —' }}</td>
                                <td class="whitespace-nowrap py-2 pr-4 font-medium text-gray-950 dark:text-white">+{{ $v->visitors_count }}</td>
                                <td class="whitespace-nowrap py-2 pr-4 text-gray-600 dark:text-gray-300">{{ $v->created_by_name }}</td>
                                <td class="py-2 text-right">
                                    <button
                                        type="button"
                                        wire:click="deleteVisit({{ $v->id }})"
                                        wire:confirm="Удалить эту запись?"
                                        class="text-gray-400 hover:text-danger-500"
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

            @if ($visits->count() >= 100)
                <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">Показаны последние 100 записей за сегодня.</p>
            @endif
        </x-filament::section>
    @endif
</x-filament-panels::page>
