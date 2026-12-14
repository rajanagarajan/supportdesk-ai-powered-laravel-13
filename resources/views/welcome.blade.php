<!DOCTYPE html>
<html lang="{{ str_replace(''_'', ''-'', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config(''app.name'', ''SupportDesk'') }}</title>
    @fonts
    @if (file_exists(public_path(''build/manifest.json'')) || file_exists(public_path(''hot'')))
        @vite([''resources/css/app.css'', ''resources/js/app.js''])
    @endif
</head>
<body class="min-h-screen bg-slate-100 font-sans text-slate-900 antialiased">
    <div class="flex min-h-screen items-center justify-center px-6">
        <div class="max-w-md text-center">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-indigo-600">SupportDesk</p>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">Customer Support & Ticket Management</h1>
            <p class="mt-3 text-sm leading-relaxed text-slate-600">Track customers, manage support tickets, and keep your team aligned.</p>
            <a href="{{ route(''login'') }}" class="mt-6 inline-flex items-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">Sign in</a>
        </div>
    </div>
</body>
</html>