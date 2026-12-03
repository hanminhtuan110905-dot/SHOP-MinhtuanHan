(() => {
  const panel = document.getElementById('catalogFilterPanel');
  const shade = document.getElementById('catalogFilterShade');
  const open = document.getElementById('catalogFilterOpen');
  const close = document.getElementById('catalogFilterClose');
  const sort = document.getElementById('catalogSort');

  const closePanel = () => {
    panel?.classList.remove('open');
    shade?.classList.remove('open');
    panel?.setAttribute('aria-hidden','true');
  };
  open?.addEventListener('click', () => {
    panel?.classList.add('open');
    shade?.classList.add('open');
    panel?.setAttribute('aria-hidden','false');
  });
  close?.addEventListener('click', closePanel);
  shade?.addEventListener('click', closePanel);
  document.addEventListener('keydown', e => { if(e.key === 'Escape') closePanel(); });

  sort?.addEventListener('change', () => {
    const url = new URL(window.location.href);
    url.searchParams.set('sort', sort.value);
    if(!url.searchParams.get('action')) url.searchParams.set('action','catalog');
    window.location.href = url.toString();
  });
})();
  