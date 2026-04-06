{{-- resources/views/students/edit.blade.php --}}
<x-app-layout>
<div class="container mx-auto p-4">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Edit Student</h1>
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
        <form action="{{ route('students.update', $student->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- First Name --}}
            <div class="mb-4">
                <label for="first_name" class="block text-gray-700 font-medium mb-2">First Name</label>
                <input type="text" name="first_name" id="first_name" 
                       value="{{ old('first_name', $student->first_name) }}" 
                       class="border rounded px-4 py-2 w-full">
                @error('first_name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Last Name --}}
            <div class="mb-4">
                <label for="last_name" class="block text-gray-700 font-medium mb-2">Last Name</label>
                <input type="text" name="last_name" id="last_name" 
                       value="{{ old('last_name', $student->last_name) }}" 
                       class="border rounded px-4 py-2 w-full">
                @error('last_name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Middle Name --}}
            <div class="mb-4">
                <label for="middle_name" class="block text-gray-700 font-medium mb-2">Middle Name</label>
                <input type="text" name="middle_name" id="middle_name" 
                       value="{{ old('middle_name', $student->middle_name) }}" 
                       class="border rounded px-4 py-2 w-full">
                @error('middle_name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div class="mb-4">
                <label for="email" class="block text-gray-700 font-medium mb-2">Email</label>
                <input type="email" name="email" id="email" 
                       value="{{ old('email', $student->email) }}" 
                       class="border rounded px-4 py-2 w-full">
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Phone --}}
            <div class="mb-4">
                <label for="phone" class="block text-gray-700 font-medium mb-2">Phone</label>
                <input type="text" name="phone" id="phone" 
                       value="{{ old('phone', $student->phone) }}" 
                       class="border rounded px-4 py-2 w-full">
                @error('phone')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Gender --}}
            <div class="mb-4">
                <label for="gender" class="block text-gray-700 font-medium mb-2">Gender</label>
                <select name="gender" id="gender" class="border rounded px-4 py-2 w-full">
                    <option value="">Select Gender</option>
                    <option value="Male" {{ old('gender', $student->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender', $student->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                </select>
                @error('gender')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Birthdate --}}
            <div class="mb-4">
                <label for="birthdate" class="block text-gray-700 font-medium mb-2">Birthdate</label>
                <input type="date" name="birthdate" id="birthdate" 
       value="{{ old('birthdate', $student->birthdate?->format('Y-m-d')) }}" 
       class="border rounded px-4 py-2 w-full">
                @error('birthdate')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Address --}}
            <div class="mb-4">
                <label for="address" class="block text-gray-700 font-medium mb-2">Address</label>
                <textarea name="address" id="address" rows="3" 
                          class="border rounded px-4 py-2 w-full">{{ old('address', $student->address) }}</textarea>
                @error('address')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit --}}
            <div class="mt-6">
                <button type="submit" 
                        class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M12 4v16m8-8H4"></path>
                    </svg>
                    Update Student
                </button>
            </div>
        </form>
    </div>
</div>
</x-app-layout>