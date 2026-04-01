<x-app-layout>
    <div class="flex h-screen overflow-hidden text-slate-800">

        <div class="flex-1 flex flex-col overflow-hidden">
            <main class="flex-1 overflow-y-auto p-4 md:p-8 bg-slate-50/50">

                <!-- HEADER -->
                <div class="mb-6">
                    <h1 class="text-2xl font-extrabold text-slate-900">Ration Verification</h1>
                    <p class="text-slate-500 text-sm">Check your Ration verification status</p>
                </div>

                <div class="grid gap-6">

                    <!-- HISTORY TABLE -->
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-auto p-6">
                        <h3 class="font-bold text-lg mb-4">Ration Verification History</h3>

                        <table class="min-w-full divide-y divide-slate-200 text-sm" id="datatablesSimple">
                            <thead class="bg-slate-100">
                                <tr>
                                    <th class="px-4 py-2 text-left font-semibold">TXN ID</th>
                                    <th class="px-4 py-2 text-left font-semibold">Ration Number</th>
                                    <th class="px-4 py-2 text-left font-semibold">Head Name</th>
                                    <th class="px-4 py-2 text-left font-semibold">Status</th>
                                    <th class="px-4 py-2 text-left font-semibold">Date</th>
                                    <th class="px-4 py-2 text-left font-semibold">Receipt</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                @forelse ($response as $item)
                                    <tr>
                                        <td class="px-4 py-2">{{ $item->application_no ?? '-' }}</td>
                                        <td class="px-4 py-2">{{ $item->parameter['ration_number'] ?? '-' }}</td>
                                        <td class="px-4 py-2">{{ $item->response_data['data']['head_name_en'] ?? '-' }}
                                        </td>
                                        <td class="px-4 py-2">
                                            @php
                                                $status = $item->response_data['status'] ?? '-';
                                                $statusClass = 'bg-yellow-100 text-yellow-700';
                                                if (strtolower($status) === 'success') {
                                                    $statusClass = 'bg-green-100 text-green-700';
                                                } elseif (strtolower($status) === 'failed') {
                                                    $statusClass = 'bg-red-100 text-red-700';
                                                }
                                            @endphp
                                            <span class="px-2 py-1 text-xs rounded-lg {{ $statusClass }}">
                                                {{ $status }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-2">{{ $item->created_at }}</td>
                                        <td class="px-4 py-2">
                                            <a href="/receipts/ration/ration-verification/{{ base64_encode($item->application_no) }}"
                                                target="_blank" class="text-blue-600 hover:underline">
                                                View
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-10 text-slate-400">
                                            No transactions found
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>

            </main>
        </div>

    </div>
</x-app-layout>
