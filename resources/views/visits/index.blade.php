<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight">
                {{ __('Patient Visits') }}
            </h2>
            <a href="{{ route('visits.create') }}"
                class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                New Visit
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filters -->
            <div class="bg-white overflow-hidden shadow-sm rounded-lg mb-6">
                <div class="p-4 sm:p-6 bg-white border-b border-gray-200">
                    <form action="{{ route('visits.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4 items-end">
                        <!-- Date Range -->
                        <div class="flex-1">
                            <label for="date_from" class="block text-sm font-medium text-gray-700">Date From</label>
                            <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}"
                                class="mt-1 block w-full min-h-[40px] px-3 py-2 text-sm border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:outline-none transition-colors duration-200">
                        </div>
                        <div class="flex-1">
                            <label for="date_to" class="block text-sm font-medium text-gray-700">Date To</label>
                            <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}"
                                class="mt-1 block w-full min-h-[40px] px-3 py-2 text-sm border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:outline-none transition-colors duration-200">
                        </div>

                        <!-- Treatment Types -->
                        <div class="flex-1">
                            <label for="treatment_type" class="block text-sm font-medium text-gray-700">Treatment Type</label>
                            <select name="treatment_type" id="treatment_type"
                                class="mt-1 block w-full min-h-[40px] px-3 py-2 text-sm border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:outline-none transition-colors duration-200">
                                <option value="">All Types</option>
                                <option value="homeopathy" {{ request('treatment_type') === 'homeopathy' ? 'selected' : '' }}>Homeopathy</option>
                                <option value="phlebotomy" {{ request('treatment_type') === 'phlebotomy' ? 'selected' : '' }}>Phlebotomy</option>
                                <option value="bottle" {{ request('treatment_type') === 'bottle' ? 'selected' : '' }}>Bottle</option>
                            </select>
                        </div>

                        <!-- Search -->
                        <div class="flex-1">
                            <label for="search" class="block text-sm font-medium text-gray-700">Search Patient</label>
                            <input type="text" name="search" id="search" value="{{ request('search') }}"
                                placeholder="Name or Contact"
                                class="mt-1 block w-full min-h-[40px] px-3 py-2 text-sm border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:outline-none transition-colors duration-200">
                        </div>

                        <!-- Filter Button -->
                        <div class="flex items-end">
                            <button type="submit"
                                class="w-full xl:w-auto bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Filter
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Visits Table -->
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-4 sm:p-6 bg-white border-b border-gray-200">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Date
                                    </th>
                                    <th scope="col" class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Patient
                                    </th>
                                    <th scope="col" class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Description
                                    </th>
                                    <th scope="col" class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Treatment
                                    </th>
                                    <th scope="col" class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Payment Status
                                    </th>
                                    <th scope="col" class="px-3 py-3 sm:px-6 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($visits as $visit)
                                    <tr>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-900">
                                            {{ $visit->visit_date->format('M d, Y') }}
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $visit->patient->name }}
                                                </div>
                                                <div class="ml-4 text-sm text-gray-500">
                                                    {{ $visit->patient->contact }}
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 text-sm text-gray-500">
                                            {{ Str::limit($visit->illness_description, 50) }}
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap">
                                            <div class="space-y-1">
                                                @if($visit->is_homeopathy)
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Homeopathy</span>
                                                @endif
                                                @if($visit->is_phlebotomy)
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">Phlebotomy</span>
                                                @endif
                                                @if($visit->is_injected_bottle)
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Bottle ({{ $visit->bottle_duration_days }} days)</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap">
                                            @if($visit->payment)
                                                <div class="flex flex-col">
                                                    <span class="text-sm font-medium text-gray-900">₹{{ number_format($visit->payment->total_charge) }}</span>
                                                    @if($visit->payment->is_paid)
                                                        <span class="text-xs text-green-600">Paid</span>
                                                    @else
                                                        <span class="text-xs text-red-600">Pending ₹{{ number_format($visit->payment->getRemainingBalance()) }}</span>
                                                    @endif
                                                </div>
                                            @else
                                                <span class="text-sm text-gray-500">No payment record</span>
                                            @endif
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-right text-sm font-medium">
                                            <a href="{{ route('visits.show', $visit) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">View</a>
                                            @if($visit->created_at->diffInDays(now()) < 7)
                                                <a href="{{ route('visits.edit', $visit) }}" class="text-blue-600 hover:text-blue-900 mr-3">Edit</a>
                                            @endif
                                            @if($visit->payment && !$visit->payment->is_paid)
                                                <a href="{{ route('payments.edit', $visit->payment) }}" class="text-green-600 hover:text-green-900">Pay</a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-500 text-center">
                                            No visits found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $visits->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>