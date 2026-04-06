{{-- resources/views/students/index.blade.php --}}
<x-app-layout>


<div class="container mx-auto p-4">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Students</h1>
        <a href="{{ route('students.create') }}" 
           class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M12 4v16m8-8H4"></path>
            </svg>
            Add Student
        </a>
    </div>

    {{-- Search Form --}}
    <form action="{{ route('students.index') }}" method="GET" class="mb-4">
        <input type="text" name="search" placeholder="Search by name or email" 
               value="{{ request('search') }}" 
               class="border rounded px-4 py-2 w-full md:w-1/3">
    </form>

    {{-- Students Table --}}
    <div class="bg-white shadow rounded-lg overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Phone</th>
                    <th class="px-4 py-3">Gender</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                <tr class="border-b">
                    <td class="px-4 py-3">{{ $student->id }}</td>
                    <td class="px-4 py-3">{{ $student->first_name }} {{ $student->last_name }}</td>
                    <td class="px-4 py-3">{{ $student->email ?? 'N/A' }}</td>
                    <td class="px-4 py-3">{{ $student->phone ?? 'N/A' }}</td>
                    <td class="px-4 py-3">{{ $student->gender ?? 'N/A' }}</td>
                    <td class="px-4 py-3 flex space-x-2">
                        <a href="{{ route('students.show', $student->id) }}" 
                           class="text-blue-500 hover:text-blue-700" title="View">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </a>
                        <a href="{{ route('students.edit', $student->id) }}" 
                           class="text-green-500 hover:text-green-700" title="Edit">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M11 4h6m-6 4h6M5 20h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v11a2 2 0 002 2z"></path>
                            </svg>
                        </a>
                        <form action="{{ route('students.destroy', $student->id) }}" method="POST" 
                              onsubmit="return confirm('Are you sure?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700" title="Delete">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                          d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-3 text-center text-gray-500">No students found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $students->links() }}
    </div>
</div>
</x-app-layout>