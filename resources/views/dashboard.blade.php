<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <!-- Quick Actions -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
            <a href="{{ route('visits.create') }}" class="flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 px-4 rounded-lg text-sm">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                New Visit
            </a>
            <a href="{{ route('patients.create') }}" class="flex items-center justify-center gap-2 bg-white hover:bg-gray-50 border border-gray-300 text-gray-800 font-semibold py-2.5 px-4 rounded-lg text-sm">
                <svg class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                New Patient
            </a>
            <a href="{{ route('payments.pending') }}" class="flex items-center justify-center gap-2 bg-white hover:bg-gray-50 border border-gray-300 text-gray-800 font-semibold py-2.5 px-4 rounded-lg text-sm">
                <svg class="h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Pending Payments
            </a>
            <a href="{{ route('medicines.index') }}" class="flex items-center justify-center gap-2 bg-white hover:bg-gray-50 border border-gray-300 text-gray-800 font-semibold py-2.5 px-4 rounded-lg text-sm">
                <svg class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Medicines
            </a>
        </div>

        <!-- Today's Statistics -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-6 mb-6">
            <div class="bg-white overflow-hidden shadow-sm rounded-lg p-4 sm:p-6">
                <div class="text-gray-900 text-xl font-semibold mb-2">Today's Visits</div>
                <div class="text-3xl font-bold text-indigo-600">{{ $todayStats['visits'] }}</div>
            </div>
            <div class="bg-white overflow-hidden shadow-sm rounded-lg p-4 sm:p-6">
                <div class="text-gray-900 text-xl font-semibold mb-2">New Patients</div>
                <div class="text-3xl font-bold text-green-600">{{ $todayStats['new_patients'] }}</div>
            </div>
            <div class="bg-white overflow-hidden shadow-sm rounded-lg p-4 sm:p-6">
                <div class="text-gray-900 text-xl font-semibold mb-2">Today's Income</div>
                <div class="text-3xl font-bold text-blue-600">₹{{ number_format($todayStats['income']) }}</div>
            </div>
            <div class="bg-white overflow-hidden shadow-sm rounded-lg p-4 sm:p-6">
                <div class="text-gray-900 text-xl font-semibold mb-2">Pending Payments</div>
                <div class="text-3xl font-bold text-red-600">{{ $todayStats['pending_payments'] }}</div>
            </div>
        </div>

        <!-- Medicine Alerts -->
        @if($medicineAlerts['low_stock'] > 0 || $medicineAlerts['expired'] > 0)
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-yellow-700">
                        @if($medicineAlerts['low_stock'] > 0)
                            <span class="font-medium">{{ $medicineAlerts['low_stock'] }} medicines</span> are running low on stock.
                        @endif
                        @if($medicineAlerts['expired'] > 0)
                            <span class="font-medium">{{ $medicineAlerts['expired'] }} medicines</span> have expired.
                        @endif
                    </p>
                </div>
            </div>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Monthly Visits Chart -->
            <div class="bg-white overflow-hidden shadow-sm rounded-lg p-4 sm:p-6">
                <h3 class="text-lg font-semibold mb-4">Monthly Visits</h3>
                <div style="height: 300px; position: relative;">
                    <canvas id="visitsChart"></canvas>
                </div>
            </div>

            <!-- Medicine Usage Chart -->
            <div class="bg-white overflow-hidden shadow-sm rounded-lg p-4 sm:p-6">
                <h3 class="text-lg font-semibold mb-4">Medicine Usage</h3>
                <div style="height: 300px; position: relative;">
                    <canvas id="medicineChart"></canvas>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
            <!-- Recent Visits -->
            <div class="bg-white overflow-hidden shadow-sm rounded-lg p-4 sm:p-6">
                <h3 class="text-lg font-semibold mb-4">Recent Visits</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient</th>
                                <th class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($recentVisits as $visit)
                            <tr>
                                <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $visit->patient->name }}
                                </td>
                                <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-500">
                                    {{ $visit->visit_date->format('M d, Y') }}
                                </td>
                                <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-500">
                                    @if($visit->payment->is_paid)
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Paid</span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Pending</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Recent Payments -->
            <div class="bg-white overflow-hidden shadow-sm rounded-lg p-4 sm:p-6">
                <h3 class="text-lg font-semibold mb-4">Recent Payments</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient</th>
                                <th class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                <th class="px-3 py-3 sm:px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Method</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($recentPayments as $payment)
                            <tr>
                                <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $payment->visit->patient->name }}
                                </td>
                                <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-500">
                                    ₹{{ number_format($payment->amount_paid) }}
                                </td>
                                <td class="px-3 py-4 sm:px-6 whitespace-nowrap text-sm text-gray-500">
                                    {{ ucfirst($payment->payment_method) }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function initializeCharts() {
            // Set global chart defaults
            const chartDefaults = {
                font: { size: 12 },
                plugins: {
                    tooltip: {
                        backgroundColor: 'rgba(17, 24, 39, 0.8)',
                        padding: 12,
                        titleFont: { size: 13, weight: '600' },
                        bodyFont: { size: 12 },
                        bodySpacing: 6,
                        cornerRadius: 8
                    }
                }
            };
            Object.assign(Chart.defaults, chartDefaults);

            // Monthly Visits Chart
            const visitsData = {
                labels: {!! json_encode($monthlyVisits->pluck('month')) !!},
                datasets: [{
                    label: 'Number of Visits',
                    data: {!! json_encode($monthlyVisits->pluck('total')) !!},
                    borderColor: 'rgb(79, 70, 229)',
                    backgroundColor: 'rgba(79, 70, 229, 0.1)',
                    borderWidth: 2,
                    tension: 0.3,
                    fill: true,
                    pointBackgroundColor: 'rgb(79, 70, 229)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }],
            };

            const visitsOptions = {
                responsive: true,
                maintainAspectRatio: true,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            title: function(context) {
                                return context[0].label;
                            },
                            label: function(context) {
                                return `Visits: ${context.raw}`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            maxTicksLimit: 5
                        },
                        grid: {
                            color: 'rgba(156, 163, 175, 0.1)',
                            drawBorder: false
                        },
                        // Prevent continuous scaling
                        min: 0,
                        // Set a reasonable max value based on your data
                        suggestedMax: Math.max(...{!! json_encode($monthlyVisits->pluck('total')) !!}) * 1.2
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            };

            // Medicine Usage Chart
            const medicineData = {
                labels: {!! json_encode($medicineUsage->pluck('name')) !!},
                datasets: [{
                    data: {!! json_encode($medicineUsage->pluck('total_used')) !!},
                    backgroundColor: [
                        'rgba(79, 70, 229, 0.9)',
                        'rgba(59, 130, 246, 0.9)',
                        'rgba(16, 185, 129, 0.9)',
                        'rgba(245, 158, 11, 0.9)',
                        'rgba(239, 68, 68, 0.9)'
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            };

            const medicineOptions = {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((value / total) * 100).toFixed(1);
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                },
                // Prevent continuous animation
                animation: {
                    duration: 0 // general animation time
                },
                hover: {
                    animationDuration: 0 // duration of animations when hovering an item
                },
                responsiveAnimationDuration: 0 // animation duration after a resize
            };

            try {
                // Initialize Visits Chart
                const visitsCtx = document.getElementById('visitsChart');
                if (visitsCtx) {
                    new Chart(visitsCtx.getContext('2d'), {
                        type: 'line',
                        data: visitsData,
                        options: visitsOptions
                    });
                }

                // Initialize Medicine Usage Chart
                const medicineCtx = document.getElementById('medicineChart');
                if (medicineCtx) {
                    new Chart(medicineCtx.getContext('2d'), {
                        type: 'doughnut',
                        data: medicineData,
                        options: medicineOptions
                    });
                }
            } catch (error) {
                console.error('Error initializing charts:', error);
            }
        }

        // Initialize charts when DOM is ready and ensure they're only initialized once
        let chartsInitialized = false;
        
        function initChartsOnce() {
            if (!chartsInitialized) {
                initializeCharts();
                chartsInitialized = true;
            }
        }
        
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initChartsOnce);
        } else {
            initChartsOnce();
        }
        
        // Prevent continuous reinitialization on window resize
        window.addEventListener('resize', function() {
            // No need to reinitialize charts on resize
        });
    </script>
    @endpush
</x-app-layout>