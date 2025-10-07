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
  if (toggle && nav) {
    toggle.addEventListener('click', function(){
      const isOpen = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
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


