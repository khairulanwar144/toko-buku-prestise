<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice <?php echo e($transaction->invoice_number); ?> – Toko Buku Prestise</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Source+Serif+4:wght@400;600&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #1a3c5e; --accent: #c8392b; --gold: #d4a843; --dark: #0f1e2d; --muted: #6b7a8d; --border: #e2ddd6; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'DM Sans', sans-serif; background: #f0ede8; min-height: 100vh; padding: 40px; }
        .no-print { display: flex; gap: 12px; justify-content: center; margin-bottom: 32px; }
        .btn { padding: 12px 28px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; border: none; font-family: 'DM Sans', sans-serif; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; }
        .btn-print { background: var(--primary); color: #fff; }
        .btn-back { background: #fff; color: var(--dark); border: 1.5px solid var(--border); }

        .invoice-paper {
            max-width: 800px; margin: 0 auto; background: #fff;
            border-radius: 4px; box-shadow: 0 8px 40px rgba(0,0,0,.12);
            overflow: hidden;
        }
        /* Header */
        .invoice-header {
            background: var(--primary); padding: 40px 48px;
            display: flex; justify-content: space-between; align-items: flex-start;
        }
        .invoice-brand .brand-name {
            font-family: 'Playfair Display', serif; color: #fff; font-size: 26px; font-weight: 900;
        }
        .invoice-brand .brand-sub { color: var(--gold); font-size: 11px; letter-spacing: 2px; text-transform: uppercase; margin-top: 4px; }
        .invoice-brand .brand-addr { color: rgba(255,255,255,.6); font-size: 12px; margin-top: 12px; line-height: 1.7; }
        .invoice-meta { text-align: right; }
        .invoice-meta .inv-label { color: rgba(255,255,255,.5); font-size: 11px; letter-spacing: 1px; text-transform: uppercase; }
        .invoice-meta .inv-number { font-family: 'Playfair Display', serif; color: var(--gold); font-size: 20px; font-weight: 700; margin-bottom: 16px; }
        .invoice-meta .inv-dates { color: rgba(255,255,255,.7); font-size: 12px; line-height: 1.8; }

        /* Status ribbon */
        .status-ribbon {
            padding: 12px 48px;
            font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 2px;
            display: flex; align-items: center; gap: 8px;
        }
        .status-pending   { background: #fff3e0; color: #e65100; }
        .status-confirmed { background: #e3f2fd; color: #1565c0; }
        .status-shipped   { background: #e8eaf6; color: #283593; }
        .status-delivered { background: #e8f5e9; color: #2e7d32; }
        .status-cancelled { background: #fdecea; color: #b71c1c; }

        /* Body */
        .invoice-body { padding: 40px 48px; }

        /* Billing & Shipping */
        .info-cols { display: grid; grid-template-columns: 1fr 1fr; gap: 32px; margin-bottom: 36px; }
        .info-block h4 { font-size: 11px; text-transform: uppercase; letter-spacing: 2px; color: var(--muted); font-weight: 700; margin-bottom: 10px; }
        .info-block p { font-size: 14px; color: var(--dark); line-height: 1.7; }
        .info-block strong { color: var(--dark); }

        /* Items Table */
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 32px; }
        .items-table thead tr { background: var(--primary); }
        .items-table thead th { padding: 12px 16px; color: #fff; font-size: 12px; font-weight: 600; text-align: left; }
        .items-table thead th:last-child { text-align: right; }
        .items-table tbody tr { border-bottom: 1px solid var(--border); }
        .items-table tbody td { padding: 14px 16px; font-size: 13px; vertical-align: top; }
        .items-table tbody td:last-child { text-align: right; font-weight: 600; }
        .item-title { font-weight: 600; color: var(--dark); margin-bottom: 2px; }
        .item-author { font-size: 11px; color: var(--muted); }

        /* Totals */
        .totals-section { display: flex; justify-content: flex-end; margin-bottom: 40px; }
        .totals-table { width: 320px; }
        .totals-table tr td { padding: 8px 0; font-size: 14px; }
        .totals-table tr td:first-child { color: var(--muted); }
        .totals-table tr td:last-child { text-align: right; font-weight: 500; }
        .totals-table .divider td { border-top: 1px solid var(--border); padding-top: 12px; }
        .totals-table .grand-total td { font-size: 18px; font-weight: 700; color: var(--accent); }
        .totals-table .grand-total td:first-child { font-family: 'Playfair Display', serif; }

        /* Payment info */
        .payment-info { background: #fdf8f0; border-left: 3px solid var(--gold); padding: 16px 20px; border-radius: 0 8px 8px 0; margin-bottom: 36px; }
        .payment-info h4 { font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: var(--muted); margin-bottom: 8px; }
        .payment-info p { font-size: 13px; color: var(--dark); }

        /* Footer */
        .invoice-footer {
            background: #fafaf8; border-top: 1px solid var(--border);
            padding: 24px 48px; text-align: center;
        }
        .invoice-footer p { font-size: 12px; color: var(--muted); line-height: 1.7; }
        .invoice-footer .thank-you { font-family: 'Playfair Display', serif; font-size: 18px; color: var(--primary); margin-bottom: 8px; }

        /* Watermark for cancelled */
        .cancelled-watermark {
            position: absolute; top: 50%; left: 50%; transform: translate(-50%,-50%) rotate(-30deg);
            font-size: 100px; font-weight: 900; color: rgba(200,57,43,.08);
            font-family: 'Playfair Display', serif; white-space: nowrap; pointer-events: none;
        }

        @media print {
            body { background: #fff; padding: 0; }
            .no-print { display: none !important; }
            .invoice-paper { box-shadow: none; }
        }
        @media(max-width:600px){
            body{padding:16px;}
            .invoice-header{padding:24px;flex-direction:column;gap:20px;}
            .invoice-meta{text-align:left;}
            .invoice-body{padding:24px;}
            .info-cols{grid-template-columns:1fr;}
        }
    </style>
</head>
<body>

<div class="no-print">
    <button onclick="window.print()" class="btn btn-print">
        🖨️ Cetak Invoice
    </button>
    <?php if(auth()->guard()->check()): ?>
    <?php if(auth()->user()->isAdmin()): ?>
    <a href="<?php echo e(route('admin.transactions')); ?>" class="btn btn-back">← Kembali</a>
    <?php else: ?>
    <a href="<?php echo e(route('customer.profile')); ?>" class="btn btn-back">← Kembali ke Profil</a>
    <?php endif; ?>
    <?php endif; ?>
</div>

<div class="invoice-paper" style="position:relative;">
    <?php if($transaction->status === 'cancelled'): ?>
    <div class="cancelled-watermark">BATAL</div>
    <?php endif; ?>

    <!-- Header -->
    <div class="invoice-header">
        <div class="invoice-brand">
            <div class="brand-name">📚 Toko Buku Prestise</div>
            <div class="brand-sub">Invoice Pembelian</div>
            <div class="brand-addr">
                Jl. Buku Indah No. 1, Cirebon<br>
                Telp: (0231) 123-4567<br>
                info@bukuprestise.com
            </div>
        </div>
        <div class="invoice-meta">
            <div class="inv-label">Invoice</div>
            <div class="inv-number"><?php echo e($transaction->invoice_number); ?></div>
            <div class="inv-dates">
                Tanggal: <?php echo e($transaction->created_at->format('d F Y')); ?><br>
                Pukul: <?php echo e($transaction->created_at->format('H:i')); ?> WIB<br>
                Jatuh tempo: <?php echo e($transaction->created_at->addDays(1)->format('d F Y')); ?>

            </div>
        </div>
    </div>

    <!-- Status -->
    <div class="status-ribbon status-<?php echo e($transaction->status); ?>">
        <span>●</span>
        Status:
        <?php
            $statusLabels = [
                'pending'   => 'Menunggu Pembayaran',
                'confirmed' => 'Pesanan Dikonfirmasi',
                'shipped'   => 'Sedang Dikirim',
                'delivered' => 'Pesanan Selesai',
                'cancelled' => 'Pesanan Dibatalkan',
            ];
        ?>
        <?php echo e($statusLabels[$transaction->status] ?? ucfirst($transaction->status)); ?>

    </div>

    <!-- Body -->
    <div class="invoice-body">
        <!-- Billing & Shipping Info -->
        <div class="info-cols">
            <div class="info-block">
                <h4>Tagihan Kepada</h4>
                <p>
                    <strong><?php echo e($transaction->user->name); ?></strong><br>
                    <?php echo e($transaction->user->email); ?><br>
                    <?php echo e($transaction->user->phone ?? '-'); ?>

                </p>
            </div>
            <div class="info-block">
                <h4>Alamat Pengiriman</h4>
                <p><?php echo e($transaction->shipping_address); ?></p>
                <p style="margin-top:8px;">
                    <strong>Kurir:</strong> <?php echo e(strtoupper($transaction->shipping_method)); ?>

                </p>
            </div>
        </div>

        <!-- Items Table -->
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width:40px;">#</th>
                    <th>Judul Buku</th>
                    <th style="text-align:center;width:80px;">Qty</th>
                    <th style="text-align:right;width:130px;">Harga Satuan</th>
                    <th style="width:130px;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $transaction->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($i + 1); ?></td>
                    <td>
                        <div class="item-title"><?php echo e($item->product_title); ?></div>
                        <div class="item-author">oleh <?php echo e($item->product_author); ?></div>
                    </td>
                    <td style="text-align:center;"><?php echo e($item->quantity); ?></td>
                    <td style="text-align:right;">Rp <?php echo e(number_format($item->price, 0, ',', '.')); ?></td>
                    <td>Rp <?php echo e(number_format($item->subtotal, 0, ',', '.')); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>

        <!-- Totals -->
        <div class="totals-section">
            <table class="totals-table">
                <tr>
                    <td>Subtotal Produk</td>
                    <td>Rp <?php echo e(number_format($transaction->subtotal, 0, ',', '.')); ?></td>
                </tr>
                <tr>
                    <td>Ongkos Kirim (<?php echo e(strtoupper($transaction->shipping_method)); ?>)</td>
                    <td>Rp <?php echo e(number_format($transaction->shipping_cost, 0, ',', '.')); ?></td>
                </tr>
                <tr class="divider">
                    <td></td><td></td>
                </tr>
                <tr class="grand-total">
                    <td>Total</td>
                    <td>Rp <?php echo e(number_format($transaction->total, 0, ',', '.')); ?></td>
                </tr>
            </table>
        </div>

        <!-- Payment Info -->
        <div class="payment-info">
            <h4>Informasi Pembayaran</h4>
            <p>
                <strong>Metode:</strong>
                <?php
                    $payLabels = ['transfer_bank'=>'Transfer Bank (BCA/Mandiri/BNI)','cod'=>'COD (Bayar di Tempat)','dompet_digital'=>'Dompet Digital (GoPay/OVO/Dana)'];
                ?>
                <?php echo e($payLabels[$transaction->payment_method] ?? $transaction->payment_method); ?>

            </p>
            <?php if($transaction->notes): ?>
            <p style="margin-top:6px;"><strong>Catatan:</strong> <?php echo e($transaction->notes); ?></p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <div class="invoice-footer">
        <div class="thank-you">Terima kasih telah berbelanja di Toko Buku Prestise! 📚</div>
        <p>
            Invoice ini sah sebagai bukti transaksi. Simpan invoice ini sebagai referensi pembelian Anda.<br>
            Jika ada pertanyaan, hubungi kami di <strong>info@bukuprestise.com</strong> atau <strong>(0231) 123-4567</strong>.
        </p>
        <p style="margin-top:12px;font-size:11px;">
            Dicetak pada <?php echo e(now()->format('d F Y, H:i')); ?> WIB &nbsp;|&nbsp;
            Toko Buku Prestise © <?php echo e(date('Y')); ?>

        </p>
    </div>
</div>
</body>
</html>
<?php /**PATH C:\Users\lenovo\Downloads\toko-buku-prestise\resources\views/invoice.blade.php ENDPATH**/ ?>