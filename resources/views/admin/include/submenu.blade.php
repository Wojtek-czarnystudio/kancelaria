<div class="block! bg-white lg:bg-zinc-50 dark:bg-zinc-900 border-b border-zinc-200 dark:border-zinc-700">
    <nav class="flex overflow-x-auto ">
        <a href="{{ route('admin.settings.index') }}" 
        class=" inline-block p-2 px-4 {{ request()->routeIs('admin.settings.index') ? 'bg-sky-100' : '' }}" 
        title="Ustawienia">Ustawienia</a>

        <a href="{{ route('admin.settings.role.index') }}" 
        class=" inline-block p-2 px-4 {{ request()->routeIs('admin.settings.role.*') ? 'bg-sky-100' : '' }}" 
        title="Role użytkowników">Role użytkowników</a>

        <a href="{{ route('admin.settings.department.index') }}" 
        class=" inline-block p-2 px-4 {{ request()->routeIs('admin.settings.department.*') ? 'bg-sky-100' : '' }}" 
        title="Działy">Działy</a>

        <a href="{{ route('admin.settings.sales.index') }}" 
        class=" inline-block p-2 px-4 {{ request()->routeIs('admin.settings.sales.*') ? 'bg-sky-100' : '' }}" 
        title="v">Drabinka wynagrodzeń</a>
    </nav>
</div>