(function () {
  document.addEventListener('DOMContentLoaded', init);

  function init() {
    var markers = document.querySelectorAll('.cfb-screen-marker[data-screen-id]');
    if (!markers.length) return; // no flow on this page, do nothing

    var screens = {};        // screenId -> container element
    var overlayConfig = {};  // screenId -> config read from that screen's <template class="cfb-overlay-config">
    var startId = null;

    markers.forEach(function (marker) {
      var id = marker.getAttribute('data-screen-id');
      var container = marker.closest('.e-con, [data-element_type="container"], .elementor-top-section, .elementor-section') || marker.parentElement;
      container.classList.add('cfb-screen');
      container.setAttribute('data-screen-id', id);
      screens[id] = container;
      if (marker.getAttribute('data-start') === '1' && !startId) startId = id;

      var tpl = marker.nextElementSibling;
      if (tpl && tpl.classList.contains('cfb-overlay-config')) {
        overlayConfig[id] = {
          show: tpl.getAttribute('data-show') === '1',
          overlayBg: tpl.getAttribute('data-overlay-bg'),
          overlayRadius: tpl.getAttribute('data-overlay-radius'),
          checkBg: tpl.getAttribute('data-check-bg'),
          checkColor: tpl.getAttribute('data-check-color'),
          checkSize: tpl.getAttribute('data-check-size'),
          changeText: tpl.getAttribute('data-change-text') || 'Change selection',
          changeBg: tpl.getAttribute('data-change-bg'),
          changeColor: tpl.getAttribute('data-change-color'),
          changeBorder: tpl.getAttribute('data-change-border'),
          changeIconSize: tpl.getAttribute('data-change-icon-size'),
          checkHtml: (tpl.content.querySelector('.cfb-tpl-check') || {}).innerHTML || '&#10003;',
          changeIconHtml: (tpl.content.querySelector('.cfb-tpl-change-icon') || {}).innerHTML || '',
        };
      } else {
        overlayConfig[id] = { show: true, checkHtml: '&#10003;', changeText: 'Change selection', changeIconHtml: '' };
      }
    });
    if (!startId) startId = markers[0].getAttribute('data-screen-id');

    var totalScreens = markers.length;
    var history = [startId];

    Object.keys(screens).forEach(function (id) {
      screens[id].style.display = (id === startId) ? '' : 'none';
    });

    bindEvents();
    updateProgress();

    function collectState() {
      var state = {};
      document.querySelectorAll('[data-cfb-field]').forEach(function (el) {
        var key = el.getAttribute('data-cfb-field');
        var group = el.getAttribute('data-cfb-group');

        if (group === 'checkbox') {
          var checked = Array.prototype.slice
            .call(document.querySelectorAll('[data-cfb-field="' + key + '"][data-cfb-group="checkbox"]:checked'))
            .map(function (c) { return c.value; });
          if (checked.length) state[key] = checked;
          return;
        }
        if (group === 'radio') {
          var sel = document.querySelector('[data-cfb-field="' + key + '"][data-cfb-group="radio"]:checked');
          if (sel) state[key] = sel.value;
          return;
        }
        state[key] = el.value;
      });
      return state;
    }

    function activeScreenId() { return history[history.length - 1]; }

    function markCompleted(id) {
      var el = screens[id];
      var cfg = overlayConfig[id] || { show: true };
      if (!el || !cfg.show || el.querySelector('.cfb-completed-overlay')) return;
      el.classList.add('cfb-screen-completed');
      var overlay = document.createElement('div');
      overlay.className = 'cfb-completed-overlay';
      if (cfg.overlayBg) overlay.style.background = cfg.overlayBg;
      if (cfg.overlayRadius) overlay.style.borderRadius = (isNaN(cfg.overlayRadius) ? cfg.overlayRadius : (cfg.overlayRadius + 'px'));

      var check = document.createElement('span');
      check.className = 'cfb-completed-check';
      check.innerHTML = cfg.checkHtml;
      if (cfg.checkBg) check.style.background = cfg.checkBg;
      if (cfg.checkColor) check.style.color = cfg.checkColor;
      if (cfg.checkSize) { check.style.width = cfg.checkSize + 'px'; check.style.height = cfg.checkSize + 'px'; }

      var btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'cfb-change-btn';
      btn.setAttribute('data-cfb-action', 'change');
      btn.setAttribute('data-cfb-change-target', id);
      btn.innerHTML = (cfg.changeIconHtml || '') + '<span>' + cfg.changeText + '</span>';
      if (cfg.changeBg) btn.style.background = cfg.changeBg;
      if (cfg.changeColor) btn.style.color = cfg.changeColor;
      if (cfg.changeBorder) btn.style.borderColor = cfg.changeBorder;
      if (cfg.changeIconSize) {
        // size any svg inside the button
        Array.prototype.slice.call(btn.querySelectorAll('svg')).forEach(function(s){ s.style.width = cfg.changeIconSize + 'px'; s.style.height = cfg.changeIconSize + 'px'; });
      }

      overlay.appendChild(check);
      overlay.appendChild(btn);
      el.appendChild(overlay);
    }

    function validateScreen(id) {
      var screenId = id || activeScreenId();
      var el = screens[screenId];
      if (!el) return true;
      // hide previous error markers (preserve markup inserted by widgets)
      el.querySelectorAll('.cfb-error-message').forEach(function(m){ m.style.display = 'none'; });
      el.querySelectorAll('[aria-invalid]').forEach(function(f){ f.removeAttribute('aria-invalid'); f.classList && f.classList.remove('cfb-field-invalid'); });

      var fields = el.querySelectorAll('[data-cfb-field]');
      var seen = {};
      var invalidItems = [];
      Array.prototype.forEach.call(fields, function(field) {
        var key = field.getAttribute('data-cfb-field');
        var group = field.getAttribute('data-cfb-group') || '';
        if ((group === 'checkbox' || group === 'radio')) {
          if (seen[key]) return; seen[key] = true;
          var selector = '[data-cfb-field="' + key + '"][data-cfb-group="' + group + '"]';
          var any = el.querySelector(selector + ':checked');
          // respect required attribute on the first element of the group
          var first = el.querySelector(selector);
          if (first && first.hasAttribute('required') && !any) {
            invalidItems.push(first);
          }
        } else {
          if (field.hasAttribute('required')) {
            // use HTML5 validation where available
            if (!field.checkValidity()) invalidItems.push(field);
          }
        }
      });

      if (invalidItems.length) {
        var first = invalidItems[0];
        invalidItems.forEach(function(it){
          it.setAttribute('aria-invalid','true');
          var msg = it.getAttribute('data-cfb-error') || 'This field is required.';
          var err = null;
          // determine visual target (cards use the adjacent .cfb-card-body)
          var visualTarget = it;
          if (it.classList && it.classList.contains('cfb-card-input') && it.nextElementSibling && it.nextElementSibling.classList.contains('cfb-card-body')) {
            visualTarget = it.nextElementSibling;
          }
          // try to reuse an existing error element (inserted by widget render)
          var sibling = visualTarget.nextElementSibling;
          if (sibling && sibling.classList && sibling.classList.contains('cfb-error-message')) {
            err = sibling;
            err.textContent = msg;
            err.style.display = '';
          } else if (it.nextSibling && it.nextSibling.classList && it.nextSibling.classList.contains('cfb-error-message')) {
            err = it.nextSibling; err.textContent = msg; err.style.display = '';
          } else {
            err = document.createElement('div');
            err.className = 'cfb-error-message';
            err.textContent = msg;
            if (visualTarget.nextSibling) visualTarget.parentNode.insertBefore(err, visualTarget.nextSibling); else visualTarget.parentNode.appendChild(err);
          }
          visualTarget.classList.add('cfb-field-invalid');
          var color = it.getAttribute('data-cfb-error-color');
          if (color) {
            try { visualTarget.style.borderColor = color; } catch (e) {}
          }
        });
        // focus first invalid field and scroll into view
        try { first.focus(); first.scrollIntoView({ behavior: 'smooth', block: 'center' }); } catch (e) {}
        return false;
      }
      return true;
    }

    function clearFieldError(el) {
      if (!el) return;
      var field = el;
      var visualTarget = field;
      if (field.classList && field.classList.contains('cfb-card-input') && field.nextElementSibling && field.nextElementSibling.classList.contains('cfb-card-body')) {
        visualTarget = field.nextElementSibling;
      }
      try { field.removeAttribute('aria-invalid'); } catch (e) {}
      try { visualTarget.classList.remove('cfb-field-invalid'); } catch (e) {}
      // remove adjacent error message if present
      var next = visualTarget.nextSibling;
      if (next && next.classList && next.classList.contains('cfb-error-message')) next.remove();
      var fnext = field.nextSibling;
      if (fnext && fnext.classList && fnext.classList.contains('cfb-error-message')) fnext.remove();
    }

    function revealScreen(id) {
      var el = screens[id];
      if (!el) { console.warn('Conditional Flow Builder: no screen found for ID "' + id + '"'); return; }
      if (el.parentNode) el.parentNode.appendChild(el); // keep chronological order among siblings
      el.style.display = '';
      el.classList.remove('cfb-screen-completed');
      var overlay = el.querySelector('.cfb-completed-overlay');
      if (overlay) overlay.remove();
      el.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function goNext(target) {
      if (!target) { console.warn('Conditional Flow Builder: this control has no Target Screen ID set.'); return; }
      if (target === '__submit__') { doSubmit(); return; }
      // validate current screen before advancing
      if (!validateScreen(activeScreenId())) return;
      markCompleted(activeScreenId());
      history.push(target);
      revealScreen(target);
      updateProgress();
    }

    function changeSelection(id) {
      var idx = history.indexOf(id);
      if (idx === -1) return;
      // Clear state for all later screens and hide them
      for (var i = history.length - 1; i > idx; i--) {
        var el = screens[history[i]];
        if (el) {
          // reset any inputs/selects/checkboxes/radios inside the screen
          clearScreenState(el);
          el.style.display = 'none';
          el.classList.remove('cfb-screen-completed');
          var ov = el.querySelector('.cfb-completed-overlay');
          if (ov) ov.remove();
        }
      }
      history = history.slice(0, idx + 1);
      var target = screens[id];
      // reset the clicked screen so previous selection no longer appears
      if (target) {
        target.classList.remove('cfb-screen-completed');
        var overlay = target.querySelector('.cfb-completed-overlay');
        if (overlay) overlay.remove();
        clearScreenState(target);
      }
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      updateProgress();
    }

    function clearScreenState(screenEl) {
      if (!screenEl) return;
      // reset standard inputs
      Array.prototype.slice.call(screenEl.querySelectorAll('input, textarea, select')).forEach(function (f) {
        try {
          var tag = f.tagName.toUpperCase();
          if (f.type === 'checkbox' || f.type === 'radio') {
            f.checked = false;
          } else if (tag === 'SELECT') {
            f.selectedIndex = 0;
          } else {
            if (f.hasAttribute && f.hasAttribute('data-cfb-field')) f.value = '';
          }
        } catch (e) {}
        try { f.removeAttribute('aria-invalid'); } catch (e) {}
        if (f.classList) f.classList.remove('cfb-field-invalid');
        // hide any persistent error message element inserted by widget
        var next = f.nextElementSibling;
        if (next && next.classList && next.classList.contains('cfb-error-message')) next.style.display = 'none';
        // clear inline border color applied by validation
        try { if (f.style) f.style.borderColor = ''; } catch (e) {}
        // handle card body visuals when using .cfb-card-input
        if (f.classList && f.classList.contains('cfb-card-input')) {
          var body = f.nextElementSibling;
          if (body && body.classList && body.classList.contains('cfb-card-body')) {
            body.classList.remove('cfb-field-invalid');
            try { body.style.borderColor = ''; } catch (e) {}
          }
        }
      });
    }

    function doRestart() {
      document.querySelectorAll('input, textarea, select').forEach(function (el) {
        if (el.type === 'checkbox' || el.type === 'radio') el.checked = false;
        else if (el.tagName === 'SELECT') el.selectedIndex = 0;
        else if (el.hasAttribute('data-cfb-field')) el.value = '';
      });
      Object.keys(screens).forEach(function (id) {
        screens[id].style.display = (id === startId) ? '' : 'none';
        screens[id].classList.remove('cfb-screen-completed');
        var ov = screens[id].querySelector('.cfb-completed-overlay');
        if (ov) ov.remove();
      });
      history = [startId];
      updateProgress();
    }

    function doSubmit(redirectTarget) {
      // validate current screen before submitting
      if (!validateScreen(activeScreenId())) return;
      var cur = activeScreenId();
      var state = collectState();
      var body = new URLSearchParams();
      body.append('action', 'cfb_submit');
      body.append('nonce', CFB_DATA.nonce);
      body.append('page_title', document.title);
      body.append('page_url', window.location.href);
      body.append('state', JSON.stringify(state));

      fetch(CFB_DATA.ajaxUrl, { method: 'POST', body: body })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (res.success) {
            if (redirectTarget && screens[redirectTarget]) {
              markCompleted(cur);
              history.push(redirectTarget);
              revealScreen(redirectTarget);
              updateProgress();
            } else {
              markCompleted(cur);
              var done = document.createElement('div');
              done.className = 'cfb-screen active';
              done.innerHTML = '<div class="cfb-done"><h3>Thank you</h3><p>Your submission has been received.</p></div>';
              screens[cur].parentNode.appendChild(done);
              done.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
          } else {
            alert((res.data && res.data.message) || 'Something went wrong.');
          }
        })
        .catch(function () { alert('Network error, please try again.'); });
    }

    function bindEvents() {
      document.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-cfb-action]');
        if (!btn) return;
        var action = btn.getAttribute('data-cfb-action');
        if (action === 'next') goNext(btn.getAttribute('data-cfb-target'));
        else if (action === 'submit') doSubmit(btn.getAttribute('data-cfb-redirect'));
        else if (action === 'restart') doRestart();
        else if (action === 'change') changeSelection(btn.getAttribute('data-cfb-change-target'));
        else if (action === 'previous') { if (history.length > 1) changeSelection(history[history.length - 2]); }
      });

      // clear validation on user input/change and handle auto-advance
      document.addEventListener('input', function (e) {
        var el = e.target;
        if (!el) return;
        if (el.hasAttribute && el.hasAttribute('data-cfb-field')) {
          clearFieldError(el);
        }
      });

      document.addEventListener('change', function (e) {
        var el = e.target;
        if (el && el.hasAttribute && el.hasAttribute('data-cfb-field')) clearFieldError(el);
        if (e.target.getAttribute('data-auto-advance') === '1' && e.target.checked) {
          var target = e.target.getAttribute('data-cfb-target');
          setTimeout(function () { goNext(target); }, 150);
        }
      });
    }

    function updateProgress() {
      document.querySelectorAll('[data-cfb-progress]').forEach(function (el) {
        var step = history.length;
        var pct = Math.min(100, Math.round((step / (totalScreens || 1)) * 100));
        var bar = el.querySelector('.cfb-progress-bar');
        var text = el.querySelector('[data-cfb-progress-text]');
        if (bar) bar.style.width = pct + '%';
        if (text) text.textContent = 'Step ' + step;
      });
    }
  }
})();
