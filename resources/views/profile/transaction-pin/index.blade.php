<x-app-layout>
    <div class="flex overflow-hidden text-slate-800">

        <div class="flex-1 flex flex-col overflow-hidden">
            <main class="flex-1 overflow-y-auto p-4 md:p-8 bg-slate-50/50">

                <!-- HEADER -->
                <div class="mb-6">
                    <h1 class="text-2xl font-extrabold text-slate-900">Transaction PIN</h1>
                    <p class="text-slate-500 text-sm">Secure your account by updating your transaction PIN.</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    <!-- FORM CARD -->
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

                        <!-- FORM -->
                        <form action="{{ route('transaction-pin.store') }}" method="POST" class="space-y-6">
                            @csrf

                            <!-- NEW PIN -->
                            <div>
                                <label for="tpin" class="block text-sm font-bold mb-2">
                                    New Transaction PIN
                                </label>
                                <input type="password" name="tpin" id="tpin" maxlength="6" minlength="6"
                                    placeholder="Enter 6-digit PIN" required
                                    class="w-full px-4 py-3 border rounded-xl bg-slate-50 focus:ring-2 focus:ring-blue-600">
                            </div>

                            <!-- CONFIRM PIN -->
                            <div>
                                <label for="tpin_confirmation" class="block text-sm font-bold mb-2">
                                    Confirm Transaction PIN
                                </label>
                                <input type="password" name="tpin_confirmation" id="tpin_confirmation" maxlength="6"
                                    minlength="6" placeholder="Re-enter 6-digit PIN" required
                                    class="w-full px-4 py-3 border rounded-xl bg-slate-50 focus:ring-2 focus:ring-blue-600">
                            </div>

                            <!-- SUBMIT -->
                            <button type="submit"
                                class="w-full px-6 py-3 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition">
                                Change PIN
                            </button>
                        </form>
                    </div>

                    <!-- INFO PANEL (Optional but matches layout balance) -->
                    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm p-6">

                        <h3 class="font-bold text-lg mb-4">Security Tips</h3>

                        <ul class="text-sm text-slate-600 space-y-3">
                            <li>• Never share your transaction PIN with anyone.</li>
                            <li>• Avoid using simple combinations like 123456.</li>
                            <li>• Change your PIN regularly for better security.</li>
                            <li>• Do not store your PIN in plain text.</li>
                        </ul>

                        <div class="mt-6 p-4 rounded-xl bg-yellow-50 border border-yellow-200 text-sm text-yellow-700">
                            ⚠️ Your Transaction PIN is required to authorize sensitive operations and payments.
                        </div>

                    </div>

                </div>

            </main>
        </div>

    </div>
</x-app-layout>
