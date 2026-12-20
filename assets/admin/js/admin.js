/**
 * Design Cart Xmas
 * Code: design-cart-xmas
 * Autor: Paweł Nosko — https://www.designcart.pl/pawel-nosko.html
 * Firma: Design Cart — https://www.designcart.pl/
 */

(function () {
  'use strict';

  var cfg = window.dcxAdmin || {};
  var i18n = cfg.i18n || {};

  function applyLang(code) {
    code = String(code);

    document.querySelectorAll('[data-dcx-lang]').forEach(function (btn) {
      btn.classList.toggle('dc-active', String(btn.getAttribute('data-dcx-lang')) === code);
    });

    document.querySelectorAll('.dcx-lang-field').forEach(function (el) {
      if (String(el.getAttribute('data-lang-code')) === code) {
        el.removeAttribute('hidden');
      } else {
        el.setAttribute('hidden', 'hidden');
      }
    });
  }

  function bindLang() {
    document.querySelectorAll('[data-dcx-lang]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        applyLang(btn.getAttribute('data-dcx-lang'));
      });
    });

    var active = document.querySelector('[data-dcx-lang].dc-active');
    if (active) {
      applyLang(active.getAttribute('data-dcx-lang'));
    }
  }

  function updateReferer(tab) {
    var input = document.querySelector('#dcx-settings-form input[name="_wp_http_referer"]');
    var url;

    try {
      url = new URL(window.location.href);
      url.searchParams.set('tab', tab);
    } catch (e) {
      return;
    }

    if (input) {
      input.value = url.pathname + url.search;
    }

    if (window.history && window.history.replaceState) {
      window.history.replaceState(null, '', url.toString());
    }
  }

  function activateTab(id) {
    var form = document.getElementById('dcx-settings-form');
    var panels = document.getElementById('dcx-tab-panels');
    if (!form || !panels || !id) {
      return;
    }

    form.querySelectorAll('.dc-nav [data-dc-tab]').forEach(function (btn) {
      var on = btn.getAttribute('data-dc-tab') === id;
      btn.classList.toggle('dc-active', on);
      btn.classList.toggle('is-active', on);
      btn.setAttribute('aria-selected', on ? 'true' : 'false');
    });

    panels.querySelectorAll('.dc-tab-panel').forEach(function (panel) {
      var on = panel.id === id;
      panel.classList.toggle('dc-active', on);
      panel.classList.toggle('is-active', on);
      if (on) {
        panel.removeAttribute('hidden');
      } else {
        panel.setAttribute('hidden', 'hidden');
      }
    });

    var tab = id.replace(/^tab-/, '');
    updateReferer(tab);

    if (id === 'tab-appearance') {
      window.setTimeout(function () {
        initWidgets(document.getElementById('tab-appearance') || document);
      }, 0);
    }
  }

  function bindTabs() {
    var nav = document.querySelector('#dcx-settings-form .dc-nav.dc-tabs');
    if (!nav || nav._dcxTabsBound) {
      return;
    }
    nav._dcxTabsBound = true;

    nav.addEventListener('click', function (e) {
      var btn = e.target.closest('[data-dc-tab]');
      if (!btn || !nav.contains(btn)) {
        return;
      }
      e.preventDefault();
      activateTab(btn.getAttribute('data-dc-tab'));
    });
  }

  function initWidgets(scope) {
    var root = scope && scope.querySelectorAll ? scope : document;

    if (typeof window.DCColorPicker === 'function') {
      root.querySelectorAll('[data-dc-colorpicker]').forEach(function (el) {
        if (el._dcColorPicker) {
          return;
        }
        try {
          el._dcColorPicker = new window.DCColorPicker(el);
        } catch (e) {}
      });
    }
  }

  function bindCtaAction() {
    var field = document.querySelector('[data-dcx-cta-url-field]');
    if (!field) {
      return;
    }

    function sync() {
      var checked = document.querySelector('[data-dcx-cta-action]:checked');
      if (checked && checked.value === 'url') {
        field.removeAttribute('hidden');
      } else {
        field.setAttribute('hidden', 'hidden');
      }
    }

    document.querySelectorAll('[data-dcx-cta-action]').forEach(function (input) {
      input.addEventListener('change', sync);
    });

    sync();
  }

  function bindStatusToggle() {
    var toggle = document.getElementById('dcx-status-toggle');
    if (!toggle) {
      return;
    }

    var badge = document.getElementById('dcx-status-badge');

    toggle.addEventListener('change', function () {
      var enabled = toggle.checked;
      var body = new URLSearchParams();
      body.append('action', 'dcx_toggle_status');
      body.append('nonce', cfg.nonce || '');
      body.append('enabled', enabled ? '1' : '0');

      toggle.disabled = true;

      fetch(cfg.ajaxUrl || '', {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
        body: body.toString()
      })
        .then(function (response) { return response.json(); })
        .then(function (json) {
          if (!json || !json.success) {
            throw new Error('failed');
          }
          var data = json.data || {};
          if (badge) {
            badge.textContent = data.enabled === '1' ? (data.on || i18n.on || 'ON') : (data.off || i18n.off || 'OFF');
            badge.classList.toggle('is-on', data.enabled === '1');
          }
        })
        .catch(function () {
          toggle.checked = !enabled;
          if (badge) {
            badge.textContent = toggle.checked ? (i18n.on || 'ON') : (i18n.off || 'OFF');
            badge.classList.toggle('is-on', toggle.checked);
          }
          if (i18n.error) {
            window.alert(i18n.error);
          }
        })
        .finally(function () {
          toggle.disabled = false;
        });
    });
  }

  function boot() {
    bindLang();
    bindTabs();
    bindCtaAction();
    bindStatusToggle();
    initWidgets(document);

    if (cfg.activeTab) {
      activateTab('tab-' + cfg.activeTab);
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
