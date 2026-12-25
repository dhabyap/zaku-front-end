try {
  if (localStorage.getItem('zaku_theme') === 'dark') {
    document.documentElement.setAttribute('data-theme', 'dark');
  }
} catch (e) { /* storage unavailable: stay on the light theme */ }
