<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight">
                {{ __('Update Payment') }}
            </h2>
            <a href="{{ route('payments.show', $payment) }}"
                class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                Cancel
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-4 sm:p-6 bg-white border-b border-gray-200">
                    <form action="{{ route('payments.update', $payment) }}" method="POST" id="paymentForm">
                        @csrf
                        @method('PUT')

                        <!-- Visit Information (Read-only) -->
                        <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                            <h3 class="text-lg font-semibold mb-4">Visit Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Patient Name</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $payment->visit->patient->name }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Visit Date</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $payment->visit->created_at->format('M d, Y') }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Treatment Types</label>
                                    <p class="mt-1 text-sm text-gray-900">
                                        {{ collect($payment->visit->treatments)->pluck('type_of_treatment')->map(fn($type) => ucfirst($type))->join(', ') }}
                                    </p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Illness Description</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $payment->visit->illness_description }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Details -->
                        <div class="space-y-6">
                            <!-- Amount Information -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Total Amount</label>
                                    <div class="mt-1">
                                        <input type="text" value="₹{{ number_format($payment->total_charge, 2) }}"
                                            class="bg-gray-100 mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                            disabled>
                                        <input type="hidden" name="total_charge" value="{{ $payment->total_charge }}">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Previously Paid</label>
                                    <div class="mt-1">
                                        <input type="text" value="₹{{ number_format($payment->amount_paid, 2) }}"
                                            class="bg-gray-100 mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                            disabled>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Balance</label>
                                    <div class="mt-1">
                                        <input type="text" value="₹{{ number_format($payment->total_charge - $payment->amount_paid, 2) }}"
                                            class="bg-gray-100 mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                            disabled>
                                        <input type="hidden" id="balance" value="{{ $payment->total_charge - $payment->amount_paid }}">
                                    </div>
                                </div>
                            </div>

                            <!-- New Payment Details -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="amount_paid" class="block text-sm font-medium text-gray-700">Amount Paid</label>
                                    <div class="mt-1">
                                        <input type="number" name="amount_paid" id="amount_paid"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                            step="0.01"
                                            required>
                                        @error('amount_paid')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div>
                                    <label for="payment_method" class="block text-sm font-medium text-gray-700">Payment Method</label>
                                    <div class="mt-1">
                                        <select name="payment_method" id="payment_method"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                            required>
                                            <option value="">Select Payment Method</option>
                                            <option value="cash">Cash</option>
                                            <option value="upi">UPI</option>
                                            <option value="card">Card</option>
                                        </select>
                                        @error('payment_method')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label for="notes" class="block text-sm font-medium text-gray-700">Notes (Optional)</label>
                                <div class="mt-1">
                                    <textarea name="notes" id="notes" rows="3"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                        placeholder="Add any additional notes about this payment"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end space-x-4">
                            <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Update Payment
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('paymentForm');
            const amountPaidInput = document.getElementById('amount_paid');
            const balanceInput = document.getElementById('balance');

            // Validate amount paid does not exceed balance
            form.addEventListener('submit', function(e) {
                const amountPaid = parseFloat(amountPaidInput.value) || 0;
                const balance = parseFloat(balanceInput.value) || 0;

                if (amountPaid <= 0) {
                    e.preventDefault();
                    alert('Amount paid must be greater than 0');
                    return;
                }

                if (amountPaid > balance) {
                    e.preventDefault();
                    alert('Amount paid cannot exceed the remaining balance of ₹' + balance.toFixed(2));
                    return;
                }
            });
        });
    </script>
    @endpush
</x-app-layout>