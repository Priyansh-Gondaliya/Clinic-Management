<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight">
                {{ __('Keyboard Shortcuts') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-4 sm:p-6 bg-white border-b border-gray-200">
                    <p class="text-gray-600">
                        The application does not include a JavaScript framework (no Livewire/Alpine/Vue).
                        Use the browser shortcuts below for common tasks.
                    </p>
                    <ul class="mt-4 space-y-2 text-sm text-gray-700">
                        <li><kbd class="px-2 py-1 bg-gray-100 border rounded">Ctrl</kbd> + <kbd class="px-2 py-1 bg-gray-100 border rounded">C</kbd> — Open a new tab (browser)</li>
                        <li><kbd class="px-2 py-1 bg-gray-100 border rounded">Ctrl</kbd> + <kbd class="px-2 py-1 bg-gray-100 border rounded">T</kbd> — New tab (browser)</li>
                        <li><kbd class="px-2 py-1 bg-gray-100 border rounded">Ctrl</kbd> + <kbd class="px-2 py-1 bg-gray-100 border rounded">W</kbd> — Close tab (browser)</li>
                        <li><kbd class="px-2 py-1 bg-gray-100 border rounded">F5</kbd> / <kbd class="px-2 py-1 bg-gray-100 border rounded">Cmd</kbd> + <kbd class="px-2 py-1 bg-gray-100 border rounded">+ R</kbd> — Refresh the page</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
