(function () {
  function initDrawer() {
    var nav = document.querySelector('.hf-nav');
    if (!nav || document.getElementById('hfzz-burger-btn')) return;

    var path = (location.pathname || '').replace(/\/+$/, '') || '/';
    var isAdmStore = path.indexOf('/admin/hfzz-store') === 0;
    var isAdmSettings = path === '/admin/hfzz-store/settings';
    var isRegister = path === '/register' || path === '/auth/register';
    var isStore = path === '/store';
    var isAdminOnStore = !!document.querySelector('.hf-nav a[href="/admin/hfzz-store"]');
    var themeForm = document.querySelector('form[action="/admin/hfzz-store/theme"]');
    var themeBtn = themeForm ? themeForm.querySelector('button[type="submit"]') : null;
    var themeLabel = themeBtn ? themeBtn.textContent.trim() : '';

    var brand = nav.querySelector('.hf-brand');
    var navL = document.createElement('div');
    navL.className = 'hf-nav-l';

    var burger = document.createElement('button');
    burger.type = 'button';
    burger.id = 'hfzz-burger-btn';
    burger.className = 'hf-burger';
    burger.setAttribute('aria-label', 'Buka menu navigasi');
    burger.setAttribute('aria-expanded', 'false');
    burger.innerHTML = '<span></span><span></span><span></span><i class="hf-burger-dot" id="hfzz-burger-dot"></i>';
    navL.appendChild(burger);

    if (brand) navL.appendChild(brand);
    nav.insertBefore(navL, nav.firstChild);

    var backdrop = document.createElement('div');
    backdrop.id = 'hfzz-drawer-backdrop';
    backdrop.className = 'hf-drawer-backdrop';

    var drawer = document.createElement('aside');
    drawer.id = 'hfzz-drawer';
    drawer.className = 'hf-drawer';
    drawer.setAttribute('aria-hidden', 'true');

    var head = document.createElement('div');
    head.className = 'hf-drawer-head';
    var headTitle = document.createElement('div');
    headTitle.className = 'hf-drawer-title';
    headTitle.innerHTML = isAdmStore
      ? '<b>ADMIN</b> MENU NAVIGASI'
      : (isRegister ? '<b>PANEL</b> NAVIGASI' : '<b>STORE</b> MENU NAVIGASI');
    var closeBtn = document.createElement('button');
    closeBtn.type = 'button';
    closeBtn.className = 'hf-drawer-close';
    closeBtn.setAttribute('aria-label', 'Tutup menu');
    closeBtn.textContent = '×';
    head.appendChild(headTitle);
    head.appendChild(closeBtn);
    drawer.appendChild(head);

    var body = document.createElement('div');
    body.className = 'hf-drawer-body';

    function addSection(title) {
      var h = document.createElement('div');
      h.className = 'hf-drawer-sec';
      h.textContent = title;
      body.appendChild(h);
    }

    function addLink(label, href, opts) {
      opts = opts || {};
      var a = document.createElement('a');
      a.className = 'hf-drawer-item' + (opts.active ? ' active' : '');
      a.href = href;
      if (opts.external) {
        a.target = '_blank';
        a.rel = 'noopener noreferrer';
      }
      var sp = document.createElement('span');
      sp.textContent = label;
      a.appendChild(sp);

      if (opts.badgeId) {
        var bg = document.createElement('em');
        bg.id = opts.badgeId;
        bg.className = 'hf-drawer-badge ' + (opts.badgeCls || 'warn');
        bg.style.display = 'none';
        bg.textContent = '0';
        a.appendChild(bg);
      }

      a.addEventListener('click', function () {
        if (!opts.external) closeDrawer();
      });
      body.appendChild(a);
    }

    if (isAdmStore) {
      var hHash = location.hash || '';
      addSection('Store & Live Chat');
      addLink('Store & Orders', '/admin/hfzz-store', {
        active: !isAdmSettings && hHash !== '#inbox',
        badgeId: 'hfzz-dr-orders',
        badgeCls: 'warn'
      });
      addLink('Live Chat Admin', '/admin/hfzz-store#inbox', {
        active: !isAdmSettings && hHash === '#inbox',
        badgeId: 'hfzz-dr-chats',
        badgeCls: 'bad'
      });
      addLink('Settings Store', '/admin/hfzz-store/settings', {
        active: isAdmSettings
      });
      addLink('Lihat Store User', '/store');

      addSection('Admin Panel');
      addLink('Admin Overview', '/admin');
      addLink('Settings Panel', '/admin/settings');
      addLink('Nodes', '/admin/nodes');
      addLink('Servers', '/admin/servers');
      addLink('Users', '/admin/users');
      addLink('Nests & Eggs', '/admin/nests');

      addSection('Lainnya');
      addLink('Dashboard Server', '/');
    } else if (isStore) {
      addSection('Menu Utama');
      addLink('Dashboard Server', '/');
      addLink('Store & Upgrade', '/store', { active: location.hash !== '#chat' });
      addLink('Live Chat Admin', '/store#chat', { active: location.hash === '#chat' });
      addLink('Account Settings', '/account');

      if (isAdminOnStore) {
        addSection('Admin');
        addLink('Admin Store & Orders', '/admin/hfzz-store');
        addLink('Live Chat Admin (Inbox)', '/admin/hfzz-store#inbox');
        addLink('Settings Store', '/admin/hfzz-store/settings');
        addLink('Admin Panel', '/admin');
      }
    } else {
      addSection('Navigasi');
      addLink('Login Panel', '/auth/login');
      addLink('Daftar Akun Gratis', '/register', { active: isRegister });
      var waLink = document.querySelector('a[href^="https://wa.me/"]');
      if (waLink) {
        addLink('Chat WhatsApp Admin', waLink.getAttribute('href'), { external: true });
      }
    }

    if (themeForm && themeBtn) {
      addSection('Tema Global (Khusus Admin)');
      var tBtn = document.createElement('button');
      tBtn.type = 'button';
      tBtn.className = 'hf-drawer-item hf-drawer-btn';
      tBtn.textContent = themeLabel || 'Ganti Tema Global';
      tBtn.addEventListener('click', function () {
        themeForm.submit();
      });
      body.appendChild(tBtn);
    }


    var csrfMeta = document.querySelector('meta[name="csrf-token"]');
    if (!isRegister && csrfMeta && csrfMeta.content) {
      addSection('Akun');
      var loBtn = document.createElement('button');
      loBtn.type = 'button';
      loBtn.id = 'hfzz-drawer-logout';
      loBtn.className = 'hf-drawer-item hf-drawer-btn hf-drawer-logout';
      loBtn.textContent = 'Logout / Keluar Akun';
      loBtn.addEventListener('click', function () {
        var f = document.createElement('form');
        f.method = 'POST';
        f.action = '/auth/logout';
        var tk = document.createElement('input');
        tk.type = 'hidden';
        tk.name = '_token';
        tk.value = csrfMeta.content;
        f.appendChild(tk);
        document.body.appendChild(f);
        f.submit();
      });
      body.appendChild(loBtn);
    }

    drawer.appendChild(body);
    document.body.appendChild(backdrop);
    document.body.appendChild(drawer);
    document.body.classList.add('hf-has-drawer');

    function openDrawer() {
      drawer.classList.add('open');
      backdrop.classList.add('open');
      drawer.setAttribute('aria-hidden', 'false');
      burger.setAttribute('aria-expanded', 'true');
      document.body.style.overflow = 'hidden';
    }

    function closeDrawer() {
      drawer.classList.remove('open');
      backdrop.classList.remove('open');
      drawer.setAttribute('aria-hidden', 'true');
      burger.setAttribute('aria-expanded', 'false');
      document.body.style.overflow = '';
    }

    burger.addEventListener('click', function () {
      if (drawer.classList.contains('open')) closeDrawer();
      else openDrawer();
    });
    closeBtn.addEventListener('click', closeDrawer);
    backdrop.addEventListener('click', closeDrawer);
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && drawer.classList.contains('open')) closeDrawer();
    });

    if (isAdmStore) {
      function pullStats() {
        fetch('/admin/hfzz-store/stats', {
          credentials: 'same-origin',
          headers: { 'Accept': 'application/json' }
        })
          .then(function (r) { return r.ok ? r.json() : null; })
          .then(function (d) {
            if (!d) return;
            var ord = parseInt(d.pending_orders, 10) || 0;
            var cht = parseInt(d.unread_chats, 10) || 0;
            var elO = document.getElementById('hfzz-dr-orders');
            var elC = document.getElementById('hfzz-dr-chats');
            var dot = document.getElementById('hfzz-burger-dot');
            if (elO) {
              elO.textContent = String(ord);
              elO.style.display = ord > 0 ? 'inline-block' : 'none';
            }
            if (elC) {
              elC.textContent = String(cht);
              elC.style.display = cht > 0 ? 'inline-block' : 'none';
            }
            if (dot) {
              dot.style.display = (ord + cht) > 0 ? 'block' : 'none';
            }
          })
          .catch(function () {});
      }
      pullStats();
      setInterval(pullStats, 15000);
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initDrawer);
  } else {
    initDrawer();
  }
})();
