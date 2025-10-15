(function(){
  // Attach CSRF token to all fetch requests if needed in the future
  const meta = document.querySelector('meta[name="csrf-token"]');
  const token = meta ? meta.getAttribute('content') : null;
  if (!token) return;
  const originalFetch = window.fetch;
  window.fetch = function(input, init){
    init = init || {};
    init.headers = Object.assign({'X-CSRF-TOKEN': token}, init.headers || {});
    return originalFetch(input, init);
  };
})();

// UI helpers
(function(){
  // Mobile nav toggle
  const toggle = document.querySelector('.nav-toggle');
  const nav = document.getElementById('primary-nav');
  const overlay = document.getElementById('navOverlay');
  if (toggle && nav) {
    toggle.addEventListener('click', function(){
      const isOpen = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      if (overlay) overlay.classList.toggle('show', isOpen);
    });
  }

  // Accordion behavior for FAQ
  document.querySelectorAll('.accordion .item > button').forEach(function(btn){
    btn.addEventListener('click', function(){
      const item = btn.parentElement;
      item.classList.toggle('open');
    });
  });

  // Scroll reveal
  const revealEls = document.querySelectorAll('.reveal');
  if (revealEls.length) {
    const io = new IntersectionObserver((entries)=>{
      entries.forEach((e)=>{ if (e.isIntersecting) { e.target.classList.add('show'); io.unobserve(e.target); } });
    }, { threshold: 0.15 });
    revealEls.forEach((el)=> io.observe(el));
  }

  // Slide-in sequence for services/about cards
  const seq = document.querySelectorAll('.slide-seq');
  if (seq.length) {
    const io2 = new IntersectionObserver((entries)=>{
      entries.forEach((e)=>{
        if (e.isIntersecting) {
          e.target.classList.add('active');
          io2.unobserve(e.target);
        }
      });
    }, { threshold: 0.2 });
    seq.forEach((el)=> io2.observe(el));
  }

  // Animate counters on home stats
  document.querySelectorAll('[data-count-to]').forEach(function(el){
    const target = parseInt(el.getAttribute('data-count-to') || '0', 10);
    if (!target) return;
    const io = new IntersectionObserver((entries)=>{
      entries.forEach((ent)=>{
        if (!ent.isIntersecting) return;
        let cur = 0; const step = Math.max(1, Math.floor(target / 48));
        const tick = setInterval(function(){ cur += step; if (cur >= target) { cur = target; clearInterval(tick); } el.textContent = cur.toString(); }, 25);
        io.unobserve(el);
      });
    }, { threshold: 0.4 });
    io.observe(el);
  });

  // Patients drawer open/close
  const drawer = document.querySelector('.drawer');
  if (drawer) {
    const baseMeta = document.querySelector('meta[name="base-url"]');
    const baseUrl = baseMeta ? baseMeta.getAttribute('content') : '';
    document.addEventListener('click', function(e){
      const openBtn = e.target.closest('[data-open-drawer]');
      const closeBtn = e.target.closest('[data-close-drawer]');
      if (openBtn) {
        drawer.classList.add('open');
        const row = openBtn.closest('tr');
        const idCell = row ? row.querySelector('[data-patient-id]') : null;
        const pid = idCell ? idCell.getAttribute('data-patient-id') : null;
        const c = drawer.querySelector('.drawer-content');
        if (c) { c.textContent = 'Loading…'; }
        if (pid) {
          fetch((baseUrl || '') + '/api/patient_summary.php?patient_id=' + encodeURIComponent(pid))
            .then(r=>r.json()).then(function(d){
              if (!d || !d.ok) return;
              const c = drawer.querySelector('.drawer-content');
              if (!c) return;
              c.innerHTML = '<ul class="mt-1">'
                + '<li><strong>Records:</strong> ' + (d.records_count||0) + '</li>'
                + '<li><strong>Last diagnosis:</strong> ' + ((d.last_record && d.last_record.diagnosis)||'—') + '</li>'
                + '<li><strong>Vitals:</strong> ' + ((d.last_record && d.last_record.vitals)||'—') + '</li>'
                + '<li><strong>Medications:</strong> ' + ((d.last_record && d.last_record.medications)||'—') + '</li>'
                + '<li><strong>Next appointment:</strong> ' + ((d.next_appointment && d.next_appointment.scheduled_at)||'—') + ' ' + ((d.next_appointment && d.next_appointment.status)||'') + '</li>'
                + '</ul>';
            });
        }
        return; // prevent immediate close on outside click handler below
      }
      if (closeBtn || (!e.target.closest('.drawer') && drawer.classList.contains('open'))) {
        if (!e.target.closest('.drawer')) e.preventDefault();
        drawer.classList.remove('open');
      }
    });
  }
  // Auto-dismiss alerts after 4s
  const alerts = document.querySelectorAll('.alert');
  alerts.forEach(function(el){
    setTimeout(function(){ el.style.transition = 'opacity .3s'; el.style.opacity = '0'; setTimeout(function(){ el.remove(); }, 300); }, 4000);
  });

  // Confirm on buttons with data-confirm
  document.addEventListener('click', function(e){
    const btn = e.target.closest('[data-confirm]');
    if (!btn) return;
    const msg = btn.getAttribute('data-confirm') || 'Are you sure?';
    if (!confirm(msg)) {
      e.preventDefault();
    }
  });

  // Copy to clipboard for elements with data-copy
  document.addEventListener('click', function(e){
    const btn = e.target.closest('[data-copy]');
    if (!btn) return;
    const selector = btn.getAttribute('data-copy');
    const input = document.querySelector(selector);
    if (input && input.value) {
      navigator.clipboard.writeText(input.value).then(function(){
        btn.textContent = 'Copied!';
        setTimeout(function(){ btn.textContent = btn.getAttribute('data-label') || 'Copy'; }, 1200);
      });
    }
  });
})();

