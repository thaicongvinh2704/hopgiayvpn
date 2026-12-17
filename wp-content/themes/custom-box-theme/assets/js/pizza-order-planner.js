(() => {
    'use strict';
    const byId = id => document.getElementById('vpn-' + id);
    const form = document.querySelector('#vpb-quote .vpb-form');
    const items = byId('order-items');
    if (!form || !items || !byId('item-template')) return;
    const scope = document.querySelector('#buying-brief');
    const ship = document.querySelector('.vpn-shipping-tool');
    const lines = () => Array.from(items.children);
    const control = (row, field) => row.querySelector('[data-field="' + field + '"]');
    const fmt = (n, digits = 3) => n.toLocaleString('en-US', {maximumFractionDigits: digits});
    const quoteQty = form.elements.quantity;
    const note = form.elements.message;
    const add = scope.querySelector('[data-act="add"]');
    const use = scope.querySelector('[data-act="use"]');
    const alert = byId('order-alert');
    const maxLines = 12;
    let lastBrief = '', lastQty = '', estimate = '';
    function fail(field, output, message) {
        output.textContent = message;
        field.setAttribute('aria-invalid', 'true');
        field.focus();
    }
    function numeric(field, whole = false, allowZero = false) {
        const n = field.valueAsNumber;
        if (!Number.isFinite(n) || n < 0 || (!allowZero && !n)) return null;
        if (whole) return Number.isSafeInteger(n) && n <= 999999999 ? n : null;
        return n <= 1000000 && (n === 0 || n >= 0.001) ? n : null;
    }
    function read(keys, result) {
        const data = {};
        for (const key of keys) {
            const el = byId(key);
            const integer = el.inputMode === 'numeric';
            const zero = key === 'gap' || key === 'top';
            const n = numeric(el, integer, zero);
            if (n === null) {
                const label = el.closest('label').textContent.trim();
                const hint = integer ? 'a whole number from 1 to 999,999,999'
                    : 'a value from 0.001 to 1,000,000' + (zero ? ' or zero' : '');
                fail(el, result, label + ' requires ' + hint + '.');
                return null;
            }
            data[key] = n;
        }
        return data;
    }
    function refresh() {
        const rows = lines();
        let total = 0;
        rows.forEach((row, index) => {
            const remove = row.querySelector('button');
            remove.hidden = rows.length === 1;
            remove.setAttribute('aria-label', 'Remove line ' + (index + 1));
            row.setAttribute('role', 'group');
            row.setAttribute('aria-label', 'Box version ' + (index + 1));
            total += numeric(control(row, 'qty'), true) || 0;
        });
        add.disabled = rows.length >= maxLines;
        byId('order-count').textContent = fmt(total);
        byId('order-summary').textContent = total ? rows.length + (rows.length === 1 ? ' line' : ' lines') + ' in this delivery' : 'Add the size and quantity for your first run.';
        alert.textContent = '';
    }
    function newLine(focus) {
        if (lines().length >= maxLines) return null;
        const row = byId('item-template').content.firstElementChild.cloneNode(true);
        items.append(row);
        refresh();
        if (focus) control(row, 'size').focus();
        return row;
    }
    function apply() {
        let total = 0;
        const entries = [];
        for (const row of lines()) {
            const size = control(row, 'size'), qty = control(row, 'qty');
            const art = control(row, 'art').value.trim();
            if (!size.value.trim()) return fail(size, alert, 'Enter the pizza size or inside box dimensions, including the unit.');
            const n = numeric(qty, true);
            if (!n) return fail(qty, alert, 'Enter a whole number of boxes from 1 to 999,999,999 for each line.');
            total += n;
            entries.push(size.value.trim() + (art ? ' / ' + art : '') + ' — ' + fmt(n) + ' boxes');
        }
        const schedule = byId('schedule').value.trim();
        const current = quoteQty.value.trim();
        if (current && current !== lastQty && current.replaceAll(',', '') !== String(total)) {
            if (!window.confirm('Replace the current quantity of ' + current + ' with ' + fmt(total) + ' boxes per delivery?')) return;
        }
        if (lastBrief && note.value.trim() && !note.value.includes(lastBrief)) {
            if (!window.confirm('Your project notes have changed. Keep them and append the new plan?')) return;
        }
        const brief = ['Requested boxes per delivery:', ...entries, ...(schedule ? ['Schedule: ' + schedule] : [])].join('\n');
        note.value = lastBrief && note.value.includes(lastBrief)
            ? note.value.replace(lastBrief, () => brief) : [note.value.trimEnd(), brief].filter(Boolean).join('\n\n');
        quoteQty.value = String(total);
        lastQty = quoteQty.value;
        lastBrief = brief;
        for (const input of [quoteQty, note]) input.dispatchEvent(new Event('input', {bubbles: true}));
        form.querySelector('details').open = true;
        note.rows = Math.min(9, note.value.split('\n').length + 2);
        alert.textContent = '';
        const email = form.elements.email;
        (email.value ? note : email).focus({preventScroll:true});
        (email.value ? note : document.getElementById('vpb-quote')).scrollIntoView({block:email.value ? 'center' : 'start'});
    }
    function fit() {
        const out = byId('fit-answer');
        const round = byId('shape').value === 'round';
        const d = read(['length', ...(round ? [] : ['width']), 'height', 'gap', 'top'], out);
        if (!d) return;
        const values = [d.length + 2*d.gap, (round ? d.length : d.width) + 2*d.gap, d.height + d.top];
        const inches = byId('unit').value === 'in';
        const format = (dims, unit) => dims.map(n => fmt(n, 4)).join(' × ') + ' ' + unit;
        estimate = format(values, inches ? 'in' : 'mm');
        const converted = format(values.map(n => inches ? n*25.4 : n/25.4), inches ? 'mm' : 'in');
        out.textContent = 'Target inside L × W × H: ' + estimate + ' (about ' + converted + ').';
        use.hidden = false;
    }
    function useSize() {
        const row = lines().find(r => !control(r,'size').value.trim()) || newLine(false);
        if (!row) return fail(control(lines().at(-1),'size'),alert,'All 12 lines are in use. Clear a size or remove a line to use the estimate.');
        control(row,'size').value = 'Target inside ' + estimate;
        control(row,'size').removeAttribute('aria-invalid');
        refresh();
        control(row,'qty').focus();
    }
    function volume() {
        const out = byId('volume-answer');
        const v = read(['ship-count','pack','cl','cw','ch'],out);
        if (!v) return;
        const cases = Math.ceil(v['ship-count']/v.pack);
        const cbm = cases*v.cl*v.cw*v.ch/1e6;
        const remainder = v['ship-count']%v.pack;
        out.textContent = fmt(cases) + (cases===1 ? ' carton' : ' cartons') + ' · ' + (cbm<0.0001 ? 'under 0.0001' : fmt(cbm,4)) + ' m³' +
            (remainder ? ' · Last carton holds ' + fmt(remainder) + ' boxes.' : ' · All full.');
        return {...v, cases};
    }
    function load() {
        const v = volume();
        if (!v) return;
        const out = byId('load-answer');
        const d = read(['l','w','h','layers','mass','payload'],out);
        if (!d) return;
        const floor = (a,b) => Math.floor((a/b)*(1+Number.EPSILON));
        const perLayer = Math.max(floor(d.l,v.cl)*floor(d.w,v.cw), floor(d.l,v.cw)*floor(d.w,v.cl));
        const layers = Math.min(floor(d.h,v.ch),d.layers);
        const byWeight = floor(d.payload,d.mass);
        const cap = Math.min(perLayer*layers,byWeight);
        if (!cap) {
            out.textContent = 'No carton fits these space and weight limits. Verify units and clearances with your forwarder.';
            return;
        }
        const count = Math.ceil(v.cases/cap);
        out.textContent = fmt(perLayer) + ' per layer × ' + fmt(layers) + ' layers. Weight limit: ' + fmt(byWeight) +
            ' cartons. Estimated capacity: ' + fmt(cap) + ' cartons per container. Allow ' + fmt(count) +
            (count===1 ? ' container.' : ' containers.');
    }
    const actions = {add:()=>newLine(true), fit, use:useSize, apply, volume, load};
    for (const root of [scope,ship]) {
        root.addEventListener('click', e => {
            const btn = e.target.closest('button[data-act]');
            if (!btn) return;
            if (btn.dataset.act==='remove') {
                btn.closest('.vpn-item').remove();
                refresh();
                add.focus();
            } else actions[btn.dataset.act]?.();
        });
        root.addEventListener('input', e => {
            e.target.removeAttribute('aria-invalid');
            if (e.target.closest('.vpn-fit')) {
                use.hidden = true;
                byId('fit-answer').textContent = '';
                if (e.target===byId('unit')) {
                    scope.querySelectorAll('.vpn-fit input').forEach(field => {
                        if (field.value) field.value = String(+(field.valueAsNumber*(e.target.value==='mm'?25.4:1/25.4)).toFixed(6));
                    });
                }
                const round = byId('shape').value==='round';
                byId('length-label').textContent = round ? 'Diameter' : 'Length';
                byId('width').closest('label').hidden = round;
            } else if (root===ship) {
                byId('load-answer').textContent='';
                if (!e.target.closest('.vpn-load')) byId('volume-answer').textContent='';
            } else refresh();
        });
        root.addEventListener('keydown',e=>{
            if (e.target.tagName!=='INPUT' || e.key!=='Enter' || e.isComposing) return;
            e.preventDefault();
            if (root===ship) return e.target.closest('.vpn-load') ? load() : volume();
            if (e.target.closest('.vpn-fit')) fit();
        });
    }
    newLine(false);
    document.querySelectorAll('.vpn-plan-tools').forEach(el=>el.hidden=false);
})();
