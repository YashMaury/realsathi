<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ env('APP_NAME') }} - Pay Fee</title>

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

            <div class="absolute top-0 right-0 -mr-16 -mt-16 w-48 h-48 bg-blue-600 rounded-full opacity-50 blur-2xl"></div>

            <div class="relative z-10">
                <a href="{{ url('/') }}" class="text-4xl font-extrabold tracking-tight mb-2 block">
                    {{ env('APP_NAME') }}
                </a>
                <p class="text-blue-200 text-lg font-medium">{{ env('APP_MOTO') }}</p>
            </div>

            <div class="relative z-10 mt-12">
                <p class="text-sm text-blue-100 leading-relaxed">
                    Complete your registration by paying the required fee. Your account will be activated instantly after successful payment.
                </p>
            </div>
        </div>

        <!-- RIGHT PANEL -->
        <div class="w-full md:w-1/2 p-8 md:p-12">

            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-800">Pay Registration Fee</h2>
                <p class="text-gray-500 text-sm mt-1">
                    Secure your account by completing the payment.
                </p>
            </div>

            <!-- INFO -->
            <div class="mb-6 p-4 rounded-lg bg-blue-50 border border-blue-100 text-sm text-gray-600">
                {{ __('Thanks for signing up! Please complete the payment process to activate your account.') }}
            </div>

            <!-- PAY BUTTON -->
            <form method="POST" action="{{ route('pay-registration-fee.store') }}">
                @csrf
                <button
                    class="w-full bg-blue-700 text-white font-bold py-2.5 rounded-lg hover:bg-blue-800 transition mb-4">
                    {{ __('Pay Fee') }}
                </button>
            </form>

            <!-- OPTIONAL SUCCESS MESSAGE -->
            @if(session('success'))
                <div class="mb-4 text-green-600 text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            <!-- LOGOUT -->
            <form method="GET" action="{{ route('logout') }}" class="mt-6">
                @csrf
                <button class="text-sm text-red-600 hover:underline">
                    Logout
                </button>
            </form>

        </div>
    </div>

</body>

</html>