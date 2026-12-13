<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight">
                {{ __('Medicine Inventory') }}
            </h2>
            <a href="{{ route('medicines.create') }}"
                class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add Medicine
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Alerts -->
            @if($lowStockMedicines->isNotEmpty() || $expiredMedicines->isNotEmpty())
                <div class="mb-6 space-y-4">
                    @if($lowStockMedicines->isNotEmpty())
                        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-yellow-700">
                                        <strong class="font-medium">Low Stock Alert!</strong>
                                        The following medicines are running low:
                                        {{ $lowStockMedicines->pluck('name')->join(', ') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($expiredMedicines->isNotEmpty())
                        <div class="bg-red-50 border-l-4 border-red-400 p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-red-700">
                                        <strong class="font-medium">Expired Medicines!</strong>
                                        The following medicines have expired:
                                        {{ $expiredMedicines->pluck('name')->join(', ') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Filters -->
            <div class="bg-white overflow-hidden shadow-sm rounded-lg mb-6">
                <div class="p-4 sm:p-6 bg-white border-b border-gray-200">
                    <form action="{{ route('medicines.index') }}" method="GET" class="space-y-4 md:space-y-0 md:flex md:space-x-4">
                        <!-- Search -->
                        <div class="flex-1">
                            <label for="search" class="block text-sm font-medium text-gray-700">Search Medicine</label>
                            <input type="text" name="search" id="search" value="{{ request('search') }}"
                                placeholder="Name or Supplier"
                                class="mt-1 block w-full min-h-[40px] px-3 py-2 text-sm border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:outline-none transition-colors duration-200">
                        </div>

                        <!-- Type Filter -->
                        <div class="flex-1">
                            <label for="type" class="block text-sm font-medium text-gray-700">Type</label>
                            <select name="type" id="type"
                                class="mt-1 block w-full min-h-[40px] px-3 py-2 text-sm border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:outline-none transition-colors duration-200">
                                <option value="">All Types</option>
                                <option value="tablet" {{ request('type') === 'tablet' ? 'selected' : '' }}>Tablet</option>
                                <option value="syrup" {{ request('type') === 'syrup' ? 'selected' : '' }}>Syrup</option>
                                <option value="injection" {{ request('type') === 'injection' ? 'selected' : '' }}>Injection</option>
                                <option value="bottle" {{ request('type') === 'bottle' ? 'selected' : '' }}>Bottle</option>
                                <option value="other" {{ request('type') === 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>

                        <!-- Stock Status -->
                        <div class="flex-1">
                            <label for="stock_status" class="block text-sm font-medium text-gray-700">Stock Status</label>
                            <select name="stock_status" id="stock_status"
                                class="mt-1 block w-full min-h-[40px] px-3 py-2 text-sm border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:outline-none transition-colors duration-200">
                                <option value="">All Status</option>
                                <option value="low" {{ request('stock_status') === 'low' ? 'selected' : '' }}>Low Stock</option>
                                <option value="expired" {{ request('stock_status') === 'expired' ? 'selected' : '' }}>Expired</option>
                                <option value="active" {{ request('stock_status') === 'active' ? 'selected' : '' }}>Active</option>
                            </select>
                        </div>

                        <!-- Filter Button -->
                        <div class="flex items-end">
                            <button type="submit"
                                class="w-full md:w-auto bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Filter
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Medicines Table -->
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-4 sm:p-6 bg-white border-b border-gray-200">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                    <th scope="col" class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                    <th scope="col" class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                                    <th scope="col" class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Supplier</th>
                                    <th scope="col" class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Expiry Date</th>
                                    <th scope="col" class="px-3 py-3 sm:px-6 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($medicines as $medicine)
                                    <tr>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $medicine->name }}</div>
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                                {{ ucfirst($medicine->type) }}
                                            </span>
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <span class="text-sm {{ $medicine->isLowStock() ? 'text-red-600 font-medium' : 'text-gray-900' }}">
                                                    {{ $medicine->stock_quantity }}
                                                </span>
                                                @if($medicine->isLowStock())
                                                    <svg class="ml-2 h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                                    </svg>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-500">
                                            {{ $medicine->supplier_name }}
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap">
                                            <span class="text-sm {{ $medicine->isExpired() ? 'text-red-600 font-medium' : 'text-gray-900' }}">
                                                {{ $medicine->expiry_date->format('M d, Y') }}
                                            </span>
                                        </td>
                                        <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-right text-sm font-medium">
                                            <button onclick="openUpdateStockModal('{{ $medicine->id }}', '{{ $medicine->name }}', {{ $medicine->stock_quantity }})"
                                                class="text-green-600 hover:text-green-900 mr-3">Update Stock</button>
                                            <a href="{{ route('medicines.edit', $medicine) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                                            <a href="{{ route('medicines.show', $medicine) }}" class="text-blue-600 hover:text-blue-900">View</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-500 text-center">
                                            No medicines found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $medicines->links() }}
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
                    @method('PATCH')
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                                <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                    Update Stock
                                </h3>
                                <div class="mt-4">
                                    <label for="current_stock" class="block text-sm font-medium text-gray-700">Current Stock</label>
                                    <input type="number" id="current_stock" class="mt-1 block w-full min-h-[40px] px-3 py-2 text-sm border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:outline-none transition-colors duration-200" disabled>
                                </div>
                                <div class="mt-4">
                                    <label for="stock_change" class="block text-sm font-medium text-gray-700">Add/Remove Stock</label>
                                    <input type="number" name="stock_change" id="stock_change"
                                        class="mt-1 block w-full min-h-[40px] px-3 py-2 text-sm border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:outline-none transition-colors duration-200"
                                        required>
                                    <p class="mt-1 text-sm text-gray-500">Use positive numbers to add stock, negative to remove</p>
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
            document.getElementById('updateStockForm').action = `/medicines/${medicineId}/update-stock`;
            document.getElementById('modal-title').textContent = `Update Stock - ${medicineName}`;
            document.getElementById('current_stock').value = currentStock;
            document.getElementById('stock_change').value = '';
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