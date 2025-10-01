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
                {{-- Działy w kancelarii --}}
                <div class="w-1/2">
                    <div class="mb-4">Działy w kancelarii</div>

                    <div class="w-full flex flex-col text-sm">
                        <div class="flex p-2 bg-slate-50 rounded-lg gap-4">
                            <div class="w-10"><b>Dział</b></div>
                            <div class="w-full"><b>Opis działu</b></div>
                            <div class="w-10"></div>
                        </div>
                        <div>
                            @foreach ($dzialy as $dzial)
                                <div class="flex p-2 border-b border-slate-200 gap-4">
                                    <div class="w-10">{{ $dzial->dzial }}</div>
                                    <div class="w-full">{{ $dzial->dzial_desc }}</div>
                                    <div class="w-10"><flux:badge color="orange" size="sm" inset="top bottom"><a href="{{ route('admin.settings.department.edit', $dzial->id) }}">Edytuj</a></flux:badge></div>
                                </div>
                            @endforeach
                        </div>
                    </div>


                    



                </div>
                {{-- Edytuj dział --}}
                <div class="w-1/2 bg-slate-50 rounded-2xl p-6">
                <b>Edytuj dział</b>
                <form method="POST" action="{{ route('admin.settings.department.update') }}" class="mt-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="dzial_id" value="{{ $department->id }}"/>
                    <div>
                        <flux:input type="text" label="{{ __('Dział') }}" id="dzial" 
                        name="dzial" value="{{ old('dzial', $department->dzial) }}" required autofocus autocomplete="dzial" class="my-2"  />
                    </div>
                    <div class="mb-4">
                        <flux:input type="text" label="{{ __('Opis działu') }}" id="dzial_desc" 
                        name="dzial_desc" value="{{ old('dzial_desc', $department->dzial_desc) }}" required autocomplete="dzial_desc" class="my-2"  />
                    </div>

                    <div class="flex flex-col items-center justify-center mt-4">
                    <x-primary-button class="ms-3 w-full flex justify-center mb-4">
                        {{ __('Edytuj dział') }}
                    </x-primary-button>
                    </div>

                </form>
            </div>
                
            </div>
        </flux:main> 
    </div>
</x-layouts.app>