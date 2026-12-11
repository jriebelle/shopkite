/*
 * Walkthroughs: supply and expenses. Screens are drawn with the kit in ../faq-demos.js
 * and copy the app's screens; names and amounts are sample data.
 */
(function () {
    'use strict';
    const { K, g, ic, icon, money } = window.FAQ_DEMO_KIT;
    const D = window.FAQ_DEMOS;


    // ── Suppliers ────────────────────────────────────────────────────────────
    const menuOn = (item) => K.menu(K.home({ title: 'Sales', tab: 0 }), { open: ['Supply'], scroll: 60, active: item });

    const supplierForm = (o = {}) =>
        K.page({ left: 'back', title: 'New Supplier' },
            K.input({ icon: 'myBranches', ph: 'Business Name', fl: 'Business Name', val: o.name, a: 'bname' }) +
            K.input({ icon: 'mobile', ph: 'Mobile Number', fl: 'Mobile Number', val: o.mobile, a: 'mobile' }) +
            K.drop({ circ: 'myBranches', circFill: !!o.type, ph: 'Supplier Type', val: o.type, a: 'stype' }) +
            (o.more
                ? K.input({ val: 'Add more info', end: ic('up', 13), a: 'more', style: 'border-color:#ffd9bf' }) +
                  K.input({ icon: 'user', ph: 'First Name', a: 'fname' }) +
                  K.input({ icon: 'user', ph: 'Last Name', a: 'lname' }) +
                  K.input({ icon: 'email', ph: 'Email', fl: 'Email', val: o.email, a: 'email' }) +
                  K.input({ icon: 'mobile', ph: 'Extra Mobile Number', a: 'xmobile' }) +
                  K.input({ icon: 'selectBank', ph: 'Account Details', a: 'acct' }) +
                  K.input({ icon: 'area', ph: 'Address', a: 'addr' })
                : K.input({ val: 'Add more info', end: ic('down', 13), a: 'more', style: 'border-color:#ffd9bf' })),
            K.btn('Add Supplier', { icon: 'supplyRecords', size: 'mid', a: 'save' }));

    const suppliersList = () =>
        K.page({ left: 'back', title: 'Suppliers' },
            K.sum('Total Suppliers: <b>2</b>') +
            K.search({ ph: 'Tap here to search suppliers', btn: 'Add new Supplier', btnA: 'addsup' }) +
            K.li({ title: 'Mega Supplies Ltd', sub: '08158523691', a: 'sup-mega' }) +
            K.li({ title: 'Prosper Ventures', sub: '08038382787', a: 'sup-prosper' }));

    const supplierDetails = (o = {}) =>
        K.page({ left: 'back', title: o.name || 'Mega Supplies Ltd' },
            K.card(
                K.kv('Name', o.person || '-') + K.kv('Mobile', o.mobile || '08158523691') + K.kv('Extra Mobile', '-') +
                K.kv('Email Address', o.email || '-') + K.kv('Supplier Type', 'Distributor') + K.kv('Address', '-') +
                K.kv('Account Details', '-'), { cls: 'bord' }) +
            K.btn('Edit', { size: 'mid', a: 'edit', style: 'align-self:center;margin-top:8px' }));

    D['add-supplier'] = {
        title: 'Adding a supplier',
        steps: [
            {
                cap: 'Open the **Menu**, open **Supply** and tap **New Supplier**.',
                s: menuOn(),
                enter: 'up',
                acts: [['tap', 'mi-new-supplier']],
            },
            {
                cap: 'Enter the supplier’s **Business Name** and **Mobile Number**.',
                s: supplierForm(),
                acts: [['type', 'bname', 'Prosper Ventures'], ['type', 'mobile', '08038382787']],
            },
            {
                cap: 'Choose the **Supplier Type**: **Distributor** or **Wholesale**.',
                s: supplierForm({ name: 'Prosper Ventures', mobile: '08038382787' }) + K.ddList(['Distributor', 'Wholesale'], { a: 'ty', top: 196, left: 56 }),
                enter: 'none',
                acts: [['tap', 'ty1']],
            },
            {
                cap: 'Tap **Add more info** to add a name, email, extra mobile number, account details or address (all optional).',
                s: supplierForm({ name: 'Prosper Ventures', mobile: '08038382787', type: 'Wholesale', more: true }),
                enter: 'none',
                acts: [['type', 'email', 'sales@prosper.ng']],
            },
            {
                cap: 'Tap **Add Supplier**.',
                acts: [['tap', 'save']],
            },
            {
                cap: '**New Supplier Added Successfully.** You can now pick this supplier when you record a supply.',
                s: K.ok('New Supplier Added Successfully'),
                enter: 'fade',
                acts: [],
            },
        ],
    };

    const updateSupplier = () =>
        K.page({ left: 'back', title: 'Update Supplier', scroll: 'form' },
            K.input({ icon: 'myBranches', fl: 'Business Name', val: 'Mega Supplies Ltd', a: 'bname' }) +
            K.input({ icon: 'user', ph: 'First Name', fl: 'First Name', a: 'fname' }) +
            K.input({ icon: 'user', ph: 'Last Name', fl: 'Last Name', a: 'lname' }) +
            K.input({ icon: 'email', ph: 'Email', fl: 'Email', a: 'email' }) +
            K.input({ icon: 'mobile', fl: 'Mobile Number', val: '08158523691', a: 'mobile' }) +
            K.input({ icon: 'mobile', ph: 'Extra Mobile Number', fl: 'Extra Mobile Number', a: 'xmobile' }) +
            K.drop({ circ: 'myBranches', circFill: true, val: 'Distributor', a: 'stype' }) +
            K.input({ icon: 'selectBank', ph: 'Account Details', fl: 'Account Details', a: 'acct' }) +
            K.input({ icon: 'area', ph: 'Address', fl: 'Address', a: 'addr' }),
            K.btn('Update Supplier', { icon: 'supplyRecords', size: 'mid', a: 'save' }));

    D['update-supplier'] = {
        title: 'Updating a supplier',
        steps: [
            {
                cap: 'Open the **Menu**, open **Supply** and tap **List of Suppliers**.',
                s: menuOn(),
                enter: 'up',
                acts: [['tap', 'mi-list-of-suppliers']],
            },
            {
                cap: 'Tap the supplier you want to change.',
                s: suppliersList(),
                acts: [['tap', 'sup-mega']],
            },
            {
                cap: 'Check their details and tap **Edit**.',
                s: supplierDetails(),
                acts: [['tap', 'edit']],
            },
            {
                cap: 'Change what you need, like the contact’s **First Name** or **Email**.',
                s: updateSupplier(),
                acts: [['type', 'fname', 'Musa'], ['type', 'email', 'orders@megasupplies.ng']],
            },
            {
                cap: 'Tap **Update Supplier**.',
                acts: [['tap', 'save']],
            },
            {
                cap: '**Supplier Updated Successfully.**',
                s: K.ok('Supplier Updated Successfully'),
                enter: 'fade',
                acts: [],
            },
        ],
    };

    // ── New Supply ───────────────────────────────────────────────────────────
    const smallNote = (html) => `<span style="display:block;font-size:7.5px;color:#666;text-align:center">${html}</span>`;

    const supplyProduct = (o = {}) =>
        K.page({ left: 'back', scroll: 'pp' },
            `<div class="fd-t1" style="text-align:center">Coca Cola Plastic Bottle</div>` +
            `<div class="fd-pline" style="text-align:center">Barcode: <b>5449000000996</b></div>` +
            `<div class="fd-pline" style="text-align:center">Size: <b>50cl</b></div>` +
            K.stepper({ label: 'Total Quantity Supplied/Bought', val: o.qty || '0', a: 'qty', minus: !!o.qty, note: 'Total quantity: <b class="fd-or">24</b>' }) +
            K.stepper({ label: 'Total Cost of Product Supply(₦)', val: o.cost || '0', a: 'cost', minus: !!o.cost,
                note: smallNote(`New cost price: <b class="fd-or"${o.cost ? '' : ' data-a="newcost"'}>${o.newCost || '₦0.00'}</b>`) + smallNote('Current cost price: <b class="fd-or">₦280.00</b>'), noteA: 'costnote' }) +
            K.stepper({ label: 'Unit/Selling Price (₦)', val: o.sell || '400', a: 'sell', minus: true }) +
            K.stepper({ label: 'Minimum Quantity', val: o.min || '1', a: 'min', minus: true }) +
            K.btn('Add Wholesale Price', { kind: 'line', size: 'mid', a: 'ws', style: 'align-self:center' }) +
            K.date({ ph: 'Expiry date (optional)', val: o.exp, a: 'exp', pickA: 'pickexp' }) +
            K.drop({ circ: 'myBranches', circFill: true, fl: 'Supply to', val: 'Mega Stores', a: 'to' }) + K.gap(30),
            K.btn('Add to Supply list', { size: 'full', icon: 'products', a: 'addlist' }));

    const supplyListItem = `<div class="fd-card fd-bord" style="display:flex;justify-content:space-between;gap:8px" data-a="item">` +
        `<div><b style="font-size:10.5px;color:#333">Coca Cola Plastic Bottle 50cl</b><span style="display:block;font-size:9px;color:#333;margin-top:2px">100 x ₦300.00 cost</span>` +
        `<span style="display:block;font-size:8px;color:#888">Sells at ₦400.00 each</span></div>` +
        `<div style="text-align:right"><b style="font-size:11px;color:#333">₦30,000.00</b><span style="display:block;color:#f60;margin-top:5px">${ic('trash', 13)}</span></div></div>`;

    const tapField = (label, val, a, end) => K.input({ fl: label, flShow: true, val, ph: val ? '' : '', a, end: end || ic('down', 13) });

    const confirmSupply = (o = {}) =>
        K.page({ left: 'back', title: 'Confirm Supply' },
            K.card(K.row('Products', '1') + K.row('Units', '100') + K.row('Total cost', '<b>₦30,000.00</b>'), { cls: 'bord' }) +
            (o.supplier ? tapField('Supplier', o.supplier, 'supplier') : K.input({ ph: 'Add Supplier', end: ic('down', 13), a: 'supplier' })) +
            K.input({ ph: 'Amount paid to supplier (₦)', fl: 'Amount paid to supplier (₦)', val: o.paid, a: 'paid' }) +
            tapField('Supply date', '7/Dec/2026', 'sdate', ic('cal', 13)) +
            (o.owing ? tapField('Balance due on', o.due || '', 'due', ic('cal', 13)) : '') +
            K.input({ ph: 'Remarks (optional)', fl: 'Remarks (optional)', val: o.remarks, a: 'remarks', tall: true }),
            K.btn('Confirm Supply', { size: 'full', a: 'confirm' }));

    D['supply'] = {
        title: 'Recording a supply',
        steps: [
            {
                cap: 'Open the **Menu**, open **Supply** and tap **New Supply**.',
                s: menuOn(),
                enter: 'up',
                acts: [['tap', 'mi-new-supply']],
            },
            {
                cap: 'Tap the search box to find the product, or tap **SCAN PRODUCT BARCODE** to scan it.',
                s: K.home({ title: 'New Supply', left: 'back', tab: null }),
                acts: [['tap', 'search']],
            },
            {
                cap: 'Search for the product and tap it. (Not in your store yet? Use **Tap here to add it**.)',
                s: K.searchHead({}) + '<div class="fd-pg fd-tight" style="gap:6px">' +
                    K.result({ name: 'Coca Cola Plastic Bottle', size: '50cl', price: money('₦400.00'), stock: '24 left', a: 'res' }) +
                    K.cantFind('', { add: true }) + '</div>',
                acts: [['type', 'q', 'coca'], ['tap', 'res']],
            },
            {
                cap: 'Enter the **Total Quantity Supplied/Bought** and the **Total Cost of Product Supply**. ShopKite shows the **New cost price** per unit.',
                s: supplyProduct(),
                acts: [['type', 'qty', '100'], ['type', 'cost', '30,000', { text: ['newcost', '₦300.00'] }]],
            },
            {
                cap: 'Check the **Unit/Selling Price** and **Minimum Quantity**, pick an **Expiry date** if it has one, and tap **Add to Supply list**.',
                s: supplyProduct({ qty: '100', cost: '30,000', newCost: '₦300.00' }),
                enter: 'none',
                acts: [['scroll', 'pp', 120], ['tap', 'addlist']],
            },
            {
                cap: 'On the **Supply List**, add more products with **Search to add** or **Scan to add**, then tap **Continue**.',
                s: K.top({ left: 'back' }) + K.title('Supply List') + `<div class="fd-pg fd-tight">${supplyListItem}</div>` +
                    `<div class="fd-pg fd-tight" style="flex:0 0 auto;padding-bottom:24px"><div class="fd-ctot"><span>Total cost</span><span>${money('₦30,000.00')}</span></div>` +
                    K.btns(K.btn('Search to add', { kind: 'line', icon: 'search', a: 'searchadd' }), K.btn('Scan to add', { kind: 'line', icon: 'scanBarcode', a: 'scanadd' })) +
                    K.btn('Continue', { size: 'full', a: 'continue' }) + '</div>',
                acts: [['tap', 'continue']],
            },
            {
                cap: 'Check the supply. Tap **Add Supplier** and choose who supplied it.',
                s: K.sheet(confirmSupply(),
                    K.h('Select supplier') +
                    `<div class="fd-row" style="justify-content:flex-start;gap:8px;color:#f60;font-weight:600">${ic('plus', 13)}Add Supplier</div>` +
                    K.li({ title: 'Mega Supplies Ltd', sub: '08158523691', chev: false, a: 'pick-mega' }) +
                    K.li({ title: 'Prosper Ventures', sub: '08038382787', chev: false }), { x: false, white: true }),
                enter: 'up',
                acts: [['tap', 'pick-mega']],
            },
            {
                cap: 'Enter the **Amount paid to supplier** (0 if nothing). If you still owe, pick the date in **Balance due on**. Add **Remarks** if you like, then tap **Confirm Supply**.',
                s: confirmSupply({ supplier: 'Mega Supplies Ltd', owing: true }),
                enter: 'back',
                acts: [['type', 'paid', '20,000'], ['tap', 'due', { text: ['due', '<span class="fd-fl">Balance due on</span><span class="fd-v">21/Dec/2026</span><span class="fd-end">' + ic('cal', 13) + '</span>'] }], ['tap', 'confirm']],
            },
            {
                cap: '**New Supply Recorded Successfully.** The stock and cost price are updated, and the supply is in **Supply Records**.',
                s: K.ok('New Supply Recorded Successfully'),
                enter: 'fade',
                acts: [],
            },
        ],
    };

    // ── Supply Records ───────────────────────────────────────────────────────
    const SUPPLIES = [
        ['7/Dec/2026', '1 product', 'MEG-747T-SUP-8', 'Mega Supplies Ltd', '₦30,000.00', 'Owing ₦10,000.00', 'r-sup8'],
        ['1/Dec/2026', '1 product', 'MEG-747T-SUP-7', 'Mega Supplies Ltd', '₦300,000.00', '6:00 PM', 'r-sup7'],
        ['19/Nov/2026', '2 products', 'MEG-LZHY-SUP-6', 'Prosper Ventures', '₦35,000.00', 'Owing ₦35,000.00', 'r-sup6'],
        ['14/Nov/2026', '2 products', 'MEG-LZHY-SUP-5', 'Prosper Ventures', '₦60,000.00', '9:54 AM', 'r-sup5'],
        ['13/Nov/2026', '1 product', 'MEG-22WA-SUP-4', 'Prosper Ventures', '₦300,000.00', '4:45 PM', 'r-sup4'],
    ];

    const supplyRow = ([date, n, no, sup, amt, right, a]) =>
        `<div class="fd-card fd-bord" style="display:flex;align-items:center;gap:6px;padding:7px 9px"${a ? ` data-a="${a}"` : ''}>` +
        `<div style="flex:1;min-width:0"><span style="display:block;font-size:9px;color:#333">${date}</span><span style="display:block;font-size:7.5px;color:#999">${n}</span></div>` +
        `<div style="flex:1.2;display:flex;flex-direction:column;align-items:center;gap:2px">${K.tag(no, 'soft')}<span style="font-size:7.5px;color:#f60;font-weight:600">${sup}</span></div>` +
        `<div style="flex:1;text-align:right"><b style="display:block;font-size:9.5px;color:#333">${amt}</b><span style="display:block;font-size:7.5px;color:${right.startsWith('Owing') ? '#e53935' : '#999'}">${right}</span></div></div>`;

    const supplierChip = (name) => name
        ? `<span class="fd-b fd-mid" style="align-self:center;gap:5px" data-a="supchip">${ic('box', 12)}${name}${ic('x', 11)}</span>`
        : `<span class="fd-b fd-line fd-mid" style="align-self:center;gap:5px" data-a="supchip">${ic('box', 12)}All suppliers${ic('down', 11)}</span>`;

    const recordsPage = (o = {}) => {
        const rows = (o.rows || SUPPLIES);
        return K.page({ left: 'back', title: 'Supply Records' },
            `<div class="fd-card" style="text-align:center;padding:6px"><span style="display:block;font-size:8px;color:#666">Total:</span>` +
            `<span style="font-size:15px;font-weight:600;color:#333">${money(o.total || '₦725,000.00')}</span><span style="display:block;font-size:7.5px;color:#999">${o.count || '5 supply records'}</span></div>` +
            K.btn('Select Date Duration', { kind: 'line', size: 'mid', a: 'dates', style: 'align-self:center' }) +
            `<div class="fd-split" style="justify-content:center;gap:6px">${K.tag('From: <b>' + (o.from || '8/Sep/2026') + '</b>', 'soft')}${K.tag('To: <b>7/Dec/2026</b>', 'soft')}</div>` +
            `<div class="fd-sr"><span class="fd-srch" data-a="srch">${ic('search', 11)}<span>Search</span></span>${K.circ('filter')}${K.input({ val: o.filter || 'All', end: 'down', a: 'show' })}</div>` +
            supplierChip(o.supplier) +
            rows.map(supplyRow).join(''),
            K.btn('New Supply', { size: 'mid', icon: 'plus', a: 'newsupply' }));
    };

    const supplyDetails = (o = {}) => {
        const cell = (l, v, end, color) => `<div style="${end ? 'text-align:right' : ''}"><span style="display:block;font-size:7.5px;color:#999">${l}</span><span style="font-size:10px;color:${color || '#333'}">${v}</span></div>`;
        const pair = (a, b) => `<div class="fd-split" style="padding:4px 0;border-bottom:1px solid #f6dccb">${a}${b}</div>`;
        const paid = o.paid || '₦20,000.00';
        return K.page({ left: 'back', scroll: 'det' },
            K.card(
                pair(cell('Total cost:', `<b style="font-size:13px">${money('₦30,000.00')}</b>`), cell('Amount paid:', money(paid), true)) +
                pair(o.owing === false ? cell('Status:', 'Paid in full') : cell('Owing:', money(o.owing || '₦10,000.00'), false, '#e68a00'), cell('Qty of Items', '100', true)) +
                pair(cell('Supplied by:', 'Mega Supplies Ltd'), cell('Supply No:', 'MEG-747T-SUP-8', true)) +
                pair(cell('Recorded by:', 'Joshua Riebelle'), cell('Supply date:', '7/Dec/2026', true)) +
                `<div class="fd-split" style="padding:4px 0">${cell('Remarks:', '-')}${cell('Balance due on:', '21/Dec/2026', true)}</div>`,
                { cls: 'bord', style: 'padding:4px 12px' }) +
            `<div class="fd-card fd-bord" style="display:flex;align-items:center;gap:8px;background:#fff"><div style="font-size:8px;color:#999">Qty<br><span style="font-size:9.5px">100</span></div>` +
            `<div style="flex:1;text-align:center"><span style="font-size:9.5px;color:#333">Coca Cola Plastic Bottle 50cl</span><span style="display:block;font-size:7px;color:#aaa">₦300.00 each · sells at ₦400.00</span></div><b style="font-size:9.5px">${money('₦30,000.00')}</b></div>` +
            K.card(`<b style="font-size:11px;color:#333">${o.payments ? 'Payments (2)' : 'Payment'}</b>` +
                K.split(`<span style="font-size:9px;color:#999">Initial payment<br><small>Cash · 4:12 PM, 7/Dec/2026</small></span>`, `<b style="font-size:9.5px">₦20,000.00</b>`) +
                (o.payments ? K.split(`<span style="font-size:9px;color:#999">Paid towards the debt<br><small>Bank Transfer · 10:05 AM, 8/Dec/2026</small></span>`, `<b style="font-size:9.5px">₦10,000.00</b>`) +
                    K.split(`<span style="font-size:9px;color:#999">Total paid</span>`, `<b style="font-size:9.5px">₦30,000.00</b>`) : ''),
                { cls: 'bord', style: 'display:flex;flex-direction:column;gap:5px' }),
            (o.owing === false ? '' : K.btn('Record Payment', { size: 'full', icon: 'paymentMethod', a: 'recpay' })) +
            K.split(K.btn('Print', { kind: 'line', icon: 'print', a: 'print', style: 'flex:1' }), K.btn('Refund', { kind: 'line', icon: 'supplyRecords', a: 'refund', style: 'flex:1' })));
    };

    const chip = (t, on, a) => `<span class="fd-b ${on ? '' : 'fd-line'}" style="height:22px;padding:0 12px;font-size:9px"${a ? ` data-a="${a}"` : ''}>${t}</span>`;

    D['supply-records'] = {
        title: 'Supply records and paying a supplier',
        steps: [
            {
                cap: 'Open the **Menu**, open **Supply** and tap **Supply Records**.',
                s: menuOn(),
                enter: 'up',
                acts: [['tap', 'mi-supply-records']],
            },
            {
                cap: 'Your supplies are listed with their total. Tap **Select Date Duration** to choose the dates to see.',
                s: recordsPage(),
                acts: [['tap', 'dates']],
            },
            {
                cap: 'Tap **Search** to find a supply by its number, or use the list to show **Owing**, **Supplier owes** or **Refunded** supplies.',
                s: recordsPage() + K.ddList(['All', 'Owing', 'Supplier owes', 'Refunded'], { on: 0, a: 'f', top: 262, left: 150 }),
                enter: 'none',
                acts: [['tap', 'f1']],
            },
            {
                cap: 'Tap a supply to see its details.',
                s: recordsPage({ filter: 'Owing', total: '₦65,000.00', count: '2 supply records', rows: [SUPPLIES[0], SUPPLIES[2]] }),
                enter: 'none',
                acts: [['tap', 'r-sup8']],
            },
            {
                cap: 'The details show what it cost, what you paid and what you still owe. Tap **Record Payment**.',
                s: supplyDetails(),
                acts: [['tap', 'recpay']],
            },
            {
                cap: 'Enter the **Amount paid**, choose how you paid, and tap **Record Payment**.',
                s: K.sheet(supplyDetails(),
                    K.h('Record Payment', { big: true }) +
                    K.lead('You owe Mega Supplies Ltd ₦10,000.00 on this supply. How much did you pay?') +
                    K.input({ fl: 'Amount paid', flShow: true, ph: '₦', center: true, a: 'amt' }) +
                    `<div style="display:flex;flex-wrap:wrap;justify-content:center;gap:6px">${chip('Cash', false, 'cash')}${chip('Bank Transfer', false, 'bank')}<span style="display:none" data-a="bankon">${chip('Bank Transfer', true)}</span>${chip('+ Add payment method')}</div>` +
                    K.two(K.btn('Cancel', { kind: 'line' }), K.btn('Record Payment', { a: 'paybtn' })), { x: false }),
                enter: 'up',
                acts: [['type', 'amt', '₦10,000'], ['tap', 'bank', { hide: 'bank', show: 'bankon' }], ['tap', 'paybtn']],
            },
            {
                cap: '**Payment recorded.** The supply now shows **Paid in full** and the payment is listed.',
                s: K.sheet(supplyDetails({ owing: false, paid: '₦30,000.00', payments: true }),
                    K.h('Payment recorded', { big: true }) + K.lead('₦10,000.00 paid to Mega Supplies Ltd.') + K.gap(30)),
                enter: 'up',
                acts: [],
            },
        ],
    };

    const refundPage = (o = {}) => {
        const hid = (on) => (on ? '' : 'display:none;');
        const box = (on, a) => `<span data-a="${a}" style="${hid(on)}width:12px;height:12px;border:1.5px solid ${o.sel || a === 'tick' ? '#f60' : '#555'};border-radius:2px;display:${on ? 'inline-flex' : 'none'};align-items:center;justify-content:center;color:#fff;background:${a === 'ticked' ? '#f60' : 'transparent'};flex-shrink:0">${a === 'ticked' ? ic('check', 9, 3) : ''}</span>`;
        return K.page({ left: 'back', title: 'Refund Supply', sub: 'Supply: MEG-747T-SUP-8 · Mega Supplies Ltd' },
            K.note('Choose what goes back to the supplier. Refunds can’t be undone, so choose the quantities carefully.') +
            K.btn(o.sel ? 'Deselect All' : 'Select All', { kind: 'line', size: 'mid', style: 'align-self:flex-end' }) +
            `<div class="fd-card fd-bord"><div style="display:flex;align-items:center;gap:7px">${box(!o.sel, 'tick')}${box(!!o.sel, 'ticked')}` +
            `<div style="flex:1"><b style="font-size:10px;color:#333">Coca Cola Plastic Bottle 50cl</b><span style="display:block;font-size:7.5px;color:#999">100 at ₦300.00 each</span></div>` +
            `<span data-a="qtybox" style="${hid(o.sel)}display:${o.sel ? 'inline-flex' : 'none'};align-items:center;gap:4px;color:#f60">${ic('minus', 13)}<b style="border:1.5px solid #f60;border-radius:7px;padding:3px 9px;color:#333;background:#fff;font-size:10px">24</b>${ic('plus', 13)}</span></div>` +
            `<div data-a="stock" style="${hid(o.sel)}margin-top:5px">${K.toggle('<span style="font-size:8px;color:#999">Take these out of stock</span>', '', { on: true })}</div></div>` +
            K.input({ ph: 'Reason for refund', fl: 'Reason for refund', val: o.reason, a: 'reason' }),
            `<div style="text-align:center;font-size:10px;color:#333" data-a="rtotal">Refund total: <b>${o.sel ? '₦7,200.00' : '₦0.00'}</b></div>` +
            `<span style="${hid(!o.sel)}display:${o.sel ? 'none' : 'flex'}" class="fd-b fd-off fd-full" data-a="confoff">Confirm Refund</span>` +
            `<span style="display:${o.sel ? 'flex' : 'none'}" class="fd-b fd-full" data-a="confirm">Confirm Refund</span>`);
    };

    D['supply-refund'] = {
        title: 'Refunding a supply',
        steps: [
            {
                cap: 'In **Supply Records**, tap the supply you’re returning products from.',
                s: recordsPage(),
                acts: [['tap', 'r-sup8']],
            },
            {
                cap: 'Tap **Refund**.',
                s: supplyDetails(),
                acts: [['tap', 'refund']],
            },
            {
                cap: 'Tick the products going back and set how many. Leave the switch on to **Take these out of stock**, or turn it off if they’re **Already out of stock (e.g. damaged)**.',
                s: refundPage(),
                acts: [['tap', 'tick', { hide: ['tick', 'confoff'], show: ['ticked', 'qtybox', 'stock', 'confirm'], text: ['rtotal', 'Refund total: <b>₦7,200.00</b>'] }], ['wait', 200]],
            },
            {
                cap: 'Enter the **Reason for refund** and tap **Confirm Refund**.',
                acts: [['type', 'reason', 'Two cartons damaged'], ['tap', 'confirm']],
            },
            {
                cap: 'The refund is **Taken off what you owe the supplier** first. If it’s more than you owe, enter what is **Paid back by the supplier now**. Enter your PIN and tap **Refund**.',
                s: K.sheet(refundPage({ sel: true, reason: 'Two cartons damaged' }),
                    K.h('Confirm refund', { big: true }) +
                    K.split('<span style="font-size:9px;color:#888">Refund value</span>', '<span style="font-size:9px">₦7,200.00</span>') +
                    K.split('<span style="font-size:9px;color:#888">Taken off what you owe the supplier</span>', '<span style="font-size:9px">₦7,200.00</span>') +
                    K.split('<span style="font-size:9px;color:#888">To pay back</span>', '<b style="font-size:9px">₦0.00</b>') +
                    K.input({ fl: 'Your PIN', flShow: true, center: true, a: 'pin' }) +
                    K.two(K.btn('Cancel', { kind: 'line' }), K.btn('Refund', { a: 'dorefund' })), { x: false }),
                enter: 'up',
                acts: [['type', 'pin', '••••'], ['tap', 'dorefund']],
            },
            {
                cap: '**Supply Refund Successful.** The products are taken out of stock and the refund shows on the supply.',
                s: K.ok('Supply Refund Successful'),
                enter: 'fade',
                acts: [],
            },
        ],
    };

    D['supplier-records'] = {
        title: 'Finding a supplier’s supplies',
        steps: [
            {
                cap: 'Open the **Menu**, open **Supply** and tap **Supply Records**.',
                s: menuOn(),
                enter: 'up',
                acts: [['tap', 'mi-supply-records']],
            },
            {
                cap: 'Tap **All suppliers**.',
                s: recordsPage(),
                acts: [['tap', 'supchip']],
            },
            {
                cap: 'In **Choose a supplier**, type the name and tap the supplier.',
                s: K.sheet(recordsPage(),
                    K.h('Choose a supplier', { big: true }) +
                    K.input({ icon: 'search', ph: 'Type a supplier’s name', a: 'sq' }) +
                    `<div class="fd-row" style="justify-content:flex-start;gap:9px;padding:8px 4px" data-a="ch-prosper"><span style="color:#f60;display:flex">${ic('box', 14)}</span>Prosper Ventures</div>`),
                enter: 'up',
                acts: [['type', 'sq', 'Pros'], ['tap', 'ch-prosper']],
            },
            {
                cap: 'Only that supplier’s supplies are listed, with their total. Tap ✕ on the supplier to see all suppliers again.',
                s: recordsPage({ supplier: 'Prosper Ventures', total: '₦395,000.00', count: '3 supply records', rows: SUPPLIES.slice(2) }),
                enter: 'back',
                acts: [],
            },
        ],
    };

    // ── Expenses ─────────────────────────────────────────────────────────────
    const addExpense = (o = {}) =>
        K.page({ left: 'back', title: 'Add Expense' },
            K.input({ icon: 'receipts', fl: 'Expense title', val: o.title || 'MEG-AHI0-6-EXP', a: 'title' }) +
            K.drop({ circ: 'myBranches', circFill: !!o.cat, circA: 'catc', ph: 'Select expense category', val: o.cat, a: 'cat' }) +
            K.input({ icon: 'selectBank', ph: 'Unit cost (₦)', fl: 'Unit cost (₦)', val: o.unit, a: 'unit' }) +
            K.stepper({ label: 'Quantity', val: o.qty || 1, a: 'qty', plusA: 'plus', stpA: 'stp', minus: (o.qty || 1) > 1 }) +
            K.total('Total', o.total || '₦0.00', { valA: 'total' }) +
            K.date({ val: o.date || 'Dec 7, 2026', a: 'date' }) +
            K.input({ icon: 'chatSupport', ph: 'Add description', fl: 'Add description', val: o.desc, a: 'desc' }),
            K.btn('Add to List', { kind: o.ready ? 'fill' : 'off', a: 'add' }));

    const EXPENSES = [
        ['4:20 pm', '7 December', 'Diesel', '₦22,000.00', 'e-diesel'],
        ['11:05 am', '5 December', 'Shop cleaning', '₦5,000.00', 'e-clean'],
        ['9:31 am', '2 December', 'MEG-22WA-EXP-1', '₦15,000.00', 'e-ad'],
    ];
    const expenseRow = ([time, day, title, amt, a]) =>
        `<div class="fd-card fd-bord" style="display:flex;align-items:center;gap:9px;padding:7px 10px" data-a="${a}">` +
        `<div style="text-align:right;font-size:8.5px;color:#999;line-height:1.35">${time}<br>${day}<br>2026</div>` +
        `<span style="width:2px;align-self:stretch;background:#f6dccb"></span>` +
        `<div style="flex:1"><span style="display:block;font-size:10px;color:#333">${title}</span><b style="font-size:10.5px;color:#f60">${money(amt)}</b></div>` +
        `<span style="color:#f60;display:flex">${ic('right', 13, 2.6)}</span></div>`;

    const allExpenses = (o = {}) => {
        const rows = o.rows || EXPENSES;
        return K.page({ left: 'back', title: 'All Expenses' },
            `<div class="fd-card" style="text-align:center;padding:6px"><span style="display:block;font-size:8px;color:#666">Total:</span>` +
            `<span style="font-size:15px;font-weight:600;color:#333" data-a="etotal">${money(o.total || '₦42,000.00')}</span></div>` +
            K.btn('Select Date Duration', { kind: 'line', size: 'mid', a: 'dates', style: 'align-self:center' }) +
            `<div class="fd-split" style="justify-content:center;gap:6px">${K.tag('From: <b>1/Dec/2026</b>', 'soft')}${K.tag('To: <b>7/Dec/2026</b>', 'soft')}</div>` +
            `<div class="fd-sr"><span class="fd-srch" data-a="srch">${ic('search', 11)}<span>${o.q || 'Search'}</span></span>${K.circ('newExpense', { fill: !!o.cat })}${K.input({ ph: 'Expense Category', val: o.cat, end: 'down', a: 'cat' })}</div>` +
            (rows.length ? rows.map(expenseRow).join('') : K.note('No expenses for these dates.')),
            K.btn('Add new Expense', { size: 'mid', icon: 'plus', a: 'addexp' }));
    };

    const expenseDetails = () =>
        K.page({ left: 'back' },
            `<div style="text-align:center"><div style="font-size:15px;color:#333">Diesel</div><div style="font-size:9px;color:#999">Total: <b style="font-size:13px;color:#333;font-weight:500">${money('₦22,000.00')}</b></div></div>` +
            `<div class="fd-card fd-bord" style="display:flex;align-items:center;gap:8px"><div style="flex:1"><span style="display:block;font-size:10px;color:#333">Fuel × 20</span><span style="font-size:8.5px;color:#999">Generator, 20 litres</span></div>` +
            `<span style="width:1.5px;align-self:stretch;background:#f6dccb"></span><b style="font-size:10px;color:#999">${money('₦22,000.00')}</b></div>` +
            K.btn('Delete Expense', { kind: 'line', size: 'mid', a: 'delete', style: 'align-self:center' }));

    D['all-expenses'] = {
        title: 'Viewing your expenses',
        steps: [
            {
                cap: 'Open the **Menu**, open **Expenses** and tap **All Expenses**.',
                s: K.menu(K.home({ title: 'Sales', tab: 0 }), { open: ['Expenses'], scroll: 120 }),
                enter: 'up',
                acts: [['tap', 'mi-all-expenses']],
            },
            {
                cap: 'You see the expenses for the dates shown and their **Total**. Tap **Select Date Duration** to choose other dates.',
                s: allExpenses(),
                acts: [['tap', 'dates']],
            },
            {
                cap: 'To see one kind of expense, choose it in **Expense Category**.',
                s: allExpenses() + K.ddList(['Advertising &amp; Promotion', 'Fuel'], { a: 'c', top: 262, left: 150 }),
                enter: 'none',
                acts: [['tap', 'c1']],
            },
            {
                cap: 'Or tap **Search** and type an expense’s title.',
                s: K.pop(allExpenses({ cat: 'Fuel', total: '₦22,000.00', rows: [EXPENSES[0]] }),
                    `<div style="font-size:12px;color:#333;margin-bottom:8px">Search expenses</div>` + K.input({ ph: 'Title', a: 'title' }) +
                    `<div class="fd-split" style="justify-content:flex-end;gap:16px;margin-top:10px;font-size:10px;color:#f60"><span>Clear</span><span data-a="go">Search</span></div>`),
                enter: 'up',
                acts: [['type', 'title', 'Diesel'], ['tap', 'go']],
            },
            {
                cap: 'Tap an expense to see its details.',
                s: allExpenses({ cat: 'Fuel', q: 'Diesel', total: '₦22,000.00', rows: [EXPENSES[0]] }),
                enter: 'fade',
                acts: [['tap', 'e-diesel']],
            },
            {
                cap: 'The details show each item: category, quantity, description and amount.',
                s: expenseDetails(),
                acts: [],
            },
        ],
    };

    D['delete-expense'] = {
        title: 'Deleting an expense',
        steps: [
            {
                cap: 'In **All Expenses**, tap the expense.',
                s: allExpenses(),
                acts: [['tap', 'e-diesel']],
            },
            {
                cap: 'Tap **Delete Expense**. (Expenses can’t be edited; delete it and record it again if it was wrong.)',
                s: expenseDetails(),
                acts: [['tap', 'delete']],
            },
            {
                cap: '**Delete expense?** Enter your PIN and tap **Delete**.',
                s: K.sheet(expenseDetails(),
                    K.h('Delete expense?', { big: true }) +
                    K.lead('Diesel will be removed. Expenses can’t be edited, so record it again if it was wrong. Enter your PIN to delete it.') +
                    K.input({ fl: 'Your PIN', flShow: true, center: true, a: 'pin' }) +
                    K.two(K.btn('Cancel', { kind: 'line' }), K.btn('Delete', { a: 'del' })), { x: false, top: true }) + K.np(),
                enter: 'up',
                acts: [['type', 'pin', '••••'], ['tap', 'del']],
            },
            {
                cap: 'The expense is deleted and you’re back on **All Expenses**.',
                s: allExpenses({ total: '₦20,000.00', rows: EXPENSES.slice(1) }),
                enter: 'back',
                acts: [],
            },
        ],
    };

    D['expense'] = {
        title: 'Recording an expense',
        steps: [
            {
                cap: 'Open the **Menu**, open **Expenses** and tap **New Expense**.',
                s: K.menu(K.home({ title: 'Sales', tab: 0 }), { open: ['Expenses'], scroll: 120 }),
                enter: 'up',
                acts: [['tap', 'mi-new-expense']],
            },
            {
                cap: 'The **Expense title** starts as the expense’s number. Change it to something you’ll recognise, like “Diesel”.',
                s: addExpense(),
                acts: [['type', 'title', 'Diesel']],
            },
            {
                cap: 'Choose the **expense category**.',
                acts: [['tap', 'cat', { on: 'catc', text: ['cat', '<span class="fd-v">Fuel</span><span class="fd-end">' + ic('down', 13) + '</span>'] }]],
            },
            {
                cap: 'Enter the **Unit cost** and set the **Quantity**. ShopKite works out the **Total**.',
                acts: [['type', 'unit', '1,100'], ['tap', 'plus', { on: 'stp', text: [['qty', '2'], ['total', '₦2,200.00']] }]],
            },
            {
                cap: 'Check the date (tap **Pick date** to change it), add a description (it’s required) and tap **Add to List**.',
                s: addExpense({ title: 'Diesel', cat: 'Fuel', unit: '1,100', qty: 20, total: '₦22,000.00', ready: true }),
                enter: 'none',
                acts: [['type', 'desc', 'Generator, 20 litres'], ['tap', 'add']],
            },
            {
                cap: 'On the **Expense List**, add more with **Add to List**, or tap **Confirm** to save.',
                s: K.top({ left: 'back' }) + K.title('Expense List') +
                    '<div class="fd-pg" style="gap:7px"><div class="fd-split" style="justify-content:center;gap:6px;font-size:12px;color:#333">Diesel' + ic('pencil', 12) + '</div>' +
                    K.cartItem({ name: 'Fuel', sub: 'Generator, 20 litres', qty: 20, total: '₦22,000.00' }) + K.grow() +
                    '<div class="fd-ctot"><span>Total</span><span>' + money('₦22,000.00') + '</span></div>' +
                    K.btn('Add to List', { kind: 'line', size: 'full', a: 'more' }) + K.btn('Confirm', { size: 'full', a: 'confirm' }) + K.gap(10) + '</div>',
                acts: [['tap', 'confirm']],
            },
            {
                cap: '**New Expense Added Successfully.** Find it any time in **Menu → All Expenses**.',
                s: K.ok('New Expense Added Successfully'),
                enter: 'fade',
                acts: [],
            },
        ],
    };
})();
