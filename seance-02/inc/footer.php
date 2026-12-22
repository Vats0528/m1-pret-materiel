<footer class="container mt-5 border-top pt-3 text-center text-muted">
    <small>© 2026 ITUniversity</small>
  </footer>
  <script>
  const toggleBtn = document.getElementById('theme-toggle');
  const html = document.documentElement;

  if (html.getAttribute('data-bs-theme') === 'dark') {
    toggleBtn.textContent = 'Mode clair';
  }

  toggleBtn.addEventListener('click', () => {
    const current = html.getAttribute('data-bs-theme');
    const next = current === 'dark' ? 'light' : 'dark';
    html.setAttribute('data-bs-theme', next);
    toggleBtn.textContent = next === 'dark' ? 'Mode clair' : 'Mode sombre';
  });
</script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>