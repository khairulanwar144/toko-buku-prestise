<?php $__env->startSection('title', 'Checkout – Toko Buku Prestise'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .checkout-layout { display: grid; grid-template-columns: 1fr 380px; gap: 32px; padding: 40px 0; }
    .checkout-card { background: #fff; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,.06); overflow: hidden; margin-bottom: 24px; }
    .checkout-card-header { padding: 18px 24px; border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: 12px; }
    .checkout-card-header .step-num { width: 28px; height: 28px; background: var(--primary); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 700; }
    .checkout-card-header h3 { font-family: 'Playfair Display', serif; font-size: 17px; color: var(--primary); }
    .checkout-body { padding: 24px; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .form-group { margin-bottom: 16px; }
    .form-label { display: block; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; color: var(--muted); margin-bottom: 6px; }
    .form-control { width: 100%; padding: 11px 14px; border: 1.5px solid var(--border); border-radius: 8px; font-family: 'DM Sans', sans-serif; font-size: 14px; color: var(--dark); outline: none; transition: border-color .2s; }
    .form-control:focus { border-color: var(--primary); }
    textarea.form-control { resize: vertical; }

    /* Payment & Shipping options */
    .option-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }
    .option-label { cursor: pointer; }
    .option-label input { display: none; }
    .option-card {
        border: 2px solid var(--border); border-radius: 10px; padding: 14px 12px;
        text-align: center; transition: all .2s; background: #fff;
    }
    .option-label input:checked + .option-card {
        border-color: var(--primary); background: #f0f4f8;
    }
    .option-card .opt-icon { font-size: 24px; margin-bottom: 6px; }
    .option-card .opt-name { font-size: 13px; font-weight: 600; color: var(--dark); }
    .option-card .opt-desc { font-size: 11px; color: var(--muted); margin-top: 2px; }

    /* Order Summary */
    .summary-card { background: #fff; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,.06); padding: 24px; position: sticky; top: 90px; }
    .summary-title { font-family: 'Playfair Display', serif; font-size: 18px; color: var(--primary); margin-bottom: 20px; }
    .order-item { display: flex; justify-content: space-between; gap: 12px; padding: 10px 0; border-bottom: 1px solid #f0ede8; font-size: 13px; }
    .order-item:last-child { border-bottom: none; }
    .order-item .item-name { color: var(--dark); flex: 1; }
    .order-item .item-price { color: var(--muted); white-space: nowrap; }
    .cost-row { display: flex; justify-content: space-between; font-size: 14px; padding: 8px 0; }
    .grand-total { display: flex; justify-content: space-between; font-size: 20px; font-weight: 700; padding-top: 14px; border-top: 2px solid var(--border); margin-top: 8px; }
    .grand-total span:last-child { font-family: 'Playfair Display', serif; color: var(--accent); }
    .btn-place-order { width: 100%; padding: 15px; background: var(--accent); color: #fff; border: none; border-radius: 10px; font-size: 16px; font-weight: 700; cursor: pointer; font-family: 'DM Sans', sans-serif; transition: background .2s; margin-top: 20px; display: flex; align-items: center; justify-content: center; gap: 10px; }
    .btn-place-order:hover { background: #a82e20; }

    @media(max-width:768px){.checkout-layout{grid-template-columns:1fr;}.form-row{grid-template-columns:1fr;}.option-grid{grid-template-columns:1fr 1fr;}}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <div style="padding:16px 0;font-size:13px;color:var(--muted);">
        <a href="<?php echo e(route('home')); ?>" style="color:var(--primary);">Beranda</a> /
        <a href="<?php echo e(route('customer.cart')); ?>" style="color:var(--primary);">Keranjang</a> /
        <span>Checkout</span>
    </div>

    <form method="POST" action="<?php echo e(route('customer.checkout.process')); ?>">
    <?php echo csrf_field(); ?>
    <div class="checkout-layout">
        <!-- Left Column -->
        <div>
            <!-- Shipping Address -->
            <div class="checkout-card">
                <div class="checkout-card-header">
                    <div class="step-num">1</div>
                    <h3>Alamat Pengiriman</h3>
                </div>
                <div class="checkout-body">
                    <div style="background:#f0f4f8;border-radius:8px;padding:14px;margin-bottom:16px;font-size:13px;">
                        <strong><?php echo e(auth()->user()->name); ?></strong> | <?php echo e(auth()->user()->phone ?? 'Belum ada telepon'); ?>

                    </div>
                    <div class="form-group">
                        <label class="form-label">Alamat Lengkap *</label>
                        <textarea name="shipping_address" class="form-control" rows="3" required
                            placeholder="Jl. Nama Jalan No. xx, Kelurahan, Kecamatan, Kota, Provinsi, Kode Pos"><?php echo e(auth()->user()->address); ?></textarea>
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Catatan untuk Penjual</label>
                        <input type="text" name="notes" class="form-control" placeholder="Contoh: Tolong dibungkus rapi, jangan dilipat">
                    </div>
                </div>
            </div>

            <!-- Shipping Method -->
            <div class="checkout-card">
                <div class="checkout-card-header">
                    <div class="step-num">2</div>
                    <h3>Metode Pengiriman</h3>
                </div>
                <div class="checkout-body">
                    <div class="option-grid" style="grid-template-columns:repeat(4,1fr);">
                        <label class="option-label">
                            <input type="radio" name="shipping_method" value="jne" checked onchange="updateShipping(15000)">
                            <div class="option-card">
                                <div class="opt-icon">📦</div>
                                <div class="opt-name">JNE</div>
                                <div class="opt-desc">Rp 15.000</div>
                            </div>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="shipping_method" value="jnt" onchange="updateShipping(12000)">
                            <div class="option-card">
                                <div class="opt-icon">🚛</div>
                                <div class="opt-name">J&T</div>
                                <div class="opt-desc">Rp 12.000</div>
                            </div>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="shipping_method" value="sicepat" onchange="updateShipping(13000)">
                            <div class="option-card">
                                <div class="opt-icon">⚡</div>
                                <div class="opt-name">SiCepat</div>
                                <div class="opt-desc">Rp 13.000</div>
                            </div>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="shipping_method" value="pos_indonesia" onchange="updateShipping(10000)">
                            <div class="option-card">
                                <div class="opt-icon">🏪</div>
                                <div class="opt-name">Pos Ind.</div>
                                <div class="opt-desc">Rp 10.000</div>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Payment Method -->
            <div class="checkout-card">
                <div class="checkout-card-header">
                    <div class="step-num">3</div>
                    <h3>Metode Pembayaran</h3>
                </div>
                <div class="checkout-body">
                    <div class="option-grid">
                        <label class="option-label">
                            <input type="radio" name="payment_method" value="transfer_bank" checked>
                            <div class="option-card">
                                <div class="opt-icon">🏦</div>
                                <div class="opt-name">Transfer Bank</div>
                                <div class="opt-desc">BCA, Mandiri, BNI</div>
                            </div>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="payment_method" value="cod">
                            <div class="option-card">
                                <div class="opt-icon">💵</div>
                                <div class="opt-name">COD</div>
                                <div class="opt-desc">Bayar di tempat</div>
                            </div>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="payment_method" value="dompet_digital">
                            <div class="option-card">
                                <div class="opt-icon">📱</div>
                                <div class="opt-name">E-Wallet</div>
                                <div class="opt-desc">GoPay, OVO, Dana</div>
                            </div>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Order Summary -->
        <div>
            <div class="summary-card">
                <div class="summary-title">🧾 Ringkasan Pesanan</div>
                <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="order-item">
                    <div class="item-name">
                        <div style="font-weight:600;color:var(--dark);"><?php echo e(Str::limit($item->product->title, 25)); ?></div>
                        <div style="font-size:11px;color:var(--muted);"><?php echo e($item->product->author); ?> × <?php echo e($item->quantity); ?></div>
                    </div>
                    <div class="item-price">Rp <?php echo e(number_format($item->subtotal, 0, ',', '.')); ?></div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <div style="margin-top:16px;padding-top:8px;border-top:1px solid var(--border);">
                    <div class="cost-row">
                        <span>Subtotal Produk</span>
                        <span>Rp <?php echo e(number_format($subtotal, 0, ',', '.')); ?></span>
                    </div>
                    <div class="cost-row">
                        <span>Ongkos Kirim</span>
                        <span id="shippingCost">Rp 15.000</span>
                    </div>
                </div>
                <div class="grand-total">
                    <span>Total</span>
                    <span id="grandTotal">Rp <?php echo e(number_format($subtotal + 15000, 0, ',', '.')); ?></span>
                </div>

                <button type="submit" class="btn-place-order">
                    <i class="fas fa-shopping-bag"></i> Buat Pesanan
                </button>
                <div style="text-align:center;margin-top:12px;font-size:12px;color:var(--muted);">
                    🔒 Pembelian Anda dilindungi & aman
                </div>
            </div>
        </div>
    </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
const subtotal = <?php echo e($subtotal); ?>;

function updateShipping(cost) {
    const fmt = new Intl.NumberFormat('id-ID');
    document.getElementById('shippingCost').textContent = 'Rp ' + fmt.format(cost);
    document.getElementById('grandTotal').textContent = 'Rp ' + fmt.format(subtotal + cost);
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\lenovo\Downloads\toko-buku-prestise\resources\views/customer/checkout.blade.php ENDPATH**/ ?>