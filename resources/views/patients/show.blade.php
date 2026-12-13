<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight">
                {{ __('Patient Details') }}
            </h2>
            <div class="flex flex-wrap items-center gap-2 ml-auto">
                <a href="{{ route('visits.create', ['patient_id' => $patient->id]) }}"
                    class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Add Visit
                </a>
                <a href="{{ route('patients.edit', $patient) }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Edit Patient
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Patient Information -->
            <div class="bg-white overflow-hidden shadow-sm rounded-lg mb-6">
                <div class="p-4 sm:p-6 bg-white border-b border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-semibold mb-4">Personal Information</h3>
                            <dl class="grid grid-cols-1 gap-4">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Name</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $patient->name }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Age/Gender</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $patient->age }} / {{ ucfirst($patient->gender) }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Contact</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $patient->contact }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Address</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $patient->address }}</dd>
                                </div>
                            </dl>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold mb-4">Status Information</h3>
                            <dl class="grid grid-cols-1 gap-4">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Patient Type</dt>
                                    <dd class="mt-1">
                                        @if($patient->is_regular)
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                Regular Patient
                                            </span>
                                        @else
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                                Occasional Patient
                                            </span>
                                        @endif
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Payment Status</dt>
                                    <dd class="mt-1">
                                        @if($patient->is_paid)
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                All Paid
                                            </span>
                                        @else
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                Has Pending Payments
                                            </span>
                                        @endif
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Total Visits</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $patient->visits->count() }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Last Visit</dt>
                                    <dd class="mt-1 text-sm text-gray-900">
                                        {{ optional($patient->visits->sortByDesc('visit_date')->first())->visit_date?->format('M d, Y') ?? 'No visits yet' }}
                                    </dd>
                                </div>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Visit History -->
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-4 sm:p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-semibold mb-4">Visit History</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Date
                                    </th>
                                    <th scope="col" class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Description
                                    </th>
                                    <th scope="col" class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Treatment Type
                                    </th>
                                    <th scope="col" class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Payment
                                    </th>
                                    <th scope="col" class="px-3 py-3 sm:px-6 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($patient->visits->sortByDesc('visit_date') as $visit)
                                    <tr>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-900">
                                            {{ $visit->visit_date->format('M d, Y') }}
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 text-sm text-gray-500">
                                            {{ Str::limit($visit->illness_description, 50) }}
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-500">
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
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-500">
                                            @if($visit->payment)
                                                <div class="flex flex-col">
                                                    <span class="font-medium">₹{{ number_format($visit->payment->total_charge) }}</span>
                                                    @if($visit->payment->is_paid)
                                                        <span class="text-green-600">Paid</span>
                                                    @else
                                                        <span class="text-red-600">Pending ₹{{ number_format($visit->payment->getRemainingBalance()) }}</span>
                                                    @endif
                                                </div>
                                            @else
                                                <span class="text-gray-400">No payment record</span>
                                            @endif
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-right text-sm font-medium">
                                            <a href="{{ route('visits.show', $visit) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Details</a>
                                            @if($visit->payment && !$visit->payment->is_paid)
                                                <a href="{{ route('payments.edit', $visit->payment) }}" class="text-green-600 hover:text-green-900">Pay</a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-500 text-center">
                                            No visits recorded yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>