<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Submit Enrollment') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                <form action="{{ route('enrollments.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Student Selection (for parents) -->
                    @if(auth()->user()->hasRole(['parent', 'admin']))
                        <div>
                            <label for="student_id" class="block text-gray-700 text-sm font-bold mb-2">{{ __('Select Student') }}</label>
                            <select id="student_id" name="student_id" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-blue-500">
                                <option value="">{{ __('Choose a student') }}</option>
                                @foreach($students as $student)
                               
                                    <option value="{{ $student->id }}">{{ $student->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @else
                        <input type="hidden" name="student_id" value="{{ auth()->id() }}">
                    @endif

                    <!-- Submit Button -->
                    <div class="flex gap-3 justify-end pt-6 border-t border-gray-200">
                        <a href="{{ route('enrollments.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                            {{ __('Cancel') }}
                        </a>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                            {{ __('Submit Enrollment') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>