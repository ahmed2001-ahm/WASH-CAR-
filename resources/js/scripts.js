/* ============================================================
   WASHCAR — scripts.js
   Covers: header scroll, nav toggle, modal overlay (login.blade),
   auth tab switching, slideshow, pack management (ajouter),
   gallery preview, profile toggle, lavage panel, logout modal
============================================================ */

/* ── Header scroll shadow ─────────────────────────────── */
(function () {
  const header = document.getElementById('header') || document.querySelector('header');
  if (!header) return;
  const onScroll = () => header.classList.toggle('scrolled', window.scrollY > 10);
  window.addEventListener('scroll', onScroll, { passive: true });
})();

/* ── Mobile nav toggle ────────────────────────────────── */
(function () {
  const toggle = document.getElementById('navToggle');
  const links  = document.getElementById('navLinks');
  if (!toggle || !links) return;
  toggle.addEventListener('click', () => {
    links.classList.toggle('open');
    toggle.setAttribute('aria-expanded', links.classList.contains('open'));
  });
  // Close on outside click
  document.addEventListener('click', (e) => {
    if (!toggle.contains(e.target) && !links.contains(e.target)) {
      links.classList.remove('open');
    }
  });
})();

/* ── Background slideshow (login.blade / home.blade) ─────
   Works with both .lp-hero-slide and .background-slide     */
(function () {
  const slides = document.querySelectorAll('.lp-hero-slide, .background-slide');
  if (!slides.length) return;
  let current = 0;
  const tick = () => {
    slides[current].classList.remove('active');
    current = (current + 1) % slides.length;
    slides[current].classList.add('active');
  };
  setInterval(tick, 3500);
})();

/* ── Auth panel (login.blade floating panel) ──────────── */
function openAuthPanel(tab) {
  const panel = document.getElementById('authPanel');
  if (!panel) return;
  panel.classList.add('open');
  if (tab) switchTab(tab);
}
function closeAuthPanel() {
  const panel = document.getElementById('authPanel');
  if (panel) panel.classList.remove('open');
}

/* Header login / register buttons */
(function () {
  const loginBtn    = document.getElementById('loginBtn');
  const registerBtn = document.querySelector('.btn-header-register');
  if (loginBtn)    loginBtn.addEventListener('click',    () => openAuthPanel('login'));
  if (registerBtn) registerBtn.addEventListener('click', (e) => { e.preventDefault(); openAuthPanel('register'); });
})();

/* ── Tab switch (login ↔ register) ───────────────────── */
function switchTab(tab) {
  /* login.blade panel version */
  const loginForm    = document.getElementById('loginForm');
  const registerForm = document.getElementById('registerForm');
  const tabLogin     = document.getElementById('tabLogin');
  const tabRegister  = document.getElementById('tabRegister');

  /* modal version (auth-tab class) */
  const authTabs   = document.querySelectorAll('.auth-tab');
  const modalTabs  = document.querySelectorAll('.modal-tab');

  if (loginForm && registerForm) {
    if (tab === 'login') {
      loginForm.style.display    = 'flex';
      registerForm.style.display = 'none';
    } else {
      loginForm.style.display    = 'none';
      registerForm.style.display = 'flex';
    }
  }

  /* Handle lp-tab variant */
  if (tabLogin && tabRegister) {
    tabLogin.classList.toggle('active',    tab === 'login');
    tabRegister.classList.toggle('active', tab === 'register');
  }

  /* Handle auth-tab / modal-tab variants */
  const allTabs = [...authTabs, ...modalTabs];
  allTabs.forEach((t, i) => {
    t.classList.toggle('active', (tab === 'login' && i % 2 === 0) || (tab === 'register' && i % 2 === 1));
  });

  /* Register / login panel visibility (modal-overlay version) */
  const loginPanel    = document.querySelector('.login-panel');
  const registerPanel = document.querySelector('.register-panel');
  if (loginPanel && registerPanel) {
    loginPanel.classList.toggle('hidden',  tab !== 'login');
    registerPanel.classList.toggle('active', tab === 'register');
  }
}

/* ── Modal overlay (login.blade floating auth card) ────── */
function openAuthModal(tab) {
  /* login.blade uses the panel, not the modal overlay */
  openAuthPanel(tab || 'login');

  /* Fallback: classic #authModal (home.blade) */
  const authModal = document.getElementById('authModal');
  if (authModal) {
    authModal.style.display = 'flex';
    if (tab) switchTab(tab);
  }

  /* modal-overlay variant */
  const overlay = document.querySelector('.modal-overlay');
  if (overlay) overlay.classList.add('active');
}

(function () {
  const closeModal = document.getElementById('closeAuthModal');
  const overlay    = document.querySelector('.modal-overlay');
  const modalClose = document.querySelector('.modal-close');

  if (closeModal) {
    closeModal.addEventListener('click', () => {
      const m = document.getElementById('authModal');
      if (m) m.style.display = 'none';
    });
  }
  if (overlay) {
    if (modalClose) modalClose.addEventListener('click', () => overlay.classList.remove('active'));
    overlay.addEventListener('click', (e) => {
      if (e.target === overlay) overlay.classList.remove('active');
    });
  }
  window.addEventListener('click', (e) => {
    const authModal = document.getElementById('authModal');
    if (authModal && e.target === authModal) authModal.style.display = 'none';
  });

  /* Auto-open if Laravel returned errors */
  const errorBag = document.querySelector('.lp-alert-error, .alert-error');
  if (errorBag) {
    const hasRegisterError = !!document.querySelector('[name="name"], [name="role"]');
    openAuthPanel(hasRegisterError ? 'register' : 'login');
  }
})();

