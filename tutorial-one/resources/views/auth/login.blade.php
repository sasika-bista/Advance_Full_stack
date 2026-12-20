
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen  bg-[#FFD6FF]/70 flex items-center justify-center px-4 py-8">

    <div class="w-full max-w-md rounded-lg border-4 border-[#C8B6FF] bg-[#B8C0FF]/50 p-6 shadow-sm sm:p-8">

        <div class="mb-6 text-center">
            <h1 class="text-2xl font-bold text-gray-800">Login</h1>
            <p class="mt-1 text-sm text-gray-500">
                Sign in to your account.
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-md border border-red-300 bg-red-50 p-4 text-sm text-red-600">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="/login" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="mb-1 block text-sm font-medium text-gray-700">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    value="{{ old('email') }}"
                    required
                    class="block w-full rounded-md border-2 border-[#B8C0FF] bg-[#FFD6FF] px-3 py-2 text-white focus:border-[#C8B6FF] focus:outline-none focus:ring-2 focus:ring-[#C8B6FF]"
                >
            </div>

            <div>
                <label for="password" class="mb-1 block text-sm font-medium text-gray-700">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    id="password"
                    required
                    class="block w-full rounded-md border-2 border-[#B8C0FF] bg-[#FFD6FF] px-3 py-2 text-gray-900 focus:border-[#C8B6FF] focus:outline-none focus:ring-2 focus:ring-[#C8B6FF]"
                >
            </div>

            <button
                type="submit"
                class="w-full rounded-lg border-2 border-[#A78BFA] bg-[#B8C0FF] px-5 py-2 text-white text-xl font-medium hover:bg-[#909cfb] cursor-pointer"
            >
                Login
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Don't have an account?
            <a href="/register" class="font-medium text-[#7146f1] hover:text-[#4C1D95] hover:underline">
                Register here
            </a>
        </p>

    </div>

</body>
</html>
