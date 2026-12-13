<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight">
            {{ __('New Visit') }}
        </h2>
    </x-slot>

    @php
        $labelClass = 'block text-sm font-medium text-gray-700';
        $inputClass = 'mt-1 block w-full min-h-[42px] px-3 py-2 text-sm border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 focus:outline-none transition-colors';
        $errorClass = 'mt-1 text-sm text-red-600';
    @endphp

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('visits.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-4 sm:p-6">
                    <div class="border-b border-gray-200 pb-3 mb-5">
                        <h3 class="text-base font-semibold text-gray-900">Patient &amp; Date</h3>
                        <p class="text-sm text-gray-500">Choose the patient and when they visited.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="patient_id" class="{{ $labelClass }}">
                                Patient <span class="text-red-500">*</span>
                            </label>
                            <select name="patient_id" id="patient_id" class="{{ $inputClass }}" required>
                                @if(request()->has('patient_id'))
                                    <option value="{{ $patient->id }}" selected>{{ $patient->name }} - {{ $patient->contact }}</option>
                                @else
                                    <option value="">Select a patient</option>
                                    @foreach($patients as $patient)
                                        <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                                            {{ $patient->name }} - {{ $patient->contact }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                            @error('patient_id')
                                <p class="{{ $errorClass }}">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="visit_date" class="{{ $labelClass }}">
                                Visit Date <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="visit_date" id="visit_date"
                                value="{{ old('visit_date', date('Y-m-d')) }}"
                                class="{{ $inputClass }}" required>
                            @error('visit_date')
                                <p class="{{ $errorClass }}">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-4 sm:p-6">
                    <div class="border-b border-gray-200 pb-3 mb-5">
                        <h3 class="text-base font-semibold text-gray-900">Treatments</h3>
                        <p class="text-sm text-gray-500">Select everything given during this visit.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 p-3 hover:bg-gray-50 has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50">
                            <input type="checkbox" name="is_homeopathy" id="is_homeopathy" value="1"
                                class="mt-0.5 h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                {{ old('is_homeopathy') ? 'checked' : '' }}>
                            <span>
                                <span class="block text-sm font-medium text-gray-900">Homeopathy</span>
                                <span class="block text-xs text-gray-500">Homeopathic treatment</span>
                            </span>
                        </label>

                        <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 p-3 hover:bg-gray-50 has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50">
                            <input type="checkbox" name="is_phlebotomy" id="is_phlebotomy" value="1"
                                class="mt-0.5 h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                {{ old('is_phlebotomy') ? 'checked' : '' }}>
                            <span>
                                <span class="block text-sm font-medium text-gray-900">Phlebotomy</span>
                                <span class="block text-xs text-gray-500">Blood draw</span>
                            </span>
                        </label>

                        <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 p-3 hover:bg-gray-50 has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50">
                            <input type="checkbox" name="is_injected_bottle" id="is_injected_bottle" value="1"
                                class="mt-0.5 h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                {{ old('is_injected_bottle') ? 'checked' : '' }}>
                            <span>
                                <span class="block text-sm font-medium text-gray-900">Bottle</span>
                                <span class="block text-xs text-gray-500">Injected bottle</span>
                            </span>
                        </label>
                    </div>

                    <div id="bottle_duration_container" class="mt-4 hidden rounded-lg bg-gray-50 p-3 sm:max-w-xs">
                        <label for="bottle_duration_days" class="{{ $labelClass }}">Bottle Duration (Days)</label>
                        <input type="number" name="bottle_duration_days" id="bottle_duration_days"
                            value="{{ old('bottle_duration_days') }}"
                            class="{{ $inputClass }}" min="1" max="90" inputmode="numeric">
                        @error('bottle_duration_days')
                            <p class="{{ $errorClass }}">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-4 sm:p-6">
                    <div class="border-b border-gray-200 pb-3 mb-5">
                        <h3 class="text-base font-semibold text-gray-900">Illness Description</h3>
                    </div>

                    <label for="illness_description" class="sr-only">Illness Description</label>
                    <textarea name="illness_description" id="illness_description" rows="3"
                        class="{{ $inputClass }}" placeholder="Symptoms, complaints, notes..."
                        required>{{ old('illness_description') }}</textarea>
                    @error('illness_description')
                        <p class="{{ $errorClass }}">{{ $message }}</p>
                    @enderror
                </div>

                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-4 sm:p-6">
                    <div class="border-b border-gray-200 pb-3 mb-5">
                        <h3 class="text-base font-semibold text-gray-900">Payment</h3>
                        <p class="text-sm text-gray-500">Charge for this visit and how much was paid.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="total_charge" class="{{ $labelClass }}">
                                Total Charge <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-sm text-gray-500">₹</span>
                                <input type="number" name="total_charge" id="total_charge"
                                    value="{{ old('total_charge') }}"
                                    class="{{ $inputClass }} pl-7" min="0" step="0.01" inputmode="decimal" required>
                            </div>
                            @error('total_charge')
                                <p class="{{ $errorClass }}">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="amount_paid" class="{{ $labelClass }}">
                                Amount Paid <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-sm text-gray-500">₹</span>
                                <input type="number" name="amount_paid" id="amount_paid"
                                    value="{{ old('amount_paid') }}"
                                    class="{{ $inputClass }} pl-7" min="0" step="0.01" inputmode="decimal" required>
                            </div>
                            <p id="balance_hint" class="mt-1 text-sm text-gray-500">Balance will appear here.</p>
                            @error('amount_paid')
                                <p class="{{ $errorClass }}">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <span class="{{ $labelClass }}">Payment Method <span class="text-red-500">*</span></span>
                            <div class="mt-1 grid grid-cols-2 gap-2 sm:grid-cols-4">
                                @foreach (['cash' => 'Cash', 'upi' => 'UPI', 'card' => 'Card', 'other' => 'Other'] as $value => $label)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="payment_method" value="{{ $value }}" class="peer sr-only"
                                            {{ old('payment_method', 'cash') === $value ? 'checked' : '' }}>
                                        <span class="flex items-center justify-center rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 peer-checked:border-indigo-600 peer-checked:bg-indigo-50 peer-checked:text-indigo-700 peer-focus-visible:ring-2 peer-focus-visible:ring-indigo-500 peer-focus-visible:ring-offset-2">
                                            {{ $label }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                            @error('payment_method')
                                <p class="{{ $errorClass }}">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <a href="{{ url()->previous() }}"
                        class="inline-flex w-full items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50 sm:w-auto">
                        Cancel
                    </a>
                    <button type="submit"
                        class="inline-flex w-full items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto">
                        Create Visit
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Bottle duration only matters when the bottle treatment is selected.
        const bottleCheckbox = document.getElementById('is_injected_bottle');
        const bottleDurationContainer = document.getElementById('bottle_duration_container');
        const bottleDurationInput = document.getElementById('bottle_duration_days');

        function toggleBottleDuration() {
            bottleDurationContainer.classList.toggle('hidden', !bottleCheckbox.checked);
            bottleDurationInput.required = bottleCheckbox.checked;
            if (!bottleCheckbox.checked) bottleDurationInput.value = '';
        }

        bottleCheckbox.addEventListener('change', toggleBottleDuration);
        toggleBottleDuration();

        // Live balance + keep paid amount within the total.
        const totalChargeInput = document.getElementById('total_charge');
        const amountPaidInput = document.getElementById('amount_paid');
        const balanceHint = document.getElementById('balance_hint');

        function updateBalance() {
            const total = parseFloat(totalChargeInput.value) || 0;
            if ((parseFloat(amountPaidInput.value) || 0) > total) {
                amountPaidInput.value = total.toFixed(2);
            }
            const paid = parseFloat(amountPaidInput.value) || 0;

            if (!totalChargeInput.value || total <= 0) {
                balanceHint.textContent = 'Balance will appear here.';
                balanceHint.className = 'mt-1 text-sm text-gray-500';
                return;
            }

            const balance = Math.max(total - paid, 0);
            if (balance <= 0.001) {
                balanceHint.textContent = 'Fully paid';
                balanceHint.className = 'mt-1 text-sm font-medium text-green-600';
            } else {
                balanceHint.textContent = 'Pending ₹' + balance.toFixed(2);
                balanceHint.className = 'mt-1 text-sm font-medium text-red-600';
            }
        }

        totalChargeInput.addEventListener('input', updateBalance);
        amountPaidInput.addEventListener('input', updateBalance);
        updateBalance();
    </script>
</x-app-layout>
