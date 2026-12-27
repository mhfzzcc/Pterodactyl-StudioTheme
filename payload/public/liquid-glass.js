(function () {
  function parseRgb(c) {
    const m = c && c.match(/rgba?\((\d+),\s*(\d+),\s*(\d+)(?:,\s*([\d.]+))?\)/);
    if (!m) return null;
    return {
      r: parseInt(m[1], 10),
      g: parseInt(m[2], 10),
      b: parseInt(m[3], 10),
      a: m[4] === undefined ? 1 : parseFloat(m[4]),
    };
  }

  function tagElements() {
    document.querySelectorAll('button:not([data-lg-btn]), a:not([data-lg-btn])').forEach(function (el) {
      if (el.closest('[class*="NavigationBar"], [class*="SubNavigation"], [role="menu"], .xterm')) return;
      const text = (el.innerText || '').trim();
      if (!text) return;
      const rect = el.getBoundingClientRect();
      if (rect.height < 24 || rect.height > 64 || rect.width < 40) return;

      const rgb = parseRgb(getComputedStyle(el).backgroundColor);
      if (!rgb || rgb.a < 0.72) return;
      const { r, g, b } = rgb;

      if (b > r + 35 && b > 120) el.dataset.lgBtn = 'primary';
      else if (g > r + 25 && g > b + 15 && g > 100) el.dataset.lgBtn = 'emerald';
      else if (r > 170 && g > 105 && b < 110) el.dataset.lgBtn = 'amber';
      else if (r > 150 && r > g + 45 && r > b + 45) el.dataset.lgBtn = 'danger';
      else if (Math.max(r, g, b) - Math.min(r, g, b) < 42 && r >= 55 && r <= 170) el.dataset.lgBtn = 'ghost';
    });

    document.querySelectorAll('.xterm').forEach(function (el) {
      if (el.parentElement && !el.parentElement.dataset.lgTerm) {
        el.parentElement.dataset.lgTerm = '1';
      }
    });
  }

  let timer;
  function schedule() {
    clearTimeout(timer);
    timer = setTimeout(tagElements, 50);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', tagElements);
  } else {
    tagElements();
  }
  new MutationObserver(schedule).observe(document.documentElement, { childList: true, subtree: true });
})();
