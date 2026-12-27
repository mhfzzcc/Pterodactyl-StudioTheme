
@php
    $lgPath = public_path('liquid-theme.json');
    $lgRaw = file_exists($lgPath) ? json_decode((string) @file_get_contents($lgPath), true) : [];
    $lg = array_merge([
        'theme_mode' => 'liquid',
        'allow_user_switch' => true,
        'show_vps_info' => true,
        'vps_provider_label' => 'AWS Cloud VPS',
        'vps_network_label' => 'IPv4 • Public High-Speed',
        'vps_note' => '',
        'zine_kanji' => '記',
        'zine_badge' => 'VOL.01',
        'zine_accent' => '#ffd000',
        'zine_headline_1' => 'YOUR SERVER.',
        'zine_headline_2' => 'YOUR CONTROL.',
        'zine_extra_lines' => '',
        'zine_sub' => 'Pantau server, console, dan spesifikasi VPS secara real-time.',
        'brand_name' => config('app.name', 'Pterodactyl') ?: 'Pterodactyl',
        'og_description' => 'Control panel server modern dengan tema Liquid Glass & Zine Editorial.',
        'footer_text' => '',
        'bg_color' => '#050814',
        'orb1' => '#0ea5e9',
        'orb2' => '#8b5cf6',
        'orb3' => '#10b981',
        'orb4' => '#f472b6',
        'accent' => '#38bdf8',
        'glass_blur' => 14,
        'glass_alpha' => 16,
        'orb_opacity' => 76,
        'orb_blur' => 76,
        'radius' => 20,
        'orb_speed' => 12,
        'orb_animate' => true,
        'noise' => true,
        'gsap_enabled' => true,
        'parallax_enabled' => true,
        'lenis_enabled' => true,
        'thumbnail_url' => '',
        'logo_url' => '',
        'bg_image_url' => '',
        'bg_dim' => 55,
    ], is_array($lgRaw) ? $lgRaw : []);

    $hexToRgb = function ($hex, $fallback) {
        $h = is_string($hex) ? ltrim(trim($hex), '#') : '';
        if (!preg_match('/^[0-9a-fA-F]{6}$/', $h)) return $fallback;
        return hexdec(substr($h, 0, 2)) . ', ' . hexdec(substr($h, 2, 2)) . ', ' . hexdec(substr($h, 4, 2));
    };

    $lgBgRgb = $hexToRgb($lg['bg_color'], '5, 8, 20');
    $lgAccentRgb = $hexToRgb($lg['accent'], '56, 189, 248');
    $lgThumbAbs = $lg['thumbnail_url'] !== '' ? (str_starts_with($lg['thumbnail_url'], '/') ? url($lg['thumbnail_url']) : $lg['thumbnail_url']) : '';
    $lgLogoAbs = $lg['logo_url'] !== '' ? (str_starts_with($lg['logo_url'], '/') ? url($lg['logo_url']) : $lg['logo_url']) : '';
    $lgBgUrlCss = $lg['bg_image_url'] !== '' ? "url('" . $lg['bg_image_url'] . "')" : 'none';
    $lgLogoUrlCss = $lg['logo_url'] !== '' ? "url('" . $lg['logo_url'] . "')" : 'none';

    $lgClientCfg = [
        'theme_mode' => $lg['theme_mode'] === 'zine' ? 'zine' : 'liquid',
        'allow_user_switch' => !empty($lg['allow_user_switch']),
        'show_vps_info' => !empty($lg['show_vps_info']),
        'zine_kanji' => $lg['zine_kanji'],
        'zine_badge' => $lg['zine_badge'],
        'zine_headline_1' => $lg['zine_headline_1'],
        'zine_headline_2' => $lg['zine_headline_2'],
        'zine_extra_lines' => $lg['zine_extra_lines'] ?? '',
        'zine_sub' => $lg['zine_sub'],
        'brand_name' => $lg['brand_name'],
        'logo_url' => $lg['logo_url'],
        'footer_text' => $lg['footer_text'],
        'orb_animate' => !empty($lg['orb_animate']),
        'gsap_enabled' => !empty($lg['gsap_enabled']),
        'parallax_enabled' => !empty($lg['parallax_enabled']),
        'lenis_enabled' => !empty($lg['lenis_enabled']),
    ];
