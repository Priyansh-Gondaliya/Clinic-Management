<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight">
                {{ __('Treatment Details') }}
            </h2>
            <div class="flex flex-wrap items-center gap-2 ml-auto">
                @if($treatment->created_at->diffInDays(now()) <= 7)
                    <a href="{{ route('treatments.edit', $treatment) }}"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Edit Treatment
                    </a>
                @endif
                <a href="{{ route('treatments.index') }}"
                    class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                    Back to List
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Patient and Visit Information -->
            <div class="bg-white overflow-hidden shadow-sm rounded-lg mb-6">
                <div class="p-4 sm:p-6 bg-white border-b border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Patient Information -->
                        <div>
                            <h3 class="text-lg font-semibold mb-4">Patient Information</h3>
                            <dl class="grid grid-cols-1 gap-4">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Name</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $treatment->visit->patient->name }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Contact</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $treatment->visit->patient->contact }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Age/Gender</dt>
                                    <dd class="mt-1 text-sm text-gray-900">
                                        {{ $treatment->visit->patient->age }} years / {{ ucfirst($treatment->visit->patient->gender) }}
                                    </dd>
                                </div>
                            </dl>
                        </div>

                        <!-- Visit Information -->
                        <div>
                            <h3 class="text-lg font-semibold mb-4">Visit Information</h3>
                            <dl class="grid grid-cols-1 gap-4">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Visit Date</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $treatment->visit->created_at->format('M d, Y') }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Illness Description</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $treatment->visit->illness_description }}</dd>
                                </div>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Treatment Details -->
            <div class="bg-white overflow-hidden shadow-sm rounded-lg mb-6">
                <div class="p-4 sm:p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-semibold mb-4">Treatment Details</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <dl class="grid grid-cols-1 gap-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Treatment Type</dt>
                                <dd class="mt-1">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        {{ ucfirst($treatment->type_of_treatment) }}
                                    </span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Duration</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $treatment->duration_days }} days</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Treatment Date</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $treatment->created_at->format('M d, Y h:i A') }}</dd>
                            </div>
                            @if($treatment->notes)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Notes</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $treatment->notes }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>
                </div>
            </div>

            <!-- Medicine Used -->
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-4 sm:p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-semibold mb-4">Medicine Used</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col"
                                        class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Medicine Name
                                    </th>
                                    <th scope="col"
                                        class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Type
                                    </th>
                                    <th scope="col"
                                        class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Quantity Given
                                    </th>
                                    <th scope="col"
                                        class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Dosage
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr>
                                    <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $treatment->medicine->name }}
                                    </td>
                                    <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-500">
                                        {{ ucfirst($treatment->medicine->type) }}
                                    </td>
                                    <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-900">
                                        {{ $treatment->quantity_given }}
                                    </td>
                                    <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-500">
                                        {{ $treatment->dosage }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>