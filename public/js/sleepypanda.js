(function(){
  const body = document.body;
  const toggle = document.getElementById('spToggleSidebar');
  const overlay = document.getElementById('spOverlay');
  const mqMobile = window.matchMedia('(max-width: 992px)');

  function openMobileSidebar(){
    body.classList.add('sidebar-open');
    body.classList.add('no-scroll');
  }

  function closeMobileSidebar(){
    body.classList.remove('sidebar-open');
    body.classList.remove('no-scroll');
  }

  function isMobile(){
    return mqMobile.matches;
  }

  function applySavedSidebarState(){
    // Mobile uses "sidebar-open" offcanvas.
    if (isMobile()) {
      body.classList.remove('sidebar-collapsed');
      closeMobileSidebar();
      return;
    }

    // Desktop can remember collapsed state.
    try {
      const saved = localStorage.getItem('sp_sidebar_collapsed');
      if (saved === '1') {
        body.classList.add('sidebar-collapsed');
      }
    } catch (e) {
      // ignore
    }
    closeMobileSidebar();
  }

  function toggleSidebar(){
    if (isMobile()) {
      if (body.classList.contains('sidebar-open')) {
        closeMobileSidebar();
      } else {
        openMobileSidebar();
      }
      return;
    }

    body.classList.toggle('sidebar-collapsed');
    try {
      localStorage.setItem('sp_sidebar_collapsed', body.classList.contains('sidebar-collapsed') ? '1' : '0');
    } catch (e) {
      // ignore
    }
  }

  if (toggle) {
    toggle.addEventListener('click', toggleSidebar);
  }

  if (overlay) {
    overlay.addEventListener('click', closeMobileSidebar);
  }

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      closeMobileSidebar();
    }
  });

  // When resizing between mobile/desktop, normalize classes.
  if (mqMobile && mqMobile.addEventListener) {
    mqMobile.addEventListener('change', applySavedSidebarState);
  }
  applySavedSidebarState();

  // Trigger page enter animation (CSS)
  window.requestAnimationFrame(() => {
    body.classList.add('sp-loaded');
  });

  // Register form live validation (button disabled when invalid)
  const regForm = document.getElementById('registerForm');
  if (regForm) {
    const emailInput = document.getElementById('reg_username');
    const passInput  = document.getElementById('reg_password');
    const btn        = document.getElementById('reg_submit');
    const msg        = document.getElementById('reg_msg');

    function isValidEmail(email){
      if(!email) return false;
      const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if(!re.test(email)) return false;

      // block EXACT domain ganteng.com (test case)
      const parts = email.toLowerCase().split('@');
      const domain = parts.length > 1 ? parts[1] : '';
      return domain !== 'ganteng.com';
    }

    function validate(){
      const emailOk = isValidEmail(emailInput.value.trim());
      const passOk  = (passInput.value || '').length >= 8;

      if(emailOk && passOk){
        btn.disabled = false;
        if(msg){ msg.textContent = ''; }
      } else {
        btn.disabled = true;
        if(msg){ msg.textContent = 'username/password incorrect'; }
      }
    }

    emailInput.addEventListener('input', validate);
    passInput.addEventListener('input', validate);
    validate();
  }

  // Login page: forgot password bottom sheet (overlaps login like the example)
  const forgotToggle   = document.getElementById('spForgotToggle');
  const forgotClose    = document.getElementById('spForgotClose');
  const forgotPanel    = document.getElementById('spForgotPanel');
  const forgotBackdrop = document.getElementById('spForgotBackdrop');
  const authScreen     = document.getElementById('spAuthScreen');
  if (forgotToggle && forgotPanel) {
    function setOpen(open){
      const isOpen = !!open;
      forgotPanel.classList.toggle('open', isOpen);
      forgotPanel.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
      if (forgotBackdrop) forgotBackdrop.classList.toggle('open', isOpen);
      if (authScreen) authScreen.classList.toggle('sp-sheet-open', isOpen);
    }

    forgotToggle.addEventListener('click', (e) => {
      e.preventDefault();
      setOpen(!forgotPanel.classList.contains('open'));
    });

    if (forgotClose) {
      forgotClose.addEventListener('click', () => setOpen(false));
    }

    if (forgotBackdrop) {
      forgotBackdrop.addEventListener('click', () => setOpen(false));
    }

    // ESC closes the sheet
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && forgotPanel.classList.contains('open')) {
        setOpen(false);
      }
    });

    // If the server opened the panel (e.g. /forgot-password), also enable backdrop.
    if (forgotPanel.classList.contains('open')) {
      setOpen(true);
    }
  }
})();