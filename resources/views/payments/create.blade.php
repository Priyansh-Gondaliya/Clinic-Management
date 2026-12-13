<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight">
            {{ __('New Payment') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-4 sm:p-6 bg-white border-b border-gray-200">
                    <form method="POST" action="{{ route('payments.store') }}" class="space-y-6" id="paymentForm">
                        @csrf

                        <!-- Visit Selection -->
                        <div>
                            <label for="visit_id" class="block text-sm font-medium text-gray-700">Visit</label>
                            <select name="visit_id" id="visit_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                required>
                                <option value="">Select Visit</option>
                                @foreach($visits as $visit)
                                    <option value="{{ $visit->id }}" 
                                        data-total="{{ $visit->total_charge }}" 
                                        data-paid="{{ $visit->payments->sum('amount_paid') }}"
                                        {{ old('visit_id') == $visit->id ? 'selected' : '' }}>
                                        {{ $visit->patient->name }} - {{ $visit->created_at->format('M d, Y') }} 
                                        (Balance: ₹{{ number_format($visit->total_charge - $visit->payments->sum('amount_paid'), 2) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('visit_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Payment Details -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Total Amount (Read-only) -->
                            <div>
                                <label for="total_amount" class="block text-sm font-medium text-gray-700">Total Amount</label>
                                <input type="text" id="total_amount" readonly
                                    class="mt-1 block w-full rounded-md border-gray-300 bg-gray-50 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            </div>

                            <!-- Previously Paid (Read-only) -->
                            <div>
                                <label for="previously_paid" class="block text-sm font-medium text-gray-700">Previously Paid</label>
                                <input type="text" id="previously_paid" readonly
                                    class="mt-1 block w-full rounded-md border-gray-300 bg-gray-50 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            </div>

                            <!-- Balance (Read-only) -->
                            <div>
                                <label for="balance" class="block text-sm font-medium text-gray-700">Balance</label>
                                <input type="text" id="balance" readonly
                                    class="mt-1 block w-full rounded-md border-gray-300 bg-gray-50 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            </div>

                            <!-- Amount Paid -->
                            <div>
                                <label for="amount_paid" class="block text-sm font-medium text-gray-700">Amount Paid</label>
                                <input type="number" name="amount_paid" id="amount_paid" step="0.01"
                                    value="{{ old('amount_paid') }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    required>
                                @error('amount_paid')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Payment Method -->
                        <div>
                            <label for="payment_method" class="block text-sm font-medium text-gray-700">Payment Method</label>
                            <select name="payment_method" id="payment_method"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                required>
                                <option value="">Select Method</option>
                                @foreach(['cash', 'upi', 'card'] as $method)
                                    <option value="{{ $method }}" {{ old('payment_method') === $method ? 'selected' : '' }}>
                                        {{ ucfirst($method) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('payment_method')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Notes -->
                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700">Payment Notes</label>
                            <textarea name="notes" id="notes" rows="3"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                placeholder="Enter any additional notes about the payment...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-end space-x-3">
                            <a href="{{ route('payments.index') }}"
                                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:text-gray-500 focus:outline-none focus:border-blue-300 focus:ring focus:ring-blue-200 active:text-gray-800 active:bg-gray-50 disabled:opacity-25 transition">
                                Cancel
                            </a>
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                                Record Payment
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function formatCurrency(amount) {
            return '₹' + parseFloat(amount).toFixed(2);
        }

        function updatePaymentDetails() {
            const visitSelect = document.getElementById('visit_id');
            const selectedOption = visitSelect.options[visitSelect.selectedIndex];
            
            if (selectedOption.value) {
                const totalAmount = parseFloat(selectedOption.dataset.total);
                const previouslyPaid = parseFloat(selectedOption.dataset.paid);
                const balance = totalAmount - previouslyPaid;

                document.getElementById('total_amount').value = formatCurrency(totalAmount);
                document.getElementById('previously_paid').value = formatCurrency(previouslyPaid);
                document.getElementById('balance').value = formatCurrency(balance);
                
                // Set max amount that can be paid
                const amountPaidInput = document.getElementById('amount_paid');
                amountPaidInput.max = balance;
                amountPaidInput.value = balance; // Set default value to full balance
            } else {
                document.getElementById('total_amount').value = '';
                document.getElementById('previously_paid').value = '';
                document.getElementById('balance').value = '';
                document.getElementById('amount_paid').value = '';
            }
        }

        // Update payment details when visit is selected
        document.getElementById('visit_id').addEventListener('change', updatePaymentDetails);

        // Validate amount paid doesn't exceed balance
        document.getElementById('amount_paid').addEventListener('input', function() {
            const visitSelect = document.getElementById('visit_id');
            const selectedOption = visitSelect.options[visitSelect.selectedIndex];
            
            if (selectedOption.value) {
                const totalAmount = parseFloat(selectedOption.dataset.total);
                const previouslyPaid = parseFloat(selectedOption.dataset.paid);
                const balance = totalAmount - previouslyPaid;
                
                if (this.value > balance) {
                    this.value = balance;
                    alert('Amount paid cannot exceed the remaining balance.');
                }
            }
        });

        // Form validation
        document.getElementById('paymentForm').addEventListener('submit', function(e) {
            const visitId = document.getElementById('visit_id').value;
            const amountPaid = parseFloat(document.getElementById('amount_paid').value);
            const paymentMethod = document.getElementById('payment_method').value;

            if (!visitId) {
                e.preventDefault();
                alert('Please select a visit.');
                return;
            }

            if (!amountPaid || amountPaid <= 0) {
                e.preventDefault();
                alert('Please enter a valid payment amount.');
                return;
            }

            if (!paymentMethod) {
                e.preventDefault();
                alert('Please select a payment method.');
                return;
            }
        });

        // Initialize payment details if visit is pre-selected
        document.addEventListener('DOMContentLoaded', function() {
            if (document.getElementById('visit_id').value) {
                updatePaymentDetails();
            }
        });
    </script>
</x-app-layout>