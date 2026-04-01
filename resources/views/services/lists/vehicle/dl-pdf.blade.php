<x-app-layout>
    <div class="flex h-screen overflow-hidden text-slate-800">

        <div class="flex-1 flex flex-col overflow-hidden">
            <main class="flex-1 overflow-y-auto p-4 md:p-8 bg-slate-50/50">

                <!-- HEADER -->
                <div class="mb-6">
                    <h1 class="text-2xl font-extrabold text-slate-900">DL PDF</h1>
                    <p class="text-slate-500 text-sm">Download the PDF of your Driving License</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    <!-- FORM -->
                    <div class="lg:col-span-1 bg-white rounded-2xl border border-slate-200 shadow-sm p-6">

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

                        <form action="{{ route('dl-pdf') }}" method="POST" class="space-y-6">
                            @csrf

                            <div>
                                <label for="dl_number" class="block text-sm font-bold mb-2">DL Number</label>
                                <input type="text" name="dl_number" id="dl_number" value="{{ old('dl_number') }}"
                                    placeholder="Enter your DL number" required
                                    class="w-full px-4 py-3 border rounded-xl bg-slate-50 focus:ring-2 focus:ring-blue-600">
                            </div>

                            <div>
                                <label for="dob" class="block text-sm font-bold mb-2">Date of Birth</label>
                                <input type="date" name="dob" id="dob" value="{{ old('dob') }}" required
                                    class="w-full px-4 py-3 border rounded-xl bg-slate-50 focus:ring-2 focus:ring-blue-600">
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="amount" class="block text-sm font-bold mb-2">Amount</label>
                                    <input type="text" id="amount" name="amount" value="{{ $pricing }}"
                                        disabled readonly
                                        class="w-full px-4 py-3 border rounded-xl bg-slate-100 cursor-not-allowed">
                                </div>

                                <div>
                                    <label for="tpin" class="block text-sm font-bold mb-2">T-PIN</label>
                                    <input type="password" name="tpin" id="tpin" maxlength="6" minlength="6"
                                        placeholder="Enter your 6-digit Transaction PIN" required
                                        class="w-full px-4 py-3 border rounded-xl bg-slate-50 focus:ring-2 focus:ring-blue-600">
                                </div>
                            </div>

                            <button type="submit" class="w-full px-6 py-3 bg-blue-600 text-white rounded-xl font-bold">
                                Pay Now
                            </button>
                        </form>
                    </div>

                    <!-- HISTORY TABLE -->
                    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-auto p-6">
                        <h3 class="font-bold text-lg mb-4">DL PDF History</h3>

                        <table class="min-w-full divide-y divide-slate-200 text-sm" id="datatablesSimple">
                            <thead class="bg-slate-100">
                                <tr>
                                    <th class="px-4 py-2 text-left font-semibold">TXN ID</th>
                                    <th class="px-4 py-2 text-left font-semibold">DL Number</th>
                                    <th class="px-4 py-2 text-left font-semibold">DOB</th>
                                    <th class="px-4 py-2 text-left font-semibold">Status</th>
                                    <th class="px-4 py-2 text-left font-semibold">Date</th>
                                    <th class="px-4 py-2 text-left font-semibold">Receipt</th>
                                    <th class="px-4 py-2 text-left font-semibold">PDF</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                @forelse ($response as $item)
                                    <tr>
                                        <td class="px-4 py-2">{{ $item->application_no ?? '-' }}</td>
                                        <td class="px-4 py-2">{{ $item->parameter['dl_number'] ?? '-' }}</td>
                                        <td class="px-4 py-2">{{ $item->parameter['dob'] ?? '-' }}</td>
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
                                            <a href="/receipt/{{ $item->id }}" target="_blank"
                                                class="text-blue-600 hover:underline">
                                                View
                                            </a>
                                        </td>
                                        <td class="px-4 py-2">
                                            @if (!empty($item->response_data['pdf_link']))
                                                <a href="{{ $item->response_data['pdf_link'] }}" target="_blank"
                                                    class="text-blue-600 hover:underline">
                                                    Download
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-10 text-slate-400">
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
