<!DOCTYPE html>
<html lang="id" data-lg-theme="{{ ($cfg['global_theme'] ?? 'zine') === 'liquid' ? 'liquid' : 'zine' }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Daftar Akun Gratis (+ Server)</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/hfzz-store.css?v=4">
</head>
<body>
  <nav class="hf-nav">
    <a class="hf-brand" href="/"><b>PANEL</b> DAFTAR AKUN</a>
    <div class="hf-nav-r">
      <a class="hf-btn sm" href="/auth/login">Login</a>
    </div>
  </nav>

  <div class="reg-outer">
    @if(session('hfzz_error'))
      <div class="hf-alert err">{{ session('hfzz_error') }}</div>
    @endif
    @if($errors->any())
      <div class="hf-alert err">
        @foreach($errors->all() as $err)
          <div>• {{ $err }}</div>
        @endforeach
      </div>
    @endif

    <div class="hf-card">
      <span class="hf-badge">AUTO-SERVER GRATIS</span>
      <h2 style="margin-top:10px; font-size:21px;">Buat Akun &amp; Server Langsung Aktif</h2>
      <p class="hf-muted" style="margin:0 0 10px;">{{ $cfg['register_notice'] ?: 'Setiap pendaftaran baru otomatis mendapatkan 1 server gratis dengan spesifikasi:' }}</p>

      <div class="hf-specs">
        <div class="hf-spec">
          <small>RAM</small>
          <strong>{{ number_format((int)$cfg['free_ram_mb'] / 1024, 1, ',', '.') }} GB</strong>
          <small>{{ $cfg['free_ram_mb'] }} MB</small>
        </div>
        <div class="hf-spec">
          <small>Disk</small>
          <strong>{{ number_format((int)$cfg['free_disk_mb'] / 1024, 0, ',', '.') }} GB</strong>
          <small>{{ $cfg['free_disk_mb'] }} MB</small>
        </div>
        <div class="hf-spec">
          <small>CPU</small>
          <strong>{{ $cfg['free_cpu'] }}%</strong>
          <small>Dedicated</small>
        </div>
      </div>

      @if(($cfg['register_enabled'] ?? '1') !== '1')
        <div class="hf-alert err">Pendaftaran akun sedang ditutup sementara.</div>
        <a class="hf-btn wa" style="width:100%;" target="_blank" href="https://wa.me/{{ $cfg['admin_wa'] }}?text={{ urlencode('Halo admin, mau tanya pendaftaran akun panel.') }}">Chat WhatsApp Admin</a>
      @else
        <form method="POST" action="/register" style="margin-top:14px;">
          @csrf
          <div class="hf-row c2">
            <div>
              <label class="hf-lbl">Nama Depan</label>
              <input class="hf-inp" type="text" name="name_first" value="{{ old('name_first') }}" required placeholder="Contoh: Budi">
            </div>
            <div>
              <label class="hf-lbl">Nama Belakang</label>
              <input class="hf-inp" type="text" name="name_last" value="{{ old('name_last') }}" placeholder="Opsional">
            </div>
          </div>
          <div class="hf-row">
            <div>
              <label class="hf-lbl">Username Panel (tanpa spasi)</label>
              <input class="hf-inp" type="text" name="username" value="{{ old('username') }}" required placeholder="contoh: budi01">
            </div>
            <div>
              <label class="hf-lbl">Email</label>
              <input class="hf-inp" type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com">
            </div>
            <div>
              <label class="hf-lbl">Nama Server Gratis (Opsional)</label>
              <input class="hf-inp" type="text" name="server_name" value="{{ old('server_name') }}" placeholder="Kosongkan untuk otomatis">
            </div>
          </div>
          <div class="hf-row c2">
            <div>
              <label class="hf-lbl">Password</label>
              <input class="hf-inp" type="password" name="password" required minlength="8" placeholder="Min. 8 karakter">
            </div>
            <div>
              <label class="hf-lbl">Ulangi Password</label>
              <input class="hf-inp" type="password" name="password_confirmation" required minlength="8" placeholder="Ketik ulang">
            </div>
          </div>
          <button class="hf-btn pri" type="submit" style="width:100%; padding:12px; margin-top:4px;">Daftar &amp; Masuk Dashboard</button>
        </form>
        <p class="hf-muted" style="text-align:center; margin:14px 0 0;">
          Sisa slot port node: <strong>{{ $freeAlloc }}</strong> &bull;
          Sudah punya akun? <a href="/auth/login" style="color:var(--txt); font-weight:700;">Login</a>
        </p>
      @endif
    </div>

    <div style="text-align:center;">
      <a class="hf-btn wa sm" target="_blank" href="https://wa.me/{{ $cfg['admin_wa'] }}?text={{ urlencode('Halo admin, saya butuh bantuan pendaftaran panel.') }}">Butuh Bantuan? Chat WA Admin</a>
    </div>
  </div>

<!-- HFZZ-DRAWER-START -->
<script src="/hfzz-drawer.js?v=2" defer></script>
<!-- HFZZ-DRAWER-END -->
</body>
</html>
