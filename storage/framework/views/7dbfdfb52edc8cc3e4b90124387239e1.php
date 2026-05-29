<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk – Toko Buku Prestise</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root { --primary:#1a3c5e; --accent:#c8392b; --gold:#d4a843; --cream:#fdf8f0; --dark:#0f1e2d; --border:#e2ddd6; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh; display: flex;
            background: var(--cream);
        }
        .auth-left {
            flex: 1; background: var(--primary);
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 60px; position: relative; overflow: hidden;
        }
        .auth-left::before {
            content: ''; position: absolute; inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .auth-left-content { position: relative; text-align: center; color: #fff; }
        .auth-brand { font-family: 'Playfair Display', serif; font-size: 36px; font-weight: 900; margin-bottom: 8px; }
        .auth-brand-sub { color: var(--gold); font-size: 12px; letter-spacing: 3px; text-transform: uppercase; }
        .auth-quote {
            margin-top: 48px; padding: 24px;
            background: rgba(255,255,255,0.08); border-radius: 12px;
            border-left: 3px solid var(--gold);
            font-family: 'Playfair Display', serif;
            font-size: 18px; font-style: italic; line-height: 1.7;
        }
        .auth-quote cite { display: block; font-size: 12px; color: var(--gold); font-style: normal; margin-top: 12px; letter-spacing: 1px; }
        .auth-books { font-size: 80px; margin-bottom: 24px; }
        .auth-right {
            width: 480px; display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 60px 48px; background: #fff;
        }
        .auth-form-title { font-family: 'Playfair Display', serif; font-size: 28px; color: var(--dark); margin-bottom: 6px; }
        .auth-form-sub { font-size: 14px; color: #6b7a8d; margin-bottom: 36px; }
        .form-group { margin-bottom: 20px; width: 100%; }
        .form-label { display: block; font-size: 13px; font-weight: 600; color: var(--dark); margin-bottom: 6px; }
        .input-wrap { position: relative; }
        .input-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #a0aec0; font-size: 14px; }
        .form-control {
            width: 100%; padding: 12px 14px 12px 40px; border: 1.5px solid var(--border);
            border-radius: 8px; font-family: 'DM Sans', sans-serif; font-size: 14px;
            background: #fff; color: var(--dark); transition: border-color 0.2s; outline: none;
        }
        .form-control:focus { border-color: var(--primary); }
        .form-error { font-size: 12px; color: var(--accent); margin-top: 4px; }
        .form-check { display: flex; align-items: center; gap: 8px; font-size: 13px; color: #6b7a8d; }
        .btn {
            width: 100%; padding: 13px; border-radius: 8px; border: none; cursor: pointer;
            font-family: 'DM Sans', sans-serif; font-size: 15px; font-weight: 600;
            transition: all 0.2s;
        }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: #152e48; }
        .divider-text {
            display: flex; align-items: center; gap: 12px;
            margin: 20px 0; width: 100%; color: #a0aec0; font-size: 13px;
        }
        .divider-text::before, .divider-text::after { content: ''; flex: 1; height: 1px; background: var(--border); }
        .auth-links { text-align: center; font-size: 14px; color: #6b7a8d; margin-top: 20px; }
        .auth-links a { color: var(--primary); font-weight: 600; }
        .alert { padding: 12px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 20px; width: 100%; }
        .alert-error { background: #fdecea; color: #b71c1c; border: 1px solid #f44336; }
        @media (max-width: 768px) {
            .auth-left { display: none; }
            .auth-right { width: 100%; padding: 40px 24px; }
        }
    </style>
</head>
<body>
<div class="auth-left">
    <div class="auth-left-content">
        <div class="auth-books">📚</div>
        <div class="auth-brand">Toko Buku Prestise</div>
        <div class="auth-brand-sub">Temukan dunia dalam sebuah buku</div>
        <blockquote class="auth-quote">
            "Membaca adalah jendela dunia. Setiap buku membuka pintu menuju petualangan baru."
            <cite>— Andrea Hirata</cite>
        </blockquote>
    </div>
</div>

<div class="auth-right">
    <h1 class="auth-form-title">Selamat Datang!</h1>
    <p class="auth-form-sub">Masuk untuk melanjutkan belanja buku Anda</p>

    <?php if($errors->any()): ?>
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i> <?php echo e($errors->first()); ?>

    </div>
    <?php endif; ?>

    <?php if(session('success')): ?>
    <div class="alert" style="background:#e8f5e9;color:#1b5e20;border:1px solid #4caf50;">
        <i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?>

    </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('login')); ?>" style="width:100%">
        <?php echo csrf_field(); ?>
        <div class="form-group">
            <label class="form-label">Email atau Username</label>
            <div class="input-wrap">
                <i class="fas fa-user input-icon"></i>
                <input type="text" name="email" class="form-control" placeholder="email@contoh.com atau username" value="<?php echo e(old('email')); ?>" required autofocus>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Password</label>
            <div class="input-wrap">
                <i class="fas fa-lock input-icon"></i>
                <input type="password" name="password" class="form-control" placeholder="Kata sandi Anda" required>
            </div>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
            <label class="form-check">
                <input type="checkbox" name="remember"> Ingat saya
            </label>
        </div>
        <button type="submit" class="btn btn-primary"><i class="fas fa-sign-in-alt"></i> Masuk</button>
    </form>

    <div class="divider-text">atau</div>

    <div class="auth-links">
        Belum punya akun? <a href="<?php echo e(route('register')); ?>">Daftar sekarang</a>
    </div>
    <div class="auth-links" style="margin-top:8px;">
        <a href="<?php echo e(route('home')); ?>"><i class="fas fa-arrow-left"></i> Kembali ke beranda</a>
    </div>

    <div style="margin-top:32px;padding:16px;background:#f9f7f4;border-radius:8px;font-size:12px;color:#6b7a8d;width:100%;">
        <strong>Demo:</strong><br>
        Admin: admin@tokobukuprestise.com / admin123<br>
        Pelanggan: budi@email.com / pelanggan123
    </div>
</div>
</body>
</html>
<?php /**PATH C:\Users\lenovo\Downloads\toko-buku-prestise\resources\views/auth/login.blade.php ENDPATH**/ ?>