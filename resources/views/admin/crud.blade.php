<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products &mdash; {{ config('app.name', 'MyApp') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #111113; }
        .card { background: #1a1a1f; border: 1px solid rgba(255,255,255,0.05); border-radius: 16px; }
        .fade-in { animation: fadeIn 0.35s ease forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.08); border-radius: 3px; }
        .img-preview { width: 100%; height: 160px; object-fit: cover; border-radius: 12px; }
        .upload-zone { border: 2px dashed rgba(255,255,255,0.08); border-radius: 12px; transition: border-color 0.2s; }
        .upload-zone:hover { border-color: rgba(99,102,241,0.4); }
        .product-card { background: #1a1a1f; border: 1px solid rgba(255,255,255,0.05); border-radius: 16px; transition: border-color 0.2s, transform 0.2s; }
        .product-card:hover { border-color: rgba(255,255,255,0.1); transform: translateY(-2px); }
    </style>
</head>
<body class="min-h-full text-gray-200">

    <div class="fixed w-[500px] h-[500px] bg-violet-600/5 rounded-full blur-[140px] top-0 right-0 pointer-events-none"></div>

    {{-- ======================== SIDEBAR ======================== --}}
    <aside class="fixed inset-y-0 left-0 w-60 flex flex-col z-10" style="background:#1a1a1f; border-right: 1px solid rgba(255,255,255,0.05);">
        <div class="px-6 py-5" style="border-bottom: 1px solid rgba(255,255,255,0.05);">
            <span class="text-sm font-semibold text-white tracking-wide">⬡ {{ config('app.name', 'MyApp') }}</span>
        </div>
        <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-500 hover:text-gray-300 hover:bg-white/5 text-sm transition-colors">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Dashboard
            </a>
            <a href="{{ route('admin.products.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-lg bg-indigo-600/15 text-indigo-300 text-sm font-medium">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                </svg>
                Products
            </a>
            <a href="#" class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-500 hover:text-gray-300 hover:bg-white/5 text-sm transition-colors">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
                Orders
            </a>
            <a href="#" class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-500 hover:text-gray-300 hover:bg-white/5 text-sm transition-colors">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
                </svg>
                Users
            </a>
        </nav>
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
        <header class="sticky top-0 z-10 flex items-center justify-between px-8 py-4"
            style="background: rgba(17,17,19,0.85); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(255,255,255,0.05);">
            <div>
                <h1 class="text-sm font-semibold text-white">Products</h1>
                <p class="text-xs text-gray-500 mt-0.5">Manage your product catalog</p>
            </div>
            <button onclick="openModal('modal-add')"
                class="flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-medium rounded-lg transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add Product
            </button>
        </header>

        <div class="flex-1 p-8 relative z-10">

            {{-- Flash messages --}}
            @if(session('success'))
                <div class="mb-6 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm rounded-xl px-4 py-3 fade-in">
                    ✓ {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 bg-red-500/10 border border-red-500/20 text-red-400 text-sm rounded-xl px-4 py-3 fade-in">
                    ✕ {{ session('error') }}
                </div>
            @endif

            {{-- Product Cards Grid --}}
            @if($products->count() > 0)
                <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                    @foreach($products as $product)
                        <div class="product-card fade-in overflow-hidden">

                            {{-- Foto --}}
                            <div class="relative">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                         alt="{{ $product->name }}"
                                         class="w-full h-44 object-cover">
                                @else
                                    <div class="w-full h-44 bg-white/5 flex items-center justify-center">
                                        <svg class="w-10 h-10 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                @endif

                                {{-- Badge diskon --}}
                                @if($product->discount > 0)
                                    <span class="absolute top-2.5 left-2.5 px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-500 text-black">
                                        -{{ $product->discount }}%
                                    </span>
                                @endif

                                {{-- Badge stok --}}
                                <span class="absolute top-2.5 right-2.5 px-2 py-0.5 rounded-full text-xs font-medium
                                    {{ $product->stock > 0 ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 'bg-red-500/20 text-red-400 border border-red-500/30' }}">
                                    {{ $product->stock > 0 ? 'In Stock' : 'Out of Stock' }}
                                </span>
                            </div>

                            {{-- Info --}}
                            <div class="p-4">
                                <h3 class="text-sm font-semibold text-white leading-snug mb-1">{{ $product->name }}</h3>

                                @if($product->description)
                                    <p class="text-xs text-gray-600 mb-3 line-clamp-2 leading-relaxed">{{ $product->description }}</p>
                                @else
                                    <div class="mb-3"></div>
                                @endif

                                {{-- Harga --}}
                                <div class="flex items-end gap-2 mb-1">
                                    @if($product->discount > 0)
                                        @php $discounted = $product->price - ($product->price * $product->discount / 100); @endphp
                                        <span class="text-base font-bold text-white">Rp {{ number_format($discounted, 0, ',', '.') }}</span>
                                        <span class="text-xs text-gray-600 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-base font-bold text-white">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                    @endif
                                </div>

                                <p class="text-xs text-gray-600 mb-4">Stock: {{ $product->stock }} unit</p>

                                {{-- Action buttons --}}
                                <div class="flex gap-2 pt-3 border-t border-white/5">
                                    <button
                                        data-id="{{ $product->id }}"
                                        data-name="{{ $product->name }}"
                                        data-description="{{ $product->description }}"
                                        data-price="{{ $product->price }}"
                                        data-discount="{{ $product->discount }}"
                                        data-stock="{{ $product->stock }}"
                                        data-image="{{ $product->image ? asset('storage/' . $product->image) : '' }}"
                                        onclick="openEditModal(this)"
                                        class="flex-1 flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg text-xs font-medium text-indigo-400 hover:text-indigo-300 bg-indigo-500/10 hover:bg-indigo-500/20 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST"
                                          onsubmit="return confirm('Delete {{ addslashes($product->name) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg text-xs font-medium text-red-400 hover:text-red-300 bg-red-500/10 hover:bg-red-500/20 transition">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if(method_exists($products, 'hasPages') && $products->hasPages())
                    <div class="mt-8">{{ $products->links() }}</div>
                @endif

            @else
                {{-- Empty state --}}
                <div class="flex flex-col items-center justify-center py-32 text-center">
                    <div class="w-16 h-16 rounded-2xl bg-white/5 flex items-center justify-center mb-4">
                        <svg class="w-7 h-7 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                        </svg>
                    </div>
                    <p class="text-sm text-gray-500 mb-1">No products yet</p>
                    <p class="text-xs text-gray-700 mb-5">Start by adding your first product</p>
                    <button onclick="openModal('modal-add')"
                        class="flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-medium rounded-lg transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Add Product
                    </button>
                </div>
            @endif

        </div>
    </main>

    {{-- ======================== MODAL: ADD ======================== --}}
    <div id="modal-add" class="fixed inset-0 z-50 hidden items-center justify-center">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeModal('modal-add')"></div>
        <div class="relative card w-full max-w-lg mx-4 p-6 fade-in overflow-y-auto max-h-[90vh]">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-sm font-semibold text-white">Add New Product</h2>
                <button onclick="closeModal('modal-add')" class="text-gray-600 hover:text-gray-400 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                {{-- Upload Foto --}}
                <div>
                    <label class="block text-xs text-gray-500 uppercase tracking-widest mb-1.5">Product Photo</label>
                    <div class="upload-zone p-4 text-center cursor-pointer" onclick="document.getElementById('add-image-input').click()">
                        <img id="add-image-preview" src="" alt="" class="img-preview hidden mb-3">
                        <div id="add-upload-placeholder">
                            <svg class="w-8 h-8 text-gray-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <p class="text-xs text-gray-600">Click to upload photo</p>
                            <p class="text-xs text-gray-700 mt-1">JPG, PNG, WEBP — max 2MB</p>
                        </div>
                    </div>
                    <input type="file" id="add-image-input" name="image" accept="image/*" class="hidden"
                           onchange="previewImage(this, 'add-image-preview', 'add-upload-placeholder')">
                </div>

                {{-- Nama --}}
                <div>
                    <label class="block text-xs text-gray-500 uppercase tracking-widest mb-1.5">Product Name</label>
                    <input type="text" name="name" required placeholder="e.g. Wireless Mouse"
                        class="w-full bg-zinc-950 border border-zinc-800 rounded-xl text-zinc-100 text-sm px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/10 transition placeholder:text-zinc-600">
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="block text-xs text-gray-500 uppercase tracking-widest mb-1.5">Description <span class="normal-case text-zinc-600">(optional)</span></label>
                    <textarea name="description" rows="3" placeholder="Short product description..."
                        class="w-full bg-zinc-950 border border-zinc-800 rounded-xl text-zinc-100 text-sm px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/10 transition placeholder:text-zinc-600 resize-none"></textarea>
                </div>

                {{-- Harga & Diskon --}}
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs text-gray-500 uppercase tracking-widest mb-1.5">Price (Rp)</label>
                        <input type="number" name="price" required min="0" placeholder="50000"
                            class="w-full bg-zinc-950 border border-zinc-800 rounded-xl text-zinc-100 text-sm px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/10 transition placeholder:text-zinc-600">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 uppercase tracking-widest mb-1.5">Discount (%) <span class="normal-case text-zinc-600">(optional)</span></label>
                        <input type="number" name="discount" min="0" max="100" placeholder="0"
                            class="w-full bg-zinc-950 border border-zinc-800 rounded-xl text-zinc-100 text-sm px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/10 transition placeholder:text-zinc-600">
                    </div>
                </div>

                {{-- Stok --}}
                <div>
                    <label class="block text-xs text-gray-500 uppercase tracking-widest mb-1.5">Stock</label>
                    <input type="number" name="stock" required min="0" placeholder="10"
                        class="w-full bg-zinc-950 border border-zinc-800 rounded-xl text-zinc-100 text-sm px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/10 transition placeholder:text-zinc-600">
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="closeModal('modal-add')"
                        class="flex-1 px-4 py-2.5 rounded-xl text-sm text-gray-400 border border-zinc-800 hover:bg-white/5 transition">
                        Cancel
                    </button>
                    <button type="submit"
                        class="flex-1 px-4 py-2.5 rounded-xl text-sm font-medium bg-indigo-600 hover:bg-indigo-500 text-white transition">
                        Save Product
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ======================== MODAL: EDIT ======================== --}}
    <div id="modal-edit" class="fixed inset-0 z-50 hidden items-center justify-center">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeModal('modal-edit')"></div>
        <div class="relative card w-full max-w-lg mx-4 p-6 fade-in overflow-y-auto max-h-[90vh]">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-sm font-semibold text-white">Edit Product</h2>
                <button onclick="closeModal('modal-edit')" class="text-gray-600 hover:text-gray-400 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <form id="edit-form" action="" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                {{-- Upload Foto --}}
                <div>
                    <label class="block text-xs text-gray-500 uppercase tracking-widest mb-1.5">Product Photo</label>
                    <div class="upload-zone p-4 text-center cursor-pointer" onclick="document.getElementById('edit-image-input').click()">
                        <img id="edit-image-preview" src="" alt="" class="img-preview hidden mb-3">
                        <div id="edit-upload-placeholder">
                            <svg class="w-8 h-8 text-gray-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <p class="text-xs text-gray-600">Click to change photo</p>
                            <p class="text-xs text-gray-700 mt-1">Biarkan kosong jika tidak ingin ganti foto</p>
                        </div>
                    </div>
                    <input type="file" id="edit-image-input" name="image" accept="image/*" class="hidden"
                           onchange="previewImage(this, 'edit-image-preview', 'edit-upload-placeholder')">
                </div>

                {{-- Nama --}}
                <div>
                    <label class="block text-xs text-gray-500 uppercase tracking-widest mb-1.5">Product Name</label>
                    <input type="text" id="edit-name" name="name" required
                        class="w-full bg-zinc-950 border border-zinc-800 rounded-xl text-zinc-100 text-sm px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/10 transition">
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="block text-xs text-gray-500 uppercase tracking-widest mb-1.5">Description <span class="normal-case text-zinc-600">(optional)</span></label>
                    <textarea id="edit-description" name="description" rows="3"
                        class="w-full bg-zinc-950 border border-zinc-800 rounded-xl text-zinc-100 text-sm px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/10 transition resize-none"></textarea>
                </div>

                {{-- Harga & Diskon --}}
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs text-gray-500 uppercase tracking-widest mb-1.5">Price (Rp)</label>
                        <input type="number" id="edit-price" name="price" required min="0"
                            class="w-full bg-zinc-950 border border-zinc-800 rounded-xl text-zinc-100 text-sm px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/10 transition">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 uppercase tracking-widest mb-1.5">Discount (%) <span class="normal-case text-zinc-600">(optional)</span></label>
                        <input type="number" id="edit-discount" name="discount" min="0" max="100"
                            class="w-full bg-zinc-950 border border-zinc-800 rounded-xl text-zinc-100 text-sm px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/10 transition">
                    </div>
                </div>

                {{-- Stok --}}
                <div>
                    <label class="block text-xs text-gray-500 uppercase tracking-widest mb-1.5">Stock</label>
                    <input type="number" id="edit-stock" name="stock" required min="0"
                        class="w-full bg-zinc-950 border border-zinc-800 rounded-xl text-zinc-100 text-sm px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/10 transition">
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="closeModal('modal-edit')"
                        class="flex-1 px-4 py-2.5 rounded-xl text-sm text-gray-400 border border-zinc-800 hover:bg-white/5 transition">
                        Cancel
                    </button>
                    <button type="submit"
                        class="flex-1 px-4 py-2.5 rounded-xl text-sm font-medium bg-indigo-600 hover:bg-indigo-500 text-white transition">
                        Update Product
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal(id) {
            const m = document.getElementById(id);
            m.classList.remove('hidden');
            m.classList.add('flex');
        }
        function closeModal(id) {
            const m = document.getElementById(id);
            m.classList.add('hidden');
            m.classList.remove('flex');
        }
        function openEditModal(btn) {
            const id          = btn.dataset.id;
            const name        = btn.dataset.name;
            const description = btn.dataset.description;
            const price       = btn.dataset.price;
            const discount    = btn.dataset.discount;
            const stock       = btn.dataset.stock;
            const image       = btn.dataset.image;

            document.getElementById('edit-name').value        = name;
            document.getElementById('edit-description').value = description;
            document.getElementById('edit-price').value       = price;
            document.getElementById('edit-discount').value    = discount;
            document.getElementById('edit-stock').value       = stock;
            document.getElementById('edit-form').action       = '/admin/products/' + id;

            const preview     = document.getElementById('edit-image-preview');
            const placeholder = document.getElementById('edit-upload-placeholder');
            if (image) {
                preview.src = image;
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
            } else {
                preview.classList.add('hidden');
                placeholder.classList.remove('hidden');
            }

            openModal('modal-edit');
        }
        function previewImage(input, previewId, placeholderId) {
            const file = input.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = e => {
                const preview     = document.getElementById(previewId);
                const placeholder = document.getElementById(placeholderId);
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') { closeModal('modal-add'); closeModal('modal-edit'); }
        });
    </script>

</body>
</html>