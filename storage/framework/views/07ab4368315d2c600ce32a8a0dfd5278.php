<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin – Toko Buku Prestise</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root { --primary:#1a3c5e; --accent:#c8392b; --gold:#d4a843; --cream:#fdf8f0; --dark:#0f1e2d; --muted:#6b7a8d; --border:#e2ddd6; --sidebar-w:260px; }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'DM Sans', sans-serif; background: #f3f4f6; color: var(--dark); display: flex; min-height: 100vh; }
        a { text-decoration: none; color: inherit; }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-w); background: var(--primary); min-height: 100vh;
            position: fixed; left: 0; top: 0; z-index: 100;
            display: flex; flex-direction: column;
            box-shadow: 4px 0 20px rgba(0,0,0,0.15);
        }
        .sidebar-brand {
            padding: 24px 20px; border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex; align-items: center; gap: 12px;
        }
        .sidebar-brand .logo { width: 38px; height: 38px; background: var(--gold); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 18px; }
        .sidebar-brand .brand-text .brand-name { font-family: 'Playfair Display', serif; color: #fff; font-size: 16px; font-weight: 900; }
        .sidebar-brand .brand-text .brand-role { color: var(--gold); font-size: 10px; letter-spacing: 2px; text-transform: uppercase; }
        .sidebar-nav { flex: 1; padding: 16px 0; }
        .nav-section-title { padding: 16px 20px 8px; font-size: 10px; letter-spacing: 2px; text-transform: uppercase; color: rgba(255,255,255,0.4); }
        .nav-item {
            display: flex; align-items: center; gap: 12px;
            padding: 12px 20px; color: rgba(255,255,255,0.75); font-size: 14px;
            transition: all 0.2s; cursor: pointer; border-left: 3px solid transparent;
        }
        .nav-item:hover, .nav-item.active {
            background: rgba(255,255,255,0.1); color: #fff;
            border-left-color: var(--gold);
        }
        .nav-item .nav-icon { width: 20px; text-align: center; font-size: 16px; }
        .sidebar-footer {
            padding: 16px 20px; border-top: 1px solid rgba(255,255,255,0.1);
        }
        .admin-info { display: flex; align-items: center; gap: 10px; color: rgba(255,255,255,0.8); }
        .admin-avatar { width: 36px; height: 36px; border-radius: 50%; background: var(--gold); display: flex; align-items: center; justify-content: center; font-size: 16px; color: var(--dark); }
        .admin-name { font-size: 13px; font-weight: 600; color: #fff; }
        .admin-email { font-size: 11px; color: rgba(255,255,255,0.5); }
        .logout-btn {
            display: flex; align-items: center; gap: 8px;
            margin-top: 12px; padding: 10px; border-radius: 8px;
            background: rgba(200,57,43,0.2); color: #ff8a80; font-size: 13px;
            border: none; cursor: pointer; width: 100%; font-family: 'DM Sans', sans-serif;
            transition: background 0.2s;
        }
        .logout-btn:hover { background: rgba(200,57,43,0.4); }

        /* Main */
        .main { margin-left: var(--sidebar-w); flex: 1; }
        .topbar {
            background: #fff; padding: 16px 32px;
            display: flex; align-items: center; justify-content: space-between;
            border-bottom: 1px solid var(--border); position: sticky; top: 0; z-index: 50;
            box-shadow: 0 1px 8px rgba(0,0,0,0.06);
        }
        .topbar-title { font-family: 'Playfair Display', serif; font-size: 22px; color: var(--primary); }
        .topbar-sub { font-size: 13px; color: var(--muted); }
        .content { padding: 32px; }
        .flash { padding: 12px 16px; border-radius: 8px; margin-bottom: 24px; font-size: 13px; }
        .flash-success { background: #e8f5e9; color: #1b5e20; border-left: 4px solid #4caf50; }

        /* Stats */
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 32px; }
        .stat-card {
            background: #fff; border-radius: 12px; padding: 24px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            display: flex; align-items: center; gap: 16px;
            border-left: 4px solid transparent;
            transition: transform 0.2s;
        }
        .stat-card:hover { transform: translateY(-2px); }
        .stat-card.blue  { border-left-color: #1565c0; }
        .stat-card.red   { border-left-color: var(--accent); }
        .stat-card.gold  { border-left-color: var(--gold); }
        .stat-card.green { border-left-color: #2e7d32; }
        .stat-icon { width: 52px; height: 52px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 22px; }
        .stat-card.blue  .stat-icon { background: #e3f2fd; }
        .stat-card.red   .stat-icon { background: #fdecea; }
        .stat-card.gold  .stat-icon { background: #fff8e1; }
        .stat-card.green .stat-icon { background: #e8f5e9; }
        .stat-num { font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 700; color: var(--dark); }
        .stat-label { font-size: 13px; color: var(--muted); margin-top: 2px; }

        /* Sections */
        .section-card {
            background: #fff; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            margin-bottom: 28px; overflow: hidden;
        }
        .section-header {
            padding: 20px 24px; border-bottom: 1px solid var(--border);
            display: flex; justify-content: space-between; align-items: center;
        }
        .section-header h3 { font-family: 'Playfair Display', serif; font-size: 18px; color: var(--primary); }
        .section-body { padding: 24px; }

        /* Form */
        .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; }
        .form-group { margin-bottom: 0; }
        .form-label { display: block; font-size: 12px; font-weight: 600; color: var(--muted); margin-bottom: 5px; text-transform: uppercase; letter-spacing: 0.5px; }
        .form-control {
            width: 100%; padding: 10px 12px; border: 1.5px solid var(--border);
            border-radius: 7px; font-family: 'DM Sans', sans-serif; font-size: 14px;
            background: #fff; color: var(--dark); transition: border-color 0.2s; outline: none;
        }
        .form-control:focus { border-color: var(--primary); }
        textarea.form-control { resize: vertical; }
        .btn { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; border-radius: 7px; font-size: 13px; font-weight: 600; cursor: pointer; border: none; transition: all 0.2s; font-family: 'DM Sans', sans-serif; }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: #152e48; }
        .btn-accent { background: var(--accent); color: #fff; }
        .btn-accent:hover { background: #a82e20; }
        .btn-gold { background: var(--gold); color: var(--dark); }
        .btn-sm { padding: 6px 12px; font-size: 12px; }

        /* Table */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead { background: #f8f9fa; }
        thead th { padding: 12px 14px; color: var(--muted); font-size: 11px; font-weight: 700; text-align: left; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 2px solid var(--border); }
        tbody tr { border-bottom: 1px solid var(--border); transition: background 0.15s; }
        tbody tr:hover { background: #fafafa; }
        tbody td { padding: 12px 14px; font-size: 13px; vertical-align: middle; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-pending { background: #fff3e0; color: #e65100; }
        .badge-confirmed { background: #e3f2fd; color: #1565c0; }
        .badge-shipped { background: #e8eaf6; color: #283593; }
        .badge-delivered { background: #e8f5e9; color: #1b5e20; }
        .badge-cancelled { background: #fdecea; color: #b71c1c; }

        /* Modal */
        .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center; }
        .modal-overlay.open { display: flex; }
        .modal { background: #fff; border-radius: 14px; padding: 32px; width: 600px; max-width: 90vw; max-height: 90vh; overflow-y: auto; position: relative; }
        .modal-title { font-family: 'Playfair Display', serif; font-size: 20px; color: var(--primary); margin-bottom: 24px; }
        .modal-close { position: absolute; top: 16px; right: 16px; background: none; border: none; font-size: 20px; cursor: pointer; color: var(--muted); }

        .cover-preview { width: 60px; height: 80px; object-fit: cover; border-radius: 4px; border: 1px solid var(--border); }

        /* Pagination Styling */
        .pagination { display: flex; align-items: center; gap: 6px; justify-content: center; flex-wrap: wrap; }
        .pagination a, .pagination span { padding: 5px 8px; font-size: 12px; border: 1px solid var(--border); border-radius: 4px; background: #fff; color: var(--primary); cursor: pointer; transition: all 0.2s; }
        .pagination a:hover { background: var(--primary); color: #fff; }
        .pagination .active span { background: var(--primary); color: #fff; border-color: var(--primary); }
        .pagination .disabled span { color: var(--muted); cursor: not-allowed; }
    </style>
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="logo">📚</div>
        <div class="brand-text">
            <div class="brand-name">Prestise</div>
            <div class="brand-role">Admin Panel</div>
        </div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section-title">Utama</div>
        <a class="nav-item active" href="<?php echo e(route('admin.dashboard')); ?>">
            <span class="nav-icon"><i class="fas fa-tachometer-alt"></i></span> Dashboard
        </a>
        <div class="nav-section-title">Manajemen</div>
        <a class="nav-item" href="<?php echo e(route('admin.dashboard')); ?>#products" onclick="showTab('products')">
            <span class="nav-icon"><i class="fas fa-book"></i></span> Data Produk
        </a>
        <a class="nav-item" href="<?php echo e(route('admin.transactions')); ?>">
            <span class="nav-icon"><i class="fas fa-receipt"></i></span> Data Transaksi
        </a>
        <a class="nav-item" href="<?php echo e(route('admin.customers')); ?>">
            <span class="nav-icon"><i class="fas fa-users"></i></span> Data Pelanggan
        </a>
        <div class="nav-section-title">Lainnya</div>
        <a class="nav-item" href="<?php echo e(route('home')); ?>" target="_blank">
            <span class="nav-icon"><i class="fas fa-external-link-alt"></i></span> Lihat Toko
        </a>
    </nav>
    <div class="sidebar-footer">
        <div class="admin-info">
            <div class="admin-avatar">👤</div>
            <div>
                <div class="admin-name"><?php echo e(auth()->user()->name); ?></div>
                <div class="admin-email"><?php echo e(auth()->user()->email); ?></div>
            </div>
        </div>
        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button class="logout-btn"><i class="fas fa-sign-out-alt"></i> Keluar</button>
        </form>
    </div>
</aside>

<!-- Main -->
<main class="main">
    <div class="topbar">
        <div>
            <div class="topbar-title">Dashboard Admin</div>
            <div class="topbar-sub"><?php echo e(date('l, d F Y')); ?></div>
        </div>
        <button class="btn btn-primary" onclick="document.getElementById('addProductModal').classList.add('open')">
            <i class="fas fa-plus"></i> Tambah Produk
        </button>
    </div>

    <div class="content">
        <?php if(session('success')): ?>
        <div class="flash flash-success"><i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card blue">
                <div class="stat-icon">📚</div>
                <div><div class="stat-num"><?php echo e($totalProducts); ?></div><div class="stat-label">Total Produk</div></div>
            </div>
            <div class="stat-card red">
                <div class="stat-icon">👥</div>
                <div><div class="stat-num"><?php echo e($totalCustomers); ?></div><div class="stat-label">Total Pelanggan</div></div>
            </div>
            <div class="stat-card gold">
                <div class="stat-icon">🧾</div>
                <div><div class="stat-num"><?php echo e($totalTransactions); ?></div><div class="stat-label">Total Transaksi</div></div>
            </div>
            <div class="stat-card green">
                <div class="stat-icon">💰</div>
                <div><div class="stat-num">Rp <?php echo e(number_format($totalRevenue/1000000, 1)); ?>jt</div><div class="stat-label">Total Pendapatan</div></div>
            </div>
        </div>

        <!-- Latest Transactions -->
        <div class="section-card">
            <div class="section-header">
                <h3>Transaksi Terbaru</h3>
                <a href="<?php echo e(route('admin.transactions')); ?>" class="btn btn-primary btn-sm">Lihat Semua</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Invoice</th><th>Pelanggan</th><th>Total</th><th>Status</th><th>Tanggal</th><th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $latestTransactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><strong><?php echo e($t->invoice_number); ?></strong></td>
                            <td><?php echo e($t->user->name); ?></td>
                            <td>Rp <?php echo e(number_format($t->total, 0, ',', '.')); ?></td>
                            <td><span class="badge badge-<?php echo e($t->status); ?>"><?php echo e(ucfirst($t->status)); ?></span></td>
                            <td><?php echo e($t->created_at->format('d/m/Y H:i')); ?></td>
                            <td>
                                <a href="<?php echo e(route('admin.transactions.show', $t->id)); ?>" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Products Table -->
        <div class="section-card" id="products">
            <div class="section-header">
                <h3>Data Produk Buku</h3>
                <button class="btn btn-gold" onclick="document.getElementById('addProductModal').classList.add('open')">
                    <i class="fas fa-plus"></i> Tambah Produk
                </button>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th><th>Cover</th><th>Judul</th><th>Penulis</th><th>Kategori</th>
                            <th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($p->id); ?></td>
                            <td>
                                <?php if($p->cover_image): ?>
                                    <img src="<?php echo e(url('storage/'.$p->cover_image)); ?>" class="cover-preview" alt="" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                                    <div style="width:60px;height:80px;background:linear-gradient(135deg,#1a3c5e,#2d6a9f);border-radius:4px;display:none;align-items:center;justify-content:center;color:#fff;font-size:18px;">📖</div>
                                <?php else: ?>
                                    <div style="width:60px;height:80px;background:linear-gradient(135deg,#1a3c5e,#2d6a9f);border-radius:4px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:18px;">📖</div>
                                <?php endif; ?>
                            </td>
                            <td><strong><?php echo e(Str::limit($p->title, 30)); ?></strong></td>
                            <td><?php echo e($p->author); ?></td>
                            <td><?php echo e($p->category->name); ?></td>
                            <td>Rp <?php echo e(number_format($p->price, 0, ',', '.')); ?></td>
                            <td>
                                <?php if($p->stock > 5): ?>
                                    <span style="color:#2e7d32;font-weight:600;"><?php echo e($p->stock); ?></span>
                                <?php elseif($p->stock > 0): ?>
                                    <span style="color:#e65100;font-weight:600;"><?php echo e($p->stock); ?></span>
                                <?php else: ?>
                                    <span style="color:#b71c1c;font-weight:600;">Habis</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($p->is_active): ?>
                                    <span class="badge badge-delivered">Aktif</span>
                                <?php else: ?>
                                    <span class="badge badge-cancelled">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td style="display:flex;gap:6px;">
                                <button class="btn btn-sm btn-primary" onclick="openEditModal(<?php echo e($p->id); ?>, <?php echo e($p->toJson()); ?>)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form method="POST" action="<?php echo e(route('admin.products.destroy', $p->id)); ?>" onsubmit="return confirm('Hapus produk ini?')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button class="btn btn-sm btn-accent" type="submit"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <div style="padding:16px 24px;"><?php echo e($products->links()); ?></div>
        </div>
    </div>
</main>

<!-- Add Product Modal -->
<div class="modal-overlay" id="addProductModal" onclick="if(event.target===this)this.classList.remove('open')">
    <div class="modal">
        <button class="modal-close" onclick="document.getElementById('addProductModal').classList.remove('open')">✕</button>
        <div class="modal-title"><i class="fas fa-plus-circle"></i> Tambah Produk Buku</div>
        <form method="POST" action="<?php echo e(route('admin.products.store')); ?>" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <div class="form-grid-2" style="margin-bottom:16px;">
                <div class="form-group">
                    <label class="form-label">Judul Buku *</label>
                    <input type="text" name="title" class="form-control" required placeholder="Judul buku">
                </div>
                <div class="form-group">
                    <label class="form-label">Penulis *</label>
                    <input type="text" name="author" class="form-control" required placeholder="Nama penulis">
                </div>
            </div>
            <div class="form-grid-2" style="margin-bottom:16px;">
                <div class="form-group">
                    <label class="form-label">Penerbit *</label>
                    <input type="text" name="publisher" class="form-control" required placeholder="Nama penerbit">
                </div>
                <div class="form-group">
                    <label class="form-label">Kategori *</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">Pilih kategori</option>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($cat->id); ?>"><?php echo e($cat->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </div>
            <div class="form-grid-3" style="margin-bottom:16px;">
                <div class="form-group">
                    <label class="form-label">Tahun Terbit</label>
                    <input type="number" name="year" class="form-control" placeholder="2024" min="1900" max="2099">
                </div>
                <div class="form-group">
                    <label class="form-label">ISBN</label>
                    <input type="text" name="isbn" class="form-control" placeholder="978-xxx">
                </div>
                <div class="form-group">
                    <label class="form-label">Jumlah Halaman</label>
                    <input type="number" name="pages" class="form-control" placeholder="320">
                </div>
            </div>
            <div class="form-grid-2" style="margin-bottom:16px;">
                <div class="form-group">
                    <label class="form-label">Harga (Rp) *</label>
                    <input type="number" name="price" class="form-control" required placeholder="85000">
                </div>
                <div class="form-group">
                    <label class="form-label">Stok *</label>
                    <input type="number" name="stock" class="form-control" required placeholder="50">
                </div>
            </div>
            <div class="form-group" style="margin-bottom:16px;">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Sinopsis singkat..."></textarea>
            </div>
            <div class="form-group" style="margin-bottom:24px;">
                <label class="form-label">Cover Buku</label>
                <input type="file" name="cover_image" class="form-control" accept="image/*">
            </div>
            <div style="display:flex;gap:12px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Produk</button>
                <button type="button" class="btn" style="background:#f3f4f6;color:var(--dark);" onclick="document.getElementById('addProductModal').classList.remove('open')">Batal</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Product Modal -->
<div class="modal-overlay" id="editProductModal" onclick="if(event.target===this)this.classList.remove('open')">
    <div class="modal">
        <button class="modal-close" onclick="document.getElementById('editProductModal').classList.remove('open')">✕</button>
        <div class="modal-title"><i class="fas fa-edit"></i> Edit Produk Buku</div>
        <form method="POST" id="editProductForm" enctype="multipart/form-data">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
            <div class="form-grid-2" style="margin-bottom:16px;">
                <div class="form-group">
                    <label class="form-label">Judul *</label>
                    <input type="text" name="title" id="edit_title" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Penulis *</label>
                    <input type="text" name="author" id="edit_author" class="form-control" required>
                </div>
            </div>
            <div class="form-grid-2" style="margin-bottom:16px;">
                <div class="form-group">
                    <label class="form-label">Penerbit *</label>
                    <input type="text" name="publisher" id="edit_publisher" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Kategori *</label>
                    <select name="category_id" id="edit_category_id" class="form-control" required>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($cat->id); ?>"><?php echo e($cat->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </div>
            <div class="form-grid-2" style="margin-bottom:16px;">
                <div class="form-group">
                    <label class="form-label">Harga (Rp) *</label>
                    <input type="number" name="price" id="edit_price" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Stok *</label>
                    <input type="number" name="stock" id="edit_stock" class="form-control" required>
                </div>
            </div>
            <div class="form-grid-3" style="margin-bottom:16px;">
                <div class="form-group">
                    <label class="form-label">Tahun</label>
                    <input type="number" name="year" id="edit_year" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">ISBN</label>
                    <input type="text" name="isbn" id="edit_isbn" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Halaman</label>
                    <input type="number" name="pages" id="edit_pages" class="form-control">
                </div>
            </div>
            <div class="form-group" style="margin-bottom:16px;">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" id="edit_description" class="form-control" rows="3"></textarea>
            </div>
            <div class="form-group" style="margin-bottom:16px;">
                <label class="form-label">Status</label>
                <select name="is_active" class="form-control" id="edit_is_active">
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
                </select>
            </div>
            <div class="form-group" style="margin-bottom:24px;">
                <label class="form-label">Ganti Cover (opsional)</label>
                <input type="file" name="cover_image" class="form-control" accept="image/*">
            </div>
            <div style="display:flex;gap:12px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
                <button type="button" class="btn" style="background:#f3f4f6;color:var(--dark);" onclick="document.getElementById('editProductModal').classList.remove('open')">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(id, product) {
    document.getElementById('editProductForm').action = `/admin/products/${id}`;
    document.getElementById('edit_title').value = product.title;
    document.getElementById('edit_author').value = product.author;
    document.getElementById('edit_publisher').value = product.publisher;
    document.getElementById('edit_category_id').value = product.category_id;
    document.getElementById('edit_price').value = product.price;
    document.getElementById('edit_stock').value = product.stock;
    document.getElementById('edit_year').value = product.year || '';
    document.getElementById('edit_isbn').value = product.isbn || '';
    document.getElementById('edit_pages').value = product.pages || '';
    document.getElementById('edit_description').value = product.description || '';
    document.getElementById('edit_is_active').value = product.is_active ? '1' : '0';
    document.getElementById('editProductModal').classList.add('open');
}
</script>
</body>
</html>
<?php /**PATH C:\Users\lenovo\Downloads\toko-buku-prestise\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>