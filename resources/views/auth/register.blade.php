<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ env('APP_NAME') }} - Partner Registration</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

        /* Custom radio button styles */
        .role-radio:checked+div {
            border-color: #1d4ed8;
            background-color: #eff6ff;
        }

        .role-radio:checked+div .check-icon {
            display: block;
        }
    </style>
</head>

<body class="bg-gray-50 flex items-center justify-center min-h-screen p-4 md:p-8 antialiased">

    <div class="max-w-4xl w-full bg-white rounded-2xl shadow-2xl overflow-hidden border border-gray-100">

        <div class="bg-blue-700 p-8 text-white relative overflow-hidden">
            <div class="absolute top-0 right-0 -mr-16 -mt-16 w-48 h-48 bg-blue-600 rounded-full opacity-50 blur-2xl">
            </div>
            <div class="absolute bottom-0 left-0 -ml-16 -mb-16 w-32 h-32 bg-blue-500 rounded-full opacity-50 blur-2xl">
            </div>

            <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center">
                <div>
                    <h2 class="text-3xl font-extrabold tracking-tight mb-1">Partner Registration</h2>
                    <p class="text-blue-100 text-sm">Join {{ env('APP_NAME') }} and start providing digital services in
                        your area.
                    </p>
                </div>
                <a href="{{ route('login') }}"
                    class="mt-4 md:mt-0 px-4 py-2 bg-white/10 hover:bg-white/20 border border-white/20 rounded-lg text-sm font-semibold transition-colors flex items-center">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back
                </a>
            </div>
        </div>

        <div class="p-8">
            <form method="POST" action="{{ route('register') }}" class="space-y-8">
                @csrf

                <!-- Account Type Selection -->
                <div>
                    <h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4 flex items-center">
                        <span
                            class="bg-blue-100 text-blue-700 w-6 h-6 rounded-full flex items-center justify-center text-xs mr-2">1</span>
                        Select Account Type
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach ($roles as $role)
                            <label class="relative cursor-pointer group">
                                <input type="radio" name="role" value="{{ $role->name }}"
                                    class="role-radio absolute opacity-0 w-0 h-0" {{ $loop->first ? 'checked' : '' }}
                                    onchange="updateFee()">
                                <div
                                    class="border-2 border-gray-200 rounded-xl p-5 hover:border-blue-400 transition-all h-full relative">
                                    <div class="check-icon hidden absolute top-4 right-4 text-blue-600">
                                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                    <div class="mb-1 text-lg font-bold text-gray-900">{{ $role->name }}</div>
                                    <div class="text-sm text-gray-500 mb-4">
                                        {{ $role->description ?? 'Account setup for digital services' }}</div>
                                    <div class="text-2xl font-extrabold text-blue-700">₹
                                        {{ $pricing->pricing[$role->name] ?? '99' }} <span
                                            class="text-sm font-medium text-gray-400">/ one-time</span></div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Personal Details -->
                <div>
                    <h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4 flex items-center">
                        <span
                            class="bg-blue-100 text-blue-700 w-6 h-6 rounded-full flex items-center justify-center text-xs mr-2">2</span>
                        Personal & Center Details
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Full Name</label>
                            <input type="text" name="name"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none"
                                placeholder="Enter your full name" required>
                            @error('name')
                                <small class="text-red-500">{{ $message }}</small>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Shop / Center Name</label>
                            <input type="text"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none"
                                placeholder="e.g. Digital Seva Kendra">
                        </div>
                    </div>
                </div>

                <!-- Contact Verification -->
                <div>
                    <h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4 flex items-center">
                        <span
                            class="bg-blue-100 text-blue-700 w-6 h-6 rounded-full flex items-center justify-center text-xs mr-2">3</span>
                        Contact Verification
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div class="bg-gray-50 p-4 rounded-xl border border-gray-200">
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Mobile Number</label>
                            <div class="flex space-x-2" id="mobileInputContainer">
                                <input type="tel" id="mobileNumber" name="phone"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none"
                                    placeholder="10-digit number" maxlength="10" required>
                                <button type="button" id="btnSendMobileOtp" onclick="sendMobileOTP()"
                                    class="bg-blue-700 text-white px-4 py-2.5 rounded-lg font-semibold hover:bg-blue-800 transition-colors whitespace-nowrap">Send
                                    OTP</button>
                            </div>

                            <div id="mobileOtpSection" class="hidden mt-3 pt-3 border-t border-gray-200">
                                <label class="block text-xs font-semibold text-gray-500 mb-1">Enter Mobile OTP (Demo:
                                    1234)</label>
                                <div class="flex space-x-2">
                                    <input type="text" id="mobileOtp"
                                        class="w-full px-4 py-2 border border-blue-300 bg-blue-50 rounded-lg outline-none text-center tracking-widest font-bold"
                                        maxlength="4">
                                    <button type="button" onclick="verifyMobileOTP()"
                                        class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-700 transition-colors">Verify</button>
                                </div>
                                <p id="mobileError" class="text-red-500 text-xs mt-1 hidden">Invalid OTP</p>
                            </div>
                            <div id="mobileSuccess"
                                class="hidden mt-2 text-green-600 text-sm font-bold flex items-center">
                                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg> Mobile Verified
                            </div>
                            @error('phone')
                                <small class="text-red-500 block mt-1">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="bg-gray-50 p-4 rounded-xl border border-gray-200">
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email Address</label>
                            <div class="flex space-x-2" id="emailInputContainer">
                                <input type="email" id="emailAddress" name="email"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none"
                                    placeholder="your@email.com" required>
                                <button type="button" id="btnSendEmailOtp" onclick="sendEmailOTP()"
                                    class="bg-blue-700 text-white px-4 py-2.5 rounded-lg font-semibold hover:bg-blue-800 transition-colors whitespace-nowrap">Send
                                    OTP</button>
                            </div>

                            <div id="emailOtpSection" class="hidden mt-3 pt-3 border-t border-gray-200">
                                <label class="block text-xs font-semibold text-gray-500 mb-1">Enter Email OTP</label>
                                <div class="flex space-x-2">
                                    <input type="text" id="emailOtp"
                                        class="w-full px-4 py-2 border border-blue-300 bg-blue-50 rounded-lg outline-none text-center tracking-widest font-bold"
                                        maxlength="6">
                                    <button type="button" onclick="verifyEmailOTP()"
                                        class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-700 transition-colors">Verify</button>
                                </div>
                                <p id="emailError" class="text-red-500 text-xs mt-1 hidden">Invalid OTP</p>
                            </div>
                            <div id="emailSuccess"
                                class="hidden mt-2 text-green-600 text-sm font-bold flex items-center">
                                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg> Email Verified
                            </div>
                            @error('email')
                                <small class="text-red-500 block mt-1">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>
                </div>

                <!-- Location Details -->
                <div>
                    <h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4 flex items-center">
                        <span
                            class="bg-blue-100 text-blue-700 w-6 h-6 rounded-full flex items-center justify-center text-xs mr-2">4</span>
                        Location Details
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Postal PIN Code</label>
                            <input type="text" id="pincode" name="pincode"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none tracking-widest"
                                placeholder="6-Digit PIN" maxlength="6" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">State</label>
                            <select id="state" name="state"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none bg-white"
                                required>
                                <option value="">Select State</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">District</label>
                            <select id="district" name="district"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none bg-white"
                                required>
                                <option value="">Select District</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Sub-District /
                                Tehsil</label>
                            <select id="subdistrict" name="subdistrict"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none bg-white"
                                required>
                                <option value="">Select Subdistrict</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Village / Town /
                                City</label>
                            <select id="village" name="village"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none bg-white"
                                required>
                                <option value="">Select Village</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Account Security -->
                <div>
                    <h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4 flex items-center">
                        <span
                            class="bg-blue-100 text-blue-700 w-6 h-6 rounded-full flex items-center justify-center text-xs mr-2">5</span>
                        Account Security
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Login Password</label>
                            <input type="password" id="regPassword" name="password"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none"
                                placeholder="••••••••" required>
                            @error('password')
                                <small class="text-red-500">{{ $message }}</small>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Confirm Password</label>
                            <input type="password" id="regConfirmPassword" name="password_confirmation"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none"
                                placeholder="••••••••" required>
                            <p id="regPassError" class="text-red-500 text-xs mt-1 hidden">Passwords do not match!</p>
                        </div>
                    </div>
                </div>

                <!-- Summary & Submit -->
                <div class="pt-6 border-t border-gray-100">

                    <div
                        class="bg-blue-50 border border-blue-100 rounded-xl p-4 flex justify-between items-center mb-6">
                        <div>
                            <span class="block text-sm text-gray-500 font-semibold">Total Registration Fee</span>
                            <span id="roleLabel" class="block text-lg font-bold text-gray-800">VLE Account</span>
                        </div>
                        <div class="text-right">
                            <span id="feeDisplay" class="block text-3xl font-extrabold text-blue-700">₹99</span>
                        </div>
                    </div>

                    <label class="flex items-center cursor-pointer mb-6">
                        <input type="checkbox" required
                            class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-600">
                        <span class="ml-2 text-sm text-gray-600">I agree to the registration terms and
                            conditions.</span>
                    </label>

                    <button type="submit" id="finalSubmitBtn"
                        class="w-full bg-gray-400 text-white font-bold py-4 rounded-xl shadow-lg transition-colors text-lg cursor-not-allowed flex items-center justify-center"
                        disabled>
                        Register & Proceed
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </button>
                    <p class="text-center text-xs text-gray-500 mt-2">*Please verify both Mobile and Email to proceed.
                    </p>
                </div>

            </form>
        </div>

        <div class="bg-gray-50 p-6 text-center border-t border-gray-100">
            <p class="text-sm text-gray-600">
                Already have an account? <a href="{{ route('login') }}"
                    class="text-blue-700 font-bold hover:underline">Login here</a>
            </p>
        </div>

    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

        .role-radio:checked+div {
            border-color: #1d4ed8;
            background-color: #eff6ff;
        }

        .role-radio:checked+div .check-icon {
            display: block;
        }
    </style>

    <script>
        const API = "https://goldenox.in/location/api.php";
        let isMobileVerified = false;
        let isEmailVerified = false;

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
            data.forEach(d => {
                district.innerHTML += `<option value="${d}">${d}</option>`;
            });
        }

        async function loadSubdistricts(districtName) {
            const res = await fetch(`${API}?action=subdistricts&district=${encodeURIComponent(districtName)}`);
            const data = await res.json();
            const sub = document.getElementById("subdistrict");
            sub.innerHTML = '<option value="">Select Subdistrict</option>';
            data.forEach(s => {
                sub.innerHTML += `<option value="${s}">${s}</option>`;
            });
        }

        async function loadVillages(subdistrict) {
            const res = await fetch(`${API}?action=villages&subdistrict=${encodeURIComponent(subdistrict)}`);
            const data = await res.json();
            const village = document.getElementById("village");
            village.innerHTML = '<option value="">Select Village</option>';
            data.forEach(v => {
                village.innerHTML += `<option value="${v}">${v}</option>`;
            });
        }

        async function autoDetectPincode(pin) {
            if (pin.length !== 6) return;
            try {
                const res = await fetch(`https://api.postalpincode.in/pincode/${pin}`);
                const data = await res.json();
                if (data[0].Status !== "Success") return;
                const post = data[0].PostOffice[0];
                document.getElementById("state").value = post.State;
                await loadDistricts(post.State);
                document.getElementById("district").value = post.District;
                await loadSubdistricts(post.District);
                document.getElementById("subdistrict").value = post.Block;
            } catch (e) {
                console.log("Pincode detection failed");
            }
        }

        function updateFee() {
            const selectedRole = document.querySelector('input[name="role"]:checked').value;

            const fees = {
                @foreach ($roles as $role)
                    '{{ $role->name }}': {{ $pricing->pricing[$role->name] ?? '99' }},
                @endforeach
            };

            const fee = fees[selectedRole] || 99;

            document.getElementById('feeDisplay').innerText = '₹' + fee;
            document.getElementById('roleLabel').innerText = selectedRole + ' Account';
        }

        function sendMobileOTP() {
            const mobile = document.getElementById('mobileNumber').value;
            if (mobile.length === 10) {
                alert("Demo Mobile OTP sent: 1234");
                document.getElementById('mobileOtpSection').classList.remove('hidden');
            } else {
                alert("Please enter a valid 10-digit mobile number.");
            }
        }

        function verifyMobileOTP() {
            if (document.getElementById('mobileOtp').value === "1234") {
                document.getElementById('mobileOtpSection').classList.add('hidden');
                document.getElementById('mobileInputContainer').classList.add('hidden');
                document.getElementById('mobileSuccess').classList.remove('hidden');
                isMobileVerified = true;
                checkAllVerifications();
            } else {
                document.getElementById('mobileError').classList.remove('hidden');
            }
        }

        async function sendEmailOTP() {
            const email = document.getElementById('emailAddress').value;

            if (!email.includes('@')) {
                alert("Enter valid email");
                return;
            }

            const btn = document.getElementById('btnSendEmailOtp');
            btn.innerText = "Sending...";
            btn.disabled = true;

            try {
                const res = await fetch('/send-email-otp', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name=_token]').value
                    },
                    body: JSON.stringify({
                        email
                    })
                });

                const data = await res.json();

                if (data.success) {
                    document.getElementById('emailOtpSection').classList.remove('hidden');
                } else {
                    alert(data.message);
                }
            } catch (e) {
                alert("Error sending OTP");
            }

            btn.innerText = "Send OTP";
            btn.disabled = false;
        }

        async function verifyEmailOTP() {
            const email = document.getElementById('emailAddress').value;
            const otp = document.getElementById('emailOtp').value;

            const res = await fetch('/verify-email-otp', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name=_token]').value
                },
                body: JSON.stringify({
                    email,
                    otp
                })
            });

            const data = await res.json();

            if (data.success) {
                document.getElementById('emailOtpSection').classList.add('hidden');
                document.getElementById('emailInputContainer').classList.add('hidden');
                document.getElementById('emailSuccess').classList.remove('hidden');

                isEmailVerified = true;
                checkAllVerifications();
            } else {
                document.getElementById('emailError').innerText = data.message;
                document.getElementById('emailError').classList.remove('hidden');
            }
        }

        function checkAllVerifications() {
            const btn = document.getElementById('finalSubmitBtn');
            if (isMobileVerified && isEmailVerified) {
                btn.classList.remove('bg-gray-400', 'cursor-not-allowed');
                btn.classList.add('bg-blue-700', 'hover:bg-blue-800', 'cursor-pointer');
                btn.disabled = false;
            }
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

        document.getElementById('regPassword').addEventListener('change', function() {
            const pass = this.value;
            const confirm = document.getElementById('regConfirmPassword').value;
            if (pass && confirm && pass !== confirm) {
                document.getElementById('regPassError').classList.remove('hidden');
            } else {
                document.getElementById('regPassError').classList.add('hidden');
            }
        });

        loadStates();
    </script>
</body>

</html>
