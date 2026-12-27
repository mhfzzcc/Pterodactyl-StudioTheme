<!DOCTYPE html>
<html lang="id" data-lg-theme="{{ ($cfg['global_theme'] ?? 'zine') === 'liquid' ? 'liquid' : 'zine' }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Admin Store &amp; Live Chat</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/hfzz-store.css?v=4">
</head>
<body>
  <nav class="hf-nav">
    <a class="hf-brand" href="/admin/hfzz-store"><b>ADMIN</b> STORE &amp; LIVE CHAT</a>
    <div class="hf-nav-r">
      <form method="POST" action="/admin/hfzz-store/theme" style="display:inline;">
        @csrf
        <input type="hidden" name="theme" value="{{ ($cfg['global_theme'] ?? 'zine') === 'liquid' ? 'zine' : 'liquid' }}">
        <button type="submit" class="hf-theme-btn" title="Klik untuk ganti tema global semua user">TEMA: {{ strtoupper($cfg['global_theme'] ?? 'zine') }}</button>
      </form>
      <a class="hf-btn sm" href="#inbox">Chat <span id="nav-unread-wrap">@if($unreadTotal > 0)({{ $unreadTotal }})@endif</span></a>
      <a class="hf-btn sm pri" href="/admin/hfzz-store/settings">Settings Store</a>
      <a class="hf-btn sm" href="/admin">Admin Panel</a>
      <a class="hf-btn sm" href="/store">Lihat Store</a>
    </div>
  </nav>

  <div class="hf-wrap">
    @if(session('hfzz_success'))
      <div class="hf-alert ok">{{ session('hfzz_success') }}</div>
    @endif
    @if(session('hfzz_error'))
      <div class="hf-alert err">{{ session('hfzz_error') }}</div>
    @endif
    <div id="adm-new-order-banner" class="hf-alert ok" style="display:none; justify-content:space-between; align-items:center; gap:10px;">
      <span>Ada order pending baru masuk!</span>
      <a href="/admin/hfzz-store" class="hf-btn sm pri">Muat Ulang</a>
    </div>

    <div class="hf-card">
      <h2>Daftar Order Masuk <span class="hf-badge" id="adm-pending-badge">{{ $pendingTotal }} Pending</span></h2>
      @if($orders->isEmpty())
        <p class="hf-muted" style="margin:0;">Belum ada order masuk.</p>
      @else
        <div class="hf-table-wrap">
          <table class="hf-tbl hf-resp-tbl">
            <thead>
              <tr><th>Kode</th><th>User</th><th>Tipe / Server</th><th>Spek</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
              @foreach($orders as $o)
                <tr>
                  <td data-label="Kode" style="font-family:var(--mono); font-weight:800;">{{ $o->order_code }}<div class="hf-muted">{{ $o->created_at }}</div></td>
                  <td data-label="User">
                    @if(!empty($o->username))
                      <strong>{{ $o->username }}</strong><div class="hf-muted">{{ $o->email }}</div>
                    @else
                      <strong>Akun Dihapus</strong> <span class="hf-badge del">Terhapus</span>
                      <div class="hf-muted">User #{{ $o->user_id }}</div>
                    @endif
                  </td>
                  <td data-label="Server">{{ $o->type === 'new' ? 'Server Baru' : 'Upgrade' }}<div class="hf-muted">{{ $o->server_name }}</div></td>
                  <td data-label="Spek" style="font-family:var(--mono); font-size:11px;">RAM {{ $o->ram_mb }}MB &bull; Disk {{ $o->disk_mb }}MB &bull; CPU {{ $o->cpu_pct }}%</td>
                  <td data-label="Total" style="font-weight:800; white-space:nowrap;">Rp {{ number_format($o->total_price,0,',','.') }}</td>
                  <td data-label="Status">
                    @if($o->status === 'approved') <span class="hf-badge ok">Approved</span>
                    @elseif($o->status === 'rejected') <span class="hf-badge bad">Rejected</span>
                    @elseif($o->status === 'cancelled') <span class="hf-badge cancel">Dibatalkan</span>
                    @else <span class="hf-badge pend">Pending</span> @endif
                    @if($o->admin_note)<div class="hf-muted" style="margin-top:4px;">{{ $o->admin_note }}</div>@endif
                  </td>
                  <td data-label="Aksi" style="min-width:175px;">
                    <div class="hf-act-stack">
                      @if($o->status === 'pending')
                        <form method="POST" action="/admin/hfzz-store/orders/{{ $o->id }}/approve">
                          @csrf
                          <button type="submit" class="hf-btn ok sm" style="width:100%;" onclick="return confirm('Setujui & eksekusi server untuk {{ $o->order_code }}?')">Setujui &amp; Eksekusi</button>
                        </form>
                        <form method="POST" action="/admin/hfzz-store/orders/{{ $o->id }}/reject" class="hf-rej-form">
                          @csrf
                          <select class="hf-sel" name="admin_note" onchange="toggleRejNote(this)">
                            <option value="Bukti transfer belum diterima / belum sesuai.">Bukti transfer belum sesuai</option>
                            <option value="Nominal transfer tidak sesuai total order.">Nominal transfer tidak sesuai</option>
                            <option value="Slot server / kapasitas node sedang penuh.">Slot server / node penuh</option>
                            <option value="Order ganda / duplikat.">Order duplikat</option>
                            <option value="Batas waktu pembayaran habis.">Batas waktu bayar habis</option>
                            <option value="Data order tidak valid.">Data order tidak valid</option>
                            <option value="__CUSTOM__">Alasan lainnya (ketik manual)...</option>
                          </select>
                          <input class="hf-inp hf-rej-custom" type="text" placeholder="Ketik alasan penolakan..." style="display:none;">
                          <button type="submit" class="hf-btn bad sm" style="width:100%;" onclick="return prepRejForm(this.form)">Tolak Order</button>
                        </form>
                      @endif
                      <div class="hf-act-row">
                        <a class="hf-btn sm" href="/admin/hfzz-store?chat={{ $o->user_id }}#inbox">Chat User</a>
                        <form method="POST" action="/admin/hfzz-store/orders/{{ $o->id }}/delete">
                          @csrf
                          <button type="submit" class="hf-btn bad sm" onclick="return confirm('Hapus permanen data order {{ $o->order_code }}?')">Hapus</button>
                        </form>
                      </div>
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>

    <div class="hf-card" id="inbox">
      <h2>
        Live Chat Inbox
        <span class="hf-badge bad" id="adm-unread-badge" style="{{ $unreadTotal > 0 ? '' : 'display:none;' }}">{{ $unreadTotal }} Belum Dibaca</span>
        <span class="hf-badge {{ ($cfg['auto_reply_enabled'] ?? '1') === '1' ? 'ok' : 'bad' }}">
          Auto-Reply: {{ ($cfg['auto_reply_enabled'] ?? '1') === '1' ? 'AKTIF' : 'MATI' }}
        </span>
      </h2>
      <p class="hf-muted" style="margin:0 0 12px;">
        Edit rekening, QRIS &amp; balasan otomatis di <a href="/admin/hfzz-store/settings#auto-reply" style="color:var(--txt); font-weight:800;">Settings Store</a>.
      </p>

      <div class="adm-chat-grid">
        <div>
          <form method="GET" action="/admin/hfzz-store#inbox" style="margin-bottom:10px;">
            <label class="hf-lbl">Mulai / Buka Chat User</label>
            <div style="display:flex; gap:6px;">
              <select class="hf-sel" name="chat" style="padding:7px 8px; font-size:12px;">
                @foreach($allUsers as $au)
                  <option value="{{ $au->id }}" {{ (int)$activeChatUser === (int)$au->id ? 'selected' : '' }}>{{ $au->username }} ({{ $au->email }})</option>
                @endforeach
              </select>
              <button type="submit" class="hf-btn sm pri">Buka</button>
            </div>
          </form>

          <div class="hf-lbl" style="margin-top:10px;">Riwayat Chat</div>
          <div id="adm-thread-list">
            @forelse($threads as $t)
              <a href="/admin/hfzz-store?chat={{ $t->user_id }}#inbox" class="adm-thread {{ (int)$activeChatUser === (int)$t->user_id ? 'act' : '' }}">
                @if(!empty($t->username))
                  {{ $t->username }}
                @else
                  Akun Dihapus (#{{ $t->user_id }}) <span class="hf-badge del">Terhapus</span>
                @endif
                @if($t->unread_count > 0)<span class="hf-badge bad" style="float:right;">{{ $t->unread_count }}</span>@endif
                <div class="hf-muted" style="font-size:10px;">{{ $t->last_at }}</div>
              </a>
            @empty
              <p class="hf-muted">Belum ada chat masuk. Pilih user di dropdown atas untuk mulai chat.</p>
            @endforelse
          </div>
        </div>
        <div>
          @if($activeChatUser > 0)
            <div class="adm-chat-head">
              <div class="hf-lbl" style="margin:0;">
                @if($activeUserObj)
                  Percakapan: <strong>{{ $activeUserObj->username }} ({{ $activeUserObj->email }})</strong>
                @else
                  Percakapan: <strong>Akun Dihapus (User #{{ $activeChatUser }})</strong> <span class="hf-badge del">Terhapus</span>
                @endif
              </div>
              <form method="POST" action="/admin/hfzz-store/chat/{{ $activeChatUser }}/clear">
                @csrf
                <button type="submit" class="hf-btn bad sm" onclick="return confirm('Hapus seluruh riwayat chat & gambar lampiran untuk User #{{ $activeChatUser }}?')">Hapus Chat</button>
              </form>
            </div>
            <div class="hf-chat-box" id="adm-chat-box"><div class="hf-muted" style="margin:auto;">Memuat percakapan...</div></div>
            <div class="hf-presets" style="margin-top:8px;">
              <button type="button" onclick="quickReply('Halo, silakan kirim bukti transfer setelah pembayaran ya.')">Template: Minta Bukti</button>
              <button type="button" onclick="quickReply('Pembayaran diterima! Order sedang saya proses.')">Template: Diterima</button>
              <button type="button" onclick="quickReply('Order sudah disetujui & server aktif. Silakan cek dashboard.')">Template: Selesai</button>
            </div>
            <div id="adm-chat-err" class="hf-chat-err" style="display:none;"></div>
            <div id="adm-file-prev" class="hf-chat-preview" style="display:none;">
              <span id="adm-file-name"></span>
              <button type="button" onclick="clearAdmFile()" aria-label="Hapus lampiran">×</button>
            </div>
            <form class="hf-chat-form" id="adm-chat-form">
              <input type="file" id="adm-chat-file" accept="image/jpeg,image/png,image/webp" hidden>
              <button type="button" class="hf-btn sm hf-chat-attach-btn" onclick="document.getElementById('adm-chat-file').click()" title="Kirim gambar">+ Foto</button>
              <input class="hf-inp" type="text" id="adm-chat-input" placeholder="Balas pesan user..." maxlength="1500" autocomplete="off">
              <button type="submit" class="hf-btn pri" id="adm-chat-send">Kirim</button>
            </form>
          @else
            <div class="hf-chat-box"><div class="hf-muted" style="margin:auto;">Pilih user di sebelah kiri untuk mulai chat.</div></div>
          @endif
        </div>
      </div>
    </div>
  </div>

  <script>
    var INITIAL_PENDING = {{ (int)$pendingTotal }};
    var ACTIVE_UID = {{ (int)$activeChatUser }};

    function renderThreadList(list){
      var wrap = document.getElementById('adm-thread-list');
      if (!wrap) return;
      wrap.innerHTML = '';
      if (!list.length) {
        var p = document.createElement('p');
        p.className = 'hf-muted';
        p.textContent = 'Belum ada chat masuk. Pilih user di dropdown atas untuk mulai chat.';
        wrap.appendChild(p);
        return;
      }
      list.forEach(function(t){
        var a = document.createElement('a');
        a.href = '/admin/hfzz-store?chat=' + t.user_id + '#inbox';
        a.className = 'adm-thread' + (t.user_id === ACTIVE_UID ? ' act' : '');
        if (t.deleted) {
          a.appendChild(document.createTextNode('Akun Dihapus (#' + t.user_id + ') '));
          var bd = document.createElement('span');
          bd.className = 'hf-badge del';
          bd.textContent = 'Terhapus';
          a.appendChild(bd);
        } else {
          a.appendChild(document.createTextNode(t.username));
        }
        if (t.unread_count > 0) {
          var ub = document.createElement('span');
          ub.className = 'hf-badge bad';
          ub.style.cssFloat = 'right';
          ub.textContent = String(t.unread_count);
          a.appendChild(ub);
        }
        var tm = document.createElement('div');
        tm.className = 'hf-muted';
        tm.style.fontSize = '10px';
        tm.textContent = t.last_at || '';
        a.appendChild(tm);
        wrap.appendChild(a);
      });
    }

    function pollThreads(){
      fetch('/admin/hfzz-store/threads', { credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
        .then(function(r){ return r.ok ? r.json() : null; })
        .then(function(d){
          if (!d) return;
          if (Array.isArray(d.threads)) renderThreadList(d.threads);
          var ub = document.getElementById('adm-unread-badge');
          var nw = document.getElementById('nav-unread-wrap');
          if (ub) {
            ub.textContent = d.unread_total + ' Belum Dibaca';
            ub.style.display = d.unread_total > 0 ? 'inline-block' : 'none';
          }
          if (nw) nw.textContent = d.unread_total > 0 ? ('(' + d.unread_total + ')') : '';
          var pb = document.getElementById('adm-pending-badge');
          if (pb) pb.textContent = d.pending_orders + ' Pending';
          var bn = document.getElementById('adm-new-order-banner');
          if (bn && d.pending_orders > INITIAL_PENDING) {
            bn.style.display = 'flex';
          }
        }).catch(function(){});
    }
    setInterval(pollThreads, 5000);
  </script>

  @if($activeChatUser > 0)
  <script>
    var UID = {{ (int)$activeChatUser }};
    var abox = document.getElementById('adm-chat-box');
    var afileEl = document.getElementById('adm-chat-file');
    var aerrEl = document.getElementById('adm-chat-err');
    var aprevEl = document.getElementById('adm-file-prev');
    var aprevName = document.getElementById('adm-file-name');
    var asendBtn = document.getElementById('adm-chat-send');
    var asig = '';

    function quickReply(t){ document.getElementById('adm-chat-input').value = t; document.getElementById('adm-chat-input').focus(); }
    function showAdmErr(t){ aerrEl.textContent = t || ''; aerrEl.style.display = t ? 'block' : 'none'; }
    function clearAdmFile(){ afileEl.value = ''; aprevEl.style.display = 'none'; aprevName.textContent = ''; }
    afileEl.addEventListener('change', function(){
      var f = afileEl.files && afileEl.files[0];
      if (!f) { clearAdmFile(); return; }
      aprevName.textContent = 'Gambar: ' + f.name + ' (' + Math.max(1, Math.round(f.size / 1024)) + ' KB)';
      aprevEl.style.display = 'flex';
      showAdmErr('');
    });

    function compressAdmImg(file, cb){
      if (!file || file.size <= 1200000 || !window.HTMLCanvasElement) { cb(file); return; }
      var url = URL.createObjectURL(file);
      var img = new Image();
      img.onload = function(){
        URL.revokeObjectURL(url);
        var maxSide = 1400, w = img.width, h = img.height;
        if (w > maxSide || h > maxSide) {
          var s = Math.min(maxSide / w, maxSide / h);
          w = Math.round(w * s); h = Math.round(h * s);
        }
        var c = document.createElement('canvas'); c.width = w; c.height = h;
        c.getContext('2d').drawImage(img, 0, 0, w, h);
        c.toBlob(function(b){ cb(b && b.size < file.size ? new File([b], 'lampiran.jpg', { type: 'image/jpeg' }) : file); }, 'image/jpeg', 0.85);
      };
      img.onerror = function(){ URL.revokeObjectURL(url); cb(file); };
      img.src = url;
    }

    function loadAdm(){
      fetch('/admin/hfzz-store/chat/' + UID + '/messages', { credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
        .then(function(r){ return r.json(); })
        .then(function(d){
          if (!d || !Array.isArray(d.messages)) return;
          var sig = d.messages.length + ':' + (d.messages.length ? d.messages[d.messages.length-1].id : 0);
          if (sig === asig) return;
          asig = sig;
          abox.innerHTML = '';
          if (!d.messages.length) {
            var em = document.createElement('div');
            em.className = 'hf-muted';
            em.style.margin = 'auto';
            em.textContent = 'Belum ada pesan dengan user ini. Kirim pesan pertama di bawah.';
            abox.appendChild(em);
            return;
          }
          d.messages.forEach(function(m){
            var div = document.createElement('div');
            div.className = 'hf-msg ' + (m.sender_role === 'admin' ? 'a' : 'u');
            if (m.attachment_url) {
              var a = document.createElement('a');
              a.href = m.attachment_url;
              a.target = '_blank';
              a.rel = 'noopener noreferrer';
              var im = document.createElement('img');
              im.src = m.attachment_url;
              im.className = 'hf-chat-img';
              im.alt = 'Bukti Transfer';
              im.loading = 'lazy';
              a.appendChild(im);
              div.appendChild(a);
            }
            div.appendChild(document.createTextNode(m.message));
            var tm = document.createElement('time');
            tm.textContent = (m.sender_role === 'admin' ? 'ADMIN • ' : 'USER • ') + (m.created_at || '');
            div.appendChild(tm);
            abox.appendChild(div);
          });
          abox.scrollTop = abox.scrollHeight;
        }).catch(function(){});
    }

    document.getElementById('adm-chat-form').addEventListener('submit', function(e){
      e.preventDefault();
      var inp = document.getElementById('adm-chat-input');
      var msg = inp.value.trim();
      var rawFile = afileEl.files && afileEl.files[0];
      if (!msg && !rawFile) { showAdmErr('Tulis pesan atau pilih gambar.'); return; }
      showAdmErr('');
      asendBtn.disabled = true; asendBtn.textContent = '...';

      function doPost(f){
        var fd = new FormData();
        fd.append('message', msg);
        if (f) fd.append('image', f);
        fetch('/admin/hfzz-store/chat/' + UID + '/send', {
          method: 'POST', credentials: 'same-origin',
          headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
          },
          body: fd
        })
          .then(function(r){ return r.json().then(function(d){ return { ok: r.ok, d: d }; }); })
          .then(function(res){
            if (!res.ok) { showAdmErr((res.d && res.d.error) || 'Gagal mengirim pesan.'); return; }
            inp.value = '';
            clearAdmFile();
            loadAdm();
          })
          .catch(function(){ showAdmErr('Gagal mengirim gambar/pesan.'); })
          .finally(function(){ asendBtn.disabled = false; asendBtn.textContent = 'Kirim'; });
      }
      if (rawFile) compressAdmImg(rawFile, doPost);
      else doPost(null);
    });
    loadAdm();
    setInterval(loadAdm, 3000);
  </script>
  @endif
  <!-- HFZZ-DRAWER-START -->
  <script src="/hfzz-drawer.js?v=2" defer></script>
  <!-- HFZZ-DRAWER-END -->

<script>
  function toggleRejNote(sel){
    var inp = sel.form && sel.form.querySelector('.hf-rej-custom');
    if (!inp) return;
    if (sel.value === '__CUSTOM__') {
      inp.style.display = 'block';
      inp.name = 'admin_note';
      sel.name = 'admin_note_preset';
      inp.focus();
    } else {
      inp.style.display = 'none';
      inp.name = '';
      sel.name = 'admin_note';
    }
  }
  function prepRejForm(form){
    var sel = form.querySelector('select');
    var inp = form.querySelector('.hf-rej-custom');
    if (sel && sel.value === '__CUSTOM__' && inp && !inp.value.trim()) {
      alert('Ketik alasan penolakan terlebih dahulu.');
      inp.focus();
      return false;
    }
    return confirm('Tolak order ini dengan alasan yang dipilih?');
  }
</script>
</body>
</html>
