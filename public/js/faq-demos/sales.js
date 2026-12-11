/* Walkthroughs: sales. Screens drawn with the kit in ../faq-demos.js; names and amounts are sample data. */
(function () {
    'use strict';
    const { K, g, ic, money } = window.FAQ_DEMO_KIT;
    const D = window.FAQ_DEMOS;

    const at = (a) => (a ? ` data-a="${a}"` : '');
    // Something that appears later: a hidden wrapper that a tap's fx shows
    const later = (a, html) => `<div${at(a)} style="display:none">${html}</div>`;
    const orange = (html) => `<span style="color:#f60;display:flex">${html}</span>`;
    const chev = orange(ic('right', 13, 2.6));

    // ── Sales page ─────────────────────────────────────────────────────────
    // With sales waiting, the app shows an outlined "Resolve Pending Sales (n)" under the scan card.
    const salesPage = (pending) => K.home({
        title: 'Sales',
        tab: 0,
        after: pending ? `<span class="fd-b fd-line fd-mid"${at('resume')} style="margin-top:9px;padding:0 30px;font-weight:600">Resolve Pending Sales (${pending})</span>` : '',
    });

    // ── Product search ─────────────────────────────────────────────────────
    const R = {
        jeans: { name: 'Jeans', size: '2g', price: '₦18,000', stock: '10.5 in stock', a: 'r-jeans' },
        peak: { name: 'Peak Milk Tin', size: '400g', price: '₦1,800', stock: '64 in stock', barcode: '6151100000054', a: 'r-peak' },
        coke: { name: 'Coca Cola Plastic Bottle', size: '50cl', price: '₦400', stock: '48 in stock', a: 'r-coke' },
        biscuit: { name: 'Haansbro Malt milk biscuits', size: '57g', price: '₦500', stock: '30 in stock', a: 'r-biscuit' },
    };
    const searchPage = (q, list) => K.searchHead({ val: q }) +
        `<div class="fd-pg fd-tight" style="padding-top:4px">${list.map((k) => K.result(R[k])).join('')}</div>` + K.kb();

    // ── Sales list (Search to add · Scan to add · Pause · Find Checkout, outlined Continue) ──
    function saleFoot(total, o = {}) {
        const search = K.btn('Search to add', { kind: 'line', icon: 'searchProduct', a: 'searchadd' });
        const scan = K.btn('Scan to add', { kind: 'line', icon: 'scanBarcode', a: 'scanadd' });
        const pause = K.btn('Pause', { kind: 'line', icon: 'pause', a: 'pause' });
        const checkout = o.transfer
            ? K.btn('Transfer to Checkout', { icon: 'newCustomer', a: 'transfer' })
            : K.btn('Find Checkout', { kind: 'line', icon: 'wifi', a: 'checkout' });
        return `<div class="fd-pg fd-tight" style="flex:0 0 auto;padding-bottom:24px">` +
            `<div class="fd-ctot"><span>Total</span><span${at('total')}>${money(total)}</span></div>` +
            K.btns(search, scan, pause, checkout) +
            K.btn('Continue', { kind: 'line', size: 'full', a: 'continue' }) + '</div>';
    }
    const saleList = (items, total, o = {}) => K.top({ left: 'back' }) +
        `<div class="fd-pg fd-tight" style="padding-top:2px">${items}</div>` + saleFoot(total, o);

    // ── Confirm list (no bin icon on its lines; Owing · Customer · Add Discount · Tax, orange Continue) ──
    const ci = (o) => `<div class="fd-ci"${at(o.a)}><div class="fd-ci-m"><b>${o.name}</b>${o.size ? `Size: ${o.size}<br>` : ''}${o.ws ? 'Wholesale price' : 'Amount'}: ${o.amount}</div>` +
        `<div class="fd-ci-r"><i><small>x</small>${o.qty}</i>${money(o.total)}` +
        (o.tax ? `<br><span style="display:inline-block;margin-top:2px;padding:1px 5px;border-radius:8px;background:var(--fd-peach-2);color:#333;font-size:6.5px;font-weight:400">${o.tax}</span>` : '') +
        '</div></div>';

    function confirmFoot(total, o = {}) {
        const right = `<div style="display:flex;flex-direction:column;align-items:flex-end;gap:3px"><span${at('disc')}>${o.disc || '₦0.00'} Discount</span>` +
            (o.tax ? `<span>${o.tax} Tax (excl.)</span>` : '') + '</div>';
        return `<div class="fd-pg fd-tight" style="flex:0 0 auto;padding-bottom:24px">` +
            `<div class="fd-ctot"><span>Total</span><span${at('total')}>${money(total)}</span></div>` +
            `<div class="fd-ctot2" style="align-items:flex-start"><span${at('cust')}>${o.cust || 'No customer attached'}</span>${right}</div>` +
            K.btns(K.btn('Owing', { kind: 'line', icon: 'owingRecord', a: 'owing' }), K.btn('Customer', { kind: 'line', icon: 'newCustomer', a: 'customer' }),
                K.btn('Add Discount', { kind: 'line', icon: 'tag', a: 'discount' }), K.btn('Tax', { kind: 'line', icon: 'percent', a: 'tax' })) +
            K.btn('Continue', { size: 'full', a: 'continue' }) + '</div>';
    }
    const confirmList = (items, total, o = {}) => K.top({ left: 'back' }) +
        `<div class="fd-pg fd-tight" style="padding-top:2px">${items}</div>` + confirmFoot(total, o);

    // ── Payment Methods: ticking Cash fills in what is due and turns Continue orange ──
    function payPage(o) {
        const pm = (name, a, open) => `<div class="fd-pm"><div class="fd-pm-h"${at(a)}><span class="fd-box">${ic('check', 9, 3)}</span>${name}${ic(open ? 'up' : 'down', 12, 2.4)}</div>` +
            (open ? K.input({ ph: name, a: 'amt' }) : '') + '</div>';
        return K.top({ left: 'back' }) +
            `<div class="fd-pg" style="gap:7px"><div class="fd-small-title">Payment Methods</div><div class="fd-amount">${money(o.amount)}</div>` +
            (o.sub ? K.note(o.sub) : '') +
            pm('Cash', 'cash', true) + pm('POS (Debit/Credit Card)', 'pos', false) + K.grow() +
            `<div class="fd-pnote">Select a <b>Payment Method</b> and/or input appropriate amounts to proceed</div>` +
            K.btn('Continue', { size: 'full', kind: 'off', a: 'contoff' }) +
            K.btn('Continue', { size: 'full', a: 'continue', style: 'display:none' }) + K.gap(12) + '</div>';
    }
    const payFx = (v) => ({ on: 'cash', text: ['amt', `<span class="fd-v">${v}</span>`], hide: 'contoff', show: 'continue' });

    // ── Sale Successful: orange page, Print/Share receipt and Continue side by side ──
    const saleOk = () => K.ok('Sale Successful').replace(/<span class="fd-b[^"]*" data-a="continue"[^>]*>Continue<\/span><\/div>$/,
        `<div class="fd-split" style="align-self:stretch">` +
        K.btn('Print/Share receipt', { kind: 'white', size: 'mid', icon: 'receipts', a: 'receipt', style: 'padding:0 14px' }) +
        K.btn('Continue', { kind: 'white', size: 'mid', icon: 'sales', a: 'continue', style: 'padding:0 14px' }) + '</div></div>');

    // ── Pop-up pieces ──────────────────────────────────────────────────────
    // A label · switch · label pill (Figure/Percentage, My Customer/Me (My Business), Default/Alphabetically…)
    const tone = (t, dark) => `<span style="color:${dark ? '#222' : '#a3a3a3'}">${t}</span>`;
    const swPill = (l, r, on, a) => `<div style="align-self:center;display:flex;align-items:center;gap:9px;padding:5px 14px;border-radius:999px;background:var(--fd-peach-2);font-size:9px;font-weight:600">` +
        `<span${at(a + '-l')}>${tone(l, !on)}</span><span class="fd-sw${on ? ' fd-on' : ''}"${at(a)}></span><span${at(a + '-r')}>${tone(r, on)}</span></div>`;
    const flip = (a, l, r) => ({ on: a, text: [[a + '-l', tone(l, false)], [a + '-r', tone(r, true)]] });
    const btnRow = (l, r) => K.gap(4) + K.split(l, r);
    // The orange transfer number in a circle
    const numC = (n, s) => `<span style="width:${s}px;height:${s}px;flex:0 0 ${s}px;align-self:center;border-radius:50%;background:#f60;color:#fff;font-weight:700;font-size:${Math.round(s * 0.45)}px;display:flex;align-items:center;justify-content:center">${n}</span>`;

    // A quantity stepper in a wrapper, so a tap can redraw it (the − turns orange above 1)
    const stp = (val, a, plusA) => K.stepper({ bare: true, val, a, plusA, minusA: undefined, minus: val > 1 });
    const stpBox = (val, a, plusA) => `<div${at('stp')} style="display:flex;flex-direction:column">${stp(val, a, plusA)}</div>`;

    // Change Quantity (tapping a line on the sales list)
    const qtySheet = (base, o) => K.sheet(base,
        K.h('Change Quantity', { big: true }) + `<div class="fd-pname" style="font-size:13px">${o.name}</div>` +
        `<div class="fd-hint">${o.pack ? 'Packs of ' + o.pack : 'Quantity'}</div>` +
        stpBox(o.val, 'cq', 'cqplus') +
        (o.pack ? `<div class="fd-hint"><b>${o.val} packs</b> of <b>${o.pack}</b> = <b>${o.val * o.pack} items</b></div>` : '') +
        `<div class="fd-hint">Quantity in store: <b>${o.stock}</b></div>` +
        K.input({ ph: 'Remarks (optional)' }) + K.input({ fl: 'Tax', val: 'No tax', end: 'down' }) +
        btnRow(K.btn('Cancel', { kind: 'line', size: 'mid' }), K.btn('Confirm', { size: 'mid', a: 'cqok' })));

    // ── Lines used in several walkthroughs ─────────────────────────────────
    const jeans1 = { name: 'Jeans', size: '2g', amount: '₦18,000.00', qty: 1, total: '₦18,000.00' };
    const jeans2 = { name: 'Jeans', size: '2g', amount: '₦18,000.00', qty: 2, total: '₦36,000.00' };
    const coke2 = { name: 'Coca Cola Plastic Bottle', size: '50cl', amount: '₦400.00', qty: 2, total: '₦800.00' };
    const coke4 = { name: 'Coca Cola Plastic Bottle', size: '50cl', amount: '₦400.00', qty: 4, total: '₦1,600.00' };

    // ═══ Making a sale by searching ════════════════════════════════════════
    D['sale'] = {
        title: 'Making a sale',
        steps: [
            {
                cap: 'On the **Sales** page, tap **Tap here to search for a product**.',
                s: salesPage(),
                acts: [['tap', 'search']],
            },
            {
                cap: 'Type the product’s name or barcode.',
                s: searchPage('', ['jeans', 'peak', 'coke', 'biscuit']),
                acts: [['type', 'q', 'Jeans']],
            },
            {
                cap: 'Tap the product in the results.',
                s: searchPage('Jeans', ['jeans']),
                enter: 'none',
                acts: [['tap', 'r-jeans']],
            },
            {
                cap: 'Set the quantity with **+** and **−**, then tap **Add to Sales List**.',
                s: K.saleItem({ barcode: '', name: 'Jeans', size: '2g', retail: '₦18,000.00', qty: 1, left: `<span${at('left')}>9.5</span>` }).replace(stp(1, 'qty', 'plus'), stpBox(1, 'qty', 'plus')),
                acts: [['tap', 'plus', { text: [['stp', stp(2, 'qty', 'plus')], ['price', money('₦36,000.00')], ['left', '8.5']] }], ['tap', 'add']],
            },
            {
                cap: 'Add more with **Search to add** or **Scan to add**. When the list is complete, tap **Continue**.',
                s: saleList(K.cartItem(jeans2), '₦36,000.00'),
                acts: [['tap', 'continue']],
            },
            {
                cap: 'Check the sale. Use **Owing**, **Customer**, **Add Discount** or **Tax** if you need them, then tap **Continue**.',
                s: confirmList(ci(jeans2), '₦36,000.00'),
                acts: [['tap', 'continue']],
            },
            {
                cap: 'Tick how the customer paid, for example **Cash**. The amount fills in. Tap **Continue**.',
                s: payPage({ amount: '₦36,000.00' }),
                acts: [['tap', 'cash', payFx('36,000')], ['tap', 'continue']],
            },
            {
                cap: '**Sale Successful.** Tap **Print/Share receipt** for a receipt, or **Continue** for the next sale.',
                s: saleOk(),
                enter: 'fade',
                acts: [],
            },
        ],
    };

    // ═══ Selling by scanning with the camera ═══════════════════════════════
    // The scan page: the camera in a strip at the top, the sale's lines under it.
    const camBox = `<div class="fd-cam" style="flex:0 0 128px;margin:0 0 2px;border-radius:3px">` +
        `<div class="fd-cam-f" style="border:0;width:84%;height:96px"><div class="fd-code" style="width:58%;height:42px"></div></div>` +
        `<span style="position:absolute;bottom:8px;left:50%;transform:translateX(-50%);display:flex;align-items:center;gap:5px;padding:5px 11px;border-radius:12px;background:#f60;color:#fff;font-size:8px;white-space:nowrap">${ic('flash', 11)}Turn on flash light</span></div>`;
    const scanPage = (items, total) => K.top({ left: 'back' }) +
        `<div class="fd-pg fd-tight" style="padding-top:0">${camBox}${items}</div>` + saleFoot(total);
    const peakLine = (qty, total) => K.cartItem({ name: 'Peak Milk Tin', size: '400g', amount: '₦1,800.00', qty, total, a: 'l-peak' });
    const cokeLine = K.cartItem({ name: 'Coca Cola Plastic Bottle', size: '50cl', amount: '₦400.00', qty: 1, total: '₦400.00' });
    const scanned = scanPage(peakLine(1, '₦1,800.00') + cokeLine, '₦2,200.00');

    D['sale-scan'] = {
        title: 'Selling by scanning',
        steps: [
            {
                cap: 'On the **Sales** page, tap the **SCAN PRODUCT BARCODE** card. Allow the camera if your phone asks.',
                s: salesPage(),
                acts: [['tap', 'scan']],
            },
            {
                cap: 'Hold the phone over a product’s barcode.',
                s: scanPage('', '₦0.00'),
                acts: [['wait', 1200]],
            },
            {
                cap: 'Each product goes on the list as soon as it scans. Scan the next one the same way. To change a quantity, tap the product.',
                s: scanned,
                enter: 'none',
                acts: [['wait', 500], ['tap', 'l-peak']],
            },
            {
                cap: 'Set the **Quantity** with **+** and **−** and tap **Confirm**.',
                s: qtySheet(scanned, { name: 'Peak Milk Tin 400g', val: 1, stock: 64 }),
                enter: 'up',
                acts: [['tap', 'cqplus', { text: ['stp', stp(2, 'cq', 'cqplus')] }], ['tap', 'cqok']],
            },
            {
                cap: 'When everything is scanned, tap **Continue**.',
                s: scanPage(peakLine(2, '₦3,600.00') + cokeLine, '₦4,000.00'),
                enter: 'none',
                acts: [['tap', 'continue']],
            },
            {
                cap: 'Check the sale and tap **Continue**.',
                s: confirmList(ci({ name: 'Peak Milk Tin', size: '400g', amount: '₦1,800.00', qty: 2, total: '₦3,600.00' }) +
                    ci({ name: 'Coca Cola Plastic Bottle', size: '50cl', amount: '₦400.00', qty: 1, total: '₦400.00' }), '₦4,000.00'),
                acts: [['tap', 'continue']],
            },
            {
                cap: 'Tick how the customer paid, for example **Cash**, and tap **Continue**.',
                s: payPage({ amount: '₦4,000.00' }),
                acts: [['tap', 'cash', payFx('4,000')], ['tap', 'continue']],
            },
            {
                cap: '**Sale Successful.**',
                s: saleOk(),
                enter: 'fade',
                acts: [],
            },
        ],
    };

    // ═══ Discount on a sale ═════════════════════════════════════════════════
    const discItems = ci(jeans1) + ci(coke2);
    const discountSheet = (base) => K.sheet(base,
        K.h('Discount', { big: true }) + swPill('Figure', 'Percentage', false, 'dsw') +
        `<div class="fd-hint" style="font-size:10.5px;margin-top:6px">Discount in <b class="fd-or"${at('dmode')}>Figure</b></div>` +
        K.input({ fl: 'Enter amount', ph: 'Enter amount', a: 'damt', center: true }) +
        `<div class="fd-hint" style="font-size:10.5px">Total Selling Price: ${money('₦18,800.00')}</div>` + K.gap(14) +
        btnRow(K.btn('Dismiss', { kind: 'line', size: 'mid' }), K.btn('Add Discount', { size: 'mid', a: 'adddisc' })));

    D['sale-discount'] = {
        title: 'Giving a discount on a sale',
        steps: [
            {
                cap: 'Add the products to the sale and tap **Continue** on the sales list.',
                s: saleList(K.cartItem(jeans1) + K.cartItem(coke2), '₦18,800.00'),
                acts: [['tap', 'continue']],
            },
            {
                cap: 'On the confirm list, tap **Add Discount**.',
                s: confirmList(discItems, '₦18,800.00'),
                acts: [['tap', 'discount']],
            },
            {
                cap: 'Leave **Figure** to take off an amount (for example ₦100), or switch to **Percentage** to take off a percentage.',
                s: discountSheet(confirmList(discItems, '₦18,800.00')),
                enter: 'up',
                acts: [['tap', 'dsw', Object.assign(flip('dsw', 'Figure', 'Percentage'), { text: [['dsw-l', tone('Figure', false)], ['dsw-r', tone('Percentage', true)], ['dmode', 'Percentage']] })]],
            },
            {
                cap: 'Enter the discount, for example 5 (%), and tap **Add Discount**.',
                acts: [['type', 'damt', '5'], ['tap', 'adddisc']],
            },
            {
                cap: 'The discount shows under the new **Total**. Tap **Continue**.',
                s: confirmList(discItems, '₦17,860.00', { disc: '₦940.00' }),
                enter: 'none',
                acts: [['tap', 'continue']],
            },
            {
                cap: 'Choose the payment method, for example **Cash**, and tap **Continue**.',
                s: payPage({ amount: '₦17,860.00' }),
                acts: [['tap', 'cash', payFx('17,860')], ['tap', 'continue']],
            },
            {
                cap: '**Sale Successful.** Discounted sales can be found in **Sales Record** with the **Discounted** filter.',
                s: saleOk(),
                enter: 'fade',
                acts: [],
            },
        ],
    };

    // ═══ Tax on a sale ══════════════════════════════════════════════════════
    const taxPick = (t) => `<div${at(t[1])} style="padding:6px 12px;font-size:9.5px;color:#333">${t[0]}</div>`;
    const taxRow = (name, sub, a) => K.check(`<span><span style="display:block;color:#333">${name}</span><span class="fd-note fd-left" style="display:block">${sub}</span></span>`, { a, style: 'align-items:flex-start' });
    const taxSheet = (base) => K.sheet(base,
        K.h('Add Tax', { big: true }) +
        K.input({ ph: 'Tax', end: 'down', a: 'taxdrop' }) +
        `<div${at('taxerr')} class="fd-note" style="color:#e0393e">Choose a tax (or No tax) to apply.</div>` +
        later('taxexpl', K.note('Excluded from price: the tax is added to the total.')) + K.gap(4) +
        swPill('All items', 'Selected items', false, 'tsw') +
        later('tlist', taxRow('Jeans 2g', '1 x ₦18,000.00 · No tax', 'tk-jeans') + taxRow('Coca Cola Plastic Bottle 50cl', '2 x ₦400.00 · No tax', 'tk-coke')) +
        K.gap(10) +
        btnRow(K.btn('Cancel', { kind: 'line', size: 'mid' }),
            K.btn('Apply', { size: 'mid', kind: 'off', a: 'applyoff' }) + K.btn('Apply', { size: 'mid', a: 'apply', style: 'display:none' })) +
        // The dropdown's list, open over the pop-up
        `<div${at('taxmenu')} style="display:none;position:absolute;left:14px;right:14px;top:80px;z-index:6;padding:4px 0;border-radius:8px;background:#fff;box-shadow:0 6px 18px rgba(0,0,0,.18)">` +
        [['No tax', 'opt-none'], ['CT 5% · excluded', 'opt-ct'], ['VAT 7.5% · excluded', 'opt-vat'], ['WHT 10% · excluded', 'opt-wht']].map(taxPick).join('') + '</div>');
    const taxBase = confirmList(discItems, '₦18,800.00');

    D['sale-tax'] = {
        title: 'Adding tax to a sale',
        steps: [
            {
                cap: 'Make the sale and tap **Continue** to get to the confirm list. Tap **Tax**.',
                s: taxBase,
                acts: [['tap', 'tax']],
            },
            {
                cap: 'Tap **Tax** and choose the tax (or **No tax** to remove one).',
                s: taxSheet(taxBase),
                enter: 'up',
                acts: [
                    ['tap', 'taxdrop', { show: 'taxmenu' }],
                    ['tap', 'opt-vat', {
                        hide: ['taxmenu', 'taxerr', 'applyoff'], show: ['taxexpl', 'apply'],
                        text: ['taxdrop', `<span class="fd-fl">Tax</span><span class="fd-v">VAT 7.5% · excluded</span><span class="fd-end">${ic('down', 13)}</span>`],
                    }],
                ],
            },
            {
                cap: 'Keep **All items**, or switch to **Selected items** and tick the products it applies to.',
                acts: [
                    ['tap', 'tsw', Object.assign(flip('tsw', 'All items', 'Selected items'), { show: ['tlist', 'applyoff'], hide: 'apply' })],
                    ['tap', 'tk-jeans', { on: 'tk-jeans', hide: 'applyoff', show: 'apply' }],
                ],
            },
            {
                cap: 'Tap **Apply**.',
                acts: [['tap', 'apply']],
            },
            {
                cap: 'The tax shows on the item and under the **Total**. A tax excluded from the price is added on top. Tap **Continue** and finish the sale.',
                s: confirmList(ci(Object.assign({ tax: 'VAT 7.5% excl. +₦1,350.00' }, jeans1)) + ci(coke2), '₦20,150.00', { tax: '₦1,350.00' }),
                enter: 'none',
                acts: [],
            },
        ],
    };

    // ═══ Receipts after a sale ══════════════════════════════════════════════
    const sendSheet = (base) => K.sheet(base,
        K.h('Send/Print Receipt', { big: true }) + swPill('Default', 'Alphabetically', false, 'rsw') +
        `<div class="fd-hint" style="font-size:10px;margin:4px 0 4px">Arrange items in <b class="fd-or">default</b> order</div>` +
        K.btn('Print Receipt', { size: 'mid', icon: 'receipts', a: 'print', style: 'min-width:140px' }) +
        K.btn('Share Receipt', { size: 'mid', icon: 'share', a: 'share', style: 'min-width:140px' }) + K.gap(26) +
        K.btn('Dismiss', { kind: 'line', size: 'mid' }));

    const printer = (on) => `<div style="display:flex;align-items:center;gap:8px;padding:7px 10px;border-radius:12px;background:#fff;border:${on ? '2px solid #f60' : '1px solid var(--fd-peach-line)'}">` +
        `<span style="color:${on ? '#f60' : '#9e9e9e'};display:flex">${ic('print', 16)}</span>` +
        `<div style="flex:1;min-width:0"><b style="display:block;font-size:9.5px;font-weight:600;color:#222">P502A-2146</b><span style="font-size:7.5px;color:#9e9e9e">A2:9B:4E:02:21:46</span></div>` +
        (on ? K.btn('Edit name', { kind: 'line', size: 'tiny' }) + `<span style="width:15px;height:15px;border-radius:50%;background:#f60;color:#fff;display:flex;align-items:center;justify-content:center">${ic('check', 9, 3)}</span>` : '') + '</div>';
    const printSheet = (base) => K.sheet(base,
        K.h('Print Receipt') + K.tabs(['Bluetooth', 'Wi-Fi / Network'], 0, { a: 'pt' }) +
        `<div style="font-size:10px;font-weight:600;color:#222;margin-top:3px">Paired printers</div>` +
        `<div${at('ptr')}>${printer(false)}</div>` + later('ptron', printer(true)) +
        later('paper', `<div style="width:108px;margin:0 auto;padding:2px;border-radius:999px;background:#fff;border:1.5px solid var(--fd-peach-line)">${K.tabs(['58mm', '80mm'], 0, { a: 'pp' })}</div>`) +
        K.btn('Print Receipt', { size: 'full', kind: 'off', icon: 'print', a: 'printoff' }) +
        K.btn('Print Receipt', { size: 'full', icon: 'print', a: 'printgo', style: 'display:none' }) +
        K.btns(K.btn('Rescan', { kind: 'line', icon: 'replay' }), K.btn('Pair a printer', { kind: 'line', icon: 'bt' })) +
        `<div class="fd-split" style="font-size:8.5px;color:#9e9e9e;margin-top:2px">Other Bluetooth devices (2)${orange(ic('down', 12, 2.4))}</div>`);
    const printDone = (base) => K.sheet(base,
        K.h('Print successful', { big: true }) + K.lead('The receipt was sent to the printer.') + K.gap(40) +
        btnRow(K.btn('Close/Continue', { kind: 'line', size: 'mid', a: 'close' }), K.btn('Print again', { size: 'mid' })));
    const previewPage = () => `<div style="flex:1;min-height:0;display:flex;flex-direction:column;background:#f1f1f1;margin-top:-36px;padding-top:36px">` +
        `<div style="flex-shrink:0;display:flex;align-items:center;justify-content:space-between;padding:6px 12px 8px"><span style="display:flex;color:#333">${ic('back', 17, 2.4)}</span><b style="font-size:11.5px;font-weight:600;color:#222">Receipt preview</b><span style="width:17px"></span></div>` +
        `<div style="flex-shrink:0;padding:0 14px">${K.tabs(['Receipt', 'A4 page'], 0, { style: 'soft', a: 'lay', icons: ['receipts', 'copy'] })}</div>` +
        `<div style="flex:1;min-height:0;overflow:hidden;padding:12px 30px 0">${K.receipt({ lines: [['Jeans 2g', '2 x ₦18,000.00', '₦36,000.00']], total: '₦36,000.00', paid: ['Cash', '₦36,000.00'] })}</div>` +
        `<div style="flex-shrink:0;padding:8px 14px 24px">${K.two(K.btn('Print', { kind: 'line', size: 'full', icon: 'print' }), K.btn('Share', { size: 'full', icon: 'share', a: 'shareit' }))}</div></div>`;

    D['sale-receipt'] = {
        title: 'Printing or sharing a receipt',
        steps: [
            {
                cap: 'After a sale, tap **Print/Share receipt**. (For an earlier sale, open it in **Sales Record** and tap **Send/Print Receipt**.)',
                s: saleOk(),
                enter: 'fade',
                acts: [['tap', 'receipt']],
            },
            {
                cap: 'Choose how the items are arranged if you like, then tap **Print Receipt**.',
                s: sendSheet(saleOk()),
                enter: 'up',
                acts: [['tap', 'print']],
            },
            {
                cap: 'Under **Bluetooth** (or **Wi-Fi / Network**), tap your printer. Not listed? Switch it on and tap **Rescan** (on Android, pair it first with **Pair a printer**).',
                s: printSheet(saleOk()),
                enter: 'up',
                acts: [['tap', 'ptr', { hide: ['ptr', 'printoff'], show: ['ptron', 'paper', 'printgo'] }]],
            },
            {
                cap: 'Pick the paper size that matches your roll and tap **Print Receipt**.',
                acts: [['tap', 'pp1', { on: 'pp1', off: 'pp0' }], ['tap', 'printgo']],
            },
            {
                cap: '**Print successful.** Tap **Close/Continue** for the next sale, or **Print again** for another copy.',
                s: printDone(saleOk()),
                enter: 'up',
                acts: [['tap', 'close']],
            },
            {
                cap: 'To send the receipt instead (for example on WhatsApp), tap **Share Receipt** on the **Send/Print Receipt** pop-up.',
                s: sendSheet(saleOk()),
                enter: 'up',
                acts: [['tap', 'share']],
            },
            {
                cap: 'Choose **Receipt** or **A4 page**, tap **Share** and pick the app to send it with.',
                s: previewPage(),
                acts: [['tap', 'shareit']],
            },
        ],
    };

    // ═══ Pausing and resuming a sale ═══════════════════════════════════════
    const pauseItems = K.cartItem({ name: 'Haansbro Malt milk biscuits', size: '57g', amount: '₦500.00', qty: 2, total: '₦1,000.00' }) +
        K.cartItem({ name: 'Coca Cola Plastic Bottle', size: '50cl', amount: '₦400.00', qty: 1, total: '₦400.00' });
    const pauseList = saleList(pauseItems, '₦1,400.00');
    const pauseSheet = (base) => K.sheet(base,
        K.h('Pause this sale', { big: true }) + K.hint('Enter a name for this sale:') +
        K.input({ icon: 'newCustomer', fl: 'Type a name to attach to this sale', ph: 'Type a name to attach to this sale', a: 'pname', focus: true }) + K.gap(34) +
        btnRow(K.btn('Cancel', { kind: 'line', size: 'mid' }), K.btn('Add as New Paused Sale', { size: 'mid', icon: 'pause', a: 'pausenew' })));

    // Pending Sales → Paused Sales: a closed list that opens to the sale's card
    function pendingPage(o) {
        const head = `<div style="display:flex;gap:8px;align-items:flex-start;margin-top:4px">` +
            `<span style="width:28px;height:28px;flex:0 0 28px;border-radius:50%;background:var(--fd-peach);border:1px solid var(--fd-peach-line);color:#f60;display:flex;align-items:center;justify-content:center">${ic('pause', 13)}</span>` +
            `<div><b style="display:block;font-size:11.5px;font-weight:600;color:#222">Paused Sales</b><span style="font-size:7.5px;color:#9e9e9e">Sales that were paused by the sales rep to finish later.</span></div></div>`;
        const acc = `<div${at('acc')} style="display:flex;align-items:center;gap:6px;padding:9px 10px;border-radius:9px;background:var(--fd-peach);border:1px solid #f60">` +
            `<b style="flex:1;font-size:10.5px;font-weight:600;color:#222">1 sale paused</b><b style="font-size:9.5px;font-weight:600;color:#222">${o.total}</b>${orange(ic('down', 12, 2.6))}</div>`;
        const card = `<div style="padding:9px 10px;border-radius:9px;background:var(--fd-peach);border:1px solid var(--fd-peach-line)">` +
            `<div style="display:flex;gap:8px">${o.num ? numC(o.num, 22) : ''}<div style="flex:1;min-width:0">` +
            `<div class="fd-split"><b style="font-size:10.5px;font-weight:600;color:#222">${o.name}</b><b style="font-size:11px;font-weight:600;color:#222">${o.total}</b></div>` +
            `<span style="font-size:7.5px;color:#9e9e9e">${o.sub}</span></div></div>` +
            `<div style="display:flex;justify-content:flex-end;gap:6px;margin-top:8px">${K.btn('Share', { kind: 'line' })}${K.btn('Discard', { kind: 'line' })}${K.btn('Resume', { a: 'resumebtn' })}</div></div>`;
        return K.page({ left: 'back', title: 'Pending Sales', sub: 'For: Mega Stores' }, head + acc + later('pcard', card)) + K.tabbar(0);
    }

    D['sale-pause'] = {
        title: 'Pausing and resuming a sale',
        steps: [
            {
                cap: 'With products on the sales list, tap **Pause**.',
                s: pauseList,
                acts: [['tap', 'pause']],
            },
            {
                cap: 'Under **Pause this sale**, type a name you’ll recognise, like “Lady in red”.',
                s: pauseSheet(pauseList),
                enter: 'up',
                acts: [['type', 'pname', 'Lady in red']],
            },
            {
                cap: 'Tap **Add as New Paused Sale**. (If you paused a sale before, **Add to existing Paused sale** joins this one to it.)',
                acts: [['tap', 'pausenew']],
            },
            {
                cap: 'You’re back on the **Sales** page for the next customer. To resume, tap **Resolve Pending Sales**.',
                s: salesPage(1),
                enter: 'back',
                acts: [['tap', 'resume']],
            },
            {
                cap: 'Under **Paused Sales**, tap **1 sale paused** to open the list, then tap **Resume** on the sale.',
                s: pendingPage({ name: 'Lady in red', sub: '3 items - 7/12/2026 14:05', total: '₦1,400.00' }),
                acts: [['tap', 'acc', { show: 'pcard' }], ['tap', 'resumebtn']],
            },
            {
                cap: 'The sale is back on the sales list. Tap **Continue** and finish it as usual.',
                s: pauseList,
                acts: [],
            },
        ],
    };

    // ═══ Owing on a sale ═══════════════════════════════════════════════════
    const custRow = (name, phone, k, on) => `<div${at(on ? '' : 'c-' + k)} style="display:flex;align-items:center;gap:9px;padding:5px 10px;${on ? 'background:var(--fd-peach);' : ''}">` +
        (on ? `<span style="width:14px;height:14px;border-radius:50%;background:#f60;color:#fff;display:flex;align-items:center;justify-content:center">${ic('check', 8, 3)}</span>` : orange(ic('user', 14))) +
        `<div style="font-size:9.5px;color:#333">${name}${phone ? `<span style="display:block;font-size:7.5px;color:#777">${phone}</span>` : ''}</div></div>`;
    const attachSheet = (base) => K.sheet(base,
        K.h('Attach a customer', { big: true }) +
        K.tabs(['Existing customer', 'New customer'], 0, { style: 'boxed', a: 'ct' }) +
        K.input({ icon: 'search', fl: 'Search customers', flShow: true, ph: 'Name or phone number', focus: true }) +
        `<div class="fd-card fd-white fd-bord" style="padding:4px 0">` +
        custRow('Ada Okoro', '08031234567', 'ada') + later('c-ada-on', custRow('Ada Okoro', '08031234567', 'ada', true)) +
        custRow('Bola Ade', '08029876543', 'bola') + custRow('Chidi Eze', '', 'chidi') + '</div>' +
        btnRow(K.btn('Cancel', { kind: 'line', size: 'mid' }),
            K.btn('Attach customer', { kind: 'off', size: 'mid', a: 'attoff' }) + K.btn('Attach customer', { size: 'mid', a: 'attach', style: 'display:none' })));
    const owingSheet = (base, val) => K.sheet(base,
        K.h('Who owes the money?', { big: true }) + swPill('My Customer', 'Me (My Business)', false, 'osw') +
        `<div style="display:flex;align-items:center;gap:8px;margin-top:6px;padding:6px 8px 6px 12px;border-radius:999px;background:#fff;border:1.5px solid var(--fd-peach-line)">${orange(ic('user', 14))}` +
        `<b style="flex:1;font-size:10.5px;font-weight:600;color:#222">Ada Okoro</b><span style="font-size:9px;color:#f60;padding:0 6px">Change</span></div>` +
        `<div style="font-size:10px;color:#333;margin-top:6px">Amount (₦)</div>` +
        K.input({ fl: 'Enter amount being owed', ph: 'Enter amount being owed', val, a: 'oamt' }) + K.gap(12) +
        btnRow(K.btn('Clear', { kind: 'line', size: 'mid' }), K.btn('Attach owing', { kind: val ? 'fill' : 'off', size: 'mid', a: 'attachowing' })));
    const owingBase = confirmList(ci(jeans1), '₦18,000.00');
    const owingWithCust = confirmList(ci(jeans1), '₦18,000.00', { cust: 'Ada Okoro' });

    D['owing'] = {
        title: 'Recording money owed on a sale',
        steps: [
            {
                cap: 'Make the sale as usual and tap **Continue** to get to the confirm list. Tap **Customer**.',
                s: owingBase,
                acts: [['tap', 'customer']],
            },
            {
                cap: 'Under **Existing customer**, find the customer by name or phone number, tap them and tap **Attach customer**. (Someone new? Use **New customer**.)',
                s: attachSheet(owingBase),
                enter: 'up',
                acts: [['tap', 'c-ada', { hide: ['c-ada', 'attoff'], show: ['c-ada-on', 'attach'] }], ['tap', 'attach']],
            },
            {
                cap: 'Now tap **Owing**.',
                s: owingWithCust,
                enter: 'none',
                acts: [['tap', 'owing']],
            },
            {
                cap: 'Under **Who owes the money?**, leave **My Customer** if they owe you, or switch to **Me (My Business)** if you owe them. Enter the amount owed.',
                s: owingSheet(owingWithCust),
                enter: 'up',
                acts: [['type', 'oamt', '5,000']],
            },
            {
                cap: 'Tap **Attach owing**.',
                s: owingSheet(owingWithCust, '5,000'),
                enter: 'none',
                acts: [['tap', 'attachowing']],
            },
            {
                cap: 'The confirm list shows who owes what. Tap **Continue**.',
                s: confirmList(ci(jeans1), '₦18,000.00', { cust: 'Ada Okoro owes ₦5,000.00' }),
                enter: 'none',
                acts: [['tap', 'continue']],
            },
            {
                cap: 'The payment page only asks for what is paid now. Tick **Cash** (or another method) and tap **Continue**.',
                s: payPage({ amount: '₦13,000.00', sub: 'Sale total ₦18,000.00 · Ada Okoro owes ₦5,000.00' }),
                acts: [['tap', 'cash', payFx('13,000')], ['tap', 'continue']],
            },
            {
                cap: '**Sale Successful.** The debt is kept in **Menu → Owing Records**.',
                s: saleOk(),
                enter: 'fade',
                acts: [],
            },
        ],
    };

    // ═══ Selling at a wholesale price (Retail / Wholesale tabs, whole packs) ═══
    const tierBox = `<div style="display:flex;align-items:center;gap:7px;padding:6px 12px 6px 9px;border-radius:14px;border:2px solid #f60;background:var(--fd-peach)">` +
        `<span class="fd-radio fd-on"></span><div style="flex:1;min-width:0"><b style="display:block;font-size:9.5px;font-weight:600;color:#222">12 items for ₦19,800.00</b>` +
        `<span style="font-size:7.5px;color:#9e9e9e">One Carton (1)</span></div><span style="font-size:9px;color:#f60">@ ₦1,650.00 each</span></div>`;
    const packs = (n) => `<b>${n} pack${n === 1 ? '' : 's'}</b> of <b>12</b> = <b>${n * 12} items</b>`;
    function volPage(ws) {
        return K.top({ left: 'back' }) +
            `<div class="fd-pg fd-mid" style="gap:8px;padding-bottom:40px">` +
            K.pbar('6151100000054') + `<div class="fd-pname">Peak Milk Tin</div><div class="fd-pline">Size: <b>400g</b></div>` +
            `<div style="padding:0 22px">${K.tabs(['Retail', 'Wholesale'], ws ? 1 : 0, { a: 'wt' })}</div>` +
            (ws ? tierBox + `<div class="fd-hint"${at('packs')}>${packs(1)}</div>` : `<div class="fd-pline">Retail Price: <b>${money('₦1,800.00')}</b></div>`) +
            stpBox(1, 'qty', 'plus') +
            `<div class="fd-price">Total Price: <b${at('price')}>${money(ws ? '₦19,800.00' : '₦1,800.00')}</b></div>` +
            `<div class="fd-hint">You have <b${at('left')}>${ws ? 52 : 63}</b> <span class="fd-or" style="font-style:italic">Peak Milk Tin</span> left in your store</div>` +
            K.btn('Add to Sales List', { size: 'mid', a: 'add', style: 'margin-top:10px' }) + '</div>';
    }
    const packsTip = (base) => K.sheet(base,
        `<span style="align-self:center;color:#f60;display:flex">${ic('archive', 30, 1.8)}</span>` + K.h('Selling in packs', { big: true }) +
        K.lead('Use <b>+</b> and <b>−</b> to add or remove whole packs of the wholesale price you picked. The total updates as you go.<br><br>To sell a quantity that isn’t whole packs, use the <b>Retail</b> tab.') +
        K.check('Don’t show this again', { style: 'justify-content:center' }) + K.btn('Got it', { size: 'full', a: 'gotit' }), { x: false });
    const wsList = saleList(K.cartItem({ name: 'Peak Milk Tin', size: '400g', sub: 'Wholesale price: ₦1,650.00', qty: 36, total: '₦59,400.00', a: 'l-peak' }), '₦59,400.00');

    D['wholesale-sale'] = {
        title: 'Selling at a wholesale price',
        steps: [
            {
                cap: 'Make a sale as usual: tap **Tap here to search for a product** (or scan the product).',
                s: salesPage(),
                acts: [['tap', 'search']],
            },
            {
                cap: 'Type the product’s name and tap it.',
                s: searchPage('', ['peak']),
                acts: [['type', 'q', 'Peak'], ['tap', 'r-peak']],
            },
            {
                cap: 'A product with wholesale prices has **Retail** and **Wholesale** tabs. **Retail** is the normal single-item price. Tap **Wholesale**.',
                s: volPage(false),
                acts: [['tap', 'wt1']],
            },
            {
                cap: 'The first time, **Selling in packs** explains how it works. Tap **Got it**.',
                s: packsTip(volPage(true)),
                enter: 'up',
                acts: [['tap', 'gotit']],
            },
            {
                cap: 'With one wholesale price, it is picked for you (with several, tap the one you want). Tap **+** to add whole packs.',
                s: volPage(true),
                enter: 'none',
                acts: [
                    ['tap', 'plus', { text: [['stp', stp(2, 'qty', 'plus')], ['packs', packs(2)], ['price', money('₦39,600.00')], ['left', '40']] }],
                    ['tap', 'plus', { text: [['stp', stp(3, 'qty', 'plus')], ['packs', packs(3)], ['price', money('₦59,400.00')], ['left', '28']] }],
                ],
            },
            {
                cap: 'The line shows the packs (**3 packs of 12 = 36 items**) and the **Total Price**. Tap **Add to Sales List**.',
                acts: [['tap', 'add']],
            },
            {
                cap: 'The item is on the sales list at its **Wholesale price**. To change the number of packs, tap it.',
                s: wsList,
                acts: [['tap', 'l-peak']],
            },
            {
                cap: 'Set the packs and tap **Confirm**. Then tap **Continue** and finish the sale as usual.',
                s: qtySheet(wsList, { name: 'Peak Milk Tin 400g', val: 3, pack: 12, stock: 64 }),
                enter: 'up',
                acts: [],
            },
        ],
    };

    // ═══ Sending a sale to checkout ════════════════════════════════════════
    const transferItems = K.cartItem(jeans1) + K.cartItem(coke4);
    const staffRow = (name, a) => `<div${at(a)} style="display:flex;align-items:center;gap:9px;padding:9px 12px;border-radius:999px;background:#fff;border:1px solid #f60">` +
        `${orange(g('newCustomer', 14))}<span style="flex:1;font-size:10.5px;color:#222">${name}</span>${chev}</div>`;
    const pickSheet = (base) => K.sheet(base,
        K.h('Transfer to Checkout', { big: true }) + K.lead('Tap a checkout staff member to send this sale to them.') + K.gap(6) +
        staffRow('Mosky Bambo', 'pt-mosky') + K.gap(120));
    const emptyList = K.top({ left: 'back' }) + `<div class="fd-pg fd-tight" style="padding-top:2px">${K.note('Your sales list is empty. Search or scan a product to add it.')}</div>` + saleFoot('₦0.00');
    const sentSheet = (base) => K.sheet(base,
        K.h('Sent to checkout', { big: true }) + K.gap(8) + numC(1, 54) + K.gap(8) +
        K.lead('The sale (₦19,600.00) is with Mosky Bambo at checkout.') + K.gap(96) + K.btn('New sale', { size: 'mid', a: 'newsale' }));

    D['sale-transfer'] = {
        title: 'Sending a sale to checkout',
        steps: [
            {
                cap: 'Add the products to the sale as usual. On the sales list, tap **Find Checkout**. ShopKite looks for checkout staff on your Wi-Fi.',
                s: saleList(transferItems, '₦19,600.00'),
                acts: [['tap', 'checkout', { text: ['checkout', `<span style="color:#9e9e9e;display:inline-flex;align-items:center;gap:5px">${ic('wifi', 11)}Searching...</span>`] }], ['wait', 700]],
            },
            {
                cap: 'Once one is found, the button says **Transfer to Checkout**. Tap it.',
                s: saleList(transferItems, '₦19,600.00', { transfer: true }),
                enter: 'none',
                acts: [['tap', 'transfer']],
            },
            {
                cap: 'Tap the checkout staff member to send the sale to.',
                s: pickSheet(saleList(transferItems, '₦19,600.00', { transfer: true })),
                enter: 'up',
                acts: [['tap', 'pt-mosky']],
            },
            {
                cap: '**Sent to checkout**, with the sale’s number at that checkout today. Tap **New sale** for the next customer.',
                s: sentSheet(emptyList),
                enter: 'up',
                acts: [['tap', 'newsale']],
            },
        ],
    };

    // ═══ Completing a sale sent to checkout ════════════════════════════════
    const incoming = (base) => K.sheet(base,
        K.h('New sale for checkout', { big: true }) + K.gap(4) + numC(1, 44) + K.gap(2) +
        K.lead('Tap a sale to complete it. The others stay in Pending Sales.') + K.gap(4) +
        `<div${at('in-1')} style="display:flex;align-items:center;gap:7px;padding:6px 10px;border-radius:999px;background:#fff;border:1px solid #f60">` +
        `${numC(1, 18)}${orange(g('newCustomer', 13))}<div style="flex:1;min-width:0"><span style="display:block;font-size:10px;color:#222">Mary Uyor</span>` +
        `<span style="font-size:7.5px;color:#9e9e9e">5 units · 4:12 pm</span></div><b style="font-size:10px;font-weight:600;color:#222">₦19,600.00</b>${chev}</div>` +
        K.gap(56) + btnRow(K.btn('Later', { kind: 'line', size: 'mid', a: 'later' }), K.btn('Pending Sales', { size: 'mid' })));

    D['sale-receive'] = {
        title: 'Completing a sale sent to checkout',
        steps: [
            {
                cap: 'When a sales staff member sends you a sale, **New sale for checkout** pops up. Tap the sale to open it, or **Later** to finish it after the customer in front of you.',
                s: incoming(salesPage()),
                enter: 'up',
                acts: [['tap', 'in-1']],
            },
            {
                cap: 'The sale opens on the confirm list. Check the items and tap **Continue**.',
                s: confirmList(ci(jeans1) + ci(coke4), '₦19,600.00'),
                acts: [['tap', 'continue']],
            },
            {
                cap: 'Take the payment: tick **Cash** (or another method) and tap **Continue**.',
                s: payPage({ amount: '₦19,600.00' }),
                acts: [['tap', 'cash', payFx('19,600')], ['tap', 'continue']],
            },
            {
                cap: '**Sale Successful.**',
                s: saleOk(),
                enter: 'fade',
                acts: [],
            },
            {
                cap: 'Tapped **Later**? The sale waits in **Pending Sales** (tap **Resolve Pending Sales** on the Sales page). Under **Paused Sales**, open the list and tap **Resume**.',
                s: pendingPage({ name: 'From Mary Uyor', sub: '5 items - 7/12/2026 16:12', total: '₦19,600.00', num: 1 }),
                acts: [['tap', 'acc', { show: 'pcard' }], ['tap', 'resumebtn']],
            },
        ],
    };
})();
