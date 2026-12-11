/* Walkthroughs: customers, delivery agents and rates, online orders. Screens drawn with the kit in ../faq-demos.js; names and amounts are sample data. */
(function () {
    'use strict';
    const { K, g, ic, money } = window.FAQ_DEMO_KIT;
    const D = window.FAQ_DEMOS;

    const at = (a) => (a ? ` data-a="${a}"` : '');
    // Something that appears later: a hidden wrapper that a tap's fx shows
    const later = (a, html) => `<div${at(a)} style="display:none">${html}</div>`;
    const orange = (html) => `<span style="color:#f60;display:flex">${html}</span>`;
    const val = (t) => `<span class="fd-v">${t}</span><span class="fd-end">${ic('down', 13)}</span>`;
    const flv = (l, t) => `<span class="fd-fl">${l}</span>` + val(t);
    const sales = () => K.home({ title: 'Sales', tab: 0 });

    // The app's "transgender" icon (Material), used for Gender
    const TG = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' +
        '<circle cx="12" cy="11" r="4"/><path d="M15 8l5-5M16.5 3H20v3.5"/><path d="M9 8L4 3M4 6.5V3h3.5M5.5 7.5l2-2"/><path d="M12 15v6M9.5 18.5h5"/></svg>';

    // A dropdown with the round icon in front; the icon fills orange once a value is picked.
    // o: { a, ph, val, icon (html), filled }
    const dropRow = (o) => `<div class="fd-cr">` +
        `<span class="fd-circ"${at(o.a + 'c')}${o.filled ? ' style="display:none"' : ''}>${o.icon}</span>` +
        `<span class="fd-circ fd-fill"${at(o.a + 'cf')}${o.filled ? '' : ' style="display:none"'}>${o.icon}</span>` +
        K.input({ ph: o.ph, val: o.val, end: 'down', a: o.a }) + '</div>';
    // Tap fx: pick a value in a dropRow's open list
    const pick = (a, list, v) => ({ hide: [list, a + 'c'], show: a + 'cf', text: [a, val(v)] });

    // "Add more info" (closed)
    const moreInfo = (a) => `<div class="fd-in" style="margin-top:8px;border-color:var(--fd-peach-line);border-width:1.5px"${at(a || 'more')}><span class="fd-v" style="color:#333">Add more info</span><span class="fd-end" style="color:#f60">${ic('down', 13, 2.6)}</span></div>`;

    // A pop-up from the bottom (title, message, two buttons), e.g. the gender and birthday reminders
    const choice = (base, title, msg, l, r, o = {}) => K.sheet(base,
        K.h(title, { big: true }) + K.lead(msg) + K.gap(4) +
        K.split(K.btn(l, { kind: 'line', size: 'mid', a: o.lA }), K.btn(r, { size: 'mid', a: o.rA })));

    // ═══ Customers ═════════════════════════════════════════════════════════
    const custMenu = (item, scroll) => K.menu(sales(), { open: ['Customer'], scroll: scroll === undefined ? 150 : scroll, active: item });

    function newCustomer(o = {}) {
        return K.page({ left: 'back', title: 'New Customer' },
            K.input({ icon: 'newCustomer', ph: 'First Name', fl: 'First Name', val: o.first, a: 'first' }) +
            K.input({ icon: 'newCustomer', ph: 'Last Name', fl: 'Last Name', val: o.last, a: 'last' }) +
            K.input({ icon: 'mobile', ph: 'Mobile Number', fl: 'Mobile Number', val: o.mobile, a: 'mobile' }) +
            dropRow({ a: 'gender', ph: 'Gender', val: o.gender, icon: TG, filled: !!o.gender }) +
            later('gdd', K.ddList([['Male', 'g-male'], ['Female', 'g-female']], { top: 262, left: 50 })) +
            K.date({ ph: 'Birthday', val: o.bday, a: 'bday' }) +
            (o.open
                ? `<div class="fd-card fd-white fd-bord" style="margin-top:8px;gap:6px;display:flex;flex-direction:column"><div class="fd-split" style="font-size:10px;color:#333;padding:2px 4px">Add more info${orange(ic('up', 13, 2.6))}</div>` +
                    K.input({ icon: 'email', ph: 'Email', fl: 'Email', a: 'email' }) + K.input({ icon: 'area', ph: 'Address', fl: 'Address' }) +
                    K.input({ icon: 'mobile', ph: 'Extra Mobile Number' }) + '</div>'
                : moreInfo()),
            K.btn('Add Customer', { icon: 'newCustomer', size: 'mid', a: 'save' }));
    }

    // The birthday picker (month, day, and the year if known)
    const bdaySheet = (base, o = {}) => K.sheet(base,
        K.h('Birthday', { big: true }) + K.note('The year is optional.') +
        K.input({ fl: 'Month', flShow: true, ph: '', val: o.month, end: 'down', a: 'month' }) +
        K.two(K.input({ fl: 'Day', flShow: true, ph: '', val: o.day, end: 'down', a: 'day' }),
            K.input({ fl: 'Year', flShow: true, val: 'No year', end: 'down', a: 'year' })) + K.gap(4) +
        K.split(K.btn('Cancel', { kind: 'line', size: 'mid' }), K.btn('Done', { kind: 'off', size: 'mid', a: 'doneoff' }) + K.btn('Done', { size: 'mid', a: 'done', style: 'display:none' })), { x: false });

    D['add-customer'] = {
        title: 'Adding a customer',
        steps: [
            {
                cap: 'Open the **Menu**, open **Customer** and tap **New Customer**.',
                s: custMenu('New Customer'),
                enter: 'up',
                acts: [['tap', 'mi-new-customer']],
            },
            {
                cap: 'Type the customer’s **First Name**, **Last Name** and **Mobile Number**.',
                s: newCustomer(),
                acts: [['type', 'first', 'Ada'], ['type', 'last', 'Okoro'], ['type', 'mobile', '08031234567']],
            },
            {
                cap: 'Choose the **Gender**: **Male** or **Female**. ShopKite needs it to save the customer.',
                acts: [['tap', 'gender', { show: 'gdd' }], ['tap', 'g-female', pick('gender', 'gdd', 'Female')]],
            },
            {
                cap: 'To save their birthday, tap **Pick date**, choose the month and day (the year is optional) and tap **Done**.',
                s: bdaySheet(newCustomer({ first: 'Ada', last: 'Okoro', mobile: '08031234567', gender: 'Female' })),
                enter: 'up',
                acts: [['tap', 'month', { text: ['month', flv('Month', 'December')] }], ['tap', 'day', { text: ['day', flv('Day', '7')], hide: 'doneoff', show: 'done' }], ['tap', 'done']],
            },
            {
                cap: '**Add more info** holds the email, address, extra mobile number and location, if you want them. Tap **Add Customer**.',
                s: newCustomer({ first: 'Ada', last: 'Okoro', mobile: '08031234567', gender: 'Female', bday: '7 December', open: true }),
                enter: 'none',
                acts: [['tap', 'save']],
            },
            {
                cap: '**New Customer Added Successfully.** **Continue** opens your list of customers.',
                s: K.ok('New Customer Added Successfully'),
                enter: 'fade',
                acts: [],
            },
        ],
    };

    // ── Attaching a customer to a sale ──
    const ci = (o) => K.cartItem(Object.assign({ bin: false }, o));
    const jeans = { name: 'Jeans', size: '2g', amount: '₦18,000.00', qty: 1, total: '₦18,000.00' };
    const confirm = (cust) => K.cart(ci(jeans), { kind: 'confirm', total: '₦18,000.00', cust });

    const custRow = (name, phone, k, on) => `<div${at(on ? 'c-' + k + '-on' : 'c-' + k)} style="display:${on ? 'none' : 'flex'};align-items:center;gap:9px;padding:5px 10px;${on ? 'background:var(--fd-peach);' : ''}">` +
        (on ? `<span style="width:14px;height:14px;border-radius:50%;background:#f60;color:#fff;display:flex;align-items:center;justify-content:center">${ic('check', 8, 3)}</span>` : orange(ic('user', 14))) +
        `<div style="font-size:9.5px;color:#333">${name}${phone ? `<span style="display:block;font-size:7.5px;color:#777">${phone}</span>` : ''}</div></div>`;
    const attachTabs = (on) => `<div style="display:grid;grid-template-columns:1fr 1fr;gap:6px">` +
        ['Existing customer', 'New customer'].map((t, i) => `<span class="fd-b ${i === on ? '' : 'fd-white'}"${at('ct' + i)} style="${i === on ? '' : 'border:1px solid var(--fd-peach-line);color:#f60'}">${t}</span>`).join('') + '</div>';
    const attachExisting = (base, hasCust) => K.sheet(base,
        K.h('Attach a customer', { big: true }) + attachTabs(0) +
        K.input({ icon: 'search', fl: 'Search customers', flShow: true, ph: 'Name or phone number', a: 'csearch' }) +
        `<div class="fd-card fd-white fd-bord" style="padding:4px 0">` +
        custRow('Ada Okoro', '08031234567', 'ada') + custRow('Ada Okoro', '08031234567', 'ada', true) +
        `<div${at('c-rest')}>` + custRow('Bola Ade', '08029876543', 'bola') + custRow('Chidi Eze', '', 'chidi') + '</div></div>' +
        K.gap(4) + K.split(K.btn(hasCust ? 'Remove customer' : 'Cancel', { kind: 'line', size: 'mid' }),
            K.btn('Attach customer', { kind: 'off', size: 'mid', a: 'attoff' }) + K.btn('Attach customer', { size: 'mid', a: 'attach', style: 'display:none' })));
    const chip = (t, a) => `<span class="fd-tag fd-ghost"${at(a)} style="font-size:9px;padding:3px 10px">${t}</span>`;
    const attachNew = (base) => K.sheet(base,
        K.h('Attach a customer', { big: true }) + attachTabs(1) +
        K.input({ fl: 'Customer name', ph: 'Customer name', a: 'cname' }) +
        `<div style="display:flex;align-items:center;gap:6px;font-size:9.5px;color:#777;padding:0 6px">Choose a gender${chip('Male', 'gm')}<span class="fd-tag"${at('gm-on')} style="font-size:9px;padding:3px 10px;display:none">Male</span>${chip('Female', 'gf')}</div>` +
        K.input({ fl: 'Phone number (optional)', ph: 'Phone number (optional)', a: 'cphone' }) +
        K.gap(4) + K.split(K.btn('Remove customer', { kind: 'line', size: 'mid' }),
            K.btn('Attach customer', { kind: 'off', size: 'mid', a: 'addoff' }) + K.btn('Add &amp; attach', { size: 'mid', a: 'addattach', style: 'display:none' })));

    D['attach-customer'] = {
        title: 'Attaching a customer to a sale',
        steps: [
            {
                cap: 'Make the sale as usual and tap **Continue**. On the confirm list, tap **Customer**.',
                s: confirm(),
                acts: [['tap', 'customer']],
            },
            {
                cap: 'Under **Existing customer**, search by name or phone number, tap the customer and tap **Attach customer**.',
                s: attachExisting(confirm()),
                enter: 'up',
                acts: [['type', 'csearch', 'Ada', { hide: 'c-rest' }], ['tap', 'c-ada', { hide: ['c-ada', 'attoff'], show: ['c-ada-on', 'attach'] }], ['tap', 'attach']],
            },
            {
                cap: 'The customer’s name shows above the buttons. To attach someone else, tap **Customer** again.',
                s: confirm('Ada Okoro'),
                enter: 'none',
                acts: [['tap', 'customer']],
            },
            {
                cap: 'Someone new? Open **New customer**, type their name, choose **Male** or **Female**, add a phone number if you like, and tap **Add & attach**.',
                s: attachNew(confirm('Ada Okoro')),
                enter: 'up',
                acts: [['type', 'cname', 'Emeka Obi'], ['tap', 'gm', { hide: ['gm', 'addoff'], show: ['gm-on', 'addattach'] }], ['type', 'cphone', '08051112233'], ['tap', 'addattach']],
            },
            {
                cap: 'The new customer is saved and attached to the sale. Tap **Continue** to take payment.',
                s: confirm('Emeka Obi'),
                enter: 'none',
                acts: [['tap', 'continue']],
            },
        ],
    };

    // ── Customers list, details and Update Customer ──
    const custLi = (name, sub, a, note) => K.li({ title: name, sub, em: note, a });
    const custList = (rows, o = {}) => K.page({ left: 'back', title: 'Customers' },
        K.sum(`Total customers: <b>${o.total || 3}</b>`) +
        K.search({ circ: 'listOfCustomers', drop: 'Order list by...' }) +
        (o.banner ? `<div class="fd-card" style="border:1px solid #f60;display:flex;align-items:center;gap:8px;font-size:8.5px;color:#333">${orange(TG)}<span style="flex:1">${o.banner}</span><b style="color:#f60;font-size:8.5px">Show all</b></div>` : '') +
        rows,
        K.btn('Add New Customer', { icon: 'newCustomer', size: 'mid', a: 'addnew' }));
    const allCustomers = () => custList(
        custLi('Ada Okoro', '08031234567', 'cu-ada') + custLi('Bola Ade', '08029876543', 'cu-bola') + custLi('Chidi Eze', '1 sale - ₦1,200.00', 'cu-chidi'));

    const custDetails = (o) => K.top({ left: 'back' }) +
        `<div class="fd-pg fd-mid" style="gap:12px">` + `<div class="fd-t1" style="padding:0">${o.name}</div>` +
        K.card(K.kv('Mobile', o.mobile) + K.kv('Extra Mobile', '-') + K.kv('Email Address', o.email || '-') +
            K.kv('Gender', o.gender) + K.kv('Birthday', o.bday || '-') + K.kv('Address', o.address || '-'), { style: 'align-self:stretch' }) +
        K.btn('Edit', { size: 'mid', a: 'edit', style: 'min-width:60px' }) + '</div>';

    function updateCustomer(o = {}) {
        return K.page({ left: 'back', title: 'Update Customer' },
            K.input({ icon: 'newCustomer', fl: 'First Name', val: o.first }) +
            K.input({ icon: 'newCustomer', fl: 'Last Name', val: o.last }) +
            K.input({ icon: 'email', ph: 'email', fl: 'email', val: o.email, a: 'email' }) +
            K.input({ icon: 'mobile', fl: 'Mobile Number', val: o.mobile, a: 'mobile' }) +
            dropRow({ a: 'gender', ph: o.missing ? 'Gender (not recorded yet)' : 'Gender', val: o.gender, icon: TG, filled: !!o.gender }) +
            later('gdd', K.ddList([['Male', 'g-male'], ['Female', 'g-female']], { top: 305, left: 50 })) +
            K.date({ ph: 'Birthday', val: o.bday }) + moreInfo(),
            K.btn('Update Customer', { icon: 'newCustomer', size: 'mid', kind: 'off', a: 'saveoff', style: o.gender ? 'display:none' : '' }) +
            K.btn('Update Customer', { icon: 'newCustomer', size: 'mid', a: 'save', style: o.gender ? '' : 'display:none' }));
    }

    D['update-customer'] = {
        title: 'Updating a customer',
        steps: [
            {
                cap: 'Open the **Menu**, open **Customer** and tap **List of Customers**.',
                s: custMenu('List of Customers'),
                enter: 'up',
                acts: [['tap', 'mi-list-of-customers']],
            },
            {
                cap: 'Tap the customer. (Use **Search** or **Order list by...** to find them.)',
                s: allCustomers(),
                acts: [['tap', 'cu-ada']],
            },
            {
                cap: 'Their details open. Tap **Edit**.',
                s: custDetails({ name: 'Ada Okoro', mobile: '08031234567', gender: 'Female', bday: '7 December' }),
                acts: [['tap', 'edit']],
            },
            {
                cap: 'Change what you need, for example add an email address.',
                s: updateCustomer({ first: 'Ada', last: 'Okoro', mobile: '08031234567', gender: 'Female', bday: '7 December' }),
                acts: [['type', 'email', 'ada.okoro@gmail.com']],
            },
            {
                cap: 'Tap **Update Customer**.',
                acts: [['tap', 'save']],
            },
            {
                cap: '**Customer Updated Successfully.** **Continue** takes you back to your customers.',
                s: K.ok('Customer Updated Successfully'),
                enter: 'fade',
                acts: [],
            },
        ],
    };

    // ── Birthdays ──
    const cake = (s) => `<span style="color:#f60;display:flex"><svg width="${s}" height="${s}" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 6a2 2 0 0 0 2-2c0-.4-.1-.7-.3-1L12 0l-1.7 3c-.2.3-.3.6-.3 1a2 2 0 0 0 2 2zm4.6 10-1.1-1.1-1.1 1.1a3.3 3.3 0 0 1-4.6 0l-1-1.1-1.2 1.1A3.2 3.2 0 0 1 5.3 17 3.2 3.2 0 0 1 4 16.7V21a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-4.3a3.3 3.3 0 0 1-3.4-.7zM18 9h-5V7h-2v2H6a3 3 0 0 0-3 3v1.5c0 1.1.9 2 2 2 .5 0 1-.2 1.4-.6l2.1-2.1 2.1 2.1c.8.8 2.1.8 2.8 0l2.1-2.1 2.1 2.1c.4.4.9.6 1.4.6 1.1 0 2-.9 2-2V12a3 3 0 0 0-3-3z"/></svg></span>`;
    const bday = (date, name, o = {}) => `<div class="fd-li"${at(o.a)} style="${o.today ? 'border:1.5px solid #f60;background:#ffe9dc;' : ''}gap:9px">` +
        (o.today ? cake(16) : '') + `<div class="fd-li-m"><b>${date}</b><span>${name}</span></div>` +
        (o.today ? K.tag('Today') : o.days ? `<span style="font-size:8px;font-weight:700;color:#f60">In ${o.days} day${o.days === 1 ? '' : 's'}</span>` : '') + '</div>';
    const birthdays = () => K.page({ left: 'back', title: `<span style="display:inline-flex;align-items:center;gap:4px">${cake(17)}Customer Birthdays</span>` },
        K.sum('Total birthdays: <b>4</b>') +
        K.search({ circ: 'listOfCustomers', drop: 'Order list by...', dropA: 'order' }) +
        later('odd', K.ddList(['Alphabetical', 'Recent', 'Oldest'], { a: 'o-', top: 150, left: 120 })) +
        bday('7th December', 'Ada Okoro', { today: true, a: 'b-ada' }) + bday('8th December', 'Bola Ade', { days: 1 }) +
        bday('14th December', 'Chidi Eze', { days: 7 }) + bday('10th January', 'Emeka Obi'));

    D['birthdays'] = {
        title: 'Customer birthdays',
        steps: [
            {
                cap: 'Open the **Menu**, open **Customer** and tap **Birthdays**.',
                s: custMenu('Birthdays'),
                enter: 'up',
                acts: [['tap', 'mi-birthdays']],
            },
            {
                cap: '**Customer Birthdays** lists the next birthdays first. Today’s are marked **Today**; those in the next 7 days show **In N days**.',
                s: birthdays(),
                acts: [['wait', 600]],
            },
            {
                cap: 'Use **Search**, or **Order list by...** to sort the list.',
                acts: [['tap', 'order', { show: 'odd' }], ['tap', 'o-0', { hide: 'odd', text: ['order', val('Alphabetical')] }]],
            },
            {
                cap: 'Tap a birthday to open the customer’s details. Birthdays are added when you add or edit a customer.',
                s: birthdays(),
                enter: 'none',
                acts: [['tap', 'b-ada']],
            },
            {
                cap: 'On a birthday (and 7 days before), ShopKite reminds you once a day when the **Sales** page opens.',
                s: choice(sales(), 'Customer birthday today',
                    'Today is the birthday of Ada Okoro.<br><br>In 7 days (14th December), it is the birthday of Chidi Eze.<br><br>A kind word or a small treat keeps customers coming back.',
                    'Close', 'View birthdays', { rA: 'view' }),
                enter: 'up',
                acts: [['tap', 'view']],
            },
            {
                cap: '**View birthdays** opens **Customer Birthdays**.',
                s: birthdays(),
                acts: [],
            },
        ],
    };

    // ── Customers without a gender ──
    const missingList = () => custList(
        custLi('Bola Ade', '08029876543', 'cu-bola', 'Gender not specified') + custLi('Chidi Eze', '1 sale - ₦1,200.00', 'cu-chidi', 'Gender not specified'),
        { banner: '2 customers have no gender recorded. Open each and choose Male or Female.' });

    D['customer-gender'] = {
        title: 'Adding customers’ gender',
        steps: [
            {
                cap: 'If some customers have no gender (the old app didn’t ask for it), ShopKite asks for it. Tap **Show customers**.',
                s: choice(sales(), 'Add your customers’ gender',
                    '2 customers have no gender recorded. The old app didn’t ask for it, but ShopKite now needs it for every customer.<br><br>Open the customers and choose <b>Male</b> or <b>Female</b> when you can.',
                    'Later', 'Show customers', { rA: 'show' }),
                enter: 'up',
                acts: [['tap', 'show']],
            },
            {
                cap: 'Only the customers without a gender are shown (**Show all** brings back the rest). Tap one.',
                s: missingList(),
                acts: [['tap', 'cu-bola']],
            },
            {
                cap: 'Tap **Edit**.',
                s: custDetails({ name: 'Bola Ade', mobile: '08029876543', gender: 'Not specified' }),
                acts: [['tap', 'edit']],
            },
            {
                cap: 'Open **Gender (not recorded yet)** and choose **Male** or **Female**. **Update Customer** turns orange.',
                s: updateCustomer({ first: 'Bola', last: 'Ade', mobile: '08029876543', missing: true }),
                acts: [['tap', 'gender', { show: 'gdd' }], ['tap', 'g-male', Object.assign(pick('gender', 'gdd', 'Male'), { hide: ['gdd', 'genderc', 'saveoff'], show: ['gendercf', 'save'] })]],
            },
            {
                cap: 'Tap **Update Customer**.',
                acts: [['tap', 'save']],
            },
            {
                cap: '**Customer Updated Successfully.** Do the same for the other customers on the list.',
                s: K.ok('Customer Updated Successfully'),
                enter: 'fade',
                acts: [],
            },
        ],
    };

    // ═══ Online orders: delivery agents and rates ══════════════════════════
    const ordMenu = (item) => K.menu(sales(), { open: ['Online Orders'], scroll: 190, active: item });
    // A dropdown with a round glyph in front (filled once picked)
    const gDrop = (a, ph, glyph, v) => dropRow({ a, ph, val: v, icon: g(glyph), filled: !!v });
    const gPick = (a, v) => ({ hide: a + 'c', show: a + 'cf', text: [a, val(v)] });

    // ── Delivery agents ──
    const agentsList = (rows) => K.page({ left: 'back', title: 'Delivery Agents' }, rows,
        K.btn('Add Delivery Agent', { icon: 'deliveryAgents', size: 'mid', a: 'addagent' }));
    const agentForm = (o = {}) => K.page({ left: 'back', title: 'Add Delivery Agent' },
        K.input({ icon: 'myBranches', ph: o.biz ? 'Business Name' : 'Business Name (businesses only)', fl: o.biz ? 'Business Name' : 'Business Name (businesses only)', a: 'bname' }) +
        K.input({ icon: 'newCustomer', ph: 'First Name', fl: 'First Name', val: o.first, a: 'first' }) +
        K.input({ icon: 'newCustomer', ph: 'Last Name', fl: 'Last Name', val: o.last, a: 'last' }) +
        K.input({ icon: 'mobile', ph: o.biz ? 'Business Contact' : 'Mobile', fl: o.biz ? 'Business Contact' : 'Mobile', val: o.mobile, a: 'mobile' }) +
        K.input({ icon: 'mobile', ph: o.biz ? 'Business Number' : 'Other Mobile (optional)' }) +
        gDrop('btype', 'Business Type', 'myBranches', o.biz ? 'Business' : '') +
        later('tdd', K.ddList([['Individual', 't-ind'], ['Business', 't-biz']], { top: 345, left: 50 })) +
        K.input({ icon: 'email', ph: 'Email', fl: 'Email', a: 'email' }) +
        K.input({ icon: 'email', ph: 'Payment Details (optional)', fl: 'Payment Details (optional)', a: 'pay' }),
        K.btn('Add Delivery Agent', { icon: 'profile', size: 'mid', kind: 'off', a: 'saveoff' }) +
        K.btn('Add Delivery Agent', { icon: 'profile', size: 'mid', a: 'save', style: 'display:none' }));
    const pill = (glyph, t) => `<span class="fd-tag" style="color:#fff;font-size:9px;padding:3px 10px;display:inline-flex;align-items:center;gap:4px;align-self:flex-start">${g(glyph)}${t}</span>`;
    const pkv = (label, html, a) => `<div class="fd-kv"${at(a)}><span>${label}</span>${html}</div>`;

    D['delivery-agent'] = {
        title: 'Adding a delivery agent',
        steps: [
            {
                cap: 'Open the **Menu**, open **Online Orders** and tap **Delivery Agents**.',
                s: ordMenu('Delivery Agents'),
                enter: 'up',
                acts: [['tap', 'mi-delivery-agents']],
            },
            {
                cap: 'Your delivery agents are listed here. Tap **Add Delivery Agent**.',
                s: agentsList(K.li({ title: 'GIG Logistics', sub: 'Femi Ojo' })),
                acts: [['tap', 'addagent']],
            },
            {
                cap: 'Type the contact’s **First Name**, **Last Name** and **Mobile** number.',
                s: agentForm(),
                acts: [['type', 'first', 'Musa'], ['type', 'last', 'Bello'], ['type', 'mobile', '08123456789']],
            },
            {
                cap: 'Choose the **Business Type**: **Individual** for a rider, or **Business** for a delivery company.',
                acts: [['tap', 'btype', { show: 'tdd' }], ['tap', 't-biz', Object.assign(gPick('btype', 'Business'), { hide: ['tdd', 'btypec'] })]],
            },
            {
                cap: 'For a business, the **Business Name** is needed. Add an **Email** and **Payment Details** if you like, then tap **Add Delivery Agent**.',
                s: agentForm({ biz: true, first: 'Musa', last: 'Bello', mobile: '08123456789' }),
                enter: 'none',
                acts: [['type', 'bname', 'Swift Dispatch'], ['type', 'email', 'swiftdispatch@gmail.com', { hide: 'saveoff', show: 'save' }], ['tap', 'save']],
            },
            {
                cap: '**Delivery Agent Added Successfully.** Tap **Continue**.',
                s: K.ok('Delivery Agent Added Successfully'),
                enter: 'fade',
                acts: [['tap', 'continue']],
            },
            {
                cap: 'Tap an agent to see their details.',
                s: agentsList(K.li({ title: 'GIG Logistics', sub: 'Femi Ojo' }) + K.li({ title: 'Swift Dispatch', sub: 'Musa Bello', a: 'ag-swift' })),
                enter: 'back',
                acts: [['tap', 'ag-swift']],
            },
            {
                cap: 'Change them with **Edit Delivery Agent**, or remove them with **Delete Delivery Agent** (you’ll enter your PIN).',
                s: K.top({ left: 'back' }) + `<div class="fd-pg fd-mid" style="gap:12px"><div class="fd-t1" style="padding:0">Swift Dispatch</div>` +
                    K.card(K.kv('Name', 'Musa Bello') + K.kv('Business Mobile', '08123456789') + K.kv('Other Mobile', '-') +
                        K.kv('Email', 'swiftdispatch@gmail.com') + K.kv('Business Type', 'Business'), { style: 'align-self:stretch' }) +
                    K.btn('Edit Delivery Agent', { size: 'mid', a: 'edit' }) + K.btn('Delete Delivery Agent', { kind: 'line', size: 'mid', a: 'del' }) + '</div>',
                acts: [['wait', 400]],
            },
        ],
    };

    // ── Delivery rates ──
    const rateRow = (place, cost, a) => K.li({ title: place, right: `<span style="color:#f60;font-weight:700;white-space:nowrap">${cost}</span>`, a });
    const ratesList = (rows) => K.page({ left: 'back', title: 'Delivery Rates' }, rows,
        K.btn('Add Delivery Rate', { icon: 'deliveryRates', size: 'mid', a: 'addrate' }));
    const rateForm = () => K.page({ left: 'back', title: 'Add Delivery Rate' },
        K.input({ icon: 'myBranches', ph: 'Delivery Cost (₦)', fl: 'Delivery Cost (₦)', a: 'cost' }) +
        gDrop('country', 'Country', 'country') + gDrop('state', 'State', 'stateProvince') +
        gDrop('city', 'City', 'stateProvince') + gDrop('area', 'Area', 'area'),
        K.btn('Add Delivery Rate', { icon: 'profile', size: 'mid', kind: 'off', a: 'saveoff' }) +
        K.btn('Add Delivery Rate', { icon: 'profile', size: 'mid', a: 'save', style: 'display:none' }));

    D['delivery-rate'] = {
        title: 'Setting a delivery rate',
        steps: [
            {
                cap: 'Open the **Menu**, open **Online Orders** and tap **Delivery Rates**.',
                s: ordMenu('Delivery Rates'),
                enter: 'up',
                acts: [['tap', 'mi-delivery-rates']],
            },
            {
                cap: 'Your delivery rates are listed here. Tap **Add Delivery Rate**.',
                s: ratesList(rateRow('Lagos', '₦3,000.00')),
                acts: [['tap', 'addrate']],
            },
            {
                cap: 'Enter the **Delivery Cost (₦)**.',
                s: rateForm(),
                acts: [['type', 'cost', '1,500']],
            },
            {
                cap: 'Choose the place: **Country**, then **State**, **City** and **Area** as far as you need. The rate is for the last one you choose.',
                acts: [['tap', 'country', gPick('country', 'Nigeria')], ['tap', 'state', gPick('state', 'Lagos')],
                    ['tap', 'city', Object.assign(gPick('city', 'Ikeja'), { hide: ['cityc', 'saveoff'], show: ['citycf', 'save'] })]],
            },
            {
                cap: 'Tap **Add Delivery Rate**.',
                acts: [['tap', 'save']],
            },
            {
                cap: '**Delivery Rate Added Successfully.** Tap **Continue**.',
                s: K.ok('Delivery Rate Added Successfully'),
                enter: 'fade',
                acts: [['tap', 'continue']],
            },
            {
                cap: 'The rate is listed, and orders to that place get this delivery fee. Tap a rate to change or delete it.',
                s: ratesList(rateRow('Ikeja, Lagos', '₦1,500.00') + rateRow('Lagos', '₦3,000.00')),
                enter: 'back',
                acts: [['wait', 400]],
            },
        ],
    };

    // ═══ Orders ════════════════════════════════════════════════════════════
    const ORD = {
        ada: ['Ada Okoro', 'MEG-ORDR-003', '₦4,000.00', 'Pending', 'Ikeja'],
        bola: ['Bola Ade', 'MEG-ORDR-002', '₦18,900.00', 'Delivered', 'Surulere'],
        chidi: ['Chidi Eze', 'MEG-ORDR-001', '₦4,800.00', 'Expired', 'Yaba'],
    };
    const ordRow = (k) => {
        const [n, no, amt, st, city] = ORD[k];
        return K.li({ title: n, sub: `Order No.: <b style="font-weight:500;color:#555">${no}</b> <span style="color:#ffc9a6">|</span> Amount <b style="color:#333">${money(amt)}</b>`, tags: [[st], [city, 'ghost']], a: 'o-' + k });
    };
    const ordersList = (keys, o = {}) => K.page({ left: 'back', title: 'Orders' },
        K.sum(`Total orders: <b>${o.total || 3}</b>`) +
        `<div class="fd-sr">${K.input({ icon: 'search', ph: 'Search order number', a: 'osearch', style: 'flex:1' })}` +
        K.btn('Customer', { kind: 'line', icon: 'user', a: 'ocust' }) +
        `<span class="fd-b"${at('ocust-on')} style="display:none">${ic('user', 11)}Chidi Eze ${ic('x', 9, 3)}</span></div>` +
        K.drop({ circ: 'deliveryStatus', ph: 'Order list by...', a: 'osort' }) +
        later('sdd', K.ddList(['Alphabetical', 'Recent', 'Oldest'], { a: 'os-', top: 195, left: 60 })) +
        keys.map(ordRow).join(''),
        K.btn('Add new order', { icon: 'plus', size: 'mid', a: 'addorder' }));

    // Order details
    const itemsCard = (o = {}) => K.card(`<div style="font-size:9px;color:#999;margin-bottom:3px">Items Ordered</div>` +
        `<div class="fd-split" style="font-size:9.5px;color:#333"><span>Coca Cola Plastic Bottle<small style="display:block;color:#999;font-size:8px">6 x ₦400.00</small></span><span>₦2,400.00</span></div>` +
        (o.noDelivery ? '' : `<div class="fd-split" style="font-size:9.5px;color:#333;margin-top:4px"><span>Delivery fee</span><span>₦1,500.00</span></div>`) +
        `<div class="fd-split" style="font-size:9.5px;color:#333;margin-top:4px"><span>Service charge</span><span>₦100.00</span></div>` +
        `<div class="fd-split" style="font-size:10px;color:#222;font-weight:700;margin-top:6px;padding-top:5px;border-top:1px solid #f3e0d6"><span>Total</span><span>${o.total || '₦4,000.00'}</span></div>`);
    const linkCard = () => K.card(`<div style="font-size:8.5px;color:#999">Order link (to pay for it)</div>` +
        `<div style="font-size:9.5px;color:#f60;margin:3px 0">https://shopkite.com.ng/megastores/checkout/0193-a7f2</div>` +
        `<div style="display:flex;justify-content:flex-end;gap:14px;font-size:9.5px;font-weight:600;color:#f60"><span${at('copy')} style="display:flex;gap:3px;align-items:center">${ic('copy', 11)}Copy</span><span${at('share')} style="display:flex;gap:3px;align-items:center">${ic('share', 11)}Share</span></div>`);
    const agentCard = () => K.card(K.kv('Delivery Agent', `<span style="display:inline-flex;gap:4px;align-items:center">${g('deliveryAgents')}Swift Dispatch</span>`) +
        pkv('Delivery Agent Mobile', pill('mobile', '+2348123456789')) + pkv('Delivery Agent Email', pill('email', 'swiftdispatch@gmail.com')));
    const custCard = () => K.card(K.kv('Customer Name', `<span style="display:inline-flex;gap:4px;align-items:center">${orange(g('newCustomer'))}Ada Okoro</span>`) +
        K.kv('Customer Address', '12 Allen Avenue') + pkv('Customer Mobile', `<span${at('cmob')} style="display:flex">${pill('mobile', '+2348031234567')}</span>`) +
        pkv('Customer Email', pill('email', 'ada.okoro@gmail.com')));
    const statusRow = (v, o = {}) => dropRow({ a: 'status', ph: 'Set Delivery Status', val: v, icon: g('deliveryStatus'), filled: !!v });
    const orderPage = (body, o = {}) => K.page({ left: 'back', title: o.title || 'Order MEG-ORDR-003', scroll: 'dsc' }, body,
        o.foot === false ? '' : K.split(K.btn('Print / Share', { kind: 'line', size: 'mid', icon: 'print' }),
            K.btn('Update Order', { size: 'mid', kind: 'off', icon: 'deliveryStatus', a: 'updoff' }) + K.btn('Update Order', { size: 'mid', icon: 'deliveryStatus', a: 'update', style: 'display:none' })));
    const adaOrder = () => orderPage(linkCard() + agentCard() + custCard() + itemsCard() +
        gDrop('oagent', 'Delivery Agent (optional)', 'deliveryAgents', 'Swift Dispatch') + statusRow('Pending')) +
        later('stdd', K.ddList(['Pending', 'Processing', 'In Transit', 'Delivered', 'Cancelled'], { a: 'st-', top: 322, left: 60 }));
    const contactSheet = (base) => K.sheet(base, K.h('Select an option', { big: true }) +
        K.btn('Call this line', { size: 'full', icon: 'mobile' }) + K.btn('Send SMS', { size: 'full', icon: 'email' }) +
        K.btn('Chat on WhatsApp', { size: 'full', icon: 'chatSupport' }) + K.btn('Cancel', { kind: 'line', size: 'mid', a: 'ccancel' }));

    D['order-status'] = {
        title: 'Checking and updating an order',
        steps: [
            {
                cap: 'Open the **Menu**, open **Online Orders** and tap **Orders**.',
                s: ordMenu('Orders'),
                enter: 'up',
                acts: [['tap', 'mi-orders']],
            },
            {
                cap: 'Each order shows its number, amount, status and city. Tap an order.',
                s: ordersList(['ada', 'bola', 'chidi']),
                acts: [['tap', 'o-ada']],
            },
            {
                cap: 'At the top is the **Order link** the customer pays with: **Copy** it or **Share** it. Below are the **Delivery Agent** and the customer; tap the customer’s mobile number to contact them.',
                s: adaOrder(),
                acts: [['tap', 'copy'], ['scroll', 'dsc', 150], ['tap', 'cmob']],
            },
            {
                cap: 'Choose **Call this line**, **Send SMS** or **Chat on WhatsApp**.',
                acts: [['scroll', 'dsc', 150], ['tap', 'cmob']],
            },
            {
                cap: 'Scroll down to the items. Change the **Delivery Agent** if needed, and set the status: **Pending**, **Processing**, **In Transit**, **Delivered** or **Cancelled**.',
                s: adaOrder(),
                enter: 'none',
                acts: [['scroll', 'dsc', 330], ['tap', 'status', { show: 'stdd' }], ['tap', 'st-2', { hide: ['stdd', 'updoff'], show: 'update', text: ['status', val('In Transit')] }]],
            },
            {
                cap: 'Tap **Update Order**. A **Delivered** order is also recorded as a sale.',
                acts: [['tap', 'update']],
            },
            {
                cap: '**Order Updated Successfully.**',
                s: K.ok('Order Updated Successfully'),
                enter: 'fade',
                acts: [],
            },
            {
                cap: 'An order not paid for within 7 days **expires**: its link and agent are gone and its status can no longer be changed.',
                s: orderPage(custCard().replace(/Ada Okoro/g, 'Chidi Eze').replace(/ada\.okoro/g, 'chidi.eze') + itemsCard({ total: '₦4,800.00' }).replace('₦4,000.00', '₦4,800.00') +
                    `<div style="display:flex;gap:6px;font-size:8.5px;color:#f60">${ic('clock', 13)}<span>This order has expired: it wasn’t paid for within 7 days of being placed. Its status can no longer be changed.</span></div>` +
                    statusRow('Expired'), { title: 'Order MEG-ORDR-001', foot: false }),
                acts: [['scroll', 'dsc', 30]],
            },
        ],
    };
    // contact sheet shown over the details at step 4
    D['order-status'].steps[3].s = contactSheet(adaOrder());
    D['order-status'].steps[3].enter = 'up';
    D['order-status'].steps[3].acts = [['tap', 'ccancel']];

    // ── Finding an order ──
    const pickSheet = (base) => K.sheet(base, K.h('Orders for', { big: true }) +
        K.input({ icon: 'search', ph: 'Type to search' }) +
        `<div class="fd-card fd-white fd-bord" style="padding:2px 0">` +
        ['Ada Okoro', 'Bola Ade', 'Chidi Eze'].map((n) => `<div${at('p-' + slugName(n))} style="padding:7px 12px;font-size:10px;color:#333;border-bottom:1px solid #f6e6dc">${n}</div>`).join('') + '</div>');
    const slugName = (n) => n.split(' ')[0].toLowerCase();

    D['find-order'] = {
        title: 'Finding an order',
        steps: [
            {
                cap: 'Open the **Menu**, open **Online Orders** and tap **Orders**.',
                s: ordMenu('Orders'),
                enter: 'up',
                acts: [['tap', 'mi-orders']],
            },
            {
                cap: 'Type any part of the order number in **Search order number**.',
                s: ordersList(['ada', 'bola', 'chidi']),
                acts: [['type', 'osearch', '002', { hide: ['o-ada', 'o-chidi'] }]],
            },
            {
                cap: 'To see one customer’s orders, tap **Customer** and pick them.',
                s: pickSheet(ordersList(['ada', 'bola', 'chidi'])),
                enter: 'up',
                acts: [['tap', 'p-chidi']],
            },
            {
                cap: 'Only their orders are listed. Tap the ✕ on their name to see everyone again.',
                s: ordersList(['chidi'], { total: 3 }).replace(`data-a="ocust"`, `data-a="ocust" style="display:none"`).replace(`data-a="ocust-on" style="display:none"`, `data-a="ocust-on"`),
                enter: 'none',
                acts: [['wait', 500]],
            },
            {
                cap: 'Use **Order list by...** to sort: **Alphabetical**, **Recent** (newest first) or **Oldest**.',
                s: ordersList(['ada', 'bola', 'chidi']),
                enter: 'none',
                acts: [['tap', 'osort', { show: 'sdd' }], ['tap', 'os-0', { hide: 'sdd', text: ['osort', val('Alphabetical')] }]],
            },
            {
                cap: 'Tap an order to open it.',
                acts: [['tap', 'o-bola']],
            },
        ],
    };

    // ── Creating an order ──
    const ordHome = () => K.home({ title: 'Orders', left: 'back', tab: -1, illus: '/img/faq/demo/order-illustration.png',
        after: K.btn('View Orders', { kind: 'line', size: 'mid', style: 'margin-top:14px;padding:0 30px' }) });
    const coke6 = { name: 'Coca Cola Plastic Bottle', size: '50cl', amount: '₦400.00', qty: 6, total: '₦2,400.00' };
    const orderList = () => K.top({ left: 'back' }) + `<div class="fd-pg fd-tight" style="padding-top:2px">${K.cartItem(coke6)}</div>` +
        `<div class="fd-pg fd-tight" style="flex:0 0 auto;padding-bottom:24px"><div class="fd-ctot"><span>Total</span><span>${money('₦2,400.00')}</span></div>` +
        K.btns(K.btn('Search to add', { kind: 'line', icon: 'searchProduct' }), K.btn('Scan to add', { kind: 'line', icon: 'scanBarcode' })) +
        K.btn('Continue', { kind: 'line', size: 'full', a: 'continue' }) + '</div>';
    const orderConfirm = () => K.top({ left: 'back' }) + `<div class="fd-pg fd-tight" style="padding-top:2px">${K.cartItem(Object.assign({ bin: false }, coke6))}</div>` +
        `<div class="fd-pg fd-tight" style="flex:0 0 auto;padding-bottom:24px"><div class="fd-ctot"><span>Total</span><span>${money('₦2,400.00')}</span></div>` +
        `<div class="fd-ctot2"><span>No customer attached</span><span>₦0.00 Discount</span></div>` +
        K.btn('Customer', { kind: 'line', icon: 'newCustomer', size: 'full' }) +
        K.btns(K.btn('Add Discount', { kind: 'line', icon: 'tag' }), K.btn('Tax', { kind: 'line', icon: 'percent' })) +
        K.btn('Continue', { size: 'full', a: 'continue' }) + '</div>';
    const lbl = (t) => `<div style="font-size:10px;color:#333;margin-top:4px">${t}</div>`;
    const small = (t, a) => `<div class="fd-note fd-left"${at(a)} style="font-size:8px">${t}</div>`;
    const feeTabs = `<div style="display:grid;grid-template-columns:1fr 1fr;gap:6px">` +
        `<span class="fd-b"${at('fee0')}>Customer</span><span class="fd-b fd-white"${at('fee1')} style="border:1px solid var(--fd-peach-line);color:#f60">Business</span></div>`;
    const delivery = (f) => K.top({ left: 'back' }) + K.title('Delivery Details', '6 items · ₦2,400.00 before delivery and fees') +
        `<div class="fd-pg" style="flex:1 1 auto"><div class="fd-scroll"${at('fsc')}>` +
        K.input({ icon: 'newCustomer', ph: 'Full Name', fl: 'Full Name', a: 'fname', val: f && 'Ada Okoro' }) +
        gDrop('ogender', 'Gender', 'newCustomer', f && 'Female').replace(g('newCustomer'), TG).replace(g('newCustomer'), TG) +
        K.input({ icon: 'mobile', ph: 'Phone Number', fl: 'Phone Number', a: 'fphone', val: f && '08031234567' }) +
        K.input({ icon: 'email', ph: 'Email (the payment link is sent here)', fl: 'Email (the payment link is sent here)', a: 'femail', val: f && 'ada.okoro@gmail.com' }) +
        lbl('Delivery address') + K.input({ icon: 'area', ph: 'Street Address', fl: 'Street Address', a: 'faddr', val: f && '12 Allen Avenue' }) +
        gDrop('fcountry', 'Country', 'country', f && 'Nigeria') + gDrop('fstate', 'State', 'stateProvince', f && 'Lagos') + gDrop('fcity', 'City', 'area') + gDrop('farea', 'Area', 'area') +
        lbl('Delivery fee') + small('Added from your delivery rates for the customer’s area (or their city, state or country). None set means free delivery.') +
        `<div style="font-size:9.5px;font-weight:600;color:#f60">Set delivery fees</div>` +
        lbl('Who pays the fees?') + feeTabs + small('The service charge and the payment fee are added to what the customer pays.', 'feenote') +
        lbl('Delivery agent (optional)') + small('No delivery agent: the customer picks the order up.', 'agnote') +
        gDrop('fagent', 'Delivery Agent (optional)', 'deliveryAgents') + K.gap(8) +
        `</div></div><div class="fd-foot">${K.btn('Create Order', { size: 'full', kind: 'off', a: 'createoff' })}${K.btn('Create Order', { size: 'full', a: 'create', style: 'display:none' })}</div>`;

    D['order'] = {
        title: 'Creating an order',
        steps: [
            {
                cap: 'Open **Menu → Online Orders → Orders** and tap **Add new order**.',
                s: ordersList(['ada', 'bola', 'chidi']),
                acts: [['tap', 'addorder']],
            },
            {
                cap: 'Add products the way you start a sale: tap **Tap here to search for a product**, or tap the picture to scan a barcode.',
                s: ordHome(),
                acts: [['tap', 'search']],
            },
            {
                cap: 'Type the product’s name and tap it.',
                s: K.searchHead({}) + `<div class="fd-pg fd-tight" style="padding-top:4px">${K.result({ name: 'Coca Cola Plastic Bottle', size: '50cl', price: '₦400', stock: '48 in stock', a: 'r-coke' })}</div>` + K.kb(),
                acts: [['type', 'q', 'coca'], ['tap', 'r-coke']],
            },
            {
                cap: 'Set the quantity and tap **Add to Sales List**.',
                s: K.saleItem({ barcode: '', name: 'Coca Cola Plastic Bottle', size: '50cl', retail: '₦400.00', qty: 1, left: '48' }),
                acts: [['tap', 'plus', { text: [['qty', '<span class="fd-v">6</span>'], ['price', money('₦2,400.00')]] }], ['tap', 'add']],
            },
            {
                cap: 'Add more with **Search to add** or **Scan to add**. Tap **Continue**.',
                s: orderList(),
                acts: [['tap', 'continue']],
            },
            {
                cap: 'Pick a saved **Customer**, **Add Discount** or **Tax** if needed, and tap **Continue**.',
                s: orderConfirm(),
                acts: [['tap', 'continue']],
            },
            {
                cap: 'Under **Delivery Details**, enter the customer’s **Full Name**, **Gender**, **Phone Number** and **Email** (the payment link is sent there).',
                s: delivery(),
                acts: [['type', 'fname', 'Ada Okoro'], ['tap', 'ogender', gPick('ogender', 'Female')], ['type', 'fphone', '08031234567'], ['type', 'femail', 'ada.okoro@gmail.com']],
            },
            {
                cap: 'Enter the delivery address. The **Delivery fee** comes from your delivery rates. Choose **Who pays the fees?**, pick a **Delivery Agent (optional)** and tap **Create Order**.',
                acts: [['scroll', 'fsc', 200], ['type', 'faddr', '12 Allen Avenue'], ['tap', 'fcountry', gPick('fcountry', 'Nigeria')], ['tap', 'fstate', gPick('fstate', 'Lagos')],
                    ['tap', 'fcity', gPick('fcity', 'Ikeja')], ['tap', 'farea', gPick('farea', 'Allen')], ['scroll', 'fsc', 470],
                    ['tap', 'fagent', Object.assign(gPick('fagent', 'Swift Dispatch'), { text: [['fagent', val('Swift Dispatch')], ['agnote', 'The agent delivers the order to the customer.']], hide: ['fagentc', 'createoff'], show: ['fagentcf', 'create'] })],
                    ['tap', 'create']],
            },
            {
                cap: '**Order created**, and emailed to the customer with a link to pay. **Share link** to send it yourself, or **Continue** to your orders.',
                s: choice(delivery(true), 'Order created',
                    'Order MEG-ORDR-003 (₦4,000.00, with delivery) has been created and sent to ada.okoro@gmail.com, with a link to pay for it. You can also share the link yourself.',
                    'Share link', 'Continue', { rA: 'ok' }),
                enter: 'up',
                acts: [['tap', 'ok']],
            },
        ],
    };
})();
