(function () {
  var cfg = window.__LG_THEME__ || {};
  var hasGsap = cfg.gsap_enabled !== false && typeof window.gsap !== 'undefined';
  var hasST = hasGsap && typeof window.ScrollTrigger !== 'undefined';
  var useParallax = cfg.parallax_enabled !== false && hasST;
  var useLenis = cfg.lenis_enabled !== false && typeof window.Lenis !== 'undefined';

  if (hasST) {
    window.gsap.registerPlugin(window.ScrollTrigger);
  }

  function topLevel(selector) {
    return Array.from(document.querySelectorAll(selector)).filter(function (el) {
      return !el.parentElement || !el.parentElement.closest(selector);
    });
  }

  // ===== 1. Progress Bar =====
  var progressEl = document.getElementById('lg-scroll-progress');
  if (!progressEl) {
    progressEl = document.createElement('div');
    progressEl.id = 'lg-scroll-progress';
    document.body.appendChild(progressEl);
  }
  function updateProgress(p) {
    var val = Math.max(0, Math.min(1, p || 0));
    progressEl.style.transform = 'scaleX(' + val.toFixed(4) + ')';
  }

  // ===== 2. Lenis Smooth Scroll =====
  var lenis = null;
  if (useLenis) {
    try {
      lenis = new window.Lenis({
        duration: 1.15,
        easing: function (t) { return Math.min(1, 1.001 - Math.pow(2, -10 * t)); },
        smoothWheel: true,
        syncTouch: false,
        touchMultiplier: 1.4,
        autoRaf: false,
        prevent: function (node) {
          return !!(node && node.closest && node.closest(
            '.xterm, .ace_editor, .CodeMirror, textarea, pre, [role="dialog"], .select2-results, .modal, .table-responsive, .file-list, .sidebar'
          ));
        }
      });
      window.__lgLenis = lenis;

      lenis.on('scroll', function (e) {
        if (hasST) window.ScrollTrigger.update();
        updateProgress(e.progress || 0);
      });

      if (hasGsap) {
        window.gsap.ticker.add(function (time) {
          lenis.raf(time * 1000);
        });
        window.gsap.ticker.lagSmoothing(0);
      } else {
        (function raf(time) {
          lenis.raf(time);
          requestAnimationFrame(raf);
        })(performance.now());
      }
    } catch (e) {
      console.warn('[LG] Lenis init skipped:', e);
    }
  } else {
    window.addEventListener('scroll', function () {
      var max = document.documentElement.scrollHeight - window.innerHeight;
      updateProgress(max > 0 ? window.scrollY / max : 0);
    }, { passive: true });
  }

  // ===== 3. Bungkus Orb agar Parallax tidak bentrok dengan @keyframes =====
  var orbParallaxInited = false;
  function initOrbParallax() {
    if (orbParallaxInited || !useParallax) return;
    var ambient = document.querySelector('.liquid-ambient');
    if (!ambient) return;
    var orbs = Array.from(ambient.querySelectorAll('.orb'));
    if (!orbs.length) return;
    orbParallaxInited = true;

    var speeds = [140, -180, -110, 210];
    orbs.forEach(function (orb, idx) {
      var wrap = document.createElement('div');
      wrap.className = 'orb-parallax';
      orb.parentNode.insertBefore(wrap, orb);
      wrap.appendChild(orb);

      window.gsap.to(wrap, {
        y: speeds[idx % speeds.length],
        ease: 'none',
        force3D: true,
        scrollTrigger: {
          trigger: document.documentElement,
          start: 'top top',
          end: 'bottom bottom',
          scrub: 0.75
        }
      });
    });
  }

  // ===== 4. Pointer Sheen & Tilt Halus untuk Server List =====
  function bindServerSheen(el) {
    if (el.dataset.lgSheen === '1') return;
    el.dataset.lgSheen = '1';

    el.addEventListener('pointermove', function (e) {
      var r = el.getBoundingClientRect();
      el.style.setProperty('--lg-mx', (e.clientX - r.left).toFixed(1) + 'px');
      el.style.setProperty('--lg-my', (e.clientY - r.top).toFixed(1) + 'px');
    }, { passive: true });

    el.addEventListener('pointerleave', function () {
      el.style.setProperty('--lg-mx', '50%');
      el.style.setProperty('--lg-my', '0%');
    }, { passive: true });
  }

  // ===== 5. GSAP Split Per-Kata (Aman untuk React DOM & AdminLTE) =====
  var isAdmin = window.location.pathname.indexOf('/admin') === 0;
  function shouldSkipWordSplit(el) {
    if (!el || el.dataset.lgSplit === '1') return true;
    if (el.closest(
      '.xterm, button, a, table, nav, [class*="NavigationBar"], [class*="SubNavigation"], ' +
      '[class*="ServerRow"], [class*="StatBlock"], [class*="FileObjectRow"], #modal-portal, ' +
      '.alert, .lg-preview-card, script, style, code, pre, .select2'
    )) return true;
    var txt = (el.textContent || '').trim();
    if (!txt || txt.length > 110) return true;
    if (/\d+:\d+|\d+(\.\d+)?\s*(%|MiB|GiB|KB|MB|GB)/i.test(txt)) return true;
    return false;
  }

  function splitTextNodesIntoWords(el) {
    var created = [];
    var nodes = Array.from(el.childNodes).filter(function (n) {
      return n.nodeType === 3 && n.nodeValue && n.nodeValue.trim().length > 0;
    });
    if (!nodes.length) return created;

    nodes.forEach(function (node) {
      var parts = node.nodeValue.split(/(\s+)/);
      var frag = document.createDocumentFragment();
      parts.forEach(function (part) {
        if (!part) return;
        if (/^\s+$/.test(part)) {
          frag.appendChild(document.createTextNode(part));
        } else {
          var outer = document.createElement('span');
          outer.className = 'lg-word-wrap';
          var inner = document.createElement('span');
          inner.className = 'lg-word';
          inner.textContent = part;
          outer.appendChild(inner);
          frag.appendChild(outer);
          created.push(inner);
        }
      });
      node.parentNode.replaceChild(frag, node);
    });
    return created;
  }

  function animateWordHeadings() {
    if (!hasGsap) return;
    var selector = isAdmin
      ? '.content-header > h1, .box-header .box-title'
      : 'h1, h2, h3, [class*="LoginFormContainer"] label, [class*="TitledGreyBox"] > div:first-child p';

    document.querySelectorAll(selector).forEach(function (el) {
      if (shouldSkipWordSplit(el)) return;
      if (!isAdmin && el.children.length > 0) return;

      el.dataset.lgSplit = '1';
      var words = splitTextNodesIntoWords(el);
      if (!words.length) return;

      var rect = el.getBoundingClientRect();
      var inView = rect.top < window.innerHeight * 0.96;

      var fromVars = { yPercent: 0, opacity: 1, filter: 'blur(0px)' };
      var toVars = {
        yPercent: 0,
        opacity: 1,
        filter: 'blur(0px)',
        duration: 0.62,
        stagger: 0.032,
        ease: 'power3.out',
        clearProps: 'filter,transform'
      };

      if (inView || !hasST) {
        window.gsap.fromTo(words, fromVars, toVars);
      } else {
        toVars.scrollTrigger = {
          trigger: el,
          start: 'top 95%',
          once: true
        };
        window.gsap.fromTo(words, fromVars, toVars);
      }
    });
  }

  // ===== 6. GSAP Reveal Elemen + Parallax Server List =====
  function animateCardsAndParallax() {
    if (!hasGsap) return;

    // A. Server list cards: Reveal + Sheen + Parallax depth
    var rows = topLevel('[class*="ServerRow"]');
    rows.forEach(function (row, idx) {
      bindServerSheen(row);
      if (row.dataset.lgReveal === '1') return;
      row.dataset.lgReveal = '1';

      var rect = row.getBoundingClientRect();
      var inView = rect.top < window.innerHeight * 0.98;
      var revealFrom = { opacity: 1, scale: 0.98 };
      var revealTo = {
        opacity: 1,
        scale: 1,
        duration: 0.65,
        delay: inView ? Math.min(idx * 0.07, 0.35) : 0,
        ease: 'power3.out',
        clearProps: 'scale'
      };

      if (inView || !hasST) {
        window.gsap.fromTo(row, revealFrom, revealTo);
      } else {
        revealTo.scrollTrigger = { trigger: row, start: 'top 96%', once: true };
        window.gsap.fromTo(row, revealFrom, revealTo);
      }

      if (useParallax) {
        var depth = (idx % 2 === 0 ? 18 : 26);
        window.gsap.fromTo(row,
          { y: depth },
          {
            y: -depth,
            ease: 'none',
            force3D: true,
            scrollTrigger: {
              trigger: row,
              start: 'top bottom',
              end: 'bottom top',
              scrub: 0.55
            }
          }
        );
      }
    });

    // B. Elemen kartu umum (User & Admin)
    var cardSelectors = isAdmin
      ? ['.box', '.alert', '.lg-preview-wrap']
      : ['[class*="StatBlock"]', '[class*="ContentBox"]', '[class*="TitledGreyBox"]', '[data-lg-file-row="1"]', '[class*="LoginFormContainer"] form'];

    cardSelectors.forEach(function (sel) {
      var list = topLevel(sel);
      var isFileRow = sel.indexOf('data-lg-file-row') !== -1;

      list.forEach(function (el, idx) {
        if (el.dataset.lgReveal === '1') return;
        if (el.closest('[class*="ServerRow"]')) return;
        el.dataset.lgReveal = '1';

        var rect = el.getBoundingClientRect();
        var inView = rect.top < window.innerHeight * 0.96;
        var yStart = isFileRow ? 14 : 26;
        var delay = inView ? Math.min(idx * (isFileRow ? 0.02 : 0.06), isFileRow ? 0.25 : 0.3) : 0;

        var fromV = { opacity: 1, y: 0 };
        var toV = {
          opacity: 1,
          y: 0,
          duration: isFileRow ? 0.42 : 0.62,
          delay: delay,
          ease: 'power3.out',
          clearProps: 'transform'
        };

        if (inView || !hasST) {
          window.gsap.fromTo(el, fromV, toV);
        } else {
          toV.scrollTrigger = { trigger: el, start: 'top 95%', once: true };
          window.gsap.fromTo(el, fromV, toV);
        }
      });
    });

    // C. Safety net supaya tidak ada elemen yang nyangkut transparan
    setTimeout(function () {
      document.querySelectorAll('[data-lg-reveal="1"], .lg-word').forEach(function (el) {
        var r = el.getBoundingClientRect();
        if (r.top < window.innerHeight && parseFloat(getComputedStyle(el).opacity) < 0.85) {
          window.gsap.to(el, { opacity: 1, y: 0, yPercent: 0, scale: 1, filter: 'none', duration: 0.28, overwrite: 'auto' });
        }
      });
    }, 950);
  }

  function scanAndAnimate() {
    initOrbParallax();
    animateWordHeadings();
    animateCardsAndParallax();
    if (hasST) {
      window.ScrollTrigger.getAll().forEach(function (st) {
        if (st.trigger && st.trigger !== document.documentElement && !document.body.contains(st.trigger)) {
          st.kill();
        }
      });
      window.ScrollTrigger.refresh();
    }
    if (lenis && lenis.resize) lenis.resize();
  }

  function boot() {
    scanAndAnimate();
    var timer;
    new MutationObserver(function () {
      clearTimeout(timer);
      timer = setTimeout(scanAndAnimate, 120);
    }).observe(document.body, { childList: true, subtree: true });

    window.addEventListener('resize', function () {
      if (hasST) window.ScrollTrigger.refresh();
      if (lenis && lenis.resize) lenis.resize();
    }, { passive: true });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
