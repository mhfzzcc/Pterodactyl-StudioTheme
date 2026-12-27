<!DOCTYPE html>
<html lang="id" data-lg-theme="{{ ($cfg['global_theme'] ?? 'zine') === 'liquid' ? 'liquid' : 'zine' }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Settings Store, QRIS &amp; Template Pembayaran (Admin)</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/hfzz-store.css?v=4">
</head>
<body>
  <nav class="hf-nav">
    <a class="hf-brand" href="/admin/hfzz-store/settings"><b>ADMIN</b> SETTINGS STORE</a>
    <div class="hf-nav-r">
      <form method="POST" action="/admin/hfzz-store/theme" style="display:inline;">
        @csrf
        <input type="hidden" name="theme" value="{{ ($cfg['global_theme'] ?? 'zine') === 'liquid' ? 'zine' : 'liquid' }}">
        <button type="submit" class="hf-theme-btn" title="Klik untuk ganti tema global semua user">TEMA: {{ strtoupper($cfg['global_theme'] ?? 'zine') }}</button>
      </form>
      <a class="hf-btn sm" href="/admin/hfzz-store">Store &amp; Orders @if($pendingTotal > 0)({{ $pendingTotal }})@endif</a>
      <a class="hf-btn sm" href="/admin/hfzz-store#inbox">Live Chat @if($unreadTotal > 0)({{ $unreadTotal }})@endif</a>
      <a class="hf-btn sm" href="/admin">Admin Panel</a>
    </div>
  </nav>

  <div class="hf-wrap">
    @if(session('hfzz_success'))
      <div class="hf-alert ok">{{ session('hfzz_success') }}</div>
    @endif
    @if(session('hfzz_error'))
      <div class="hf-alert err">{{ session('hfzz_error') }}</div>
    @endif

    <form method="POST" action="/admin/hfzz-store/settings" enctype="multipart/form-data">
      @csrf

      <div class="hf-card" id="qris">
        <h2>Gambar QRIS Pembayaran <span class="hf-badge {{ $qrisExists ? 'ok' : 'pend' }}">{{ $qrisExists ? 'TERPASANG' : 'BELUM ADA' }}</span></h2>
        <p class="hf-muted" style="margin:0 0 12px;">Jika diunggah, gambar QRIS otomatis tampil di halaman <strong>/store</strong> dan tombol <strong>Lihat QRIS</strong> di Live Chat member.</p>
        <div class="hf-row c2" style="align-items:start;">
          <div>
            <label class="hf-lbl">Upload Gambar QRIS (JPG / PNG / WEBP, maks. 4 MB)</label>
            <input class="hf-inp" type="file" id="qris-file-input" name="qris_image" accept="image/jpeg,image/png,image/webp">
            <div id="qris-file-meta" class="hf-muted" style="margin-top:6px;"></div>
            @if($qrisExists)
              <label style="display:flex; align-items:center; gap:6px; margin-top:10px; font-size:12px; font-weight:700;">
                <input type="checkbox" id="qris-remove-chk" name="remove_qris" value="1"> Hapus gambar QRIS saat ini
              </label>
            @endif
            <button type="submit" class="hf-btn pri" style="margin-top:12px; width:100%; padding:11px;">Upload &amp; Simpan QRIS</button>
          </div>
          <div>
            <div id="qris-preview-box" class="hf-qris-box" style="margin-top:0;">
              @if($qrisExists)
                <a href="/store/qris-image?v={{ $qrisVersion }}" target="_blank" rel="noopener">
                  <img class="hf-qris-img" src="/store/qris-image?v={{ $qrisVersion }}" alt="QRIS Saat Ini">
                </a>
                <div class="hf-muted" style="margin-top:6px;">QRIS aktif saat ini.</div>
              @else
                <span class="hf-muted">Belum ada gambar QRIS diunggah.</span>
              @endif
            </div>
          </div>
        </div>
      </div>

      <div class="hf-card" id="auto-reply">
        <h2>Template Auto-Reply Pembayaran Live Chat <span class="hf-badge">KHUSUS ADMIN</span></h2>
        <p class="hf-muted" style="margin:0 0 12px;">
          Otomatis terkirim sebagai balasan <strong>ADMIN</strong> saat member mengirim form order baru/upgrade. Upload bukti transfer oleh member tidak memicu auto-reply ulang.
        </p>

        <div class="hf-row c3" style="align-items:center;">
          <label><input type="checkbox" name="auto_reply_enabled" value="1" {{ ($cfg['auto_reply_enabled'] ?? '1') === '1' ? 'checked' : '' }}> Aktifkan Auto-Reply Form Order</label>
          <label><input type="checkbox" name="auto_reply_keyword_enabled" value="1" {{ ($cfg['auto_reply_keyword_enabled'] ?? '1') === '1' ? 'checked' : '' }}> Aktifkan Kata Kunci di Chat</label>
          <div>
            <label class="hf-lbl">Jeda Anti-Spam Kata Kunci (Menit)</label>
            <input class="hf-inp" type="number" min="0" max="1440" name="auto_reply_cooldown_min" value="{{ $cfg['auto_reply_cooldown_min'] ?? 10 }}">
          </div>
        </div>

        <div class="hf-row c2" style="align-items:start;">
          <div>
            <label class="hf-lbl">Isi Template Balasan Pembayaran</label>
            <textarea class="hf-ta" rows="11" id="tpl-input" name="payment_reply_template" maxlength="2500" style="font-family:var(--mono); font-size:12px; line-height:1.5;">{{ $cfg['payment_reply_template'] ?? $defaultTemplate }}</textarea>
            <div class="hf-presets" style="margin-top:8px;">
              <button type="button" onclick="resetDefaultTpl()">Reset ke Default</button>
              <button type="button" onclick="insertTag('{order_code}')">+ {order_code}</button>
              <button type="button" onclick="insertTag('{type}')">+ {type}</button>
              <button type="button" onclick="insertTag('{server_name}')">+ {server_name}</button>
              <button type="button" onclick="insertTag('{total}')">+ {total}</button>
              <button type="button" onclick="insertTag('{wa}')">+ {wa}</button>
              <button type="button" onclick="insertTag('{username}')">+ {username}</button>
            </div>
            <div class="hf-muted" style="margin-top:6px;">Placeholder lain: <code>{ram_mb}</code>, <code>{disk_mb}</code>, <code>{cpu_pct}</code>.</div>
          </div>

          <div>
            <label class="hf-lbl">Preview Balasan di Live Chat Member</label>
            <div class="hf-chat-box" style="height:auto; min-height:220px;">
              <div class="hf-msg u" style="max-width:92%;">[ORDER ORD-7K2P9Q] Upgrade Server — bot-wa
