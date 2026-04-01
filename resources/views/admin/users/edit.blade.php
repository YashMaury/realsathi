<x-app-layout>
    <div class="p-6 bg-slate-50 min-h-screen">

        @php
            $address = is_array($user->address) ? $user->address : json_decode($user->address, true);
        @endphp

        <!-- Breadcrumb -->
        <div class="mb-6">
            <div class="flex items-center gap-2 text-sm font-semibold text-slate-500 mb-1">
                <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
                <span><i class="fas fa-chevron-right text-[10px]"></i></span>
                <a href="{{ route('users.index') }}" class="hover:text-blue-600">User Management</a>
                <span><i class="fas fa-chevron-right text-[10px]"></i></span>
                <span class="text-slate-800">Edit Member</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900">
                Edit Profile: {{ $user->name }}
            </h1>
        </div>

        <!-- Profile Card -->
        <div
            class="max-w-5xl mx-auto bg-gradient-to-r from-blue-700 to-indigo-800 rounded-2xl p-6 text-white mb-8 shadow-lg flex flex-col md:flex-row justify-between items-center">

            <div class="flex items-center gap-5">
                <div
                    class="w-16 h-16 rounded-full bg-white text-blue-700 flex items-center justify-center text-2xl font-bold">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>

                <div>
                    <h2 class="text-xl font-extrabold">{{ $user->name }}</h2>

                    <div class="flex items-center gap-3 mt-1 text-sm">
                        <span><i class="fas fa-hashtag text-xs"></i> {{ $user->username }}</span>

                        <span class="px-2 py-0.5 bg-blue-600 rounded text-xs font-bold">
                            {{ $user->roles->pluck('name')->join(', ') }}
                        </span>

                        <span
                            class="px-2 py-0.5 rounded text-xs font-bold 
                        {{ $user->status == 1 ? 'bg-emerald-500/20 text-emerald-300' : '' }}
                        {{ $user->status == 2 ? 'bg-red-500/20 text-red-300' : '' }}
                        {{ $user->status == 0 ? 'bg-orange-500/20 text-orange-300' : '' }}">

                            {{ $user->status == 1 ? 'Active' : '' }}
                            {{ $user->status == 2 ? 'Blocked' : '' }}
                            {{ $user->status == 0 ? 'Unpaid' : '' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Wallet -->
            <div class="mt-6 md:mt-0 bg-white/10 p-4 rounded-xl flex items-center gap-6">
                <div>
                    <p class="text-xs text-blue-200 uppercase">Wallet Balance</p>
                    <p class="text-2xl font-extrabold">₹ {{ $user->wallet->balance ?? 0 }}</p>
                </div>
                <a href="{{ route('wallet-manager.index') }}"
                    class="bg-white text-blue-700 w-10 h-10 rounded-full flex items-center justify-center shadow-md">
                    <i class="fas fa-plus-minus"></i>
                </a>
            </div>
        </div>

        <!-- Form -->
        <div class="max-w-5xl mx-auto bg-white rounded-2xl shadow overflow-hidden">

            @if ($errors->any())
                <div class="bg-red-50 text-red-600 p-4">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @if (session('message'))
                <div class="bg-blue-50 text-blue-600 p-4">
                    {{ session('message') }}
                </div>
            @endif

            <form action="{{ route('users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Basic Info -->
                <div class="p-8 border-b">
                    <h3 class="text-lg font-bold mb-6">Basic Information</h3>

                    <div class="grid md:grid-cols-2 gap-6">

                        <div>
                            <label class="text-sm font-semibold">Full Name</label>
                            <input type="text" name="name" value="{{ $user->name }}"
                                class="w-full mt-1 px-4 py-2 border rounded-lg">
                        </div>

                        <div>
                            <label class="text-sm font-semibold">Email</label>
                            <input type="email" name="email" value="{{ $user->email }}"
                                class="w-full mt-1 px-4 py-2 border rounded-lg">
                        </div>

                        <div>
                            <label class="text-sm font-semibold">Phone</label>
                            <input type="text" name="phone" value="{{ $user->phone }}"
                                class="w-full mt-1 px-4 py-2 border rounded-lg">
                        </div>

                        <div>
                            <label class="text-sm font-semibold">Password</label>
                            <input type="password" name="password" class="w-full mt-1 px-4 py-2 border rounded-lg"
                                placeholder="New password">
                        </div>

                    </div>
                </div>

                <!-- Address Section -->
                <div class="p-8 border-b">
                    <h3 class="text-lg font-bold mb-6">Address Details</h3>

                    <div class="grid md:grid-cols-3 gap-6">

                        <input type="text" id="pincode" name="pincode" value="{{ $address['pincode'] ?? '' }}"
                            placeholder="Pincode" class="px-4 py-2 border rounded-lg">

                        <select id="state" name="state" class="px-4 py-2 border rounded-lg">
                            <option value="">Select State</option>
                        </select>

                        <select id="district" name="district" class="px-4 py-2 border rounded-lg">
                            <option value="">Select District</option>
                        </select>

                        <select id="subdistrict" name="subdistrict" class="px-4 py-2 border rounded-lg">
                            <option value="">Select Subdistrict</option>
                        </select>

                        <select id="village" name="village" class="md:col-span-2 px-4 py-2 border rounded-lg">
                            <option value="">Select Village</option>
                        </select>

                    </div>
                </div>

                <!-- Security -->
                <div class="p-8 bg-slate-50">

                    <h3 class="text-lg font-bold mb-6">Security Actions</h3>

                    <div class="grid md:grid-cols-2 gap-4 mb-6">

                        <form action="{{ route('users.edit', $user->id) }}" method="POST">
                            @csrf
                            <button class="w-full px-4 py-3 border rounded-xl">
                                <i class="fas fa-envelope"></i> Send Password Reset Link
                            </button>
                        </form>

                        <form action="{{ route('users.edit', $user->id) }}" method="POST">
                            @csrf
                            <button class="w-full px-4 py-3 border rounded-xl">
                                <i class="fas fa-key"></i> Reset Transaction PIN
                            </button>
                        </form>

                    </div>

                    <div class="flex justify-between items-center pt-4 border-t">

                        <form action="{{ route('users.destroy', $user->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="px-5 py-2 bg-red-100 text-red-600 rounded-lg">
                                Delete
                            </button>
                        </form>

                        <div class="flex gap-3">
                            <a href="{{ route('users.index') }}" class="px-5 py-2 border rounded-lg">Cancel</a>
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg">
                                Save Changes
                            </button>
                        </div>

                    </div>

                </div>

            </form>
        </div>
    </div>

    <!-- SCRIPT -->
    <script>
        const API = "https://goldenox.in/location/api.php";

        const oldState = "{{ $address['state'] ?? '' }}";
        const oldDistrict = "{{ $address['district'] ?? '' }}";
        const oldSubdistrict = "{{ $address['subdistrict'] ?? '' }}";
        const oldVillage = "{{ $address['village'] ?? '' }}";

        async function loadStates() {
            let res = await fetch(`${API}?action=states`);
            let states = await res.json();

            states.forEach(s => {
                state.innerHTML += `<option value="${s}" ${s===oldState?'selected':''}>${s}</option>`;
            });

            if (oldState) loadDistricts(oldState);
        }

        async function loadDistricts(s) {
            let res = await fetch(`${API}?action=districts&state=${s}`);
            let data = await res.json();

            district.innerHTML = '<option>Select District</option>';
            data.forEach(d => {
                district.innerHTML += `<option value="${d}" ${d===oldDistrict?'selected':''}>${d}</option>`;
            });

            if (oldDistrict) loadSubdistricts(oldDistrict);
        }

        async function loadSubdistricts(d) {
            let res = await fetch(`${API}?action=subdistricts&district=${d}`);
            let data = await res.json();

            subdistrict.innerHTML = '<option>Select Subdistrict</option>';
            data.forEach(s => {
                subdistrict.innerHTML +=
                    `<option value="${s}" ${s===oldSubdistrict?'selected':''}>${s}</option>`;
            });

            if (oldSubdistrict) loadVillages(oldSubdistrict);
        }

        async function loadVillages(s) {
            let res = await fetch(`${API}?action=villages&subdistrict=${s}`);
            let data = await res.json();

            village.innerHTML = '<option>Select Village</option>';
            data.forEach(v => {
                village.innerHTML += `<option value="${v}" ${v===oldVillage?'selected':''}>${v}</option>`;
            });
        }

        state.onchange = () => loadDistricts(state.value);
        district.onchange = () => loadSubdistricts(district.value);
        subdistrict.onchange = () => loadVillages(subdistrict.value);

        loadStates();
    </script>

</x-app-layout>
