<x-app-layout>
<div class="min-h-screen bg-slate-50 p-4 md:p-8">

    <div class="max-w-5xl mx-auto bg-white rounded-2xl shadow-xl border border-slate-100 overflow-hidden">

        <!-- Header -->
        <div class="bg-blue-700 p-6 text-white flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-extrabold">Add New User</h2>
                <p class="text-blue-100 text-sm">Create and manage platform users</p>
            </div>

            <a href="{{ route('users.index') }}"
                class="bg-white/10 hover:bg-white/20 border border-white/20 px-4 py-2 rounded-lg text-sm font-semibold flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>

        <div class="p-8">

            <!-- Alerts -->
            @if ($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl">
                    <ul class="list-disc pl-5 text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('message'))
                <div class="mb-6 bg-blue-50 border border-blue-200 text-blue-700 p-4 rounded-xl text-sm">
                    {{ session('message') }}
                </div>
            @endif

            <form action="{{ route('users.store') }}" method="POST" class="space-y-8">
                @csrf

                <!-- Role -->
                <div>
                    <h3 class="text-lg font-bold text-slate-800 border-b pb-2 mb-4 flex items-center">
                        <span class="bg-blue-100 text-blue-700 w-6 h-6 rounded-full flex items-center justify-center text-xs mr-2">1</span>
                        User Role
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @foreach ($roles as $role)
                            <label class="cursor-pointer">
                                <input type="radio" name="role" value="{{ $role->name }}"
                                    class="hidden peer" required>

                                <div class="border rounded-xl p-4 peer-checked:border-blue-600 peer-checked:bg-blue-50 transition">
                                    <p class="font-bold text-slate-800">{{ $role->name }}</p>
                                    <p class="text-xs text-slate-500">
                                        {{ $role->description ?? 'User role' }}
                                    </p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Basic Info -->
                <div>
                    <h3 class="text-lg font-bold text-slate-800 border-b pb-2 mb-4 flex items-center">
                        <span class="bg-blue-100 text-blue-700 w-6 h-6 rounded-full flex items-center justify-center text-xs mr-2">2</span>
                        Basic Information
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                        <div>
                            <label class="block text-sm font-semibold mb-1">Username</label>
                            <input type="text" value="{{ $username }}" disabled
                                class="w-full px-4 py-2.5 bg-gray-100 border rounded-lg">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1">Name</label>
                            <input type="text" name="name" required
                                class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-600">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1">Email</label>
                            <input type="email" name="email" required
                                class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-600">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1">Phone</label>
                            <input type="text" name="phone" maxlength="10"
                                class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-600">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1">Password</label>
                            <input type="password" name="password" required
                                class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-600">
                        </div>

                    </div>
                </div>

                <!-- Location -->
                <div>
                    <h3 class="text-lg font-bold text-slate-800 border-b pb-2 mb-4 flex items-center">
                        <span class="bg-blue-100 text-blue-700 w-6 h-6 rounded-full flex items-center justify-center text-xs mr-2">3</span>
                        Location Details
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                        <div>
                            <label class="block text-sm font-semibold mb-1">Pincode</label>
                            <input type="text" id="pincode" name="pincode" maxlength="6"
                                class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-600" required>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1">State</label>
                            <select id="state" name="state"
                                class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-600">
                                <option value="">Select State</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1">District</label>
                            <select id="district" name="district"
                                class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-600">
                                <option value="">Select District</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1">Sub District</label>
                            <select id="subdistrict" name="subdistrict"
                                class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-600">
                                <option value="">Select Subdistrict</option>
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold mb-1">Village</label>
                            <select id="village" name="village"
                                class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-600">
                                <option value="">Select Village</option>
                            </select>
                        </div>

                    </div>
                </div>

                <!-- Submit -->
                <div class="pt-6 border-t">
                    <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl shadow-lg transition">
                        Create User
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>

<!-- SAME SCRIPT (unchanged logic) -->
<script>
const API = "https://goldenox.in/location/api.php";

async function loadStates() {
    const res = await fetch(`${API}?action=states`);
    const states = await res.json();
    const stateSelect = document.getElementById("state");
    states.forEach(s => {
        stateSelect.innerHTML += `<option value="${s}">${s}</option>`;
    });
}

async function loadDistricts(state) {
    const res = await fetch(`${API}?action=districts&state=${encodeURIComponent(state)}`);
    const data = await res.json();
    const district = document.getElementById("district");
    district.innerHTML = '<option value="">Select District</option>';
    data.forEach(d => district.innerHTML += `<option value="${d}">${d}</option>`);
}

async function loadSubdistricts(districtName) {
    const res = await fetch(`${API}?action=subdistricts&district=${encodeURIComponent(districtName)}`);
    const data = await res.json();
    const sub = document.getElementById("subdistrict");
    sub.innerHTML = '<option value="">Select Subdistrict</option>';
    data.forEach(s => sub.innerHTML += `<option value="${s}">${s}</option>`);
}

async function loadVillages(subdistrict) {
    const res = await fetch(`${API}?action=villages&subdistrict=${encodeURIComponent(subdistrict)}`);
    const data = await res.json();
    const village = document.getElementById("village");
    village.innerHTML = '<option value="">Select Village</option>';
    data.forEach(v => village.innerHTML += `<option value="${v}">${v}</option>`);
}

async function autoDetectPincode(pin) {
    if (pin.length !== 6) return;

    const res = await fetch(`https://api.postalpincode.in/pincode/${pin}`);
    const data = await res.json();

    if (data[0].Status !== "Success") return;

    const post = data[0].PostOffice[0];

    document.getElementById("state").value = post.State;
    await loadDistricts(post.State);
    document.getElementById("district").value = post.District;
    await loadSubdistricts(post.District);
    document.getElementById("subdistrict").value = post.Block;
}

document.getElementById("state").addEventListener("change", function() {
    loadDistricts(this.value);
});

document.getElementById("district").addEventListener("change", function() {
    loadSubdistricts(this.value);
});

document.getElementById("subdistrict").addEventListener("change", function() {
    loadVillages(this.value);
});

document.getElementById("pincode").addEventListener("keyup", function() {
    if (this.value.length === 6) {
        autoDetectPincode(this.value);
    }
});

loadStates();
</script>

</x-app-layout>