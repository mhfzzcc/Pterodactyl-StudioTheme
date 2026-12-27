(function () {
  if (window.__LGC_INIT__) return;
  window.__LGC_INIT__ = true;

  var STAT_MAP = {
    'address': 'address',
    'uptime': 'uptime',
    'cpu load': 'cpu',
    'memory': 'memory',
    'disk': 'disk',
    'network (inbound)': 'net-in',
    'network (outbound)': 'net-out'
  };

  function norm(t) {
    return String(t || '').replace(/\s+/g, ' ').trim().toLowerCase();
  }

  function add(el, cls) {
    if (el && el.classList && !el.classList.contains(cls)) {
      el.classList.add(cls);
    }
  }

  function isConsolePage() {
    var p = location.pathname || '';
    return /^\/server\/[^\/]+\/?$/.test(p) || /^\/server\/[^\/]+\/console\/?$/.test(p);
  }

  function tagStatBlocks() {
    var ps = Array.prototype.slice.call(document.querySelectorAll('#app p'));
    var hits = [];
    ps.forEach(function (p) {
      var key = STAT_MAP[norm(p.textContent)];
      if (!key) return;
      if (p.children.length > 0 && norm(p.textContent).length > 25) return;
      hits.push({ el: p, key: key });
    });
    if (hits.length < 4) return;

    var counts = new Map();
    var depths = new Map();
    hits.forEach(function (h) {
      var cur = h.el.parentElement;
      var d = 1;
      while (cur && cur.id !== 'app' && d <= 8) {
        if (!counts.has(cur)) counts.set(cur, new Set());
        counts.get(cur).add(h.key);
        if (!depths.has(cur) || d < depths.get(cur)) depths.set(cur, d);
        cur = cur.parentElement;
        d++;
      }
    });

    var grid = null;
    var bestDepth = Infinity;
    counts.forEach(function (keySet, node) {
      if (keySet.size >= 4) {
        var nd = depths.get(node);
        if (nd < bestDepth) {
          bestDepth = nd;
          grid = node;
        }
      }
    });
    if (!grid) return;

    add(grid, 'lgc-stat-grid');

    Array.prototype.slice.call(grid.children).forEach(function (item) {
      var itemP = Array.prototype.slice.call(item.querySelectorAll('p')).find(function (p) {
        return !!STAT_MAP[norm(p.textContent)];
      });
      if (!itemP) return;
      var key = STAT_MAP[norm(itemP.textContent)];
      add(item, 'lgc-grid-item');
      add(item, 'lgc-key-' + key);

      // Cari kartu visual (aman untuk wrapper CopyOnClick 1 child)
      var card = item;
      if (
        item.children.length === 1 &&
        item.firstElementChild &&
        item.firstElementChild.tagName === 'DIV' &&
        item.firstElementChild.querySelector('svg') &&
        item.firstElementChild.querySelector('p')
      ) {
        card = item.firstElementChild;
      }

      add(card, 'lgc-stat-card');
      add(card, 'lgc-key-' + key);
      add(itemP, 'lgc-stat-label');
      if (itemP.nextElementSibling) {
        add(itemP.nextElementSibling, 'lgc-stat-value');
      }

      // Cari kotak ikon
      var iconBox = Array.prototype.slice.call(card.children).find(function (ch) {
        return ch.tagName === 'DIV' && ch.querySelector('svg') && !ch.querySelector('p');
      });
      if (!iconBox) {
        iconBox = Array.prototype.slice.call(card.querySelectorAll('div')).find(function (dv) {
          return dv.querySelector('svg') && !dv.querySelector('p') && dv.children.length <= 2;
        });
      }
      if (iconBox) add(iconBox, 'lgc-stat-icon');

      // Cari stripe status tipis di kiri kartu
      var bar = Array.prototype.slice.call(card.children).find(function (ch) {
        if (ch.tagName !== 'DIV' || ch === iconBox) return false;
        if (ch.querySelector('svg') || ch.querySelector('p')) return false;
        if (norm(ch.textContent) !== '') return false;
        if (/status_bar/i.test(String(ch.className || ''))) return true;
        var r = ch.getBoundingClientRect();
        return r.width > 0 && r.width <= 12;
      });
      if (bar) add(bar, 'lgc-stat-bar');
    });
  }

  function tagCharts() {
    var canvases = Array.prototype.slice.call(document.querySelectorAll('#app canvas')).filter(function (cv) {
      return !cv.closest('.xterm');
    });
    var cards = [];
    canvases.forEach(function (cv) {
      var cur = cv.parentElement;
      var d = 1;
      while (cur && cur.id !== 'app' && d <= 5) {
        var inner = Array.prototype.slice.call(cur.querySelectorAll('canvas')).filter(function (c) {
          return !c.closest('.xterm');
        });
        if (inner.length > 1) break;
        var hasTitle = Array.prototype.slice.call(cur.querySelectorAll('h1,h2,h3,h4,p,span')).some(function (t) {
          var txt = norm(t.textContent);
          return txt === 'cpu load' || txt === 'memory' || txt === 'network';
        });
        if (hasTitle) {
          add(cur, 'lgc-chart-card');
          cards.push(cur);
          var head = Array.prototype.slice.call(cur.children).find(function (ch) {
            return !ch.contains(cv);
          });
          var body = Array.prototype.slice.call(cur.children).find(function (ch) {
            return ch.contains(cv);
          });
          if (head) {
            add(head, 'lgc-chart-head');
            var tEl = head.querySelector('h1,h2,h3,h4,p,span');
            if (tEl) add(tEl, 'lgc-chart-title');
          }
          if (body) add(body, 'lgc-chart-body');
          break;
        }
        cur = cur.parentElement;
        d++;
      }
    });
    if (cards.length >= 2 && cards[0].parentElement) {
      add(cards[0].parentElement, 'lgc-chart-grid');
    }
  }

  function tagTerminal() {
    var cmdInput = document.querySelector('#app input[placeholder*="command" i]');
    if (cmdInput) {
      add(cmdInput, 'lgc-cmd-input');
      var cmdWrap = cmdInput.parentElement;
      if (cmdWrap && cmdWrap.id !== 'app') {
        add(cmdWrap, 'lgc-cmd-wrap');
        var cmdIcon = Array.prototype.slice.call(cmdWrap.children).find(function (ch) {
          return ch !== cmdInput && (ch.querySelector('svg') || norm(ch.textContent) === '>>' || norm(ch.textContent) === '>');
        });
        if (cmdIcon) add(cmdIcon, 'lgc-cmd-icon');
      }
    }

    var xterm = document.querySelector('#app .xterm');
    if (xterm) {
      var termWrap = xterm.parentElement;
      if (termWrap && termWrap.id !== 'app') add(termWrap, 'lgc-terminal-wrap');
      var cur = termWrap;
      var step = 0;
      while (cur && cur.parentElement && cur.parentElement.id !== 'app' && step < 4) {
        var p = cur.parentElement;
        if (p.querySelector('.lgc-stat-grid') || p.querySelector('.lgc-chart-card')) break;
        if (cmdInput && p.contains(cmdInput)) {
          add(p, 'lgc-console-shell');
          break;
        }
        cur = p;
        step++;
      }
    }
  }

  function tagHeaderAndButtons() {
    var h1 = document.querySelector('#app h1');
    if (h1) add(h1, 'lgc-server-title');

    var pBtns = [];
    Array.prototype.slice.call(document.querySelectorAll('#app button')).forEach(function (b) {
      var txt = norm(b.textContent);
      if (txt === 'start') { add(b, 'lgc-btn-start'); pBtns.push(b); }
      else if (txt === 'restart') { add(b, 'lgc-btn-restart'); pBtns.push(b); }
      else if (txt === 'stop' || txt === 'kill') { add(b, 'lgc-btn-stop'); pBtns.push(b); }
    });
    if (pBtns.length && pBtns[0].parentElement) {
      add(pBtns[0].parentElement, 'lgc-power-group');
    }
  }

  var timer = null;
  function run() {
    if (!isConsolePage()) return;
    tagStatBlocks();
    tagCharts();
    tagTerminal();
    tagHeaderAndButtons();
  }

  function schedule() {
    if (timer) clearTimeout(timer);
    timer = setTimeout(run, 90);
  }

  function boot() {
    run();
    var target = document.getElementById('app') || document.body;
    if (window.MutationObserver && target) {
      new MutationObserver(schedule).observe(target, { childList: true, subtree: true });
    }
    ['pushState', 'replaceState'].forEach(function (m) {
      var orig = history[m];
      if (typeof orig === 'function') {
        history[m] = function () {
          var res = orig.apply(this, arguments);
          schedule();
          setTimeout(run, 350);
          return res;
        };
      }
    });
    window.addEventListener('popstate', schedule);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
