<?php $__env->startSection('title', 'Toko Buku Prestise – Koleksi Buku Terlengkap'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* ── Hero Carousel ── */
    .hero { position: relative; overflow: hidden; height: 520px; background: var(--dark); }
    .carousel { display: flex; height: 100%; transition: transform 0.6s cubic-bezier(0.4,0,0.2,1); }
    .carousel-slide {
        min-width: 100%; height: 100%; position: relative;
        display: flex; align-items: center;
    }
    .slide-bg {
        position: absolute; inset: 0; background-size: cover; background-position: center;
    }
    .slide-overlay {
        position: absolute; inset: 0;
        background: linear-gradient(90deg, rgba(10,25,45,0.92) 0%, rgba(10,25,45,0.5) 60%, transparent 100%);
    }
    .slide-content {
        position: relative; padding: 0 80px; max-width: 600px;
        animation: slideIn 0.8s ease;
    }
    @keyframes slideIn { from { opacity:0; transform: translateX(-30px); } to { opacity:1; transform: translateX(0); } }
    .slide-tag { font-size: 11px; letter-spacing: 3px; text-transform: uppercase; color: var(--gold); font-weight: 600; margin-bottom: 16px; }
    .slide-title { font-family: 'Playfair Display', serif; font-size: 44px; color: #fff; line-height: 1.15; margin-bottom: 12px; }
    .slide-author { color: rgba(255,255,255,0.7); font-size: 16px; margin-bottom: 24px; font-style: italic; }
    .slide-price { font-family: 'Playfair Display', serif; font-size: 28px; color: var(--gold); font-weight: 700; margin-bottom: 28px; }
    .slide-btns { display: flex; gap: 12px; }
    .carousel-nav {
        position: absolute; bottom: 24px; left: 50%; transform: translateX(-50%);
        display: flex; gap: 8px; z-index: 10;
    }
    .carousel-dot {
        width: 8px; height: 8px; border-radius: 50%; border: none; cursor: pointer;
        background: rgba(255,255,255,0.4); transition: all 0.2s;
    }
    .carousel-dot.active { background: var(--gold); width: 24px; border-radius: 4px; }
    .carousel-arrow {
        position: absolute; top: 50%; transform: translateY(-50%);
        background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.3);
        color: #fff; border-radius: 50%; width: 48px; height: 48px;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer; z-index: 10; transition: background 0.2s; font-size: 16px;
        backdrop-filter: blur(4px);
    }
    .carousel-arrow:hover { background: rgba(255,255,255,0.3); }
    .carousel-prev { left: 24px; }
    .carousel-next { right: 24px; }

    /* ── Categories Bar ── */
    .cat-bar { background: #fff; border-bottom: 1px solid var(--border); padding: 20px 0; }
    .cat-bar-inner { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
    .cat-chip {
        display: flex; align-items: center; gap: 8px;
        padding: 10px 20px; border-radius: 30px;
        border: 1.5px solid var(--border); background: #fff;
        font-size: 14px; color: var(--dark); transition: all 0.2s; cursor: pointer;
    }
    .cat-chip:hover, .cat-chip.active {
        border-color: var(--primary); background: var(--primary); color: #fff;
    }
    .cat-chip .cat-count { background: rgba(0,0,0,0.1); border-radius: 10px; padding: 1px 7px; font-size: 11px; }

    /* ── Book Grid ── */
    .book-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(185px, 1fr)); gap: 20px; }

    /* ── Stats Banner ── */
    .stats-banner {
        background: var(--primary); color: #fff;
        padding: 40px;
        display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px;
        text-align: center;
    }
    .stat-item .stat-num {
        font-family: 'Playfair Display', serif; font-size: 36px; color: var(--gold); font-weight: 900;
    }
    .stat-item .stat-label { font-size: 13px; color: rgba(255,255,255,0.7); margin-top: 4px; }

    /* ── Why Us ── */
    .why-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; }
    .why-card {
        text-align: center; padding: 32px 20px;
        background: #fff; border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        transition: transform 0.2s;
    }
    .why-card:hover { transform: translateY(-4px); }
    .why-icon { font-size: 40px; margin-bottom: 16px; }
    .why-title { font-family: 'Playfair Display', serif; font-size: 18px; color: var(--primary); margin-bottom: 8px; }
    .why-desc { font-size: 13px; color: var(--muted); line-height: 1.7; }

    @media (max-width: 768px) {
        .hero { height: 420px; }
        .slide-content { padding: 0 24px; }
        .slide-title { font-size: 28px; }
        .stats-banner { grid-template-columns: repeat(2, 1fr); }
        .why-grid { grid-template-columns: repeat(2, 1fr); }
        .book-grid { grid-template-columns: repeat(2, 1fr); }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<!-- Hero Carousel -->
<section class="hero">
    <div class="carousel" id="carousel">
        <?php $__currentLoopData = $featuredBooks->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="carousel-slide">
            <div class="slide-bg" style="background: linear-gradient(135deg,
                <?php echo e(['#0f2540','#1a0a2e','#0a2018','#1a1500'][$i % 4]); ?> 0%,
                <?php echo e(['#1e4d8c','#4a1060','#145232','#7a5c00'][$i % 4]); ?> 100%)">
            </div>
            <div class="slide-overlay"></div>
            <div class="slide-content">
                <div class="slide-tag"><?php echo e($book->category->name); ?></div>
                <h1 class="slide-title"><?php echo e($book->title); ?></h1>
                <p class="slide-author">oleh <?php echo e($book->author); ?></p>
                <div class="slide-price"><?php echo e($book->formatted_price); ?></div>
                <div class="slide-btns">
                    <a href="<?php echo e(route('customer.show', $book->slug)); ?>" class="btn btn-gold">
                        <i class="fas fa-book-open"></i> Lihat Detail
                    </a>
                    <?php if(auth()->guard()->check()): ?>
                    <form method="POST" action="<?php echo e(route('customer.cart.add', $book->id)); ?>">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="quantity" value="1">
                        <button class="btn btn-outline" style="color:#fff;border-color:rgba(255,255,255,0.5)">
                            <i class="fas fa-shopping-cart"></i> Tambah Keranjang
                        </button>
                    </form>
                    <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="btn btn-outline" style="color:#fff;border-color:rgba(255,255,255,0.5)">
                        <i class="fas fa-shopping-cart"></i> Tambah Keranjang
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <button class="carousel-arrow carousel-prev" onclick="prevSlide()"><i class="fas fa-chevron-left"></i></button>
    <button class="carousel-arrow carousel-next" onclick="nextSlide()"><i class="fas fa-chevron-right"></i></button>
    <div class="carousel-nav" id="carouselNav"></div>
