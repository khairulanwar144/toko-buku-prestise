@extends('layouts.app')

@section('title', 'Profil Saya – Toko Buku Prestise')

@push('styles')
<style>
    .profile-layout { display: grid; grid-template-columns: 280px 1fr; gap: 32px; padding: 40px 0; }
    .profile-sidebar {}
    .profile-avatar-card { background: var(--primary); border-radius: 14px; padding: 32px 24px; text-align: center; color: #fff; margin-bottom: 16px; }
    .avatar-circle { width: 80px; height: 80px; background: var(--gold); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: 700; color: var(--dark); margin: 0 auto 16px; }
    .avatar-name { font-family: 'Playfair Display', serif; font-size: 20px; margin-bottom: 4px; }
    .avatar-email { font-size: 12px; color: rgba(255,255,255,.7); }
    .avatar-since { font-size: 11px; color: rgba(255,255,255,.5); margin-top: 8px; }
    .profile-nav-card { background: #fff; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,.06); overflow: hidden; }
    .profile-nav-item { display: flex; align-items: center; gap: 12px; padding: 14px 20px; font-size: 14px; color: var(--dark); border-bottom: 1px solid var(--border); transition: all .2s; cursor: pointer; }
    .profile-nav-item:last-child { border-bottom: none; }
    .profile-nav-item:hover, .profile-nav-item.active { background: #f0f4f8; color: var(--primary); }
    .profile-nav-item .nav-icon { width: 20px; text-align: center; color: var(--muted); }

    .profile-main {}
    .profile-section { background: #fff; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,.06); overflow: hidden; margin-bottom: 24px; }
    .profile-section-header { padding: 20px 24px; border-bottom: 1px solid var(--border); }
    .profile-section-header h3 { font-family: 'Playfair Display', serif; font-size: 18px; color: var(--primary); }
    .profile-section-body { padding: 24px; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .form-group { margin-bottom: 16px; }
    .form-label { display: block; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; color: var(--muted); margin-bottom: 6px; }
    .form-control { width: 100%; padding: 11px 14px; border: 1.5px solid var(--border); border-radius: 8px; font-family: 'DM Sans', sans-serif; font-size: 14px; color: var(--dark); outline: none; transition: border-color .2s; }
    .form-control:focus { border-color: var(--primary); }
    .btn { display: inline-flex; align-items: center; gap: 8px; padding: 10px 22px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; border: none; transition: all .2s; font-family: 'DM Sans', sans-serif; }
    .btn-primary { background: var(--primary); color: #fff; }
    .btn-primary:hover { background: #152e48; }
    .flash { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; background: #e8f5e9; color: #1b5e20; border-left: 4px solid #4caf50; }

    /* Transactions */
    .transaction-card { border: 1.5px solid var(--border); border-radius: 10px; margin-bottom: 16px; overflow: hidden; transition: border-color .2s; }
    .transaction-card:hover { border-color: var(--primary); }
    .transaction-card-header { padding: 14px 18px; background: #fafafa; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border); }
    .transaction-invoice { font-weight: 700; font-size: 14px; color: var(--primary); }
    .transaction-date { font-size: 12px; color: var(--muted); }
    .badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
    .badge-pending { background: #fff3e0; color: #e65100; }
    .badge-confirmed { background: #e3f2fd; color: #1565c0; }
    .badge-shipped { background: #e8eaf6; color: #283593; }
    .badge-delivered { background: #e8f5e9; color: #1b5e20; }
    .badge-cancelled { background: #fdecea; color: #b71c1c; }
    .transaction-card-body { padding: 14px 18px; }
    .transaction-items-list { font-size: 13px; color: var(--muted); margin-bottom: 10px; }
    .transaction-footer { display: flex; justify-content: space-between; align-items: center; }
    .transaction-total { font-family: 'Playfair Display', serif; font-size: 17px; color: var(--accent); font-weight: 700; }
    .btn-invoice { font-size: 12px; padding: 7px 14px; background: var(--primary); color: #fff; border-radius: 7px; border: none; cursor: pointer; font-family: 'DM Sans', sans-serif; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
    .btn-invoice:hover { background: #152e48; }

    @media(max-width:768px){.profile-layout{grid-template-columns:1fr;}.form-row{grid-template-columns:1fr;}}
</style>
@endpush

@section('content')
<div class="container">
    <div class="profile-layout">
        <!-- Sidebar -->
        <div class="profile-sidebar">
            <div class="profile-avatar-card">
                <div class="avatar-circle">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                <div class="avatar-name">{{ $user->name }}</div>
                <div class="avatar-email">{{ $user->email }}</div>
                <div class="avatar-since">Bergabung {{ $user->created_at->format('F Y') }}</div>
            </div>
            <div class="profile-nav-card">
                <div class="profile-nav-item active" onclick="showTab('edit')">
                    <span class="nav-icon"><i class="fas fa-user-edit"></i></span> Edit Profil
                </div>
                <div class="profile-nav-item" onclick="showTab('history')">
                    <span class="nav-icon"><i class="fas fa-history"></i></span> Riwayat Transaksi
                </div>
                <div class="profile-nav-item" onclick="showTab('password')">
                    <span class="nav-icon"><i class="fas fa-lock"></i></span> Ubah Password
                </div>
                <a href="{{ route('customer.index') }}" class="profile-nav-item">
                    <span class="nav-icon"><i class="fas fa-book"></i></span> Lanjut Belanja
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="profile-nav-item" style="width:100%;background:none;border:none;text-align:left;color:var(--accent);font-family:'DM Sans',sans-serif;">
                        <span class="nav-icon"><i class="fas fa-sign-out-alt"></i></span> Keluar
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="profile-main">
            @if(session('success'))
            <div class="flash"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
            @endif

            <!-- Edit Profile Tab -->
            <div id="tab-edit" class="profile-section">
                <div class="profile-section-header">
                    <h3><i class="fas fa-user-edit"></i> Edit Profil</h3>
                </div>
                <div class="profile-section-body">
                    <form method="POST" action="{{ route('customer.profile.update') }}">
                        @csrf
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" value="{{ old('username', $user->username) }}" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="form-group" style="margin-bottom:24px;">
                            <label class="form-label">Alamat</label>
                            <textarea name="address" class="form-control" rows="3" placeholder="Alamat lengkap Anda">{{ old('address', $user->address) }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>

            <!-- Password Tab (hidden by default) -->
            <div id="tab-password" class="profile-section" style="display:none;">
                <div class="profile-section-header">
                    <h3><i class="fas fa-lock"></i> Ubah Password</h3>
                </div>
                <div class="profile-section-body">
                    <form method="POST" action="{{ route('customer.profile.update') }}">
                        @csrf
                        <!-- Keep other fields hidden -->
                        <input type="hidden" name="name" value="{{ $user->name }}">
                        <input type="hidden" name="username" value="{{ $user->username }}">
                        <div class="form-group">
                            <label class="form-label">Password Baru</label>
                            <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter">
                        </div>
                        <div class="form-group" style="margin-bottom:24px;">
                            <label class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-key"></i> Ubah Password
                        </button>
                    </form>
                </div>
            </div>

            <!-- Transaction History Tab -->
            <div id="tab-history" class="profile-section" style="display:none;">
                <div class="profile-section-header">
                    <h3><i class="fas fa-history"></i> Riwayat Transaksi</h3>
                </div>
                <div class="profile-section-body">
                    @if($transactions->isEmpty())
                    <div style="text-align:center;padding:40px;color:var(--muted);">
                        <div style="font-size:48px;margin-bottom:16px;">📦</div>
                        <p>Belum ada transaksi. <a href="{{ route('customer.index') }}" style="color:var(--primary);font-weight:600;">Mulai belanja!</a></p>
                    </div>
                    @else
                    @foreach($transactions as $t)
                    <div class="transaction-card">
                        <div class="transaction-card-header">
                            <div>
                                <div class="transaction-invoice">{{ $t->invoice_number }}</div>
                                <div class="transaction-date">{{ $t->created_at->format('d F Y, H:i') }}</div>
                            </div>
                            <span class="badge badge-{{ $t->status }}">{{ ucfirst($t->status) }}</span>
                        </div>
                        <div class="transaction-card-body">
                            <div class="transaction-items-list">
                                @foreach($t->items->take(2) as $item)
                                <div>📖 {{ $item->product_title }} × {{ $item->quantity }}</div>
                                @endforeach
                                @if($t->items->count() > 2)
                                <div style="color:var(--muted);">+{{ $t->items->count() - 2 }} buku lainnya</div>
                                @endif
                            </div>
                            <div class="transaction-footer">
                                <div>
                                    <div style="font-size:11px;color:var(--muted);margin-bottom:3px;">Total Pembayaran</div>
                                    <div class="transaction-total">Rp {{ number_format($t->total, 0, ',', '.') }}</div>
                                </div>
                                <div style="display:flex;gap:8px;">
                                    <a href="{{ route('customer.invoice', $t->id) }}" class="btn-invoice" target="_blank">
                                        <i class="fas fa-print"></i> Invoice
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    <div style="margin-top:16px;">{{ $transactions->links() }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function showTab(tab) {
    document.querySelectorAll('[id^="tab-"]').forEach(el => el.style.display = 'none');
    document.getElementById('tab-' + tab).style.display = 'block';
    document.querySelectorAll('.profile-nav-item').forEach(el => el.classList.remove('active'));
    event.currentTarget.classList.add('active');
}
</script>
@endpush
