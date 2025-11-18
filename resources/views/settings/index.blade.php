@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">System Settings</h1>
        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Manage school and system configuration</p>
    </div>

    @if(session('success'))
    <div class="mb-4 p-4 bg-[#e6f4f4] dark:bg-[#1f5555]/20 border border-[#99d6d6] dark:border-[#256565] rounded-lg">
        <p class="text-[#2d7a7a] dark:text-[#66b3b3]">{{ session('success') }}</p>
    </div>
    @endif

    <form action="{{ route('settings.update') }}" method="POST">
        @csrf
        @method('PUT')

        <!-- School Information -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined">school</span>
                School Information
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label for="school_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        School Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="school_name" 
                           id="school_name" 
                           value="{{ old('school_name', $settings['school_name']->setting_value ?? '') }}"
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-[#be9a6c] dark:bg-gray-700 dark:text-gray-100"
                           required>
                    @error('school_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="school_address" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        School Address
                    </label>
                    <textarea name="school_address" 
                              id="school_address" 
                              rows="3"
                              class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-[#be9a6c] dark:bg-gray-700 dark:text-gray-100">{{ old('school_address', $settings['school_address']->setting_value ?? '') }}</textarea>
                    @error('school_address')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="school_phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Phone Number
                    </label>
                    <input type="text" 
                           name="school_phone" 
                           id="school_phone" 
                           value="{{ old('school_phone', $settings['school_phone']->setting_value ?? '') }}"
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-[#be9a6c] dark:bg-gray-700 dark:text-gray-100">
                    @error('school_phone')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="school_email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Email Address
                    </label>
                    <input type="email" 
                           name="school_email" 
                           id="school_email" 
                           value="{{ old('school_email', $settings['school_email']->setting_value ?? '') }}"
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-[#be9a6c] dark:bg-gray-700 dark:text-gray-100">
                    @error('school_email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="school_website" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Website URL
                    </label>
                    <input type="url" 
                           name="school_website" 
                           id="school_website" 
                           value="{{ old('school_website', $settings['school_website']->setting_value ?? '') }}"
                           placeholder="https://example.com"
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-[#be9a6c] dark:bg-gray-700 dark:text-gray-100">
                    @error('school_website')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Academic Year Settings -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined">calendar_today</span>
                Academic Year
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="academic_year_start" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Academic Year Start Date
                    </label>
                    <input type="date" 
                           name="academic_year_start" 
                           id="academic_year_start" 
                           value="{{ old('academic_year_start', $settings['academic_year_start']->setting_value ?? '') }}"
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-[#be9a6c] dark:bg-gray-700 dark:text-gray-100">
                    @error('academic_year_start')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="academic_year_end" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Academic Year End Date
                    </label>
                    <input type="date" 
                           name="academic_year_end" 
                           id="academic_year_end" 
                           value="{{ old('academic_year_end', $settings['academic_year_end']->setting_value ?? '') }}"
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-[#be9a6c] dark:bg-gray-700 dark:text-gray-100">
                    @error('academic_year_end')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- System Settings -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined">settings</span>
                System Configuration
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="currency" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Currency
                    </label>
                    <select name="currency" 
                            id="currency" 
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-[#be9a6c] dark:bg-gray-700 dark:text-gray-100">
                        <option value="UGX" {{ old('currency', $settings['currency']->setting_value ?? 'UGX') == 'UGX' ? 'selected' : '' }}>UGX - Ugandan Shilling</option>
                        <option value="USD" {{ old('currency', $settings['currency']->setting_value ?? '') == 'USD' ? 'selected' : '' }}>USD - US Dollar</option>
                        <option value="EUR" {{ old('currency', $settings['currency']->setting_value ?? '') == 'EUR' ? 'selected' : '' }}>EUR - Euro</option>
                        <option value="GBP" {{ old('currency', $settings['currency']->setting_value ?? '') == 'GBP' ? 'selected' : '' }}>GBP - British Pound</option>
                    </select>
                    @error('currency')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="timezone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Timezone
                    </label>
                    <select name="timezone" 
                            id="timezone" 
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-[#be9a6c] dark:bg-gray-700 dark:text-gray-100">
                        <option value="Africa/Kampala" {{ old('timezone', $settings['timezone']->setting_value ?? 'Africa/Kampala') == 'Africa/Kampala' ? 'selected' : '' }}>Africa/Kampala (EAT)</option>
                        <option value="Africa/Nairobi" {{ old('timezone', $settings['timezone']->setting_value ?? '') == 'Africa/Nairobi' ? 'selected' : '' }}>Africa/Nairobi (EAT)</option>
                        <option value="UTC" {{ old('timezone', $settings['timezone']->setting_value ?? '') == 'UTC' ? 'selected' : '' }}>UTC</option>
                    </select>
                    @error('timezone')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="date_format" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Date Format
                    </label>
                    <select name="date_format" 
                            id="date_format" 
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-[#be9a6c] dark:bg-gray-700 dark:text-gray-100">
                        <option value="Y-m-d" {{ old('date_format', $settings['date_format']->setting_value ?? 'Y-m-d') == 'Y-m-d' ? 'selected' : '' }}>YYYY-MM-DD (2025-11-08)</option>
                        <option value="d/m/Y" {{ old('date_format', $settings['date_format']->setting_value ?? '') == 'd/m/Y' ? 'selected' : '' }}>DD/MM/YYYY (08/11/2025)</option>
                        <option value="m/d/Y" {{ old('date_format', $settings['date_format']->setting_value ?? '') == 'm/d/Y' ? 'selected' : '' }}>MM/DD/YYYY (11/08/2025)</option>
                    </select>
                    @error('date_format')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="time_format" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Time Format
                    </label>
                    <select name="time_format" 
                            id="time_format" 
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-[#be9a6c] dark:bg-gray-700 dark:text-gray-100">
                        <option value="H:i" {{ old('time_format', $settings['time_format']->setting_value ?? 'H:i') == 'H:i' ? 'selected' : '' }}>24 Hour (14:30)</option>
                        <option value="h:i A" {{ old('time_format', $settings['time_format']->setting_value ?? '') == 'h:i A' ? 'selected' : '' }}>12 Hour (02:30 PM)</option>
                    </select>
                    @error('time_format')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Save Button -->
        <div class="flex justify-end">
            <button type="submit" 
                    class="px-6 py-2 bg-[#be9a6c] hover:bg-[#a68558] text-white rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">save</span>
                Save Settings
            </button>
        </div>
    </form>
</div>
@endsection
