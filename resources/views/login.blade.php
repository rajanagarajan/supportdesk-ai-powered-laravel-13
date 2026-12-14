<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <title>Sign in · SupportDesk</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full font-sans text-slate-900 antialiased selection:bg-indigo-600 selection:text-white">
    <div class="flex min-h-screen items-center justify-center px-4 py-10 sm:px-6 lg:px-8">
        <div class="grid w-full max-w-4xl overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-2xl shadow-slate-900/10 lg:grid-cols-2">
            <div class="relative hidden flex-col justify-between overflow-hidden bg-gradient-to-br from-slate-900 via-slate-900 to-indigo-950 p-9 text-white lg:flex">
                <div class="pointer-events-none absolute -right-16 -top-20 h-56 w-56 rounded-full bg-indigo-500/20 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-20 -left-10 h-48 w-48 rounded-full bg-violet-500/20 blur-3xl"></div>

                <div class="relative">
                    <div class="flex items-center gap-3">
                        <span class="grid h-10 w-10 place-items-center rounded-xl bg-white/10 text-white ring-1 ring-inset ring-white/15">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09Z" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-sm font-semibold tracking-tight">SupportDesk</p>
                            <p class="text-[11px] font-medium uppercase tracking-wider text-indigo-300">Customer support</p>
                        </div>
                    </div>

                    <h2 class="mt-10 text-2xl font-semibold leading-tight tracking-tight">Support, organized.</h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-300">
                        Manage customers, track requests, and resolve tickets from one clear workspace built for support teams.
                    </p>

                    <ul class="mt-8 space-y-3 text-sm text-slate-300">
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-indigo-500/20 text-indigo-300">
                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                            </span>
                            Clear ticket tracking with status and priority
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-indigo-500/20 text-indigo-300">
                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                            </span>
                            Complete customer and request history in one place
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-indigo-500/20 text-indigo-300">
                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                            </span>
                            Resolution progress you can see at a glance
                        </li>
                    </ul>
                </div>

                <p class="relative text-xs text-slate-400">Built with Laravel and Tailwind CSS.</p>
            </div>

            <div class="p-7 sm:p-10">
                <div class="flex items-center gap-3 lg:hidden">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 text-white shadow-lg shadow-indigo-500/30">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09Z" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-sm font-semibold tracking-tight text-slate-900">SupportDesk</p>
                        <p class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Customer support</p>
                    </div>
                </div>

                <div class="mt-8 lg:mt-0">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-indigo-600">Team sign-in</p>
                    <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">Welcome back</h1>
                    <p class="mt-1 text-sm text-slate-500">Sign in to manage customers and support tickets.</p>
                </div>

                @if ($errors->any())
                    <div class="mt-6 flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-rose-500" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008ZM21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <p class="font-medium">{{ $errors->first() }}</p>
                    </div>
                @endif

                <form method="POST" action="/login" class="mt-6 space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="mb-1.5 block text-xs font-semibold text-slate-600">Email address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="you@company.com"
                               required autofocus autocomplete="email"
                               class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20">
                    </div>

                    <div>
                        <label for="password" class="mb-1.5 block text-xs font-semibold text-slate-600">Password</label>
                        <input id="password" type="password" name="password" placeholder="Enter your password"
                               required autocomplete="current-password"
                               class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20">
                    </div>

                    <button type="submit"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-indigo-600/20 transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Sign in
                    </button>
                </form>

                <p class="mt-6 text-center text-xs text-slate-400">
                    Authorised support staff only.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
