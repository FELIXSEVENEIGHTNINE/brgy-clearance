<x-guest-layout>
    <div class="mb-4 text-center">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">
            {{ __('Certificate Request Submitted!') }}
        </h1>
        <p class="text-gray-600 dark:text-gray-400">
            {{ __('Your request has been received and is pending approval.') }}
        </p>
    </div>

    <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-6 mb-6">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <svg class="h-6 w-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-blue-800 dark:text-blue-200 mb-2">
                    {{ __('What\'s Next?') }}
                </h3>
                <ul class="text-sm text-blue-700 dark:text-blue-300 space-y-2">
                    <li>✓ {{ __('Your certificate request has been submitted.') }}</li>
                    <li>✓ {{ __('Our admin will review your request shortly.') }}</li>
                    <li>✓ {{ __('Once approved, your certificate will be generated and sent to your email.') }}</li>
                    <li>✓ {{ __('You will receive a notification when your certificate is ready.') }}</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="text-center">
        <p class="text-gray-600 dark:text-gray-400 mb-4">
            {{ __('Thank you for submitting your request. We will process it as soon as possible.') }}
        </p>
        
        <a href="{{ route('home') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-sm text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
            {{ __('Back to Home') }}
        </a>
    </div>
</x-guest-layout>
