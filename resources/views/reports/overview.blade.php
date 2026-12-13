<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight">
            {{ __('Treatment Overview Report') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        <!-- Date Range -->
        <div class="bg-white shadow-sm rounded-lg p-4">
            <form method="GET" action="{{ route('reports.overview') }}" class="flex flex-wrap items-end gap-3">
                <div>
                    <label for="from_date" class="block text-sm font-medium text-gray-700 mb-1">From</label>
                    <input type="date" name="from_date" id="from_date" value="{{ $fromDate->toDateString() }}"
                        class="rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label for="to_date" class="block text-sm font-medium text-gray-700 mb-1">To</label>
                    <input type="date" name="to_date" id="to_date" value="{{ $toDate->toDateString() }}"
                        class="rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-md text-sm">
                    Apply
                </button>
                <a href="{{ route('reports.index') }}" class="text-sm text-gray-600 hover:text-gray-900 py-2">Back to reports</a>
            </form>
        </div>

        <!-- Summary -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white shadow-sm rounded-lg p-5">
                <div class="text-sm text-gray-500">Visits</div>
                <div class="text-3xl font-bold text-indigo-600">{{ number_format($visitStats['total']) }}</div>
            </div>
            <div class="bg-white shadow-sm rounded-lg p-5">
                <div class="text-sm text-gray-500">New Patients</div>
                <div class="text-3xl font-bold text-purple-600">{{ number_format($patientStats['new']) }}</div>
                <div class="text-xs text-gray-500 mt-1">{{ number_format($patientStats['total']) }} total</div>
            </div>
            <div class="bg-white shadow-sm rounded-lg p-5">
                <div class="text-sm text-gray-500">Revenue</div>
                <div class="text-3xl font-bold text-green-600">₹{{ number_format($paymentStats['total_revenue'], 2) }}</div>
            </div>
            <div class="bg-white shadow-sm rounded-lg p-5">
                <div class="text-sm text-gray-500">Pending</div>
                <div class="text-3xl font-bold text-red-600">₹{{ number_format($paymentStats['pending_amount'], 2) }}</div>
            </div>
        </div>

        <!-- Visits by treatment type -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white shadow-sm rounded-lg p-5 flex items-center justify-between">
                <span class="text-sm font-medium text-gray-700">Homeopathy</span>
                <span class="text-2xl font-bold text-gray-900">{{ $visitStats['homeopathy'] }}</span>
            </div>
            <div class="bg-white shadow-sm rounded-lg p-5 flex items-center justify-between">
                <span class="text-sm font-medium text-gray-700">Phlebotomy</span>
                <span class="text-2xl font-bold text-gray-900">{{ $visitStats['phlebotomy'] }}</span>
            </div>
            <div class="bg-white shadow-sm rounded-lg p-5 flex items-center justify-between">
                <span class="text-sm font-medium text-gray-700">Injected Bottle</span>
                <span class="text-2xl font-bold text-gray-900">{{ $visitStats['bottle'] }}</span>
            </div>
        </div>

        <!-- Daily visits chart -->
        <div class="bg-white shadow-sm rounded-lg p-4 sm:p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Daily Visits</h3>
            <div style="height: 300px;">
                <canvas id="visitTrendChart"></canvas>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Top medicines -->
            <div class="bg-white shadow-sm rounded-lg p-4 sm:p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Top Medicines Used</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Medicine</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($medicineStats['most_used'] as $row)
                                <tr>
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ $row->medicine->name ?? '—' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ $row->total_used }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="px-4 py-3 text-sm text-gray-500 text-center">No treatments in this range.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Payment methods -->
            <div class="bg-white shadow-sm rounded-lg p-4 sm:p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Payments by Method</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Method</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Count</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($paymentStats['payment_methods'] as $method)
                                <tr>
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ ucfirst($method->payment_method) }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ $method->count }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 text-right">₹{{ number_format($method->total, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-3 text-sm text-gray-500 text-center">No payments in this range.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Treatment distribution -->
        <div class="bg-white shadow-sm rounded-lg p-4 sm:p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Treatments by Type</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Count</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($treatmentDistribution as $treatment)
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-900">{{ ucfirst($treatment->type_of_treatment) }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ $treatment->total }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="px-4 py-3 text-sm text-gray-500 text-center">No treatments in this range.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            new Chart(document.getElementById('visitTrendChart'), {
                type: 'line',
                data: {
                    labels: {!! json_encode($visitTrend->pluck('date')) !!},
                    datasets: [{
                        label: 'Visits',
                        data: {!! json_encode($visitTrend->pluck('total')) !!},
                        borderColor: '#4F46E5',
                        backgroundColor: 'rgba(79, 70, 229, 0.1)',
                        fill: true,
                        tension: 0.2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
                }
            });
        </script>
    @endpush
</x-app-layout>
