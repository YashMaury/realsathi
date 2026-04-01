<aside
    class="w-[280px] bg-white border-r border-slate-200 flex flex-col hidden lg:flex shadow-[4px_0_24px_rgba(0,0,0,0.02)] z-20 relative">
    <div class="h-20 flex items-center px-8 border-b border-slate-100 shrink-0">
        <a href="#" class="text-3xl font-extrabold tracking-tight">
            <span class="text-blue-700">{{ env('APP_NAME') }}</span>
        </a>
    </div>

    <div class="p-6 shrink-0">
        <div
            class="bg-gradient-to-br from-slate-50 to-blue-50/30 rounded-2xl p-4 border border-slate-100 flex items-center gap-4 hover:border-blue-200 transition-colors cursor-pointer group">
            <div
                class="w-11 h-11 rounded-full bg-gradient-to-tr from-blue-700 to-indigo-600 text-white flex items-center justify-center text-lg font-bold shadow-lg shadow-blue-600/20 group-hover:scale-105 transition-transform">
                {{ collect(explode(' ', auth()->user()->name))->map(fn($word) => strtoupper($word[0]))->implode('') }}
            </div>
            <div>
                <h4 class="text-sm font-bold text-slate-800 leading-tight">{{ auth()->user()->getRoleNames()[0] }}</h4>
                <p class="text-xs text-blue-600 font-semibold mt-0.5">ID: {{ auth()->user()->username }}</p>
            </div>
        </div>
    </div>

    <nav class="flex-1 px-4 pb-6 space-y-1 overflow-y-auto">

        <p class="px-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 mt-2">Main Menu</p>
        <a href="{{ route('dashboard') }}"
            class="flex items-center px-4 py-3 bg-blue-50 text-blue-700 rounded-xl font-semibold text-sm group transition-all">
            <i class="fas fa-border-all w-6 text-lg"></i>
            <span>Dashboard Overview</span>
        </a>
        @if (auth()->user()->hasRole('Admin'))
            <p class="px-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 mt-6">User Management</p>
            <a href="{{ route('users.index') }}"
                class="flex items-center px-4 py-2.5 text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-xl transition-colors font-medium text-sm">
                <i class="fas fa-users-gear w-6"></i> All Members List
            </a>
            <a href="{{ route('users.create') }}"
                class="flex items-center px-4 py-2.5 text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-xl transition-colors font-medium text-sm">
                <i class="fas fa-user-plus w-6"></i> Create New Member
            </a>
            <a href="{{ route('user-role.index') }}"
                class="flex items-center px-4 py-2.5 text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-xl transition-colors font-medium text-sm">
                <i class="fas fa-sitemap w-6"></i> Role Manager
            </a>
            <a href="{{ route('user-status.index') }}"
                class="flex items-center px-4 py-2.5 text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-xl transition-colors font-medium text-sm">
                <i class="fas fa-id-card-clip w-6"></i> KYCs
            </a>
            {{-- <a href="network.html"
                class="flex items-center px-4 py-2.5 text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-xl transition-colors font-medium text-sm">
                <i class="fas fa-sitemap w-6"></i> Network Tree View
            </a> --}}
        @endif

        <p class="px-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 mt-6">Services</p>
        <a href="{{ route('services.index') }}"
            class="flex items-center px-4 py-2.5 text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-xl transition-colors font-medium text-sm">
            <i class="fas fa-cog w-6"></i> Services
        </a>
        <a href="{{ route('reports.index') }}"
            class="flex items-center px-4 py-2.5 text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-xl transition-colors font-medium text-sm">
            <i class="fas fa-list-check w-6"></i> Reports
        </a>

        <p class="px-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 mt-6">Financials & Wallet
        </p>
        <a href="{{ route('wallet.index') }}"
            class="flex items-center px-4 py-2.5 text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-xl transition-colors font-medium text-sm">
            <i class="fas fa-wallet w-6"></i> Wallet
        </a>
        <a href="{{ route('passbook.index') }}"
            class="flex items-center px-4 py-2.5 text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-xl transition-colors font-medium text-sm">
            <i class="fas fa-receipt w-6"></i> Statement
        </a>
        @if (auth()->user()->hasRole('Admin'))
            <a href="{{ route('wallet-manager.index') }}"
                class="flex items-center px-4 py-2.5 text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-xl transition-colors font-medium text-sm">
                <i class="fas fa-money-bill-transfer w-6"></i> Wallet Transfer
            </a>

            <p class="px-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 mt-6">Service Management
            </p>
            <a href="{{ route('service-pricing.index') }}"
                class="flex items-center px-4 py-2.5 text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-xl transition-colors font-medium text-sm">
                <i class="fas fa-percent w-6"></i> Commission Setup
            </a>
            <a href="{{ route('services-list.index') }}"
                class="flex items-center px-4 py-2.5 text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-xl transition-colors font-medium text-sm">
                <i class="fas fa-toggle-on w-6"></i> Service Active/Deactive
            </a>
        @endif

        <p class="px-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 mt-6">Portal Setup & Support
        </p>
        <a href="{{ route('support.index') }}"
            class="flex items-center px-4 py-2.5 text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-xl transition-colors font-medium text-sm justify-between">
            <div class="flex items-center"><i class="fas fa-headset w-6"></i> Support Tickets</div>
            <span class="bg-blue-100 text-blue-600 text-[10px] font-bold px-2 py-0.5 rounded-full">New</span>
        </a>
        @if (auth()->user()->hasRole('Admin'))
            <a href="{{ route('announcements.index') }}"
                class="flex items-center px-4 py-2.5 text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-xl transition-colors font-medium text-sm">
                <i class="fas fa-bullhorn w-6"></i> Send Broadcast
            </a>
            {{-- <a href="#"
                class="flex items-center px-4 py-2.5 text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-xl transition-colors font-medium text-sm">
                <i class="fas fa-images w-6"></i> Manage Banners
            </a> --}}
            {{-- <a href="#"
                class="flex items-center px-4 py-2.5 text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-xl transition-colors font-medium text-sm">
                <i class="fas fa-building-columns w-6"></i> Company Bank Details
            </a>
            <a href="#"
                class="flex items-center px-4 py-2.5 text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-xl transition-colors font-medium text-sm">
                <i class="fas fa-gear w-6"></i> Portal Settings
            </a> --}}
        @endif

    </nav>

    <div class="p-4 border-t border-slate-100 shrink-0">
        <form method="GET" action="{{ route('logout') }}">
            @csrf
            <button
                class="flex items-center justify-center w-full px-4 py-3 text-slate-500 hover:text-red-600 hover:bg-red-50 rounded-xl transition-all font-bold text-sm">
                <i class="fas fa-power-off mr-2"></i> Secure Logout
            </button>
        </form>
    </div>
</aside>
