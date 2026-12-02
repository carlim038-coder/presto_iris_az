<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <title>Presto.it</title>
</head>

<body>
    <x-navbar />
    <div class="min-vh-100">
        @if (session()->has('message'))
            <div class="row justify-content-center mt-3">
                <div class="col-5 alert alert-success text-center shadow rounded mx-auto">
                    {{ session('message') }}
                </div>
            </div>
        @endif

        {{ $slot }}
    </div>
    <x-footer />
    @livewireScripts
</body>

</html>