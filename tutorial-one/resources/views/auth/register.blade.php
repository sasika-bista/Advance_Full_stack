
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#FFD6FF]/70 flex items-center justify-center px-4 py-8">

    <div class="w-full max-w-md rounded-lg border-4 border-[#C8B6FF] bg-[#B8C0FF]/50 p-6 shadow-sm sm:p-8">

        <div class="mb-6 text-center">
            <h1 class="text-2xl font-bold text-gray-800">Register</h1>
            <p class="mt-1 text-sm text-gray-500">
                Create your account.
            </p>
        </div>

        <form action="/register" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="mb-1 block text-sm font-medium text-gray-700">
                    Name
                </label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name') }}"
                    class="block w-full rounded-md border-2 border-[#B8C0FF] bg-white px-3 py-2 text-gray-900 focus:border-[#C8B6FF] focus:outline-none focus:ring-2 focus:ring-[#C8B6FF]"
                >

                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="mb-1 block text-sm font-medium text-gray-700">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    value="{{ old('email') }}"
                    class="block w-full rounded-md border-2 border-[#B8C0FF] bg-white px-3 py-2 text-gray-900 focus:border-[#C8B6FF] focus:outline-none focus:ring-2 focus:ring-[#C8B6FF]"
                >

                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-1 block text-sm font-medium text-gray-700">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    id="password"
                    class="block w-full rounded-md border-2 border-[#B8C0FF] bg-white px-3 py-2 text-gray-900 focus:border-[#C8B6FF] focus:outline-none focus:ring-2 focus:ring-[#C8B6FF]"
                >

                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="mb-1 block text-sm font-medium text-gray-700">
                    Confirm Password
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    id="password_confirmation"
                    class="block w-full rounded-md border-2 border-[#B8C0FF] bg-white px-3 py-2 text-gray-900 focus:border-[#C8B6FF] focus:outline-none focus:ring-2 focus:ring-[#C8B6FF]"
                >
            </div>

            <button
                type="submit"
                class="w-full rounded-lg border-2 border-[#A78BFA] bg-[#B8C0FF] px-5 py-2 text-xl font-medium text-white hover:bg-[#909cfb] cursor-pointer"
            >
                Register
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Already have an account?
            <a href="/login" class="font-medium text-[#7146f1] hover:text-[#4C1D95] hover:underline">
                Login here
            </a>
        </p>

    </div>

</body>
</html>
