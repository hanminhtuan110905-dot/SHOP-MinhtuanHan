(() => {
  const header = document.getElementById('siteHeader');
  const menu = document.getElementById('menuPanel');
  const search = document.getElementById('searchPanel');
  const shade = document.getElementById('pageShade');
  const searchInput = document.getElementById('siteSearch');
  const products = [...document.querySelectorAll('[data-product-name]')];
  const noResults = document.getElementById('noResults');

  if (header) {
    const syncHeader = () => header.classList.toggle('is-scrolled', header.classList.contains('static-header') || window.scrollY > 40);
    syncHeader();
    window.addEventListener('scroll', syncHeader, {passive:true});
  }

  function closePanels(){
    if(menu){ menu.classList.remove('open'); menu.setAttribute('aria-hidden','true'); }
    if(search){ search.classList.remove('open'); search.setAttribute('aria-hidden','true'); }
    if(shade) shade.classList.remove('open');
    document.body.classList.remove('panel-open');
  }

  function openPanel(panel){
    if(!panel) return;
    closePanels();
    panel.classList.add('open');
    if(shade) shade.classList.add('open');
    panel.setAttribute('aria-hidden','false');
    document.body.classList.add('panel-open');
    if(panel === search && searchInput) setTimeout(() => searchInput.focus(), 250);
  }

  document.getElementById('menuOpen')?.addEventListener('click', () => openPanel(menu));
  document.getElementById('menuClose')?.addEventListener('click', closePanels);
  document.getElementById('searchOpen')?.addEventListener('click', () => openPanel(search));
  document.getElementById('searchOpenMobile')?.addEventListener('click', () => openPanel(search));
  document.getElementById('searchClose')?.addEventListener('click', closePanels);
  shade?.addEventListener('click', closePanels);
  document.addEventListener('keydown', e => { if(e.key === 'Escape') closePanels(); });
  document.querySelectorAll('.mega-menu a').forEach(a => a.addEventListener('click', closePanels));

  if(searchInput){
    searchInput.addEventListener('input', () => {
      if(!products.length) return;
      const q = searchInput.value.trim().toLocaleLowerCase('vi');
      let visible = 0;
      products.forEach(card => {
        const name = card.dataset.productName || '';
        const show = !q || name.includes(q);
        card.hidden = !show;
        if(show) visible++;
      });
      if(noResults) noResults.classList.toggle('show', visible === 0);
    });
    searchInput.addEventListener('keydown', e => {
      if(e.key === 'Enter'){
        const q = searchInput.value.trim();
        if(q) window.location.href = 'index.php?action=catalog&q=' + encodeURIComponent(q);
      }
    });
  }

  document.querySelectorAll('.wish-button').forEach(btn => btn.addEventListener('click', () => {
    btn.classList.toggle('active');
    btn.textContent = btn.classList.contains('active') ? '♥' : '♡';
  }));
})();
