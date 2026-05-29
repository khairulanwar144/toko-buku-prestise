<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi – Admin Prestise</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root{--primary:#1a3c5e;--accent:#c8392b;--gold:#d4a843;--dark:#0f1e2d;--muted:#6b7a8d;--border:#e2ddd6;}
        *{box-sizing:border-box;margin:0;padding:0;}body{font-family:'DM Sans',sans-serif;background:#f3f4f6;min-height:100vh;}a{text-decoration:none;color:inherit;}
        .topbar{background:var(--primary);padding:16px 32px;display:flex;align-items:center;gap:16px;}
        .topbar a{color:rgba(255,255,255,.7);font-size:13px;}.topbar a:hover{color:#fff;}
        .topbar h1{font-family:'Playfair Display',serif;font-size:22px;color:#fff;}
        .content{max-width:900px;margin:32px auto;padding:0 24px;}
        .card{background:#fff;border-radius:12px;box-shadow:0 2px 10px rgba(0,0,0,.06);overflow:hidden;margin-bottom:24px;}
        .card-header{padding:20px 24px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;}
        .card-header h3{font-family:'Playfair Display',serif;font-size:18px;color:var(--primary);}
        .card-body{padding:24px;}
        .info-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
        .info-item label{font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:4px;}
        .info-item span{font-size:14px;color:var(--dark);}
        table{width:100%;border-collapse:collapse;}
        thead th{padding:12px 14px;background:#f8f9fa;color:var(--muted);font-size:11px;font-weight:700;text-transform:uppercase;text-align:left;border-bottom:2px solid var(--border);}
        tbody td{padding:12px 14px;font-size:13px;border-bottom:1px solid var(--border);}
        .totals{text-align:right;padding:20px 24px;}
        .totals table{width:280px;margin-left:auto;}
        .totals td{padding:6px 12px;font-size:14px;}
        .totals .grand-total td{font-size:17px;font-weight:700;color:var(--accent);border-top:2px solid var(--border);padding-top:12px;}
        .badge{display:inline-block;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:600;}
        .badge-pending{background:#fff3e0;color:#e65100;}.badge-confirmed{background:#e3f2fd;color:#1565c0;}
        .badge-shipped{background:#e8eaf6;color:#283593;}.badge-delivered{background:#e8f5e9;color:#1b5e20;}
        .badge-cancelled{background:#fdecea;color:#b71c1c;}
        .btn{display:inline-flex;align-items:center;gap:8px;padding:10px 20px;border-radius:7px;font-size:13px;font-weight:600;cursor:pointer;border:none;transition:all .2s;font-family:'DM Sans',sans-serif;}
        .btn-primary{background:var(--primary);color:#fff;}.btn-gold{background:var(--gold);color:var(--dark);}
        .btn-accent{background:var(--accent);color:#fff;}
        .flash{padding:12px 16px;border-radius:8px;margin-bottom:24px;font-size:13px;background:#e8f5e9;color:#1b5e20;border-left:4px solid #4caf50;}
        .status-form{display:flex;gap:10px;align-items:center;}
        select{padding:8px 12px;border:1.5px solid var(--border);border-radius:7px;font-family:'DM Sans',sans-serif;font-size:13px;outline:none;}
    </style>
</head>
<body>
<div class="topbar">
    <a href="<?php echo e(route('admin.transactions')); ?>"><i class="fas fa-arrow-left"></i> Kembali</a>
    <h1>Detail Transaksi</h1>
</div>

<div class="content">
    <?php if(session('success')): ?>
    <div class="flash"><i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h3><?php echo e($transaction->invoice_number); ?></h3>
            <span class="badge badge-<?php echo e($transaction->status); ?>"><?php echo e(ucfirst($transaction->status)); ?></span>
        </div>
        <div class="card-body">
            <div class="info-grid">
                <div class="info-item">
                    <label>Pelanggan</label>
                    <span><?php echo e($transaction->user->name); ?></span>
                </div>
                <div class="info-item">
                    <label>Email</label>
                    <span><?php echo e($transaction->user->email); ?></span>
                </div>
                <div class="info-item">
                    <label>Telepon</label>
                    <span><?php echo e($transaction->user->phone ?? '-'); ?></span>
                </div>
                <div class="info-item">
                    <label>Tanggal Pesan</label>
                    <span><?php echo e($transaction->created_at->format('d F Y, H:i')); ?></span>
                </div>
                <div class="info-item">
                    <label>Metode Pembayaran</label>
                    <span><?php echo e(str_replace('_',' ',ucwords($transaction->payment_method,'_'))); ?></span>
                </div>
                <div class="info-item">
                    <label>Jasa Pengiriman</label>
                    <span><?php echo e(strtoupper($transaction->shipping_method)); ?></span>
                </div>
                <div class="info-item" style="grid-column:span 2;">
                    <label>Alamat Pengiriman</label>
                    <span><?php echo e($transaction->shipping_address); ?></span>
                </div>
                <?php if($transaction->notes): ?>
                <div class="info-item" style="grid-column:span 2;">
                    <label>Catatan</label>
                    <span><?php echo e($transaction->notes); ?></span>
                </div>
                <?php endif; ?>
            </div>

            <div style="margin-top:20px;padding-top:20px;border-top:1px solid var(--border);">
                <label style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:12px;">Update Status</label>
                <form method="POST" action="<?php echo e(route('admin.transactions.status', $transaction->id)); ?>" class="status-form">
                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                    <select name="status">
                        <?php $__currentLoopData = ['pending','confirmed','shipped','delivered','cancelled']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($s); ?>" <?php echo e($transaction->status==$s?'selected':''); ?>><?php echo e(ucfirst($s)); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <button class="btn btn-primary" type="submit"><i class="fas fa-save"></i> Update</button>
                    <a href="<?php echo e(route('admin.transactions.invoice', $transaction->id)); ?>" class="btn btn-gold" target="_blank">
                        <i class="fas fa-print"></i> Cetak Invoice
                    </a>
                </form>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3>Item Pesanan</h3></div>
        <table>
            <thead><tr><th>#</th><th>Judul</th><th>Penulis</th><th>Harga Satuan</th><th>Qty</th><th>Subtotal</th></tr></thead>
            <tbody>
                <?php $__currentLoopData = $transaction->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($i+1); ?></td>
                    <td><strong><?php echo e($item->product_title); ?></strong></td>
                    <td><?php echo e($item->product_author); ?></td>
                    <td>Rp <?php echo e(number_format($item->price,0,',','.')); ?></td>
                    <td><?php echo e($item->quantity); ?></td>
                    <td>Rp <?php echo e(number_format($item->subtotal,0,',','.')); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
        <div class="totals">
            <table>
                <tr><td>Subtotal</td><td>Rp <?php echo e(number_format($transaction->subtotal,0,',','.')); ?></td></tr>
                <tr><td>Ongkos Kirim (<?php echo e(strtoupper($transaction->shipping_method)); ?>)</td><td>Rp <?php echo e(number_format($transaction->shipping_cost,0,',','.')); ?></td></tr>
                <tr class="grand-total"><td><strong>Total</strong></td><td><strong>Rp <?php echo e(number_format($transaction->total,0,',','.')); ?></strong></td></tr>
            </table>
        </div>
    </div>
</div>
</body>
</html>
<?php /**PATH C:\Users\lenovo\Downloads\toko-buku-prestise\resources\views/admin/transaction-detail.blade.php ENDPATH**/ ?>