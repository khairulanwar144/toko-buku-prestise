<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Transaksi – Admin Prestise</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root{--primary:#1a3c5e;--accent:#c8392b;--gold:#d4a843;--dark:#0f1e2d;--muted:#6b7a8d;--border:#e2ddd6;--sidebar-w:260px;}
        *{box-sizing:border-box;margin:0;padding:0;}body{font-family:'DM Sans',sans-serif;background:#f3f4f6;display:flex;min-height:100vh;}a{text-decoration:none;color:inherit;}
        .sidebar{width:var(--sidebar-w);background:var(--primary);min-height:100vh;position:fixed;left:0;top:0;z-index:100;display:flex;flex-direction:column;box-shadow:4px 0 20px rgba(0,0,0,.15);}
        .sidebar-brand{padding:24px 20px;border-bottom:1px solid rgba(255,255,255,.1);display:flex;align-items:center;gap:12px;}
        .sidebar-brand .logo{width:38px;height:38px;background:var(--gold);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:18px;}
        .brand-name{font-family:'Playfair Display',serif;color:#fff;font-size:16px;font-weight:900;}
        .brand-role{color:var(--gold);font-size:10px;letter-spacing:2px;text-transform:uppercase;}
        .sidebar-nav{flex:1;padding:16px 0;}
        .nav-section-title{padding:16px 20px 8px;font-size:10px;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,.4);}
        .nav-item{display:flex;align-items:center;gap:12px;padding:12px 20px;color:rgba(255,255,255,.75);font-size:14px;transition:all .2s;border-left:3px solid transparent;}
        .nav-item:hover,.nav-item.active{background:rgba(255,255,255,.1);color:#fff;border-left-color:var(--gold);}
        .nav-icon{width:20px;text-align:center;font-size:16px;}
        .sidebar-footer{padding:16px 20px;border-top:1px solid rgba(255,255,255,.1);}
        .logout-btn{display:flex;align-items:center;gap:8px;padding:10px;border-radius:8px;background:rgba(200,57,43,.2);color:#ff8a80;font-size:13px;border:none;cursor:pointer;width:100%;font-family:'DM Sans',sans-serif;margin-top:12px;}
        .main{margin-left:var(--sidebar-w);flex:1;}
        .topbar{background:#fff;padding:16px 32px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--border);box-shadow:0 1px 8px rgba(0,0,0,.06);}
        .topbar-title{font-family:'Playfair Display',serif;font-size:22px;color:var(--primary);}
        .content{padding:32px;}
        .section-card{background:#fff;border-radius:12px;box-shadow:0 2px 10px rgba(0,0,0,.06);overflow:hidden;}
        .section-header{padding:20px 24px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;}
        .section-header h3{font-family:'Playfair Display',serif;font-size:18px;color:var(--primary);}
        .table-wrap{overflow-x:auto;}
        table{width:100%;border-collapse:collapse;}
        thead th{padding:12px 14px;color:var(--muted);font-size:11px;font-weight:700;text-align:left;text-transform:uppercase;letter-spacing:.5px;border-bottom:2px solid var(--border);background:#f8f9fa;}
        tbody tr{border-bottom:1px solid var(--border);}tbody tr:hover{background:#fafafa;}
        tbody td{padding:12px 14px;font-size:13px;vertical-align:middle;}
        .badge{display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;}
        .badge-pending{background:#fff3e0;color:#e65100;}.badge-confirmed{background:#e3f2fd;color:#1565c0;}
        .badge-shipped{background:#e8eaf6;color:#283593;}.badge-delivered{background:#e8f5e9;color:#1b5e20;}
        .badge-cancelled{background:#fdecea;color:#b71c1c;}
        .btn{display:inline-flex;align-items:center;gap:6px;padding:7px 14px;border-radius:7px;font-size:12px;font-weight:600;cursor:pointer;border:none;transition:all .2s;font-family:'DM Sans',sans-serif;}
        .btn-primary{background:var(--primary);color:#fff;}.btn-primary:hover{background:#152e48;}
        .btn-accent{background:var(--accent);color:#fff;}.btn-accent:hover{background:#a82e20;}
        .btn-gold{background:var(--gold);color:var(--dark);}
        .flash{padding:12px 16px;border-radius:8px;margin-bottom:24px;font-size:13px;background:#e8f5e9;color:#1b5e20;border-left:4px solid #4caf50;}
        .pagination{padding:16px 24px;}
    </style>
</head>
<body>
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="logo">📚</div>
        <div><div class="brand-name">Prestise</div><div class="brand-role">Admin Panel</div></div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section-title">Utama</div>
        <a class="nav-item" href="<?php echo e(route('admin.dashboard')); ?>"><span class="nav-icon"><i class="fas fa-tachometer-alt"></i></span> Dashboard</a>
        <div class="nav-section-title">Manajemen</div>
        <a class="nav-item" href="<?php echo e(route('admin.dashboard')); ?>#products"><span class="nav-icon"><i class="fas fa-book"></i></span> Data Produk</a>
        <a class="nav-item active" href="<?php echo e(route('admin.transactions')); ?>"><span class="nav-icon"><i class="fas fa-receipt"></i></span> Data Transaksi</a>
        <a class="nav-item" href="<?php echo e(route('admin.customers')); ?>"><span class="nav-icon"><i class="fas fa-users"></i></span> Data Pelanggan</a>
    </nav>
    <div class="sidebar-footer">
        <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?>
            <button class="logout-btn"><i class="fas fa-sign-out-alt"></i> Keluar</button>
        </form>
    </div>
</aside>

<main class="main">
    <div class="topbar">
        <div><div class="topbar-title">Data Transaksi</div></div>
    </div>
    <div class="content">
        <?php if(session('success')): ?>
        <div class="flash"><i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <div class="section-card">
            <div class="section-header">
                <h3>Semua Transaksi</h3>
                <span style="font-size:13px;color:var(--muted);">Total: <?php echo e($transactions->total()); ?> transaksi</span>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>#</th><th>Invoice</th><th>Pelanggan</th><th>Total</th><th>Pembayaran</th><th>Pengiriman</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($t->id); ?></td>
                            <td><strong><?php echo e($t->invoice_number); ?></strong></td>
                            <td><?php echo e($t->user->name); ?></td>
                            <td><strong>Rp <?php echo e(number_format($t->total,0,',','.')); ?></strong></td>
                            <td><?php echo e(str_replace('_',' ',ucfirst($t->payment_method))); ?></td>
                            <td><?php echo e(strtoupper($t->shipping_method)); ?></td>
                            <td><span class="badge badge-<?php echo e($t->status); ?>"><?php echo e(ucfirst($t->status)); ?></span></td>
                            <td><?php echo e($t->created_at->format('d/m/Y')); ?></td>
                            <td style="display:flex;gap:5px;flex-wrap:wrap;">
                                <a href="<?php echo e(route('admin.transactions.show', $t->id)); ?>" class="btn btn-primary"><i class="fas fa-eye"></i></a>
                                <a href="<?php echo e(route('admin.transactions.invoice', $t->id)); ?>" class="btn btn-gold" target="_blank"><i class="fas fa-print"></i></a>
                                <form method="POST" action="<?php echo e(route('admin.transactions.destroy', $t->id)); ?>" onsubmit="return confirm('Hapus transaksi ini?')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button class="btn btn-accent" type="submit"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <div class="pagination"><?php echo e($transactions->links()); ?></div>
        </div>
    </div>
</main>
</body>
</html>
<?php /**PATH C:\Users\lenovo\Downloads\toko-buku-prestise\resources\views/admin/transactions.blade.php ENDPATH**/ ?>