<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Customer Statements') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded p-6">
                @if($customers->count())
                    <table class="w-full text-sm border border-gray-300">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border px-4 py-2">Name</th>
                                <th class="border px-4 py-2">Email</th>
                                <th class="border px-4 py-2">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customers as $customer)
                                <tr>
                                    <td class="border px-4 py-2">{{ $customer->name }}</td>
                                    <td class="border px-4 py-2">{{ $customer->email }}</td>
                                    <td class="border px-4 py-2 text-center">
                                        <a href="{{ url('/customers/' . $customer->id . '/statement') }}"
                                           class="text-blue-600 hover:underline" target="_blank">
                                           📄 Download Statement
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-gray-600">No customers found.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
