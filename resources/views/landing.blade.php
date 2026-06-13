<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Business Gateway — Cloud POS for Every Shop</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { font-family: 'Inter', sans-serif; }
        .hero-gradient { background: linear-gradient(135deg, #1E40AF 0%, #2563EB 60%, #3B82F6 100%); }
    </style>
</head>
<body class="bg-gray-50 text-gray-900">

    {{-- Nav --}}
    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-16">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-cash-register text-white text-sm"></i>
                </div>
                <span class="text-lg font-bold text-gray-900">Business Gateway</span>
            </div>
            <a href="{{ route('tenant.register') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition-colors">
                Get Started Free
            </a>
        </div>
    </nav>

    {{-- Hero --}}
    <section class="hero-gradient text-white py-24 px-4">
        <div class="max-w-4xl mx-auto text-center">
            <span class="inline-block bg-white/15 text-blue-100 text-xs font-semibold px-3 py-1 rounded-full mb-6 uppercase tracking-wider">
                Cloud POS · Multi-tenant
            </span>
            <h1 class="text-4xl sm:text-5xl font-extrabold leading-tight mb-6">
                Your shop's POS, <br>ready in minutes.
            </h1>
            <p class="text-blue-200 text-lg leading-relaxed max-w-2xl mx-auto mb-10">
                Open your online point-of-sale system, manage inventory, track orders,
                and empower your team — all under your own shop URL.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('tenant.register') }}"
                   class="bg-white text-blue-700 hover:bg-blue-50 font-bold px-8 py-3.5 rounded-xl text-base shadow-lg transition-colors">
                    <i class="fas fa-store mr-2"></i> Open Your Shop — Free
                </a>
            </div>
        </div>
    </section>

    {{-- Sign in to existing shop --}}
    <section class="bg-white py-14 px-4 border-b border-gray-100">
        <div class="max-w-md mx-auto text-center">
            <p class="text-gray-500 text-sm mb-4">Already have a shop? Enter your shop URL to sign in.</p>
            <form method="GET" action="#" id="find-shop-form" class="flex gap-2">
                <div class="flex-1 flex items-center border-2 border-gray-200 rounded-xl overflow-hidden focus-within:border-blue-500 transition-colors bg-gray-50">
                    <span class="pl-3 text-xs text-gray-400 whitespace-nowrap">yourpos.com/</span>
                    <input type="text" name="shop" id="shop-slug" placeholder="my-shop"
                           class="flex-1 py-3 pr-3 text-sm bg-transparent outline-none text-gray-900 placeholder-gray-400">
                </div>
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 rounded-xl text-sm transition-colors">
                    Sign In
                </button>
            </form>
        </div>
    </section>

    {{-- Features --}}
    <section class="py-20 px-4">
        <div class="max-w-5xl mx-auto">
            <h2 class="text-2xl font-bold text-center text-gray-900 mb-12">Everything your shop needs</h2>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach([
                    ['fas fa-cash-register', 'Point of Sale', 'Fast checkout, multiple payment methods, instant receipts.'],
                    ['fas fa-boxes', 'Inventory', 'Track stock levels, get low-stock alerts, export reports.'],
                    ['fas fa-users', 'Team Roles', 'Admin, owner, and clerk roles with fine-grained access.'],
                    ['fas fa-chart-bar', 'Reports', 'Daily sales, top products, revenue over time — all exportable.'],
                    ['fas fa-file-invoice', 'PDF Invoices', 'Professional invoices generated with one click.'],
                    ['fas fa-user-friends', 'Customers', 'Build a customer list and track purchase history.'],
                ] as [$icon, $title, $desc])
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                    <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center mb-4">
                        <i class="{{ $icon }} text-blue-600"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-1">{{ $title }}</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">{{ $desc }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="hero-gradient text-white py-16 px-4 text-center">
        <h2 class="text-3xl font-bold mb-4">Ready to open your shop?</h2>
        <p class="text-blue-200 mb-8">Free 14-day trial. No credit card required.</p>
        <a href="{{ route('tenant.register') }}"
           class="inline-block bg-white text-blue-700 hover:bg-blue-50 font-bold px-10 py-4 rounded-xl text-base shadow-lg transition-colors">
            Get Started Free
        </a>
    </section>

    <footer class="text-center py-6 text-xs text-gray-400">
        &copy; {{ date('Y') }} Business Gateway. All rights reserved.
    </footer>

    <script>
        document.getElementById('find-shop-form').addEventListener('submit', function (e) {
            e.preventDefault();
            const slug = document.getElementById('shop-slug').value.trim();
            if (slug) window.location.href = '/' + slug + '/login';
        });
    </script>
</body>
</html>
