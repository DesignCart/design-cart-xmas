/**
 * Design Cart Xmas
 * Code: design-cart-xmas
 * Autor: Paweł Nosko — https://www.designcart.pl/pawel-nosko.html
 * Firma: Design Cart — https://www.designcart.pl/
 */
/**
 * Design Cart Xmas — storefront scene & interactions
 */
(function () {
  'use strict';

  function esc(value) {
    return String(value == null ? '' : value)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function buildRoot(cfg) {
    var texts = cfg.texts || {};
    var general = cfg.general || {};
    var ctaText = String(texts.cta_text || '');
    var ctaUrl = String(texts.cta_url || '');
    var ctaAction = String(cfg.cta_action || 'close');
    var ctaAlign = (cfg.appearance && cfg.appearance.cta && cfg.appearance.cta.align) ? String(cfg.appearance.cta.align) : 'center';
    var closeLabel = String(cfg.close_label || 'Close');

    var html = '';
    html += '<div class="dc-xmas__ov" data-dc-xmas-overlay role="dialog" aria-modal="true" aria-labelledby="dc-xmas-title" aria-hidden="true">';
    html += '<div class="dc-xmas__card">';
    html += '<div class="dc-xmas__scene" data-dc-xmas-scene></div>';
    html += '<canvas class="dc-xmas__snow" data-dc-xmas-snow></canvas>';
    html += '<div class="dc-xmas__content">';

    if (String(texts.kicker || '').trim() !== '') {
      html += '<p class="dc-xmas__kicker">' + esc(texts.kicker) + '</p>';
    }

    html += '<h1 class="dc-xmas__title" id="dc-xmas-title">' + esc(texts.title || '') + '</h1>';

    if (String(texts.text || '').trim() !== '') {
      html += '<div class="dc-xmas__wrap" data-dc-xmas-wrap>';
      html += '<div class="dc-xmas__plate"><p>' + esc(texts.text).replace(/\n/g, '<br>') + '</p></div>';
      html += '</div>';
    }

    if (ctaText.trim() !== '') {
      var cls = 'dc-xmas__cta dc-xmas__cta--' + esc(ctaAlign);

      if (ctaAction === 'url' && ctaUrl.trim() !== '') {
        html += '<a class="' + cls + '" href="' + esc(ctaUrl) + '">' + esc(ctaText) + '</a>';
      } else {
        html += '<button type="button" class="' + cls + '" data-dc-xmas-cta-close>' + esc(ctaText) + '</button>';
      }
    }

    html += '</div>';
    html += '<button type="button" class="dc-xmas__close" data-dc-xmas-close aria-label="' + esc(closeLabel) + '"></button>';
    html += '</div>';
    html += '</div>';

    var root = document.createElement('div');
    root.className = 'dc-xmas';
    root.id = 'dc-xmas';
    root.setAttribute('data-dc-xmas', '');
    if (cfg.css_vars) {
      root.setAttribute('style', cfg.css_vars);
    }
    root.innerHTML = html;
    root._dcXmasConfig = {
      frequency: general.frequency || 'once',
      delay: parseInt(general.delay, 10) || 0,
      seenKey: cfg.seen_key || 'dc_xmas_seen'
    };

    document.body.appendChild(root);

    return root;
  }

  function init(root) {
    if (!root || root._dcXmasReady) {
      return;
    }
    root._dcXmasReady = true;

    var cfgNode = root.querySelector('.dc-xmas__config');
    var cfg = {};

    if (cfgNode) {
      try {
        cfg = JSON.parse(cfgNode.textContent || '{}') || {};
      } catch (e) {
        cfg = {};
      }
    } else if (root._dcXmasConfig) {
      cfg = root._dcXmasConfig;
    } else if (window.dcXmasConfig && window.dcXmasConfig.general) {
      cfg = {
        frequency: window.dcXmasConfig.general.frequency,
        delay: window.dcXmasConfig.general.delay,
        seenKey: window.dcXmasConfig.seen_key || 'dc_xmas_seen'
      };
    }

    var seenKey = String(cfg.seenKey || 'dc_xmas_seen');
    var frequency = String(cfg.frequency || 'once');
    var delay = Math.max(0, parseInt(cfg.delay, 10) || 0);

    if (frequency === 'once' && hasSeen(seenKey)) {
      return;
    }

    var ov = root.querySelector('[data-dc-xmas-overlay]');
    var scene = root.querySelector('[data-dc-xmas-scene]');
    var cv = root.querySelector('[data-dc-xmas-snow]');
    var wrap = root.querySelector('[data-dc-xmas-wrap]');
    var closeBtn = root.querySelector('[data-dc-xmas-close]');

    if (!ov || !scene || !cv) {
      return;
    }

    var ctx = cv.getContext('2d');
    var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var layers = [];
    var tx = 0;
    var ty = 0;
    var cx = 0;
    var cy = 0;
    var last = 0;
    var run = false;
    var W = 0;
    var H = 0;
    var flakes = [];

    buildScene(scene);
    layers = Array.prototype.slice.call(root.querySelectorAll('[data-dc-xmas-d]'));

    function esc(value) {
      return String(value == null ? '' : value);
    }

    function hasSeen(key) {
      try {
        if (window.localStorage && window.localStorage.getItem(key) === '1') {
          return true;
        }
      } catch (e) {}

      try {
        return document.cookie.indexOf(key + '=1') !== -1;
      } catch (e) {}

      return false;
    }

    function markSeen(key) {
      try {
        if (window.localStorage) {
          window.localStorage.setItem(key, '1');
        }
      } catch (e) {}

      try {
        document.cookie = key + '=1; path=/; max-age=31536000; SameSite=Lax';
      } catch (e) {}
    }

    function size() {
      W = cv.width = cv.clientWidth || 1;
      H = cv.height = cv.clientHeight || 1;
      flakes = [];

      for (var i = 0; i < 110; i++) {
        flakes.push({
          x: Math.random() * W,
          y: Math.random() * H,
          z: 0.3 + Math.random() * 1.2,
          p: Math.random() * 6
        });
      }
    }

    function snow(t) {
      ctx.clearRect(0, 0, W, H);
      ctx.fillStyle = '#fff';

      for (var i = 0; i < flakes.length; i++) {
        var f = flakes[i];
        f.y += f.z * (reduced ? 0.2 : 1);
        f.x += Math.sin(t / 900 + f.p) * 0.35;

        if (f.y > H + 12) {
          f.y = -12;
          f.x = Math.random() * W;
        }

        var x = ((f.x - cx * f.z * 40) % W + W) % W;
        var s = 1.5 + f.z * 3;

        ctx.save();
        ctx.translate(x, f.y);
        ctx.rotate(0.785 + t / 1800 * f.z + f.p);
        ctx.globalAlpha = 0.45 + f.z * 0.3;
        ctx.fillRect(-s, -s, s * 2, s * 2);
        ctx.restore();
      }
    }

    function loop(t) {
      if (!run) {
        return;
      }

      if (t - last > 2500 && !reduced) {
        tx = Math.sin(t / 2600) * 0.8;
        ty = Math.cos(t / 3400) * 0.35;
      }

      cx += (tx - cx) * 0.06;
      cy += (ty - cy) * 0.06;

      for (var i = 0; i < layers.length; i++) {
        var e = layers[i];
        var d = parseFloat(e.getAttribute('data-dc-xmas-d')) || 0;
        e.style.transform = 'translate3d(' + (-cx * 26 * d) + 'px,' + (-cy * 14 * d) + 'px,0)';
      }

      if (wrap) {
        wrap.style.transform = 'rotateY(' + (cx * 5) + 'deg) rotateX(' + (-cy * 5) + 'deg)';
      }

      snow(t);
      window.requestAnimationFrame(loop);
    }

    function openCard() {
      if (root.classList.contains('is-open')) {
        return;
      }

      root.classList.add('is-open');
      ov.setAttribute('aria-hidden', 'false');
      markSeen(seenKey);
      size();
      run = true;
      window.requestAnimationFrame(loop);

      if (closeBtn) {
        try {
          closeBtn.focus({ preventScroll: true });
        } catch (e) {
          closeBtn.focus();
        }
      }
    }

    function closeCard() {
      if (!root.classList.contains('is-open')) {
        return;
      }

      root.classList.remove('is-open');
      ov.setAttribute('aria-hidden', 'true');
      run = false;
    }

    if (closeBtn) {
      closeBtn.addEventListener('click', closeCard);
    }

    root.querySelectorAll('[data-dc-xmas-cta-close]').forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        closeCard();
      });
    });

    ov.addEventListener('click', function (e) {
      if (e.target === ov) {
        closeCard();
      }
    });

    document.addEventListener('keydown', function (e) {
      if ((e.key === 'Escape' || e.keyCode === 27) && root.classList.contains('is-open')) {
        closeCard();
      }
    });

    ov.addEventListener('pointermove', function (e) {
      tx = (e.clientX / window.innerWidth - 0.5) * 2;
      ty = (e.clientY / window.innerHeight - 0.5) * 2;
      last = window.performance && window.performance.now ? window.performance.now() : Date.now();
    });

    window.addEventListener('deviceorientation', function (e) {
      if (e.gamma == null) {
        return;
      }

      tx = Math.max(-1, Math.min(1, e.gamma / 25));
      ty = Math.max(-1, Math.min(1, (e.beta - 45) / 25));
      last = window.performance && window.performance.now ? window.performance.now() : Date.now();
    });

    window.addEventListener('resize', function () {
      if (run) {
        size();
      }
    });

    window.setTimeout(openCard, delay);
  }

  /* ── Scena origami (przeniesiona z projektu christmast-card) ── */
  function buildScene(scene) {
    var P = function (pts, f, x) {
      return '<polygon points="' + pts + '" fill="' + f + '"' + (x ? ' ' + x : '') + '/>';
    };
    var dm = function (x, y, s, f) {
      return P((x) + ',' + (y - s) + ' ' + (x + s * 0.7) + ',' + y + ' ' + x + ',' + (y + s) + ' ' + (x - s * 0.7) + ',' + y, f);
    };
    var pals = [['#34a86a', '#25864f', '#18623b'], ['#2c9a8a', '#217b6f', '#175a52']];

    function tree(cx, by, w, h, n, d, pi) {
      pi = pi || 0;
      var pal = pals[pi];
      var L = pal[0], M = pal[1], D = pal[2];
      var th = h * 0.1, F = h - th, ht = F / (1 + (n - 1) * 0.55), st = ht * 0.55;
      var cols = ['#ffd45c', '#ff5a6e', '#fff'];
      var s = '<g class="dc-xmas__pop" style="--d:' + d + 's">';

      s += P((cx - w * 0.06) + ',' + by + ' ' + (cx - w * 0.06) + ',' + (by - th * 1.5) + ' ' + cx + ',' + (by - th * 1.5) + ' ' + cx + ',' + by, '#8b5a33');
      s += P(cx + ',' + by + ' ' + cx + ',' + (by - th * 1.5) + ' ' + (cx + w * 0.06) + ',' + (by - th * 1.5) + ' ' + (cx + w * 0.06) + ',' + by, '#6b4023');

      var ap = [cx, by];

      for (var i = 0; i < n; i++) {
        var bot = by - th - i * st;
        var top = bot - ht;
        var wi = w * (1 - 0.62 * i / n);
        var l = cx - wi / 2, r = cx + wi / 2, f = 0.36, y = top + ht * f;

        s += P(cx + ',' + top + ' ' + l + ',' + bot + ' ' + (cx - wi * 0.06) + ',' + bot, L)
          + P(cx + ',' + top + ' ' + (cx - wi * 0.06) + ',' + bot + ' ' + (cx + wi * 0.16) + ',' + bot, M)
          + P(cx + ',' + top + ' ' + (cx + wi * 0.16) + ',' + bot + ' ' + r + ',' + bot, D);
        s += P(cx + ',' + top + ' ' + (cx - wi / 2 * f) + ',' + y + ' ' + cx + ',' + (y + ht * 0.05), '#fff')
          + P(cx + ',' + top + ' ' + cx + ',' + (y + ht * 0.05) + ' ' + (cx + wi / 2 * f) + ',' + y, '#dbe6f2');

        if (i < n - 1) {
          s += dm(cx + (i % 2 ? -1 : 1) * wi * 0.2, bot - ht * 0.16, 9 + w * 0.012, cols[(i + pi) % 3]);
        }

        ap = [cx, top];
      }

      var a = ap[0], b = ap[1], k = w * 0.07;
      s += P(a + ',' + (b - k * 2.2) + ' ' + (a + k * 0.55) + ',' + (b - k * 0.55) + ' ' + (a + k * 2.2) + ',' + b + ' ' + (a + k * 0.55) + ',' + (b + k * 0.55) + ' ' + a + ',' + (b + k * 2.2) + ' ' + (a - k * 0.55) + ',' + (b + k * 0.55) + ' ' + (a - k * 2.2) + ',' + b + ' ' + (a - k * 0.55) + ',' + (b - k * 0.55), '#ffd45c');
      s += P((cx - w * 0.46) + ',' + (by + 22) + ' ' + (cx - w * 0.1) + ',' + (by - 14) + ' ' + cx + ',' + (by - 14) + ' ' + cx + ',' + (by + 22), '#fff')
        + P(cx + ',' + (by + 22) + ' ' + cx + ',' + (by - 14) + ' ' + (cx + w * 0.1) + ',' + (by - 14) + ' ' + (cx + w * 0.46) + ',' + (by + 22), '#e4d3d9');

      return s + '</g>';
    }

    function gift(x, w, h, c, r, d) {
      var y = 885, bh = h * 0.78, lh = h * 0.22, t = y - bh, rw = w * 0.16, m = x + w / 2, bw = w * 0.22, cy = t - lh, k = '#000', v = '#fff';

      return '<g class="dc-xmas__drop" style="--d:' + d + 's">'
        + P(x + ',' + t + ' ' + m + ',' + t + ' ' + m + ',' + y + ' ' + x + ',' + y, c)
        + P(m + ',' + t + ' ' + (x + w) + ',' + t + ' ' + (x + w) + ',' + y + ' ' + m + ',' + y, c)
        + P(m + ',' + t + ' ' + (x + w) + ',' + t + ' ' + (x + w) + ',' + y + ' ' + m + ',' + y, k, 'opacity=".2"')
        + P(x + ',' + t + ' ' + m + ',' + t + ' ' + x + ',' + y, v, 'opacity=".14"')
        + P((m - rw / 2) + ',' + t + ' ' + (m + rw / 2) + ',' + t + ' ' + (m + rw / 2) + ',' + y + ' ' + (m - rw / 2) + ',' + y, r)
        + P(m + ',' + t + ' ' + (m + rw / 2) + ',' + t + ' ' + (m + rw / 2) + ',' + y + ' ' + m + ',' + y, k, 'opacity=".18"')
        + P((x - w * 0.05) + ',' + cy + ' ' + (x + w * 1.05) + ',' + cy + ' ' + (x + w * 1.05) + ',' + t + ' ' + (x - w * 0.05) + ',' + t, c)
        + P((x - w * 0.05) + ',' + cy + ' ' + m + ',' + cy + ' ' + m + ',' + t + ' ' + (x - w * 0.05) + ',' + t, v, 'opacity=".2"')
        + P(m + ',' + cy + ' ' + (x + w * 1.05) + ',' + cy + ' ' + (x + w * 1.05) + ',' + t + ' ' + m + ',' + t, k, 'opacity=".12"')
        + P((m - rw / 2) + ',' + cy + ' ' + (m + rw / 2) + ',' + cy + ' ' + (m + rw / 2) + ',' + t + ' ' + (m - rw / 2) + ',' + t, r)
        + P(m + ',' + cy + ' ' + (m - bw * 1.2) + ',' + (cy - bw) + ' ' + (m - bw * 1.5) + ',' + (cy + bw * 0.1), r)
        + P(m + ',' + cy + ' ' + (m - bw * 0.9) + ',' + (cy - bw * 0.6) + ' ' + (m - bw * 1.1) + ',' + cy, k, 'opacity=".18"')
        + P(m + ',' + cy + ' ' + (m + bw * 1.2) + ',' + (cy - bw) + ' ' + (m + bw * 1.5) + ',' + (cy + bw * 0.1), r)
        + P(m + ',' + cy + ' ' + (m + bw * 0.9) + ',' + (cy - bw * 0.6) + ' ' + (m + bw * 1.1) + ',' + cy, k, 'opacity=".25"')
        + P(m + ',' + (cy - bw * 0.4) + ' ' + (m + bw * 0.35) + ',' + cy + ' ' + m + ',' + (cy + bw * 0.3) + ' ' + (m - bw * 0.35) + ',' + cy, r)
        + P(m + ',' + (cy - bw * 0.4) + ' ' + (m + bw * 0.35) + ',' + cy + ' ' + m + ',' + (cy + bw * 0.3) + ' ' + (m - bw * 0.35) + ',' + cy, k, 'opacity=".15"')
        + '</g>';
    }

    /* Tło: złożony czerwony papier + gwiazdki */
    var bg = '<rect width="1600" height="900" fill="#b8142b"/>'
      + P('0,0 760,0 0,520', '#c4182f')
      + P('760,0 1600,0 1600,430', '#a60f26')
      + P('0,520 540,330 0,900', '#ab1128')
      + P('1600,430 1000,900 1600,900', '#c01a31')
      + P('540,330 1000,900 0,900', '#b31329', 'opacity=".6"')
      + P('760,0 1600,430 1100,260', '#bd162d')
      + '<defs><radialGradient id="dcxGrad"><stop offset="0" stop-color="#fff" stop-opacity=".22"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></radialGradient></defs>'
      + '<circle cx="800" cy="380" r="640" fill="url(#dcxGrad)"/>';

    for (var i = 0; i < 18; i++) {
      var x = (i * 173 + 90) % 1500 + 50;
      var y = (i * 97 + 40) % 420 + 30;
      var s = 5 + (i % 3) * 3;
      bg += '<polygon class="dc-xmas__tw" style="animation-delay:' + ((i * 0.37) % 3) + 's" fill="#ffe9b0" points="'
        + x + ',' + (y - s * 2) + ' ' + (x + s * 0.5) + ',' + (y - s * 0.5) + ' ' + (x + s * 2) + ',' + y + ' '
        + (x + s * 0.5) + ',' + (y + s * 0.5) + ' ' + x + ',' + (y + s * 2) + ' ' + (x - s * 0.5) + ',' + (y + s * 0.5) + ' '
        + (x - s * 2) + ',' + y + ' ' + (x - s * 0.5) + ',' + (y - s * 0.5) + '"/>';
    }

    /* Dalekie góry z papieru */
    var hills = P('0,700 400,640 800,690 1200,650 1600,690 1600,900 0,900', '#ecdde1');
    var hillsData = [[200, 430, 260], [520, 500, 230], [1050, 470, 280], [1400, 420, 250]];

    hillsData.forEach(function (row) {
      var hx = row[0], hy = row[1], hw = row[2];
      hills += P(hx + ',' + hy + ' ' + (hx - hw) + ',700 ' + (hx + hw * 0.05) + ',700', '#f7eaec')
        + P(hx + ',' + hy + ' ' + (hx + hw * 0.05) + ',700 ' + (hx + hw) + ',700', '#e2c8cf');
    });

    /* Renifer (low-poly), patrzy w lewo */
    var deer = '<g transform="translate(1075,455) scale(1.1)"><g class="dc-xmas__rise">'
      + '<path d="M84 44 L90 16 L108 2 M90 16 L80 0 M99 9 L120 12 M70 38 L64 14 L48 6" stroke="#7a4a22" stroke-width="5" fill="none" stroke-linecap="square"/>'
      + P('188,150 208,155 212,238 202,238', '#a85a28')
      + P('160,150 178,154 176,238 166,238', '#a85a28')
      + P('122,158 140,158 136,238 126,238', '#b8662f')
      + P('96,156 114,160 110,238 100,238', '#d58a4c')
      + P('222,128 242,116 232,146', '#fff')
      + P('86,110 200,100 226,128 210,166 100,172 78,140', '#c9763a')
      + P('86,110 200,100 226,128 150,134', '#e8a263')
      + P('78,140 100,172 120,150', '#f4dcc0')
      + P('84,112 126,104 102,54 70,62', '#d68b4d')
      + P('102,54 126,104 112,96', '#b8662f')
      + P('72,92 118,88 124,104 76,108', '#f4efe6')
      + P('86,90 96,89 100,107 90,108', '#c8102e')
      + P('108,88 116,87 120,105 112,106', '#c8102e')
      + P('102,52 72,40 88,82', '#e8a263')
      + P('72,40 34,78 46,88 88,82', '#c9763a')
      + P('92,44 112,28 106,54', '#b8662f')
      + '<circle class="dc-xmas__nose" cx="38" cy="83" r="15" fill="#ff2a45" opacity=".4"/>'
      + '<circle cx="38" cy="83" r="7" fill="#ff2a45"/>'
      + '<circle cx="76" cy="58" r="3" fill="#2b1810"/>'
      + '</g></g>';

    var mid = tree(190, 745, 170, 330, 5, 0.35, 1) + tree(340, 745, 130, 250, 4, 0.5, 0) + tree(1360, 745, 170, 340, 5, 0.4, 1);
    var ground = P('0,760 300,735 600,775 900,745 1200,705 1600,735 1600,900 0,900', '#f3e6e9')
      + P('0,760 300,735 380,900 0,900', '#fff')
      + P('300,735 600,775 380,900', '#e6d3d9')
      + P('600,775 900,745 1000,900 380,900', '#f9f1f3')
      + P('900,745 1200,705 1260,900 1000,900', '#fff')
      + P('1200,705 1600,735 1600,900 1260,900', '#e9d6dc');
    var front = tree(110, 835, 300, 700, 6, 0.1, 0) + tree(335, 855, 190, 430, 5, 0.25, 1) + tree(1500, 835, 310, 720, 6, 0.2, 1) + tree(1290, 855, 190, 430, 5, 0.3, 0);
    var gifts = gift(430, 90, 82, '#4aa8c9', '#fff3dc', 1.0)
      + gift(530, 130, 112, '#f3c64a', '#d6254a', 1.1)
      + gift(670, 170, 152, '#2f8f6b', '#f4e9d3', 1.2)
      + gift(855, 120, 100, '#f7f1e6', '#c8102e', 1.3)
      + gift(985, 150, 132, '#3f7fd0', '#f5c84b', 1.4)
      + gift(1145, 95, 86, '#e8788a', '#fff3dc', 1.5);

    var svg = function (inner) {
      return '<svg viewBox="0 0 1600 900" preserveAspectRatio="xMidYMax slice">' + inner + '</svg>';
    };

    var layers = [
      [0.15, bg],
      [0.35, hills],
      [0.6, deer],
      [0.85, mid],
      [1, ground],
      [1.45, front],
      [1.8, gifts]
    ];

    scene.innerHTML = layers.map(function (row) {
      return '<div class="dc-xmas__layer" data-dc-xmas-d="' + row[0] + '">' + svg(row[1]) + '</div>';
    }).join('');
  }

  function initAll(scope) {
    var doc = scope || document;
    var roots = doc.querySelectorAll('[data-dc-xmas]');

    if (roots.length) {
      roots.forEach(init);
      return;
    }

    if (scope && scope !== document) {
      return;
    }

    if (!window.dcXmasConfig || !window.dcXmasConfig.general || !document.body) {
      return;
    }

    init(buildRoot(window.dcXmasConfig));
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () { initAll(document); });
  } else {
    initAll(document);
  }

  window.addEventListener('load', function () {
    if (document.querySelector('[data-dc-xmas]') || !document.body) {
      return;
    }
    if (window.dcXmasConfig && window.dcXmasConfig.general) {
      init(buildRoot(window.dcXmasConfig));
    }
  });
})();
