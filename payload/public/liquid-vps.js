(function () {
  var cfg = window.__LG_THEME__ || {};
  var HOST_ID = 'lg-vps-host';
  var SWITCH_ID = 'lg-theme-switcher';
  var pollTimer = null;
  var alive = true;
  var lastPath = window.location.pathname || '/';
  var lastTagRun = 0;
  var tagTimer = null;

  var STAT_RE = /^(Address|Uptime|CPU Load|Memory|Disk|Network \(Inbound\)|Network \(Outbound\)|Inbound|Outbound)$/i;

  function esc(str) {
    return String(str == null ? '' : str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function normPath() {
    return (window.location.pathname || '/').replace(/\/+$/, '') || '/';
  }

  function isHome() {
    return normPath() === '/';
  }

  function isServerPage() {
    return normPath().indexOf('/server/') === 0;
  }

  function getTheme() {
    return document.documentElement.getAttribute('data-lg-theme') || cfg.theme_mode || 'liquid';
  }

  function setTheme(next) {
    document.documentElement.setAttribute('data-lg-theme', next);
    try { localStorage.setItem('lg_user_theme', next); } catch (e) {}
    updateSwitcherLabel();
    if (next === 'zine' && isHome()) { startTypewriter(true); } else { stopTypewriter(); }
    if (window.ScrollTrigger && typeof window.ScrollTrigger.refresh === 'function') {
      setTimeout(function () { window.ScrollTrigger.refresh(); }, 80);
    }
  }

  function updateSwitcherLabel() {
    var btn = document.getElementById(SWITCH_ID);
    if (!btn) return;
    var cur = getTheme();
    btn.innerHTML = cur === 'zine'
      ? '<span class="lg-sw-ico">&#10022;</span> LIQUID'
      : '<span class="lg-sw-ico">&#35352;</span> ZINE';
    btn.title = cur === 'zine' ? 'Ganti ke tema Liquid Glass' : 'Ganti ke tema Zine Manga';
  }

  function ensureSwitcher() {
    if (cfg.allow_user_switch === false) return;
    var btn = document.getElementById(SWITCH_ID);
    if (!btn) {
      btn = document.createElement('button');
      btn.id = SWITCH_ID;
      btn.type = 'button';
      btn.addEventListener('click', function () {
        setTheme(getTheme() === 'zine' ? 'liquid' : 'zine');
      });
      document.body.appendChild(btn);
    }
    btn.classList.toggle('lg-sw-raised', isServerPage());
    updateSwitcherLabel();
  }

  function tagNavbar() {
    var kanji = (cfg.zine_kanji || '記').slice(0, 2);
    var logo = document.getElementById('logo');
    if (logo) {
      logo.setAttribute('data-lg-logo-wrap', '1');
      var link = logo.querySelector('a') || logo;
      link.setAttribute('data-lg-brand-link', '1');
      link.setAttribute('data-lg-kanji', kanji);

      var inner = logo.parentElement;
      if (inner && inner.id !== 'app') {
        inner.setAttribute('data-lg-navbar-inner', '1');
        var outer = inner.parentElement;
        if (outer && outer.id !== 'app' && outer !== document.body) {
          outer.setAttribute('data-lg-navbar', '1');
        }
      }
    }

    document.querySelectorAll('[class*="RightNavigation"]').forEach(function (rn) {
      rn.setAttribute('data-lg-right-nav', '1');
      var p = rn.parentElement;
      if (p && p.id !== 'app' && p !== document.body) {
        p.setAttribute('data-lg-navbar-inner', '1');
        if (p.parentElement && p.parentElement.id !== 'app' && p.parentElement !== document.body) {
          p.parentElement.setAttribute('data-lg-navbar', '1');
        }
      }
    });

    document.querySelectorAll('a.font-header, .main-header .logo').forEach(function (el) {
      el.setAttribute('data-lg-brand-link', '1');
      if (el.getAttribute('data-lg-kanji') !== kanji) el.setAttribute('data-lg-kanji', kanji);
    });
  }

  function tagServerRows() {
    var rows = Array.from(document.querySelectorAll('[class*="ServerRow"]')).filter(function (el) {
      return !el.parentElement || !el.parentElement.closest('[class*="ServerRow"]');
    });
    rows.forEach(function (row, idx) {
      row.setAttribute('data-lg-ch', 'CH. ' + String(idx + 1).padStart(2, '0'));
    });
  }

  function hasNonTransparentBg(el) {
    try {
      var bg = getComputedStyle(el).backgroundColor || '';
      if (!bg || bg === 'transparent') return false;
      var m = bg.match(/rgba?\(([^)]+)\)/);
      if (!m) return false;
      var parts = m[1].split(',').map(function (v) { return parseFloat(v.trim()); });
      if (parts.length === 4 && parts[3] <= 0.08) return false;
      return true;
    } catch (e) {
      return false;
    }
  }

  function countStatLabelsInside(container) {
    var count = 0;
    var els = container.querySelectorAll('p, span, h4, div');
    for (var i = 0; i < els.length; i++) {
      var e = els[i];
      if (e.children.length > 0) continue;
      if (STAT_RE.test((e.textContent || '').trim())) {
        count++;
        if (count >= 2) return count;
      }
    }
    return count;
  }

  function tagServerConsoleCards() {
    if (!isServerPage()) return;
    var app = document.getElementById('app');
    if (!app) return;

    // 1. Kartu Grafik (CPU Load, Memory, Network) — berbasis <canvas> non-xterm
    app.querySelectorAll('canvas').forEach(function (cv) {
      if (cv.closest('.xterm') || cv.closest('[data-lg-chart-card="1"]')) return;
      var cur = cv.parentElement;
      for (var i = 0; i < 6 && cur && cur !== app; i++) {
        if (cur.querySelector('h3, h2')) {
          cur.setAttribute('data-lg-chart-card', '1');
          break;
        }
        cur = cur.parentElement;
      }
    });

    // 2. Kartu StatBlock (Address, Uptime, CPU Load, Memory, Disk, Network Inbound/Outbound)
    app.querySelectorAll('p, span, h4, div').forEach(function (el) {
      if (el.children.length > 0) return;
      if (el.closest('[data-lg-stat-card="1"], [data-lg-chart-card="1"], [class*="SubNavigation"], [data-lg-navbar="1"], nav, table, form, .xterm')) return;
      var txt = (el.textContent || '').trim();
      if (!STAT_RE.test(txt)) return;

      var cur = el.parentElement;
      var bgCandidate = null;
      for (var step = 0; step < 5 && cur && cur !== app; step++) {
        if (cur.getAttribute('data-lg-chart-card') === '1') break;
        var parent = cur.parentElement;
        if (!parent || parent === app) break;

        var isGridParent = false;
        try {
          isGridParent = getComputedStyle(parent).display === 'grid' || /\bgrid\b/.test(parent.className || '');
        } catch (e) {}

        if (isGridParent) {
          if (countStatLabelsInside(cur) <= 1) {
            cur.setAttribute('data-lg-stat-card', '1');
          } else if (bgCandidate) {
            bgCandidate.setAttribute('data-lg-stat-card', '1');
          }
          break;
        }

        if (hasNonTransparentBg(cur) && countStatLabelsInside(cur) <= 1) {
          bgCandidate = cur;
        }
        cur = parent;
      }

      if (!el.closest('[data-lg-stat-card="1"]') && bgCandidate) {
        bgCandidate.setAttribute('data-lg-stat-card', '1');
      }
    });

    // 3. Command Input bar di bawah terminal
    app.querySelectorAll('input[placeholder*="command" i], input[aria-label*="command" i]').forEach(function (inp) {
      inp.setAttribute('data-lg-cmd-input', '1');
      var wrap = inp.closest('form') || inp.parentElement;
      if (wrap && wrap !== app) wrap.setAttribute('data-lg-cmd-wrap', '1');
    });

    // 4. Frame luar terminal .xterm
    app.querySelectorAll('.xterm').forEach(function (xt) {
      var cur = xt.parentElement;
      for (var i = 0; i < 4 && cur && cur !== app; i++) {
        if (cur.querySelector('[data-lg-cmd-input="1"]')) break;
        if (hasNonTransparentBg(cur)) {
          cur.setAttribute('data-lg-term-wrap', '1');
          break;
        }
        cur = cur.parentElement;
      }
    });
  }

  // LG-FILE-ROWS-START
  function isFileListPage() {
    return /^\/server\/[^/]+\/files$/.test(normPath());
  }

  function tagFileRows() {
    if (!isFileListPage()) return;
    var app = document.getElementById('app');
    if (!app) return;

    var anchors = Array.from(app.querySelectorAll('[class*="FileObjectRow"]'));
    if (!anchors.length) {
      anchors = Array.from(app.querySelectorAll('svg[data-icon="folder"], svg[data-icon^="file"]'));
    }

    anchors.forEach(function (el) {
      if (el.closest('[data-lg-file-row="1"]')) return;
      var cur = el;
      var prev = el;
      for (var step = 0; step < 6 && cur && cur !== app; step++) {
        var cbs = cur.querySelectorAll('input[type="checkbox"]').length;
        var menus = cur.querySelectorAll('svg[data-icon*="ellipsis"]').length;
        if (cbs > 1 || menus > 1) {
          if (prev && prev !== el && prev !== app) {
            prev.setAttribute('data-lg-file-row', '1');
          }
          break;
        }
        if (cbs === 1 || menus === 1) {
          cur.setAttribute('data-lg-file-row', '1');
          break;
        }
        prev = cur;
        cur = cur.parentElement;
      }
    });
  }
// LG-FILE-ROWS-END

  // LG-HIDE-WM-START
  function hidePteroWatermark() {
    var app = document.getElementById('app');
    if (!app) return;
    var els = app.querySelectorAll('p, div, span, footer');
    for (var i = 0; i < els.length; i++) {
      var el = els[i];
      if (el.children.length > 2) continue;
      var txt = (el.textContent || '').trim();
      if (/^Pterodactyl[®\s]*©\s*20\d{2}/i.test(txt) && txt.length < 60) {
        el.style.setProperty('display', 'none', 'important');
        if (el.parentElement && el.parentElement !== app && (el.parentElement.textContent || '').trim() === txt) {
          el.parentElement.style.setProperty('display', 'none', 'important');
        }
      }
    }
  }
// LG-HIDE-WM-END

  function tagDomElements() {
    hidePteroWatermark();
    ensureSwitcher();
    tagNavbar();
    tagServerRows();
    tagServerConsoleCards();
    tagFileRows();
  }

  function scheduleTag() {
    var now = Date.now();
    if (now - lastTagRun >= 250) {
      lastTagRun = now;
      tagDomElements();
      return;
    }
    if (tagTimer) return;
    tagTimer = setTimeout(function () {
      tagTimer = null;
      lastTagRun = Date.now();
      tagDomElements();
    }, 250);
  }

  function levelClass(pct) {
    if (pct >= 85) return 'high';
    if (pct >= 65) return 'warn';
    return '';
  }

  // LG-TYPEWRITER-START
  var twTimer = null;
  var twPhase = 'type1';
  var twPos = 0;
  var twPairIdx = 0;

  function twPairs() {
    var list = [[
      String(cfg.zine_headline_1 || 'YOUR SERVER.').trim(),
      String(cfg.zine_headline_2 || 'YOUR CONTROL.').trim()
    ]];
    var extra = String(cfg.zine_extra_lines || '');
    extra.split(/\r?\n/).forEach(function (raw) {
      var line = raw.trim();
      if (!line) return;
      var parts = line.split('|');
      var a = (parts[0] || '').trim();
      var b = (parts[1] || '').trim();
      if (a || b) list.push([a, b]);
    });
    return list;
  }

  function twLines() {
    var pairs = twPairs();
    return pairs[twPairIdx % pairs.length] || ['YOUR SERVER.', 'YOUR CONTROL.'];
  }

  function buildHeroHtml() {
    var lines = twLines();
    var full = (lines[0] + ' ' + lines[1]).trim();
    return ''
      + '<div class="lg-vps-hero">'
      + '  <div class="lg-zh-top">'
      + '    <span class="lg-zh-pill">SERVER CONTROL</span>'
      + '    <span class="lg-zh-issue">\u7b2c1\u53f7 \u2022 ' + esc(cfg.zine_badge || 'VOL.01') + '</span>'
      + '  </div>'
      + '  <h2 class="lg-zh-headline" data-lg-split="1" aria-label="' + esc(full) + '">'
      + '    <span class="lg-tw-line"><span class="lg-zh-hl" data-lg-tw="1"></span><span class="lg-tw-cursor" data-lg-tw-cur="1" aria-hidden="true"></span></span><br>'
      + '    <span class="lg-tw-line"><span class="lg-zh-hl" data-lg-tw="2"></span><span class="lg-tw-cursor" data-lg-tw-cur="2" aria-hidden="true" style="display:none"></span></span>'
      + '  </h2>'
      + '  <p class="lg-zh-sub">' + esc(cfg.zine_sub || 'Pantau server, console, dan spesifikasi VPS secara real-time.') + '</p>'
      + '</div>';
  }

  function stopTypewriter() {
    if (twTimer) {
      clearTimeout(twTimer);
      twTimer = null;
    }
  }

  function twTick() {
    twTimer = null;
    if (!alive || !isHome() || getTheme() !== 'zine' || document.hidden) return;
    var el1 = document.querySelector('[data-lg-tw="1"]');
    var el2 = document.querySelector('[data-lg-tw="2"]');
    var c1 = document.querySelector('[data-lg-tw-cur="1"]');
    var c2 = document.querySelector('[data-lg-tw-cur="2"]');
    if (!el1 || !el2) return;

    var lines = twLines();
    var l1 = lines[0];
    var l2 = lines[1];
    var delay = 75;

    if (twPhase === 'type1') {
      if (c1) c1.style.display = 'inline-block';
      if (c2) c2.style.display = 'none';
      el1.textContent = l1.slice(0, twPos);
      el2.textContent = '';
      if (twPos >= l1.length) {
        twPhase = 'pause1';
        delay = 280;
      } else {
        twPos++;
        delay = 65 + Math.floor(Math.random() * 45);
      }
    } else if (twPhase === 'pause1') {
      if (c1) c1.style.display = 'none';
      if (c2) c2.style.display = 'inline-block';
      twPos = 0;
      twPhase = 'type2';
      delay = 140;
    } else if (twPhase === 'type2') {
      if (c1) c1.style.display = 'none';
      if (c2) c2.style.display = 'inline-block';
      el1.textContent = l1;
      el2.textContent = l2.slice(0, twPos);
      if (twPos >= l2.length) {
        twPhase = 'hold';
        delay = 2400;
      } else {
        twPos++;
        delay = 65 + Math.floor(Math.random() * 45);
      }
    } else if (twPhase === 'hold') {
      twPhase = 'del2';
      twPos = Math.max(0, l2.length - 1);
      delay = 60;
    } else if (twPhase === 'del2') {
      if (c1) c1.style.display = 'none';
      if (c2) c2.style.display = 'inline-block';
      el2.textContent = l2.slice(0, twPos);
      if (twPos <= 0) {
        twPhase = 'del1';
        twPos = Math.max(0, l1.length - 1);
        delay = 150;
      } else {
        twPos--;
        delay = 32;
      }
    } else if (twPhase === 'del1') {
      if (c1) c1.style.display = 'inline-block';
      if (c2) c2.style.display = 'none';
      el1.textContent = l1.slice(0, twPos);
      if (twPos <= 0) {
        twPhase = 'rest';
        delay = 420;
      } else {
        twPos--;
        delay = 32;
      }
    } else {
      twPairIdx = (twPairIdx + 1) % twPairs().length;
      twPairIdx = 0;
      twPhase = 'type1';
      twPos = 0;
      delay = 80;
    }

    twTimer = setTimeout(twTick, delay);
  }

  function startTypewriter(reset) {
    if (!alive || !isHome() || getTheme() !== 'zine' || document.hidden) return;
    if (reset) {
      stopTypewriter();
      twPhase = 'type1';
      twPos = 0;
    }
    if (twTimer) return;
    twTick();
  }
// LG-TYPEWRITER-END

  // LG-SPEC-TOGGLE-START
  var specsOpen = null;
  function getSpecsOpen() {
    if (specsOpen === null) {
      try {
        var saved = localStorage.getItem('lg_vps_specs_open');
        if (saved === '1') specsOpen = true;
        else if (saved === '0') specsOpen = false;
        else specsOpen = window.innerWidth >= 700;
      } catch (e) {
        specsOpen = window.innerWidth >= 700;
      }
    }
    return specsOpen;
  }

  document.addEventListener('click', function (e) {
    var btn = e.target && e.target.closest ? e.target.closest('[data-lg-spec-toggle="1"]') : null;
    if (!btn) return;
    specsOpen = !getSpecsOpen();
    try { localStorage.setItem('lg_vps_specs_open', specsOpen ? '1' : '0'); } catch (err) {}
    var body = document.getElementById('lg-vps-spec-collapse');
    if (body) body.classList.toggle('is-closed', !specsOpen);
    btn.setAttribute('aria-expanded', specsOpen ? 'true' : 'false');
    btn.textContent = specsOpen ? '\u25be TUTUP DETAIL SPEK' : '\u25b8 DETAIL SPEK';
  });
// LG-SPEC-TOGGLE-END

  function renderVpsHtml(d) {
    var mem = d.memory || {};
    var disk = d.disk || {};
    var cpu = d.cpu || {};
    var sw = d.software || {};
    var panel = d.panel || {};
    var up = d.uptime || {};

    var tags = [];
    if (sw.panel) tags.push('PANEL ' + sw.panel);
    if (sw.php) tags.push('PHP ' + sw.php);
    if (sw.web) tags.push(String(sw.web).split(' ')[0].toUpperCase());
    if (sw.docker) tags.push('DOCKER ' + sw.docker);
    if (sw.go) tags.push('GO ' + sw.go);
    if (sw.node) tags.push('NODE ' + sw.node);

    var footerLine = cfg.footer_text
      ? esc(cfg.footer_text)
      : (esc(cfg.brand_name || 'Pterodactyl') + ' \u00a9 ' + new Date().getFullYear() + ' \u2022 Powered by Pterodactyl');

    var heroHtml = ''
      + '<div class="lg-vps-hero">'
      + '  <div class="lg-zh-top">'
      + '    <span class="lg-zh-pill">SERVER CONTROL</span>'
      + '    <span class="lg-zh-issue">\u7b2c1\u53f7 \u2022 ' + esc(cfg.zine_badge || 'VOL.01') + '</span>'
      + '  </div>'
      + '  <h2 class="lg-zh-headline">'
      + '    <span class="lg-zh-hl">' + esc(cfg.zine_headline_1 || 'YOUR SERVER.') + '</span><br>'
      + '    <span class="lg-zh-hl">' + esc(cfg.zine_headline_2 || 'YOUR CONTROL.') + '</span>'
      + '  </h2>'
      + '  <p class="lg-zh-sub">' + esc(cfg.zine_sub || 'Pantau server, console, dan spesifikasi VPS secara real-time.') + '</p>'
      + '</div>';

    var countDisplay = (panel.servers != null) ? panel.servers : (cpu.cores || 1);
    var countLabel = (panel.servers != null) ? 'HOSTED SERVERS' : 'LOGICAL CORES';

    return '<div class="lg-vps-outer">'
      + '  <div class="lg-vps-inner">'
      + '    <div class="lg-vps-head">'
      + '      <span class="lg-vps-eyebrow">\u53ce\u9332\u6570 \u2022 VPS SPEC INDEX</span>'
      + '      <span class="lg-vps-live"><span class="lg-vps-dot"></span> LIVE ' + esc(d.updated_at || '') + '</span>'
      + '    </div>'
      + '    <div class="lg-vps-hero-stat">'
      + '      <div>'
      + '        <div class="lg-vps-big">' + esc(countDisplay) + '</div>'
      + '        <div class="lg-vps-big-sub">' + esc(countLabel) + ' \u2022 ' + esc(d.provider || 'Cloud VPS') + '</div>'
      + '      </div>'
      + '      <div class="lg-vps-badges-top">'
      + '        <span class="lg-vps-tag">' + esc(cpu.cores || 1) + ' vCPU</span>'
      + '        <span class="lg-vps-tag">' + esc(mem.total || '-') + ' RAM</span>'
      + '        <span class="lg-vps-tag">' + esc(disk.total || '-') + ' SSD</span>'
      + '      </div>'
      + '    </div>'
      + '    <div class="lg-vps-meters">'
      + '      <div class="lg-vps-meter-card">'
      + '        <div class="lg-vps-m-top"><span class="lg-vps-m-label">CPU USAGE</span><strong class="lg-vps-m-val">' + esc(cpu.percent != null ? cpu.percent : 0) + '%</strong></div>'
      + '        <div class="lg-vps-bar"><div class="lg-vps-fill ' + levelClass(cpu.percent || 0) + '" style="width:' + Math.min(100, cpu.percent || 0) + '%"></div></div>'
      + '        <div class="lg-vps-m-sub">Load: ' + esc(cpu.load || '-') + '</div>'
      + '      </div>'
      + '      <div class="lg-vps-meter-card">'
      + '        <div class="lg-vps-m-top"><span class="lg-vps-m-label">MEMORY (RAM)</span><strong class="lg-vps-m-val">' + esc(mem.percent != null ? mem.percent : 0) + '%</strong></div>'
      + '        <div class="lg-vps-bar"><div class="lg-vps-fill ' + levelClass(mem.percent || 0) + '" style="width:' + Math.min(100, mem.percent || 0) + '%"></div></div>'
      + '        <div class="lg-vps-m-sub">' + esc(mem.used || '-') + ' / ' + esc(mem.total || '-') + '</div>'
      + '      </div>'
      + '      <div class="lg-vps-meter-card">'
      + '        <div class="lg-vps-m-top"><span class="lg-vps-m-label">STORAGE (DISK)</span><strong class="lg-vps-m-val">' + esc(disk.percent != null ? disk.percent : 0) + '%</strong></div>'
      + '        <div class="lg-vps-bar"><div class="lg-vps-fill ' + levelClass(disk.percent || 0) + '" style="width:' + Math.min(100, disk.percent || 0) + '%"></div></div>'
      + '        <div class="lg-vps-m-sub">' + esc(disk.used || '-') + ' / ' + esc(disk.total || '-') + '</div>'
      + '      </div>'
      + '    </div>'
      + '    <button type="button" class="lg-vps-sec-toggle" data-lg-spec-toggle="1" aria-expanded="' + (getSpecsOpen() ? 'true' : 'false') + '">' + (getSpecsOpen() ? '\u25be TUTUP DETAIL SPEK' : '\u25b8 DETAIL SPEK') + '</button>'
      + '    <div id="lg-vps-spec-collapse" class="lg-vps-spec-collapse' + (getSpecsOpen() ? '' : ' is-closed') + '">'
      + '    <div class="lg-vps-table">'
      + '      <div class="lg-vps-row"><span class="lg-vps-k">PROVIDER</span><span class="lg-vps-v">' + esc(d.provider || 'Cloud VPS') + '</span></div>'
      + '      <div class="lg-vps-row"><span class="lg-vps-k">CPU MODEL</span><span class="lg-vps-v">' + esc(cpu.model || 'vCPU') + '</span></div>'
      + '      <div class="lg-vps-row"><span class="lg-vps-k">CORES / ARCH</span><span class="lg-vps-v">' + esc(cpu.cores || 1) + ' Core \u2022 ' + esc(cpu.arch || '-') + '</span></div>'
      + '      <div class="lg-vps-row"><span class="lg-vps-k">RAM TERSEDIA</span><span class="lg-vps-v">' + esc(mem.avail || '-') + ' / ' + esc(mem.total || '-') + '</span></div>'
      + '      <div class="lg-vps-row"><span class="lg-vps-k">SWAP MEMORY</span><span class="lg-vps-v">' + esc(mem.swap_used || '0 B') + ' / ' + esc(mem.swap_total || '0 B') + ' (' + esc(mem.swap_percent || 0) + '%)</span></div>'
      + '      <div class="lg-vps-row"><span class="lg-vps-k">DISK FREE</span><span class="lg-vps-v">' + esc(disk.free || '-') + ' / ' + esc(disk.total || '-') + '</span></div>'
      + '      <div class="lg-vps-row"><span class="lg-vps-k">OS</span><span class="lg-vps-v">' + esc(d.os || 'Linux') + '</span></div>'
      + '      <div class="lg-vps-row"><span class="lg-vps-k">KERNEL</span><span class="lg-vps-v">' + esc(d.kernel || '-') + '</span></div>'
      + '      <div class="lg-vps-row"><span class="lg-vps-k">UPTIME HOST</span><span class="lg-vps-v">' + esc(up.human || '-') + '</span></div>'
      + '      <div class="lg-vps-row"><span class="lg-vps-k">NETWORK</span><span class="lg-vps-v">' + esc(d.network || '-') + '</span></div>'
      + ((panel.nodes != null) ? '<div class="lg-vps-row"><span class="lg-vps-k">NODES / USERS</span><span class="lg-vps-v">' + esc(panel.nodes) + ' Node \u2022 ' + esc(panel.users) + ' User</span></div>' : '')
      + '    </div>'
      + (tags.length ? '<div class="lg-vps-tags">' + tags.map(function (t) { return '<span class="lg-vps-tag">' + esc(t) + '</span>'; }).join('') + '</div>' : '')
      + '    </div>'
      + (d.note ? '<div class="lg-vps-note">' + esc(d.note) + '</div>' : '')
      + '    <div class="lg-vps-foot">'
      + '      <span>AUTO-REFRESH 5S \u2022 ' + esc(d.updated_date || '') + '</span>'
      + '      <span>\u30ea\u30a2\u30eb\u30bf\u30a4\u30e0\u76e3\u8996</span>'
      + '    </div>'
      + '  </div>'
      + '</div>'
      + '<div class="lg-vps-home-footer">' + footerLine + '</div>';
  }

  function removeHost() {
    stopTypewriter();
    document.body.classList.remove('lg-is-home');
    var host = document.getElementById(HOST_ID);
    if (host && host.parentNode) host.parentNode.removeChild(host);
  }

  function ensureHost() {
    if (!isHome() || cfg.show_vps_info === false) {
      removeHost();
      return null;
    }
    document.body.classList.add('lg-is-home');
    var host = document.getElementById(HOST_ID);
    if (!host) {
      host = document.createElement('section');
      host.id = HOST_ID;
      var app = document.getElementById('app');
      if (app && app.parentNode) {
        app.parentNode.insertBefore(host, app.nextSibling);
      } else {
        document.body.appendChild(host);
      }
    }
    if (!host.querySelector('#lg-vps-hero-slot')) {
      var hs = document.createElement('div');
      hs.id = 'lg-vps-hero-slot';
      hs.innerHTML = buildHeroHtml();
      host.insertBefore(hs, host.firstChild);
    }
    startTypewriter();
    return host;
  }

  function fetchAndRender() {
    if (!alive || !isHome() || cfg.show_vps_info === false) {
      removeHost();
      return;
    }
    if (document.hidden) return;

    fetch('/liquid-api/vps-info', { credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
      .then(function (r) {
        if (r.status === 401 || r.status === 403 || !r.ok) return null;
        return r.json();
      })
      .then(function (d) {
        if (!isHome() || !d || d.enabled === false) {
          removeHost();
          return;
        }
        var host = ensureHost();
        if (!host) return;
        var bodySlot = host.querySelector('#lg-vps-body-slot');
        if (!bodySlot) {
          bodySlot = document.createElement('div');
          bodySlot.id = 'lg-vps-body-slot';
          host.appendChild(bodySlot);
        }
        bodySlot.innerHTML = renderVpsHtml(d);
        startTypewriter();
      })
      .catch(function () {});
  }

  function syncRoute() {
    if (isHome() && cfg.show_vps_info !== false) {
      ensureHost();
      if (!pollTimer) {
        fetchAndRender();
        pollTimer = setInterval(fetchAndRender, 5000);
      }
    } else {
      removeHost();
      if (pollTimer) {
        clearInterval(pollTimer);
        pollTimer = null;
      }
    }
    tagDomElements();
  }

  function onRouteChange() {
    lastPath = window.location.pathname || '/';
    syncRoute();
    setTimeout(tagDomElements, 120);
    setTimeout(tagDomElements, 450);
  }

  // Hook React Router pushState / replaceState
  ['pushState', 'replaceState'].forEach(function (fn) {
    var orig = history[fn];
    if (typeof orig !== 'function' || orig.__lgWrapped) return;
    var wrapped = function () {
      var res = orig.apply(this, arguments);
      setTimeout(onRouteChange, 0);
      return res;
    };
    wrapped.__lgWrapped = true;
    history[fn] = wrapped;
  });

  function boot() {
    syncRoute();
    new MutationObserver(function () {
      if ((window.location.pathname || '/') !== lastPath) {
        onRouteChange();
        return;
      }
      scheduleTag();
    }).observe(document.body, { childList: true, subtree: true });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
  window.addEventListener('popstate', onRouteChange);
  window.addEventListener('hashchange', onRouteChange);
  document.addEventListener('visibilitychange', function () {
    if (document.hidden) {
      stopTypewriter();
    } else if (isHome()) {
      fetchAndRender();
      startTypewriter();
    }
  });
})();
