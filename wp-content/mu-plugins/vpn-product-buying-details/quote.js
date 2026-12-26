(() => {
  'use strict';
  const form = document.querySelector('#quote form[data-primary-quote-form]');
  if (!form) return;
  const key = 'vpn:product-brief:';
  const brief = document.body.classList.contains('vpn-product-brief');
  // Carry only the published catalog label, never the visitor's input.
  if (!brief && !document.body.classList.contains('single-product')) {
    try {
      const saved = sessionStorage.getItem(key + location.pathname);
      if (!saved) return;
      sessionStorage.removeItem(key + location.pathname);
      const item = JSON.parse(saved);
      const field = form.elements.product_name;
      if (location.hash === '#quote' && !location.search && field && field.value === field.defaultValue &&
          typeof item?.name === 'string' && item.name.length <= 200 &&
          Number.isFinite(item.expires) && item.expires > Date.now()) {
        field.value = item.name;
      }
    } catch {
      // Storage is optional. Keep the form usable without it.
    }
    return;
  }

  function saveSelection(link) {
    if (link.search || link.hasAttribute('download') || (link.target && link.target !== '_self') || !link.pathname.endsWith('/contact/')) return;
    const name = form.elements.product_name?.defaultValue;
    if (!name) return;
    try {
      sessionStorage.setItem(key + link.pathname, JSON.stringify({name, expires: Date.now() + 60000}));
    } catch {
      // Leave the original link intact.
    }
  }

  const title = document.querySelector('#quote .form-header');
  const defaultTitle = title?.textContent;
  const submit = form?.querySelector('.quote-submit-button span');
  const defaultLabel = submit?.textContent;
  const sampleNote = 'I would like to discuss a structural sample.';
  let addedNote = false;
  function intent(link) {
    const sample = link.hasAttribute('data-product-secondary-action') || /include a sample/i.test(link.textContent);
    if (title) title.textContent = sample ? 'Discuss a Structural Sample' : defaultTitle;
    if (submit && !submit.closest('button').disabled) {
      submit.textContent = sample ? 'Send Sample Request' : defaultLabel;
    }
    const message = form.elements.message;
    if (!message || !title) return;
    if (sample && !message.value) {
      message.value = sampleNote;
      addedNote = true;
    } else if (!sample && addedNote) {
      if (message.value === sampleNote) message.value = '';
      addedNote = false;
    }
  }

  document.addEventListener('click', event => {
    const link = event.target.closest('a[href]');
    if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey ||
        event.shiftKey || event.altKey || link.origin !== location.origin ||
        link.hash !== '#quote') return;
    if (link.pathname !== location.pathname) {
      saveSelection(link);
      return;
    }
    if (!brief || !document.getElementById(link.hash.slice(1))?.contains(form)) return;
    intent(link);
    const panel = form.closest('.quote-form-box');
    if (panel) {
      panel.tabIndex = -1;
      requestAnimationFrame(() => panel.focus({preventScroll: true}));
    }
  });
  if (!brief) return;
  form.addEventListener('invalid', event => {
    const details = event.target.closest('details');
    if (details) details.open = true;
  }, true);
})();
