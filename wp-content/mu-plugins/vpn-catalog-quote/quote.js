(() => {
  'use strict';
  const form = document.querySelector('#quote form[data-primary-quote-form], #vpb-quote form.vpb-form');
  const pageIs = slug => document.body.classList.contains('vpn-catalog-quote-' + slug);
  const selectionKey = 'vpn:quote-selection:' + location.pathname;
  const family = pageIs('rigid-boxes') ? 'Custom Rigid Boxes'
    : document.body.classList.contains('term-custom-printed-paper-boxes') ? 'Custom Printed Paper Boxes'
    : pageIs('paper-tube-packaging') ? 'Custom paper tube packaging'
    : pageIs('pizza-boxes') ? 'Custom pizza box packaging' : '';

  // Only a catalog label can cross pages. Never copy a customer's edits or campaign data.
  function saveSelection(link) {
    if (link.search || link.hasAttribute('download') || link.target && link.target !== '_self') return;
    let name;
    if (link.hash === '#vpb-quote' && pageIs('pizza-boxes')) {
      name = link.dataset.quoteModel || '';
    } else if (link.hash === '#factory-quote' && pageIs('rigid-boxes')) {
      name = family;
    } else if (link.hash === '#quote' && link.pathname.endsWith('/contact/')) {
      name = family || document.querySelector('.vpn-sample-card span')?.lastChild?.textContent.trim();
    } else {
      return;
    }
    const key = 'vpn:quote-selection:' + link.pathname;
    try {
      if (name) {
        sessionStorage.setItem(key, JSON.stringify({name, hash: link.hash, expires: Date.now() + 60000}));
      } else {
        sessionStorage.removeItem(key);
      }
    } catch {
      // The normal link and manual form still work when storage is unavailable.
    }
  }

  function consumeSelection() {
    let item;
    try {
      const saved = sessionStorage.getItem(selectionKey);
      if (!saved) return;
      sessionStorage.removeItem(selectionKey);
      item = JSON.parse(saved);
    } catch {
      return;
    }
    if (!item || typeof item.name !== 'string' || item.name.length > 200 ||
        !Number.isFinite(item.expires) || item.expires < Date.now() || item.hash !== location.hash ||
        location.search || !form.elements.product_name) return;
    const product = form.elements.product_name;
    if (product.value !== product.defaultValue) return;
    if (pageIs('custom-pizza-boxes-manufacturer') && item.hash === '#vpb-quote') {
      const selected = document.querySelector('[data-pizza-selected-format]');
      if (!selected || !form.elements.stock_option) return;
      product.value = item.name;
      form.elements.stock_option.value = /rectangular|flatbread/i.test(item.name) ? 'Rectangular flatbread box'
        : /personal/i.test(item.name) ? 'Personal-size pizza box' : 'Custom pizza box - to be discussed';
      selected.textContent = 'Selected format: ' + item.name;
      selected.hidden = false;
    } else if ((pageIs('custom-packaging-boxes-manufacturer') && item.hash === '#factory-quote') ||
               (pageIs('contact') && item.hash === '#quote')) {
      product.value = item.name;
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
        !['#quote', '#factory-quote', '#vpb-quote'].includes(link.hash)) return;
    if (link.pathname !== location.pathname) {
      saveSelection(link);
      return;
    }
    if (!form || !document.getElementById(link.hash.slice(1))?.contains(form)) return;
    intent(link);
    const panel = form.closest('.quote-form-box, .vpb-quote-card');
    if (panel) {
      panel.tabIndex = -1;
      requestAnimationFrame(() => panel.focus({preventScroll: true}));
    }
  });
  if (!form) return;
  consumeSelection();
  form.addEventListener('invalid', event => {
    const details = event.target.closest('details');
    if (details) details.open = true;
  }, true);
})();
