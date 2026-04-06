<aside id="sidebar" class="fixed left-0 top-16 w-64 h-[calc(100vh-64px)] bg-gradient-to-b from-gray-900 to-gray-800 text-white overflow-y-auto transition-all duration-300 z-40 md:translate-x-0 -translate-x-full"
       x-data="{ sidebarOpen: true }">
    
    <!-- User Profile Section -->
    <div class="px-6 py-8 border-b border-gray-700">
        <div class="flex items-center space-x-3">
            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center font-bold text-lg">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold truncate">{{ auth()->user()->name }}</p>
                <p class="text-xs text-gray-400 truncate">{{ auth()->user()->email }}</p>
            </div>
        </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="px-4 py-6 space-y-2">
        
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" 
           class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9m-9 4v4m0 0H9m3 0h3"></path>
            </svg>
            <span class="font-medium">Dashboard</span>
        </a>
         {{-- <a href="{{ route('enrollments.index') }}"
                       class="flex items-center px-4 py-2 rounded-lg transition-all duration-200 text-sm {{ request()->routeIs('enrollments.index') ? 'bg-blue-600 text-white' : 'text-gray-400 hover:bg-gray-700 hover:text-white' }}">
                        <span class="w-2 h-2 rounded-full bg-current mr-2"></span>
                        Enrollments
        </a> --}}

        <!-- Users Management -->
        @can('view users')
            <div x-data="{ open: {{ request()->routeIs(['users.*']) ? 'true' : 'false' }} }">
                <button @click="open = !open"
                        class="w-full flex items-center px-4 py-3 rounded-lg transition-all duration-200 text-gray-300 hover:bg-gray-700 hover:text-white group">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 8.048M15 19H9a6 6 0 016-6h.01M3 20a6 6 0 016-6h6a6 6 0 016 6v1H3v-1z"></path>
                    </svg>
                    <span class="font-medium flex-1 text-left">User Management</span>
                    <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                    </svg>
                </button>
                
                <!-- Submenu -->
                <div x-show="open" x-transition class="mt-1 space-y-1 pl-4">
                    <a href="{{ route('users.index') }}"
                       class="flex items-center px-4 py-2 rounded-lg transition-all duration-200 text-sm {{ request()->routeIs('users.index') ? 'bg-blue-600 text-white' : 'text-gray-400 hover:bg-gray-700 hover:text-white' }}">
                        <span class="w-2 h-2 rounded-full bg-current mr-2"></span>
                        All Users
                    </a>
                   
                    @can('create users')
                        <a href="{{ route('users.create') }}"
                           class="flex items-center px-4 py-2 rounded-lg transition-all duration-200 text-sm {{ request()->routeIs('users.create') ? 'bg-blue-600 text-white' : 'text-gray-400 hover:bg-gray-700 hover:text-white' }}">
                            <span class="w-2 h-2 rounded-full bg-current mr-2"></span>
                            Add User
                        </a>
                    @endcan
                    
                </div>
            </div>
        @endcan

        {{-- HR --}}
       

        <!-- Profile -->
        <a href="{{ route('profile.edit') }}" 
           class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('profile.*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            <span class="font-medium">My Profile</span>
        </a>

        <a href="{{ route('enrollments.index') }}" 
            class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('enrollments.index') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                        d="M9 17v-2a4 4 0 014-4h4M9 7h6m-6 4h6m-6 4h6M5 7h.01M5 11h.01M5 15h.01"></path>
                </svg>

                <span class="font-medium">Enrollments</span>
        </a>

        <a href="{{ route('students.index') }}" 
            class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('students.index') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                        d="M9 17v-2a4 4 0 014-4h4M9 7h6m-6 4h6m-6 4h6M5 7h.01M5 11h.01M5 15h.01"></path>
                </svg>

                <span class="font-medium">Students</span>
        </a>

        <hr class="border-gray-700 my-4">

        <!-- Settings Section -->
        <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider px-4 py-2">Settings</div>

        <!-- Admin Panel (if applicable) -->
        @can('manage users')
            <a href="{{ route('users.index') }}" 
               class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 text-gray-300 hover:bg-gray-700 hover:text-white">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <span class="font-medium">Settings</span>
            </a>
        @endcan

    </nav>

    <!-- Logout Button -->
    <div class="sticky bottom-0 px-4 py-6 border-t border-gray-700 bg-gradient-to-t from-gray-900">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center px-4 py-3 rounded-lg transition-all duration-200 text-gray-300 hover:bg-red-600/20 hover:text-red-400 group">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                </svg>
                <span class="font-medium">Logout</span>
            </button>
        </form>
    </div>

</aside>

<script>
    // Sidebar toggle for mobile
    document.getElementById('sidebar-toggle-btn')?.addEventListener('click', function() {
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('-translate-x-full');
    });

    // Close sidebar when clicking on a link on mobile
    const sidebarLinks = document.querySelectorAll('#sidebar a');
    sidebarLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth < 768) {
                const sidebar = document.getElementById('sidebar');
                sidebar.classList.add('-translate-x-full');
            }
        });
    });

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(event) {
        const sidebar = document.getElementById('sidebar');
        const toggle = document.getElementById('sidebar-toggle-btn');
        if (!sidebar.contains(event.target) && !toggle.contains(event.target)) {
            if (window.innerWidth < 768) {
                sidebar.classList.add('-translate-x-full');
            }
        }
    });
</script>
