<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ env('APP_NAME') }} - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Modern Font */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 flex items-center justify-center min-h-screen p-4 antialiased">

    <div class="max-w-4xl w-full bg-white rounded-2xl shadow-2xl overflow-hidden flex flex-col md:flex-row">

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
                    Securely access Banking, PAN Card, GST, and e-Governance services directly from your agent
                    dashboard.
                </p>

                <div class="flex space-x-3 items-center mt-6">
                    <div
                        class="px-3 py-1.5 bg-blue-800/80 border border-blue-500/30 rounded text-xs font-semibold tracking-wider shadow-sm">
                        ✓ ISO CERTIFIED
                    </div>
                    <div
                        class="px-3 py-1.5 bg-blue-800/80 border border-blue-500/30 rounded text-xs font-semibold tracking-wider shadow-sm">
                        ✓ MSME REG.
                    </div>
                </div>
            </div>
        </div>

        <div class="w-full md:w-1/2 p-8 md:p-12 bg-white relative">

            <a href="{{ url('/') }}"
                class="inline-flex items-center text-sm font-semibold text-gray-500 hover:text-blue-700 mb-6 transition-colors">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Home
            </a>

            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-800">Login</h2>
                <p class="text-gray-500 text-sm mt-1">Please enter your credentials to proceed.</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg flex items-start space-x-3">
                    <svg class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                            clip-rule="evenodd" />
                    </svg>
                    <div>
                        <h3 class="text-sm font-semibold text-red-800">Login Failed</h3>
                        <ul class="text-sm text-red-700 mt-2 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
            <form class="space-y-5" action="{{ route('login') }}" method="POST">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email ID</label>
                    <input type="email" name="email"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none transition-all text-gray-800"
                        placeholder="Enter your registered email id" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Password</label>
                    <div class="relative">
                        <input type="password" name="password" id="passwordField"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none transition-all text-gray-800 pr-10 tracking-widest"
                            placeholder="••••••" required>
                        <button type="button" onclick="togglePassword()"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-blue-600 focus:outline-none">
                            <svg id="eyeIcon" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between mt-2">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox"
                            class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-600">
                        <span class="ml-2 text-sm text-gray-600 font-medium">Remember me</span>
                    </label>
                    <a href="{{ route('password.request') }}"
                        class="text-sm text-blue-700 hover:text-blue-800 font-semibold transition-colors">
                        Forgot Password?
                    </a>
                </div>

                <button type="submit"
                    class="w-full bg-blue-700 text-white font-bold py-3 rounded-lg hover:bg-blue-800 transition-colors shadow-lg shadow-blue-700/30 mt-6 active:scale-95">
                    Secure Login
                </button>
            </form>

            <p class="text-center text-sm text-gray-600 mt-8 border-t border-gray-100 pt-6">
                New to {{ env('APP_NAME') }}? <a href="{{ route('register') }}"
                    class="text-blue-700 font-bold hover:underline">Register now</a>
            </p>
        </div>

    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('passwordField');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
            } else {
                passwordInput.type = 'password';
            }
        }
    </script>

</body>

</html>
