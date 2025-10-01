<x-layouts.app :title="__('Administrator. Ustawienia')">
    @include('admin.include.submenu')
    <div class="flex h-full w-full flex-1 flex-col gap-4 ">

        <flux:main container class="w-3xl min-h-screen">
            <flux:heading size="xl">Drabinka wynagrodzen</flux:heading>
            <flux:separator variant="subtle" class="my-8" />

            <div class="w-full">
                @include('partials.error')
            </div>

            <div class="flex my-10 gap-8">
                <div class="w-1/2">
                    <div class="mb-4">Drabinka wynagrodzen</div>

                    <div class="w-full flex flex-col text-sm">
                        <div class="flex p-2 bg-slate-50 rounded-lg gap-4">
                            <div class="w-full"><b>Stanowisko</b></div>
                            <div class="w-[250px] text-right"><b>Prowizja %</b></div>
                            <div class="w-16 text-center"><b>Akcje</b></div>
                            <div class="w-16"></div>
                        </div>
                        <div>
                            @foreach ($levels as $item)
                                <div class="flex p-2 border-b border-slate-200 gap-4 items-center">
                                    <div class="w-full">{{ $item->position }}</div>
                                    <div class="w-[250px] text-right">{{ $item->commission_percent }}%</div>
                                    <div class="w-16 text-center">
                                        <flux:badge color="orange" size="sm" inset="top bottom">
                                            <a href="{{ route('admin.settings.sales.edit', $item->id) }}">Edytuj</a>
                                        </flux:badge>
                                    </div>
                                    <div class="w-16 text-center">
                                        <form method="POST" action="{{ route('admin.settings.sales.destroy', $item->id) }}" onsubmit="return confirm('Czy na pewno chcesz usunac ten poziom?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs text-red-600 hover:underline">Usun</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="w-1/2 bg-slate-50 rounded-2xl p-6">
                    <b>Edytuj poziom</b>
                    <form method="POST" action="{{ route('admin.settings.sales.update', $level->id) }}" class="mt-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <flux:input
                                type="text"
                                label="{{ __('Stanowisko') }}"
                                id="position"
                                name="position"
                                value="{{ old('position', $level->position) }}"
                                required
                                autofocus
                                autocomplete="position"
                                class="my-2"
                            />
                        </div>
                        <div class="mb-4">
                            <flux:input
                                type="number"
                                label="{{ __('Prowizja w procentach') }}"
                                id="commission_percent"
                                name="commission_percent"
                                value="{{ old('commission_percent', $level->commission_percent) }}"
                                required
                                min="0"
                                max="100"
                                step="0.01"
                                autocomplete="off"
                                class="my-2"
                            />
                        </div>

                        <div class="flex flex-col items-center justify-center mt-4 gap-3">
                            <x-primary-button class="ms-3 w-full flex justify-center">
                                {{ __('Zapisz zmiany') }}
                            </x-primary-button>
                            <flux:link :href="route('admin.settings.sales.index')" class="text-sm" wire:navigate>
                                {{ __('Wroc do listy') }}
                            </flux:link>
                        </div>
                    </form>
                </div>
            </div>
        </flux:main>
    </div>
</x-layouts.app>
