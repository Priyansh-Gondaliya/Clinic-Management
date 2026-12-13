<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight">
            {{ __('Reports & Analytics') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-4 sm:p-6 bg-white border-b border-gray-200">
                    <p class="text-gray-600">Available reports:</p>
                    <ul class="mt-4 space-y-2">
                        <li>
                            <a href="{{ route('reports.pending') }}" class="text-indigo-600 hover:text-indigo-900">Pending Payments Report</a>
                        </li>
                        <li>
                            <a href="{{ route('reports.overview') }}" class="text-indigo-600 hover:text-indigo-900">Clinic Overview Report</a>
                        </li>
                        <li>
                            <a href="{{ route('reports.inventory') }}" class="text-indigo-600 hover:text-indigo-900">Medicine Inventory Report</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
