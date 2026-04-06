<x-app-layout>
    <main>
        <div class="container mx-auto px-4">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Enrollment Details</h1>
        <a href="{{ route('enrollments.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
            Back to List
        </a>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <h2 class="font-semibold text-gray-700">Student</h2>
                <p class="mt-1 text-gray-900">{{ $enrollment->student->name ?? 'N/A' }}</p>
            </div>

            <div>
                <h2 class="font-semibold text-gray-700">Parent</h2>
                <p class="mt-1 text-gray-900">{{ $enrollment->parent->name ?? 'N/A' }}</p>
            </div>

            <div>
                <h2 class="font-semibold text-gray-700">Course</h2>
                <p class="mt-1 text-gray-900">{{ $enrollment->course->name ?? 'N/A' }}</p>
            </div>

            <div>
               <select name="grade_level" id="grade_level" class="w-full border rounded px-3 py-2">
                    @if(!empty($levels) && is_array($levels) && count($levels) > 0)
                        <option value="">Select Grade Level</option>
                        @foreach($levels as $level)
                            <option value="{{ $level }}" {{ old('grade_level', $enrollment->grade_level ?? '') == $level ? 'selected' : '' }}>
                                {{ $level }}
                            </option>
                        @endforeach
                    @else
                        <option value="" disabled selected>N/A</option>
                    @endif
                </select>
            </div>

            <div>
                <h2 class="font-semibold text-gray-700">Status</h2>
                @php
                    $statusColors = [
                        'pending' => 'bg-yellow-100 text-yellow-800',
                        'cashier_approved' => 'bg-blue-100 text-blue-800',
                        'registrar_approved' => 'bg-indigo-100 text-indigo-800',
                        'principal_approved' => 'bg-purple-100 text-purple-800',
                        'enrolled' => 'bg-green-100 text-green-800',
                        'rejected' => 'bg-red-100 text-red-800',
                    ];
                @endphp
                <span class="px-2 py-1 rounded text-xs font-semibold {{ $statusColors[$enrollment->status] ?? 'bg-gray-100 text-gray-800' }}">
                    {{ ucfirst(str_replace('_', ' ', $enrollment->status)) }}
                </span>
            </div>

            <div>
                <h2 class="font-semibold text-gray-700">Submitted At</h2>
                <p class="mt-1 text-gray-900">{{ $enrollment->submitted_at?->format('Y-m-d') ?? '-' }}</p>
            </div>

            <div class="md:col-span-2">
                <h2 class="font-semibold text-gray-700">Notes</h2>
                <p class="mt-1 text-gray-900">{{ $enrollment->notes ?? '-' }}</p>
            </div>
        </div>

        <div class="mt-6 flex space-x-2">
            @can('edit enrollments')
            <a href="{{ route('enrollments.edit', $enrollment) }}" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">
                Edit
            </a>
            @endcan

            @can('delete enrollments')
            <form action="{{ route('enrollments.destroy', $enrollment) }}" method="POST" onsubmit="return confirm('Delete this enrollment?')">
                @csrf
                @method('DELETE')
                <button class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                    Delete
                </button>
            </form>
            @endcan
        </div>
    </div>
</div>
    </main>
</x-app-layout>