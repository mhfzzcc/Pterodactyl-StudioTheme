(function () {
  var META = null;
  var META_LOADED = false;

  function fmtRam(mb) {
    mb = parseInt(mb, 10) || 0;
    if (mb >= 1024) {
      var gb = Math.round((mb / 1024) * 10) / 10;
      return String(gb).replace('.', ',') + ' GB RAM';
    }
    return mb + ' MB RAM';
  }

  function injectStyle() {
    if (document.getElementById("hfzz-links-style")) return;
    var st = document.createElement("style");
    st.id = "hfzz-links-style";
    st.textContent = [
      "#hfzz-in-card-reg{display:block!important;width:100%!important;margin:14px 0 0!important;padding:14px 0 0!important;text-align:center!important;box-sizing:border-box!important;border:0!important;border-top:2px dashed rgba(17,17,17,.2)!important;background:transparent!important;box-shadow:none!important}",
      'html[data-lg-theme="liquid"] #hfzz-in-card-reg{border-top:1px solid rgba(148,163,184,.24)!important}',
      "#hfzz-in-card-reg .hfzz-reg-note{display:block!important;margin:0 0 8px!important;font-family:'JetBrains Mono',ui-monospace,monospace!important;font-size:10px!important;font-weight:700!important;letter-spacing:.06em!important;text-transform:uppercase!important;color:#52525b!important;text-shadow:none!important}",
      'html[data-lg-theme="liquid"] #hfzz-in-card-reg .hfzz-reg-note{color:#94a3b8!important}',
      "html.lgv2-is-auth #app form.lgx-auth-form .lgx-auth-card a#hfzz-reg-link,a#hfzz-reg-link{display:block!important;width:100%!important;box-sizing:border-box!important;padding:11px 14px!important;margin:0!important;font-family:'JetBrains Mono',ui-monospace,monospace!important;font-size:11.5px!important;font-weight:800!important;letter-spacing:.06em!important;text-transform:uppercase!important;text-decoration:none!important;text-align:center!important;text-shadow:none!important;background:#ffd000!important;color:#111!important;border:2px solid #111!important;border-radius:0!important;box-shadow:3px 3px 0 #111!important;cursor:pointer!important}",
      'html[data-lg-theme="liquid"].lgv2-is-auth #app form.lgx-auth-form .lgx-auth-card a#hfzz-reg-link,html[data-lg-theme="liquid"] a#hfzz-reg-link{background:rgba(56,189,248,.16)!important;color:#7dd3fc!important;border:1px solid rgba(125,211,252,.45)!important;border-radius:10px!important;box-shadow:none!important}',
      "#hfzz-member-dock{position:fixed;right:12px;bottom:62px;left:auto;z-index:900;display:flex;gap:6px;flex-wrap:wrap;justify-content:flex-end;max-width:calc(100vw - 24px)}",
      "#hfzz-member-dock.member-pos{bottom:12px}",
      "#hfzz-member-dock a{position:relative;padding:8px 11px;background:#ffd000;color:#111;border:2px solid #111;box-shadow:3px 3px 0 #111;font-family:'JetBrains Mono',ui-monospace,monospace;font-size:10px;font-weight:800;text-decoration:none;letter-spacing:.04em;text-transform:uppercase;display:inline-flex;align-items:center;gap:5px}",
      'html[data-lg-theme="liquid"] #hfzz-member-dock a{background:rgba(15,23,42,.92);color:#7dd3fc;border:1px solid rgba(125,211,252,.45);border-radius:10px;box-shadow:0 8px 22px rgba(2,6,23,.5)}',
      "#hfzz-member-dock a.chat-btn{background:#25d366;color:#052e16}",
      "#hfzz-chat-unread-badge{display:none;background:#dc2626;color:#fff;border:1.5px solid #111;border-radius:999px;padding:1px 5px;font-size:9px;font-weight:800;line-height:1.1}"
    ].join("\n");
    (document.head || document.documentElement).appendChild(st);
  }

  function removeEl(id) {
    var el = document.getElementById(id);
    if (el && el.parentNode) el.parentNode.removeChild(el);
  }

  function hideThemeButtonsForMember() {
    if (!META || META.is_admin === true) return;
    var els = document.querySelectorAll('button, a');
    for (var i = 0; i < els.length; i++) {
      var el = els[i];
      if (el.closest('#hfzz-member-dock') || el.closest('#hfzz-in-card-reg') || el.closest('#hfzz-drawer')) continue;
      var txt = (el.textContent || '').replace(/[✦+•\s]+/g, ' ').trim().toUpperCase();
      if (txt === 'LIQUID' || txt === 'ZINE' || txt === 'THEME STUDIO' || txt === 'TEMA: ZINE' || txt === 'TEMA: LIQUID') {
        el.style.setProperty('display', 'none', 'important');
      }
    }
    var known = document.querySelectorAll('[class*="theme-toggle"], [class*="themeToggle"], [id*="theme-toggle"], [data-theme-toggle]');
    for (var j = 0; j < known.length; j++) {
      if (!known[j].closest('#hfzz-member-dock')) {
        known[j].style.setProperty('display', 'none', 'important');
      }
    }
  }

  function applyMeta() {
    if (!META) return;

    var note = document.querySelector("#hfzz-in-card-reg .hfzz-reg-note");
    var regBox = document.getElementById("hfzz-in-card-reg");
    var regBtn = document.getElementById("hfzz-reg-link");
    if (regBox && META.register_enabled === false) {
      regBox.style.setProperty("display", "none", "important");
    } else if (note && regBtn) {
      regBox.style.removeProperty("display");
      if (META.auto_server_enabled) {
        note.textContent = "Belum punya akun? Auto-server " + fmtRam(META.free_ram_mb);
        regBtn.textContent = "+ Daftar Akun Gratis";
      } else {
        note.textContent = "Belum punya akun panel?";
        regBtn.textContent = "+ Daftar Akun Baru";
      }
    }

    var dock = document.getElementById("hfzz-member-dock");
    if (dock) {
      if (META.is_admin === false) dock.classList.add("member-pos");
      else dock.classList.remove("member-pos");
    }

    var badge = document.getElementById("hfzz-chat-unread-badge");
    if (badge) {
      var u = parseInt(META.unread_user_chat, 10) || 0;
      badge.textContent = u > 99 ? "99+" : String(u);
      badge.style.display = u > 0 ? "inline-block" : "none";
    }

    hideThemeButtonsForMember();
  }

  function fetchMeta() {
    fetch("/hfzz-meta", { credentials: "same-origin", headers: { "Accept": "application/json" } })
      .then(function (r) { return r.ok ? r.json() : null; })
      .then(function (d) {
        if (!d) return;
        META = d;
        META_LOADED = true;
        applyMeta();
      })
      .catch(function () {});
  }

  function injectLoginRegister() {
    if (META_LOADED && META && META.register_enabled === false) return;
    var form = document.querySelector("#app form");
    if (!form || document.getElementById("hfzz-in-card-reg")) return;
    injectStyle();
    var wrap = document.createElement("div");
    wrap.id = "hfzz-in-card-reg";
    var note = document.createElement("span");
    note.className = "hfzz-reg-note";
    note.textContent = "Belum punya akun? Daftar gratis";
    wrap.appendChild(note);
    var a = document.createElement("a");
    a.id = "hfzz-reg-link";
    a.href = "/register";
    a.textContent = "+ Daftar Akun Gratis";
    wrap.appendChild(a);
    var forgot = form.querySelector('a[href*="/auth/password"]');
    var anchor = null;
    if (forgot) {
      anchor = forgot;
      while (anchor.parentElement && anchor.parentElement !== form && !anchor.parentElement.querySelector('button[type="submit"], input:not([type="hidden"])')) {
        anchor = anchor.parentElement;
      }
    } else {
      var submit = form.querySelector('button[type="submit"]');
      if (submit) anchor = submit.parentElement || submit;
    }
    if (anchor && anchor.parentNode) anchor.parentNode.insertBefore(wrap, anchor.nextSibling);
    else form.appendChild(wrap);
    applyMeta();
  }

  function inject() {
    injectStyle();
    var p = location.pathname || "";
    var isLogin = /^\/auth\/login\/?$/.test(p);
    var isAuth = p.indexOf("/auth") === 0;
    var isAdmin = p.indexOf("/admin") === 0;
    var isStore = p.indexOf("/store") === 0 || p.indexOf("/register") === 0;

    if (isLogin) injectLoginRegister();
    else removeEl("hfzz-in-card-reg");

    if (!isAuth && !isAdmin && !isStore) {
      if (!document.getElementById("hfzz-member-dock")) {
        var dock = document.createElement("div");
        dock.id = "hfzz-member-dock";
        dock.innerHTML = '<a href="/store">Store / Upgrade</a><a href="/store#chat" class="chat-btn">Live Chat <em id="hfzz-chat-unread-badge">0</em></a>';
        document.body.appendChild(dock);
      }
      applyMeta();
    } else {
      removeEl("hfzz-member-dock");
    }
  }

  var t = null;
  function schedule() { if (t) clearTimeout(t); t = setTimeout(inject, 100); }
  function boot() {
    inject();
    fetchMeta();
    setTimeout(inject, 350);
    setTimeout(inject, 1000);
    setInterval(function () {
      var p = location.pathname || "";
      if (p.indexOf("/auth") !== 0 && p.indexOf("/admin") !== 0 && p.indexOf("/store") !== 0 && p.indexOf("/register") !== 0) {
        fetchMeta();
      }
    }, 15000);
    var app = document.getElementById("app") || document.body;
    if (window.MutationObserver && app) new MutationObserver(schedule).observe(app, { childList: true, subtree: true });
    ["pushState", "replaceState"].forEach(function (fn) {
      var orig = history[fn];
      if (typeof orig === "function") history[fn] = function () { var r = orig.apply(this, arguments); schedule(); return r; };
    });
    window.addEventListener("popstate", schedule);
  }
  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", boot);
  else boot();


})();
