<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Enrollments') }}
        </h2>
    </x-slot>
    
            <div class="py-12">
          

                @can('manage enrollments')
                    <div class="mb-6">
                        <a href="{{ route('enrollments.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                            {{ __('Add Enrollment') }}
                        </a>
                    </div>
                @endcan

                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gray-100 border-b-2 border-gray-300">
                                    <th class="px-4 py-3 text-left">{{ __('Student') }}</th>
                                   
                                    <th class="px-4 py-3 text-left">{{ __('Status') }}</th>
                                    <th class="px-4 py-3 text-left">{{ __('Submitted') }}</th>
                                    <th class="px-4 py-3 text-left">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                            <tbody>
                                @forelse ($enrollments as $enrollment)
                                    <tr>
                                         <td class="px-4 py-3">{{ $enrollment->student->name }}</td>
                                
                                            <td class="px-4 py-3">
                                                <span class="px-3 py-1 rounded text-sm font-semibold 
                                                    @if($enrollment->status === 'pending') bg-yellow-100 text-yellow-800
                                                    @elseif($enrollment->status === 'cashier_approved') bg-blue-100 text-blue-800
                                                    @elseif($enrollment->status === 'registrar_approved') bg-purple-100 text-purple-800
                                                    @elseif($enrollment->status === 'enrolled') bg-green-100 text-green-800
                                                    @else bg-red-100 text-red-800 @endif">
                                                    {{ ucfirst(str_replace('_', ' ', $enrollment->status)) }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3">{{ $enrollment->submitted_at ? $enrollment->submitted_at->timezone('Asia/Manila')->format('M d, Y') : 'N/A' }}</td>
                                            <td class="px-4 py-3">
                                                <a href="{{ route('enrollments.show', $enrollment) }}" class="text-blue-600 hover:text-blue-800 mr-2">
                                                    {{ __('View') }}
                                                </a>
                                                @if(auth()->user()->hasAnyRole(['cashier', 'registrar', 'principal']) && $enrollment->status !== 'enrolled' && $enrollment->status !== 'rejected')
                                                <a href="{{ route('enrollments.show', $enrollment) }}#approve" class="text-green-600 hover:text-green-800">
                                                {{ __('Review') }}
                                                    </a>
                                                @endif
                                            </td>
                                    </tr>
                                 
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                                            {{ __('No enrollments found') }}
                                        </td>
                                    </tr>
                        
                                    
                                @endforelse
                            </tbody>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $enrollments->links() }}
            </div>
        </div>
    </div>
</x-app-layout>