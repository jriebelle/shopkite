/*
 * FAQ walkthroughs: short animated "videos" of ShopKite Merchant flows, drawn with
 * HTML and CSS (styles in public/css/faq-demos.css).
 *
 * A placeholder <div class="faq-demo" data-demo="name"> in an answer becomes a player:
 * a phone showing recreated app screens, a finger that taps and types, and a caption
 * for each step. It plays when the play button on the phone is tapped, stops at the end,
 * pauses when scrolled out of view, and can be stepped through by hand.
 *
 * The walkthroughs live in public/js/faq-demos/*.js. Each adds entries to
 * window.FAQ_DEMOS using the screen kit exposed as window.FAQ_DEMO_KIT ({ K, g, ic, money }):
 *
 *   FAQ_DEMOS['name'] = { title: 'Making a sale', steps: [
 *     { cap: 'Caption, **bold** allowed',
 *       s: '<screen html>',            // the screen for this step; leave it out to stay on the last one
 *       enter: 'push' | 'back' | 'up' | 'fade' | 'none',   // how the screen arrives (default push)
 *       acts: [ ['tap', 'name', fx], ['type', 'name', 'text', fx], ['scroll', 'name', px], ['wait', ms],
 *               ['set', fx] (changes the screen without a tap, e.g. a progress bar or an answer arriving) ] } ] }
 *
 * Elements are found by data-a="name" in the screen html (every kit builder takes an `a` option).
 * fx (what a tap changes): { on: 'name' | [...], off: ..., show: ..., hide: ..., text: ['name', 'html'] | [[...], ...] }
 *   val: ['name', 'text'] fills a field like typing does (keeps its floating label).
 *   show resets display to '' (the element's stylesheet display), so give hidden flex items a plain wrapper.
 *   on/off add or remove the "selected" look (fd-on): tabs, radios, checkboxes, switches, list rows.
 */
