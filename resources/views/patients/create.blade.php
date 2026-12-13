<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight">
            {{ __('Add New Patient') }}
        </h2>
    </x-slot>

    @php
        $labelClass = 'block text-sm font-medium text-gray-700';
        $inputClass = 'mt-1 block w-full min-h-[42px] px-3 py-2 text-sm border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 focus:outline-none transition-colors';
        $errorClass = 'mt-1 text-sm text-red-600';
    @endphp

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('patients.store') }}" class="space-y-6">
                @csrf

                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-4 sm:p-6">
                    <div class="border-b border-gray-200 pb-3 mb-5">
                        <h3 class="text-base font-semibold text-gray-900">Patient Details</h3>
                        <p class="text-sm text-gray-500">Who is visiting the clinic?</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="{{ $labelClass }}">
                                Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}"
                                class="{{ $inputClass }}" autocomplete="name" required autofocus>
                            @error('name')
                                <p class="{{ $errorClass }}">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="contact" class="{{ $labelClass }}">
                                Contact Number <span class="text-red-500">*</span>
                            </label>
                            <input type="tel" name="contact" id="contact" value="{{ old('contact') }}"
                                class="{{ $inputClass }}" autocomplete="tel" inputmode="tel" maxlength="20"
                                placeholder="e.g. 98765 43210" required>
                            <p class="mt-1 text-xs text-gray-500">Mobile or landline number.</p>
                            @error('contact')
                                <p class="{{ $errorClass }}">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="age" class="{{ $labelClass }}">
                                Age <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="age" id="age" value="{{ old('age') }}"
                                class="{{ $inputClass }}" inputmode="numeric" min="0" max="150" required>
                            @error('age')
                                <p class="{{ $errorClass }}">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="gender" class="{{ $labelClass }}">
                                Gender <span class="text-red-500">*</span>
                            </label>
                            <select name="gender" id="gender" class="{{ $inputClass }}" required>
                                <option value="">Select gender</option>
                                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('gender')
                                <p class="{{ $errorClass }}">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="address" class="{{ $labelClass }}">
                                Address <span class="text-red-500">*</span>
                            </label>
                            <textarea name="address" id="address" rows="2" class="{{ $inputClass }}"
                                autocomplete="street-address" required>{{ old('address') }}</textarea>
                            @error('address')
                                <p class="{{ $errorClass }}">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-4 sm:p-6">
                    <label for="is_regular"
                        class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 p-3 hover:bg-gray-50 has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50">
                        <input type="checkbox" name="is_regular" id="is_regular" value="1"
                            class="mt-0.5 h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                            {{ old('is_regular') ? 'checked' : '' }}>
                        <span>
                            <span class="block text-sm font-medium text-gray-900">Regular Patient</span>
                            <span class="block text-xs text-gray-500">Mark this if the patient visits regularly for treatment.</span>
                        </span>
                    </label>
                </div>

                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <a href="{{ route('patients.index') }}"
                        class="inline-flex w-full items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50 sm:w-auto">
                        Cancel
                    </a>
                    <button type="submit"
                        class="inline-flex w-full items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto">
                        Save Patient
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
