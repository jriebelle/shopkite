/*
 * Walkthroughs: the Reports tab, taxes and the General pages (notifications, export, reset quantity,
 * payment methods, date pickers). Screens drawn with the kit in ../faq-demos.js; names and amounts are sample data.
 */
(function () {
    'use strict';
    const { K, g, ic, money } = window.FAQ_DEMO_KIT;
    const D = window.FAQ_DEMOS;

    // ── Small local pieces ─────────────────────────────────────────────────
    const OR = '#ff6600';
    const RED = '#f44236';
    const PEACH = '#fff3ec';
    const PEACH_LINE = '#ffd9c2';
    const at = (a) => (a ? ` data-a="${a}"` : '');
    const svg = (p, s, sw) => `<svg width="${s || 12}" height="${s || 12}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="${sw || 2}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${p}</svg>`;
    // Material icons the Reports tab uses (drawn as simple line icons)
    const MI = {
        mic: '<rect x="9" y="3" width="6" height="11" rx="3"/><path d="M5 11a7 7 0 0 0 14 0M12 18v3"/>',
        bag: '<path d="M5 8h14l-1 12H6z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
        store: '<path d="M4 9l1.5-5h13L20 9"/><path d="M4 9h16c0 1.7-1.3 2.6-2.7 2.6S14.7 10.7 14.7 9c0 1.7-1.3 2.6-2.7 2.6S9.3 10.7 9.3 9c0 1.7-1.3 2.6-2.6 2.6S4 10.7 4 9"/><path d="M5.5 12.5V20h13v-7.5"/>',
        clock: '<circle cx="12" cy="12" r="8.5"/><polyline points="12 7.5 12 12 15 14"/>',
        pay: '<rect x="2.5" y="6" width="19" height="12" rx="2"/><circle cx="12" cy="12" r="2.6"/><line x1="6" y1="9.5" x2="6" y2="9.5"/><line x1="18" y1="14.5" x2="18" y2="14.5"/>',
        list: '<line x1="9" y1="7" x2="20" y2="7"/><line x1="9" y1="12" x2="20" y2="12"/><line x1="9" y1="17" x2="20" y2="17"/><circle cx="5" cy="7" r="1"/><circle cx="5" cy="12" r="1"/><circle cx="5" cy="17" r="1"/>',
        people: '<circle cx="9" cy="8" r="3.2"/><path d="M3 19c.8-3.3 3.2-5 6-5s5.2 1.7 6 5"/><path d="M15.5 5a3 3 0 0 1 0 6M17.5 14.2c1.8.6 3 2.2 3.5 4.8"/>',
        person: '<circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/>',
        receipt: '<path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="9" y1="12" x2="15" y2="12"/>',
        warehouse: '<path d="M3 9l9-5 9 5v11H3z"/><rect x="7" y="13" width="10" height="7"/><line x1="7" y1="16.5" x2="17" y2="16.5"/>',
        tag: '<path d="M3 12V4h8l10 10-8 8z"/><circle cx="7.5" cy="7.5" r="1.3"/>',
        pdf: '<path d="M6 3h9l4 4v14H6z"/><polyline points="15 3 15 7 19 7"/><path d="M9 13h1.5a1.3 1.3 0 0 1 0 2.6H9V12m5 0v5m0-5h2m-2 2.4h1.6"/>',
        lock: '<rect x="5" y="10.5" width="14" height="10" rx="2"/><path d="M8 10.5V7.5a4 4 0 0 1 8 0v3"/>',
        insights: '<polyline points="3 17 9 11 13 15 21 7"/><path d="M17 4.5l.6 1.4 1.4.6-1.4.6-.6 1.4-.6-1.4-1.4-.6 1.4-.6zM6 4l.5 1.2L7.7 5.7l-1.2.5L6 7.4l-.5-1.2-1.2-.5 1.2-.5z"/>',
        warn: '<path d="M12 3l10 18H2z"/><line x1="12" y1="10" x2="12" y2="14"/><circle cx="12" cy="17.3" r="0.6" fill="currentColor"/>',
        note: '<line x1="4" y1="7" x2="15" y2="7"/><line x1="4" y1="11" x2="15" y2="11"/><line x1="4" y1="15" x2="10" y2="15"/><path d="M13 19l7-7 2 2-7 7h-2z"/>',
        gear: '<circle cx="12" cy="12" r="3"/><path d="M12 2.5v3M12 18.5v3M2.5 12h3M18.5 12h3M5.3 5.3l2.1 2.1M16.6 16.6l2.1 2.1M5.3 18.7l2.1-2.1M16.6 7.4l2.1-2.1"/>',
        truck: '<rect x="2" y="7" width="12" height="9" rx="1"/><path d="M14 10h4l3 3v3h-7"/><circle cx="6.5" cy="17.5" r="1.8"/><circle cx="17" cy="17.5" r="1.8"/>',
        box: '<path d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5z"/><polyline points="3 7.5 12 12 21 7.5"/><line x1="12" y1="12" x2="12" y2="21"/>',
    };
    const mi = (n, s, sw) => svg(MI[n], s, sw);
    const grey = (t, st) => `<span style="font-size:7.5px;color:#8a8a8a;line-height:1.35;${st || ''}">${t}</span>`;
    const orBtn = (t, a, st) => K.btn(t, { size: 'full', a, style: st });
    const lineBtn = (t, a, st) => K.btn(t, { kind: 'line', size: 'full', a, style: st });

    // A dropdown list over a page, hidden until a tap shows it ({ show: name })
    const later = (a, html) => `<div${at(a)} style="display:none">${html}</div>`;

    // The orange success pop-up (a sheet with the round ✕, the tick, the message and the buttons)
    const okSheet = (base, title, btns) => base + `<div class="fd-dim"></div><div class="fd-sheet" style="background:${OR};color:#fff;align-items:center;gap:12px;padding:40px 20px 30px;min-height:58%">` +
        `<span class="fd-x" style="background:rgba(255,255,255,.25);color:#fff">${ic('x', 12, 2.6)}</span>` +
        `<svg class="fd-tick" viewBox="0 0 100 100" aria-hidden="true" style="width:78px;height:78px"><circle cx="50" cy="50" r="45"/><path d="M30 52 44 65 71 37"/></svg>` +
        `<div style="font-size:14px;font-weight:600;text-align:center;line-height:1.3">${title}</div><div class="fd-grow"></div>` +
        (btns || K.btn('Continue', { kind: 'white', size: 'mid', a: 'continue', style: 'min-width:120px' })) + '</div>';

    // The pop-up the app uses for messages (✕, bold title, text, Close)
    const msgPop = (base, title, text) => K.pop(base, K.h(title, { big: true }) +
        `<div style="font-size:9.5px;color:#444;text-align:center;line-height:1.45;padding:0 6px">${text}</div>` + K.gap(6) +
        K.btn('Close', { kind: 'line', size: 'mid', a: 'close', style: 'align-self:center;min-width:110px' }), { x: true, peach: true });

    // The menu over the Sales page with General open
    const menuGeneral = (active) => K.menu(K.home({ title: 'Sales', tab: 0 }), { open: ['General'], scroll: 330, active });

    // ── The Reports tab ──────────────────────────────────────────────────────
    const rc = (title, icn, body, a) => `<div class="fd-rcard"${at(a)}><div class="fd-rcard-h"><i style="color:#fff">${mi(icn, 9, 2.4)}</i>${title}</div>${body}</div>`;
    const bar = (pct, light) => `<div class="fd-bar"><i style="width:${pct}%${light ? ';opacity:.55' : ''}"></i></div>`;
    // Sales / Profit against the period before: the big change on the left, the two periods on the right
    const salesProfit = (o) => {
        const row = (l, v, p, pct) => `<div style="margin-bottom:6px"><div style="font-size:7.5px;color:#5f5f5f">${l} Sales (Profit)</div>` +
            `<div style="font-size:10.5px;font-weight:700;color:#424242;margin:1px 0 3px">${v} <span style="font-size:8px;font-weight:400;color:#5f5f5f">(${p})</span></div>${bar(pct)}</div>`;
        return rc('Sales / Profit', 'bag', `<div style="display:flex;align-items:center;gap:9px;padding:2px 2px 0">` +
            `<div style="width:66px;text-align:center;font-size:30px;font-weight:700;color:${OR};line-height:1">${o.big}<span style="font-size:14px">${o.pct === false ? '' : '%'}</span></div>` +
            `<div style="width:1px;align-self:stretch;background:#dedede"></div>` +
            `<div style="flex:1;min-width:0">${row(o.now[0], o.now[1], o.now[2], 100)}${row(o.prev[0], o.prev[1], o.prev[2], o.prev[3])}</div></div>`);
    };
    const split = (l, lv, r, rv, ld, rd) => `<div style="display:flex;align-items:stretch;gap:8px;padding:2px 2px 0">` +
        `<div style="flex:1"><div style="font-size:7.5px;color:#5f5f5f">${l}</div>${ld ? `<div style="font-size:8.5px;color:#5f5f5f">${ld}</div>` : ''}<div style="font-size:11.5px;font-weight:700;color:#424242;margin-top:2px">${lv}</div></div>` +
        `<div style="width:1px;background:#dedede"></div>` +
        `<div style="flex:1;text-align:right"><div style="font-size:7.5px;color:#5f5f5f">${r}</div>${rd ? `<div style="font-size:8.5px;color:#5f5f5f">${rd}</div>` : ''}<div style="font-size:11.5px;font-weight:700;color:#424242;margin-top:2px">${rv}</div></div></div>`;
    const seeAll = (n, a) => `<div style="text-align:center;font-size:8.5px;color:${OR};padding-top:3px"${at(a)}>See all ${n}</div>`;

    const DEC_CARDS = [
        salesProfit({ big: '+12', now: ['December', '₦96,450.00', '₦18,300.00'], prev: ['November', '₦86,100.00', '₦15,950.00', 89] }),
        rc('Stock balance', 'warehouse', split('Opening stock value as of', '₦4,547,475.00', 'Closing stock value as of', '₦4,451,025.00', '1st Dec. 2026', '31st Dec. 2026')),
        rc('Retail / Wholesale', 'store', split('Retail sales', '₦78,450.00', 'Wholesales', '₦18,000.00')),
        rc('When you sell', 'clock', split('Busiest day', 'Saturday', 'Busiest hour', '4pm - 5pm') + K.gap(6) +
            K.rrow('Morning', '₦23,400.00', 24) + K.rrow('Afternoon', '₦50,700.00', 53) + K.rrow('Evening', '₦22,350.00', 23)),
        rc('Sales by mode of payment', 'pay', K.rrow('Cash', '₦52,750.00', 100) + K.rrow('Bank Transfer (Moniepoint)', '₦25,700.00', 49) + K.rrow('POS (Debit/Credit Card) (Opay)', '₦18,000.00', 34)),
        rc('Top products (by sales)', 'list', K.rrow('Jeans 2g', '₦36,000.00', 100) + K.rrow('Peak Milk Tin 400g', '₦27,000.00', 75) +
            K.rrow('Golden Penny Semovita 1kg', '₦16,450.00', 46) + K.rrow('Coca Cola Plastic Bottle 50cl', '₦9,600.00', 27) +
            K.rrow('Haansbro Malt milk biscuits 57g', '₦4,000.00', 11) + seeAll(9, 'seeall')),
        rc('Top sales agents', 'people', K.rrow('Mary Uyor', '₦61,250.00', 100) + K.rrow('Joshua Riebelle', '₦35,200.00', 57)),
        rc('Profit by sales agent', 'people', K.rrow('Mary Uyor', '₦11,600.00', 100) + K.rrow('Joshua Riebelle', '₦6,700.00', 58)),
        rc('Supply', 'truck', K.rrow('Supply', '₦300,000.00') + K.rrow('New suppliers', '1')),
        rc('Supply by supplier', 'truck', K.rrow('Prosper Ventures', '₦250,000.00', 100) + K.rrow('Mega Supplies Ltd', '₦50,000.00', 20)),
        rc('Top expenses by category', 'receipt', K.rrow('Fuel', '₦22,000.00', 100) + K.rrow('Transport', '₦6,500.00', 30)),
        rc('Top customers', 'person', K.rrow('Ada Okoro', '₦22,000.00', 100) + K.rrow('Bola Ade', '₦9,800.00', 45) + K.rrow('Chidi Eze', '₦3,600.00', 16)),
    ];
    const PDF_BTN = `<span class="fd-b fd-line fd-full" data-a="pdf" style="flex-shrink:0;gap:5px">${mi('pdf', 12)}<span data-a="pdft">Export as PDF</span></span>`;
    const decCards = (o = {}) => DEC_CARDS.join('') + PDF_BTN + K.gap(60);

    // The report page. o: { tab, range, updated, cards (html), scroll name }
    const rep = (o = {}) => K.report(o.cards === undefined ? decCards() : o.cards, {
        tab: o.tab === undefined ? 1 : o.tab, range: o.range || '1st Dec. 2026 - 31st Dec. 2026',
        updated: o.updated === undefined ? 'Last updated today at 9:31 AM' : o.updated, scroll: o.scroll || 'cards',
    });

    // The first-time guide
    const num = (n, t) => `<div style="display:flex;gap:7px;align-items:flex-start;font-size:9px;color:#333;line-height:1.4"><span style="flex:0 0 15px;height:15px;border-radius:50%;background:${OR};color:#fff;font-size:8px;font-weight:700;display:flex;align-items:center;justify-content:center">${n}</span><span>${t}</span></div>`;
    const introSheet = (base) => K.sheet(base,
        `<div style="color:${OR};display:flex;justify-content:center">${mi('insights', 22)}</div>` +
        K.h('Your Business Report', { big: true }) +
        `<div style="font-size:9px;color:#444;text-align:center;line-height:1.45">See your sales, profit, supplies, expenses and customers for any day, month or year, made from the records you save.</div>` +
        num(1, 'Pick <b>Daily</b>, <b>Monthly</b> or <b>Yearly</b>.') +
        num(2, 'Tap the date to choose a period, or use the arrows beside it to move back and forth.') +
        num(3, 'New records are added after a short while. Pull down to refresh.') +
        K.check('Don\'t show this again', { a: 'dontshow', style: 'justify-content:center;font-size:9px' }) +
        orBtn('Got it', 'gotit') + K.gap(6), { x: false, style: 'gap:9px' });

    // "All Reports": the periods to pick from. rows: [name, right (amount or 'paid'), on, a]
    const allReports = (base, kind, rows) => K.sheet(base,
        K.h('All Reports', { big: true }) + `<div style="text-align:center;font-size:8.5px;color:#5f5f5f;margin-top:-6px">${kind}</div>` +
        rows.map(([n, r, on, a]) => `<div${at(a)} style="display:flex;align-items:center;justify-content:space-between;background:#f6f6f6;border-radius:12px;padding:8px 10px;border:1.5px solid ${on ? OR : 'transparent'};font-size:9.5px;font-weight:600;color:#333">` +
            `<span>${n}</span>${r === 'paid' ? `<span style="display:flex;align-items:center;gap:3px;color:${OR};font-weight:400;font-size:8.5px">${mi('lock', 10)}Paid report</span>` : `<span style="font-weight:400;font-size:8.5px;color:#5f5f5f">${r}</span>`}</div>`).join('') +
        lineBtn('Close', 'close'), { x: false, white: true, style: 'gap:7px' });

    D['report'] = {
        title: 'Reading your Business Report',
        steps: [
            {
                cap: 'At the bottom of the **Sales** page, tap **Reports**.',
                s: K.home({ title: 'Sales', tab: 0 }),
                acts: [['tap', 'tab-reports']],
            },
            {
                cap: 'The first time, a short guide pops up: **Your Business Report**. Tap **Got it** (tick **Don’t show this again** to stop it coming back).',
                s: introSheet(rep()),
                enter: 'up',
                acts: [['tap', 'gotit']],
            },
            {
                cap: 'Pick **Daily**, **Monthly** or **Yearly**. Each opens on the current day, month or year.',
                s: rep(),
                enter: 'none',
                acts: [['tap', 'rt0', { on: 'rt0', off: 'rt1', text: ['range', 'Mon, 7th Dec. 2026 ' + ic('down', 10, 2.6)] }],
                    ['tap', 'rt1', { on: 'rt1', off: 'rt0', text: ['range', '1st Dec. 2026 - 31st Dec. 2026 ' + ic('down', 10, 2.6)] }]],
            },
            {
                cap: 'Use the arrows beside the date to move back and forth one period at a time.',
                acts: [['tap', 'rprev', { text: [['range', '1st Nov. 2026 - 30th Nov. 2026 ' + ic('down', 10, 2.6)], ['rnext', `<span style="color:${OR};display:flex">${ic('right', 13, 2.6)}</span>`]] }],
                    ['tap', 'rnext', { text: [['range', '1st Dec. 2026 - 31st Dec. 2026 ' + ic('down', 10, 2.6)], ['rnext', ic('right', 13, 2.6)]] }]],
            },
            {
                cap: 'Or tap the date: **All Reports** lists the periods with their sales. Tap one to open it.',
                s: allReports(rep(), 'Months', [['December 2026', '₦96,450.00', true, 'p0'], ['November 2026', '₦86,100.00', false, 'p1'], ['October 2026', '₦91,300.00'], ['September 2026', '₦78,950.00'], ['August 2026', '₦82,400.00']]),
                enter: 'up',
                acts: [['tap', 'p0']],
            },
            {
                cap: '**Sales / Profit** compares this period with the one before. Scroll down for **Stock balance**, **Retail / Wholesale** and **When you sell**.',
                s: rep(),
                enter: 'none',
                acts: [['wait', 600], ['scroll', 'cards', 250]],
            },
            {
                cap: 'Then the lists: **Sales by mode of payment**, **Top products**, **Top sales agents** and more. Tap **See all** for a full list.',
                acts: [['scroll', 'cards', 470], ['wait', 300], ['scroll', 'cards', 600]],
            },
            {
                cap: 'Further down: **Supply**, **Supply by supplier**, expenses and **Top customers**. New records are added after a short while; pull down to refresh.',
                acts: [['scroll', 'cards', 1060], ['wait', 300], ['scroll', 'cards', 1200]],
            },
        ],
    };

    D['report-pdf'] = {
        title: 'Exporting a report as a PDF',
        steps: [
            {
                cap: 'Open **Reports** and pick the period you want (here, **Monthly**: December 2026).',
                s: rep(),
                acts: [['tap', 'rt1']],
            },
            {
                cap: 'Scroll to the bottom of the report and tap **Export as PDF**.',
                acts: [['scroll', 'cards', 1270], ['tap', 'pdf', { text: ['pdft', 'Preparing PDF...'] }]],
            },
            {
                cap: 'It says **Preparing PDF...** for a moment, then your phone’s share sheet opens. Send it (WhatsApp, Mail…) or **Save to Files**.',
                s: rep({ cards: DEC_CARDS.slice(-2).join('') + PDF_BTN.replace('Export as PDF', 'Preparing PDF...') }) + shareSheet(),
                enter: 'up',
                acts: [['wait', 400], ['tap', 'files']],
            },
            {
                cap: 'The PDF lists everything in full. If the period isn’t over yet, it says the figures can still change.',
                s: pdfPage(),
                enter: 'fade',
                acts: [['wait', 800]],
            },
        ],
    };

    // The iPhone share sheet with the PDF
    function shareSheet() {
        const app = (n, bg, inner, a) => `<div${at(a)} style="display:flex;flex-direction:column;align-items:center;gap:3px;font-size:7px;color:#333;width:44px"><span style="width:36px;height:36px;border-radius:9px;background:${bg};display:flex;align-items:center;justify-content:center;color:#fff">${inner}</span>${n}</div>`;
        const act = (n, icn, a) => `<div${at(a)} style="display:flex;justify-content:space-between;align-items:center;padding:8px 10px;font-size:9.5px;color:#111;border-bottom:1px solid #e4e4e4">${n}<span style="color:#333;display:flex">${icn}</span></div>`;
        return `<div class="fd-dim"></div><div class="fd-sheet fd-white" style="background:#f2f2f6;gap:9px;padding:12px 12px 22px">` +
            `<div style="display:flex;align-items:center;gap:8px"><span style="width:30px;height:36px;border-radius:4px;background:#fff;border:1px solid #ddd;display:flex;align-items:center;justify-content:center;color:${RED}">${mi('pdf', 16)}</span>` +
            `<div style="flex:1;min-width:0"><div style="font-size:9px;font-weight:600;color:#111;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">ShopKite-Report-Mega-Stores_December-2026.pdf</div><div style="font-size:7.5px;color:#888">PDF Document</div></div>` +
            `<span style="width:20px;height:20px;border-radius:50%;background:#e3e3e8;display:flex;align-items:center;justify-content:center;color:#666">${ic('x', 9, 2.6)}</span></div>` +
            `<div style="display:flex;justify-content:space-between;padding:4px 2px">` +
            app('AirDrop', '#1e90ff', ic('wifi', 18)) + app('Messages', '#34c759', ic('chat', 18)) + app('Mail', '#1a8cff', ic('mail', 18)) + app('WhatsApp', '#25d366', ic('whatsapp', 18)) + '</div>' +
            `<div style="background:#fff;border-radius:10px;overflow:hidden">${act('Copy', ic('copy', 13))}${act('Save to Files', ic('archive', 13), 'files')}${act('Print', ic('print', 13))}</div></div>`;
    }

    // Page 1 of the report PDF
    function pdfPage() {
        const h = (t) => `<div style="background:#f6f6f6;padding:3px 6px;font-size:7.5px;font-weight:600;margin:8px 0 4px">${t}</div>`;
        const r = (l, v) => `<div style="display:flex;justify-content:space-between;padding:1.5px 6px;font-size:6.5px"><span style="color:#777">${l}</span><b style="font-weight:600">${v}</b></div>`;
        const li = (n, l, v, pct) => `<div style="padding:1.5px 6px;font-size:6.5px"><div style="display:flex;gap:4px"><span style="color:#777;width:9px">${n}.</span><span style="flex:1">${l}</span><b style="font-weight:600">${v}</b></div><div style="height:2px;background:#f6f6f6;margin-top:1px"><i style="display:block;height:100%;width:${pct}%;background:${OR}"></i></div></div>`;
        const lt = (t) => `<div style="font-size:7px;font-weight:600;padding:5px 6px 1px">${t}</div>`;
        return `<div style="flex:1;min-height:0;background:#e9e9ec;display:flex;flex-direction:column">` +
            `<div style="display:flex;justify-content:space-between;align-items:center;padding:30px 12px 8px;font-size:9.5px;color:#1a73e8"><span>Done</span><b style="color:#111;font-weight:600;font-size:9px">ShopKite-Report…pdf</b><span style="display:flex">${ic('share', 13)}</span></div>` +
            `<div style="flex:1;min-height:0;overflow:hidden;padding:0 10px"><div data-a="pdfs" style="transition:transform .8s ease"><div style="background:#fff;padding:14px 12px 18px;color:#111;box-shadow:0 2px 8px rgba(0,0,0,.12)">` +
            `<div style="text-align:center;font-size:7px;color:#777">ShopKite Business Report</div>` +
            `<div style="text-align:center;font-size:13px;font-weight:600;color:${OR}">Mega Stores</div>` +
            `<div style="text-align:center;font-size:7.5px">Monthly report: 1st Dec. 2026 - 31st Dec. 2026</div>` +
            `<div style="text-align:center;font-size:6px;color:#777">Last updated 9:31 AM, 7 Dec 2026</div>` +
            `<div style="text-align:center;font-size:6px;color:#777">This period isn't over yet: the figures can still change.</div>` +
            h('SALES') + r('Sales', '₦96,450.00') + r('Profit', '₦18,300.00') + r('Retail sales', '₦78,450.00') + r('Wholesales', '₦18,000.00') + r('Peak selling week day', 'Saturday') + r('Morning sales', '₦23,400.00') + r('Afternoon sales', '₦50,700.00') + r('Evening sales', '₦22,350.00') + r('Tax', '₦1,250.00') +
            lt('Sales by mode of payment') + li(1, 'Cash', '₦52,750.00', 55) + li(2, 'Bank Transfer (Moniepoint)', '₦25,700.00', 27) + li(3, 'POS (Debit/Credit Card) (Opay)', '₦18,000.00', 18) +
            lt('Top products (by sales)') + li(1, 'Jeans 2g', '₦36,000.00', 37) + li(2, 'Peak Milk Tin 400g', '₦27,000.00', 28) + li(3, 'Golden Penny Semovita 1kg', '₦16,450.00', 17) + li(4, 'Coca Cola Plastic Bottle 50cl', '₦9,600.00', 10) + li(5, 'Haansbro Malt milk biscuits 57g', '₦4,000.00', 4) + li(6, 'Indomie Chicken 70g', '₦2,100.00', 2) +
            lt('Top sales agents') + li(1, 'Mary Uyor', '₦61,250.00', 64) + li(2, 'Joshua Riebelle', '₦35,200.00', 36) +
            `<div style="display:flex;justify-content:space-between;font-size:5.5px;color:#777;margin-top:10px"><span>Powered by ShopKite.com.ng</span><span>Page 1 of 2</span></div>` +
            '</div></div></div></div>';
    }

    // ── Old reports ──────────────────────────────────────────────────────────
    const YEAR_CARDS_2023 = [
        salesProfit({ big: '+18', now: ['2023', '₦1,850,000.00', '₦312,400.00'], prev: ['2022', '₦1,566,200.00', '₦259,800.00', 85] }),
        rc('Retail / Wholesale', 'store', split('Retail sales', '₦1,402,500.00', 'Wholesales', '₦447,500.00')),
        rc('Sales by mode of payment', 'pay', K.rrow('Cash', '₦1,120,000.00', 100) + K.rrow('POS (Debit/Credit Card) (Opay)', '₦730,000.00', 65)),
    ].join('');
    const lockedCard = (o = {}) => `<div class="fd-rcard" style="padding:12px 12px 14px;display:flex;flex-direction:column;gap:7px;text-align:center">` +
        `<img src="/img/faq/demo/report_payment.png" alt="" style="width:74px;height:74px;align-self:center;border-radius:16px">` +
        `<div style="font-size:11.5px;font-weight:700;color:#333">Unlock the 2023 report</div>` +
        `<div style="font-size:8.5px;color:#5f5f5f;line-height:1.45">Reports from before last year are paid for once, then stay open for everyone in the store. This one covers ₦1,850,000.00 in sales.</div>` +
        `<div style="font-size:18px;font-weight:700;color:${OR}">₦5,000.00</div>` +
        orBtn(o.wait ? 'Please wait...' : 'Unlock for ₦5,000.00', 'unlock', o.wait ? 'opacity:.6' : '') + '</div>';
    const YEARS = (on) => [['2026', '₦3,305,880.00', on === 0, 'y0'], ['2025', '₦2,940,500.00', on === 1, 'y1'], ['2024', 'paid', false, 'y2'], ['2023', 'paid', false, 'y3'], ['2022', 'paid', false, 'y4']];
    const YEAR_2026 = [
        salesProfit({ big: '+12', now: ['2026', '₦3,305,880.00', '₦590,130.00'], prev: ['2025', '₦2,940,500.00', '₦512,000.00', 89] }),
        rc('Retail / Wholesale', 'store', split('Retail sales', '₦2,705,880.00', 'Wholesales', '₦600,000.00')),
        rc('When you sell', 'clock', split('Busiest day', 'Saturday', 'Busiest hour', '4pm - 5pm')),
    ].join('');

    D['old-report'] = {
        title: 'Unlocking a report from an earlier year',
        steps: [
            {
                cap: 'On **Reports**, tap **Yearly**.',
                s: rep(),
                acts: [['tap', 'rt2', { on: 'rt2', off: 'rt1', text: ['range', '2026 ' + ic('down', 10, 2.6)] }]],
            },
            {
                cap: 'Tap the year. **All Reports** lists your years: last year and this year are free; older ones show **Paid report**. Tap **2023**.',
                s: allReports(rep({ tab: 2, range: '2026', cards: YEAR_2026 }), 'Years', YEARS(0)),
                enter: 'up',
                acts: [['tap', 'y3']],
            },
            {
                cap: 'You see **Unlock the 2023 report**, with its price and the sales it covers. Tap **Unlock for ₦5,000.00**.',
                s: rep({ tab: 2, range: '2023', updated: false, cards: lockedCard() }),
                enter: 'none',
                acts: [['tap', 'unlock', { text: ['unlock', 'Please wait...'] }]],
            },
            {
                cap: 'On iPhone, confirm the payment with your Apple ID. (On Android, pay on the Paystack page that opens, then come back.)',
                s: rep({ tab: 2, range: '2023', updated: false, cards: lockedCard({ wait: true }) }) + appStoreSheet(),
                enter: 'up',
                acts: [['tap', 'buy']],
            },
            {
                cap: '**Report unlocked**: the 2023 report is being prepared and shows in a moment. Tap **Close**.',
                s: msgPop(rep({ tab: 2, range: '2023', updated: false, cards: lockedCard({ wait: true }) }), 'Report unlocked', 'The 2023 report is being prepared. It shows here in a moment.'),
                enter: 'up',
                acts: [['tap', 'close']],
            },
            {
                cap: 'The 2023 report opens. It stays open for everyone in the store; staff who aren’t the owner see **Ask the store owner to unlock it.**',
                s: rep({ tab: 2, range: '2023', updated: 'Last updated today at 9:42 AM', cards: YEAR_CARDS_2023 }),
                enter: 'fade',
                acts: [],
            },
        ],
    };

    // The App Store purchase sheet (iPhone)
    function appStoreSheet() {
        return `<div class="fd-dim"></div><div class="fd-sheet fd-white" style="background:#f2f2f6;gap:9px;padding:14px 14px 26px">` +
            `<div style="display:flex;justify-content:space-between;align-items:center"><b style="font-size:11px;color:#111">App Store</b><span style="width:20px;height:20px;border-radius:50%;background:#e3e3e8;display:flex;align-items:center;justify-content:center;color:#666">${ic('x', 9, 2.6)}</span></div>` +
            `<div style="display:flex;align-items:center;gap:9px;background:#fff;border-radius:10px;padding:8px 10px"><img src="/img/favicon.png" alt="" style="width:30px;height:30px;border-radius:7px">` +
            `<div style="flex:1"><div style="font-size:9.5px;font-weight:600;color:#111">ShopKite Merchant</div><div style="font-size:7.5px;color:#888">In-App Purchase</div></div></div>` +
            `<div style="font-size:7.5px;color:#888;text-align:center">Paid with your Apple ID</div>` +
            `<span data-a="buy" style="align-self:stretch;height:30px;border-radius:9px;background:#0a84ff;color:#fff;font-size:10px;font-weight:600;display:flex;align-items:center;justify-content:center">Purchase</span></div>`;
    }
    // ── Taxes ────────────────────────────────────────────────────────────────
    const chip = (t) => `<span style="display:inline-block;background:#fff;border:1px solid ${PEACH_LINE};border-radius:999px;padding:2px 8px;font-size:7.5px;color:#333;margin-top:3px">${t}</span>`;
    const taxRow = (name, chipText, a) => `<div${at(a)} style="display:flex;align-items:center;background:${PEACH};border:1px solid ${PEACH_LINE};border-radius:7px;padding:7px 9px">` +
        `<div style="flex:1"><div style="font-size:10.5px;color:#333;padding-left:5px">${name}</div>${chip(chipText)}</div><span style="color:${OR};display:flex">${ic('right', 14, 2.6)}</span></div>`;
    // Tax Collected. per: 0 Today, 1 This Month, 2 This Year; groups: [[type, total, [[tax, amount]]]], total
    const collected = (per, groups, total) => {
        const body = groups && groups.length
            ? groups.map(([t, tot, taxes]) => `<div style="display:flex;justify-content:space-between;font-size:9px;font-weight:700;color:#333;margin-top:3px"><span>${t}</span><span>${tot}</span></div>` +
                taxes.map(([n, v]) => `<div style="display:flex;justify-content:space-between;font-size:8px;color:#777;padding-left:10px"><span>${n}</span><span>${v}</span></div>`).join('')).join('') +
                `<div style="border-top:1px solid ${PEACH_LINE};margin-top:5px;padding-top:4px;display:flex;justify-content:space-between;font-size:9px;font-weight:700;color:#333"><span>Total</span><span>${total}</span></div>`
            : `<div style="text-align:center;font-size:9px;color:#8a8a8a">No tax was collected ${['today', 'this month', 'this year'][per]}.</div>`;
        return `<div data-a="tcard" style="background:${PEACH};border:1px solid ${OR};border-radius:16px;padding:8px 10px 6px;display:flex;flex-direction:column;gap:4px">` +
            `<div style="text-align:center;font-size:10.5px;font-weight:700;color:#333">Tax Collected</div>` +
            K.tabs(['Today', 'This Month', 'This Year'], per, { a: 'tc' }) + `<div${at('tcbody')}>${body}</div>` +
            `<div style="text-align:center;font-size:7px;color:#8a8a8a">From sales saved on the server; refunds already taken off.</div></div>`;
    };
    const TC_MONTH = [['VAT', '₦7,233.75', [['VAT 7.5%', '₦7,233.75']]], ['Consumption Tax', '₦1,250.00', [['CT 5%', '₦1,250.00']]]];
    const taxesPage = (o = {}) => K.page({ left: 'back', title: 'Taxes', tight: true },
        K.sum(`Total Taxes: <b>${(o.taxes || []).length}</b>`) +
        collected(o.per === undefined ? 1 : o.per, o.groups, o.total) +
        (o.taxes || []).map(([n, c, a]) => taxRow(n, c, a)).join(''),
        K.btn('Add Tax', { size: 'mid', icon: 'percent', a: 'addtax' }));
    const TAXES = [['CT 5%', 'Excluded from price'], ['WHT 10%', 'Excluded from price']];
    const TAXES_PAGE = taxesPage({ taxes: TAXES, groups: TC_MONTH.slice(1), total: '₦1,250.00' });
    const TAXES_VAT = TAXES.concat([['VAT 7.5%', 'Excluded from price · All my stores', 'vat']]);

    // The Add Tax sheet. o: { type, name, pct, incl, all, ready }
    const field = (label, val, a, suffix) => `<div class="fd-in"${at(a)} data-fl="${label}" style="border-color:#f3d3c0;border-width:1.5px">` +
        (val ? `<span class="fd-fl">${label}</span><span class="fd-v">${val}</span>` : `<span class="fd-ph">${label}</span>`) +
        (suffix ? `<span class="fd-end" style="font-size:9px;color:#555">${suffix}</span>` : '') + '</div>';
    const exIn = (incl) => `<div style="align-self:center;display:flex;align-items:center;gap:7px;background:#f3d3c0;border-radius:999px;padding:4px 10px;font-size:8.5px;font-weight:700">` +
        `<span style="color:${incl ? '#999' : '#333'}"${at('excl')}>Excluded from price</span>` +
        `<span class="fd-row${incl ? ' fd-on' : ''}" data-a="inclsw" style="padding:0;background:none;border:0;min-height:0"><span class="fd-sw"></span></span>` +
        `<span style="color:${incl ? '#333' : '#999'}"${at('incl')}>Included in price</span></div>`;
    const addTaxSheet = (base, o = {}) => K.sheet(base,
        K.h('Add Tax', { big: true }) +
        `<div class="fd-in" data-a="type" style="border-color:#f3d3c0;border-width:1.5px">${o.type ? `<span class="fd-fl">Tax type</span><span class="fd-v">${o.type}</span>` : '<span class="fd-ph">Tax type</span>'}<span class="fd-end">${ic('down', 13)}</span></div>` +
        field('Name on receipts (optional)', o.name, 'tname') + field('Percentage', o.pct, 'pct', '%') +
        exIn(o.incl) +
        `<div style="font-size:7.5px;color:#8a8a8a;text-align:center;line-height:1.4"${at('example')}>${o.incl
            ? 'Your prices already include the tax. A ₦1,000 item at 7.5% has ₦69.77 tax in it (₦930.23 before tax), and the customer pays ₦1,000.'
            : 'Your prices don\'t include the tax, so it is added at checkout. A ₦1,000 item at 7.5% gets ₦75 tax, and the customer pays ₦1,075.'}</div>` +
        K.toggle('Use in all my stores', '', { a: 'allst', on: o.all, style: 'background:none;border:0;padding:0 2px' }) +
        `<div style="font-size:7.5px;color:#8a8a8a;text-align:center">The type, percentage and "added / included" can't be changed after the tax is added.</div>` +
        K.btns(K.btn('Cancel', { kind: 'line', a: 'cancel' }), K.btn('Add Tax', { kind: o.ready ? 'fill' : 'off', a: 'add' })),
        { x: false, style: 'gap:8px' });
    const typePicker = (base) => base + `<div class="fd-dim"></div><div class="fd-sheet" style="gap:7px">` +
        K.h('Tax type', { big: true }) + K.input({ icon: 'search', ph: 'Search' }) +
        [['VAT', 'tt-vat'], ['Consumption Tax', 'tt-ct'], ['Custom', 'tt-cst']].map(([n, a]) => `<div${at(a)} style="padding:8px 6px;font-size:10px;color:#333;border-bottom:1px solid ${PEACH_LINE}">${n}</div>`).join('') + K.gap(30) + '</div>';
    const taxDetails = (base) => K.sheet(base,
        K.h('VAT 7.5%', { big: true }) +
        K.row('Type', 'VAT') + K.row('Percentage', '7.5%') + K.row('Charged', 'Excluded from price') +
        field('Name on receipts', 'VAT', 'tname') +
        K.toggle('Use in all my stores', '', { on: true, style: 'background:none;border:0;padding:0 2px' }) +
        K.btns(K.btn('Delete', { kind: 'line', a: 'del', style: `color:${RED};border-color:${RED}` }), K.btn('Save', { kind: 'off', a: 'save' })),
        { x: false, style: 'gap:8px' });
    const askPin = (base, title, text, btn) => K.sheet(base,
        K.h(title, { big: true }) + `<div style="font-size:9px;color:#444;text-align:center;line-height:1.45">${text}</div>` +
        K.input({ fl: 'Your PIN', ph: 'Your PIN', a: 'pin', center: true }) +
        K.btns(K.btn('Cancel', { kind: 'line', a: 'cancel' }), K.btn(btn, { kind: 'off', a: 'confoff' }) + `<span class="fd-b" data-a="confirm" style="display:none">${btn}</span>`),
        { x: false, top: true, style: 'gap:9px' }) + K.np();

    D['add-tax'] = {
        title: 'Adding and deleting a tax',
        steps: [
            {
                cap: 'Open the **Menu**, open **General** and tap **Taxes**.',
                s: menuGeneral(),
                enter: 'up',
                acts: [['tap', 'mi-taxes']],
            },
            {
                cap: 'Tap **Add Tax**.',
                s: taxesPage({ taxes: TAXES, groups: TC_MONTH.slice(1), total: '₦1,250.00' }),
                acts: [['tap', 'addtax']],
            },
            {
                cap: 'Tap **Tax type** and pick one, for example **VAT** (**Custom** lets you name your own).',
                s: addTaxSheet(TAXES_PAGE) + `<div data-a="tpick" style="display:none;position:absolute;inset:0;z-index:6">${typePicker('')}</div>`,
                enter: 'up',
                acts: [['tap', 'type', { show: 'tpick' }], ['tap', 'tt-vat']],
            },
            {
                cap: '**Name on receipts** and the usual **Percentage** fill in for you. Change them if you need to.',
                s: addTaxSheet(TAXES_PAGE, { type: 'VAT', name: 'VAT', pct: '7.5', ready: true }),
                enter: 'none',
                acts: [['wait', 1200]],
            },
            {
                cap: 'Leave it **Excluded from price** (added at checkout) or switch to **Included in price**. Turn on **Use in all my stores** if you like, and tap **Add Tax**.',
                acts: [['tap', 'allst', { on: 'allst' }], ['tap', 'add']],
            },
            {
                cap: 'The tax is listed. Apply it to products on their product page, or at checkout with **Tax**.',
                s: taxesPage({ taxes: TAXES_VAT, groups: TC_MONTH.slice(1), total: '₦1,250.00' }),
                enter: 'back',
                acts: [['wait', 500], ['tap', 'vat']],
            },
            {
                cap: 'To delete a tax, tap it and tap **Delete**. (Its type, percentage and price setting can’t be changed; delete it and add it again instead.)',
                s: taxDetails(taxesPage({ taxes: TAXES_VAT, groups: TC_MONTH.slice(1), total: '₦1,250.00' })),
                enter: 'up',
                acts: [['tap', 'del']],
            },
            {
                cap: 'Enter **Your PIN** and tap **Delete**. Past sales keep the tax; products that used it get no tax.',
                s: askPin(taxDetails(taxesPage({ taxes: TAXES_VAT, groups: TC_MONTH.slice(1), total: '₦1,250.00' })), 'Delete VAT 7.5%?',
                    'Past sales keep this tax. Products that use it as their default tax will have no tax. Enter your PIN to delete it.', 'Delete'),
                enter: 'up',
                acts: [['type', 'pin', '••••', { hide: 'confoff', show: 'confirm' }], ['tap', 'confirm']],
            },
            {
                cap: 'The tax is deleted and no longer listed.',
                s: taxesPage({ taxes: TAXES, groups: TC_MONTH.slice(1), total: '₦1,250.00' }),
                enter: 'none',
                acts: [['wait', 800]],
            },
        ],
    };

    D['tax-collected'] = {
        title: 'Seeing the tax you collected',
        steps: [
            {
                cap: 'Open the **Menu**, open **General** and tap **Taxes**.',
                s: menuGeneral(),
                enter: 'up',
                acts: [['tap', 'mi-taxes']],
            },
            {
                cap: '**Tax Collected** at the top adds up the tax on your sales. It opens on **This Month**, with a line for each tax and the **Total**.',
                s: taxesPage({ taxes: TAXES_VAT, groups: TC_MONTH, total: '₦8,483.75' }),
                acts: [['wait', 1200]],
            },
            {
                cap: 'Tap **Today** or **This Year** to see another period.',
                acts: [['tap', 'tc0', { on: 'tc0', off: 'tc1', text: ['tcbody', collectedBody([['VAT', '₦1,350.00', [['VAT 7.5%', '₦1,350.00']]]], '₦1,350.00')] }],
                    ['wait', 700],
                    ['tap', 'tc2', { on: 'tc2', off: 'tc0', text: ['tcbody', collectedBody([['VAT', '₦86,420.25', [['VAT 7.5%', '₦86,420.25']]], ['Consumption Tax', '₦14,600.00', [['CT 5%', '₦14,600.00']]]], '₦101,020.25')] }]],
            },
            {
                cap: 'It counts sales saved on the server, with refunds already taken off, so it needs the internet. If none was charged, it says **No tax was collected…**',
                acts: [['wait', 500], ['tap', 'tc0', { on: 'tc0', off: 'tc2', text: ['tcbody', collectedBody(null)] }]],
            },
        ],
    };
    // Just the figures inside Tax Collected (to swap them when a period is tapped)
    function collectedBody(groups, total) {
        const html = collected(0, groups, total);
        const m = html.match(/data-a="tcbody">([\s\S]*)<\/div><div style="text-align:center;font-size:7px/);
        return m ? m[1] : '';
    }

    // ── Notifications ────────────────────────────────────────────────────────
    const NI = { sale: MI.bag, product: MI.box, people: MI.people, gear: MI.gear };
    const entry = (o) => `<div${at(o.a)} style="display:flex;gap:7px;align-items:flex-start;background:${PEACH};border:1px solid ${o.on ? OR : PEACH_LINE};border-radius:10px;padding:7px 8px;flex-shrink:0">` +
        `<span style="flex:0 0 22px;height:22px;border-radius:50%;background:#fff;border:1px solid ${PEACH_LINE};display:flex;align-items:center;justify-content:center;color:${OR}">${svg(NI[o.k], 11)}</span>` +
        `<div style="flex:1;min-width:0"><div style="font-size:9px;font-weight:600;color:#333">${o.t}</div><div style="font-size:8px;color:#444;line-height:1.35">${o.x}</div>` +
        `<div style="font-size:7px;color:#999;margin-top:3px">${o.d}</div></div>` +
        (o.go ? `<span style="color:#999;display:flex;margin-top:2px">${ic('right', 10, 2.4)}</span>` : '') + '</div>';
    const ENTRIES = [
        { k: 'sale', t: 'New Sale', x: 'Mary Uyor made a sale of ₦4,000.00 (3 items) with receipt number MEG-747T-8', d: '7 December 2026 | 4:09 PM', go: true, a: 'n-sale' },
        { k: 'product', t: 'Supply Recorded', x: 'Joshua Riebelle added 24 units of Peak Milk Tin 400g as new supply from Prosper Ventures. Current quantity now 48 units', d: '7 December 2026 | 11:20 AM', go: true },
        { k: 'sale', t: 'Discount Given', x: 'Mary Uyor applied a ₦100.00 discount to receipt number - MEG-747T-6', d: '6 December 2026 | 5:42 PM', go: true },
        { k: 'people', t: 'Staff Updated', x: 'Joshua Riebelle changed the permissions of Mary Uyor', d: '5 December 2026 | 10:30 AM', go: true },
        { k: 'gear', t: 'Records Exported', x: 'Joshua Riebelle exported sales records', d: '4 December 2026 | 7:33 AM' },
    ];
    const dchip = (l, v, a) => `<span${at(a)} style="background:${PEACH};border:1px solid ${PEACH_LINE};border-radius:9px;padding:2px 7px;font-size:8px;color:#8a8a8a">${l} <span style="color:#333">${v}</span></span>`;
    const notifPage = (o = {}) => K.page({ left: 'back', title: 'Notifications', tight: true },
        `<div data-a="dur" style="display:flex;align-items:center;gap:7px;background:${PEACH};border:1px solid ${PEACH_LINE};border-radius:999px;height:28px;padding:0 12px;font-size:9px;color:#333;flex-shrink:0">` +
        `<span style="color:${OR};display:flex">${ic('cal', 12)}</span><span style="flex:1">Select Duration</span><span style="color:${OR};display:flex">${ic('right', 13, 2.6)}</span></div>` +
        `<div style="display:flex;justify-content:center;gap:8px;flex-shrink:0">${dchip('From:', o.from || '8/Nov/2026', 'from')}${dchip('To:', o.to || '7/Dec/2026', 'to')}</div>` +
        (o.entries || ENTRIES).map(entry).join(''));

    // The calendar for a range of days (Notifications: Select Duration). sel: [first, last] in December
    const rangePicker = (o = {}) => {
        const [a, b] = o.sel || [];
        const nov = o.nov || [];
        const cell = (d, inR, end, mo) => `<span${at(mo === 'd' ? 'r' + d : '')} style="height:19px;display:flex;align-items:center;justify-content:center;font-size:8.5px;${inR ? `background:#ffe0cc;` : ''}${end ? `background:${OR};color:#fff;border-radius:50%;` : 'color:#333;'}">${d}</span>`;
        const month = (name, start, days, isIn, isEnd, mo) => `<div style="font-size:8.5px;color:#555;margin:8px 0 3px 4px">${name}</div><div style="display:grid;grid-template-columns:repeat(7,1fr);row-gap:3px">` +
            '<span></span>'.repeat(start) + Array.from({ length: days }, (_, i) => cell(i + 1, isIn(i + 1), isEnd(i + 1), mo)).join('') + '</div>';
        const head = o.label || 'Nov 8 – Dec 7';
        return `<div style="flex:1;min-height:0;background:#fdf6f2;display:flex;flex-direction:column;padding:30px 12px 0">` +
            `<div style="display:flex;justify-content:space-between;align-items:center;padding:6px 2px"><span style="display:flex;color:#333">${ic('x', 14, 2.4)}</span><span data-a="show" style="font-size:10px;font-weight:600;color:${OR}">Show</span></div>` +
            `<div style="font-size:8.5px;color:#555;padding:4px 2px 0">Select range</div>` +
            `<div style="display:flex;justify-content:space-between;align-items:center;padding:4px 2px 8px;border-bottom:1px solid #e8dcd6"><span data-a="rlabel" style="font-size:17px;color:#222">${head}</span><span style="display:flex;color:#555">${ic('pencil', 13)}</span></div>` +
            `<div style="display:grid;grid-template-columns:repeat(7,1fr);font-size:8px;color:#555;text-align:center;padding:6px 0;border-bottom:1px solid #e8dcd6">${['S', 'M', 'T', 'W', 'T', 'F', 'S'].map((d) => `<span>${d}</span>`).join('')}</div>` +
            month('November 2026', 0, 30, (d) => nov.length && d > nov[0] && d <= 30, (d) => nov[0] === d, 'n') +
            month('December 2026', 2, 31, (d) => (a && b && d > a && d < b) || (nov.length && d < b), (d) => d === a || d === b, 'd') + '</div>';
    };

    // A sale's details (opened from a notification)
    const kv2 = (l, lv, r, rv, big) => `<div style="display:flex;justify-content:space-between;padding:5px 0;border-bottom:1px solid ${PEACH_LINE}">` +
        `<div><div style="font-size:7.5px;color:#999">${l}</div><div style="font-size:${big ? 13 : 9.5}px;color:#333">${lv}</div></div>` +
        `<div style="text-align:right"><div style="font-size:7.5px;color:#999">${r}</div><div style="font-size:${big ? 11 : 9.5}px;color:#333">${rv}</div></div></div>`;
    const saleDetails = () => K.page({ left: 'back', tight: true },
        `<div style="background:${PEACH};border:1px solid ${PEACH_LINE};border-radius:10px;padding:4px 10px 6px">` +
        kv2('Total:', `<b>${money('₦4,000.00')}</b>`, 'Discount:', money('₦0.00'), true) +
        kv2('Profit:', money('₦400.00'), 'Qty of Items', '3', true) +
        kv2('Sold by:', 'Mary Uyor', 'Receipt No:', 'MEG-747T-8') +
        `<div style="padding:5px 0;border-bottom:1px solid ${PEACH_LINE}"><div style="font-size:7.5px;color:#999">Payment mode:</div><span style="display:inline-block;margin-top:3px;background:${PEACH_LINE};border-radius:10px;padding:3px 8px;font-size:8.5px;color:${OR}">Cash: ₦4,000.00</span></div>` +
        `<div style="display:flex;justify-content:space-between;padding:5px 0 0"><div><div style="font-size:7.5px;color:#999">Bought by:</div><div style="font-size:9.5px;color:#333">Walk-in Customer</div></div><div style="text-align:right"><div style="font-size:7.5px;color:#999">Sold at:</div><div style="font-size:8.5px;color:#333">4:09 PM, 7/Dec/2026</div></div></div></div>` +
        [[2, 'Peak Milk Tin (400g)', '₦3,600.00'], [1, 'Coca Cola Plastic Bottle (50cl)', '₦400.00']].map(([q, n, v]) => `<div style="display:flex;align-items:center;gap:8px;background:#fff;border:1px solid ${PEACH_LINE};border-radius:8px;padding:7px 9px">` +
            `<div style="font-size:8px;color:#333;text-align:center">Qty<br><span style="color:#999">${q}</span></div><div style="flex:1;text-align:center;font-size:9px;color:#333">${n}</div>` +
            `<span style="font-size:9px;color:#333">${money(v)}</span><span style="color:${OR};display:flex">${ic('right', 13, 2.6)}</span></div>`).join('') + K.grow() +
        K.split(K.btn('Refund Sale', { kind: 'line', icon: 'receipts', a: 'refund' }), K.btn('Send/Print Receipt', { kind: 'line', icon: 'print', a: 'send' })) + K.gap(12));

    D['notifications'] = {
        title: 'Checking notifications',
        steps: [
            {
                cap: 'Open the **Menu**, open **General** and tap **Notifications**. (The round bell at the top of the menu opens it too; its badge shows how many are new.)',
                s: menuGeneral(),
                enter: 'up',
                acts: [['tap', 'mi-notifications']],
            },
            {
                cap: 'You see what happened in your store over the last 30 days: sales, supplies, discounts, staff changes and more, with who did it.',
                s: notifPage(),
                acts: [['wait', 1500]],
            },
            {
                cap: 'To see other days, tap **Select Duration**.',
                acts: [['tap', 'dur']],
            },
            {
                cap: 'Tap the first day, then the last day, and tap **Show**.',
                s: rangePicker({ sel: [1, 5], label: 'Dec 1 – Dec 5' }),
                enter: 'up',
                acts: [['tap', 'r1'], ['tap', 'r5'], ['tap', 'show']],
            },
            {
                cap: 'Only that period shows (**From:** and **To:**). Entries with an arrow can be opened: tap one.',
                s: notifPage({ from: '1/Dec/2026', to: '5/Dec/2026', entries: [Object.assign({}, ENTRIES[2], { a: 'n-disc' }), ENTRIES[3], ENTRIES[4]] }),
                enter: 'back',
                acts: [['tap', 'n-disc']],
            },
            {
                cap: 'It opens the record it is about: here, the sale with receipt **MEG-747T-6**.',
                s: saleDetails().replace('MEG-747T-8', 'MEG-747T-6').replace('₦0.00', '₦100.00'),
                acts: [['wait', 800]],
            },
        ],
    };

    // ── Export Records ───────────────────────────────────────────────────────
    const KINDS = ['Products', 'Low stock', 'Out of stock', 'Expiring in 7 days', 'Expiring in 30 days', 'Expiring in 60 days', 'Expiring in 90 days', 'Expired products', 'Sale Records', 'Supply', 'Suppliers', 'Customers', 'Expenses'];
    const exportPage = (o = {}) => K.page({ left: 'back', title: 'Export Records', mid: true },
        K.drop({ circ: 'insights', ph: 'Select category', val: o.cat, a: 'cat' }) +
        K.drop({ circ: 'clock', ph: 'Select Duration', val: o.dur, a: 'dur' }) +
        (o.custom ? `<div style="display:flex;justify-content:center;gap:10px">${dchip('From:', o.from || '8/Nov/2026', 'from')}${dchip('To:', o.to || '7/Dec/2026', 'to')}</div>` : '') +
        (o.over || ''),
        K.btn('Proceed', { kind: o.ready ? 'fill' : 'off', size: 'mid', a: 'proceed' }));
    const ddText = (v) => `<span class="fd-v">${v}</span><span class="fd-end">${ic('down', 13)}</span>`;

    D['export'] = {
        title: 'Exporting your records',
        steps: [
            {
                cap: 'Open the **Menu**, open **General** and tap **Export Records**.',
                s: menuGeneral(),
                enter: 'up',
                acts: [['tap', 'mi-export-records']],
            },
            {
                cap: 'Tap **Select category** and choose what to export, for example **Sale Records**.',
                s: exportPage({ over: later('catl', K.ddList(KINDS.slice(4).map((k, i) => [k, 'k' + i]), { top: 292, left: 56 })) }),
                acts: [['tap', 'cat', { show: 'catl' }], ['tap', 'k4', { hide: 'catl', text: ['cat', ddText('Sale Records')] }]],
            },
            {
                cap: 'Tap **Select Duration** and choose the period, e.g. **Last 30 days**. (Products, customers and suppliers can also go back to **All Time**.)',
                s: exportPage({ cat: 'Sale Records', over: later('durl', K.ddList([['Last 7 days', 'd0'], ['Last 30 days', 'd1'], ['Last 90 days', 'd2'], ['Custom Period', 'd3']], { top: 343, left: 56 })) }),
                enter: 'none',
                acts: [['tap', 'dur', { show: 'durl' }], ['tap', 'd1', { hide: 'durl', text: ['dur', ddText('Last 30 days')] }]],
            },
            {
                cap: 'Tap **Proceed**.',
                s: exportPage({ cat: 'Sale Records', dur: 'Last 30 days', ready: true }),
                enter: 'none',
                acts: [['tap', 'proceed']],
            },
            {
                cap: '**Confirm Record Export** shows the email it goes to. Enter your 4-digit **PIN** and tap **Confirm Export**.',
                s: K.sheet(exportPage({ cat: 'Sale Records', dur: 'Last 30 days', ready: true }),
                    K.h('Confirm Record Export', { big: true }) + K.lead('Enter your 4-digit PIN to complete the process.') +
                    `<div style="font-size:9px;color:#444;text-align:center">Records will be exported to this email: <b style="color:${OR}">joshua@megastores.ng</b></div>` +
                    K.input({ icon: 'authPin', ph: 'PIN', end: 'eye', a: 'pin' }) + K.gap(4) +
                    K.btns(K.btn('Cancel', { kind: 'line', a: 'cancel' }), K.btn('Confirm Export', { a: 'confirm' })), { top: true }) + K.np(),
                enter: 'up',
                acts: [['type', 'pin', '••••'], ['tap', 'confirm']],
            },
            {
                cap: '**Export on its way to your email.** It goes to the email on your profile, so add one there first if you haven’t.',
                s: okSheet(exportPage({ cat: 'Sale Records', dur: 'Last 30 days', ready: true }), 'Export on its way to your email'),
                enter: 'up',
                acts: [['tap', 'continue']],
            },
        ],
    };

    // ── Reset Quantity (whole store) ─────────────────────────────────────────
    const resetPage = (o = {}) => K.page({ left: 'back', title: 'Reset Quantity', mid: true },
        K.drop({ circ: 'myBranches', ph: 'Select Store/Warehouse', val: o.store, a: 'store' }) + (o.over || ''),
        K.btn('Reset Quantity', { kind: o.store ? 'fill' : 'off', size: 'mid', a: 'reset' }));
    const resetSheet = () => K.sheet(resetPage({ store: 'Mega Stores' }),
        `<div style="display:flex;justify-content:center;align-items:center;gap:5px" class="fd-h fd-big"><span style="color:${RED};display:flex">${mi('warn', 16)}</span>Reset Quantity to Zero (0)</div>` +
        `<div style="font-size:9px;color:#444;text-align:center;line-height:1.45">This will reset all <b>248</b> products in <b>Mega Stores</b> to Zero (0). <b style="color:${RED}">This action is irreversible. </b><b>Proceed with caution.</b></div>` +
        `<div style="font-size:8.5px;color:#555;text-align:center">Give a reason and enter your 4-digit PIN to reset the quantity to zero (0)</div>` +
        `<div class="fd-in" data-a="reason" data-fl="Reason"><span style="color:${OR};display:flex">${mi('note', 13)}</span><span class="fd-ph">Reason, e.g. Stock take</span></div>` +
        K.input({ icon: 'authPin', ph: 'PIN', end: 'eye', a: 'pin' }) + K.gap(4) +
        K.btns(K.btn('Cancel', { kind: 'line', a: 'cancel' }), K.btn('Confirm Reset', { kind: 'off', a: 'confoff' }) + '<span class="fd-b" data-a="confirm" style="display:none">Confirm Reset</span>'),
        { top: true, style: 'gap:8px' }) + K.np();

    D['reset-all'] = {
        title: 'Resetting all quantities to zero',
        steps: [
            {
                cap: 'Open the **Menu**, open **General** and tap **Reset Quantity**.',
                s: menuGeneral(),
                enter: 'up',
                acts: [['tap', 'mi-reset-quantity']],
            },
            {
                cap: 'Tap **Select Store/Warehouse** and choose the store.',
                s: resetPage({ over: later('stl', K.ddList([['Mega Stores', 's0'], ['Mosky Stores', 's1'], ['Mega Stores Warehouse', 's2']], { top: 320, left: 56 })) }),
                acts: [['tap', 'store', { show: 'stl' }], ['tap', 's0', { hide: 'stl', text: ['store', ddText('Mega Stores')] }]],
            },
            {
                cap: 'Tap **Reset Quantity**.',
                s: resetPage({ store: 'Mega Stores' }),
                enter: 'none',
                acts: [['tap', 'reset']],
            },
            {
                cap: 'Read the warning: every product in the store goes to zero, and **This action is irreversible.**',
                s: resetSheet(),
                enter: 'up',
                acts: [['wait', 1200]],
            },
            {
                cap: 'Type a reason (for example “Stock take”), enter your 4-digit **PIN** and tap **Confirm Reset**.',
                acts: [['type', 'reason', 'Stock take'], ['type', 'pin', '••••', { hide: 'confoff', show: 'confirm' }], ['tap', 'confirm']],
            },
            {
                cap: '**Quantity Reset Successfully.** To change just one product, use **Reduce/Reset Quantity** on its page.',
                s: okSheet(resetPage({ store: 'Mega Stores' }), 'Quantity Reset Successfully'),
                enter: 'up',
                acts: [['tap', 'continue']],
            },
        ],
    };

    // ── Payment Methods ──────────────────────────────────────────────────────
    const pmRow = (n, c, a) => `<div${at(a)} style="display:flex;align-items:center;background:${PEACH};border:1px solid ${PEACH_LINE};border-radius:7px;padding:6px 9px;flex-shrink:0">` +
        `<div style="flex:1"><div style="font-size:10.5px;color:#333;padding-left:2px">${n}</div>${chip(c)}</div><span style="color:${OR};display:flex">${ic('right', 14, 2.6)}</span></div>`;
    const PMS = [['Cash', 'Cash'], ['Opay', 'POS (Debit/Credit Card) - Ogba', 'pm-opay'], ['PremiumTrust', 'POS (Debit/Credit Card)'], ['PALMPAY', 'POS (Debit/Credit Card)']];
    const pmList = (rows) => K.page({ left: 'back', title: 'Payment Methods', tight: true },
        K.sum(`Total Payment Methods: <b>${rows.length}</b>`) +
        `<div class="fd-sr">${`<span class="fd-srch">${ic('search', 11)}<span>Search</span></span>`}${K.circ('paymentMethod', { fill: true })}${K.input({ val: 'All', end: 'down' })}</div>` +
        rows.map(([n, c, a]) => pmRow(n, c, a)).join(''),
        K.btn('Add Payment Method', { size: 'mid', icon: 'paymentMethod', a: 'addpm' }));
    const storeTick = (n, a, on) => `<div class="fd-row${on ? ' fd-on' : ''}"${at(a)} style="justify-content:flex-start;gap:7px;background:none;border:0;padding:3px 4px;min-height:0"><span class="fd-box">${ic('check', 9, 3)}</span><span>${n}</span></div>`;
    const addPm = (o = {}) => K.page({ left: 'back', title: 'Add Payment Method', tight: true },
        K.drop({ circ: 'paymentMethod', ph: 'Payment Method', val: o.type, a: 'ptype' }) +
        K.drop({ circ: 'selectBank', ph: 'Select Bank', val: o.bank, a: 'bank' }) +
        `<div style="display:flex;gap:7px;align-items:center;font-size:9px;color:#333;margin-top:4px"><span class="fd-circ">${g('listOfStoreWarehouse', 14)}</span>Select Store(s) to add selected payment method to:</div>` +
        `<div style="padding-left:34px">${storeTick('Mega Stores', 'st0', o.st0)}${storeTick('Mosky Stores', 'st1')}${storeTick('Mega Stores Warehouse', 'st2')}</div>` +
        K.input({ ph: 'Label here... (Optional)', fl: 'Label here... (Optional)', val: o.label, a: 'label' }) + (o.over || ''),
        K.btn('Save Payment Method', { kind: o.ready ? 'fill' : 'off', size: 'mid', a: 'save' }));
    const pmDetails = (base) => K.sheet(base,
        K.h('Opay', { big: true }) + `<div style="text-align:center;font-size:9.5px;color:#333;margin-bottom:14px">POS (Debit/Credit Card) - Ogba</div>` +
        K.btn('Delete this Payment Method', { size: 'full', a: 'delpm' }) + K.btn('Cancel', { kind: 'line', size: 'full', a: 'cancel' }) + K.gap(8),
        { style: 'gap:9px;padding-top:28px' });
    const PMS_NEW = PMS.concat([['Moniepoint', 'Bank Transfer - Shop 2']]);

    D['payment-method'] = {
        title: 'Adding or deleting a payment method',
        steps: [
            {
                cap: 'Open the **Menu**, open **General** and tap **Payment Methods**.',
                s: menuGeneral(),
                enter: 'up',
                acts: [['tap', 'mi-payment-methods']],
            },
            {
                cap: 'Tap **Add Payment Method**.',
                s: pmList(PMS),
                acts: [['tap', 'addpm']],
            },
            {
                cap: 'Choose the **Payment Method**, for example **Bank Transfer**, then the bank under **Select Bank**.',
                s: addPm({
                    over: later('typl', K.ddList([['Bank Transfer', 't0'], ['POS (Debit/Credit Card)', 't1']], { top: 150, left: 56 })) +
                        later('bankl', K.ddList([['Access', 'b0'], ['GTB', 'b1'], ['Moniepoint', 'b2'], ['Opay', 'b3'], ['Zenith', 'b4']], { top: 194, left: 56 })),
                }),
                acts: [['tap', 'ptype', { show: 'typl' }], ['tap', 't0', { hide: 'typl', text: ['ptype', ddText('Bank Transfer')] }],
                    ['tap', 'bank', { show: 'bankl' }], ['tap', 'b2', { hide: 'bankl', text: ['bank', ddText('Moniepoint')] }]],
            },
            {
                cap: 'Tick the store(s) to add it to. Add a **Label** if you like (needed if you already have this bank), and tap **Save Payment Method**.',
                s: addPm({ type: 'Bank Transfer', bank: 'Moniepoint' }) ,
                enter: 'none',
                acts: [['tap', 'st0', { on: 'st0' }], ['type', 'label', 'Shop 2'], ['tap', 'save']],
            },
            {
                cap: '**Payment Method Added Successfully.** Tap **View List of Payment Methods**. It now shows when you take payment for a sale.',
                s: okSheet(addPm({ type: 'Bank Transfer', bank: 'Moniepoint', st0: true, label: 'Shop 2', ready: true }), 'Payment Method Added Successfully',
                    K.btn('View List of Payment Methods', { kind: 'white', size: 'full', a: 'viewlist' }) +
                    K.btn('Add another Payment Method', { kind: 'line', size: 'full', a: 'another', style: 'background:none;color:#fff;border-color:#fff' })),
                enter: 'up',
                acts: [['tap', 'viewlist']],
            },
            {
                cap: 'To delete one, tap it in the list.',
                s: pmList(PMS_NEW),
                acts: [['tap', 'pm-opay']],
            },
            {
                cap: 'Tap **Delete this Payment Method**.',
                s: pmDetails(pmList(PMS_NEW)),
                enter: 'up',
                acts: [['tap', 'delpm']],
            },
            {
                cap: 'Enter your 4-digit **PIN** and tap **Confirm Delete**.',
                s: K.sheet(pmList(PMS_NEW), K.h('Confirm Delete', { big: true }) + K.lead('Enter your 4-digit PIN to complete the process.') +
                    K.input({ icon: 'authPin', ph: 'PIN', end: 'eye', a: 'pin' }) + K.gap(4) +
                    K.btns(K.btn('Cancel', { kind: 'line', a: 'cancel' }), K.btn('Confirm Delete', { a: 'confirm' })), { top: true }) + K.np(),
                enter: 'up',
                acts: [['type', 'pin', '••••'], ['tap', 'confirm']],
            },
            {
                cap: '**Payment Method Deleted Successfully.**',
                s: okSheet(pmList(PMS_NEW.filter((r) => r[0] !== 'Opay')), 'Payment Method Deleted Successfully'),
                enter: 'up',
                acts: [['tap', 'continue']],
            },
        ],
    };

    // ── Picking dates ────────────────────────────────────────────────────────
    D['pick-date'] = {
        title: 'Picking a date or a period',
        steps: [
            {
                cap: 'Pages with a list over time let you pick the period. On **Notifications**, tap **Select Duration**.',
                s: notifPage(),
                acts: [['tap', 'dur']],
            },
            {
                cap: 'A calendar opens with the current period marked. Tap the **first day**, then the **last day**. Scroll up for earlier months.',
                s: rangePicker({ nov: [8], sel: [null, 7] }),
                enter: 'up',
                acts: [['wait', 500]],
            },
            {
                cap: 'Here: tap **1**, then **5**. The top shows the period you picked.',
                s: rangePicker(),
                enter: 'none',
                acts: [['tap', 'r1', { text: ['rlabel', 'Dec 1 – End Date'] }], ['tap', 'r5', { text: ['rlabel', 'Dec 1 – Dec 5'] }]],
            },
            {
                cap: 'Tap **Show** (other pages say **Save** or **OK**). The page shows **From:** and **To:**.',
                s: rangePicker({ sel: [1, 5], label: 'Dec 1 – Dec 5' }),
                enter: 'none',
                acts: [['tap', 'show']],
            },
            {
                cap: 'Some pages pick one date at a time, like **Custom Period** on **Export Records**: tap **From:** (or **To:**).',
                s: exportPage({ cat: 'Sale Records', dur: 'Custom Period', custom: true, ready: true }),
                acts: [['tap', 'from']],
            },
            {
                cap: 'Tap the day and tap **OK**. Tap the ✎ pencil to type the date instead, or **Cancel** to keep the old one.',
                s: K.cal(exportPage({ cat: 'Sale Records', dur: 'Custom Period', custom: true, ready: true }), { label: 'Sun, Nov 8', month: 'November 2026', day: 8, days: 30, start: 0 }),
                enter: 'up',
                acts: [['tap', 'd1', { on: 'd1', off: 'd8', text: ['callabel', 'Sun, Nov 1'] }], ['tap', 'calok']],
            },
            {
                cap: 'The date is set. Export periods can cover up to 90 days.',
                s: exportPage({ cat: 'Sale Records', dur: 'Custom Period', custom: true, ready: true, from: '1/Nov/2026' }),
                enter: 'none',
                acts: [['wait', 800]],
            },
        ],
    };

    // ═══ Ask about your business (the on-device assistant) ═════════════════
    // Offered on Android phones with 8 GB of memory and iPhones with 6 GB (a ~550 MB download, Gemma 3 1B);
    // iPhones with Apple Intelligence use Apple's built-in model instead. Labels from report_assistant_sheet.dart.
    const askBtn = `<span class="fd-b fd-mid" data-a="ask" style="position:absolute;right:12px;bottom:62px;z-index:2;gap:6px;box-shadow:0 4px 12px rgba(255,102,0,.35)">${ic('sparkle', 12, 2.4)}Ask about your business</span>`;
    const repAsk = () => rep() + askBtn;
    const asstHead = (o = {}) => `<div style="display:flex;align-items:center;gap:8px;padding-right:${o.trash ? 52 : 26}px">` +
        `<span style="width:24px;height:24px;border-radius:50%;background:${OR};color:#fff;display:flex;align-items:center;justify-content:center;flex-shrink:0">${ic('sparkle', 13, 2.4)}</span>` +
        `<b style="font-size:12px;font-weight:600;color:#333">Ask about your business</b></div>` +
        (o.trash ? `<span data-a="trash" style="position:absolute;top:14px;right:42px;color:#9e9e9e;display:flex">${ic('trash', 14)}</span>` : '');
    const li2 = (icn, t) => `<div style="display:flex;gap:7px;align-items:flex-start;font-size:7.5px;color:#444;line-height:1.4"><span style="color:${OR};display:flex;flex-shrink:0;margin-top:1px">${ic(icn, 10)}</span><span>${t}</span></div>`;
    const offerSheet = (o = {}) => K.sheet(repAsk(),
        asstHead() +
        K.lead('Ask questions about your sales, profit, stock and more, typed or spoken, and get answers from your reports saved on this phone. Once it’s set up it works without internet.') +
        `<div style="background:#fff;border:1px solid ${PEACH_LINE};border-radius:12px;padding:8px 10px;display:flex;flex-direction:column;gap:5px">` +
        `<b style="font-size:8.5px;color:#333">Before you download</b>` +
        li2('upload', 'A one-time download of about 550 MB. Use Wi-Fi: on mobile data it uses about 550 MB of your data.') +
        li2('box', 'Needs about 0.9 GB of free space (this phone has 23 GB free).') +
        li2('warn', 'While it answers it uses about 1 to 1.5 GB of memory and a lot of the phone’s processing: the phone can get warm, the battery drains faster and other apps may slow down. Each answer takes a few seconds.') +
        li2('clock', 'It only runs while the chat is open, and frees the memory when you close it. You can remove it any time to get the space back.') +
        li2('info', 'Answers come from your reports saved on this phone. Check important figures on the Reports page.') + '</div>' +
        K.note('Gemma is provided under and subject to the Gemma Terms of Use found at <span style="color:#f60;text-decoration:underline">ai.google.dev/gemma/terms</span>') +
        K.split(K.btn('Not now', { kind: 'line', size: 'mid' }), K.btn('Download (550 MB)', { size: 'mid', a: 'download' })), { a: 'offer' });
    const dlSheet = () => K.sheet(repAsk(),
        asstHead() + K.gap(4) + K.h('Downloading the assistant') +
        `<div class="fd-bar" style="height:6px" data-a="dlbar"><i style="width:2%"></i></div>` +
        `<div style="text-align:center;font-size:9px;font-weight:600;color:#333" data-a="dltext">13 MB of 550 MB · 2%</div>` +
        K.note('You can leave this page: the download carries on while ShopKite is open. If the app closes, it carries on from where it stopped next time.') +
        K.btn('Cancel download', { kind: 'line', size: 'full' }));
    const qChip = (t, a) => `<span data-a="${a}" style="display:inline-block;background:#fff;border:1px solid ${OR};color:${OR};border-radius:999px;padding:4px 9px;font-size:7.5px">${t}</span>`;
    const bubbleMe = (t) => `<div style="align-self:flex-end;max-width:80%;background:${OR};color:#fff;border-radius:14px 14px 4px 14px;padding:6px 10px;font-size:8.5px;line-height:1.35">${t}</div>`;
    const bubbleBot = (t, a) => `<div${at(a)} style="align-self:flex-start;max-width:84%;background:${PEACH};border:1px solid ${PEACH_LINE};color:#333;border-radius:14px 14px 14px 4px;padding:6px 10px;font-size:8.5px;line-height:1.4">${t}</div>`;
    const chatSheet = (body, o = {}) => repAsk() + '<div class="fd-dim"></div>' +
        `<div class="fd-sheet fd-top-sheet" style="top:30px;bottom:0;border-radius:22px 22px 0 0;background:#fff;padding:14px 12px 22px;gap:8px">` +
        `<span class="fd-x fd-plain" style="top:12px">${ic('x', 14, 2.6)}</span>` + asstHead({ trash: true }) +
        K.note('Answers come from your reports saved on this phone (updated 11 Dec, 9:31 AM). The assistant uses extra battery while it answers.') +
        `<div style="flex:1;min-height:0;display:flex;flex-direction:column;gap:7px;overflow:hidden" data-a="msgs">${body}</div>` +
        `<div style="display:flex;gap:6px;align-items:center">${K.input({ ph: 'Ask about your business', a: 'q', style: 'flex:1' })}` +
        `<span data-a="mic" style="width:30px;height:30px;border-radius:50%;border:1.3px solid ${OR};color:${OR};display:flex;align-items:center;justify-content:center;flex-shrink:0">${mi('mic', 13)}</span>` +
        `<span data-a="send" style="width:30px;height:30px;border-radius:50%;background:${o.send ? OR : '#ffc9a6'};color:#fff;display:flex;align-items:center;justify-content:center;flex-shrink:0">${ic('arrowL', 13, 2.6).replace('<svg', '<svg style="transform:rotate(180deg)"')}</span></div></div>`;
    const tryAsking = `<div style="text-align:center;font-size:9px;font-weight:600;color:#333;margin-top:8px">Try asking</div>` +
        `<div style="display:flex;flex-wrap:wrap;gap:5px;justify-content:center">${qChip('How were sales this month?', 'c0')}${qChip('What sold best last month?', 'c1')}` +
        `${qChip('How does this month compare with last month?', 'c2')}${qChip('Who are my top customers?', 'c3')}</div>`;

    D['assistant'] = {
        title: 'Asking about your business',
        steps: [
            {
                cap: 'On the **Reports** tab, tap **Ask about your business** at the bottom right.',
                s: repAsk(),
                enter: 'fade',
                acts: [['tap', 'ask']],
            },
            {
                cap: 'The first time, the assistant needs a one-time download of about **550 MB**. Read **Before you download**: use Wi-Fi, and it needs about 0.9 GB of free space.',
                s: offerSheet(),
                enter: 'up',
                acts: [['wait', 600]],
            },
            {
                cap: 'Tap **Download (550 MB)**.',
                acts: [['tap', 'download']],
            },
            {
                cap: 'Wait while it downloads. You can leave this page: the download carries on while ShopKite is open, and picks up where it stopped if the app closes.',
                s: dlSheet(),
                enter: 'none',
                acts: [['wait', 500], ['set', { text: [['dlbar', '<i style="width:46%"></i>'], ['dltext', '255 MB of 550 MB · 46%']] }], ['wait', 900],
                    ['set', { text: [['dlbar', '<i style="width:100%"></i>'], ['dltext', '550 MB of 550 MB · 100%']] }]],
            },
            {
                cap: 'When it’s ready the chat opens. Tap one of the questions under **Try asking**, or type your own.',
                s: chatSheet(tryAsking),
                enter: 'fade',
                acts: [['tap', 'c1', { text: ['msgs', bubbleMe('What sold best last month?')] }]],
            },
            {
                cap: 'The answer comes from the reports saved on your phone, in a few seconds.',
                acts: [['wait', 700], ['set', { text: ['msgs', bubbleMe('What sold best last month?') + bubbleBot('Your best-selling products in November 2026 were Baba Africa ofada rice, with sales of ₦108,000.00, followed by Peak Milk Tin 400g.')] }]],
            },
            {
                cap: 'Ask anything else about your sales, profit, stock or customers. Tap the **microphone** to speak your question instead of typing.',
                acts: [['type', 'q', 'How does this month compare?', {}], ['tap', 'send', { text: [['msgs', bubbleMe('What sold best last month?') + bubbleBot('Your best-selling products in November 2026 were Baba Africa ofada rice, with sales of ₦108,000.00, followed by Peak Milk Tin 400g.') + bubbleMe('How does this month compare?') + bubbleBot('So far this month, sales are ₦96,450.00, 12% more than the same days of November.')], ['q', '<span class="fd-ph">Ask about your business</span>']] }]],
            },
        ],
    };

    // Removing it: App Settings → Ask about your business → Remove (assistant_model_tile.dart)
    const setTile = (inner, a) => `<div${at(a)} style="flex-shrink:0;display:flex;align-items:center;gap:8px;padding:8px 12px;border-radius:16px;background:#fff6f3;border:1px solid #ffe7d0">${inner}</div>`;
    const asstSettings = () => K.page({ left: 'back', title: 'Settings', scroll: 'set' },
        setTile('<b style="font-size:9.5px;color:#4d4d4d;flex:1">Receipt info</b>' + ic('right', 12)) +
        setTile('<b style="font-size:9.5px;color:#4d4d4d;flex:1">Receipt printers</b>' + ic('down', 12)) +
        setTile(`<b style="font-size:9.5px;color:#4d4d4d;flex:1">App sounds</b><span style="background:${OR};color:#fff;font-size:8px;border-radius:999px;padding:2px 7px">5/5</span>`) +
        setTile('<div style="flex:1"><b style="font-size:9.5px;color:#4d4d4d">Share usage statistics</b><div style="font-size:7.5px;color:#a6a6a6">Helps improve ShopKite. No names, phone numbers or amounts are sent.</div></div><span class="fd-sw fd-on"></span>') +
        setTile(`<div style="flex:1"><b style="font-size:9.5px;color:#4d4d4d">Ask about your business</b><div style="font-size:7.5px;color:#a6a6a6">The assistant’s model takes 550 MB on this phone. Remove it to free the space.</div></div>${K.btn('Remove', { kind: 'line', a: 'remove' })}`, 'asst'),
        K.btn('Save', { kind: 'off', size: 'mid' }));

    D['assistant-remove'] = {
        title: 'Removing the assistant',
        steps: [
            {
                cap: 'Open the **Menu**, open **General** and tap **App Settings**.',
                s: menuGeneral(),
                enter: 'up',
                acts: [['tap', 'mi-app-settings']],
            },
            {
                cap: 'Find **Ask about your business**. It shows how much space the assistant takes. Tap **Remove**.',
                s: asstSettings(),
                acts: [['tap', 'remove']],
            },
            {
                cap: 'Under **Remove the assistant?**, tap **Remove**.',
                s: K.sheet(asstSettings(), K.h('Remove the assistant?', { big: true }) +
                    K.lead('This deletes the “Ask about your business” model from this phone and frees 550 MB. You can download it again from the Reports page.') +
                    K.split(K.btn('Cancel', { kind: 'line' }), K.btn('Remove', { size: 'mid', a: 'ok' }))),
                enter: 'up',
                acts: [['tap', 'ok']],
            },
            {
                cap: '**Assistant removed.** The space is free again. (You can also remove it with the bin icon at the top of the chat.)',
                s: K.sheet(asstSettings(), K.h('Assistant removed', { big: true }) + K.lead('550 MB freed on this phone.') + K.btn('Continue', { size: 'mid', a: 'cont' })),
                enter: 'fade',
                acts: [],
            },
        ],
    };
})();
