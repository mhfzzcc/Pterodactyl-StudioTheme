@extends('layouts.admin')

@section('title')
    Theme Studio
@endsection

@section('content-header')
    <h1>Theme Studio<small>Atur 2 tema (Liquid Glass &amp; Zine Manga), Info VPS Home, thumbnail &amp; nama panel.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li class="active">Theme Studio</li>
    </ol>
@endsection

@section('content')
<style>
  .lg-mode-picker { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 12px; margin-bottom: 14px; }
  .lg-mode-card {
    position: relative; display: flex; flex-direction: column; gap: 6px; padding: 14px 16px;
    border-radius: 14px; border: 2px solid rgba(255,255,255,.18); background: rgba(6,11,25,.42);
    cursor: pointer; transition: transform .16s ease, border-color .16s ease;
  }
  .lg-mode-card input { position: absolute; opacity: 0; pointer-events: none; }
  .lg-mode-card strong { font-size: 15px; }
  .lg-mode-card small { font-size: 12px; opacity: .78; line-height: 1.4; }
  .lg-mode-card.active { border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56,189,248,.22); }
  html[data-lg-theme="zine"] .lg-mode-card { border-radius: 0; background: #fff; border: 2px solid #111; color: #111; }
  html[data-lg-theme="zine"] .lg-mode-card.active { background: #fff7cc; box-shadow: 4px 4px 0 #111; border-color: #111; }
  .lg-mode-badge { display: inline-block; width: fit-content; padding: 2px 8px; font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; border-radius: 4px; }
  .lg-preview-wrap {
    position: relative; overflow: hidden; border-radius: 18px; padding: 22px; min-height: 150px;
    border: 1px solid rgba(255,255,255,.16); background: {{ $lg['bg_color'] }}; margin-bottom: 18px;
  }
  .lg-preview-bg {
    position: absolute; inset: 0; background-size: cover; background-position: center; z-index: 0;
    background-image: {!! $lg['bg_image_url'] !== '' ? "url('" . $lg['bg_image_url'] . "')" : 'none' !!};
  }
  .lg-preview-dim { position: absolute; inset: 0; z-index: 1; display: {{ $lg['bg_image_url'] !== '' ? 'block' : 'none' }}; background: rgba(5,8,20,{{ $lg['bg_dim'] / 100 }}); }
  .lg-p-orb { position: absolute; border-radius: 999px; filter: blur(42px); z-index: 2; opacity: {{ $lg['orb_opacity'] / 100 }}; pointer-events: none; animation-play-state: {{ !empty($lg['orb_animate']) ? 'running' : 'paused' }}; }
  .lg-p-o1 { width: 170px; height: 170px; left: -30px; top: -40px; background: {{ $lg['orb1'] }}; animation: lgPrev1 8s ease-in-out infinite alternate; }
  .lg-p-o2 { width: 160px; height: 160px; right: -25px; top: -10px; background: {{ $lg['orb2'] }}; animation: lgPrev2 9s ease-in-out infinite alternate; }
  .lg-p-o3 { width: 150px; height: 150px; left: 30%; bottom: -55px; background: {{ $lg['orb3'] }}; animation: lgPrev3 7.5s ease-in-out infinite alternate; }
  .lg-p-o4 { width: 110px; height: 110px; right: 20%; top: -20px; background: {{ $lg['orb4'] }}; animation: lgPrev2 10s ease-in-out infinite alternate-reverse; }
  @keyframes lgPrev1 { from { transform: translate(0,0) scale(0.95); } to { transform: translate(90px, 50px) scale(1.22); } }
  @keyframes lgPrev2 { from { transform: translate(0,0) scale(1.05); } to { transform: translate(-80px, 45px) scale(0.9); } }
  @keyframes lgPrev3 { from { transform: translate(0,0) scale(0.92); } to { transform: translate(60px, -45px) scale(1.2); } }
  .lg-preview-card {
    position: relative; z-index: 3; padding: 16px 18px; border-radius: {{ $lg['radius'] }}px;
    background-color: rgba(8,14,30,{{ $lg['glass_alpha'] / 100 }});
    background-image: linear-gradient(145deg, rgba(255,255,255,.14) 0%, rgba(255,255,255,.03) 52%, rgba(255,255,255,.07) 100%);
    border: 1px solid rgba(255,255,255,.22);
    box-shadow: 0 20px 50px rgba(0,0,0,.36), inset 0 1px 0 rgba(255,255,255,.34);
    backdrop-filter: blur({{ $lg['glass_blur'] }}px) saturate(195%);
    -webkit-backdrop-filter: blur({{ $lg['glass_blur'] }}px) saturate(195%);
    display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;
  }
  .lg-prev-brand { display: flex; align-items: center; gap: 10px; font-weight: 800; font-size: 18px; color: #eef4ff; }
  .lg-prev-logo { width: 34px; height: 34px; border-radius: 10px; object-fit: cover; display: {{ $lg['logo_url'] !== '' ? 'block' : 'none' }}; border: 1px solid rgba(255,255,255,.22); }
  .lg-preset-grid { display: flex; flex-wrap: wrap; gap: 8px; }
  .lg-preset-btn { border-radius: 999px !important; padding: 6px 13px !important; font-size: 12px !important; background: rgba(255,255,255,.08) !important; color: #eef4ff !important; border: 1px solid rgba(255,255,255,.2) !important; cursor: pointer; }
  .lg-color-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(105px, 1fr)); gap: 10px; }
  .lg-color-item label { font-size: 12px; display: block; margin-bottom: 4px; opacity: .82; }
  .lg-color-item input[type="color"] { width: 100%; height: 36px; padding: 2px; border-radius: 10px; cursor: pointer; border: 1px solid rgba(255,255,255,.2); background: rgba(6,11,25,.8); }
  .lg-range-row { margin-bottom: 13px; }
  .lg-range-row label { display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 4px; opacity: .88; }
  .lg-range-row input[type="range"] { width: 100%; accent-color: var(--lg-accent, #38bdf8); }
  .lg-asset-prev { width: 100%; max-height: 115px; object-fit: cover; border-radius: 12px; border: 1px solid rgba(255,255,255,.16); margin-bottom: 8px; display: block; background: rgba(0,0,0,.35); }
  .lg-asset-logo { width: 54px; height: 54px; object-fit: cover; border-radius: 14px; border: 1px solid rgba(255,255,255,.2); margin-bottom: 8px; }
</style>

@if(session('lg_success'))
    <div class="alert alert-success">{{ session('lg_success') }}</div>
@endif
@if($errors->any())
    <div class="alert alert-danger">
        <ul style="margin:0;padding-left:18px;">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="lg-preview-wrap" id="lgPreviewWrap">
    <div class="lg-preview-bg" id="lgPrevBg"></div>
    <div class="lg-preview-dim" id="lgPrevDim"></div>
    <div class="lg-p-orb lg-p-o1" id="lgPrevO1"></div>
    <div class="lg-p-orb lg-p-o2" id="lgPrevO2"></div>
    <div class="lg-p-orb lg-p-o3" id="lgPrevO3"></div>
    <div class="lg-p-orb lg-p-o4" id="lgPrevO4"></div>
    <div class="lg-preview-card" id="lgPrevCard">
        <div>
            <div class="lg-prev-brand">
                <img id="lgPrevLogo" class="lg-prev-logo" src="{{ $lg['logo_url'] }}" alt="Logo" />
                <span id="lgPrevName">{{ $lg['brand_name'] }}</span>
            </div>
            <div style="font-size:12px;opacity:.72;margin-top:4px;">Live Preview Liquid Glass (mode Zine bisa langsung dicoba via tombol switch kanan bawah)</div>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <span class="btn btn-success btn-xs">Start</span>
            <span class="btn btn-warning btn-xs">Restart</span>
            <span class="btn btn-danger btn-xs">Kill</span>
        </div>
    </div>
</div>

<form id="lgMainForm" method="POST" action="{{ route('admin.liquid-glass.update') }}" enctype="multipart/form-data">
    @csrf
    <div class="box box-primary">
        <div class="box-header"><h3 class="box-title">1. Pilih Tema Default &amp; Kontrol User</h3></div>
        <div class="box-body">
            <div class="lg-mode-picker">
                <label class="lg-mode-card {{ ($lg['theme_mode'] ?? 'liquid') === 'liquid' ? 'active' : '' }}" data-mode-card="liquid">
                    <input type="radio" name="theme_mode" value="liquid" {{ ($lg['theme_mode'] ?? 'liquid') === 'liquid' ? 'checked' : '' }} />
                    <span class="lg-mode-badge" style="background:rgba(56,189,248,.22);color:#7dd3fc;">Glass Dark</span>
                    <strong>Liquid Glass</strong>
                    <small>Kaca transparan bening, orb animasi, wallpaper custom &amp; aksen modern.</small>
                </label>
                <label class="lg-mode-card {{ ($lg['theme_mode'] ?? 'liquid') === 'zine' ? 'active' : '' }}" data-mode-card="zine">
                    <input type="radio" name="theme_mode" value="zine" {{ ($lg['theme_mode'] ?? 'liquid') === 'zine' ? 'checked' : '' }} />
                    <span class="lg-mode-badge" style="background:#ffd000;color:#111;border:1px solid #111;">Editorial</span>
                    <strong>Zine / Manga Mode</strong>
                    <small>Kertas putih halftone, border hitam tegas, shadow solid, highlighter kuning &amp; font Unbounded + Space Mono.</small>
                </label>
            </div>
            <label class="lg-switch-row">
                <span class="lg-sw-label">Izinkan user ganti tema sendiri (tombol switch pojok kanan bawah)</span>
                <span class="lg-switch"><input type="checkbox" name="allow_user_switch" value="1" {{ !empty($lg['allow_user_switch']) ? 'checked' : '' }}><span class="lg-switch-slider"></span></span>
            </label>
            <label class="lg-switch-row">
                <span class="lg-sw-label">Tampilkan kartu Spesifikasi VPS Live di halaman Home</span>
                <span class="lg-switch"><input type="checkbox" name="show_vps_info" value="1" {{ !empty($lg['show_vps_info']) ? 'checked' : '' }}><span class="lg-switch-slider"></span></span>
            </label>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="box box-info">
                <div class="box-header"><h3 class="box-title">2. Identitas Panel &amp; Label Info VPS</h3></div>
                <div class="box-body">
                    <div class="form-group">
                        <label>Nama Panel (Brand Name)</label>
                        <input type="text" name="brand_name" id="inBrand" class="form-control" value="{{ $lg['brand_name'] }}" maxlength="60" />
                    </div>
                    <div class="form-group">
                        <label>Deskripsi Link Preview (OG Description)</label>
                        <input type="text" name="og_description" class="form-control" value="{{ $lg['og_description'] }}" maxlength="200" />
                    </div>
                    <div class="form-group">
                        <label>Teks Footer Kustom (Opsional)</label>
                        <input type="text" name="footer_text" class="form-control" value="{{ $lg['footer_text'] }}" maxlength="140" />
                    </div>
                    <hr style="border-color:rgba(255,255,255,.1);" />
                    <div class="form-group">
                        <label>Label Provider / Region VPS</label>
                        <input type="text" name="vps_provider_label" class="form-control" value="{{ $lg['vps_provider_label'] }}" maxlength="80" placeholder="Contoh: AWS EC2 • Sydney / Jakarta" />
                    </div>
                    <div class="form-group">
                        <label>Label Network VPS</label>
                        <input type="text" name="vps_network_label" class="form-control" value="{{ $lg['vps_network_label'] }}" maxlength="80" placeholder="Contoh: IPv4 • 1 Gbps Shared" />
                    </div>
                    <div class="form-group">
                        <label>Catatan VPS (Opsional, tampil di kartu Home)</label>
                        <input type="text" name="vps_note" class="form-control" value="{{ $lg['vps_note'] }}" maxlength="160" placeholder="Contoh: Online 24/7 • Dilarang mining / DDoS" />
                    </div>
                </div>
            </div>

            <div class="box box-warning">
                <div class="box-header"><h3 class="box-title">3. Kustomisasi Zine / Manga Mode</h3></div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-xs-4">
                            <div class="form-group">
                                <label>Badge Kanji</label>
                                <input type="text" name="zine_kanji" class="form-control" value="{{ $lg['zine_kanji'] }}" maxlength="4" />
                            </div>
                        </div>
                        <div class="col-xs-4">
                            <div class="form-group">
                                <label>Teks Edisi</label>
                                <input type="text" name="zine_badge" class="form-control" value="{{ $lg['zine_badge'] }}" maxlength="20" placeholder="VOL.01" />
                            </div>
                        </div>
                        <div class="col-xs-4">
                            <div class="lg-color-item">
                                <label>Highlighter</label>
                                <input type="color" name="zine_accent" value="{{ $lg['zine_accent'] }}" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-6">
                            <div class="form-group">
                                <label>Headline Baris 1</label>
                                <input type="text" name="zine_headline_1" class="form-control" value="{{ $lg['zine_headline_1'] }}" maxlength="40" />
                            </div>
                        </div>
                        <div class="col-xs-6">
                            <div class="form-group">
                                <label>Headline Baris 2</label>
                                <input type="text" name="zine_headline_2" class="form-control" value="{{ $lg['zine_headline_2'] }}" maxlength="40" />
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Kalimat Ketik Tambahan (Opsional, 1 per baris: <code>BARIS 1 | BARIS 2</code>)</label>
                        <textarea name="zine_extra_lines" class="form-control" rows="3" placeholder="DEPLOY BOT. | ZERO DRAMA.&#10;FULL POWER. | STAY ONLINE.">{{ $lg['zine_extra_lines'] ?? '' }}</textarea>
                        <small class="text-muted">Akan diputar bergantian setelah Headline Baris 1 &amp; 2 di atas.</small>
                    </div>
                    <div class="form-group">
                        <label>Sub-judul Hero Zine</label>
                        <input type="text" name="zine_sub" class="form-control" value="{{ $lg['zine_sub'] }}" maxlength="120" />
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="box box-success">
                <div class="box-header"><h3 class="box-title">4. Setting Liquid Glass, Preset &amp; Animasi</h3></div>
                <div class="box-body">
                    <div class="lg-preset-grid" style="margin-bottom:14px;">
                        <button type="button" class="lg-preset-btn" data-preset="wacaller">WaCaller</button>
                        <button type="button" class="lg-preset-btn" data-preset="ocean">Ocean Frost</button>
                        <button type="button" class="lg-preset-btn" data-preset="aurora">Aurora</button>
                        <button type="button" class="lg-preset-btn" data-preset="emerald">Emerald</button>
                        <button type="button" class="lg-preset-btn" data-preset="crimson">Crimson</button>
                        <button type="button" class="lg-preset-btn" data-preset="minimal">Minimal</button>
                    </div>
                    <div class="lg-color-grid" style="margin-bottom:14px;">
                        <div class="lg-color-item"><label>BG</label><input type="color" name="bg_color" id="inBg" value="{{ $lg['bg_color'] }}"></div>
                        <div class="lg-color-item"><label>Orb 1</label><input type="color" name="orb1" id="inO1" value="{{ $lg['orb1'] }}"></div>
                        <div class="lg-color-item"><label>Orb 2</label><input type="color" name="orb2" id="inO2" value="{{ $lg['orb2'] }}"></div>
                        <div class="lg-color-item"><label>Orb 3</label><input type="color" name="orb3" id="inO3" value="{{ $lg['orb3'] }}"></div>
                        <div class="lg-color-item"><label>Orb 4</label><input type="color" name="orb4" id="inO4" value="{{ $lg['orb4'] }}"></div>
                        <div class="lg-color-item"><label>Aksen</label><input type="color" name="accent" id="inAccent" value="{{ $lg['accent'] }}"></div>
                    </div>

                    <div class="lg-range-row">
                        <label><span>Blur Kaca</span><strong id="vBlur">{{ $lg['glass_blur'] }}px</strong></label>
                        <input type="range" name="glass_blur" id="inBlur" min="0" max="36" value="{{ $lg['glass_blur'] }}">
                    </div>
                    <div class="lg-range-row">
                        <label><span>Kepekatan Kartu Kaca (0% = Paling Bening)</span><strong id="vAlpha">{{ $lg['glass_alpha'] }}%</strong></label>
                        <input type="range" name="glass_alpha" id="inAlpha" min="0" max="90" value="{{ $lg['glass_alpha'] }}">
                    </div>
                    <div class="lg-range-row">
                        <label><span>Kecerahan Orb</span><strong id="vOrbOp">{{ $lg['orb_opacity'] }}%</strong></label>
                        <input type="range" name="orb_opacity" id="inOrbOp" min="0" max="100" value="{{ $lg['orb_opacity'] }}">
                    </div>
                    <div class="lg-range-row">
                        <label><span>Blur Orb</span><strong id="vOrbBlur">{{ $lg['orb_blur'] }}px</strong></label>
                        <input type="range" name="orb_blur" id="inOrbBlur" min="30" max="140" value="{{ $lg['orb_blur'] }}">
                    </div>
                    <div class="lg-range-row">
                        <label><span>Sudut Membulat</span><strong id="vRadius">{{ $lg['radius'] }}px</strong></label>
                        <input type="range" name="radius" id="inRadius" min="6" max="32" value="{{ $lg['radius'] }}">
                    </div>
                    <div class="lg-range-row">
                        <label><span>Durasi Animasi Orb</span><strong id="vSpeed">{{ $lg['orb_speed'] }}s</strong></label>
                        <input type="range" name="orb_speed" id="inSpeed" min="5" max="40" value="{{ $lg['orb_speed'] }}">
                    </div>

                    <label class="lg-switch-row"><span class="lg-sw-label">Animasi gerak orb</span><span class="lg-switch"><input type="checkbox" name="orb_animate" id="inAnim" value="1" {{ !empty($lg['orb_animate']) ? 'checked' : '' }}><span class="lg-switch-slider"></span></span></label>
                    <label class="lg-switch-row"><span class="lg-sw-label">Tekstur noise halus</span><span class="lg-switch"><input type="checkbox" name="noise" id="inNoise" value="1" {{ !empty($lg['noise']) ? 'checked' : '' }}><span class="lg-switch-slider"></span></span></label>
                    <label class="lg-switch-row"><span class="lg-sw-label">GSAP scroll reveal</span><span class="lg-switch"><input type="checkbox" name="gsap_enabled" value="1" {{ !empty($lg['gsap_enabled']) ? 'checked' : '' }}><span class="lg-switch-slider"></span></span></label>
                    <label class="lg-switch-row"><span class="lg-sw-label">Parallax server &amp; orb</span><span class="lg-switch"><input type="checkbox" name="parallax_enabled" value="1" {{ !empty($lg['parallax_enabled']) ? 'checked' : '' }}><span class="lg-switch-slider"></span></span></label>
                    <label class="lg-switch-row"><span class="lg-sw-label">Lenis smooth scroll</span><span class="lg-switch"><input type="checkbox" name="lenis_enabled" value="1" {{ !empty($lg['lenis_enabled']) ? 'checked' : '' }}><span class="lg-switch-slider"></span></span></label>
                </div>
            </div>

            <div class="box box-default">
                <div class="box-header"><h3 class="box-title">5. Thumbnail, Logo &amp; Wallpaper</h3></div>
                <div class="box-body">
                    <div class="form-group">
                        <label>Thumbnail Preview Link (OG)</label>
                        <img id="prevThumbImg" class="lg-asset-prev" src="{{ $lg['thumbnail_url'] }}" style="{{ $lg['thumbnail_url'] ? '' : 'display:none;' }}" alt="Thumbnail" />
                        <input type="file" name="thumbnail_file" id="fileThumb" class="form-control" accept=".png,.jpg,.jpeg,.webp,.gif" style="margin-bottom:6px;">
                        <input type="text" name="thumbnail_url" class="form-control" value="{{ $lg['thumbnail_url'] }}" placeholder="Atau paste URL https://...">
                        @if($lg['thumbnail_url'])
                            <label class="lg-switch-row" style="margin-top:6px;"><span class="lg-sw-label">Hapus thumbnail</span><span class="lg-switch"><input type="checkbox" name="remove_thumbnail" value="1"><span class="lg-switch-slider"></span></span></label>
                        @endif
                    </div>
                    <div class="form-group">
                        <label>Logo &amp; Favicon Panel</label>
                        <img id="prevLogoImg" class="lg-asset-logo" src="{{ $lg['logo_url'] }}" style="{{ $lg['logo_url'] ? '' : 'display:none;' }}" alt="Logo" />
                        <input type="file" name="logo_file" id="fileLogo" class="form-control" accept=".png,.jpg,.jpeg,.webp,.ico,.gif" style="margin-bottom:6px;">
                        <input type="text" name="logo_url" class="form-control" value="{{ $lg['logo_url'] }}" placeholder="Atau paste URL https://...">
                        @if($lg['logo_url'])
                            <label class="lg-switch-row" style="margin-top:6px;"><span class="lg-sw-label">Hapus logo</span><span class="lg-switch"><input type="checkbox" name="remove_logo" value="1"><span class="lg-switch-slider"></span></span></label>
                        @endif
                    </div>
                    <div class="form-group">
                        <label>Wallpaper Background (Khusus Liquid Glass)</label>
                        <img id="prevBgImg" class="lg-asset-prev" src="{{ $lg['bg_image_url'] }}" style="{{ $lg['bg_image_url'] ? '' : 'display:none;' }}" alt="Background" />
                        <input type="file" name="bg_image_file" id="fileBg" class="form-control" accept=".png,.jpg,.jpeg,.webp,.gif" style="margin-bottom:6px;">
                        <input type="text" name="bg_image_url" class="form-control" value="{{ $lg['bg_image_url'] }}" placeholder="Atau paste URL https://...">
                        <div class="lg-range-row" style="margin-top:8px;">
                            <label><span>Gelapkan Wallpaper</span><strong id="vBgDim">{{ $lg['bg_dim'] }}%</strong></label>
                            <input type="range" name="bg_dim" id="inBgDim" min="0" max="90" value="{{ $lg['bg_dim'] }}">
                        </div>
                        @if($lg['bg_image_url'])
                            <label class="lg-switch-row" style="margin-top:6px;"><span class="lg-sw-label">Hapus wallpaper</span><span class="lg-switch"><input type="checkbox" name="remove_bg_image" value="1"><span class="lg-switch-slider"></span></span></label>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="box box-default">
        <div class="box-body" style="display:flex;gap:10px;flex-wrap:wrap;justify-content:space-between;">
            <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Simpan Pengaturan</button>
            <button type="button" id="lgResetTrigger" class="btn btn-danger"><i class="fa fa-refresh"></i> Reset ke Default</button>
        </div>
    </div>

{{-- LG-EXT-UI-START --}}
@php
  $__lgF = is_file(public_path('liquid-theme.json')) ? json_decode((string) file_get_contents(public_path('liquid-theme.json')), true) : [];
  if (!is_array($__lgF)) { $__lgF = []; }
  $__lgTwOn = array_key_exists('login_tw_enabled', $__lgF) ? (bool) $__lgF['login_tw_enabled'] : true;
  $__lgLogOn = array_key_exists('login_tw_log_enabled', $__lgF) ? (bool) $__lgF['login_tw_log_enabled'] : true;
  $__lgAdmOn = array_key_exists('admin_custom_enabled', $__lgF) ? (bool) $__lgF['admin_custom_enabled'] : true;
@endphp
<input type="hidden" name="lg_ext_form" value="1">
<div class="box box-warning lg-ext-box" style="margin-top: 20px;">
  <div class="box-header with-border">
    <h3 class="box-title">Kustomisasi Login Typewriter &amp; Admin Panel</h3>
  </div>
  <div class="box-body">
    <div class="row">
      <div class="col-md-6">
        <div class="form-group">
          <label><input type="checkbox" name="login_tw_enabled" value="1" {{ $__lgTwOn ? 'checked' : '' }}> Aktifkan Animasi Ketikan di Dalam Kotak Login</label>
        </div>
        <div class="form-group">
          <label><input type="checkbox" name="login_tw_log_enabled" value="1" {{ $__lgLogOn ? 'checked' : '' }}> Tampilkan Mini Status Log di Login</label>
        </div>
        <div class="form-group">
          <label class="control-label">Badge Status Login</label>
          <input type="text" class="form-control" name="login_tw_badge" value="{{ $__lgF['login_tw_badge'] ?? 'SYSTEM READY • 24/7' }}">
        </div>
        <div class="form-group">
          <label class="control-label">Subteks Login</label>
          <input type="text" class="form-control" name="login_tw_sub" value="{{ $__lgF['login_tw_sub'] ?? 'Masuk untuk mengelola container, console realtime, dan file server.' }}">
        </div>
        <div class="form-group">
          <label class="control-label">Daftar Kalimat Ketikan (1 pasang per baris, pisah dengan |)</label>
          <textarea class="form-control" rows="4" name="login_tw_lines">{{ $__lgF['login_tw_lines'] ?? "DEPLOY FASTER. | CONTROL EVERYTHING.\nZERO FRICTION. | PURE UPTIME.\nBUILD. LAUNCH. | SCALE INSTANTLY." }}</textarea>
          <span class="lg-ext-hint">Contoh: <code>DEPLOY BOT. | ZERO DRAMA.</code></span>
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-group">
          <label><input type="checkbox" name="admin_custom_enabled" value="1" {{ $__lgAdmOn ? 'checked' : '' }}> Aktifkan Kustomisasi Tampilan Admin Panel</label>
        </div>
        <div class="form-group">
          <label class="control-label">Badge Header Admin</label>
          <input type="text" class="form-control" name="admin_badge_text" value="{{ $__lgF['admin_badge_text'] ?? 'ADMIN STUDIO' }}">
        </div>
        <div class="row">
          <div class="col-xs-6">
            <div class="form-group">
              <label class="control-label">Warna Aksen Admin</label>
              <input type="color" class="form-control lg-ext-color" name="admin_accent_color" value="{{ $__lgF['admin_accent_color'] ?? '#ffd000' }}">
            </div>
          </div>
          <div class="col-xs-6">
            <div class="form-group">
              <label class="control-label">BG Admin (Mode Zine)</label>
              <input type="color" class="form-control lg-ext-color" name="admin_bg_color" value="{{ $__lgF['admin_bg_color'] ?? '#faf6e8' }}">
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-xs-6">
            <div class="form-group">
              <label class="control-label">Radius Kartu (0–24 px)</label>
              <input type="number" min="0" max="24" class="form-control" name="admin_card_radius" value="{{ $__lgF['admin_card_radius'] ?? '0' }}">
            </div>
          </div>
          <div class="col-xs-6">
            <div class="form-group">
              <label class="control-label">Tebal Border (1–4 px)</label>
              <input type="number" min="1" max="4" class="form-control" name="admin_border_width" value="{{ $__lgF['admin_border_width'] ?? '2' }}">
            </div>
          </div>
        </div>
        <div class="form-group">
          <label class="control-label">Teks Footer Admin</label>
          <input type="text" class="form-control" name="admin_footer_text" value="{{ $__lgF['admin_footer_text'] ?? '© 2026 HFZZ.SITE • Built to run 24/7' }}">
        </div>
      </div>
    </div>
  </div>
  <div class="box-footer">
    <button type="submit" class="btn btn-primary pull-right">Simpan Pengaturan</button>
  </div>
</div>
{{-- LG-EXT-UI-END --}}
</form>

<form id="lgResetForm" method="POST" action="{{ route('admin.liquid-glass.reset') }}" style="display:none;">
    @csrf
</form>
@endsection

@section('footer-scripts')
    @parent
<script>
(function () {
  var PRESETS = {
    wacaller: { bg:'#050814', o1:'#0ea5e9', o2:'#8b5cf6', o3:'#10b981', o4:'#f472b6', ac:'#38bdf8', blur:14, alpha:14, orbOp:76, orbBlur:74, rad:22, spd:12, anim:true, noise:true },
    ocean:    { bg:'#040a18', o1:'#0284c7', o2:'#1d4ed8', o3:'#14b8a6', o4:'#38bdf8', ac:'#22d3ee', blur:16, alpha:12, orbOp:82, orbBlur:78, rad:22, spd:13, anim:true, noise:true },
    aurora:   { bg:'#090516', o1:'#7c3aed', o2:'#db2777', o3:'#4f46e5', o4:'#f472b6', ac:'#c084fc', blur:16, alpha:14, orbOp:80, orbBlur:76, rad:22, spd:11, anim:true, noise:true },
    emerald:  { bg:'#04120e', o1:'#10b981', o2:'#0d9488', o3:'#22d3ee', o4:'#84cc16', ac:'#34d399', blur:14, alpha:16, orbOp:74, orbBlur:74, rad:20, spd:14, anim:true, noise:true },
    crimson:  { bg:'#14050a', o1:'#e11d48', o2:'#9333ea', o3:'#f97316', o4:'#fb7185', ac:'#fb7185', blur:14, alpha:16, orbOp:74, orbBlur:74, rad:20, spd:11, anim:true, noise:true },
    minimal:  { bg:'#0b0f19', o1:'#334155', o2:'#1e293b', o3:'#0f172a', o4:'#475569', ac:'#38bdf8', blur:12, alpha:46, orbOp:22, orbBlur:100, rad:16, spd:24, anim:false, noise:false }
  };

  function hexRgb(h) {
    h = (h || '').replace('#', '');
    if (h.length !== 6) return '56, 189, 248';
    return parseInt(h.slice(0,2),16) + ', ' + parseInt(h.slice(2,4),16) + ', ' + parseInt(h.slice(4,6),16);
  }
  function $(id) { return document.getElementById(id); }

  document.querySelectorAll('.lg-mode-card').forEach(function (card) {
    card.addEventListener('click', function () {
      document.querySelectorAll('.lg-mode-card').forEach(function (c) { c.classList.remove('active'); });
      card.classList.add('active');
      var inp = card.querySelector('input[type="radio"]');
      if (inp) inp.checked = true;
    });
  });

  function liveApply() {
    var bg = $('inBg').value, o1 = $('inO1').value, o2 = $('inO2').value, o3 = $('inO3').value, o4 = $('inO4').value, ac = $('inAccent').value;
    var blur = $('inBlur').value, alpha = $('inAlpha').value, orbOp = $('inOrbOp').value, orbBlur = $('inOrbBlur').value, rad = $('inRadius').value, spd = $('inSpeed').value, dim = $('inBgDim').value;
    var anim = $('inAnim').checked, noise = $('inNoise').checked;

    $('vBlur').textContent = blur + 'px';
    $('vAlpha').textContent = alpha + '%';
    $('vOrbOp').textContent = orbOp + '%';
    $('vOrbBlur').textContent = orbBlur + 'px';
    $('vRadius').textContent = rad + 'px';
    $('vSpeed').textContent = spd + 's';
    $('vBgDim').textContent = dim + '%';

    var root = document.documentElement.style;
    root.setProperty('--lg-bg', bg);
    root.setProperty('--lg-bg-rgb', hexRgb(bg));
    root.setProperty('--lg-orb1', o1);
    root.setProperty('--lg-orb2', o2);
    root.setProperty('--lg-orb3', o3);
    root.setProperty('--lg-orb4', o4);
    root.setProperty('--lg-accent', ac);
    root.setProperty('--lg-accent-rgb', hexRgb(ac));
    root.setProperty('--lg-blur', blur + 'px');
    root.setProperty('--lg-card-alpha', (alpha / 100).toFixed(2));
    root.setProperty('--lg-orb-opacity', (orbOp / 100).toFixed(2));
    root.setProperty('--lg-orb-blur', orbBlur + 'px');
    root.setProperty('--lg-radius', rad + 'px');
    root.setProperty('--lg-orb-speed', spd + 's');
    root.setProperty('--lg-orb-play', anim ? 'running' : 'paused');
    root.setProperty('--lg-noise-display', noise ? 'block' : 'none');
    root.setProperty('--lg-bg-dim', (dim / 100).toFixed(2));

    $('lgPreviewWrap').style.background = bg;
    [$('lgPrevO1'), $('lgPrevO2'), $('lgPrevO3'), $('lgPrevO4')].forEach(function (el, i) {
      el.style.background = [o1, o2, o3, o4][i];
      el.style.opacity = orbOp / 100;
      el.style.animationPlayState = anim ? 'running' : 'paused';
    });
    $('lgPrevDim').style.background = 'rgba(' + hexRgb(bg) + ',' + (dim / 100) + ')';
    var card = $('lgPrevCard');
    card.style.borderRadius = rad + 'px';
    card.style.backgroundColor = 'rgba(8,14,30,' + (alpha / 100) + ')';
    card.style.backgroundImage = 'linear-gradient(145deg, rgba(255,255,255,0.14) 0%, rgba(255,255,255,0.03) 52%, rgba(255,255,255,0.07) 100%)';
    card.style.backdropFilter = 'blur(' + blur + 'px) saturate(195%)';
    card.style.webkitBackdropFilter = 'blur(' + blur + 'px) saturate(195%)';
    $('lgPrevName').textContent = $('inBrand').value.trim() || 'Pterodactyl';
  }

  document.querySelectorAll('#lgMainForm input').forEach(function (el) {
    el.addEventListener('input', liveApply);
    el.addEventListener('change', liveApply);
  });

  document.querySelectorAll('.lg-preset-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var p = PRESETS[btn.dataset.preset];
      if (!p) return;
      $('inBg').value = p.bg; $('inO1').value = p.o1; $('inO2').value = p.o2; $('inO3').value = p.o3; $('inO4').value = p.o4; $('inAccent').value = p.ac;
      $('inBlur').value = p.blur; $('inAlpha').value = p.alpha; $('inOrbOp').value = p.orbOp; $('inOrbBlur').value = p.orbBlur; $('inRadius').value = p.rad; $('inSpeed').value = p.spd;
      $('inAnim').checked = p.anim; $('inNoise').checked = p.noise;
      liveApply();
    });
  });

  function bindFilePreview(inputId, imgId, cb) {
    var el = $(inputId);
    if (!el) return;
    el.addEventListener('change', function (e) {
      var f = e.target.files && e.target.files[0];
      if (!f) return;
      var u = URL.createObjectURL(f);
      var img = $(imgId);
      img.src = u; img.style.display = 'block';
      if (cb) cb(u);
    });
  }
  bindFilePreview('fileThumb', 'prevThumbImg');
  bindFilePreview('fileLogo', 'prevLogoImg', function (u) { $('lgPrevLogo').src = u; $('lgPrevLogo').style.display = 'block'; });
  bindFilePreview('fileBg', 'prevBgImg', function (u) { $('lgPrevBg').style.backgroundImage = "url('" + u + "')"; $('lgPrevDim').style.display = 'block'; });

  $('lgResetTrigger').addEventListener('click', function () {
    if (confirm('Reset semua setting tema, gambar & nama panel ke default?')) {
      $('lgResetForm').submit();
    }
  });
})();
</script>
@endsection
