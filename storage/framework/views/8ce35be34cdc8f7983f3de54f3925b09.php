<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Toko Buku Prestise'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Source+Serif+4:ital,wght@0,300;0,400;0,600;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary: #1a3c5e;
            --accent:  #c8392b;
            --gold:    #d4a843;
            --cream:   #fdf8f0;
            --dark:    #0f1e2d;
            --muted:   #6b7a8d;
            --border:  #e2ddd6;
            --success: #2e7d32;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'DM Sans', sans-serif; background: var(--cream); color: var(--dark); }
        a { text-decoration: none; color: inherit; }

        /* ── Navbar ── */
        .navbar {
            background: var(--primary);
            position: sticky; top: 0; z-index: 1000;
            box-shadow: 0 2px 20px rgba(0,0,0,0.2);
        }
        .navbar-top {
            display: flex; align-items: center; justify-content: space-between;
            padding: 12px 40px; gap: 20px;
        }
        .navbar-brand {
            display: flex; align-items: center; gap: 12px;
        }
        .navbar-brand .logo-icon {
            width: 42px; height: 42px;
            background: var(--gold);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
        }
        .brand-text { line-height: 1; }
        .brand-text .brand-name {
            font-family: 'Playfair Display', serif;
            color: #fff; font-size: 20px; font-weight: 900;
            letter-spacing: 0.5px;
        }
        .brand-text .brand-tagline {
            color: var(--gold); font-size: 10px; letter-spacing: 2px; text-transform: uppercase;
        }
        .navbar-search {
            flex: 1; max-width: 480px;
            position: relative;
        }
        .navbar-search input {
            width: 100%; padding: 10px 48px 10px 18px;
            border: none; border-radius: 25px;
            background: rgba(255,255,255,0.12);
            color: #fff; font-family: 'DM Sans', sans-serif; font-size: 14px;
            outline: none; transition: background 0.2s;
        }
        .navbar-search input::placeholder { color: rgba(255,255,255,0.5); }
        .navbar-search input:focus { background: rgba(255,255,255,0.2); }
        .navbar-search button {
            position: absolute; right: 4px; top: 50%; transform: translateY(-50%);
            background: var(--gold); border: none; border-radius: 20px;
            padding: 6px 14px; color: var(--dark); cursor: pointer; font-size: 14px;
            transition: opacity 0.2s;
        }
        .navbar-search button:hover { opacity: 0.85; }
        .navbar-actions { display: flex; align-items: center; gap: 8px; }
        .nav-btn {
            display: flex; align-items: center; gap: 6px;
            padding: 8px 16px; border-radius: 6px;
            font-size: 14px; font-weight: 500; transition: all 0.2s;
            border: none; cursor: pointer; font-family: 'DM Sans', sans-serif;
        }
        .nav-btn-ghost { background: transparent; color: rgba(255,255,255,0.85); }
        .nav-btn-ghost:hover { background: rgba(255,255,255,0.12); color: #fff; }
        .nav-btn-accent { background: var(--accent); color: #fff; }
        .nav-btn-accent:hover { background: #a82e20; }
        .nav-btn-gold { background: var(--gold); color: var(--dark); font-weight: 600; }
        .nav-btn-gold:hover { background: #c09030; }
        .cart-badge {
            display: inline-flex; align-items: center; justify-content: center;
            background: var(--accent); color: #fff; font-size: 10px; font-weight: 700;
            width: 18px; height: 18px; border-radius: 50%;
        }
        .navbar-bottom {
            background: rgba(0,0,0,0.25);
            padding: 0 40px;
            display: flex; gap: 4px;
        }
        .nav-cat-link {
            padding: 10px 14px; color: rgba(255,255,255,0.75);
            font-size: 13px; transition: all 0.2s;
            border-bottom: 2px solid transparent;
        }
        .nav-cat-link:hover, .nav-cat-link.active {
            color: var(--gold); border-bottom-color: var(--gold);
        }

        /* ── Flash ── */
        .flash { padding: 12px 40px; font-size: 14px; }
        .flash-success { background: #e8f5e9; color: #1b5e20; border-left: 4px solid #4caf50; }
        .flash-error   { background: #fdecea; color: #b71c1c; border-left: 4px solid #f44336; }

        /* ── Footer ── */
        .footer {
            background: var(--dark); color: rgba(255,255,255,0.7);
            padding: 48px 40px 24px;
            margin-top: 80px;
        }
        .footer-grid {
            display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 40px; margin-bottom: 40px;
        }
        .footer-brand .brand-name { font-family: 'Playfair Display', serif; color: #fff; font-size: 22px; }
        .footer-brand p { font-size: 13px; margin-top: 12px; line-height: 1.7; }
        .footer h4 { color: #fff; font-size: 14px; font-weight: 600; margin-bottom: 16px; text-transform: uppercase; letter-spacing: 1px; }
        .footer ul { list-style: none; }
        .footer ul li { margin-bottom: 8px; font-size: 13px; }
        .footer ul li a:hover { color: var(--gold); }
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 24px;
            display: flex; justify-content: space-between; align-items: center;
            font-size: 13px;
        }

        /* ── Utilities ── */
        .btn {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 22px; border-radius: 6px; font-size: 14px;
            font-weight: 600; cursor: pointer; border: none; transition: all 0.2s;
            font-family: 'DM Sans', sans-serif;
        }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: #152e48; }
        .btn-accent  { background: var(--accent); color: #fff; }
        .btn-accent:hover { background: #a82e20; }
        .btn-gold    { background: var(--gold); color: var(--dark); }
        .btn-gold:hover { background: #c09030; }
        .btn-outline { background: transparent; color: var(--primary); border: 2px solid var(--primary); }
        .btn-outline:hover { background: var(--primary); color: #fff; }
        .btn-sm { padding: 6px 14px; font-size: 13px; }
        .btn-danger { background: var(--accent); color: #fff; }
        .btn-danger:hover { background: #a82e20; }
        .container { max-width: 1280px; margin: 0 auto; padding: 0 40px; }
        .section { padding: 60px 0; }
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 28px; color: var(--primary); margin-bottom: 8px;
        }
        .section-sub { color: var(--muted); font-size: 14px; margin-bottom: 32px; }
        .divider { width: 48px; height: 3px; background: var(--gold); margin: 12px 0 28px; }

        /* ── Cards ── */
        .book-card {
            background: #fff; border-radius: 10px;
            overflow: hidden; transition: all 0.25s;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            display: flex; flex-direction: column;
        }
        .book-card:hover { transform: translateY(-4px); box-shadow: 0 12px 30px rgba(0,0,0,0.12); }
        .book-cover {
            width: 100%; aspect-ratio: 2/3; object-fit: cover;
            background: linear-gradient(135deg, #1a3c5e, #2d6a9f);
            display: flex; align-items: center; justify-content: center;
            font-size: 48px; position: relative; overflow: hidden;
        }
        .book-cover img { width: 100%; height: 100%; object-fit: cover; }
        .book-cover-placeholder {
            width: 100%; aspect-ratio: 2/3;
            background: linear-gradient(135deg, #1a3c5e 0%, #2d6a9f 50%, #1a3c5e 100%);
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            color: rgba(255,255,255,0.9); gap: 8px;
        }
        .book-cover-placeholder .book-icon { font-size: 36px; }
        .book-cover-placeholder .book-title-sm {
            font-family: 'Playfair Display', serif;
            font-size: 12px; text-align: center; padding: 0 12px; line-height: 1.4;
            color: rgba(255,255,255,0.85);
        }
        .book-info { padding: 16px; flex: 1; display: flex; flex-direction: column; }
        .book-category {
            font-size: 10px; text-transform: uppercase; letter-spacing: 1.5px;
            color: var(--accent); font-weight: 600; margin-bottom: 6px;
        }
        .book-title {
            font-family: 'Playfair Display', serif;
            font-size: 15px; color: var(--dark); line-height: 1.4;
            margin-bottom: 4px; display: -webkit-box;
            -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
        }
        .book-author { font-size: 12px; color: var(--muted); margin-bottom: 12px; }
        .book-price {
            font-family: 'Playfair Display', serif;
            font-size: 18px; color: var(--accent); font-weight: 700; margin-top: auto;
        }
        .stock-badge {
            font-size: 11px; padding: 2px 8px; border-radius: 20px;
            background: #e8f5e9; color: var(--success); font-weight: 500;
        }
        .stock-badge.low { background: #fff3e0; color: #e65100; }
        .stock-badge.out { background: #fdecea; color: #b71c1c; }

        /* ── Table ── */
        .table-wrap { overflow-x: auto; background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
        table { width: 100%; border-collapse: collapse; }
        thead { background: var(--primary); }
        thead th { padding: 14px 16px; color: #fff; font-size: 13px; font-weight: 600; text-align: left; }
        tbody tr { border-bottom: 1px solid var(--border); transition: background 0.15s; }
        tbody tr:hover { background: #f9f7f4; }
        tbody td { padding: 12px 16px; font-size: 14px; }

        /* ── Forms ── */
        .form-group { margin-bottom: 16px; }
        .form-label { display: block; font-size: 13px; font-weight: 600; color: var(--dark); margin-bottom: 6px; }
        .form-control {
            width: 100%; padding: 10px 14px; border: 1.5px solid var(--border);
            border-radius: 7px; font-family: 'DM Sans', sans-serif; font-size: 14px;
            background: #fff; color: var(--dark); transition: border-color 0.2s;
            outline: none;
        }
        .form-control:focus { border-color: var(--primary); }
        .form-error { font-size: 12px; color: var(--accent); margin-top: 4px; }

        /* ── Badges ── */
        .badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-pending   { background: #fff3e0; color: #e65100; }
        .badge-confirmed { background: #e3f2fd; color: #1565c0; }
        .badge-shipped   { background: #e8eaf6; color: #283593; }
        .badge-delivered { background: #e8f5e9; color: #1b5e20; }
        .badge-cancelled { background: #fdecea; color: #b71c1c; }

        /* Pagination */
        .pagination { display: flex; align-items: center; gap: 6px; justify-content: center; flex-wrap: wrap; }
        .pagination a, .pagination span { padding: 5px 8px; font-size: 12px; border: 1px solid var(--border); border-radius: 4px; background: #fff; color: var(--primary); cursor: pointer; transition: all 0.2s; }
        .pagination a:hover { background: var(--primary); color: #fff; }
        .pagination .active span { background: var(--primary); color: #fff; border-color: var(--primary); }
        .pagination .disabled span { color: var(--muted); cursor: not-allowed; }

        @media (max-width: 768px) {
            .navbar-top { padding: 10px 16px; }
            .navbar-search { display: none; }
            .navbar-bottom { padding: 0 16px; overflow-x: auto; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
            .container { padding: 0 16px; }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

<nav class="navbar">
    <div class="navbar-top">
        <a href="<?php echo e(route('home')); ?>" class="navbar-brand">
            <div class="logo-icon">📚</div>
            <div class="brand-text">
                <div class="brand-name">Prestise</div>
                <div class="brand-tagline">Toko Buku</div>
            </div>
        </a>

        <form action="<?php echo e(route('customer.index')); ?>" method="GET" class="navbar-search">
            <?php if(request('category')): ?>
                <input type="hidden" name="category" value="<?php echo e(request('category')); ?>">
            <?php endif; ?>
            <input type="text" name="search" placeholder="Cari judul, penulis, ISBN..." value="<?php echo e(request('search')); ?>">
            <button type="submit"><i class="fas fa-search"></i></button>
        </form>

        <div class="navbar-actions">
            <?php if(auth()->guard()->check()): ?>
                <?php if(auth()->user()->isAdmin()): ?>
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-btn nav-btn-gold">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                <?php else: ?>
                    <a href="<?php echo e(route('customer.cart')); ?>" class="nav-btn nav-btn-ghost">
                        <i class="fas fa-shopping-cart"></i>
                        <?php $cnt = auth()->user()->carts()->count(); ?>
                        <?php if($cnt > 0): ?><span class="cart-badge"><?php echo e($cnt); ?></span><?php endif; ?>
                    </a>
                    <a href="<?php echo e(route('customer.profile')); ?>" class="nav-btn nav-btn-ghost">
                        <i class="fas fa-user"></i> <?php echo e(auth()->user()->name); ?>

                    </a>
                <?php endif; ?>
                <form method="POST" action="<?php echo e(route('logout')); ?>" style="display:inline">
                    <?php echo csrf_field(); ?>
                    <button class="nav-btn nav-btn-ghost" type="submit"><i class="fas fa-sign-out-alt"></i> Keluar</button>
                </form>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" class="nav-btn nav-btn-ghost"><i class="fas fa-sign-in-alt"></i> Masuk</a>
                <a href="<?php echo e(route('register')); ?>" class="nav-btn nav-btn-gold"><i class="fas fa-user-plus"></i> Daftar</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="navbar-bottom">
        <a href="<?php echo e(route('customer.index')); ?>" class="nav-cat-link <?php echo e(request()->routeIs('customer.index') && !request('category') ? 'active' : ''); ?>">Semua Buku</a>
        <?php $__currentLoopData = \App\Models\Category::take(6)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('customer.index')); ?>?category=<?php echo e($cat->slug); ?>" class="nav-cat-link <?php echo e(request('category') == $cat->slug ? 'active' : ''); ?>"><?php echo e($cat->icon); ?> <?php echo e($cat->name); ?></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</nav>

<?php if(session('success')): ?>
<div class="flash flash-success"><i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?></div>
<?php endif; ?>
<?php if(session('error')): ?>
<div class="flash flash-error"><i class="fas fa-exclamation-circle"></i> <?php echo e(session('error')); ?></div>
<?php endif; ?>

<?php echo $__env->yieldContent('content'); ?>

<footer class="footer">
    <div class="footer-grid">
        <div class="footer-brand">
            <div class="brand-name">📚 Toko Buku Prestise</div>
            <p>Menyediakan koleksi buku terlengkap dengan kualitas terbaik. Temukan buku impian Anda di sini – bacaan untuk semua kalangan dan usia.</p>
        </div>
        <div>
            <h4>Navigasi</h4>
            <ul>
                <li><a href="<?php echo e(route('home')); ?>">Beranda</a></li>
                <li><a href="<?php echo e(route('customer.index')); ?>">Semua Buku</a></li>
                <li><a href="<?php echo e(route('login')); ?>">Masuk</a></li>
                <li><a href="<?php echo e(route('register')); ?>">Daftar</a></li>
            </ul>
        </div>
        <div>
            <h4>Kategori</h4>
            <ul>
                <?php $__currentLoopData = \App\Models\Category::take(5)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><a href="<?php echo e(route('customer.index')); ?>?category=<?php echo e($c->slug); ?>"><?php echo e($c->name); ?></a></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        <div>
            <h4>Kontak</h4>
            <ul>
                <li><i class="fas fa-map-marker-alt"></i> Jl. Buku Indah No. 1, Cirebon</li>
                <li><i class="fas fa-phone"></i> (0231) 123-4567</li>
                <li><i class="fas fa-envelope"></i> info@bukuprestise.com</li>
                <li><i class="fab fa-instagram"></i> @bukuprestise</li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <span>© <?php echo e(date('Y')); ?> Toko Buku Prestise. Hak cipta dilindungi.</span>
        <span>Dibuat dengan ❤️ untuk para pecinta buku</span>
    </div>
</footer>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\lenovo\Downloads\toko-buku-prestise\resources\views/layouts/app.blade.php ENDPATH**/ ?>