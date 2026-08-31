<x-filament-panels::page>
    <form wire:submit="submit">
        <x-filament::section heading="Записать расход">
            {{ $this->form }}

            <div class="mt-6">
                <x-filament::button type="submit" size="lg" icon="heroicon-o-plus-circle">
                    Добавить
                </x-filament::button>
            </div>
        </x-filament::section>
    </form>

    @php($expenses = $this->expenses())

    <x-filament::section heading="История расходов">
        <div class="mb-4 rounded-lg border border-gray-200 dark:border-white/10 p-4">
            <div class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">Итого потрачено</div>
            <div class="text-2xl font-bold text-gray-950 dark:text-white">{{ number_format($this->total(), 0, ',', ' ') }} ₽</div>
        </div>

        @if ($expenses->isEmpty())
            <p class="text-sm text-gray-500 dark:text-gray-400">Расходов ещё не записано.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-white/10 text-left text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">
                            <th class="py-2 pr-4">Дата</th>
                            <th class="py-2 pr-4">Сумма</th>
                            <th class="py-2 pr-4">Описание</th>
                            <th class="py-2 pr-4">Кто добавил</th>
                            <th class="py-2"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($expenses as $expense)
                            <tr class="border-b border-gray-100 dark:border-white/5">
                                <td class="py-2 pr-4 text-gray-600 dark:text-gray-300 whitespace-nowrap">{{ $expense->created_at->format('d.m.Y H:i') }}</td>
                                <td class="py-2 pr-4 font-medium text-gray-950 dark:text-white whitespace-nowrap">{{ $expense->amountFormatted }}</td>
                                <td class="py-2 pr-4 text-gray-950 dark:text-white">{{ $expense->description }}</td>
                                <td class="py-2 pr-4 text-gray-600 dark:text-gray-300 whitespace-nowrap">{{ $expense->created_by_name }}</td>
                                <td class="py-2 text-right">
                                    <button
                                        type="button"
                                        wire:click="delete({{ $expense->id }})"
                                        wire:confirm="Удалить эту запись о расходе?"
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

            @if ($expenses->count() >= 100)
                <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">Показаны последние 100 записей.</p>
            @endif
        @endif
    </x-filament::section>
</x-filament-panels::page>
