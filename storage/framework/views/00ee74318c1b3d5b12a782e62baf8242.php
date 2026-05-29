<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar – Toko Buku Prestise</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root { --primary:#1a3c5e; --accent:#c8392b; --gold:#d4a843; --cream:#fdf8f0; --dark:#0f1e2d; --border:#e2ddd6; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'DM Sans', sans-serif; min-height: 100vh; display: flex; background: var(--cream); }
        .auth-left {
            flex: 1; background: var(--dark); display: flex; flex-direction: column;
            align-items: center; justify-content: center; padding: 60px;
        }
        .auth-left-content { text-align: center; color: #fff; }
        .auth-brand { font-family: 'Playfair Display', serif; font-size: 36px; font-weight: 900; margin-bottom: 8px; }
        .auth-brand-sub { color: var(--gold); font-size: 12px; letter-spacing: 3px; text-transform: uppercase; }
        .perks { margin-top: 48px; display: flex; flex-direction: column; gap: 16px; text-align: left; }
        .perk { display: flex; align-items: center; gap: 16px; padding: 16px; background: rgba(255,255,255,0.06); border-radius: 10px; }
        .perk-icon { font-size: 28px; }
        .perk-text strong { display: block; color: #fff; font-size: 14px; }
        .perk-text span { font-size: 12px; color: rgba(255,255,255,0.6); }
        .auth-right {
            width: 520px; display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 40px 48px; background: #fff; overflow-y: auto;
        }
        .auth-form-title { font-family: 'Playfair Display', serif; font-size: 28px; color: var(--dark); margin-bottom: 6px; }
        .auth-form-sub { font-size: 14px; color: #6b7a8d; margin-bottom: 28px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-group { margin-bottom: 16px; width: 100%; }
        .form-label { display: block; font-size: 13px; font-weight: 600; color: var(--dark); margin-bottom: 6px; }
        .input-wrap { position: relative; }
        .input-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #a0aec0; font-size: 14px; }
        .form-control {
            width: 100%; padding: 11px 14px 11px 40px; border: 1.5px solid var(--border);
            border-radius: 8px; font-family: 'DM Sans', sans-serif; font-size: 14px;
            background: #fff; color: var(--dark); transition: border-color 0.2s; outline: none;
        }
        .form-control:focus { border-color: var(--primary); }
        .form-error { font-size: 12px; color: var(--accent); margin-top: 4px; }
        .btn {
            width: 100%; padding: 13px; border-radius: 8px; border: none; cursor: pointer;
            font-family: 'DM Sans', sans-serif; font-size: 15px; font-weight: 600; transition: all 0.2s;
        }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: #152e48; }
        .auth-links { text-align: center; font-size: 14px; color: #6b7a8d; margin-top: 16px; }
        .auth-links a { color: var(--primary); font-weight: 600; }
        @media (max-width: 768px) {
            .auth-left { display: none; }
            .auth-right { width: 100%; padding: 40px 24px; }
            .form-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="auth-left">
    <div class="auth-left-content">
        <div style="font-size:72px;margin-bottom:20px;">📚</div>
        <div class="auth-brand">Toko Buku Prestise</div>
        <div class="auth-brand-sub">Bergabunglah bersama kami</div>
        <div class="perks">
            <div class="perk">
                <div class="perk-icon">🚀</div>
                <div class="perk-text">
                    <strong>Pendaftaran Gratis</strong>
                    <span>Daftar mudah, belanja langsung tanpa biaya apapun</span>
                </div>
            </div>
            <div class="perk">
                <div class="perk-icon">📦</div>
                <div class="perk-text">
                    <strong>Lacak Pesanan</strong>
                    <span>Pantau status pesanan Anda secara real-time</span>
                </div>
            </div>
            <div class="perk">
                <div class="perk-icon">🧾</div>
                <div class="perk-text">
                    <strong>Riwayat Transaksi</strong>
                    <span>Simpan dan unduh invoice untuk setiap pembelian</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="auth-right">
    <h1 class="auth-form-title">Buat Akun Baru</h1>
    <p class="auth-form-sub">Daftar sekarang dan mulai petualangan membaca Anda</p>

    <?php if($errors->any()): ?>
    <div style="padding:12px 16px;background:#fdecea;color:#b71c1c;border-radius:8px;font-size:13px;margin-bottom:20px;width:100%;">
        <i class="fas fa-exclamation-circle"></i>
        <ul style="margin:8px 0 0 16px;">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e($e); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('register')); ?>" style="width:100%">
        <?php echo csrf_field(); ?>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Nama Lengkap <span style="color:var(--accent)">*</span></label>
                <div class="input-wrap">
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" name="name" class="form-control" placeholder="Nama lengkap" value="<?php echo e(old('name')); ?>" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Username <span style="color:var(--accent)">*</span></label>
                <div class="input-wrap">
                    <i class="fas fa-at input-icon"></i>
                    <input type="text" name="username" class="form-control" placeholder="username_kamu" value="<?php echo e(old('username')); ?>" required>
                </div>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Email <span style="color:var(--accent)">*</span></label>
            <div class="input-wrap">
                <i class="fas fa-envelope input-icon"></i>
                <input type="email" name="email" class="form-control" placeholder="email@contoh.com" value="<?php echo e(old('email')); ?>" required>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">No. Telepon</label>
            <div class="input-wrap">
                <i class="fas fa-phone input-icon"></i>
                <input type="text" name="phone" class="form-control" placeholder="08xxxxxxxxxx" value="<?php echo e(old('phone')); ?>">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Password <span style="color:var(--accent)">*</span></label>
                <div class="input-wrap">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Konfirmasi Password <span style="color:var(--accent)">*</span></label>
                <div class="input-wrap">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                </div>
            </div>
        </div>
        <button type="submit" class="btn btn-primary" style="margin-top:8px;">
            <i class="fas fa-user-plus"></i> Buat Akun
        </button>
    </form>

    <div class="auth-links">Sudah punya akun? <a href="<?php echo e(route('login')); ?>">Masuk di sini</a></div>
    <div class="auth-links" style="margin-top:6px;"><a href="<?php echo e(route('home')); ?>"><i class="fas fa-arrow-left"></i> Kembali ke beranda</a></div>
</div>
</body>
</html>
<?php /**PATH C:\Users\lenovo\Downloads\toko-buku-prestise\resources\views/auth/register.blade.php ENDPATH**/ ?>