/* ── Password toggle ──────────────────────────────────── */
function togglePwd(inputOrId, btn) {
  const input = typeof inputOrId === 'string'
    ? document.getElementById(inputOrId)
    : inputOrId;
  if (!input) return;
  const isPassword = input.type === 'password';
  input.type = isPassword ? 'text' : 'password';
  const icon = btn.querySelector('i');
  if (icon) {
    icon.className = isPassword ? 'fas fa-eye-slash' : 'fas fa-eye';
  }
}
/* Also wires .pass-toggle buttons */
(function () {
  document.querySelectorAll('.pass-toggle').forEach(btn => {
    btn.addEventListener('click', () => {
      const wrap  = btn.closest('.pass-wrap');
      const input = wrap && wrap.querySelector('input');
      if (input) togglePwd(input, btn);
    });
  });
})();

/* ── Reservation modal (lavage-details / local / mobile) ─ */
function openModal(lavageId, packs) {
  /* lavage-local / lavage-mobile: called with (id, packs) */
  if (lavageId !== undefined) {
    const idInput = document.getElementById('modalLavageId');
    if (idInput) idInput.value = lavageId;

    const select = document.getElementById('modalPacks');
    if (select && packs) {
      select.innerHTML = '<option value="" disabled selected>— Choisir un pack —</option>';
      packs.forEach(pack => {
        const opt       = document.createElement('option');
        opt.value       = pack.id;
        opt.textContent = `${pack.name} — ${pack.price} DH`;
        select.appendChild(opt);
      });
    }
    const modal = document.getElementById('reservationModal');
    if (modal) modal.style.display = 'flex';
  } else {
    /* lavage-details: simple toggle */
    const modal = document.getElementById('modal');
    if (modal) modal.style.display = 'flex';
  }
}

function closeModal() {
  ['modal', 'reservationModal'].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.style.display = 'none';
  });
}

/* Close on backdrop click */
(function () {
  ['modal', 'reservationModal'].forEach(id => {
    const el = document.getElementById(id);
    if (!el) return;
    el.addEventListener('click', (e) => { if (e.target === el) closeModal(); });
  });
})();

/* ── Logout modal (dashboard-lavage + ajouter) ───────── */
function openLogoutModal()  {
  const m = document.getElementById('logoutModal');
  if (m) m.style.display = 'flex';
}
function closeLogoutModal() {
  const m = document.getElementById('logoutModal');
  if (m) m.style.display = 'none';
}
function confirmLogout()    {
  const f = document.getElementById('logoutForm');
  if (f) f.submit();
}

/* ── Dynamic pack rows (ajouter.blade) ───────────────── */
function addPack() {
  const container = document.getElementById('packs');
  if (!container) return;
  const div = document.createElement('div');
  div.classList.add('pack-card');
  div.innerHTML = `
    <input type="text"   name="pack_name[]"  placeholder="Nom du pack">
    <input type="number" name="pack_price[]" placeholder="Prix (DH)" min="0">
    <textarea name="pack_desc[]" placeholder="Description"></textarea>
    <button type="button" class="btn-danger" onclick="this.parentElement.remove()">
      <i class="fas fa-trash"></i> Supprimer
    </button>
  `;
  container.appendChild(div);
}

/* ── Gallery preview (ajouter.blade) ─────────────────── */
(function () {
  const galleryInput = document.getElementById('galleryInput');
  const preview      = document.getElementById('galleryPreview');
  if (!galleryInput || !preview) return;

  galleryInput.addEventListener('change', function (e) {
    Array.from(e.target.files).forEach(file => {
      const img   = document.createElement('img');
      img.src     = URL.createObjectURL(file);
      img.title   = 'Cliquer pour retirer';
      img.onclick = function () { this.remove(); };
      preview.appendChild(img);
    });
    this.value = ''; // reset so same file can be re-added
  });
})();

/* ── Profile toggle (profil.blade) ───────────────────── */
function toggleProfile() {
  const view = document.getElementById('profileView');
  const edit = document.getElementById('profileEdit');
  if (view) view.classList.toggle('hidden');
  if (edit) edit.classList.toggle('hidden');
}

/* ── Lavage edit panel (profil.blade) ────────────────── */
function openPanel(id, name, type, tel, loc) {
  const set = (elId, val) => { const el = document.getElementById(elId); if (el) el.value = val; };
  set('panelId',   id);
  set('panelName', name);
  set('panelType', type);
  set('panelTel',  tel);
  set('panelLoc',  loc);
  const panel = document.getElementById('lavagePanel');
  if (panel) panel.classList.add('active');
}

function closePanel() {
  const panel = document.getElementById('lavagePanel');
  if (panel) panel.classList.remove('active');
}

/* Close panel on backdrop (ESC key) */
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape') {
    closePanel();
    closeModal();
    closeLogoutModal();
    closeAuthPanel();
  }
});

/* ── Smooth scroll for anchor links ──────────────────── */
document.querySelectorAll('a[href^="#"]').forEach(a => {
  a.addEventListener('click', (e) => {
    const target = document.querySelector(a.getAttribute('href'));
    if (target) {
      e.preventDefault();
      const offset = parseInt(getComputedStyle(document.documentElement).getPropertyValue('--nav-h')) || 64;
      window.scrollTo({ top: target.offsetTop - offset, behavior: 'smooth' });
    }
  });
});