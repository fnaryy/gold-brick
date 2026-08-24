<x-filament-panels::page>
    <x-filament::section>
        <div class="max-w-xs">
            <label for="month" class="text-sm font-medium text-gray-950 dark:text-white">Месяц</label>

            <x-filament::input.wrapper class="mt-1">
                <x-filament::input.select id="month" wire:model.live="month">
                    @foreach ($this->monthOptions() as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </x-filament::input.select>
            </x-filament::input.wrapper>
        </div>
    </x-filament::section>

    <x-filament-widgets::widgets
        :widgets="$this->getWidgets()"
        :data="$this->getWidgetsData()"
    />
</x-filament-panels::page>
