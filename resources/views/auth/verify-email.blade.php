<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ env('APP_NAME') }} - Verify Email</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 flex items-center justify-center min-h-screen p-4">

    <div class="max-w-4xl w-full bg-white rounded-2xl shadow-2xl overflow-hidden flex flex-col md:flex-row">

        <!-- LEFT PANEL -->
        <div
            class="w-full md:w-1/2 bg-blue-700 text-white p-8 md:p-12 flex flex-col justify-between relative overflow-hidden">

            <div class="absolute top-0 right-0 -mr-16 -mt-16 w-48 h-48 bg-blue-600 rounded-full opacity-50 blur-2xl">
            </div>

            <div class="relative z-10">
                <a href="{{ url('/') }}" class="text-4xl font-extrabold tracking-tight mb-2 block">
                    {{ env('APP_NAME') }}
                </a>
                <p class="text-blue-200 text-lg font-medium">{{ env('APP_MOTO') }}</p>
            </div>

            <div class="relative z-10 mt-12">
                <p class="text-sm text-blue-100 leading-relaxed">
                    To activate your account, please verify your email using the OTP sent to your inbox.
                </p>
            </div>
        </div>

        <!-- RIGHT PANEL -->
        <div class="w-full md:w-1/2 p-8 md:p-12">

            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-800">Verify Your Email</h2>
                <p class="text-gray-500 text-sm mt-1">
                    Enter the OTP sent to your email address.
                </p>
            </div>

            <!-- STATUS -->
            <div id="statusMsg" class="hidden mb-4 text-sm text-green-600"></div>

            <!-- EMAIL -->
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email</label>
                <input type="email" id="email" value="{{ auth()->user()->email }}"
                    class="w-full px-4 py-2.5 border bg-gray-100 rounded-lg" disabled>
            </div>

            <!-- SEND OTP -->
            <button onclick="sendOTP()" id="sendBtn"
                class="w-full bg-blue-700 text-white font-bold py-2.5 rounded-lg hover:bg-blue-800 transition mb-4">
                Send OTP
            </button>

            <!-- OTP SECTION -->
            <div id="otpSection" class="hidden">

                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Enter OTP</label>

                <div class="flex space-x-2">
                    <input type="text" id="otp"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-center tracking-widest text-lg focus:ring-2 focus:ring-blue-600"
                        maxlength="6">

                    <button onclick="verifyOTP()"
                        class="bg-green-600 text-white px-4 py-2.5 rounded-lg font-semibold hover:bg-green-700">
                        Verify
                    </button>
                </div>

                <p id="errorMsg" class="text-red-500 text-sm mt-2 hidden"></p>
            </div>

            <!-- SUCCESS -->
            <div id="successMsg" class="hidden mt-4 text-green-600 font-semibold flex items-center">
                ✓ Email Verified Successfully
            </div>

            <!-- LOGOUT -->
            <form method="GET" action="{{ route('logout') }}" class="mt-6">
                @csrf
                <button class="text-sm text-red-600 hover:underline">
                    Logout
                </button>
            </form>

        </div>
    </div>

    <script>
        async function sendOTP() {
            const btn = document.getElementById('sendBtn');
            btn.innerText = "Sending...";
            btn.disabled = true;

            const res = await fetch('/send-email-otp', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    email: "{{ auth()->user()->email }}",
                    type: "verify"
                })
            });

            const data = await res.json();

            if (data.success) {
                document.getElementById('otpSection').classList.remove('hidden');
                document.getElementById('statusMsg').innerText = "OTP sent to your email";
                document.getElementById('statusMsg').classList.remove('hidden');
            }

            btn.innerText = "Resend OTP";
            btn.disabled = false;
        }

        async function verifyOTP() {
            const otp = document.getElementById('otp').value;

            const res = await fetch('/verify-email-otp', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    email: "{{ auth()->user()->email }}",
                    otp: otp,
                    type: "verify"
                })
            });

            const data = await res.json();

            if (data.success) {
                document.getElementById('otpSection').classList.add('hidden');
                document.getElementById('successMsg').classList.remove('hidden');

                // Reload or redirect
                setTimeout(() => {
                    window.location.href = "/dashboard";
                }, 1500);
            } else {
                document.getElementById('errorMsg').innerText = data.message;
                document.getElementById('errorMsg').classList.remove('hidden');
            }
        }
    </script>

</body>

</html>
