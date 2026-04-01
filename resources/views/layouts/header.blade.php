<header class="h-20 glass-header sticky top-0 z-10 px-8 flex items-center justify-between">
    <div class="flex items-center gap-4">
        <button class="lg:hidden text-slate-500 hover:text-blue-600 transition">
            <i class="fas fa-bars text-2xl"></i>
        </button>
        <div class="hidden md:flex relative group">
            <i
                class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400 group-focus-within:text-blue-600 transition-colors"></i>
            <input type="text" placeholder="Search users, TXN ID, mobile no..."
                class="pl-11 pr-4 py-2.5 bg-slate-100/50 border border-slate-200 rounded-full text-sm focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all w-80 font-medium placeholder-slate-400">
        </div>
    </div>

    <div class="flex items-center gap-5">

        <div
            class="hidden md:flex items-center bg-white border border-slate-200 pl-4 pr-1.5 py-1.5 rounded-full shadow-sm hover:border-blue-300 transition-colors">
            <div class="flex flex-col mr-4">
                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest leading-none mb-0.5">Main
                    Wallet</span>
                <div class="flex items-center gap-2">
                    <span class="text-sm font-extrabold text-slate-800 tracking-tight" id="walletBalanceText">₹
                        ••••••</span>
                </div>
            </div>
            <button onclick="toggleBalance()"
                class="w-8 h-8 rounded-full bg-slate-50 hover:bg-blue-50 text-slate-400 hover:text-blue-600 flex items-center justify-center transition-colors focus:outline-none"
                title="Show/Hide Balance">
                <i id="balanceEyeIcon" class="fas fa-eye-slash text-sm"></i>
            </button>
            <button
                class="w-8 h-8 ml-1 rounded-full bg-blue-600 hover:bg-blue-700 text-white flex items-center justify-center transition-colors shadow-md shadow-blue-600/20"
                title="Add Funds">
                <i class="fas fa-plus text-sm"></i>
            </button>
        </div>
        <div class="w-px h-8 bg-slate-200 mx-1 hidden sm:block"></div>
        <a class="dropdown-item" href="{{ route('transaction-pin.index') }}">Change T-pin</a>
        <div class="w-px h-8 bg-slate-200 mx-1 hidden sm:block"></div>

        <div class="relative cursor-pointer group p-2">
            <i class="fas fa-bell text-xl text-slate-500 group-hover:text-blue-600 transition-colors"></i>
            <span class="absolute top-1 right-1 flex h-4 w-4">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-4 w-4 bg-red-500 border-2 border-white"></span>
            </span>
        </div>
    </div>
</header>
