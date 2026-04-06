{{-- resources/views/enrollments/create.blade.php --}}
<x-app-layout>

<div class="max-w-4xl mx-auto p-6 bg-white shadow rounded-lg">
    <h2 class="text-2xl font-bold mb-6">Create Enrollment</h2>

    {{-- Errors --}}
    @if ($errors->any())
        <div class="bg-red-100 text-red-800 p-4 rounded mb-6">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('enrollments.store') }}" method="POST">
        @csrf

        {{-- Student --}}
        <div class="mb-4">
            <label for="student_id" class="block font-medium mb-1">Student</label>
            <select name="student_id" id="student_id" class="w-full border rounded px-3 py-2">
                <option value="">Select Student</option>
                @forelse($students as $student)
                    <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                        {{ $student->first_name }} {{ $student->last_name }}
                    </option>
                @empty
                    <option value="">No students available</option>
                @endforelse
            </select>
            @error('student_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Parent --}}
        {{-- <div class="mb-4">
            <label for="parent_id" class="block font-medium mb-1">Parent (Optional)</label>
            <select name="parent_id" id="parent_id" class="w-full border rounded px-3 py-2">
                <option value="">Select Parent</option>
                @forelse($parents as $parent)
                    <option value="{{ $parent->id }}" {{ old('parent_id') == $parent->id ? 'selected' : '' }}>
                        {{ $parent->name ?? 'Parent #' . $parent->id }}
                    </option>
                @empty
                    <option value="">No parents available</option>
                @endforelse
            </select>
            @error('parent_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div> --}}

        {{-- Grade Level --}}
        <div class="mb-4">
            <label for="grade_level" class="block font-medium mb-1">Grade Level</label>
            <select name="grade_level" id="grade_level" class="w-full border rounded px-3 py-2">
                <option value="">Select Grade Level</option>
                @forelse($levels as $level)
                    <option value="{{ $level }}" {{ old('grade_level') == $level ? 'selected' : '' }}>
                        {{ $level }}
                    </option>
                @empty
                    <option value="">No levels available</option>
                @endforelse
            </select>
            @error('grade_level')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Notes --}}
        <div class="mb-4">
            <label for="notes" class="block font-medium mb-1">Notes (Optional)</label>
            <textarea name="notes" id="notes" rows="3" 
                      class="w-full border rounded px-3 py-2">{{ old('notes') }}</textarea>
            @error('notes')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Requirements --}}
        <div class="mb-4">
            <label for="requirements" class="block font-medium mb-1">
                Requirements (Optional, comma-separated)
            </label>
            <input type="text" name="requirements" id="requirements" 
                   class="w-full border rounded px-3 py-2"
                   value="{{ old('requirements') }}"
                   placeholder="e.g. birth certificate, report card">
            @error('requirements')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Submit --}}
        <div class="flex justify-end">
            <button type="submit" 
                    class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                Submit Enrollment
            </button>
        </div>
    </form>
</div>

</x-app-layout>