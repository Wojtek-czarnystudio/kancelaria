
<x-auth-session-status class="w-full p-4 my-4 bg-green-50 dark:bg-green-300 border-l-4 border-green-300 font-medium text-sm" :status="session('status')" />


@if ($errors->any())
    <div class="w-full p-4 my-4 bg-rose-50 dark:bg-rose-300 border-l-4 border-rose-400 font-medium text-sm">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif