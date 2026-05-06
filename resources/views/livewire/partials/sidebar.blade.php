<aside
    class="fixed inset-y-0 left-0 z-50 w-64 bg-white/90 backdrop-blur-sm border-r border-slate-200/80 shadow-xl transform transition-transform duration-300 ease-in-out sidebar-transition lg:relative lg:translate-x-0"
    :class="{ '-translate-x-full': !sidebarOpen, 'translate-x-0': sidebarOpen }" aria-label="Sidebar Navigation">

    <div class="flex flex-col h-full">
        <!-- Logo area with gradient and subtle shadow -->
        <div
            class="flex items-center justify-center h-16 px-4 border-b border-slate-200/80 bg-gradient-to-r from-white to-slate-50/50">
            <h1
                class="text-xl font-bold bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500 bg-clip-text text-transparent drop-shadow-sm">
                Regulator Hub
            </h1>
        </div>

        <!-- Main navigation -->
        <nav class="flex-1 px-3 py-5 space-y-1.5">
            <!-- Dashboard link -->
            <a wire:navigate href="{{ route('regulator.dashboard') }}" class="group flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-all duration-200
                      {{ request()->routeIs('regulator.dashboard')
    ? 'bg-indigo-50 text-indigo-700 shadow-sm ring-1 ring-indigo-200'
    : 'text-slate-600 hover:bg-slate-100 hover:text-indigo-600 hover:shadow-sm' }}">
                <svg class="w-5 h-5 mr-3 flex-shrink-0 transition-colors {{ request()->routeIs('regulator.dashboard') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-500' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span>Dashboard</span>
                @if(request()->routeIs('regulator.dashboard'))
                    <span class="ml-auto w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                @endif
            </a>

            <!-- Companies link -->
            <a wire:navigate href="{{ route('regulator.companies') }}" class="group flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-all duration-200
                      {{ request()->routeIs('regulator.companies')
    ? 'bg-indigo-50 text-indigo-700 shadow-sm ring-1 ring-indigo-200'
    : 'text-slate-600 hover:bg-slate-100 hover:text-indigo-600 hover:shadow-sm' }}">
                <svg class="w-5 h-5 mr-3 flex-shrink-0 transition-colors {{ request()->routeIs('regulator.companies') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-500' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                <span>Companies</span>
                @if(request()->routeIs('regulator.companies'))
                    <span class="ml-auto w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                @endif
            </a>
        </nav>

        <!-- Footer / User section -->
        <div class="p-4 border-t border-slate-200/80 mt-auto">
            <div class="mb-3 px-2 py-1.5 rounded-lg bg-slate-50/50">
                <p class="text-xs font-medium text-slate-500 truncate">Signed in as</p>
                <p class="text-sm font-semibold text-slate-700 truncate">{{ auth()->user()->name ?? 'Regulator' }}</p>
            </div>
            <!-- Livewire logout button (component) -->
            <div class="w-full">
                <button wire:click="logout"
                    class="flex w-full items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-red-600 bg-red-50/50 rounded-xl hover:bg-red-100 hover:text-red-700 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-red-500/50">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>Logout</span>
                </button>
            </div>
        </div>
    </div>
</aside>