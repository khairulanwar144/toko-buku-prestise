<?php $__env->startSection('title', 'Keranjang Belanja – Toko Buku Prestise'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .cart-layout { display: grid; grid-template-columns: 1fr 340px; gap: 32px; padding: 40px 0; }
    .cart-items-card { background: #fff; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,.06); overflow: hidden; }
    .cart-header { padding: 20px 24px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
    .cart-header h2 { font-family: 'Playfair Display', serif; font-size: 20px; color: var(--primary); }
    .cart-item { display: grid; grid-template-columns: 80px 1fr auto; gap: 16px; padding: 20px 24px; border-bottom: 1px solid var(--border); align-items: center; }
    .cart-item:last-child { border-bottom: none; }
    .cart-book-cover { width: 80px; height: 110px; border-radius: 6px; overflow: hidden; }
    .cart-book-cover img { width: 100%; height: 100%; object-fit: cover; }
    .cart-book-fake { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-size: 28px; }
    .cart-book-info {}
    .cart-book-title { font-family: 'Playfair Display', serif; font-size: 16px; color: var(--dark); margin-bottom: 4px; }
    .cart-book-author { font-size: 13px; color: var(--muted); margin-bottom: 8px; }
    .cart-book-price { font-family: 'Playfair Display', serif; font-size: 18px; color: var(--accent); font-weight: 700; }
    .cart-book-subtotal { font-size: 12px; color: var(--muted); margin-top: 2px; }
    .cart-actions { display: flex; flex-direction: column; align-items: flex-end; gap: 10px; }
    .qty-ctrl { display: flex; align-items: center; gap: 6px; }
    .qty-ctrl button { width: 28px; height: 28px; border-radius: 6px; border: 1.5px solid var(--border); background: #fff; cursor: pointer; font-size: 14px; transition: all .2s; }
    .qty-ctrl button:hover { border-color: var(--primary); color: var(--primary); }
    .qty-ctrl input { width: 44px; text-align: center; padding: 5px; border: 1.5px solid var(--border); border-radius: 6px; font-size: 14px; font-family: 'DM Sans', sans-serif; }
    .remove-btn { background: none; border: none; color: var(--accent); font-size: 13px; cursor: pointer; display: flex; align-items: center; gap: 4px; }
    .remove-btn:hover { text-decoration: underline; }

    .summary-card { background: #fff; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,.06); padding: 24px; height: fit-content; position: sticky; top: 90px; }
    .summary-title { font-family: 'Playfair Display', serif; font-size: 18px; color: var(--primary); margin-bottom: 20px; }
    .summary-row { display: flex; justify-content: space-between; font-size: 14px; padding: 8px 0; border-bottom: 1px solid #f0ede8; }
    .summary-row:last-of-type { border-bottom: none; }
    .summary-total { display: flex; justify-content: space-between; font-size: 18px; font-weight: 700; padding: 14px 0 0; border-top: 2px solid var(--border); margin-top: 8px; }
    .summary-total span:last-child { font-family: 'Playfair Display', serif; color: var(--accent); }
    .btn-checkout { width: 100%; padding: 15px; background: var(--accent); color: #fff; border: none; border-radius: 10px; font-size: 16px; font-weight: 700; cursor: pointer; font-family: 'DM Sans', sans-serif; transition: background .2s; margin-top: 20px; display: flex; align-items: center; justify-content: center; gap: 10px; text-decoration: none; }
    .btn-checkout:hover { background: #a82e20; }
    .empty-cart { text-align: center; padding: 80px 40px; }
    .empty-cart .icon { font-size: 64px; margin-bottom: 20px; }
    @media(max-width:768px){.cart-layout{grid-template-columns:1fr;}.cart-item{grid-template-columns:70px 1fr;}.cart-actions{grid-column:span 2;flex-direction:row;justify-content:space-between;}}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <div style="padding:16px 0;font-size:13px;color:var(--muted);">
        <a href="<?php echo e(route('home')); ?>" style="color:var(--primary);">Beranda</a> /
        <a href="<?php echo e(route('customer.index')); ?>" style="color:var(--primary);">Toko</a> /
        <span>Keranjang</span>
    </div>

    <?php if($cartItems->isEmpty()): ?>
    <div class="empty-cart" style="background:#fff;border-radius:12px;box-shadow:0 2px 10px rgba(0,0,0,.06);">
        <div class="icon">🛒</div>
        <h2 style="font-family:'Playfair Display',serif;font-size:24px;color:var(--primary);margin-bottom:10px;">Keranjang Masih Kosong</h2>
        <p style="color:var(--muted);font-size:14px;margin-bottom:24px;">Yuk temukan buku menarik dan tambahkan ke keranjang!</p>
        <a href="<?php echo e(route('customer.index')); ?>" class="btn btn-primary" style="display:inline-flex;align-items:center;gap:8px;padding:12px 28px;">
            <i class="fas fa-book"></i> Jelajahi Koleksi Buku
        </a>
    </div>
    <?php else: ?>
    <div class="cart-layout">
        <!-- Cart Items -->
        <div>
            <div class="cart-items-card">
                <div class="cart-header">
                    <h2><i class="fas fa-shopping-cart"></i> Keranjang Belanja</h2>
                    <span style="font-size:13px;color:var(--muted);"><?php echo e($cartItems->count()); ?> item</span>
                </div>

                <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $gradients = ['linear-gradient(160deg,#0d3349,#1e6091)','linear-gradient(160deg,#2d1b4e,#7b2d8b)','linear-gradient(160deg,#0a3d1f,#1e8449)','linear-gradient(160deg,#4a1500,#c0392b)','linear-gradient(160deg,#1a1100,#b8860b)'];
                    $grad = $gradients[$item->product->id % count($gradients)];
                ?>
                <div class="cart-item">
                    <div class="cart-book-cover">
                        <?php if($item->product->cover_image): ?>
                            <img src="<?php echo e(url('storage/'.$item->product->cover_image)); ?>" alt="" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                            <div class="cart-book-fake" style="background:<?php echo e($grad); ?>;border-radius:6px;display:none;">📖</div>
                        <?php else: ?>
                            <div class="cart-book-fake" style="background:<?php echo e($grad); ?>;border-radius:6px;">📖</div>
                        <?php endif; ?>
                    </div>
                    <div class="cart-book-info">
                        <a href="<?php echo e(route('customer.show', $item->product->slug)); ?>">
                            <div class="cart-book-title"><?php echo e($item->product->title); ?></div>
                        </a>
                        <div class="cart-book-author"><?php echo e($item->product->author); ?></div>
                        <div class="cart-book-price"><?php echo e($item->product->formatted_price); ?></div>
                        <div class="cart-book-subtotal">Subtotal: Rp <?php echo e(number_format($item->subtotal, 0, ',', '.')); ?></div>
                    </div>
                    <div class="cart-actions">
                        <!-- Qty Update -->
                        <form method="POST" action="<?php echo e(route('customer.cart.update', $item->id)); ?>" style="display:flex;align-items:center;gap:6px;">
                            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                            <div class="qty-ctrl">
                                <button type="button" onclick="changeQty(this,-1)">−</button>
                                <input type="number" name="quantity" value="<?php echo e($item->quantity); ?>" min="1" max="<?php echo e($item->product->stock); ?>" class="qty-field" onchange="this.form.submit()">
                                <button type="button" onclick="changeQty(this,1)">+</button>
                            </div>
                            <button type="submit" style="display:none" class="auto-submit"></button>
                        </form>
                        <!-- Remove -->
                        <form method="POST" action="<?php echo e(route('customer.cart.remove', $item->id)); ?>" onsubmit="return confirm('Hapus dari keranjang?')">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button class="remove-btn" type="submit"><i class="fas fa-trash-alt"></i> Hapus</button>
                        </form>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div style="margin-top:16px;">
                <a href="<?php echo e(route('customer.index')); ?>" style="display:inline-flex;align-items:center;gap:8px;color:var(--primary);font-size:14px;font-weight:600;">
                    <i class="fas fa-arrow-left"></i> Lanjutkan Belanja
                </a>
            </div>
        </div>

        <!-- Summary -->
        <div class="summary-card">
            <div class="summary-title">📋 Ringkasan Pesanan</div>
            <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="summary-row">
                <span><?php echo e(Str::limit($item->product->title, 20)); ?> ×<?php echo e($item->quantity); ?></span>
                <span>Rp <?php echo e(number_format($item->subtotal, 0, ',', '.')); ?></span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div class="summary-total">
                <span>Subtotal</span>
                <span>Rp <?php echo e(number_format($subtotal, 0, ',', '.')); ?></span>
            </div>
            <p style="font-size:12px;color:var(--muted);margin-top:10px;">* Ongkos kirim dihitung saat checkout</p>
            <a href="<?php echo e(route('customer.checkout')); ?>" class="btn-checkout">
                <i class="fas fa-credit-card"></i> Lanjut ke Checkout
            </a>
            <div style="display:flex;gap:8px;justify-content:center;margin-top:16px;">
                <span style="font-size:12px;color:var(--muted);">🔒 Transaksi aman & terenkripsi</span>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function changeQty(btn, delta) {
    const form = btn.closest('form');
    const input = form.querySelector('.qty-field');
    const max = parseInt(input.max);
    let val = parseInt(input.value) + delta;
    if (val < 1) val = 1;
    if (val > max) val = max;
    input.value = val;
    form.submit();
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\lenovo\Downloads\toko-buku-prestise\resources\views/customer/cart.blade.php ENDPATH**/ ?>