// Home background slider
(function(){
  const slides = document.querySelectorAll('.bg-slide');
  if (!slides.length) return;
  let i = 0;
  setInterval(function(){
    slides[i].classList.remove('active');
    i = (i + 1) % slides.length;
    slides[i].classList.add('active');
  }, 5000);
})();

// Toasts and scroll-to-top
(function(){
  const toTop = document.createElement('button');
  toTop.id = 'toTop';
  toTop.innerHTML = '▲';
  document.body.appendChild(toTop);
  window.addEventListener('scroll', function(){
    if (window.scrollY > 200) { toTop.classList.add('show'); } else { toTop.classList.remove('show'); }
  });
  toTop.addEventListener('click', function(){ window.scrollTo({ top: 0, behavior: 'smooth' }); });

  window.showToast = function(message, type){
    let c = document.querySelector('.toast-container');
    if (!c) { c = document.createElement('div'); c.className = 'toast-container'; document.body.appendChild(c); }
    const t = document.createElement('div');
    t.className = 'toast ' + (type || 'info');
    t.textContent = message;
    c.appendChild(t);
    setTimeout(function(){ t.style.opacity = '0'; setTimeout(function(){ t.remove(); }, 300); }, 3000);
  };
})();

// Messaging polling (patient and doctor pages)
(function(){
  const baseMeta = document.querySelector('meta[name="base-url"]');
  const baseUrl = baseMeta ? baseMeta.getAttribute('content') : '';
  const convoTable = document.querySelector('[data-convo-peer]');
  if (!convoTable) return;
  const peerId = parseInt(convoTable.getAttribute('data-convo-peer') || '0', 10);
  if (!peerId) return;

  function fetchMessages(){
    fetch((baseUrl||'') + '/api/messages_fetch.php?peer_id=' + encodeURIComponent(peerId))
      .then(r=>r.json()).then(function(d){
        if (!d || !d.ok) return;
        const tbody = convoTable.querySelector('tbody');
        if (!tbody) return;
        const uidMeta = document.querySelector('meta[name="user-id"]');
        const uid = uidMeta ? parseInt(uidMeta.getAttribute('content')||'0',10) : 0;
        tbody.innerHTML = d.messages.map(function(m){
          const safe = m.body.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/\n/g,'<br>');
          const viewBtn = '<button class="btn btn-ghost" data-view-msg="' + m.id + '" type="button">View</button>';
          const rowCls = (!m.read_at && m.sender_id !== uid) ? ' class="msg-unread"' : '';
          return '<tr' + rowCls + '>'
            + '<td>' + m.created_at + '</td>'
            + '<td>' + m.sender_name + '</td>'
            + '<td>' + safe + '</td>'
            + '<td>' + viewBtn + '</td>'
            + '</tr>';
        }).join('');
      });
  }

  fetchMessages();
  setInterval(fetchMessages, 12000);

  // mark as read on focus
  window.addEventListener('focus', function(){
    fetch((baseUrl||'') + '/api/messages_mark_read.php', { method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body: 'peer_id=' + encodeURIComponent(peerId) });
  });

  // View button -> mark read immediately and highlight
  document.addEventListener('click', function(e){
    const btn = e.target.closest('[data-view-msg]');
    if (!btn) return;
    e.preventDefault();
    const mid = btn.getAttribute('data-view-msg');
    const modal = document.getElementById('msgModal');
    const body = document.getElementById('msgBody');
    if (body) body.textContent = 'Loading…';
    if (modal) modal.classList.add('open');
    fetch((baseUrl||'') + '/api/message_get.php?message_id=' + encodeURIComponent(mid))
      .then(r=>r.json()).then(function(d){
        if (!d || !d.ok) return;
        if (body) {
          const m = d.message;
          const safe = (m.body||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/\n/g,'<br>');
          body.innerHTML = '<div class="muted">From: ' + m.sender_name + ' · ' + m.created_at + '</div><div class="mt-1">' + safe + '</div>';
        }
        fetchMessages();
      });
  });

  document.addEventListener('click', function(e){
    const close = e.target.closest('[data-close-modal]');
    if (!close) return;
    const modal = document.getElementById('msgModal');
    if (modal) modal.classList.remove('open');
  });
})();


