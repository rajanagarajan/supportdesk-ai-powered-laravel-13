@extends('layouts.app')

@section('title', 'Customers')
@section('page-title', 'Customers')

@php
    $inputClass = 'w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20';
    $labelClass = 'mb-1.5 block text-xs font-semibold text-slate-600';
@endphp

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm text-slate-500">
                    Manage the people and companies you support.
                    <span class="ml-1 inline-flex items-center rounded-full bg-white px-2.5 py-1 text-xs font-semibold text-slate-600 ring-1 ring-inset ring-slate-200">{{ $customers->count() }} total</span>
                </p>
            </div>
            @if(auth()->user()->role !== 'demo')
                <button type="button" onclick="toggleRow('customer-create')"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-indigo-600/20 transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Add customer
                </button>
            @endif
        </div>
        @if(auth()->user()->role !== 'demo')
        <div id="customer-create" class="{{ $errors->any() ? '' : 'hidden' }}">
            <form method="POST" action="/customers" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                @csrf

                <div class="flex items-start justify-between gap-4 border-b border-slate-100 px-5 py-4">
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">New customer</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Add contact details so you can attach support tickets.</p>
                    </div>
                    <button type="button" onclick="toggleRow('customer-create')" aria-label="Close form"
                            class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="grid gap-4 px-5 py-5 sm:grid-cols-2">
                    <div>
                        <label for="new-customer-name" class="{{ $labelClass }}">Customer name</label>
                        <input id="new-customer-name" type="text" name="name" value="{{ old('name') }}" placeholder="Jane Cooper" required class="{{ $inputClass }}">
                    </div>
                    <div>
                        <label for="new-customer-email" class="{{ $labelClass }}">Email address</label>
                        <input id="new-customer-email" type="email" name="email" value="{{ old('email') }}" placeholder="jane@company.com" required class="{{ $inputClass }}">
                    </div>
                    <div>
                        <label for="new-customer-phone" class="{{ $labelClass }}">Phone number <span class="font-normal text-slate-400">(optional)</span></label>
                        <input id="new-customer-phone" type="text" name="phone" value="{{ old('phone') }}" placeholder="+1 555 010 2000" class="{{ $inputClass }}">
                    </div>
                    <div>
                        <label for="new-customer-company" class="{{ $labelClass }}">Company <span class="font-normal text-slate-400">(optional)</span></label>
                        <input id="new-customer-company" type="text" name="company" value="{{ old('company') }}" placeholder="Acme Inc." class="{{ $inputClass }}">
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-2 border-t border-slate-100 bg-slate-50/60 px-5 py-4 sm:flex-row sm:justify-end">
                    <button type="button" onclick="toggleRow('customer-create')"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Cancel
                    </button>
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                        Add customer
                    </button>
                </div>
            </form>
        </div>
        @endif
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between gap-4 border-b border-slate-100 px-5 py-4">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Customer directory</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Every customer record in your workspace.</p>
                </div>
                <span class="hidden rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600 sm:inline-flex">{{ $customers->count() }} customers</span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead>
                        <tr class="bg-slate-50/80 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            <th scope="col" class="px-5 py-3">Customer</th>
                            <th scope="col" class="px-5 py-3">Phone</th>
                            <th scope="col" class="px-5 py-3">Company</th>
                            <th scope="col" class="px-5 py-3">Added</th>
                            <th scope="col" class="px-5 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($customers as $customer)
                            @php
                                $initials = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($customer->name, 0, 2));
                            @endphp

                            <tr class="transition hover:bg-slate-50/70">
                                <td class="whitespace-nowrap px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-indigo-50 text-xs font-semibold text-indigo-700">
                                            {{ $initials }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="truncate font-medium text-slate-900">{{ $customer->name }}</p>
                                            <p class="truncate text-xs text-slate-500">{{ $customer->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $customer->phone ?: '—' }}</td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $customer->company ?: '—' }}</td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-slate-500">{{ $customer->created_at?->format('d M Y') ?? '—' }}</td>
                                <td class="whitespace-nowrap px-5 py-3.5">
                                    @if(auth()->user()->role !== 'demo')
                                        <div class="flex items-center justify-end gap-2">
                                            <button type="button" onclick="toggleRow('edit-{{ $customer->id }}')"
                                                    class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" />
                                                </svg>
                                                Edit
                                            </button>

                                            <form method="POST" action="/customers/{{ $customer->id }}"
                                                onsubmit="return confirm('Are you sure you want to delete this customer and all related tickets?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="inline-flex items-center gap-1.5 rounded-lg border border-transparent px-2.5 py-1.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-50">
                                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                    </svg>
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                            @if(auth()->user()->role !== 'demo')
                                <tr id="edit-{{ $customer->id }}" class="hidden bg-slate-50/70">
                                    <td colspan="5" class="px-5 py-4">
                                        <form method="POST" action="/customers/{{ $customer->id }}" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                                            @csrf
                                            @method('PUT')

                                            <div class="flex items-center justify-between gap-3">
                                                <h3 class="text-sm font-semibold text-slate-900">Edit customer <span class="font-normal text-slate-400">#{{ $customer->id }}</span></h3>
                                                <button type="button" onclick="toggleRow('edit-{{ $customer->id }}')" aria-label="Close editor"
                                                        class="rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                                    </svg>
                                                </button>
                                            </div>

                                            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                                <div>
                                                    <label for="edit-name-{{ $customer->id }}" class="{{ $labelClass }}">Name</label>
                                                    <input id="edit-name-{{ $customer->id }}" type="text" name="name" value="{{ $customer->name }}" required class="{{ $inputClass }}">
                                                </div>
                                                <div>
                                                    <label for="edit-email-{{ $customer->id }}" class="{{ $labelClass }}">Email</label>
                                                    <input id="edit-email-{{ $customer->id }}" type="email" name="email" value="{{ $customer->email }}" required class="{{ $inputClass }}">
                                                </div>
                                                <div>
                                                    <label for="edit-phone-{{ $customer->id }}" class="{{ $labelClass }}">Phone</label>
                                                    <input id="edit-phone-{{ $customer->id }}" type="text" name="phone" value="{{ $customer->phone }}" class="{{ $inputClass }}">
                                                </div>
                                                <div>
                                                    <label for="edit-company-{{ $customer->id }}" class="{{ $labelClass }}">Company</label>
                                                    <input id="edit-company-{{ $customer->id }}" type="text" name="company" value="{{ $customer->company }}" class="{{ $inputClass }}">
                                                </div>
                                            </div>

                                            <div class="mt-4 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                                                <button type="button" onclick="toggleRow('edit-{{ $customer->id }}')"
                                                        class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                                                    Cancel
                                                </button>
                                                <button type="submit"
                                                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                                                    Save changes
                                                </button>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-14">
                                    <div class="flex flex-col items-center text-center">
                                        <span class="grid h-12 w-12 place-items-center rounded-2xl bg-slate-100 text-slate-400">
                                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
                                            </svg>
                                        </span>
                                        <h3 class="mt-4 text-sm font-semibold text-slate-900">No customers yet</h3>
                                        <p class="mt-1 max-w-sm text-sm text-slate-500">Add your first customer to start attaching support tickets and tracking conversations.</p>
                                        <button type="button" onclick="toggleRow('customer-create')"
                                                class="mt-4 inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                            </svg>
                                            Add your first customer
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
