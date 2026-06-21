<!DOCTYPE html>
@php($isRtl = app()->getLocale() === 'ar')
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family={{ \App\Support\PageFonts::bunnyFamilies() }}&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-50 text-gray-900">
        <div class="min-h-screen">
            @include('layouts.navigation')

            @isset($header)
                <header @class([
                    'border-b',
                    'bg-gradient-to-l from-indigo-700 via-violet-700 to-indigo-800 border-indigo-800/30 text-white shadow-lg shadow-indigo-200/40' => request()->routeIs('admin.*'),
                    'bg-white border-gray-100' => ! request()->routeIs('admin.*'),
                ])>
                    <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main @class(['bg-gradient-to-b from-indigo-50/40 via-slate-50 to-white min-h-[60vh]' => request()->routeIs('admin.*')])>
                {{ $slot }}
            </main>
        </div>
        @stack('scripts')
    </body>
</html>
