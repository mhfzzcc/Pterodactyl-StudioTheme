(function () {
  if (window.__LGV2_V3_INIT__) return;
  window.__LGV2_V3_INIT__ = true;

  var DEFAULTS = {
    login_tw_enabled: true,
    login_tw_log_enabled: true,
    login_tw_badge: "SYSTEM READY • 24/7",
    login_tw_lines: "DEPLOY FASTER. | CONTROL EVERYTHING.\nZERO FRICTION. | PURE UPTIME.\nBUILD. LAUNCH. | SCALE INSTANTLY.",
    login_tw_sub: "Masuk untuk mengelola container, console realtime, dan file server.",
    admin_custom_enabled: true,
    admin_badge_text: "ADMIN STUDIO",
    admin_accent_color: "#ffd000",
    admin_bg_color: "#faf6e8",
    admin_card_radius: 0,
    admin_border_width: 2,
    admin_footer_text: "© 2026 HFZZ.SITE • Built to run 24/7"
  };

  var CFG = Object.assign({}, DEFAULTS, (window.__LG_EXT__ && typeof window.__LG_EXT__ === "object") ? window.__LG_EXT__ : {});

  /* HANYA 2 TEMA: ZINE & LIQUID (mode V2 gelap dihapus permanen) */
  var THEMES = [
    { id: "zine", label: "ZINE" },
    { id: "liquid", label: "LIQUID" }
  ];

  var STAT_MAP = {
    "address": "address",
    "uptime": "uptime",
    "cpu load": "cpu",
    "memory": "memory",
    "disk": "disk",
    "network (inbound)": "net-in",
    "network (outbound)": "net-out"
  };

  var ICONS = {
    home: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>',
    console: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="4 17 10 11 4 5"/><line x1="12" y1="19" x2="20" y2="19"/></svg>',
    files: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>',
    databases: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg>',
    schedules: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
    users: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
    backups: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>',
    network: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="5" r="3"/><circle cx="5" cy="19" r="3"/><circle cx="19" cy="19" r="3"/><line x1="12" y1="8" x2="5" y2="16"/><line x1="12" y1="8" x2="19" y2="16"/></svg>',
    startup: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
    settings: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>',
    activity: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>',
    account: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
    key: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/></svg>',
    admin: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
    logout: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>',
    search: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>',
    menu: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>'
  };

  function norm(s) { return String(s || "").replace(/\s+/g, " ").trim().toLowerCase(); }
  function addCls(el, cls) { if (el && el.classList && !el.classList.contains(cls)) el.classList.add(cls); }
  function esc(s) {
    return String(s || "").replace(/[&<>"']/g, function (c) {
      return ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" })[c];
    });
  }
  function isAdmin() { return location.pathname.indexOf("/admin") === 0; }
  function isAuth() { return location.pathname.indexOf("/auth") === 0; }
  function getServerId() {
    var m = location.pathname.match(/^\/server\/([^\/]+)/);
    return m ? m[1] : null;
  }
  function isFilesPage() { return /^\/server\/[^\/]+\/files(?:\/|$)/.test(location.pathname || ""); }
  function isConsolePage() {
    var p = location.pathname || "";
    return /^\/server\/[^\/]+\/?$/.test(p) || /^\/server\/[^\/]+\/console\/?$/.test(p);
  }

  function purgeThirdTheme() {
    try { localStorage.removeItem("lgv2_override"); } catch (e) {}
    var cur = document.documentElement.getAttribute("data-lg-theme");
    if (!cur || cur === "v2") {
      var saved = null;
      try { saved = localStorage.getItem("lg_theme") || localStorage.getItem("lg-theme"); } catch (e) {}
      document.documentElement.setAttribute("data-lg-theme", saved === "liquid" ? "liquid" : "zine");
    }
    var oldHero = document.getElementById("lgv2-auth-hero");
    if (oldHero && oldHero.parentNode) oldHero.parentNode.removeChild(oldHero);
  }

  function getTheme() {
    var t = document.documentElement.getAttribute("data-lg-theme");
    return t === "liquid" ? "liquid" : "zine";
  }

  function setTheme(id) {
    var next = id === "liquid" ? "liquid" : "zine";
    try {
      localStorage.removeItem("lgv2_override");
      localStorage.setItem("lg_theme", next);
      localStorage.setItem("lg-theme", next);
    } catch (e) {}
    document.documentElement.setAttribute("data-lg-theme", next);
    syncThemeChips();
  }

  function syncThemeChips() {
    var cur = getTheme();
    document.querySelectorAll("[data-lgv2-theme]").forEach(function (btn) {
      btn.classList.toggle("is-active", btn.getAttribute("data-lgv2-theme") === cur);
    });
  }

  function renderThemeChips() {
    return '<div class="lgv2-theme-pills" role="group" aria-label="Theme">' +
      THEMES.map(function (t) {
        return '<button type="button" class="lgv2-theme-chip" data-lgv2-theme="' + t.id + '">' + t.label + '</button>';
      }).join("") +
      '</div>';
  }

  function bindThemeChips(root) {
    root.querySelectorAll("[data-lgv2-theme]").forEach(function (btn) {
      btn.addEventListener("click", function () {
        setTheme(btn.getAttribute("data-lgv2-theme"));
      });
    });
    syncThemeChips();
  }

  function getBrandName() {
    var navLogo = document.querySelector('#app #logo a, #app .lgv2-old-navbar a[href="/"]');
    if (navLogo) {
      var t = String(navLogo.textContent || "").replace(/^記\s*/, "").trim();
      if (t && t.length <= 28 && !/^servers$/i.test(t)) return t;
    }
    var title = String(document.title || "").split(" - ")[0].split("|")[0].trim();
    if (title && !/^(login|dashboard|servers|console|files|account)$/i.test(title)) {
      return title.slice(0, 26);
    }
    return (location.hostname || "PANEL").split(".")[0].toUpperCase() + ".PANEL";
  }

  function getIconForPath(href, label) {
    var l = norm(label);
    if (/\/files/.test(href) || l === "files") return ICONS.files;
    if (/\/databases/.test(href) || l === "databases") return ICONS.databases;
    if (/\/schedules/.test(href) || l === "schedules") return ICONS.schedules;
    if (/\/users/.test(href) || l === "users") return ICONS.users;
    if (/\/backups/.test(href) || l === "backups") return ICONS.backups;
    if (/\/network/.test(href) || l === "network") return ICONS.network;
    if (/\/startup/.test(href) || l === "startup") return ICONS.startup;
    if (/\/settings/.test(href) || l === "settings") return ICONS.settings;
    if (/\/activity/.test(href) || l === "activity") return ICONS.activity;
    return ICONS.console;
  }

  /* =====================================================
     LOGIN TYPEWRITER DI DALAM KARTU LOGIN (PREFIX UNIK .lgx-*)
     ===================================================== */
  function getPhrases() {
    var raw = String(CFG.login_tw_lines || "").split(/\r?\n/).map(function (l) {
      return l.trim();
    }).filter(Boolean);
    var out = raw.map(function (line) {
      var parts = line.split("|");
      return [
        (parts[0] || "").trim(),
        (parts.slice(1).join("|") || "").trim()
      ];
    }).filter(function (pair) { return pair[0] || pair[1]; });
    return out.length ? out : [["DEPLOY FASTER.", "CONTROL EVERYTHING."]];
  }

  var twTimers = [];
  var twAlive = false;

  function stopLoginTW() {
    twAlive = false;
    while (twTimers.length) clearTimeout(twTimers.pop());
  }

  function later(fn, ms) {
    if (!twAlive) return;
    twTimers.push(setTimeout(fn, ms));
  }

  function startLoginTW(box) {
    stopLoginTW();
    twAlive = true;
    var phrases = getPhrases();
    var l1 = box.querySelector(".lgx-tw-l1");
    var l2 = box.querySelector(".lgx-tw-l2");
    var c1 = box.querySelector(".lgx-tw-c1");
    var c2 = box.querySelector(".lgx-tw-c2");
    if (!l1 || !l2 || !c1 || !c2) return;
    var idx = 0;

    function setCaret(which) {
      c1.classList.toggle("is-on", which === 1);
      c2.classList.toggle("is-on", which === 2);
    }

    function cycle() {
      if (!twAlive) return;
      var pair = phrases[idx % phrases.length];
      var s1 = pair[0], s2 = pair[1];
      var i1 = 0, i2 = 0;
      l1.textContent = "";
      l2.textContent = "";
      setCaret(1);

      function t1() {
        if (!twAlive) return;
        if (i1 <= s1.length) {
          l1.textContent = s1.slice(0, i1++);
          later(t1, 44 + Math.floor(Math.random() * 24));
        } else if (s2) {
          setCaret(2);
          later(t2, 160);
        } else {
          later(e1, 2200);
        }
      }
      function t2() {
        if (!twAlive) return;
        if (i2 <= s2.length) {
          l2.textContent = s2.slice(0, i2++);
          later(t2, 42 + Math.floor(Math.random() * 24));
        } else {
          later(e2, 2300);
        }
      }
      function e2() {
        if (!twAlive) return;
        if (i2 > 0) {
          l2.textContent = s2.slice(0, --i2);
          later(e2, 24);
        } else {
          setCaret(1);
          e1();
        }
      }
      function e1() {
        if (!twAlive) return;
        if (i1 > 0) {
          l1.textContent = s1.slice(0, --i1);
          later(e1, 22);
        } else {
          idx++;
          later(cycle, 260);
        }
      }
      t1();
    }
    cycle();
  }

  function findLoginCard(form) {
    var submit = form.querySelector('button[type="submit"]');
    var node = submit ? submit.parentElement : null;
    var best = null;
    while (node && node !== form) {
      var cls = String(node.className || "");
      if (node.querySelector("input") && /bg-white|rounded|shadow/.test(cls)) {
        best = node;
      }
      node = node.parentElement;
    }
    return best || form.querySelector("div.bg-white") || form.querySelector("div.rounded-lg") || form;
  }

  function mountLoginInsideCard() {
    var form = document.querySelector("#app form");
    if (!form) return;
    addCls(form, "lgx-auth-form");
    var card = findLoginCard(form);
    if (!card) return;
    addCls(card, "lgx-auth-card");

    /* Bersihkan class lama agar tidak bentrok */
    card.classList.remove("lgx-auth-wrap", "lgx-auth-outer", "lgx-auth-extra");
    form.classList.remove("lgx-auth-wrap", "lgx-auth-outer");
    card.querySelectorAll(".lgx-auth-wrap, .lgx-auth-outer").forEach(function (el) {
      el.classList.remove("lgx-auth-wrap", "lgx-auth-outer");
    });

    /* Lepas batas lebar HANYA pada pembungkus di atas form/card */
    var anc = form.parentElement;
    var guard = 0;
    while (anc && anc.id !== "app" && anc.tagName !== "BODY" && guard < 10) {
      if (anc !== card && anc !== form) addCls(anc, "lgx-auth-outer");
      anc = anc.parentElement;
      guard++;
    }
    var mid = card.parentElement;
    guard = 0;
    while (mid && mid !== form && mid.id !== "app" && mid.tagName !== "BODY" && guard < 8) {
      if (mid !== card && mid !== form) addCls(mid, "lgx-auth-outer");
      mid = mid.parentElement;
      guard++;
    }

    var h = document.querySelector("#app h1, #app h2");
    if (h) addCls(h, "lgx-auth-heading");

    /* Sembunyikan pembungkus gambar dino Pterodactyl tanpa menyentuh input/link */
    Array.prototype.slice.call(card.querySelectorAll("img")).forEach(function (img) {
      var src = img.getAttribute("src") || "";
      if (/pterodactyl/i.test(src) || img.naturalWidth > 90 || img.clientWidth > 80) {
        addCls(img, "lgx-auth-legacy-img");
        var wrap = img.parentElement;
        var candidate = null;
        while (wrap && wrap !== card && !wrap.querySelector("input, button, label, a")) {
          candidate = wrap;
          wrap = wrap.parentElement;
        }
        if (candidate) addCls(candidate, "lgx-auth-legacy-wrap");
      }
    });

    /* Tag panel field form di dalam card */
    var directFields = Array.prototype.slice.call(card.children).find(function (ch) {
      return ch.tagName === "DIV" &&
        !ch.classList.contains("lgx-login-tw") &&
        !ch.classList.contains("lgx-auth-legacy-wrap") &&
        (ch.querySelector('input:not([type="hidden"])') || ch.querySelector('button[type="submit"]'));
    });
    if (directFields) {
      directFields.classList.remove("lgx-auth-extra");
      addCls(directFields, "lgx-auth-fields");
      var fieldRoot = directFields;
      var innerSub = Array.prototype.slice.call(directFields.children).find(function (k) {
        return k.tagName === "DIV" &&
          k.querySelector('input:not([type="hidden"])') &&
          k.querySelector('button[type="submit"]');
      });
      if (innerSub) fieldRoot = innerSub;
      addCls(fieldRoot, "lgx-field-root");
      Array.prototype.slice.call(fieldRoot.children).forEach(function (row) {
        if (row.tagName === "DIV" && !row.classList.contains("lgx-auth-legacy-wrap")) {
          addCls(row, "lgx-field-row");
          if (row.querySelector('a[href*="/auth/password"]') || /forgot password/i.test(row.textContent || "")) {
            addCls(row, "lgx-row-forgot");
          }
        }
      });
    }

    var submitBtn = form.querySelector('button[type="submit"]');
    if (submitBtn) addCls(submitBtn, "lgx-auth-submit");

    Array.prototype.slice.call(document.querySelectorAll("#app p")).forEach(function (p) {
      if (/pterodactyl software/i.test(p.textContent || "") && (p.textContent || "").length < 140) {
        addCls(p, "lgx-auth-copyright");
      }
    });

    card.querySelectorAll(".lg-login-tw").forEach(function (old) {
      if (old.parentNode) old.parentNode.removeChild(old);
    });

    var existing = card.querySelector(".lgx-login-tw");
    if (!CFG.login_tw_enabled) {
      stopLoginTW();
      card.classList.remove("lgx-has-tw");
      form.classList.remove("lgx-form-split");
      if (existing && existing.parentNode) existing.parentNode.removeChild(existing);
      return;
    }

    card.classList.add("lgx-has-tw");
    form.classList.add("lgx-form-split");

    var box = existing;
    if (!box) {
      box = document.createElement("div");
      box.className = "lgx-login-tw";

      var topRow = document.createElement("div");
      topRow.className = "lgx-tw-top";

      var badge = String(CFG.login_tw_badge || "").trim();
      if (badge) {
        var pill = document.createElement("div");
        pill.className = "lgx-tw-pill";
        pill.innerHTML = '<span class="lgx-tw-dot"></span>';
        var bTxt = document.createElement("span");
        bTxt.textContent = badge;
        pill.appendChild(bTxt);
        topRow.appendChild(pill);
      }
      box.appendChild(topRow);

      var headline = document.createElement("div");
      headline.className = "lgx-tw-headline";
      headline.innerHTML =
        '<div class="lgx-tw-row"><span class="lgx-tw-l1"></span><span class="lgx-tw-caret lgx-tw-c1 is-on" aria-hidden="true"></span></div>' +
        '<div class="lgx-tw-row"><span class="lgx-tw-l2"></span><span class="lgx-tw-caret lgx-tw-c2" aria-hidden="true"></span></div>';
      box.appendChild(headline);

      var subTxt = String(CFG.login_tw_sub || "").trim();
      if (subTxt) {
        var sub = document.createElement("p");
        sub.className = "lgx-tw-sub";
        sub.textContent = subTxt;
        box.appendChild(sub);
      }

      if (CFG.login_tw_log_enabled) {
        var log = document.createElement("div");
        log.className = "lgx-tw-log";
        log.innerHTML = '<span class="lgx-tw-ok">[OK]</span> auth.gateway ready &bull; tls active';
        box.appendChild(log);
      }

      card.insertBefore(box, card.firstChild);
      startLoginTW(box);
    }

    Array.prototype.slice.call(card.children).forEach(function (ch) {
      if (ch === box || ch === directFields || ch.classList.contains("lgx-auth-fields") || ch.classList.contains("lgx-auth-legacy-wrap")) return;
      if (/^(SCRIPT|STYLE|INPUT)$/i.test(ch.tagName)) return;
      addCls(ch, "lgx-auth-extra");
    });
  }

  /* =====================================================
     SAFE NAV DETECTION (ANTI-HILANG DASHBOARD / VPS / ALL SERVERS)
     ===================================================== */
  var navCache = { serverLinks: [], adminLink: null, accountLink: null, logoutBtn: null, searchBtn: null };

  function isSafeNav(el) {
    if (!el || el.id === "app" || el.tagName === "BODY" || el.tagName === "HTML" || el.tagName === "MAIN") return false;
    if (el.querySelector("h1, h2, main, section, article, table, canvas, .xterm, form, input, textarea, select")) return false;
    if (el.querySelector('[id*="vps" i], [class*="vps" i], [class*="ServerRow"], [class*="FileObjectRow"], [class*="GreyRowBox"], [class*="stat_block"], [class*="lg-hero"], .lg-hero, .lg-vps-card')) return false;
    if (el.querySelectorAll("div").length > 26) return false;
    var t = norm(el.textContent);
    if (t.length > 90) return false;
    if (/showing\s+(your|all|others)|no\s+servers|cpu\s+load|ram\s+usage|uptime|detail\s+spek/i.test(t)) return false;
    if (/ContentContainer|DashboardContainer/i.test(String(el.className || ""))) return false;
    return true;
  }

  function isSafeSubnav(el) {
    if (!el || el.id === "app" || el.tagName === "BODY" || el.tagName === "HTML" || el.tagName === "MAIN") return false;
    if (el.querySelector("h1, h2, main, section, table, canvas, .xterm, form, input, textarea, select, button")) return false;
    if (el.querySelector('[id*="vps" i], [class*="vps" i], [class*="ServerRow"], [class*="FileObjectRow"], [class*="stat_block"]')) return false;
    if (el.querySelectorAll("div").length > 12) return false;
    var t = norm(el.textContent);
    if (t.length > 180) return false;
    return true;
  }

  function detectOriginalNav() {
    var app = document.getElementById("app");
    if (!app) return;

    /* Audit ulang elemen yang sudah pernah ditandai: jika tidak aman, langsung buka lagi! */
    app.querySelectorAll(".lgv2-old-navbar").forEach(function (el) {
      if (!isSafeNav(el)) el.classList.remove("lgv2-old-navbar");
    });
    app.querySelectorAll(".lgv2-old-subnav").forEach(function (el) {
      if (!isSafeSubnav(el)) el.classList.remove("lgv2-old-subnav");
    });

    /* 1. Cari top navbar Pterodactyl 1.x secara surgical */
    var acc = app.querySelector('a[href="/account"]');
    var logoRoot = app.querySelector('#logo a[href="/"]') || app.querySelector('a[href="/"]');
    if (acc && logoRoot) {
      var cur = acc.parentElement;
      var steps = 0;
      while (cur && cur !== app && steps < 6) {
        if (cur.contains(logoRoot)) {
          if (isSafeNav(cur)) {
            /* Naik jika parent hanya membungkus navbar ini saja (single child) */
            while (cur.parentElement && cur.parentElement !== app && cur.parentElement.children.length === 1 && isSafeNav(cur.parentElement)) {
              cur = cur.parentElement;
            }
            var rect = cur.getBoundingClientRect();
            var alreadyHidden = cur.classList.contains("lgv2-old-navbar");
            var hasSibling = !!(cur.nextElementSibling || cur.previousElementSibling);
            if (hasSibling && (alreadyHidden || (rect.height >= 32 && rect.height <= 96))) {
              addCls(cur, "lgv2-old-navbar");
              navCache.adminLink = cur.querySelector('a[href="/admin"]');
              navCache.accountLink = acc;
              var btns = Array.prototype.slice.call(cur.querySelectorAll("button"));
              if (btns.length >= 1) navCache.logoutBtn = btns[btns.length - 1];
              if (btns.length >= 2) navCache.searchBtn = btns[0];
            }
          }
          break;
        }
        cur = cur.parentElement;
        steps++;
      }
    }

    /* 2. Cari horizontal sub-nav di /server/:id */
    navCache.serverLinks = [];
    var sid = getServerId();
    if (!sid) return;

    var links = Array.prototype.slice.call(app.querySelectorAll('a[href^="/server/' + sid + '"]')).filter(function (a) {
      if (a.closest("#lgv2-sidebar")) return false;
      var p = "";
      try { p = new URL(a.href, location.origin).pathname; } catch (e) { return false; }
      return /^\/server\/[^\/]+(?:\/(?:console|files|databases|schedules|users|backups|network|startup|settings|activity))?\/?$/.test(p);
    });

    if (links.length >= 2) {
      var uniq = [];
      var seen = {};
      links.forEach(function (a) {
        var p = new URL(a.href, location.origin).pathname.replace(/\/$/, "") || "/";
        if (!seen[p]) {
          seen[p] = true;
          uniq.push({ el: a, href: p, label: String(a.textContent || "").trim() });
        }
      });
      navCache.serverLinks = uniq;

      var wrap = links[0].parentElement;
      var d = 0;
      while (wrap && wrap !== app && d < 4) {
        if (links.every(function (l) { return wrap.contains(l); })) {
          if (isSafeSubnav(wrap)) {
            var r = wrap.getBoundingClientRect();
            var hid = wrap.classList.contains("lgv2-old-subnav");
            var hasSib = !!(wrap.nextElementSibling || wrap.previousElementSibling);
            if (hasSib && (hid || (r.height >= 28 && r.height <= 90))) {
              addCls(wrap, "lgv2-old-subnav");
            }
          }
          break;
        }
        wrap = wrap.parentElement;
        d++;
      }
    }
  }

  function isActivePath(href) {
    var cur = location.pathname.replace(/\/$/, "") || "/";
    var tgt = href.replace(/\/$/, "") || "/";
    var sid = getServerId();
    if (sid && tgt === "/server/" + sid) return cur === tgt || cur === tgt + "/console";
    if (tgt === "/") return cur === "/";
    return cur === tgt || cur.indexOf(tgt + "/") === 0;
  }

  function navigateTo(href, origEl) {
    closeDrawer();
    closeCmdK();
    if (origEl && document.body.contains(origEl)) { origEl.click(); return; }
    var match = document.querySelector('#app a[href="' + href + '"]');
    if (match) { match.click(); return; }
    window.location.href = href;
  }

  function getBreadcrumb() {
    var sid = getServerId();
    var brand = getBrandName();
    var cur = location.pathname.replace(/\/$/, "") || "/";
    if (!sid) {
      if (cur === "/") return [brand, "Servers"];
      if (cur.indexOf("/account/api") === 0) return [brand, "Account", "API Keys"];
      if (cur.indexOf("/account/ssh") === 0) return [brand, "Account", "SSH Keys"];
      if (cur.indexOf("/account/activity") === 0) return [brand, "Account", "Activity"];
      if (cur.indexOf("/account") === 0) return [brand, "Account"];
      return [brand, "Workspace"];
    }
    var h1 = document.querySelector("#app h1");
    var srvName = h1 ? String(h1.textContent || "").trim().slice(0, 24) : sid.slice(0, 8);
    var seg = cur.split("/")[3] || "console";
    return ["Servers", srvName || sid.slice(0, 8), seg.charAt(0).toUpperCase() + seg.slice(1)];
  }

  function ensureShellMounted() {
    if (!document.getElementById("lgv2-backdrop")) {
      var bd = document.createElement("div");
      bd.id = "lgv2-backdrop";
      bd.addEventListener("click", closeDrawer);
      document.body.appendChild(bd);
    }
    if (!document.getElementById("lgv2-sidebar")) {
      var sb = document.createElement("aside");
      sb.id = "lgv2-sidebar";
      document.body.appendChild(sb);
    }
    if (!document.getElementById("lgv2-topbar")) {
      var tb = document.createElement("header");
      tb.id = "lgv2-topbar";
      document.body.appendChild(tb);
    }
  }

  function unmountShell() {
    ["lgv2-backdrop", "lgv2-sidebar", "lgv2-topbar", "lgv2-cmdk"].forEach(function (id) {
      var el = document.getElementById(id);
      if (el && el.parentNode) el.parentNode.removeChild(el);
    });
    document.documentElement.classList.remove("lgv2-drawer-open");
  }

  function openDrawer() { document.documentElement.classList.add("lgv2-drawer-open"); }
  function closeDrawer() { document.documentElement.classList.remove("lgv2-drawer-open"); }

  var lastSideSig = "";
  function renderShell() {
    ensureShellMounted();
    detectOriginalNav();

    var sidebar = document.getElementById("lgv2-sidebar");
    var topbar = document.getElementById("lgv2-topbar");
    var brand = getBrandName();
    var sid = getServerId();
    var hasAdmin = !!navCache.adminLink;

    var sig = [brand, location.pathname, hasAdmin ? "1" : "0", navCache.serverLinks.map(function (x) { return x.href; }).join(",")].join("|");

    if (sig !== lastSideSig) {
      lastSideSig = sig;
      var serverSection = "";
      if (sid && navCache.serverLinks.length) {
        serverSection =
          '<div class="lgv2-sb-group">' +
            '<div class="lgv2-sb-title">SERVER MENU</div>' +
            navCache.serverLinks.map(function (item) {
              var active = isActivePath(item.href) ? " is-active" : "";
              return '<button type="button" class="lgv2-sb-link' + active + '" data-href="' + esc(item.href) + '">' +
                getIconForPath(item.href, item.label) + '<span>' + esc(item.label) + '</span></button>';
            }).join("") +
          '</div>';
      }

      var wsItems = [
        { href: "/", label: "Servers", icon: ICONS.home },
        { href: "/account", label: "Account", icon: ICONS.account },
        { href: "/account/api", label: "API Keys", icon: ICONS.key },
        { href: "/account/activity", label: "Activity", icon: ICONS.activity }
      ];

      sidebar.innerHTML =
        '<div class="lgv2-sb-brand" data-href="/">' +
          '<span class="lgv2-brand-dot"></span>' +
          '<span class="lgv2-sb-brand-text">' + esc(brand) + '</span>' +
          '<span class="lgv2-sb-ver">V2</span>' +
        '</div>' +
        '<div class="lgv2-sb-scroll">' +
          serverSection +
          '<div class="lgv2-sb-group">' +
            '<div class="lgv2-sb-title">WORKSPACE</div>' +
            wsItems.map(function (w) {
              var active = isActivePath(w.href) ? " is-active" : "";
              return '<button type="button" class="lgv2-sb-link' + active + '" data-href="' + esc(w.href) + '">' +
                w.icon + '<span>' + esc(w.label) + '</span></button>';
            }).join("") +
            (hasAdmin ? '<a class="lgv2-sb-link lgv2-sb-admin" href="/admin">' + ICONS.admin + '<span>Admin Panel</span></a>' : '') +
            (hasAdmin ? '<a class="lgv2-sb-link" href="/admin/liquid-glass">' + ICONS.startup + '<span>Theme Studio</span></a>' : '') +
          '</div>' +
        '</div>' +
        '<div class="lgv2-sb-foot">' +
          '<button type="button" class="lgv2-sb-link lgv2-sb-cmdk-btn">' + ICONS.search + '<span>Quick Jump</span><kbd>Ctrl+K</kbd></button>' +
          '<button type="button" class="lgv2-sb-link lgv2-sb-logout">' + ICONS.logout + '<span>Sign Out</span></button>' +
        '</div>';

      sidebar.querySelectorAll("[data-href]").forEach(function (el) {
        el.addEventListener("click", function () {
          var href = el.getAttribute("data-href");
          var srvMatch = navCache.serverLinks.find(function (s) { return s.href === href; });
          navigateTo(href, srvMatch ? srvMatch.el : null);
        });
      });

      var cmdBtn = sidebar.querySelector(".lgv2-sb-cmdk-btn");
      if (cmdBtn) cmdBtn.addEventListener("click", function () { closeDrawer(); openCmdK(); });

      var loBtn = sidebar.querySelector(".lgv2-sb-logout");
      if (loBtn) loBtn.addEventListener("click", function () {
        if (navCache.logoutBtn && document.body.contains(navCache.logoutBtn)) navCache.logoutBtn.click();
        else window.location.href = "/auth/login";
      });
    }

    var crumbs = getBreadcrumb();
    topbar.innerHTML =
      '<div class="lgv2-tb-left">' +
        '<button type="button" class="lgv2-tb-menu" aria-label="Menu">' + ICONS.menu + '</button>' +
        '<div class="lgv2-tb-crumbs">' +
          crumbs.map(function (c, i) {
            return (i > 0 ? '<span class="lgv2-crumb-sep">/</span>' : '') +
              '<span class="' + (i === crumbs.length - 1 ? 'is-last' : '') + '">' + esc(c) + '</span>';
          }).join("") +
        '</div>' +
      '</div>' +
      '<div class="lgv2-tb-right">' +
        '<button type="button" class="lgv2-tb-search">' + ICONS.search + '<span>Cari...</span><kbd>Ctrl+K</kbd></button>' +
        renderThemeChips() +
      '</div>';

    var mBtn = topbar.querySelector(".lgv2-tb-menu");
    if (mBtn) mBtn.addEventListener("click", function () {
      if (document.documentElement.classList.contains("lgv2-drawer-open")) closeDrawer();
      else openDrawer();
    });
    var sBtn = topbar.querySelector(".lgv2-tb-search");
    if (sBtn) sBtn.addEventListener("click", openCmdK);
    bindThemeChips(topbar);
  }

  /* =====================================================
     COMMAND PALETTE (Ctrl+K)
     ===================================================== */
  var cmdIdx = 0;

  function getCmdItems() {
    var items = [];
    navCache.serverLinks.forEach(function (s) {
      items.push({ group: "Server", label: s.label, icon: getIconForPath(s.href, s.label), run: function () { navigateTo(s.href, s.el); } });
    });
    if (navCache.searchBtn) {
      items.push({ group: "Actions", label: "Search Servers", icon: ICONS.search, run: function () { closeCmdK(); navCache.searchBtn.click(); } });
    }
    items.push({ group: "Workspace", label: "Dashboard / Servers", icon: ICONS.home, run: function () { navigateTo("/"); } });
    items.push({ group: "Workspace", label: "Account Settings", icon: ICONS.account, run: function () { navigateTo("/account"); } });
    items.push({ group: "Workspace", label: "API Credentials", icon: ICONS.key, run: function () { navigateTo("/account/api"); } });
    items.push({ group: "Workspace", label: "Account Activity", icon: ICONS.activity, run: function () { navigateTo("/account/activity"); } });
    if (navCache.adminLink) {
      items.push({ group: "Admin", label: "Admin Overview", icon: ICONS.admin, run: function () { window.location.href = "/admin"; } });
      items.push({ group: "Admin", label: "Theme Studio", icon: ICONS.startup, run: function () { window.location.href = "/admin/liquid-glass"; } });
    }
    THEMES.forEach(function (t) {
      items.push({ group: "Theme", label: "Switch Theme → " + t.label, icon: ICONS.startup, run: function () { setTheme(t.id); closeCmdK(); } });
    });
    return items;
  }

  function openCmdK() {
    if (isAdmin() || isAuth()) return;
    closeCmdK();
    var all = getCmdItems();
    var overlay = document.createElement("div");
    overlay.id = "lgv2-cmdk";
    overlay.innerHTML =
      '<div class="lgv2-cmdk-card" role="dialog" aria-modal="true">' +
        '<div class="lgv2-cmdk-head">' +
          ICONS.search +
          '<input type="text" class="lgv2-cmdk-input" placeholder="Ketik menu, tab server, atau tema..." autofocus>' +
          '<kbd>ESC</kbd>' +
        '</div>' +
        '<div class="lgv2-cmdk-list"></div>' +
      '</div>';
    document.body.appendChild(overlay);

    var input = overlay.querySelector(".lgv2-cmdk-input");
    var list = overlay.querySelector(".lgv2-cmdk-list");
    var filtered = all.slice();
    cmdIdx = 0;

    function draw() {
      if (!filtered.length) {
        list.innerHTML = '<div class="lgv2-cmdk-empty">Tidak ada hasil.</div>';
        return;
      }
      list.innerHTML = filtered.map(function (it, i) {
        return '<button type="button" class="lgv2-cmdk-item' + (i === cmdIdx ? ' is-selected' : '') + '" data-i="' + i + '">' +
          '<span class="lgv2-cmdk-ico">' + it.icon + '</span>' +
          '<span class="lgv2-cmdk-lbl">' + esc(it.label) + '</span>' +
          '<span class="lgv2-cmdk-grp">' + esc(it.group) + '</span>' +
        '</button>';
      }).join("");
      list.querySelectorAll(".lgv2-cmdk-item").forEach(function (el) {
        el.addEventListener("click", function () {
          var item = filtered[Number(el.getAttribute("data-i"))];
          if (item) item.run();
        });
      });
    }

    input.addEventListener("input", function () {
      var q = norm(input.value);
      filtered = all.filter(function (it) { return !q || norm(it.label + " " + it.group).indexOf(q) !== -1; });
      cmdIdx = 0; draw();
    });
    input.addEventListener("keydown", function (e) {
      if (e.key === "ArrowDown") { e.preventDefault(); cmdIdx = (cmdIdx + 1) % Math.max(1, filtered.length); draw(); }
      else if (e.key === "ArrowUp") { e.preventDefault(); cmdIdx = (cmdIdx - 1 + Math.max(1, filtered.length)) % Math.max(1, filtered.length); draw(); }
      else if (e.key === "Enter" && filtered[cmdIdx]) { e.preventDefault(); filtered[cmdIdx].run(); }
      else if (e.key === "Escape") closeCmdK();
    });
    overlay.addEventListener("click", function (e) { if (e.target === overlay) closeCmdK(); });
    draw();
    setTimeout(function () { input.focus(); }, 20);
  }

  function closeCmdK() {
    var el = document.getElementById("lgv2-cmdk");
    if (el && el.parentNode) el.parentNode.removeChild(el);
  }

  /* =====================================================
     KUSTOMISASI ADMIN PANEL (/admin/*)
     ===================================================== */
  function applyAdminCustom() {
    var root = document.documentElement;
    if (!CFG.admin_custom_enabled) {
      root.classList.remove("lga-custom-on");
      document.querySelectorAll(".lga-hdr-badge").forEach(function (el) { el.remove(); });
      return;
    }
    root.classList.add("lga-custom-on");
    var accent = /^#[0-9a-fA-F]{6}$/.test(CFG.admin_accent_color || "") ? CFG.admin_accent_color : "#ffd000";
    var bg = /^#[0-9a-fA-F]{6}$/.test(CFG.admin_bg_color || "") ? CFG.admin_bg_color : "#faf6e8";
    var radius = Math.max(0, Math.min(24, parseInt(CFG.admin_card_radius, 10) || 0));
    var bw = Math.max(1, Math.min(4, parseInt(CFG.admin_border_width, 10) || 2));

    root.style.setProperty("--lga-accent", accent);
    root.style.setProperty("--lga-bg", bg);
    root.style.setProperty("--lga-radius", radius + "px");
    root.style.setProperty("--lga-bw", bw + "px");

    var badgeText = String(CFG.admin_badge_text || "").trim();
    var h1 = document.querySelector(".content-header h1");
    if (h1 && badgeText) {
      var existingBadge = h1.querySelector(".lga-hdr-badge");
      if (!existingBadge) {
        existingBadge = document.createElement("span");
        existingBadge.className = "lga-hdr-badge";
        h1.appendChild(existingBadge);
      }
      if (existingBadge.textContent !== badgeText) existingBadge.textContent = badgeText;
    }

    var ft = String(CFG.admin_footer_text || "").trim();
    var footer = document.querySelector("footer.main-footer");
    if (footer && ft) {
      var target = footer.querySelector(".pull-left, strong") || footer;
      if (target === footer) {
        var span = footer.querySelector(".lga-footer-txt");
        if (!span) {
          var right = footer.querySelector(".pull-right");
          footer.innerHTML = "";
          span = document.createElement("span");
          span.className = "lga-footer-txt";
          footer.appendChild(span);
          if (right) footer.appendChild(right);
        }
        span.textContent = ft;
      } else {
        target.textContent = ft;
      }
    }
  }

  /* =====================================================
     HASH-PROOF CONSOLE TAGGER
     ===================================================== */
  function tagConsoleDOM() {
    var ps = Array.prototype.slice.call(document.querySelectorAll("#app p"));
    var hits = [];
    ps.forEach(function (p) {
      var key = STAT_MAP[norm(p.textContent)];
      if (!key) return;
      if (p.children.length > 0 && norm(p.textContent).length > 25) return;
      hits.push({ el: p, key: key });
    });

    if (hits.length >= 4) {
      var counts = new Map();
      var depths = new Map();
      hits.forEach(function (h) {
        var cur = h.el.parentElement, d = 1;
        while (cur && cur.id !== "app" && d <= 8) {
          if (!counts.has(cur)) counts.set(cur, new Set());
          counts.get(cur).add(h.key);
          if (!depths.has(cur) || d < depths.get(cur)) depths.set(cur, d);
          cur = cur.parentElement; d++;
        }
      });
      var grid = null, best = Infinity;
      counts.forEach(function (set, node) {
        if (set.size >= 4 && depths.get(node) < best) { best = depths.get(node); grid = node; }
      });
      if (grid) {
        addCls(grid, "lgc-stat-grid");
        Array.prototype.slice.call(grid.children).forEach(function (item) {
          var ip = Array.prototype.slice.call(item.querySelectorAll("p")).find(function (p) { return !!STAT_MAP[norm(p.textContent)]; });
          if (!ip) return;
          var key = STAT_MAP[norm(ip.textContent)];
          addCls(item, "lgc-grid-item");
          addCls(item, "lgc-key-" + key);
          var card = (item.children.length === 1 && item.firstElementChild.tagName === "DIV" && item.firstElementChild.querySelector("svg") && item.firstElementChild.querySelector("p"))
            ? item.firstElementChild : item;
          addCls(card, "lgc-stat-card");
          addCls(card, "lgc-key-" + key);
          addCls(ip, "lgc-stat-label");
          if (ip.nextElementSibling) addCls(ip.nextElementSibling, "lgc-stat-value");
          var iconBox = Array.prototype.slice.call(card.children).find(function (ch) {
            return ch.tagName === "DIV" && ch.querySelector("svg") && !ch.querySelector("p");
          });
          if (iconBox) addCls(iconBox, "lgc-stat-icon");
          var bar = Array.prototype.slice.call(card.children).find(function (ch) {
            if (ch.tagName !== "DIV" || ch === iconBox) return false;
            if (ch.querySelector("svg") || ch.querySelector("p") || norm(ch.textContent) !== "") return false;
            if (/status_bar/i.test(String(ch.className || ""))) return true;
            var r = ch.getBoundingClientRect();
            return r.width > 0 && r.width <= 12;
          });
          if (bar) addCls(bar, "lgc-stat-bar");
        });
      }
    }

    var canvases = Array.prototype.slice.call(document.querySelectorAll("#app canvas")).filter(function (c) { return !c.closest(".xterm"); });
    var chartCards = [];
    canvases.forEach(function (cv) {
      var cur = cv.parentElement, d = 1;
      while (cur && cur.id !== "app" && d <= 5) {
        var inner = Array.prototype.slice.call(cur.querySelectorAll("canvas")).filter(function (c) { return !c.closest(".xterm"); });
        if (inner.length > 1) break;
        var hasTitle = Array.prototype.slice.call(cur.querySelectorAll("h1,h2,h3,h4,p,span")).some(function (t) {
          var s = norm(t.textContent);
          return s === "cpu load" || s === "memory" || s === "network";
        });
        if (hasTitle) {
          addCls(cur, "lgc-chart-card");
          chartCards.push(cur);
          var head = Array.prototype.slice.call(cur.children).find(function (ch) { return !ch.contains(cv); });
          var body = Array.prototype.slice.call(cur.children).find(function (ch) { return ch.contains(cv); });
          if (head) {
            addCls(head, "lgc-chart-head");
            var tEl = head.querySelector("h1,h2,h3,h4,p,span");
            if (tEl) addCls(tEl, "lgc-chart-title");
          }
          if (body) addCls(body, "lgc-chart-body");
          break;
        }
        cur = cur.parentElement; d++;
      }
    });
    if (chartCards.length >= 2 && chartCards[0].parentElement) addCls(chartCards[0].parentElement, "lgc-chart-grid");

    var cmdInput = document.querySelector('#app input[placeholder*="command" i]');
    if (cmdInput) {
      addCls(cmdInput, "lgc-cmd-input");
      if (cmdInput.parentElement && cmdInput.parentElement.id !== "app") {
        addCls(cmdInput.parentElement, "lgc-cmd-wrap");
        var ico = Array.prototype.slice.call(cmdInput.parentElement.children).find(function (ch) {
          return ch !== cmdInput && (ch.querySelector("svg") || norm(ch.textContent) === ">>" || norm(ch.textContent) === ">");
        });
        if (ico) addCls(ico, "lgc-cmd-icon");
      }
    }

    var xterm = document.querySelector("#app .xterm");
    if (xterm && xterm.parentElement) {
      addCls(xterm.parentElement, "lgc-terminal-wrap");
      var c = xterm.parentElement, s = 0;
      while (c && c.parentElement && c.parentElement.id !== "app" && s < 4) {
        var p = c.parentElement;
        if (p.querySelector(".lgc-stat-grid") || p.querySelector(".lgc-chart-card")) break;
        if (cmdInput && p.contains(cmdInput)) { addCls(p, "lgc-console-shell"); break; }
        c = p; s++;
      }
    }

    var h1 = document.querySelector("#app h1");
    if (h1) addCls(h1, "lgc-server-title");
  }

  /* =====================================================
     ORCHESTRATOR
     ===================================================== */
  var tick = null;
  function update() {
    purgeThirdTheme();
    var root = document.documentElement;

    if (isAdmin()) {
      stopLoginTW();
      unmountShell();
      root.classList.remove("lgv2-is-auth", "lgv2-is-app", "lgv2-is-server", "lgv2-is-files");
      applyAdminCustom();
      return;
    }

    if (isAuth()) {
      unmountShell();
      root.classList.add("lgv2-is-auth");
      root.classList.remove("lgv2-is-app", "lgv2-is-server", "lgv2-is-files");
      mountLoginInsideCard();
      return;
    }

    stopLoginTW();
    root.classList.remove("lgv2-is-auth");
    root.classList.add("lgv2-is-app");
    root.classList.toggle("lgv2-is-server", !!getServerId());
    root.classList.toggle("lgv2-is-files", isFilesPage());

    renderShell();
    if (isConsolePage()) tagConsoleDOM();
    syncThemeChips();
  }

  function schedule() {
    if (tick) clearTimeout(tick);
    tick = setTimeout(update, 100);
  }

  function boot() {
    purgeThirdTheme();
    update();

    var app = document.getElementById("app");
    if (window.MutationObserver && !isAdmin()) {
      if (app) new MutationObserver(schedule).observe(app, { childList: true, subtree: true });
      new MutationObserver(syncThemeChips).observe(document.documentElement, {
        attributes: true,
        attributeFilter: ["data-lg-theme"]
      });
    }

    ["pushState", "replaceState"].forEach(function (fn) {
      var orig = history[fn];
      if (typeof orig === "function") {
        history[fn] = function () {
          var res = orig.apply(this, arguments);
          schedule();
          setTimeout(update, 350);
          return res;
        };
      }
    });

    window.addEventListener("popstate", schedule);
    window.addEventListener("keydown", function (e) {
      if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === "k" && !isAuth() && !isAdmin()) {
        e.preventDefault();
        if (document.getElementById("lgv2-cmdk")) closeCmdK();
        else openCmdK();
      } else if (e.key === "Escape") {
        closeCmdK();
        closeDrawer();
      }
    });
  }

  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", boot);
  else boot();
})();
