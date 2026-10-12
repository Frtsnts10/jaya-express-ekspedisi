document.querySelector('[data-burger]')?.addEventListener('click', function () {
  const open = document.querySelector('[data-nav]').classList.toggle('open');
  this.setAttribute('aria-expanded', String(open));
});
