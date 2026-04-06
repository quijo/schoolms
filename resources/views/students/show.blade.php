<x-app-layout>

<div class="container mx-auto p-4">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Student Details</h1>
        <a href="{{ route('students.index') }}" 
           class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M15 19l-7-7 7-7"></path>
            </svg>
            Back
        </a>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <h2 class="font-semibold text-gray-700">Full Name</h2>
                <p class="text-gray-900">{{ $student->first_name }} {{ $student->middle_name ?? '' }} {{ $student->last_name }}</p>
            </div>
            <div>
                <h2 class="font-semibold text-gray-700">Email</h2>
                <p class="text-gray-900">{{ $student->email ?? 'N/A' }}</p>
            </div>
            <div>
                <h2 class="font-semibold text-gray-700">Phone</h2>
                <p class="text-gray-900">{{ $student->phone ?? 'N/A' }}</p>
            </div>
            <div>
                <h2 class="font-semibold text-gray-700">Gender</h2>
                <p class="text-gray-900">{{ $student->gender ?? 'N/A' }}</p>
            </div>
                    <div
                    <p class="text-gray-600 text-sm">{{ __('Email Verified') }}</p>
                                <p class="text-gray-800">
                                    @if($student->email_verified_at)
                                        <span class="text-green-600">✓ {{ $student->email_verified_at->format('M d, Y g:i A') }}</span>
                                    @else
                                        <span class="text-red-600">✗ {{ __('Not verified') }}</span>
                                    @endif
                                </p>
                        </div>
            <div>
                <h2 class="font-semibold text-gray-700">Address</h2>
                <p class="text-gray-900">{{ $student->address ?? 'N/A' }}</p>
            </div>
        </div>

        <div class="mt-6 flex space-x-2">
            <a href="{{ route('students.edit', $student->id) }}" 
               class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M11 4h6m-6 4h6M5 20h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v11a2 2 0 002 2z"></path>
                </svg>
                Edit
            </a>

            <form action="{{ route('students.destroy', $student->id) }}" method="POST" 
                  onsubmit="return confirm('Are you sure you want to delete this student?');">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    Delete
                </button>
            </form>
        </div>
    </div>
</div>

</x-app-layout>