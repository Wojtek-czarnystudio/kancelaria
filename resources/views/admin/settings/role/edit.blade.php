<x-layouts.app :title="__('Administrator. Ustawienia')">
    @include('admin.include.submenu')
    <div class="flex h-full w-full flex-1 flex-col gap-4 ">

        <flux:main container class="w-3xl min-h-screen">
            <flux:heading size="xl">Role uzytkownikow</flux:heading>
            <flux:separator variant="subtle" class="my-8" />

            <div class="w-full">
                @include('partials.error')
            </div>

            <div class="flex my-10 gap-8">
                {{-- Role uzytkownikow --}}
                <div class="w-1/2">
                    <div class="mb-4">Role uzytkownikow</div>

                    <div class="w-full flex flex-col text-sm">
                        <div class="flex p-2 bg-zinc-100 rounded-lg gap-4">
                            <div class="w-full"><b>Rola</b></div>
                            <div class="w-10"><b>Dzial</b></div>
                            <div class="w-full"></div>
                            <div class="w-10"></div>

                        </div>
                        <div>
                            @foreach ($roles as $listedRole)
                                <div class="flex p-2 border-b border-slate-200 gap-4">
                                    <div class="w-full">{{ $listedRole->name }}</div>
                                    <div class="w-10">{{ $listedRole->dzial->dzial ?? '-' }}</div>
                                    <div class="w-full">{{ $listedRole->dzial->dzial_desc ?? '-' }}</div>
                                    <div class="w-10"><flux:badge color="orange" size="sm" inset="top bottom"><a href="{{ route('admin.settings.role.edit', $listedRole->id) }}">Edytuj</a></flux:badge></div>

                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Edycja roli --}}
                <div class="w-1/2 bg-slate-50 rounded-2xl p-6">
                    <b>Edytuj role</b>
                    <form method="POST" action="{{ route('admin.settings.role.update') }}" class="mt-4">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="rola_id" value="{{ $role->id }}"/>

                        <div>
                            <flux:input
                                type="text"
                                label="{{ __('Rola') }}"
                                id="role"
                                name="role"
                                value="{{ old('role', $role->name) }}"
                                required
                                autofocus
                                autocomplete="role"
                                class="my-2"
                            />
                        </div>
                        <div class="mb-4">
                            @php $selectedDepartment = old('dzial_id', $role->dzial_id); @endphp
                            <flux:select name="dzial_id" placeholder="Wybierz dzial">
                                @foreach ($dzialy as $dzial)
                                    <flux:select.option
                                        value="{{ $dzial->id }}"
                                        :selected="(string) $selectedDepartment === (string) $dzial->id"
                                    >{{ $dzial->dzial }}</flux:select.option>
                                @endforeach
                            </flux:select>
                        </div>
                        <div class="flex flex-col items-center justify-center mt-4">
                            <x-primary-button class="ms-3 w-full flex justify-center mb-4">
                                {{ __('Zapisz role') }}
                            </x-primary-button>
                        </div>

                    </form>
                </div>

            </div>

        </flux:main>

    </div>
</x-layouts.app>
