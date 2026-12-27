<!DOCTYPE html>
<html lang="id" data-lg-theme="{{ ($cfg['global_theme'] ?? 'zine') === 'liquid' ? 'liquid' : 'zine' }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Beli Server &amp; Upgrade + Live Chat</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/hfzz-store.css?v=4">
</head>
<body>
  <nav class="hf-nav">
    <a class="hf-brand" href="/"><b>STORE</b> SERVER &amp; UPGRADE</a>
    <div class="hf-nav-r">
      <a class="hf-btn sm" href="/">Dashboard</a>
      <a class="hf-btn sm" href="#chat">Live Chat @if($unread > 0)({{ $unread }})@endif</a>
      @if($user->root_admin)
        <a class="hf-btn sm pri" href="/admin/hfzz-store">Admin Store</a>
      @endif
    </div>
  </nav>

  <div class="hf-wrap">
    @if(session('hfzz_success'))
      <div class="hf-alert ok">{{ session('hfzz_success') }}</div>
    @endif
    @if(session('hfzz_error'))
      <div class="hf-alert err">{{ session('hfzz_error') }}</div>
    @endif
    @if(!empty($cfg['store_notice']))
      <div class="hf-alert ok" style="background:var(--card2); color:var(--txt);">{{ $cfg['store_notice'] }}</div>
    @endif

    <div class="hf-grid-main">
      <div>
        <div class="hf-card">
          <h2>Beli Server Baru / Upgrade Resource <span class="hf-badge">CUSTOM</span></h2>
          <p class="hf-muted" style="margin:0 0 8px;">
            RAM Baru: <strong>Rp {{ number_format((int)$cfg['ram_new_per_500mb'],0,',','.') }}/500MB</strong> &bull;
            RAM Upgrade: <strong>Rp {{ number_format((int)$cfg['ram_upg_per_500mb'],0,',','.') }}/500MB</strong> &bull;
            Disk (flat): <strong>Rp {{ number_format((int)$cfg['disk_per_500mb'],0,',','.') }}/500MB</strong> &bull;
            CPU (flat): <strong>Rp {{ number_format((int)$cfg['cpu_per_50'],0,',','.') }}/50%</strong>
          </p>
          <p class="hf-muted" style="margin:0 0 12px; font-size:11px;">
            Maks. per order: RAM <strong>{{ $maxRamUnits * 500 }} MB</strong> &bull;
            Disk <strong>{{ $maxDiskUnits * 500 }} MB</strong> &bull;
            CPU <strong>{{ $maxCpuUnits * 50 }}%</strong>
            @if($maxPending > 0)
              &bull; Order pending kamu: <strong>{{ $myPendingCount }}/{{ $maxPending }}</strong>
            @endif
          </p>

          <div class="hf-tabs">
            <button type="button" class="hf-btn hf-tab active" id="tab-new" onclick="setMode('new')">+ Beli Server Baru</button>
            <button type="button" class="hf-btn hf-tab" id="tab-upg" onclick="setMode('upgrade')">Upgrade Server Lama</button>
          </div>

          <form method="POST" action="/store/order" id="order-form">
            @csrf
            <input type="hidden" name="type" id="inp-type" value="new">

            <div id="box-new" class="hf-row c2">
              <div>
                <label class="hf-lbl">Nama Server Baru</label>
                <input class="hf-inp" type="text" name="server_name" value="{{ old('server_name') }}" placeholder="misal: bot-wa-utama">
              </div>
              <div>
                <label class="hf-lbl">Template / Egg</label>
                <select class="hf-sel" name="egg_id">
                  @foreach($eggs as $e)
                    <option value="{{ $e->id }}" {{ (string)$e->id === (string)$cfg['default_egg_id'] ? 'selected' : '' }}>{{ $e->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>

            <div id="box-upg" class="hf-row" style="display:none;">
              <div>
                <label class="hf-lbl">Pilih Server Yang Mau Di-upgrade</label>
                <select class="hf-sel" name="target_server_id" id="sel-srv" onchange="recalc()">
                  @forelse($servers as $sv)
                    <option value="{{ $sv->id }}" data-ram="{{ $sv->memory }}" data-disk="{{ $sv->disk }}" data-cpu="{{ $sv->cpu }}">
                      {{ $sv->name }} (RAM {{ $sv->memory }} MB • Disk {{ $sv->disk }} MB • CPU {{ $sv->cpu }}%)
                    </option>
                  @empty
                    <option value="0">Belum ada server — pilih Beli Server Baru</option>
                  @endforelse
                </select>
              </div>
            </div>

            <div class="hf-row">
              <div>
                <label class="hf-lbl">RAM <span id="lbl-ram-mode">(Server Baru: Rp {{ number_format((int)$cfg['ram_new_per_500mb'],0,',','.') }} / 500 MB)</span></label>
                <div class="hf-stepper">
                  <button type="button" onclick="stepUnit('ram', -1)">-</button>
                  <input class="hf-inp" type="number" min="0" max="{{ $maxRamUnits }}" id="ram-units" name="ram_units" value="{{ min($maxRamUnits, (int)old('ram_units', 2)) }}" oninput="recalc()" style="text-align:center; font-weight:800;">
                  <button type="button" onclick="stepUnit('ram', 1)">+</button>
                </div>
                <div class="hf-presets">
                  @foreach([[0,'0'],[1,'0,5 GB'],[2,'1 GB'],[3,'1,5 GB'],[4,'2 GB'],[6,'3 GB'],[8,'4 GB'],[16,'8 GB']] as $pr)
                    @if($pr[0] <= $maxRamUnits)
                      <button type="button" onclick="setUnits('ram', {{ $pr[0] }})">{{ $pr[1] }}</button>
                    @endif
                  @endforeach
                </div>
                <div class="hf-muted" id="ram-info" style="margin-top:4px;"></div>
              </div>
            </div>

            <div class="hf-row">
              <div>
                <label class="hf-lbl">Disk (Flat Rp {{ number_format((int)$cfg['disk_per_500mb'],0,',','.') }} / 500 MB)</label>
                <div class="hf-stepper">
                  <button type="button" onclick="stepUnit('disk', -1)">-</button>
                  <input class="hf-inp" type="number" min="0" max="{{ $maxDiskUnits }}" id="disk-units" name="disk_units" value="{{ min($maxDiskUnits, (int)old('disk_units', 2)) }}" oninput="recalc()" style="text-align:center; font-weight:800;">
                  <button type="button" onclick="stepUnit('disk', 1)">+</button>
                </div>
                <div class="hf-presets">
                  @foreach([[0,'0'],[1,'0,5 GB'],[2,'1 GB'],[4,'2 GB'],[6,'3 GB'],[10,'5 GB'],[20,'10 GB']] as $pr)
                    @if($pr[0] <= $maxDiskUnits)
                      <button type="button" onclick="setUnits('disk', {{ $pr[0] }})">{{ $pr[1] }}</button>
                    @endif
                  @endforeach
                </div>
                <div class="hf-muted" id="disk-info" style="margin-top:4px;"></div>
              </div>
            </div>

            <div class="hf-row">
              <div>
                <label class="hf-lbl">CPU (Flat Rp {{ number_format((int)$cfg['cpu_per_50'],0,',','.') }} / 50%)</label>
                <div class="hf-stepper">
                  <button type="button" onclick="stepUnit('cpu', -1)">-</button>
                  <input class="hf-inp" type="number" min="0" max="{{ $maxCpuUnits }}" id="cpu-units" name="cpu_units" value="{{ min($maxCpuUnits, (int)old('cpu_units', 1)) }}" oninput="recalc()" style="text-align:center; font-weight:800;">
                  <button type="button" onclick="stepUnit('cpu', 1)">+</button>
                </div>
                <div class="hf-presets">
                  @foreach([[0,'0%'],[1,'50%'],[2,'100%'],[3,'150%'],[4,'200%'],[6,'300%']] as $pr)
                    @if($pr[0] <= $maxCpuUnits)
                      <button type="button" onclick="setUnits('cpu', {{ $pr[0] }})">{{ $pr[1] }}</button>
                    @endif
                  @endforeach
                </div>
                <div class="hf-muted" id="cpu-info" style="margin-top:4px;"></div>
              </div>
            </div>

            <div class="hf-receipt">
              <div id="rc-preview" style="display:none; color:var(--muted); border-bottom:1px dashed var(--bd); padding-bottom:6px; margin-bottom:6px; flex-direction:column;"></div>
              <div><span>RAM (<span id="rc-ram-mb">0</span>)</span><strong id="rc-ram-rp">Rp 0</strong></div>
              <div><span>Disk (<span id="rc-disk-mb">0</span>)</span><strong id="rc-disk-rp">Rp 0</strong></div>
              <div><span>CPU (<span id="rc-cpu-pct">0</span>)</span><strong id="rc-cpu-rp">Rp 0</strong></div>
              <div class="tot"><span>TOTAL BAYAR</span><span id="rc-total">Rp 0</span></div>
            </div>

            <div style="display:flex; gap:10px; flex-wrap:wrap;">
              <button type="submit" class="hf-btn pri" style="flex:1; min-width:190px; padding:12px;">Buat Order &amp; Lanjut Chat Admin</button>
              <a id="wa-quick" class="hf-btn wa" target="_blank" href="https://wa.me/{{ $cfg['admin_wa'] }}" style="padding:12px;">WhatsApp Admin</a>
            </div>
            <p class="hf-muted" style="margin:10px 0 0;">
              {{ $cfg['payment_info'] ?: 'Pembayaran wajib chat admin lewat Live Chat atau WhatsApp.' }}
              (WA: <strong>{{ $cfg['admin_wa'] }}</strong>)
            </p>
          </form>

          @if($qrisExists)
            <div class="hf-qris-box">
              <div class="hf-lbl" style="margin-bottom:6px;">Scan QRIS Pembayaran</div>
              <a href="/store/qris-image?v={{ $qrisVersion }}" target="_blank" rel="noopener">
                <img class="hf-qris-img" src="/store/qris-image?v={{ $qrisVersion }}" alt="QRIS Pembayaran">
              </a>
              <div class="hf-muted" style="margin-top:6px;">Ketuk gambar untuk memperbesar. Setelah transfer, kirim bukti lewat tombol <strong>+ Bukti</strong> di Live Chat.</div>
            </div>
          @endif
        </div>

        <div class="hf-card">
          <h2>Riwayat Order Saya</h2>
          @if($orders->isEmpty())
            <p class="hf-muted" style="margin:0;">Belum ada order.</p>
          @else
            <div class="hf-table-wrap">
              <table class="hf-tbl hf-resp-tbl">
                <thead>
                  <tr><th>Kode</th><th>Tipe / Server</th><th>Spesifikasi</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                  @foreach($orders as $o)
                    @php
                      $waMsg = "Halo admin, saya mau bayar order {$o->order_code}\nAkun: {$user->username}\nTipe: " . ($o->type === 'new' ? 'Server Baru' : 'Upgrade Server') . " ({$o->server_name})\nSpek: RAM {$o->ram_mb}MB | Disk {$o->disk_mb}MB | CPU {$o->cpu_pct}%\nTotal: Rp " . number_format($o->total_price,0,',','.');
                    @endphp
                    <tr>
                      <td data-label="Kode" style="font-family:var(--mono); font-weight:800;">{{ $o->order_code }}<div class="hf-muted">{{ $o->created_at }}</div></td>
                      <td data-label="Server">{{ $o->type === 'new' ? 'Server Baru' : 'Upgrade' }}<div class="hf-muted">{{ $o->server_name }}</div></td>
                      <td data-label="Spek" style="font-family:var(--mono); font-size:11px;">RAM {{ $o->ram_mb }}MB &bull; Disk {{ $o->disk_mb }}MB &bull; CPU {{ $o->cpu_pct }}%</td>
                      <td data-label="Total" style="font-weight:800; white-space:nowrap;">Rp {{ number_format($o->total_price,0,',','.') }}</td>
                      <td data-label="Status">
                        @if($o->status === 'approved')
                          <span class="hf-badge ok">Approved</span>
                        @elseif($o->status === 'rejected')
                          <span class="hf-badge bad">Rejected</span>
                        @elseif($o->status === 'cancelled')
                          <span class="hf-badge cancel">Dibatalkan</span>
                        @else
                          <span class="hf-badge pend">Pending</span>
                        @endif
                        @if($o->admin_note)<div class="hf-muted" style="margin-top:4px;">{{ $o->admin_note }}</div>@endif
                      </td>
                      <td data-label="Aksi">
                        <div class="hf-act-stack">
                          @if($o->status === 'pending')
                            <a class="hf-btn wa sm" target="_blank" href="https://wa.me/{{ $cfg['admin_wa'] }}?text={{ urlencode($waMsg) }}">Chat WA</a>
                            <form method="POST" action="/store/order/{{ $o->id }}/cancel">
                              @csrf
                              <button type="submit" class="hf-btn bad sm" style="width:100%;" onclick="return confirm('Batalkan order {{ $o->order_code }}?')">Batalkan</button>
                            </form>
                          @else
                            <a class="hf-btn sm" href="#chat">Buka Chat</a>
                          @endif
                        </div>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @endif
        </div>
      </div>

      <div id="chat">
        <div class="hf-card">
          <h2>Live Chat Admin @if($unread > 0)<span class="hf-badge bad">{{ $unread }} baru</span>@endif</h2>
          <p class="hf-muted" style="margin:0 0 10px;">Kirim pesan atau upload foto bukti transfer langsung di bawah.</p>

          @if($qrisExists)
            <div style="margin-bottom:10px;">
              <button type="button" class="hf-btn sm" onclick="toggleChatQris()">Lihat / Sembunyikan QRIS</button>
              <div id="chat-qris-pop" class="hf-qris-box" style="display:none; margin-top:8px;">
                <a href="/store/qris-image?v={{ $qrisVersion }}" target="_blank" rel="noopener">
                  <img class="hf-qris-img" src="/store/qris-image?v={{ $qrisVersion }}" alt="QRIS Pembayaran">
                </a>
              </div>
            </div>
          @endif

          <div class="hf-chat-box" id="chat-box">
            <div class="hf-muted" style="text-align:center; margin:auto;">Memuat pesan...</div>
          </div>

          <div id="chat-err" class="hf-chat-err" style="display:none;"></div>
          <div id="chat-file-prev" class="hf-chat-preview" style="display:none;">
            <span id="chat-file-name"></span>
            <button type="button" onclick="clearChatFile()" aria-label="Hapus lampiran">×</button>
          </div>

          <form class="hf-chat-form" id="chat-form">
            <input type="file" id="chat-file" accept="image/jpeg,image/png,image/webp" hidden>
            <button type="button" class="hf-btn sm hf-chat-attach-btn" onclick="document.getElementById('chat-file').click()" title="Upload bukti transfer">+ Bukti</button>
            <input class="hf-inp" type="text" id="chat-input" placeholder="Tulis pesan / keterangan..." maxlength="1500" autocomplete="off">
            <button type="submit" class="hf-btn pri" id="chat-send-btn">Kirim</button>
          </form>

          <div style="margin-top:12px;">
            <a class="hf-btn wa" style="width:100%;" target="_blank" href="https://wa.me/{{ $cfg['admin_wa'] }}?text={{ urlencode('Halo admin, saya ' . $user->username . ' mau konfirmasi pembayaran panel.') }}">
              Chat WhatsApp Admin ({{ $cfg['admin_wa'] }})
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    var PRICES = {
      ramNew: {{ (int)$cfg['ram_new_per_500mb'] }},
      ramUpg: {{ (int)$cfg['ram_upg_per_500mb'] }},
      disk: {{ (int)$cfg['disk_per_500mb'] }},
      cpu: {{ (int)$cfg['cpu_per_50'] }},
      maxRam: {{ (int)$maxRamUnits }},
      maxDisk: {{ (int)$maxDiskUnits }},
      maxCpu: {{ (int)$maxCpuUnits }},
      wa: "{{ $cfg['admin_wa'] }}",
      username: @json($user->username)
    };
    var MODE = 'new';

    function rp(n){ return 'Rp ' + (n|0).toLocaleString('id-ID'); }
    function toggleChatQris(){
      var el = document.getElementById('chat-qris-pop');
      if (el) el.style.display = (el.style.display === 'none') ? 'block' : 'none';
    }
    function setMode(m){
      MODE = m;
      document.getElementById('inp-type').value = m;
      document.getElementById('tab-new').classList.toggle('active', m === 'new');
      document.getElementById('tab-upg').classList.toggle('active', m === 'upgrade');
      document.getElementById('box-new').style.display = (m === 'new') ? 'grid' : 'none';
      document.getElementById('box-upg').style.display = (m === 'upgrade') ? 'grid' : 'none';
      document.getElementById('lbl-ram-mode').textContent = m === 'new'
        ? '(Server Baru: ' + rp(PRICES.ramNew) + ' / 500 MB)'
        : '(Upgrade: ' + rp(PRICES.ramUpg) + ' / 500 MB)';
      if (m === 'upgrade') {
        if (Number(document.getElementById('ram-units').value) === 2 && Number(document.getElementById('disk-units').value) === 2) {
          document.getElementById('disk-units').value = 0;
          document.getElementById('cpu-units').value = 0;
        }
      }
      recalc();
    }
    function clampUnit(k, v){
      var mx = k === 'ram' ? PRICES.maxRam : (k === 'disk' ? PRICES.maxDisk : PRICES.maxCpu);
      return Math.max(0, Math.min(mx, v));
    }
    function setUnits(k, v){ document.getElementById(k + '-units').value = clampUnit(k, v); recalc(); }
    function stepUnit(k, d){
      var el = document.getElementById(k + '-units');
      el.value = clampUnit(k, (parseInt(el.value, 10) || 0) + d);
      recalc();
    }
    function recalc(){
      var ru = clampUnit('ram', parseInt(document.getElementById('ram-units').value, 10) || 0);
      var du = clampUnit('disk', parseInt(document.getElementById('disk-units').value, 10) || 0);
      var cu = clampUnit('cpu', parseInt(document.getElementById('cpu-units').value, 10) || 0);
      var ramMb = ru * 500, diskMb = du * 500, cpuPct = cu * 50;
      var ramRate = MODE === 'new' ? PRICES.ramNew : PRICES.ramUpg;
      var rRp = ru * ramRate, dRp = du * PRICES.disk, cRp = cu * PRICES.cpu, tot = rRp + dRp + cRp;

      document.getElementById('ram-info').textContent = ru + ' × 500 MB = ' + ramMb + ' MB (' + (ramMb/1000).toFixed(1) + ' GB)';
      document.getElementById('disk-info').textContent = du + ' × 500 MB = ' + diskMb + ' MB (' + (diskMb/1000).toFixed(1) + ' GB)';
      document.getElementById('cpu-info').textContent = cu + ' × 50% = ' + cpuPct + '%';

      document.getElementById('rc-ram-mb').textContent = ramMb + ' MB';
      document.getElementById('rc-disk-mb').textContent = diskMb + ' MB';
      document.getElementById('rc-cpu-pct').textContent = cpuPct + '%';
      document.getElementById('rc-ram-rp').textContent = rp(rRp);
      document.getElementById('rc-disk-rp').textContent = rp(dRp);
      document.getElementById('rc-cpu-rp').textContent = rp(cRp);
      document.getElementById('rc-total').textContent = rp(tot);

      var pv = document.getElementById('rc-preview');
      if (MODE === 'upgrade') {
        var opt = document.getElementById('sel-srv').selectedOptions[0];
        if (opt && opt.dataset.ram !== undefined) {
          var br = parseInt(opt.dataset.ram,10)||0, bd = parseInt(opt.dataset.disk,10)||0, bc = parseInt(opt.dataset.cpu,10)||0;
          pv.style.display = 'flex';
          pv.textContent = 'Preview: RAM ' + br + '->' + (br+ramMb) + ' MB | Disk ' + bd + '->' + (bd+diskMb) + ' MB | CPU ' + bc + '%->' + (bc+cpuPct) + '%';
        } else { pv.style.display = 'none'; }
      } else { pv.style.display = 'none'; }

      var txt = 'Halo admin, saya ' + PRICES.username + ' mau ' + (MODE === 'new' ? 'beli server baru' : 'upgrade server')
        + '\nRAM: ' + ramMb + ' MB\nDisk: ' + diskMb + ' MB\nCPU: ' + cpuPct + '%\nTotal: ' + rp(tot);
      document.getElementById('wa-quick').href = 'https://wa.me/' + PRICES.wa + '?text=' + encodeURIComponent(txt);
    }
    recalc();

    var chatBox = document.getElementById('chat-box');
    var chatFileEl = document.getElementById('chat-file');
    var chatErrEl = document.getElementById('chat-err');
    var chatPrevEl = document.getElementById('chat-file-prev');
    var chatPrevName = document.getElementById('chat-file-name');
    var chatSendBtn = document.getElementById('chat-send-btn');
    var lastSig = '';

    function showChatErr(t){
      chatErrEl.textContent = t || '';
      chatErrEl.style.display = t ? 'block' : 'none';
    }
    function clearChatFile(){
      chatFileEl.value = '';
      chatPrevEl.style.display = 'none';
      chatPrevName.textContent = '';
    }
    chatFileEl.addEventListener('change', function(){
      var f = chatFileEl.files && chatFileEl.files[0];
      if (!f) { clearChatFile(); return; }
      chatPrevName.textContent = 'Gambar: ' + f.name + ' (' + Math.max(1, Math.round(f.size / 1024)) + ' KB)';
      chatPrevEl.style.display = 'flex';
      showChatErr('');
    });

    function compressImageIfNeeded(file, cb){
      if (!file || file.size <= 1200000 || !window.HTMLCanvasElement) { cb(file); return; }
      var url = URL.createObjectURL(file);
      var img = new Image();
      img.onload = function(){
        URL.revokeObjectURL(url);
        var maxSide = 1400, w = img.width, h = img.height;
        if (w > maxSide || h > maxSide) {
          var scale = Math.min(maxSide / w, maxSide / h);
          w = Math.round(w * scale);
          h = Math.round(h * scale);
        }
        var c = document.createElement('canvas');
        c.width = w; c.height = h;
        var ctx = c.getContext('2d');
        ctx.drawImage(img, 0, 0, w, h);
        c.toBlob(function(blob){
          if (blob && blob.size < file.size) {
            cb(new File([blob], 'bukti.jpg', { type: 'image/jpeg' }));
          } else {
            cb(file);
          }
        }, 'image/jpeg', 0.85);
      };
      img.onerror = function(){ URL.revokeObjectURL(url); cb(file); };
      img.src = url;
    }

    function renderMessages(list){
      var sig = list.length + ':' + (list.length ? list[list.length-1].id : 0);
      if (sig === lastSig) return;
      lastSig = sig;
      var stickBottom = (chatBox.scrollHeight - chatBox.scrollTop - chatBox.clientHeight) < 80;
      chatBox.innerHTML = '';
      if (!list.length) {
        var empty = document.createElement('div');
        empty.className = 'hf-muted';
        empty.style.margin = 'auto';
        empty.textContent = 'Belum ada pesan. Buat order atau sapa admin di bawah.';
        chatBox.appendChild(empty);
        return;
      }
      list.forEach(function(m){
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
          im.alt = 'Lampiran';
          im.loading = 'lazy';
          a.appendChild(im);
          div.appendChild(a);
        }
        div.appendChild(document.createTextNode(m.message));
        var tm = document.createElement('time');
        tm.textContent = (m.sender_role === 'admin' ? 'ADMIN • ' : 'KAMU • ') + (m.created_at || '');
        div.appendChild(tm);
        chatBox.appendChild(div);
      });
      if (stickBottom) chatBox.scrollTop = chatBox.scrollHeight;
    }
    function loadChat(){
      fetch('/store/chat/messages', { credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
        .then(function(r){ return r.json(); })
        .then(function(d){ if (d && Array.isArray(d.messages)) renderMessages(d.messages); })
        .catch(function(){});
    }
    document.getElementById('chat-form').addEventListener('submit', function(e){
      e.preventDefault();
      var inp = document.getElementById('chat-input');
      var msg = inp.value.trim();
      var rawFile = chatFileEl.files && chatFileEl.files[0];
      if (!msg && !rawFile) { showChatErr('Tulis pesan atau pilih gambar bukti transfer.'); return; }
      showChatErr('');
      chatSendBtn.disabled = true;
      chatSendBtn.textContent = '...';

      function doPost(fileObj){
        var fd = new FormData();
        fd.append('message', msg);
        if (fileObj) fd.append('image', fileObj);
        fetch('/store/chat/send', {
          method: 'POST',
          credentials: 'same-origin',
          headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
          },
          body: fd
        })
          .then(function(r){ return r.json().then(function(d){ return { ok: r.ok, d: d }; }); })
          .then(function(res){
            if (!res.ok) { showChatErr((res.d && res.d.error) || 'Gagal mengirim pesan.'); return; }
            inp.value = '';
            clearChatFile();
            loadChat();
          })
          .catch(function(){ showChatErr('Gagal mengirim (cek koneksi / ukuran gambar).'); })
          .finally(function(){
            chatSendBtn.disabled = false;
            chatSendBtn.textContent = 'Kirim';
          });
      }

      if (rawFile) compressImageIfNeeded(rawFile, doPost);
      else doPost(null);
    });
    loadChat();
    setInterval(loadChat, 3000);
  </script>
  <!-- HFZZ-DRAWER-START -->
  <script src="/hfzz-drawer.js?v=2" defer></script>
  <!-- HFZZ-DRAWER-END -->
</body>
</html>
