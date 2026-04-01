<x-app-layout>
    <div class="flex overflow-hidden text-slate-800">

        <div class="flex-1 flex flex-col overflow-hidden">
            <main class="flex-1 overflow-y-auto p-4 md:p-8 bg-slate-50/50">

                <!-- HEADER -->
                <div class="mb-6">
                    <h1 class="text-2xl font-extrabold text-slate-900">Edit Service Pricing</h1>
                    <p class="text-slate-500 text-sm">Update pricing and commission for each role</p>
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

                <!-- FORM CARD -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm max-w-3xl mx-auto">
                    <form action="{{ route('service-pricing.update', $pricing->id) }}" method="POST"
                        class="p-8 space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- SERVICE -->
                        <div>
                            <label class="block text-sm font-bold mb-2">Service</label>
                            <input type="text" value="{{ $pricing->service }}" disabled
                                class="w-full px-4 py-3 border rounded-xl bg-slate-100">
                        </div>

                        <!-- BASE PRICE -->
                        <div>
                            <label class="block text-sm font-bold mb-2">Base Price (₹)</label>
                            <input type="number" name="pricing" value="{{ $pricing->pricing }}" required
                                class="w-full px-4 py-3 border rounded-xl bg-slate-50 focus:ring-2 focus:ring-blue-600">
                        </div>

                        <!-- COMMISSION PER ROLE -->
                        <div>
                            <label class="block text-sm font-bold mb-4">Commission per Role</label>

                            @foreach ($pricing->commission as $role => $value)
                                <div class="mb-4">
                                    <label class="block text-xs font-semibold text-slate-500 mb-1">
                                        {{ $role }}
                                    </label>

                                    <input type="number"
                                        name="commission[{{ $role }}]"
                                        value="{{ $value }}"
                                        class="w-full px-4 py-3 border rounded-xl bg-slate-50 focus:ring-2 focus:ring-orange-500"
                                        placeholder="Enter {{ $role }} commission">

                                    <!-- LIVE FINAL PRICE -->
                                    <p class="text-xs text-green-600 mt-1">
                                        Final Price: ₹{{ $pricing->pricing - $value }}
                                    </p>
                                </div>
                            @endforeach
                        </div>

                        <!-- STATUS -->
                        <div>
                            <label class="block text-sm font-bold mb-2">Status</label>
                            <select name="status"
                                class="w-full px-4 py-3 border rounded-xl bg-slate-50 focus:ring-2 focus:ring-blue-600">
                                <option value="active" {{ $pricing->status == 'active' ? 'selected' : '' }}>
                                    Active
                                </option>
                                <option value="inactive" {{ $pricing->status == 'inactive' ? 'selected' : '' }}>
                                    Inactive
                                </option>
                            </select>
                        </div>

                        <!-- SUBMIT -->
                        <div>
                            <button type="submit"
                                class="w-full px-6 py-3 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700">
                                Update Pricing
                            </button>
                        </div>

                    </form>
                </div>

            </main>
        </div>

    </div>
</x-app-layout>