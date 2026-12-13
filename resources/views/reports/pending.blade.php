<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight">
                {{ __('Pending Payments Report') }}
            </h2>
            <a href="{{ route('reports.index') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                Back to Reports
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-4 sm:p-6 bg-white border-b border-gray-200">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient</th>
                                    <th class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Pending</th>
                                    <th class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Visits</th>
                                    <th class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Visit</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($pendingPayments as $entry)
                                    <tr>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $entry['patient']->name }}
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-red-600 font-medium">
                                            {{ number_format($entry['total_pending'], 2) }}
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-500">
                                            {{ $entry['visits'] }}
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-500">
                                            {{ \Carbon\Carbon::parse($entry['last_visit'])->format('M d, Y') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-500 text-center">
                                            No pending payments found.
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
