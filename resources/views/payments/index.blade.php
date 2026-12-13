<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight">
                {{ __('Payments') }}
            </h2>
            <a href="{{ route('payments.create') }}"
                class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                New Payment
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Payment Statistics -->
            <div class="bg-white overflow-hidden shadow-sm rounded-lg mb-6">
                <div class="p-4 sm:p-6 bg-white border-b border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Total Pending -->
                        <div class="bg-yellow-50 rounded-lg p-4">
                            <h3 class="text-lg font-medium text-yellow-800">Total Pending</h3>
                            <p class="mt-2 text-3xl font-bold text-yellow-900">{{ number_format($stats['total_pending'] ?? 0, 2) }}</p>
                        </div>

                        <!-- Total Received -->
                        <div class="bg-green-50 rounded-lg p-4">
                            <h3 class="text-lg font-medium text-green-800">Total Received</h3>
                            <p class="mt-2 text-3xl font-bold text-green-900">{{ number_format($stats['total_received'] ?? 0, 2) }}</p>
                        </div>

                        <!-- Today's Received -->
                        <div class="bg-blue-50 rounded-lg p-4">
                            <h3 class="text-lg font-medium text-blue-800">Today's Received</h3>
                            <p class="mt-2 text-3xl font-bold text-blue-900">{{ number_format($stats['today_received'] ?? 0, 2) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white overflow-hidden shadow-sm rounded-lg mb-6">
                <div class="p-4 sm:p-6 bg-white border-b border-gray-200">
                    <form method="GET" action="{{ route('payments.index') }}" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 items-end">
                        <!-- Payment Status Filter -->
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700">Payment Status</label>
                            <select name="status" id="status"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <option value="">All Status</option>
                                <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Unpaid</option>
                                <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Paid</option>
                            </select>
                        </div>

                        <!-- Payment Method Filter -->
                        <div>
                            <label for="method" class="block text-sm font-medium text-gray-700">Payment Method</label>
                            <select name="method" id="method"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <option value="">All Methods</option>
                                <option value="cash" {{ request('method') === 'cash' ? 'selected' : '' }}>Cash</option>
                                <option value="upi" {{ request('method') === 'upi' ? 'selected' : '' }}>UPI</option>
                                <option value="card" {{ request('method') === 'card' ? 'selected' : '' }}>Card</option>
                            </select>
                        </div>

                        <!-- Date Range Filter -->
                        <div>
                            <label for="from_date" class="block text-sm font-medium text-gray-700">Start Date</label>
                            <input type="date" name="from_date" id="from_date" value="{{ request('from_date') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        </div>

                        <div>
                            <label for="to_date" class="block text-sm font-medium text-gray-700">End Date</label>
                            <input type="date" name="to_date" id="to_date" value="{{ request('to_date') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        </div>

                        <!-- Search Button -->
                        <div class="sm:col-span-2 xl:col-span-4 flex justify-end">
                            <button type="submit"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                Search
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Payments List -->
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-4 sm:p-6 bg-white border-b border-gray-200">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col"
                                        class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Date
                                    </th>
                                    <th scope="col"
                                        class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Patient
                                    </th>
                                    <th scope="col"
                                        class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Visit Date
                                    </th>
                                    <th scope="col"
                                        class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Total Amount
                                    </th>
                                    <th scope="col"
                                        class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Amount Paid
                                    </th>
                                    <th scope="col"
                                        class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Balance
                                    </th>
                                    <th scope="col"
                                        class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Method
                                    </th>
                                    <th scope="col"
                                        class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Status
                                    </th>
                                    <th scope="col"
                                        class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($payments as $payment)
                                    <tr>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-900">
                                            {{ $payment->created_at->format('M d, Y') }}
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $payment->visit->patient->name }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                {{ $payment->visit->patient->contact }}
                                            </div>
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-500">
                                            {{ $payment->visit->created_at->format('M d, Y') }}
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-900">
                                            {{ number_format($payment->total_charge, 2) }}
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-green-600 font-medium">
                                            ₹{{ number_format($payment->amount_paid, 2) }}
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-red-600 font-medium">
                                            {{ number_format($payment->total_charge - $payment->amount_paid, 2) }}
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                                {{ ucfirst($payment->payment_method) }}
                                            </span>
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap">
                                            @if($payment->amount_paid >= $payment->total_charge)
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                    Completed
                                                </span>
                                            @elseif($payment->amount_paid > 0)
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                    Partial
                                                </span>
                                            @else
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                    Pending
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm font-medium">
                                            <div class="flex space-x-3">
                                                <a href="{{ route('payments.show', $payment) }}"
                                                    class="text-indigo-600 hover:text-indigo-900">View</a>
                                                @if($payment->amount_paid < $payment->total_charge)
                                                    <a href="{{ route('payments.edit', $payment) }}"
                                                        class="text-blue-600 hover:text-blue-900">Update</a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-500 text-center">
                                            No payments found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $payments->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>