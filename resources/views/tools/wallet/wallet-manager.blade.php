<x-app-layout>
    <div class="flex h-screen overflow-hidden text-slate-800">

        <div class="flex-1 flex flex-col overflow-hidden">
            <main class="flex-1 overflow-y-auto p-4 md:p-8 bg-slate-50/50">

                <!-- HEADER -->
                <div class="mb-6">
                    <h1 class="text-2xl font-extrabold text-slate-900">Fund Management</h1>
                    <p class="text-slate-500 text-sm">Credit or debit user wallets</p>
                </div>

                <!-- ALERTS -->
                @if ($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-xl">
                        <ul class="text-sm">
                            @foreach ($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('message'))
                    <div class="mb-4 bg-blue-100 border border-blue-300 text-blue-700 px-4 py-3 rounded-xl">
                        {{ session('message') }}
                    </div>
                @endif

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">

                    <!-- LEFT SIDE -->
                    <div class="xl:col-span-2">
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm">

                            <form action="{{ route('wallet-manager.store') }}" method="POST">
                                @csrf

                                <div class="p-8 space-y-8">

                                    <!-- USER SEARCH -->
                                    <div>
                                        <label class="block text-sm font-bold mb-2">
                                            1. Select User <span class="text-red-500">*</span>
                                        </label>

                                        <div class="relative">
                                            <input type="text" id="userSearch" placeholder="Search user..."
                                                class="w-full px-4 py-3 border border-slate-200 rounded-xl bg-slate-50 focus:ring-2 focus:ring-blue-600">

                                            <input type="hidden" name="username" id="selectedUser" required>

                                            <div id="userDropdown"
                                                class="absolute z-20 w-full bg-white border rounded-xl mt-2 max-h-60 overflow-y-auto hidden">

                                                @foreach ($users as $user)
                                                    <div onclick="selectUser('{{ $user->id }}','{{ $user->username }} - {{ $user->name }}')"
                                                        class="px-4 py-2 hover:bg-blue-50 cursor-pointer text-sm">
                                                        {{ $user->username }} - {{ $user->name }}
                                                        <span
                                                            class="text-xs text-slate-500">₹{{ $user->wallet->balance }}</span>
                                                    </div>
                                                @endforeach

                                            </div>
                                        </div>
                                    </div>

                                    <!-- TYPE -->
                                    <div>
                                        <label class="block text-sm font-bold mb-3">
                                            2. Transaction Type
                                        </label>

                                        <div class="grid grid-cols-2 gap-4">
                                            <label>
                                                <input type="radio" name="type" value="deposit" required
                                                    class="hidden peer">
                                                <div
                                                    class="p-4 border rounded-xl bg-slate-50 peer-checked:border-emerald-500">
                                                    <b class="text-emerald-600">Deposit (+)</b>
                                                </div>
                                            </label>

                                            <label>
                                                <input type="radio" name="type" value="withdraw"
                                                    class="hidden peer">
                                                <div
                                                    class="p-4 border rounded-xl bg-slate-50 peer-checked:border-red-500">
                                                    <b class="text-red-600">Withdraw (-)</b>
                                                </div>
                                            </label>
                                        </div>
                                    </div>

                                    <!-- AMOUNT + TPIN -->
                                    <div class="grid md:grid-cols-2 gap-6">
                                        <div>
                                            <label class="text-sm font-bold">Amount (₹)</label>
                                            <input type="number" name="amount" required
                                                class="w-full mt-2 px-4 py-3 border rounded-xl bg-slate-50">
                                        </div>

                                        <div>
                                            <label class="text-sm font-bold">Admin T-PIN</label>
                                            <input type="password" name="tpin" required maxlength="6"
                                                class="w-full mt-2 px-4 py-3 border rounded-xl bg-slate-50">
                                        </div>
                                    </div>

                                    <!-- REMARK -->
                                    <div>
                                        <label class="text-sm font-bold">Remarks</label>
                                        <textarea name="remark" rows="2" class="w-full mt-2 px-4 py-3 border rounded-xl bg-slate-50"
                                            placeholder="Enter remark..."></textarea>
                                    </div>

                                </div>

                                <div class="p-6 bg-slate-50 flex justify-end">
                                    <button class="px-8 py-3 bg-blue-600 text-white rounded-xl font-bold">
                                        Submit
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>

                    <!-- RIGHT SIDE -->
                    {{-- <div>

                        <!-- SUMMARY -->
                        <div class="bg-white border rounded-2xl p-6 mb-6">
                            <h3 class="font-bold mb-4">Today's Summary</h3>

                            <div class="space-y-3 text-sm">
                                <div class="flex justify-between">
                                    <span>Total Credited</span>
                                    <span class="text-emerald-600 font-bold">₹45,200</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Total Debited</span>
                                    <span class="text-red-600 font-bold">₹2,100</span>
                                </div>
                            </div>
                        </div>

                        <!-- RECENT -->
                        <div class="bg-white border rounded-2xl">
                            <div class="p-4 border-b font-bold">Recent Transactions</div>

                            <div class="divide-y text-sm">

                                <div class="p-4 flex justify-between">
                                    <div>
                                        <p class="font-bold">Manoj Traders</p>
                                        <p class="text-xs text-gray-400">Wallet Load</p>
                                    </div>
                                    <span class="text-emerald-600 font-bold">+₹5000</span>
                                </div>

                                <div class="p-4 flex justify-between">
                                    <div>
                                        <p class="font-bold">Amit CSC</p>
                                        <p class="text-xs text-gray-400">Reversal</p>
                                    </div>
                                    <span class="text-red-600 font-bold">-₹120</span>
                                </div>

                                <div class="p-4 flex justify-between">
                                    <div>
                                        <p class="font-bold">Rajesh Kumar</p>
                                        <p class="text-xs text-gray-400">Manual Topup</p>
                                    </div>
                                    <span class="text-emerald-600 font-bold">+₹1000</span>
                                </div>

                            </div>
                        </div>

                    </div> --}}
                </div>

            </main>
        </div>
    </div>

    <!-- SCRIPT -->
    <script>
        const search = document.getElementById('userSearch');
        const dropdown = document.getElementById('userDropdown');

        search.addEventListener('focus', () => dropdown.classList.remove('hidden'));

        search.addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            let items = dropdown.children;

            for (let i = 0; i < items.length; i++) {
                let txt = items[i].innerText.toLowerCase();
                items[i].style.display = txt.includes(filter) ? '' : 'none';
            }
        });

        function selectUser(id, name) {
            document.getElementById('selectedUser').value = id;
            search.value = name;
            dropdown.classList.add('hidden');
        }

        // close dropdown
        document.addEventListener('click', function(e) {
            if (!search.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });
    </script>

</x-app-layout>
