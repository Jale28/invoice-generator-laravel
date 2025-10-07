<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 text-center">
                    <p class="mb-6">You're logged in! 🎉</p>

                    <div class="flex flex-col sm:flex-row justify-center gap-4 mb-8">
                        <a href="{{ route('upload.form') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-md hover:bg-indigo-700 transition">
                            📤 Upload File
                        </a>

                        <a href="{{ route('uploaded.files') }}" class="bg-green-600 text-white px-6 py-3 rounded-md hover:bg-green-700 transition">
                            📁 View Uploaded Files
                        </a>
                    </div>

                    <!-- 📄 Invoices Table -->
                    <div class="text-left mt-10">
                        <h3 class="text-lg font-semibold mb-4">📄 Generated Invoices</h3>

                        @if($invoices->count())
                            <table class="w-full border border-gray-300 text-sm">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="border border-gray-300 px-4 py-2">Invoice ID</th>
                                        <th class="border border-gray-300 px-4 py-2">Customer</th>
                                        <th class="border border-gray-300 px-4 py-2">Date</th>
                                        <th class="border border-gray-300 px-4 py-2">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($invoices as $invoice)
                                        <tr>
                                            <td class="border border-gray-300 px-4 py-2 text-center">{{ $invoice->id }}</td>
                                            <td class="border border-gray-300 px-4 py-2">{{ $invoice->customer->name }}</td>
                                            <td class="border border-gray-300 px-4 py-2">{{ $invoice->invoice_date }}</td>
                                            <td class="border border-gray-300 px-4 py-2 text-center">
                                                <a href="{{ route('invoice.pdf', $invoice->id) }}" target="_blank" class="text-blue-600 hover:underline">
                                                    📥 Download PDF
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <p class="text-gray-500 mt-4">No invoices available yet.</p>
                        @endif
                    </div>
                    <!-- End Invoice Section -->

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
