<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Enrollment Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                <!-- Enrollment Info -->
                <div class="space-y-4 mb-6">
                    <div>
                        <strong>{{ __('Student:') }}</strong> {{ $enrollment->student->name }}
                    </div>
                    <div>
                        <strong>{{ __('Parent:') }}</strong> {{ $enrollment->parent ? $enrollment->parent->name : 'N/A' }}
                    </div>
                    <div>
                        <strong>{{ __('Status:') }}</strong>
                        <span class="px-3 py-1 rounded text-sm font-semibold
                            @if($enrollment->status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($enrollment->status === 'cashier_approved') bg-blue-100 text-blue-800
                            @elseif($enrollment->status === 'registrar_approved') bg-purple-100 text-purple-800
                            @elseif($enrollment->status === 'enrolled') bg-green-100 text-green-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ ucfirst(str_replace('_', ' ', $enrollment->status)) }}
                        </span>
                    </div>
                    <div>
                        <strong>{{ __('Submitted:') }}</strong> {{ $enrollment->submitted_at ? $enrollment->submitted_at->format('M d, Y H:i') : 'N/A' }}
                    </div>
                    @if($enrollment->cashier_approved_at)
                        <div>
                            <strong>{{ __('Cashier Approved:') }}</strong> {{ $enrollment->cashier_approved_at->format('M d, Y H:i') }} by {{ $enrollment->cashier->name }}
                        </div>
                    @endif
                    @if($enrollment->registrar_approved_at)
                        <div>
                            <strong>{{ __('Registrar Approved:') }}</strong> {{ $enrollment->registrar_approved_at->format('M d, Y H:i') }} by {{ $enrollment->registrar->name }}
                        </div>
                    @endif
                    @if($enrollment->principal_approved_at)
                        <div>
                            <strong>{{ __('Principal Approved:') }}</strong> {{ $enrollment->principal_approved_at->format('M d, Y H:i') }} by {{ $enrollment->principal->name }}
                        </div>
                    @endif
                    @if($enrollment->notes)
                        <div>
                            <strong>{{ __('Notes:') }}</strong> {{ $enrollment->notes }}
                        </div>
                    @endif
                </div>

                <!-- Approval Form -->
                @if(auth()->user()->hasAnyRole(['cashier', 'registrar', 'principal']) && $enrollment->status !== 'enrolled' && $enrollment->status !== 'rejected')
                    <div id="approve" class="border-t border-gray-200 pt-6">
                        <h3 class="text-lg font-semibold mb-4">{{ __('Review Enrollment') }}</h3>
                        <form action="{{ route('enrollments.approve', $enrollment) }}" method="POST" class="space-y-4">
                            @csrf

                            <!-- Notes -->
                            <div>
                                <label for="notes" class="block text-gray-700 text-sm font-bold mb-2">{{ __('Notes/Comments') }}</label>
                                <textarea id="notes" name="notes" rows="3"
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-blue-500"></textarea>
                            </div>

                            <!-- Requirements for Registrar -->
                            @if(auth()->user()->hasRole('registrar'))
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2">{{ __('Requirements Check') }}</label>
                                    <div class="space-y-2">
                                        <label class="flex items-center">
                                            <input type="checkbox" name="requirements[birth_certificate]" value="1" class="rounded border-gray-300">
                                            <span class="ml-2">Birth Certificate</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="checkbox" name="requirements[report_card]" value="1" class="rounded border-gray-300">
                                            <span class="ml-2">Report Card</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="checkbox" name="requirements[medical_certificate]" value="1" class="rounded border-gray-300">
                                            <span class="ml-2">Medical Certificate</span>
                                        </label>
                                    </div>
                                </div>
                            @endif

                            <!-- Action Buttons -->
                            <div class="flex gap-3 justify-end">
                                <button type="submit" name="action" value="reject" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded">
                                    {{ __('Reject') }}
                                </button>
                                <button type="submit" name="action" value="approve" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded">
                                    {{ __('Approve') }}
                                </button>
                            </div>
                        </form>
                    </div>
                @endif

                <!-- Back Button -->
                <div class="mt-6">
                    <a href="{{ route('enrollments.index') }}" class="text-blue-600 hover:text-blue-800">
                        {{ __('← Back to Enrollments') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>