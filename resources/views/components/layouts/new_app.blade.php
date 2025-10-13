<!DOCTYPE html>

{{-- A linha baixo so esta configurando o idioma--}}

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? 'Page Title' }}</title>
    </head>
    <body style="background-color:black; color:white;" >
        <hr>
        {{ $slot }}
        <hr>
    </body>
</html>