</section>

<!-- Category Chips -->
<section class="cat-bar">
    <div class="cat-bar-inner">
        <a href="<?php echo e(route('customer.index')); ?>" class="cat-chip <?php echo e(!request('category') ? 'active' : ''); ?>">
            📚 Semua Buku <span class="cat-count"><?php echo e(\App\Models\Product::count()); ?></span>
        </a>
        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('customer.index')); ?>?category=<?php echo e($cat->slug); ?>" class="cat-chip">
            <?php echo e($cat->icon); ?> <?php echo e($cat->name); ?> <span class="cat-count"><?php echo e($cat->products_count); ?></span>
        </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>

<!-- Stats -->
<div class="stats-banner">
    <div class="stat-item">
        <div class="stat-num">10.000+</div>
        <div class="stat-label">Judul Buku</div>
    </div>
    <div class="stat-item">
        <div class="stat-num">500+</div>
        <div class="stat-label">Penerbit Terpercaya</div>
    </div>
    <div class="stat-item">
        <div class="stat-num">50.000+</div>
        <div class="stat-label">Pelanggan Setia</div>
    </div>
    <div class="stat-item">
        <div class="stat-num">24/7</div>
        <div class="stat-label">Layanan Pelanggan</div>
    </div>
</div>

<!-- Featured Books -->
<section class="section">
    <div class="container">
        <h2 class="section-title">Buku Unggulan</h2>
        <p class="section-sub">Koleksi pilihan redaksi untuk Anda</p>
        <div class="divider"></div>
        <div class="book-grid">
            <?php $__currentLoopData = $featuredBooks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('customer.show', $book->slug)); ?>" class="book-card">
                <div class="book-cover-placeholder">
                    <div class="book-icon">📖</div>
                    <div class="book-title-sm"><?php echo e($book->title); ?></div>
                </div>
                <div class="book-info">
                    <div class="book-category"><?php echo e($book->category->name); ?></div>
                    <div class="book-title"><?php echo e($book->title); ?></div>
                    <div class="book-author"><?php echo e($book->author); ?></div>
                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <div class="book-price"><?php echo e($book->formatted_price); ?></div>
                        <?php if($book->stock > 5): ?>
                            <span class="stock-badge">Tersedia</span>
                        <?php elseif($book->stock > 0): ?>
                            <span class="stock-badge low">Sisa <?php echo e($book->stock); ?></span>
                        <?php else: ?>
                            <span class="stock-badge out">Habis</span>
                        <?php endif; ?>
                    </div>
                </div>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div style="text-align:center;margin-top:40px;">
            <a href="<?php echo e(route('customer.index')); ?>" class="btn btn-primary" style="padding:14px 36px;font-size:15px;">
                <i class="fas fa-th-large"></i> Lihat Semua Koleksi
            </a>
        </div>
    </div>
