<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight">
            {{ __('Edit Visit') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-4 sm:p-6 bg-white border-b border-gray-200">
                    <form action="{{ route('visits.update', $visit) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Patient Information (Read-only) -->
                        <div class="bg-gray-50 rounded-lg p-4 mb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Patient Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <span class="block text-sm font-medium text-gray-700">Name</span>
                                    <span class="block mt-1 text-sm text-gray-900">{{ $visit->patient->name }}</span>
                                </div>
                                <div>
                                    <span class="block text-sm font-medium text-gray-700">Contact</span>
                                    <span class="block mt-1 text-sm text-gray-900">{{ $visit->patient->contact }}</span>
                                </div>
                                <div>
                                    <span class="block text-sm font-medium text-gray-700">Age/Gender</span>
                                    <span class="block mt-1 text-sm text-gray-900">{{ $visit->patient->age }} / {{ ucfirst($visit->patient->gender) }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Visit Date -->
                            <div>
                                <label for="visit_date" class="block text-sm font-medium text-gray-700">Visit Date</label>
                                <input type="date" name="visit_date" id="visit_date"
                                    value="{{ old('visit_date', $visit->visit_date->format('Y-m-d')) }}"
                                    class="mt-1 block w-full min-h-[40px] px-3 py-2 text-sm border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:outline-none transition-colors duration-200"
                                    required>
                                @error('visit_date')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Treatment Types -->
                            <div class="space-y-4">
                                <div class="flex items-center">
                                    <input type="checkbox" name="is_homeopathy" id="is_homeopathy"
                                        class="h-4 w-4 text-blue-600 focus:ring-2 focus:ring-blue-500/20 border-gray-300 rounded transition-colors duration-200"
                                        {{ old('is_homeopathy', $visit->is_homeopathy) ? 'checked' : '' }}>
                                    <label for="is_homeopathy" class="ml-2 block text-sm text-gray-900">Homeopathy Treatment</label>
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" name="is_phlebotomy" id="is_phlebotomy"
                                        class="h-4 w-4 text-blue-600 focus:ring-2 focus:ring-blue-500/20 border-gray-300 rounded transition-colors duration-200"
                                        {{ old('is_phlebotomy', $visit->is_phlebotomy) ? 'checked' : '' }}>
                                    <label for="is_phlebotomy" class="ml-2 block text-sm text-gray-900">Phlebotomy Treatment</label>
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" name="is_injected_bottle" id="is_injected_bottle"
                                        class="h-4 w-4 text-blue-600 focus:ring-2 focus:ring-blue-500/20 border-gray-300 rounded transition-colors duration-200"
                                        {{ old('is_injected_bottle', $visit->is_injected_bottle) ? 'checked' : '' }}>
                                    <label for="is_injected_bottle" class="ml-2 block text-sm text-gray-900">Bottle Treatment</label>
                                </div>
                            </div>
                        </div>

                        <!-- Bottle Duration (conditionally shown) -->
                        <div id="bottle_duration_container" class="{{ !$visit->is_injected_bottle ? 'hidden' : '' }}">
                            <label for="bottle_duration_days" class="block text-sm font-medium text-gray-700">Bottle Duration (Days)</label>
                            <input type="number" name="bottle_duration_days" id="bottle_duration_days"
                                value="{{ old('bottle_duration_days', $visit->bottle_duration_days) }}"
                                class="mt-1 block w-full min-h-[40px] px-3 py-2 text-sm border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:outline-none transition-colors duration-200"
                                min="1" max="90">
                            @error('bottle_duration_days')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Illness Description -->
                        <div>
                            <label for="illness_description" class="block text-sm font-medium text-gray-700">Illness Description</label>
                            <textarea name="illness_description" id="illness_description" rows="3"
                                class="mt-1 block w-full min-h-[40px] px-3 py-2 text-sm border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:outline-none transition-colors duration-200"
                                required>{{ old('illness_description', $visit->illness_description) }}</textarea>
                            @error('illness_description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Payment Information -->
                        @if($visit->payment)
                            <div class="border-t pt-4 mt-4">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Payment Information</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label for="total_charge" class="block text-sm font-medium text-gray-700">Total Charge (₹)</label>
                                        <input type="number" name="total_charge" id="total_charge"
                                            value="{{ old('total_charge', $visit->payment->total_charge) }}"
                                            class="mt-1 block w-full min-h-[40px] px-3 py-2 text-sm border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:outline-none transition-colors duration-200"
                                            min="0" step="0.01" required>
                                        @error('total_charge')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="amount_paid" class="block text-sm font-medium text-gray-700">Amount Paid (₹)</label>
                                        <input type="number" name="amount_paid" id="amount_paid"
                                            value="{{ old('amount_paid', $visit->payment->amount_paid) }}"
                                            class="mt-1 block w-full min-h-[40px] px-3 py-2 text-sm border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:outline-none transition-colors duration-200"
                                            min="0" step="0.01" required>
                                        @error('amount_paid')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="payment_method" class="block text-sm font-medium text-gray-700">Payment Method</label>
                                        <select name="payment_method" id="payment_method"
                                            class="mt-1 block w-full min-h-[40px] px-3 py-2 text-sm border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:outline-none transition-colors duration-200"
                                            required>
                                            <option value="cash" {{ old('payment_method', $visit->payment->payment_method) == 'cash' ? 'selected' : '' }}>Cash</option>
                                            <option value="upi" {{ old('payment_method', $visit->payment->payment_method) == 'upi' ? 'selected' : '' }}>UPI</option>
                                            <option value="card" {{ old('payment_method', $visit->payment->payment_method) == 'card' ? 'selected' : '' }}>Card</option>
                                            <option value="other" {{ old('payment_method', $visit->payment->payment_method) == 'other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                        @error('payment_method')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="flex justify-end space-x-3">
                            <a href="{{ route('visits.show', $visit) }}"
                                class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Cancel
                            </a>
                            <button type="submit"
                                class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Update Visit
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Show/hide bottle duration field based on checkbox
        const bottleCheckbox = document.getElementById('is_injected_bottle');
        const bottleDurationContainer = document.getElementById('bottle_duration_container');
        const bottleDurationInput = document.getElementById('bottle_duration_days');

        function toggleBottleDuration() {
            if (bottleCheckbox.checked) {
                bottleDurationContainer.classList.remove('hidden');
                bottleDurationInput.required = true;
            } else {
                bottleDurationContainer.classList.add('hidden');
                bottleDurationInput.required = false;
                bottleDurationInput.value = '';
            }
        }

        bottleCheckbox.addEventListener('change', toggleBottleDuration);

        // Initialize on page load
        toggleBottleDuration();

        // Validate payment amount
        const totalChargeInput = document.getElementById('total_charge');
        const amountPaidInput = document.getElementById('amount_paid');

        if (totalChargeInput && amountPaidInput) {
            amountPaidInput.addEventListener('input', function() {
                const totalCharge = parseFloat(totalChargeInput.value) || 0;
                const amountPaid = parseFloat(this.value) || 0;

                if (amountPaid > totalCharge) {
                    this.value = totalCharge;
                }
            });

            totalChargeInput.addEventListener('input', function() {
                const totalCharge = parseFloat(this.value) || 0;
                const amountPaid = parseFloat(amountPaidInput.value) || 0;

                if (amountPaid > totalCharge) {
                    amountPaidInput.value = totalCharge;
                }
            });
        }
    </script>
</x-app-layout>