<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $user->name }}
            </h2>
            <div class="flex gap-2">
                @can('edit users')
                    <a href="{{ route('users.edit', $user) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">
                        {{ __('Edit') }}
                    </a>
                @endcan
                @can('delete users')
                    <form action="{{ route('users.destroy', $user) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded" onclick="return confirm('Are you sure?')">
                            {{ __('Delete') }}
                        </button>
                    </form>
                @endcan
                <a href="{{ route('users.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                    {{ __('Back') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <!-- User Information -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Basic Info -->
                <div class="md:col-span-2 bg-white overflow-hidden shadow-sm rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">{{ __('User Information') }}</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <p class="text-gray-600 text-sm">{{ __('Full Name') }}</p>
                            <p class="text-gray-800 font-semibold">{{ $user->name }}</p>
                        </div>

                        <div>
                            <p class="text-gray-600 text-sm">{{ __('Email') }}</p>
                            <p class="text-gray-800 font-semibold">{{ $user->email }}</p>
                        </div>

                        <div>
                            <p class="text-gray-600 text-sm">{{ __('Status') }}</p>
                            <p>
                                <span class="px-3 py-1 rounded text-sm font-semibold 
                                    {{ $user->status === 'active' ? 'bg-green-100 text-green-800' : ($user->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </p>
                        </div>

                        <div>
                            <p class="text-gray-600 text-sm">{{ __('Email Verified') }}</p>
                            <p class="text-gray-800">
                                @if($user->email_verified_at)
                                    <span class="text-green-600">✓ {{ $user->email_verified_at->format('M d, Y g:i A') }}</span>
                                @else
                                    <span class="text-red-600">✗ {{ __('Not verified') }}</span>
                                @endif
                            </p>
                        </div>

                        <div>
                            <p class="text-gray-600 text-sm">{{ __('Created') }}</p>
                            <p class="text-gray-800">{{ $user->created_at->format('M d, Y g:i A') }}</p>
                        </div>

                        <div>
                            <p class="text-gray-600 text-sm">{{ __('Last Updated') }}</p>
                            <p class="text-gray-800">{{ $user->updated_at->format('M d, Y g:i A') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Roles & Permissions -->
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">{{ __('Roles & Permissions') }}</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <p class="text-gray-600 text-sm mb-2">{{ __('Roles') }}</p>
                            <div class="space-y-1">
                                @forelse($user->roles as $role)
                                    <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">
                                        {{ $role->name }}
                                    </span>
                                @empty
                                    <p class="text-gray-500 text-sm">{{ __('No roles assigned') }}</p>
                                @endforelse
                            </div>
                        </div>

                        <div>
                            <p class="text-gray-600 text-sm mb-2">{{ __('Direct Permissions') }}</p>
                            <div class="space-y-1 max-h-40 overflow-y-auto">
                                @forelse($user->permissions as $permission)
                                    <span class="block bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded">
                                        {{ $permission->name }}
                                    </span>
                                @empty
                                    <p class="text-gray-500 text-sm">{{ __('No direct permissions') }}</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Activity Log -->
            <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">{{ __('Activity Log') }}</h3>
                
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-100 border-b-2 border-gray-300">
                                <th class="px-4 py-3 text-left">{{ __('Action') }}</th>
                                <th class="px-4 py-3 text-left">{{ __('Performed By') }}</th>
                                <th class="px-4 py-3 text-left">{{ __('Date & Time') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($activities as $activity)
                                <tr class="border-b border-gray-200 hover:bg-gray-50">
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 rounded text-sm font-semibold
                                            {{ $activity->description === 'created' ? 'bg-green-100 text-green-800' : 
                                               ($activity->description === 'updated' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800') }}">
                                            {{ ucfirst($activity->description) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ optional($activity->causer)->name ?? 'System' }}
                                    </td>
                                    <td class="px-4 py-3 text-gray-600 text-sm">
                                        {{ $activity->created_at->format('M d, Y g:i A') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-8 text-center text-gray-500">
                                        {{ __('No activity recorded yet') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
