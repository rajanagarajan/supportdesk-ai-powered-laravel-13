@extends('layouts.app')

@section('title', 'Tickets')
@section('page-title', 'Support tickets')

@php
    $inputClass = 'w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20';
    $labelClass = 'mb-1.5 block text-xs font-semibold text-slate-600';
    $customerOptions = \App\Models\Customer::orderBy('name')->get();
    $statusCounts = $tickets->countBy('status');
@endphp

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center rounded-full bg-white px-2.5 py-1 text-xs font-semibold text-slate-600 ring-1 ring-inset ring-slate-200">{{ $tickets->count() }} total</span>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">
                    <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                    {{ $statusCounts['open'] ?? 0 }} open
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-sky-50 px-2.5 py-1 text-xs font-semibold text-sky-700 ring-1 ring-inset ring-sky-200">
                    <span class="h-1.5 w-1.5 rounded-full bg-sky-500"></span>
                    {{ $statusCounts['in_progress'] ?? 0 }} in progress
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    {{ $statusCounts['resolved'] ?? 0 }} resolved
                </span>
            </div>
            @if(auth()->user()->role !== 'demo')
                <button type="button" onclick="toggleRow('ticket-create')"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-indigo-600/20 transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Create ticket
                </button>
            @endif
        </div>
        @if(auth()->user()->role !== 'demo')
            <div id="ticket-create" class="{{ $errors->any() ? '' : 'hidden' }}">
                <form method="POST" action="/tickets" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    @csrf

                    <div class="flex items-start justify-between gap-4 border-b border-slate-100 px-5 py-4">
                        <div>
                            <h2 class="text-sm font-semibold text-slate-900">New support ticket</h2>
                            <p class="mt-0.5 text-xs text-slate-500">Capture the issue details so your team can follow up and resolve it quickly.</p>
                        </div>
                        <button type="button" onclick="toggleRow('ticket-create')" aria-label="Close form"
                                class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="grid gap-4 px-5 py-5 sm:grid-cols-2">
                        <div>
                            <label for="new-ticket-customer" class="{{ $labelClass }}">Customer</label>
                            <select id="new-ticket-customer" name="customer_id" required class="{{ $inputClass }}">
                                <option value="">Select a customer</option>
                                @foreach ($customerOptions as $customer)
                                    <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>{{ $customer->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="new-ticket-subject" class="{{ $labelClass }}">Subject</label>
                            <input id="new-ticket-subject" type="text" name="subject" value="{{ old('subject') }}" placeholder="Short summary of the issue" required class="{{ $inputClass }}">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="new-ticket-description" class="{{ $labelClass }}">Description</label>
                            <textarea id="new-ticket-description" name="description" rows="4" placeholder="Describe the customer's issue in detail..." required class="{{ $inputClass }}">{{ old('description') }}</textarea>
                        </div>

                        <div>
                            <label for="new-ticket-priority" class="{{ $labelClass }}">Priority</label>
                            <select id="new-ticket-priority" name="priority" required class="{{ $inputClass }}">
                                <option value="low" @selected(old('priority') === 'low')>Low</option>
                                <option value="medium" @selected(old('priority', 'medium') === 'medium')>Medium</option>
                                <option value="high" @selected(old('priority') === 'high')>High</option>
                            </select>
                        </div>
                        <div>
                            <label for="new-ticket-status" class="{{ $labelClass }}">Status</label>
                            <select id="new-ticket-status" name="status" required class="{{ $inputClass }}">
                                <option value="open" @selected(old('status', 'open') === 'open')>Open</option>
                                <option value="in_progress" @selected(old('status') === 'in_progress')>In progress</option>
                                <option value="resolved" @selected(old('status') === 'resolved')>Resolved</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex flex-col-reverse gap-2 border-t border-slate-100 bg-slate-50/60 px-5 py-4 sm:flex-row sm:justify-end">
                        <button type="button" onclick="toggleRow('ticket-create')"
                                class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                            Cancel
                        </button>
                        <button type="submit"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                            Create ticket
                        </button>
                    </div>
                </form>
            </div>
        @endif

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-2 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">All tickets</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Use the <span class="font-medium text-slate-700">Assistant</span> action on a ticket for an optional summary and reply drafts.</p>
                </div>
                <span class="hidden rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600 sm:inline-flex">{{ $tickets->count() }} tickets</span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead>
                        <tr class="bg-slate-50/80 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            <th scope="col" class="px-5 py-3">ID</th>
                            <th scope="col" class="px-5 py-3">Customer</th>
                            <th scope="col" class="px-5 py-3">Subject</th>
                            <th scope="col" class="px-5 py-3">Priority</th>
                            <th scope="col" class="px-5 py-3">Status</th>
                            <th scope="col" class="px-5 py-3">Created</th>
                            <th scope="col" class="px-5 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($tickets as $ticket)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="whitespace-nowrap px-5 py-3.5 font-mono text-xs text-slate-400">#{{ $ticket->id }}</td>
                                <td class="whitespace-nowrap px-5 py-3.5">
                                    <div class="flex items-center gap-2.5">
                                        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-slate-100 text-[11px] font-semibold text-slate-600">
                                            {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($ticket->customer?->name ?? '?', 0, 2)) }}
                                        </span>
                                        <span class="font-medium text-slate-700">{{ $ticket->customer?->name ?? 'Unknown' }}</span>
                                    </div>
                                </td>
                                <td class="max-w-[18rem] px-5 py-3.5">
                                    <p class="truncate font-medium text-slate-900" title="{{ $ticket->subject }}">{{ $ticket->subject }}</p>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5">
                                    <x-priority-badge :priority="$ticket->priority" />
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5">
                                    <x-status-badge :status="$ticket->status" />
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-slate-500">{{ $ticket->created_at->format('d M Y') }}</td>
                                <td class="whitespace-nowrap px-5 py-3.5">
                                    <div class="flex items-center justify-end gap-2">
                                        <button type="button" onclick="ticketAssistant({{ $ticket->id }})"
                                                class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2" title="Generate a summary and reply drafts">
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09Z" />
                                            </svg>
                                            Assistant
                                        </button>
                                        @if(auth()->user()->role !== 'demo')
                                            <button type="button" onclick="toggleRow('edit-ticket-{{ $ticket->id }}')"
                                                    class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" />
                                                </svg>
                                                Edit
                                            </button>

                                            <form method="POST" action="/tickets/{{ $ticket->id }}"
                                                onsubmit="return confirm('Delete this ticket?')">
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
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @if(auth()->user()->role !== 'demo')
                                <tr id="edit-ticket-{{ $ticket->id }}" class="hidden bg-slate-50/70">
                                    <td colspan="7" class="px-5 py-4">
                                        <form method="POST" action="/tickets/{{ $ticket->id }}" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                                            @csrf
                                            @method('PUT')

                                            <div class="flex items-center justify-between gap-3">
                                                <h3 class="text-sm font-semibold text-slate-900">Edit ticket <span class="font-normal text-slate-400">#{{ $ticket->id }}</span></h3>
                                                <button type="button" onclick="toggleRow('edit-ticket-{{ $ticket->id }}')" aria-label="Close editor"
                                                        class="rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                                    </svg>
                                                </button>
                                            </div>

                                            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                                <div>
                                                    <label for="edit-customer-{{ $ticket->id }}" class="{{ $labelClass }}">Customer</label>
                                                    <select id="edit-customer-{{ $ticket->id }}" name="customer_id" required class="{{ $inputClass }}">
                                                        @foreach ($customerOptions as $customer)
                                                            <option value="{{ $customer->id }}" @selected($ticket->customer_id == $customer->id)>{{ $customer->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div>
                                                    <label for="edit-subject-{{ $ticket->id }}" class="{{ $labelClass }}">Subject</label>
                                                    <input id="edit-subject-{{ $ticket->id }}" type="text" name="subject" value="{{ $ticket->subject }}" required class="{{ $inputClass }}">
                                                </div>

                                                <div class="sm:col-span-2">
                                                    <label for="edit-description-{{ $ticket->id }}" class="{{ $labelClass }}">Description</label>
                                                    <textarea id="edit-description-{{ $ticket->id }}" name="description" rows="3" required class="{{ $inputClass }}">{{ $ticket->description }}</textarea>
                                                </div>

                                                <div>
                                                    <label for="edit-priority-{{ $ticket->id }}" class="{{ $labelClass }}">Priority</label>
                                                    <select id="edit-priority-{{ $ticket->id }}" name="priority" class="{{ $inputClass }}">
                                                        <option value="low" @selected($ticket->priority === 'low')>Low</option>
                                                        <option value="medium" @selected($ticket->priority === 'medium')>Medium</option>
                                                        <option value="high" @selected($ticket->priority === 'high')>High</option>
                                                    </select>
                                                </div>
                                                <div>
                                                    <label for="edit-status-{{ $ticket->id }}" class="{{ $labelClass }}">Status</label>
                                                    <select id="edit-status-{{ $ticket->id }}" name="status" class="{{ $inputClass }}">
                                                        <option value="open" @selected($ticket->status === 'open')>Open</option>
                                                        <option value="in_progress" @selected($ticket->status === 'in_progress')>In progress</option>
                                                        <option value="resolved" @selected($ticket->status === 'resolved')>Resolved</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="mt-4 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                                                <button type="button" onclick="toggleRow('edit-ticket-{{ $ticket->id }}')"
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
                            <tr id="assistant-row-{{ $ticket->id }}" style="display:none;">
                                <td colspan="7" class="bg-slate-50/60 p-0">
                                    <div id="assistant-panel-{{ $ticket->id }}" class="m-4 rounded-2xl border border-indigo-100 bg-gradient-to-br from-indigo-50/70 via-white to-violet-50/50 p-5 shadow-sm"></div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-14">
                                    <div class="flex flex-col items-center text-center">
                                        <span class="grid h-12 w-12 place-items-center rounded-2xl bg-slate-100 text-slate-400">
                                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                                            </svg>
                                        </span>
                                        <h3 class="mt-4 text-sm font-semibold text-slate-900">No tickets yet</h3>
                                        <p class="mt-1 max-w-sm text-sm text-slate-500">Create your first ticket to start tracking and resolving customer requests.</p>
                                        <button type="button" onclick="toggleRow('ticket-create')"
                                                class="mt-4 inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                            </svg>
                                            Create your first ticket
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

@push('scripts')
    <script>
    (function () {
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
        const pending = new Set();

        function el(tag, className, text) {
            const node = document.createElement(tag);
            if (className) node.className = className;
            if (text !== undefined) node.textContent = text;
            return node;
        }

        function statusMessage(text, tone) {
            const isError = tone === 'error';
            const wrap = el('div', 'flex items-start gap-3 rounded-xl border px-4 py-3 text-sm '
                + (isError ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-slate-200 bg-white text-slate-600'));
            const dot = el('span', 'mt-1.5 h-2 w-2 shrink-0 rounded-full ' + (isError ? 'bg-rose-500' : 'bg-indigo-500'));
            const message = el('p', 'font-medium', text);
            wrap.append(dot, message);
            return wrap;
        }

        function loader() {
            const wrap = el('div', 'flex items-center gap-3 text-sm font-medium text-slate-600');
            const spinner = el('span', 'h-4 w-4 animate-spin rounded-full border-2 border-indigo-200 border-t-indigo-600');
            wrap.append(spinner, el('span', '', 'Preparing ticket summary...'));
            return wrap;
        }

        window.ticketAssistant = async function (id, refresh = false) {
            const row = document.getElementById('assistant-row-' + id);
            const panel = document.getElementById('assistant-panel-' + id);
            if (!row || !panel || pending.has(id)) return;

            row.style.display = 'table-row';
            pending.add(id);
            panel.replaceChildren(loader());

            try {
                const res = await fetch(`/tickets/${id}/ai`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                    body: JSON.stringify({ refresh: refresh }),
                });

                const data = await res.json().catch(() => ({}));

                if (!res.ok) {
                    panel.replaceChildren(statusMessage(data.error || data.message || 'The ticket assistant is unavailable right now.', 'error'));
                    return;
                }

                render(panel, id, data);
            } catch (e) {
                panel.replaceChildren(statusMessage('Network error. Please try again.', 'error'));
            } finally {
                pending.delete(id);
            }
        };

        function render(panel, id, data) {
            const frag = document.createDocumentFragment();

            const header = el('div', 'flex flex-wrap items-center justify-between gap-2');
            const titleWrap = el('div', 'flex items-center gap-2');
            const badge = el('span', 'grid h-7 w-7 place-items-center rounded-lg bg-indigo-50 text-sm text-indigo-600 ring-1 ring-inset ring-indigo-100', '✦');
            titleWrap.append(badge, el('h3', 'text-sm font-semibold text-slate-900', 'Ticket summary'));
            header.append(titleWrap);

            if (data.sentiment) {
                header.append(el('span', 'inline-flex items-center gap-1.5 rounded-full bg-white px-2.5 py-1 text-xs font-medium text-slate-600 ring-1 ring-inset ring-slate-200', 'Sentiment: ' + data.sentiment));
            }
            frag.append(header);

            frag.append(el('p', 'mt-3 text-sm leading-relaxed text-slate-700', data.summary || ''));

            if (Array.isArray(data.key_points) && data.key_points.length) {
                frag.append(el('p', 'mt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-400', 'Key points'));

                const list = el('ul', 'mt-2 grid gap-1.5 sm:grid-cols-2');
                data.key_points.forEach(function (point) {
                    const item = el('li', 'flex items-start gap-2 text-sm text-slate-600');
                    item.append(
                        el('span', 'mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-indigo-400'),
                        el('span', '', point)
                    );
                    list.append(item);
                });
                frag.append(list);
            }

            if (data.suggested_priority) {
                const priority = String(data.suggested_priority).toLowerCase();
                const tone = priority === 'high'
                    ? 'bg-rose-50 text-rose-700 ring-rose-200'
                    : priority === 'medium'
                        ? 'bg-orange-50 text-orange-700 ring-orange-200'
                        : 'bg-slate-100 text-slate-600 ring-slate-200';

                const meta = el('div', 'mt-4 flex flex-wrap items-center gap-2');
                meta.append(el('span', 'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset ' + tone, 'Suggested priority: ' + data.suggested_priority));
                frag.append(meta);
            }

            frag.append(el('p', 'mt-5 text-[11px] font-semibold uppercase tracking-wider text-slate-400', 'Suggested replies'));

            const replies = Array.isArray(data.suggested_replies) ? data.suggested_replies : [];
            if (!replies.length) {
                frag.append(el('p', 'mt-2 text-sm text-slate-500', 'No suggested replies were generated.'));
            } else {
                const grid = el('div', 'mt-2 grid gap-3 md:grid-cols-2');

                replies.forEach(function (reply) {
                    const card = el('div', 'flex flex-col rounded-xl border border-slate-200 bg-white p-4 shadow-sm');

                    const tone = el('span', 'inline-flex w-fit items-center rounded-full bg-indigo-50 px-2 py-0.5 text-[11px] font-semibold uppercase tracking-wide text-indigo-700', reply.tone || 'professional');
                    card.append(tone);

                    const text = el('textarea', 'mt-3 w-full flex-1 resize-none rounded-lg border border-slate-200 bg-slate-50 p-3 text-sm leading-relaxed text-slate-700 outline-none focus:border-indigo-300 focus:ring-2 focus:ring-indigo-500/10');
                    text.readOnly = true;
                    text.rows = 5;
                    text.value = reply.text || '';
                    card.append(text);

                    const actions = el('div', 'mt-3 flex justify-end');
                    const copy = el('button', 'inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700');
                    copy.type = 'button';
                    const copyLabel = el('span', '', 'Copy');
                    copy.append(copyLabel);

                    copy.addEventListener('click', async function () {
                        try {
                            await navigator.clipboard.writeText(text.value);
                            copyLabel.textContent = 'Copied';
                            setTimeout(function () { copyLabel.textContent = 'Copy'; }, 1500);
                        } catch (e) {
                            text.select();
                        }
                    });

                    actions.append(copy);
                    card.append(actions);
                    grid.append(card);
                });

                frag.append(grid);
            }

            const actions = el('div', 'mt-4 flex flex-wrap items-center gap-3 border-t border-slate-200/80 pt-4');
            const regen = el('button', 'inline-flex items-center gap-1.5 rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-slate-700');
            regen.type = 'button';
            regen.textContent = 'Regenerate';
            regen.addEventListener('click', function () { window.ticketAssistant(id, true); });
            actions.append(regen);

            if (data.cached) {
                actions.append(el('span', 'text-xs text-slate-500', 'Cached result — regenerate to refresh.'));
            }

            frag.append(actions);
            panel.replaceChildren(frag);
        }
    })();
    </script>
@endpush