@endphp
<script>window.__LG_THEME__ = {!! json_encode($lgClientCfg, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!};(function(){var c=window.__LG_THEME__||{};var m=c.theme_mode||'liquid';if(c.allow_user_switch!==false){try{var s=localStorage.getItem('lg_user_theme');if(s==='liquid'||s==='zine')m=s;}catch(e){}}document.documentElement.setAttribute('data-lg-theme',m);})();</script>
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Mono:wght@400;700&family=Unbounded:wght@800;900&display=swap" rel="stylesheet" />
<meta property="og:title" content="{{ $lg['brand_name'] }}" />
<meta property="og:description" content="{{ $lg['og_description'] }}" />
<meta property="og:type" content="website" />
<meta name="twitter:card" content="{{ $lgThumbAbs ? 'summary_large_image' : 'summary' }}" />
<meta name="twitter:title" content="{{ $lg['brand_name'] }}" />
<meta name="twitter:description" content="{{ $lg['og_description'] }}" />
@if($lgThumbAbs)
<meta property="og:image" content="{{ $lgThumbAbs }}" />
<meta name="twitter:image" content="{{ $lgThumbAbs }}" />
@endif
@if($lgLogoAbs)
<link rel="icon" href="{{ $lgLogoAbs }}" />
<link rel="shortcut icon" href="{{ $lgLogoAbs }}" />
@endif
<style id="lg-vars">
:root {
  --lg-bg: {{ $lg['bg_color'] }};
  --lg-bg-rgb: {{ $lgBgRgb }};
  --lg-orb1: {{ $lg['orb1'] }};
  --lg-orb2: {{ $lg['orb2'] }};
  --lg-orb3: {{ $lg['orb3'] }};
  --lg-orb4: {{ $lg['orb4'] }};
  --lg-accent: {{ $lg['accent'] }};
  --lg-accent-rgb: {{ $lgAccentRgb }};
  --lg-zine-accent: {{ $lg['zine_accent'] }};
  --lg-blur: {{ (int) $lg['glass_blur'] }}px;
  --lg-card-alpha: {{ number_format(max(0, min(90, (int) $lg['glass_alpha'])) / 100, 2, '.', '') }};
  --lg-orb-opacity: {{ number_format(max(0, min(100, (int) $lg['orb_opacity'])) / 100, 2, '.', '') }};
  --lg-orb-blur: {{ (int) $lg['orb_blur'] }}px;
  --lg-radius: {{ (int) $lg['radius'] }}px;
  --lg-orb-speed: {{ (int) $lg['orb_speed'] }}s;
  --lg-orb-play: {{ !empty($lg['orb_animate']) ? 'running' : 'paused' }};
  --lg-noise-display: {{ !empty($lg['noise']) ? 'block' : 'none' }};
  --lg-bg-image: {!! $lgBgUrlCss !!};
  --lg-bg-display: {{ $lg['bg_image_url'] !== '' ? 'block' : 'none' }};
  --lg-bg-dim: {{ number_format(max(0, min(90, (int) $lg['bg_dim'])) / 100, 2, '.', '') }};
  --lg-logo-url: {!! $lgLogoUrlCss !!};
  --lg-logo-display: {{ $lg['logo_url'] !== '' ? 'inline-block' : 'none' }};
}
</style>
<link rel="stylesheet" href="/liquid-dynamic.css?v=11" />
<link rel="stylesheet" href="/theme-zine.css?v=7" />
<script src="/liquid-brand.js?v=7" defer></script>
<script src="/vendor/gsap.min.js" defer></script>
<script src="/vendor/ScrollTrigger.min.js" defer></script>
<script src="/vendor/lenis.min.js" defer></script>
<script src="/liquid-motion.js?v=9" defer></script>
<script src="/liquid-vps.js?v=7" defer></script>
<!-- LG-CONSOLE-V13-START -->
<link rel="stylesheet" href="/liquid-console.css?v=1">
<script src="/liquid-console.js?v=1" defer></script>
<!-- LG-CONSOLE-V13-END -->
<!-- LG-V2-START -->
@php
  $__lgExtPath = public_path('liquid-theme.json');
  $__lgExt = is_file($__lgExtPath) ? json_decode((string) file_get_contents($__lgExtPath), true) : [];
  if (!is_array($__lgExt)) { $__lgExt = []; }
  $__lgExtCfg = [
    'login_tw_enabled' => array_key_exists('login_tw_enabled', $__lgExt) ? (bool) $__lgExt['login_tw_enabled'] : true,
    'login_tw_log_enabled' => array_key_exists('login_tw_log_enabled', $__lgExt) ? (bool) $__lgExt['login_tw_log_enabled'] : true,
    'login_tw_badge' => (string) ($__lgExt['login_tw_badge'] ?? 'SYSTEM READY • 24/7'),
    'login_tw_lines' => (string) ($__lgExt['login_tw_lines'] ?? "DEPLOY FASTER. | CONTROL EVERYTHING.\nZERO FRICTION. | PURE UPTIME.\nBUILD. LAUNCH. | SCALE INSTANTLY."),
    'login_tw_sub' => (string) ($__lgExt['login_tw_sub'] ?? 'Masuk untuk mengelola container, console realtime, dan file server.'),
    'admin_custom_enabled' => array_key_exists('admin_custom_enabled', $__lgExt) ? (bool) $__lgExt['admin_custom_enabled'] : true,
    'admin_badge_text' => (string) ($__lgExt['admin_badge_text'] ?? 'ADMIN STUDIO'),
    'admin_accent_color' => (string) ($__lgExt['admin_accent_color'] ?? '#ffd000'),
    'admin_bg_color' => (string) ($__lgExt['admin_bg_color'] ?? '#faf6e8'),
    'admin_card_radius' => (int) ($__lgExt['admin_card_radius'] ?? 0),
    'admin_border_width' => (int) ($__lgExt['admin_border_width'] ?? 2),
    'admin_footer_text' => (string) ($__lgExt['admin_footer_text'] ?? '© 2026 HFZZ.SITE • Built to run 24/7'),
  ];
@endphp
<script>
(function(){try{localStorage.removeItem('lgv2_override');if(document.documentElement.getAttribute('data-lg-theme')==='v2'){document.documentElement.setAttribute('data-lg-theme','zine');}}catch(e){}})();
window.__LG_EXT__ = @json($__lgExtCfg);
</script>
<link rel="stylesheet" href="/liquid-v2.css?v=12">
<script src="/liquid-v2.js?v=8" defer></script>
<!-- LG-V2-END -->
<!-- HFZZ-THEME-LOCK-START -->
@php
    $hfzzGlobalTheme = 'zine';
    $hfzzIsAdmin = false;
    $hfzzFlashMsg = session('hfzz_error') ?: session('hfzz_success');
    $hfzzFlashErr = (bool) session('hfzz_error');
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('hfzz_store_settings')) {
            $t = \Illuminate\Support\Facades\DB::table('hfzz_store_settings')->where('key', 'global_theme')->value('value');
            if ($t === 'liquid' || $t === 'zine') {
                $hfzzGlobalTheme = $t;
            }
        }
        $u = \Illuminate\Support\Facades\Auth::user();
        $hfzzIsAdmin = ($u && $u->root_admin);
    } catch (\Throwable $e) {}
