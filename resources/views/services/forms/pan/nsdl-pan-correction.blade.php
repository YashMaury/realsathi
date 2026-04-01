<x-app-layout>
    <div class="flex overflow-hidden text-slate-800">

        <div class="flex-1 flex flex-col overflow-hidden">
            <main class="flex-1 overflow-y-auto p-4 md:p-8 bg-slate-50/50">

                <!-- HEADER -->
                <div class="mb-6">
                    <h1 class="text-2xl font-extrabold text-slate-900">NSDL Pan Correction</h1>
                    <p class="text-slate-500 text-sm">Request for change/correction in pan through NSDL. </p>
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

                        <form action="{{ route('aadhaar-to-pan') }}" method="POST" class="space-y-6">
                            @csrf

                            <div>
                                <label for="mobile_number" class="block text-sm font-bold mb-2">Mobile Number</label>
                                <input type="text" name="mobile_number" id="mobile_number"
                                    value="{{ old('mobile_number') }}"
                                    placeholder="Enter your 10-digit Mobile number" required
                                    class="w-full px-4 py-3 border rounded-xl bg-slate-50 focus:ring-2 focus:ring-blue-600">
                            </div>
                            <div>
                                <label for="mobile_number_confirmation" class="block text-sm font-bold mb-2">Confirm Mobile Number</label>
                                <input type="text" name="mobile_number_confirmation" id="mobile_number_confirmation"
                                    value="{{ old('mobile_number_confirmation') }}"
                                    placeholder="Enter your 10-digit Mobile number" required
                                    class="w-full px-4 py-3 border rounded-xl bg-slate-50 focus:ring-2 focus:ring-blue-600">
                            </div>
                            <div>
                                <label for="email_id" class="block text-sm font-bold mb-2">Email Id</label>
                                <input type="email" name="email_id" id="email_id"
                                    value="{{ old('email_id') }}"
                                    placeholder="Enter your email id" required
                                    class="w-full px-4 py-3 border rounded-xl bg-slate-50 focus:ring-2 focus:ring-blue-600">
                            </div>
                            <div>
                                <label for="full_name" class="block text-sm font-bold mb-2">Full Name (As per Aadhaar)</label>
                                <input type="text" name="full_name" id="full_name"
                                    value="{{ old('full_name') }}"
                                    placeholder="Enter your full name As per Aadhaar" required
                                    class="w-full px-4 py-3 border rounded-xl bg-slate-50 focus:ring-2 focus:ring-blue-600">
                            </div>
                            <div>
                                <label for="dob" class="block text-sm font-bold mb-2">Date of Birth</label>
                                <input type="text" name="dob" id="dob"
                                    value="{{ old('dob') }}"
                                    placeholder="Enter your 12-digit Aadhaar number" required
                                    class="w-full px-4 py-3 border rounded-xl bg-slate-50 focus:ring-2 focus:ring-blue-600">
                            </div>
                            <div>
                                <label for="mode" class="block text-sm font-bold mb-2">Mode</label>
                                <input type="text" name="mode" id="mode"
                                    value="{{ old('mode') }}"
                                    placeholder="Enter your 12-digit Aadhaar number" required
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
                        <h3 class="font-bold text-lg mb-4">NSDL PAN Correction History</h3>
                        <table class="min-w-full divide-y divide-slate-200 text-sm" id="datatablesSimple">
                            <thead class="bg-slate-100">
                                <tr>
                                    <th class="px-4 py-2 text-left font-semibold">TXN ID</th>
                                    <th class="px-4 py-2 text-left font-semibold">Aadhaar Number</th>
                                    <th class="px-4 py-2 text-left font-semibold">PAN Number</th>
                                    <th class="px-4 py-2 text-left font-semibold">Status</th>
                                    <th class="px-4 py-2 text-left font-semibold">Date</th>
                                    <th class="px-4 py-2 text-left font-semibold">Receipt</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                @foreach ($response as $item)
                                    <tr>
                                        <td class="px-4 py-2">{{ $item->application_no ?? '-' }}</td>
                                        <td class="px-4 py-2">{{ $item->parameter['aadhaar_number'] ?? '-' }}</td>
                                        <td class="px-4 py-2">{{ $item->response_data['pan_no'] ?? '-' }}</td>
                                        <td class="px-4 py-2">{{ $item->response_data['status'] ?? '-' }}</td>
                                        <td class="px-4 py-2">{{ $item->created_at }}</td>
                                        <td class="px-4 py-2">
                                            <a href="/receipts/pan/nsdl-pan-correction/{{ base64_encode($item->application_no) }}" target="_blank"
                                                class="text-blue-600 hover:underline">
                                                View
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>

            </main>
        </div>

    </div>
</x-app-layout>
