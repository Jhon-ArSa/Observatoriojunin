const homeHeader = document.querySelector('.home-page .site-header');

if (homeHeader) {
  const updateHeaderContrast = () => homeHeader.classList.toggle('is-scrolled', window.scrollY > 60);
  window.addEventListener('scroll', updateHeaderContrast, { passive: true });
  updateHeaderContrast();
}
