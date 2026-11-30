  </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
  const root = document.documentElement;
  const sidebar = document.getElementById('adminSidebar');
  const toggle = document.getElementById('sidebarToggle');
  const close = document.getElementById('sidebarClose');
  const backdrop = document.getElementById('sidebarBackdrop');
  const mobile = window.matchMedia('(max-width: 991.98px)');
  if (!sidebar || !toggle) return;

  function isOpen() {
    return mobile.matches ? root.classList.contains('sidebar-open') : !root.classList.contains('sidebar-closed');
  }

  function syncSidebar() {
    const open = isOpen();
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Close sidebar' : 'Open sidebar');
    sidebar.setAttribute('aria-hidden', String(!open));
    sidebar.inert = !open;
    document.body.classList.toggle('sidebar-scroll-lock', mobile.matches && open);
  }

  function closeMobileSidebar(restoreFocus = true) {
    if (!mobile.matches) return;
    root.classList.remove('sidebar-open');
    syncSidebar();
    if (restoreFocus) toggle.focus();
  }

  toggle.addEventListener('click', function () {
    if (mobile.matches) {
      root.classList.toggle('sidebar-open');
      syncSidebar();
      if (isOpen() && close) close.focus();
    } else {
      root.classList.toggle('sidebar-closed');
      try {
        localStorage.setItem('sidebar', isOpen() ? 'open' : 'closed');
      } catch (error) { /* Local storage may be disabled. */ }
      syncSidebar();
    }
  });
  if (close) close.addEventListener('click', () => closeMobileSidebar());
  if (backdrop) backdrop.addEventListener('click', () => closeMobileSidebar());
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && mobile.matches && isOpen()) closeMobileSidebar();
  });
  sidebar.querySelectorAll('a').forEach(function (link) {
    link.addEventListener('click', () => closeMobileSidebar(false));
  });
  function onResize() {
    root.classList.remove('sidebar-open');
    syncSidebar();
  }
  if (mobile.addEventListener) mobile.addEventListener('change', onResize);
  else mobile.addListener(onResize);
  syncSidebar();
})();
</script>
</body>
</html>