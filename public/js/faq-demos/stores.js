/*
 * Walkthroughs: stores, warehouses, staff and subscriptions. Screens drawn with the kit in
 * ../faq-demos.js; names, numbers and amounts are sample data.
 */
(function () {
    'use strict';
    const { K, g, ic } = window.FAQ_DEMO_KIT;
    const D = window.FAQ_DEMOS;

    const OR = '#ff6600';
    const at = (a) => (a ? ` data-a="${a}"` : '');
    // Shown later by a tap's fx { show: a }
    const hidden = (a, html) => `<div data-a="${a}" style="display:none">${html}</div>`;
    const gap = (px) => `<div style="height:${px}px;flex-shrink:0"></div>`;
    const grey = (t, o = {}) => `<div style="flex-shrink:0;text-align:${o.left ? 'left' : 'center'};font-size:${o.size || 8}px;line-height:1.45;color:#9a9a9a;${o.it ? 'font-style:italic;' : ''}padding:0 ${o.pad === undefined ? 6 : o.pad}px"${at(o.a)}>${t}</div>`;
    const divider = () => '<div style="width:150px;height:1.5px;background:#ffe1cc;align-self:center;flex-shrink:0;margin:3px 0"></div>';
    // A dropdown's inside once something is picked (for fx text)
    const dv = (v) => `<span class="fd-v">${v}</span><span class="fd-end">${ic('down', 13)}</span>`;
    // An app glyph in the colour around it
    const gi = (name, size) => g(name).replace('<i class="fd-g"', `<i class="fd-g" style="font-size:${size || 13}px;color:inherit"`);
    const centre = (html) => `<div style="display:flex;justify-content:center;flex-shrink:0">${html}</div>`;
    const bold = (t) => `<b style="color:${OR};font-weight:600">${t}</b>`;

    const MEGA = ['Mega Stores', 'GRA, Ikeja, Lagos'];
    const MOSKY = ['Mosky Stores', 'Omole, Ikeja, Lagos'];
    const WH = ['Mega Stores Warehouse', 'Opebi, Ikeja, Lagos'];

    const sales = (o = {}) => K.home({ title: 'Sales', tab: 0, after: o.after });
    // The menu over the Sales page with Stores/Warehouses/Staff open, scrolled down to it
    const menuStores = (o = {}) => K.menu(sales(), Object.assign({ open: ['Stores/Warehouses/Staff'], scroll: 330 }, o));

    // ── Pop-ups in the app's style (RegistrationWarningPopup): ✕, title, message, buttons ──
    const box = (html) => `<div style="display:flex;flex-direction:column;gap:8px;padding-top:16px">${html}</div>`;
    const popup = (base, title, msg, btns, o) => K.sheet(base, box(K.h(title, { big: true }) + K.lead(msg) + gap(6) + btns + gap(4)), o);
    const choice = (left, right, o = {}) => K.split(K.btn(left, { kind: 'line', size: 'mid', a: o.leftA || 'left' }), K.btn(right, { size: 'mid', a: o.rightA || 'right' }));
    const single = (t, a, o = {}) => centre(K.btn(t, { kind: o.fill ? 'fill' : 'line', size: 'mid', a: a || 'close' }));
    // A second sheet over a sheet (the kit dims the one below)
    const sheet2 = (base, inner, o) => base + K.sheet('', inner, o);

    // The orange success sheet (permissions updated)
    const okSheet = (base, title, o = {}) => base + `<div class="fd-dim"></div><div class="fd-sheet" style="background:${OR};color:#fff;align-items:center;gap:12px;padding:40px 20px 30px">` +
        `<span class="fd-x" style="background:rgba(255,255,255,.25);color:#fff">${ic('x', 12, 2.6)}</span>` +
        `<svg class="fd-tick" viewBox="0 0 100 100" aria-hidden="true" style="width:72px;height:72px"><circle cx="50" cy="50" r="45"/><path d="M30 52 44 65 71 37"/></svg>` +
        `<div style="font-size:14px;font-weight:600;text-align:center">${title}</div>` +
        K.btn(o.btn || 'Continue', { kind: 'white', size: 'mid', a: o.a || 'ok', style: 'min-width:110px;margin-top:6px;color:' + OR + ';text-decoration:none;font-size:8.5px' }) + '</div>';

    // "Hold on while we confirm your payment." (PaymentHold)
    const hold = (base) => base + '<div class="fd-dim"></div><div class="fd-pop" style="align-items:center;text-align:center;padding:22px 16px 18px;gap:8px">' +
        `<svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3a9 9 0 0 1 9 9" fill="none" stroke="${OR}" stroke-width="3" stroke-linecap="round"/></svg>` +
        '<div style="font-size:12px;font-weight:600;color:#333;line-height:1.35">Hold on while we confirm your payment.</div>' +
        '<div style="font-size:7.5px;color:#aaa">Please don\'t close this page or the app until it\'s done.</div></div>';

    // The peach "Setting up <store>" screen shown while a store loads
    const settingUp = (store, step, label, pct) =>
        `<div style="flex:1;margin-top:-36px;padding-top:36px;background:#fff6f3;display:flex;flex-direction:column;position:relative">` +
        `<span class="fd-x" style="top:46px;right:24px">${ic('x', 12, 2.6)}</span>` +
        `<div style="height:150px;flex-shrink:0"></div><div class="fd-spin"></div>` +
        `<div style="margin-top:90px;text-align:center;font-size:9.5px;color:#4d4d4d;line-height:1.7;padding:0 20px">Setting up <span style="color:${OR};font-weight:600">${store}</span> step ${step}/10<br>` +
        `<span style="font-size:8.5px">...${label}...<b style="color:${OR};font-weight:600">${pct}%</b></span></div></div>`;

    // PIN field (the app's: PIN icon, eye at the end)
    const pinField = (o = {}) => K.input({ icon: 'authPin', ph: o.ph || 'PIN', end: 'eye', a: o.a || 'pin', focus: o.focus });
    const warnIcon = (size) => `<span style="color:#f5a623;display:flex;justify-content:center">${ic('warn', size || 26, 2.2)}</span>`;

    // ── New Store/Warehouse ──────────────────────────────────────────────────
    function newStorePage(o = {}) {
        const drop = (glyph, ph, a, val) => K.drop({ circ: glyph, circFill: !!val, circA: a + 'c', ph, val, a });
        const sync = `<div class="fd-card fd-bord" style="display:flex;justify-content:center;align-items:center;gap:10px;font-size:9px;font-weight:600;padding:6px 10px;border-radius:20px"${at('syncrow')}>` +
            `<span style="color:#333">One-way Sync</span><span class="fd-sw"${at('syncsw')}></span><span style="color:#aaa"${at('twoway')}>Two-way Sync</span></div>` +
            `<div style="font-size:8.5px;color:#444;text-align:center;line-height:1.45;flex-shrink:0"${at('syncnote')}><b style="font-style:italic">One-way sync: </b>Products in ${bold('Mega Stores')} are copied into ${bold('Mega Stores Warehouse')}, and new products created there will always reflect in it. Quantities start at 0.</div>`;
        const body = K.input({ icon: 'myBranches', ph: 'Store/Warehouse Name', fl: 'Store/Warehouse Name', val: o.name, a: 'name' }) +
            drop('newStoreWarehouse', 'Store Type', 'type', o.type) + divider() +
            K.drop({ circ: 'copy', circFill: !!o.copy, circA: 'copyc', ph: 'Copy products from…', val: o.copy, a: 'copy' }) +
            (o.copy ? `<div style="display:flex;flex-direction:column;gap:8px">${sync}</div>` : hidden('sync', `<div style="display:flex;flex-direction:column;gap:8px">${sync}</div>`)) + divider() +
            drop('country', 'Country', 'country', o.country) + drop('stateProvince', 'State', 'state', o.state) +
            drop('stateProvince', 'City', 'city', o.city) + drop('area', 'Area', 'area', o.area) + gap(10);
        return K.page({ left: 'back', title: 'New Store/Warehouse', scroll: 'pg' }, body,
            K.btn('Create Store/Warehouse', { icon: 'newStoreWarehouse', kind: o.ready ? 'fill' : 'off', a: 'create' }));
    }
    const NEW_DONE = { name: 'Mega Stores Warehouse', type: 'Warehouse', copy: 'Mega Stores', country: 'Nigeria', state: 'Lagos', city: 'Ikeja', area: 'Opebi', ready: true };

    D['new-store'] = {
        title: 'Creating a new store or warehouse',
        steps: [
            {
                cap: 'Open the **Menu**. Under **Stores/Warehouses/Staff**, tap **New Store/Warehouse**.',
                s: menuStores(),
                enter: 'up',
                acts: [['tap', 'mi-new-store-warehouse']],
            },
            {
                cap: 'Enter the **Store/Warehouse Name** and choose the **Store Type**.',
                s: newStorePage(),
                acts: [['type', 'name', 'Mega Stores Warehouse'], ['tap', 'type', { on: 'typec', text: ['type', dv('Warehouse')] }]],
            },
            {
                cap: 'To start with another store’s products, choose it under **Copy products from…**, then pick **One-way** or **Two-way Sync**.',
                acts: [['tap', 'copy', { on: 'copyc', text: ['copy', dv('Mega Stores')], show: 'sync' }], ['wait', 600]],
            },
            {
                cap: 'Choose the location: **Country**, **State**, **City** and **Area**.',
                acts: [['scroll', 'pg', 120],
                    ['tap', 'country', { on: 'countryc', text: ['country', dv('Nigeria')] }],
                    ['tap', 'state', { on: 'statec', text: ['state', dv('Lagos')] }],
                    ['tap', 'city', { on: 'cityc', text: ['city', dv('Ikeja')] }],
                    ['tap', 'area', { on: 'areac', text: ['area', dv('Opebi')] }]],
            },
            {
                cap: 'Tap **Create Store/Warehouse**.',
                s: newStorePage(NEW_DONE),
                enter: 'none',
                acts: [['scroll', 'pg', 120], ['tap', 'create']],
            },
            {
                cap: 'Only your first store has a free trial. Under **Subscribe the new store**, choose **Monthly** or **Annual**.',
                s: popup(newStorePage(NEW_DONE), 'Subscribe the new store',
                    'Your first store came with a free trial. Each new store or warehouse needs a subscription before it is created. Choose a plan for Mega Stores Warehouse.',
                    choice('Monthly ₦5,000', 'Annual ₦45,000', { leftA: 'monthly', rightA: 'annual' })),
                enter: 'up',
                acts: [['tap', 'monthly']],
            },
            {
                cap: 'Pay with your Apple ID (iPhone and iPad) or on the Paystack page (Android). ShopKite then confirms the payment.',
                s: hold(newStorePage(NEW_DONE)),
                enter: 'fade',
                acts: [['wait', 900]],
            },
            {
                cap: '**New Store/Warehouse Created Successfully.** Copied products start at 0: record a supply or move products to stock it.',
                s: K.ok('New Store/Warehouse Created Successfully'),
                enter: 'fade',
                acts: [],
            },
        ],
    };

    // ── List of Stores/Warehouses ────────────────────────────────────────────
    // A store card: name, Active · Store/Warehouse · your role, Edit and Switch to store / Current store
    function storeCard(name, kind, role, current, a) {
        return `<div class="fd-card fd-bord" style="display:flex;flex-direction:column;gap:6px;padding:9px 11px;border-radius:14px"${at(a)}>` +
            `<div style="font-size:12px;color:#333">${name}</div>` +
            `<div style="display:flex;gap:4px">${K.tag('Active')}${K.tag(kind, 'soft')}${K.tag(role, 'ghost')}</div>` +
            K.split(K.btn('Edit', { kind: 'line', icon: 'pencil', a: a + '-edit', style: 'height:22px;padding:0 18px 0 10px' }),
                current ? K.btn('Current store', { kind: 'off', style: 'height:22px' }) : K.btn('Switch to store', { a: a + '-switch', style: 'height:22px' })) + '</div>';
    }
    function storesPage(o = {}) {
        const cur = o.current || 'Mega Stores';
        const list = o.list || [[MEGA[0], 'Store'], [WH[0], 'Warehouse'], [MOSKY[0], 'Store']];
        return K.page({ left: 'back', title: 'Store(s)/Warehouse(s)' },
            K.sum(`Total store/warehouse: <b>${list.length}</b>`) +
            `<div class="fd-sr" style="justify-content:center"><span class="fd-srch">${ic('search', 11)}<span>Search</span></span></div>` +
            list.map(([n, k]) => storeCard(n, k, 'Owner', n === cur, 'sc-' + n.toLowerCase().replace(/[^a-z]+/g, '-').replace(/-$/, ''))).join(''));
    }

    // "Switch stores" sheet
    const switchSheet = (base, store) => K.sheet(base, box(K.h('Switch stores', { big: true }) +
        K.lead('Would you like to switch to this store:') +
        `<div style="display:flex;align-items:center;gap:9px;background:#fff;border:1px solid #ffe1cc;border-radius:8px;padding:9px 10px;flex-shrink:0"><span style="color:${OR};display:flex">${gi('myBranches', 18)}</span>` +
        `<div style="display:flex;flex-direction:column;gap:1px"><span style="font-size:10.5px;color:#333">${store[0]}</span><span style="font-size:8.5px;font-weight:700;color:#444">${store[1]}</span></div></div>` +
        gap(6) + choice('Cancel', 'Yes, switch', { leftA: 'cancel', rightA: 'yes' }) + gap(4)));

    D['switch-store'] = {
        title: 'Switching stores',
        steps: [
            {
                cap: 'Open the **Menu**. Your current store is at the top: tap it to see all your stores.',
                s: K.menu(sales()),
                enter: 'up',
                acts: [['tap', 'm-store']],
            },
            {
                cap: 'Tap **Enter store** on the store you want. The one you’re in says **Current**.',
                s: K.menu(sales(), { stores: [[MEGA[0], MEGA[1], 'current'], [MOSKY[0], MOSKY[1], 'enter'], [WH[0], WH[1], 'enter']] }),
                enter: 'none',
                acts: [['tap', 'enter-mosky-stores']],
            },
            {
                cap: 'Tap **Yes, switch**.',
                s: switchSheet(K.menu(sales(), { stores: [[MEGA[0], MEGA[1], 'current'], [MOSKY[0], MOSKY[1], 'enter'], [WH[0], WH[1], 'enter']] }), MOSKY),
                enter: 'up',
                acts: [['tap', 'yes']],
            },
            {
                cap: 'ShopKite sets up the store on your phone…',
                s: settingUp('Mosky Stores', 1, 'Loading your inventory', 64),
                enter: 'fade',
                acts: [['wait', 700]],
            },
            {
                cap: '…and opens its **Sales** page. You’re now selling from **Mosky Stores**.',
                s: sales(),
                enter: 'fade',
                acts: [],
            },
            {
                cap: 'You can also switch from **Menu → List of Stores/Warehouses**: tap **Switch to store** on the store’s card.',
                s: storesPage({ current: 'Mosky Stores' }),
                acts: [['tap', 'sc-mega-stores-switch']],
            },
            {
                cap: 'Tap **Yes, switch**. If you have unfinished or paused sales, ShopKite asks you to complete them first.',
                s: switchSheet(storesPage({ current: 'Mosky Stores' }), MEGA),
                enter: 'up',
                acts: [['tap', 'yes']],
            },
        ],
    };

    // ── Staff ────────────────────────────────────────────────────────────────
    const STAFF = [['Joshua Riebelle', 'Owner'], ['Mosky Bambo', 'Owner'], ['Mary Uyor', 'Sales Agent']];
    const staffRow = (name, role, a) => `<div class="fd-li" style="border:1px solid #ffe1cc"${at(a)}><div class="fd-li-m"><b style="font-weight:400;font-size:11px">${name}</b>` +
        `<div class="fd-tags">${K.tag(role, 'ghost').replace('fd-ghost"', 'fd-ghost" style="color:#555;border-color:#ffe1cc;font-size:7.5px;height:15px"')}</div></div><span class="fd-chev">${ic('right', 14, 2.6)}</span></div>`;
    function staffPage(o = {}) {
        const list = o.list || STAFF;
        return K.page({ left: 'back', title: 'My Staff' },
            K.sum(`Total Staff: <b>${list.length}</b>`) +
            `<div class="fd-sr"><span class="fd-srch">${ic('search', 11)}<span>Search</span></span>${K.circ('myStaff', { fill: true })}${K.input({ val: 'All', end: 'down' })}</div>` +
            list.map(([n, r]) => staffRow(n, r, 'st-' + n.split(' ')[0].toLowerCase())).join(''),
            K.btn('Create Staff', { icon: 'myStaff', a: 'createstaff' }));
    }

    // Add New Staff. o: { first, last, mobile, role, checkout, ready }
    function addStaffPage(o = {}) {
        const body = K.input({ icon: 'newCustomer', ph: 'First Name', fl: 'First Name', val: o.first, a: 'first' }) +
            K.input({ icon: 'newCustomer', ph: 'Last Name', fl: 'Last Name', val: o.last, a: 'last' }) +
            K.drop({ circ: 'newStoreWarehouse', circFill: true, val: 'Mega Stores', a: 'store' }) +
            `<div class="fd-cr">${K.dial('+234', { a: 'dial' })}${K.input({ icon: 'mobile', ph: 'Mobile', fl: 'Mobile', val: o.mobile, a: 'mobile' })}</div>` +
            grey('If the number has no ShopKite account yet, one is made with a temporary PIN. You\'ll see it after adding, to pass on. They choose their own PIN the first time they sign in.', { it: true }) +
            K.drop({ circ: 'myStaff', circFill: !!o.role, circA: 'rolec', ph: 'Staff Role', val: o.role, a: 'role' }) +
            centre(K.btn('View/Set Permissions', { kind: o.role ? 'fill' : 'off', a: 'perms' })) +
            K.toggle('Checkout staff', 'Completes sales that sales reps send to checkout over the store\'s Wi-Fi.', { a: 'checkout', on: o.checkout });
        return K.page({ left: 'back', title: 'Add New Staff', sub: 'Staff is under <b>Mega Stores</b>', tight: true }, body,
            K.btn('Create Staff', { icon: 'myStaff', kind: o.ready ? 'fill' : 'off', a: 'create' }));
    }
    const MARY = { first: 'Mary', last: 'Uyor', mobile: '0812 345 6789' };

    // "New Staff Created Successfully" with the temporary PIN
    const staffCreated = () => `<div class="fd-okpage" style="padding-top:90px"><div class="fd-okpage-m" style="gap:14px">` +
        '<svg class="fd-tick" viewBox="0 0 100 100" aria-hidden="true" style="width:76px;height:76px"><circle cx="50" cy="50" r="45"/><path d="M30 52 44 65 71 37"/></svg>' +
        '<div class="fd-okpage-t" style="font-size:15px">New Staff Created Successfully</div>' +
        '<div style="background:#fff6f3;border:1px solid #ffe1cc;border-radius:16px;padding:12px 14px;display:flex;flex-direction:column;align-items:center;gap:8px;color:#333">' +
        '<div style="font-size:9.5px">Temporary PIN for Mary Uyor</div>' +
        `<div style="display:flex;align-items:center;gap:8px"><span style="font-size:22px;font-weight:700;color:${OR};letter-spacing:2px">4821</span><span style="color:${OR};display:flex"${at('copy')}>${ic('copy', 16)}</span></div>` +
        '<div style="font-size:7.5px;color:#8f8f8f;text-align:center;line-height:1.45">Give them this PIN. They\'ll confirm their number and choose their own PIN the first time they sign in. It is only shown now.</div>' +
        K.btn('Share PIN', { kind: 'line', icon: 'share', a: 'share' }) + '</div></div>' +
        `<span class="fd-b" style="background:#fff;border-color:#fff;color:${OR};min-width:120px"${at('continue')}>${gi('myStaff', 11)}Continue</span></div>`;

    D['add-staff'] = {
        title: 'Adding a staff member',
        steps: [
            {
                cap: 'Open the **Menu**. Under **Stores/Warehouses/Staff**, tap **Staff**.',
                s: menuStores(),
                enter: 'up',
                acts: [['tap', 'mi-staff']],
            },
            {
                cap: 'On **My Staff**, tap **Create Staff**.',
                s: staffPage({ list: STAFF.slice(0, 2) }),
                acts: [['tap', 'createstaff']],
            },
            {
                cap: 'Enter their **First Name** and **Last Name**, and check the store they’ll work in.',
                s: addStaffPage(),
                acts: [['type', 'first', 'Mary'], ['type', 'last', 'Uyor'], ['tap', 'store']],
            },
            {
                cap: 'Enter their **Mobile** number. Tap **+234** if the number is from another country.',
                acts: [['type', 'mobile', '0812 345 6789']],
            },
            {
                cap: 'Choose a **Staff Role**: Owner, Manager, Sales Agent, Inventory Admin or Auditor.',
                s: addStaffPage(MARY) + K.ddList(['Owner', 'Manager', 'Sales Agent', 'Inventory Admin', 'Auditor'], { a: 'r', top: 300, left: 56 }),
                enter: 'none',
                acts: [['tap', 'r2']],
            },
            {
                cap: 'Tap **View/Set Permissions** to change what they can do (each role starts with its usual permissions). Turn on **Checkout staff** if they complete sales sent to checkout.',
                s: addStaffPage(Object.assign({ role: 'Sales Agent', ready: true }, MARY)),
                enter: 'none',
                acts: [['tap', 'checkout', { on: 'checkout' }]],
            },
            {
                cap: 'Tap **Create Staff**.',
                acts: [['tap', 'create']],
            },
            {
                cap: 'If the number is new to ShopKite, you see a **temporary PIN**. Pass it on with **Share PIN** (or the copy button). It is only shown now.',
                s: staffCreated(),
                enter: 'fade',
                acts: [['tap', 'share']],
            },
        ],
    };

    // Staff details page. o: { role, status, scroll }
    function staffDetails(o = {}) {
        const role = o.role || 'Sales Agent';
        const card = (html) => `<div class="fd-card fd-bord" style="display:flex;flex-direction:column;gap:5px;border-radius:16px">${html}</div>`;
        const label = (t, d) => `<div style="font-size:10.5px;color:#333">${t}</div>` + grey(d, { left: true, it: true, pad: 0, size: 7.5 });
        const body = `<div style="text-align:center;flex-shrink:0"><div style="font-size:19px;color:#333">Mary Uyor</div><div style="font-size:10px;color:${OR};font-weight:600"${at('rolelbl')}>${role}</div></div>` +
            card(K.kv('Mobile', '+2348123456789') + K.kv('Email', 'maryuyor@gmail.com') +
                `<div style="font-size:10.5px;color:#333">Permissions</div>` +
                grey(`What can <b style="color:${OR}">Mary Uyor</b> see? Tap below to control access to features like "Total Sales", "Total Inventory Value", "Profit", etc.`, { left: true, it: true, pad: 0, size: 7.5 }) +
                `<div>${K.btn('View/Set Permissions', { a: 'perms' })}</div>`) +
            card(label('Role', o.roleNote || 'Set a role that best fits this staff\'s duties') +
                K.drop({ circ: 'myStaff', circFill: true, val: role, a: 'role' }) +
                '<div style="height:1px;background:#ffe1cc;margin:3px 0"></div>' +
                label('Status', 'Inactive or blocked staff can\'t sign in to this store.') +
                K.drop({ circ: 'myStaff', circFill: true, val: o.status || 'Active', a: 'status' })) +
            K.toggle('Checkout staff', 'Completes sales that sales reps send to checkout over the store\'s Wi-Fi.', { a: 'checkout' }) +
            gap(4) + centre(K.btn('Save Changes', { icon: 'myStaff', kind: 'off', a: 'saveoff', style: o.changed ? 'display:none' : '' }) +
                K.btn('Save Changes', { icon: 'myStaff', a: 'save', style: o.changed ? '' : 'display:none' })) +
            centre(K.btn('Delete Staff', { kind: 'line', icon: 'trash', a: 'delete' })) + gap(10);
        return K.page({ left: 'back', scroll: 'dp', tight: true }, body);
    }

    // The Permissions page. open: the expanded section's rows
    const SECTIONS = [['Sales', 'sales', 3, 11], ['Products', 'products', 1, 8], ['Supply', 'newSupply', 0, 2], ['Expenses', 'allExpense', 0, 1],
        ['Customer', 'newCustomer', 1, 2], ['Stores/Warehouses', 'newSupply', 0, 3], ['Online Orders', 'products', 0, 6], ['General', 'newSupply', 0, 5], ['Export Records', 'exportRecords', 0, 6]];
    const SALES_PERMS = [['New Sale', true], ['Total Sales Amount', false], ['Total Profit', false], ['Profit on Each Sale', false], ['Sales Record', true],
        ['Discount on a Sale', true], ['Product Discounts', false], ['Owing Records', false]];
    function permRow(t, on, a) {
        return `<div style="display:flex;align-items:center;justify-content:space-between;padding:6px 0;border-top:1px solid #ffe1cc"${at(a)}${on ? ' class="fd-on"' : ''}>` +
            `<span style="font-size:10px;font-weight:600;color:${on ? OR : '#333'}"${at(a + 't')}>${t}</span><span class="fd-sw"></span></div>`;
    }
    function permSection([title, gl, n, of], open, changed) {
        if (changed) n += 1;
        const any = n > 0;
        const rows = open ? `<div style="margin-top:6px">${SALES_PERMS.map(([t, on], i) => permRow(t, on || (changed && i === 1), 'p' + i)).join('')}</div>` : '';
        return `<div style="background:#fff6f3;border:1px solid #ffe1cc;border-radius:10px;padding:7px 9px;flex-shrink:0"${at('sec-' + title.toLowerCase().replace(/[^a-z]+/g, ''))}>` +
            `<div style="display:flex;align-items:center;gap:5px"><span style="color:${any ? OR : '#9a9a9a'};display:flex">${gi(gl, 13)}</span>` +
            `<span style="font-size:11.5px;font-weight:600;color:${any ? OR : '#333'};flex:1">${title}</span>` +
            `<span style="background:${any ? OR : '#ffe1cc'};color:#fff;border-radius:20px;padding:1px 7px;font-size:8.5px;font-weight:600"${at(open ? 'badge' : '')}>${n}/${of}</span>` +
            `<span style="color:#333;display:flex">${ic(open ? 'down' : 'right', 13, 2.4)}</span></div>${rows}</div>`;
    }
    function permsPage(o = {}) {
        const body = `<div style="text-align:center;flex-shrink:0"><div style="font-size:16px;color:#333">Permissions</div><div style="font-size:10px;color:${OR};font-weight:600">Mary Uyor</div></div>` +
            K.sum('Here are a list of permissions category to assign to your staff as you see fit. Select a category to see the permissions within each section.', { a: '' }).replace('fd-sum"', 'fd-sum" style="font-size:7.5px;line-height:1.4;border:1px solid #ffe1cc"') +
            SECTIONS.map((s, i) => permSection(s, o.open && i === 0, o.changed && i === 0)).join('') +
            grey('Creating and deleting stores are for owners only, so they aren\'t listed here. To let this person create stores, the founding owner can make them an Owner and turn on Create Stores.', { size: 7.5 }) + gap(8);
        return K.page({ left: 'back', scroll: 'pp', tight: true }, body,
            K.btn('Update Staff Permissions', { icon: 'myStaff', kind: 'off', a: 'updoff', style: o.ready ? 'display:none' : '' }) +
            K.btn('Update Staff Permissions', { icon: 'myStaff', a: 'update', style: o.ready ? '' : 'display:none' }));
    }

    // "Confirm Staff Profile Update" PIN sheet
    const staffPin = (base) => K.sheet(base, box(K.h('Confirm Staff Profile Update', { big: true }) +
        K.lead(`Enter your 4-digit PIN to update <b class="fd-or">Mary Uyor</b>'s Profile`) + pinField() + gap(4) +
        choice('Cancel', 'Update Profile', { leftA: 'cancel', rightA: 'updprof' })), { top: true }) + K.np();

    D['staff-permissions'] = {
        title: 'Changing a staff member’s permissions, role or status',
        steps: [
            {
                cap: 'Open **Menu → Staff** and tap the person on **My Staff**.',
                s: staffPage(),
                acts: [['tap', 'st-mary']],
            },
            {
                cap: 'On their page, tap **View/Set Permissions**.',
                s: staffDetails(),
                acts: [['tap', 'perms']],
            },
            {
                cap: 'Permissions are grouped in sections, each showing how many are on. Tap a section to open it.',
                s: permsPage(),
                acts: [['tap', 'sec-sales']],
            },
            {
                cap: 'Switch each permission on or off (here **Total Sales Amount**), then tap **Update Staff Permissions**.',
                s: permsPage({ open: true }),
                enter: 'none',
                acts: [['tap', 'p1', { on: 'p1', text: [['p1t', `<span style="color:${OR}">Total Sales Amount</span>`], ['badge', '4/11']], hide: 'updoff', show: 'update' }], ['tap', 'update']],
            },
            {
                cap: 'Enter your 4-digit **PIN** and tap **Update Profile**.',
                s: staffPin(permsPage({ open: true, ready: true, changed: true })),
                enter: 'up',
                acts: [['type', 'pin', '••••'], ['tap', 'updprof']],
            },
            {
                cap: '**Staff Permissions Updated Successfully.** Tap **Continue**.',
                s: okSheet(permsPage({ open: true, ready: true, changed: true }), 'Staff Permissions Updated Successfully', { a: 'continue' }),
                enter: 'up',
                acts: [['tap', 'continue']],
            },
            {
                cap: 'Back on their page, pick a new **Role** or **Status**, then tap **Save Changes**. A new role resets their permissions to that role’s usual ones; **Inactive** or **Blocked** staff can’t sign in.',
                s: staffDetails() + `<div${at('ddw')}>${K.ddList(['Active', 'Inactive', 'Blocked'], { a: 'stt', top: 380, left: 60, on: 0 })}</div>`,
                enter: 'back',
                acts: [['tap', 'stt1', { hide: ['ddw', 'saveoff'], show: 'save', text: ['status', dv('Inactive')] }], ['scroll', 'dp', 110], ['tap', 'save']],
            },
            {
                cap: 'Enter your **PIN** and tap **Update Profile**.',
                s: staffPin(staffDetails({ status: 'Inactive', changed: true })),
                enter: 'up',
                acts: [['type', 'pin', '••••'], ['tap', 'updprof']],
            },
            {
                cap: '**Staff Profile Updated Successfully.**',
                s: K.ok('Staff Profile Updated Successfully'),
                enter: 'fade',
                acts: [],
            },
        ],
    };

    // ── Update Store ─────────────────────────────────────────────────────────
    // Icons.swap_horiz_rounded
    const SWAP = '<svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 8h15l-4-4M20 16H5l4 4"/></svg>';
    const ell = (t) => `<span style="display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">${t}</span>`;
    const tallIn = (icn, ph, val, a) => `<div class="fd-in fd-tall" style="height:52px;align-items:flex-start;padding-top:9px"${at(a)} data-fl="${ph}">` +
        (val ? `<span class="fd-fl">${ph}</span>` : '') + `<span style="color:${OR};display:flex">${ic(icn, 13)}</span>` +
        (val ? `<span class="fd-v">${val}</span>` : `<span class="fd-ph">${ph}</span>`) + '</div>';
    // o: { store, type, address, area (false = missing), changed, owner (founding owner: Transfer Ownership) }
    function updateStorePage(o = {}) {
        const store = o.store || MEGA[0];
        const drop = (glyph, ph, val, a) => K.drop({ circ: glyph, circFill: !!val, circA: a + 'c', ph, val, a });
        const logo = `<div style="display:flex;gap:10px;align-items:center;flex-shrink:0;padding:2px 0">` +
            `<span style="width:52px;height:52px;border-radius:10px;border:1px solid #ffe1cc;background:#fff6f3;display:flex;align-items:center;justify-content:center;color:#9a9a9a">${gi('myBranches', 20)}</span>` +
            `<div style="display:flex;flex-direction:column;gap:3px;align-items:flex-start"><b style="font-size:10px;color:#333;font-weight:600">Store logo</b>` +
            `<span style="font-size:7.5px;color:#9a9a9a">Printed at the top of A4 receipts (JPEG or PNG).</span>${K.btn('Upload logo', { kind: 'line', icon: 'upload', a: 'logo', style: 'height:22px;align-self:flex-start' })}</div></div>`;
        const body = K.input({ icon: 'myBranches', fl: 'Store/Business Name', ph: 'Store/Business Name', val: store, a: 'name' }) +
            K.drop({ circ: 'myBranches', circFill: true, val: ell(o.type || 'Computers, Phones, Electronics & Accessories'), a: 'type' }) +
            K.input({ icon: 'area', ph: 'Address', fl: 'Address', val: o.address, a: 'address' }) +
            K.input({ icon: 'receipts', ph: 'About Store', fl: 'About Store', a: 'about' }) + logo +
            `<div style="flex-shrink:0"><b style="font-size:10px;color:#333;font-weight:600">Receipt details</b>` +
            grey('Printed on this store\'s receipts. "Powered by ShopKite.com.ng" is always printed at the very bottom.', { left: true, pad: 0, size: 7.5 }) + '</div>' +
            tallIn('up', 'Receipt top', o.top, 'rtop') + grey('Contact information shown under the store name. One line per row.', { left: true, pad: 4, size: 7.5 }) +
            K.input({ icon: 'tag', ph: 'Tax number', fl: 'Tax number', a: 'tin' }) +
            tallIn('down', 'Receipt bottom', o.bottom, 'rbot') + grey('Notes shown above "Powered by ShopKite.com.ng". One line per row.', { left: true, pad: 4, size: 7.5 }) +
            centre(K.btn('Preview', { kind: 'line', icon: 'eye', a: 'preview' })) + divider() +
            drop('country', 'Country', 'Nigeria', 'country') + drop('stateProvince', 'State', 'Lagos', 'state') +
            drop('stateProvince', 'City', 'Ikeja', 'city') + drop('area', 'Area', o.area === false ? '' : (o.area || 'GRA'), 'area') + gap(8);
        return K.page({ left: 'back', title: 'Update Store', scroll: 'up', tight: true }, body,
            K.btn('Update Store', { icon: 'newStoreWarehouse', kind: 'off', a: 'updoff', style: o.changed ? 'display:none' : '' }) +
            K.btn('Update Store', { icon: 'newStoreWarehouse', a: 'update', style: o.changed ? '' : 'display:none' }) +
            (o.owner === false ? '' : K.btn('Transfer Ownership', { kind: 'line', a: 'transfer' }).replace('>Transfer', '>' + SWAP + 'Transfer')) +
            K.btn('Delete Store', { kind: 'line', icon: 'trash', a: 'delete' }));
    }
    const enableUpdate = { hide: 'updoff', show: 'update' };

    D['update-store'] = {
        title: 'Updating a store’s details',
        steps: [
            {
                cap: 'Open the **Menu**. Under **Stores/Warehouses/Staff**, tap **List of Stores/Warehouses**.',
                s: menuStores(),
                enter: 'up',
                acts: [['tap', 'mi-list-of-stores-warehouses']],
            },
            {
                cap: 'Tap **Edit** on the store you want to update.',
                s: storesPage(),
                acts: [['tap', 'sc-mega-stores-edit']],
            },
            {
                cap: 'Change what you need: the name, **Store Type**, **Address** or **About Store**.',
                s: updateStorePage(),
                acts: [['type', 'address', '12 Isaac John Street, GRA', enableUpdate]],
            },
            {
                cap: 'Tap **Upload logo** to add the store’s logo. It is printed at the top of A4 receipts.',
                acts: [['scroll', 'up', 120], ['tap', 'logo']],
            },
            {
                cap: 'Under **Receipt details**, add contact details for the top of receipts and notes for the bottom. Tap **Preview** to see how they print.',
                acts: [['scroll', 'up', 200], ['type', 'rtop', '0803 123 4567'], ['type', 'rbot', 'Thank you for shopping with us']],
            },
            {
                cap: 'Check the store’s location (**Country**, **State**, **City**, **Area**), then tap **Update Store**.',
                s: updateStorePage({ address: '12 Isaac John Street, GRA', top: '0803 123 4567', bottom: 'Thank you for shopping with us', changed: true }),
                enter: 'none',
                acts: [['scroll', 'up', 420], ['tap', 'update']],
            },
            {
                cap: '**Store/Warehouse Updated Successfully.**',
                s: K.ok('Store/Warehouse Updated Successfully'),
                enter: 'fade',
                acts: [],
            },
        ],
    };

    // ── Delete Store ─────────────────────────────────────────────────────────
    const WH_PAGE = (o = {}) => updateStorePage(Object.assign({ store: WH[0], type: 'Warehouse', area: 'Opebi' }, o));
    D['delete-store'] = {
        title: 'Deleting a store or warehouse',
        steps: [
            {
                cap: 'Open **Menu → List of Stores/Warehouses** and tap **Edit** on the store you want to delete.',
                s: storesPage(),
                acts: [['tap', 'sc-mega-stores-warehouse-edit']],
            },
            {
                cap: 'At the bottom of the **Update Store** page, tap **Delete Store**.',
                s: WH_PAGE(),
                acts: [['tap', 'delete']],
            },
            {
                cap: 'Read the warning: **Caution! You can’t undo this action.** Enter your **PIN** and tap **Confirm**.',
                s: K.sheet(WH_PAGE(), box(`<div style="display:flex;align-items:center;justify-content:center;gap:6px">${warnIcon(18)}${K.h('Confirm Delete', { big: true }).replace('padding:0 26px', '')}</div>` +
                    K.lead(`Enter your PIN to delete <b class="fd-or">${WH[0]}</b>`) + pinField() +
                    `<div style="display:flex;align-items:center;justify-content:center;gap:5px;color:#f5a623;font-size:9px;font-weight:600">${ic('warn', 13)}Caution! You can't undo this action</div>` + gap(4) +
                    choice('Dismiss', 'Confirm', { leftA: 'dismiss', rightA: 'confirm' })), { top: true }) + K.np(),
                enter: 'up',
                acts: [['type', 'pin', '••••'], ['tap', 'confirm']],
            },
            {
                cap: '**Store/Warehouse Deleted Successfully.** Only the founding owner, or an owner with the **Delete Store** permission, can do this.',
                s: K.ok('Store/Warehouse Deleted Successfully'),
                enter: 'fade',
                acts: [],
            },
        ],
    };

    // ── Transfer Ownership ───────────────────────────────────────────────────
    function transferPage(o = {}) {
        const point = (t) => `<div style="display:flex;gap:5px;font-size:8.5px;color:#444;line-height:1.4"><span style="color:${OR}">•</span><span>${t}</span></div>`;
        const body = `<div style="font-size:9px;color:#aaa;text-align:center;margin-top:-6px">${WH[0]}</div>` +
            `<div style="background:#fff6f3;border:1px solid #ffe1cc;border-radius:12px;padding:10px 12px;display:flex;flex-direction:column;gap:5px">` +
            `<div style="display:flex;align-items:center;gap:6px;font-size:11.5px;font-weight:600;color:#333"><span style="color:#e53935;display:flex">${ic('warn', 15)}</span>This can't be undone</div>` +
            point('The owner you choose becomes the store\'s main (founding) owner, with its subscription.') +
            point('Its products, suppliers, customers, payment methods, taxes and delivery records become theirs.') +
            point('Its syncs with your other stores stop, and product moves to or from them still waiting are rejected.') +
            point('You stay one of its owners until they remove you.') +
            point('A code is sent to your verified email to confirm; it expires after 30 minutes.') + '</div>' +
            '<div style="font-size:10px;font-weight:600;color:#333;margin-top:4px">Transfer to</div>' +
            `<div class="fd-row${o.picked ? ' fd-on' : ''}" style="justify-content:flex-start;gap:9px;background:#fff6f3;border:1.3px solid ${OR};border-radius:12px;padding:9px 12px"${at('owner')}>` +
            '<span class="fd-radio"></span><div style="display:flex;flex-direction:column;gap:1px"><b style="font-size:10.5px;color:#333;font-weight:600">Mosky Bambo</b><span style="font-size:7.5px;color:#9a9a9a">Owner · 2348098765432</span></div></div>';
        return K.page({ left: 'back', title: 'Transfer Ownership' }, body,
            `<div style="align-self:stretch;display:flex;flex-direction:column">${K.btn('Continue', { size: 'full', kind: 'off', a: 'contoff', style: o.picked ? 'display:none' : '' })}` +
            `${K.btn('Continue', { size: 'full', a: 'continue', style: o.picked ? '' : 'display:none' })}</div>`);
    }
    const transferSheet = (step) => K.sheet(transferPage({ picked: true }), box(warnIcon(24).replace('#f5a623', '#e53935') + K.h('Transfer Ownership', { big: true }) +
        (step === 'pin'
            ? K.lead(`<b class="fd-or">Mosky Bambo</b> will become the founding owner of <b class="fd-or">${WH[0]}</b>. Its products, suppliers, customers, payment methods, taxes and delivery records, and its subscription, become theirs, and its syncs and pending product moves with your other stores stop. You stay one of its owners until they remove you. Enter your PIN and we'll email you a code to confirm.`) +
                pinField({ focus: true }) + choice('Cancel', 'Send Code', { leftA: 'cancel', rightA: 'send' })
            : K.lead(`A transfer code has been sent to <b class="fd-or">jriebelle@gmail.com</b>. Enter it before 5:12 PM to make <b class="fd-or">Mosky Bambo</b> the owner of <b class="fd-or">${WH[0]}</b>. This can't be undone.`) +
                K.input({ icon: 'mail', ph: 'XXXX-XXXX-XXXX-XXXX', a: 'code', focus: true }) +
                `<div style="text-align:center;font-size:8px;font-weight:600;color:${OR}">Didn't get the code? Send a new one</div>` +
                choice('Cancel', 'Confirm Transfer', { leftA: 'cancel', rightA: 'confirm' }))), { top: true }) + (step === 'pin' ? K.np() : K.kb({ go: 'done' }));

    D['transfer-ownership'] = {
        title: 'Transferring a store to another owner',
        steps: [
            {
                cap: 'Open **Menu → List of Stores/Warehouses**, tap **Edit** on the store, then tap **Transfer Ownership**. Only the founding owner sees it.',
                s: WH_PAGE(),
                acts: [['tap', 'transfer']],
            },
            {
                cap: 'Read the warnings carefully: **This can’t be undone.**',
                s: transferPage(),
                acts: [['wait', 800]],
            },
            {
                cap: 'Under **Transfer to**, choose the owner and tap **Continue**. (Add the person as staff with the **Owner** role first if they aren’t listed.)',
                acts: [['tap', 'owner', { on: 'owner', hide: 'contoff', show: 'continue' }], ['tap', 'continue']],
            },
            {
                cap: 'Enter your **PIN** and tap **Send Code**.',
                s: transferSheet('pin'),
                enter: 'up',
                acts: [['type', 'pin', '••••'], ['tap', 'send']],
            },
            {
                cap: 'We email you a code. Enter it within 30 minutes and tap **Confirm Transfer**.',
                s: transferSheet('code'),
                enter: 'none',
                acts: [['type', 'code', 'K7QD-2M9X-4TPA-8WRC'], ['tap', 'confirm']],
            },
            {
                cap: '**Ownership transferred.** You stay one of the store’s owners until the new owner removes you.',
                s: popup(transferPage({ picked: true }), 'Ownership transferred', `${WH[0]} now belongs to Mosky Bambo. You remain one of its owners until they remove you.`,
                    single('Continue', 'okcont', { fill: true })),
                enter: 'up',
                acts: [['tap', 'okcont']],
            },
        ],
    };

    // ── Complete your stores' locations ──────────────────────────────────────
    D['store-locations'] = {
        title: 'Completing your stores’ locations',
        steps: [
            {
                cap: 'ShopKite now needs each store’s full location. If part is missing, a pop-up lists what’s still to add for each store. Tap **Update now**.',
                s: popup(sales(), 'Complete your store\'s location',
                    'ShopKite now needs each store\'s full location: country, state, city and area. The old app didn\'t ask for all of them.<br><br>Still to add:<br>• Mega Stores: area',
                    choice('Later', 'Update now', { leftA: 'later', rightA: 'now' })),
                enter: 'up',
                acts: [['tap', 'now']],
            },
            {
                cap: 'The store’s **Update Store** page opens. Scroll down to its location.',
                s: updateStorePage({ area: false }),
                acts: [['scroll', 'up', 420]],
            },
            {
                cap: 'Choose what’s missing, here the **Area**.',
                acts: [['tap', 'area', Object.assign({ on: 'areac', text: ['area', dv('GRA')] }, enableUpdate)]],
            },
            {
                cap: 'Tap **Update Store**.',
                acts: [['tap', 'update']],
            },
            {
                cap: '**Store/Warehouse Updated Successfully.** Do the same for any other store listed. If you tap **Later**, the reminder comes back.',
                s: K.ok('Store/Warehouse Updated Successfully'),
                enter: 'fade',
                acts: [],
            },
        ],
    };

    // ── Subscription ─────────────────────────────────────────────────────────
    const naira = (v) => `<span style="color:#9a9a9a">₦</span><b style="font-weight:700">${v}</b><span style="color:#9a9a9a">.00</span>`;
    // The "Subscription status" card. rows: [[label, value, {green}]]
    function statusCard(rows) {
        return `<div style="background:#fff6f3;border:1px solid #ffe1cc;border-radius:16px;padding:8px 12px 6px;flex-shrink:0">` +
            `<div style="font-size:13px;color:${OR};padding:4px 0 6px;border-bottom:1px solid #ffe1cc">Subscription status</div>` +
            rows.map(([l, v, o = {}]) => `<div style="display:flex;justify-content:space-between;gap:10px;padding:6px 0;font-size:10px;color:#333"><span>${l}</span>` +
                `<span style="text-align:right;${o.green ? 'color:#1f9d55;font-weight:700' : ''}"${at(o.a)}>${v}</span></div>`).join('') + '</div>';
    }
    const ACTIVE = (expiry, extra) => statusCard([['Status', 'Active', { green: true }], ['Plan', 'Monthly'], ['Expiry date', expiry]].concat(extra || []));
    // "3 of your stores need renewing"
    const renewAllCard = () => `<div style="background:#fff6f3;border:1.2px solid ${OR};border-radius:16px;padding:10px 12px;display:flex;flex-direction:column;align-items:center;gap:4px;flex-shrink:0">` +
        '<b style="font-size:11.5px;color:#333;font-weight:700">3 of your stores need renewing</b>' +
        `<span style="font-size:7.5px;color:#9a9a9a">${MEGA[0]}, ${MOSKY[0]}, ${WH[0]}.</span>` +
        K.btn('Renew 3 stores in one payment', { a: 'renewall', style: 'margin-top:4px' }) + '</div>';
    // Monthly | Annual and the order summary
    function orderSummary() {
        const line = (l, v, o = {}) => `<div style="display:flex;justify-content:space-between;align-items:center;padding:7px ${o.pill ? 10 : 0}px;font-size:10px;color:${o.pill ? OR : '#333'};${o.pill ? 'background:#fff;border-radius:999px;margin:2px -4px 0' : 'border-bottom:1px solid #ffe1cc'}"><span>${l}</span><span>${v}</span></div>`;
        return `<div class="fd-tabs" style="flex-shrink:0">` +
            `<span class="fd-on" style="background:${OR};color:#fff;border-radius:999px;height:26px;font-size:9.5px"${at('pt0')}>Monthly</span><span style="color:#aaa;font-size:9.5px"${at('pt1')}>Annual</span></div>` +
            `<div style="background:#fff6f3;border:1px solid #ffe1cc;border-radius:16px;padding:8px 12px;flex-shrink:0">` +
            `<div style="font-size:12px;color:${OR};padding:2px 0 6px;border-bottom:1px solid #ffe1cc">Monthly Order Summary</div>` +
            line('Subscription fee', naira('5,000')) + line('Transaction fee', naira('0')) + line('Total', naira('5,000'), { pill: true }) + '</div>' +
            grey('The monthly fee covers 30 days and already includes transaction costs and VAT.', { size: 7.5 });
    }
    // The Renew Subscription page. o: { all: true (renew-all card), scroll }
    function renewPage(o = {}) {
        const body = ACTIVE('09 Dec 2026 (2 days left)') + (o.all ? renewAllCard() : '') + orderSummary() +
            centre(K.btn('Make Payment', { a: 'pay' })) +
            centre(K.btn('Transfer Subscription', { kind: 'line', a: 'tsub' }).replace('>Transfer', '>' + SWAP + 'Transfer')) +
            centre(K.btn('Switch Plan', { kind: 'line', a: 'switchplan' })) + gap(10);
        return K.page({ left: 'back', scroll: 'rp', tight: true }, body);
    }

    // Make Payment (the subscription checkout). stores: [[name, where, ends, {on, expired, plan}]]
    function checkoutPage(o = {}) {
        const stores = o.stores || [[MEGA[0], MEGA[1], 'Ends 9 Dec 2026 (2 days left)', { on: true }]];
        const card = ([n, w, e, s = {}], i) => `<div class="fd-row${s.on ? ' fd-on' : ''}" style="background:#fff6f3;border:1px solid #ffe1cc;border-radius:22px;padding:8px 10px;gap:8px;justify-content:flex-start;align-items:center"${at('ck' + i)}>` +
            `<span class="fd-box">${ic('check', 9, 3)}</span><div style="flex:1;display:flex;flex-direction:column;gap:1px;min-width:0"><span style="font-size:10.5px;color:#333">${n}</span>` +
            `<span style="font-size:7.5px;color:#9a9a9a">${w}</span><span style="font-size:7.5px;color:${s.expired ? '#e53935' : '#9a9a9a'}">${e}</span></div>` +
            `<span style="display:flex;align-items:center;gap:2px;border:1.1px solid ${OR};border-radius:20px;padding:4px 6px 4px 9px;font-size:8.5px;color:#333;background:#fff"${at('plan' + i)}><span${at('planv' + i)}>${s.plan || 'Monthly'}</span><span style="color:${OR};display:flex">${ic('down', 10, 2.6)}</span></span></div>`;
        const sum = `<div style="background:#fff6f3;border:1.2px solid ${OR};border-radius:18px;padding:10px 14px;display:flex;flex-direction:column;gap:2px;flex-shrink:0"${at('sum')}>` +
            '<b style="text-align:center;font-size:12px;color:#333;font-weight:700;margin-bottom:4px">Order Summary</b>' + (o.sum || summaryLines([['Monthly × 1 store', '₦5,000']], '₦5,000')) + '</div>';
        return K.page({ left: 'back', title: 'Make Payment', sub: '<span style="display:block;padding:0 18px;line-height:1.4">Pick the stores to pay for and a plan for each. A renewal starts when the current subscription ends; a store that has lapsed starts today.</span>' },
            stores.map(card).join('') + gap(6) + sum, `<div style="align-self:stretch;display:flex;flex-direction:column">${K.btn('Complete', { size: 'full', a: 'complete' })}</div>`);
    }
    function summaryLines(lines, total) {
        const l = (a, b, bold) => `<div style="display:flex;justify-content:space-between;font-size:9.5px;color:#333;padding:4px 0;${bold ? 'font-weight:700' : ''}"><span>${a}</span><span>${b}</span></div>`;
        return lines.map(([a, b]) => l(a, b)).join('') + '<div style="height:1px;background:#ffe1cc;margin:3px 0"></div>' + l('Total', total, true);
    }

    D['renew'] = {
        title: 'Renewing your subscription',
        steps: [
            {
                cap: 'Open the **Menu**. Near the top it counts down to the end of your subscription. Tap **Renew Subscription**.',
                s: K.menu(sales(), { renew: 'open', days: '2 days' }),
                enter: 'up',
                acts: [['tap', 'm-renew']],
            },
            {
                cap: 'You see the store’s **Subscription status**: Active, the **Plan** and the **Expiry date** with the days left.',
                s: renewPage(),
                acts: [['wait', 900]],
            },
            {
                cap: 'Choose **Monthly** or **Annual**, check the **Order Summary** and tap **Make Payment**.',
                acts: [['tap', 'pt0'], ['scroll', 'rp', 110], ['tap', 'pay']],
            },
            {
                cap: 'On **Make Payment**, your store is ticked with its plan. Tap **Complete**.',
                s: checkoutPage(),
                acts: [['tap', 'complete']],
            },
            {
                cap: 'Confirm with your Apple ID (iPhone and iPad), or pay on the Paystack page and come back to the app (Android).',
                s: hold(checkoutPage()),
                enter: 'fade',
                acts: [['wait', 900]],
            },
            {
                cap: '**Subscription paid.** The renewal starts when the current subscription ends, so you don’t lose any days.',
                s: popup(checkoutPage(), 'Subscription paid', 'Thank you. Your store is subscribed.', single('Close', 'close')),
                enter: 'up',
                acts: [['tap', 'close']],
            },
            {
                cap: 'Back on the subscription page, **Renewed** shows the plan that’s lined up.',
                s: K.page({ left: 'back', tight: true, mid: true }, ACTIVE('09 Dec 2026 (2 days left)', [['Renewed', 'Monthly from 09 Dec 2026 to 08 Jan 2027', { green: true }]])),
                enter: 'back',
                acts: [],
            },
        ],
    };

    const DUE3 = [[MEGA[0], MEGA[1], 'Ends 9 Dec 2026 (2 days left)', { on: true }], [MOSKY[0], MOSKY[1], 'Ends 11 Dec 2026 (4 days left)', {}],
        [WH[0], WH[1], 'Expired 5 Dec 2026', { expired: true }]];
    D['renew-all'] = {
        title: 'Renewing several stores in one payment',
        steps: [
            {
                cap: 'Open **Menu → Renew Subscription**. When more than one of your stores is due, a card says **3 of your stores need renewing**. Tap **Renew 3 stores in one payment**.',
                s: renewPage({ all: true }),
                acts: [['tap', 'renewall']],
            },
            {
                cap: 'The **Make Payment** page lists your stores that are due or have lapsed. Tick the ones to pay for.',
                s: checkoutPage({ stores: DUE3 }),
                acts: [['tap', 'ck1', { on: 'ck1', text: ['sum', '<b style="text-align:center;font-size:12px;color:#333;font-weight:700;margin-bottom:4px">Order Summary</b>' + summaryLines([['Monthly × 2 stores', '₦10,000']], '₦10,000')] }],
                    ['tap', 'ck2', { on: 'ck2', text: ['sum', '<b style="text-align:center;font-size:12px;color:#333;font-weight:700;margin-bottom:4px">Order Summary</b>' + summaryLines([['Monthly × 3 stores', '₦15,000']], '₦15,000')] }]],
            },
            {
                cap: 'Choose a plan for each store, **Monthly** or **Annual**. The **Order Summary** adds them up.',
                acts: [['tap', 'plan2', { text: [['planv2', 'Annual'], ['sum', '<b style="text-align:center;font-size:12px;color:#333;font-weight:700;margin-bottom:4px">Order Summary</b>' + summaryLines([['Monthly × 2 stores', '₦10,000'], ['Annual × 1 store', '₦45,000']], '₦55,000')]] }]],
            },
            {
                cap: 'Tap **Complete**, then pay: with your Apple ID (iPhone and iPad) or on the Paystack page (Android).',
                acts: [['tap', 'complete']],
            },
            {
                cap: 'ShopKite confirms the payment.',
                s: hold(checkoutPage({ stores: DUE3.map(([n, w, e, s], i) => [n, w, e, Object.assign({}, s, { on: true, plan: i === 2 ? 'Annual' : 'Monthly' })]),
                    sum: summaryLines([['Monthly × 2 stores', '₦10,000'], ['Annual × 1 store', '₦45,000']], '₦55,000') })),
                enter: 'none',
                acts: [['wait', 900]],
            },
            {
                cap: '**Subscriptions paid.** A renewal starts when the current subscription ends; a store that had lapsed starts today.',
                s: popup(checkoutPage({ stores: DUE3.map(([n, w, e, s], i) => [n, w, e, Object.assign({}, s, { on: true, plan: i === 2 ? 'Annual' : 'Monthly' })]),
                    sum: summaryLines([['Monthly × 2 stores', '₦10,000'], ['Annual × 1 store', '₦45,000']], '₦55,000') }), 'Subscriptions paid', 'Thank you. 3 stores are subscribed.', single('Close', 'close')),
                enter: 'up',
                acts: [['tap', 'close']],
            },
        ],
    };

    // ── Transfer Subscription ────────────────────────────────────────────────
    const notDuePage = () => K.page({ left: 'back', tight: true, mid: true },
        ACTIVE('02 Jan 2027 (26 days left)') + grey('You can renew from 7 days before your subscription ends.', { size: 8.5 }) + gap(4) +
        centre(K.btn('Transfer Subscription', { kind: 'line', a: 'tsub' }).replace('>Transfer', '>' + SWAP + 'Transfer')));
    const tsubSheet = (picked) => K.sheet(notDuePage(), box(K.h('Transfer Subscription', { big: true }) +
        K.lead('Move the rest of Mega Stores\' monthly subscription (until 2 Jan 2027) to another of your stores. Mega Stores will then need a new subscription. A subscription can be moved only once.') +
        '<b style="font-size:10px;color:#333;font-weight:600">Move it to</b>' +
        `<div class="fd-row${picked ? ' fd-on' : ''}" style="justify-content:flex-start;gap:9px;background:#fff;border:${picked ? '1.6px solid ' + OR : '1px solid #ffe1cc'};border-radius:12px;padding:9px 12px"${at('to')}>` +
        `<span class="fd-radio"></span><b style="font-size:10.5px;color:#333;font-weight:600">${WH[0]}</b></div>` + gap(4) +
        `<div class="fd-two">${K.btn('Cancel', { kind: 'line', a: 'cancel' })}${K.btn('Transfer', { kind: picked ? 'fill' : 'off', a: 'transfer' })}</div>`));

    D['transfer-subscription'] = {
        title: 'Moving a subscription to another store',
        steps: [
            {
                cap: 'Open **Menu → View Subscription** (it says **Renew Subscription** when renewal is due). Tap **Transfer Subscription**.',
                s: notDuePage(),
                acts: [['tap', 'tsub']],
            },
            {
                cap: 'Under **Move it to**, choose the store to take the rest of this subscription. Only your stores without a subscription are listed.',
                s: tsubSheet(false),
                enter: 'up',
                acts: [['tap', 'to', { on: 'to' }]],
            },
            {
                cap: 'Tap **Transfer**.',
                s: tsubSheet(true),
                enter: 'none',
                acts: [['tap', 'transfer']],
            },
            {
                cap: 'Read the warning: this can’t be undone, and the subscription can’t be moved again. Tap **Transfer**.',
                s: sheet2(tsubSheet(true), box(K.h('Transfer the subscription?', { big: true }) +
                    K.lead(`The rest of Mega Stores' monthly subscription until 2 Jan 2027 moves to ${WH[0]}. Mega Stores will then need a new subscription. This can't be undone, and the subscription can't be moved again.`) + gap(6) +
                    choice('Cancel', 'Transfer', { leftA: 'no', rightA: 'yes' }) + gap(4))),
                enter: 'up',
                acts: [['tap', 'yes']],
            },
            {
                cap: '**Subscription transferred.** The store you moved it from now needs a new subscription.',
                s: popup(notDuePage(), 'Subscription transferred', 'The subscription has been moved. This store now needs a new subscription to keep being used.', single('Continue', 'okcont', { fill: true })),
                enter: 'up',
                acts: [['tap', 'okcont']],
            },
        ],
    };

    // ── Removed as staff ─────────────────────────────────────────────────────
    D['removed'] = {
        title: 'When you are removed from a store',
        steps: [
            {
                cap: 'If an owner removes you while you’re using the app, **You were removed as staff** names the store. If you’re in another store too, tap **Continue** to open it.',
                s: popup(sales(), 'You were removed as staff', 'You are no longer staff of Mosky Stores. Opening Mega Stores.', single('Continue', 'cont')),
                enter: 'up',
                acts: [['tap', 'cont']],
            },
            {
                cap: 'ShopKite sets up the other store…',
                s: settingUp('Mega Stores', 1, 'Loading your inventory', 48),
                enter: 'fade',
                acts: [['wait', 700]],
            },
            {
                cap: '…and you carry on selling there. If it was your only store, you are signed out instead: sign in again to set up your own business, or ask a store owner to add you back.',
                s: sales(),
                enter: 'fade',
                acts: [],
            },
        ],
    };

    // ── end of walkthroughs ──
})();
