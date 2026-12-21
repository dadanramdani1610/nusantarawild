/* NusantaraWild — Vanilla JS ringan untuk interaksi UI. Tanpa library. */
(() => {
  'use strict';

  const $ = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));
  const on = (el, ev, fn, opts) => el && el.addEventListener(ev, fn, opts);

  // localStorage bisa melempar error (mode privat, dll) — selalu dibungkus
  const store = {
    get(k) { try { return localStorage.getItem(k); } catch (e) { return null; } },
    set(k, v) { try { localStorage.setItem(k, v); } catch (e) { /* abaikan */ } },
  };
  const rupiah = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID');

  /* ---------- Navbar: bayangan saat scroll + menu mobile ---------- */
  const navbar = $('#mainNavbar');
  const scrollTop = $('#scrollTop');
  const onScroll = () => {
    const y = window.scrollY;
    if (navbar) navbar.classList.toggle('shadow-md', y > 30);
    if (scrollTop) {
      scrollTop.classList.toggle('hidden', y <= 240);
      scrollTop.classList.toggle('flex', y > 240);
    }
  };
  on(window, 'scroll', onScroll, { passive: true });
  onScroll();
  on(scrollTop, 'click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

  const navToggle = $('#navToggle');
  const mobileMenu = $('#mobileMenu');
  on(navToggle, 'click', () => {
    const open = mobileMenu.classList.toggle('hidden') === false;
    navToggle.setAttribute('aria-expanded', String(open));
    navToggle.firstElementChild.className = open ? 'bi bi-x-lg' : 'bi bi-list';
  });

  /* ---------- Dropdown akun ---------- */
  $$('[data-dropdown]').forEach((dd) => {
    const menu = $('[data-dropdown-menu]', dd);
    on($('[data-dropdown-toggle]', dd), 'click', (e) => { e.stopPropagation(); menu.classList.toggle('hidden'); });
    on(document, 'click', (e) => { if (!dd.contains(e.target)) menu.classList.add('hidden'); });
    on(document, 'keydown', (e) => { if (e.key === 'Escape') menu.classList.add('hidden'); });
  });

  /* ---------- Muncul halus saat di-scroll ---------- */
  const reveals = $$('.reveal');
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((en) => {
        if (en.isIntersecting) { en.target.classList.add('is-visible'); io.unobserve(en.target); }
      });
    }, { threshold: 0.12 });
    reveals.forEach((el) => io.observe(el));
  } else {
    reveals.forEach((el) => el.classList.add('is-visible'));
  }

  /* ---------- Sapaan sesuai jam ---------- */
  const greeting = $('[data-greeting]');
  if (greeting) {
    const update = () => {
      const h = new Date().getHours();
      const salam = h >= 5 && h < 12 ? 'Selamat Pagi' : h < 15 && h >= 12 ? 'Selamat Siang' : h >= 15 && h < 18 ? 'Selamat Sore' : 'Selamat Malam';
      greeting.textContent = `${salam}, ${greeting.dataset.user || 'Wisatawan'}!`;
    };
    update();
    setInterval(update, 60000);
  }

  /* ---------- Persetujuan cookie + hitung kunjungan ---------- */
  const consent = $('#cookieConsent');
  if (consent && !store.get('nw_cookie')) {
    let visits = parseInt(store.get('nw_visits') || '0', 10);
    let counted = false;
    try { counted = sessionStorage.getItem('nw_counted') === '1'; } catch (e) { /* abaikan */ }
    if (!counted) {
      visits += 1;
      store.set('nw_visits', String(visits));
      try { sessionStorage.setItem('nw_counted', '1'); } catch (e) { /* abaikan */ }
    }
    $('#visitBadge').textContent = visits <= 1
      ? 'Selamat datang! Ini kunjungan pertama Anda.'
      : `Selamat kembali! Ini kunjungan ke-${visits} Anda.`;
    consent.classList.remove('hidden');
    consent.classList.add('flex');
    $$('[data-cookie]', consent).forEach((btn) => on(btn, 'click', () => {
      store.set('nw_cookie', btn.dataset.cookie);
      consent.classList.add('hidden');
      consent.classList.remove('flex');
    }));
  }

  /* ---------- Toast flash ---------- */
  $$('[data-toast]').forEach((t) => {
    const close = () => { t.style.opacity = '0'; t.style.transform = 'translateY(-8px)'; setTimeout(() => t.parentElement && t.parentElement.remove(), 300); };
    on($('[data-toast-close]', t), 'click', close);
    setTimeout(close, 5000);
  });

  /* ---------- Booking: ringkasan & total real-time ---------- */
  const formBooking = $('#formBooking');
  const dataEl = $('#dataDestinasi');
  if (formBooking && dataEl) {
    let data = {};
    try { data = JSON.parse(dataEl.textContent); } catch (e) { /* abaikan */ }
    const sel = $('#id_destinasi');
    const qty = $('#jumlahOrang');
    const out = {
      foto: $('#sumFoto'), nama: $('#sumNama'), lokasi: $('#sumLokasi'),
      harga: $('#sumHarga'), jumlah: $('#sumJumlah'), total: $('#sumTotal'),
    };
    const refresh = () => {
      const d = data[sel.value];
      const n = Math.min(50, Math.max(1, parseInt(qty.value, 10) || 1));
      out.jumlah.textContent = n;
      if (!d) {
        out.nama.textContent = 'Belum memilih destinasi';
        out.lokasi.textContent = '-';
        out.harga.textContent = '-';
        out.total.textContent = 'Rp 0';
        return;
      }
      out.foto.src = d.foto;
      out.nama.textContent = d.nama;
      out.lokasi.textContent = d.lokasi;
      out.harga.textContent = rupiah(d.harga);
      out.total.textContent = rupiah(d.harga * n);
    };
    on(sel, 'change', refresh);
    on(qty, 'input', refresh);
    refresh();
  }

  /* ---------- Dialog konfirmasi hapus ---------- */
  const dialog = $('#confirmDialog');
  let pendingForm = null;
  $$('form[data-confirm]').forEach((form) => on(form, 'submit', (e) => {
    e.preventDefault();
    if (!dialog || typeof dialog.showModal !== 'function') {
      if (window.confirm(form.dataset.confirm)) form.submit();
      return;
    }
    pendingForm = form;
    $('#confirmText').textContent = form.dataset.confirm;
    dialog.showModal();
  }));
  if (dialog) {
    on($('[data-confirm-cancel]', dialog), 'click', () => { pendingForm = null; dialog.close(); });
    on($('[data-confirm-ok]', dialog), 'click', () => { const f = pendingForm; dialog.close(); if (f) f.submit(); });
    on(dialog, 'click', (e) => { if (e.target === dialog) dialog.close(); });
  }

  /* ---------- Pratinjau gambar sebelum upload ---------- */
  $$('input[type="file"][data-preview]').forEach((input) => on(input, 'change', () => {
    const img = $(input.dataset.preview);
    const file = input.files && input.files[0];
    if (!img || !file) return;
    img.src = URL.createObjectURL(file);
    img.classList.remove('hidden');
  }));

  /* ---------- Filter cepat tabel ---------- */
  $$('[data-table-filter]').forEach((input) => on(input, 'input', () => {
    const q = input.value.trim().toLowerCase();
    $$('tbody tr', $(input.dataset.tableFilter)).forEach((tr) => {
      tr.hidden = q !== '' && !tr.textContent.toLowerCase().includes(q);
    });
  }));

  /* ---------- Tampilkan / sembunyikan password ---------- */
  $$('[data-toggle-password]').forEach((btn) => on(btn, 'click', () => {
    const input = $(btn.dataset.togglePassword);
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    btn.firstElementChild.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
  }));

  /* ---------- Cetak ---------- */
  $$('[data-print]').forEach((btn) => on(btn, 'click', () => window.print()));

  /* ---------- Sidebar admin (mobile) ---------- */
  const sidebar = $('#sidebar');
  const backdrop = $('#sidebarBackdrop');
  const setSidebar = (open) => {
    if (!sidebar) return;
    sidebar.classList.toggle('-translate-x-full', !open);
    backdrop.classList.toggle('hidden', !open);
  };
  on($('#sidebarToggle'), 'click', () => setSidebar(sidebar.classList.contains('-translate-x-full')));
  on(backdrop, 'click', () => setSidebar(false));

  /* ---------- Cegah klik ganda saat submit ---------- */
  $$('form:not([data-confirm])').forEach((form) => on(form, 'submit', () => {
    setTimeout(() => $$('button:not([type="button"])', form).forEach((b) => { b.disabled = true; b.classList.add('opacity-60'); }), 0);
  }));
})();
