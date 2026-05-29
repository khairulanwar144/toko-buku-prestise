<?php $__env->startSection('title', $product->title . ' – Toko Buku Prestise'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .detail-layout { display: grid; grid-template-columns: 320px 1fr; gap: 48px; padding: 48px 0; }
    .book-visual {
        position: sticky; top: 90px; height: fit-content;
    }
    .book-cover-large {
        width: 100%; border-radius: 12px; overflow: hidden;
        box-shadow: 0 20px 60px rgba(0,0,0,.2);
        aspect-ratio: 2/3;
        display: flex; flex-direction: column; align-items: center; justify-content: center;
    }
    .book-cover-large img { width: 100%; height: 100%; object-fit: cover; }
    .book-cover-large-fake {
        width: 100%; height: 100%;
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        gap: 12px; padding: 24px;
    }
    .book-actions { margin-top: 24px; display: flex; flex-direction: column; gap: 12px; }
    .qty-wrap { display: flex; align-items: center; gap: 12px; }
    .qty-btn { width: 36px; height: 36px; border-radius: 8px; border: 1.5px solid var(--border); background: #fff; cursor: pointer; font-size: 18px; display: flex; align-items: center; justify-content: center; transition: all .2s; }
    .qty-btn:hover { border-color: var(--primary); color: var(--primary); }
    .qty-input { width: 60px; text-align: center; padding: 8px; border: 1.5px solid var(--border); border-radius: 8px; font-size: 16px; font-weight: 600; font-family: 'DM Sans', sans-serif; }
    .btn-add-cart { width: 100%; padding: 14px; background: var(--primary); color: #fff; border: none; border-radius: 10px; font-size: 15px; font-weight: 700; cursor: pointer; font-family: 'DM Sans', sans-serif; transition: background .2s; display: flex; align-items: center; justify-content: center; gap: 10px; }
    .btn-add-cart:hover { background: #152e48; }
    .btn-buy-now { width: 100%; padding: 14px; background: var(--accent); color: #fff; border: none; border-radius: 10px; font-size: 15px; font-weight: 700; cursor: pointer; font-family: 'DM Sans', sans-serif; transition: background .2s; display: flex; align-items: center; justify-content: center; gap: 10px; }
    .btn-buy-now:hover { background: #a82e20; }

    .book-detail-meta {
        background: #fff; border-radius: 12px; padding: 24px;
        box-shadow: 0 2px 10px rgba(0,0,0,.06); margin-bottom: 24px;
    }
    .meta-table { width: 100%; }
    .meta-table tr td { padding: 8px 0; font-size: 14px; border-bottom: 1px solid #f0ede8; }
    .meta-table tr:last-child td { border-bottom: none; }
    .meta-table td:first-child { color: var(--muted); width: 40%; }
    .meta-table td:last-child { font-weight: 500; color: var(--dark); }

    .breadcrumb { padding: 16px 0; font-size: 13px; color: var(--muted); display: flex; gap: 8px; align-items: center; }
    .breadcrumb a { color: var(--primary); }
    .breadcrumb span { color: #ccc; }

    .related-section { padding: 48px 0; border-top: 1px solid var(--border); }
    .related-title { font-family: 'Playfair Display', serif; font-size: 22px; color: var(--primary); margin-bottom: 24px; }
    .related-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }

    .badge-stock { display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 20px; font-size: 13px; font-weight: 600; }
    .badge-stock.ok { background: #e8f5e9; color: #2e7d32; }
    .badge-stock.low { background: #fff3e0; color: #e65100; }
    .badge-stock.out { background: #fdecea; color: #b71c1c; }

    @media(max-width:768px){
        .detail-layout{grid-template-columns:1fr;}
        .book-visual{position:static;}
        .related-grid{grid-template-columns:repeat(2,1fr);}
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="<?php echo e(route('home')); ?>">Beranda</a>
        <span>/</span>
        <a href="<?php echo e(route('customer.index')); ?>">Toko</a>
        <span>/</span>
        <a href="<?php echo e(route('customer.index')); ?>?category=<?php echo e($product->category->slug); ?>"><?php echo e($product->category->name); ?></a>
        <span>/</span>
        <span style="color:var(--dark);"><?php echo e(Str::limit($product->title, 40)); ?></span>
    </div>

    <div class="detail-layout">
        <!-- Left: Cover -->
        <div class="book-visual">
            <?php
                $gradients = [
                    'linear-gradient(160deg,#0d3349 0%,#1e6091 100%)',
                    'linear-gradient(160deg,#2d1b4e 0%,#7b2d8b 100%)',
                    'linear-gradient(160deg,#0a3d1f 0%,#1e8449 100%)',
                    'linear-gradient(160deg,#4a1500 0%,#c0392b 100%)',
                    'linear-gradient(160deg,#1a1100 0%,#b8860b 100%)',
                    'linear-gradient(160deg,#001a33 0%,#0066cc 100%)',
                ];
                $grad = $gradients[$product->id % count($gradients)];
            ?>
            <div class="book-cover-large">
                <?php if($product->cover_image): ?>
                    <img src="<?php echo e(url('storage/'.$product->cover_image)); ?>" alt="<?php echo e($product->title); ?>" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                    <div class="book-cover-large-fake" style="background: <?php echo e($grad); ?>; display:none;">
                        <div style="font-size:56px;">📖</div>
                        <div style="font-family:'Playfair Display',serif;font-size:16px;color:#fff;text-align:center;line-height:1.5;"><?php echo e($product->title); ?></div>
                        <div style="font-size:13px;color:rgba(255,255,255,.7);text-align:center;"><?php echo e($product->author); ?></div>
                    </div>
                <?php else: ?>
                    <div class="book-cover-large-fake" style="background: <?php echo e($grad); ?>">
                        <div style="font-size:56px;">📖</div>
                        <div style="font-family:'Playfair Display',serif;font-size:16px;color:#fff;text-align:center;line-height:1.5;"><?php echo e($product->title); ?></div>
                        <div style="font-size:13px;color:rgba(255,255,255,.7);text-align:center;"><?php echo e($product->author); ?></div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Stock -->
            <div style="margin-top:20px;text-align:center;">
                <?php if($product->stock > 5): ?>
                    <span class="badge-stock ok"><i class="fas fa-check-circle"></i> Stok Tersedia (<?php echo e($product->stock); ?> buku)</span>
                <?php elseif($product->stock > 0): ?>
                    <span class="badge-stock low"><i class="fas fa-exclamation-triangle"></i> Stok Terbatas (sisa <?php echo e($product->stock); ?>)</span>
                <?php else: ?>
                    <span class="badge-stock out"><i class="fas fa-times-circle"></i> Stok Habis</span>
                <?php endif; ?>
            </div>

            <!-- Actions -->
            <?php if($product->stock > 0): ?>
            <?php if(auth()->guard()->check()): ?>
            <div class="book-actions">
                <div class="qty-wrap">
                    <label style="font-size:13px;font-weight:600;color:var(--muted);">Jumlah:</label>
                    <button class="qty-btn" onclick="changeQty(-1)">−</button>
                    <input type="number" class="qty-input" id="qtyInput" value="1" min="1" max="<?php echo e($product->stock); ?>">
                    <button class="qty-btn" onclick="changeQty(1)">+</button>
                </div>
                <form method="POST" action="<?php echo e(route('customer.cart.add', $product->id)); ?>" id="addCartForm">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="quantity" id="cartQty" value="1">
                    <button type="submit" class="btn-add-cart">
                        <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                    </button>
                </form>
                <a href="<?php echo e(route('customer.cart')); ?>" class="btn-buy-now" style="text-decoration:none;">
                    <i class="fas fa-bolt"></i> Lihat Keranjang
                </a>
            </div>
            <?php else: ?>
            <div class="book-actions">
                <a href="<?php echo e(route('login')); ?>" class="btn-add-cart" style="text-decoration:none;">
                    <i class="fas fa-sign-in-alt"></i> Login untuk Membeli
                </a>
            </div>
            <?php endif; ?>
            <?php else: ?>
            <div class="book-actions">
                <button class="btn-add-cart" disabled style="background:#ccc;cursor:not-allowed;">Stok Habis</button>
            </div>
            <?php endif; ?>
        </div>

        <!-- Right: Info -->
        <div>
            <div style="margin-bottom:8px;">
                <span style="font-size:11px;text-transform:uppercase;letter-spacing:2px;color:var(--accent);font-weight:600;"><?php echo e($product->category->name); ?></span>
            </div>
            <h1 style="font-family:'Playfair Display',serif;font-size:32px;color:var(--dark);line-height:1.25;margin-bottom:8px;">
                <?php echo e($product->title); ?>

            </h1>
            <p style="font-size:16px;color:var(--muted);margin-bottom:20px;">oleh <strong style="color:var(--dark);"><?php echo e($product->author); ?></strong></p>

            <div style="font-family:'Playfair Display',serif;font-size:36px;color:var(--accent);font-weight:700;margin-bottom:24px;">
                <?php echo e($product->formatted_price); ?>

            </div>

            <?php if($product->description): ?>
            <div style="background:#fdf8f0;border-left:3px solid var(--gold);padding:20px;border-radius:0 10px 10px 0;margin-bottom:28px;">
                <h3 style="font-family:'Playfair Display',serif;font-size:16px;color:var(--primary);margin-bottom:10px;">Sinopsis</h3>
                <p style="font-size:14px;color:var(--dark);line-height:1.8;"><?php echo e($product->description); ?></p>
            </div>
            <?php endif; ?>

            <!-- Meta info -->
            <div class="book-detail-meta">
                <h3 style="font-family:'Playfair Display',serif;font-size:16px;color:var(--primary);margin-bottom:16px;">Informasi Buku</h3>
                <table class="meta-table">
                    <tr><td>Penerbit</td><td><?php echo e($product->publisher); ?></td></tr>
                    <?php if($product->year): ?><tr><td>Tahun Terbit</td><td><?php echo e($product->year); ?></td></tr><?php endif; ?>
                    <?php if($product->isbn): ?><tr><td>ISBN</td><td><?php echo e($product->isbn); ?></td></tr><?php endif; ?>
                    <?php if($product->pages): ?><tr><td>Jumlah Halaman</td><td><?php echo e(number_format($product->pages)); ?> halaman</td></tr><?php endif; ?>
                    <tr><td>Kategori</td><td><?php echo e($product->category->name); ?></td></tr>
                    <tr><td>Berat</td><td>~<?php echo e(number_format(($product->pages ?? 200) * 1.2)); ?> gram</td></tr>
                </table>
            </div>

            <!-- Shipping info -->
            <div style="background:#fff;border-radius:12px;padding:20px;box-shadow:0 2px 10px rgba(0,0,0,.06);">
                <h3 style="font-family:'Playfair Display',serif;font-size:16px;color:var(--primary);margin-bottom:16px;">Info Pengiriman & Pembayaran</h3>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div style="display:flex;gap:12px;align-items:center;">
                        <span style="font-size:24px;">🚚</span>
                        <div><div style="font-size:13px;font-weight:600;">Pengiriman Cepat</div><div style="font-size:11px;color:var(--muted);">JNE, J&T, SiCepat, Pos</div></div>
                    </div>
                    <div style="display:flex;gap:12px;align-items:center;">
                        <span style="font-size:24px;">💳</span>
                        <div><div style="font-size:13px;font-weight:600;">Bayar Mudah</div><div style="font-size:11px;color:var(--muted);">Transfer, COD, E-wallet</div></div>
                    </div>
                    <div style="display:flex;gap:12px;align-items:center;">
                        <span style="font-size:24px;">✅</span>
                        <div><div style="font-size:13px;font-weight:600;">Original</div><div style="font-size:11px;color:var(--muted);">Garansi keaslian buku</div></div>
                    </div>
                    <div style="display:flex;gap:12px;align-items:center;">
                        <span style="font-size:24px;">📦</span>
                        <div><div style="font-size:13px;font-weight:600;">Dikemas Rapi</div><div style="font-size:11px;color:var(--muted);">Bubble wrap & kardus</div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Books -->
    <?php if($related->count()): ?>
    <div class="related-section">
        <div class="related-title">📚 Buku Terkait</div>
        <div class="related-grid">
            <?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $grad2 = $gradients[$rel->id % count($gradients)]; ?>
            <a href="<?php echo e(route('customer.show', $rel->slug)); ?>" style="display:block;background:#fff;border-radius:10px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,.06);transition:transform .2s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="aspect-ratio:2/3;background:<?php echo e($grad2); ?>;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;padding:16px;">
                    <div style="font-size:28px;">📖</div>
                    <div style="font-family:'Playfair Display',serif;font-size:11px;color:#fff;text-align:center;line-height:1.4;"><?php echo e(Str::limit($rel->title,35)); ?></div>
                </div>
                <div style="padding:12px;">
                    <div style="font-family:'Playfair Display',serif;font-size:13px;color:var(--dark);margin-bottom:4px;"><?php echo e(Str::limit($rel->title,30)); ?></div>
                    <div style="font-size:11px;color:var(--muted);margin-bottom:8px;"><?php echo e($rel->author); ?></div>
                    <div style="font-family:'Playfair Display',serif;font-size:15px;color:var(--accent);font-weight:700;"><?php echo e($rel->formatted_price); ?></div>
                </div>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function changeQty(delta) {
    const input = document.getElementById('qtyInput');
    const max = parseInt(input.max);
    let val = parseInt(input.value) + delta;
    if (val < 1) val = 1;
    if (val > max) val = max;
    input.value = val;
    document.getElementById('cartQty').value = val;
}
document.getElementById('qtyInput')?.addEventListener('change', function() {
    document.getElementById('cartQty').value = this.value;
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\lenovo\Downloads\toko-buku-prestise\resources\views/customer/product-detail.blade.php ENDPATH**/ ?>