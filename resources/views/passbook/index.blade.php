<x-app-layout>
    <div class="flex-1 flex flex-col  overflow-hidden relative p-4 md:p-8 bg-slate-50/50">

        <!-- Breadcrumb and Page Title -->
        <div class="mb-6">
            <div class="flex items-center gap-2 text-sm font-semibold text-slate-500 mb-1">
                <a href="#" class="hover:text-blue-600 transition-colors">Passbook</a>
                <span><i class="fas fa-chevron-right text-[10px]"></i></span>
                <span class="text-slate-800">Statement</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Transaction History</h1>
            <p class="text-slate-500 text-sm mt-1 font-medium">View all wallet transactions for users.</p>
        </div>

        <!-- Transaction History Table -->
        <div class="bg-white rounded-2xl shadow p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-slate-800 flex items-center gap-2">
                    <i class="fas fa-table"></i> All Transactions
                </h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collaps" id="datatablesSimple">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-4 py-2 text-left font-bold text-slate-700">TXN ID</th>
                            <th class="px-4 py-2 text-left font-bold text-slate-700">Service</th>
                            <th class="px-4 py-2 text-left font-bold text-slate-700">Amount</th>
                            <th class="px-4 py-2 text-left font-bold text-slate-700">Method</th>
                            <th class="px-4 py-2 text-left font-bold text-slate-700">Balance</th>
                            <th class="px-4 py-2 text-left font-bold text-slate-700">Date</th>
                            <th class="px-4 py-2 text-left font-bold text-slate-700">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($transactions as $item)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-4 py-2 font-medium text-slate-800">{{ $item->uuid }}</td>
                                <td class="px-4 py-2 text-slate-600">{{ $item->meta['service'] ?? '-' }}</td>
                                <td class="px-4 py-2 font-bold text-slate-800">₹{{ number_format($item->amount, 2) }}
                                </td>
                                <td class="px-4 py-2 text-slate-600">
                                    {{ strtoupper($item->meta['meta']['gateway'] ?? 'UPI') }}</td>
                                <td class="px-4 py-2 text-slate-600">
                                    Old: ₹{{ number_format($item->meta['meta']['old_balance'] ?? 0, 2) }}<br>
                                    New: ₹{{ number_format($item->meta['meta']['new_balance'] ?? 0, 2) }}
                                </td>
                                <td class="px-4 py-2 text-slate-600">{{ $item->created_at->format('d M, Y H:i') }}</td>
                                <td class="px-4 py-2">
                                    @php $status = $item->meta['status'] ?? 'UNKNOWN'; @endphp
                                    @if ($status == 'PENDING')
                                        <span
                                            class="px-2 py-1 text-xs font-bold rounded bg-yellow-100 text-yellow-800">Pending</span>
                                    @elseif ($status == 'SUCCESS')
                                        <span
                                            class="px-2 py-1 text-xs font-bold rounded bg-emerald-100 text-emerald-800">Success</span>
                                    @else
                                        <span
                                            class="px-2 py-1 text-xs font-bold rounded bg-red-100 text-red-800">{{ ucfirst(strtolower($status)) }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>



    </div>
</x-app-layout>
