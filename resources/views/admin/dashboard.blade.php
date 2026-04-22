<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard &mdash; {{ config('app.name', 'MyApp') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #111113; }
        .fade-in { animation: fadeIn 0.4s ease forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        .stagger-1 { animation-delay: 0.05s; opacity: 0; }
        .stagger-2 { animation-delay: 0.10s; opacity: 0; }
        .stagger-3 { animation-delay: 0.15s; opacity: 0; }
        .stagger-4 { animation-delay: 0.20s; opacity: 0; }
        .stagger-5 { animation-delay: 0.25s; opacity: 0; }
        .card { background: #1a1a1f; border: 1px solid rgba(255,255,255,0.05); border-radius: 16px; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.08); border-radius: 3px; }
    </style>
</head>
<body class="min-h-full text-gray-200">

    {{-- Ambient glow --}}
    <div class="fixed w-[500px] h-[500px] bg-indigo-600/5 rounded-full blur-[140px] top-0 right-0 pointer-events-none -z-0"></div>

    {{-- ======================== SIDEBAR ======================== --}}
    <aside class="fixed inset-y-0 left-0 w-60 flex flex-col z-10" style="background:#1a1a1f; border-right: 1px solid rgba(255,255,255,0.05);">

        {{-- Brand --}}
        <div class="px-6 py-5" style="border-bottom: 1px solid rgba(255,255,255,0.05);">
            <span class="text-sm font-semibold text-white tracking-wide">⬡ {{ config('app.name', 'MyApp') }}</span>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto">

            {{-- Dashboard (active) --}}
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600/15 text-indigo-300' : 'text-gray-500 hover:text-gray-300 hover:bg-white/5' }} text-sm font-medium transition-colors">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Dashboard
            </a>

            {{-- Products CRUD --}}
            <a href="{{ route('admin.products.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('admin.products.*') ? 'bg-indigo-600/15 text-indigo-300' : 'text-gray-500 hover:text-gray-300 hover:bg-white/5' }} text-sm transition-colors">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                </svg>
                Products
            </a>

            {{-- Orders (Masih kosong tadz) --}}
            <a href="#" class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-500 hover:text-gray-300 hover:bg-white/5 text-sm transition-colors">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
                Orders
            </a>

            {{-- Users (Masih kosong tadz) --}}
            <a href="#" class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-500 hover:text-gray-300 hover:bg-white/5 text-sm transition-colors">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
                </svg>
                Users
            </a>

        </nav>

        {{-- Logout --}}
        <div class="px-3 py-4" style="border-top: 1px solid rgba(255,255,255,0.05);">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-gray-500 hover:text-red-400 hover:bg-red-500/10 text-sm transition-colors">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Sign Out
                </button>
            </form>
        </div>

    </aside>

    {{-- ======================== MAIN ======================== --}}
    <main class="ml-60 min-h-screen flex flex-col">

        {{-- Topbar --}}
        <header class="sticky top-0 z-10 flex items-center justify-between px-8 py-4" style="background: rgba(17,17,19,0.85); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(255,255,255,0.05);">
            <div>
                <h1 class="text-sm font-semibold text-white">Dashboard</h1>
                <p class="text-xs text-gray-500 mt-0.5">Welcome back, {{ Auth::user()->name ?? 'Admin' }}</p>
            </div>
            <div class="w-7 h-7 rounded-full bg-indigo-600/30 border border-indigo-500/30 flex items-center justify-center text-xs font-semibold text-indigo-300">
                {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
            </div>
        </header>

        <div class="flex-1 p-8 space-y-6 relative z-10">

            {{-- ======== STAT CARDS ======== --}}
            <div class="grid grid-cols-4 gap-4">

                {{-- Registered Users --}}
                <div class="card p-5 fade-in stagger-1">
                    <div class="flex items-center justify-between mb-3">
                        <p class="text-xs text-gray-500 uppercase tracking-wider">Registered Users</p>
                        <div class="w-7 h-7 rounded-lg bg-blue-500/10 flex items-center justify-center">
                            <svg class="w-3.5 h-3.5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
                            </svg>
                        </div>
                    </div>
                    {{-- Ganti $totalUsers dengan variable dari controller --}}
                    <p class="text-2xl font-semibold text-white">{{ $totalUsers ?? '—' }}</p>
                    <p class="text-xs text-gray-600 mt-1.5">Total accounts</p>
                </div>

                {{-- Total Products --}}
                <div class="card p-5 fade-in stagger-2">
                    <div class="flex items-center justify-between mb-3">
                        <p class="text-xs text-gray-500 uppercase tracking-wider">Total Products</p>
                        <div class="w-7 h-7 rounded-lg bg-violet-500/10 flex items-center justify-center">
                            <svg class="w-3.5 h-3.5 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                            </svg>
                        </div>
                    </div>
                    {{-- Ganti $totalProducts dengan variable dari controller --}}
                    <p class="text-2xl font-semibold text-white">{{ $totalProducts ?? '—' }}</p>
                    <p class="text-xs text-gray-600 mt-1.5">Products added</p>
                </div>

                {{-- Products Sold --}}
                <div class="card p-5 fade-in stagger-3">
                    <div class="flex items-center justify-between mb-3">
                        <p class="text-xs text-gray-500 uppercase tracking-wider">Products Sold</p>
                        <div class="w-7 h-7 rounded-lg bg-emerald-500/10 flex items-center justify-center">
                            <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                        </div>
                    </div>
                    {{-- Ganti $productsSold dengan variable dari controller --}}
                    <p class="text-2xl font-semibold text-white">{{ $productsSold ?? '—' }}</p>
                    <p class="text-xs text-gray-600 mt-1.5">Units sold</p>
                </div>

                {{-- Total Revenue --}}
                <div class="card p-5 fade-in stagger-4">
                    <div class="flex items-center justify-between mb-3">
                        <p class="text-xs text-gray-500 uppercase tracking-wider">Total Revenue</p>
                        <div class="w-7 h-7 rounded-lg bg-amber-500/10 flex items-center justify-center">
                            <svg class="w-3.5 h-3.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                    {{-- Ganti $totalRevenue dengan variable dari controller --}}
                    <p class="text-2xl font-semibold text-white">
                        Rp {{ isset($totalRevenue) ? number_format($totalRevenue, 0, ',', '.') : '—' }}
                    </p>
                    <p class="text-xs text-gray-600 mt-1.5">All-time income</p>
                </div>

            </div>

            {{-- ======== TAB SWITCHER ======== --}}
            <div class="card fade-in stagger-5">

                {{-- Tab header --}}
                <div class="flex items-center gap-1 p-2 border-b border-white/5">
                    <button
                        id="tab-products-btn"
                        onclick="switchTab('products')"
                        class="tab-btn px-4 py-2 rounded-lg text-sm font-medium transition-colors bg-indigo-600/15 text-indigo-300">
                        🛍️ Products
                    </button>
                    <button
                        id="tab-orders-btn"
                        onclick="switchTab('orders')"
                        class="tab-btn px-4 py-2 rounded-lg text-sm font-medium transition-colors text-gray-500 hover:text-gray-300 hover:bg-white/5">
                        🧾 Buyer Orders
                    </button>
                </div>

                {{-- TAB: Products --}}
                <div id="tab-products" class="p-6">
                    <div class="flex items-center justify-between mb-5">
                        <p class="text-sm font-medium text-white">All Products</p>
                        <a href="{{ route('admin.products.index') }}"
                           class="text-xs text-indigo-400 hover:text-indigo-300 transition flex items-center gap-1">
                            Manage
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>

                    {{-- Product Cards --}}
                    @forelse($products ?? [] as $product)
                        @if($loop->first)
                            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        @endif
                            <div style="background:#111113; border:1px solid rgba(255,255,255,0.06); border-radius:14px; overflow:hidden; transition: border-color 0.2s;"
                                 onmouseover="this.style.borderColor='rgba(255,255,255,0.12)'"
                                 onmouseout="this.style.borderColor='rgba(255,255,255,0.06)'">

                                {{-- Foto --}}
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                         alt="{{ $product->name }}"
                                         class="w-full h-36 object-cover">
                                @else
                                    <div class="w-full h-36 flex items-center justify-center" style="background:rgba(255,255,255,0.03)">
                                        <svg class="w-8 h-8 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                @endif

                                <div class="p-3">
                                    <p class="text-xs font-semibold text-white truncate mb-1">{{ $product->name }}</p>

                                    {{-- Harga dengan diskon --}}
                                    @if($product->discount > 0)
                                        @php $discounted = $product->price - ($product->price * $product->discount / 100); @endphp
                                        <p class="text-xs font-bold text-white">Rp {{ number_format($discounted, 0, ',', '.') }}</p>
                                        <p class="text-xs text-gray-600 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                    @else
                                        <p class="text-xs font-bold text-white">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                    @endif

                                    <div class="flex items-center justify-between mt-2">
                                        <span class="text-xs text-gray-600">Stok: {{ $product->stock }}</span>
                                        <span class="px-1.5 py-0.5 rounded-full text-xs
                                            {{ $product->stock > 0 ? 'bg-emerald-500/10 text-emerald-400' : 'bg-red-500/10 text-red-400' }}">
                                            {{ $product->stock > 0 ? 'In Stock' : 'Out' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @if($loop->last)
                            </div>
                        @endif
                    @empty
                        <div class="py-16 text-center">
                            <p class="text-sm text-gray-600">No products yet —
                                <a href="{{ route('admin.products.index') }}" class="text-indigo-400 hover:underline">add one</a>
                            </p>
                        </div>
                    @endforelse
                </div>

                {{-- TAB: Orders --}}
                <div id="tab-orders" class="p-6 hidden">
                    <div class="flex items-center justify-between mb-4">
                        <p class="text-sm font-medium text-white">Buyer Orders</p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="text-left text-xs text-gray-600 uppercase tracking-wider border-b border-white/5">
                                    <th class="pb-3 pr-4">Buyer</th>
                                    <th class="pb-3 pr-4">Product</th>
                                    <th class="pb-3 pr-4">Qty</th>
                                    <th class="pb-3 pr-4">Total</th>
                                    <th class="pb-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                {{-- Loop orders dari controller: @foreach($orders as $order) --}}
                                @forelse($orders ?? [] as $order)
                                    <tr class="text-gray-400 hover:bg-white/[0.02] transition">
                                        <td class="py-3 pr-4 text-white font-medium">{{ $order->user->name ?? '—' }}</td>
                                        <td class="py-3 pr-4">{{ $order->product->name ?? '—' }}</td>
                                        <td class="py-3 pr-4">{{ $order->quantity }}</td>
                                        <td class="py-3 pr-4">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                        <td class="py-3">
                                            <span class="px-2 py-0.5 rounded-full text-xs
                                                {{ $order->status === 'paid' ? 'bg-emerald-500/10 text-emerald-400' :
                                                  ($order->status === 'pending' ? 'bg-amber-500/10 text-amber-400' : 'bg-red-500/10 text-red-400') }}">
                                                {{ ucfirst($order->status ?? 'pending') }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-12 text-center text-gray-600 text-xs tracking-wider">
                                            No orders yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <script>
        function switchTab(tab) {

            document.getElementById('tab-products').classList.add('hidden');
            document.getElementById('tab-orders').classList.add('hidden');

            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('bg-indigo-600/15', 'text-indigo-300');
                btn.classList.add('text-gray-500', 'hover:text-gray-300', 'hover:bg-white/5');
            });

            document.getElementById('tab-' + tab).classList.remove('hidden');
            const activeBtn = document.getElementById('tab-' + tab + '-btn');
            activeBtn.classList.add('bg-indigo-600/15', 'text-indigo-300');
            activeBtn.classList.remove('text-gray-500', 'hover:text-gray-300', 'hover:bg-white/5');
        }
    </script>

</body>
</html>