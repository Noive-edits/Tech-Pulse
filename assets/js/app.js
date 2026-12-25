/* TechPulse - interactivity (vanilla JavaScript, no extra libraries) */
(() => {
  'use strict';

  const $  = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const store = {
    get(k) { try { return localStorage.getItem(k); } catch (e) { return null; } },
    set(k, v) { try { localStorage.setItem(k, v); } catch (e) { /* ignore */ } }
  };

  /* ---------- Toasts ---------- */
  function toast(message, type = 'success') {
    const box = $('#toastBox');
    if (!box || !window.bootstrap) return;
    const icons = { success: 'check-circle-fill', danger: 'x-octagon-fill', warning: 'exclamation-triangle-fill', info: 'info-circle-fill' };
    const el = document.createElement('div');
    el.className = `toast align-items-center text-bg-${type} border-0`;
    el.setAttribute('role', 'alert');
    el.innerHTML = `<div class="d-flex"><div class="toast-body"><i class="bi bi-${icons[type] || icons.info} me-2"></i><span></span></div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button></div>`;
    $('span', el).textContent = message;          // textContent = safe
    box.appendChild(el);
    const t = new bootstrap.Toast(el, { delay: 3500 });
    el.addEventListener('hidden.bs.toast', () => el.remove());
    t.show();
  }
  window.tpToast = toast;

  // Messages sent from PHP (after add / delete / login ...)
  try {
    const data = JSON.parse($('#flash-data')?.dataset.flash || '[]');
    data.forEach(([type, msg]) => toast(msg, type));
  } catch (e) { /* ignore */ }

  /* ---------- Theme (dark / light) ---------- */
  const root = document.documentElement;
  const themeIcon = () => {
    const i = $('#themeToggle i');
    if (i) i.className = root.getAttribute('data-bs-theme') === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
  };
  themeIcon();
  $('#themeToggle')?.addEventListener('click', () => {
    const next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
    root.setAttribute('data-bs-theme', next);
    store.set('tp-theme', next);
    themeIcon();
  });

  /* ---------- Navbar shadow, back-to-top, reading progress ---------- */
  const nav = $('.app-nav'), toTop = $('#toTop'), bar = $('#progress');
  const onScroll = () => {
    const y = window.scrollY;
    nav?.classList.toggle('scrolled', y > 10);
    toTop?.classList.toggle('show', y > 400);
    if (bar && $('#article')) {
      const h = document.documentElement.scrollHeight - window.innerHeight;
      bar.style.width = (h > 0 ? Math.min(100, (y / h) * 100) : 0) + '%';
    }
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
  toTop?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

  /* ---------- Scroll reveal ---------- */
  const reveals = $$('.reveal');
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((en) => { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
    }, { threshold: 0.08 });
    reveals.forEach((el, i) => { el.style.transitionDelay = (i % 6) * 70 + 'ms'; io.observe(el); });
  } else {
    reveals.forEach((el) => el.classList.add('in'));
  }

  /* ---------- Count-up numbers + animated bars ---------- */
  $$('[data-count]').forEach((el) => {
    const target = parseInt(el.dataset.count, 10) || 0;
    const start = performance.now(), dur = 900;
    const tick = (now) => {
      const p = Math.min(1, (now - start) / dur);
      el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
      if (p < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  });
  setTimeout(() => $$('.bar-fill').forEach((b) => { b.style.width = b.dataset.width + '%'; }), 150);

  /* ---------- Homepage: live search, category chips, sorting ---------- */
  const grid = $('#postGrid');
  if (grid) {
    const items = $$('.post-item', grid);
    const q = $('#search'), clear = $('#clearSearch'), sort = $('#sort');
    const count = $('#count'), empty = $('#empty');
    let cat = 'all';

    const run = () => {
      const term = q.value.trim().toLowerCase();
      let n = 0;
      items.forEach((it) => {
        const ok = (cat === 'all' || it.dataset.cat === cat) && (!term || it.dataset.text.includes(term));
        it.hidden = !ok;
        if (ok) { n++; it.classList.add('in'); }
      });
      count.textContent = n + (n === 1 ? ' article' : ' articles');
      empty.hidden = n !== 0;
      clear.style.display = term ? 'inline-block' : 'none';
    };
    const order = () => {
      const by = sort.value;
      [...items].sort((a, b) =>
        by === 'oldest' ? a.dataset.date - b.dataset.date :
        by === 'az'     ? a.dataset.title.localeCompare(b.dataset.title) :
                          b.dataset.date - a.dataset.date
      ).forEach((it) => grid.appendChild(it));
    };

    q.addEventListener('input', run);
    clear.addEventListener('click', () => { q.value = ''; run(); q.focus(); });
    sort.addEventListener('change', order);
    $$('.chip').forEach((c) => c.addEventListener('click', () => {
      $$('.chip').forEach((x) => x.classList.remove('active'));
      c.classList.add('active');
      cat = c.dataset.cat;
      run();
    }));
    $('#resetFilters')?.addEventListener('click', () => {
      q.value = ''; cat = 'all';
      $$('.chip').forEach((x) => x.classList.toggle('active', x.dataset.cat === 'all'));
      run();
    });
    document.addEventListener('keydown', (e) => {          // press "/" to search
      if (e.key === '/' && !/INPUT|TEXTAREA|SELECT/.test(document.activeElement.tagName)) { e.preventDefault(); q.focus(); }
    });
    run();
  }

  /* ---------- Post page: copy link + font size ---------- */
  $('#copyLink')?.addEventListener('click', async () => {
    try { await navigator.clipboard.writeText(location.href); toast('Link copied to clipboard', 'success'); }
    catch (e) { toast('Could not copy the link', 'danger'); }
  });
  const content = $('.post-content');
  if (content) {
    let size = parseFloat(store.get('tp-font')) || 1.1;
    const setSize = (s) => { size = Math.max(0.9, Math.min(1.6, s)); content.style.fontSize = size + 'rem'; store.set('tp-font', size); };
    setSize(size);
    $('#fontUp')?.addEventListener('click', () => setSize(size + 0.1));
    $('#fontDown')?.addEventListener('click', () => setSize(size - 0.1));
  }

  /* ---------- Admin: add-post live preview + counters ---------- */
  const title = $('#title'), body = $('#content');
  if (title && body && $('#pvTitle')) {
    const cat = $('#category'), status = $('#status');
    const sync = () => {
      $('#pvTitle').textContent = title.value.trim() || 'Your title appears here';
      $('#pvBody').textContent  = body.value.trim()  || 'Start typing the content and watch the preview update live.';
      const opt = cat.options[cat.selectedIndex];
      $('#pvCat').textContent = opt && opt.value ? opt.text : 'Category';
      const draft = status.value === 'draft';
      $('#pvStatus').textContent = draft ? 'Draft' : 'Published';
      $('#pvStatus').className = 'badge ' + (draft ? 'text-bg-secondary' : 'text-bg-success');
      $('#titleCount').textContent = title.value.length;
      const words = body.value.trim() ? body.value.trim().split(/\s+/).length : 0;
      $('#contentCount').textContent = words + ' words · ' + Math.max(1, Math.ceil(words / 200)) + ' min read';
    };
    [title, body, cat, status].forEach((el) => el.addEventListener('input', sync));
    sync();
  }

  /* ---------- Admin tables: live filter ---------- */
  $$('[data-filter]').forEach((input) => {
    const table = $(input.dataset.filter);
    const select = input.dataset.status ? $(input.dataset.status) : null;
    const none = input.dataset.none ? $(input.dataset.none) : null;
    if (!table) return;
    const rows = $$('tbody tr', table);
    const run = () => {
      const term = input.value.trim().toLowerCase(), st = select ? select.value : '';
      let n = 0;
      rows.forEach((r) => {
        const ok = (!term || r.textContent.toLowerCase().includes(term)) && (!st || r.dataset.status === st);
        r.hidden = !ok; if (ok) n++;
      });
      if (none) none.hidden = n !== 0;
    };
    input.addEventListener('input', run);
    select?.addEventListener('change', run);
  });

  /* ---------- Delete modal (fills the form with the clicked post) ---------- */
  $('#deleteModal')?.addEventListener('show.bs.modal', (ev) => {
    const btn = ev.relatedTarget;
    $('#delId').value = btn.dataset.id;
    $('#delTitle').textContent = btn.dataset.title;
  });

  /* ---------- Category modals (rename / delete) ---------- */
  const editCat = $('#editCatModal');
  editCat?.addEventListener('show.bs.modal', (ev) => {
    $('#editCatId').value = ev.relatedTarget.dataset.id;
    $('#editCatName').value = ev.relatedTarget.dataset.name;
    $('#editCatForm').classList.remove('was-validated');
  });
  editCat?.addEventListener('shown.bs.modal', () => $('#editCatName').select());
  $('#deleteCatModal')?.addEventListener('show.bs.modal', (ev) => {
    const d = ev.relatedTarget.dataset, n = parseInt(d.count, 10) || 0;
    $('#delCatId').value = d.id;
    $('#delCatName').textContent = d.name;
    $('#delCatCount').textContent = n;
    $('#delCatWarn').hidden = n === 0;
  });

  /* ---------- Form validation + loading button ---------- */
  $$('form.needs-validation').forEach((form) => {
    form.addEventListener('submit', (ev) => {
      if (!form.checkValidity()) {
        ev.preventDefault(); ev.stopPropagation();
        form.classList.add('was-validated');
        $(':invalid', form)?.focus();
        return;
      }
      const btn = $('button[type=submit]', form);
      if (btn) { btn.disabled = true; btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving...'; }
    });
  });

  /* ---------- Show / hide password ---------- */
  $('#togglePw')?.addEventListener('click', () => {
    const pw = $('#password'), show = pw.type === 'password';
    pw.type = show ? 'text' : 'password';
    $('#togglePw i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
  });
})();
