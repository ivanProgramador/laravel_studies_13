<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Livewire</title>

    {{-- Bootstrap CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/bootstrap.min.css') }}" />

    {{-- Livewire Styles --}}
    @livewireStyles
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col">
                {{ $slot }}
            </div>
        </div>
    </div>

    {{-- Bootstrap JS --}}
    <script src="{{ asset('assets/bootstrap/bootstrap.bundle.min.js') }}"></script>

    {{-- Livewire Scripts --}}
    @livewireScripts
</body>
</html>
