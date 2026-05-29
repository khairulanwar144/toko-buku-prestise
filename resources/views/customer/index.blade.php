@extends('layouts.app')

@section('title', 'Koleksi Buku – Toko Buku Prestise')

@push('styles')
<style>
    .shop-layout { display: grid; grid-template-columns: 240px 1fr; gap: 32px; padding: 40px 0; }
    .filter-sidebar { background: #fff; border-radius: 12px; padding: 24px; height: fit-content; box-shadow: 0 2px 10px rgba(0,0,0,.06); position: sticky; top: 80px; }
    .filter-title { font-family: 'Playfair Display', serif; font-size: 18px; color: var(--primary); margin-bottom: 20px; }
    .filter-section { margin-bottom: 24px; }
    .filter-section h4 { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: var(--muted); margin-bottom: 12px; }
    .cat-filter-item {
        display: flex; align-items: center; gap: 10px;
        padding: 8px 12px; border-radius: 8px; font-size: 14px;
        transition: all .2s; cursor: pointer; color: var(--dark);
    }
    .cat-filter-item:hover, .cat-filter-item.active { background: var(--primary); color: #fff; }
    .cat-filter-item .count { margin-left: auto; font-size: 11px; opacity: .7; }

    .shop-main {}
    .shop-topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
    .shop-topbar h2 { font-family: 'Playfair Display', serif; font-size: 22px; color: var(--primary); }
    .shop-topbar .result-count { font-size: 13px; color: var(--muted); }
    .book-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 20px; }
    .book-card {
        background: #fff; border-radius: 10px; overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,.06); transition: all .25s;
        display: flex; flex-direction: column; cursor: pointer;
    }
    .book-card:hover { transform: translateY(-4px); box-shadow: 0 12px 30px rgba(0,0,0,.12); }
    .book-cover-placeholder {
        width: 100%; aspect-ratio: 2/3;
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        gap: 8px; position: relative; overflow: hidden;
    }
    .book-cover-placeholder img { width: 100%; height: 100%; object-fit: cover; }
    .book-cover-fake {
        width: 100%; height: 100%; display: flex; flex-direction: column;
        align-items: center; justify-content: center; gap: 8px;
        padding: 16px;
    }
    .book-cover-fake .bi { font-size: 32px; }
    .book-cover-fake .bt { font-family: 'Playfair Display', serif; font-size: 11px; text-align: center; line-height: 1.4; color: rgba(255,255,255,.9); }
    .book-info { padding: 14px; flex: 1; display: flex; flex-direction: column; }
    .book-cat { font-size: 10px; text-transform: uppercase; letter-spacing: 1.5px; color: var(--accent); font-weight: 600; margin-bottom: 5px; }
    .book-title { font-family: 'Playfair Display', serif; font-size: 14px; color: var(--dark); line-height: 1.4; margin-bottom: 3px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .book-author { font-size: 11px; color: var(--muted); margin-bottom: 10px; }
    .book-footer { display: flex; justify-content: space-between; align-items: center; margin-top: auto; }
    .book-price { font-family: 'Playfair Display', serif; font-size: 16px; color: var(--accent); font-weight: 700; }
    .stock-ok { font-size: 10px; background: #e8f5e9; color: #2e7d32; padding: 2px 7px; border-radius: 10px; font-weight: 600; }
    .stock-low { font-size: 10px; background: #fff3e0; color: #e65100; padding: 2px 7px; border-radius: 10px; font-weight: 600; }
    .stock-out { font-size: 10px; background: #fdecea; color: #b71c1c; padding: 2px 7px; border-radius: 10px; font-weight: 600; }
    .add-cart-btn {
        display: flex; align-items: center; justify-content: center; gap: 6px;
        width: 100%; padding: 8px; background: var(--primary); color: #fff;
        border: none; font-size: 12px; font-weight: 600; cursor: pointer; font-family: 'DM Sans', sans-serif;
        transition: background .2s;
    }
    .add-cart-btn:hover { background: #152e48; }
    .no-products { text-align: center; padding: 80px 40px; color: var(--muted); }
    .no-products .icon { font-size: 60px; margin-bottom: 16px; }
    @media(max-width:768px){
        .shop-layout{grid-template-columns:1fr;}
        .filter-sidebar{display:none;}
        .book-grid{grid-template-columns:repeat(2,1fr);}
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="shop-layout">

        <!-- Filter Sidebar -->
        <aside class="filter-sidebar">
            <div class="filter-title">🔍 Filter Buku</div>

            <!-- Search -->
            <div class="filter-section">
                <h4>Pencarian</h4>
                <form action="{{ route('customer.index') }}" method="GET">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Judul / penulis..."
                        style="width:100%;padding:9px 12px;border:1.5px solid var(--border);border-radius:8px;font-family:'DM Sans',sans-serif;font-size:13px;outline:none;margin-bottom:8px;">
                    <button type="submit" style="width:100%;padding:9px;background:var(--primary);color:#fff;border:none;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;font-family:'DM Sans',sans-serif;">
                        <i class="fas fa-search"></i> Cari
                    </button>
                </form>
            </div>

            <!-- Categories -->
            <div class="filter-section">
                <h4>Kategori</h4>
                <a href="{{ route('customer.index') }}{{ request('search') ? '?search='.request('search') : '' }}"
                   class="cat-filter-item {{ !request('category') ? 'active' : '' }}">
                    📚 Semua Buku <span class="count">{{ \App\Models\Product::where('is_active',true)->count() }}</span>
                </a>
                @foreach($categories as $cat)
                <a href="{{ route('customer.index') }}?category={{ $cat->slug }}{{ request('search') ? '&search='.request('search') : '' }}"
                   class="cat-filter-item {{ request('category') == $cat->slug ? 'active' : '' }}">
                    {{ $cat->icon }} {{ $cat->name }}
                    <span class="count">{{ $cat->products()->where('is_active',true)->count() }}</span>
                </a>
                @endforeach
            </div>
        </aside>

        <!-- Products Main -->
        <div class="shop-main">
            <div class="shop-topbar">
                <div>
                    <h2>
                        @if(request('category'))
                            {{ $categories->firstWhere('slug', request('category'))?->icon }}
                            {{ $categories->firstWhere('slug', request('category'))?->name ?? 'Kategori' }}
                        @elseif(request('search'))
                            Hasil: "{{ request('search') }}"
                        @else
                            Semua Koleksi Buku
                        @endif
                    </h2>
                    <div class="result-count">Menampilkan {{ $products->total() }} buku</div>
                </div>
                @if(request('search') || request('category'))
                <a href="{{ route('customer.index') }}" style="font-size:13px;color:var(--accent);">
                    <i class="fas fa-times"></i> Reset Filter
                </a>
                @endif
            </div>

            @if($products->isEmpty())
            <div class="no-products">
                <div class="icon">📭</div>
                <h3 style="font-family:'Playfair Display',serif;font-size:20px;margin-bottom:8px;">Buku tidak ditemukan</h3>
                <p>Coba kata kunci lain atau lihat semua koleksi</p>
                <a href="{{ route('customer.index') }}" style="display:inline-block;margin-top:16px;padding:10px 24px;background:var(--primary);color:#fff;border-radius:8px;font-size:13px;font-weight:600;">
                    Lihat Semua Buku
                </a>
            </div>
            @else
            <div class="book-grid">
                @foreach($products as $book)
                @php
                    $gradients = [
                        'linear-gradient(160deg,#0d3349 0%,#1e6091 100%)',
                        'linear-gradient(160deg,#2d1b4e 0%,#7b2d8b 100%)',
                        'linear-gradient(160deg,#0a3d1f 0%,#1e8449 100%)',
                        'linear-gradient(160deg,#4a1500 0%,#c0392b 100%)',
                        'linear-gradient(160deg,#1a1100 0%,#b8860b 100%)',
                        'linear-gradient(160deg,#001a33 0%,#0066cc 100%)',
                    ];
                    $grad = $gradients[$book->id % count($gradients)];
                @endphp
                <div class="book-card">
                    <a href="{{ route('customer.show', $book->slug) }}" style="display:block;">
                        <div class="book-cover-placeholder">
                            @if($book->cover_image)
                                <img src="{{ url('storage/'.$book->cover_image) }}" alt="{{ $book->title }}" onerror="this.style.display='none';this.parentElement.innerHTML+='<div class=\'book-cover-fake\' style=\'background: ' + this.dataset.grad + '\"><div class=\'bi\'>📖</div><div class=\'bt\'>' + this.alt.substring(0, 40) + '</div></div>';">
                            @else
                                <div class="book-cover-fake" style="background: {{ $grad }}">
                                    <div class="bi">📖</div>
                                    <div class="bt">{{ Str::limit($book->title, 40) }}</div>
                                </div>
                            @endif
                        </div>
                    </a>
                    <div class="book-info">
                        <div class="book-cat">{{ $book->category->name }}</div>
                        <a href="{{ route('customer.show', $book->slug) }}">
                            <div class="book-title">{{ $book->title }}</div>
                        </a>
                        <div class="book-author">{{ $book->author }}</div>
                        <div class="book-footer">
                            <div class="book-price">{{ $book->formatted_price }}</div>
                            @if($book->stock > 5)
                                <span class="stock-ok">✓ Ada</span>
                            @elseif($book->stock > 0)
                                <span class="stock-low">Sisa {{ $book->stock }}</span>
                            @else
                                <span class="stock-out">Habis</span>
                            @endif
                        </div>
                    </div>
                    @if($book->stock > 0)
                    @auth
                    <form method="POST" action="{{ route('customer.cart.add', $book->id) }}">
                        @csrf
                        <input type="hidden" name="quantity" value="1">
                        <button class="add-cart-btn"><i class="fas fa-cart-plus"></i> Tambah ke Keranjang</button>
                    </form>
                    @else
                    <a href="{{ route('login') }}" class="add-cart-btn" style="display:flex;text-align:center;">
                        <i class="fas fa-sign-in-alt"></i> Login untuk Beli
                    </a>
                    @endauth
                    @else
                    <div class="add-cart-btn" style="background:#ccc;cursor:default;">Stok Habis</div>
                    @endif
                </div>
                @endforeach
            </div>

            <div style="margin-top:32px;">{{ $products->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
