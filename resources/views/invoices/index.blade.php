<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('All Invoices') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded p-6">

                {{-- flash messages --}}
                @if (session('status'))
                    <div class="mb-4 rounded bg-green-50 text-green-800 px-3 py-2 border border-green-200">
                        {{ session('status') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="mb-4 rounded bg-red-50 text-red-800 px-3 py-2 border border-red-200">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- SEARCH (top row) --}}
                <form method="GET" action="{{ route('invoices.index') }}" class="mb-6">
                    <div class="relative">
                        <svg viewBox="0 0 24 24"
                             class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                            <path d="M21 21l-4.35-4.35m1.6-4.15a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"
                                  fill="none" stroke="currentColor" stroke-width="2"/>
                        </svg>
                        <input
                            type="text"
                            name="q"
                            value="{{ $q ?? '' }}"
                            placeholder="Search invoices or customers…"
                            class="w-full rounded-lg border border-gray-300 pl-10 pr-4 py-2
                                   focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        />
                    </div>

                    {{-- CONTROLS (second row) --}}
                    <div class="mt-3 flex flex-wrap items-center gap-3">
                        {{-- Per-page selector (fixed look; matches inputs/buttons) --}}
                        <div class="relative">
                            <select name="per_page"
                                    class="h-10 pr-9 pl-3 rounded-lg border border-gray-300 bg-white text-gray-800
                                           leading-5 appearance-none shadow-sm
                                           focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                    onchange="this.form.submit()">
                                @foreach([10,25,50,100] as $size)
                                    <option value="{{ $size }}"
                                      @selected((int)request('per_page', $perPage ?? 10) === $size)>
                                        {{ $size }}/page
                                    </option>
                                @endforeach
                            </select>
                            {{-- custom arrow --}}
                            <svg class="pointer-events-none w-4 h-4 absolute right-3 top-1/2 -translate-y-1/2 text-gray-500"
                                 viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd"
                                      d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z"
                                      clip-rule="evenodd" />
                            </svg>
                        </div>

                        <button type="submit"
                                class="h-10 px-4 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">
                            Search
                        </button>

                        @if(!empty($q ?? ''))
                            <a href="{{ route('invoices.index', ['per_page' => request('per_page', 10)]) }}"
                               class="h-10 px-4 rounded-lg bg-gray-200 text-gray-800 hover:bg-gray-300 inline-flex items-center">
                                Clear
                            </a>
                        @endif>
                    </div>

                    {{-- Result summary --}}
                    @if($invoices->total())
                        <p class="mt-2 text-sm text-gray-600">
                            Showing
                            <span class="font-medium">{{ $invoices->firstItem() }}</span>–<span class="font-medium">{{ $invoices->lastItem() }}</span>
                            of
                            <span class="font-medium">{{ $invoices->total() }}</span>
                            result{{ $invoices->total() === 1 ? '' : 's' }}.
                        </p>
                    @elseif(!empty($q ?? ''))
                        <p class="mt-2 text-sm text-gray-600">
                            No results for “{{ $q }}”.
                        </p>
                    @endif
                </form>

                @if($invoices->total())
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm border border-gray-300">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="border px-4 py-2 text-left">Invoice #</th>
                                    <th class="border px-4 py-2 text-left">Customer</th>
                                    <th class="border px-4 py-2 text-left">Date</th>
                                    <th class="border px-4 py-2 text-right">Amount</th>
                                    <th class="border px-4 py-2 text-center">Invoice PDF</th>
                                    <th class="border px-4 py-2 text-center">Statement</th>
                                    <th class="border px-4 py-2 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($invoices as $invoice)
                                    <tr class="hover:bg-gray-50">
                                        <td class="border px-4 py-2">{{ $invoice->id }}</td>
                                        <td class="border px-4 py-2">{{ optional($invoice->customer)->name ?? '—' }}</td>
                                        <td class="border px-4 py-2">
                                            {{ \Illuminate\Support\Str::of($invoice->invoice_date)->replace(' 00:00:00','') }}
                                        </td>
                                        <td class="border px-4 py-2 text-right">
                                            R {{ number_format($invoice->total_amount ?? $invoice->amount, 2) }}
                                        </td>
                                        <td class="border px-4 py-2 text-center">
                                            <a href="{{ route('invoice.pdf', $invoice->id) }}"
                                               class="text-blue-600 hover:underline" target="_blank">
                                                📥 Download PDF
                                            </a>
                                        </td>
                                        <td class="border px-4 py-2 text-center">
                                            @if(optional($invoice->customer)->id)
                                                <a href="{{ url('/customers/' . $invoice->customer->id . '/statement') }}"
                                                   class="text-purple-600 hover:underline" target="_blank">
                                                    🧾 Statement
                                                </a>
                                            @else
                                                <span class="text-gray-400">—</span>
                                            @endif
                                        </td>
                                        <td class="border px-4 py-2 text-center">
                                            @can('invoice.delete')
                                                <form method="POST"
                                                      action="{{ route('invoices.destroy', $invoice) }}"
                                                      onsubmit="return confirm('Delete invoice #{{ $invoice->id }}? This cannot be undone.');"
                                                      class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:underline">
                                                        🗑 Delete
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-gray-400">—</span>
                                            @endcan
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- pagination --}}
                    <div class="mt-4">
                        {{ $invoices->onEachSide(1)->links() }}
                    </div>
                @else
                    <p class="text-gray-600">No invoices found.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
