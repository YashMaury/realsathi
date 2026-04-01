<x-app-layout>
    <div class="p-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">Dashboard</h1>
                <p class="text-slate-500 text-sm mt-1">Overview of your wallet and transactions</p>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">

            <!-- Wallet Balance -->
            <div class="bg-blue-600 text-white rounded-2xl p-6 shadow-lg">
                <p class="text-sm font-semibold opacity-80">Wallet Balance</p>
                <h2 class="text-2xl font-bold mt-2">
                    ₹{{ auth()->user()->wallet->balance }}
                </h2>
                <a href="{{ route('wallet.index') }}" class="text-sm mt-4 inline-flex items-center gap-1 hover:underline">
                    View Details <i class="fas fa-angle-right"></i>
                </a>
            </div>

            <!-- Today's Credit -->
            <div class="bg-yellow-500 text-white rounded-2xl p-6 shadow-lg">
                <p class="text-sm font-semibold opacity-80">Today's Credit</p>
                <h2 class="text-2xl font-bold mt-2">
                    ₹{{ auth()->user()->wallet->transactions()->whereDate('created_at', today())->where('confirmed', 1)->sum('amount') }}
                </h2>
            </div>

            <!-- Today's Debit -->
            <div class="bg-green-600 text-white rounded-2xl p-6 shadow-lg">
                <p class="text-sm font-semibold opacity-80">Today's Debit</p>
                <h2 class="text-2xl font-bold mt-2">
                    ₹{{ auth()->user()->wallet->transactions()->whereDate('created_at', today())->where('amount', '<', 0)->where('confirmed', 1)->sum('amount') }}
                </h2>
            </div>

            <!-- Transactions Count -->
            <div class="bg-red-600 text-white rounded-2xl p-6 shadow-lg">
                <p class="text-sm font-semibold opacity-80">Transactions Today</p>
                <h2 class="text-2xl font-bold mt-2">
                    {{ auth()->user()->wallet->transactions()->whereDate('created_at', today())->where('confirmed', 1)->count() }}
                </h2>
            </div>

        </div>

        <!-- Chart + Announcement -->
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mb-8">

            <!-- Chart -->
            <div class="bg-white rounded-2xl shadow p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">
                    <i class="fas fa-chart-area mr-2"></i> Business Overview
                </h3>
                <canvas id="myAreaChart" class="w-full h-40"></canvas>
            </div>

            <!-- Announcements -->
            <div class="bg-white rounded-2xl shadow p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">
                    <i class="fas fa-bullhorn mr-2"></i> Announcements
                </h3>

                <div class="space-y-3 max-h-[300px] overflow-y-auto">
                    @foreach (auth()->user()->announcements() as $item)
                        <div class="bg-blue-50 text-blue-800 p-3 rounded-lg text-sm">
                            <strong>{{ $item->type }}:</strong> {{ $item->description }}
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

        <!-- Transactions Table -->
        <div class="bg-white rounded-2xl shadow p-6">
            <h3 class="text-lg font-semibold text-slate-800 mb-4">
                <i class="fas fa-table mr-2"></i> Recent Transactions
            </h3>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-left border border-slate-200 rounded-xl overflow-hidden"
                    id="datatablesSimple">
                    <thead class="bg-slate-100 text-slate-700">
                        <tr>
                            <th class="px-4 py-3">Txn ID</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Amount</th>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach (auth()->user()->transactions()->orderByDesc('created_at')->get() as $item)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3">{{ $item->uuid }}</td>
                                <td class="px-4 py-3">{{ $item->type }}</td>
                                <td class="px-4 py-3">₹{{ $item->amount }}</td>
                                <td class="px-4 py-3">{{ $item->created_at }}</td>
                                <td class="px-4 py-3">
                                    @if ($item->meta['status'] == 'PENDING')
                                        <span
                                            class="px-2 py-1 text-xs rounded-lg bg-yellow-100 text-yellow-700">Pending</span>
                                    @elseif ($item->meta['status'] == 'SUCCESS')
                                        <span
                                            class="px-2 py-1 text-xs rounded-lg bg-green-100 text-green-700">Success</span>
                                    @elseif ($item->meta['status'] == 'FAILED')
                                        <span class="px-2 py-1 text-xs rounded-lg bg-red-100 text-red-700">Failed</span>
                                    @else
                                        <span class="px-2 py-1 text-xs rounded-lg bg-gray-100 text-gray-700">
                                            {{ $item->confirmed ? 'Confirmed' : 'Pending' }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <a href="#" class="text-blue-600 hover:underline text-sm">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
    <script>
        // 2. Chart.js Setup for Volume

        // Area Chart Example
        var ctx = document.getElementById("myAreaChart");
        var myLineChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ["Mar 1", "Mar 2", "Mar 3", "Mar 4", "Mar 5", "Mar 6", "Mar 7", "Mar 8", "Mar 9", "Mar 10",
                    "Mar 11", "Mar 12", "Mar 13"
                ],
                datasets: [{
                    label: "Sessions",
                    lineTension: 0.3,
                    backgroundColor: "rgba(2,117,216,0.2)",
                    borderColor: "rgba(2,117,216,1)",
                    pointRadius: 5,
                    pointBackgroundColor: "rgba(2,117,216,1)",
                    pointBorderColor: "rgba(255,255,255,0.8)",
                    pointHoverRadius: 5,
                    pointHoverBackgroundColor: "rgba(2,117,216,1)",
                    pointHitRadius: 50,
                    pointBorderWidth: 2,
                    data: [10000, 30162, 26263, 18394, 18287, 28682, 31274, 33259, 25849, 24159, 32651,
                        31984, 38451
                    ],
                }],
            },
            options: {
                scales: {
                    xAxes: [{
                        time: {
                            unit: 'date'
                        },
                        gridLines: {
                            display: false
                        },
                        ticks: {
                            maxTicksLimit: 7
                        }
                    }],
                    yAxes: [{
                        ticks: {
                            min: 0,
                            max: 40000,
                            maxTicksLimit: 5
                        },
                        gridLines: {
                            color: "rgba(0, 0, 0, .125)",
                        }
                    }],
                },
                legend: {
                    display: false
                }
            }
        });
    </script>

</x-app-layout>
