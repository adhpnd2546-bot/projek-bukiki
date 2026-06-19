/* ============================================================
   PMB BIDAN KLINIK — app.js
   Global JavaScript: dropdown, sidebar, toast, stepper, modal
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {

  // ─── DROPDOWN ────────────────────────────────────────────────
  const avatarBtn     = document.getElementById('avatarBtn');
  const dropdownMenu  = document.getElementById('dropdownMenu');

  if (avatarBtn && dropdownMenu) {
    avatarBtn.addEventListener('click', function (e) {
      e.stopPropagation();
      dropdownMenu.classList.toggle('show');
    });

    document.addEventListener('click', function () {
      dropdownMenu.classList.remove('show');
    });
  }

  // ─── SIDEBAR TOGGLE (MOBILE) ─────────────────────────────────
  const menuToggleBtn = document.getElementById('menuToggleBtn');
  const sidebar       = document.getElementById('sidebar');
  const overlay       = document.getElementById('sidebarOverlay');

  if (menuToggleBtn && sidebar) {
    menuToggleBtn.addEventListener('click', function () {
      sidebar.classList.toggle('open');
      if (overlay) overlay.classList.toggle('show');
    });
  }
  if (overlay) {
    overlay.addEventListener('click', function () {
      sidebar.classList.remove('open');
      overlay.classList.remove('show');
    });
  }

  // ─── ANAMNESA SUBMENU ─────────────────────────────────────────
  window.toggleAnamnesa = function (btn) {
    const menu  = document.getElementById('anamnesa-menu');
    const arrow = document.getElementById('anamnesa-arrow');
    if (menu) {
      menu.classList.toggle('open');
      if (arrow) arrow.style.transform = menu.classList.contains('open') ? 'rotate(180deg)' : '';
    }
  };

  // ─── LOADING BUTTON ───────────────────────────────────────────
  document.querySelectorAll('form').forEach(function (form) {
    form.addEventListener('submit', function () {
      const btn = form.querySelector('button[type="submit"].btn-loading-on-submit');
      if (btn) {
        btn.classList.add('loading');
        btn.disabled = true;
      }
    });
  });

  // ─── SESSION TOAST (dirender dari Blade via data-attribute) ──
  const toastEl = document.getElementById('sessionToast');
  if (toastEl) {
    const msg  = toastEl.dataset.message;
    const type = toastEl.dataset.type || 'success';
    if (msg) showToast(msg, type);
  }

});

// ─── TOAST SYSTEM ─────────────────────────────────────────────
window.showToast = function (msg, type) {
  type = type || 'success';
  const container = document.getElementById('toastContainer');
  if (!container) return;

  const toast = document.createElement('div');
  toast.className = 'toast' + (type === 'error' ? ' toast-err' : '');

  const icon = type === 'error'
    ? '<svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="12" cy="12" r="10" stroke-width="2"/><path d="M12 8v4m0 4h.01" stroke-linecap="round" stroke-width="2"/></svg>'
    : '<svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';

  toast.innerHTML = icon + msg;
  container.appendChild(toast);
  setTimeout(function () { if (toast.parentNode) toast.remove(); }, 3200);
};

// ─── MODAL ────────────────────────────────────────────────────
window.openModal = function (id) {
  const m = document.getElementById(id);
  if (m) m.classList.add('show');
};

window.closeModal = function (id) {
  const target = id ? document.getElementById(id) : document.querySelector('.modal-overlay.show');
  if (target) target.classList.remove('show');
};

// Close on overlay click
document.addEventListener('click', function (e) {
  if (e.target.classList.contains('modal-overlay')) {
    e.target.classList.remove('show');
  }
});

// ─── DELETE MODAL HELPER ──────────────────────────────────────
window.openDeleteModal = function (name, action) {
  const nameEl = document.getElementById('deletePatientName');
  const form   = document.getElementById('deleteForm');
  if (nameEl) nameEl.textContent = name;
  if (form && action) form.action = action;
  openModal('deleteModal');
};

// ─── TABS ─────────────────────────────────────────────────────
window.switchTab = function (btn, tabId) {
  document.querySelectorAll('.tab-btn').forEach(function (b) { b.classList.remove('active'); });
  document.querySelectorAll('.tab-content').forEach(function (t) { t.classList.remove('active'); });
  btn.classList.add('active');
  const tab = document.getElementById(tabId);
  if (tab) tab.classList.add('active');
};

window.nextTab = function () {
  const active = document.querySelector('.tab-btn.active');
  if (!active) return;
  const next = active.nextElementSibling;
  if (next && next.classList.contains('tab-btn')) next.click();
};

window.prevTab = function () {
  const active = document.querySelector('.tab-btn.active');
  if (!active) return;
  const prev = active.previousElementSibling;
  if (prev && prev.classList.contains('tab-btn')) prev.click();
};

// ─── LOGIN PAGE HELPERS ───────────────────────────────────────
window.togglePassword = function () {
  const input = document.getElementById('passwordInput');
  const icon  = document.getElementById('eyeIcon');
  if (!input) return;

  if (input.type === 'password') {
    input.type = 'text';
    icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>';
  } else {
    input.type = 'password';
    icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>';
  }
};

window.handleLoginSubmit = function (e, btn) {
  btn.classList.add('loading');
  btn.disabled = true;
  // Form akan submit normal ke Laravel
};

// ─── COPY ALAMAT (pasien create) ─────────────────────────────
window.copyAlamatKTP = function (checkbox) {
  if (!checkbox.checked) return;
  const tinggal = document.getElementById('alamat_tinggal');
  const ktp     = document.getElementById('alamat_ktp');
  if (tinggal && ktp) {
    ktp.value = tinggal.value;
    showToast('Alamat KTP diisi sama dengan alamat tinggal ✅');
  }
};

// ─── SMOOTH SCROLL ────────────────────────────────────────────
document.documentElement.style.scrollBehavior = 'smooth';

// ─── CARD ENTRANCE ANIMATION ──────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
  const cards = document.querySelectorAll('.card, .stat-card');
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.style.opacity = '1';
          entry.target.style.transform = 'translateY(0)';
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1 });

    cards.forEach(function (card, i) {
      card.style.opacity = '0';
      card.style.transform = 'translateY(12px)';
      card.style.transition = 'opacity 0.4s ease ' + (i * 0.05) + 's, transform 0.4s ease ' + (i * 0.05) + 's';
      observer.observe(card);
    });
  }

  // ─── KEYBOARD SHORTCUT: Ctrl+K for search ──────────────────
  document.addEventListener('keydown', function (e) {
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
      e.preventDefault();
      var searchInput = document.querySelector('.search-input');
      if (searchInput) searchInput.focus();
    }
  });

  // ─── NOTIFICATION BADGE AUTO-UPDATE ────────────────────────
  function updateNotifBadge() {
    var badge = document.getElementById('notifBadge');
    if (!badge) return;
    fetch('/notifications/count', {
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
      if (data.count > 0) {
        badge.style.display = 'flex';
        badge.textContent = data.count > 9 ? '9+' : data.count;
      } else {
        badge.style.display = 'none';
      }
    })
    .catch(function() {});
  }
  updateNotifBadge();
  setInterval(updateNotifBadge, 60000); // Update every 60s

  // ─── NOTIFICATION POPUP PANEL ──────────────────────────────
  window.toggleNotifPanel = function () {
    var panel = document.getElementById('notifPanel');
    if (!panel) return;
    panel.classList.toggle('show');
    if (panel.classList.contains('show')) {
      loadNotifPanel();
    }
  };

  function loadNotifPanel() {
    var body = document.getElementById('notifPanelBody');
    var countEl = document.getElementById('notifPanelCount');
    if (!body) return;

    // Show loading if empty
    if (!body.querySelector('.notif-panel-loading') && !body.querySelector('.notif-panel-item')) {
      body.innerHTML = '<div class="notif-panel-loading"><div class="notif-spinner"></div><span>Memuat notifikasi...</span></div>';
    }

    fetch('/notifications/list', {
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
      if (data.length === 0) {
        body.innerHTML = '<div class="notif-panel-empty">' +
          '<svg width="40" height="40" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>' +
          '<p>Tidak ada notifikasi</p></div>';
        if (countEl) countEl.textContent = '0 notifikasi';
        return;
      }

      var html = '';
      data.forEach(function(n) {
        var iconClass = n.type || '';
        var iconSvg = '';
        if (n.type === 'pasien_baru') {
          iconSvg = '<svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>';
        } else if (n.type === 'belum_periksa') {
          iconSvg = '<svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>';
        } else {
          iconSvg = '<svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>';
        }

        var timeStr = n.time ? timeAgo(n.time) : '';
        html += '<a href="' + n.link + '" class="notif-panel-item">' +
          '<div class="notif-panel-icon ' + iconClass + '">' + iconSvg + '</div>' +
          '<div class="notif-panel-content">' +
            '<div class="notif-panel-title">' + escapeHtml(n.title) + '</div>' +
            '<div class="notif-panel-message">' + escapeHtml(n.message) + '</div>' +
            '<div class="notif-panel-time">' + timeStr + '</div>' +
          '</div></a>';
      });

      body.innerHTML = html;
      if (countEl) countEl.textContent = data.length + ' notifikasi';
    })
    .catch(function() {
      body.innerHTML = '<div class="notif-panel-empty"><p>Gagal memuat notifikasi</p></div>';
    });
  }

  function timeAgo(dateStr) {
    var now = new Date();
    var date = new Date(dateStr);
    var diff = Math.floor((now - date) / 1000);
    if (diff < 60) return 'Baru saja';
    if (diff < 3600) return Math.floor(diff / 60) + ' menit lalu';
    if (diff < 86400) return Math.floor(diff / 3600) + ' jam lalu';
    if (diff < 604800) return Math.floor(diff / 86400) + ' hari lalu';
    return date.toLocaleDateString('id-ID');
  }

  function escapeHtml(text) {
    var div = document.createElement('div');
    div.appendChild(document.createTextNode(text));
    return div.innerHTML;
  }

  // Close notif panel when clicking outside
  document.addEventListener('click', function (e) {
    var panel = document.getElementById('notifPanel');
    var wrapper = document.querySelector('.notif-dropdown-wrapper');
    if (panel && wrapper && !wrapper.contains(e.target)) {
      panel.classList.remove('show');
    }
  });
});