+ RAM: 1000 MB — Rp 1.200
Total Bayar: Rp 1.200
Mohon info metode pembayaran ya admin.<time>KAMU • BARUSAN</time></div>
              <div class="hf-msg a" id="tpl-preview" style="max-width:95%;"></div>
            </div>
          </div>
        </div>
      </div>

      <div class="hf-card" id="limits">
        <h2>Limit Order &amp; Cek Kapasitas Node</h2>
        <div class="hf-row c3">
          <div>
            <label class="hf-lbl">Maks. RAM / Order (unit × 500 MB)</label>
            <input class="hf-inp" type="number" min="1" name="max_ram_units" value="{{ $cfg['max_ram_units'] ?? 32 }}">
            <div class="hf-muted" style="margin-top:3px;">32 = 16.000 MB (16 GB)</div>
          </div>
          <div>
            <label class="hf-lbl">Maks. Disk / Order (unit × 500 MB)</label>
            <input class="hf-inp" type="number" min="1" name="max_disk_units" value="{{ $cfg['max_disk_units'] ?? 100 }}">
            <div class="hf-muted" style="margin-top:3px;">100 = 50.000 MB (50 GB)</div>
          </div>
          <div>
            <label class="hf-lbl">Maks. CPU / Order (unit × 50%)</label>
            <input class="hf-inp" type="number" min="1" name="max_cpu_units" value="{{ $cfg['max_cpu_units'] ?? 16 }}">
            <div class="hf-muted" style="margin-top:3px;">16 = 800%</div>
          </div>
        </div>
        <div class="hf-row c2" style="align-items:center;">
          <div>
            <label class="hf-lbl">Maks. Order Pending per Member (0 = bebas)</label>
            <input class="hf-inp" type="number" min="0" name="max_pending_orders" value="{{ $cfg['max_pending_orders'] ?? 2 }}">
          </div>
          <label><input type="checkbox" name="check_node_capacity" value="1" {{ ($cfg['check_node_capacity'] ?? '1') === '1' ? 'checked' : '' }}> Cek sisa RAM/Disk Node sebelum auto-server / approve</label>
        </div>
      </div>

      <div class="hf-card" id="general">
        <h2>Tema Global, Saklar Fitur &amp; WhatsApp Admin</h2>
        <div class="hf-row c2">
          <div>
            <label class="hf-lbl">Tema Global Panel (Hanya Admin Bisa Ganti)</label>
            <select class="hf-sel" name="global_theme">
              <option value="zine" {{ ($cfg['global_theme'] ?? 'zine') === 'zine' ? 'selected' : '' }}>ZINE / MANGA (Kuning &amp; Hitam)</option>
              <option value="liquid" {{ ($cfg['global_theme'] ?? 'zine') === 'liquid' ? 'selected' : '' }}>LIQUID GLASS (Biru Gelap)</option>
            </select>
          </div>
          <div>
            <label class="hf-lbl">Nomor WhatsApp Admin</label>
            <input class="hf-inp" type="text" id="wa-input" name="admin_wa" value="{{ $cfg['admin_wa'] }}" placeholder="628567897721">
          </div>
        </div>
        <div class="hf-row c3" style="margin-top:8px;">
          <label><input type="checkbox" name="register_enabled" value="1" {{ ($cfg['register_enabled'] ?? '1') === '1' ? 'checked' : '' }}> Buka Pendaftaran Umum</label>
          <label><input type="checkbox" name="auto_server_enabled" value="1" {{ ($cfg['auto_server_enabled'] ?? '1') === '1' ? 'checked' : '' }}> Auto-Buat Server Gratis</label>
          <label><input type="checkbox" name="store_enabled" value="1" {{ ($cfg['store_enabled'] ?? '1') === '1' ? 'checked' : '' }}> Aktifkan Menu Order</label>
        </div>
      </div>

      <div class="hf-card" id="free-server">
        <h2>Spesifikasi Server Gratis (Saat Daftar)</h2>
        <div class="hf-row c3">
          <div><label class="hf-lbl">RAM Gratis (MB)</label><input class="hf-inp" type="number" name="free_ram_mb" value="{{ $cfg['free_ram_mb'] }}"></div>
          <div><label class="hf-lbl">Disk Gratis (MB)</label><input class="hf-inp" type="number" name="free_disk_mb" value="{{ $cfg['free_disk_mb'] }}"></div>
          <div><label class="hf-lbl">CPU Gratis (%)</label><input class="hf-inp" type="number" name="free_cpu" value="{{ $cfg['free_cpu'] }}"></div>
        </div>
        <div class="hf-row c2">
          <div><label class="hf-lbl">Max Akun Gratis / IP (0 = bebas)</label><input class="hf-inp" type="number" name="max_free_per_ip" value="{{ $cfg['max_free_per_ip'] }}"></div>
          <div><label class="hf-lbl">Teks Info Halaman Daftar</label><input class="hf-inp" type="text" name="register_notice" value="{{ $cfg['register_notice'] ?? '' }}"></div>
        </div>
      </div>

      <div class="hf-card" id="pricing">
        <h2>Harga Store &amp; Teks Halaman Checkout</h2>
        <div class="hf-row c2">
          <div><label class="hf-lbl">Harga RAM Server Baru (Rp / 500MB)</label><input class="hf-inp" type="number" name="ram_new_per_500mb" value="{{ $cfg['ram_new_per_500mb'] }}"></div>
          <div><label class="hf-lbl">Harga RAM Upgrade Lama (Rp / 500MB)</label><input class="hf-inp" type="number" name="ram_upg_per_500mb" value="{{ $cfg['ram_upg_per_500mb'] }}"></div>
        </div>
        <div class="hf-row c2">
          <div><label class="hf-lbl">Harga Disk Flat (Rp / 500MB)</label><input class="hf-inp" type="number" name="disk_per_500mb" value="{{ $cfg['disk_per_500mb'] }}"></div>
          <div><label class="hf-lbl">Harga CPU Flat (Rp / 50%)</label><input class="hf-inp" type="number" name="cpu_per_50" value="{{ $cfg['cpu_per_50'] }}"></div>
        </div>
        <div class="hf-row c2">
          <div><label class="hf-lbl">Catatan Pendek di Bawah Form Order</label><textarea class="hf-ta" rows="2" name="payment_info">{{ $cfg['payment_info'] ?? '' }}</textarea></div>
          <div><label class="hf-lbl">Banner Pengumuman Store (opsional)</label><textarea class="hf-ta" rows="2" name="store_notice">{{ $cfg['store_notice'] ?? '' }}</textarea></div>
        </div>
      </div>

      <div class="hf-card" id="provisioning">
        <h2>Default Provisioning Server</h2>
        <div class="hf-row c2">
          <div>
            <label class="hf-lbl">Node Default</label>
            <select class="hf-sel" name="default_node_id">
              @foreach($nodes as $n)
                <option value="{{ $n->id }}" {{ (string)$n->id === (string)$cfg['default_node_id'] ? 'selected' : '' }}>{{ $n->name }} (#{{ $n->id }})</option>
              @endforeach
            </select>
          </div>
          <div>
            <label class="hf-lbl">Egg Default</label>
            <select class="hf-sel" name="default_egg_id">
              @foreach($eggs as $e)
                <option value="{{ $e->id }}" {{ (string)$e->id === (string)$cfg['default_egg_id'] ? 'selected' : '' }}>{{ $e->name }} (#{{ $e->id }})</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="hf-row c3">
          <div><label class="hf-lbl">Default Databases</label><input class="hf-inp" type="number" name="default_databases" value="{{ $cfg['default_databases'] }}"></div>
          <div><label class="hf-lbl">Default Allocations</label><input class="hf-inp" type="number" name="default_allocations" value="{{ $cfg['default_allocations'] }}"></div>
          <div><label class="hf-lbl">Default Backups</label><input class="hf-inp" type="number" name="default_backups" value="{{ $cfg['default_backups'] }}"></div>
        </div>
        <div class="hf-row c2">
          <div><label class="hf-lbl">Default Swap (MB)</label><input class="hf-inp" type="number" name="default_swap" value="{{ $cfg['default_swap'] ?? 0 }}"></div>
          <div><label class="hf-lbl">Default Block IO (10-1000)</label><input class="hf-inp" type="number" name="default_io" value="{{ $cfg['default_io'] ?? 500 }}"></div>
        </div>
        <div class="hf-row c2">
          <label><input type="checkbox" name="start_on_completion" value="1" {{ ($cfg['start_on_completion'] ?? '0') === '1' ? 'checked' : '' }}> Start otomatis setelah install</label>
          <label><input type="checkbox" name="oom_disabled" value="1" {{ ($cfg['oom_disabled'] ?? '1') === '1' ? 'checked' : '' }}> Matikan OOM Killer</label>
        </div>

        <button type="submit" class="hf-btn pri" style="padding:13px 22px; margin-top:8px; width:100%;">Simpan Semua Settings Store</button>
      </div>
    </form>
  </div>

  <script>
    var DEFAULT_TPL = @json($defaultTemplate);
    var tplEl = document.getElementById('tpl-input');
    var waEl = document.getElementById('wa-input');
    var pvEl = document.getElementById('tpl-preview');

    function updatePreview(){
      var wa = (waEl.value || '628567897721').replace(/\D+/g, '');
      if (wa.indexOf('0') === 0) wa = '62' + wa.slice(1);
      var txt = (tplEl.value || DEFAULT_TPL)
        .replace(/\{order_code\}/g, 'ORD-7K2P9Q')
        .replace(/\{type\}/g, 'Upgrade Server')
        .replace(/\{server_name\}/g, 'bot-wa')
        .replace(/\{ram_mb\}/g, '1000')
        .replace(/\{disk_mb\}/g, '0')
        .replace(/\{cpu_pct\}/g, '0')
        .replace(/\{total\}/g, 'Rp 1.200')
        .replace(/\{username\}/g, 'budi01')
        .replace(/\{wa\}/g, wa || '628567897721');
      pvEl.innerHTML = '';
      pvEl.appendChild(document.createTextNode(txt));
      var tm = document.createElement('time');
      tm.textContent = 'ADMIN • AUTO-REPLY PEMBAYARAN';
      pvEl.appendChild(tm);
    }
    function resetDefaultTpl(){ tplEl.value = DEFAULT_TPL; updatePreview(); }
    function insertTag(tag){
      var s = tplEl.selectionStart || tplEl.value.length;
      var e = tplEl.selectionEnd || tplEl.value.length;
      tplEl.value = tplEl.value.slice(0, s) + tag + tplEl.value.slice(e);
      tplEl.focus();
      tplEl.selectionStart = tplEl.selectionEnd = s + tag.length;
      updatePreview();
    }
    tplEl.addEventListener('input', updatePreview);
    waEl.addEventListener('input', updatePreview);
    updatePreview();
  </script>
  <!-- HFZZ-DRAWER-START -->
  <script src="/hfzz-drawer.js?v=2" defer></script>
  <!-- HFZZ-DRAWER-END -->

<!-- HFZZ-QRIS-UI-START -->
<script>
(function(){
  var inp = document.getElementById('qris-file-input');
  var meta = document.getElementById('qris-file-meta');
  var box = document.getElementById('qris-preview-box');
  var rm = document.getElementById('qris-remove-chk');
  if (!inp || !box) return;

  var origNodes = Array.prototype.slice.call(box.childNodes).map(function(n){ return n.cloneNode(true); });
  var objUrl = null;

  inp.addEventListener('change', function(){
    if (objUrl) { URL.revokeObjectURL(objUrl); objUrl = null; }
    var f = inp.files && inp.files[0];
    if (!f) {
      if (meta) meta.textContent = '';
      box.innerHTML = '';
      origNodes.forEach(function(n){ box.appendChild(n.cloneNode(true)); });
      return;
    }
    if (rm) rm.checked = false;
    var mb = f.size / (1024 * 1024);
    if (meta) {
      meta.textContent = 'Dipilih: ' + f.name + ' (' + mb.toFixed(2) + ' MB)' + (mb > 4 ? ' — terlalu besar, maks. 4 MB!' : ' — tekan "Upload & Simpan QRIS" untuk menyimpan.');
      meta.style.color = mb > 4 ? '#dc2626' : '';
    }
    objUrl = URL.createObjectURL(f);
    box.innerHTML = '';
    var im = document.createElement('img');
    im.className = 'hf-qris-img';
    im.src = objUrl;
    im.alt = 'Preview QRIS';
    box.appendChild(im);
    var cap = document.createElement('div');
    cap.className = 'hf-muted';
    cap.style.marginTop = '6px';
    cap.textContent = 'Preview lokal (belum tersimpan di server).';
    box.appendChild(cap);
  });
})();
</script>
<!-- HFZZ-QRIS-UI-END -->
</body>
</html>
