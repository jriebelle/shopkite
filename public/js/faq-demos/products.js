/* Walkthroughs: products. Screens drawn with the kit in ../faq-demos.js; names and amounts are sample data. */
(function () {
    'use strict';
    const { K, g, ic, icon, money } = window.FAQ_DEMO_KIT;
    const D = window.FAQ_DEMOS;

    const OR = '#ff6600';
    const RED = '#f44236';

    // ── Sample products in Mega Stores ──────────────────────────────────────
    const PEAK = { name: 'Peak Milk Tin', size: '400g', barcode: '6151100000054', cost: '1,500', sell: '1,800', qty: '24', min: '6', exp: 'Jan 1, 2027', cat: 'Groceries' };
    const BISC = { name: 'Haansbro Malt milk biscuits', size: '57g', barcode: '', cost: '450', sell: '500', qty: '997', min: '50', exp: 'Dec 12, 2026', cat: 'Snacks' };
    const COKE = { name: 'Coca Cola Plastic Bottle', size: '50cl', barcode: '5449000131805', cost: '300', sell: '400', qty: '8', min: '24', cat: 'Drinks' };
    const JEANS = { name: 'Jeans', size: '2g', barcode: '', cost: '14,000', sell: '18,000', qty: '2', min: '3', cat: 'Clothing' };

    // ── Small local pieces ──────────────────────────────────────────────────
    // An app glyph in another colour
    const gc = (name, size, color) => g(name).replace('<i class="fd-g"', `<i class="fd-g" style="color:${color || '#fff'};font-size:${size || 14}px"`);
    const red = (html) => `<span style="color:${RED};display:inline-flex">${html}</span>`;
    const orange = (html) => `<span style="color:${OR};display:inline-flex">${html}</span>`;

    // The keyboard, with its search key named 'kgo' (the whole keyboard is 'kb')
    const kb = (go) => `<div data-a="kb">${K.kb({ go: go || 'search' }).replace('class="fd-go"', 'class="fd-go" data-a="kgo"')}</div>`;

    // A peach stepper whose number can be typed into (['type', a, '1,900'])
    const stp = (label, val, a, o = {}) => K.stepper({
        label, val: `<span class="fd-v">${val}</span>`, a, plusA: a + '-plus', minusA: a + '-minus',
        minus: val !== '0' && val !== '', note: o.note, noteA: o.noteA,
    });

    // A plain photo placeholder (no real picture)
    const PHOTO = (size, radius) => `<span style="width:${size}px;height:${size}px;border-radius:${radius || 0}px;flex-shrink:0;display:flex;align-items:center;justify-content:center;background:linear-gradient(140deg,#b8c8db,#6f88a8);color:#fff">${ic('image', Math.round(size / 3), 1.6)}</span>`;

    // A dropdown list as the app opens it (white card under the field). items: [[text, a, on]]
    const ddList = (items, o) => `<div data-a="${o.a}" style="position:absolute;z-index:5;top:${o.top}px;left:${o.left || 14}px;right:${o.right || 14}px;background:#fff;border-radius:6px;box-shadow:0 8px 24px rgba(0,0,0,.22);padding:4px 0;${o.hidden === false ? '' : 'display:none'}">` +
        items.map(([t, a, on]) => `<div data-a="${a}" style="padding:7px 12px;font-size:9.5px;color:#333;${on ? 'background:#f1f1f1;' : ''}">${t}</div>`).join('') + '</div>';

    // A bold sheet heading with the red warning sign in front
    const warnH = (t) => `<div class="fd-h fd-big" style="display:flex;justify-content:center;align-items:center;gap:5px">${red(ic('warn', 15))}${t}</div>`;

    // The size fields: type dropdown + value, twice (second one optional)
    const sizing = (o = {}) =>
        K.two(K.drop({ val: o.type || 'Size', a: 'stype' }), K.input({ fl: o.type || 'Size', ph: o.type || 'Size', val: o.size, a: 'sval' })) +
        K.two(K.drop({ val: 'None', a: 'stype2' }), K.input({ ph: 'Value (optional)', a: 'sval2' }));

    const category = (val) => K.drop({ fl: 'Product Category', flShow: true, ph: 'Choose a category', val, a: 'cat' });
    const manufacturer = (val) => K.drop({ ph: 'Manufacturer (optional)', val, a: 'manuf' });

    const box = (inner, a) => `<div class="fd-card fd-bord" style="display:flex;flex-direction:column;gap:7px;padding:6px 10px 10px"${a ? ` data-a="${a}"` : ''}>${inner}</div>`;
    const boxLabel = (t, extra) => `<div style="text-align:center;font-size:7.5px;color:#555;display:flex;justify-content:center;align-items:center;gap:4px">${t}${extra || ''}</div>`;

    const discount = (o = {}) => box(boxLabel('Unit Discount', `<span style="color:${OR};display:flex" data-a="dinfo">${ic('info', 10)}</span>`) +
        `<div class="fd-two">${K.input({ ph: o.type === 'Percent' ? 'Unit Discount (%)' : 'Unit Discount (₦)', fl: o.type === 'Percent' ? 'Unit Discount (%)' : 'Unit Discount (₦)', val: o.val, a: 'disc' })}` +
        `<div class="fd-narrow" style="width:45%">${K.drop({ fl: 'Type', flShow: true, val: o.type || 'Amount', a: 'dtype' })}</div></div>`, 'discbox');

    const tax = (val) => box(boxLabel('Tax') + K.drop({ val: val || 'No tax', a: 'tax' }), 'taxbox');

    // The buttons at the end of a product page (Update Product uses the Products glyph, as in the app)
    const pbtns = () => K.btn('Update Product', { size: 'full', icon: 'products', a: 'update' }) +
        K.btn('Product History', { kind: 'line', size: 'full', a: 'history' }) +
        K.split(K.btn('Delete', { kind: 'line', a: 'delete' }), K.btn('Reduce/Reset Quantity', { kind: 'line', a: 'reduce' }));

    const wsLine = (total, count, each) => `<b>${total}</b> for <b>${count}</b> @ ${each} each`;

    /**
     * A product's page (Update Product). o: { sister, photo, sell, cost, add, addNote, min, ws: [[label, line]], wsPending,
     * exp, disc: {val, type}, tax, scroll (start position) }
     */
    const prodPage = (p, o = {}) => {
        const lockStyle = o.sister ? 'opacity:.5;' : '';
        const lock = (h) => `<div style="${lockStyle}display:flex;flex-direction:column;gap:8px">${h}</div>`;
        const exp = o.exp !== undefined ? o.exp : p.exp;
        let b = K.gap(4) + `<div style="${lockStyle}">${K.pname(p.name, { a: 'pname' })}</div>` + (p.barcode ? K.pbar(p.barcode) : '<div class="fd-pbar">Barcode:&nbsp;<b>No barcode</b></div>');
        if (o.photo) b += K.btn('View photo', { kind: 'line', icon: 'image', a: 'viewphoto' });
        if (o.sister) b += K.note('This product came from another of your stores. Only that store can change its name, size and category.', { a: 'sisternote' });
        b += lock(sizing({ size: p.size }) + category(p.cat || 'Groceries') + manufacturer(o.manuf));
        if (o.sister) b += K.note('Only the store that added this product can change its manufacturer.', { a: 'manufnote' });
        b += stp('Unit Cost/Supplier Price (₦)', o.cost || p.cost, 'cost') +
            stp('Unit Selling Price (₦)', o.sell || p.sell, 'sell') +
            stp(`Add Quantity (in stock: ${p.qty})`, o.add || '0', 'addq', { note: o.addNote || '', noteA: 'newq' }) +
            stp('Minimum Quantity', o.min || p.min, 'minq');
        b += (o.ws || []).map(([l, line], k) => K.wsRow(l, line, { a: 'ws' + k })).join('') +
            `<div data-a="wspend"${o.wsPending ? '' : ' style="display:none"'}>${K.note('Saved when you tap <b>Update Product</b>.')}</div>` +
            K.btn('Add Wholesale Price', { kind: 'line', size: 'full', a: 'addws' });
        b += K.date({ val: exp, ph: 'Expiry date (optional)', clear: !!exp, a: 'exp' });
        b += discount(o.disc) + tax(o.tax) + pbtns() + K.gap(10);
        return K.top({ left: 'back' }) + `<div class="fd-pg" style="padding-top:6px"><div class="fd-scroll" data-a="ps"${o.scroll ? ` style="transform:translateY(${-o.scroll}px)"` : ''}>${b}</div></div>`;
    };

    // ── Product List ─────────────────────────────────────────────────────────
    const SUMMARY = `<div class="fd-card fd-bord" style="text-align:center;padding:5px 10px;line-height:1.35">` +
        `<div style="font-size:7.5px;color:#555">Total products value:</div><div style="font-size:15px;color:#333">${money('₦6,909,800.00')}</div>` +
        `<div style="font-size:9.5px;color:#444">Total cost of products: ${money('₦4,847,475.00')}</div><div style="font-size:8px;color:#444"><b>13</b> Unique products</div></div>`;

    const filterDrop = (iconName, label) => `<span class="fd-in" data-a="filter" style="flex:0 0 49%;border-color:${OR};font-weight:600;gap:5px;padding:0 8px">` +
        `${orange(ic(iconName, 11))}<span class="fd-v" data-a="filterv" style="flex:1;font-size:8px">${label}</span><span class="fd-end" style="color:${OR}">${ic('down', 12, 2.6)}</span></span>`;

    const plSearch = (tab, o = {}) => `<div class="fd-sr"><span class="fd-srch fd-wide" data-a="psearch">${ic('search', 11)}<span>Tap to search for a product</span></span>` +
        (tab === 0 ? K.btn('Add New Product', { a: 'addnew' }) : filterDrop(tab === 1 ? 'cal' : 'filter', o.filter)) + '</div>';

    const card = (p, o = {}) => K.pcard({
        name: p.name, size: p.size, qty: p.qty, cost: '₦' + p.cost + '.00', sell: '₦' + p.sell + '.00', ws: o.ws, em: o.em, a: o.a,
    });

    const TABS = (tab) => K.tabs(['Products', 'Expiring (2)', 'Low Stock (2)'], tab, { a: 'pt', style: 'under' });

    const plPage = (tab, body, o = {}) =>
        K.top({ left: 'back' }) + K.title('Product List') +
        `<div class="fd-pg fd-tight" style="padding-top:6px">${SUMMARY}${plSearch(tab, o)}${TABS(tab)}${body}</div>` + (o.over || '');

    const PL_MAIN = card(PEAK, { a: 'c-peak' }) + card(BISC, { a: 'c-bisc' }) + card(COKE, { a: 'c-coke' });

    const menuTo = (item, o = {}) => ({
        s: K.menu(K.home({ title: 'Sales', tab: 0 }), Object.assign({ active: item }, o)),
        enter: 'up',
        acts: [['tap', 'mi-' + item.toLowerCase().replace(/[^a-z0-9]+/g, '-')]],
    });

    // ── Product search (from the Products tab or Move Products) ─────────────
    const result = (p, a, stock) => `<div data-a="${a}">${K.result({ name: p.name, size: p.size, barcode: p.barcode, price: '₦' + p.sell + '.00', stock })}</div>`;
    const STORE_RESULTS = result(PEAK, 'r-peak', '24 in stock') + result(COKE, 'r-coke', 'Low stock: 8 left') +
        result(BISC, 'r-bisc', '997 in stock') + result(JEANS, 'r-jeans', 'Low stock: 2 left');

    const cloud = `<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="${OR}" stroke-width="2" stroke-linejoin="round" aria-hidden="true"><path d="M7 18h10.5a4 4 0 0 0 .4-8A6 6 0 0 0 6.4 11 3.6 3.6 0 0 0 7 18z"/></svg>`;

    // ── 1. Adding a product ─────────────────────────────────────────────────
    const addForm = (o = {}) => {
        const photo = `<div style="display:flex;align-items:flex-end;justify-content:center;gap:10px">` +
            `<span data-a="thumb" style="width:62px;height:62px;border-radius:12px;overflow:hidden;background:#d9d9d9;display:flex;align-items:center;justify-content:center;flex-shrink:0">${o.photo ? PHOTO(62) : gc('newSupply', 20)}</span>` +
            `<div style="width:104px;display:flex;flex-direction:column;gap:5px"><span style="font-size:7.5px;color:#8a8a8a;line-height:1.35">Tap the Button below to add/update a product image.</span>` +
            K.btn(o.photo ? 'Update Photo' : 'Add Photo', { icon: 'camera', a: 'addphoto', style: 'align-self:flex-start;height:23px;padding:0 10px' }) + '</div></div>';
        const found = o.found ? `<div style="display:flex;gap:5px;align-items:flex-start;font-size:7.5px;color:${OR};line-height:1.35;padding:0 6px">${ic('check', 10, 3)}<span>Found in ShopKite. You can change its name, size and category for your stores. Then add your prices and quantity.</span></div>` : '';
        const body = photo + found +
            K.input({ icon: 'products', fl: 'Product Name', ph: 'Type product name', val: o.name, a: 'name' }) +
            sizing({ size: o.size }) + category(o.cat) + manufacturer() +
            stp('Unit Cost/Supplier Price (₦)', o.cost || '0', 'cost') + stp('Unit Selling Price (₦)', o.sell || '0', 'sell') +
            stp('Add Quantity', o.qty || '0', 'addq') + stp('Minimum Quantity', o.min || '1', 'minq') +
            K.btn('Add Wholesale Price', { kind: 'line', a: 'addws' }) +
            K.date({ ph: 'Expiry date (optional)', a: 'exp' }) + discount() + tax() + K.gap(6);
        return K.top({ left: 'back' }) +
            `<div class="fd-pg" style="padding-top:0"><div class="fd-scroll" data-a="af"${o.scroll ? ` style="transform:translateY(${-o.scroll}px)"` : ''}>${K.title('Add New Product')}${body}</div></div>` +
            `<div class="fd-foot" style="padding-bottom:18px">${K.btn('Add Product', { size: 'full', icon: 'products', kind: o.ready ? 'fill' : 'off', a: 'addp' })}</div>`;
    };

    const SEMO = { name: 'Golden Penny Semovita', size: '1kg', cat: 'Groceries' };

    D['add-product'] = {
        title: 'Adding a product',
        steps: [
            {
                cap: 'On the **Sales** page, tap **Products** at the bottom.',
                s: K.home({ title: 'Sales', tab: 0 }),
                acts: [['tap', 'tab-products']],
            },
            {
                cap: 'Tap **Tap here to search for a product** (or tap the scanner card to scan its barcode).',
                s: K.home({ title: 'Product', tab: 2 }),
                enter: 'none',
                acts: [['tap', 'search']],
            },
            {
                cap: 'Type the product’s name or barcode.',
                s: K.searchHead() +
                    `<div class="fd-pg fd-tight" style="padding-top:4px">` +
                    `<div data-a="cantfind" style="display:none"><div class="fd-split" style="justify-content:center;gap:6px;font-size:9.5px;color:#555">Can't find the product?${K.btn('Tap here to add it', { kind: 'line', size: 'tiny', a: 'addnew' })}</div></div>` +
                    STORE_RESULTS +
                    `<div data-a="nomatch" style="display:none">${K.note('No products in this store match "Semovita".')}</div>` +
                    `<div data-a="skbox" style="display:none;flex-direction:column;gap:5px">` +
                    `<div style="display:flex;align-items:center;gap:5px;font-size:10.5px;font-weight:600;color:#333;margin-top:6px">${cloud}From ShopKite</div>` +
                    K.note('Not in this store yet. Tap one to add it.', { left: true }) +
                    `<div class="fd-res" data-a="sk1" style="display:flex;align-items:center;gap:6px"><div style="flex:1"><div style="font-weight:600;font-size:10px">${SEMO.name} (1kg)</div><small>Groceries</small></div>${K.tag('Verified', 'soft')}${orange(ic('plus', 14, 2.4))}</div>` +
                    '</div></div>' + kb(),
                enter: 'up',
                acts: [['type', 'q', 'Semovita'], ['tap', 'kgo', { hide: ['r-peak', 'r-coke', 'r-bisc', 'r-jeans', 'kb'], show: ['cantfind', 'nomatch', 'skbox'] }]],
            },
            {
                cap: 'Not in your store yet? ShopKite looks in its own list. Tap it under **From ShopKite** and most details are filled in. If it isn’t there, tap **Tap here to add it** and type them in.',
                acts: [['tap', 'sk1', { on: 'sk1' }]],
            },
            {
                cap: 'On **Add New Product**, check the **Product Name**, **Size** and **Product Category**. **Manufacturer (optional)** can stay empty.',
                s: addForm({ found: true, name: SEMO.name, size: SEMO.size, cat: SEMO.cat }),
                acts: [['wait', 600]],
            },
            {
                cap: 'Enter the **Unit Cost/Supplier Price** and **Unit Selling Price** for one unit, how many you have (**Add Quantity**) and your **Minimum Quantity**.',
                acts: [['scroll', 'af', 205], ['type', 'cost', '1,700'], ['type', 'sell', '2,000'], ['type', 'addq', '20'], ['type', 'minq', '5']],
            },
            {
                cap: 'If you like, add a **Wholesale Price**, an **Expiry date**, a **Unit Discount** or a **Tax**. Then tap **Add Product**.',
                s: addForm({ found: true, name: SEMO.name, size: SEMO.size, cat: SEMO.cat, cost: '1,700', sell: '2,000', qty: '20', min: '5', ready: true, scroll: 205 }),
                enter: 'none',
                acts: [['scroll', 'af', 420], ['tap', 'addp']],
            },
            {
                cap: '**Product Added Successfully.** It’s now in your **Product List**, ready to sell.',
                s: K.ok('Product Added Successfully'),
                enter: 'fade',
                acts: [],
            },
        ],
    };

    // ── 2. Updating a product ───────────────────────────────────────────────
    D['update-product'] = {
        title: 'Updating a product',
        steps: [
            Object.assign(menuTo('Product List'), { cap: 'Open the **Menu** and, under **Product**, tap **Product List**. (Or tap **Products** at the bottom of the Sales page and search.)' }),
            {
                cap: 'Tap the product you want to change.',
                s: plPage(0, PL_MAIN),
                acts: [['tap', 'c-peak']],
            },
            {
                cap: 'Change what you need, for example the **Unit Selling Price**.',
                s: prodPage(PEAK, { scroll: 150 }),
                acts: [['type', 'sell', '1,900']],
            },
            {
                cap: 'To add stock, enter how many you are adding in **Add Quantity**. ShopKite shows the **New quantity**.',
                acts: [['type', 'addq', '11'], ['tap', 'addq-plus', { text: [['addq', '<span class="fd-v">12</span>'], ['newq', 'New quantity: <b>36</b>']] }]],
            },
            {
                cap: 'You can also change the **Minimum Quantity**, wholesale prices, expiry date, discount and tax. Then tap **Update Product**.',
                acts: [['scroll', 'ps', 400], ['tap', 'update']],
            },
            {
                cap: '**Product Updated Successfully.**',
                s: K.ok('Product Updated Successfully'),
                enter: 'fade',
                acts: [],
            },
        ],
    };

    // ── 3. Deleting a product ───────────────────────────────────────────────
    const BISC_PAGE_END = prodPage(BISC, { scroll: 400 });
    const bLabel = '<b>Haansbro Malt milk biscuits</b> 57g';

    D['delete-product'] = {
        title: 'Deleting a product',
        steps: [
            Object.assign(menuTo('Product List'), { cap: 'Open the **Menu** and, under **Product**, tap **Product List**.' }),
            {
                cap: 'Search for the product, or find it in the list, and tap it.',
                s: plPage(0, PL_MAIN),
                acts: [['tap', 'c-bisc']],
            },
            {
                cap: 'Scroll to the end of the product’s page and tap **Delete**.',
                s: prodPage(BISC),
                acts: [['scroll', 'ps', 400], ['tap', 'delete']],
            },
            {
                cap: 'Read the warning: you can’t undo this. Tap **Yes, I want to delete this**.',
                s: K.sheet(BISC_PAGE_END, warnH('Delete Product') +
                    K.lead(`Are you sure you want to delete ${bLabel}?`) +
                    `<span style="align-self:center;background:${RED};color:#fff;border-radius:999px;padding:4px 12px;font-size:8.5px;display:flex;align-items:center;gap:5px">${ic('warn', 12)}You can't undo this action</span>` +
                    K.gap(14) + K.split(K.btn('No', { kind: 'line', size: 'mid', a: 'no' }), K.btn('Yes, I want to delete this', { size: 'mid', a: 'yes' }))),
                enter: 'up',
                acts: [['tap', 'yes']],
            },
            {
                cap: 'Enter your 4-digit **PIN** and tap **Delete this item**.',
                s: K.sheet(BISC_PAGE_END, K.h('Confirm Delete', { big: true }) +
                    K.lead(`Are you sure you want to delete ${bLabel}?`) +
                    K.input({ icon: 'authPin', ph: 'PIN', end: 'eye', a: 'pin' }) + K.gap(8) +
                    K.split(K.btn('Cancel', { kind: 'line', size: 'mid', a: 'cancel' }), K.btn('Delete this item', { size: 'mid', a: 'delitem' }))),
                enter: 'up',
                acts: [['type', 'pin', '••••'], ['tap', 'delitem']],
            },
            {
                cap: '**Product Deleted Successfully.** To set its stock to zero instead, use **Reduce/Reset Quantity**.',
                s: K.ok('Product Deleted Successfully'),
                enter: 'fade',
                acts: [],
            },
        ],
    };

    // ── 4. Moving products to another store ─────────────────────────────────
    const moveCard = (o) => `<div class="fd-card fd-bord" data-a="${o.a}" style="display:flex;align-items:center;gap:8px;padding:8px 10px;border-radius:8px">` +
        `<div style="font-size:8.5px;color:#333;line-height:1.35">${o.time}<br><span style="color:#a6a6a6;font-size:9px">${o.day}</span><br><span style="color:#a6a6a6">${o.year}</span></div>` +
        `<div style="flex:1;min-width:0;text-align:center;font-size:9px;color:#333;display:flex;flex-direction:column;align-items:center;gap:2px">${o.store}<span style="color:#a6a6a6">${o.staff}</span>` +
        `<span style="background:#ffe7d0;border-radius:9px;padding:1px 7px;font-size:7.5px">${o.no}</span></div>` +
        `<span style="background:${o.received ? OR : '#a6a6a6'};color:#fff;border-radius:9px;padding:2px 8px;font-size:8.5px">${o.received ? 'Received' : 'Pending'}</span>` +
        `<span style="color:${OR};display:flex">${ic('right', 12, 2.6)}</span></div>`;

    const movePage = (o = {}) => K.top({ left: 'back' }) + K.title('Move Products') +
        `<div class="fd-pg" style="padding-top:8px">${K.tabs(['Sent', 'Received'], o.tab || 0, { a: 'mt' })}` +
        `<div data-a="sent" style="display:${o.tab ? 'none' : 'flex'};flex-direction:column;gap:6px">${o.sent || ''}</div>` +
        `<div data-a="recv" style="display:${o.tab ? 'flex' : 'none'};flex-direction:column;gap:6px">${o.recv || ''}</div></div>` +
        `<div class="fd-foot">${K.btn('Move Products', { size: 'full', a: 'start' })}</div>`;

    const SENT_EARLIER = moveCard({ a: 'mv-0', time: '11:20 am', day: '2 December', year: '2026', store: 'Mosky Stores', staff: 'Mosky Bambo', no: 'MEG-747T-TRF-2', received: true });

    const moveItem = (o = {}) => K.top({ left: 'back' }) +
        `<div class="fd-pg" style="padding-top:10px;gap:9px"><div class="fd-pname">${PEAK.name}</div>${K.pbar(PEAK.barcode)}<div class="fd-pline">Size: <b>${PEAK.size}</b></div>` +
        stp('Unit Cost/Supplier Price (₦)', PEAK.cost, 'cost') + stp('Unit Selling Price (₦)', o.sell || PEAK.sell, 'sell') + stp('Add Quantity', o.q || '1', 'addq') +
        K.date({ ph: 'Expiry date (optional)', a: 'exp' }) +
        K.hint(`You have <b>24</b> <span class="fd-or"><b>${PEAK.name} ${PEAK.size}</b></span> in your store.`) + '</div>' +
        `<div class="fd-foot">${K.btn('Add to list', { size: 'full', icon: 'products', a: 'addlist' })}</div>`;

    const moveLine = (a) => `<div class="fd-card fd-bord" data-a="${a}" style="display:flex;align-items:center;gap:9px;padding:8px 10px;border-radius:10px">` +
        `<span style="width:24px;height:24px;border-radius:50%;background:${RED};color:#fff;display:flex;align-items:center;justify-content:center;flex-shrink:0">${ic('trash', 12)}</span>` +
        `<div style="flex:1;font-size:8.5px;color:#888;line-height:1.45"><div style="font-size:10.5px;color:#333">${PEAK.name}</div>Selling Price: <span style="color:#333">₦1,900.00</span><br>Size: <span style="color:#333">${PEAK.size}</span></div>` +
        `<span style="font-size:11px;color:#333"><small style="color:#888">x</small> 12</span><span style="color:${OR};display:flex">${ic('right', 12, 2.6)}</span></div>`;

    const moveConfirm = (o = {}) => K.top({ left: 'back' }) +
        `<div class="fd-pg fd-tight" style="padding-top:4px">${moveLine('ml')}</div>` +
        `<div class="fd-pg fd-tight" style="flex:0 0 auto;padding-bottom:20px">` +
        `<div class="fd-cr"><span class="fd-circ${o.store ? ' fd-fill' : ''}">${icon('myBranches', 14)}</span>${K.input({ ph: 'Stores', val: o.store, end: 'down', a: 'store' })}</div>` +
        `<div class="fd-cr"><span class="fd-circ${o.who ? ' fd-fill' : ''}">${icon('newCustomer', 14)}</span>${K.input({ ph: 'Who will receive it', val: o.who, end: 'down', a: 'who' })}</div>` +
        K.input({ ph: 'Remarks (Optional)', fl: 'Remarks (Optional)', a: 'remarks' }) +
        K.btn('Confirm', { size: 'full', kind: o.store && o.who ? 'fill' : 'off', a: 'confirm' }) + '</div>' +
        ddList([['Mosky Stores', 'st-1'], ['Mega Stores Warehouse', 'st-2']], { a: 'stores', top: 340 }) +
        ddList([['Mosky Bambo', 'who-1']], { a: 'whos', top: 404 });

    D['move-products'] = {
        title: 'Moving products to another store',
        steps: [
            Object.assign(menuTo('Move Products'), { cap: 'In the store the products are leaving from, open the **Menu** and, under **Product**, tap **Move Products**.' }),
            {
                cap: 'You see two tabs, **Sent** and **Received**. Tap **Move Products** at the bottom.',
                s: movePage({ sent: SENT_EARLIER }),
                acts: [['tap', 'start']],
            },
            {
                cap: 'Tap **Tap here to search for a product**, or scan its barcode.',
                s: K.home({ title: 'Move Products', left: 'back', tab: null }),
                acts: [['tap', 'search']],
            },
            {
                cap: 'Type its name and tap it.',
                s: K.searchHead() + `<div class="fd-pg fd-tight" style="padding-top:4px">${STORE_RESULTS}</div>` + kb(),
                enter: 'up',
                acts: [['type', 'q', 'Peak'], ['tap', 'kgo', { hide: ['r-coke', 'r-bisc', 'r-jeans', 'kb'] }], ['tap', 'r-peak', { on: 'r-peak' }]],
            },
            {
                cap: 'Set the **Unit Selling Price** it will have in the other store and how many to move (**Add Quantity**). Tap **Add to list**.',
                s: moveItem(),
                acts: [['type', 'sell', '1,900'], ['type', 'addq', '12'], ['tap', 'addlist']],
            },
            {
                cap: 'Add more with **Search to add** or **Scan to add**. When the list is ready, tap **Continue**.',
                s: K.top({ left: 'back' }) + `<div class="fd-pg fd-tight" style="padding-top:4px">${moveLine('ml')}</div>` +
                    `<div class="fd-pg fd-tight" style="flex:0 0 auto;padding-bottom:22px"><div class="fd-ctot"><span>Total value of products:</span><span>${money('₦22,800.00')}</span></div>` +
                    K.btns(K.btn('Search to add', { kind: 'line', icon: 'searchProduct', a: 'searchadd' }), K.btn('Scan to add', { kind: 'line', icon: 'scanBarcode', a: 'scanadd' })) +
                    K.btn('Continue', { size: 'full', a: 'continue' }) + '</div>',
                acts: [['tap', 'continue']],
            },
            {
                cap: 'Under **Stores**, choose the store. Then choose **Who will receive it** (staff of that store).',
                s: moveConfirm(),
                acts: [
                    ['tap', 'store', { show: 'stores' }],
                    ['tap', 'st-2', { hide: 'stores', text: ['store', '<span class="fd-v">Mega Stores Warehouse</span><span class="fd-end">' + ic('down', 13) + '</span>'] }],
                    ['tap', 'who', { show: 'whos' }],
                    ['tap', 'who-1', { hide: 'whos', text: ['who', '<span class="fd-v">Mosky Bambo</span><span class="fd-end">' + ic('down', 13) + '</span>'] }],
                ],
            },
            {
                cap: 'Add **Remarks (Optional)** if you like, and tap **Confirm**.',
                s: moveConfirm({ store: 'Mega Stores Warehouse', who: 'Mosky Bambo' }),
                enter: 'none',
                acts: [['type', 'remarks', 'For the weekend'], ['tap', 'confirm']],
            },
            {
                cap: '**Products Moved Successfully.** The move shows as **Pending** on the **Sent** tab until the other store receives it.',
                s: K.ok('Products Moved Successfully'),
                enter: 'fade',
                acts: [],
            },
        ],
    };

    // ── 5. Receiving (or turning down) moved products ───────────────────────
    const WH = { store: 'Mega Stores Warehouse', where: 'Opebi, Ikeja, Lagos' };
    const PENDING_IN = moveCard({ a: 'mv-1', time: '4:59 pm', day: '7 December', year: '2026', store: 'Mega Stores', staff: 'Joshua Riebelle', no: 'MEG-747T-TRF-3' });

    const moveDetail = (o = {}) => {
        const row = (l, r) => `<div class="fd-split" style="font-size:9px;color:#888;padding:3px 0"><span>${l}</span><span style="color:#333;text-align:right">${r}</span></div>`;
        const status = `<span style="background:${o.received ? OR : '#a6a6a6'};color:#fff;border-radius:9px;padding:2px 9px;font-size:8.5px">${o.received ? 'Received' : o.rejected ? 'Rejected' : 'Pending'}</span>`;
        const det = `<div class="fd-card fd-bord" style="border-radius:22px 22px 8px 8px;padding:8px 14px">` +
            row('Transfer No:', 'MEG-747T-TRF-3') + row('Date moved:', '4:59 PM, 7/Dec/2026') + row('Sent by:', 'Joshua Riebelle') +
            row('Received by:', 'Mosky Bambo') + row('Moved from:', `<span style="display:inline-flex;align-items:center;gap:4px">${g('moveProducts')}Mega Stores</span>`) +
            row('Remarks:', 'For the weekend') + row('Total:', `<b>${money('₦22,800.00')}</b>`) + row('Status:', status) + '</div>';
        const item = `<div class="fd-split" style="padding:6px 4px;border-bottom:1px solid #eee;font-size:9.5px;color:#333"><span>${PEAK.name}<br><span style="color:#888;font-size:8.5px">${PEAK.size}</span></span><span style="text-align:center;font-size:8px;color:#888">Qty<br><b style="color:#333;font-size:10px">12</b></span></div>`;
        const reject = o.rejected ? K.note(`Rejected: ${o.rejected}`, { left: true }) : '';
        const foot = o.received || o.rejected ? K.btn('Share', { kind: 'line', size: 'full', icon: 'share', a: 'share' })
            : K.btn('Receive Product(s)', { size: 'full', a: 'receive' }) +
            K.btns(K.btn('Cancel request', { kind: 'line', icon: 'x', a: 'cancelreq' }), K.btn('Share', { kind: 'line', icon: 'share', a: 'share' }));
        return K.top({ left: 'back' }) + K.title('Moved Products') + `<div class="fd-pg" style="padding-top:8px">${det}${item}${reject}</div><div class="fd-foot" style="align-items:stretch">${foot}</div>`;
    };

    D['receive-products'] = {
        title: 'Receiving moved products',
        steps: [
            Object.assign(menuTo('Move Products', WH), { cap: 'In the store receiving the products, open the **Menu** and tap **Move Products**.' }),
            {
                cap: 'Tap **Received**, then tap the move marked **Pending**.',
                s: movePage(Object.assign({ sent: K.note('You haven\'t moved products from this store yet.'), recv: PENDING_IN })),
                acts: [['tap', 'mt1', { on: 'mt1', off: 'mt0', hide: 'sent', show: 'recv' }], ['tap', 'mv-1', { on: 'mv-1' }]],
            },
            {
                cap: 'Check the products and how many were sent. Then tap **Receive Product(s)**.',
                s: moveDetail(),
                acts: [['wait', 700], ['tap', 'receive']],
            },
            {
                cap: 'Tap **Receive**. The products are added to this store’s stock.',
                s: K.sheet(moveDetail(), K.h('Receive these products?', { big: true }) +
                    K.lead('They will be added to this store\'s stock and leave Mega Stores.') + K.gap(6) +
                    K.btns(K.btn('Not now', { kind: 'line', a: 'notnow' }), K.btn('Receive', { a: 'ok' }))),
                enter: 'up',
                acts: [['tap', 'ok']],
            },
            {
                cap: '**Products received.** The move now shows as **Received** in both stores.',
                s: K.sheet(moveDetail({ received: true }), K.h('Products received', { big: true }) +
                    K.lead('The products are being added to this store\'s stock.') + K.gap(6) +
                    K.btn('Close', { kind: 'line', size: 'mid', a: 'close' })),
                enter: 'up',
                acts: [['wait', 600]],
            },
            {
                cap: 'Don’t want them? On a **Pending** move, tap **Cancel request** instead.',
                s: moveDetail(),
                enter: 'fade',
                acts: [['tap', 'cancelreq']],
            },
            {
                cap: 'Type the **Reason**, so the sending store knows why.',
                s: K.sheet(moveDetail(), K.h('Cancel this request?', { big: true }) +
                    K.lead('Say why, so the sending store knows. The products stay with them.') +
                    K.input({ ph: 'Reason', fl: 'Reason', a: 'reason' }) + K.gap(4) +
                    K.split(K.btn('Dismiss', { kind: 'line', size: 'mid', a: 'dismiss' }), K.btn('Confirm', { kind: 'off', size: 'mid', a: 'confirm' })), { x: false }),
                enter: 'up',
                acts: [['type', 'reason', 'We ordered 6, not 12']],
            },
            {
                cap: 'Tap **Confirm**.',
                s: K.sheet(moveDetail(), K.h('Cancel this request?', { big: true }) +
                    K.lead('Say why, so the sending store knows. The products stay with them.') +
                    K.input({ ph: 'Reason', fl: 'Reason', val: 'We ordered 6, not 12', a: 'reason' }) + K.gap(4) +
                    K.split(K.btn('Dismiss', { kind: 'line', size: 'mid', a: 'dismiss' }), K.btn('Confirm', { size: 'mid', a: 'confirm' })), { x: false }),
                enter: 'none',
                acts: [['tap', 'confirm']],
            },
            {
                cap: '**Request cancelled.** The products stay with the sending store, and it sees your reason.',
                s: K.sheet(moveDetail({ rejected: 'We ordered 6, not 12' }), K.h('Request cancelled', { big: true }) +
                    K.lead('The sending store will see why.') + K.gap(6) + K.btn('Close', { kind: 'line', size: 'mid', a: 'close' })),
                enter: 'none',
                acts: [],
            },
        ],
    };

    // ── 6. Reducing or resetting a product's quantity ───────────────────────
    const PEAK_END = prodPage(PEAK, { scroll: 400 });
    const reduceSheet = () => K.sheet(PEAK_END, warnH('Reduce/Reset Quantity') +
        K.lead(`Enter your 4-digit PIN to reduce or reset the quantity of <b>${PEAK.name} ${PEAK.size}</b>?`) +
        K.note('New quantity (now 24 in store; 0 resets it)') +
        K.stepper({ bare: true, val: '23', a: 'nq', minusA: 'nqm', plusA: 'nqp', minus: true }) +
        K.input({ icon: 'authPin', ph: 'PIN', end: 'eye', a: 'pin' }) +
        K.input({ ph: 'Reason (optional)', fl: 'Reason (optional)', a: 'reason' }) + K.gap(4) +
        K.btns(K.btn('Cancel', { kind: 'line', a: 'cancel' }), K.btn('Confirm Reduce/Reset', { a: 'confirm' })), { top: true }) + K.np();

    D['reduce-qty'] = {
        title: 'Reducing or resetting a quantity',
        steps: [
            {
                cap: 'Open the product (**Menu → Product List**, then tap it), scroll to the end and tap **Reduce/Reset Quantity**.',
                s: prodPage(PEAK),
                acts: [['scroll', 'ps', 400], ['tap', 'reduce']],
            },
            {
                cap: 'Set the **New quantity**. It must be lower than what’s in store; **0** resets it to zero.',
                s: reduceSheet(),
                enter: 'up',
                acts: [['tap', 'nqm', { text: ['nq', '22'] }], ['tap', 'nqm', { text: ['nq', '21'] }], ['tap', 'nqm', { text: ['nq', '20'] }]],
            },
            {
                cap: 'Enter your 4-digit **PIN** and, if you like, a **Reason** (for example “Damaged”).',
                acts: [['type', 'pin', '••••'], ['type', 'reason', 'Damaged']],
            },
            {
                cap: 'Tap **Confirm Reduce/Reset**.',
                acts: [['tap', 'confirm']],
            },
            {
                cap: '**Reduce/Reset Quantity Successful.** The change shows in the product’s history.',
                s: PEAK_END + `<div class="fd-dim"></div><div class="fd-sheet" style="background:${OR};color:#fff;align-items:center;gap:12px;padding:40px 20px 30px">` +
                    `<span class="fd-x" style="background:rgba(255,255,255,.25);color:#fff">${ic('x', 12, 2.6)}</span>` +
                    `<svg class="fd-tick" viewBox="0 0 100 100" aria-hidden="true" style="width:72px;height:72px"><circle cx="50" cy="50" r="45"/><path d="M30 52 44 65 71 37"/></svg>` +
                    `<div style="font-size:14px;font-weight:600;text-align:center">Reduce/Reset Quantity Successful</div>` +
                    `<div style="font-size:9.5px;text-align:center;line-height:1.5"><b>${PEAK.name}</b> ${PEAK.size} quantity has been updated to <b>20</b></div>` +
                    K.btn('Ok', { kind: 'white', size: 'mid', a: 'ok', style: 'min-width:110px;margin-top:6px' }) + '</div>',
                enter: 'up',
                acts: [['wait', 600]],
            },
        ],
    };

    // ── 7. Expiring products ────────────────────────────────────────────────
    const EXP_LIST = card(BISC, { a: 'c-bisc', em: 'Expires in 5 days (12/Dec/2026)' }) + `<div data-a="c-peakx">${card(PEAK, { em: 'Expires in 25 days (1/Jan/2027)' })}</div>`;

    D['expiring'] = {
        title: 'Checking expiring products',
        steps: [
            Object.assign(menuTo('Product List'), { cap: 'Open the **Menu** and, under **Product**, tap **Product List**.' }),
            {
                cap: 'Tap the **Expiring** tab. Each product shows when it expires.',
                s: plPage(0, PL_MAIN),
                acts: [['tap', 'pt1']],
            },
            {
                cap: 'Tap the list beside the search box to choose what to show.',
                s: plPage(1, EXP_LIST, {
                    filter: 'All (2)',
                    over: ddList([['All (2)', 'f-all', true], ['90 days (2)', 'f-90'], ['60 days (2)', 'f-60'], ['30 days (2)', 'f-30'], ['7 days (1)', 'f-7'], ['Expired (0)', 'f-x']], { a: 'fl', top: 190, left: 120 }),
                }),
                enter: 'none',
                acts: [['tap', 'filter', { show: 'fl' }]],
            },
            {
                cap: 'Choose **All**, products expiring within **90**, **60**, **30** or **7 days**, or those already **Expired**. Each shows how many it has.',
                acts: [['tap', 'f-7', { hide: ['fl', 'c-peakx'], text: ['filterv', '7 days (1)'] }]],
            },
            {
                cap: 'To add or change a product’s expiry date, open it and use **Pick date** beside **Expiry date (optional)**, then tap **Update Product**.',
                s: prodPage(BISC, { scroll: 300 }),
                acts: [['tap', 'pick']],
            },
        ],
    };

    // ── 8. Low stock and minimum quantity ───────────────────────────────────
    const LOW_COKE = card(COKE, { a: 'c-coke', em: 'Low stock: 8 left (minimum 24)' });
    const LOW_JEANS = card(JEANS, { em: 'Low stock: 2 left (minimum 3)' });

    D['low-stock'] = {
        title: 'Seeing low-stock products',
        steps: [
            Object.assign(menuTo('Product List'), { cap: 'Open the **Menu** and, under **Product**, tap **Product List**.' }),
            {
                cap: 'Tap the **Low Stock** tab. It lists products at or below their **Minimum Quantity**.',
                s: plPage(0, PL_MAIN),
                acts: [['tap', 'pt2']],
            },
            {
                cap: 'Tap the list beside the search box to sort them.',
                s: plPage(2, `<div data-a="low1" style="display:flex;flex-direction:column;gap:6px">${LOW_JEANS}${LOW_COKE}</div>` +
                    `<div data-a="low2" style="display:none;flex-direction:column;gap:6px">${LOW_COKE.replace('data-a="c-coke"', 'data-a="c-coke2"')}${LOW_JEANS}</div>`, {
                    filter: 'Lowest stock first',
                    over: ddList([['Lowest stock first', 's-0', true], ['Alphabetical (A-Z)', 's-1'], ['Latest added first', 's-2'], ['Earliest added first', 's-3']], { a: 'sl', top: 190, left: 120 }),
                }),
                enter: 'none',
                acts: [['tap', 'filter', { show: 'sl' }]],
            },
            {
                cap: 'Choose **Lowest stock first**, **Alphabetical (A-Z)**, **Latest added first** or **Earliest added first**.',
                acts: [['tap', 's-1', { hide: ['sl', 'low1'], show: 'low2', text: ['filterv', 'Alphabetical (A-Z)'] }]],
            },
            {
                cap: 'To change when a product counts as low, open it and set its **Minimum Quantity**.',
                acts: [['tap', 'c-coke2', { on: 'c-coke2' }]],
            },
            {
                cap: 'Enter the new **Minimum Quantity** and tap **Update Product**. You can also set it when you add the product or record a supply.',
                s: prodPage(COKE, { sister: true, scroll: 300 }),
                acts: [['type', 'minq', '36'], ['scroll', 'ps', 446], ['tap', 'update']],
            },
            {
                cap: '**Product Updated Successfully.**',
                s: K.ok('Product Updated Successfully'),
                enter: 'fade',
                acts: [],
            },
        ],
    };

    // ── 9. Wholesale price ──────────────────────────────────────────────────
    const wsSheet = (o = {}) => K.sheet(prodPage(PEAK, { scroll: 330 }),
        K.h('Add Wholesale Price') + `<div style="text-align:center;font-size:10px;color:#8a8a8a;margin-top:-3px">${PEAK.name} ${PEAK.size}</div>` +
        K.lead('A wholesale price gives customers a lower price per unit when they buy this quantity. Unit selling price: ₦1,800.00.') +
        K.input({ ph: 'Quantity', fl: 'Quantity', val: o.q, a: 'wq' }) +
        K.input({ ph: 'Wholesale Selling Price (₦)', fl: 'Add Price for 12 (₦)', val: o.p, a: 'wp' }) +
        `<div data-a="wprev" style="text-align:center;font-size:9.5px;font-weight:600;color:${OR};${o.p ? '' : 'display:none'}">₦19,800.00 for 12 @ ₦1,650.00 each</div>` +
        K.input({ ph: 'Label', fl: 'Label', val: o.l, a: 'wl', end: ic('down', 12) }) +
        `<div data-a="chips" style="display:none;flex-wrap:wrap;gap:5px;justify-content:center">${['Half (1/2) Pack', 'Half (1/2) Crate', 'Half (1/2) Carton', 'Half (1/2) Box'].map((t, k) => `<span class="fd-tag fd-soft" data-a="chip${k}" style="height:18px;font-size:7.5px;color:#333;border:1px solid #ffe7d0">${t}</span>`).join('')}</div>` +
        K.gap(2) + K.btns(K.btn('Cancel', { kind: 'line', a: 'wcancel' }), K.btn('Add Wholesale Price', { a: 'wadd' })), { white: true, x: false });

    D['wholesale-price'] = {
        title: 'Adding a wholesale price',
        steps: [
            {
                cap: 'On the **Sales** page, tap **Products**, search for the product and tap it.',
                s: K.searchHead({ val: 'Peak' }) + `<div class="fd-pg fd-tight" style="padding-top:4px">${result(PEAK, 'r-peak', '24 in stock')}</div>`,
                acts: [['tap', 'r-peak', { on: 'r-peak' }]],
            },
            {
                cap: 'On the product’s page, scroll down and tap **Add Wholesale Price**.',
                s: prodPage(PEAK),
                acts: [['scroll', 'ps', 330], ['tap', 'addws']],
            },
            {
                cap: 'Enter the **Quantity** (how many units) and the price for all of them. ShopKite shows the price of each.',
                s: wsSheet(),
                enter: 'up',
                acts: [['type', 'wq', '12'], ['type', 'wp', '19,800'], ['tap', 'wp', { show: 'wprev' }]],
            },
            {
                cap: 'Give it a **Label** so it’s easy to pick when selling, like “Half (1/2) Carton”. Tap **Add Wholesale Price**.',
                acts: [['tap', 'wl', { show: 'chips' }], ['type', 'wl', 'Half'], ['tap', 'chip2', { hide: 'chips', text: ['wl', '<span class="fd-fl">Label</span><span class="fd-v">Half (1/2) Carton</span><span class="fd-end">' + ic('down', 12) + '</span>'] }], ['tap', 'wadd']],
            },
            {
                cap: 'It’s listed on the product. Tap **Update Product** to save it. (Tap the bin to remove one.)',
                s: prodPage(PEAK, { scroll: 330, ws: [['Half (1/2) Carton', wsLine('₦19,800.00', '12', '₦1,650.00')]], wsPending: true }),
                enter: 'none',
                acts: [['wait', 1200], ['scroll', 'ps', 460], ['tap', 'update']],
            },
            {
                cap: '**Product Updated Successfully.** When you sell 12 or more, ShopKite can use the wholesale price.',
                s: K.ok('Product Updated Successfully'),
                enter: 'fade',
                acts: [],
            },
        ],
    };

    // ── 10. Product history ─────────────────────────────────────────────────
    const hev = (gl, title, time, text, date, a) => `<div data-a="${a}" style="display:flex;flex-direction:column;gap:4px;padding-bottom:7px;border-bottom:1px solid #eee">` +
        `<div style="display:flex;align-items:center;gap:7px"><span style="width:22px;height:22px;border-radius:50%;background:${OR};color:#fff;display:flex;align-items:center;justify-content:center;flex-shrink:0">${gl.length > 8 || gl === 'sales' ? gc(gl, 11) : ic(gl, 11, 2.4)}</span>` +
        `<b style="flex:1;font-size:10px;color:#333">${title}</b><span style="font-size:8px;color:#333">${time}</span></div>` +
        `<div style="font-size:8.5px;color:#999;padding-left:29px;line-height:1.45">${text.replace(/<b>/g, '<b style="color:#333">')}</div>` +
        `<div style="align-self:flex-end"><span class="fd-tag fd-soft" style="color:#555;border:1px solid #ffe7d0">${date}</span></div></div>`;

    const HISTORY = hev('sales', 'New Sale', '4:09pm', 'Joshua Riebelle sold <b>2 units</b> at <b>₦1,800.00</b> per unit.', '7 December 2026', 'h1') +
        hev('plus', 'Stock Added', '10:15am', '<b>12</b> unit(s) added. You now have <b>26</b> units.', '7 December 2026', 'h2') +
        hev('minus', 'Quantity Reduced', '6:40pm', 'Quantity reduced from <b>16</b> to <b>14</b>. Reason: <b>Damaged</b>.', '3 December 2026', 'h3') +
        hev('tag', 'Price Change', '9:02am', 'Selling price changed from <b>₦1,700.00</b> to <b>₦1,800.00</b>.', '1 December 2026', 'h4') +
        hev('box', 'Product Added', '8:30am', 'Peak Milk Tin was added to your inventory', '12 October 2026', 'h5');

    D['product-history'] = {
        title: 'Checking a product’s history',
        steps: [
            {
                cap: 'Open the product (**Products** → search, or **Product List**), scroll to the end and tap **Product History**.',
                s: prodPage(PEAK),
                acts: [['scroll', 'ps', 400], ['tap', 'history']],
            },
            {
                cap: 'You see everything that changed its stock or price: sales, supplies, quantity changes and more, with who did it and when.',
                s: K.top({ left: 'back' }) + K.title('Product History') +
                    `<div class="fd-pg" style="padding-top:4px;gap:7px"><div style="text-align:center;font-size:10px;color:#333;font-weight:500;line-height:1.4">${PEAK.name}<br><span style="font-weight:400;color:#555">${PEAK.size}</span></div>` +
                    K.drop({ ph: 'Select Duration', a: 'dur' }) + HISTORY + '</div>' +
                    ddList([['Today', 'd-0'], ['All Time', 'd-1'], ['Last (7) Seven Days', 'd-2'], ['Last (30) Thirty Days', 'd-3'], ['Last (90) Ninety Days', 'd-4'], ['A Specific Day', 'd-5'], ['Custom Date', 'd-6']], { a: 'dl', top: 170 }),
                acts: [['wait', 900]],
            },
            {
                cap: 'Tap **Select Duration** to choose a period: **Today**, **All Time**, the last **7**, **30** or **90** days, **A Specific Day** or a **Custom Date**.',
                acts: [['tap', 'dur', { show: 'dl' }]],
            },
            {
                cap: 'The list shows only that period.',
                acts: [['tap', 'd-2', { hide: ['dl', 'h5'], text: ['dur', '<span class="fd-v">Last (7) Seven Days</span><span class="fd-end">' + ic('down', 13) + '</span>'] }]],
            },
        ],
    };

    // ── 11. Product photo ───────────────────────────────────────────────────
    const jeansForm = (o = {}) => addForm(Object.assign({ name: 'Jeans', size: '2g', cat: 'Clothing' }, o));

    D['product-photo'] = {
        title: 'Adding and viewing a product photo',
        steps: [
            {
                cap: 'When you add a product that isn’t on ShopKite yet, tap **Add Photo** on **Add New Product**.',
                s: jeansForm(),
                acts: [['tap', 'addphoto']],
            },
            {
                cap: 'Choose **Take a photo**, or **Choose from gallery**. A square photo on a plain background looks best.',
                s: jeansForm() + `<div class="fd-dim"></div><div class="fd-sheet" style="left:10px;right:10px;bottom:24px;border-radius:18px;border:1px solid #ffe7d0;padding:6px 4px;gap:0">` +
                    `<div class="fd-row" data-a="gallery" style="justify-content:flex-start;gap:12px;padding:10px 12px;font-size:10.5px">${orange(ic('image', 15))}Choose from gallery</div>` +
                    `<div class="fd-row" data-a="camera" style="justify-content:flex-start;gap:12px;padding:10px 12px;font-size:10.5px">${orange(ic('camera', 15))}Take a photo</div></div>`,
                enter: 'up',
                acts: [['tap', 'camera']],
            },
            {
                cap: 'The photo shows in the square and the button becomes **Update Photo**. Tap the picture to see it bigger.',
                s: jeansForm({ photo: true }),
                enter: 'fade',
                acts: [['wait', 500], ['tap', 'thumb']],
            },
            {
                cap: 'Tap the **×** to close it, then finish the product and tap **Add Product**.',
                s: jeansForm({ photo: true }) + `<div class="fd-dim"></div><div class="fd-pop" style="padding:12px 12px 14px;border:1px solid #ffe7d0;border-radius:18px">` +
                    `<div class="fd-split" style="font-size:11px;font-weight:600;color:#333">Jeans<span data-a="px" style="color:${OR};display:flex">${ic('x', 14, 2.6)}</span></div>` +
                    `<div style="border-radius:12px;overflow:hidden;display:flex;justify-content:center">${PHOTO(214)}</div></div>`,
                enter: 'up',
                acts: [['tap', 'px']],
            },
            {
                cap: 'Later, on the product’s page, tap **View photo** to see it.',
                s: prodPage(JEANS, { photo: true }),
                acts: [['tap', 'viewphoto']],
            },
            {
                cap: 'The photo opens full screen (pinch to zoom). Tap the **×** to close it.',
                s: `<div style="position:absolute;inset:0;background:#000;display:flex;flex-direction:column">` +
                    `<div style="display:flex;align-items:center;padding:46px 16px 0;color:#fff;font-size:11px"><span data-a="vx" style="display:flex;width:30px">${ic('x', 15, 2.4)}</span><span style="flex:1;text-align:center">Jeans</span><span style="width:30px"></span></div>` +
                    `<div style="flex:1;display:flex;align-items:center;justify-content:center">${PHOTO(274)}</div></div>`,
                enter: 'up',
                acts: [['wait', 500], ['tap', 'vx']],
            },
        ],
    };

    // ── 12. Unit discount ───────────────────────────────────────────────────
    const discPage = (o = {}) => prodPage(PEAK, Object.assign({ scroll: 400 }, o)) +
        ddList([['Amount', 'dt-0', true], ['Percent', 'dt-1']], { a: 'dtl', top: 306, left: 140 });

    D['unit-discount'] = {
        title: 'Giving a product a unit discount',
        steps: [
            {
                cap: 'Open the product (**Products** → search, or **Product List**) and scroll to **Unit Discount**.',
                s: prodPage(PEAK),
                acts: [['scroll', 'ps', 400]],
            },
            {
                cap: 'Tap **Type** and choose **Amount** (a fixed value off each unit) or **Percent**.',
                s: discPage(),
                enter: 'none',
                acts: [['tap', 'dtype', { show: 'dtl' }], ['tap', 'dt-0', { hide: 'dtl' }]],
            },
            {
                cap: 'Enter the discount for **one unit**, for example ₦100, and tap **Update Product**.',
                acts: [['type', 'disc', '100'], ['tap', 'update']],
            },
            {
                cap: '**Product Updated Successfully.** (If the discount would sell it below cost, ShopKite warns you first.)',
                s: K.ok('Product Updated Successfully'),
                enter: 'fade',
                acts: [],
            },
            {
                cap: 'When you sell it, the full price shows crossed out with the discount beside it, and each unit sells for the lower price.',
                s: K.saleItem({ barcode: PEAK.barcode, name: PEAK.name, size: PEAK.size, retail: '₦1,700.00', was: '₦1,800.00', disc: '₦100.00 discount', price: '₦1,700.00' }),
                acts: [['wait', 900]],
            },
        ],
    };

    // ── 13. Product tax ─────────────────────────────────────────────────────
    D['product-tax'] = {
        title: 'Setting a product’s tax',
        steps: [
            {
                cap: 'Open the product (**Products** → search, or **Product List**) and scroll to **Tax**.',
                s: prodPage(PEAK),
                acts: [['scroll', 'ps', 400]],
            },
            {
                cap: 'Tap the **Tax** list. It shows the taxes you added under **Menu → Taxes**.',
                s: prodPage(PEAK, { scroll: 400 }) +
                    ddList([['No tax', 'tx-0', true], ['CT 5% · excluded', 'tx-1'], ['VAT 7.5% · excluded', 'tx-2'], ['WHT 10% · excluded', 'tx-3']], { a: 'txl', top: 384 }),
                enter: 'none',
                acts: [['tap', 'tax', { show: 'txl' }]],
            },
            {
                cap: 'Choose the tax (or **No tax**).',
                acts: [['tap', 'tx-2', { hide: 'txl', text: ['tax', '<span class="fd-v">VAT 7.5% · excluded</span><span class="fd-end">' + ic('down', 13) + '</span>'] }]],
            },
            {
                cap: 'Tap **Update Product**.',
                acts: [['tap', 'update']],
            },
            {
                cap: '**Product Updated Successfully.** An excluded tax is added on top of the price when you sell it.',
                s: K.ok('Product Updated Successfully'),
                enter: 'fade',
                acts: [],
            },
        ],
    };

    // ── 14. Manufacturer ────────────────────────────────────────────────────
    const BISC_TOP = prodPage(BISC, { scroll: 60 });
    const pickerSheet = (inner) => K.sheet(BISC_TOP, K.h('Manufacturer', { big: true }) + inner);
    const MANUF_LIST = ['1Africa Industries Limited', '3M consumer health care', '777 Batteries', '83 Associate ltd', '9Gee International co.,Ltd']
        .map((t) => `<div style="padding:7px 4px;font-size:10px;color:#333">${t}</div>`).join('');

    D['manufacturer'] = {
        title: 'Choosing or suggesting a manufacturer',
        steps: [
            {
                cap: 'On the product’s page (or **Add New Product**), tap **Manufacturer (optional)**.',
                s: BISC_TOP,
                acts: [['tap', 'manuf']],
            },
            {
                cap: 'Type to search, and tap the manufacturer to choose it.',
                s: pickerSheet(K.input({ icon: 'search', ph: 'Type to search', a: 'mq' }) + `<div data-a="mlist">${MANUF_LIST}</div>`),
                enter: 'up',
                acts: [['type', 'mq', 'Haansbro']],
            },
            {
                cap: 'Can’t find it? Tap **Can’t find it? Suggest a manufacturer**.',
                s: pickerSheet(K.input({ icon: 'search', ph: 'Type to search', val: 'Haansbro', a: 'mq' }) + K.gap(10) +
                    K.note('Nothing matches "Haansbro".') +
                    `<div data-a="suggest" style="align-self:center;display:flex;align-items:center;gap:5px;font-size:9.5px;font-weight:600;color:${OR};padding:6px 0 30px">${ic('plus', 12, 2.4)}Can't find it? Suggest a manufacturer</div>`),
                enter: 'none',
                acts: [['tap', 'suggest']],
            },
            {
                cap: 'Check the **Name** and, if you like, add the industry, contact details and a note. Tap **Send**.',
                s: K.sheet(BISC_TOP, K.h('Suggest a manufacturer', { big: true }) +
                    K.lead('Can\'t find the manufacturer? Tell us about it and the ShopKite team will add it to the list.') +
                    K.input({ ph: 'Name', fl: 'Name', val: 'Haansbro', a: 'sn' }) +
                    K.input({ ph: 'Industry (optional)', fl: 'Industry (optional)', a: 'si' }) +
                    K.input({ ph: 'Contact details (optional)', fl: 'Contact details (optional)', a: 'sc' }) +
                    K.input({ ph: 'Note (optional)', fl: 'Note (optional)', a: 'snote' }) +
                    K.btns(K.btn('Cancel', { kind: 'line', a: 'scancel' }), K.btn('Send', { a: 'send' }))),
                enter: 'up',
                acts: [['type', 'si', 'Biscuits and snacks'], ['tap', 'send']],
            },
            {
                cap: 'The ShopKite team reviews it and adds it to the list. **Product Category** works the same way, with **Suggest a product category**.',
                s: K.sheet(BISC_TOP, K.h('Thank you', { big: true }) + K.lead('Your suggestion has been sent to the ShopKite team.') + K.gap(30) +
                    K.btn('Continue', { size: 'mid', a: 'continue' }) + K.gap(10)),
                enter: 'up',
                acts: [['wait', 600]],
            },
        ],
    };

    // ── 15. A product from another of your stores ───────────────────────────
    D['sister-product'] = {
        title: 'A product from another store',
        steps: [
            {
                cap: 'In **Product List**, tap a product that came from another of your stores.',
                s: plPage(0, PL_MAIN),
                acts: [['tap', 'c-coke']],
            },
            {
                cap: 'A note at the top says it came from another of your stores. Its **name**, **size** and **category** are greyed out: only that store can change them.',
                s: prodPage(COKE, { sister: true }),
                acts: [['wait', 1200]],
            },
            {
                cap: 'You can still change its prices, quantity, **Minimum Quantity**, expiry date and discount in this store.',
                acts: [['scroll', 'ps', 230], ['type', 'sell', '450']],
            },
            {
                cap: 'Tap **Update Product** to save.',
                acts: [['scroll', 'ps', 446], ['tap', 'update']],
            },
            {
                cap: 'To change the name, size or category, open the **Menu**, tap the store name and enter the store that added the product. Change it there.',
                s: K.menu(plPage(0, PL_MAIN), {
                    stores: [['Mega Stores', 'GRA, Ikeja, Lagos', 'current'], ['Mega Stores Warehouse', 'Opebi, Ikeja, Lagos', 'enter'], ['Mosky Stores', 'Omole, Ikeja, Lagos', 'enter']],
                }),
                enter: 'up',
                acts: [['tap', 'enter-mega-stores-warehouse']],
            },
        ],
    };
})();
