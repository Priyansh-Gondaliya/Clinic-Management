<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight">
            {{ __('New Treatment') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-4 sm:p-6 bg-white border-b border-gray-200">
                    <form method="POST" action="{{ route('treatments.store') }}" class="space-y-6" id="treatmentForm">
                        @csrf

                        <!-- Visit Selection -->
                        <div>
                            <label for="visit_id" class="block text-sm font-medium text-gray-700">Visit</label>
                            <select name="visit_id" id="visit_id"
                                class="mt-1 block w-full min-h-[40px] px-3 py-2 text-sm border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:outline-none transition-colors duration-200"
                                required>
                                <option value="">Select Visit</option>
                                @foreach($visits as $visit)
                                    <option value="{{ $visit->id }}" {{ old('visit_id') == $visit->id ? 'selected' : '' }}>
                                        {{ $visit->patient->name }} - {{ $visit->created_at->format('M d, Y') }} - {{ $visit->illness_description }}
                                    </option>
                                @endforeach
                            </select>
                            @error('visit_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Treatment Type -->
                        <div>
                            <label for="type_of_treatment" class="block text-sm font-medium text-gray-700">Treatment Type</label>
                            <select name="type_of_treatment" id="type_of_treatment"
                                class="mt-1 block w-full min-h-[40px] px-3 py-2 text-sm border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:outline-none transition-colors duration-200"
                                required>
                                <option value="">Select Type</option>
                                @foreach(['checkup', 'dressing', 'injection', 'prescription', 'other'] as $type)
                                    <option value="{{ $type }}" {{ old('type_of_treatment') === $type ? 'selected' : '' }}>
                                        {{ ucfirst($type) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('type_of_treatment')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Duration -->
                        <div>
                            <label for="duration_days" class="block text-sm font-medium text-gray-700">Duration (Days)</label>
                            <input type="number" name="duration_days" id="duration_days"
                                value="{{ old('duration_days') }}"
                                class="mt-1 block w-full min-h-[40px] px-3 py-2 text-sm border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:outline-none transition-colors duration-200"
                                required
                                min="1">
                            @error('duration_days')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Medicines Section -->
                        <div class="space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <h3 class="text-lg font-medium text-gray-900">Medicines</h3>
                                <button type="button" onclick="addMedicineRow()"
                                    class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    Add Medicine
                                </button>
                            </div>

                            <div id="medicines-container" class="space-y-4">
                                <!-- Medicine rows will be added here -->
                            </div>
                        </div>

                        <!-- Notes -->
                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700">Treatment Notes</label>
                            <textarea name="treatment_notes" id="treatment_notes" rows="3"
                                class="mt-1 block w-full min-h-[40px] px-3 py-2 text-sm border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:outline-none transition-colors duration-200"
                                placeholder="Enter any additional notes about the treatment...">{{ old('treatment_notes') }}</textarea>
                            @error('treatment_notes')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-end space-x-3">
                            <a href="{{ route('treatments.index') }}"
                                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:text-gray-500 focus:outline-none focus:border-blue-300 focus:ring focus:ring-blue-200 active:text-gray-800 active:bg-gray-50 disabled:opacity-25 transition">
                                Cancel
                            </a>
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                                Create Treatment
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        let medicineRowCount = 0;

        function addMedicineRow() {
            const container = document.getElementById('medicines-container');
            const rowHtml = `
                <div class="medicine-row grid grid-cols-1 md:grid-cols-4 gap-4" data-row="${medicineRowCount}">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Medicine</label>
                        <select name="medicines[${medicineRowCount}][medicine_id]" 
                            class="mt-1 block w-full min-h-[40px] px-3 py-2 text-sm border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:outline-none transition-colors duration-200"
                            required>
                            <option value="">Select Medicine</option>
                            @foreach($medicines as $medicine)
                                <option value="{{ $medicine->id }}" data-stock="{{ $medicine->stock_quantity }}">
                                    {{ $medicine->name }} (Stock: {{ $medicine->stock_quantity }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Quantity</label>
                        <input type="number" name="medicines[${medicineRowCount}][quantity_given]" 
                            class="mt-1 block w-full min-h-[40px] px-3 py-2 text-sm border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:outline-none transition-colors duration-200"
                            required min="1">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Dosage</label>
                        <input type="text" name="medicines[${medicineRowCount}][dosage]" 
                            class="mt-1 block w-full min-h-[40px] px-3 py-2 text-sm border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:outline-none transition-colors duration-200"
                            required placeholder="e.g., 1 tablet twice daily">
                    </div>
                    <div class="flex items-end">
                        <button type="button" onclick="removeMedicineRow(${medicineRowCount})"
                            class="mb-1 text-red-600 hover:text-red-900">
                            Remove
                        </button>
                    </div>
                </div>
            `;

            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = rowHtml;
            container.appendChild(tempDiv.firstElementChild);

            // Add event listeners for the new row
            const newRow = container.lastElementChild;
            const quantityInput = newRow.querySelector('input[name$="[quantity_given]"]');
            const medicineSelect = newRow.querySelector('select[name$="[medicine_id]"]');

            medicineSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const maxStock = parseInt(selectedOption.dataset.stock);
                quantityInput.max = maxStock;
            });

            quantityInput.addEventListener('input', function() {
                const maxStock = parseInt(medicineSelect.options[medicineSelect.selectedIndex].dataset.stock);
                if (this.value > maxStock) {
                    this.value = maxStock;
                    alert('Quantity cannot exceed available stock.');
                }
            });

            medicineRowCount++;
        }

        function removeMedicineRow(rowIndex) {
            const row = document.querySelector(`.medicine-row[data-row="${rowIndex}"]`);
            if (row) {
                row.remove();
            }
        }

        // Add initial medicine row
        document.addEventListener('DOMContentLoaded', function() {
            addMedicineRow();
        });

        // Form validation
        document.getElementById('treatmentForm').addEventListener('submit', function(e) {
            const medicineRows = document.querySelectorAll('.medicine-row');
            if (medicineRows.length === 0) {
                e.preventDefault();
                alert('Please add at least one medicine to the treatment.');
                return;
            }

            // Validate each medicine row
            let isValid = true;
            medicineRows.forEach(row => {
                const medicineSelect = row.querySelector('select[name$="[medicine_id]"]');
                const quantityInput = row.querySelector('input[name$="[quantity_given]"]');
                const dosageInput = row.querySelector('input[name$="[dosage]"]');

                if (!medicineSelect.value || !quantityInput.value || !dosageInput.value) {
                    isValid = false;
                }

                const selectedOption = medicineSelect.options[medicineSelect.selectedIndex];
                if (selectedOption.value && parseInt(quantityInput.value) > parseInt(selectedOption.dataset.stock)) {
                    isValid = false;
                    alert('Quantity cannot exceed available stock.');
                }
            });

            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all medicine details correctly.');
            }
        });
    </script>
</x-app-layout>