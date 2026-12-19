(() => {
  const grid = document.getElementById('savedGrid');
  const status = document.getElementById('savedStatus');
  const notice = document.getElementById('savedNotice');
  const prefix = 'mth-wish-';
  let timer;
  let revision = 0;

  function notify(message) {
    clearTimeout(timer);
    notice.textContent = message;
    timer = setTimeout(() => { notice.textContent = ''; }, 2400);
  }

  function paint(ids) {
    document.querySelector('.saved-link')?.classList.toggle('has-items', ids.size > 0);
    document.querySelectorAll('[data-wish]').forEach(button => {
      const active = ids.has(button.dataset.wish);
      button.classList.toggle('active', active);
      button.setAttribute('aria-pressed', String(active));
      (button.querySelector('span') || button).textContent = active ? '♥' : '♡';
      const label = button.querySelector('[data-wish-label]');
      if (label) label.textContent = active ? 'Đã thêm vào yêu thích' : 'Thêm vào yêu thích';
    });
  }

  async function refresh() {
    const request = ++revision;
    let ids;
    try {
      ids = Object.keys(localStorage)
        .filter(key => /^mth-wish-[1-9][0-9]{0,9}$/.test(key) && localStorage.getItem(key) === '1')
        .map(key => key.slice(prefix.length));
    } catch {
      if (grid) status.textContent = 'Cho phép lưu dữ liệu trên trình duyệt để xem mục yêu thích.';
      return;
    }
    const saved = new Set(ids);
    paint(saved);
    if (!grid) return;

    status.textContent = 'Đang tải sản phẩm…';
    const cards = document.createDocumentFragment();
    try {
      for (let start = 0; start < ids.length; start += 50) {
        const response = await fetch('index.php?action=wishlist&ids=' + ids.slice(start, start + 50).join(','));
        if (!response.ok) throw new Error();
        const template = document.createElement('template');
        template.innerHTML = await response.text();
        if (revision !== request) return;
        cards.append(template.content);
      }
      grid.replaceChildren(cards);
      paint(saved);
      status.textContent = grid.childElementCount ? '' :
        (ids.length ? 'Sản phẩm đã lưu hiện không còn bán.' : 'Chạm vào biểu tượng trái tim để lưu sản phẩm.');
    } catch {
      if (revision === request) status.textContent = 'Không tải được danh sách. Vui lòng tải lại trang.';
    }
  }

  document.addEventListener('click', event => {
    const button = event.target.closest('[data-wish]');
    if (!button) return;
    const key = prefix + button.dataset.wish;
    try {
      const remove = localStorage.getItem(key) === '1';
      if (remove) localStorage.removeItem(key);
      else localStorage.setItem(key, '1');
      notify(remove ? 'Đã bỏ khỏi yêu thích' : 'Đã thêm vào yêu thích');
      if (remove) button.closest('#savedGrid [data-card-id]')?.remove();
      refresh();
    } catch {
      notify('Không lưu được. Hãy cho phép trình duyệt lưu dữ liệu.');
    }
  });
  window.addEventListener('storage', e => { if (!e.key || e.key.startsWith(prefix)) refresh(); });
  window.addEventListener('pageshow', e => { if (e.persisted) refresh(); });
  refresh();
})();
