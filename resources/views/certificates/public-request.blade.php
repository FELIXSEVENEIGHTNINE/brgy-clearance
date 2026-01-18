<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Request Certificate') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <p class="mb-6 text-sm text-gray-600 dark:text-gray-400">
                        Fill out the form below to request a certificate. Your certificate will be generated and sent to your email address.
                    </p>

                    <form method="POST" action="{{ route('certificates.public.store') }}">
                        @csrf

                        <!-- Full Name -->
                        <div class="mb-4">
                            <label for="full_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                {{ __('Full Name') }} <span class="text-red-500">*</span>
                            </label>
                            <input id="full_name" 
                                   type="text" 
                                   name="full_name" 
                                   class="block w-full px-4 py-2 mt-1 text-gray-900 border border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-blue-500 focus:border-blue-500 @error('full_name') border-red-500 @enderror"
                                   value="{{ old('full_name') }}"
                                   required>
                            @error('full_name')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-4">
                            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                {{ __('Email Address') }} <span class="text-red-500">*</span>
                            </label>
                            <input id="email" 
                                   type="email" 
                                   name="email" 
                                   class="block w-full px-4 py-2 mt-1 text-gray-900 border border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-blue-500 focus:border-blue-500 @error('email') border-red-500 @enderror"
                                   value="{{ old('email') }}"
                                   required>
                            @error('email')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Address -->
                        <div class="mb-4">
                            <label for="address" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                {{ __('Address') }}
                            </label>
                            <textarea id="address" 
                                      name="address" 
                                      rows="3"
                                      class="block w-full px-4 py-2 mt-1 text-gray-900 border border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-blue-500 focus:border-blue-500 @error('address') border-red-500 @enderror"
                            >{{ old('address') }}</textarea>
                            @error('address')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Certificate Type -->
                        <div class="mb-4">
                            <label for="certificate_type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                {{ __('Certificate Type') }}
                            </label>
                            <select id="certificate_type" 
                                    name="certificate_type"
                                    class="block w-full px-4 py-2 mt-1 text-gray-900 border border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-blue-500 focus:border-blue-500 @error('certificate_type') border-red-500 @enderror">
                                <option value="">-- Select Type --</option>
                                @foreach($certificateTypes as $key => $label)
                                    <option value="{{ $key }}" @selected(old('certificate_type') == $key)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('certificate_type')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Purpose -->
                        <div class="mb-6">
                            <label for="purpose" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                {{ __('Purpose') }} <span class="text-red-500">*</span>
                            </label>
                            <textarea id="purpose" 
                                      name="purpose" 
                                      rows="4"
                                      class="block w-full px-4 py-2 mt-1 text-gray-900 border border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-blue-500 focus:border-blue-500 @error('purpose') border-red-500 @enderror"
                                      placeholder="e.g., Employment, Travel, Educational purposes..."
                                      required>{{ old('purpose') }}</textarea>
                            @error('purpose')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="flex items-center justify-between">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                {{ __('Request Certificate') }}
                            </button>
                            <a href="{{ route('home') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
                                {{ __('Cancel') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