(function () {
    'use strict';

    // Where the site lives (it may be served from a folder, e.g. example.com/shopkite/):
    // worked out from this script's own address, so image paths work anywhere.
    const BASE = (() => {
        const src = document.currentScript && document.currentScript.src;
        const m = src && src.match(/^(.*\/)js\/faq-demos\.js/);
        return m ? m[1] : '/';
    })();
    // Screens are written with root paths (/img/…); this points them at BASE
    const fixPaths = (html) => BASE === '/' ? html : html.replace(/(["'(])\/img\//g, `$1${BASE}img/`);
    const LOGO = BASE + 'img/favicon.png';
    // The app's success animation (shopkite_load_animation.riv, "Complete Check Dark"), as a GIF
    const TICK = BASE + 'img/faq/demo/success-check.gif';
    const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // ── The app's icon font (assets/fonts/shopkite-icons-52-v1.ttf) ────────────
    const GLYPHS = 'newSupply owingRecord insights mobile deliveryStatus listOfStoreWarehouse allExpense ownership area stateProvince country email menuIcon aboutShopkite getStarted faqs chatSupport newExpense selectBank paymentMethod scanBarcode exportRecords deliveryAgents deliveryRates authPin profile listOfCustomers listOfSuppliers receipts birthdays resetQuantity download newSale sales salesRecord expiringProducts newSupplier newStoreWarehouse manageBranches myBranches newCustomer settings supplyRecords notifications myStaff signUp signIn signOut productList searchProduct moveProducts products'.split(' ');

    /** g('newSale') → the app's own icon. Optional size in px. */
    function g(name, size) {
        const k = GLYPHS.indexOf(name);
        if (k < 0) return '';
        return `<i class="fd-g" aria-hidden="true"${size ? ` style="font-size:${size}px"` : ''}>&#x${(0xe900 + k).toString(16)};</i>`;
    }

    // ── Line icons (things the icon font doesn't have) ─────────────────────────
    const I = {
        back: '<polyline points="15 18 9 12 15 6"/>',
        arrowL: '<line x1="19" y1="12" x2="5" y2="12"/><polyline points="11 6 5 12 11 18"/>',
        right: '<polyline points="9 6 15 12 9 18"/>',
        down: '<polyline points="6 9 12 15 18 9"/>',
        up: '<polyline points="6 15 12 9 18 15"/>',
        search: '<circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.5" y2="16.5"/>',
        plus: '<line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>',
        minus: '<line x1="5" y1="12" x2="19" y2="12"/>',
        check: '<polyline points="5 12.5 10 17 19 7"/>',
        x: '<line x1="6" y1="6" x2="18" y2="18"/><line x1="18" y1="6" x2="6" y2="18"/>',
        cal: '<rect x="4" y="5" width="16" height="15" rx="2"/><line x1="4" y1="10" x2="20" y2="10"/><line x1="9" y1="3" x2="9" y2="7"/><line x1="15" y1="3" x2="15" y2="7"/>',
        clock: '<circle cx="12" cy="12" r="8.5"/><polyline points="12 7.5 12 12 15 14"/>',
        eyeOff: '<path d="M3 3l18 18"/><path d="M10.6 6.1A9.7 9.7 0 0 1 12 6c5 0 8.5 4.5 9.5 6-.5.8-1.6 2.3-3.2 3.6M6.3 7.6C4.5 8.9 3.2 10.7 2.5 12c1 1.5 4.5 6 9.5 6 1.5 0 2.9-.4 4.1-1"/><path d="M9.9 10a3 3 0 0 0 4.1 4.1"/>',
        print: '<path d="M7 9V4h10v5"/><rect x="4" y="9" width="16" height="8" rx="2"/><rect x="7" y="14" width="10" height="6"/>',
        share: '<circle cx="18" cy="5" r="2.5"/><circle cx="6" cy="12" r="2.5"/><circle cx="18" cy="19" r="2.5"/><line x1="8.2" y1="10.8" x2="15.8" y2="6.2"/><line x1="8.2" y1="13.2" x2="15.8" y2="17.8"/>',
        bt: '<polyline points="7 7 17 17 12 21 12 3 17 7 7 17"/>',
        wifi: '<path d="M2.5 9a14 14 0 0 1 19 0M5.5 12.5a9.5 9.5 0 0 1 13 0M8.5 16a5 5 0 0 1 7 0"/><circle cx="12" cy="19" r="0.6" fill="currentColor"/>',
        trash: '<polyline points="4 7 20 7"/><path d="M6 7l1 13h10l1-13M9 7V4h6v3"/>',
        pencil: '<path d="M4 20h4L19 9l-4-4L4 16z"/>',
        copy: '<rect x="8" y="8" width="12" height="12" rx="2"/><path d="M16 8V5a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h3"/>',
        pause: '<rect x="6.5" y="5" width="3.5" height="14" rx="1"/><rect x="14" y="5" width="3.5" height="14" rx="1"/>',
        play: '<path d="M7 4.5v15l12.5-7.5z" fill="currentColor" stroke="none"/>',
        prev: '<polyline points="15 18 9 12 15 6"/>',
        next: '<polyline points="9 18 15 12 9 6"/>',
        replay: '<path d="M4 12a8 8 0 1 0 2.4-5.7"/><polyline points="4 4 4 9 9 9"/>',
        hourglass: '<path d="M7 3h10M7 21h10M8 3c0 5 8 5 8 9s-8 4-8 9M16 3c0 5-8 5-8 9"/>',
        percent: '<line x1="19" y1="5" x2="5" y2="19"/><circle cx="7" cy="7" r="2.3"/><circle cx="17" cy="17" r="2.3"/>',
        tag: '<path d="M3 12V4h8l10 10-8 8z"/><circle cx="7.5" cy="7.5" r="1.3"/>',
        camera: '<path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13" r="3.5"/>',
        image: '<rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="10" r="1.8"/><path d="M21 16l-5-5-8 8"/>',
        warn: '<path d="M12 3l10 18H2z"/><line x1="12" y1="10" x2="12" y2="14"/><circle cx="12" cy="17.3" r="0.6" fill="currentColor"/>',
        info: '<circle cx="12" cy="12" r="9"/><line x1="12" y1="11" x2="12" y2="16"/><circle cx="12" cy="8" r="0.6" fill="currentColor"/>',
        filter: '<line x1="4" y1="7" x2="20" y2="7"/><line x1="7" y1="12" x2="17" y2="12"/><line x1="10" y1="17" x2="14" y2="17"/>',
        sliders: '<line x1="4" y1="8" x2="20" y2="8"/><line x1="4" y1="16" x2="20" y2="16"/><circle cx="9" cy="8" r="2" fill="#fff"/><circle cx="15" cy="16" r="2" fill="#fff"/>',
        user: '<circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/>',
        mail: '<rect x="3" y="5" width="18" height="14" rx="2"/><polyline points="3 7 12 13 21 7"/>',
        phone: '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
        chat: '<path d="M4 18.5 5.2 15A8 8 0 1 1 8.8 18.6z"/>',
        whatsapp: '<path d="M4 20l1.3-3.8A8 8 0 1 1 8 19z"/><path d="M9 9.5c.3 2 1.8 3.6 3.6 4.4l1.2-1 1.7.8-.3 1.3c-3 .4-6.6-2.9-6.6-6l1.2-.4.8 1.6z"/>',
        sms: '<rect x="3" y="5" width="18" height="12" rx="2"/><path d="M8 17v3l4-3"/>',
        link: '<path d="M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1 1"/><path d="M14 10a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1-1"/>',
        upload: '<path d="M12 16V4M7 9l5-5 5 5"/><path d="M4 16v4h16v-4"/>',
        eye: '<path d="M2.5 12C4 9 7.5 6 12 6s8 3 9.5 6c-1.5 3-5 6-9.5 6s-8-3-9.5-6z"/><circle cx="12" cy="12" r="3"/>',
        box: '<path d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5z"/><polyline points="3 7.5 12 12 21 7.5"/><line x1="12" y1="12" x2="12" y2="21"/>',
        archive: '<rect x="3" y="4" width="18" height="5" rx="1"/><path d="M5 9v11h14V9"/><line x1="10" y1="13" x2="14" y2="13"/>',
        sparkle: '<path d="M12 3v5M12 16v5M3 12h5M16 12h5M6 6l3 3M15 15l3 3M18 6l-3 3M9 15l-3 3"/>',
        dollarOff: '<path d="M12 3v18M16 7.5c-.6-1.4-2.1-2.5-4-2.5-2.2 0-4 1.3-4 3.2 0 4.3 8 2.5 8 7 0 1.9-1.8 3.3-4 3.3-2 0-3.6-1-4.2-2.5"/><line x1="4" y1="4" x2="20" y2="20"/>',
        swap: '<path d="M4 8h15l-4-4M20 16H5l4 4"/>',
        flash: '<path d="M13 3 5 14h6l-1 7 8-11h-6z"/>',
        gender: '<circle cx="12" cy="11" r="4"/><path d="M15 8l5-5M16.5 3H20v3.5"/><path d="M9 8L4 3M4 6.5V3h3.5M5.5 7.5l2-2"/><path d="M12 15v6M9.5 18.5h5"/>',
    };

    /** ic('right', 12) → a line icon from the list above. */
    function ic(name, size, sw) {
        const s = size || 14;
        return `<svg width="${s}" height="${s}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="${sw || 2}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${I[name] || ''}</svg>`;
    }

    // An icon given as a glyph name or a line-icon name
    function icon(name, size) {
        if (!name) return '';
        if (GLYPHS.includes(name)) return g(name, size);
        return ic(name, size);
    }

    function esc(t) {
        return String(t).replace(/[&<>"]/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));
    }

    // Captions: **bold**, everything else escaped
    function md(t) {
        return esc(t).replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
    }

    const at = (a) => (a ? ` data-a="${a}"` : '');

    /** money('₦18,000.00') → ₦18,000 with the .00 small and grey, as the app shows amounts. */
    function money(v) {
        const m = String(v).match(/^(.*?)(\.\d\d)$/);
        return m ? `<span class="fd-money">${m[1]}<small>${m[2]}</small></span>` : String(v);
    }

    // ── Screen kit ─────────────────────────────────────────────────────────────
    // Builders return HTML strings. Every builder takes `a` (a data-a name) where it makes sense.
    const MENU_SECTIONS = [
        // [title, glyph, [[item, glyph], ...], fixed (always open, peach header)]
        ['Sales', 'sales', [['New Sale', 'newSale'], ['Sales Record', 'salesRecord'], ['Owing Records', 'owingRecord'], ['Pending Sales', 'hourglass']], true],
        ['Product', 'products', [['Add or Search Product', 'searchProduct'], ['Product List', 'productList'], ['Move Products', 'moveProducts']], true],
        ['Supply', 'newSupply', [['New Supply', 'newSupply'], ['Supply Records', 'supplyRecords'], ['New Supplier', 'newSupplier'], ['List of Suppliers', 'listOfSuppliers']]],
        ['Expenses', 'allExpense', [['New Expense', 'newExpense'], ['All Expenses', 'allExpense']]],
        ['Customer', 'newCustomer', [['New Customer', 'newCustomer'], ['List of Customers', 'listOfCustomers'], ['Birthdays', 'birthdays']]],
        ['Online Orders', 'deliveryStatus', [['Delivery Agents', 'deliveryAgents'], ['Delivery Rates', 'deliveryRates'], ['Orders', 'deliveryStatus']]],
        ['Stores/Warehouses/Staff', 'listOfStoreWarehouse', [['New Store/Warehouse', 'newStoreWarehouse'], ['List of Stores/Warehouses', 'manageBranches'], ['Staff', 'myStaff']]],
        ['General', 'settings', [['App Settings', 'settings'], ['Notifications', 'notifications'], ['Export Records', 'exportRecords'], ['Reset Quantity', 'resetQuantity'], ['Payment Methods', 'paymentMethod'], ['Taxes', 'percent']]],
        ['Customer Support', 'chatSupport', [['Chat with us', 'chatSupport'], ['FAQs', 'faqs'], ['About ShopKite', 'aboutShopkite']]],
    ];

    const slug = (t) => t.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');

    const K = {
        /** Header. o.left: 'help' (default) | 'back' | 'none'; o.menu: false hides Menu; o.a = name for Back/Help. */
        top(o = {}) {
            const left = o.left || 'help';
            const l = left === 'none' ? '<span class="fd-nav"></span>'
                : left === 'back' ? `<span class="fd-nav"${at(o.a || 'back')}>${ic('back', 17, 2.6)}<span>Back</span></span>`
                    : `<span class="fd-nav"${at(o.a || 'help')}>${g('faqs')}<span>Help</span></span>`;
            const r = o.menu === false ? '<span class="fd-nav"></span>'
                : `<span class="fd-nav"${at(o.menuA || 'menu')}>${g('menuIcon')}<span>Menu</span></span>`;
            return `<div class="fd-top">${l}<img class="fd-logo${o.greyLogo ? ' fd-grey' : ''}" src="${LOGO}" alt="">${r}</div>`;
        },

        /** Big light page title, optional subtitle (<b> in it is orange). */
        title(t, sub) {
            return (t ? `<div class="fd-t1">${t}</div>` : '') + (sub ? `<div class="fd-t2">${sub}</div>` : '');
        },

        /**
         * A whole page: header, title, body, footer.
         * o: { left, menu, title, sub, scroll: 'name' (body scrolls with ['scroll', name, px]), mid: true (centre the body), tight, cls }
         */
        page(o, body, foot) {
            const inner = o.scroll ? `<div class="fd-scroll"${at(o.scroll)}>${body}</div>` : body;
            return K.top(o) + K.title(o.title, o.sub) +
                `<div class="fd-pg${o.mid ? ' fd-mid' : ''}${o.tight ? ' fd-tight' : ''}${o.cls ? ' ' + o.cls : ''}">${inner}</div>` +
                (foot ? `<div class="fd-foot">${foot}</div>` : '');
        },

        /**
         * A text field (white pill). o: { icon (glyph or line icon), ph, val, fl (label shown on the border when filled; flShow shows it anyway),
         * a, focus, end: 'down' | 'eye' | html, tall, big, center, cls, style }
         * Typing into it (['type', a, 'text']) fills it; give fl so the label appears like in the app.
         */
        input(o = {}) {
            const end = o.end === 'down' ? ic('down', 13) : o.end === 'eye' ? ic('eyeOff', 13) : (o.end || '');
            const cls = ['fd-in', o.focus ? 'fd-focus' : '', o.tall ? 'fd-tall' : '', o.big ? 'fd-big' : '', o.center ? 'fd-center' : '', o.cls || ''].filter(Boolean).join(' ');
            return `<div class="${cls}"${at(o.a)}${o.fl ? ` data-fl="${esc(o.fl)}"` : ''}${o.style ? ` style="${o.style}"` : ''}>` +
                (o.fl && (o.val || o.flShow) ? `<span class="fd-fl">${o.fl}</span>` : '') +
                (o.icon ? icon(o.icon, 13) : '') +
                (o.val ? `<span class="fd-v">${o.val}</span>` : `<span class="fd-ph">${o.ph || ''}</span>`) +
                (end ? `<span class="fd-end">${end}</span>` : '') + '</div>';
        },

        /** A dropdown: a field with a chevron. o.circ = glyph for the round button in front of it (o.circFill for orange). */
        drop(o = {}) {
            const field = K.input(Object.assign({}, o, { end: 'down', a: o.a, circ: undefined }));
            if (!o.circ) return field;
            return `<div class="fd-cr"><span class="fd-circ${o.circFill ? ' fd-fill' : ''}"${at(o.circA)}>${icon(o.circ, 14)}</span>${field}</div>`;
        },

        /** The "+234 ▾" country-code pill that sits in front of phone fields. */
        dial(code, o = {}) {
            return `<span class="fd-in fd-narrow" style="flex:0 0 auto;padding:0 9px;gap:3px;font-size:9.5px${o.style ? ';' + o.style : ''}"${at(o.a)}>${code || '+234'}${ic('down', 10, 2.6)}</span>`;
        },

        /** The round orange-outlined icon button. */
        circ(glyph, o = {}) {
            return `<span class="fd-circ${o.fill ? ' fd-fill' : ''}"${at(o.a)}>${icon(glyph, 14)}</span>`;
        },

        /**
         * Quantity / price stepper in a peach card.
         * o: { label, val, a (the value), minus: true for an orange − (false = grey), minusA, plusA, note, noteA, bare,
         *      stpA (a name for the whole stepper: tap fx {on: stpA} turns a grey − orange) }
         */
        stepper(o = {}) {
            return `<div class="fd-stp${o.bare ? ' fd-bare' : ''}"${at(o.stpA)}>` +
                (o.label ? `<span class="fd-stp-l">${o.label}</span>` : '') +
                `<div class="fd-stp-r"><span class="fd-rb${o.minus ? '' : ' fd-dis'}"${at(o.minusA)}>${ic('minus', 13, 2.6)}</span>` +
                `<span class="fd-qv"${at(o.a)}><span class="fd-v">${o.val === undefined ? '0' : o.val}</span></span>` +
                `<span class="fd-rb"${at(o.plusA)}>${ic('plus', 13, 2.6)}</span></div>` +
                (o.note !== undefined ? `<span class="fd-stp-n"${at(o.noteA)}>${o.note}</span>` : '') + '</div>';
        },

        /** Peach row, e.g. Total ₦0.00. o.center centres it. */
        total(l, r, o = {}) {
            return `<div class="fd-tot${o.center ? ' fd-c' : ''}"${at(o.a)}><span>${l}</span><b${at(o.valA)}>${r}</b></div>`;
        },

        /** Date row with Pick date. o: { val, ph, a (the date text), pickA, clear } */
        date(o = {}) {
            return `<div class="fd-date">${ic('cal', 13)}` +
                (o.val ? `<span class="fd-v"${at(o.a)}>${o.val}</span>` : `<span class="fd-ph"${at(o.a)}>${o.ph || 'Pick date'}</span>`) +
                (o.clear ? `<span class="fd-x0">${ic('x', 8, 3)}</span>` : '') +
                `<span class="fd-b fd-mid"${at(o.pickA || 'pick')}>Pick date</span></div>`;
        },

        /** Button. o: { kind: 'fill' (default) | 'line' | 'off' | 'white', size: 'full' | 'mid' | 'tiny', icon (glyph or line icon), a, style } */
        btn(text, o = {}) {
            const cls = ['fd-b', o.kind && o.kind !== 'fill' ? 'fd-' + o.kind : '', o.size ? 'fd-' + o.size : ''].filter(Boolean).join(' ');
            return `<span class="${cls}"${at(o.a)}${o.style ? ` style="${o.style}"` : ''}>${o.icon ? icon(o.icon, 11) : ''}${text}</span>`;
        },

        /** Buttons in a two-column grid. */
        btns(...b) {
            return `<div class="fd-bs">${b.join('')}</div>`;
        },

        /** Two things at either end of a row. */
        split(l, r) {
            return `<div class="fd-split">${l}${r}</div>`;
        },

        /** Side by side, equal widths. */
        two(...x) {
            return `<div class="fd-two">${x.join('')}</div>`;
        },

        /** Tabs. on = index; o: { a: prefix (tabs get prefix0, prefix1…), style: 'boxed' | 'soft' | 'under', icons: [] } */
        tabs(items, on, o = {}) {
            const st = o.style ? ' fd-' + (o.style === 'under' ? 'line-under' : o.style) : '';
            return `<div class="fd-tabs${st}">${items.map((t, i) => `<span class="${i === on ? 'fd-on' : ''}"${at(o.a !== undefined ? o.a + i : '')}>${o.icons && o.icons[i] ? icon(o.icons[i], 10) : ''}${t}</span>`).join('')}</div>`;
        },

        /** Peach summary bar: 'Total customers: <b>3</b>' */
        sum(html, o = {}) {
            return `<div class="fd-sum"${at(o.a)}${o.style ? ` style="${o.style}"` : ''}>${html}</div>`;
        },

        /** Peach card. o.cls: 'bord' | 'white' | 'orange' */
        card(html, o = {}) {
            return `<div class="fd-card${o.cls ? ' fd-' + o.cls : ''}"${at(o.a)}${o.style ? ` style="${o.style}"` : ''}>${html}</div>`;
        },

        /** Details row: small grey label above the value. */
        kv(label, value, o = {}) {
            return `<div class="fd-kv"><span>${label}</span><b${at(o.a)}>${value}</b></div>`;
        },

        /** Two label/value pairs at either end of a row: kv2(['Total:', '₦7,000.00', {big:true}], ['Discount:', '₦0.00']) */
        kv2(l, r) {
            const side = (p) => p ? `<div><span>${p[0]}</span><b class="${p[2] && p[2].big ? 'fd-big' : ''}"${at(p[2] && p[2].a)}>${p[1]}</b></div>` : '<div></div>';
            return `<div class="fd-kv2">${side(l)}${side(r)}</div>`;
        },

        row(l, r, o = {}) {
            return `<div class="fd-row"${at(o.a)}><span>${l}</span><b>${r}</b></div>`;
        },

        /**
         * The search row on list pages. o: { ph: 'Search', wide: true (a full search box), circ: glyph, circA,
         * drop: 'Order list by...', dropA, btn: 'Add New Product', btnA, a }
         */
        search(o = {}) {
            const box = `<span class="fd-srch${o.wide ? ' fd-wide' : ''}"${at(o.a)}>${ic('search', 11)}<span>${o.val || o.ph || 'Search'}</span></span>`;
            return `<div class="fd-sr">${box}` +
                (o.circ ? `<span class="fd-circ"${at(o.circA)}>${icon(o.circ, 13)}</span>` : '') +
                (o.drop ? K.input({ ph: o.drop, val: o.dropVal, end: 'down', a: o.dropA }) : '') +
                (o.btn ? K.btn(o.btn, { a: o.btnA }) : '') + '</div>';
        },

        /**
         * List row (peach, orange chevron). o: { title, sub, em (small orange line), right, small (under right),
         * icon (glyph), chev (default true), a, on, tags: [['Active'], ['Store', 'soft'], ['Owner', 'ghost']], style }
         */
        li(o = {}) {
            const tags = o.tags ? `<div class="fd-tags">${o.tags.map(([t, k]) => K.tag(t, k)).join('')}</div>` : '';
            return `<div class="fd-li${o.on ? ' fd-on' : ''}"${at(o.a)}${o.style ? ` style="${o.style}"` : ''}>` +
                (o.lead || (o.icon ? icon(o.icon, 14) : '')) +
                `<div class="fd-li-m"><b>${o.title || ''}</b>${o.sub ? `<span>${o.sub}</span>` : ''}${o.em ? `<em>${o.em}</em>` : ''}${tags}</div>` +
                (o.right !== undefined ? `<div class="fd-li-r">${o.right}${o.small ? `<small>${o.small}</small>` : ''}</div>` : '') +
                (o.end || '') +
                (o.chev === false ? '' : `<span class="fd-chev">${ic('right', 14, 2.6)}</span>`) + '</div>';
        },

        /** Small rounded tag. kind: 'fill' (orange) | 'soft' | 'ghost' | 'green' */
        tag(t, kind, o = {}) {
            return `<span class="fd-tag${kind && kind !== 'fill' ? ' fd-' + kind : ''}"${o.style ? ` style="${o.style}"` : ''}>${t}</span>`;
        },

        note(html, o = {}) {
            return `<div class="fd-note${o.left ? ' fd-left' : ''}${o.it ? ' fd-it' : ''}"${at(o.a)}>${html}</div>`;
        },

        hint(html, o = {}) {
            return `<div class="fd-hint"${at(o.a)}>${html}</div>`;
        },

        /** Empty state: icon, bold line, grey line. */
        empty(iconName, title, text) {
            return `<div class="fd-empty">${icon(iconName, 26)}<b>${title}</b>${text ? `<span>${text}</span>` : ''}</div>`;
        },

        /** A checkbox / radio / switch with a label (tap it with fx {on: a} to tick it). */
        check(label, o = {}) {
            return `<div class="fd-row${o.on ? ' fd-on' : ''}" style="justify-content:flex-start;gap:7px;${o.style || ''}"${at(o.a)}><span class="fd-box">${ic('check', 9, 3)}</span><span>${label}</span></div>`;
        },
        radio(label, o = {}) {
            return `<div class="fd-row${o.on ? ' fd-on' : ''}" style="justify-content:flex-start;gap:7px;${o.style || ''}"${at(o.a)}><span class="fd-radio"></span><span>${label}</span></div>`;
        },
        toggle(label, sub, o = {}) {
            return `<div class="fd-row${o.on ? ' fd-on' : ''}" style="align-items:flex-start;${o.style || ''}"${at(o.a)}><span><span style="display:block;color:#333">${label}</span>${sub ? `<span class="fd-note fd-left fd-it" style="display:block">${sub}</span>` : ''}</span><span class="fd-sw"></span></div>`;
        },

        /** Bottom tab bar: 0 Sales, 1 Reports, 2 Products (data-a tab-sales / tab-reports / tab-products). */
        tabbar(on, o = {}) {
            const t = [['Sales', 'sales'], ['Reports', 'insights'], ['Products', 'products']];
            return `<div class="fd-tabbar${o.grey ? ' fd-grey' : ''}">${t.map(([n, gl], k) => `<span class="${k === on ? 'fd-on' : ''}" data-a="tab-${n.toLowerCase()}">${g(gl)}${n}</span>`).join('')}</div>`;
        },

        /**
         * The Sales page (and the Product, New Supply, Orders and Move Products pages that look like it):
         * title, "Tap here to search for a product", or, the scan card.
         * o: { title: 'Sales', left: 'help' | 'back', tab: 0 | 2 | -1 (tab bar, nothing selected) | null (no tab bar), pending: 3 (shows the outlined
         *      Resolve Pending Sales (3) button), illus: image url instead of the scan card, after: html under it }
         * data-a: search, scan, resume
         */
        home(o = {}) {
            const card = o.illus
                ? `<div class="fd-illus"${at('scan')}><img src="${o.illus}" alt=""></div>`
                : `<div class="fd-scan"${at('scan')}><span>TAP HERE TO</span><b>SCAN PRODUCT BARCODE</b>${g('scanBarcode')}</div>`;
            return K.top({ left: o.left || 'help' }) +
                `<div class="fd-home"><div class="fd-t1">${o.title || 'Sales'}</div>` +
                `<div class="fd-tapsearch"${at('search')}>Tap here to search for a product</div>` +
                `<div class="fd-ordiv">or</div>${card}` +
                (o.pending ? `<span class="fd-b fd-line fd-mid" style="margin-top:2px;padding:0 30px;font-weight:600"${at('resume')}>Resolve Pending Sales (${o.pending})</span>` : '') +
                (o.after || '') + '</div>' +
                (o.tab === null || o.tab === undefined ? '<div style="height:24px"></div>' : K.tabbar(o.tab));
        },

        /** Product search: round back button + search box. o: { val, ph, a (default 'q'), focus (default true) } */
        searchHead(o = {}) {
            return `<div class="fd-shead"><span class="fd-sback"${at('sback')}>${ic('arrowL', 13, 2.6)}</span>` +
                K.input({ ph: o.ph || 'Search by name or barcode', val: o.val, a: o.a || 'q', end: o.val ? ic('x', 11) : '' }) + '</div>';
        },

        /** A search result. o: { name, size, price, stock, barcode, exp, a, on } */
        result(o = {}) {
            return `<div class="fd-res${o.on ? ' fd-on' : ''}"${at(o.a)}><div class="fd-res-1"><span>${o.name}</span><span>${o.size || ''}</span></div>` +
                (o.barcode ? `<small>Barcode: ${o.barcode}</small>` : '') +
                `<div class="fd-res-2"><b>${o.price}</b><small>${o.stock || ''}</small></div>` +
                (o.exp ? K.tag(o.exp, 'soft') : '') + '</div>';
        },

        /**
         * "Can't find this product? Tap here to search and add it" (the Sales search) + the no-match line.
         * o.add: the Products-tab / Move / Supply wording, "Can't find the product? Tap here to add it".
         */
        cantFind(q, o = {}) {
            const l = o.add ? "Can't find the product?" : "Can't find this product?";
            const b = o.add ? 'Tap here to add it' : 'Tap here to search and add it';
            return `<div class="fd-split" style="justify-content:flex-start;gap:6px;font-size:9.5px;color:#555">${l}${K.btn(b, { kind: 'line', size: 'tiny', a: o.a || 'addnew' })}</div>` +
                (q ? `<div class="fd-note" style="margin-top:14px">No products in this store match "${q}".</div>` : '');
        },

        /**
         * The product page while selling.
         * o: { barcode ('' = No barcode), name, size, retail, was (crossed-out price), disc, qty, qtyA, plusA, minusA,
         *      price, priceA, priceLabel ('Price:' | 'Total Price:'), left (e.g. '9.5'), lname, between: html (e.g. tabs), addA }
         */
        saleItem(o = {}) {
            return K.top({ left: 'back' }) +
                `<div class="fd-pg fd-mid" style="gap:9px;padding-bottom:40px">` +
                `<div class="fd-pbar">${o.barcode ? `Barcode:&nbsp;<b>${o.barcode}</b>` : '<b>No barcode</b>'}</div>` +
                `<div class="fd-pname">${o.name}</div>` +
                (o.size ? `<div class="fd-pline">Size: <b>${o.size}</b></div>` : '') +
                (o.retail ? `<div class="fd-pline">Retail Price: <b>${money(o.retail)}</b></div>` : '') +
                (o.disc ? `<div class="fd-pline"><s>${o.was}</s> <span class="fd-or">${o.disc}</span></div>` : '') +
                (o.between || '') +
                K.stepper({ bare: true, val: o.qty || 1, a: o.qtyA || 'qty', plusA: o.plusA || 'plus', minusA: o.minusA, minus: (o.qty || 1) > 1 }) +
                `<div class="fd-price">${o.priceLabel || 'Price:'} <b${at(o.priceA || 'price')}>${money(o.price || o.retail)}</b></div>` +
                (o.left ? `<div class="fd-hint">You have <b>${o.left}</b> <span class="fd-or" style="font-style:italic">${o.lname || o.name}</span> left in your store</div>` : '') +
                K.btn('Add to Sales List', { size: 'mid', a: o.addA || 'add', style: 'margin-top:10px' }) + '</div>';
        },

        /**
         * A line in a sale / order / move. o: { name, size, amount, amountLabel ('Amount:'), qty, total, tag (e.g. 'Wholesale'),
         * note (a peach pill under the line, e.g. 'VAT 7.5% excl. +₦1,350.00'), sub, bin: false (confirm list lines have no bin), a }
         */
        cartItem(o = {}) {
            return `<div class="fd-ci"${at(o.a)}>${o.bin === false ? '' : `<span class="fd-ci-i">${ic('trash', 11, 2.4)}</span>`}` +
                `<div class="fd-ci-m"><b>${o.name}</b>${o.size ? `Size: ${o.size}<br>` : ''}${o.amount ? `${o.amountLabel || 'Amount:'} ${o.amount}` : ''}${o.sub || ''}` +
                `${o.note ? `<br><span style="display:inline-block;margin-top:2px;padding:1px 6px;border-radius:999px;background:var(--fd-peach-2);color:#333;font-size:6.5px">${o.note}</span>` : ''}</div>` +
                `<div class="fd-ci-r"><i><small>x</small>${o.qty || 1}</i>${money(o.total)}${o.tag ? `<br><em>${o.tag}</em>` : ''}</div></div>`;
        },

        /**
         * The bottom of a sale or order list.
         * o: { total, kind: 'sale' (Search/Scan/Pause/Find Checkout + Continue) | 'confirm' (Owing/Customer/Add Discount/Tax
         *      + Continue) | 'order' | 'supply' | 'move', cust ('No customer attached'), disc ('₦0.00'), tax ('₦1,350.00'), contA }
         */
        cartFoot(o = {}) {
            const kind = o.kind || 'sale';
            let b;
            if (kind === 'confirm') {
                b = K.btns(K.btn('Owing', { kind: 'line', icon: 'owingRecord', a: 'owing' }), K.btn('Customer', { kind: 'line', icon: 'newCustomer', a: 'customer' }),
                    K.btn('Add Discount', { kind: 'line', icon: 'tag', a: 'discount' }), K.btn('Tax', { kind: 'line', icon: 'percent', a: 'tax' })) +
                    K.btn('Continue', { size: 'full', a: o.contA || 'continue' });
            } else if (kind === 'sale') {
                b = K.btns(K.btn('Search to add', { kind: 'line', icon: 'searchProduct', a: 'searchadd' }), K.btn('Scan to add', { kind: 'line', icon: 'scanBarcode', a: 'scanadd' }),
                    K.btn('Pause', { kind: 'line', icon: 'pause', a: 'pause' }), K.btn(o.checkout || 'Find Checkout', { kind: 'line', icon: 'wifi', a: 'checkout' })) +
                    K.btn('Continue', { kind: 'line', size: 'full', a: o.contA || 'continue' });
            } else {
                b = K.btns(K.btn('Search to add', { kind: 'line', icon: 'searchProduct', a: 'searchadd' }), K.btn('Scan to add', { kind: 'line', icon: 'scanBarcode', a: 'scanadd' })) +
                    K.btn('Continue', { size: 'full', a: o.contA || 'continue' });
            }
            const tot = `<div class="fd-ctot"><span>Total</span><span${at(o.totalA || 'total')}>${money(o.total)}</span></div>` +
                (kind === 'confirm' ? `<div class="fd-ctot2"><span${at('cust')}>${o.cust || 'No customer attached'}</span><span style="display:flex;flex-direction:column;align-items:flex-end;gap:2px;background:none;padding:0"><span${at('disc')}>${o.disc || '₦0.00'} Discount</span>${o.tax ? `<span${at('taxtag')}>${o.tax} Tax (excl.)</span>` : ''}</span></div>` : '');
            return `<div class="fd-pg fd-tight" style="flex:0 0 auto;padding-bottom:24px">${tot}${b}</div>`;
        },

        /** A whole sale list or confirm list page. items = html of cartItem(s). */
        cart(items, o = {}) {
            return K.top({ left: o.left || 'back' }) + `<div class="fd-pg fd-tight" style="padding-top:2px">${items}</div>` + K.cartFoot(o);
        },

        /**
         * Payment Methods page. o: { amount, sub, methods: [['Cash', {open, on, val, a}], ['POS (Debit/Credit Card)', {}]], cont: true (orange) }
         * data-a: the method's a (default slug of its name), amount field 'amt', 'addpm', 'continue'
         */
        pay(o = {}) {
            const methods = o.methods || [['Cash', { open: true }], ['POS (Debit/Credit Card)', {}]];
            return K.top({ left: o.left || 'back' }) +
                `<div class="fd-pg" style="gap:7px"><div class="fd-small-title">Payment Methods</div>` +
                `<div class="fd-amount">${money(o.amount)}</div>` + (o.sub ? K.note(o.sub, { a: 'paysub' }) : '') +
                methods.map(([n, m]) => `<div class="fd-pm${m.on ? ' fd-on' : ''}"><div class="fd-pm-h"${at(m.a || slug(n))}><span class="fd-box">${ic('check', 9, 3)}</span>${n}${ic(m.open ? 'up' : 'down', 12, 2.4)}</div>` +
                    (m.open ? K.input({ ph: n, val: m.val, a: m.amtA || 'amt' }) : '') + '</div>').join('') +
                (o.add === false ? '' : K.btn('Add another payment method', { kind: 'line', icon: 'plus', a: 'addpm' })) +
                '<div class="fd-grow"></div>' +
                `<div class="fd-pnote">Select a <b>Payment Method</b> and/or input appropriate amounts to proceed</div>` +
                K.btn('Continue', { size: 'full', kind: o.cont ? 'fill' : 'off', a: 'continue' }) + '<div style="height:12px"></div></div>';
        },

        /**
         * A bottom sheet (peach, with the round ✕). base = the screen behind it.
         * o: { x: false to hide ✕, top: true (sits at the top, as when the keyboard is up), white, cls, style, a }
         */
        sheet(base, inner, o = {}) {
            return (base || '') + `<div class="fd-dim"></div><div class="fd-sheet${o.top ? ' fd-top-sheet' : ''}${o.white ? ' fd-white' : ''}${o.cls ? ' ' + o.cls : ''}"${at(o.a)}${o.style ? ` style="${o.style}"` : ''}>` +
                (o.x === false ? '' : `<span class="fd-x"${at(o.xA)}>${ic('x', 12, 2.6)}</span>`) + inner + '</div>';
        },

        /** A centred pop-up card. o: { x: true, peach: true } */
        pop(base, inner, o = {}) {
            return (base || '') + `<div class="fd-dim"></div><div class="fd-pop${o.peach ? ' fd-peach' : ''}"${at(o.a)}>` +
                (o.x ? `<span class="fd-x"${at(o.xA)}>${ic('x', 12, 2.6)}</span>` : '') + inner + '</div>';
        },

        /** Sheet heading + text. */
        h(t, o = {}) {
            return `<div class="fd-h${o.big ? ' fd-big' : ''}"${at(o.a)}>${t}</div>`;
        },
        lead(html, o = {}) {
            return `<div class="fd-lead"${at(o.a)}>${html}</div>`;
        },
        /** Round peach icon at the top of a pop-up. */
        icoC(name, o = {}) {
            return `<span class="fd-ico-c${o.green ? ' fd-green' : ''}">${icon(name, 17)}</span>`;
        },

        /** The orange success page ("… Successfully"), with a white Continue. o: { sub, btn: 'Continue', a } */
        ok(title, o = {}) {
            return `<div class="fd-okpage"><div class="fd-okpage-m"><img class="fd-tick" src="${TICK}" data-gif="${TICK}" alt="">` +
                `<div class="fd-okpage-t">${title}</div>${o.sub ? `<div class="fd-okpage-s">${o.sub}</div>` : ''}</div>` +
                K.btn(o.btn || 'Continue', { kind: 'white', size: 'mid', a: o.a || 'continue', style: 'min-width:120px' }) + '</div>';
        },

        /**
         * The side menu over a screen.
         * o: { open: ['Supply'] sections to expand (Sales and Product are always open), active: 'New Supply',
         *      scroll: px (or ['scroll', 'mscroll', px] to animate), renew: 'open' (shows the countdown) | false (default shows
         *      the collapsed Renew Subscription), stores: [['Mega Stores', 'GRA, Ikeja, Lagos', 'current'|'enter']] (store switcher open),
         *      store: 'Mega Stores', where: 'GRA, Ikeja, Lagos', user: 'Merchant User', role: 'Business Owner', badge: {Product List: 3},
         *      subLabel: 'View Subscription' (the button's text), days: '19 days' (the countdown when renew is 'open'),
         *      unread: 3 (badge on the notifications bell, data-a 'm-notif') }
         * data-a: 'm-store', 'm-renew', 'm-profile', 'm-<section>', 'mi-<item>', 'signout', 'mscroll', store rows 'st-<slug>'
         */
        menu(base, o = {}) {
            const open = o.open || [];
            const store = o.store || 'Mega Stores';
            const where = o.where || 'GRA, Ikeja, Lagos';
            let h = `<div class="fd-mstore"${at('m-store')}>${g('listOfStoreWarehouse', 17)}<div>${store}<small>${where}</small></div>${ic(o.stores ? 'down' : 'right', 11)}</div>`;
            if (o.stores) {
                h += `<div class="fd-mstores">${o.stores.map(([n, w, s]) => `<div class="fd-mstore${s === 'current' ? ' fd-on' : ''}"${at('st-' + slug(n))}>${g('listOfStoreWarehouse', 15)}<div>${n}<small>${w}</small></div>` +
                    (s === 'current' ? K.tag('Current', 'soft') : K.btn('Enter store', { size: 'tiny', a: 'enter-' + slug(n) })) + '</div>').join('')}</div>`;
            }
            h += `<div class="fd-mrenew"><span class="fd-circ fd-rel"${at('m-notif')}>${g('notifications', 12)}${o.unread ? `<span class="fd-badge">${o.unread}</span>` : ''}</span><div class="fd-mrenew-b"${at('m-renew')}>` +
                `<div class="fd-mrenew-h">${g('myBranches')}${o.subLabel || 'Renew Subscription'}${ic(o.renew === 'open' ? 'up' : 'down', 9, 2.6)}</div>` +
                (o.renew === 'open' ? `<div class="fd-mrenew-x"><b>${store}</b> subscription<br>expires in <b>${o.days || '2 days'}</b></div>` : '') + '</div></div>';
            h += `<div class="fd-mprof"${at('m-profile')}>${g('newCustomer', 17)}<div>${o.user || 'Merchant User'}<b>${o.role || 'Business Owner'}</b></div>${K.btn('View Profile', { a: 'viewprofile' })}</div>`;
            MENU_SECTIONS.forEach(([title, gl, items, fixed]) => {
                const isOpen = fixed || open.includes(title);
                const sub = title === 'Stores/Warehouses/Staff' ? '<small>(Businesses/Staff)</small>' : '';
                h += fixed
                    ? `<div class="fd-mh fd-fixed"${at('m-' + slug(title))}><span>${title}</span>${g(gl)}</div>`
                    : `<div class="fd-mh${isOpen ? ' fd-open' : ''}"${at('m-' + slug(title))}>${g(gl)}<span>${title}${sub}</span>${ic(isOpen ? 'down' : 'right', 11)}</div>`;
                if (isOpen) {
                    h += items.map(([it, ig]) => `<div class="fd-mi${o.active === it ? ' fd-on' : ''}"${at('mi-' + slug(it))}>${icon(ig, 10)}<span>${it}</span>` +
                        (o.badge && o.badge[it] ? `<span class="fd-badge">${o.badge[it]}</span>` : '') + '</div>').join('');
                }
            });
            h += `<div class="fd-mfoot">${K.btn('Sign Out', { icon: 'signOut', a: 'signout' })}<span>Version 5.0.0</span>${K.tag('BETA')}</div>`;
            return (base || '') + `<div class="fd-dim"${at('mdim')}></div><div class="fd-menu"><div class="fd-menu-clip"><div class="fd-menu-in"${at('mscroll')}${o.scroll ? ` style="transform:translateY(${-o.scroll}px)"` : ''}>${h}</div></div></div>`;
        },

        /** iOS keyboard. o: { go: 'search' | 'return' | 'done', goA: name for that key } */
        kb(o = {}) {
            const row = (s) => `<div>${s.split('').map((c) => `<i>${c}</i>`).join('')}</div>`;
            return `<div class="fd-kb">${row('qwertyuiop')}${row('asdfghjkl')}<div><i class="fd-k">⇧</i>${'zxcvbnm'.split('').map((c) => `<i>${c}</i>`).join('')}<i class="fd-k">⌫</i></div>` +
                `<div><i class="fd-k">123</i><i class="fd-sp">space</i><i class="fd-go"${at(o.goA)}>${o.go || 'search'}</i></div></div>`;
        },

        /** iOS number pad (PINs, amounts, phone numbers). */
        np() {
            const k = [['1', ''], ['2', 'ABC'], ['3', 'DEF'], ['4', 'GHI'], ['5', 'JKL'], ['6', 'MNO'], ['7', 'PQRS'], ['8', 'TUV'], ['9', 'WXYZ']];
            return `<div class="fd-np">${k.map(([n, l]) => `<i>${n}<small>${l}</small></i>`).join('')}<i class="fd-k"></i><i>0</i><i class="fd-k">⌫</i></div>`;
        },

        /** Date picker dialog. o: { title: 'Select date', label: 'Tue, Nov 17', month: 'November 2026', day: 17, days: 30, start: 0 (weekday of the 1st, 0 = Sunday), a } */
        cal(base, o = {}) {
            const start = o.start === undefined ? 0 : o.start;
            const days = o.days || 30;
            const cells = ['S', 'M', 'T', 'W', 'T', 'F', 'S'].map((d) => `<span>${d}</span>`).join('') +
                '<span></span>'.repeat(start) +
                Array.from({ length: days }, (_, i) => `<span class="${i + 1 === o.day ? 'fd-on' : ''}"${at('d' + (i + 1))}>${i + 1}</span>`).join('');
            return (base || '') + `<div class="fd-dim"></div><div class="fd-pop" style="background:none;box-shadow:none;padding:0;width:88%"><div class="fd-cal"${at(o.a)}>` +
                `<div class="fd-cal-h">${o.title || 'Select date'}</div><div class="fd-cal-d"><span${at('callabel')}>${o.label || ''}</span>${ic('pencil', 12)}</div>` +
                `<div class="fd-split" style="font-size:8px;color:#555;margin-bottom:4px"><span>${o.month || ''} ▾</span><span>${ic('back', 11)} ${ic('right', 11)}</span></div>` +
                `<div class="fd-cal-g">${cells}</div><div class="fd-cal-f"><span${at('calcancel')}>Cancel</span><span${at('calok')}>OK</span></div></div></div>`;
        },

        /** The camera scanner. o: { text } */
        camera(o = {}) {
            return `<div class="fd-cam"><div style="position:absolute;top:44px;left:14px;right:14px;display:flex;justify-content:space-between"><span class="fd-sback"${at('camback')}>${ic('arrowL', 13, 2.6)}</span><span class="fd-sback" style="background:rgba(255,255,255,.2)">${ic('flash', 12)}</span></div>` +
                `<div class="fd-cam-f"><div class="fd-code"></div></div><div class="fd-cam-t">${o.text || 'Point the camera at the barcode'}</div></div>`;
        },

        /**
         * The Reports tab page. o: { store: 'Mega Stores', tab: 0|1|2 (Daily/Monthly/Yearly), range: '1st Nov. 2026 - 30th Nov. 2026',
         * updated: 'Last updated yesterday at 9:31 PM', scroll: 'name' (cards scroll) } body = report cards.
         * data-a: rt0..rt2 (tabs), 'range', 'rprev', 'rnext'
         */
        report(body, o = {}) {
            const inner = o.scroll ? `<div class="fd-scroll"${at(o.scroll)}>${body}</div>` : body;
            return `<div class="fd-rep">${K.top()}<div class="fd-rep-h">ShopKite Business Report<b>${o.store || 'Mega Stores'}</b></div>` +
                `<div class="fd-pg" style="gap:7px">${K.tabs(['Daily', 'Monthly', 'Yearly'], o.tab === undefined ? 1 : o.tab, { a: 'rt' })}` +
                `<div class="fd-datepill"><span style="background:none;padding:0;color:#f60"${at('rprev')}>${ic('back', 13, 2.6)}</span><span${at('range')}>${o.range || '1st Nov. 2026 - 30th Nov. 2026'} ${ic('down', 10, 2.6)}</span><span style="background:none;padding:0;color:#ccc"${at('rnext')}>${ic('right', 13, 2.6)}</span></div>` +
                (o.updated === false ? '' : K.note(o.updated || 'Last updated yesterday at 9:31 PM')) +
                `<div style="flex:1;min-height:0;overflow:hidden;display:flex;flex-direction:column;gap:7px">${inner}</div></div>${K.tabbar(1, { grey: true })}</div>`;
        },

        /** The scanner strip at the top of the sale while scanning (camera view + "Turn on flash light"). */
        camStrip(o = {}) {
            return `<div class="fd-cam" style="flex:0 0 ${o.h || 128}px;margin:0 0 2px"><div class="fd-cam-f" style="border:0"><div class="fd-code"></div></div>` +
                `<span class="fd-b fd-tiny" style="position:absolute;bottom:8px"${at(o.a || 'flash')}>${ic('flash', 9)}Turn on flash light</span></div>`;
        },

        /** Report card: rcard('Sales / Profit', 'sales', body). */
        rcard(title, gl, body, o = {}) {
            return `<div class="fd-rcard"${at(o.a)}><div class="fd-rcard-h"><i>${icon(gl, 8)}</i>${title}</div>${body}</div>`;
        },
        /** A report line with a bar: rrow('Cash', '₦25,750.00', 90) */
        rrow(label, value, pct) {
            return `<div class="fd-rrow"><div><span>${label}</span><b>${value}</b></div>${pct !== undefined ? `<div class="fd-bar"><i style="width:${pct}%"></i></div>` : ''}</div>`;
        },

        /** Receipt preview (80mm style). lines: [[name, qtyLine, amount]] */
        receipt(o = {}) {
            return `<div class="fd-receipt"><h6>${o.store || 'Mega Stores'}</h6><p>${o.addr || 'GRA, Ikeja, Lagos'}</p><p style="font-weight:600;margin:3px 0">${o.kind || 'SALES RECEIPT'}</p>` +
                (o.rows || [['Receipt no', 'MEG-747T-8'], ['Date', '7/Dec/2026, 4:09 PM'], ['Sold by', 'Joshua Riebelle'], ['Customer', 'Walk-in Customer']]).map(([l, r]) => `<div class="fd-row"><span>${l}</span><span>${r}</span></div>`).join('') + '<hr>' +
                (o.lines || []).map(([n, q, a]) => `<div style="font-weight:600">${n}</div><div class="fd-row"><span>${q}</span><span>${a}</span></div>`).join('') + '<hr>' +
                `<div class="fd-row" style="font-size:8px;font-weight:600"><span>TOTAL</span><span>${o.total || ''}</span></div>` +
                (o.paid ? `<div class="fd-row"><span>${o.paid[0]}</span><span>${o.paid[1]}</span></div>` : '') +
                `<p style="margin-top:4px;font-weight:600">Thank you for your patronage!</p><p style="color:#888">Powered by ShopKite.com.ng</p></div>`;
        },

        /** The big product-name field at the top of a product page (label "Product name" on its border). */
        pname(name, o = {}) {
            return K.input({ val: name, fl: o.fl || 'Product name', big: true, a: o.a, cls: o.cls });
        },

        /** "Barcode: 6151100000054" strip (orange number). barcode '' = No barcode (o.label: "Barcode: No barcode", as on the product page). */
        pbar(barcode, o = {}) {
            return `<div class="fd-pbar">${barcode ? `Barcode:&nbsp;<b>${barcode}</b>` : (o.label ? 'Barcode:&nbsp;<b>No barcode</b>' : '<b>No barcode</b>')}</div>`;
        },

        /**
         * An open dropdown list (the white card a dropdown shows). items: ['All (7)', '90 days (2)', …] or [[label, a], …];
         * o: { on: index of the chosen row (grey), a: prefix for row names (rows get prefix0, prefix1…), top, left, right (px) }
         */
        ddList(items, o = {}) {
            const pos = `top:${o.top === undefined ? 120 : o.top}px;left:${o.left === undefined ? 14 : o.left}px;right:${o.right === undefined ? 14 : o.right}px`;
            return `<div style="position:absolute;${pos};z-index:5;background:#fff;border-radius:8px;box-shadow:0 6px 20px rgba(0,0,0,.18);padding:4px 0;font-size:10px;color:#333">` +
                items.map((it, i) => {
                    const [label, a] = Array.isArray(it) ? it : [it, o.a !== undefined ? o.a + i : ''];
                    return `<div style="padding:7px 12px;${i === o.on ? 'background:#eee' : ''}"${at(a)}>${label}</div>`;
                }).join('') + '</div>';
        },

        /**
         * A product in Product List. o: { name, size, qty, cost, sell, ws ('-'), em (e.g. 'Expires in 8 days (15/Dec/2026)'), a, on }
         */
        pcard(o = {}) {
            const col = (l, v, right) => `<div style="${right ? 'text-align:right' : ''}"><span style="display:block;font-size:7px;color:#aaa">${l}</span><span style="font-size:9.5px;color:#333">${v}</span></div>`;
            return `<div class="fd-card fd-bord${o.on ? ' fd-on' : ''}" style="background:linear-gradient(#fff,#fff6f3);border-color:#ffc9a6;padding:7px 10px"${at(o.a)}>` +
                `<div class="fd-split" style="font-size:10.5px;color:#333;padding-bottom:5px;border-bottom:1px solid #f3e0d6">${o.name}<span style="color:#f60;display:flex">${ic('right', 13, 2.6)}</span></div>` +
                `<div class="fd-split" style="margin-top:4px">${col('Size', o.size || '-')}${col('Quantity', o.qty, true)}</div>` +
                `<div style="display:grid;grid-template-columns:1fr 1fr 1fr;margin-top:4px">${col('Cost Price', o.cost)}${col('Selling Price', o.sell)}${col('Wholesale Price', o.ws || '-')}</div>` +
                (o.em ? `<div style="font-size:7px;color:#f60;margin-top:3px">${o.em}</div>` : '') + '</div>';
        },

        /** A wholesale price on a product page: wsRow('Half (1/2) Carton', '₦5,700.00 for 6 @ ₦950.00 each') */
        wsRow(label, line, o = {}) {
            return `<div class="fd-tot fd-c" style="height:auto;padding:5px 12px;border-radius:12px;flex-direction:column;gap:1px;position:relative"${at(o.a)}>` +
                `<span style="color:#f60;font-size:9px;font-weight:600">${label}</span><span style="font-size:8.5px">${line}</span>` +
                `<span style="position:absolute;right:12px;top:50%;margin-top:-6px;color:#f60;display:flex">${ic('trash', 12)}</span></div>`;
        },

        /** The four buttons at the bottom of a product page. */
        pbuttons() {
            return K.btn('Update Product', { size: 'full', icon: 'products', a: 'update' }) +
                K.btn('Product History', { kind: 'line', size: 'full', a: 'history' }) +
                K.split(K.btn('Delete', { kind: 'line', a: 'delete' }), K.btn('Reduce/Reset Quantity', { kind: 'line', a: 'reduce' }));
        },

        grow() {
            return '<div class="fd-grow"></div>';
        },
        gap(px) {
            return `<div style="height:${px || 8}px;flex-shrink:0"></div>`;
        },
    };

    // ── The player ────────────────────────────────────────────────────────────
    const TIMES = { enter: 430, move: 560, press: 300, after: 260, char: 62, scroll: 820 };
    let playing = null; // only one walkthrough plays at a time
    const gifBlobs = {};

    function sleep(ms) {
        return new Promise((r) => setTimeout(r, ms));
    }

    function words(t) {
        return String(t).split(/\s+/).filter(Boolean).length;
    }

    class Demo {
        constructor(el, def) {
            this.el = el;
            this.def = def;
            this.steps = def.steps;
            this.i = 0;
            this.run = 0;
            this.playing = false;
            this.userPaused = false;
            this.finished = false;
            this.built = false;
        }

        // Rough time a step takes, so its progress segment fills in step with it
        duration(step) {
            let t = step.s && step.enter !== 'none' ? TIMES.enter : 120;
            (step.acts || []).forEach((a) => {
                if (a[0] === 'tap') t += TIMES.move + TIMES.press + TIMES.after;
                else if (a[0] === 'type') t += TIMES.move + TIMES.press + String(a[2]).length * TIMES.char + 320;
                else if (a[0] === 'scroll') t += TIMES.scroll + 200;
                else if (a[0] === 'wait') t += a[1];
            });
            const reading = 1400 + words(step.cap) * 230;
            return Math.max(t + 900, reading);
        }

        build() {
            if (this.built) return;
            this.built = true;
            this.el.innerHTML =
                `<div class="fd">` +
                `<div class="fd-phone"><div class="fd-screen">` +
                `<div class="fd-status"><span>9:41</span><span class="fd-island"></span><span style="display:flex;gap:4px;align-items:center">${ic('wifi', 13)}<svg width="20" height="10" viewBox="0 0 20 10"><rect x="0.5" y="0.5" width="16" height="9" rx="2.5" fill="none" stroke="#111" opacity=".5"/><rect x="2" y="2" width="12" height="6" rx="1.4" fill="#111"/><rect x="17.6" y="3.3" width="1.6" height="3.4" rx=".8" fill="#111" opacity=".5"/></svg></span></div>` +
                `<div class="fd-finger"></div><div class="fd-homebar"></div>` +
                `<button type="button" class="fd-start" aria-label="Play walkthrough"><span>${ic('play', 30)}</span></button></div></div>` +
                `<div class="fd-side">` +
                `<div class="fd-kicker">Walkthrough · ${esc(this.def.title)}</div>` +
                `<div class="fd-segs" role="group" aria-label="Steps">${this.steps.map((s, k) => `<button type="button" aria-label="Go to step ${k + 1}"><i></i></button>`).join('')}</div>` +
                `<div class="fd-cap" aria-live="polite"></div>` +
                `<div class="fd-ctrls">` +
                `<button type="button" class="fd-prevb" aria-label="Previous step">${ic('prev', 18)}</button>` +
                `<button type="button" class="fd-play" aria-label="Play">${ic('play', 20)}</button>` +
                `<button type="button" class="fd-nextb" aria-label="Next step">${ic('next', 18)}</button>` +
                `<button type="button" class="fd-replay" aria-label="Start again">${ic('replay', 17)}</button>` +
                `<span class="fd-count"></span></div>` +
                `<ol class="fd-list">${this.steps.map((s, k) => `<li><button type="button"><span>${k + 1}</span><span>${md(s.cap)}</span></button></li>`).join('')}</ol>` +
                `</div></div>`;

            this.screen = this.el.querySelector('.fd-screen');
            this.finger = this.el.querySelector('.fd-finger');
            this.cap = this.el.querySelector('.fd-cap');
            this.count = this.el.querySelector('.fd-count');
            this.playBtn = this.el.querySelector('.fd-play');
            this.startBtn = this.el.querySelector('.fd-start');
            this.startBtn.addEventListener('click', () => { this.userPaused = false; this.play(); });
            this.segs = [...this.el.querySelectorAll('.fd-segs button')];
            this.segWrap = this.el.querySelector('.fd-segs');
            this.listBtns = [...this.el.querySelectorAll('.fd-list button')];

            this.playBtn.addEventListener('click', () => (this.playing ? this.pause(true) : this.play()));
            this.el.querySelector('.fd-prevb').addEventListener('click', () => this.go(this.i - 1));
            this.el.querySelector('.fd-nextb').addEventListener('click', () => this.go(this.i + 1));
            this.el.querySelector('.fd-replay').addEventListener('click', () => { this.userPaused = false; this.play(0); });
            this.segs.forEach((b, k) => b.addEventListener('click', () => this.go(k)));
            this.listBtns.forEach((b, k) => b.addEventListener('click', () => this.go(k)));

            this.showStatic(0);
        }

        // ── Drawing ──
        sceneIndex(i) {
            for (let k = i; k >= 0; k--) if (this.steps[k].s) return k;
            return 0;
        }

        mount(html, enter, animate) {
            const scene = document.createElement('div');
            scene.className = 'fd-scene';
            scene.innerHTML = fixPaths(html);
            const old = [...this.screen.querySelectorAll('.fd-scene')];
            this.screen.insertBefore(scene, this.finger);
            if (animate && enter && enter !== 'none' && !reduceMotion) {
                scene.classList.add('fd-in-' + enter);
                if (enter === 'push') old.forEach((o) => o.classList.add('fd-out-push'));
                setTimeout(() => old.forEach((o) => o.remove()), TIMES.enter + 40);
            } else {
                old.forEach((o) => o.remove());
            }
            this.scene = scene;
            this.restartGifs(scene);
            return scene;
        }

        // Animated GIFs (data-gif) start from their first frame each time a screen appears:
        // each gets its own copy of the file (browsers otherwise share one clock per address)
        restartGifs(scene) {
            scene.querySelectorAll('img[data-gif]').forEach((img) => {
                const url = img.getAttribute('data-gif');
                (gifBlobs[url] = gifBlobs[url] || fetch(url).then((r) => r.blob()).catch(() => null)).then((b) => {
                    if (!b || !img.isConnected) return;
                    const old = img.src;
                    img.src = URL.createObjectURL(b);
                    if (old.startsWith('blob:')) URL.revokeObjectURL(old);
                });
            });
        }

        q(name) {
            return this.scene && this.scene.querySelector(`[data-a="${name}"]`);
        }

        // Applies what a step's actions leave behind, without animating
        settle(step) {
            (step.acts || []).forEach((a) => {
                if (a[0] === 'type') { this.fill(a[1], a[2]); this.effects(a[3]); }
                if (a[0] === 'tap') this.effects(a[2]);
                if (a[0] === 'set') this.effects(a[1]);
                if (a[0] === 'scroll') {
                    const el = this.q(a[1]);
                    if (el) el.style.transform = `translateY(${-a[2]}px)`;
                }
            });
        }

        // Puts text in a field, the way the app shows a filled field (value + its label on the border)
        fill(name, text) {
            const el = this.q(name);
            if (!el) return null;
            const ph = el.querySelector('.fd-ph');
            let val = el.querySelector('.fd-v');
            if (!val) {
                val = document.createElement('span');
                val.className = 'fd-v';
                if (ph) ph.replaceWith(val); else el.appendChild(val);
            }
            const fl = el.getAttribute('data-fl');
            if (fl && !el.querySelector('.fd-fl')) {
                const lab = document.createElement('span');
                lab.className = 'fd-fl';
                lab.textContent = fl;
                el.prepend(lab);
            }
            val.textContent = text;
            return val;
        }

        effects(fx) {
            if (!fx) return;
            const each = (list, f) => [].concat(list || []).forEach((n) => { const e = this.q(n); if (e) f(e); });
            each(fx.on, (e) => e.classList.add('fd-on'));
            each(fx.off, (e) => e.classList.remove('fd-on'));
            each(fx.show, (e) => { e.style.display = ''; });
            each(fx.hide, (e) => { e.style.display = 'none'; });
            // val: ['name', 'text'] or a list: fills a field the way typing does (keeps its label)
            if (fx.val) (Array.isArray(fx.val[0]) ? fx.val : [fx.val]).forEach(([n, v]) => this.fill(n, v));
            // text: ['name', 'html'] or a list of them
            if (fx.text) {
                const pairs = Array.isArray(fx.text[0]) ? fx.text : [fx.text];
                pairs.forEach(([n, v]) => { const e = this.q(n); if (e) e.innerHTML = v; });
            }
        }

        lastTap(i) {
            const acts = this.steps[i].acts || [];
            for (let k = acts.length - 1; k >= 0; k--) if (acts[k][0] === 'tap' || acts[k][0] === 'type') return acts[k][1];
            return null;
        }

        placeFinger(name, show) {
            const el = name && this.q(name);
            if (!el || el.offsetParent === null) {
                this.finger.classList.remove('fd-show');
                return false;
            }
            const sr = this.screen.getBoundingClientRect();
            const r = el.getBoundingClientRect();
            // The phone may be scaled down on small screens
            const k = this.screen.offsetWidth ? sr.width / this.screen.offsetWidth : 1;
            const x = (r.left - sr.left + Math.min(r.width / 2, 60)) / k;
            const y = (r.top - sr.top + r.height / 2) / k;
            this.finger.style.transform = `translate(${x}px, ${y}px)`;
            if (show) this.finger.classList.add('fd-show');
            return true;
        }

        // A step shown still: its screen with every earlier step's effects applied
        showStatic(i) {
            this.i = i;
            const b = this.sceneIndex(i);
            this.mount(this.steps[b].s, 'none', false);
            for (let k = b; k <= i; k++) this.settle(this.steps[k]);
            const saved = this.finger.style.transition;
            this.finger.style.transition = 'none';
            this.placeFinger(this.lastTap(i), true);
            void this.finger.offsetWidth;
            this.finger.style.transition = saved;
            this.caption(i, false);
        }

        caption(i, running) {
            const step = this.steps[i];
            this.cap.innerHTML = `<span class="fd-n">${i + 1}</span>${md(step.cap)}`;
            this.count.textContent = `${i + 1} / ${this.steps.length}`;
            this.segs.forEach((s, k) => {
                s.classList.toggle('fd-done', k < i);
                s.classList.remove('fd-now');
            });
            const seg = this.segs[i];
            seg.style.setProperty('--fd-d', this.duration(step) + 'ms');
            void seg.offsetWidth;
            seg.classList.add('fd-now');
            this.segWrap.classList.toggle('fd-paused', !running);
            this.listBtns.forEach((b, k) => {
                b.classList.toggle('fd-now', k === i);
                b.classList.toggle('fd-done', k < i);
                if (k === i) b.setAttribute('aria-current', 'step'); else b.removeAttribute('aria-current');
            });
            const li = this.listBtns[i];
            const list = li && li.closest('.fd-list');
            if (list && list.offsetParent) {
                const top = li.offsetTop - list.offsetTop;
                if (top < list.scrollTop || top > list.scrollTop + list.clientHeight - 40) list.scrollTop = top - 60;
            }
        }

        setPlaying(on) {
            this.playing = on;
            this.playBtn.innerHTML = on ? ic('pause', 20) : ic('play', 20);
            this.playBtn.setAttribute('aria-label', on ? 'Pause' : 'Play');
            this.showStart(!on);
            this.segWrap.classList.toggle('fd-paused', !on);
        }

        // The big button on the phone: shown whenever the walkthrough isn't playing
        showStart(show) {
            if (!this.startBtn) return;
            this.startBtn.classList.toggle('fd-hide', !show);
            if (!show) {
                this.startBtn.innerHTML = `<span>${ic('play', 30)}</span>`;
                this.startBtn.setAttribute('aria-label', 'Play walkthrough');
            }
        }

        // ── Playing ──
        async play(from) {
            this.build();
            if (playing && playing !== this) playing.pause(false);
            playing = this;
            const start = from !== undefined ? from : (this.finished ? 0 : this.i);
            this.finished = false;
            const run = ++this.run;
            this.setPlaying(true);
            // Restarting a step: draw its screen as it was when the step began
            if (start > 0 && !this.steps[start].s) this.showStatic(start - 1);
            for (let k = start; k < this.steps.length; k++) {
                const ok = await this.perform(k, run);
                if (!ok || run !== this.run) return;
            }
            this.finished = true;
            this.setPlaying(false);
            this.startBtn.innerHTML = `<span>${ic('replay', 28)}</span>`;
            this.startBtn.setAttribute('aria-label', 'Play walkthrough again');
            this.segs.forEach((s) => { s.classList.add('fd-done'); s.classList.remove('fd-now'); });
            if (playing === this) playing = null;
        }

        async perform(i, run) {
            const step = this.steps[i];
            const t0 = performance.now();
            this.i = i;
            this.caption(i, true);
            if (step.s) {
                this.mount(step.s, step.enter || 'push', true);
                await sleep(step.enter === 'none' ? 120 : TIMES.enter);
                if (run !== this.run) return false;
            }
            for (const a of step.acts || []) {
                if (run !== this.run) return false;
                if (a[0] === 'wait') await sleep(a[1]);
                if (a[0] === 'set') this.effects(a[1]);
                if (a[0] === 'tap' || a[0] === 'type') {
                    if (!this.placeFinger(a[1], true)) {
                        if (a[0] === 'tap') this.effects(a[2]); else { this.fill(a[1], a[2]); this.effects(a[3]); }
                        continue;
                    }
                    await sleep(TIMES.move);
                    if (run !== this.run) return false;
                    const el = this.q(a[1]);
                    this.finger.classList.remove('fd-tap');
                    void this.finger.offsetWidth;
                    this.finger.classList.add('fd-tap');
                    if (el && a[0] === 'tap') el.classList.add('fd-press');
                    await sleep(TIMES.press);
                    if (el) el.classList.remove('fd-press');
                    if (a[0] === 'tap') {
                        this.effects(a[2]);
                        await sleep(TIMES.after);
                    } else {
                        await this.type(a[1], String(a[2]), run);
                        this.effects(a[3]);
                    }
                }
                if (a[0] === 'scroll') {
                    const el = this.q(a[1]);
                    if (el) el.style.transform = `translateY(${-a[2]}px)`;
                    await sleep(TIMES.scroll);
                }
            }
            if (run !== this.run) return false;
            const left = this.duration(step) - (performance.now() - t0);
            if (left > 0) await sleep(left);
            return run === this.run;
        }

        async type(name, text, run) {
            const el = this.q(name);
            if (!el) return;
            el.classList.add('fd-focus');
            const val = this.fill(name, '');
            const caret = document.createElement('i');
            caret.className = 'fd-caret';
            val.after(caret);
            for (let c = 1; c <= text.length; c++) {
                if (run !== this.run) break;
                val.textContent = text.slice(0, c);
                await sleep(TIMES.char);
            }
            val.textContent = text;
            await sleep(260);
            caret.remove();
            el.classList.remove('fd-focus');
        }

        pause(byUser) {
            if (!this.built) return;
            if (byUser) this.userPaused = true;
            if (!this.playing) return;
            this.run++;
            this.setPlaying(false);
            // Show the step as it ends, so nothing is left half done
            this.showStatic(this.i);
            if (playing === this) playing = null;
        }

        go(i) {
            if (i < 0 || i >= this.steps.length) return;
            this.finished = false;
            if (this.playing) {
                this.run++;
                this.showStatic(Math.max(0, i - 1));
                if (i === 0) this.showStatic(0);
                this.play(i);
            } else {
                this.run++;
                this.showStatic(i);
            }
        }
    }

    // ── Wiring ────────────────────────────────────────────────────────────────
    function init() {
        const els = document.querySelectorAll('.faq-demo[data-demo]');
        if (!els.length) return;
        const demos = [];
        els.forEach((el) => {
            const def = FAQ_DEMOS[el.getAttribute('data-demo')];
            if (!def) return;
            const d = new Demo(el, def);
            el._demo = d;
            demos.push(d);
        });
        if (!('IntersectionObserver' in window)) {
            demos.forEach((d) => d.build());
            return;
        }
        const io = new IntersectionObserver((entries) => {
            entries.forEach((e) => {
                const d = e.target._demo;
                if (!d) return;
                if (e.intersectionRatio > 0) {
                    d.build();
                } else if (e.intersectionRatio < 0.2 && d.playing) {
                    d.pause(false);
                }
            });
        }, { threshold: [0, 0.2, 0.45, 0.7] });
        demos.forEach((d) => io.observe(d.el));
    }

    const FAQ_DEMOS = {};
    window.FAQ_DEMOS = FAQ_DEMOS;
    // attach(el): a player for one .faq-demo element, without waiting for it to scroll into view (used by tests)
    function attach(el) {
        const def = FAQ_DEMOS[el.getAttribute('data-demo')];
        if (!def) return null;
        el._demo = new Demo(el, def);
        return el._demo;
    }
    window.FAQ_DEMO_KIT = { K, g, ic, icon, money, slug, attach };

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', () => setTimeout(init, 0));
    else setTimeout(init, 0);
})();
