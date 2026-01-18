<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Certificate Request Details') }}
            </h2>
            <a href="{{ route('admin.certificate-requests.index') }}" class="text-blue-600 hover:text-blue-900 dark:text-blue-400">
                {{ __('Back to Requests') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <!-- Status -->
                    <div class="mb-6">
                        <div class="flex items-center space-x-3">
                            <h3 class="text-lg font-semibold">{{ __('Status') }}:</h3>
                            @if($certificateRequest->status === 'pending')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                    {{ __('Pending') }}
                                </span>
                            @elseif($certificateRequest->status === 'approved')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                    {{ __('Approved') }}
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                                    {{ __('Rejected') }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Request Details -->
                    <div class="space-y-4 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-gray-400">
                                {{ __('Full Name') }}
                            </label>
                            <p class="text-gray-900 dark:text-white mt-1">{{ $certificateRequest->full_name }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-gray-400">
                                {{ __('Email') }}
                            </label>
                            <p class="text-gray-900 dark:text-white mt-1">
                                <a href="mailto:{{ $certificateRequest->email }}" class="text-blue-600 hover:text-blue-900 dark:text-blue-400">
                                    {{ $certificateRequest->email }}
                                </a>
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-gray-400">
                                {{ __('Address') }}
                            </label>
                            <p class="text-gray-900 dark:text-white mt-1">{{ $certificateRequest->address ?? __('Not provided') }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-gray-400">
                                {{ __('Certificate Type') }}
                            </label>
                            <p class="text-gray-900 dark:text-white mt-1">
                                {{ \App\Models\CertificateLog::getTypes()[$certificateRequest->certificate_type] ?? $certificateRequest->certificate_type }}
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-gray-400">
                                {{ __('Purpose') }}
                            </label>
                            <p class="text-gray-900 dark:text-white mt-1">{{ $certificateRequest->purpose }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-gray-400">
                                {{ __('Requested On') }}
                            </label>
                            <p class="text-gray-900 dark:text-white mt-1">{{ $certificateRequest->created_at->format('F d, Y H:i A') }}</p>
                        </div>

                        @if($certificateRequest->approved_at)
                            <div>
                                <label class="block text-sm font-medium text-gray-600 dark:text-gray-400">
                                    {{ __('Processed On') }}
                                </label>
                                <p class="text-gray-900 dark:text-white mt-1">{{ $certificateRequest->approved_at->format('F d, Y H:i A') }}</p>
                            </div>

                            @if($certificateRequest->approvedBy)
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 dark:text-gray-400">
                                        {{ __('Processed By') }}
                                    </label>
                                    <p class="text-gray-900 dark:text-white mt-1">{{ $certificateRequest->approvedBy->name }}</p>
                                </div>
                            @endif
                        @endif

                        @if($certificateRequest->rejection_reason)
                            <div>
                                <label class="block text-sm font-medium text-gray-600 dark:text-gray-400">
                                    {{ __('Rejection Reason') }}
                                </label>
                                <p class="text-gray-900 dark:text-white mt-1">{{ $certificateRequest->rejection_reason }}</p>
                            </div>
                        @endif
                    </div>

                    <!-- Actions -->
                    @if($certificateRequest->isPending())
                        <div class="flex space-x-3">
                            <form action="{{ route('admin.certificate-requests.approve', $certificateRequest) }}" method="POST">
                                @csrf
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                    {{ __('Approve & Generate Certificate') }}
                                </button>
                            </form>
                            <form action="{{ route('admin.certificate-requests.store-rejection', $certificateRequest) }}" method="POST">
                                @csrf
                                <input type="hidden" name="rejection_reason" value="Rejected by admin">
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                    {{ __('Reject Request') }}
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
