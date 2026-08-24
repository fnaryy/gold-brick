<x-filament-panels::page>
    <form wire:submit="submit">
        <x-filament::section heading="Пробить оплату">
            {{ $this->form }}

            {{-- x-filament::section has no "footer" named slot (only a
                 footerActions prop expecting Action objects) — a
                 <x-slot name="footer"> here is silently dropped and the
                 button never renders. Keep it in the default slot instead,
                 still inside the <form> so wire:submit fires on click. --}}
            <div class="mt-6">
                <x-filament::button type="submit" size="lg" icon="heroicon-o-banknotes">
                    Пробить оплату
                </x-filament::button>
            </div>
        </x-filament::section>
    </form>

    @php($summary = $this->todaySummary())

    <x-filament::section heading="Сегодня на кассе">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 mb-4">
            <div class="rounded-lg border border-gray-200 dark:border-white/10 p-4">
                <div class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">Продаж</div>
                <div class="text-2xl font-bold text-gray-950 dark:text-white">{{ $summary['count'] }}</div>
            </div>
            <div class="rounded-lg border border-gray-200 dark:border-white/10 p-4">
                <div class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">Посетителей</div>
                <div class="text-2xl font-bold text-gray-950 dark:text-white">{{ $summary['visitors'] }}</div>
            </div>
            <div class="rounded-lg border border-gray-200 dark:border-white/10 p-4">
                <div class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">Выручка</div>
                <div class="text-2xl font-bold text-gray-950 dark:text-white">{{ number_format($summary['revenue'], 0, ',', ' ') }} ₽</div>
            </div>
        </div>

        @php($sales = $this->todaySales())

        @if ($sales->isEmpty())
            <p class="text-sm text-gray-500 dark:text-gray-400">Сегодня продаж ещё не было.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-white/10 text-left text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">
                            <th class="py-2 pr-4">Время</th>
                            <th class="py-2 pr-4">Услуга</th>
                            <th class="py-2 pr-4">Посетителей</th>
                            <th class="py-2 pr-4">Сумма</th>
                            <th class="py-2 pr-4">Оплата</th>
                            <th class="py-2">Кассир</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sales as $sale)
                            <tr class="border-b border-gray-100 dark:border-white/5">
                                <td class="py-2 pr-4 text-gray-600 dark:text-gray-300">{{ $sale->created_at->format('H:i') }}</td>
                                <td class="py-2 pr-4 text-gray-950 dark:text-white">{{ $sale->service_name }}</td>
                                <td class="py-2 pr-4 text-gray-600 dark:text-gray-300">{{ $sale->visitors_count }}</td>
                                <td class="py-2 pr-4 font-medium text-gray-950 dark:text-white">{{ $sale->amountFormatted }}</td>
                                <td class="py-2 pr-4">
                                    <x-filament::badge :color="$sale->payment_method === 'cash' ? 'success' : 'info'">
                                        {{ \App\Models\Sale::PAYMENT_METHODS[$sale->payment_method] ?? $sale->payment_method }}
                                    </x-filament::badge>
                                </td>
                                <td class="py-2 text-gray-600 dark:text-gray-300">{{ $sale->cashier_name }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-filament::section>
</x-filament-panels::page>
