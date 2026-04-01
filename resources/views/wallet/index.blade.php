<x-app-layout>
    <div class="flex overflow-hidden text-slate-800">

        <div class="flex-1 flex flex-col overflow-hidden">
            <main class="flex-1 overflow-y-auto p-4 md:p-8 bg-slate-50/50">

                <!-- HEADER -->
                <div class="mb-6">
                    <h1 class="text-2xl font-extrabold text-slate-900">Wallet Management</h1>
                    <p class="text-slate-500 text-sm">View balances, top-up wallets, and monitor transactions</p>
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

                <!-- WALLET CARDS -->
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">

                    <div class="bg-blue-600 text-white rounded-2xl p-6 shadow-md">
                        <div class="text-lg font-semibold">Wallet Balance</div>
                        <div class="mt-2 text-2xl font-bold">₹{{ auth()->user()->wallet->balance }}</div>
                    </div>

                    <div class="bg-yellow-500 text-white rounded-2xl p-6 shadow-md">
                        <div class="text-lg font-semibold">Today's Total Credit</div>
                        <div class="mt-2 text-2xl font-bold">
                            ₹{{ auth()->user()->wallet->transactions()->whereDate('created_at', today())->where('confirmed', 1)->where('amount','>',0)->sum('amount') }}
                        </div>
                    </div>

                    <div class="bg-green-600 text-white rounded-2xl p-6 shadow-md">
                        <div class="text-lg font-semibold">Today's Total Debit</div>
                        <div class="mt-2 text-2xl font-bold">
                            ₹{{ auth()->user()->wallet->transactions()->whereDate('created_at', today())->where('amount','<',0)->where('confirmed', 1)->sum('amount') }}
                        </div>
                    </div>

                    <div class="bg-red-600 text-white rounded-2xl p-6 shadow-md">
                        <div class="text-lg font-semibold">Transactions Today</div>
                        <div class="mt-2 text-2xl font-bold">
                            {{ auth()->user()->wallet->transactions()->whereDate('created_at', today())->where('confirmed', 1)->count() }}
                        </div>
                    </div>

                </div>

                <!-- MAIN CONTENT GRID -->
                <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">

                    <!-- LEFT SIDE: WALLET TOPUP FORM -->
                    <div class="xl:col-span-1">
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">

                            <h2 class="font-bold text-lg mb-4">Wallet Topup</h2>

                            <form action="{{ route('wallet.store') }}" method="POST" class="space-y-6">
                                @csrf

                                <div>
                                    <label class="block text-sm font-bold mb-2">Payment Method <span class="text-red-500">*</span></label>
                                    <select name="method" required
                                        class="w-full px-4 py-3 border border-slate-200 rounded-xl bg-slate-50 focus:ring-2 focus:ring-blue-600">
                                        <option value="">Select Method</option>
                                        <option value="paytm">Paytm</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-bold mb-2">Amount (₹) <span class="text-red-500">*</span></label>
                                    <input type="number" name="amount" required
                                        class="w-full px-4 py-3 border rounded-xl bg-slate-50 focus:ring-2 focus:ring-blue-600">
                                </div>

                                <div>
                                    <label class="block text-sm font-bold mb-2">T-PIN <span class="text-red-500">*</span></label>
                                    <input type="password" name="tpin" maxlength="6" minlength="6" required
                                        class="w-full px-4 py-3 border rounded-xl bg-slate-50 focus:ring-2 focus:ring-blue-600">
                                </div>

                                <div class="flex justify-end">
                                    <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-xl font-bold">
                                        Pay Now
                                    </button>
                                </div>
                            </form>

                        </div>
                    </div>

                    <!-- RIGHT SIDE: TRANSACTION HISTORY -->
                    <div class="xl:col-span-2">
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-auto">

                            <div class="p-4 border-b font-bold">Wallet Topup History</div>

                            <table class="min-w-full divide-y divide-slate-200 text-sm" id="datatablesSimple">
                                <thead class="bg-slate-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left font-semibold">TXN ID</th>
                                        <th class="px-6 py-3 text-left font-semibold">Amount</th>
                                        <th class="px-6 py-3 text-left font-semibold">Method</th>
                                        <th class="px-6 py-3 text-left font-semibold">Balance</th>
                                        <th class="px-6 py-3 text-left font-semibold">Date</th>
                                        <th class="px-6 py-3 text-left font-semibold">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($transactions as $item)
                                        <tr>
                                            <td class="px-6 py-3">{{ $item->uuid }}</td>
                                            <td class="px-6 py-3">₹{{ $item->amount }}</td>
                                            <td class="px-6 py-3">{{ strtoupper($item->meta['meta']['gateway'] ?? 'UPI') }}</td>
                                            <td class="px-6 py-3">₹{{ $item->meta['meta']['new_balance'] ?? 0 }}</td>
                                            <td class="px-6 py-3">{{ $item->created_at }}</td>
                                            <td class="px-6 py-3">
                                                @if ($item->meta['status'] == 'PENDING')
                                                    <span class="px-2 py-1 rounded-full bg-yellow-200 text-yellow-800 text-xs">Pending</span>
                                                @elseif ($item->meta['status'] == 'SUCCESS')
                                                    <span class="px-2 py-1 rounded-full bg-green-200 text-green-800 text-xs">Success</span>
                                                @else
                                                    <span class="px-2 py-1 rounded-full bg-red-200 text-red-800 text-xs">{{ ucfirst($item->meta['status']) }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        </div>
                    </div>

                </div>

            </main>
        </div>
    </div>
</x-app-layout>