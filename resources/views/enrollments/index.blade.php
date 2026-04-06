<x-app-layout>


<div class="p-6">

    <!-- Header -->
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-gray-800">Enrollments</h1>

        @can('create enrollments')
        <a href="{{ route('enrollments.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
            + New Enrollment
        </a>
        @endcan
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif
{{-- Search Form --}}
<form method="GET" class="mb-4 grid grid-cols-1 md:grid-cols-4 gap-2">

    <!-- 🔍 Search -->
    <input type="text" name="search"
           value="{{ request('search') }}"
           placeholder="Search student, parent..."
           class="border rounded px-3 py-2">

    <!-- 📊 Status Filter -->
    <select name="status" class="border rounded px-3 py-2">
        <option value="">All Status</option>
        @foreach(['pending','cashier_approved','registrar_approved','principal_approved','enrolled','rejected'] as $status)
            <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                {{ ucfirst(str_replace('_',' ',$status)) }}
            </option>
        @endforeach
    </select>

    <!-- 🎓 Grade Filter -->
    <select name="grade" class="border rounded px-3 py-2">
        <option value="">All Grades</option>
        @foreach(['Grade 1','Grade 2','Grade 3','Grade 4','Grade 5','Grade 6'] as $grade)
            <option value="{{ $grade }}" {{ request('grade') == $grade ? 'selected' : '' }}>
                {{ $grade }}
            </option>
        @endforeach
    </select>

    <!-- Buttons -->
    <div class="flex gap-2">
        <button class="bg-blue-600 text-white px-4 py-2 rounded">Filter</button>

        <a href="{{ route('enrollments.index') }}"
           class="bg-gray-300 px-4 py-2 rounded text-center">
            Reset
        </a>
    </div>

</form>

    <!-- Table -->
    <div class="bg-red-100 shadow rounded-lg overflow-hidden">
        <table class="w-full bg-white">
            <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Student</th>
                    {{-- <th class="px-4 py-3">Parent</th> --}}
                    <th class="px-4 py-3">Level</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Submitted</th>
                    <th class="px-4 py-3">Notes</th>
                    <th class="px-4 py-3 text-center">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @forelse($enrollments as $enrollment)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $enrollment->id }}</td>
                    <td class="px-4 py-3">
                        {{ $enrollment->student->name ?? 'N/A' }}
                    </td>
                    {{-- <td class="px-4 py-3">
                        {{ $enrollment->parent->name ?? 'N/A' }}
                    </td> --}}
                     <td class="px-4 py-3 border-b">{{ $enrollment->grade_level ?? '-' }}</td>

                    <!-- Status Badge -->
                    <td class="px-4 py-3">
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
                    </td>

                    <td class="px-4 py-3">
                        {{ $enrollment->submitted_at?->format('Y-m-d') ?? '-' }}
                    </td>

                    <td class="px-4 py-3">
                        {{ Str::limit($enrollment->notes, 30) }}
                    </td>

                    <!-- Actions -->
                <td class="px-2 py-1 text-center">
    <div class="flex justify-center space-x-2 items-center">
        @can('view enrollments')
        <a href="{{ route('enrollments.show', $enrollment) }}"
           class="text-blue-600 hover:text-blue-800">👁️</a>
        @endcan

        @can('edit enrollments')
        <a href="{{ route('enrollments.edit', $enrollment) }}"
           class="text-green-600 hover:text-green-800">✏️</a>
        @endcan

        @can('delete enrollments')
        <form action="{{ route('enrollments.destroy', $enrollment) }}" method="POST"
              onsubmit="return confirm('Delete this enrollment?')" class="inline">
            @csrf
            @method('DELETE')
            <button class="text-red-600 hover:text-red-800">🗑️</button>
        </form>
        @endcan

        @canany(['approve enrollment cashier','approve enrollment registrar','approve enrollment principal'])
        <form action="{{ route('enrollments.approve', $enrollment) }}" method="POST" class="inline">
            @csrf
            <button class="text-purple-600 hover:text-purple-800">✅</button>
        </form>
        @endcanany
    </div>
</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center px-4 py-6 text-gray-500">
                        No enrollments found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
</x-app-layout>