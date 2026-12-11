/* Walkthroughs: Sales Record, refunds, Pending Sales, owing records. Screens drawn with the kit in ../faq-demos.js; names and amounts are sample data. */
(function () {
    'use strict';
    const { K, g, ic, money } = window.FAQ_DEMO_KIT;
    const D = window.FAQ_DEMOS;

    // ── Small local pieces ─────────────────────────────────────────────────
    const PEACH_LINE = '#ffd9c2';
    const svg = (p, s) => `<svg width="${s || 13}" height="${s || 13}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${p}</svg>`;
    const CLOUD = svg('<path d="M7 18a4.5 4.5 0 0 1-.6-9A6 6 0 0 1 18 8.5a4.5 4.5 0 0 1 0 9.5z"/><polyline points="10 12 12 10 14 12"/><line x1="12" y1="10" x2="12" y2="15"/>');
    const NOTE = svg('<line x1="4" y1="7" x2="15" y2="7"/><line x1="4" y1="11" x2="15" y2="11"/><line x1="4" y1="15" x2="10" y2="15"/><path d="M13 19l7-7 2 2-7 7h-2z"/>');
    const PAUSEC = svg('<circle cx="12" cy="12" r="9"/><line x1="10" y1="9" x2="10" y2="15"/><line x1="14" y1="9" x2="14" y2="15"/>');
    const m2 = (v) => String(v).replace(/(\.\d\d)$/, '<small>$1</small>'); // an amount inside kv2 rows
    const tx = (t, st) => `<span style="${st || ''}">${t}</span>`;
    const grey = (t, st) => `<span style="font-size:7.5px;color:#9a9a9a;line-height:1.35;${st || ''}">${t}</span>`;
    const pill = (t, a, hour) => `<span${a ? ` data-a="${a}"` : ''} style="display:inline-flex;align-items:center;gap:3px;background:${PEACH_LINE};border-radius:10px;padding:2px 7px;font-size:8px;color:#333;white-space:nowrap">${hour ? `<span style="color:#f60;display:flex">${ic('hourglass', 9)}</span>` : ''}${t}</span>`;
    const tiny = (t, o = {}) => K.btn(t, { kind: o.fill ? 'fill' : 'line', size: 'tiny', a: o.a, style: 'height:20px;padding:0 10px;font-size:8px' });
    const bar = (html, a, st) => `<div${a ? ` data-a="${a}"` : ''} style="display:flex;justify-content:flex-end;gap:5px;flex-wrap:wrap;${st || ''}">${html}</div>`;
    const swap = (offA, onA, text, o = {}) =>
        K.btn(text, { kind: 'off', size: o.size || 'full', a: offA }) +
        `<span data-a="${onA}" class="fd-b${o.size === 'mid' ? ' fd-mid' : ' fd-full'}" style="display:none${o.style ? ';' + o.style : ''}">${text}</span>`;

    // The menu over the Sales page
    const menuOver = (o = {}) => K.menu(K.home({ title: 'Sales', tab: 0 }), o);

    // ── Sales Record (filters page) ──────────────────────────────────────────
    const PERIODS = ['Today\'s Sales', 'Yesterday\'s Sales', 'This Week\'s Sales', 'Last Seven (7) Days Sales', 'This Month\'s Sales',
        'Last Thirty (30) Days Sales', 'This Year\'s Sales', 'Specific Date Sales', 'Custom Period'];
    const moreToggle = (open) => `<div class="fd-in" data-a="more" style="border-color:#f60;color:#f60;font-weight:600">` +
        `${ic('sliders', 13)}<span style="flex:1">Add more filters</span><span class="fd-end" style="color:#f60">${ic(open ? 'up' : 'down', 13)}</span></div>`;
    const recordPage = (o = {}) => {
        const filters =
            K.drop({ circ: 'paymentMethod', ph: 'Payment Method', a: 'fpay' }) +
            K.drop({ circ: 'myStaff', ph: 'Staff', a: 'fstaff' }) +
            K.drop({ circ: 'newCustomer', ph: 'Customer', a: 'fcust' }) +
            K.drop({ circ: 'newSupply', ph: 'Refunded/Discounted', a: 'fstat' }) +
            `<div style="text-align:center;font-size:9px;color:#444">Search with receipt number</div>` +
            K.input({ ph: 'Tap here to search sales', a: 'rsearch', end: `<span style="color:#f60;display:flex">${ic('search', 13)}</span>`, style: 'border-color:#999' });
        return K.page({ left: 'back', title: 'Sales Record', mid: !o.open },
            K.drop({ circ: 'clock', circFill: !!o.period, ph: 'Time of Sale', val: o.period, a: 'period' }) +
            moreToggle(o.open) +
            (o.open ? filters : '') +
            K.btn('Clear all filters', { kind: 'line', size: 'mid', a: 'clear' }) +
            (o.dd ? `<div data-a="dd" style="display:none">${K.ddList(PERIODS, { a: 'tp', top: o.ddTop || 205, left: 52, right: 14 })}</div>` : ''),
            K.btn('View Sale Records', { kind: o.period ? 'fill' : 'off', size: 'mid', a: 'view' }));
    };

    // ── Today's Sales (results) ──────────────────────────────────────────────
    const chip = (l, v) => `<span style="background:#fff1e8;border:1px solid ${PEACH_LINE};border-radius:9px;padding:2px 7px;font-size:8px;color:#9a9a9a">${l} <span style="color:#333">${v}</span></span>`;
    const saleRow = (o) => `<div data-a="${o.a || ''}" style="display:flex;align-items:center;justify-content:space-between;gap:6px;background:#fff;border:1px solid ${PEACH_LINE};border-radius:8px;padding:8px 10px">` +
        `<div><div style="font-size:9.5px;color:#333">${o.date || '7/Dec/2026'}</div>${grey(o.items)}</div>` +
        pill(o.receipt, '', o.hour) +
        `<div style="text-align:right"><div style="font-size:12px;font-weight:700;color:#333">${o.amount}</div>${grey(o.time)}</div></div>`;
    const todaysSales = () => K.page({ left: 'back', title: 'Today\'s Sales', tight: true },
        `<div style="display:flex;justify-content:center;gap:8px">${chip('From:', '7/Dec/2026')}${chip('To:', '7/Dec/2026')}</div>` +
        K.card(`<div style="text-align:center;font-size:9px;color:#333">Today's Total:</div>` +
            `<div style="text-align:center;font-size:20px;color:#333">${money('₦23,000.00')}</div>` +
            `<div style="text-align:center;font-size:9px;color:#333;margin-top:2px">Total Profit: <b>${money('₦2,400.00')}</b></div>`, { cls: 'bord' }) +
        saleRow({ a: 'sale1', items: '3 items', receipt: 'MEG-747T-8', amount: '₦4,000.00', time: '4:09 PM' }) +
        saleRow({ items: '1 item', receipt: 'MEG-747T-7', amount: '₦18,000.00', time: '2:15 PM' }) +
        saleRow({ items: '2 items', receipt: 'MEG-747T-6', amount: '₦1,000.00', time: '11:02 AM' }));

    // ── A sale's details ─────────────────────────────────────────────────────
    const payPill = (t) => `<span style="display:inline-block;margin-top:3px;background:${PEACH_LINE};border-radius:10px;padding:3px 8px;font-size:8.5px;color:#f60">${t}</span>`;
    const itemRow = (o) => `<div style="display:flex;align-items:center;gap:8px;background:#fff;border:1px solid ${PEACH_LINE};border-radius:8px;padding:7px 9px">` +
        `<div style="font-size:8px;color:#333;text-align:center">Qty<br><span style="color:#999">${o.qty}</span></div>` +
        `<div style="flex:1;text-align:center;font-size:9px;color:#333">${o.name}${o.note ? `<br><span style="color:#f60;font-size:7.5px">${o.note}</span>` : ''}</div>` +
        `<span style="font-size:9px;color:#333">${money(o.amount)}</span><span style="color:#f60;display:flex">${ic('right', 13, 2.6)}</span></div>`;
    const details = (o = {}) => {
        const s = Object.assign({ total: '₦4,000.00', profit: '₦400.00', qty: '3', by: 'Joshua Riebelle', receipt: 'MEG-747T-8', pay: 'Cash: ₦4,000.00',
            cust: 'Walk-in Customer', at: '4:09 PM, 7/Dec/2026',
            items: [{ qty: 2, name: 'Peak Milk Tin (400g)', amount: '₦3,600.00' }, { qty: 1, name: 'Coca Cola Plastic Bottle (50cl)', amount: '₦400.00' }] }, o);
        return K.page({ left: 'back', tight: true },
            K.card(
                K.kv2(['Total:', m2(s.total), { big: true }], ['Discount:', m2('₦0.00')]) +
                K.kv2(['Profit:', m2(s.profit), { big: true }], ['Qty of Items', s.qty]) +
                K.kv2(['Sold by:', s.by], ['Receipt No:', s.receipt + (s.unconfirmed ? `<br><span data-a="unconf" style="font-size:7.5px;color:#f60">${ic('hourglass', 8)} Not yet confirmed by the server</span>` : '')]) +
                `<div class="fd-kv2" style="display:block"><span>Payment mode:</span>${payPill(s.pay)}</div>` +
                K.kv2(['Bought by:', s.cust], ['Sold at:', `<span style="font-size:8.5px">${s.at}</span>`]), { cls: 'bord' }) +
            s.items.map(itemRow).join('') + (s.after || ''),
            K.split(K.btn('Refund Sale', { kind: 'line', icon: 'salesRecord', a: 'refund' }), K.btn('Send/Print Receipt', { kind: 'line', icon: 'receipts', a: 'print' })));
    };

    D['sale-records'] = {
        title: 'Finding a sale in Sales Record',
        steps: [
            {
                cap: 'Open the **Menu** and, under **Sales**, tap **Sales Record**.',
                s: menuOver({ active: 'Sales Record' }),
                enter: 'up',
                acts: [['tap', 'mi-sales-record']],
            },
            {
                cap: 'Tap **Time of Sale** and choose a period, like **Today\'s Sales**. **Specific Date Sales** and **Custom Period** let you pick the dates.',
                s: recordPage({ dd: true }),
                acts: [['tap', 'period', { show: 'dd' }], ['wait', 500], ['tap', 'tp0', { hide: 'dd', text: ['period', '<span class="fd-v">Today\'s Sales</span><span class="fd-end">' + ic('down', 13) + '</span>'] }]],
            },
            {
                cap: 'To narrow it down, tap **Add more filters**: **Payment Method**, **Staff**, **Customer** or **Refunded/Discounted**.',
                s: recordPage({ period: 'Today\'s Sales' }),
                enter: 'none',
                acts: [['tap', 'more']],
            },
            {
                cap: 'Know the receipt number? Type it in **Tap here to search sales** to go straight to the sale. Otherwise tap **View Sale Records**.',
                s: recordPage({ period: 'Today\'s Sales', open: true }),
                enter: 'none',
                acts: [['tap', 'rsearch'], ['wait', 300], ['tap', 'view']],
            },
            {
                cap: 'You see the period\'s total and profit, and every sale with its receipt number. Tap a sale.',
                s: todaysSales(),
                acts: [['tap', 'sale1']],
            },
            {
                cap: 'The sale\'s details: total, profit, who sold it, payment, customer and items.',
                s: details(),
                acts: [['wait', 600]],
            },
            {
                cap: 'From here you can **Refund Sale**, or tap **Send/Print Receipt** to print or share the receipt.',
                acts: [['tap', 'print']],
            },
            {
                cap: 'Choose how the items are arranged, then tap **Print Receipt** or **Share Receipt**.',
                s: K.sheet(details(),
                    K.h('Send/Print Receipt', { big: true }) +
                    K.tabs(['Default', 'Alphabetically'], 0, { style: 'boxed', a: 'ord' }) +
                    K.note('Arrange items in <b>default</b> order') +
                    K.btn('Print Receipt', { size: 'full', icon: 'receipts', a: 'printr' }) +
                    K.btn('Share Receipt', { size: 'full', icon: 'share', a: 'share' }) +
                    K.btn('Dismiss', { kind: 'line', size: 'mid', a: 'dismiss' })),
                enter: 'up',
                acts: [['tap', 'printr']],
            },
        ],
    };

    // ── Refund ───────────────────────────────────────────────────────────────
    const qtyCtl = (a, on) => `<span data-a="${a}" style="${on ? '' : 'display:none'}"><span style="display:inline-flex;align-items:center;gap:3px;color:#f60">${svg('<circle cx="12" cy="12" r="9"/><line x1="8" y1="12" x2="16" y2="12"/>', 15)}` +
        `<span style="min-width:24px;height:20px;border:1.5px solid #f60;border-radius:7px;background:#fff;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:#333">1</span>` +
        `${svg('<circle cx="12" cy="12" r="9"/><line x1="8" y1="12" x2="16" y2="12"/><line x1="12" y1="8" x2="12" y2="16"/>', 15)}</span></span>`;
    const refundLine = (n, name, sub, done) => `<div data-a="card${n}" style="background:#fff1e8;border:1px solid ${PEACH_LINE};border-radius:12px;padding:8px 9px;display:flex;flex-direction:column;gap:6px">` +
        `<div style="display:flex;align-items:center;gap:7px"><span class="fd-box${done ? ' fd-on' : ''}" data-a="tick${n}">${ic('check', 9, 3)}</span>` +
        `<div style="flex:1"><b style="display:block;font-size:10px;color:#333">${name}</b>${grey(sub)}</div>${qtyCtl('q' + n, done)}</div>` +
        `<div data-a="rs${n}" style="${done ? '' : 'display:none'}"><div style="display:flex;align-items:center;gap:7px"><span class="fd-box${done ? '' : ' fd-on'}" data-a="rsb${n}">${ic('check', 9, 3)}</span><span data-a="rsl${n}" style="font-size:8.5px;color:${done ? '#e53935' : '#333'}">${done ? 'Not put back in stock (damaged or expired)' : 'Put back in stock'}</span></div></div></div>`;
    const refundPage = (done) => K.page({ left: 'back', title: 'Refund Sale', sub: 'Receipt: MEG-747T-8', tight: true },
        `<div style="text-align:center;font-size:7.5px;color:#9a9a9a">Refunds can't be undone, so choose the quantities carefully.</div>` +
        `<div style="display:flex;justify-content:flex-end">${K.btn('Select All', { kind: 'line', size: 'tiny', a: 'selall' })}</div>` +
        refundLine(1, 'Peak Milk Tin (400g)', '2 sold at ₦1,800.00 each', done) +
        refundLine(2, 'Coca Cola Plastic Bottle (50cl)', '1 sold at ₦400.00 each') +
        K.grow() +
        `<div style="text-align:center;font-size:11px;color:#333">Refund total: <b data-a="rtot">${money(done ? '₦1,800.00' : '₦0.00')}</b></div>` +
        K.input({ ph: 'Reason for refund *', fl: 'Reason for refund *', val: done ? 'Tin was dented' : '', a: 'reason' }) +
        (done ? K.btn('Confirm Refund', { size: 'full' }) : swap('confoff', 'confirm', 'Confirm Refund')) + K.gap(6));
    const confirmSheet = () => K.sheet(null,
        K.h('Confirm refund', { big: true }) +
        K.row('Refund value', '₦1,800.00') + `<div class="fd-row"><span>To pay back</span><b style="font-weight:700">₦1,800.00</b></div>` +
        K.input({ fl: 'Paid back now', val: '₦1,800.00', center: true }) +
        K.note('Everything is paid back now.') +
        `<div style="display:flex;justify-content:center;gap:6px;flex-wrap:wrap">${tiny('Cash', { fill: true })}${tiny('POS (Debit/Credit Card) - PremiumTrust')}</div>` +
        K.input({ fl: 'Your PIN', ph: 'Your PIN', a: 'pin', center: true }) +
        K.two(K.btn('Cancel', { kind: 'line', size: 'full' }), swap('refoff', 'dorefund', 'Refund')), { x: false });

    D['refund'] = {
        title: 'Refunding a sale',
        steps: [
            {
                cap: 'Find the sale in **Sales Record** (**Menu → Sales Record**), open it and tap **Refund Sale**.',
                s: details(),
                acts: [['tap', 'refund']],
            },
            {
                cap: 'Tick the item to refund (or **Select All**). Use **−** and **+** to set how many.',
                s: refundPage(),
                acts: [['tap', 'tick1', { on: 'tick1', show: ['q1', 'rs1'], text: ['rtot', money('₦1,800.00')] }]],
            },
            {
                cap: 'Refunded items go back in stock. If one is damaged or expired, untick **Put back in stock**.',
                acts: [['tap', 'rsb1', { off: 'rsb1', text: ['rsl1', '<span style="color:#e53935">Not put back in stock (damaged or expired)</span>'] }]],
            },
            {
                cap: 'Type the **Reason for refund** (it is required) and tap **Confirm Refund**.',
                acts: [['type', 'reason', 'Tin was dented', { hide: 'confoff', show: 'confirm' }], ['tap', 'confirm']],
            },
            {
                cap: 'Check the amount to pay back and how it is paid back, enter **Your PIN** and tap **Refund**.',
                s: refundPage(true) + confirmSheet(),
                enter: 'up',
                acts: [['type', 'pin', '••••', { hide: 'refoff', show: 'dorefund' }], ['tap', 'dorefund']],
            },
            {
                cap: '**Sales Refund Successful.** Tap **Continue** to go back to **Sales Record**. The sale\'s details now list the refund.',
                s: K.ok('Sales Refund Successful'),
                enter: 'fade',
                acts: [],
            },
        ],
    };

    // ── Pending Sales ────────────────────────────────────────────────────────
    const heading = (icn, t, sub, trailing) => `<div style="display:flex;gap:8px;align-items:flex-start">` +
        `<span style="width:24px;height:24px;border-radius:50%;background:#fff1e8;border:1px solid ${PEACH_LINE};color:#f60;display:flex;align-items:center;justify-content:center;flex-shrink:0">${icn}</span>` +
        `<div style="flex:1"><b style="display:block;font-size:11px;color:#333">${t}</b>${grey(sub, 'display:block')}</div>${trailing || ''}</div>`;
    const accordion = (a, summary, total, open) => `<div data-a="${a}" style="display:flex;align-items:center;gap:6px;background:#fff1e8;border:1px solid #f60;border-radius:9px;padding:8px 10px">` +
        `<b style="flex:1;font-size:10px;color:#333">${summary}</b><b style="font-size:9px;color:#333">${total}</b>` +
        `<span data-a="${a}-ch" style="color:#f60;display:flex">${ic(open ? 'up' : 'down', 13, 2.6)}</span></div>`;
    // A sale card. o: { title, receipt (with the hourglass), amount, sub, status, error, actions, a, hidden }
    const pcard = (o) => `<div${o.a ? ` data-a="${o.a}"` : ''} style="${o.hidden ? 'display:none' : ''}"><div style="background:#fff1e8;border:1px solid ${PEACH_LINE};border-radius:9px;padding:8px 10px;display:flex;flex-direction:column;gap:3px">` +
        `<div style="display:flex;align-items:center;gap:6px"><span style="flex:1">${o.receipt ? pill(o.receipt, '', true) : `<b style="font-size:10.5px;color:#333">${o.title}</b>`}</span><b style="font-size:11px;color:#333">${o.amount}</b></div>` +
        grey(o.sub, 'display:block') +
        (o.status ? `<span style="display:block;font-size:7.5px;line-height:1.35;color:${o.error ? '#e53935' : '#9a9a9a'}">${o.status}</span>` : '') +
        bar(o.actions, '', 'margin-top:4px') + '</div></div>';
    const divider = `<div style="height:1px;background:${PEACH_LINE};margin:2px 0"></div>`;
    const pendingPage = (body, o = {}) => K.page({ left: 'back', title: 'Pending Sales', sub: 'For: Mega Stores', scroll: o.scroll === false ? undefined : 'ps' }, body) + K.tabbar(0);

    const UNSAVED = () => heading(ic('hourglass', 13), 'Unsaved Sales', 'Completed sales not yet saved on the server (no internet, or the server was down). They show in Sales record but are not added to its total.', tiny('Send all', { fill: true, a: 'sendall' }));
    const HELD = () => heading(CLOUD, 'Not Finished on the Server', 'Sales the server has received but not completed: still being recorded, or held until someone checks them. They show in Sales record with an hourglass.');
    const allPending = (sent) =>
        (sent ? '' : UNSAVED() +
        accordion('acc1', '1 unsaved sale', '₦4,000.00') +
        pcard({ a: 'card1', hidden: true, receipt: 'MEG-747T-9', amount: '₦4,000.00', sub: '3 items - 7/12/2026 16:20', status: 'Saved on this device. Not on the server yet.', actions: tiny('Send now', { fill: true, a: 'sendnow' }) }) +
        divider) + HELD() +
        accordion('acc2', '1 sale waiting on the server', '₦5,600.00') +
        pcard({ a: 'card2', hidden: true, receipt: 'MEG-747T-5', amount: '₦5,600.00', sub: '2 items - 6/12/2026 18:40', status: 'Held on the server: The seller is not staff of this store; it was credited to whoever sent it.', error: true, actions: tiny('View') + tiny('Mark as reviewed', { fill: true }) }) +
        divider + heading(ic('clock', 13), 'Sale Time Reviews', 'Older sales whose time on the device was before ShopKite\'s first sale, so it is most likely wrong. Correct each one\'s time (it can be done once).') +
        accordion('acc3', '1 sale to correct', '₦1,800.00') +
        divider + heading(NOTE, 'Unfinished Sales', 'A sale that was started but stopped before it was completed. It is kept on this phone.') +
        pcard({ title: 'Unfinished sale', amount: '₦18,000.00', sub: '1 item - started 7/12/2026 17:59', status: 'Not paid yet. Continue to finish it, or discard it.', actions: tiny('Share') + tiny('Discard') + tiny('Continue', { fill: true, a: 'cont' }) }) +
        divider + heading(PAUSEC, 'Paused Sales', 'Sales that were paused by the sales rep to finish later.') +
        accordion('acc4', '1 sale paused', '₦900.00') +
        pcard({ a: 'card4', hidden: true, title: 'Ada', amount: '₦900.00', sub: '2 items - 7/12/2026 15:02', actions: tiny('Share') + tiny('Discard') + tiny('Resume', { fill: true, a: 'resume' }) }) +
        K.gap(40);
    const sentSheet = (base) => K.sheet(base, K.h('All sales sent', { big: true }) + K.lead('1 sale recorded on the server.') + K.btn('Close', { kind: 'line', size: 'mid', a: 'close' }));

    D['pending-sales'] = {
        title: 'Checking Pending Sales',
        steps: [
            {
                cap: 'Open the **Menu** and, under **Sales**, tap **Pending Sales**.',
                s: menuOver({ active: 'Pending Sales', badge: { 'Pending Sales': 3 } }),
                enter: 'up',
                acts: [['tap', 'mi-pending-sales']],
            },
            {
                cap: '**Unsaved Sales** were completed but not saved on the server yet (no internet). Tap the bar to see them; tap **Send now** or **Send all**.',
                s: pendingPage(allPending()),
                acts: [['tap', 'acc1', { show: 'card1', text: ['acc1-ch', ic('up', 13, 2.6)] }]],
            },
            {
                cap: '**Not Finished on the Server**: sales the server has received but is still recording, or is holding until someone checks them.',
                acts: [['scroll', 'ps', 120], ['tap', 'acc2', { show: 'card2', text: ['acc2-ch', ic('up', 13, 2.6)] }]],
            },
            {
                cap: '**Sale Time Reviews** (owners only): older sales whose time is most likely wrong, to correct once each.',
                acts: [['scroll', 'ps', 280]],
            },
            {
                cap: '**Unfinished Sales**: a sale you started but did not complete. **Continue** it, **Share** it or **Discard** it.',
                acts: [['scroll', 'ps', 360]],
            },
            {
                cap: '**Paused Sales**: sales paused to finish later. Tap **Resume** to carry on with one.',
                acts: [['scroll', 'ps', 470], ['tap', 'acc4', { show: 'card4', text: ['acc4-ch', ic('up', 13, 2.6)] }]],
            },
            {
                cap: 'Back at the top, tap **Send all** to send the unsaved sales now. ShopKite also sends them by itself once you are online.',
                acts: [['scroll', 'ps', 0], ['tap', 'sendall']],
            },
            {
                cap: '**All sales sent**: they are recorded on the server, and **Unsaved Sales** is gone from the list.',
                s: sentSheet(pendingPage(allPending(true))),
                enter: 'up',
                acts: [['tap', 'close']],
            },
        ],
    };

    // ── A sale made with no internet ─────────────────────────────────────────
    const payPage = () => K.pay({ left: 'back', amount: '₦4,000.00', methods: [['Cash', { open: true, on: true, val: '4,000' }], ['POS (Debit/Credit Card)', {}]], cont: true });
    const unsavedOnly = (open) => pendingPage(
        UNSAVED() + accordion('acc1', '1 unsaved sale', '₦4,000.00', open) +
        pcard({ a: 'card1', hidden: !open, receipt: 'MEG-747T-9', amount: '₦4,000.00', sub: '3 items - 7/12/2026 16:20',
            status: 'Internet issue: there was no internet connection. (tried 0 times)', error: true, actions: tiny('Send now', { fill: true, a: 'sendnow' }) }), { scroll: false });

    D['saved-phone'] = {
        title: 'Keeping a sale made with no internet',
        steps: [
            {
                cap: 'You finish a sale as usual and tap **Continue** on **Payment Methods**, but the phone has no internet.',
                s: payPage(),
                acts: [['tap', 'continue']],
            },
            {
                cap: 'ShopKite says **No internet connection**. Tap **Save as unsaved sale** to keep the sale on this phone.',
                s: K.sheet(payPage(), K.h('No internet connection', { big: true }) +
                    K.lead('There is no internet connection, so the sale could not be sent. You can save it on this device as an unsaved sale and send it once you are back online.') +
                    K.two(K.btn('Close', { kind: 'line', size: 'full' }), K.btn('Save as unsaved sale', { size: 'full', a: 'save' }))),
                enter: 'up',
                acts: [['tap', 'save']],
            },
            {
                cap: '**Pending Sales** opens. The sale waits under **Unsaved Sales**; tap the bar to see it.',
                s: unsavedOnly(false),
                acts: [['tap', 'acc1', { show: 'card1', text: ['acc1-ch', ic('up', 13, 2.6)] }]],
            },
            {
                cap: 'It shows in **Sales Record** but is not added to its total until it is sent. Once you are online ShopKite sends it by itself, or tap **Send now**.',
                acts: [['tap', 'sendnow']],
            },
            {
                cap: 'Sent: the sale is recorded on the server and **Pending Sales** is clear.',
                s: pendingPage(K.gap(30) + K.empty('hourglass', 'No pending sales', 'Sales that could not be recorded on the server, sales the server has not finished, sales that were left unfinished and sales you paused wait here.'), { scroll: false }),
                enter: 'fade',
                acts: [],
            },
        ],
    };

    // ── A sale held for review ───────────────────────────────────────────────
    const heldPage = () => pendingPage(HELD() + accordion('acc2', '1 sale waiting on the server', '₦5,600.00') +
        pcard({ a: 'card2', hidden: true, receipt: 'MEG-747T-5', amount: '₦5,600.00', sub: '2 items - 6/12/2026 18:40', status: 'Held on the server: The seller is not staff of this store; it was credited to whoever sent it.', error: true,
            actions: tiny('View', { a: 'viewheld' }) + tiny('Mark as reviewed', { fill: true }) }), { scroll: false });
    const toReview = (why, btns) => K.card(`<b style="display:block;font-size:11px;color:#333;padding-bottom:4px;border-bottom:1px solid ${PEACH_LINE}">To review</b>` +
        `<b style="display:block;font-size:8px;color:#e53935;margin-top:4px">Holding the sale</b><span style="font-size:9px;color:#333">${why}</span>` + (btns || ''), { cls: 'bord', style: 'display:flex;flex-direction:column;gap:3px', a: 'review' });
    const heldDetails = () => details({ total: '₦5,600.00', profit: '₦560.00', qty: '7', by: 'Mosky Bambo', receipt: 'MEG-747T-5', pay: 'Cash: ₦5,600.00', at: '6:40 PM, 6/Dec/2026', unconfirmed: true,
        items: [{ qty: 2, name: 'Peak Milk Tin (400g)', amount: '₦3,600.00' }, { qty: 5, name: 'Coca Cola Plastic Bottle (50cl)', amount: '₦2,000.00' }],
        after: toReview('The seller is not staff of this store; it was credited to whoever sent it.', K.gap(4) + K.btn('Mark as reviewed', { size: 'full', a: 'markrev' })) });
    const timeDetails = (o = {}) => details({ total: '₦1,800.00', profit: '₦200.00', qty: '1', receipt: 'MEG-747T-3', pay: 'Cash: ₦1,800.00', at: '9:30 AM, 27/Nov/2010', unconfirmed: true,
        items: [{ qty: 1, name: 'Peak Milk Tin (400g)', amount: '₦1,800.00' }],
        after: toReview('The sale time is more than 3 months ago; the device\'s clock may be wrong.', K.gap(4) + K.btn('Mark as reviewed', { size: 'full' }) + K.btn('Correct sale time', { size: 'full', a: 'correct' })) });

    D['sale-review'] = {
        title: 'Clearing a sale marked "To review"',
        steps: [
            {
                cap: 'Open **Menu → Pending Sales**. Under **Not Finished on the Server**, tap the bar to see the held sale.',
                s: heldPage(),
                acts: [['tap', 'acc2', { show: 'card2', text: ['acc2-ch', ic('up', 13, 2.6)] }]],
            },
            {
                cap: 'It says why the server is holding it. Tap **View** to check the sale.',
                acts: [['tap', 'viewheld']],
            },
            {
                cap: 'The sale shows **Not yet confirmed by the server** and a **To review** card. Once you have checked it, tap **Mark as reviewed**.',
                s: heldDetails(),
                acts: [['tap', 'markrev']],
            },
            {
                cap: 'Add a **Resolution note** if you like (what you checked and decided), then tap **Mark as reviewed**. The server completes the sale.',
                s: K.sheet(heldDetails(), K.h('Mark as reviewed', { big: true }) +
                    `<div style="text-align:center;font-size:9.5px;font-weight:600;color:#f60">Receipt MEG-747T-5</div>` +
                    K.lead('Held on the server: The seller is not staff of this store; it was credited to whoever sent it.') +
                    K.note('If you have checked this sale and it is right, mark it as reviewed and the server will complete it.') +
                    K.input({ ph: 'Resolution note (optional)', fl: 'Resolution note (optional)', tall: true, a: 'rnote' }) +
                    `<div style="text-align:right;font-size:7px;color:#999">0/1000</div>` +
                    K.two(K.btn('Not now', { kind: 'line', size: 'full' }), K.btn('Mark as reviewed', { size: 'full', a: 'domark' }))),
                enter: 'up',
                acts: [['type', 'rnote', 'Mosky was added as staff late'], ['tap', 'domark']],
            },
            {
                cap: 'A sale held because its **time** looks wrong also has **Correct sale time** (owners only). Tap it.',
                s: timeDetails(),
                acts: [['tap', 'correct']],
            },
            {
                cap: 'Pick the day the sale was really made and tap **OK**, then choose the time.',
                s: K.cal(timeDetails(), { title: 'When was sale MEG-747T-3 made?', label: 'Mon, Dec 7', month: 'December 2026', day: 7, days: 31, start: 2 }),
                enter: 'up',
                acts: [['tap', 'd5', { off: 'd7', on: 'd5', text: ['callabel', 'Sat, Dec 5'] }], ['tap', 'calok']],
            },
            {
                cap: 'Check the new time and tap **Correct**. This can only be done **once** per sale.',
                s: K.sheet(timeDetails(), K.h('Correct the sale time?', { big: true }) +
                    K.lead('Sale MEG-747T-3 will be recorded at 9:30 AM, 5/Dec/2026. This can only be done once.') +
                    K.two(K.btn('Cancel', { kind: 'line', size: 'full' }), K.btn('Correct', { size: 'full', a: 'docorrect' }))),
                enter: 'up',
                acts: [['tap', 'docorrect']],
            },
        ],
    };

    // ── A product that isn't in the store ────────────────────────────────────
    const searchPage = (after, o = {}) => K.searchHead({ val: 'Semovita' }) +
        `<div class="fd-pg" style="gap:8px">${after}</div>` + (o.kb === false ? '' : K.kb());
    const fromShopKite = (a) => `<div style="display:flex;align-items:center;gap:5px;color:#f60">${svg('<path d="M7 18a4.5 4.5 0 0 1-.6-9A6 6 0 0 1 18 8.5a4.5 4.5 0 0 1 0 9.5z"/>', 14)}<b style="font-size:11px;color:#333">From ShopKite</b></div>` +
        grey('Not in this store yet. Tap one to add it.', 'display:block;font-size:8px') +
        [['Golden Penny Semovita (1kg)', 'Food Items · 6154000000304', true, a], ['Semovita (2kg)', 'Food Items', false, '']].map(([n, sub, ver, aa]) =>
            `<div${aa ? ` data-a="${aa}"` : ''} style="display:flex;align-items:center;gap:6px;background:#fff1e8;border:1px solid ${PEACH_LINE};border-radius:9px;padding:8px 10px">` +
            `<div style="flex:1"><b style="display:block;font-size:10px;font-weight:600;color:#333">${n}</b>${grey(sub)}</div>` +
            (ver ? `<span style="background:#ffe3d1;color:#f60;border-radius:10px;padding:1px 6px;font-size:7.5px;font-weight:700">Verified</span>` : '') +
            `<span style="color:#f60;display:flex">${svg('<circle cx="12" cy="12" r="9"/><line x1="8" y1="12" x2="16" y2="12"/><line x1="12" y1="8" x2="12" y2="16"/>', 15)}</span></div>`).join('');
    const addProduct = (o = {}) => K.page({ left: 'back', title: 'Add New Product', scroll: 'ap', tight: true },
        `<div style="display:flex;align-items:center;justify-content:center;gap:10px"><span style="width:52px;height:52px;border-radius:10px;background:#eee;display:flex;align-items:center;justify-content:center;color:#bbb">${ic('box', 20)}</span>` +
        `<div style="display:flex;flex-direction:column;gap:5px;align-items:flex-start;max-width:120px">${grey('Tap the Button below to add/update a product image.', 'font-size:8px')}${K.btn('Add Photo', { size: 'tiny', icon: 'camera' })}</div></div>` +
        K.pbar('6154000000304') +
        K.note('Found in ShopKite. You can change its name, size and category for your stores. Then add your prices and quantity.') +
        K.input({ icon: 'products', fl: 'Product Name', val: 'Golden Penny Semovita' }) +
        K.two(K.drop({ val: 'Size' }), K.input({ fl: 'Size', val: '1kg' })) +
        K.drop({ fl: 'Product Category', val: 'Food Items', flShow: true }) +
        K.drop({ ph: 'Manufacturer (optional)' }) +
        K.stepper({ label: 'Unit Cost/Supplier Price (₦)', val: o.cost || '0', a: 'cost' }) +
        K.stepper({ label: 'Unit Selling Price (₦)', val: o.sell || '0', a: 'sell' }) +
        K.stepper({ label: 'Add Quantity', val: o.qty || '0', a: 'qty' }) +
        K.gap(30),
        K.btn('Add Product', { size: 'full', icon: 'products', a: 'addp' }));

    D['not-found'] = {
        title: 'Selling a product that isn\'t in your store',
        steps: [
            {
                cap: 'On the **Sales** page, tap **Tap here to search for a product**.',
                s: K.home({ title: 'Sales', tab: 0 }),
                acts: [['tap', 'search']],
            },
            {
                cap: 'Type the product\'s name.',
                s: K.searchHead({ ph: 'Search by name or barcode' }) + `<div class="fd-pg"></div>` + K.kb(),
                acts: [['type', 'q', 'Semovita']],
            },
            {
                cap: 'If your store doesn\'t have it, you see **No products in this store match…** Tap **Tap here to search and add it** to look in ShopKite\'s product list.',
                s: searchPage(K.cantFind('Semovita')),
                enter: 'none',
                acts: [['tap', 'addnew']],
            },
            {
                cap: 'Products **From ShopKite** that your store doesn\'t stock yet show up. Tap the right one.',
                s: searchPage(fromShopKite('sk1'), { kb: false }),
                enter: 'none',
                acts: [['tap', 'sk1']],
            },
            {
                cap: 'It is **Not in this store yet**. Tap **Add to store**.',
                s: K.sheet(searchPage(fromShopKite(''), { kb: false }), K.h('Not in this store yet', { big: true }) +
                    K.lead('Golden Penny Semovita 1kg is on ShopKite but this store doesn\'t stock it yet. Add it with your price and quantity, then you can sell it.') +
                    K.two(K.btn('Not now', { kind: 'line', size: 'full' }), K.btn('Add to store', { size: 'full', a: 'addstore' }))),
                enter: 'up',
                acts: [['tap', 'addstore']],
            },
            {
                cap: 'ShopKite fills in its name, size and category. Enter your **Unit Cost**, **Unit Selling Price** and the **Quantity** you have.',
                s: addProduct(),
                acts: [['scroll', 'ap', 190], ['type', 'cost', '1,500'], ['type', 'sell', '1,700'], ['type', 'qty', '20']],
            },
            {
                cap: 'Tap **Add Product**.',
                acts: [['tap', 'addp']],
            },
            {
                cap: '**Product Added Successfully.** Search for it again on the **Sales** page to sell it.',
                s: K.ok('Product Added Successfully'),
                enter: 'fade',
                acts: [],
            },
        ],
    };

    // ── Owing Records: recording a payment ───────────────────────────────────
    const owingHead = (o = {}) =>
        `<div style="display:flex;background:#f60;border-radius:12px;padding:9px 12px;color:#fff">` +
        `<div style="flex:1;border-right:1px solid rgba(255,255,255,.5)"><div style="font-size:8px">You are owing</div><div style="font-size:13px;font-weight:700">₦0<small style="font-weight:400;opacity:.8">.00</small></div><div style="font-size:8px">To <b>0</b> people</div></div>` +
        `<div style="flex:1;text-align:right"><div style="font-size:8px">You are owed</div><div style="font-size:13px;font-weight:700">${o.owed || '₦6,100'}<small style="font-weight:400;opacity:.8">.00</small></div><div style="font-size:8px">By <b>${o.people || 2}</b> people</div></div></div>` +
        `<div style="display:flex;align-items:center;gap:6px"><span style="flex:1;display:flex;align-items:center;gap:5px;background:#fff1e8;border:1px solid ${PEACH_LINE};border-radius:16px;height:26px;padding:0 9px;font-size:9px;color:#aaa">${ic('search', 11)}Search</span>` +
        K.circ('owingRecord', { fill: o.filter === 'All' }) + `<span style="flex:1.2">${K.drop({ val: o.filter || 'Unpaid', a: 'filter' })}</span></div>` +
        K.tabs(['Owing', 'Owed'], o.tab || 0, { a: 'ot', style: 'line-under' });
    const debtRow = (o) => `<div${o.a ? ` data-a="${o.a}"` : ''} style="display:flex;align-items:center;gap:10px;background:#fff1e8;border:1px solid ${PEACH_LINE};border-radius:9px;padding:9px 10px">` +
        `<div style="text-align:center;font-size:8.5px;color:#333">${o.date}<br><span style="display:inline-block;margin-top:3px;background:${o.paid ? '#f60' : '#9a9a9a'};color:#fff;border-radius:9px;padding:1px 7px;font-size:7px">${o.paid ? 'PAID' : 'UNPAID'}</span></div>` +
        `<div style="flex:1;font-size:12.5px;color:#444">${o.name}</div><b style="font-size:9.5px;color:#333">${o.amount}</b></div>`;
    const owingPage = (body, o) => K.page({ left: 'back', title: 'Owing Records', sub: 'For: Mega Stores', tight: true }, owingHead(o) + body);
    const paymentRecord = (paid) => K.page({ left: 'back', title: 'Payment Record', tight: true },
        `<div style="text-align:center;font-size:9.5px;color:#333">Bola Ade <b style="color:#f60">${paid ? 'has Paid' : 'is Owing'}</b></div>` +
        `<div style="text-align:center;font-size:8px;color:#9a9a9a">Bought 1 × Jeans 2g · Total ₦18,000.00</div>` +
        `<div style="text-align:center;font-size:8px;font-weight:600;color:${paid ? '#2e9e5b' : '#e53935'}">${paid ? 'Paid in full.' : 'Paid ₦12,900.00 · Still owing ₦5,100.00'}</div>` +
        K.card(K.kv2(['Total:', m2('₦5,100.00'), { big: true }], null) + K.kv2(['Recorded by:', 'Joshua Riebelle'], ['Date', '4:09 PM, 5/Dec/2026']), { cls: 'bord' }) +
        (paid
            ? `<div style="display:flex;align-items:center;gap:10px;background:#fff;border:1px solid ${PEACH_LINE};border-radius:8px;padding:7px 10px">` +
              `<div style="font-size:9px;color:#333">5:12 pm<br>${grey('7 December<br>2026')}</div><div style="flex:1;font-size:9.5px;color:#333">Cash<br>${grey('Collected by - Joshua Riebelle')}</div>${money('₦5,100.00')}</div>`
            : K.note('No payments recorded yet.')),
        paid ? `<div style="display:flex">${K.btn('Check Sale', { kind: 'line', icon: 'salesRecord' })}</div>`
            : K.split(K.btn('Check Sale', { kind: 'line', icon: 'salesRecord' }), K.btn('Record Payment', { kind: 'line', icon: 'receipts', a: 'recpay' })));
    const recordAmount = () => K.sheet(paymentRecord(false), K.h('Record Amount', { big: true }) +
        K.lead('Record payment for <span class="fd-or">Bola Ade</span>') +
        K.input({ ph: 'Enter amount', fl: 'Enter amount', a: 'amt', center: true }) +
        K.lead('<span class="fd-or">Bola Ade</span> Owes <b>₦5,100.00</b>') + K.gap(6) +
        K.two(K.btn('Dismiss', { kind: 'line', size: 'full' }), swap('saveoff', 'save', 'Save')) + K.gap(30));
    const payMode = () => K.sheet(paymentRecord(false), K.h('Payment Mode', { big: true }) +
        K.note('Select a Payment option to complete the process', { it: true }) +
        K.btn('Cash', { kind: 'line', size: 'full', a: 'cash' }) +
        K.btn('POS (Debit/Credit Card) - PremiumTrust', { kind: 'line', size: 'full' }) +
        K.btn('Bank Transfer - Fidelity Bank', { kind: 'line', size: 'full' }) + K.gap(10) +
        K.btn('Dismiss', { kind: 'line', size: 'mid' }));
    const paidSheet = () => K.sheet(paymentRecord(false),
        `<div style="display:flex;flex-direction:column;align-items:center;gap:12px;padding:30px 0 20px"><svg class="fd-tick" viewBox="0 0 100 100" style="width:70px;height:70px" aria-hidden="true"><circle cx="50" cy="50" r="45"/><path d="M30 52 44 65 71 37"/></svg>` +
        `<div style="color:#fff;font-size:13px;text-align:center">Payment Recorded Successful</div>` +
        K.btn('Continue', { kind: 'white', size: 'mid', a: 'okcont', style: 'min-width:120px' }) + '</div>', { x: false, style: 'background:#f60' });

    D['record-payment'] = {
        title: 'Recording a payment on an owing record',
        steps: [
            {
                cap: 'Open the **Menu** and, under **Sales**, tap **Owing Records**.',
                s: menuOver({ active: 'Owing Records' }),
                enter: 'up',
                acts: [['tap', 'mi-owing-records']],
            },
            {
                cap: 'The orange card shows what you are owing and what you are owed. Tap **Owed** for what customers owe you.',
                s: owingPage(K.gap(30) + K.empty('dollarOff', 'No debts match this filter', 'Choose All, or another customer, to see more.'), {}),
                acts: [['tap', 'ot1']],
            },
            {
                cap: 'Tap the customer\'s record.',
                s: owingPage(debtRow({ a: 'bola', date: '2026-12-05', name: 'Bola Ade', amount: '₦5,100.00' }) + debtRow({ date: '2026-12-02', name: 'Ada Okoro', amount: '₦1,000.00' }), { tab: 1 }),
                enter: 'none',
                acts: [['tap', 'bola']],
            },
            {
                cap: 'The **Payment Record** shows what was bought, what has been paid and what is still owed. Tap **Record Payment**.',
                s: paymentRecord(false),
                acts: [['tap', 'recpay']],
            },
            {
                cap: 'Enter the amount paid and tap **Save**.',
                s: recordAmount(),
                enter: 'up',
                acts: [['type', 'amt', '5,100', { hide: 'saveoff', show: 'save' }], ['tap', 'save']],
            },
            {
                cap: 'Choose how it was paid, for example **Cash**.',
                s: payMode(),
                enter: 'up',
                acts: [['tap', 'cash']],
            },
            {
                cap: '**Payment Recorded Successful.** Tap **Continue**.',
                s: paidSheet(),
                enter: 'up',
                acts: [['tap', 'okcont']],
            },
            {
                cap: 'Paid in full: the payment is listed and there is no **Record Payment** button any more.',
                s: paymentRecord(true),
                enter: 'none',
                acts: [],
            },
            {
                cap: 'In **Owing Records** the record is marked **PAID**. Choose **All** or **Paid** in the filter to see it.',
                s: owingPage(debtRow({ date: '2026-12-05', name: 'Bola Ade', amount: '₦5,100.00', paid: true }) + debtRow({ date: '2026-12-02', name: 'Ada Okoro', amount: '₦1,000.00' }), { tab: 1, filter: 'All', owed: '₦1,000', people: 1 }),
                enter: 'back',
                acts: [],
            },
        ],
    };
})();
