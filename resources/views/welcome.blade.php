<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Kancelaria</title>
    @vite('resources/css/app.css')

</head>
<body>
    <div class="flex flex-col gap-10 w-screen h-screen items-center justify-center">
        <div class="p-2 px-6 border border-slate-800 rounded-lg">
            Kancelaria
        </div>
        <div class="">
            <a href="{{ route('login')}}" class="p-2 px-6 mt-8">Zaloguj się</a>
        </div>
        <div class="absolute bottom-4 right-4 text-slate-400">
            &copy; 2025 Kancelaria Gryf
        </div>
    </div>
    
</body>
</html>