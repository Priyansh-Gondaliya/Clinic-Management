<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight">
                {{ __('Medicine Details') }}
            </h2>
            <div class="flex flex-wrap items-center gap-2 ml-auto">
                <button onclick="openUpdateStockModal('{{ $medicine->id }}', '{{ $medicine->name }}', {{ $medicine->stock_quantity }})"
                    class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Update Stock
                </button>
                <a href="{{ route('medicines.edit', $medicine) }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Edit Medicine
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Medicine Information -->
            <div class="bg-white overflow-hidden shadow-sm rounded-lg mb-6">
                <div class="p-4 sm:p-6 bg-white border-b border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Basic Information -->
                        <div>
                            <h3 class="text-lg font-semibold mb-4">Basic Information</h3>
                            <dl class="grid grid-cols-1 gap-4">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Name</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $medicine->name }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Type</dt>
                                    <dd class="mt-1">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                            {{ ucfirst($medicine->type) }}
                                        </span>
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Supplier</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $medicine->supplier_name }}</dd>
                                </div>
                            </dl>
                        </div>

                        <!-- Stock Information -->
                        <div>
                            <h3 class="text-lg font-semibold mb-4">Stock Information</h3>
                            <dl class="grid grid-cols-1 gap-4">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Current Stock</dt>
                                    <dd class="mt-1">
                                        <div class="flex items-center">
                                            <span class="text-2xl font-bold {{ $medicine->isLowStock() ? 'text-red-600' : 'text-gray-900' }}">
                                                {{ $medicine->stock_quantity }}
                                            </span>
                                            @if($medicine->isLowStock())
                                                <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                    Low Stock
                                                </span>
                                            @endif
                                        </div>
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Ordered Date</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $medicine->ordered_date->format('M d, Y') }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Expiry Date</dt>
                                    <dd class="mt-1">
                                        <div class="flex items-center">
                                            <span class="text-sm {{ $medicine->isExpired() ? 'text-red-600 font-medium' : 'text-gray-900' }}">
                                                {{ $medicine->expiry_date->format('M d, Y') }}
                                            </span>
                                            @if($medicine->isExpired())
                                                <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                    Expired
                                                </span>
                                            @elseif($medicine->expiry_date->diffInDays(now()) <= 30)
                                                <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                    Expires Soon
                                                </span>
                                            @endif
                                        </div>
                                    </dd>
                                </div>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Usage History -->
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-4 sm:p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-semibold mb-4">Usage History</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    <th scope="col" class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient</th>
                                    <th scope="col" class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Treatment Type</th>
                                    <th scope="col" class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity Used</th>
                                    <th scope="col" class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dosage</th>
                                    <th scope="col" class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Duration</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($medicine->treatments->sortByDesc('created_at') as $treatment)
                                    <tr>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-900">
                                            {{ $treatment->created_at->format('M d, Y') }}
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $treatment->visit->patient->name }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                {{ $treatment->visit->patient->contact }}
                                            </div>
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-500">
                                            {{ ucfirst($treatment->type_of_treatment) }}
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-900">
                                            {{ $treatment->quantity_given }}
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-500">
                                            {{ $treatment->dosage }}
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-500">
                                            {{ $treatment->duration_days }} days
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-500 text-center">
                                            No usage history found.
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

    <!-- Update Stock Modal -->
    <div id="updateStockModal" class="fixed z-10 inset-0 overflow-y-auto hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <form id="updateStockForm" method="POST">
                    @csrf
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                                <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                    Update Stock
                                </h3>
                                <div class="mt-4">
                                    <label for="current_stock" class="block text-sm font-medium text-gray-700">Current Stock</label>
                                    <input type="number" id="current_stock" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" disabled>
                                </div>
                                <div class="mt-4">
                                    <label for="adjustment" class="block text-sm font-medium text-gray-700">Add/Remove Stock</label>
                                    <input type="number" name="adjustment" id="adjustment"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                        required>
                                    <p class="mt-1 text-sm text-gray-500">Use positive numbers to add stock, negative to remove</p>
                                </div>
                                <div class="mt-4">
                                    <label for="reason" class="block text-sm font-medium text-gray-700">Reason for Adjustment</label>
                                    <input type="text" name="reason" id="reason"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                        required placeholder="e.g., New stock received, Inventory correction">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit"
                            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                            Update
                        </button>
                        <button type="button" onclick="closeUpdateStockModal()"
                            class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openUpdateStockModal(medicineId, medicineName, currentStock) {
            document.getElementById('updateStockForm').action = `/medicines/${medicineId}/stock`;
            document.getElementById('modal-title').textContent = `Update Stock - ${medicineName}`;
            document.getElementById('current_stock').value = currentStock;
            document.getElementById('adjustment').value = '';
            document.getElementById('reason').value = '';
            document.getElementById('updateStockModal').classList.remove('hidden');
        }

        function closeUpdateStockModal() {
            document.getElementById('updateStockModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('updateStockModal');
            if (event.target === modal) {
                closeUpdateStockModal();
            }
        }
    </script>
</x-app-layout>