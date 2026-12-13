<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight">
                {{ __('Patients') }}
            </h2>
            <a href="{{ route('patients.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                Add New Patient
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Search and Filter -->
            <div class="bg-white overflow-hidden shadow-sm rounded-lg p-4 sm:p-6 mb-6">
                <form method="GET" action="{{ route('patients.index') }}" class="flex flex-wrap gap-4">
                    <div class="flex-1 min-w-[200px]">
                        <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                        <input type="text" name="search" id="search" value="{{ request('search') }}"
                            class="mt-1 block w-full min-h-[40px] px-3 py-2 text-sm border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:outline-none transition-colors duration-200"
                            placeholder="Search by name or contact...">
                    </div>

                    <div class="w-48">
                        <label for="payment_status" class="block text-sm font-medium text-gray-700 mb-1">Payment Status</label>
                        <select name="payment_status" id="payment_status"
                            class="mt-1 block w-full min-h-[40px] px-3 py-2 text-sm border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:outline-none transition-colors duration-200">
                            <option value="">All</option>
                            <option value="1" {{ request('payment_status') === '1' ? 'selected' : '' }}>Paid</option>
                            <option value="0" {{ request('payment_status') === '0' ? 'selected' : '' }}>Unpaid</option>
                        </select>
                    </div>

                    <div class="flex items-end">
                        <button type="submit" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold py-2 px-4 rounded shadow">
                            Filter
                        </button>
                    </div>
                </form>
            </div>

            <!-- Patients List -->
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-4 sm:p-6 bg-white border-b border-gray-200">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Name
                                    </th>
                                    <th scope="col" class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Contact
                                    </th>
                                    <th scope="col" class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Age/Gender
                                    </th>
                                    <th scope="col" class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Status
                                    </th>
                                    <th scope="col" class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Last Visit
                                    </th>
                                    <th scope="col" class="px-3 py-3 sm:px-6 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($patients as $patient)
                                    <tr>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div>
                                                    <div class="text-sm font-medium text-gray-900">
                                                        {{ $patient->name }}
                                                    </div>
                                                    @if($patient->is_regular)
                                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                            Regular
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-500">
                                            {{ $patient->contact }}
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-500">
                                            {{ $patient->age }} / {{ ucfirst($patient->gender) }}
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap">
                                            @if($patient->is_paid)
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                    Paid
                                                </span>
                                            @else
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                    Unpaid
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-500">
                                            {{ $patient->last_visit_date ? \Carbon\Carbon::parse($patient->last_visit_date)->format('M d, Y') : 'No visits' }}
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-right text-sm font-medium">
                                            <a href="{{ route('visits.create', ['patient_id' => $patient->id]) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">New Visit</a>
                                            <a href="{{ route('patients.show', $patient) }}" class="text-green-600 hover:text-green-900 mr-3">View</a>
                                            <a href="{{ route('patients.edit', $patient) }}" class="text-blue-600 hover:text-blue-900 mr-3">Edit</a>
                                            <form action="{{ route('patients.destroy', $patient) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure you want to delete this patient?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-500 text-center">
                                            No patients found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $patients->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Keyboard Shortcut Help -->
    <div class="fixed bottom-4 right-4">
        <button onclick="showShortcuts()" class="bg-gray-800 text-white rounded-full p-2 hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
        </button>
    </div>

    <script>
        function showShortcuts() {
            alert('Keyboard Shortcuts:\n\n' +
                  'Ctrl + N: Add New Patient\n' +
                  'Ctrl + V: Add New Visit\n' +
                  'Ctrl + M: Medicine Stock\n' +
                  'Ctrl + T: Add Treatment\n' +
                  'Ctrl + U: View Unpaid Patients\n' +
                  'Ctrl + R: View Reports');
        }
    </script>
</x-app-layout>