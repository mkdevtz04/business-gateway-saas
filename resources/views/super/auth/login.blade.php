<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Super Admin Login — Business Gateway</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>* { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

<div class="w-full max-w-md">

    {{-- Logo / brand --}}
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 mb-4">
            <img src="{{ asset('images/mkposicon.png') }}" alt="Business Gateway" class="w-full h-full object-contain">
        </div>
        <h1 class="text-2xl font-bold text-gray-900">Super Admin</h1>
        <p class="text-gray-500 text-sm mt-1">Business Gateway — Platform Management</p>
    </div>

    <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-200">

        @if($errors->any())
        <div class="flex items-center gap-2 bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3 rounded-xl mb-6">
            <i class="fas fa-exclamation-circle flex-shrink-0 text-red-500"></i>
            {{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('super.login.submit') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Email address</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 text-sm transition-colors bg-gray-50"
                       placeholder="superadmin@example.com">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                <input type="password" name="password" required
                       class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 text-sm transition-colors bg-gray-50"
                       placeholder="••••••••">
            </div>

            <button type="submit"
                    class="w-full py-2.5 bg-gray-900 hover:bg-black text-white font-semibold rounded-xl transition-colors text-sm flex items-center justify-center gap-2">
                <i class="fas fa-sign-in-alt"></i>
                Sign in as Super Admin
            </button>
        </form>
    </div>

    <p class="text-center text-gray-400 text-xs mt-6">
        This area is restricted to platform administrators only.
    </p>
</div>

</body>
</html>
