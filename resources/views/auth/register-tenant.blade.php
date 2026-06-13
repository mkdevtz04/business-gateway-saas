<x-guest-layout>
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900">Open your shop</h2>
        <p class="text-gray-500 text-sm mt-1">
            Create your account and be live in minutes. Free 14-day trial.
        </p>
    </div>

    <form method="POST" action="{{ route('tenant.register.store') }}" class="space-y-4">
        @csrf

        {{-- Shop name --}}
        <div>
            <label for="shop_name" class="block text-sm font-medium text-gray-700 mb-1.5">Shop name</label>
            <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">
                    <i class="fas fa-store"></i>
                </span>
                <input id="shop_name" name="shop_name" type="text"
                       value="{{ old('shop_name') }}"
                       required autofocus autocomplete="organization"
                       class="form-input pl-9 @error('shop_name') border-red-400 @enderror"
                       placeholder="Acme Store">
            </div>
            @error('shop_name')
                <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
            @enderror
            <p class="text-xs text-gray-400 mt-1">Your shop URL will be: <span class="font-medium text-gray-600">yourpos.com/<em id="slug-preview">acme-store</em></span></p>
        </div>

        {{-- Owner name --}}
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">Your name</label>
            <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">
                    <i class="fas fa-user"></i>
                </span>
                <input id="name" name="name" type="text"
                       value="{{ old('name') }}"
                       required autocomplete="name"
                       class="form-input pl-9 @error('name') border-red-400 @enderror"
                       placeholder="Jane Smith">
            </div>
            @error('name')
                <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Email address</label>
            <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">
                    <i class="fas fa-envelope"></i>
                </span>
                <input id="email" name="email" type="email"
                       value="{{ old('email') }}"
                       required autocomplete="email"
                       class="form-input pl-9 @error('email') border-red-400 @enderror"
                       placeholder="jane@example.com">
            </div>
            @error('email')
                <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
            <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">
                    <i class="fas fa-lock"></i>
                </span>
                <input id="password" name="password" type="password"
                       required autocomplete="new-password"
                       class="form-input pl-9 @error('password') border-red-400 @enderror"
                       placeholder="••••••••">
            </div>
            @error('password')
                <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        {{-- Confirm password --}}
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1.5">Confirm password</label>
            <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">
                    <i class="fas fa-lock"></i>
                </span>
                <input id="password_confirmation" name="password_confirmation" type="password"
                       required autocomplete="new-password"
                       class="form-input pl-9"
                       placeholder="••••••••">
            </div>
        </div>

        <button type="submit"
                class="w-full flex items-center justify-center gap-2 py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-colors text-sm shadow-sm">
            <i class="fas fa-store"></i>
            Create My Shop
        </button>

        <p class="text-center text-xs text-gray-500 mt-2">
            Already have a shop?
            <a href="{{ route('landing') }}" class="text-blue-600 hover:text-blue-700 font-medium">Find your shop</a>
        </p>
    </form>

    <script>
        document.getElementById('shop_name').addEventListener('input', function () {
            const slug = this.value
                .toLowerCase()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
            document.getElementById('slug-preview').textContent = slug || 'my-shop';
        });
    </script>
</x-guest-layout>
