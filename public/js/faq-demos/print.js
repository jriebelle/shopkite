/*
 * Walkthroughs: printing receipts, receipt details and barcode scanner devices. Screens are drawn with the kit in
 * ../faq-demos.js and copy the app's screens; names and amounts are sample data.
 */
(function () {
    'use strict';
    const { K, g, ic, money } = window.FAQ_DEMO_KIT;
    const D = window.FAQ_DEMOS;

    const OR = '#f60';
    const at = (a) => (a ? ` data-a="${a}"` : '');
    // Something that appears later: a hidden wrapper that a tap's fx shows
    const later = (a, html, style) => `<div${at(a)} style="display:none;${style || ''}">${html}</div>`;
    const wrap = (a, html, style) => `<div${at(a)}${style ? ` style="${style}"` : ''}>${html}</div>`;
    const orange = (html) => `<span style="color:${OR};display:flex">${html}</span>`;
    const grey = (t, o = {}) => `<div style="font-size:${o.size || 9}px;color:${o.color || '#555'};text-align:${o.left ? 'left' : 'center'};line-height:1.4">${t}</div>`;
    const bold = (t, o = {}) => `<div style="font-size:${o.size || 10}px;font-weight:600;color:#222;text-align:${o.center ? 'center' : 'left'}">${t}</div>`;
    const btnRow = (l, r) => `<div style="display:flex;gap:8px">${l}${r}</div>`;
    const half = (b) => `<span style="flex:1;display:flex">${b.replace('class="fd-b', 'style="flex:1" class="fd-b')}</span>`;
    // A grey button (name0) and the orange one that replaces it (name): fx { hide: name0, show: name }
    const swap = (a, off, on) => `<span${at(a + '0')} style="flex:1;display:flex">${off.replace('class="fd-b', 'style="flex:1" class="fd-b')}</span>` +
        `<span${at(a)} style="flex:1;display:none">${on.replace('class="fd-b', 'style="width:100%" class="fd-b')}</span>`;
    const col = (html) => `<div style="display:flex;flex-direction:column;gap:6px">${html}</div>`;

    // ── Sale Successful: orange page, Print/Share receipt and Continue side by side ──
    const saleOk = () => K.ok('Sale Successful').replace(/<span class="fd-b[^"]*" data-a="continue"[^>]*>Continue<\/span><\/div>$/,
        `<div class="fd-split" style="align-self:stretch">` +
        K.btn('Print/Share receipt', { kind: 'white', size: 'mid', icon: 'receipts', a: 'receipt', style: 'padding:0 14px' }) +
        K.btn('Continue', { kind: 'white', size: 'mid', icon: 'sales', a: 'continue', style: 'padding:0 14px' }) + '</div></div>');

    // ── A sale's details (Sales Record) ─────────────────────────────────────
    const payPill = (t) => `<span style="display:inline-block;margin-top:3px;background:var(--fd-peach-line);border-radius:10px;padding:3px 8px;font-size:8.5px;color:${OR}">${t}</span>`;
    const itemRow = (o) => `<div style="display:flex;align-items:center;gap:8px;background:#fff;border:1px solid var(--fd-peach-line);border-radius:8px;padding:7px 9px">` +
        `<div style="font-size:8px;color:#333;text-align:center">Qty<br><span style="color:#999">${o.qty}</span></div>` +
        `<div style="flex:1;text-align:center;font-size:9px;color:#333">${o.name}</div>` +
        `<span style="font-size:9px;color:#333">${money(o.amount)}</span>${orange(ic('right', 13, 2.6))}</div>`;
    const details = () => K.page({ left: 'back', tight: true },
        K.card(
            K.kv2(['Total:', money('₦4,000.00'), { big: true }], ['Discount:', money('₦0.00')]) +
            K.kv2(['Profit:', money('₦400.00'), { big: true }], ['Qty of Items', '3']) +
            K.kv2(['Sold by:', 'Joshua Riebelle'], ['Receipt No:', 'MEG-747T-8']) +
            `<div class="fd-kv2" style="display:block"><span>Payment mode:</span>${payPill('Cash: ₦4,000.00')}</div>` +
            K.kv2(['Bought by:', 'Walk-in Customer'], ['Sold at:', '<span style="font-size:8.5px">4:09 PM, 7/Dec/2026</span>']), { cls: 'bord' }) +
        itemRow({ qty: 2, name: 'Peak Milk Tin (400g)', amount: '₦3,600.00' }) + itemRow({ qty: 1, name: 'Coca Cola Plastic Bottle (50cl)', amount: '₦400.00' }),
        K.split(K.btn('Refund Sale', { kind: 'line', icon: 'salesRecord', a: 'refund' }), K.btn('Send/Print Receipt', { kind: 'line', icon: 'receipts', a: 'print' })));

    // ── Send/Print Receipt pop-up ───────────────────────────────────────────
    const tone = (t, dark) => `<span style="color:${dark ? '#222' : '#a3a3a3'}">${t}</span>`;
    const sendSheet = (base) => K.sheet(base,
        K.h('Send/Print Receipt', { big: true }) +
        `<div style="align-self:center;display:flex;align-items:center;gap:9px;padding:5px 14px;border-radius:999px;background:var(--fd-peach-2);font-size:9px;font-weight:600">${tone('Default', true)}<span class="fd-sw"></span>${tone('Alphabetically', false)}</div>` +
        `<div class="fd-hint" style="font-size:10px;margin:4px 0 4px">Arrange items in <b class="fd-or">default</b> order</div>` +
        K.btn('Print Receipt', { size: 'mid', icon: 'receipts', a: 'sprint', style: 'min-width:140px' }) +
        K.btn('Share Receipt', { size: 'mid', icon: 'share', a: 'share', style: 'min-width:140px' }) + K.gap(26) +
        K.btn('Dismiss', { kind: 'line', size: 'mid' }));

    // ── Print Receipt pop-up ────────────────────────────────────────────────
    const tick = `<span style="width:15px;height:15px;flex:0 0 15px;border-radius:50%;background:${OR};color:#fff;display:flex;align-items:center;justify-content:center">${ic('check', 9, 3)}</span>`;
    /** A printer row. o: { icon: 'print' | 'wifi', name, sub, on, edit (Edit name + tick), bin, a, binA, editA } */
    const ptile = (o) => `<div${at(o.a)} style="flex-shrink:0;display:flex;align-items:center;gap:8px;padding:7px 10px;border-radius:12px;background:#fff;border:${o.on ? `2px solid ${OR}` : '1px solid var(--fd-peach-line)'}">` +
        `<span style="color:${o.on || o.icon === 'wifi' && o.on !== false ? OR : '#9e9e9e'};display:flex">${ic(o.icon || 'print', 16)}</span>` +
        `<div style="flex:1;min-width:0"><b style="display:block;font-size:9.5px;font-weight:600;color:#222">${o.name}</b><span style="font-size:7.5px;color:#9e9e9e">${o.sub}</span></div>` +
        (o.edit ? K.btn('Edit name', { kind: 'line', size: 'tiny', a: o.editA }) + tick : '') +
        (o.bin ? `<span${at(o.binA)} style="color:#9e9e9e;display:flex;padding:0 2px">${ic('trash', 14)}</span>` : '') + '</div>';
    // The small 58mm | 80mm (| A4) switch
    const paper = (labels, on, a) => `<div${at(a)} style="flex-shrink:0;align-self:center;width:${labels.length * 52}px;padding:2px;border-radius:999px;background:#fff;border:1.5px solid var(--fd-peach-line)">${K.tabs(labels, on, { a: 'pp' })}</div>`;
    const printBtn = (ready, a) => K.btn('Print Receipt', { size: 'full', kind: ready ? 'fill' : 'off', icon: 'print', a: a || (ready ? 'printgo' : 'printoff') });
    // Print Receipt off (grey) until a printer is picked; a tap's fx swaps it for the orange one
    const printBtns = () => printBtn(false) + printBtn(true).replace('data-a="printgo"', 'data-a="printgo" style="display:none"');
    const msg = (t, a, err) => later(a, `<div style="font-size:8.5px;font-weight:600;text-align:center;color:${err ? '#e53935' : '#2e9e4f'}">${t}</div>`);
    const btActions = () => K.two(K.btn('Rescan', { kind: 'line', icon: 'replay', a: 'rescan' }), K.btn('Pair a printer', { kind: 'line', icon: 'bt', a: 'pair' }));
    const wifiActions = (scanned) => K.two(
        K.btn(scanned ? 'Scan again' : 'Scan for printers', { kind: 'line', icon: 'wifi', a: 'scan' }),
        K.btn('Add by address', { kind: 'line', icon: 'plus', a: 'addaddr' }));
    const otherBt = () => `<div class="fd-split" style="font-size:8.5px;color:#9e9e9e;margin-top:2px">Other Bluetooth devices (2)${orange(ic('down', 12, 2.4))}</div>`;
    const otherWays = (a) => `<div${at(a)} class="fd-split" style="font-size:9px;font-weight:600;color:#222;margin-top:2px">Other ways to print (AirPrint / office printers)${orange(ic('down', 12, 2.4))}</div>`;

    /** The Print Receipt pop-up. tab 0 Bluetooth, 1 Wi-Fi / Network; body is what goes between the tabs and the buttons. */
    const printSheet = (base, tab, body, o = {}) => K.sheet(base,
        K.h('Print Receipt') + K.tabs(['Bluetooth', 'Wi-Fi / Network'], tab, { a: 'pt' }) + body, Object.assign({ style: 'gap:6px' }, o));

    // Bluetooth tab, step by step
    const P502 = { name: 'P502A-2146', sub: 'A2:9B:4E:02:21:46' };
    const btNone = () => bold('No printers found', { center: true }) +
        grey('Switch the printer on, pair it with <b>Pair a printer</b>, then tap <b>Rescan</b>.') + printBtn(false, 'pnone') + btActions();
    // No printer yet; Rescan (fx show) brings in the paired printer
    const btScan = () => wrap('btnone', btNone()) +
        later('btfound', col(bold('Paired printers') + wrap('ptr', ptile(P502)) + later('ptron', ptile(Object.assign({ on: true, edit: true, editA: 'edit' }, P502))) +
            later('paper', col(paper(['58mm', '80mm'], 0))) + printBtns() + btActions() + otherBt()));
    const btPicked = (o = {}) => bold('Paired printers') +
        ptile({ on: true, edit: true, editA: 'edit', name: o.name || P502.name, sub: o.name ? `${P502.name}&nbsp;&nbsp;${P502.sub}` : P502.sub }) +
        paper(['58mm', '80mm'], o.paper || 0) + printBtn(true) + (o.msg || '') + btActions() + otherBt();

    // Printer name pop-up (Edit name)
    const nameSheet = () => `<div style="display:flex;flex-direction:column;gap:9px;padding-top:6px">` +
        `<span style="align-self:center;color:${OR};display:flex">${ic('print', 30)}</span>` + K.h('Printer name', { big: true }) +
        grey(`A name you'll recognise for ${P502.name}, e.g. Front counter.`, { size: 8, color: '#9e9e9e' }) +
        K.input({ ph: 'Printer name', fl: 'Printer name', a: 'pname' }) +
        btnRow(half(K.btn('Cancel', { kind: 'line', size: 'mid' })), swap('save', K.btn('Save', { kind: 'off', size: 'mid' }), K.btn('Save', { size: 'mid' }))) + K.gap(30) + '</div>';

    // Pop-ups after printing (from a finished sale): Close/Continue · Print again
    const resultSheet = (base, title, text, o = {}) => K.sheet(base,
        `<div style="display:flex;flex-direction:column;gap:8px;padding-top:14px">` + K.h(title, { big: true }) + K.lead(text) + K.gap(30) +
        btnRow(half(K.btn('Close/Continue', { kind: 'line', size: 'mid', a: 'close' })), half(K.btn('Print again', { size: 'mid', a: 'again' }))) + '</div>', o);

    // ═══ Bluetooth printer ══════════════════════════════════════════════════
    D['print'] = {
        title: 'Printing on a Bluetooth printer',
        steps: [
            {
                cap: 'Switch the printer on and keep it close. After a sale, tap **Print/Share receipt** (for an earlier sale, open it in **Sales Record** and tap **Send/Print Receipt**).',
                s: saleOk(),
                enter: 'fade',
                acts: [['tap', 'receipt']],
            },
            {
                cap: 'Tap **Print Receipt**.',
                s: sendSheet(saleOk()),
                enter: 'up',
                acts: [['tap', 'sprint']],
            },
            {
                cap: 'On the **Bluetooth** tab, **No printers found** means the printer isn’t paired yet. Tap **Pair a printer** and pair it in your phone’s Bluetooth settings.',
                s: printSheet(saleOk(), 0, btScan()),
                enter: 'up',
                acts: [['tap', 'pair']],
            },
            {
                cap: 'Come back to ShopKite and tap **Rescan**. Your printer appears under **Paired printers**.',
                acts: [['tap', 'rescan', { hide: 'btnone', show: 'btfound' }]],
            },
            {
                cap: 'Tap your printer to choose it. A tick appears.',
                acts: [['tap', 'ptr', { hide: ['ptr', 'printoff'], show: ['ptron', 'paper', 'printgo'] }]],
            },
            {
                cap: 'Have more than one printer? Tap **Edit name**, type a name you’ll recognise, like “Front counter”, and tap **Save**.',
                s: K.sheet(printSheet(saleOk(), 0, btPicked()), nameSheet(), { x: false }),
                enter: 'up',
                acts: [['type', 'pname', 'Front counter', { hide: 'save0', show: 'save' }], ['tap', 'save']],
            },
            {
                cap: 'Choose **58mm** or **80mm** to match your paper roll, then tap **Print Receipt**.',
                s: printSheet(saleOk(), 0, btPicked({ name: 'Front counter' })),
                enter: 'none',
                acts: [['tap', 'pp1', { on: 'pp1', off: 'pp0' }], ['tap', 'printgo']],
            },
            {
                cap: '**Print successful.** Tap **Close/Continue** for the next sale, or **Print again** for another copy.',
                s: resultSheet(saleOk(), 'Print successful', 'The receipt was sent to the printer.'),
                enter: 'up',
                acts: [['tap', 'close']],
            },
        ],
    };

    // ═══ Wi-Fi printer ══════════════════════════════════════════════════════
    const ADDR = '192.168.1.50';
    // Wi-Fi tab with nothing saved: Scan for printers finds nothing (fx show), then Add by address
    const NONE = grey('None found. Check the printer is on this Wi-Fi, or tap <b>Add by address</b>.');
    const wifiEmpty = () => wrap('noadd', bold('No printers added', { center: true }) +
        grey('Connect the printer to this Wi-Fi, then tap <b>Scan for printers</b>.'), 'display:flex;flex-direction:column;gap:5px') +
        printBtn(false) + later('none', grey('None found. Check the printer is on this Wi-Fi, or tap <b>Add by address</b>.')) + wifiActions(false) + otherWays();
    const field = (label, ph, a, style) => K.input({ ph, fl: label, flShow: true, a, style });
    const wifiAdd = () => field('Printer name (optional)', 'e.g. Front counter', 'wname') +
        `<div style="display:flex;gap:6px">${field('Printer address (IP)', '192.168.1.50', 'whost', 'flex:3')}${K.input({ val: '9100', fl: 'Port', style: 'flex:1' })}</div>` +
        btnRow(half(K.btn('Cancel', { kind: 'line', size: 'mid' })), swap('wsave', K.btn('Save printer', { kind: 'off', size: 'mid' }), K.btn('Save printer', { size: 'mid' }))) +
        printBtn(false) + grey('None found. Check the printer is on this Wi-Fi, or tap <b>Add by address</b>.') + otherWays();
    const wifiSaved = (o = {}) => bold('Receipt printers') +
        ptile({ icon: 'wifi', on: true, bin: true, name: o.name || 'Counter printer', sub: `${ADDR}:9100` }) +
        paper(['58mm', '80mm', 'A4'], o.paper || 0) + (o.a4 || '') + printBtn(true) + (o.msg || '') + (o.scanned ? NONE : '') + wifiActions(o.scanned) + (o.extras || otherWays('ways'));

    D['print-wifi'] = {
        title: 'Printing on a Wi-Fi printer',
        steps: [
            {
                cap: 'Connect the printer to the same Wi-Fi as your phone. Open the sale (in **Sales Record**, or after a sale) and tap **Send/Print Receipt**.',
                s: details(),
                acts: [['tap', 'print']],
            },
            {
                cap: 'Tap **Print Receipt**.',
                s: sendSheet(details()),
                enter: 'up',
                acts: [['tap', 'sprint']],
            },
            {
                cap: 'At the top of the **Print Receipt** pop-up, tap **Wi-Fi / Network**.',
                s: printSheet(details(), 0, btNone()),
                enter: 'up',
                acts: [['tap', 'pt1']],
            },
            {
                cap: 'Tap **Scan for printers**. Printers it finds are listed: tap **Add** next to yours. Nothing found? Use **Add by address**.',
                s: printSheet(details(), 1, wifiEmpty()),
                enter: 'none',
                acts: [['tap', 'scan', { show: 'none', text: ['scan', ic('wifi', 11) + 'Scan again'] }], ['wait', 300], ['tap', 'addaddr']],
            },
            {
                cap: 'Give the printer a name if you like, type its **Printer address (IP)** (on its self-test page), keep **Port** 9100 and tap **Save printer**.',
                s: printSheet(details(), 1, wifiAdd()),
                enter: 'none',
                acts: [['type', 'wname', 'Counter printer'], ['type', 'whost', ADDR, { hide: 'wsave0', show: 'wsave' }], ['tap', 'wsave']],
            },
            {
                cap: 'The printer is saved under **Receipt printers** and chosen. Pick **58mm**, **80mm** or **A4** to match it.',
                s: printSheet(details(), 1, wifiSaved({ scanned: true, msg: msg('Receipt sent to the printer.', 'sent') })),
                enter: 'none',
                acts: [['tap', 'pp1', { on: 'pp1', off: 'pp0' }]],
            },
            {
                cap: 'Tap **Print Receipt**. When it has printed, you see “Receipt sent to the printer.”',
                acts: [['tap', 'printgo', { show: 'sent' }]],
            },
        ],
    };

    // ═══ A4 page ════════════════════════════════════════════════════════════
    const a4Note = later('a4note', grey('A4 prints the full-page receipt (the same page as Share Receipt), for office printers.', { size: 8.5 }));
    const waysOpen = () => `<div class="fd-split" style="font-size:9px;font-weight:600;color:#222;margin-top:2px">Other ways to print (AirPrint / office printers)${orange(ic('up', 12, 2.4))}</div>` +
        bold('Office / home printer (A4)') +
        grey('For a normal Wi-Fi printer (laser or inkjet, AirPrint). Opens this device\'s print screen, where you pick the printer. The receipt prints as a proper page.', { left: true, size: 8.5 }) +
        K.btn('Choose printer and print', { size: 'full', icon: 'print', a: 'choose' }) +
        bold('Or print to an address', { size: 9.5 }) +
        grey('If the printer isn\'t in the list, or nothing prints, enter its address (IP). It must support AirPrint / IPP.', { left: true, size: 8.5 }) +
        `<div style="display:flex;gap:6px;align-items:center">${field('Printer address (IP)', '192.168.1.50', 'ipp', 'flex:1')}${K.btn('Print', { kind: 'line' })}</div>`;

    D['print-a4'] = {
        title: 'Printing an A4 receipt',
        steps: [
            {
                cap: 'Open the sale (in **Sales Record**, or after a sale) and tap **Send/Print Receipt**.',
                s: details(),
                acts: [['tap', 'print']],
            },
            {
                cap: 'Tap **Print Receipt**.',
                s: sendSheet(details()),
                enter: 'up',
                acts: [['tap', 'sprint']],
            },
            {
                cap: 'Tap **Wi-Fi / Network**. Your saved office printer is listed (add it with **Scan for printers** or **Add by address** if not).',
                s: printSheet(details(), 0, btNone()),
                enter: 'up',
                acts: [['tap', 'pt1']],
            },
            {
                cap: 'Tap **A4**: the printer gets the full-page receipt, the same page as **Share Receipt**.',
                s: printSheet(details(), 1, wifiSaved({ name: 'Office Printer', a4: a4Note, msg: msg(`Receipt sent to ${ADDR}.`, 'sent') })),
                enter: 'none',
                acts: [['tap', 'pp2', { on: 'pp2', off: 'pp0', show: 'a4note' }]],
            },
            {
                cap: 'Tap **Print Receipt**. On iPhone it goes straight to the printer; on Android your phone’s print screen opens: pick the printer there.',
                acts: [['tap', 'printgo', { show: 'sent' }]],
            },
            {
                cap: 'No saved printer? Open **Other ways to print (AirPrint / office printers)** at the bottom.',
                acts: [['tap', 'ways']],
            },
            {
                cap: 'Tap **Choose printer and print** and pick your printer on the print screen. On iPhone, if it isn’t listed, type its address under **Or print to an address** and tap **Print**.',
                s: printSheet(details(), 1, bold('Receipt printers') + ptile({ icon: 'wifi', on: true, bin: true, name: 'Office Printer', sub: `${ADDR}:9100` }) +
                    paper(['58mm', '80mm', 'A4'], 2) + printBtn(true) + wifiActions() + waysOpen(), { style: 'gap:6px;top:44px;max-height:none' }),
                enter: 'none',
                acts: [['tap', 'choose']],
            },
        ],
    };

    // ═══ Settings pages ═════════════════════════════════════════════════════
    const tile = (inner, o = {}) => `<div${at(o.a)} style="flex-shrink:0;display:flex;align-items:center;gap:8px;padding:${o.pad || '8px 12px'};border-radius:16px;background:#fff6f3;border:1px solid #ffe7d0;${o.style || ''}">${inner}</div>`;
    const tb = (t, o = {}) => `<b style="font-size:9.5px;font-weight:700;color:${o.color || '#4d4d4d'}">${t}</b>`;
    const chev = (name) => `<span style="margin-left:auto;color:${OR};display:flex">${ic(name || 'right', 14, 2.6)}</span>`;
    const STATUS = (s) => `<span style="font-size:7.5px;font-weight:700;color:${s === 'Offline' || s === 'Not found' ? '#e53935' : '#2e9e4f'}">${s}</span>`;
    const savedRow = (o) => `<div${at(o.a)} style="flex-shrink:0;display:flex;align-items:center;gap:8px;padding:6px 6px 6px 10px;border-radius:12px;background:#fff;border:1px solid #ffe7d0">` +
        orange(ic(o.icon, 14)) + `<div style="flex:1;min-width:0;line-height:1.3"><b style="display:block;font-size:9px;font-weight:600;color:#222">${o.name}</b>` +
        `<span style="display:block;font-size:7.5px;color:#9e9e9e">${o.sub}</span>${STATUS(o.status)}</div>` +
        `<span${at(o.binA)} style="color:#9e9e9e;display:flex;padding:2px">${ic('trash', 13)}</span></div>`;
    const PRINTERS = [
        { icon: 'bt', name: 'Front counter', sub: P502.sub, status: 'Paired' },
        { icon: 'wifi', name: 'Counter printer', sub: `${ADDR}:9100`, status: 'Online' },
    ];
    const OFFICE = { icon: 'wifi', name: 'Office Printer', sub: '192.168.1.60:9100', status: 'Online', binA: 'bin-office' };
    const printersInner = (list) => `<div style="display:flex;align-items:center">${tb(list ? `Receipt printers (${list.length})` : 'Receipt printers')}${chev(list ? 'up' : 'down')}</div>` +
        (list ? list.map(savedRow).join('') + `<div style="display:flex;align-items:center;gap:6px">${K.btn('Add printer', { kind: 'line', icon: 'plus', size: 'full', a: 'addp' })}${orange(ic('replay', 15))}</div>` : '');
    function settingsPage(o = {}) {
        const body = tile(`${tb('Light mode')}<span class="fd-sw"></span>${tb('Dark mode', { color: '#a6a6a6' })}`, { style: 'justify-content:center;gap:12px' }) +
            tile(tb('Pending sales reminder') + `<span style="margin-left:auto;display:flex;align-items:center;gap:5px;font-size:9.5px;color:#4d4d4d">Every 5 mins${ic('down', 10, 2.6)}</span>`, { pad: '6px 12px' }) +
            tile(tb('Receipt info') + chev(), { a: 'receiptinfo' }) +
            tile(printersInner(o.printers), { a: 'printers', style: 'flex-direction:column;align-items:stretch;gap:6px' }) +
            tile(tb('App sounds') + `<span style="margin-left:auto;background:${OR};color:#fff;font-size:8px;font-weight:700;border-radius:999px;padding:2px 7px">5/5</span>${chev().replace('margin-left:auto;', '')}`);
        return K.top({ left: 'back' }) + `<div class="fd-t1" style="font-size:20px">Settings</div>` +
            `<div class="fd-pg" style="gap:7px;padding:10px 22px 10px">${body}</div>` +
            `<div class="fd-foot">${K.btn('Save', { size: 'mid', kind: 'off' })}</div>`;
    }
    const settingsMenu = () => K.menu(K.home({ title: 'Sales', tab: 0 }), { open: ['General'], scroll: 150, active: 'App Settings' });

    // ═══ Managing saved printers (App Settings → Receipt printers) ═════════
    const choice = (icn, title, sub, a) => `<div${at(a)} style="display:flex;align-items:center;gap:9px;padding:9px 10px;border-radius:12px;background:var(--fd-peach);border:1px solid #ffe7d0">` +
        orange(ic(icn, 16)) + `<div style="flex:1"><b style="display:block;font-size:9.5px;font-weight:600;color:#222">${title}</b><span style="font-size:7.5px;color:#9e9e9e">${sub}</span></div>` +
        `<span style="color:#9e9e9e;display:flex">${ic('right', 13, 2.4)}</span></div>`;
    const addHead = (title, back) => `<div style="display:flex;align-items:center;justify-content:space-between">` +
        `<span style="width:16px;color:${OR};display:flex">${back ? ic('arrowL', 14, 2.4) : ''}</span><b style="font-size:11px;font-weight:600;color:#222">${title}</b>` +
        `<span style="color:${OR};display:flex">${ic('x', 13, 2.6)}</span></div>`;
    const addSheet = (base) => K.sheet(base, `<div style="display:flex;flex-direction:column;gap:9px">` + addHead('Add a printer') +
        choice('bt', 'Bluetooth printer', 'A receipt printer connected by Bluetooth', 'c-bt') +
        choice('wifi', 'Wi-Fi printer', 'A receipt printer on the same Wi-Fi network', 'c-wifi') + K.gap(70) + '</div>', { x: false, white: true });
    const plainField = (ph, a, style) => K.input({ ph, a, style: 'background:var(--fd-peach);border-color:#ffe7d0;border-width:1px;height:32px;font-size:10px;' + (style || '') });
    const wifiSheet = (base) => K.sheet(base, `<div style="display:flex;flex-direction:column;gap:9px">` + addHead('Wi-Fi printer', true) +
        K.btn('Scan this network', { kind: 'line', size: 'full', icon: 'wifi' }) +
        grey('Or add it by address', { left: true, color: '#9e9e9e', size: 8.5 }) +
        plainField('Name (optional)', 'sname') +
        `<div style="display:flex;gap:6px">${plainField('Address, e.g. 192.168.1.50', 'shost', 'flex:3')}${K.input({ val: '9100', style: 'flex:1;background:var(--fd-peach);border-color:#ffe7d0;border-width:1px;height:32px;font-size:10px' })}</div>` +
        K.btn('Add printer', { size: 'full', a: 'sadd' }) + K.gap(20) + '</div>', { x: false, white: true });
    const deleteSheet = (base) => resultSheet(base, 'Delete printer?', 'Are you sure you want to delete Office Printer? You can add it again later.')
        .replace('>Close/Continue<', '>Cancel<').replace('data-a="again">Print again<', 'data-a="del">Delete<');

    D['printers'] = {
        title: 'Managing your receipt printers',
        steps: [
            {
                cap: 'Open the **Menu**, open **General** and tap **App Settings**.',
                s: settingsMenu(),
                enter: 'up',
                acts: [['tap', 'mi-app-settings']],
            },
            {
                cap: 'Tap **Receipt printers**. Each printer you’ve set up shows its status: **Paired** or **Nearby** (Bluetooth), **Online** or **Offline** (Wi-Fi).',
                s: settingsPage(),
                acts: [['tap', 'printers', { text: ['printers', printersInner(PRINTERS)] }]],
            },
            {
                cap: 'To set up another printer, tap **Add printer**.',
                s: settingsPage({ printers: PRINTERS }),
                enter: 'none',
                acts: [['tap', 'addp']],
            },
            {
                cap: 'Choose **Bluetooth printer** or **Wi-Fi printer**. (A device with its own printer also offers **This device’s printer**.)',
                s: addSheet(settingsPage({ printers: PRINTERS })),
                enter: 'up',
                acts: [['tap', 'c-wifi']],
            },
            {
                cap: 'Tap **Scan this network** and pick the printer, or type a name and its address and tap **Add printer**.',
                s: wifiSheet(settingsPage({ printers: PRINTERS })),
                enter: 'none',
                acts: [['type', 'sname', 'Office Printer'], ['type', 'shost', '192.168.1.60'], ['tap', 'sadd']],
            },
            {
                cap: 'It’s added to the list, and the **Print Receipt** pop-up shows it too. To remove a printer, tap its bin.',
                s: settingsPage({ printers: PRINTERS.concat([OFFICE]) }),
                enter: 'none',
                acts: [['tap', 'bin-office']],
            },
            {
                cap: 'Tap **Delete** to confirm. You can add it again at any time.',
                s: deleteSheet(settingsPage({ printers: PRINTERS.concat([OFFICE]) })),
                enter: 'up',
                acts: [['tap', 'del']],
            },
            {
                cap: 'The printer is gone from the list.',
                s: settingsPage({ printers: PRINTERS }),
                enter: 'none',
                acts: [],
            },
        ],
    };

    // ═══ Receipt info (App Settings) ════════════════════════════════════════
    const rfield = (o) => `<div style="display:flex;flex-direction:column;gap:2px">` +
        K.input({ icon: o.icon, ph: o.ph, fl: o.label, flShow: true, a: o.a, val: o.val, cls: o.tall ? 'fd-tall' : '', style: o.tall ? 'height:44px;font-size:10px' : 'font-size:10px' }) +
        (o.help ? `<div style="font-size:7px;color:#9e9e9e;padding:0 12px">${o.help}</div>` : '') + '</div>';
    const infoSheet = (base, o = {}) => K.sheet(base, `<div style="display:flex;flex-direction:column;gap:8px">` +
        K.h('Receipt info', { big: true }) +
        K.input({ val: 'Mega Stores', fl: 'Store', end: 'down', style: 'font-size:10px' }) +
        bold('Receipt details', { size: 9.5 }) +
        grey('Printed on this store\'s receipts. "Powered by ShopKite.com.ng" is always printed at the very bottom.', { left: true, color: '#9e9e9e', size: 7.5 }) +
        rfield({ icon: 'up', label: 'Receipt top', ph: 'Phone, email, website...', a: 'top', val: o.top, tall: true, help: 'Contact information shown under the store name. One line per row.' }) +
        rfield({ icon: 'user', label: 'Tax number', ph: 'e.g. 12345678-0001', a: 'tin', val: o.tin }) +
        rfield({ icon: 'down', label: 'Receipt bottom', ph: 'Items bought in good condition are non-refundable', a: 'bottom', val: o.bottom, tall: true, help: 'Notes shown above "Powered by ShopKite.com.ng". One line per row.' }) +
        K.btn('Preview', { kind: 'line', size: 'mid', icon: 'eye', a: 'preview', style: 'align-self:center' }) +
        (o.ready ? K.btn('Save', { size: 'mid', a: 'save', style: 'align-self:center;min-width:130px' })
            : K.btn('Save', { kind: 'off', size: 'mid', a: 'save0', style: 'align-self:center;min-width:130px' })) + '</div>');
    const filled = { top: '0803 123 4567', tin: '12345678-0001', bottom: 'Thank you for shopping with us.', ready: true };

    const rrow = (l, r, b) => `<div class="fd-row"${b ? ' style="font-weight:600;font-size:8px"' : ''}><span>${l}</span><span>${r}</span></div>`;
    const sampleReceipt = (w) => `<div class="fd-receipt" style="width:${w}%;margin:0 auto">` +
        `<h6 style="font-size:${w > 80 ? 11 : 9.5}px">Mega Stores</h6><p>GRA, Ikeja, Lagos</p><p>0803 123 4567</p><p style="font-weight:600">TIN: 12345678-0001</p>` +
        `<p style="font-weight:600;margin:3px 0">SALES RECEIPT</p>` +
        rrow('Receipt no', 'ABC-X1-1042') + rrow('Date', '7/Dec/2026, 4:09 PM') + rrow('Sold by', 'Sample Seller') + rrow('Customer', 'Walk-in Customer') + '<hr>' +
        '<div style="font-weight:600">Golden Penny Semovita 1kg</div>' + rrow('2 x ₦500.00', '₦1,000.00') +
        '<div style="font-weight:600">Peak Milk 400g</div>' + rrow('1 x ₦1,800.00', '₦1,800.00') + '<hr>' +
        rrow('TOTAL', '₦2,800.00', true) + '<div style="font-weight:600">Paid with</div>' + rrow('Cash', '₦3,000.00') + '<hr>' +
        '<p style="font-weight:600">Thank you for your patronage!</p><p>Thank you for shopping with us.</p><p style="color:#888">Powered by ShopKite.com.ng</p></div>';
    const previewPage = () => `<div style="flex:1;min-height:0;display:flex;flex-direction:column;background:#f1f1f1;margin-top:-36px;padding-top:36px">` +
        `<div style="flex-shrink:0;display:flex;align-items:center;justify-content:space-between;padding:6px 12px 8px"><span${at('pback')} style="display:flex;color:#333">${ic('back', 17, 2.4)}</span><b style="font-size:11.5px;font-weight:600;color:#222">Receipt preview</b><span style="width:17px"></span></div>` +
        `<div style="flex-shrink:0;padding:0 12px">${K.tabs(['58 mm', '80 mm', 'A4'], 1, { a: 'sz' })}</div>` +
        `<div style="flex-shrink:0;padding:5px 20px 8px">${grey('A sample sale, with your receipt details. Real receipts show the real sale.', { color: '#9e9e9e', size: 7.5 })}</div>` +
        `<div style="flex:1;min-height:0;overflow:hidden;padding:0 14px">${wrap('r80', sampleReceipt(92))}${later('r58', sampleReceipt(70))}</div><div style="height:24px"></div></div>`;

    D['receipt-info'] = {
        title: 'Changing what your receipts show',
        steps: [
            {
                cap: 'Open the **Menu**, open **General** and tap **App Settings**.',
                s: settingsMenu(),
                enter: 'up',
                acts: [['tap', 'mi-app-settings']],
            },
            {
                cap: 'Tap **Receipt info**.',
                s: settingsPage(),
                acts: [['tap', 'receiptinfo']],
            },
            {
                cap: 'Check the **Store** (each store has its own details). Under **Receipt top**, type your phone, email or website, one per line.',
                s: infoSheet(settingsPage()),
                enter: 'up',
                acts: [['type', 'top', '0803 123 4567']],
            },
            {
                cap: 'Add your **Tax number**, and a closing note under **Receipt bottom**.',
                acts: [['type', 'tin', '12345678-0001'], ['type', 'bottom', 'Thank you for shopping with us.']],
            },
            {
                cap: 'Tap **Preview** to see a sample receipt with your details.',
                s: infoSheet(settingsPage(), filled),
                enter: 'none',
                acts: [['tap', 'preview']],
            },
            {
                cap: 'Switch between **58 mm**, **80 mm** and **A4** to see each size, then go back.',
                s: previewPage(),
                acts: [['tap', 'sz0', { on: 'sz0', off: 'sz1', hide: 'r80', show: 'r58' }], ['wait', 500], ['tap', 'pback']],
            },
            {
                cap: 'Tap **Save**.',
                s: infoSheet(settingsPage(), filled),
                enter: 'back',
                acts: [['tap', 'save']],
            },
            {
                cap: '**Saved.** Your next receipts show the new details. (The store logo for A4 receipts is on the store’s **Update Store** page.)',
                s: K.sheet(infoSheet(settingsPage(), filled), `<div style="display:flex;flex-direction:column;gap:8px;padding-top:14px">` + K.h('Saved', { big: true }) +
                    K.lead('The receipt details of Mega Stores are saved.') + K.gap(30) + K.btn('Close', { kind: 'line', size: 'mid', a: 'closeok' }) + '</div>'),
                enter: 'up',
                acts: [['tap', 'closeok']],
            },
        ],
    };

    // ═══ When a receipt doesn't print ═══════════════════════════════════════
    const numStep = (n, t) => `<div style="display:flex;gap:6px;align-items:flex-start;font-size:9px;color:#333"><span style="width:13px;height:13px;flex:0 0 13px;border-radius:50%;background:${OR};color:#fff;font-size:7.5px;display:flex;align-items:center;justify-content:center">${n}</span><span>${t}</span></div>`;
    const btOff = () => bold('Bluetooth is off') + numStep(1, 'Turn on Bluetooth on this device.') + numStep(2, 'Switch on your receipt printer.') +
        numStep(3, 'Come back here; the list updates by itself.') +
        `<div style="display:flex;gap:6px">${K.btn('Open Bluetooth settings', { kind: 'line', a: 'btset' })}${K.btn('Try again', { kind: 'line', a: 'retry' })}</div>` + printBtn(false);

    D['print-help'] = {
        title: 'When a receipt doesn’t print',
        steps: [
            {
                cap: 'After a sale, tap **Print/Share receipt**, then **Print Receipt**.',
                s: sendSheet(saleOk()),
                enter: 'up',
                acts: [['tap', 'sprint']],
            },
            {
                cap: '**Bluetooth is off**? Tap **Open Bluetooth settings**, turn it on and come back: the list updates by itself. (If it asks for **Bluetooth permission**, allow **Nearby devices** and tap **Try again**.)',
                s: printSheet(saleOk(), 0, btOff()),
                enter: 'up',
                acts: [['tap', 'btset']],
            },
            {
                cap: 'With only one printer around, it’s chosen for you. Tap **Print Receipt**.',
                s: printSheet(saleOk(), 0, btPicked()),
                enter: 'none',
                acts: [['tap', 'printgo']],
            },
            {
                cap: '**Printer is out of paper**: put in a new roll, close the cover and tap **Print again**.',
                s: resultSheet(printSheet(saleOk(), 0, btPicked()), 'Printer is out of paper', 'The printer is out of paper. Put in a new roll, close the cover, then print again.'),
                enter: 'up',
                acts: [['tap', 'again']],
            },
            {
                cap: 'Any other problem shows **Receipt not printed** with what to check, for example that the printer is on and close by. Fix it and tap **Print again**.',
                s: resultSheet(printSheet(saleOk(), 0, btPicked()), 'Receipt not printed', 'Could not connect to the printer. Check that it is switched on, close to the phone, and not connected to another phone.'),
                enter: 'up',
                acts: [['tap', 'again']],
            },
            {
                cap: '**Print successful.** Tap **Close/Continue**.',
                s: resultSheet(printSheet(saleOk(), 0, btPicked()), 'Print successful', 'The receipt was sent to the printer.'),
                enter: 'up',
                acts: [['tap', 'close']],
            },
        ],
    };

    // ═══ Barcode scanner device ═════════════════════════════════════════════
    const detectedCard = (beam) => `<div${at('scan')} style="flex-shrink:0;height:118px;border-radius:20px;background:#f1f1f1;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:4px;position:relative;overflow:hidden">` +
        `<span style="color:${OR}">${g('scanBarcode', 30)}</span><b style="font-size:12px;font-weight:600;color:${OR}">Scanner detected</b>` +
        `<span style="font-size:8.5px;color:#333">Scan items to add them to the sale</span>` +
        (beam ? '<span style="position:absolute;left:12%;right:12%;top:50%;height:2px;background:#e53935;box-shadow:0 0 8px 2px rgba(229,57,53,.6)"></span>' : '') + '</div>';
    const scanSales = (beam) => K.home({ title: 'Sales', tab: 0 }).replace(/<div class="fd-scan"[\s\S]*?<\/div>/, detectedCard(beam));
    const saleFoot = (total) => `<div class="fd-pg fd-tight" style="flex:0 0 auto;padding-bottom:24px">` +
        `<div class="fd-ctot"><span>Total</span><span>${money(total)}</span></div>` +
        K.btns(K.btn('Search to add', { kind: 'line', icon: 'searchProduct' }), K.btn('Scan to add', { kind: 'line', icon: 'scanBarcode' }),
            K.btn('Pause', { kind: 'line', icon: 'pause' }), K.btn('Find Checkout', { kind: 'line', icon: 'wifi' })) +
        K.btn('Continue', { kind: 'line', size: 'full', a: 'continue' }) + '</div>';
    const saleList = (lines, total) => K.top({ left: 'back' }) + `<div class="fd-pg fd-tight" style="padding-top:2px">${lines}</div>` + saleFoot(total);
    const peak = (q) => K.cartItem({ name: 'Peak Milk Tin', size: '400g', amount: '₦1,800.00', qty: q, total: q === 1 ? '₦1,800.00' : '₦3,600.00' });
    const coke = K.cartItem({ name: 'Coca Cola Plastic Bottle', size: '50cl', amount: '₦400.00', qty: 1, total: '₦400.00' });
    const notFound = (base) => K.sheet(base, `<div style="display:flex;flex-direction:column;gap:8px;padding-top:14px">` + K.h('Product not found', { big: true }) +
        K.lead('No product with barcode 6154000123456 was found in your store. You can search for it by name, or add it as a new product.') + K.gap(26) +
        btnRow(half(K.btn('Close', { kind: 'line', size: 'mid', a: 'nfclose' })), half(K.btn('Add product to store', { size: 'mid', a: 'nfadd' }))) + '</div>');

    D['scanner'] = {
        title: 'Using a barcode scanner device',
        steps: [
            {
                cap: 'Plug in a USB scanner (you may need an OTG adapter) or pair a Bluetooth one in your phone’s settings. Nothing to set up in ShopKite.',
                s: K.home({ title: 'Sales', tab: 0 }),
                acts: [['wait', 600]],
            },
            {
                cap: 'Once ShopKite notices the scanner, the scan card says **Scanner detected**.',
                s: scanSales(),
                enter: 'none',
                acts: [['wait', 600]],
            },
            {
                cap: 'On the **Sales** page, scan a product’s barcode with the scanner.',
                s: scanSales(true),
                enter: 'none',
                acts: [['wait', 900]],
            },
            {
                cap: 'The product is added to the sale and the sales list opens.',
                s: saleList(peak(1), '₦1,800.00'),
                acts: [['wait', 600]],
            },
            {
                cap: 'Keep scanning: the same product again adds one more, a new one adds a new line.',
                s: saleList(peak(2) + coke, '₦4,000.00'),
                enter: 'none',
                acts: [['wait', 600]],
            },
            {
                cap: 'A barcode that isn’t in your store shows **Product not found**: tap **Add product to store** to add it, or **Close**.',
                s: notFound(saleList(peak(2) + coke, '₦4,000.00')),
                enter: 'up',
                acts: [['tap', 'nfclose']],
            },
            {
                cap: 'When you’re done, tap **Continue** and finish the sale as usual.',
                s: saleList(peak(2) + coke, '₦4,000.00'),
                enter: 'none',
                acts: [['tap', 'continue']],
            },
        ],
    };
})();
