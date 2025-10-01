<x-layouts.app :title="__('Administrator. Ustawienia')">
    @include('admin.include.submenu')
    <div class="flex h-full w-full flex-1 flex-col gap-4 ">

        <flux:main container class="w-3xl min-h-screen">
            <flux:heading size="xl">Role użytkowników</flux:heading>
            <flux:separator variant="subtle" class="my-8" />

            <div class="w-full">
                @include('partials.error')
            </div>

            <div class="flex my-10 gap-8">
                {{-- Role użytkowników --}}
                <div class="w-1/2">
                    <div class="mb-4">Role użytkowników </div>

                    <div class="w-full flex flex-col text-sm">
                        <div class="flex p-2 bg-zinc-100 rounded-lg gap-4">
                            <div class="w-full"><b>Rola</b></div>
                            <div class="w-10"><b>Dział</b></div>
                            <div class="w-10"></div>
                            <div class="w-10"></div>

                        </div>
                        <div>
                            @foreach ($roles as $role)
                                <div class="flex p-2 border-b border-slate-200 gap-4">
                                    <div class="w-full">{{ $role->name }}</div>
                                    <div class="w-10">{{ $role->dzial->dzial ?? '-' }}</div>
                                    <div class="w-full">{{ $role->dzial->dzial_desc ?? '-' }}</div>
                                    <div class="w-10"><flux:badge color="orange" size="sm" inset="top bottom"><a href="{{ route('admin.settings.role.edit', $role->id) }}">Edytuj</a></flux:badge></div>

                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                
                {{-- Dodawanie ról --}}
                <div class="w-1/2 bg-slate-50 rounded-2xl p-6">
                    <b>Dodaj rolę</b>
                    <form method="POST" action="{{ route('admin.settings.role.store') }}" class="mt-4">
                        @csrf
                        <div>
                        <flux:input type="text" label="{{ __('Rola') }}" id="role" 
                        name="role" :value="old('role')" required autofocus autocomplete="role" class="my-2"  />
                        </div>
                        <div class="mb-4">
                            <flux:select name="dzial_id" placeholder="Wybierz dział">
                                @foreach ($dzialy as $dzial)
                                    <flux:select.option value="{{ $dzial->id }}">{{ $dzial->dzial }}</flux:select.option>
                                @endforeach
                            </flux:select>


                        </div>
                        <div class="flex flex-col items-center justify-center mt-4">
                        <x-primary-button class="ms-3 w-full flex justify-center mb-4">
                            {{ __('Dodaj rolę') }}
                        </x-primary-button>
                        </div>

                    </form>
                </div>
                
            </div>


        </flux:main>    
        
        
    </div>
</x-layouts.app>
