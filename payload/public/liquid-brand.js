(function () {
  var cfg = window.__LG_THEME__ || {};
  function applyBrand() {
    document.querySelectorAll('.sidebar-menu li a span').forEach(function (sp) {
      if ((sp.textContent || '').trim().toLowerCase() === 'liquid glass') {
        sp.textContent = 'Theme Studio';
      }
    });

    var kanji = (cfg.zine_kanji || '記').slice(0, 2);
    document.querySelectorAll('[class*="NavigationBar"] a.font-header, .main-header .logo').forEach(function (el) {
      if (el.getAttribute('data-lg-kanji') !== kanji) el.setAttribute('data-lg-kanji', kanji);
    });
    if (cfg.logo_url) {
      document.querySelectorAll('link[rel*="icon"]').forEach(function (el) {
        if (el.getAttribute('href') !== cfg.logo_url) el.setAttribute('href', cfg.logo_url);
      });
    }
    if (cfg.brand_name && cfg.brand_name !== 'Pterodactyl') {
      if (document.title.indexOf('Pterodactyl') !== -1) {
        document.title = document.title.replace(/Pterodactyl/g, cfg.brand_name);
      }
      var adminLogo = document.querySelector('.main-header .logo span');
      if (adminLogo && adminLogo.textContent.trim() === 'Pterodactyl') {
        adminLogo.textContent = cfg.brand_name;
      }
    }
    if (cfg.footer_text) {
      var adminFooter = document.querySelector('.main-footer');
      if (adminFooter && adminFooter.dataset.lgFooter !== '1') {
        adminFooter.textContent = cfg.footer_text;
        adminFooter.dataset.lgFooter = '1';
      }
      document.querySelectorAll('#app footer p').forEach(function (p) {
        if (p.dataset.lgFooter !== '1' && /pterodactyl/i.test(p.textContent || '')) {
          p.textContent = cfg.footer_text;
          p.dataset.lgFooter = '1';
        }
      });
    }
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', applyBrand);
  } else {
    applyBrand();
  }
  var t;
  new MutationObserver(function () {
    clearTimeout(t);
    t = setTimeout(applyBrand, 80);
  }).observe(document.documentElement, { childList: true, subtree: true });
})();
