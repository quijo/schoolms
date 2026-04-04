<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('User Management') }}
            </h2>
            <div class="flex gap-2">
                @can('create users')
                    <a href="{{ route('users.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                        {{ __('Add User') }}
                    </a>
                @endcan

                @can('submit enrollment')
                    <a href="{{ route('enrollments.create') }}" class="bg-indigo-500 hover:bg-indigo-600 text-white font-bold py-2 px-4 rounded">
                        {{ __('Enroll Student') }}
                    </a>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Filters and Search -->
            <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6 mb-6">
                <form method="GET" action="{{ route('users.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">{{ __('Search') }}</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Name or email..." 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">{{ __('Role') }}</label>
                        <select name="role" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-blue-500">
                            <option value="">{{ __('All Roles') }}</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}" {{ request('role') === $role->name ? 'selected' : '' }}>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">{{ __('Status') }}</label>
                        <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-blue-500">
                            <option value="">{{ __('All Statuses') }}</option>
                            @foreach($statuses as $value => $label)
                                <option value="{{ $value }}" {{ request('status') === $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex gap-2 items-end">
                        <button type="submit" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                            {{ __('Filter') }}
                        </button>
                        <a href="{{ route('users.index') }}" class="flex-1 text-center bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                            {{ __('Reset') }}
                        </a>
                        @can('view users')
                            <a href="{{ route('users.export', request()->query()) }}" class="flex-1 text-center bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded">
                                {{ __('Export') }}
                            </a>
                        @endcan
                    </div>
                </form>
            </div>

            <!-- Users Table -->
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <form method="POST" action="#" id="bulkForm" class="p-6">
                    @csrf
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gray-100 border-b-2 border-gray-300">
                                    <th class="px-4 py-3 text-left">
                                        <input type="checkbox" id="selectAll" class="rounded">
                                    </th>
                                    <th class="px-4 py-3 text-left">
                                        <a href="{{ route('users.index', array_merge(request()->query(), ['sort_by' => 'name', 'sort_order' => request('sort_order') === 'asc' ? 'desc' : 'asc'])) }}" class="hover:text-blue-600">
                                            {{ __('Name') }}
                                        </a>
                                    </th>
                                    <th class="px-4 py-3 text-left">{{ __('Email') }}</th>
                                    <th class="px-4 py-3 text-left">{{ __('Roles') }}</th>
                                    <th class="px-4 py-3 text-left">
                                        <a href="{{ route('users.index', array_merge(request()->query(), ['sort_by' => 'status', 'sort_order' => request('sort_order') === 'asc' ? 'desc' : 'asc'])) }}" class="hover:text-blue-600">
                                            {{ __('Status') }}
                                        </a>
                                    </th>
                                    <th class="px-4 py-3 text-left">
                                        <a href="{{ route('users.index', array_merge(request()->query(), ['sort_by' => 'created_at', 'sort_order' => request('sort_order') === 'asc' ? 'desc' : 'asc'])) }}" class="hover:text-blue-600">
                                            {{ __('Created') }}
                                        </a>
                                    </th>
                                    <th class="px-4 py-3 text-left">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $user)
                                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                                        <td class="px-4 py-3">
                                            <input type="checkbox" name="user_ids[]" value="{{ $user->id }}" class="user-checkbox rounded">
                                        </td>
                                        <td class="px-4 py-3 font-semibold">{{ $user->name }}</td>
                                        <td class="px-4 py-3">{{ $user->email }}</td>
                                        <td class="px-4 py-3">
                                            <div class="flex flex-wrap gap-1">
                                                @forelse($user->roles as $role)
                                                    <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">
                                                        {{ $role->name }}
                                                    </span>
                                                @empty
                                                    <span class="text-gray-500">{{ __('No roles') }}</span>
                                                @endforelse
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="px-3 py-1 rounded text-sm font-semibold 
                                                {{ $user->status === 'active' ? 'bg-green-100 text-green-800' : ($user->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                                {{ ucfirst($user->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $user->created_at->timezone('Asia/Manila')->format('M d, Y') }}</td>
                                        <td class="px-4 py-3 flex gap-2">
                                            <a href="{{ route('users.show', $user) }}" class="text-blue-600 hover:text-blue-800">
                                                {{ __('View') }}
                                            </a>
                                            @can('edit users')
                                                <a href="{{ route('users.edit', $user) }}" class="text-yellow-600 hover:text-yellow-800">
                                                    {{ __('Edit') }}
                                                </a>
                                            @endcan
                                            @can('delete users')
                                                <form action="{{ route('users.destroy', $user) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('Are you sure?')">
                                                        {{ __('Delete') }}
                                                    </button>
                                                </form>
                                            @endcan
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                            {{ __('No users found') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Bulk Actions -->
                    @if($users->count() > 0)
                        <div class="mt-6 p-4 bg-gray-50 rounded border border-gray-200">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2">{{ __('Bulk Status Update') }}</label>
                                    <div class="flex gap-2">
                                        <select name="status" class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-blue-500">
                                            <option value="">{{ __('Select Status') }}</option>
                                            @foreach($statuses as $value => $label)
                                                <option value="{{ $value }}">{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <button type="button" onclick="bulkUpdateStatus()" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                                            {{ __('Update') }}
                                        </button>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2">{{ __('Bulk Assign Role') }}</label>
                                    <div class="flex gap-2">
                                        <select name="role_id" class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-blue-500">
                                            <option value="">{{ __('Select Role') }}</option>
                                            @foreach($roles as $role)
                                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                                            @endforeach
                                        </select>
                                        <button type="button" onclick="bulkAssignRole()" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                                            {{ __('Assign') }}
                                        </button>
                                    </div>
                                </div>

                                <div class="flex items-end">
                                    <button type="button" onclick="bulkDelete()" class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded">
                                        {{ __('Bulk Delete') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endif
                </form>
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $users->links() }}
            </div>
        </div>
    </div>

    <script>
        // Select/Deselect all checkboxes
        document.getElementById('selectAll').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.user-checkbox');
            checkboxes.forEach(cb => cb.checked = this.checked);
        });

        function getSelectedUsers() {
            const checkboxes = document.querySelectorAll('.user-checkbox:checked');
            if (checkboxes.length === 0) {
                alert('Please select at least one user');
                return false;
            }
            return Array.from(checkboxes).map(cb => cb.value);
        }

        function bulkDelete() {
            const userIds = getSelectedUsers();
            if (!userIds) return;
            
            if (confirm('Are you sure you want to delete these users? This action cannot be undone.')) {
                const form = document.getElementById('bulkForm');
                form.action = '{{ route("users.bulk-delete") }}';
                form.method = 'POST';
                form.submit();
            }
        }

        function bulkAssignRole() {
            const userIds = getSelectedUsers();
            if (!userIds) return;

            const roleId = document.querySelector('select[name="role_id"]').value;
            if (!roleId) {
                alert('Please select a role');
                return;
            }

            const form = document.getElementById('bulkForm');
            form.action = '{{ route("users.bulk-assign-role") }}';
            form.method = 'POST';
            
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'role_id';
            input.value = roleId;
            form.appendChild(input);
            
            form.submit();
        }

        function bulkUpdateStatus() {
            const userIds = getSelectedUsers();
            if (!userIds) return;

            const status = document.querySelector('select[name="status"]').value;
            if (!status) {
                alert('Please select a status');
                return;
            }

            const form = document.getElementById('bulkForm');
            form.action = '{{ route("users.bulk-update-status") }}';
            form.method = 'POST';
            
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'status';
            input.value = status;
            form.appendChild(input);
            
            form.submit();
        }
    </script>
</x-app-layout>
