<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ env('APP_NAME') }} - Forgot Password</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 flex items-center justify-center min-h-screen p-4 antialiased">

    <div class="max-w-4xl w-full bg-white rounded-2xl shadow-2xl overflow-hidden flex flex-col md:flex-row">

        <!-- LEFT PANEL -->
        <div
            class="w-full md:w-1/2 bg-blue-700 text-white p-8 md:p-12 flex flex-col justify-between relative overflow-hidden">

            <div class="absolute top-0 right-0 -mr-16 -mt-16 w-48 h-48 bg-blue-600 rounded-full opacity-50 blur-2xl">
            </div>

            <div class="relative z-10">
                <a href="{{ url('/') }}"
                    class="text-4xl font-extrabold tracking-tight mb-2 block hover:text-blue-100 transition-colors">
                    {{ env('APP_NAME') }}
                </a>
                <p class="text-blue-200 text-lg font-medium">{{ env('APP_MOTO') }}</p>
            </div>

            <div class="relative z-10 mt-12 md:mt-0">
                <p class="mb-6 text-sm leading-relaxed text-blue-100">
                    Forgot your password? No worries. Enter your registered email and we’ll send you a secure reset link
                    instantly.
                </p>

                <div class="flex space-x-3 items-center mt-6">
                    <div
                        class="px-3 py-1.5 bg-blue-800/80 border border-blue-500/30 rounded text-xs font-semibold tracking-wider shadow-sm">
                        ✓ SECURE PROCESS
                    </div>
                    <div
                        class="px-3 py-1.5 bg-blue-800/80 border border-blue-500/30 rounded text-xs font-semibold tracking-wider shadow-sm">
                        ✓ INSTANT EMAIL
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT PANEL -->
        <div class="w-full md:w-1/2 p-8 md:p-12 bg-white relative">

            <!-- BACK -->
            <a href="{{ route('login') }}"
                class="inline-flex items-center text-sm font-semibold text-gray-500 hover:text-blue-700 mb-6 transition-colors">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Login
            </a>

            <!-- HEADER -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-800">Forgot Password</h2>
                <p class="text-gray-500 text-sm mt-1">
                    Enter your email address and we’ll send you a password reset link.
                </p>
            </div>

            <!-- SESSION STATUS -->
            @if (session('status'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            <!-- ERRORS -->
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <ul class="text-sm text-red-700 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- FORM -->
            <form method="POST" action="{{ route('password.reset.otp') }}" class="space-y-5">
                @csrf

                <input type="hidden" name="email" value="{{ session('email') }}">

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email</label>
                    <input type="email" value="{{ session('email') }}" disabled
                        class="w-full px-4 py-2.5 border bg-gray-100 rounded-lg">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Enter OTP</label>
                    <input type="text" name="otp" maxlength="6"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-center tracking-widest text-lg focus:ring-2 focus:ring-blue-600">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">New Password</label>
                    <input type="password" name="password"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Confirm Password</label>
                    <input type="password" name="password_confirmation"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600">
                </div>

                <button type="submit"
                    class="w-full bg-blue-700 text-white font-bold py-3 rounded-lg hover:bg-blue-800">
                    Reset Password
                </button>
            </form>

            <!-- FOOTER -->
            <p class="text-center text-sm text-gray-600 mt-8 border-t border-gray-100 pt-6">
                Remember your password?
                <a href="{{ route('login') }}" class="text-blue-700 font-bold hover:underline">
                    Login here
                </a>
            </p>

        </div>
    </div>

</body>

</html>