</section>

<!-- Why Us -->
<section class="section" style="background: #fff;">
    <div class="container">
        <h2 class="section-title" style="text-align:center;">Mengapa Prestise?</h2>
        <div class="divider" style="margin: 12px auto 40px;"></div>
        <div class="why-grid">
            <div class="why-card">
                <div class="why-icon">🚚</div>
                <div class="why-title">Pengiriman Cepat</div>
                <div class="why-desc">Didukung kurir terpercaya JNE, J&T, SiCepat. Estimasi 2-5 hari kerja ke seluruh Indonesia.</div>
            </div>
            <div class="why-card">
                <div class="why-icon">✅</div>
                <div class="why-title">Original & Berkualitas</div>
                <div class="why-desc">Semua buku 100% original dari penerbit resmi. Dijamin kualitas terbaik untuk setiap pembelian.</div>
            </div>
            <div class="why-card">
                <div class="why-icon">💳</div>
                <div class="why-title">Pembayaran Mudah</div>
                <div class="why-desc">Transfer bank, COD, atau dompet digital. Transaksi aman dan terlindungi.</div>
            </div>
            <div class="why-card">
                <div class="why-icon">🎁</div>
                <div class="why-title">Bonus & Promo</div>
                <div class="why-desc">Promo menarik setiap minggu. Bonus bookmark dan sampul plastik untuk setiap pembelian.</div>
            </div>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    let current = 0;
    const slides = document.querySelectorAll('.carousel-slide');
    const nav = document.getElementById('carouselNav');
    const carousel = document.getElementById('carousel');

    // Build dots
    slides.forEach((_, i) => {
        const dot = document.createElement('button');
        dot.className = 'carousel-dot' + (i === 0 ? ' active' : '');
        dot.onclick = () => goTo(i);
        nav.appendChild(dot);
    });

    function goTo(n) {
        current = (n + slides.length) % slides.length;
        carousel.style.transform = `translateX(-${current * 100}%)`;
        document.querySelectorAll('.carousel-dot').forEach((d, i) => {
            d.classList.toggle('active', i === current);
        });
    }
    function nextSlide() { goTo(current + 1); }
    function prevSlide() { goTo(current - 1); }

    setInterval(nextSlide, 5000);
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\lenovo\Downloads\toko-buku-prestise\resources\views/home.blade.php ENDPATH**/ ?>