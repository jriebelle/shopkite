/*
 * Walkthroughs: getting started (sign up, sign in, codes, PIN), your profile, signing out,
 * App Settings, support and updating from v4. Screens drawn with the kit in ../faq-demos.js;
 * names, numbers and amounts are sample data.
 */
(function () {
    'use strict';
    const { K, g, ic, money } = window.FAQ_DEMO_KIT;
    const D = window.FAQ_DEMOS;

    const IMG = '/img/faq/demo/';
    const OR = '#ff6600';
    const at = (a) => (a ? ` data-a="${a}"` : '');
    // Shown later by a tap's fx { show: a }
    const hidden = (a, html) => `<div data-a="${a}" style="display:none">${html}</div>`;
    // An app glyph in the colour around it (on tabs and buttons)
    const gi = (name, size) => g(name).replace('<i class="fd-g"', `<i class="fd-g" style="font-size:${size || 13}px;color:inherit"`);
    const grey = (t, o = {}) => `<div style="flex-shrink:0;text-align:${o.left ? 'left' : 'center'};font-size:${o.size || 8.5}px;line-height:1.45;color:#8f8f8f;padding:0 ${o.pad === undefined ? 10 : o.pad}px"${at(o.a)}>${t}</div>`;
    const gap = (px) => `<div style="height:${px}px;flex-shrink:0"></div>`;
    // A disabled outlined button: orange outline, grey text
    const dimBtn = (text, o = {}) => K.btn(text, Object.assign({ kind: 'line' }, o, { style: 'color:#a6a6a6;' + (o.style || '') }));
    const EYE = `<span style="color:${OR};display:flex">${ic('eyeOff', 13)}</span>`;
    const ME = { phone: '08031234567', intl: '+234 8031234567' };

    // ── Sign-in pages ────────────────────────────────────────────────────────
    // The back chevron and the ShopKite Merchant logo (sign-up, Reset PIN, Switch Staff/Profile pages)
    const authTop = () => `<div class="fd-top" style="align-items:center;height:40px;padding-top:0">` +
        `<span class="fd-nav"${at('back')}>${ic('back', 20, 2.8)}</span>` +
        `<img src="${IMG}shopkite-merchant.svg" alt="" style="height:24px;display:block">` +
        '<span class="fd-nav"></span></div>';

    // The three sign-up steps (Create PIN, Personal Registration, Business Registration)
    const dots = (n) => `<div style="display:flex;justify-content:center;gap:4px;flex-shrink:0;margin:0 0 6px">` +
        [0, 1, 2].map((i) => `<i style="display:block;width:${i === n ? 24 : 6}px;height:4px;border-radius:4px;background:${i === n ? OR : '#e7e7e7'}"></i>`).join('') + '</div>';

    const atitle = (t, o = {}) => `<div class="fd-t1" style="font-size:${o.size || 16}px;${o.bold ? 'font-weight:600;' : ''}">${t}</div>`;

    const dial = (a) => `<div class="fd-in" style="flex:0 0 60px;padding:0 6px 0 10px;gap:2px"${at(a || 'dial')}><span class="fd-v">+234</span><span class="fd-end">${ic('down', 10, 2.4)}</span></div>`;
    const phoneRow = (o = {}) => `<div class="fd-cr">${dial(o.dialA)}${K.input({ icon: 'mobile', fl: o.fl || 'Phone', ph: o.ph || o.fl || 'Phone', val: o.val, a: o.a || 'phone', focus: o.focus, flShow: o.focus })}</div>`;
    const pinField = (o = {}) => K.input({ icon: 'authPin', fl: o.fl || 'Enter PIN', ph: o.ph || o.fl || 'Enter PIN', val: o.val, a: o.a || 'pin', end: EYE, focus: o.focus, flShow: o.focus });

    // The Register / Login page. tab: 0 Register, 1 Login. o: { phone, pin, ready, focus, np }
    function signPage(tab, o = {}) {
        const tabs = `<div class="fd-tabs fd-soft" style="flex-shrink:0;gap:10px;padding:0 14px">` +
            [['Register', 'signUp'], ['Login', 'signIn']].map(([t, gl], i) =>
                `<span class="${i === tab ? 'fd-on' : ''}"${at('tab' + i)} style="height:32px;font-size:11.5px;gap:8px">${gi(gl, 14)}${t}</span>`).join('') + '</div>';
        const reg = `<div style="display:flex;flex-direction:column;align-items:center;gap:8px;padding:20px 18px 0">` +
            `<div style="font-size:15px;color:#3f3f3f">Create your account</div>` +
            grey('Sign up with your phone number—ideally your WhatsApp line. It only takes a few minutes, and you’ll be all set to start selling.', { pad: 14 }) +
            `<img src="${IMG}mini-mart.png" alt="" style="width:168px;display:block;margin:6px 0 8px">` +
            K.btn('Create an Account', { icon: 'mobile', size: 'mid', a: 'create' }) + '</div>';
        const login = `<div style="display:flex;flex-direction:column;gap:10px;padding:26px 14px 0">` +
            phoneRow({ val: o.phone, focus: o.focus }) + pinField({ val: o.pin }) +
            K.btn('Login', { icon: 'mobile', size: 'mid', kind: o.ready ? 'fill' : 'off', a: 'login', style: 'margin-top:6px' }) +
            `<div class="fd-lnk"${at('forgot')} style="margin-top:22px;align-self:center">Forgot your PIN?</div></div>`;
        return `<div style="display:flex;justify-content:center;padding:10px 0 16px;flex-shrink:0"><img src="${IMG}shopkite-merchant.svg" alt="" style="height:40px;display:block"></div>` +
            tabs + `<div${at('regpane')}${tab === 0 ? '' : ' style="display:none"'}>${reg}</div>` +
            `<div${at('logpane')}${tab === 1 ? '' : ' style="display:none"'}>${login}</div>` + (o.np ? K.np() : '');
    }

    // The peach full-screen loader with the ShopKite coin (signing in, setting up a store)
    function loader(lines) {
        return `<div style="flex:1;margin-top:-36px;padding-top:36px;background:#fff6f3;display:flex;flex-direction:column;position:relative">` +
            `<span class="fd-x" style="top:46px;right:24px">${ic('x', 12, 2.6)}</span>` +
            `<div style="height:150px;flex-shrink:0"></div><div class="fd-spin"></div>` +
            `<div style="margin-top:90px;text-align:center;font-size:9.5px;color:#4d4d4d;line-height:1.7;padding:0 20px">${lines}</div></div>`;
    }
    const signingIn = (status) => loader(`... <b style="font-weight:600">${status}</b> ...`);
    const settingUp = (store, step, label, pct) => loader(`Setting up <span style="color:${OR}">${store}</span> step ${step}/10<br>` +
        `<span style="font-size:8.5px">...${label}...<b style="color:${OR};font-weight:600">${pct}%</b></span>`);

    // "Choose branch to sign in to"
    const STORES = [['Mega Stores', 'GRA, Ikeja, Lagos'], ['Mosky Stores', 'Omole, Ikeja, Lagos'], ['Mega Stores Warehouse', 'Opebi, Ikeja, Lagos']];
    function storeCards(on, list) {
        return (list || STORES).map(([n, w], i) => {
            const sel = i === on;
            return `<div${at('st' + i)} style="flex-shrink:0;display:flex;align-items:center;gap:7px;padding:9px 10px;border-radius:6px;border:1px solid #ffe7d0;background:${sel ? OR : '#fff6f3'}">` +
                `<span style="width:12px;height:12px;border-radius:50%;flex-shrink:0;border:${sel ? '3.5px solid #fff;background:' + OR : '1.3px solid #a6a6a6'}"></span>` +
                `<span style="color:${sel ? '#fff' : OR};display:flex">${gi('myBranches', 16)}</span>` +
                `<div style="display:flex;flex-direction:column;gap:1px"><span style="font-size:10px;color:${sel ? '#fff' : '#4d4d4d'}">${n}</span>` +
                `<span style="font-size:8px;font-weight:700;color:${sel ? '#fff' : '#a6a6a6'}">${w}</span></div></div>`;
        }).join('');
    }
    function chooseBranch(o = {}) {
        return authTop() + atitle('Choose branch to sign in to', { size: 14, bold: true }) +
            `<div style="text-align:center;font-size:9px;color:#4d4d4d;margin-top:3px;flex-shrink:0">You can Change this in the menu later</div>` +
            `<div class="fd-pg" style="gap:9px;padding-top:12px"${at('stores')}>${storeCards(o.on || 0, o.list)}</div>` +
            `<div class="fd-foot">${K.btn('Continue', { size: 'mid', a: 'continue' })}</div>` + (o.after || '');
    }

    // White page with the orange tick ("Congratulations!", "Sign out successful")
    const TICK = `<svg class="fd-tick" viewBox="0 0 100 100" aria-hidden="true" style="width:66px;height:66px"><circle cx="50" cy="50" r="45" style="stroke:${OR}"/><path d="M30 52 44 65 71 37" style="stroke:${OR}"/></svg>`;
    function doneLight(title, sub, o = {}) {
        return `<div style="flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:9px;padding:0 24px">${TICK}` +
            (title ? `<div style="font-size:${o.dark ? 10.5 : 15}px;color:${o.dark ? '#4d4d4d' : OR};font-weight:${o.dark ? 400 : 500};text-align:center">${title}</div>` : '') +
            (sub ? `<div style="font-size:10px;color:#4d4d4d;text-align:center">${sub}</div>` : '') + '</div>' +
            `<div class="fd-foot">${K.btn('Continue', { size: 'mid', a: o.a || 'continue' })}</div>`;
    }
    const congrats = () => doneLight('Congratulations!', 'You are ready to start selling.');

    // ── Pop-ups ──────────────────────────────────────────────────────────────
    // Sheet content laid out like the app's pop-ups (room for the ✕ above the title)
    const box = (html, min) => `<div style="display:flex;flex-direction:column;gap:8px;padding-top:16px;${min ? `min-height:${min}px;` : ''}">${html}</div>`;
    const btnRow = (l, r) => `<div class="fd-split" style="flex-shrink:0">${l}${r}</div>`;
    // RegistrationWarningPopup: title, message, Close (+ an action)
    const warn = (title, msg, close, action, o = {}) => box(K.h(title, { big: true }) + K.lead(msg) + gap(12) +
        (action ? btnRow(K.btn(close, { kind: 'line', size: 'mid', a: o.closeA || 'close' }), K.btn(action, { size: 'mid', a: o.actA || 'action' }))
            : `<div style="display:flex;justify-content:center">${K.btn(close, { kind: 'line', size: 'mid', a: o.closeA || 'close' })}</div>`));
    // The tall success pop-up: title, message, a centred button
    const tallOk = (title, msg, btn, a) => box(K.grow() + K.h(title, { big: true }) + K.lead(msg) + gap(14) + K.btn(btn, { size: 'mid', a: a || 'ok' }) + K.grow() + gap(30), 300);
    // The three ways to get a code (OtpChannelButtons)
    function channels(o = {}) {
        const wa = o.wa !== false;
        return (wa ? K.btn('Send to WhatsApp', { size: 'full', a: 'wa' }) : grey('WhatsApp codes have not reached this number, so only SMS and a phone call are offered.', { size: 7.5 })) +
            K.btn('Send by SMS', { size: 'full', kind: wa ? 'line' : 'fill', a: 'sms' }) +
            K.btn('Call me with the code', { size: 'full', kind: 'line', a: 'call' }) +
            (wa ? grey('WhatsApp only works if this number is on WhatsApp. If it is not, choose SMS or a phone call.', { size: 7.5 }) : '');
    }
    const channelSheet = (title, msg, o = {}) => box(K.h(title, { big: true }) + K.lead(msg) + gap(2) + channels(o), 230);
    // The code field
    const codeField = (o = {}) => `<div class="fd-in fd-center" style="width:160px;align-self:center;border-radius:9px;height:34px;font-size:15px;letter-spacing:2px;border-width:1px"${at(o.a || 'otp')}>` +
        (o.val ? `<span class="fd-v">${o.val}</span>` : '<span class="fd-ph">••••••</span>') + '</div>';
    // The code pop-up used for verifying a number (showCodeSheet): Resend code, "I did not get the code", Cancel + the verify button
    function codeSheet(msg, o = {}) {
        return box(K.h('Enter OTP below', { big: true }) + K.lead(msg) + codeField() +
            K.lead(`If you don't receive the code in <span class="fd-or">1:59</span>, you can resend it.`) +
            dimBtn('Resend code (1:59)', { icon: o.icon || 'mobile', size: 'mid' }) +
            `<div style="text-align:center;font-size:8.5px;color:${OR};font-weight:500;flex-shrink:0"${at('nogot')}>I did not get the code</div>` +
            K.grow() + btnRow(K.btn(o.later || 'Cancel', { kind: 'line', size: 'mid', a: 'cancel' }), K.btn(o.verify || 'Verify', { icon: o.icon || 'mobile', size: 'mid', a: 'verify' })), 330);
    }
    const sheet = (base, inner, o) => K.sheet(base, inner, o);
    // A second pop-up over a pop-up (dims the first one)
    const sheet2 = (base, inner, o) => base + K.sheet('', inner, o).replace('<div class="fd-dim">', '<div class="fd-dim" style="z-index:5">').replace('<div class="fd-sheet', '<div style="z-index:6" class="fd-sheet');

    // ── Sign-up pages ────────────────────────────────────────────────────────
    function phonePage(o = {}) {
        const country = (on) => K.drop({ circ: 'country', circFill: on, ph: 'Select Country', val: on ? 'Nigeria' : '', a: 'country' });
        return authTop() + `<div class="fd-pg" style="gap:10px;padding-top:14px">` +
            grey('The phone number you provide will be registered as your main phone number used to sign into your ShopKite Business account.') + gap(4) +
            `<div${at('crow')}>${country(!!o.country)}</div>` +
            phoneRow({ fl: 'Phone Number', val: o.phone }) +
            grey('A verification code will be sent to the number stated above. You can select your prefered verification method below.') +
            K.drop({ circ: 'email', circFill: true, val: 'WhatsApp (Recommended)', a: 'mode' }) + '</div>' +
            `<div class="fd-foot">${o.ready ? K.btn('Continue', { size: 'mid', a: 'continue' })
                : K.btn('Continue', { kind: 'off', size: 'mid', a: 'cont0' }) + K.btn('Continue', { size: 'mid', a: 'continue', style: 'display:none' })}</div>`;
    }
    const PHONE_DONE = { country: true, phone: ME.phone, ready: true };

    // The sign-up code pop-up ("Enter OTP below"). o.after: the timer has run out
    function signupOtp(o = {}) {
        const left = o.after ? '' : '1:12';
        const resend = o.after ? K.btn('Resend OTP', { kind: 'line', icon: 'authPin', size: 'mid' }) : dimBtn(`Resend OTP (${left})`, { icon: 'authPin', size: 'mid' });
        const other = o.after ? K.btn('Get a phone call instead', { kind: 'line', icon: 'phone', size: 'mid', a: 'other' }) : dimBtn(`Get a phone call instead (${left})`, { icon: 'phone', size: 'mid' });
        return box(K.h('Enter OTP below', { big: true }) +
            K.lead(`We sent a code to ${ME.intl} by WhatsApp. It expires in 10 minutes.`, { a: 'msg' }) +
            codeField({ val: o.code }) + hidden('note', grey('You will get a phone call with a new code.')) +
            `<div${at('tline')}>${K.lead(o.after ? `Didn't get the code? <span class="fd-or">Resend it now</span> below.`
                : `If you don't receive an OTP in <span class="fd-or">${left}</span>, you can resend one to the selected phone number.`)}</div>` +
            `<div${at('rbtns')} style="display:flex;flex-direction:column;gap:8px">${resend}${other}</div>` +
            `<div style="text-align:center;font-size:8.5px;color:#a6a6a6;flex-shrink:0"${at('nogot')}>I did not get the code</div>` +
            K.grow() + btnRow(K.btn('Cancel', { kind: 'line', size: 'mid', a: 'cancel' }), K.btn('Yes, continue', { icon: 'mobile', size: 'mid', a: 'yes' })), 360);
    }

    function createPin() {
        return authTop() + dots(0) + atitle('Create PIN') +
            `<div class="fd-pg" style="gap:11px;padding-top:6px">` +
            grey('This PIN will be used to sign into your ShopKite business account', { pad: 18 }) + gap(4) +
            pinField({ a: 'pin' }) + pinField({ fl: 'Confirm PIN', a: 'pin2' }) + '</div>' +
            `<div class="fd-foot">${K.btn('Continue', { size: 'mid', a: 'continue' })}</div>`;
    }

    function personalPage() {
        return authTop() + dots(1) + atitle('Personal Registration') +
            `<div class="fd-pg" style="gap:11px;padding-top:14px">` +
            K.input({ icon: 'newCustomer', fl: 'First Name', ph: 'First Name', a: 'first' }) +
            K.input({ icon: 'newCustomer', fl: 'Last Name', ph: 'Last Name', a: 'last' }) +
            K.input({ icon: 'email', fl: 'Email', ph: 'Email', a: 'email' }) +
            grey('Optional. If you add one, we\'ll email you a code to verify it when you continue.', { left: true, pad: 14, size: 7.5 }) + '</div>' +
            `<div class="fd-foot">${K.btn('Continue', { size: 'mid', a: 'continue' })}</div>`;
    }

    function businessPage(o = {}) {
        const row = (a, glyph, ph, val) => `<div${at('r-' + a)}>${K.drop({ circ: glyph, circFill: !!val, ph, val, a })}</div>`;
        return authTop() + dots(2) + atitle('Business Registration') +
            `<div class="fd-pg" style="gap:9px;padding-top:12px">` +
            K.input({ icon: 'myBranches', fl: 'Store/Warehouse Name', ph: 'Store/Warehouse Name', val: o.name, a: 'store' }) +
            row('type', 'myBranches', 'Store Type', o.done && 'Supermarket') + row('country', 'country', 'Select Country', o.done && 'Nigeria') +
            row('state', 'stateProvince', 'State', o.done && 'Lagos') + row('city', 'stateProvince', 'City', o.done && 'Ikeja') +
            row('area', 'area', 'Area', o.done && 'GRA') + '</div>' +
            `<div class="fd-foot">${K.btn('Continue', { size: 'mid', a: 'continue' })}</div>`;
    }
    const pick = (a, glyph, ph, val) => ['tap', a, { text: ['r-' + a, K.drop({ circ: glyph, circFill: true, ph, val, a })] }];

    D['signup'] = {
        title: 'Registering your business',
        steps: [
            {
                cap: 'On the **Register** tab, tap **Create an Account**, then **Yes, I\'m a Business Owner**. (Staff don\'t register: the business owner adds them.)',
                s: signPage(0) + hidden('confirm', sheet('', box(K.h('Please confirm', { big: true }) +
                    K.lead('Are you a <span class="fd-or">Business Owner</span> or <span class="fd-or">Staff?</span>') + gap(4) +
                    K.btn('Yes, I\'m a Business Owner', { size: 'mid', a: 'owner' }) + gap(4) +
                    K.lead('If you are a <span class="fd-or">Staff</span>, reach out to the <span class="fd-or">Business Owner</span> to create an account for you.') +
                    K.grow() + btnRow(K.btn('Cancel', { kind: 'line', size: 'mid' }), K.btn('I\'m a Staff', { size: 'mid' })), 220))),
                acts: [['tap', 'create', { show: 'confirm' }], ['tap', 'owner']],
            },
            {
                cap: 'Type your **Phone Number** (ideally your WhatsApp line) and choose your country. Keep **WhatsApp (Recommended)** or pick **SMS** or **Phone Call**, then tap **Continue**.',
                s: phonePage(),
                acts: [['type', 'phone', ME.phone],
                    ['tap', 'country', { text: ['crow', K.drop({ circ: 'country', circFill: true, val: 'Nigeria', a: 'country' })], hide: 'cont0', show: 'continue' }],
                    ['tap', 'continue']],
            },
            {
                cap: 'Check the number and tap **Yes, continue**. The code is sent the way you chose.',
                s: sheet(phonePage(PHONE_DONE), box(K.h('Please confirm phone number', { big: true }) +
                    `<div style="text-align:center;font-size:17px;color:#333;flex-shrink:0">${ME.intl}</div>` +
                    K.lead('If you continue, a code will be sent to this number by WhatsApp') + K.grow() +
                    btnRow(K.btn('Cancel', { kind: 'line', size: 'mid' }), K.btn('Yes, continue', { size: 'mid', a: 'yes' })), 220)),
                enter: 'up',
                acts: [['tap', 'yes']],
            },
            {
                cap: 'Type the code you got and tap **Yes, continue**. Codes expire after 10 minutes.',
                s: sheet(phonePage(PHONE_DONE), signupOtp()),
                enter: 'up',
                acts: [['type', 'otp', '482913'], ['tap', 'yes']],
            },
            {
                cap: '**Create PIN**: type a 4-digit PIN, then the same PIN under **Confirm PIN**. Easy PINs like 1234 or 0000 are refused. Tap **Continue**.',
                s: createPin(),
                acts: [['type', 'pin', '••••'], ['type', 'pin2', '••••'], ['tap', 'continue']],
            },
            {
                cap: 'Type your **First Name** and **Last Name**. **Email** is optional: if you add one, ShopKite emails it a code. Tap **Continue**.',
                s: personalPage(),
                acts: [['type', 'first', 'Joshua'], ['type', 'last', 'Riebelle'], ['tap', 'continue']],
            },
            {
                cap: 'Type your **Store/Warehouse Name**, then choose the **Store Type**, **Country**, **State**, **City** and **Area**. Tap **Continue**.',
                s: businessPage(),
                acts: [['type', 'store', 'Mega Stores'], pick('type', 'myBranches', 'Store Type', 'Supermarket'), pick('country', 'country', 'Select Country', 'Nigeria'),
                    pick('state', 'stateProvince', 'State', 'Lagos'), pick('city', 'stateProvince', 'City', 'Ikeja'), pick('area', 'area', 'Area', 'GRA'), ['tap', 'continue']],
            },
            {
                cap: '**Registration successful**: your account and your store are created. Tap **Continue**.',
                s: sheet(businessPage({ name: 'Mega Stores', done: true }), tallOk('Registration successful',
                    'Your ShopKite account and Mega Stores have been created. Next, we\'ll set up your store on this device.', 'Continue')),
                enter: 'up',
                acts: [['tap', 'ok']],
            },
            {
                cap: 'Tap **Continue** and ShopKite sets up your store on this phone. At **Congratulations!**, tap **Continue** and start selling.',
                s: chooseBranch({ list: STORES.slice(0, 1), after: hidden('setup', `<div style="position:absolute;inset:0;z-index:6;display:flex;flex-direction:column;padding-top:36px;background:#fff6f3">${settingUp('Mega Stores', 1, 'Loading your inventory', 64)}</div>`) }),
                enter: 'fade',
                acts: [['tap', 'continue', { show: 'setup' }], ['wait', 900]],
            },
        ],
    };

    D['signin'] = {
        title: 'Signing in',
        steps: [
            {
                cap: 'Open the app and tap **Login**. (On the introduction pages, **Skip** takes you there.)',
                s: signPage(0),
                acts: [['tap', 'tab1', { on: 'tab1', off: 'tab0', hide: 'regpane', show: 'logpane' }]],
            },
            {
                cap: 'Type the **phone number** you registered with (tap **+234** to change the country code), then your 4-digit **PIN**.',
                s: signPage(1, { focus: true, np: true }),
                enter: 'none',
                acts: [['type', 'phone', ME.phone], ['type', 'pin', '••••']],
            },
            {
                cap: 'Tap **Login**.',
                s: signPage(1, { phone: ME.phone, pin: '••••', ready: true }),
                enter: 'none',
                acts: [['tap', 'login']],
            },
            {
                cap: 'ShopKite checks your phone number and PIN and gets your store records. Keep the app open.',
                s: signingIn('Verifying credentials...'),
                enter: 'up',
                acts: [['wait', 700]],
            },
            {
                cap: 'Under **Choose branch to sign in to**, tap the store or warehouse to work in, then **Continue**. You can switch later from the menu.',
                s: chooseBranch(),
                acts: [['tap', 'st1', { text: ['stores', storeCards(1)] }], ['tap', 'continue']],
            },
            {
                cap: 'ShopKite sets up the store on your phone step by step and shows how far it has got.',
                s: settingUp('Mosky Stores', 3, 'Loading your customers', 47),
                enter: 'up',
                acts: [['wait', 700]],
            },
            {
                cap: '**Congratulations!** Tap **Continue** to start selling.',
                s: congrats(),
                enter: 'fade',
                acts: [['tap', 'continue']],
            },
        ],
    };

    // ── Phone number checks ──────────────────────────────────────────────────
    const verifySheet = () => box(K.h('Verify your phone number', { big: true }) +
        K.lead('You have 30 days to verify your phone number. If convenient, you can verify right away by choosing how to get your code from the options below. Typically takes less than a minute.') +
        phoneRow({ fl: 'Phone Number', val: ME.phone }) +
        grey('You can update your phone number here in case you no longer have access to the number your account was opened with.', { size: 7.5 }) + channels());
    const checkingNumber = () => signingIn('Checking your phone number...');

    // Edit Profile. o: { phone, label (phone label), email, first }
    function editProfile(o = {}) {
        return K.top({ left: 'back' }) + atitle('Edit Profile', { size: 20 }) +
            `<div class="fd-pg" style="gap:11px;padding-top:14px">` +
            K.input({ icon: 'user', fl: 'First Name', val: o.first || 'Joshua', a: 'first' }) +
            K.input({ icon: 'user', fl: 'Last Name', val: 'Riebelle', a: 'last' }) +
            `<div class="fd-cr">${dial()}${K.input({ icon: 'mobile', fl: o.label || 'Phone Number', val: o.phone || ME.phone, a: 'phone' })}</div>` +
            (o.email === false ? K.input({ icon: 'email', fl: 'Email', ph: 'Email', a: 'email' })
                : K.input({ icon: 'email', fl: 'Email (verified)', val: 'joshua.riebelle@gmail.com', a: 'email' })) +
            gap(6) + K.btn('Update Profile', { size: 'mid', a: 'update' }) + K.grow() +
            `<div style="display:flex;justify-content:center;align-items:center;gap:6px;font-size:8.5px;color:${OR};text-decoration:underline">${g('authPin', 12)}Change Pin</div>` + '</div>';
    }

    D['verify-phone'] = {
        title: 'Verifying your phone number',
        steps: [
            {
                cap: 'Moved over from the old app (v4)? When you sign in, ShopKite asks you to **Verify your phone number** and says how many days you have left.',
                s: sheet(checkingNumber(), verifySheet()),
                enter: 'up',
                acts: [['wait', 900]],
            },
            {
                cap: 'Check that the number is yours (you can change it here), then choose **Send to WhatsApp**, **Send by SMS** or **Call me with the code**.',
                acts: [['tap', 'wa']],
            },
            {
                cap: 'Type the code you get and tap **Verify**.',
                s: sheet(checkingNumber(), codeSheet(`We sent a code to ${ME.intl} on WhatsApp. It expires in 10 minutes.`)),
                enter: 'up',
                acts: [['type', 'otp', '482913'], ['tap', 'verify']],
            },
            {
                cap: '**Phone number verified.** Tap **Continue** and the sign-in carries on.',
                s: sheet(checkingNumber(), tallOk('Phone number verified', 'Thank you. Your phone number is verified.', 'Continue')),
                enter: 'up',
                acts: [['tap', 'ok']],
            },
            {
                cap: 'Closed it to do it later? Open the **Menu**, tap **View Profile**, then **Edit Profile**. Check your number and tap **Update Profile**.',
                s: editProfile({ label: 'Phone Number (not verified yet)', email: false }),
                enter: 'fade',
                acts: [['tap', 'update']],
            },
            {
                cap: 'Choose how to get the code, then type it in. After the 30 days, you must verify before you can keep using your account.',
                s: sheet(editProfile({ label: 'Phone Number (not verified yet)', email: false }),
                    channelSheet('Verify your number', `How would you like to get the code for ${ME.intl}?`)),
                enter: 'up',
                acts: [['tap', 'wa']],
            },
        ],
    };

    const HELP_REASONS = ['You have blocked +234 906 2000 393 on WhatsApp.', 'An app like Truecaller is blocking short codes.', 'Do Not Disturb is turned on in your phone settings.',
        'You recently moved your number to another network. Wait 72 hours and try again.',
        'You changed your SIM to another slot and have not set the default line for SMS in your phone settings.', 'A VPN app is blocking the code.',
        'Your phone storage is almost or completely full.'];

    D['code-help'] = {
        title: 'When the code doesn\'t arrive',
        steps: [
            {
                cap: 'Codes usually arrive within a minute. If yours doesn\'t, tap **I did not get the code**.',
                s: sheet(phonePage(PHONE_DONE), signupOtp()),
                acts: [['wait', 500], ['tap', 'nogot']],
            },
            {
                cap: 'See the usual reasons, like a blocked ShopKite WhatsApp number, Truecaller, Do Not Disturb or a full phone. Fix what applies and close it.',
                s: sheet2(sheet(phonePage(PHONE_DONE), signupOtp()), box(K.h('Did not get your code?', { big: true }) +
                    K.lead('WhatsApp codes come from +234 906 2000 393. These are the usual reasons a code does not arrive:') +
                    HELP_REASONS.map((r) => `<div style="display:flex;gap:7px;font-size:8.5px;color:#4d4d4d;line-height:1.35;flex-shrink:0"><i style="flex:0 0 4px;height:4px;margin-top:4px;border-radius:50%;background:${OR}"></i><span>${r}</span></div>`).join('') +
                    grey('You can also ask for the code by SMS or a phone call.', { size: 7.5 })), { xA: 'x' }),
                enter: 'up',
                acts: [['tap', 'x']],
            },
            {
                cap: 'When the timer runs out, tap **Resend OTP**, or get the code another way, like **Get a phone call instead**.',
                s: sheet(phonePage(PHONE_DONE), signupOtp({ after: true })),
                enter: 'none',
                acts: [['tap', 'other', {
                    show: 'note',
                    text: [['msg', `We are calling ${ME.intl} with your code. It expires in 10 minutes.`],
                        ['tline', K.lead(`If you don't receive an OTP in <span class="fd-or">2:00</span>, you can resend one to the selected phone number.`)],
                        ['rbtns', dimBtn('Resend OTP (2:00)', { icon: 'authPin', size: 'mid' }) + dimBtn('Send by WhatsApp instead (2:00)', { icon: 'chat', size: 'mid' })]],
                }]],
            },
            {
                cap: 'If WhatsApp codes don\'t reach your number twice, ShopKite stops offering WhatsApp: choose **Send by SMS** or **Call me with the code**.',
                s: sheet2(sheet(checkingNumber(), codeSheet(`We sent a code to ${ME.intl} on WhatsApp. It expires in 10 minutes.`)),
                    channelSheet('Send the code again', 'How would you like to get the new code?', { wa: false })),
                enter: 'up',
                acts: [['tap', 'sms']],
            },
        ],
    };

    // ── Reset PIN ────────────────────────────────────────────────────────────
    function resetPage(o = {}) {
        const after = `<div style="display:flex;flex-direction:column;gap:9px">` +
            grey('If this number has a ShopKite account, a code is on its way by WhatsApp.') +
            `<div style="text-align:center;font-size:8.5px;color:#a6a6a6">I did not get the code</div>` +
            K.input({ icon: 'sms', fl: 'Code', ph: 'Code', center: true, a: 'code' }) +
            pinField({ fl: 'New 4-digit PIN', a: 'pin' }) + pinField({ fl: 'Confirm new PIN', a: 'pin2' }) + '</div>';
        return authTop() + `<div class="fd-pg" style="gap:9px;padding-top:8px">` +
            atitle('Reset PIN', { size: 19 }) +
            K.lead('We\'ll send a code to your number. Enter it with your new PIN to sign in again.') +
            phoneRow({ fl: 'Phone number', val: ME.phone }) +
            grey('Send the code by', { size: 7.5 }) +
            K.tabs(['WhatsApp', 'SMS', 'Phone call'], 0, { a: 'ch' }) +
            `<div${at('sendw')} style="display:flex;flex-direction:column">${o.sent ? dimBtn('Resend code (1:59)', { size: 'full' }) : K.btn('Send code', { kind: 'line', size: 'full', a: 'send' })}</div>` +
            (o.sent ? after : hidden('after', after)) + '</div>' +
            `<div class="fd-foot">${K.btn('Continue', { size: 'mid', kind: o.ready ? 'fill' : 'off', a: 'continue' })}</div>`;
    }

    D['reset-pin'] = {
        title: 'Resetting your PIN',
        steps: [
            {
                cap: 'On the **Login** tab, tap **Forgot your PIN?**',
                s: signPage(1, { phone: ME.phone }),
                acts: [['tap', 'forgot']],
            },
            {
                cap: 'Check your **Phone number**, choose how to get the code under **Send the code by** and tap **Send code**.',
                s: resetPage(),
                acts: [['tap', 'send', { text: ['sendw', dimBtn('Resend code (1:59)', { size: 'full' })], show: 'after' }]],
            },
            {
                cap: 'Type the **Code**, then your new PIN under **New 4-digit PIN** and **Confirm new PIN**. Easy PINs like 1234 are refused. Tap **Continue**.',
                s: resetPage({ sent: true, ready: true }),
                enter: 'none',
                acts: [['type', 'code', '482913'], ['type', 'pin', '••••'], ['type', 'pin2', '••••'], ['tap', 'continue']],
            },
            {
                cap: '**PIN changed.** You are signed out on every device. Tap **Sign in**.',
                s: sheet(resetPage({ sent: true, ready: true }), tallOk('PIN changed',
                    'Your new PIN is set. You have been signed out on every device, so sign in again with your new PIN.', 'Sign in', 'signin')),
                enter: 'up',
                acts: [['tap', 'signin']],
            },
            {
                cap: 'Your number is already filled in on **Login**. Type your new PIN and tap **Login**.',
                s: signPage(1, { phone: ME.phone, ready: true }),
                acts: [['type', 'pin', '••••'], ['tap', 'login']],
            },
        ],
    };

    // ── Profile ──────────────────────────────────────────────────────────────
    const sales = () => K.home({ title: 'Sales', tab: 0 });
    const profileSheet = () => box(`<div style="background:#fff;border:1px solid #ffe7d0;border-radius:20px;padding:4px 14px 10px;display:flex;flex-direction:column;gap:5px">` +
        `<div style="font-size:12.5px;color:${OR};padding:8px 0 3px">Your Profile details</div>` +
        [['Name', 'Joshua Riebelle'], ['Role', 'Business Owner at Mega Stores'], ['Registered mobile number', '2348031234567'], ['Email Address', 'joshua.riebelle@gmail.com']]
            .map(([l, v], i) => (i ? '<div style="height:1px;background:#ffe7d0"></div>' : '') + `<div><div style="font-size:7.5px;color:#a6a6a6">${l}</div><div style="font-size:10.5px;color:#4d4d4d;margin-top:1px">${v}</div></div>`).join('') +
        `<div class="fd-split" style="margin-top:10px">${K.btn('Change your PIN', { kind: 'line', icon: 'authPin', a: 'chpin' })}${K.btn('Edit Profile', { kind: 'line', icon: 'profile', a: 'edit' })}</div></div>` +
        K.grow() + btnRow(K.btn('Cancel', { kind: 'line', size: 'mid' }), K.btn('Switch Staff/Profile', { size: 'mid', a: 'switch' })), 360);
    const NEW = { phone: '08039876543', intl: '+234 8039876543' };

    D['edit-profile'] = {
        title: 'Editing your profile',
        steps: [
            {
                cap: 'Open the **Menu** and tap **View Profile**.',
                s: K.menu(sales()),
                enter: 'up',
                acts: [['tap', 'viewprofile']],
            },
            {
                cap: 'Your profile details show. Tap **Edit Profile**.',
                s: sheet(sales(), profileSheet()),
                enter: 'up',
                acts: [['tap', 'edit']],
            },
            {
                cap: 'Change your **First Name**, **Last Name**, **Phone Number** or **Email** (here, a new phone number) and tap **Update Profile**.',
                s: editProfile(),
                acts: [['type', 'phone', NEW.phone], ['tap', 'update']],
            },
            {
                cap: 'A new number is checked first. Choose how to get the code.',
                s: sheet(editProfile({ phone: NEW.phone }), channelSheet('Verify your new number', `How would you like to get the code for ${NEW.intl}?`)),
                enter: 'up',
                acts: [['tap', 'wa']],
            },
            {
                cap: 'Type the code sent to the new number and tap **Yes, continue**.',
                s: sheet(editProfile({ phone: NEW.phone }), codeSheet(`We sent a code to ${NEW.intl}. It expires in 10 minutes.`, { verify: 'Yes, continue' })),
                enter: 'up',
                acts: [['type', 'otp', '482913'], ['tap', 'verify']],
            },
            {
                cap: '**Profile Updated Successfully.** Tap **Continue**.',
                s: K.ok('Profile Updated Successfully'),
                enter: 'fade',
                acts: [['tap', 'continue']],
            },
        ],
    };

    // ── Signing out ──────────────────────────────────────────────────────────
    const signOutSheet = () => box(K.h('Sign Out', { big: true }) +
        K.lead(`Are you sure you want to <b style="color:${OR};font-style:italic;font-weight:700">Sign Out</b>?`) + gap(4) +
        K.btn('Switch Staff/Profile', { size: 'mid', a: 'switch' }) + K.grow() +
        btnRow(K.btn('Cancel', { kind: 'line', size: 'mid' }), K.btn('Sign Out', { size: 'mid', a: 'so' })), 250);

    function switchStaff(o = {}) {
        return authTop() + `<div class="fd-pg" style="gap:10px;padding-top:60px">` +
            atitle('Switch Staff/Profile', { size: 15 }) +
            grey('Enter your registered phone number and PIN to sign in', { pad: 30 }) + gap(4) +
            phoneRow({}) + pinField({}) +
            `<div class="fd-lnk" style="margin-top:10px">Forgot your PIN?</div></div>` +
            `<div class="fd-foot">${K.btn('Continue', { size: 'mid', a: 'continue' })}</div>`;
    }

    D['sign-out'] = {
        title: 'Signing out or switching staff',
        steps: [
            {
                cap: 'Open the **Menu**, scroll to the bottom and tap **Sign Out**.',
                s: K.menu(sales()),
                enter: 'up',
                acts: [['scroll', 'mscroll', 150], ['tap', 'signout']],
            },
            {
                cap: 'Tap **Sign Out**.',
                s: sheet(sales(), signOutSheet()),
                enter: 'up',
                acts: [['tap', 'so']],
            },
            {
                cap: 'Unfinished or paused sales on the phone? Tap **Complete sales** to finish them, or **Discard and sign out**.',
                s: sheet(sales(), warn('You have unfinished sales', 'There are 2 unfinished or paused sales on this phone. Complete them before you sign out, or discard them.',
                    'Discard and sign out', 'Complete sales', { closeA: 'discard' })),
                enter: 'up',
                acts: [['tap', 'discard']],
            },
            {
                cap: '**Sign out successful.** Tap **Continue** to go to the sign-in page.',
                s: doneLight('Sign out successful', '', { dark: true }),
                enter: 'fade',
                acts: [['tap', 'continue']],
            },
            {
                cap: 'Handing the phone to another staff member? In the **Sign Out** pop-up, tap **Switch Staff/Profile** instead.',
                s: sheet(sales(), signOutSheet()),
                enter: 'up',
                acts: [['tap', 'switch']],
            },
            {
                cap: 'They type their phone number and PIN and tap **Continue**. ShopKite signs them in and sets up their store.',
                s: switchStaff(),
                acts: [['type', 'phone', '08023456789'], ['type', 'pin', '••••'], ['tap', 'continue']],
            },
        ],
    };

    // ── Updating from v4 ─────────────────────────────────────────────────────
    const v4Icon = `<img src="/img/shopkite-beta-app-icon.png" alt="" style="width:62px;height:62px;border-radius:12px;display:block;align-self:center">`;
    const v4Page = (inner) => `<div class="fd-pg fd-mid" style="gap:0;padding:0 22px 40px">${v4Icon}${gap(14)}${inner}</div>`;
    const v4Btn = (t, a, o = {}) => K.btn(t, { size: 'full', kind: o.line ? 'line' : 'fill', a, style: 'height:29px;font-size:9px' });
    const UNSENT = [['MEG-A1-1', '6 Dec 2026, 2:25 PM  -  Chidi Eze  -  2 items', '₦5,850.00'], ['MEG-A1-2', '7 Dec 2026, 9:02 AM  -  2 items', '₦12,999.50']];
    function unsentPanel(o = {}) {
        return v4Page(`<div style="text-align:center;font-size:12px;font-weight:600;color:#4d4d4d">Unsent sales found</div>${gap(6)}` +
            grey('This phone has 2 sales from the previous version that were not sent to ShopKite. Send them now so they show in your sales records, or discard them.', { size: 8.5, pad: 0 }) + gap(10) +
            `<div style="background:#fff6f3;border:1px solid #ffe7d0;border-radius:12px;padding:4px 0">` +
            UNSENT.map(([r, w, t]) => `<div style="display:flex;align-items:flex-start;gap:8px;padding:6px 10px"><span style="color:${OR};display:flex;margin-top:1px">${g('receipts', 13)}</span>` +
                `<div style="flex:1"><div style="font-size:9.5px;font-weight:700;color:#333">${r}</div><div style="font-size:7.5px;color:#555;margin-top:1px">${w}</div></div>` +
                `<b style="font-size:9.5px;color:${OR}">${t}</b></div>`).join('') + '</div>' +
            (o.failed ? gap(10) + `<div style="text-align:center;font-size:8.5px;color:${OR}">An unsent sale could not be sent. Check your internet connection and try again.</div>` : '') + gap(14) +
            `<div${at('sendw')} style="display:flex;flex-direction:column">${v4Btn(o.failed ? 'Try sending again' : 'Send sales', 'send')}</div>${gap(8)}` + v4Btn('Discard sales', 'discard', { line: true }));
    }
    const stepRow = (state, text) => `<div style="display:flex;align-items:center;gap:10px;padding:5px 0;font-size:10.5px;color:#4d4d4d">` +
        (state === 'done' ? `<span style="width:15px;height:15px;border-radius:50%;background:#249689;color:#fff;display:flex;align-items:center;justify-content:center">${ic('check', 9, 3.4)}</span>`
            : `<span style="width:15px;height:15px;border-radius:50%;border:2px solid #ffd2b3;border-top-color:${OR}"></span>`) + `${text}</div>`;

    D['update-v5'] = {
        title: 'Updating from the old app (v4)',
        steps: [
            {
                cap: 'Update the app and open it. ShopKite moves this phone to the new version: wait while it registers this device.',
                s: v4Page(`<div style="text-align:center;font-size:12px;font-weight:600;color:#4d4d4d">Updating ShopKite</div>${gap(5)}` +
                    grey('Please wait while this phone is moved to the new version.', { pad: 0 }) + gap(14) + stepRow('busy', 'Registering this device')),
                enter: 'fade',
                acts: [['wait', 900]],
            },
            {
                cap: 'If the old app had sales it never sent, you see **Unsent sales found**. Tap **Send sales**.',
                s: unsentPanel(),
                enter: 'fade',
                acts: [['tap', 'send', { text: ['sendw', K.btn('Sending...', { size: 'full', kind: 'off', style: 'height:29px;font-size:9px' })] }]],
            },
            {
                cap: 'No internet? Connect and tap **Try sending again**. Only if they can never be sent, tap **Discard sales**.',
                s: unsentPanel({ failed: true }),
                enter: 'none',
                acts: [['tap', 'discard']],
            },
            {
                cap: 'Discarded sales are never sent and won\'t show in your sales records, and this can\'t be undone. Tap **Go back** to keep them.',
                s: v4Page(`<div style="text-align:center;font-size:12px;font-weight:600;color:#4d4d4d">Discard 2 sales?</div>${gap(6)}` +
                    grey('They will not be sent to ShopKite, and will not show in your sales records. This cannot be undone.', { pad: 0 }) + gap(16) +
                    v4Btn('Yes, discard and continue', 'yes') + gap(8) + v4Btn('Go back', 'goback', { line: true })),
                enter: 'none',
                acts: [['tap', 'goback']],
            },
            {
                cap: 'Back online, tap **Try sending again**.',
                s: unsentPanel({ failed: true }),
                enter: 'none',
                acts: [['tap', 'send', { text: ['sendw', K.btn('Sending...', { size: 'full', kind: 'off', style: 'height:29px;font-size:9px' })] }]],
            },
            {
                cap: 'Done: **Welcome to ShopKite Merchant v5.0.0**. The app then opens; sign in as usual if it asks you to.',
                s: v4Page(`<div style="text-align:center;font-size:12px;font-weight:600;color:#4d4d4d;line-height:1.4">Welcome to ShopKite Merchant<br>v5.0.0</div>`),
                enter: 'fade',
                acts: [['wait', 800]],
            },
        ],
    };

    // ── Customer Support ─────────────────────────────────────────────────────
    const supportMenu = () => K.menu(sales(), { open: ['Customer Support'], scroll: 230 });
    const supportSheet = (title, img, text, btn, glyph, a, o = {}) => box(
        `<div style="text-align:center;font-size:17px;font-style:italic;color:#4d4d4d;flex-shrink:0">${title}</div>` +
        `<div style="border-radius:16px;overflow:hidden;flex-shrink:0;background:#fde6d7;${o.h ? `height:${o.h}px;` : ''}"><img src="${IMG}${img}" alt="" onerror="this.style.visibility='hidden'" style="width:100%;${o.h ? `height:${o.h}px;object-fit:cover;` : ''}display:block"></div>` +
        `<div class="fd-lead" style="font-size:9px;padding:0 12px">${text}</div>` + gap(2) +
        K.btn(btn, { icon: glyph, size: 'mid', a }) + K.grow() +
        `<div style="display:flex">${K.btn('Dismiss', { kind: 'line', size: 'mid', a: 'dismiss' })}</div>`, 380);

    D['support'] = {
        title: 'Getting help from ShopKite',
        steps: [
            {
                cap: 'Open the **Menu**, open **Customer Support** and tap **Chat with us**.',
                s: supportMenu(),
                enter: 'up',
                acts: [['tap', 'mi-chat-with-us']],
            },
            {
                cap: 'Tap **Chat with us** to open WhatsApp with our team (+234 906 2000 393), or email hello@shopkite.com.ng.',
                s: sheet(sales(), supportSheet('Chat with us', 'chat-with-us.gif',
                    `Need help? We're just a chat away! Reach us on WhatsApp at <span class="fd-or">+234 906 2000 393</span> or send us an email at <span class="fd-or">hello@shopkite.com.ng</span>`,
                    'Chat with us', 'chatSupport', 'chat')),
                enter: 'up',
                acts: [['tap', 'chat']],
            },
            {
                cap: 'In the same section, **FAQs** points you to these answers.',
                s: supportMenu(),
                enter: 'up',
                acts: [['tap', 'mi-faqs']],
            },
            {
                cap: 'Tap **View FAQs** to open the FAQs on shopkite.com.ng.',
                s: sheet(sales(), supportSheet('FAQs', 'faq.gif', 'Stuck? We can help! Our FAQs have answers to common problems. Tap the button below to learn more.', 'View FAQs', 'faqs', 'view')),
                enter: 'up',
                acts: [['tap', 'view']],
            },
            {
                cap: '**About ShopKite** tells you more about the app.',
                s: supportMenu(),
                enter: 'up',
                acts: [['tap', 'mi-about-shopkite']],
            },
            {
                cap: 'Tap **Go to shopkite.com.ng** to visit our website.',
                s: sheet(sales(), supportSheet('About ShopKite', 'shopkite-city.gif',
                    'We get it – running a business is hard work. That\'s why we built ShopKite Merchant to simplify your daily operations. Tap the button below to learn more.',
                    'Go to shopkite.com.ng', 'aboutShopkite', 'go', { h: 96 })),
                enter: 'up',
                acts: [['tap', 'go']],
            },
            {
                cap: 'If something goes wrong on our side, the message has **Chat with us**: it opens WhatsApp with the details already written for our team.',
                s: sheet(K.page({ left: 'back', title: 'New Customer' },
                    K.input({ icon: 'user', fl: 'First Name', val: 'Ada' }) + K.input({ icon: 'user', fl: 'Last Name', val: 'Okoro' }) +
                    `<div class="fd-cr">${dial()}${K.input({ icon: 'mobile', fl: 'Mobile Number', val: '08031234567' })}</div>`,
                    K.btn('Add Customer', { size: 'mid' })), warn('Customer not saved', 'Service unavailable', 'Close', 'Chat with us', { actA: 'chat' })),
                enter: 'up',
                acts: [['tap', 'chat']],
            },
        ],
    };

    // ── App Settings ─────────────────────────────────────────────────────────
    const tile = (inner, o = {}) => `<div${at(o.a)} style="flex-shrink:0;display:flex;align-items:center;gap:8px;padding:${o.pad || '8px 12px'};border-radius:16px;background:#fff6f3;border:1px solid #ffe7d0;${o.style || ''}">${inner}</div>`;
    const tb = (t, o = {}) => `<b style="font-size:9.5px;font-weight:700;color:${o.color || '#4d4d4d'}">${t}</b>`;
    const lightDark = (dark) => `${tb('Light mode', { color: dark ? '#a6a6a6' : '#4d4d4d' })}<span class="fd-sw${dark ? ' fd-on' : ''}"${at('dark')}></span>${tb('Dark mode', { color: dark ? '#4d4d4d' : '#a6a6a6' })}`;
    const chev = (name) => `<span style="margin-left:auto;color:${OR};display:flex">${ic(name || 'right', 14, 2.6)}</span>`;
    const printersInner = (open) => `<div style="display:flex;align-items:center">${tb('Receipt printers')}${chev(open ? 'up' : 'down')}</div>` +
        (open ? `<div style="font-size:8px;color:#4d4d4d">No printer set up yet. Add one to print receipts.</div>` + K.btn('Add printer', { kind: 'line', icon: 'plus', size: 'full' }) : '');
    function settingsPage(o = {}) {
        const printers = tile(printersInner(o.printers), { a: 'printers', style: 'flex-direction:column;align-items:stretch;gap:7px' });
        const body = tile(lightDark(o.dark), { a: 'lm', style: 'justify-content:center;gap:12px' }) +
            tile(tb('Pending sales reminder') + `<span${at('remind')} style="margin-left:auto;display:flex;align-items:center;gap:5px;font-size:9.5px;color:#4d4d4d"><span${at('remindv')}>Every ${o.mins || 5} mins</span>${ic('down', 10, 2.6)}</span>`, { pad: '6px 12px' }) +
            tile(tb('Receipt info') + chev(), { a: 'receiptinfo' }) + printers +
            tile(tb('App sounds') + `<span style="margin-left:auto;background:${OR};color:#fff;font-size:8px;font-weight:700;border-radius:999px;padding:2px 7px">${o.sounds || '5/5'}</span>${chev().replace('margin-left:auto;', '')}`, { a: 'sounds' }) +
            tile(`<div style="flex:1"><div style="font-size:9.5px;font-weight:700;color:#4d4d4d">Share usage statistics</div><div style="font-size:7.5px;color:#a6a6a6;margin-top:1px">Helps improve ShopKite. No names, phone numbers or amounts are sent.</div></div>` +
                `<span class="fd-sw${o.stats === false ? '' : ' fd-on'}"${at('stats')}></span>`) +
            tile(`<div style="flex:1"><div style="font-size:9.5px;font-weight:700;color:${OR}">Delete account</div><div style="font-size:7.5px;color:#a6a6a6;margin-top:1px">Permanently delete your ShopKite account.</div></div>` +
                `<span style="color:${OR};display:flex">${ic('trash', 15)}</span>`, { a: 'delete' });
        const menu = `<div style="position:absolute;right:26px;top:109px;z-index:5;background:#fff;border-radius:4px;box-shadow:0 4px 14px rgba(0,0,0,.2);padding:4px 0;font-size:9.5px;color:#333">` +
            [1, 3, 5, 10].map((m) => `<div${at('r' + m)} style="padding:6px 16px${m === (o.mins || 5) ? ';background:#f1f1f1' : ''}">Every ${m} min${m === 1 ? '' : 's'}</div>`).join('') + '</div>';
        return K.top({ left: 'back' }) + atitle('Settings', { size: 20 }) +
            `<div class="fd-pg" style="gap:7px;padding:10px 22px 10px">${body}</div>` +
            `<div class="fd-foot">${o.saveReady ? K.btn('Save', { size: 'mid', a: 'save' })
                : K.btn('Save', { size: 'mid', kind: 'off', a: 'save0' }) + K.btn('Save', { size: 'mid', a: 'save', style: 'display:none' })}</div>` +
            hidden('rmenu', menu);
    }
    const okSheet = (title, line) => `<div class="fd-dim"></div><div class="fd-sheet" style="background:${OR};min-height:290px;align-items:center;color:#fff">` +
        `<span class="fd-x" style="background:rgba(255,255,255,.25);color:#fff">${ic('x', 12, 2.6)}</span>${gap(26)}` +
        `<svg class="fd-tick" viewBox="0 0 100 100" aria-hidden="true" style="width:74px;height:74px"><circle cx="50" cy="50" r="45"/><path d="M30 52 44 65 71 37"/></svg>${gap(8)}` +
        `<div style="font-size:13px;font-weight:600;text-align:center">${title}</div><div style="font-size:9.5px;text-align:center">${line}</div>` +
        K.grow() + K.btn('Done', { kind: 'white', size: 'full', a: 'done', style: 'height:32px;font-size:10px;font-weight:600' }) + '</div>';
    const SPEAKER = '<svg width="13" height="13" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 9h4l5-4v14l-5-4H4z" fill="currentColor"/><path d="M16 8.5a5 5 0 0 1 0 7M18.5 6a8.5 8.5 0 0 1 0 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>';
    const SOUNDS = [['Sale completed', 'When a sale is recorded'], ['Sale received', 'When a sale is sent to this phone for checkout'], ['Ready to sell', 'When sign-in or store setup is done'],
        ['Success popups', 'When something is saved, changed or deleted'], ['Error sounds', 'When something goes wrong (wrong PIN, no internet...)']];
    const soundsSheet = () => `<div style="display:flex;flex-direction:column;gap:9px">` +
        `<div style="text-align:center;font-size:13px;font-weight:600;color:#4d4d4d">App Sounds</div>` +
        `<div${at('summary')}>${grey('All sounds are on. The phone\'s silent switch also mutes them.', { size: 8 })}</div>` +
        `<div style="background:#fff6f3;border:1px solid #ffe7d0;border-radius:10px;padding:9px 10px;display:flex;flex-direction:column;gap:7px">` +
        `<div style="display:flex;align-items:center;gap:4px;color:${OR}">${SPEAKER}<b style="font-size:11px;flex:1">Sounds</b><span style="background:${OR};color:#fff;font-size:8px;font-weight:700;border-radius:999px;padding:2px 7px"${at('count')}>5/5</span></div>` +
        SOUNDS.map(([t, d], i) => `<div class="fd-on"${at('snd' + i)} style="display:flex;align-items:center;gap:8px;padding-top:6px;border-top:${i ? '1px solid #ffe7d0' : '0'}">` +
            `<div style="flex:1"><div style="font-size:9.5px;font-weight:700;color:${OR}"${at('sndt' + i)}>${t}</div><div style="font-size:8px;color:#4d4d4d">${d}</div></div><span class="fd-sw"></span></div>`).join('') + '</div>' +
        `<div class="fd-two" style="display:flex;gap:10px"><span${at('allw')} style="flex:1;display:flex">${K.btn('Turn all off', { kind: 'line', size: 'full' })}</span>${K.btn('Done', { size: 'full', a: 'done' })}</div></div>`;

    D['settings'] = {
        title: 'A tour of App Settings',
        steps: [
            {
                cap: 'Open the **Menu**, open **General** and tap **App Settings**.',
                s: K.menu(sales(), { open: ['General'], scroll: 150 }),
                enter: 'up',
                acts: [['tap', 'mi-app-settings']],
            },
            {
                cap: 'Use the switch to change between **Light mode** and **Dark mode**. The app changes straight away.',
                s: settingsPage(),
                acts: [['tap', 'dark', { text: ['lm', lightDark(true)] }], ['wait', 500], ['tap', 'dark', { text: ['lm', lightDark(false)] }]],
            },
            {
                cap: '**Pending sales reminder** sets how often ShopKite reminds you about sales waiting on the phone. Pick one and tap **Save**.',
                s: settingsPage(),
                enter: 'none',
                acts: [['tap', 'remind', { show: 'rmenu' }], ['tap', 'r10', { hide: ['rmenu', 'save0'], show: 'save', text: ['remindv', 'Every 10 mins'] }], ['tap', 'save']],
            },
            {
                cap: '**Reminder Updated Successfully.** Tap **Done**.',
                s: settingsPage({ mins: 10 }) + okSheet('Reminder Updated Successfully', 'Pending sales reminder: <b>every 10 mins</b>'),
                enter: 'up',
                acts: [['tap', 'done']],
            },
            {
                cap: '**Receipt info** sets what your receipts show. **Receipt printers** lists your printers; tap it, then **Add printer** to set one up.',
                s: settingsPage({ mins: 10 }),
                enter: 'none',
                acts: [['tap', 'printers', { text: ['printers', printersInner(true)] }], ['tap', 'sounds']],
            },
            {
                cap: '**App sounds**: switch each sound on or off (or all at once), then tap **Done**. Your phone\'s silent switch mutes them too.',
                s: sheet(settingsPage({ mins: 10, printers: true }), soundsSheet(), { x: false, white: true }),
                enter: 'up',
                acts: [['tap', 'snd1', { off: 'snd1', text: [['count', '4/5'], ['sndt1', '<span style="color:#4d4d4d">Sale received</span>'],
                    ['summary', grey('4 of 5 sounds are on. The phone\'s silent switch also mutes them.', { size: 8 })], ['allw', K.btn('Turn all on', { kind: 'line', size: 'full' })]] }], ['tap', 'done']],
            },
            {
                cap: '**Share usage statistics** helps improve ShopKite; no names, phone numbers or amounts are sent. **Delete account** is at the bottom.',
                s: settingsPage({ mins: 10, printers: true, sounds: '4/5' }),
                enter: 'none',
                acts: [['tap', 'stats', { off: 'stats' }]],
            },
        ],
    };

    // ── Deleting the account ─────────────────────────────────────────────────
    const settingsBase = () => settingsPage();
    D['delete-account'] = {
        title: 'Deleting your account',
        steps: [
            {
                cap: 'Open the **Menu**, open **General** and tap **App Settings**.',
                s: K.menu(sales(), { open: ['General'], scroll: 150 }),
                enter: 'up',
                acts: [['tap', 'mi-app-settings']],
            },
            {
                cap: 'At the bottom, tap **Delete account**.',
                s: settingsBase(),
                acts: [['tap', 'delete']],
            },
            {
                cap: 'Read what will be deleted. If your account owns stores, they go too, with everything in them and their staff accounts. Tap **Continue**.',
                s: sheet(settingsBase(), box(K.h('Delete your account?', { big: true }) +
                    K.lead('This cannot be undone. Deleting your account permanently deletes:') +
                    ['your account and sign-in', 'every store you own, with all its products, sales, customers, suppliers and other records', 'every staff account under your stores']
                        .map((r) => `<div style="display:flex;gap:7px;font-size:8.5px;color:#4d4d4d;line-height:1.35;flex-shrink:0;padding:0 6px"><i style="flex:0 0 4px;height:4px;margin-top:4px;border-radius:50%;background:${OR}"></i><span>${r}</span></div>`).join('') +
                    K.grow() + btnRow(K.btn('Cancel', { kind: 'line', size: 'mid' }), K.btn('Continue', { size: 'mid', a: 'continue' })), 250)),
                enter: 'up',
                acts: [['tap', 'continue']],
            },
            {
                cap: 'Enter your PIN and tap **Continue**.',
                s: sheet(settingsBase(), `<div style="display:flex;flex-direction:column;gap:10px;padding:4px 6px 10px">${K.h('Enter your PIN', { big: true })}` +
                    K.lead('Enter your PIN to delete your account.') +
                    K.input({ fl: 'Your PIN', ph: 'Your PIN', center: true, a: 'pin' }) +
                    `<div class="fd-two" style="display:flex;gap:10px">${K.btn('Cancel', { kind: 'line', size: 'full' })}${K.btn('Continue', { size: 'full', a: 'continue' })}</div></div>`, { x: false }),
                enter: 'up',
                acts: [['type', 'pin', '••••'], ['tap', 'continue']],
            },
            {
                cap: 'To confirm it is you, choose how to get a code.',
                s: sheet(settingsBase(), channelSheet('Confirm it is you', `We will send a code to ${ME.intl} to confirm that you want to delete this account.`)),
                enter: 'up',
                acts: [['tap', 'wa']],
            },
            {
                cap: 'Type the code and tap **Delete account**.',
                s: sheet(settingsBase(), codeSheet(`We sent a code to ${ME.intl}. Enter it to permanently delete your account.`, { verify: 'Delete account', icon: 'trash' })),
                enter: 'up',
                acts: [['type', 'otp', '482913'], ['tap', 'verify']],
            },
            {
                cap: '**Account deleted.** You are signed out and back on the sign-in page.',
                s: sheet(signPage(1), tallOk('Account deleted', 'Your account has been deleted and you have been signed out.', 'Continue')),
                enter: 'fade',
                acts: [['tap', 'ok']],
            },
        ],
    };
})();
