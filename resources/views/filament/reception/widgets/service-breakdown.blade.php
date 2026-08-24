<x-filament-widgets::widget>
    <x-filament::section heading="По услугам">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-white/10 text-left text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">
                        <th class="py-2 pr-4">Услуга</th>
                        <th class="py-2 pr-4">Продаж</th>
                        <th class="py-2 pr-4">Посетителей</th>
                        <th class="py-2">Выручка</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($this->getServiceRows() as $row)
                        <tr class="border-b border-gray-100 dark:border-white/5">
                            <td class="py-2 pr-4 text-gray-950 dark:text-white">{{ $row->service_name }}</td>
                            <td class="py-2 pr-4 text-gray-600 dark:text-gray-300">{{ $row->sales_count }}</td>
                            <td class="py-2 pr-4 text-gray-600 dark:text-gray-300">{{ $row->visitors }}</td>
                            <td class="py-2 font-medium text-gray-950 dark:text-white">{{ number_format($row->revenue, 0, ',', ' ') }} ₽</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-4 text-center text-gray-500 dark:text-gray-400">Нет продаж за выбранный месяц.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-filament::section>

    @php($payments = $this->getPaymentRows())

    <x-filament::section heading="По способу оплаты" class="mt-4">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="rounded-lg border border-gray-200 dark:border-white/10 p-4">
                <div class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">Наличные</div>
                <div class="text-xl font-bold text-gray-950 dark:text-white">{{ number_format($payments['cash']->revenue ?? 0, 0, ',', ' ') }} ₽</div>
                <div class="text-xs text-gray-500 dark:text-gray-400">{{ $payments['cash']->sales_count ?? 0 }} продаж</div>
            </div>
            <div class="rounded-lg border border-gray-200 dark:border-white/10 p-4">
                <div class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">Карта</div>
                <div class="text-xl font-bold text-gray-950 dark:text-white">{{ number_format($payments['card']->revenue ?? 0, 0, ',', ' ') }} ₽</div>
                <div class="text-xs text-gray-500 dark:text-gray-400">{{ $payments['card']->sales_count ?? 0 }} продаж</div>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
