// Loaded from a file (not inline) so it also runs under the production CSP,
// which has no 'unsafe-inline'. Content is only hidden for reveal when JS runs.
document.documentElement.classList.add('js');

document.addEventListener('DOMContentLoaded', () => {
  // Reveal on scroll
  const items = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('in');
        observer.unobserve(entry.target);
      });
    }, { threshold: 0.05 });
    items.forEach((el) => observer.observe(el));
  } else {
    items.forEach((el) => el.classList.add('in'));
  }

  // Mobile menu
  const toggle = document.querySelector('.nav-toggle');
  const links = document.getElementById('nav-links');
  const setMenu = (open) => {
    links.classList.toggle('open', open);
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
    toggle.textContent = open ? '✕' : '☰';
  };
  toggle.addEventListener('click', () => setMenu(!links.classList.contains('open')));
  links.addEventListener('click', (e) => { if (e.target.closest('a')) setMenu(false); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') setMenu(false); });

  // Public stats: tiles stay hidden unless the API returns a real number
  fetch(`${document.body.dataset.apiBase}/v1/stats/public`)
    .then((res) => (res.ok ? res.json() : Promise.reject(new Error(`HTTP ${res.status}`))))
    .then(({ data }) => {
      document.querySelectorAll('[data-stat]').forEach((el) => {
        const value = data?.[el.dataset.stat];
        if (typeof value !== 'number') return;
        el.textContent = value.toLocaleString('id-ID');
        el.parentElement.hidden = false;
      });
    })
    .catch((err) => console.warn('Stats load failed:', err));
});
