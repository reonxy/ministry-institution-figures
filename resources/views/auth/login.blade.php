<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white shadow-md rounded-xl p-8 w-full max-w-sm">
        <h1 class="text-4xl font-semibold text-center mb-6 text-[#0b5ed7]">Login</h1>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input id="email" name="email" type="email" required autofocus autocomplete="username"
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-[#0b5ed7] focus:ring focus:ring-[#0b5ed7]/50">
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input id="password" name="password" type="password" required autocomplete="current-password"
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-[#0b5ed7] focus:ring focus:ring-[#0b5ed7]/50">
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Remember & Forgot -->
            <div class="flex items-center justify-between mb-4">
                <label class="flex items-center">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-[#0b5ed7] shadow-sm focus:ring-[#0b5ed7]">
                    <span class="ml-2 text-sm text-gray-600">Remember me</span>
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm text-[#0b5ed7] hover:underline">
                        Forgot?
                    </a>
                @endif
            </div>

            <!-- Submit -->
            <button type="submit" class="w-full py-2 rounded-lg bg-[#0b5ed7] hover:bg-[#094ab7] text-white font-semibold">
                Log in
            </button>
        </form>
    </div>

</body>
</html>
