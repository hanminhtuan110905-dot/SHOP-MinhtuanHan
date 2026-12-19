(() => {
  document.documentElement.classList.add('shopping-ready');
  const drawer = document.getElementById('cartDrawer');
  const content = drawer?.querySelector('.drawer-content');
  const canSlide = typeof drawer?.showModal === 'function' && 'fetch' in window;
  const currency = new Intl.NumberFormat('vi-VN');
  const money = value => currency.format(value) + ' ₫';
  const cartUrl = 'index.php?action=cart';

  function recalculate(container) {
    let total = 0;
    let count = 0;
    const rows = container.matches('.size-form') ? [container] : container.querySelectorAll('.basket-row');
    let valid = true;
    rows.forEach(row => {
      const input = row.querySelector('.quantity-stepper input');
      const qty = input.valueAsNumber;
      const limit = Number(input.max);
      row.querySelector('[data-step="-1"]').disabled = !limit || qty <= 1;
      row.querySelector('[data-step="1"]').disabled = !limit || qty >= limit;
      const sum = qty * Number(row.dataset.price);
      row.querySelector('[data-line-total]').textContent = input.validity.valid ? money(sum) : '—';
      valid = valid && input.validity.valid;
      total += sum;
      count += qty;
    });
    if (container.matches('.basket-form')) {
      container.querySelector('[data-total]').textContent = valid ? money(total) : '—';
      container.querySelector('[data-item-count]').textContent = valid ? count : '—';
    }
  }

  function chooseSize(form) {
    const size = form.querySelector('input[name=variant_id]:checked');
    if (!size) form.querySelector('.size-hint').textContent = 'Chọn kích cỡ để xem số lượng còn lại.';
    if (size) {
      const input = form.elements.quantity;
      input.max = Math.min(999, Number(size.dataset.stock));
      if (input.valueAsNumber > Number(input.max)) input.value = input.max;
      form.querySelector('.size-hint').textContent = 'Còn ' + size.dataset.stock + ' sản phẩm ở cỡ này.';
    }
    recalculate(form);
  }

  document.querySelectorAll('.size-form').forEach(chooseSize);
  document.querySelectorAll('.basket-form').forEach(recalculate);

  document.addEventListener('click', event => {
    const step = event.target.closest('[data-step]');
    if (!step) return;
    const input = step.parentElement.querySelector('input');
    const value = Math.floor(input.valueAsNumber) + Number(step.dataset.step);
    input.value = Math.min(Number(input.max), Math.max(1, value || 1));
    input.dispatchEvent(new Event('input', { bubbles: true }));
    input.dispatchEvent(new Event('change', { bubbles: true }));
  });

  document.addEventListener('input', event => {
    if (event.target.matches('.quantity-stepper input')) recalculate(event.target.form);
  });

  // Queue mutations so a slow response cannot overwrite a more recent quantity.
  let queue = Promise.resolve();
  const enqueue = task => { queue = queue.then(task).catch(showFailure); };

  function showFailure() {
    const warning = document.querySelector('.basket-status');
    if (warning) {
      warning.textContent = 'Chưa xác nhận được thay đổi. Hãy cập nhật giỏ hàng hoặc tải lại trang.';
      warning.closest('form').classList.add('save-failed');
    } else if (content) {
      content.textContent = 'Chưa tải được giỏ hàng. Chọn “Xem giỏ hàng” để kiểm tra lại.';
    }
  }

  async function requestCart(url, data) {
    const response = await fetch(url, data ? { method: 'POST', body: data } : { cache: 'no-store' });
    if (!response.ok) throw new Error();
    const page = new DOMParser().parseFromString(await response.text(), 'text/html');
    const basket = page.querySelector('[data-basket]');
    if (!basket) throw new Error();
    const badge = document.querySelector('.bag-count');
    if (badge) badge.textContent = basket.dataset.count;
    return basket;
  }

  function render(basket) {
    if (content) content.replaceChildren(basket);
    else document.querySelector('[data-basket]').replaceWith(basket);
    const form = basket.querySelector('.basket-form');
    if (form) recalculate(form);
    if (content) content.scrollTop = 0;
  }

  document.addEventListener('change', event => {
    const input = event.target;
    if (input.matches('.size-form [name=variant_id]')) chooseSize(input.form);
    if (!input.matches('.basket-row input') || !input.validity.valid || !window.fetch) return;
    const form = input.form;
    const data = new FormData();
    data.set('csrf_token', form.elements.csrf_token.value);
    data.set(input.name, input.value);
    const status = form.querySelector('.basket-status');
    status.textContent = 'Đang lưu…';
    enqueue(async () => {
      if (!form.isConnected) return;
      const basket = await requestCart(form.action, data);
      const oldRows = form.querySelectorAll('.basket-row');
      const newRows = basket.querySelectorAll('.basket-row');
      const changed = oldRows.length !== newRows.length || [...oldRows].some((row, i) => {
        const field = row.querySelector('input');
        const current = newRows[i].querySelector('input');
        return field.name !== current.name || field.max !== current.max || row.dataset.price !== newRows[i].dataset.price;
      });
      if (changed || basket.querySelector('[role=alert]')) {
        render(basket);
      } else {
        status.textContent = '';
        input.closest('.basket-row').querySelector('.stock-warning')?.remove();
      }
    });
  });

  function openCart(url, data) {
    drawer.showModal();
    document.body.classList.add('drawer-open');
    enqueue(async () => {
      content.textContent = 'Đang cập nhật giỏ hàng…';
      render(await requestCart(url, data));
    });
  }

  if (canSlide) {
    document.querySelector('.bag-link')?.addEventListener('click', event => {
      if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
      event.preventDefault();
      openCart(cartUrl);
    });
    drawer.addEventListener('click', event => {
      if (event.target.closest('[data-dismiss]') || (event.target === drawer && event.clientX < drawer.getBoundingClientRect().left)) drawer.close();
    });
    drawer.addEventListener('close', () => document.body.classList.remove('drawer-open'));
  }

  document.addEventListener('submit', event => {
    const form = event.target;
    if (form.matches('.size-form') && canSlide) {
      event.preventDefault();
      if (!drawer.open) openCart(form.action, new FormData(form));
      return;
    }
    if (!form.matches('.basket-form') || !window.fetch) return;
    const button = event.submitter;
    event.preventDefault();
    if (button?.hasAttribute('formaction')) {
      const data = new FormData();
      data.set('csrf_token', form.elements.csrf_token.value);
      if (button.name) data.set(button.name, button.value);
      enqueue(async () => {
        if (form.isConnected) render(await requestCart(button.formAction, data));
      });
      return;
    }
    // Keep the standard checkout POST, including every edited quantity and the CSRF token.
    enqueue(() => {
      if (!form.isConnected || !form.reportValidity()) return;
      if (button?.name === 'next') {
        const next = document.createElement('input');
        next.type = 'hidden';
        next.name = 'next';
        next.value = 'checkout';
        form.append(next);
      }
      form.submit();
    });
  });
})();
