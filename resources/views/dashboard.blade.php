@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@php
    $user = auth()->user();
    $firstName = $user?->name ? explode(' ', trim($user->name))[0] : 'there';
    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
    $resolutionRate = $tickets > 0 ? (int) round($resolvedTickets / $tickets * 100) : 0;
    $openRate = $tickets > 0 ? (int) round($openTickets / $tickets * 100) : 0;
    $recentTickets = \App\Models\Ticket::with('customer')->latest()->take(5)->get();
@endphp

@section('content')
    <div class="space-y-6">
        <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-900 via-slate-900 to-indigo-950 px-6 py-7 text-white shadow-xl shadow-slate-900/10 sm:px-8">
            <div class="pointer-events-none absolute -right-20 -top-24 h-64 w-64 rounded-full bg-indigo-500/20 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 right-32 h-48 w-48 rounded-full bg-violet-500/20 blur-3xl"></div>

            <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-xl">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-indigo-300">Support overview</p>
                    <h2 class="mt-2 text-2xl font-semibold tracking-tight sm:text-3xl">{{ $greeting }}, {{ $firstName }}</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-300">
                        Here is what is happening across your support workspace today. Track new requests, follow up on open tickets, and keep customers updated.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <a href="/tickets"
                       class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-slate-900 shadow-sm transition hover:bg-slate-100">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                        </svg>
                        View tickets
                    </a>
                    <a href="/customers"
                       class="inline-flex items-center gap-2 rounded-xl border border-white/15 bg-white/5 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/10">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Add customer
                    </a>
                </div>
            </div>
        </section>

        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-stat-card label="Total customers" :value="$customers" hint="People you support" tone="indigo">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                </svg>
            </x-stat-card>

            <x-stat-card label="Total tickets" :value="$tickets" hint="All support requests" tone="sky">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                </svg>
            </x-stat-card>

            <x-stat-card label="Open tickets" :value="$openTickets" hint="{{ $openRate }}% awaiting action" tone="amber">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </x-stat-card>

            <x-stat-card label="Resolved tickets" :value="$resolvedTickets" hint="{{ $resolutionRate }}% resolution rate" tone="emerald">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </x-stat-card>
        </section>

        <section class="grid grid-cols-1 gap-6 xl:grid-cols-3">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm xl:col-span-2">
                <div class="flex items-center justify-between gap-4 border-b border-slate-100 px-5 py-4">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">Recent tickets</h3>
                        <p class="mt-0.5 text-xs text-slate-500">The five latest requests in your workspace.</p>
                    </div>
                    <a href="/tickets" class="inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 hover:text-indigo-700">
                        View all
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>

                @if ($recentTickets->isEmpty())
                    <div class="flex flex-col items-center justify-center px-6 py-14 text-center">
                        <span class="grid h-12 w-12 place-items-center rounded-2xl bg-slate-100 text-slate-400">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                            </svg>
                        </span>
                        <h4 class="mt-4 text-sm font-semibold text-slate-900">No tickets yet</h4>
                        <p class="mt-1 max-w-xs text-sm text-slate-500">Create your first support ticket to start tracking customer requests.</p>
                        <a href="/tickets" class="mt-4 inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                            Create a ticket
                        </a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-100 text-sm">
                            <thead>
                                <tr class="bg-slate-50/80 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                    <th scope="col" class="px-5 py-3">Ticket</th>
                                    <th scope="col" class="px-5 py-3">Customer</th>
                                    <th scope="col" class="px-5 py-3">Status</th>
                                    <th scope="col" class="px-5 py-3">Created</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($recentTickets as $ticket)
                                    <tr class="transition hover:bg-slate-50/70">
                                        <td class="max-w-[16rem] px-5 py-3.5">
                                            <p class="truncate font-medium text-slate-900">{{ $ticket->subject }}</p>
                                            <p class="mt-0.5 text-xs text-slate-400">#{{ $ticket->id }}</p>
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">
                                            {{ $ticket->customer?->name ?? 'Unknown' }}
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-3.5">
                                            <x-status-badge :status="$ticket->status" />
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-3.5 text-slate-500">
                                            {{ $ticket->created_at->format('d M Y') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <div class="space-y-6">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-slate-900">Resolution rate</h3>
                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">{{ $resolutionRate }}%</span>
                    </div>
                    <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">{{ $resolvedTickets }}<span class="text-base font-medium text-slate-400"> / {{ $tickets }}</span></p>
                    <p class="text-xs text-slate-500">Tickets resolved out of all tickets.</p>

                    <div class="mt-4 h-2 w-full overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-teal-400" style="width: {{ $resolutionRate }}%"></div>
                    </div>

                    <dl class="mt-4 grid grid-cols-2 gap-3 text-xs">
                        <div class="rounded-xl bg-slate-50 px-3 py-2.5">
                            <dt class="text-slate-500">Open</dt>
                            <dd class="mt-0.5 text-sm font-semibold text-slate-900">{{ $openTickets }}</dd>
                        </div>
                        <div class="rounded-xl bg-slate-50 px-3 py-2.5">
                            <dt class="text-slate-500">Resolved</dt>
                            <dd class="mt-0.5 text-sm font-semibold text-slate-900">{{ $resolvedTickets }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h3 class="text-sm font-semibold text-slate-900">Quick actions</h3>
                    <div class="mt-3 space-y-2">
                        <a href="/customers" class="group flex items-center justify-between rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-medium text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50/50 hover:text-indigo-700">
                            Add a new customer
                            <svg class="h-4 w-4 text-slate-400 transition group-hover:text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                        <a href="/tickets" class="group flex items-center justify-between rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-medium text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50/50 hover:text-indigo-700">
                            Create a support ticket
                            <svg class="h-4 w-4 text-slate-400 transition group-hover:text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    </div>
                </div>

                                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center gap-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                        <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09Z" />
                        </svg>
                        Ticket assistant
                    </div>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Need help with a reply? Open a ticket and use the optional assistant to draft a summary and suggested responses.
                    </p>
                    <a href="/tickets" class="mt-4 inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                        Go to tickets
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </section>
    </div>
@endsection