@endphp
<script>
(function(){
  var T = @json($hfzzGlobalTheme);
  var ADM = {{ $hfzzIsAdmin ? 'true' : 'false' }};
  window.__HFZZ_GLOBAL_THEME__ = T;
  window.__HFZZ_IS_ADMIN__ = ADM;
  document.documentElement.setAttribute('data-lg-theme', T);
  try {
    if (!ADM) {
      localStorage.setItem('lg_theme', T);
      localStorage.setItem('lg-theme', T);
    }
  } catch (e) {}
})();
</script>
@if(!$hfzzIsAdmin)
<style id="hfzz-hide-theme-controls">
  .hf-theme-btn, #lg-theme-toggle, #lgv2-theme-toggle, #theme-toggle,
  .lg-theme-toggle, .lg-theme-switch, .lgv2-theme-switch,
  [data-theme-toggle], [data-lg-theme-toggle] {
    display: none !important;
  }
</style>
@endif
@if($hfzzFlashMsg)
<script>
(function(){
  var msg = @json($hfzzFlashMsg);
  var isErr = {{ $hfzzFlashErr ? 'true' : 'false' }};
  function show(){
    if (!document.body || document.getElementById('hfzz-flash-toast')) return;
    var box = document.createElement('div');
    box.id = 'hfzz-flash-toast';
    box.style.cssText = 'position:fixed;top:14px;left:50%;transform:translateX(-50%);z-index:99999;max-width:92vw;width:440px;padding:12px 16px;border:2px solid #111;box-shadow:4px 4px 0 #111;font-family:system-ui,sans-serif;font-size:13px;font-weight:700;display:flex;align-items:flex-start;justify-content:space-between;gap:10px;background:' + (isErr ? '#fee2e2' : '#dcfce7') + ';color:' + (isErr ? '#7f1d1d' : '#14532d') + ';';
    var sp = document.createElement('span');
    sp.textContent = msg;
    var bt = document.createElement('button');
    bt.type = 'button';
    bt.textContent = 'x';
    bt.style.cssText = 'background:none;border:0;font-weight:900;font-size:16px;line-height:1;cursor:pointer;color:inherit;';
    bt.onclick = function(){ box.remove(); };
    box.appendChild(sp);
    box.appendChild(bt);
    document.body.appendChild(box);
  }
  if (document.body) show();
  else document.addEventListener('DOMContentLoaded', show);
})();
</script>
@endif
<!-- HFZZ-THEME-LOCK-END -->
<!-- HFZZ-LINKS-START -->
<script src="/hfzz-links.js?v=8" defer></script>
<!-- HFZZ-LINKS-END -->
