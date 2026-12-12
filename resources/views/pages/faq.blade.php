@extends('layouts.app')

@section('title', 'Frequently Asked Questions — ShopKite Merchant')
@section('meta_description', 'Find answers to common questions about using ShopKite Merchant POS app, managing products, sales, inventory, customers, supplies, deliveries, stores, reports, taxes, printers and receipts.')

@section('extra_css')
<link rel="stylesheet" href="{{ asset('css/faq.css') }}?v={{ filemtime(public_path('css/faq.css')) }}">
<link rel="stylesheet" href="{{ asset('css/faq-demos.css') }}?v={{ filemtime(public_path('css/faq-demos.css')) }}">
@endsection

@section('content')
<main class="faq-page-wrapper">
    <!-- Overlay for Mobile Slide-in Drawer -->
    <div class="faq-sidebar-overlay" id="faqSidebarOverlay"></div>

    <!-- Left Sticky Sidebar Tree -->
    <aside class="faq-sidebar" id="faqSidebar">
        <div class="faq-sidebar-header">
            <span class="faq-sidebar-title">Categories</span>
            <button type="button" class="faq-sidebar-toggle" id="faqSidebarToggle" title="Toggle Panel" aria-label="Toggle Panel">
                <svg class="faq-toggle-icon-desktop" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6"/>
                </svg>
                <svg class="faq-toggle-icon-mobile" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"/>
                    <line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>

        <nav class="faq-tree-nav">
            <div class="faq-tree-group open" data-category="getting-started">
                <div class="faq-tree-header" data-tooltip="Getting Started">
                    <div class="faq-nav-icon">
                        <img src="{{ asset('img/faq/getting-started.jpg') }}" alt="Getting Started" width="22" height="22">
                    </div>
                    <span class="faq-nav-label">Getting Started</span>
                    <svg class="faq-tree-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
                <div class="faq-tree-submenu">
                    <a href="#gs-about" class="faq-tree-subitem sub-active" data-faq="gs-about">About Us & What is ShopKite?</a>
                    <a href="#gs-download" class="faq-tree-subitem " data-faq="gs-download">How To Download The Shopkite Merchant App</a>
                    <a href="#gs-signup" class="faq-tree-subitem " data-faq="gs-signup">How To Sign Up (Register Your Business)</a>
                    <a href="#gs-signin" class="faq-tree-subitem " data-faq="gs-signin">How To Sign In</a>
                                    <a href="#gs-verify" class="faq-tree-subitem " data-faq="gs-verify">How To Verify Your Phone Number</a>
                    <a href="#code-not-received" class="faq-tree-subitem " data-faq="code-not-received">I Did Not Get My Verification Code</a>
                    <a href="#gs-owner-staff" class="faq-tree-subitem " data-faq="gs-owner-staff">What Is The Difference Between An Owner, A Manager And A Sales Agent?</a>
                </div>
            </div>
            <div class="faq-tree-group " data-category="sales">
                <div class="faq-tree-header" data-tooltip="Sales">
                    <div class="faq-nav-icon">
                        <img src="{{ asset('img/faq/sales-icon.jpg') }}" alt="Sales" width="22" height="22">
                    </div>
                    <span class="faq-nav-label">Sales</span>
                    <svg class="faq-tree-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
                <div class="faq-tree-submenu">
                    <a href="#sale-make" class="faq-tree-subitem " data-faq="sale-make">How To Make A Sale (Scanning & Searching)</a>
                    <a href="#sale-records" class="faq-tree-subitem " data-faq="sale-records">How To Find A Sale In Sales Record</a>
                    <a href="#sale-discount" class="faq-tree-subitem " data-faq="sale-discount">How To Apply Discounts To A Sale</a>
                    <a href="#sale-tax" class="faq-tree-subitem " data-faq="sale-tax">How To Add Tax To A Sale</a>
                    <a href="#sale-receipt" class="faq-tree-subitem " data-faq="sale-receipt">How To Print Receipts After A Sale</a>
                    <a href="#sale-pause" class="faq-tree-subitem " data-faq="sale-pause">How To Pause A Sale</a>
                    <a href="#sale-owing" class="faq-tree-subitem " data-faq="sale-owing">What Is An Owing Record & How To Apply It</a>
                    <a href="#sale-pending" class="faq-tree-subitem " data-faq="sale-pending">How To Check For Pending Sales On A Device</a>
                    <a href="#sale-refund" class="faq-tree-subitem " data-faq="sale-refund">How To Refund A Sale</a>
                    <a href="#sale-transfer" class="faq-tree-subitem " data-faq="sale-transfer">How To Transfer A Sale To A Checkout Staff</a>
                    <a href="#sale-receive" class="faq-tree-subitem " data-faq="sale-receive">How To Receive & Complete A Sale Sent By Sales Staff</a>
                                    <a href="#sale-wholesale" class="faq-tree-subitem " data-faq="sale-wholesale">How To Sell A Product At A Wholesale Price</a>
                    <a href="#sale-search-missing" class="faq-tree-subitem " data-faq="sale-search-missing">What If I Cannot Find A Product While Selling?</a>
                    <a href="#sale-saved-phone" class="faq-tree-subitem " data-faq="sale-saved-phone">What Does “Saved On This Phone Only” Mean?</a>
                    <a href="#sale-review" class="faq-tree-subitem " data-faq="sale-review">What Does “To Review” Mean On A Sale?</a>
                    <a href="#sale-pay-wait" class="faq-tree-subitem " data-faq="sale-pay-wait">Why Does It Say “Hold On While We Confirm Your Payment”?</a>
                </div>
            </div>
            <div class="faq-tree-group " data-category="products">
                <div class="faq-tree-header" data-tooltip="Products & Inventory">
                    <div class="faq-nav-icon">
                        <img src="{{ asset('img/faq/products-inventory.jpg') }}" alt="Products & Inventory" width="22" height="22">
                    </div>
                    <span class="faq-nav-label">Products & Inventory</span>
                    <svg class="faq-tree-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
                <div class="faq-tree-submenu">
                    <a href="#prod-add" class="faq-tree-subitem " data-faq="prod-add">How To Add A New Product (Search, Scan & Custom)</a>
                    <a href="#prod-update" class="faq-tree-subitem " data-faq="prod-update">How To Update A Product</a>
                    <a href="#prod-delete" class="faq-tree-subitem " data-faq="prod-delete">How To Delete A Product</a>
                    <a href="#prod-move" class="faq-tree-subitem " data-faq="prod-move">How To Move Products Across Stores / Warehouses</a>
                    <a href="#prod-reset-qty" class="faq-tree-subitem " data-faq="prod-reset-qty">How To Reduce Or Reset A Product’s Quantity</a>
                    <a href="#prod-expiry" class="faq-tree-subitem " data-faq="prod-expiry">How To Check Expiring Products</a>
                    <a href="#prod-min-qty" class="faq-tree-subitem " data-faq="prod-min-qty">What Is Minimum Quantity & Low-Stock Alerts?</a>
                    <a href="#prod-volume" class="faq-tree-subitem " data-faq="prod-volume">What Is Wholesale Pricing &amp; How To Set It?</a>
                    <a href="#prod-history" class="faq-tree-subitem " data-faq="prod-history">How To Check A Product's History</a>
                                    <a href="#prod-photo" class="faq-tree-subitem " data-faq="prod-photo">How To Add Or View A Product Photo</a>
                    <a href="#prod-discount" class="faq-tree-subitem " data-faq="prod-discount">How To Give A Product A Unit Discount</a>
                    <a href="#prod-tax" class="faq-tree-subitem " data-faq="prod-tax">How To Add A Discount Or Tax To A Product</a>
                    <a href="#prod-manufacturer" class="faq-tree-subitem " data-faq="prod-manufacturer">How To Choose Or Suggest A Manufacturer And Category</a>
                    <a href="#prod-other-store" class="faq-tree-subitem " data-faq="prod-other-store">Why Can’t I Change A Product’s Name Or Size?</a>
                </div>
            </div>
            <div class="faq-tree-group " data-category="customer">
                <div class="faq-tree-header" data-tooltip="Customer Management">
                    <div class="faq-nav-icon">
                        <img src="{{ asset('img/faq/customer.jpg') }}" alt="Customer Management" width="22" height="22">
                    </div>
                    <span class="faq-nav-label">Customer Management</span>
                    <svg class="faq-tree-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
                <div class="faq-tree-submenu">
                    <a href="#cust-add" class="faq-tree-subitem " data-faq="cust-add">How To Add A New Customer</a>
                    <a href="#cust-update" class="faq-tree-subitem " data-faq="cust-update">How To Update Customer Details</a>
                    <a href="#cust-birthday" class="faq-tree-subitem " data-faq="cust-birthday">How To Check Upcoming Customer Birthdays</a>
                                    <a href="#cust-gender" class="faq-tree-subitem " data-faq="cust-gender">Why Does ShopKite Ask For A Customer’s Gender?</a>
                </div>
            </div>
            <div class="faq-tree-group " data-category="delivery">
                <div class="faq-tree-header" data-tooltip="Delivery & Orders">
                    <div class="faq-nav-icon">
                        <img src="{{ asset('img/faq/delivery-orders.jpg') }}" alt="Delivery & Orders" width="22" height="22">
                    </div>
                    <span class="faq-nav-label">Delivery & Orders</span>
                    <svg class="faq-tree-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
                <div class="faq-tree-submenu">
                    <a href="#deliv-agents" class="faq-tree-subitem " data-faq="deliv-agents">Who Are Delivery Agents & How Do They Work?</a>
                    <a href="#deliv-rates" class="faq-tree-subitem " data-faq="deliv-rates">How To Add Delivery Rates</a>
                    <a href="#deliv-check" class="faq-tree-subitem " data-faq="deliv-check">How To Check &amp; Update Orders</a>
                    <a href="#order-create" class="faq-tree-subitem " data-faq="order-create">How To Create An Order For A Customer</a>
                                    <a href="#deliv-orders-list" class="faq-tree-subitem " data-faq="deliv-orders-list">How To Find An Order</a>
                </div>
            </div>
            <div class="faq-tree-group " data-category="supply">
                <div class="faq-tree-header" data-tooltip="Supply & Restocking">
                    <div class="faq-nav-icon">
                        <img src="{{ asset('img/faq/supply.jpg') }}" alt="Supply & Restocking" width="22" height="22">
                    </div>
                    <span class="faq-nav-label">Supply & Restocking</span>
                    <svg class="faq-tree-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
                <div class="faq-tree-submenu">
                    <a href="#sup-add" class="faq-tree-subitem " data-faq="sup-add">How To Add New Suppliers</a>
                    <a href="#sup-update" class="faq-tree-subitem " data-faq="sup-update">How To Update Supplier's Records</a>
                    <a href="#sup-record" class="faq-tree-subitem " data-faq="sup-record">How To Record A New Supply</a>
                    <a href="#sup-records" class="faq-tree-subitem " data-faq="sup-records">What Are Supply Records & How To Track Them?</a>
                                    <a href="#sup-refund" class="faq-tree-subitem " data-faq="sup-refund">How To Return Products To A Supplier (Refund A Supply)</a>
                    <a href="#sup-find" class="faq-tree-subitem " data-faq="sup-find">How To Find A Supplier’s Records</a>
                </div>
            </div>
            <div class="faq-tree-group " data-category="expenses">
                <div class="faq-tree-header" data-tooltip="Expenses">
                    <div class="faq-nav-icon">
                        <img src="{{ asset('img/faq/expenses.jpg') }}" alt="Expenses" width="22" height="22">
                    </div>
                    <span class="faq-nav-label">Expenses</span>
                    <svg class="faq-tree-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
                <div class="faq-tree-submenu">
                    <a href="#exp-record" class="faq-tree-subitem " data-faq="exp-record">How To Record A New Expense</a>
                    <a href="#exp-view" class="faq-tree-subitem " data-faq="exp-view">How To View All My Expenses</a>
                    <a href="#exp-delete" class="faq-tree-subitem " data-faq="exp-delete">How To Delete An Expense</a>
                </div>
            </div>
            <div class="faq-tree-group " data-category="stores">
                <div class="faq-tree-header" data-tooltip="Stores, Warehouses & Staff">
                    <div class="faq-nav-icon">
                        <img src="{{ asset('img/faq/stores-warehouses-staff.jpg') }}" alt="Stores, Warehouses & Staff" width="22" height="22">
                    </div>
                    <span class="faq-nav-label">Stores, Warehouses & Staff</span>
                    <svg class="faq-tree-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
                <div class="faq-tree-submenu">
                    <a href="#store-create" class="faq-tree-subitem " data-faq="store-create">How To Create A New Store Or Warehouse</a>
                    <a href="#store-switch" class="faq-tree-subitem " data-faq="store-switch">How To Switch Between Stores</a>
                    <a href="#store-staff" class="faq-tree-subitem " data-faq="store-staff">How To Manage Staff & Permissions In My Store</a>
                    <a href="#store-update" class="faq-tree-subitem " data-faq="store-update">How To Update Details On My Store / Warehouse</a>
                    <a href="#store-delete" class="faq-tree-subitem " data-faq="store-delete">How To Delete A Store Or Warehouse</a>
                    <a href="#store-subscription" class="faq-tree-subitem " data-faq="store-subscription">How To Check My Subscription Status</a>
                                    <a href="#store-transfer" class="faq-tree-subitem " data-faq="store-transfer">How To Transfer Ownership Of A Store</a>
                    <a href="#sub-renew-all" class="faq-tree-subitem " data-faq="sub-renew-all">How To Renew All My Stores In One Payment</a>
                    <a href="#sub-expired" class="faq-tree-subitem " data-faq="sub-expired">What Happens When My Subscription Ends?</a>
                    <a href="#acc-request" class="faq-tree-subitem " data-faq="acc-request">What Does “Your Permissions Don’t Include…” Mean?</a>
                    <a href="#store-removed" class="faq-tree-subitem " data-faq="store-removed">Why Does It Say “You Were Removed As Staff”?</a>
                    <a href="#store-locations" class="faq-tree-subitem " data-faq="store-locations">Why Does ShopKite Ask Me To Complete My Store’s Location?</a>
                </div>
            </div>
            <div class="faq-tree-group " data-category="reports">
                <div class="faq-tree-header" data-tooltip="Business Report &amp; Taxes">
                    <div class="faq-nav-icon">
                        <img src="{{ asset('img/faq/reports.jpg') }}" alt="Business Report &amp; Taxes" width="22" height="22">
                    </div>
                    <span class="faq-nav-label">Business Report &amp; Taxes</span>
                    <svg class="faq-tree-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
                <div class="faq-tree-submenu">
                    <a href="#rep-what" class="faq-tree-subitem " data-faq="rep-what">What Is The Business Report &amp; How To Read It</a>
                    <a href="#rep-assistant" class="faq-tree-subitem " data-faq="rep-assistant">How To Ask About Your Business (Reports Assistant)</a>
                    <a href="#rep-assistant-remove" class="faq-tree-subitem " data-faq="rep-assistant-remove">How To Remove The Reports Assistant</a>
                    <a href="#rep-assistant-phones" class="faq-tree-subitem " data-faq="rep-assistant-phones">Why Don’t I See “Ask About Your Business”?</a>
                    <a href="#rep-pdf" class="faq-tree-subitem " data-faq="rep-pdf">How To Export A Report As A PDF</a>
                    <a href="#rep-old" class="faq-tree-subitem " data-faq="rep-old">How To Unlock Reports From Previous Years</a>
                    <a href="#tax-add" class="faq-tree-subitem " data-faq="tax-add">How To Add And Manage Taxes</a>
                    <a href="#tax-collected" class="faq-tree-subitem " data-faq="tax-collected">How To See The Tax You Collected</a>
                </div>
            </div>
            <div class="faq-tree-group " data-category="printing">
                <div class="faq-tree-header" data-tooltip="Printing &amp; Receipts">
                    <div class="faq-nav-icon">
                        <img src="{{ asset('img/faq/printing.jpg') }}" alt="Printing &amp; Receipts" width="22" height="22">
                    </div>
                    <span class="faq-nav-label">Printing &amp; Receipts</span>
                    <svg class="faq-tree-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
                <div class="faq-tree-submenu">
                    <a href="#print-which" class="faq-tree-subitem " data-faq="print-which">Which Printers Can I Use With ShopKite?</a>
                    <a href="#print-bluetooth" class="faq-tree-subitem " data-faq="print-bluetooth">How To Print A Receipt With A Bluetooth Printer</a>
                    <a href="#print-wifi" class="faq-tree-subitem " data-faq="print-wifi">How To Print A Receipt With A Wi-Fi Printer</a>
                    <a href="#print-a4" class="faq-tree-subitem " data-faq="print-a4">How To Print An A4 Receipt</a>
                    <a href="#print-settings" class="faq-tree-subitem " data-faq="print-settings">How To Manage Your Receipt Printers</a>
                    <a href="#print-troubleshoot" class="faq-tree-subitem " data-faq="print-troubleshoot">My Receipt Did Not Print: What Should I Check?</a>
                    <a href="#receipt-details" class="faq-tree-subitem " data-faq="receipt-details">How To Change What Appears On My Receipts</a>
                </div>
            </div>
            <div class="faq-tree-group " data-category="general">
                <div class="faq-tree-header" data-tooltip="General Settings & Data">
                    <div class="faq-nav-icon">
                        <img src="{{ asset('img/faq/general-settings.jpg') }}" alt="General Settings & Data" width="22" height="22">
                    </div>
                    <span class="faq-nav-label">General Settings & Data</span>
                    <svg class="faq-tree-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
                <div class="faq-tree-submenu">
                    <a href="#gen-notif" class="faq-tree-subitem " data-faq="gen-notif">How To Check Notifications</a>
                    <a href="#gen-export" class="faq-tree-subitem " data-faq="gen-export">How To Export My Store Records</a>
                    <a href="#gen-reset-store" class="faq-tree-subitem " data-faq="gen-reset-store">How To Reset Quantities Of All Products To Zero</a>
                    <a href="#gen-payment" class="faq-tree-subitem " data-faq="gen-payment">How To Add Or Delete Payment Methods</a>
                                    <a href="#gen-settings" class="faq-tree-subitem " data-faq="gen-settings">What Can I Change In App Settings?</a>
                    <a href="#gen-profile" class="faq-tree-subitem " data-faq="gen-profile">How To Edit Your Profile Or Change Your PIN</a>
                    <a href="#gen-signout" class="faq-tree-subitem " data-faq="gen-signout">How To Sign Out Or Switch Staff</a>
                    <a href="#gen-delete-account" class="faq-tree-subitem " data-faq="gen-delete-account">How To Delete My ShopKite Account</a>
                    <a href="#gen-date" class="faq-tree-subitem " data-faq="gen-date">How Do I Pick A Date Or Time Period?</a>
                </div>
            </div>
            <div class="faq-tree-group " data-category="extras">
                <div class="faq-tree-header" data-tooltip="Extras & App Info">
                    <div class="faq-nav-icon">
                        <img src="{{ asset('img/faq/extras-app.jpg') }}" alt="Extras & App Info" width="22" height="22">
                    </div>
                    <span class="faq-nav-label">Extras & App Info</span>
                    <svg class="faq-tree-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
                <div class="faq-tree-submenu">
                    <a href="#extra-devices" class="faq-tree-subitem " data-faq="extra-devices">Can I Use The ShopKite App On Multiple Devices?</a>
                    <a href="#extra-scanner" class="faq-tree-subitem " data-faq="extra-scanner">How To Use A Barcode Scanner Device</a>
                    <a href="#extra-update" class="faq-tree-subitem " data-faq="extra-update">How To Update The ShopKite Merchant App</a>
                    <a href="#extra-pin" class="faq-tree-subitem " data-faq="extra-pin">How To Reset Your PIN</a>
                    <a href="#extra-insights" class="faq-tree-subitem " data-faq="extra-insights">Where Is ShopKite Insights? (Now Reports)</a>
                                    <a href="#update-v5" class="faq-tree-subitem " data-faq="update-v5">Updating From An Older Version (v4) To Version 5</a>
                    <a href="#extra-support" class="faq-tree-subitem " data-faq="extra-support">How Do I Contact ShopKite Support?</a>
                </div>
            </div>
        </nav>
    </aside>

    <!-- Main Content Area -->
    <section class="faq-main-content">
        <!-- Mobile Drawer Trigger Button -->
        <button type="button" class="faq-mobile-drawer-btn" id="faqMobileDrawerBtn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            <span>Browse Category Topics</span>
        </button>

        <!-- Page Header -->
        <div class="faq-header">
            <h1 class="faq-title">Frequently Asked Questions</h1>
            <p class="faq-subtitle">Need help with ShopKite Merchant? Search keywords or browse topics below to learn how to manage products, record sales, track inventory, and scale your business.</p>
        </div>

        <!-- Sticky Search Bar -->
        <div class="faq-search-wrap">
            <div class="faq-search-inner">
                <div class="faq-search-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                </div>
                <input type="text" id="faqSearchInput" class="faq-search-input" placeholder="Search FAQs by question or topic (e.g. sign up, receipt, printer, report)..." aria-label="Search FAQs">
                <button type="button" class="faq-search-clear" id="faqSearchClear" aria-label="Clear search" title="Clear search">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- No Results Box -->
        <div class="faq-no-results" id="faqNoResults">
            <p>No matching questions found. Try searching with different keywords or browse the categories on the left.</p>
        </div>

        <!-- ── Category Quick-Tags (Listed Above Sections, Cleanly Wrapping on Mobile) ── -->
        <div class="faq-category-tags-wrap" aria-label="FAQ Category Navigation">
            <a href="#getting-started" class="faq-category-tag active" data-category="getting-started">
                <span class="faq-cat-tag-dot"></span>
                <span>Getting Started</span>
            </a>
            <a href="#sales" class="faq-category-tag" data-category="sales">
                <span class="faq-cat-tag-dot"></span>
                <span>Sales</span>
            </a>
            <a href="#products" class="faq-category-tag" data-category="products">
                <span class="faq-cat-tag-dot"></span>
                <span>Products &amp; Inventory</span>
            </a>
            <a href="#customer" class="faq-category-tag" data-category="customer">
                <span class="faq-cat-tag-dot"></span>
                <span>Customer Management</span>
            </a>
            <a href="#delivery" class="faq-category-tag" data-category="delivery">
                <span class="faq-cat-tag-dot"></span>
                <span>Delivery &amp; Orders</span>
            </a>
            <a href="#supply" class="faq-category-tag" data-category="supply">
                <span class="faq-cat-tag-dot"></span>
                <span>Supply &amp; Restocking</span>
            </a>
            <a href="#expenses" class="faq-category-tag" data-category="expenses">
                <span class="faq-cat-tag-dot"></span>
                <span>Expenses</span>
            </a>
            <a href="#stores" class="faq-category-tag" data-category="stores">
                <span class="faq-cat-tag-dot"></span>
                <span>Stores &amp; Staff</span>
            </a>
            <a href="#reports" class="faq-category-tag" data-category="reports">
                <span class="faq-cat-tag-dot"></span>
                <span>Reports &amp; Taxes</span>
            </a>
            <a href="#printing" class="faq-category-tag" data-category="printing">
                <span class="faq-cat-tag-dot"></span>
                <span>Printing &amp; Receipts</span>
            </a>
            <a href="#general" class="faq-category-tag" data-category="general">
                <span class="faq-cat-tag-dot"></span>
                <span>General Settings</span>
            </a>
            <a href="#extras" class="faq-category-tag" data-category="extras">
                <span class="faq-cat-tag-dot"></span>
                <span>Extras &amp; App Info</span>
            </a>
        </div>

        <!-- FAQ Categories & Accordion Groups -->
        <!-- Category: Getting Started -->
        <section class="faq-category-section" id="getting-started">
            <h2 class="faq-category-header">
                <span class="faq-cat-icon">
                    <img src="{{ asset('img/faq/getting-started.jpg') }}" alt="Getting Started" width="34" height="34">
                </span>
                Getting Started
            </h2>
            <div class="faq-accordion-group">
                <div class="faq-accordion-card open" id="gs-about" data-faq="gs-about">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">About Us & What is ShopKite?</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <h5 class="faq-sub-heading">What is ShopKite?</h5><p class="faq-text">ShopKite Merchant is an app for running your shop from your phone. It is made for supermarkets, pharmacies, provision stores, boutiques, bookshops, wholesalers and home-based sellers. Here is what it does for your business:</p><ol class="faq-step-list"><li><strong>Stock (inventory)</strong>: know how many of each product you have, get alerts when something is running low or about to expire, and record new supplies as they arrive.</li><li><strong>Sales</strong>: sell by scanning a barcode with your phone’s camera or by searching, take cash, transfer or card payments, give discounts, record money owed, and print or share receipts.</li><li><strong>Staff</strong>: add your staff with the role and permissions you choose, and see who sold what.</li><li><strong>Many stores</strong>: run several stores and warehouses from one account and move products between them.</li><li><strong>Reports</strong>: see your sales, profit, top products, payment methods, expenses and more for any day, month or year.</li><li><strong>Customers, suppliers and expenses</strong>: keep their records in one place, including birthdays and what they owe.</li><li><strong>Online orders</strong>: create orders for customers and send them a link to pay, with delivery fees and delivery agents.</li></ol><p class="faq-text">You don’t need a computer or extra hardware to start. ShopKite works on Android phones, iPhones and iPads, and you can add a receipt printer or barcode scanner whenever you are ready.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#gs-download" class="faq-related" data-faq-link="gs-download">How To Download The Shopkite Merchant App</a></li><li><a href="#gs-signup" class="faq-related" data-faq-link="gs-signup">How To Sign Up (Register Your Business)</a></li><li><a href="#extra-devices" class="faq-related" data-faq-link="extra-devices">Can I Use The ShopKite App On Multiple Devices?</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="gs-download" data-faq="gs-download">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Download The Shopkite Merchant App</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <ol class="faq-step-list"><li>Open your phone’s app store: <strong>Play Store</strong> on Android, or the <strong>App Store</strong> on iPhone and iPad.</li><li>Search for <strong>ShopKite Merchant</strong>. Its icon is a white kite on an orange background.</li><li>Tap <strong>Install</strong> (or <strong>Get</strong> on iPhone) and wait for it to download.</li><li>Open the app and swipe through the introduction, then sign up or sign in.</li></ol><p class="faq-text">On Android you can also go straight to <a href="https://play.google.com/store/apps/details?id=com.shopkite.merchant" target="_blank" rel="noopener noreferrer">ShopKite Merchant on Google Play</a>.</p><h5 class="faq-sub-heading">If it won’t download</h5><ul class="faq-step-list"><li>Check that you have a stable internet connection and enough free space on your phone.</li><li>Make sure the name and the orange kite icon match, so you get the right app.</li><li>Restart your phone and try again.</li></ul><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#gs-signup" class="faq-related" data-faq-link="gs-signup">How To Sign Up (Register Your Business)</a></li><li><a href="#extra-update" class="faq-related" data-faq-link="extra-update">How To Update The ShopKite Merchant App</a></li><li><a href="#extra-devices" class="faq-related" data-faq-link="extra-devices">Can I Use The ShopKite App On Multiple Devices?</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="gs-signup" data-faq="gs-signup">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Sign Up (Register Your Business)</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="signup" role="region" aria-label="Walkthrough: Registering your business"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">To register your business on the ShopKite Merchant app you need your phone, because ShopKite checks your phone number with a code.</p><ol class="faq-step-list"><li>Open the <strong>ShopKite Merchant app</strong>. Swipe through the introduction and tap <strong>Register</strong> on the last page (or tap <strong>Skip</strong>, then the <strong>Register</strong> tab).</li><li>Tap <strong>Create an Account</strong>. Under <strong>Please confirm</strong>, tap <strong>Yes, I’m a Business Owner</strong>. (Staff don’t register themselves: the business owner adds them.)</li><li>Choose your <strong>country</strong> and type your <strong>phone number</strong>. Use your WhatsApp number if you can.</li><li>Choose how to get your verification code: <strong>WhatsApp</strong> (recommended), <strong>SMS</strong> or <strong>Phone Call</strong>, then tap <strong>Continue</strong>.</li><li>Check the number under <strong>Please confirm phone number</strong> and tap <strong>Yes, continue</strong>.</li><li>Enter the code we send you and tap <strong>Yes, continue</strong>. The code expires after 10 minutes. If nothing arrives, wait for the timer and resend it, or tap <strong>I did not get the code</strong> for help.</li><li>Create a <strong>4-digit PIN</strong> and confirm it, then tap <strong>Continue</strong>. Easy PINs such as <strong>1234</strong> or <strong>0000</strong> are not allowed.</li><li>Enter your <strong>First Name</strong> and <strong>Last Name</strong>. An <strong>email</strong> is optional; if you add one, we email you a code to verify it. Tap <strong>Continue</strong>.</li><li>Enter your <strong>Store/Warehouse Name</strong>, choose your <strong>Store Type</strong>, then your <strong>Country, State, City and Area</strong>. Tap <strong>Continue</strong>.</li><li>On <strong>Registration successful</strong>, tap <strong>Continue</strong>, then <strong>Continue</strong> on <strong>Choose branch to sign in to</strong>. ShopKite sets up your store on your phone; at <strong>Congratulations!</strong> tap <strong>Continue</strong>.</li></ol><h5 class="faq-sub-heading">Why verify my phone number?</h5><p class="faq-text">The number you register becomes the main number you sign in with, and it is the number we send codes to if you ever forget your PIN. See <strong>How To Verify Your Phone Number</strong>.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#gs-signin" class="faq-related" data-faq-link="gs-signin">How To Sign In</a></li><li><a href="#code-not-received" class="faq-related" data-faq-link="code-not-received">I Did Not Get My Verification Code</a></li><li><a href="#extra-pin" class="faq-related" data-faq-link="extra-pin">How To Reset Your PIN</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="gs-signin" data-faq="gs-signin">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Sign In</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="signin" role="region" aria-label="Walkthrough: Signing in"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Follow the steps below to sign in to the ShopKite Merchant app.</p><ol class="faq-step-list"><li>Open the ShopKite Merchant app. If you are new to the app, tap <strong>Skip</strong> to go straight to the sign-in page.</li><li>Tap <strong>Login</strong>.</li><li>Choose your country code and enter your <strong>phone number</strong>, the same one you registered with.</li><li>Enter your <strong>4-digit PIN</strong> and tap <strong>Login</strong>.</li><li>On <strong>Choose branch to sign in to</strong>, tap the store or warehouse, then tap <strong>Continue</strong>.</li><li>Wait while ShopKite gets your records ready, and keep the app open. When asked, choose <strong>Allow</strong> so you can receive notifications.</li><li>When you see <strong>Congratulations!</strong>, tap <strong>Continue</strong> and start selling.</li></ol><h5 class="faq-sub-heading">First time signing in as a staff member?</h5><p class="faq-text">If your store added you as staff, you were given a <strong>temporary PIN</strong>. The first time you sign in, ShopKite asks you to <strong>Activate your account</strong>: it sends a code to your phone number (by WhatsApp, SMS or a phone call), and you then choose your own 4-digit PIN.</p><h5 class="faq-sub-heading">Troubleshooting</h5><ul class="faq-step-list"><li>Make sure you are using the <strong>same phone number</strong> you registered or were added with.</li><li>Forgot your PIN? Tap <strong>Forgot your PIN?</strong> on the sign-in page. See <strong>How To Reset Your PIN</strong>.</li><li>If the app is not responding, close and reopen it, and check your internet connection.</li><li>Did not get your code? See <strong>I Did Not Get My Verification Code</strong>.</li></ul><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#extra-pin" class="faq-related" data-faq-link="extra-pin">How To Reset Your PIN</a></li><li><a href="#store-switch" class="faq-related" data-faq-link="store-switch">How To Switch Between Stores</a></li><li><a href="#code-not-received" class="faq-related" data-faq-link="code-not-received">I Did Not Get My Verification Code</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="gs-verify" data-faq="gs-verify">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Verify Your Phone Number</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="verify-phone" role="region" aria-label="Walkthrough: Verifying your phone number"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">ShopKite checks that your phone number is really yours, so that only you can reset your PIN or recover your account. New accounts are verified while signing up. If your account was <strong>moved over from an older version (v4)</strong>, you have <strong>30 days</strong> after updating to verify your number.</p><ol class="faq-step-list"><li>When the <strong>Verify your phone number</strong> window opens, check that the number shown is yours. You can change it here if you no longer have the number your account was opened with.</li><li>Choose how to get your code: <strong>Send to WhatsApp</strong>, <strong>Send by SMS</strong> or <strong>Call me with the code</strong>.</li><li>Type the code you receive and tap <strong>Verify</strong>.</li><li>You’ll see <strong>Phone number verified</strong>. Tap <strong>Continue</strong>.</li></ol><p class="faq-text">The window tells you how many days you have left. After the 30 days are over, you must verify your number before you can keep using your account, so it is best to do it straight away.</p><h5 class="faq-sub-heading">Verifying later</h5><p class="faq-text">Open the <strong>Menu</strong>, tap <strong>View Profile</strong>, then <strong>Edit Profile</strong>. Check your number and tap <strong>Update Profile</strong>, then choose <strong>Send to WhatsApp</strong>, <strong>Send by SMS</strong> or <strong>Call me with the code</strong>.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#code-not-received" class="faq-related" data-faq-link="code-not-received">I Did Not Get My Verification Code</a></li><li><a href="#gen-profile" class="faq-related" data-faq-link="gen-profile">How To Edit Your Profile Or Change Your PIN</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="code-not-received" data-faq="code-not-received">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">I Did Not Get My Verification Code</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="code-help" role="region" aria-label="Walkthrough: When the code doesn’t arrive"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Codes normally arrive within a minute. If yours does not, work through this list:</p><ul class="faq-step-list"><li><strong>WhatsApp only works if the number is on WhatsApp.</strong> If it is not, choose <strong>SMS</strong> or <strong>Call me with the code</strong>.</li><li><strong>You blocked ShopKite’s WhatsApp number.</strong> Codes come from <strong>+234 906 2000 393</strong>. Unblock it.</li><li><strong>An app like Truecaller is blocking short codes.</strong> Turn that off for a moment.</li><li><strong>Do Not Disturb is on</strong> in your phone settings.</li><li><strong>You recently moved your number to another network.</strong> Wait 72 hours and try again.</li><li><strong>You changed your SIM to another slot</strong> and have not set the default line for SMS in your phone settings.</li><li><strong>A VPN app is blocking the code.</strong> Turn it off and try again.</li><li><strong>Your phone storage is almost or completely full.</strong></li></ul><div class="faq-shots"><figure class="faq-shot"><img src="{{ asset('img/faq/app/code-not-received-help.webp') }}" alt="The “Did not get your code?” help" width="420" loading="lazy" decoding="async"><figcaption>The “Did not get your code?” help</figcaption></figure></div><p class="faq-text">While signing up, you can ask for the code by a different method: tap <strong>Send by SMS instead</strong>, <strong>Get a phone call instead</strong> or <strong>Send by WhatsApp instead</strong>. On other code pop-ups, wait for the timer to finish, tap <strong>Resend code</strong> and choose how to get the new code.</p><div class="faq-callout-banner">If WhatsApp codes have not reached your number after two tries, ShopKite stops offering WhatsApp and offers only <strong>SMS</strong> and <strong>a phone call</strong>.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#gs-verify" class="faq-related" data-faq-link="gs-verify">How To Verify Your Phone Number</a></li><li><a href="#extra-pin" class="faq-related" data-faq-link="extra-pin">How To Reset Your PIN</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="gs-owner-staff" data-faq="gs-owner-staff">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">What Is The Difference Between An Owner, A Manager And A Sales Agent?</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <p class="faq-text">When you register, you become the <strong>founding owner</strong> of your store. You can then add other people as staff and choose what each person is allowed to do.</p><ul class="faq-step-list"><li><strong>Owner</strong>: can do everything in the stores they own. The <strong>founding owner</strong> is the person who created the store. They keep its subscription and are the only one who can hand it to another owner.</li><li><strong>Manager</strong>, <strong>Sales Agent</strong>, <strong>Inventory Admin</strong> and <strong>Auditor</strong>: staff roles. What each person can actually do is up to you.</li></ul><p class="faq-text">You choose the role when you add someone, then decide, permission by permission, what they can see and do. See <strong>How To Manage Staff &amp; Permissions In My Store</strong>.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#store-staff" class="faq-related" data-faq-link="store-staff">How To Manage Staff &amp; Permissions In My Store</a></li></ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Category: Sales -->
        <section class="faq-category-section" id="sales">
            <h2 class="faq-category-header">
                <span class="faq-cat-icon">
                    <img src="{{ asset('img/faq/sales-icon.jpg') }}" alt="Sales" width="34" height="34">
                </span>
                Sales
            </h2>
            <div class="faq-accordion-group">
                <div class="faq-accordion-card " id="sale-make" data-faq="sale-make">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Make A Sale (Scanning & Searching)</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="sale" role="region" aria-label="Walkthrough: Making a sale"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><div class="faq-demo" data-demo="sale-scan" role="region" aria-label="Walkthrough: Selling by scanning"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><h5 class="faq-sub-heading">How to make a sale by searching</h5><ol class="faq-step-list"><li>Open the ShopKite Merchant app. You start on the <strong>Sales</strong> page.</li><li>Tap <strong>Tap here to search for a product</strong> and type the product’s name or barcode.</li><li>Tap the product in the results.</li><li>Set the quantity with <strong>+</strong> and <strong>−</strong>. If the product has wholesale prices, choose <strong>Retail</strong> or <strong>Wholesale</strong> first.</li><li>Tap <strong>Add to Sales List</strong>.</li><li>To add more products, tap <strong>Search to add</strong> or <strong>Scan to add</strong>. When the list is complete, tap <strong>Continue</strong>.</li><li>Check the sale. If you need to, tap <strong>Owing</strong>, <strong>Customer</strong>, <strong>Add Discount</strong> or <strong>Tax</strong>. Then tap <strong>Continue</strong>.</li><li>Tick how the customer paid, for example <strong>Cash</strong>; the amount due fills in. If they paid two ways, tick both methods and split the amount between their boxes.</li><li>Tap <strong>Continue</strong>. You will see <strong>Sale Successful</strong>.</li><li>Tap <strong>Print/Share receipt</strong> for a receipt, or <strong>Continue</strong> to start the next sale.</li></ol><h5 class="faq-sub-heading">How to make a sale by scanning</h5><ol class="faq-step-list"><li>On the <strong>Sales</strong> page, tap <strong>TAP HERE TO SCAN PRODUCT BARCODE</strong>. Allow ShopKite to use your camera if your phone asks.</li><li>Hold your phone over the product’s barcode. It is added to the sale as soon as it scans. Scan the next product the same way.</li><li>To change a quantity, tap the product in the list, set the <strong>Quantity</strong> and tap <strong>Confirm</strong>.</li><li>Tap <strong>Continue</strong> and finish the sale as above.</li></ol><div class="faq-callout-banner">Using a USB or Bluetooth barcode scanner? See <strong>How To Use A Barcode Scanner Device</strong>.</div><h5 class="faq-sub-heading">If the amount doesn’t match</h5><ul class="faq-step-list"><li>If you enter <strong>more</strong> than the sale total in cash, ShopKite asks whether the extra is <strong>change</strong> to give back. Tap <strong>Yes, continue</strong> if it is, or <strong>Go back</strong> to correct it.</li><li>If you enter <strong>less</strong>, update the amount or add the rest to another payment method.</li><li>If there is no internet, you can save the sale on your phone as an <strong>unsaved sale</strong>. It is sent once you are back online.</li></ul><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sale-records" class="faq-related" data-faq-link="sale-records">How To Find A Sale In Sales Record</a></li><li><a href="#sale-owing" class="faq-related" data-faq-link="sale-owing">What Is An Owing Record &amp; How To Apply It</a></li><li><a href="#sale-discount" class="faq-related" data-faq-link="sale-discount">How To Apply Discounts To A Sale</a></li><li><a href="#sale-refund" class="faq-related" data-faq-link="sale-refund">How To Refund A Sale</a></li><li><a href="#sale-receipt" class="faq-related" data-faq-link="sale-receipt">How To Print Receipts After A Sale</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="sale-records" data-faq="sale-records">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Find A Sale In Sales Record</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="sale-records" role="region" aria-label="Walkthrough: Finding a sale in Sales Record"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Sales</strong>, tap <strong>Sales Record</strong>.</li><li>Choose the <strong>Time of Sale</strong>: Today’s Sales, Yesterday’s Sales, This Week’s Sales, Last Seven (7) Days Sales, This Month’s Sales, Last Thirty (30) Days Sales, This Year’s Sales, a <strong>Specific Date</strong> or a <strong>Custom Period</strong>.</li><li>To narrow it down, tap <strong>Add more filters</strong> and choose a <strong>Payment Method</strong>, <strong>Staff</strong> member or <strong>Customer</strong>, or show only <strong>Refunded</strong> or <strong>Discounted</strong> sales.</li><li>Tap <strong>View Sale Records</strong>, then tap a sale to see its details.</li></ol><p class="faq-text">Know the receipt number? Tap <strong>Add more filters</strong> and type it in <strong>Search with receipt number</strong> to go straight to the sale.</p><p class="faq-text">From a sale’s details you can <strong>Refund Sale</strong> or <strong>Send/Print Receipt</strong>.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sale-refund" class="faq-related" data-faq-link="sale-refund">How To Refund A Sale</a></li><li><a href="#sale-receipt" class="faq-related" data-faq-link="sale-receipt">How To Print Receipts After A Sale</a></li><li><a href="#gen-date" class="faq-related" data-faq-link="gen-date">How Do I Pick A Date Or Time Period?</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="sale-discount" data-faq="sale-discount">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Apply Discounts To A Sale</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="sale-discount" role="region" aria-label="Walkthrough: Giving a discount on a sale"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Make a sale by searching or scanning, then tap <strong>Continue</strong> on the sales list.</li><li>On the confirm list, tap <strong>Add Discount</strong>.</li><li>Choose <strong>Figure</strong> to take off an amount (for example ₦100), or <strong>Percentage</strong> to take off a percentage (for example 5%).</li><li>Enter the discount and tap <strong>Add Discount</strong>. The new total shows on the confirm list.</li><li>If you like, tap <strong>Customer</strong> to attach the customer who got the discount.</li><li>Tap <strong>Continue</strong>, choose the payment method and finish the sale.</li></ol><p class="faq-text">To find discounted sales later, open <strong>Menu → Sales Record</strong>, tap <strong>Add more filters</strong> and choose <strong>Discounted</strong> under <strong>Refunded/Discounted</strong>.</p><div class="faq-callout-banner">Staff can only give discounts if <strong>Discount on a Sale</strong> is switched on in their permissions.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#prod-discount" class="faq-related" data-faq-link="prod-discount">How To Give A Product A Unit Discount</a></li><li><a href="#sale-make" class="faq-related" data-faq-link="sale-make">How To Make A Sale (Scanning &amp; Searching)</a></li><li><a href="#sale-records" class="faq-related" data-faq-link="sale-records">How To Find A Sale In Sales Record</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="sale-tax" data-faq="sale-tax">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Add Tax To A Sale</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="sale-tax" role="region" aria-label="Walkthrough: Adding tax to a sale"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">If you set up taxes (such as VAT), you can add one to a sale while you sell.</p><ol class="faq-step-list"><li>Make a sale and tap <strong>Continue</strong> to get to the confirm list.</li><li>Tap <strong>Tax</strong>.</li><li>Choose the tax, or <strong>No tax</strong> to remove one.</li><li>Choose <strong>All items</strong>, or <strong>Selected items</strong> and tick the products it applies to.</li><li>Tap <strong>Apply</strong>. The tax shows on the confirm list and on the receipt.</li></ol><ul class="faq-step-list"><li><strong>Excluded from price</strong>: the tax is added on top of the total.</li><li><strong>Included in price</strong>: prices stay the same, and the tax is part of them.</li></ul><div class="faq-callout-banner">No taxes in the list? Add them first in <strong>Menu → General → Taxes</strong>.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#tax-add" class="faq-related" data-faq-link="tax-add">How To Add And Manage Taxes</a></li><li><a href="#tax-collected" class="faq-related" data-faq-link="tax-collected">How To See The Tax You Collected</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="sale-receipt" data-faq="sale-receipt">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Print Receipts After A Sale</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="sale-receipt" role="region" aria-label="Walkthrough: Printing or sharing a receipt"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>After a sale, tap <strong>Print/Share receipt</strong>. (For an earlier sale, open it in <strong>Sales Record</strong> and tap <strong>Send/Print Receipt</strong>.)</li><li>Tap <strong>Print Receipt</strong>.</li><li>Choose your printer. Not listed? On Android, tap <strong>Pair a printer</strong> and then <strong>Rescan</strong>; on iPhone, switch the printer on and tap <strong>Rescan</strong> (only Bluetooth LE printers work on iPhone). For Wi-Fi printers, use <strong>Scan for printers</strong> or <strong>Add by address</strong>.</li><li>Once a printer is chosen, pick the paper size to match your roll (58mm or 80mm; A4 on Wi-Fi printers) and tap <strong>Print Receipt</strong>.</li><li>You’ll see <strong>Print successful</strong>. Tap <strong>Close/Continue</strong>, or <strong>Print again</strong> for another copy.</li></ol><h5 class="faq-sub-heading">Sharing a receipt</h5><p class="faq-text">Tap <strong>Share Receipt</strong> instead of Print Receipt. <strong>Receipt preview</strong> opens: choose <strong>Receipt</strong> or <strong>A4 page</strong> and tap <strong>Share</strong> (for example, to WhatsApp). A receipt for a sale that hasn’t been fully paid is marked <strong>UNPAID</strong>.</p><p class="faq-text">On a phone with a built-in printer, <strong>Print Receipt</strong> prints straight away.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#print-which" class="faq-related" data-faq-link="print-which">Which Printers Can I Use With ShopKite?</a></li><li><a href="#print-troubleshoot" class="faq-related" data-faq-link="print-troubleshoot">My Receipt Did Not Print: What Should I Check?</a></li><li><a href="#receipt-details" class="faq-related" data-faq-link="receipt-details">How To Change What Appears On My Receipts</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="sale-pause" data-faq="sale-pause">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Pause A Sale</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="sale-pause" role="region" aria-label="Walkthrough: Pausing and resuming a sale"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Pause a sale when a customer needs a moment, and serve the next customer in the meantime.</p><h5 class="faq-sub-heading">How to pause a sale</h5><ol class="faq-step-list"><li>Add products to the sale as usual.</li><li>On the sales list, tap <strong>Pause</strong>.</li><li>Under <strong>Pause this sale</strong>, type a name you will recognise, for example “Lady in red” or “POS-1”.</li><li>Tap <strong>Add as New Paused Sale</strong>. (If this phone already has a paused sale, you can tap <strong>Add to existing Paused sale</strong> to join them.)</li></ol><h5 class="faq-sub-heading">How to resume a paused sale</h5><ol class="faq-step-list"><li>On the <strong>Sales</strong> page, tap <strong>Resolve Pending Sales</strong>. (You can also open <strong>Menu → Pending Sales</strong>.)</li><li>Under <strong>Paused Sales</strong>, tap the line (for example “1 sale paused”) to open the list, then tap <strong>Resume</strong>.</li><li>Finish the sale as usual.</li></ol><p class="faq-text">Paused sales stay on the phone they were paused on. To remove one, tap <strong>Discard</strong> on it in Pending Sales.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sale-pending" class="faq-related" data-faq-link="sale-pending">How To Check For Pending Sales On A Device</a></li><li><a href="#sale-transfer" class="faq-related" data-faq-link="sale-transfer">How To Transfer A Sale To A Checkout Staff</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="sale-owing" data-faq="sale-owing">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">What Is An Owing Record &amp; How To Apply It</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="owing" role="region" aria-label="Walkthrough: Recording money owed on a sale"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><div class="faq-demo" data-demo="record-payment" role="region" aria-label="Walkthrough: Recording a payment"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">If a customer will owe you for a sale (a credit sale), you can record the amount owed along with the sale. You can also record money <strong>you</strong> owe a customer.</p><h5 class="faq-sub-heading">How to apply an owing record to a sale</h5><ol class="faq-step-list"><li>Make a sale as usual and tap <strong>Continue</strong> to get to the confirm list.</li><li>Tap <strong>Customer</strong>, find them under <strong>Existing customer</strong> (or add them under <strong>New customer</strong>) and tap <strong>Attach customer</strong>.</li><li>Tap <strong>Owing</strong>. Under <strong>Who owes the money?</strong>, leave <strong>My Customer</strong> (they owe you) or switch to <strong>Me (My Business)</strong> (you owe them).</li><li>Enter the amount owed and tap <strong>Attach owing</strong>. The confirm list shows, for example, “Ada Okoro owes ₦5,000.00”.</li><li>Tap <strong>Continue</strong> and take what is being paid now: the payment page only asks for the amount due today.</li><li>Tap <strong>Continue</strong> to finish the sale.</li></ol><h5 class="faq-sub-heading">How to view Owing Records</h5><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong>, then <strong>Owing Records</strong> under <strong>Sales</strong>.</li><li>The orange card at the top shows what <strong>you are owing</strong> and what <strong>you are owed</strong>, and to or by how many people.</li><li>Use <strong>Owing</strong> (what you owe) and <strong>Owed</strong> (what customers owe you) to switch lists. The filter starts on <strong>Unpaid</strong>: choose <strong>All</strong> or <strong>Paid</strong> to see paid records.</li><li>Tap the filter icon, then <strong>Find a customer</strong>, and type a name to see one customer’s records.</li></ol><h5 class="faq-sub-heading">How to record a payment</h5><ol class="faq-step-list"><li>Open the owing record and tap <strong>Record Payment</strong>.</li><li>Under <strong>Record Amount</strong>, enter the amount and tap <strong>Save</strong>.</li><li>Under <strong>Payment Mode</strong>, tap how it was paid (for example <strong>Cash</strong>). You’ll see <strong>Payment Recorded Successful</strong>.</li></ol><p class="faq-text">Once the debt is fully paid, the record is marked <strong>PAID</strong> and the Record Payment button goes away.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#cust-add" class="faq-related" data-faq-link="cust-add">How To Add A New Customer</a></li><li><a href="#sale-make" class="faq-related" data-faq-link="sale-make">How To Make A Sale (Scanning &amp; Searching)</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="sale-pending" data-faq="sale-pending">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Check For Pending Sales On A Device</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="pending-sales" role="region" aria-label="Walkthrough: Checking Pending Sales"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">A sale can be waiting for several reasons, for example a poor connection. <strong>Pending Sales</strong> shows everything that still needs your attention on this phone, in one place.</p><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Sales</strong>, tap <strong>Pending Sales</strong>. (The Sales page also shows <strong>Resolve Pending Sales</strong> when something is waiting.)</li></ol><h5 class="faq-sub-heading">What you may see</h5><p class="faq-text">Only the sections that have sales are shown, in this order:</p><ul class="faq-step-list"><li><strong>Unsaved Sales</strong>: completed sales saved on this phone that haven’t reached ShopKite yet. Tap <strong>Send now</strong>, or <strong>Send all</strong>.</li><li><strong>Not Finished on the Server</strong>: sales ShopKite received but hasn’t completed, because they’re still being recorded or are held until someone checks them. Tap <strong>View</strong>; where allowed you can also <strong>Mark as reviewed</strong> or <strong>Correct sale time</strong>.</li><li><strong>Sale Time Reviews</strong>: older sales whose time looks wrong. See <strong>What Does “To Review” Mean On A Sale?</strong></li><li><strong>Unfinished Sales</strong>: a sale you started but didn’t complete. Tap <strong>Continue</strong>, <strong>Share</strong> or <strong>Discard</strong>.</li><li><strong>Paused Sales</strong>: sales paused to finish later. Tap <strong>Resume</strong>, <strong>Share</strong> or <strong>Discard</strong>.</li></ul><p class="faq-text">Pending sales are kept on the phone where they were made, and unsaved sales are sent automatically once the phone is online.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sale-review" class="faq-related" data-faq-link="sale-review">What Does “To Review” Mean On A Sale?</a></li><li><a href="#sale-saved-phone" class="faq-related" data-faq-link="sale-saved-phone">What Does “Saved On This Phone Only” Mean?</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="sale-refund" data-faq="sale-refund">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Refund A Sale</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="refund" role="region" aria-label="Walkthrough: Refunding a sale"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Sales</strong>, tap <strong>Sales Record</strong>, find the sale and tap it.</li><li>Tap <strong>Refund Sale</strong>.</li><li>Tick the items coming back and set how many. <strong>Put back in stock</strong> is ticked; untick it for damaged or expired items (“Not put back in stock”).</li><li>Type the <strong>Reason for refund</strong> and tap <strong>Confirm Refund</strong>.</li><li>On <strong>Confirm refund</strong>, check the <strong>Refund value</strong> and <strong>To pay back</strong>, set the amount <strong>Paid back now</strong> and how it is paid back, enter <strong>Your PIN</strong> and tap <strong>Refund</strong>.</li><li>You’ll see <strong>Sales Refund Successful</strong>. <strong>Continue</strong> takes you back to Sales Record.</li></ol><div class="faq-callout-banner">Refunds can’t be undone, so choose the quantities carefully.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sale-records" class="faq-related" data-faq-link="sale-records">How To Find A Sale In Sales Record</a></li><li><a href="#sale-make" class="faq-related" data-faq-link="sale-make">How To Make A Sale (Scanning &amp; Searching)</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="sale-transfer" data-faq="sale-transfer">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Transfer A Sale To A Checkout Staff</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="sale-transfer" role="region" aria-label="Walkthrough: Sending a sale to checkout"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">In a busy shop, a sales staff member can pick the products and send the sale to a checkout staff member, who takes the payment.</p><h5 class="faq-sub-heading">Before you begin</h5><ul class="faq-step-list"><li>Both phones must be on the <strong>same Wi-Fi</strong> (for example, the shop’s Wi-Fi) with ShopKite open.</li><li>The person at the till must be set up as checkout staff in <strong>My Staff</strong>.</li></ul><h5 class="faq-sub-heading">How to send a sale to checkout</h5><ol class="faq-step-list"><li>Add the products to the sale as usual.</li><li>On the sales list, tap <strong>Find Checkout</strong>. ShopKite looks for checkout staff on your Wi-Fi.</li><li>Once one is found, the button says <strong>Transfer to Checkout</strong>. Tap it.</li><li>Tap the checkout staff member to send the sale to. You will see <strong>Sent to checkout</strong>.</li></ol><div class="faq-callout-banner">If it says <strong>No checkout staff found</strong>, check that the checkout phone is on the same Wi-Fi with ShopKite open, then tap <strong>Find Checkout</strong> again.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sale-receive" class="faq-related" data-faq-link="sale-receive">How To Receive &amp; Complete A Sale Sent By Sales Staff</a></li><li><a href="#store-staff" class="faq-related" data-faq-link="store-staff">How To Manage Staff &amp; Permissions In My Store</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="sale-receive" data-faq="sale-receive">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Receive & Complete A Sale Sent By Sales Staff</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="sale-receive" role="region" aria-label="Walkthrough: Completing a sale sent to checkout"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">When a sales staff member sends you a sale, it appears on your phone straight away, as long as you are both on the same Wi-Fi with ShopKite open.</p><ol class="faq-step-list"><li>A <strong>New sale for checkout</strong> pop-up appears with the sale.</li><li>Tap the sale. It opens on the confirm list, ready to finish.</li><li>Tap <strong>Continue</strong>, take the payment and finish the sale as usual.</li></ol><p class="faq-text">Busy with another customer? Tap <strong>Later</strong>. The sale waits in <strong>Pending Sales → Paused Sales</strong>, marked “From” the sales rep with its number for the day; tap <strong>Resume</strong> when you’re ready. The pop-up’s <strong>Pending Sales</strong> button takes you there directly.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sale-transfer" class="faq-related" data-faq-link="sale-transfer">How To Transfer A Sale To A Checkout Staff</a></li><li><a href="#sale-pending" class="faq-related" data-faq-link="sale-pending">How To Check For Pending Sales On A Device</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="sale-wholesale" data-faq="sale-wholesale">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Sell A Product At A Wholesale Price</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="wholesale-sale" role="region" aria-label="Walkthrough: Selling at a wholesale price"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">If a product has a wholesale price (for example a carton of 12), you can sell it by the carton instead of one by one.</p><ol class="faq-step-list"><li>Make a sale and open the product (by search or scan).</li><li>You will see <strong>Retail</strong> and <strong>Wholesale</strong> tabs. <strong>Retail</strong> is the normal single-item price.</li><li>Tap <strong>Wholesale</strong>. The first time, a <strong>Selling in packs</strong> tip explains how it works: tap <strong>Got it</strong>. If the product has one wholesale price, it is picked for you; if it has several, tap the one you want.</li><li>Use <strong>+</strong> and <strong>−</strong> to add or remove <strong>whole packs</strong>. The line below shows the total, for example “3 packs of 12 = 36 items”, and the <strong>Total Price</strong> updates as you go.</li><li>Tap <strong>Add to Sales List</strong>. On the sales list the item shows <strong>Wholesale price:</strong> with the price.</li></ol><p class="faq-text">To change the number of packs, tap the item on the sales list (before <strong>Continue</strong>), set the <strong>Packs of 12</strong> and tap <strong>Confirm</strong>. To sell a quantity that isn’t whole packs, use the <strong>Retail</strong> tab.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#prod-volume" class="faq-related" data-faq-link="prod-volume">What Is Wholesale Pricing &amp; How To Set It?</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="sale-search-missing" data-faq="sale-search-missing">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">What If I Cannot Find A Product While Selling?</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="not-found" role="region" aria-label="Walkthrough: Selling a product that isn’t in your store"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>While selling, search for the product as usual.</li><li>If it isn’t in your store, tap <strong>Tap here to search and add it</strong>.</li><li>Products <strong>From ShopKite</strong> that your store doesn’t stock yet show up (“Not in this store yet. Tap one to add it.”). Tap the right one.</li><li>Tap <strong>Add to store</strong>, enter your prices and quantity, and tap <strong>Add Product</strong>. You can then sell it straight away.</li></ol><p class="faq-text">If ShopKite has no match either, the button becomes <strong>Tap here to add it</strong>, so you can add the product yourself.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#prod-add" class="faq-related" data-faq-link="prod-add">How To Add A New Product (Search, Scan &amp; Custom)</a></li><li><a href="#sale-make" class="faq-related" data-faq-link="sale-make">How To Make A Sale (Scanning &amp; Searching)</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="sale-saved-phone" data-faq="sale-saved-phone">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">What Does “Saved On This Phone Only” Mean?</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="saved-phone" role="region" aria-label="Walkthrough: Keeping a sale made with no internet"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><h5 class="faq-sub-heading">Sales made with no internet</h5><ol class="faq-step-list"><li>If there’s no internet when you complete a sale, ShopKite says <strong>No internet connection</strong>: the sale couldn’t be sent, but you can keep it on this phone.</li><li>Tap <strong>Save as unsaved sale</strong>. <strong>Pending Sales</strong> opens with the sale under <strong>Unsaved Sales</strong>.</li><li>ShopKite sends it by itself once you’re online (it checks every minute), or tap <strong>Send now</strong> or <strong>Send all</strong>.</li></ol><p class="faq-text">Until it’s sent, the sale shows in Sales Record but isn’t added to its total.</p><h5 class="faq-sub-heading">“Saved on this phone only”</h5><p class="faq-text">You see this when you add a <strong>customer</strong> or <strong>supplier</strong> while ShopKite can’t be reached. They are kept on this phone and sent to ShopKite as soon as the connection is back.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sale-pending" class="faq-related" data-faq-link="sale-pending">How To Check For Pending Sales On A Device</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="sale-review" data-faq="sale-review">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">What Does “To Review” Mean On A Sale?</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="sale-review" role="region" aria-label="Walkthrough: Clearing a sale marked To review"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">ShopKite holds a sale for checking (<strong>To review</strong>) when something about it looks wrong, for example its time is in the future, more than 3 months ago, or before your store’s first sale, which can happen if the phone’s clock is wrong. The sale shows an hourglass in Sales Record until it’s cleared.</p><ol class="faq-step-list"><li>Open the sale: from <strong>Menu → Pending Sales</strong> (tap <strong>View</strong> under <strong>Not Finished on the Server</strong>) or from <strong>Sales Record</strong>.</li><li>On the <strong>To review</strong> card, tap <strong>Mark as reviewed</strong> if the sale is right. Add a note if you like, and confirm.</li><li>If the time is wrong, store owners can tap <strong>Correct sale time</strong>: choose when the sale was made, then the time, and tap <strong>Correct</strong>.</li></ol><p class="faq-text">Once cleared, the sale is completed and counts in your records as normal.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sale-pending" class="faq-related" data-faq-link="sale-pending">How To Check For Pending Sales On A Device</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="sale-pay-wait" data-faq="sale-pay-wait">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">Why Does It Say “Hold On While We Confirm Your Payment”?</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <p class="faq-text">After you pay for a subscription or a report, ShopKite waits for the payment to be confirmed. During this time you will see a cover that says <strong>“Hold on while we confirm your payment.”</strong></p><div class="faq-shots"><figure class="faq-shot"><img src="{{ asset('img/faq/app/payment-confirming.webp') }}" alt="Confirming a payment" width="420" loading="lazy" decoding="async"><figcaption>Confirming a payment</figcaption></figure></div><ul class="faq-step-list"><li>Please <strong>do not close the page or the app</strong> until it is done.</li><li>If it takes long, nothing is lost: when you return to the app, ShopKite checks the payment again.</li><li>If you are told the payment is “not finished”, tap <strong>Check again</strong> in a moment. You will not be charged twice.</li></ul><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#store-subscription" class="faq-related" data-faq-link="store-subscription">How To Check My Subscription Status</a></li></ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Category: Products & Inventory -->
        <section class="faq-category-section" id="products">
            <h2 class="faq-category-header">
                <span class="faq-cat-icon">
                    <img src="{{ asset('img/faq/products-inventory.jpg') }}" alt="Products & Inventory" width="34" height="34">
                </span>
                Products & Inventory
            </h2>
            <div class="faq-accordion-group">
                <div class="faq-accordion-card " id="prod-add" data-faq="prod-add">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Add A New Product (Search, Scan & Custom)</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="add-product" role="region" aria-label="Walkthrough: Adding a product"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><h5 class="faq-sub-heading">How to add a product</h5><ol class="faq-step-list"><li>On the <strong>Sales</strong> page, tap <strong>Products</strong> at the bottom. (Or open <strong>Menu → Product → Add or Search Product</strong>.)</li><li>Tap <strong>Tap here to search for a product</strong> and type the product’s name or barcode, or tap the scan card and scan its barcode.</li><li>If it is already in your store, tap it to open it. If not, ShopKite’s own products show under <strong>From ShopKite</strong> as you type: tap one and most details are filled in. If it isn’t there, tap <strong>Tap here to add it</strong> (beside <strong>Can’t find the product?</strong>).</li><li>On <strong>Add New Product</strong>, fill in the <strong>Product Name</strong>, the size (for example <strong>Size</strong> 1kg; a second size is optional), <strong>Product Category</strong> and, if you like, <strong>Manufacturer (optional)</strong>.</li><li>Set the <strong>Unit Cost/Supplier Price</strong> and the <strong>Unit Selling Price</strong> for one unit.</li><li>Set how many you have (<strong>Add Quantity</strong>) and your <strong>Minimum Quantity</strong> for low-stock alerts.</li><li>If you like, tap <strong>Add Photo</strong> or <strong>Add Wholesale Price</strong>, choose an <strong>Expiry date (optional)</strong>, or set a <strong>Unit Discount</strong> or <strong>Tax</strong>.</li><li>Tap <strong>Add Product</strong>. It stays grey until the prices and quantity are filled in. You will see <strong>Product Added Successfully</strong>.</li></ol><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#prod-update" class="faq-related" data-faq-link="prod-update">How To Update A Product</a></li><li><a href="#prod-volume" class="faq-related" data-faq-link="prod-volume">What Is Wholesale Pricing &amp; How To Set It?</a></li><li><a href="#prod-manufacturer" class="faq-related" data-faq-link="prod-manufacturer">How To Choose Or Suggest A Manufacturer And Category</a></li><li><a href="#prod-photo" class="faq-related" data-faq-link="prod-photo">How To Add Or View A Product Photo</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="prod-update" data-faq="prod-update">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Update A Product</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="update-product" role="region" aria-label="Walkthrough: Updating a product"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>On the <strong>Sales</strong> page, tap <strong>Products</strong> at the bottom (or open <strong>Menu → Product → Product List</strong>).</li><li>Search for the product, or scan its barcode, and tap it.</li><li>Change what you need: prices, <strong>Add Quantity</strong>, <strong>Minimum Quantity</strong>, wholesale prices, expiry date, <strong>Unit Discount</strong> or <strong>Tax</strong>. Products your store added can also change their name, size, category and manufacturer.</li><li>Tap <strong>Update Product</strong>. You will see <strong>Product Updated Successfully</strong>.</li></ol><div class="faq-callout-banner">To lower a product’s quantity (for example after a stock count), use <strong>Reduce/Reset Quantity</strong> on the product’s page. See <strong>How To Reduce Or Reset A Product’s Quantity</strong>.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#prod-reset-qty" class="faq-related" data-faq-link="prod-reset-qty">How To Reduce Or Reset A Product’s Quantity</a></li><li><a href="#prod-other-store" class="faq-related" data-faq-link="prod-other-store">Why Can’t I Change A Product’s Name Or Size?</a></li><li><a href="#prod-history" class="faq-related" data-faq-link="prod-history">How To Check A Product's History</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="prod-delete" data-faq="prod-delete">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Delete A Product</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="delete-product" role="region" aria-label="Walkthrough: Deleting a product"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Product</strong>, tap <strong>Product List</strong>.</li><li>Search for the product and tap it.</li><li>Scroll down and tap <strong>Delete</strong>.</li><li>Read the warning and tap <strong>Yes, I want to delete this</strong>.</li><li>Enter your 4-digit PIN and tap <strong>Delete this item</strong>. You will see <strong>Product Deleted Successfully</strong>.</li></ol><div class="faq-callout-banner">You can’t undo this. If you only want to set the stock to zero, use <strong>Reduce/Reset Quantity</strong> instead.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#prod-reset-qty" class="faq-related" data-faq-link="prod-reset-qty">How To Reduce Or Reset A Product’s Quantity</a></li><li><a href="#prod-update" class="faq-related" data-faq-link="prod-update">How To Update A Product</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="prod-move" data-faq="prod-move">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Move Products Across Stores / Warehouses</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="move-products" role="region" aria-label="Walkthrough: Moving products to another store"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><div class="faq-demo" data-demo="receive-products" role="region" aria-label="Walkthrough: Receiving moved products"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">You can move stock between your own stores and warehouses, for example from your warehouse to a shop.</p><h5 class="faq-sub-heading">Before you begin</h5><ul class="faq-step-list"><li>Sign in to the store or warehouse the products are leaving from.</li><li>The person receiving the products must be staff in the receiving store.</li><li>Products can only be moved between your own stores. If you only have one, create another first.</li></ul><h5 class="faq-sub-heading">How to move products</h5><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Product</strong>, tap <strong>Move Products</strong>. You will see two tabs: <strong>Sent</strong> and <strong>Received</strong>.</li><li>Tap <strong>Move Products</strong> at the bottom.</li><li>Search for or scan a product. Set how many to move (<strong>Add Quantity</strong>). The <strong>Unit Cost/Supplier Price</strong> and <strong>Unit Selling Price</strong> start at the product’s own prices: change them for the other store if you need to. An <strong>Expiry date</strong> is optional.</li><li>Tap <strong>Add to list</strong>. Add more products with <strong>Search to add</strong> or <strong>Scan to add</strong>.</li><li>Tap <strong>Continue</strong>.</li><li>Choose the store under <strong>Stores</strong>, then <strong>Who will receive it</strong>. Add <strong>Remarks (Optional)</strong> if you like.</li><li>Tap <strong>Confirm</strong>. You will see <strong>Products Moved Successfully</strong>.</li></ol><p class="faq-text">The move shows as <strong>Pending</strong> on the <strong>Sent</strong> tab until the other store receives it.</p><h5 class="faq-sub-heading">How to receive moved products</h5><ol class="faq-step-list"><li>In the receiving store, open <strong>Menu → Move Products</strong> and tap <strong>Received</strong>.</li><li>Tap the pending move and check the products.</li><li>Tap <strong>Receive Product(s)</strong>, then <strong>Receive</strong> on <strong>Receive these products?</strong>. You will see <strong>Products received</strong>, and they are added to your stock.</li></ol><h5 class="faq-sub-heading">How to turn down a move</h5><ol class="faq-step-list"><li>In the receiving store, open the pending move and tap <strong>Cancel request</strong>.</li><li>Type the reason, so the sending store knows why, and tap <strong>Confirm</strong>. The products stay with the sending store.</li></ol><p class="faq-text">To share a move’s details, open it and tap <strong>Share</strong>.</p><div class="faq-callout-banner">Tip: when you create a new store, the <strong>Copy products from…</strong> option copies your product list across, so moving stock later is easier.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#store-create" class="faq-related" data-faq-link="store-create">How To Create A New Store Or Warehouse</a></li><li><a href="#store-switch" class="faq-related" data-faq-link="store-switch">How To Switch Between Stores</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="prod-reset-qty" data-faq="prod-reset-qty">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Reduce Or Reset A Product’s Quantity</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="reduce-qty" role="region" aria-label="Walkthrough: Reducing or resetting a quantity"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Use this when you have fewer items than ShopKite shows, for example after a stock count, or damaged or stolen goods.</p><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Product</strong>, tap <strong>Product List</strong>, then search for the product and tap it.</li><li>Tap <strong>Reduce/Reset Quantity</strong>.</li><li>Set the <strong>New quantity</strong>. It starts one below what’s in store; <strong>0</strong> resets it.</li><li>Enter your 4-digit PIN.</li><li>If you like, add a <strong>Reason (optional)</strong>, then tap <strong>Confirm Reduce/Reset</strong>. You will see <strong>Reduce/Reset Quantity Successful</strong>.</li></ol><div class="faq-callout-banner">To <strong>add</strong> stock, record a supply or use <strong>Add Quantity</strong> on the product’s page. To set <strong>every</strong> product in a store to zero, see <strong>How To Reset Quantities Of All Products To Zero</strong>.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#gen-reset-store" class="faq-related" data-faq-link="gen-reset-store">How To Reset Quantities Of All Products To Zero</a></li><li><a href="#sup-record" class="faq-related" data-faq-link="sup-record">How To Record A New Supply</a></li><li><a href="#prod-history" class="faq-related" data-faq-link="prod-history">How To Check A Product's History</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="prod-expiry" data-faq="prod-expiry">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Check Expiring Products</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="expiring" role="region" aria-label="Walkthrough: Checking expiring products"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Product</strong>, tap <strong>Product List</strong>.</li><li>Tap the <strong>Expiring</strong> tab.</li><li>Tap the list beside the search box to show <strong>All</strong> products with an expiry date, those expiring within <strong>90</strong>, <strong>60</strong>, <strong>30</strong> or <strong>7 days</strong>, or those already <strong>Expired</strong>. Each choice shows how many products it has.</li></ol><p class="faq-text">Add an expiry date when you add or update a product, or when you record a supply. You can also export expiring products by email from <strong>Menu → General → Export Records</strong>.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#gen-export" class="faq-related" data-faq-link="gen-export">How To Export My Store Records</a></li><li><a href="#prod-min-qty" class="faq-related" data-faq-link="prod-min-qty">What Is Minimum Quantity &amp; Low-Stock Alerts?</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="prod-min-qty" data-faq="prod-min-qty">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">What Is Minimum Quantity & Low-Stock Alerts?</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="low-stock" role="region" aria-label="Walkthrough: Seeing low-stock products"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><h5 class="faq-sub-heading">What is Minimum Quantity?</h5><p class="faq-text">The minimum quantity is the lowest number of a product you want to keep. When your stock reaches it, ShopKite tells you it’s time to restock.</p><p class="faq-text">For example, if the minimum quantity for Coca-Cola is 12, you are alerted when you have 12 or fewer left.</p><p class="faq-text">Set it when you add or update a product, or when you record a supply.</p><h5 class="faq-sub-heading">How to see low-stock products</h5><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Product</strong>, tap <strong>Product List</strong>.</li><li>Tap the <strong>Low Stock</strong> tab. Each product shows, for example, <strong>Low stock: 8 left (minimum 24)</strong> or <strong>Out of stock (minimum 24)</strong>.</li><li>Tap the list beside the search box to sort by <strong>Lowest stock first</strong>, <strong>Alphabetical (A-Z)</strong>, <strong>Latest added first</strong> or <strong>Earliest added first</strong>.</li></ol><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#prod-expiry" class="faq-related" data-faq-link="prod-expiry">How To Check Expiring Products</a></li><li><a href="#sup-record" class="faq-related" data-faq-link="sup-record">How To Record A New Supply</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="prod-volume" data-faq="prod-volume">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">What Is Wholesale Pricing &amp; How To Set It?</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="wholesale-price" role="region" aria-label="Walkthrough: Adding a wholesale price"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><h5 class="faq-sub-heading">What is a wholesale price?</h5><p class="faq-text">A wholesale price lets you sell <strong>a set number of units at a lower price each</strong>. For example, a bottle of Coke sells for ₦100 each, but a carton of 12 sells for ₦1,100. You set the number of units and the price once, and ShopKite fills it in when you sell.</p><p class="faq-text">You can give each wholesale price a <strong>label</strong>, such as “Pack”, “Roll”, “Crate”, “Sachet” or “Carton”, so it is easy to pick when selling.</p><h5 class="faq-sub-heading">How to add a wholesale price to a product</h5><ol class="faq-step-list"><li>On the Sales page, tap <strong>Products</strong> at the bottom, then find the product (search or scan).</li><li>Tap <strong>Add Wholesale Price</strong>.</li><li>Enter the <strong>Quantity</strong> (how many units), the <strong>Wholesale Selling Price</strong> for that quantity, and a <strong>Label</strong>. The quantity must be 2 or more, and the price for each unit must be lower than the unit selling price.</li><li>Tap <strong>Add Wholesale Price</strong>, then <strong>Update Product</strong> to save.</li></ol><p class="faq-text">To remove one, tap the bin icon beside it, enter your PIN and tap <strong>Delete</strong>, then tap <strong>Update Product</strong>. You can add as many wholesale prices as you need.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sale-wholesale" class="faq-related" data-faq-link="sale-wholesale">How To Sell A Product At A Wholesale Price</a></li><li><a href="#prod-discount" class="faq-related" data-faq-link="prod-discount">How To Give A Product A Unit Discount</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="prod-history" data-faq="prod-history">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Check A Product's History</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="product-history" role="region" aria-label="Walkthrough: Checking a product’s history"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">A product’s history shows everything that changed its stock: sales, supplies, refunds, moves and quantity changes, with who did it and when.</p><ol class="faq-step-list"><li>On the <strong>Sales</strong> page, tap <strong>Products</strong> at the bottom, then search for the product (or scan it) and tap it.</li><li>Tap <strong>Product History</strong>.</li><li>Tap <strong>Select Duration</strong> and choose a period: <strong>Today</strong>, <strong>All Time</strong>, <strong>Last (7) Seven Days</strong>, <strong>Last (30) Thirty Days</strong>, <strong>Last (90) Ninety Days</strong>, <strong>A Specific Day</strong> or a <strong>Custom Date</strong>.</li></ol><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#prod-update" class="faq-related" data-faq-link="prod-update">How To Update A Product</a></li><li><a href="#gen-date" class="faq-related" data-faq-link="gen-date">How Do I Pick A Date Or Time Period?</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="prod-photo" data-faq="prod-photo">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Add Or View A Product Photo</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="product-photo" role="region" aria-label="Walkthrough: Adding and viewing a product photo"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>When you add a new product that isn’t on ShopKite yet, tap <strong>Add Photo</strong> on <strong>Add New Product</strong>.</li><li>Choose <strong>Take a photo</strong> or <strong>Choose from gallery</strong>. The button then reads <strong>Update Photo</strong>; tap the picture to see it bigger.</li><li>To see a product’s photo later, open the product and tap <strong>View photo</strong> (pinch to zoom). Tap the <strong>×</strong> to close it.</li></ol><p class="faq-text">Products that come from ShopKite’s own list already have their photo, and it can’t be changed (“Photo can’t be changed”). A square photo on a plain background looks best. If ShopKite can’t open your pictures, allow it to use your photos in your phone’s settings, then try again.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#prod-add" class="faq-related" data-faq-link="prod-add">How To Add A New Product (Search, Scan &amp; Custom)</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="prod-discount" data-faq="prod-discount">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Give A Product A Unit Discount</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="unit-discount" role="region" aria-label="Walkthrough: Giving a product a unit discount"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">A unit discount takes a fixed amount (or a percentage) off <strong>every unit sold</strong>. For example, a product that sells for ₦2,000 with a ₦100 discount sells for ₦1,900 each, so 2 units come to ₦3,800.</p><ol class="faq-step-list"><li>Open the product (<strong>Products</strong> → search or scan) and scroll to <strong>Unit Discount</strong>.</li><li>Choose the <strong>Type</strong>: <strong>Amount</strong> (a fixed value) or <strong>Percent</strong>.</li><li>Enter the discount and tap <strong>Update Product</strong>.</li></ol><div class="faq-shots"><figure class="faq-shot"><img src="{{ asset('img/faq/app/add-product-discount-tax.webp') }}" alt="The discount and tax fields" width="420" loading="lazy" decoding="async"><figcaption>The discount and tax fields</figcaption></figure><figure class="faq-shot"><img src="{{ asset('img/faq/app/product-discount-details.webp') }}" alt="A product with a discount" width="420" loading="lazy" decoding="async"><figcaption>A product with a discount</figcaption></figure></div><div class="faq-callout-banner">If the discount would make the item sell below its cost price, ShopKite warns you with <strong>“Discount goes below cost”</strong>. Tap <strong>Go back</strong> to change it, or <strong>Save anyway</strong>. A percentage discount cannot be more than 100. If you want a lower price for buying several units together, use <strong>Wholesale Price</strong> instead.</div><p class="faq-text">Discounted items show the discount in the sale list and on receipts, and in the confirm list.</p><div class="faq-shots"><figure class="faq-shot"><img src="{{ asset('img/faq/app/sale-item-discount.webp') }}" alt="A discounted item on the sale page" width="420" loading="lazy" decoding="async"><figcaption>A discounted item on the sale page</figcaption></figure><figure class="faq-shot"><img src="{{ asset('img/faq/app/confirm-list-discount.webp') }}" alt="The confirm list" width="420" loading="lazy" decoding="async"><figcaption>The confirm list</figcaption></figure></div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sale-discount" class="faq-related" data-faq-link="sale-discount">How To Apply Discounts To A Sale</a></li><li><a href="#prod-volume" class="faq-related" data-faq-link="prod-volume">What Is Wholesale Pricing &amp; How To Set It?</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="prod-tax" data-faq="prod-tax">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Add A Discount Or Tax To A Product</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="product-tax" role="region" aria-label="Walkthrough: Setting a product’s tax"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Once you have added a tax (see <strong>How To Add And Manage Taxes</strong>), you can set it as a product’s default tax.</p><ol class="faq-step-list"><li>Open the product and scroll to <strong>Tax</strong>.</li><li>Choose the tax from the list (or <strong>No tax</strong>).</li><li>Tap <strong>Update Product</strong>.</li></ol><p class="faq-text">A tax that is <strong>excluded from the price</strong> is added on top at the till (the confirm list shows “Tax (excl.)”). A tax <strong>included in the price</strong> is already part of it.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#tax-add" class="faq-related" data-faq-link="tax-add">How To Add And Manage Taxes</a></li><li><a href="#prod-discount" class="faq-related" data-faq-link="prod-discount">How To Give A Product A Unit Discount</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="prod-manufacturer" data-faq="prod-manufacturer">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Choose Or Suggest A Manufacturer And Category</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="manufacturer" role="region" aria-label="Walkthrough: Choosing or suggesting a manufacturer"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">When you add a product, you can choose its <strong>Category</strong> and, if you like, its <strong>Manufacturer</strong>.</p><ol class="faq-step-list"><li>On the product page, tap <strong>Product Category</strong> and choose one. For <strong>Manufacturer (optional)</strong>, tap it and type to search.</li><li>If you cannot find yours, tap <strong>Can’t find it? Suggest a manufacturer</strong> (or <strong>Suggest a product category</strong>).</li><li>Type the <strong>Name</strong>, and optionally the industry, contact details and a note, then tap <strong>Send</strong>.</li></ol><div class="faq-shots"><figure class="faq-shot"><img src="{{ asset('img/faq/app/product-manufacturer.webp') }}" alt="The manufacturer field" width="420" loading="lazy" decoding="async"><figcaption>The manufacturer field</figcaption></figure><figure class="faq-shot"><img src="{{ asset('img/faq/app/manufacturer-search.webp') }}" alt="Searching manufacturers" width="420" loading="lazy" decoding="async"><figcaption>Searching manufacturers</figcaption></figure><figure class="faq-shot"><img src="{{ asset('img/faq/app/suggest-manufacturer.webp') }}" alt="Suggesting one" width="420" loading="lazy" decoding="async"><figcaption>Suggesting one</figcaption></figure></div><div class="faq-callout-banner">The ShopKite team reviews every suggestion and adds it to the list. The manufacturer cannot be changed after the product is added, except by the store that added it.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#prod-add" class="faq-related" data-faq-link="prod-add">How To Add A New Product (Search, Scan &amp; Custom)</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="prod-other-store" data-faq="prod-other-store">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">Why Can’t I Change A Product’s Name Or Size?</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="sister-product" role="region" aria-label="Walkthrough: A product from another store"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">When a product came from <strong>another of your stores</strong>, only that store can change its <strong>name, size and category</strong>. You will see a note at the top of the product: “This product came from another of your stores. Only that store can change its name, size and category.”</p><ul class="faq-step-list"><li>You <strong>can</strong> still change the prices, quantity, minimum quantity, wholesale prices, expiry date, discount and tax in your own store.</li><li>Its manufacturer is locked too: “Only the store that added this product can change its manufacturer.”</li><li>To change the name, size or category, switch to the store that added the product and change it there.</li><li>Changing products also needs the <strong>Update Products</strong> permission. If you do not have it, ask your store owner.</li></ul><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#store-switch" class="faq-related" data-faq-link="store-switch">How To Switch Between Stores</a></li><li><a href="#acc-request" class="faq-related" data-faq-link="acc-request">What Does “Your Permissions Don’t Include…” Mean?</a></li></ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Category: Customer Management -->
        <section class="faq-category-section" id="customer">
            <h2 class="faq-category-header">
                <span class="faq-cat-icon">
                    <img src="{{ asset('img/faq/customer.jpg') }}" alt="Customer Management" width="34" height="34">
                </span>
                Customer Management
            </h2>
            <div class="faq-accordion-group">
                <div class="faq-accordion-card " id="cust-add" data-faq="cust-add">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Add A New Customer</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="add-customer" role="region" aria-label="Walkthrough: Adding a customer"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><div class="faq-demo" data-demo="attach-customer" role="region" aria-label="Walkthrough: Attaching a customer to a sale"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Save your regular customers so you can attach them to sales, record what they owe, and remember their birthdays.</p><h5 class="faq-sub-heading">How to add a new customer</h5><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Customer</strong>, tap <strong>New Customer</strong>.</li><li>Enter their <strong>First Name</strong>, <strong>Last Name</strong> and <strong>Mobile Number</strong>, and choose <strong>Male</strong> or <strong>Female</strong> under <strong>Gender</strong>.</li><li>For a birthday, tap <strong>Pick date</strong>, choose the Month and Day (the Year is optional) and tap <strong>Done</strong>. Tap <strong>Add more info</strong> for an email, address or extra mobile number.</li><li>Tap <strong>Add Customer</strong>. You will see <strong>New Customer Added Successfully</strong>.</li></ol><h5 class="faq-sub-heading">How to attach a customer to a sale</h5><ol class="faq-step-list"><li>Make a sale and tap <strong>Continue</strong> to get to the confirm list.</li><li>Tap <strong>Customer</strong>.</li><li>Under <strong>Existing customer</strong>, search by name or phone number and tap the customer, then tap <strong>Attach customer</strong>.</li><li>New customer? Tap <strong>New customer</strong>, type the <strong>Customer name</strong>, choose <strong>Male</strong> or <strong>Female</strong>, add a <strong>Phone number (optional)</strong> and tap <strong>Add &amp; attach</strong>. If a saved customer already has that name, the button says <strong>Attach customer</strong> and attaches them.</li></ol><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#cust-update" class="faq-related" data-faq-link="cust-update">How To Update Customer Details</a></li><li><a href="#cust-gender" class="faq-related" data-faq-link="cust-gender">Why Does ShopKite Ask For A Customer’s Gender?</a></li><li><a href="#sale-owing" class="faq-related" data-faq-link="sale-owing">What Is An Owing Record &amp; How To Apply It</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="cust-update" data-faq="cust-update">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Update Customer Details</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="update-customer" role="region" aria-label="Walkthrough: Updating a customer"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Customer</strong>, tap <strong>List of Customers</strong>.</li><li>Search for the customer and tap them.</li><li>Tap <strong>Edit</strong>.</li><li>Change the details you need.</li><li>Tap <strong>Update Customer</strong>. You will see <strong>Customer Updated Successfully</strong>.</li></ol><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#cust-add" class="faq-related" data-faq-link="cust-add">How To Add A New Customer</a></li><li><a href="#cust-birthday" class="faq-related" data-faq-link="cust-birthday">How To Check Upcoming Customer Birthdays</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="cust-birthday" data-faq="cust-birthday">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Check Upcoming Customer Birthdays</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="birthdays" role="region" aria-label="Walkthrough: Customer birthdays"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Customer</strong>, tap <strong>Birthdays</strong>.</li><li>Your customers are listed by their next birthday: today’s are marked <strong>Today</strong>, and those within 7 days show <strong>In N days</strong>. Search for a name, or use <strong>Order list by…</strong> to sort the list.</li></ol><p class="faq-text">On a customer’s birthday, and 7 days before, a pop-up (<strong>Customer birthday today</strong> or <strong>Customer birthdays coming up</strong>) appears once a day on the Sales page. Tap <strong>View birthdays</strong> to open the list, or <strong>Close</strong>.</p><p class="faq-text">Only customers with a saved birthday appear. Add one when you add or edit a customer.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#cust-update" class="faq-related" data-faq-link="cust-update">How To Update Customer Details</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="cust-gender" data-faq="cust-gender">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">Why Does ShopKite Ask For A Customer’s Gender?</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="customer-gender" role="region" aria-label="Walkthrough: Adding customers’ gender"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">ShopKite now needs every customer’s gender (Male or Female). Customers saved in the old app may not have one, so ShopKite asks you to add it, at most once every 7 days, with the pop-up <strong>Add your customers’ gender</strong> (<strong>Later</strong> / <strong>Show customers</strong>). List of Customers also shows a banner: “N customers have no gender recorded. Open each and choose Male or Female.”</p><ol class="faq-step-list"><li>Tap <strong>Show customers</strong> on the pop-up (or <strong>Show them</strong> on the banner in List of Customers) to list only those customers.</li><li>Tap a customer, then <strong>Edit</strong>.</li><li>Open <strong>Gender (not recorded yet)</strong> and choose <strong>Male</strong> or <strong>Female</strong>. <strong>Update Customer</strong> stays grey until you do.</li><li>Tap <strong>Update Customer</strong>. You will see <strong>Customer Updated Successfully</strong>.</li></ol><p class="faq-text">Tap <strong>Show all</strong> to see every customer again.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#cust-update" class="faq-related" data-faq-link="cust-update">How To Update Customer Details</a></li><li><a href="#cust-add" class="faq-related" data-faq-link="cust-add">How To Add A New Customer</a></li></ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Category: Delivery & Orders -->
        <section class="faq-category-section" id="delivery">
            <h2 class="faq-category-header">
                <span class="faq-cat-icon">
                    <img src="{{ asset('img/faq/delivery-orders.jpg') }}" alt="Delivery & Orders" width="34" height="34">
                </span>
                Delivery & Orders
            </h2>
            <div class="faq-accordion-group">
                <div class="faq-accordion-card " id="deliv-agents" data-faq="deliv-agents">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">Who Are Delivery Agents & How Do They Work?</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="delivery-agent" role="region" aria-label="Walkthrough: Adding a delivery agent"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><h5 class="faq-sub-heading">Who are delivery agents?</h5><p class="faq-text">Delivery agents are the people or companies that deliver your orders, for example a dispatch rider or a logistics company. You can add as many as you need and choose one for each order. An order without a delivery agent is a pick-up order: the customer collects it.</p><h5 class="faq-sub-heading">How to add a delivery agent</h5><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Online Orders</strong>, tap <strong>Delivery Agents</strong>, then <strong>Add Delivery Agent</strong>.</li><li>Enter the <strong>First Name</strong>, <strong>Last Name</strong> and <strong>Mobile</strong>.</li><li>Choose the <strong>Business Type</strong>: <strong>Individual</strong> or <strong>Business</strong>. For a business, enter the <strong>Business Name</strong>; the fields then read <strong>Business Contact</strong> and <strong>Business Number</strong>.</li><li>Add the <strong>Email</strong> and, if you like, <strong>Payment Details (optional)</strong>.</li><li>Tap <strong>Add Delivery Agent</strong>. It stays grey until the required fields are filled in. You will see <strong>Delivery Agent Added Successfully</strong>.</li></ol><p class="faq-text">To change or remove an agent, tap them in the list, then <strong>Edit Delivery Agent</strong> or <strong>Delete Delivery Agent</strong> (deleting needs your PIN).</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#deliv-rates" class="faq-related" data-faq-link="deliv-rates">How To Add Delivery Rates</a></li><li><a href="#order-create" class="faq-related" data-faq-link="order-create">How To Create An Order For A Customer</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="deliv-rates" data-faq="deliv-rates">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Add Delivery Rates</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="delivery-rate" role="region" aria-label="Walkthrough: Setting a delivery rate"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Delivery rates are what you charge to deliver to each place. When you create an order, the fee for the customer’s address is added for you.</p><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Online Orders</strong>, tap <strong>Delivery Rates</strong>, then <strong>Add Delivery Rate</strong>.</li><li>Enter the <strong>Delivery Cost (₦)</strong>.</li><li>Choose the <strong>Country</strong>, then the <strong>State</strong>, <strong>City</strong> and <strong>Area</strong> as far as you need. The rate applies to the most specific place you choose.</li><li>Tap <strong>Add Delivery Rate</strong>. You will see <strong>Delivery Rate Added Successfully</strong>.</li></ol><p class="faq-text">To change a rate, tap it, change the <strong>Delivery Cost</strong> and tap <strong>Update Delivery Rate</strong>. To remove it, tap <strong>Delete Delivery Rate</strong>.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#deliv-agents" class="faq-related" data-faq-link="deliv-agents">Who Are Delivery Agents &amp; How Do They Work?</a></li><li><a href="#order-create" class="faq-related" data-faq-link="order-create">How To Create An Order For A Customer</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="deliv-check" data-faq="deliv-check">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Check &amp; Update Orders</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="order-status" role="region" aria-label="Walkthrough: Checking and updating an order"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Orders from your online store, and orders you create yourself, all show on the <strong>Orders</strong> page.</p><h5 class="faq-sub-heading">How to see your orders</h5><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Online Orders</strong>, tap <strong>Orders</strong>.</li><li>Search by order number, tap <strong>Customer</strong> to see one customer’s orders, or use <strong>Order list by…</strong> to sort the list.</li><li>Tap an order to see its items, the customer’s details and the delivery details.</li></ol><h5 class="faq-sub-heading">How to update an order’s delivery</h5><ol class="faq-step-list"><li>Open the order.</li><li>Choose a <strong>Delivery Agent (optional)</strong>. To make it a pick-up order, tap the round icon beside it to clear it; the order then shows <strong>None (pick-up order)</strong>.</li><li>Choose the status: <strong>Pending</strong>, <strong>Processing</strong>, <strong>In Transit</strong>, <strong>Delivered</strong> or <strong>Cancelled</strong>. Setting <strong>Delivered</strong> also records the order as a sale.</li><li>Tap <strong>Update Order</strong> (it stays grey until something changes). You will see <strong>Order Updated Successfully</strong>.</li></ol><p class="faq-text">To contact the customer or the agent, tap their mobile number, then <strong>Call this line</strong>, <strong>Send SMS</strong> or <strong>Chat on WhatsApp</strong>. You can also <strong>Print / Share</strong> the order’s receipt, and <strong>Copy</strong> or <strong>Share</strong> the link the customer uses to pay.</p><div class="faq-callout-banner">An order that isn’t paid for within <strong>7 days</strong> expires. Its status shows <strong>Expired</strong> and can’t be changed.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#order-create" class="faq-related" data-faq-link="order-create">How To Create An Order For A Customer</a></li><li><a href="#deliv-orders-list" class="faq-related" data-faq-link="deliv-orders-list">How To Find An Order</a></li><li><a href="#deliv-agents" class="faq-related" data-faq-link="deliv-agents">Who Are Delivery Agents &amp; How Do They Work?</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="order-create" data-faq="order-create">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Create An Order For A Customer</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="order" role="region" aria-label="Walkthrough: Creating an order"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Taking an order by phone or WhatsApp? Create it in ShopKite and the customer gets a link to pay for it, with the delivery fee added.</p><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Online Orders</strong>, tap <strong>Orders</strong>, then <strong>Add new order</strong>.</li><li>Tap <strong>Tap here to search for a product</strong> (or scan a barcode), tap the product, set the quantity and tap <strong>Add to Sales List</strong>.</li><li>On the order list, add more with <strong>Search to add</strong> or <strong>Scan to add</strong>, then tap <strong>Continue</strong>.</li><li>On the next list you can pick a saved <strong>Customer</strong> (their details are filled in for you), <strong>Add Discount</strong> or <strong>Tax</strong>. Tap <strong>Continue</strong>.</li><li>Under <strong>Delivery Details</strong>, enter the customer’s <strong>Full Name</strong>, gender, <strong>Phone Number</strong> and <strong>Email</strong> (the link to pay is sent there), and the delivery address.</li><li>The delivery fee is added from your delivery rates (with no rate set, delivery is free). Choose <strong>Who pays the fees?</strong> and, if you like, a <strong>Delivery Agent (optional)</strong>.</li><li>Tap <strong>Create Order</strong>. It stays grey until the customer’s details and address are complete. You will see <strong>Order created</strong>.</li><li>Tap <strong>Share link</strong> to send the payment link yourself too (for example on WhatsApp), or <strong>Continue</strong> to go to your Orders.</li></ol><div class="faq-callout-banner">Set up your <strong>Delivery Rates</strong> first so the right fee is added. With no delivery agents saved, the order is a pick-up order.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#deliv-check" class="faq-related" data-faq-link="deliv-check">How To Check &amp; Update Orders</a></li><li><a href="#deliv-rates" class="faq-related" data-faq-link="deliv-rates">How To Add Delivery Rates</a></li><li><a href="#deliv-agents" class="faq-related" data-faq-link="deliv-agents">Who Are Delivery Agents &amp; How Do They Work?</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="deliv-orders-list" data-faq="deliv-orders-list">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Find An Order</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="find-order" role="region" aria-label="Walkthrough: Finding an order"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">The <strong>Orders</strong> page lists every online order for your store.</p><ol class="faq-step-list"><li>Open <strong>Menu → Online Orders → Orders</strong>.</li><li>Type an order number in <strong>Search order number</strong>, or tap <strong>Customer</strong> to find a customer’s orders.</li><li>Use <strong>Order list by…</strong> to sort the list, and tap an order to see its items, customer and delivery details.</li></ol><div class="faq-shots"><figure class="faq-shot"><img src="{{ asset('img/faq/app/orders-list.webp') }}" alt="The Orders page" width="420" loading="lazy" decoding="async"><figcaption>The Orders page</figcaption></figure></div><p class="faq-text">An order with no delivery agent is a <strong>pick-up order</strong>: the customer collects it themselves. You can share an order’s link with the customer using <strong>Copy</strong> or <strong>Share</strong> on the order page.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#deliv-check" class="faq-related" data-faq-link="deliv-check">How To Check &amp; Update Orders</a></li></ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Category: Supply & Restocking -->
        <section class="faq-category-section" id="supply">
            <h2 class="faq-category-header">
                <span class="faq-cat-icon">
                    <img src="{{ asset('img/faq/supply.jpg') }}" alt="Supply & Restocking" width="34" height="34">
                </span>
                Supply & Restocking
            </h2>
            <div class="faq-accordion-group">
                <div class="faq-accordion-card " id="sup-add" data-faq="sup-add">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Add New Suppliers</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="add-supplier" role="region" aria-label="Walkthrough: Adding a supplier"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Supply</strong>, tap <strong>New Supplier</strong>.</li><li>Enter the <strong>Business Name</strong> and <strong>Mobile Number</strong>, and choose the <strong>Supplier Type</strong>: <strong>Distributor</strong> or <strong>Wholesale</strong>.</li><li>If you like, tap <strong>Add more info</strong> for a contact name, email, extra mobile number, account details and address.</li><li>Tap <strong>Add Supplier</strong>. You will see <strong>New Supplier Added Successfully</strong>.</li></ol><p class="faq-text">You can also add a supplier while recording a supply: tap <strong>Add Supplier</strong> when choosing the supplier.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sup-update" class="faq-related" data-faq-link="sup-update">How To Update Supplier's Records</a></li><li><a href="#sup-record" class="faq-related" data-faq-link="sup-record">How To Record A New Supply</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="sup-update" data-faq="sup-update">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Update Supplier's Records</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="update-supplier" role="region" aria-label="Walkthrough: Updating a supplier"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Supply</strong>, tap <strong>List of Suppliers</strong>.</li><li>Search for the supplier and tap them.</li><li>Tap <strong>Edit</strong>.</li><li>Change the details you need.</li><li>Tap <strong>Update Supplier</strong>. You will see <strong>Supplier Updated Successfully</strong>.</li></ol><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sup-add" class="faq-related" data-faq-link="sup-add">How To Add New Suppliers</a></li><li><a href="#sup-find" class="faq-related" data-faq-link="sup-find">How To Find A Supplier’s Records</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="sup-record" data-faq="sup-record">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Record A New Supply</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="supply" role="region" aria-label="Walkthrough: Recording a supply"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Record a supply whenever new stock arrives. ShopKite adds it to your quantities, updates your cost price and keeps track of anything you still owe the supplier.</p><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Supply</strong>, tap <strong>New Supply</strong>.</li><li>Search for the product (or scan its barcode) and tap it. Not in your store yet? Add it from the search, just like adding a product.</li><li>Enter the <strong>Total Quantity Supplied/Bought</strong> in single units, and the <strong>Total Cost of Product Supply</strong> you paid for all of them. ShopKite shows the <strong>New cost price</strong> per unit.</li><li>Check the <strong>Unit/Selling Price</strong> and <strong>Minimum Quantity</strong>. An expiry date and wholesale price are optional. <strong>Supply to</strong> is always the store you’re working in: to supply another store, switch to it from the menu first.</li><li>Tap <strong>Add to Supply list</strong>. Add more products with <strong>Search to add</strong> or <strong>Scan to add</strong>, then tap <strong>Continue</strong>.</li><li>Choose the <strong>Supplier</strong> (or tap <strong>Add Supplier</strong>), and enter the <strong>Amount paid to supplier</strong> (0 if nothing).</li><li>Check the <strong>Supply date</strong>. If you still owe the supplier, pick the <strong>Balance due on</strong> date. <strong>Remarks</strong> are optional.</li><li>Tap <strong>Confirm Supply</strong>. You will see <strong>New Supply Recorded Successfully</strong>.</li></ol><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sup-records" class="faq-related" data-faq-link="sup-records">What Are Supply Records &amp; How To Track Them?</a></li><li><a href="#sup-add" class="faq-related" data-faq-link="sup-add">How To Add New Suppliers</a></li><li><a href="#sup-refund" class="faq-related" data-faq-link="sup-refund">How To Return Products To A Supplier (Refund A Supply)</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="sup-records" data-faq="sup-records">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">What Are Supply Records & How To Track Them?</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="supply-records" role="region" aria-label="Walkthrough: Supply records and paying a supplier"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Every supply you record is kept in <strong>Supply Records</strong>, with the supplier, the products, what you paid and what you still owe.</p><h5 class="faq-sub-heading">How to view supply records</h5><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Supply</strong>, tap <strong>Supply Records</strong>.</li><li>Tap <strong>Select Date Duration</strong> to choose the dates (up to a year at a time), or <strong>All suppliers</strong> to see one supplier’s supplies.</li><li>Use the list next to the filter button to show only <strong>Owing</strong>, <strong>Supplier owes</strong> or <strong>Refunded</strong> supplies, or search by supply number (for example MEG-747T-SUP-1).</li><li>Tap a supply to see its details.</li></ol><h5 class="faq-sub-heading">How to pay off what you owe a supplier</h5><ol class="faq-step-list"><li>Open the supply and tap <strong>Record Payment</strong>.</li><li>Enter the <strong>Amount paid</strong>, choose how you paid (for example Cash or Bank Transfer), and tap <strong>Record Payment</strong>. You’ll see <strong>Payment recorded</strong>.</li></ol><p class="faq-text">If the supplier owes you after a refund, use <strong>Clear Supplier Debt</strong> on the supply when they pay you back.</p><h5 class="faq-sub-heading">How to print or share a supply</h5><p class="faq-text">Open the supply and tap <strong>Print</strong> to print it or share it with your supplier.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sup-refund" class="faq-related" data-faq-link="sup-refund">How To Return Products To A Supplier (Refund A Supply)</a></li><li><a href="#sup-find" class="faq-related" data-faq-link="sup-find">How To Find A Supplier’s Records</a></li><li><a href="#sup-record" class="faq-related" data-faq-link="sup-record">How To Record A New Supply</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="sup-refund" data-faq="sup-refund">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Return Products To A Supplier (Refund A Supply)</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="supply-refund" role="region" aria-label="Walkthrough: Refunding a supply"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">If you send goods back to a supplier, record it so your stock and your records stay right.</p><ol class="faq-step-list"><li>Open <strong>Menu → Supply → Supply Records</strong> and tap the supply.</li><li>Tap <strong>Refund</strong>.</li><li>On <strong>Refund Supply</strong>, tick the products going back and set the quantities. Leave <strong>Take these out of stock</strong> on, or turn it off if they’re already out of stock (for example, damaged).</li><li>Type the <strong>Reason for refund</strong> and tap <strong>Confirm Refund</strong>.</li><li>In <strong>Confirm refund</strong>, see what is <strong>Taken off what you owe the supplier</strong>. If there’s more to pay back, enter what was <strong>Paid back by the supplier now</strong>. Enter your PIN and tap <strong>Refund</strong>.</li><li>You’ll see <strong>Supply Refund Successful</strong>.</li></ol><p class="faq-text">A supply’s details show its Payments (including any you made later “towards the debt”) and its Refunds, with how much was paid back by the supplier.</p><div class="faq-callout-banner">Refunds can’t be undone, so choose the quantities carefully.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sup-records" class="faq-related" data-faq-link="sup-records">What Are Supply Records &amp; How To Track Them?</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="sup-find" data-faq="sup-find">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Find A Supplier’s Records</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="supplier-records" role="region" aria-label="Walkthrough: Finding a supplier’s supplies"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Open <strong>Menu → Supply → Supply Records</strong>.</li><li>Tap <strong>All suppliers</strong> and choose a supplier, or type a name to search.</li><li>Use <strong>Select Date Duration</strong> to choose the dates you want to look at.</li></ol><div class="faq-shots"><figure class="faq-shot"><img src="{{ asset('img/faq/app/supply-records.webp') }}" alt="Supply Records" width="420" loading="lazy" decoding="async"><figcaption>Supply Records</figcaption></figure><figure class="faq-shot"><img src="{{ asset('img/faq/app/supply-choose-supplier.webp') }}" alt="Choosing a supplier" width="420" loading="lazy" decoding="async"><figcaption>Choosing a supplier</figcaption></figure></div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sup-records" class="faq-related" data-faq-link="sup-records">What Are Supply Records &amp; How To Track Them?</a></li></ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Category: Expenses -->
        <section class="faq-category-section" id="expenses">
            <h2 class="faq-category-header">
                <span class="faq-cat-icon">
                    <img src="{{ asset('img/faq/expenses.jpg') }}" alt="Expenses" width="34" height="34">
                </span>
                Expenses
            </h2>
            <div class="faq-accordion-group">
                <div class="faq-accordion-card " id="exp-record" data-faq="exp-record">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Record A New Expense</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="expense" role="region" aria-label="Walkthrough: Recording an expense"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Record what you spend to run the business, such as diesel, salaries, rent or security dues. Expenses are taken into account in your reports.</p><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Expenses</strong>, tap <strong>New Expense</strong>. The <strong>Add Expense</strong> page opens.</li><li>The <strong>Expense title</strong> starts as the expense’s number (for example MEG-AHI0-6-EXP). Change it to something you’ll recognise, like “Diesel”, if you like.</li><li>Choose a category under <strong>Select expense category</strong>.</li><li>Enter the <strong>Unit cost</strong> and set the <strong>Quantity</strong>. ShopKite works out the <strong>Total</strong>.</li><li>Check the date (tap <strong>Pick date</strong> to change it) and enter a description in <strong>Add description</strong>. It’s required before <strong>Add to List</strong> turns on.</li><li>Tap <strong>Add to List</strong>. To add more to the same expense, tap <strong>Add to List</strong> on the Expense List.</li><li>On the <strong>Expense List</strong>, tap <strong>Confirm</strong>. You will see <strong>New Expense Added Successfully</strong>.</li></ol><div class="faq-callout-banner">Expenses can’t be edited once saved. If one is wrong, delete it and record it again.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#exp-view" class="faq-related" data-faq-link="exp-view">How To View All My Expenses</a></li><li><a href="#exp-delete" class="faq-related" data-faq-link="exp-delete">How To Delete An Expense</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="exp-view" data-faq="exp-view">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To View All My Expenses</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="all-expenses" role="region" aria-label="Walkthrough: Viewing your expenses"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Expenses</strong>, tap <strong>All Expenses</strong>.</li><li>Tap <strong>Select Date Duration</strong> to choose the dates you want to see.</li><li>Search by title, or choose an <strong>Expense Category</strong> to filter the list.</li><li>Tap an expense to see its details.</li></ol><p class="faq-text">The <strong>Total</strong> at the top adds up the expenses in the list.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#exp-record" class="faq-related" data-faq-link="exp-record">How To Record A New Expense</a></li><li><a href="#exp-delete" class="faq-related" data-faq-link="exp-delete">How To Delete An Expense</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="exp-delete" data-faq="exp-delete">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Delete An Expense</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="delete-expense" role="region" aria-label="Walkthrough: Deleting an expense"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Open <strong>Menu → Expenses → All Expenses</strong> and tap the expense.</li><li>Tap <strong>Delete Expense</strong>.</li><li>Enter your PIN and tap <strong>Delete</strong>. You go back to All Expenses, without that expense.</li></ol><p class="faq-text">Expenses can’t be edited, so if one was recorded wrongly, delete it and record it again.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#exp-record" class="faq-related" data-faq-link="exp-record">How To Record A New Expense</a></li></ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Category: Stores, Warehouses & Staff -->
        <section class="faq-category-section" id="stores">
            <h2 class="faq-category-header">
                <span class="faq-cat-icon">
                    <img src="{{ asset('img/faq/stores-warehouses-staff.jpg') }}" alt="Stores, Warehouses & Staff" width="34" height="34">
                </span>
                Stores, Warehouses & Staff
            </h2>
            <div class="faq-accordion-group">
                <div class="faq-accordion-card " id="store-create" data-faq="store-create">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Create A New Store Or Warehouse</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="new-store" role="region" aria-label="Walkthrough: Creating a new store or warehouse"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Run another shop or a warehouse? Each one is a separate store with its own stock, staff and sales, all under your account.</p><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Stores/Warehouses/Staff</strong>, tap <strong>New Store/Warehouse</strong>.</li><li>Enter the <strong>Store/Warehouse Name</strong> and choose the <strong>Store Type</strong>.</li><li>If you like, choose a store under <strong>Copy products from…</strong> to copy its products into the new one, with <strong>One-way</strong> or <strong>Two-way Sync</strong>.</li><li>Choose the location: <strong>Country</strong>, <strong>State</strong>, <strong>City</strong> and <strong>Area</strong>.</li><li>Tap <strong>Create Store/Warehouse</strong>.</li><li>Under <strong>Subscribe the new store</strong>, choose <strong>Monthly</strong> or <strong>Annual</strong> and pay: on the Paystack page on Android, or with your Apple ID on iPhone and iPad. The store is created once the payment is confirmed.</li></ol><p class="faq-text">Copied products start with a quantity of 0 in the new store. Record a supply or move products to stock it.</p><div class="faq-callout-banner">Only your first store comes with a free trial. Each new store or warehouse needs its own subscription. Co-owners need the <strong>Create Stores</strong> permission to create stores.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#store-switch" class="faq-related" data-faq-link="store-switch">How To Switch Between Stores</a></li><li><a href="#prod-move" class="faq-related" data-faq-link="prod-move">How To Move Products Across Stores / Warehouses</a></li><li><a href="#store-subscription" class="faq-related" data-faq-link="store-subscription">How To Check My Subscription Status</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="store-switch" data-faq="store-switch">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Switch Between Stores</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="switch-store" role="region" aria-label="Walkthrough: Switching stores"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><h5 class="faq-sub-heading">From the menu</h5><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Tap your store’s name at the top of the menu to see all your stores.</li><li>Tap <strong>Enter store</strong> on the one you want, then <strong>Yes, switch</strong>.</li></ol><h5 class="faq-sub-heading">From your list of stores</h5><ol class="faq-step-list"><li>Open <strong>Menu → Stores/Warehouses/Staff → List of Stores/Warehouses</strong>.</li><li>Tap <strong>Switch to store</strong> on the store you want, then <strong>Yes, switch</strong>.</li></ol><p class="faq-text">If you have unfinished or unsaved sales, ShopKite warns you first so you can finish them before you switch.</p><h5 class="faq-sub-heading">Sharing a phone with other staff?</h5><p class="faq-text">Tap <strong>Switch Staff/Profile</strong> (in your profile, or when you tap <strong>Sign Out</strong>) so the next person can sign in with their own number and PIN.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#gen-signout" class="faq-related" data-faq-link="gen-signout">How To Sign Out Or Switch Staff</a></li><li><a href="#store-create" class="faq-related" data-faq-link="store-create">How To Create A New Store Or Warehouse</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="store-staff" data-faq="store-staff">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Manage Staff &amp; Permissions In My Store</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="add-staff" role="region" aria-label="Walkthrough: Adding a staff member"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><div class="faq-demo" data-demo="staff-permissions" role="region" aria-label="Walkthrough: Changing a staff member’s permissions"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><h5 class="faq-sub-heading">How to add a staff member</h5><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Stores/Warehouses/Staff</strong>, tap <strong>Staff</strong>. On the <strong>My Staff</strong> page, tap <strong>Create Staff</strong>.</li><li>Enter their <strong>First Name</strong> and <strong>Last Name</strong>, choose the <strong>Store</strong> they’ll work in, and enter their <strong>Mobile</strong> number (tap <strong>+234</strong> to change the country code).</li><li>Choose a <strong>Staff Role</strong>: Owner, Manager, Sales Agent, Inventory Admin or Auditor.</li><li>If you like, tap <strong>View/Set Permissions</strong> to choose exactly what they can do, and turn on <strong>Checkout staff</strong> for someone who completes sales sent to the till.</li><li>Tap <strong>Create Staff</strong>.</li></ol><p class="faq-text">If the number has no ShopKite account yet, one is created with a <strong>temporary PIN</strong>. You’ll see it after adding the person (<strong>Copy PIN</strong> or <strong>Share PIN</strong>), so you can pass it on. They choose their own PIN the first time they sign in.</p><h5 class="faq-sub-heading">How to change a staff member’s permissions, role or status</h5><ol class="faq-step-list"><li>Open <strong>My Staff</strong> and tap the person.</li><li>For permissions, tap <strong>View/Set Permissions</strong>, choose a section and switch each permission on or off. Tap <strong>Update Staff Permissions</strong>, enter your PIN and tap <strong>Update Profile</strong>.</li><li>To change the <strong>Role</strong>, <strong>Status</strong> (set <strong>Inactive</strong> or <strong>Blocked</strong> to stop someone signing in) or <strong>Checkout staff</strong>, change them, tap <strong>Save Changes</strong>, enter your PIN and tap <strong>Update Profile</strong>. Changing the role resets their permissions to that role’s usual ones.</li></ol><div class="faq-callout-banner">The founding owner can do everything and can’t be changed. You can’t change your own role or permissions.</div><h5 class="faq-sub-heading">How to remove a staff member</h5><ol class="faq-step-list"><li>Open the person’s page and tap <strong>Delete Staff</strong>.</li><li>Enter your <strong>PIN</strong> to confirm. The person is removed from the store, and the next time they open the app they are told they were removed.</li></ol><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#gs-owner-staff" class="faq-related" data-faq-link="gs-owner-staff">What Is The Difference Between An Owner, A Manager And A Sales Agent?</a></li><li><a href="#acc-request" class="faq-related" data-faq-link="acc-request">What Does “Your Permissions Don’t Include…” Mean?</a></li><li><a href="#store-transfer" class="faq-related" data-faq-link="store-transfer">How To Transfer Ownership Of A Store</a></li><li><a href="#store-removed" class="faq-related" data-faq-link="store-removed">Why Does It Say “You Were Removed As Staff”?</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="store-update" data-faq="store-update">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Update Details On My Store / Warehouse</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="update-store" role="region" aria-label="Walkthrough: Updating a store’s details"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Open <strong>Menu → Stores/Warehouses/Staff → List of Stores/Warehouses</strong> and tap <strong>Edit</strong> on the store’s card.</li><li>Change what you need: the name, <strong>Store Type</strong>, Address, <strong>About Store</strong>, the location, the <strong>Store logo</strong> (<strong>Upload logo</strong>, printed on A4 receipts) and the <strong>Receipt details</strong> (Receipt top, Tax number, Receipt bottom; tap <strong>Preview</strong> to check them).</li><li>Tap <strong>Update Store</strong>.</li></ol><p class="faq-text">The same page is where the owner can <strong>Transfer Ownership</strong> or <strong>Delete Store</strong>.</p><div class="faq-callout-banner">To update the products in another store or warehouse, switch to that store first, then update the products as usual.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#store-switch" class="faq-related" data-faq-link="store-switch">How To Switch Between Stores</a></li><li><a href="#store-delete" class="faq-related" data-faq-link="store-delete">How To Delete A Store Or Warehouse</a></li><li><a href="#store-transfer" class="faq-related" data-faq-link="store-transfer">How To Transfer Ownership Of A Store</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="store-delete" data-faq="store-delete">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Delete A Store Or Warehouse</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="delete-store" role="region" aria-label="Walkthrough: Deleting a store or warehouse"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Open <strong>Menu → Stores/Warehouses/Staff → List of Stores/Warehouses</strong> and tap <strong>Edit</strong> on the store’s card.</li><li>Tap <strong>Delete Store</strong>.</li><li>Under <strong>Confirm Delete</strong> (“Caution! You can’t undo this action”), enter your PIN and tap <strong>Confirm</strong>.</li></ol><p class="faq-text">If you delete the store you’re signed into, ShopKite asks you to choose another store.</p><div class="faq-callout-banner">Only the founding owner, or an owner with the <strong>Delete Store</strong> permission, can delete a store.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#store-transfer" class="faq-related" data-faq-link="store-transfer">How To Transfer Ownership Of A Store</a></li><li><a href="#store-update" class="faq-related" data-faq-link="store-update">How To Update Details On My Store / Warehouse</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="store-subscription" data-faq="store-subscription">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Check My Subscription Status</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="renew" role="region" aria-label="Walkthrough: Renewing your subscription"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><div class="faq-demo" data-demo="transfer-subscription" role="region" aria-label="Walkthrough: Moving a subscription to another store"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><h5 class="faq-sub-heading">How to check your subscription</h5><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Near the top of the menu, under your store’s name, tap the button. It says <strong>View Subscription</strong> normally, and <strong>Renew Subscription</strong> when your subscription is due.</li></ol><p class="faq-text">You will see whether the store is <strong>Active</strong>, its <strong>Plan</strong> (Monthly or Annual) and the <strong>Expiry date</strong>, with the days left. You can renew <strong>from 7 days before your subscription ends</strong>.</p><h5 class="faq-sub-heading">How to renew</h5><ol class="faq-step-list"><li>Open the menu and tap <strong>Renew Subscription</strong> (it shows a countdown, such as “Mega Stores subscription expires in 2 days”).</li><li>Choose <strong>Monthly</strong> or <strong>Annual</strong>, check the <strong>Order Summary</strong> and tap <strong>Make Payment</strong>.</li><li>On the <strong>Make Payment</strong> page your store is ticked with its plan. Tap <strong>Complete</strong>.</li><li><strong>On Android</strong>, pay on the Paystack page that opens, then come back to the app. <strong>On iPhone and iPad</strong>, confirm with your <strong>Apple ID</strong>. You’ll see <strong>Subscription paid</strong>.</li><li>On Android, if it says <strong>Payment not finished</strong>, tap <strong>Check again</strong> in a moment. If you haven’t paid yet, tap <strong>Pay now</strong>.</li></ol><h5 class="faq-sub-heading">Moving a subscription to another store</h5><p class="faq-text">The founding owner on a paid monthly or annual plan sees <strong>Transfer Subscription</strong> on the subscription page. Choose a store under <strong>Move it to</strong> (only your stores without a subscription are listed), tap <strong>Transfer</strong>, then <strong>Transfer</strong> again on <strong>Transfer the subscription?</strong>. A subscription can be moved only once, and the old store then needs a new one.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sub-renew-all" class="faq-related" data-faq-link="sub-renew-all">How To Renew All My Stores In One Payment</a></li><li><a href="#sub-expired" class="faq-related" data-faq-link="sub-expired">What Happens When My Subscription Ends?</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="store-transfer" data-faq="store-transfer">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Transfer Ownership Of A Store</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="transfer-ownership" role="region" aria-label="Walkthrough: Transferring a store to another owner"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">If you want to hand a store to someone else, you can transfer it to another <strong>owner</strong> of that store. This is mainly used when a business is sold or taken over.</p><h5 class="faq-sub-heading">Before you start</h5><ul class="faq-step-list"><li>Only the store’s <strong>founding owner</strong> can transfer it.</li><li>The person you are transferring to must already be an <strong>Owner</strong> of the store. If they are not, add them as staff with the <strong>Owner</strong> role first.</li><li>You need a verified email address, because a code is sent to it to confirm.</li></ul><h5 class="faq-sub-heading">How to transfer</h5><ol class="faq-step-list"><li>Open <strong>Menu → Stores/Warehouses/Staff → List of Stores/Warehouses</strong> and tap <strong>Edit</strong> on the store’s card.</li><li>Tap <strong>Transfer Ownership</strong> and read the warnings carefully.</li><li>Choose the owner under <strong>Transfer to</strong> and tap <strong>Continue</strong>.</li><li>Enter your <strong>PIN</strong> and tap <strong>Send Code</strong>. We email you a code, which expires after 30 minutes.</li><li>Enter the code and tap <strong>Confirm Transfer</strong>. You’ll see <strong>Ownership transferred</strong>.</li></ol><p class="faq-text">You can also start from the co-owner’s page in <strong>My Staff</strong>: <strong>Transfer Ownership</strong> there goes straight to the PIN step.</p><div class="faq-callout-banner"><strong>This cannot be undone.</strong> The new owner becomes the store’s main (founding) owner, with its subscription. Its products, suppliers, customers, payment methods, taxes and delivery records become theirs. Its syncs with your other stores stop. You stay one of its owners until they remove you.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#store-staff" class="faq-related" data-faq-link="store-staff">How To Manage Staff &amp; Permissions In My Store</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="sub-renew-all" data-faq="sub-renew-all">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Renew All My Stores In One Payment</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="renew-all" role="region" aria-label="Walkthrough: Renewing several stores in one payment"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">If several of your stores need renewing, you can pay for them together.</p><ol class="faq-step-list"><li>Open the menu and tap <strong>Renew Subscription</strong>.</li><li>On the subscription page, the card “3 of your stores need renewing” has <strong>Renew 3 stores in one payment</strong>. Tap it.</li><li>The <strong>Make Payment</strong> page lists your stores that are due or have lapsed (“Ends … (N days left)” or “Expired …”). Tick the stores to pay for and choose <strong>Monthly</strong> or <strong>Annual</strong> for each.</li><li>Check the <strong>Order Summary</strong> and tap <strong>Complete</strong>, then pay (Paystack on Android, your Apple ID on iPhone and iPad). You’ll see <strong>Subscriptions paid</strong>.</li></ol><p class="faq-text">A renewal starts when the current subscription ends; a store that has lapsed starts today.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#store-subscription" class="faq-related" data-faq-link="store-subscription">How To Check My Subscription Status</a></li><li><a href="#sub-expired" class="faq-related" data-faq-link="sub-expired">What Happens When My Subscription Ends?</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="sub-expired" data-faq="sub-expired">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">What Happens When My Subscription Ends?</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <p class="faq-text">You get a short <strong>grace period</strong> to renew, so a late payment does not stop your shop in the middle of a busy day.</p><ul class="faq-step-list"><li>After a <strong>monthly</strong> subscription ends, you can keep using the store for <strong>1 more day</strong>. After an <strong>annual</strong> one, <strong>3 more days</strong>.</li><li>During this time a message tells you the subscription has ended and until when you can keep using the store. It comes back every <strong>4 hours</strong> (monthly) or <strong>once a day</strong> (annual), and offers <strong>Renew now</strong>.</li><li>After the grace period the store is <strong>locked</strong> until the subscription is renewed.</li><li>Only an owner can renew. Other staff see <strong>Ask the store owner to renew it.</strong></li></ul><p class="faq-text">Your records are safe while a store is locked. Renew and everything is back.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#store-subscription" class="faq-related" data-faq-link="store-subscription">How To Check My Subscription Status</a></li><li><a href="#sub-renew-all" class="faq-related" data-faq-link="sub-renew-all">How To Renew All My Stores In One Payment</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="acc-request" data-faq="acc-request">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">What Does “Your Permissions Don’t Include…” Mean?</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <p class="faq-text">Each staff member only sees and does what the owner has allowed. If you try something your account is not allowed to do, ShopKite tells you which permission is missing.</p><ol class="faq-step-list"><li>Tap <strong>Request access</strong> to ask the store owner to turn it on. The owner is asked, and once they approve, it can take a few minutes to work on your phone.</li><li>Or ask the owner or a manager to turn it on for you in <strong>My Staff → View/Set Permissions</strong>.</li></ol><p class="faq-text">When someone asks, the owner gets a pop-up with the request and can <strong>approve</strong> it (with their PIN) or <strong>decline</strong> it.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#store-staff" class="faq-related" data-faq-link="store-staff">How To Manage Staff &amp; Permissions In My Store</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="store-removed" data-faq="store-removed">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">Why Does It Say “You Were Removed As Staff”?</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="removed" role="region" aria-label="Walkthrough: When you are removed from a store"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">If a store’s owner removes you from their staff while you are using the app, ShopKite tells you straight away with a message titled <strong>“You were removed as staff”</strong>, naming the store.</p><ul class="faq-step-list"><li><strong>If you belong to another store too</strong>, ShopKite tells you and opens that store for you. Tap <strong>Continue</strong>.</li><li><strong>If it was your only store</strong>, you are signed out. Signing in again leads you to set up a business of your own, or you can ask a store owner to add you as staff again.</li><li><strong>Sales you made for that store that were not yet recorded</strong> stay on your phone. The message tells you how many, because only a store’s staff can record sales.</li></ul><div class="faq-shots"><figure class="faq-shot"><img src="{{ asset('img/faq/app/removed-from-store.webp') }}" alt="The message when you are removed from a store" width="420" loading="lazy" decoding="async"><figcaption>The message when you are removed from a store</figcaption></figure></div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#gs-signup" class="faq-related" data-faq-link="gs-signup">How To Sign Up (Register Your Business)</a></li><li><a href="#gs-signin" class="faq-related" data-faq-link="gs-signin">How To Sign In</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="store-locations" data-faq="store-locations">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">Why Does ShopKite Ask Me To Complete My Store’s Location?</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="store-locations" role="region" aria-label="Walkthrough: Completing your stores’ locations"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Version 5 records each store’s full location: <strong>country, state, city and area</strong>. Older versions did not ask for all of them, so ShopKite shows <strong>“Complete your stores’ locations”</strong> and lists what is missing for each store.</p><ol class="faq-step-list"><li>Tap <strong>Update now</strong>. It opens the store’s page.</li><li>Choose the missing <strong>Country, State, City or Area</strong>.</li><li>Tap <strong>Update Store</strong>.</li></ol><div class="faq-shots"><figure class="faq-shot"><img src="{{ asset('img/faq/app/complete-store-locations.webp') }}" alt="The location prompt" width="420" loading="lazy" decoding="async"><figcaption>The location prompt</figcaption></figure><figure class="faq-shot"><img src="{{ asset('img/faq/app/update-store.webp') }}" alt="Updating the store" width="420" loading="lazy" decoding="async"><figcaption>Updating the store</figcaption></figure></div><p class="faq-text">If you tap <strong>Later</strong>, the reminder returns.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#store-update" class="faq-related" data-faq-link="store-update">How To Update Details On My Store / Warehouse</a></li></ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Category: General Settings & Data -->
        <section class="faq-category-section" id="reports">
            <h2 class="faq-category-header">
                <span class="faq-cat-icon">
                    <img src="{{ asset('img/faq/reports.jpg') }}" alt="Business Report &amp; Taxes" width="34" height="34">
                </span>
                Business Report &amp; Taxes
            </h2>
            <div class="faq-accordion-group">
                <div class="faq-accordion-card " id="rep-what" data-faq="rep-what">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">What Is The Business Report &amp; How To Read It</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="report" role="region" aria-label="Walkthrough: Reading your Business Report"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">The <strong>Business Report</strong> shows how your store is doing, made from the records you save: sales, profit, stock, what you’re owed, your busiest times, top products and staff, supplies, expenses and customers.</p><ol class="faq-step-list"><li>Tap <strong>Reports</strong> at the bottom of the Sales page. The first time, a short guide explains the report: tap <strong>Got it</strong>.</li><li>Pick <strong>Daily</strong>, <strong>Monthly</strong> or <strong>Yearly</strong>.</li><li>Use the arrows beside the date to move back and forth, or tap the date to open <strong>All Reports</strong> (a list of periods with their sales) and pick one.</li><li>“Last updated…” under the date shows when the figures were last refreshed. New records are added after a short while; pull down to refresh.</li><li>Scroll through the cards. <strong>This month</strong> compares this month so far with the same days of last month, with your <strong>Average a day</strong> and where you’ll be <strong>At this pace</strong> by the month’s end. <strong>Sales / Profit</strong> shows your profit as a percentage, with sales, tax, gross profit, supply, expenses and <strong>Net profit</strong>. Then come <strong>Stock balance</strong>, <strong>Owing / Owed</strong>, <strong>Retail / Wholesale</strong>, <strong>When you sell</strong> (busiest day and hour), the top lists (products, sales agents, customers and more), <strong>Discounts, refunds &amp; more</strong>, <strong>Supply</strong>, <strong>Expenses</strong>, <strong>Customers</strong> and <strong>Stock</strong>.</li></ol><p class="faq-text"><strong>Export as PDF</strong> is at the very bottom. See <strong>How To Export A Report As A PDF</strong>.</p><div class="faq-callout-banner">Staff need the <strong>View Reports</strong> permission to see the report.</div><p class="faq-text">Have a question about your figures? Tap <strong>Ask about your business</strong> at the bottom right (on phones that support it). See <strong>How To Ask About Your Business (Reports Assistant)</strong>.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#rep-pdf" class="faq-related" data-faq-link="rep-pdf">How To Export A Report As A PDF</a></li><li><a href="#rep-old" class="faq-related" data-faq-link="rep-old">How To Unlock Reports From Previous Years</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="rep-assistant" data-faq="rep-assistant">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Ask About Your Business (Reports Assistant)</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="assistant" role="region" aria-label="Walkthrough: Asking about your business"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text"><strong>Ask about your business</strong> is an assistant on the Reports page. Ask it about your sales, profit, stock, customers and more, by typing or speaking, and it answers from the reports saved on your phone. It runs <strong>on your phone</strong>: once it is set up, it works without internet.</p><h5 class="faq-sub-heading">Setting it up (first time only)</h5><ol class="faq-step-list"><li>Open the <strong>Reports</strong> tab and tap <strong>Ask about your business</strong> at the bottom right.</li><li>Read <strong>Before you download</strong>. The assistant is a one-time download of about <strong>550 MB</strong>, so use Wi-Fi, and it needs about 0.9 GB of free space.</li><li>Tap <strong>Download (550 MB)</strong> and wait for <strong>Downloading the assistant</strong> to finish. You can leave the page: the download carries on while ShopKite is open, and if the app closes it continues from where it stopped (<strong>Continue download</strong>).</li></ol><p class="faq-text">On iPhones with Apple Intelligence, the assistant uses Apple’s built-in model, so there is nothing to download.</p><h5 class="faq-sub-heading">Asking a question</h5><ol class="faq-step-list"><li>Tap <strong>Ask about your business</strong> on the Reports tab.</li><li>Tap one of the questions under <strong>Try asking</strong> (for example “What sold best last month?” or “How does this month compare with last month?”), or type your own in <strong>Ask about your business</strong> and tap send.</li><li>To speak instead, tap the <strong>microphone</strong>, ask your question, and it is sent for you.</li><li>The answer appears in a few seconds. Close the chat with the <strong>×</strong> when you are done.</li></ol><h5 class="faq-sub-heading">Good to know</h5><ul class="faq-step-list"><li>Answers come from the reports saved on your phone, so open the Reports page with internet now and then to keep them up to date. Check important figures on the Reports page.</li><li>While it answers, it uses a lot of the phone’s memory and processing: the phone can get warm and the battery drains faster. It only runs while the chat is open.</li><li>Your questions and figures stay on your phone.</li><li>The assistant uses Google’s Gemma model, provided under the Gemma Terms of Use (ai.google.dev/gemma/terms).</li></ul><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#rep-assistant-phones" class="faq-related" data-faq-link="rep-assistant-phones">Why Don’t I See “Ask About Your Business”?</a></li><li><a href="#rep-assistant-remove" class="faq-related" data-faq-link="rep-assistant-remove">How To Remove The Reports Assistant</a></li><li><a href="#rep-what" class="faq-related" data-faq-link="rep-what">What Is The Business Report &amp; How To Read It</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="rep-assistant-remove" data-faq="rep-assistant-remove">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Remove The Reports Assistant</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="assistant-remove" role="region" aria-label="Walkthrough: Removing the assistant"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">The assistant takes about 550 MB on your phone. You can remove it any time to get the space back, and download it again later from the Reports page.</p><ol class="faq-step-list"><li>Open the <strong>Menu</strong>, open <strong>General</strong> and tap <strong>App Settings</strong>.</li><li>Find <strong>Ask about your business</strong>. It shows how much space the assistant takes. Tap <strong>Remove</strong>.</li><li>Under <strong>Remove the assistant?</strong>, tap <strong>Remove</strong>. You will see <strong>Assistant removed</strong> with the space freed.</li></ol><p class="faq-text">You can also remove it from the chat: tap the <strong>bin</strong> icon at the top, then <strong>Remove</strong>.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#rep-assistant" class="faq-related" data-faq-link="rep-assistant">How To Ask About Your Business (Reports Assistant)</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="rep-assistant-phones" data-faq="rep-assistant-phones">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">Why Don’t I See “Ask About Your Business”?</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <p class="faq-text">The assistant runs on your phone, and it needs a lot of memory to do that. So it is only offered on phones that can run it well:</p><ul class="faq-step-list"><li><strong>Android</strong> phones with <strong>8 GB</strong> of memory (RAM).</li><li><strong>iPhones</strong> with <strong>6 GB</strong> of memory, and iPhones with <strong>Apple Intelligence</strong> (which use Apple’s built-in model).</li></ul><p class="faq-text">On other phones the <strong>Ask about your business</strong> button doesn’t appear. Everything else on the Reports page works as normal.</p><p class="faq-text">If your phone qualifies but you still don’t see it, make sure you have the latest version of ShopKite and open the Reports page with internet once.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#rep-assistant" class="faq-related" data-faq-link="rep-assistant">How To Ask About Your Business (Reports Assistant)</a></li><li><a href="#extra-update" class="faq-related" data-faq-link="extra-update">How To Update The ShopKite Merchant App</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="rep-pdf" data-faq="rep-pdf">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Export A Report As A PDF</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="report-pdf" role="region" aria-label="Walkthrough: Exporting a report as a PDF"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">You can turn any report into a PDF to keep, print or send to your accountant, partner or bank. The PDF is made on your phone and lists everything in full, not just the top few.</p><ol class="faq-step-list"><li>Open the ShopKite Merchant app and tap <strong>Reports</strong> at the bottom of the Sales page.</li><li>Choose <strong>Daily</strong>, <strong>Monthly</strong> or <strong>Yearly</strong>, then pick the period you want.</li><li>Scroll to the bottom of the report and tap <strong>Export as PDF</strong>.</li><li>Wait a moment while it says <strong>Preparing PDF…</strong>, then choose where to send or save it (WhatsApp, email, Files and so on).</li></ol><div class="faq-callout-banner">If the period has not ended yet, the PDF says so at the top: “This period isn’t over yet: the figures can still change.”</div><p class="faq-text">If the PDF cannot be made, you will see “PDF not made”. Check that you are not out of storage space and try again.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#rep-what" class="faq-related" data-faq-link="rep-what">What Is The Business Report &amp; How To Read It</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="rep-old" data-faq="rep-old">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Unlock Reports From Previous Years</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="old-report" role="region" aria-label="Walkthrough: Unlocking a report from an earlier year"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Reports from this year and last year are free. Reports from before last year are paid for once, then stay open for everyone in the store.</p><ol class="faq-step-list"><li>Open <strong>Reports</strong>, tap <strong>Yearly</strong>, then tap the year. <strong>All Reports</strong> lists your years; older ones show <strong>Paid report</strong>.</li><li>Tap the year you want (for example 2023), then <strong>Unlock for ₦5,000.00</strong>.</li><li>On iPhone, confirm the App Store purchase with your Apple ID. On Android, pay on the Paystack page that opens; ShopKite checks the payment when you come back. If it isn’t confirmed yet, tap <strong>I’ve paid: check now</strong>.</li><li>You’ll see <strong>Report unlocked</strong>: the report is prepared and shows in a moment.</li></ol><p class="faq-text">The price depends on that period’s sales (0.03% of sales), from ₦5,000 up to ₦100,000.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#rep-what" class="faq-related" data-faq-link="rep-what">What Is The Business Report &amp; How To Read It</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="tax-add" data-faq="tax-add">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Add And Manage Taxes</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="add-tax" role="region" aria-label="Walkthrough: Adding and deleting a tax"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">If you charge VAT or another tax, you can add it once and apply it to your products, and it will show on your receipts.</p><h5 class="faq-sub-heading">How to add a tax</h5><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>General</strong>, tap <strong>Taxes</strong>, then <strong>Add Tax</strong>.</li><li>Choose the <strong>Tax type</strong>. ShopKite fills in its name and usual percentage. For <strong>Custom</strong>, type a <strong>Name (required)</strong>.</li><li>If you like, type a different <strong>Name on receipts (optional)</strong>, and check the <strong>Percentage</strong>, for example 7.5.</li><li>Choose whether it is <strong>Excluded from price</strong> (added on top of the price) or <strong>Included in price</strong> (already inside it).</li><li>Turn on <strong>Use in all my stores</strong> if every store should have this tax, then tap <strong>Add Tax</strong>.</li></ol><div class="faq-callout-banner">The type, the percentage and “added / included” cannot be changed after a tax is added. If you get one wrong, delete it and add it again.</div><h5 class="faq-sub-heading">How to delete a tax</h5><ol class="faq-step-list"><li>Open <strong>Taxes</strong> and tap the tax.</li><li>Tap <strong>Delete</strong>, enter <strong>Your PIN</strong> in “Delete VAT 7.5%?” and tap <strong>Delete</strong>.</li></ol><p class="faq-text">Past sales keep the tax they were made with. Products that used it as their default tax will have no tax afterwards. A tax added in another of your stores can only be deleted from that store.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#tax-collected" class="faq-related" data-faq-link="tax-collected">How To See The Tax You Collected</a></li><li><a href="#prod-tax" class="faq-related" data-faq-link="prod-tax">How To Add A Discount Or Tax To A Product</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="tax-collected" data-faq="tax-collected">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To See The Tax You Collected</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="tax-collected" role="region" aria-label="Walkthrough: Seeing the tax you collected"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">The <strong>Tax Collected</strong> card at the top of the Taxes page adds up the tax charged on your sales, so you know what to set aside.</p><ol class="faq-step-list"><li>Open <strong>Menu → General → Taxes</strong>.</li><li>At the top, tap <strong>Today</strong>, <strong>This Month</strong> or <strong>This Year</strong>.</li><li>The card shows the <strong>Total</strong>, with a line for each tax.</li></ol><div class="faq-callout-banner">It is worked out from sales saved on the server, with refunds already taken off. You need an internet connection to see it. If no tax was charged in that period, it says so.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#tax-add" class="faq-related" data-faq-link="tax-add">How To Add And Manage Taxes</a></li></ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="faq-category-section" id="printing">
            <h2 class="faq-category-header">
                <span class="faq-cat-icon">
                    <img src="{{ asset('img/faq/printing.jpg') }}" alt="Printing &amp; Receipts" width="34" height="34">
                </span>
                Printing &amp; Receipts
            </h2>
            <div class="faq-accordion-group">
                <div class="faq-accordion-card " id="print-which" data-faq="print-which">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">Which Printers Can I Use With ShopKite?</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <p class="faq-text">ShopKite can print a receipt in four ways. Use whichever matches the printer you own:</p><ul class="faq-step-list"><li><strong>Built-in printer</strong>: some devices (such as Sunmi) have a printer inside. Receipts print on it directly. No Bluetooth or Wi-Fi is needed. Just make sure it has paper.</li><li><strong>Bluetooth receipt printer</strong>: a small thermal printer paired with your phone.</li><li><strong>Wi-Fi receipt printer</strong>: a thermal printer on the same Wi-Fi network as your phone.</li><li><strong>Office or home printer (A4)</strong>: a normal laser or inkjet printer that supports AirPrint. The receipt prints as a plain page.</li></ul><div class="faq-callout-banner">On iPhone, only Bluetooth LE printers work over Bluetooth. If your printer is not found, it may need to be a Wi-Fi printer instead.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#print-bluetooth" class="faq-related" data-faq-link="print-bluetooth">How To Print A Receipt With A Bluetooth Printer</a></li><li><a href="#print-wifi" class="faq-related" data-faq-link="print-wifi">How To Print A Receipt With A Wi-Fi Printer</a></li><li><a href="#print-a4" class="faq-related" data-faq-link="print-a4">How To Print An A4 Receipt</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="print-bluetooth" data-faq="print-bluetooth">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Print A Receipt With A Bluetooth Printer</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="print" role="region" aria-label="Walkthrough: Printing on a Bluetooth printer"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Switch the printer on and keep it close to your phone.</li><li>After a sale, tap <strong>Print/Share receipt</strong> (or open a sale in <strong>Sales Record</strong> and tap <strong>Send/Print Receipt</strong>), then <strong>Print Receipt</strong>.</li><li>Make sure <strong>Bluetooth</strong> is selected at the top of the Print Receipt window.</li><li>Printer not listed? On Android, tap <strong>Pair a printer</strong>, pair it in your phone’s Bluetooth settings, come back and tap <strong>Rescan</strong>. On iPhone, switch it on and tap <strong>Rescan</strong> (only Bluetooth LE printers work on iPhone).</li><li>Tap your printer to select it (a tick appears). Choose the paper width (<strong>58mm</strong> or <strong>80mm</strong>) to match your roll, then tap <strong>Print Receipt</strong>.</li></ol><p class="faq-text">Right after a sale you’ll see <strong>Print successful</strong> (<strong>Close/Continue</strong> or <strong>Print again</strong>). From Sales Record, the window stays open with “Receipt sent to the printer.”</p><h5 class="faq-sub-heading">Naming your printer</h5><p class="faq-text">If you have more than one printer, tap <strong>Edit name</strong> on the selected printer (or press and hold it), type a name such as “Front counter” in <strong>Printer name</strong> and tap <strong>Save</strong>.</p><h5 class="faq-sub-heading">If nothing is found</h5><ul class="faq-step-list"><li><strong>Bluetooth is off</strong>: tap <strong>Open Bluetooth settings</strong>, turn it on, then come back (the list updates by itself) or tap <strong>Try again</strong>.</li><li><strong>ShopKite needs Bluetooth permission</strong>: tap <strong>Open app settings</strong>, allow <strong>Nearby devices</strong>, then <strong>Try again</strong>.</li></ul><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#print-which" class="faq-related" data-faq-link="print-which">Which Printers Can I Use With ShopKite?</a></li><li><a href="#print-settings" class="faq-related" data-faq-link="print-settings">How To Manage Your Receipt Printers</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="print-wifi" data-faq="print-wifi">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Print A Receipt With A Wi-Fi Printer</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="print-wifi" role="region" aria-label="Walkthrough: Printing on a Wi-Fi printer"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Make sure the printer is on the same Wi-Fi as your phone.</li><li>Open the <strong>Print Receipt</strong> window (after a sale, or <strong>Send/Print Receipt</strong> on a sale in Sales Record) and tap <strong>Wi-Fi / Network</strong>.</li><li>Tap <strong>Scan for printers</strong>. Printers found appear under <strong>Found on this network</strong>: tap <strong>Add</strong> next to yours.</li><li>None found? Tap <strong>Add by address</strong>, enter a <strong>Printer name (optional)</strong> and the <strong>Printer address (IP)</strong>, keep <strong>Port</strong> 9100, and tap <strong>Save printer</strong>.</li><li>Your printer is saved under <strong>Receipt printers</strong> and selected. Choose <strong>58mm</strong>, <strong>80mm</strong> or <strong>A4</strong> and tap <strong>Print Receipt</strong>.</li></ol><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#print-a4" class="faq-related" data-faq-link="print-a4">How To Print An A4 Receipt</a></li><li><a href="#print-settings" class="faq-related" data-faq-link="print-settings">How To Manage Your Receipt Printers</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="print-a4" data-faq="print-a4">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Print An A4 Receipt</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="print-a4" role="region" aria-label="Walkthrough: Printing an A4 receipt"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">A4 prints the full-page receipt (the same page as Share Receipt), for office printers.</p><ol class="faq-step-list"><li>Open the <strong>Print Receipt</strong> window and tap <strong>Wi-Fi / Network</strong>.</li><li>Select your office printer under <strong>Receipt printers</strong> (add it first if it isn’t there: see <strong>How To Print A Receipt With A Wi-Fi Printer</strong>).</li><li>Tap <strong>A4</strong>, then <strong>Print Receipt</strong>. On iPhone it prints straight away; on Android the print screen opens: pick the printer there.</li></ol><h5 class="faq-sub-heading">Other ways to print</h5><p class="faq-text">Open <strong>Other ways to print (AirPrint / office printers)</strong> and tap <strong>Choose printer and print</strong>. On iPhone and iPad you can also use <strong>Or print to an address</strong>: type the printer’s address and tap <strong>Print</strong>.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#print-wifi" class="faq-related" data-faq-link="print-wifi">How To Print A Receipt With A Wi-Fi Printer</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="print-settings" data-faq="print-settings">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Manage Your Receipt Printers</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="printers" role="region" aria-label="Walkthrough: Managing your receipt printers"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Open the <strong>Menu</strong>, open <strong>General</strong>, tap <strong>App Settings</strong>, then <strong>Receipt printers</strong>.</li><li>You’ll see your saved printers and their status: <strong>Paired</strong>, <strong>Nearby</strong> or <strong>Not found</strong> (Bluetooth), <strong>Online</strong>, <strong>Offline</strong> or <strong>Out of paper</strong> (Wi-Fi), or <strong>Ready</strong> (built-in). Tap the refresh button to check again.</li><li>To add one, tap <strong>Add printer</strong> and choose <strong>Bluetooth printer</strong> or <strong>Wi-Fi printer</strong>. Pick a Bluetooth printer from the list and name it (<strong>Save</strong>); add a Wi-Fi printer with <strong>Scan this network</strong>, or a name, address and port, then <strong>Add printer</strong>.</li><li>To remove one, tap the bin beside it and tap <strong>Delete</strong>.</li></ol><p class="faq-text"><strong>This device’s printer</strong> appears only on phones with a built-in printer. The paper width is remembered from your last print.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#print-bluetooth" class="faq-related" data-faq-link="print-bluetooth">How To Print A Receipt With A Bluetooth Printer</a></li><li><a href="#print-wifi" class="faq-related" data-faq-link="print-wifi">How To Print A Receipt With A Wi-Fi Printer</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="print-troubleshoot" data-faq="print-troubleshoot">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">My Receipt Did Not Print: What Should I Check?</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="print-help" role="region" aria-label="Walkthrough: When a receipt doesn’t print"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ul class="faq-step-list"><li><strong>Bluetooth is off</strong>: tap <strong>Open Bluetooth settings</strong>, turn it on and come back (the list updates by itself), or tap <strong>Try again</strong>.</li><li><strong>ShopKite needs Bluetooth permission</strong>: tap <strong>Open app settings</strong>, allow it, then <strong>Try again</strong>.</li><li><strong>Printer is out of paper</strong>: put in a new roll and tap <strong>Print again</strong>.</li><li><strong>Receipt not printed</strong>: check the printer is on and close by (or on the same Wi-Fi), then tap <strong>Print again</strong>.</li><li>Printing from Sales Record? Errors show as red text in the Print Receipt window: fix the problem and tap <strong>Print Receipt</strong> again.</li><li>Still stuck? Check the paper width matches your roll, restart the printer, and see <strong>Which Printers Can I Use With ShopKite?</strong></li></ul><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#print-which" class="faq-related" data-faq-link="print-which">Which Printers Can I Use With ShopKite?</a></li><li><a href="#print-bluetooth" class="faq-related" data-faq-link="print-bluetooth">How To Print A Receipt With A Bluetooth Printer</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="receipt-details" data-faq="receipt-details">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Change What Appears On My Receipts</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="receipt-info" role="region" aria-label="Walkthrough: Changing what your receipts show"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Open the <strong>Menu</strong>, open <strong>General</strong>, tap <strong>App Settings</strong>, then <strong>Receipt info</strong>.</li><li>Choose the <strong>Store</strong>, then fill in what you want: <strong>Receipt top</strong>, <strong>Tax number</strong> and <strong>Receipt bottom</strong> (notes shown above “Powered by ShopKite.com.ng”, one line per row).</li><li>Tap <strong>Preview</strong> to see a sample receipt in <strong>58 mm</strong>, <strong>80 mm</strong> or <strong>A4</strong>.</li><li>Tap <strong>Save</strong>. You’ll see <strong>Saved</strong>: “The receipt details of Mega Stores are saved.”</li></ol><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#print-settings" class="faq-related" data-faq-link="print-settings">How To Manage Your Receipt Printers</a></li><li><a href="#sale-receipt" class="faq-related" data-faq-link="sale-receipt">How To Print Receipts After A Sale</a></li></ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="faq-category-section" id="general">
            <h2 class="faq-category-header">
                <span class="faq-cat-icon">
                    <img src="{{ asset('img/faq/general-settings.jpg') }}" alt="General Settings & Data" width="34" height="34">
                </span>
                General Settings & Data
            </h2>
            <div class="faq-accordion-group">
                <div class="faq-accordion-card " id="gen-notif" data-faq="gen-notif">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Check Notifications</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="notifications" role="region" aria-label="Walkthrough: Checking notifications"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Notifications show what has happened in your store: sales, refunds, product changes, new customers, supplies and more, with who did it.</p><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Tap the round <strong>bell</strong> button at the top of the menu (beside Renew Subscription; a badge shows how many are unread), or open <strong>General → Notifications</strong>.</li><li>You see the last 30 days. To choose other dates, tap <strong>Select Duration</strong>, tap the first day, then the last day, and tap <strong>Show</strong>.</li><li>Entries with an arrow open the sale, product or record they are about: tap one to see it.</li></ol><div class="faq-callout-banner">Staff only see notifications if their permissions allow it. Ask the store owner if yours are empty.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#gen-date" class="faq-related" data-faq-link="gen-date">How Do I Pick A Date Or Time Period?</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="gen-export" data-faq="gen-export">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Export My Store Records</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="export" role="region" aria-label="Walkthrough: Exporting your records"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Export your records as a file, sent to your email, for your accountant or your own files.</p><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>General</strong>, tap <strong>Export Records</strong>.</li><li>Choose what to export: <strong>Products</strong>, <strong>Low stock</strong>, <strong>Out of stock</strong>, products expiring in <strong>7</strong>, <strong>30</strong>, <strong>60</strong> or <strong>90 days</strong>, <strong>Expired products</strong>, <strong>Sale Records</strong>, <strong>Supply</strong>, <strong>Suppliers</strong>, <strong>Customers</strong> or <strong>Expenses</strong>.</li><li>Choose the period: <strong>Last 7 days</strong>, <strong>Last 30 days</strong>, <strong>Last 90 days</strong> or a <strong>Custom Period</strong> (tap <strong>From:</strong> and <strong>To:</strong>, up to 90 days). <strong>All Time</strong> is offered for products, customers and suppliers.</li><li>Tap <strong>Proceed</strong>. Under <strong>Confirm Record Export</strong> you’ll see the email it goes to: enter your PIN and tap <strong>Confirm Export</strong>.</li></ol><p class="faq-text">You will see <strong>Export on its way to your email</strong>. Add an email to your profile first if you haven’t.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#gen-profile" class="faq-related" data-faq-link="gen-profile">How To Edit Your Profile Or Change Your PIN</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="gen-reset-store" data-faq="gen-reset-store">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Reset Quantities Of All Products To Zero</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="reset-all" role="region" aria-label="Walkthrough: Resetting all quantities to zero"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">This sets the quantity of <strong>every</strong> product in a store to zero, for example before a full stock count.</p><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>General</strong>, tap <strong>Reset Quantity</strong>.</li><li>Choose the store under <strong>Select Store/Warehouse</strong> and tap <strong>Reset Quantity</strong>.</li><li>Read the warning (<strong>Reset Quantity to Zero (0)</strong>: this action is irreversible).</li><li>Type a reason (for example “Stock take”) and enter your PIN. <strong>Confirm Reset</strong> turns on once both are filled in: tap it. You will see <strong>Quantity Reset Successfully</strong>.</li></ol><div class="faq-callout-banner">To change just one product, see <strong>How To Reduce Or Reset A Product’s Quantity</strong>.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#prod-reset-qty" class="faq-related" data-faq-link="prod-reset-qty">How To Reduce Or Reset A Product’s Quantity</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="gen-payment" data-faq="gen-payment">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Add Or Delete Payment Methods</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="payment-method" role="region" aria-label="Walkthrough: Adding or deleting a payment method"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Payment methods are the ways customers can pay you, such as Cash or a bank transfer to one of your accounts. They appear when you take payment for a sale.</p><h5 class="faq-sub-heading">How to add a payment method</h5><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>General</strong>, tap <strong>Payment Methods</strong>, then <strong>Add Payment Method</strong>.</li><li>Choose the type of payment method, for example <strong>Bank Transfer</strong>.</li><li>If it is a bank payment, choose the bank under <strong>Select Bank</strong> (banks are listed by short name, such as GTB, Moniepoint or Opay).</li><li>Tick the store(s) to add it to.</li><li>Add a <strong>Label</strong> if you like. If you already have the same bank, a label is required so you can tell them apart, for example “Savings” or “Shop 2”.</li><li>Save it. You will see <strong>Payment Method Added Successfully</strong>, with <strong>View List of Payment Methods</strong> and <strong>Add another Payment Method</strong>.</li></ol><h5 class="faq-sub-heading">How to delete a payment method</h5><ol class="faq-step-list"><li>Open <strong>Payment Methods</strong> and tap the payment method.</li><li>Tap <strong>Delete this Payment Method</strong>, enter your PIN and tap <strong>Confirm Delete</strong>. You will see <strong>Payment Method Deleted Successfully</strong>.</li></ol><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sale-make" class="faq-related" data-faq-link="sale-make">How To Make A Sale (Scanning &amp; Searching)</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="gen-settings" data-faq="gen-settings">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">What Can I Change In App Settings?</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="settings" role="region" aria-label="Walkthrough: A tour of App Settings"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Open the <strong>Menu</strong>, open <strong>General</strong> and tap <strong>App Settings</strong>. Here is what you will find:</p><ul class="faq-step-list"><li><strong>Light mode / Dark mode</strong>: switch the look of the app.</li><li><strong>Pending sales reminder</strong>: how often ShopKite reminds you about sales waiting to be sent: every 1, 3, 5 or 10 minutes. Tap <strong>Save</strong> after changing it.</li><li><strong>Receipt info</strong> and <strong>Receipt printers</strong>: see <strong>How To Change What Appears On My Receipts</strong> and <strong>How To Manage Your Receipt Printers</strong>.</li><li><strong>App sounds</strong>: turn the app’s sounds on or off, all at once or one by one. Your phone’s silent switch also mutes them.</li><li><strong>Share usage statistics</strong>: helps improve ShopKite. No names, phone numbers or amounts are sent.</li><li><strong>Delete account</strong>: permanently deletes your ShopKite account.</li></ul><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#gen-delete-account" class="faq-related" data-faq-link="gen-delete-account">How To Delete My ShopKite Account</a></li><li><a href="#receipt-details" class="faq-related" data-faq-link="receipt-details">How To Change What Appears On My Receipts</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="gen-profile" data-faq="gen-profile">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Edit Your Profile Or Change Your PIN</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="edit-profile" role="region" aria-label="Walkthrough: Editing your profile"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><h5 class="faq-sub-heading">How to edit your profile</h5><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Tap <strong>View Profile</strong> near the top of the menu, then <strong>Edit Profile</strong>.</li><li>Change your <strong>First Name</strong>, <strong>Last Name</strong>, <strong>Phone Number</strong> or <strong>Email</strong>, and tap <strong>Update Profile</strong>.</li><li>If you changed your phone number, choose how to get the code under <strong>Verify your new number</strong>, enter it and tap <strong>Yes, continue</strong>.</li><li>You’ll see <strong>Profile Updated Successfully</strong>.</li></ol><h5 class="faq-sub-heading">Changing your PIN</h5><p class="faq-text">To set a new PIN, use <strong>Forgot your PIN?</strong> on the sign-in page: ShopKite sends a code to your phone number and you choose a new PIN. See <strong>How To Reset Your PIN</strong>.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#extra-pin" class="faq-related" data-faq-link="extra-pin">How To Reset Your PIN</a></li><li><a href="#gen-signout" class="faq-related" data-faq-link="gen-signout">How To Sign Out Or Switch Staff</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="gen-signout" data-faq="gen-signout">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Sign Out Or Switch Staff</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="sign-out" role="region" aria-label="Walkthrough: Signing out or switching staff"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Scroll to the bottom and tap <strong>Sign Out</strong>.</li><li>Tap <strong>Sign Out</strong> to sign out, or <strong>Switch Staff/Profile</strong> to let another staff member sign in on this phone with their own number and PIN.</li></ol><p class="faq-text">If there are unfinished or paused sales, ShopKite tells you first: tap <strong>Complete sales</strong> to finish them, or <strong>Discard and sign out</strong>. Sales that haven’t reached ShopKite yet (<strong>Unsaved sales</strong>) can’t be discarded: tap <strong>Complete sales</strong> to send them first.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#store-switch" class="faq-related" data-faq-link="store-switch">How To Switch Between Stores</a></li><li><a href="#sale-pending" class="faq-related" data-faq-link="sale-pending">How To Check For Pending Sales On A Device</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="gen-delete-account" data-faq="gen-delete-account">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Delete My ShopKite Account</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="delete-account" role="region" aria-label="Walkthrough: Deleting your account"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">You can permanently delete your account from inside the app.</p><ol class="faq-step-list"><li>Open the <strong>Menu</strong>, open <strong>General</strong> and tap <strong>App Settings</strong>.</li><li>Scroll to the bottom and tap <strong>Delete account</strong>.</li><li>Read the warning and tap <strong>Continue</strong>, then enter your <strong>PIN</strong>.</li><li>Under <strong>Confirm it is you</strong>, choose how to get the code, enter it and tap <strong>Delete account</strong>. You’ll see <strong>Account deleted</strong>.</li></ol><div class="faq-callout-banner"><strong>This cannot be undone.</strong> If your account owns stores, deleting it also deletes those stores, everything in them (products, sales, customers, suppliers and other records) and every staff account under them. If you only work in other people’s stores, you simply lose your access: the stores and their records stay with their owners.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#gen-settings" class="faq-related" data-faq-link="gen-settings">What Can I Change In App Settings?</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="gen-date" data-faq="gen-date">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How Do I Pick A Date Or Time Period?</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="pick-date" role="region" aria-label="Walkthrough: Picking a date or a period"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ul class="faq-step-list"><li><strong>Choosing a period</strong> (for example <strong>Select Date Duration</strong> or <strong>Select Duration</strong>): a calendar opens. Tap the first day, then the last day, and tap <strong>Save</strong> (on Notifications, <strong>Show</strong>).</li><li><strong>Choosing one date</strong> (for example <strong>Pick date</strong>, a <strong>Custom Period</strong>’s From: and To:, or a specific day in Sales Record): tap the day and tap <strong>OK</strong>. Tap the ✎ pencil to type the date instead.</li><li><strong>Reports</strong> don’t use a calendar: tap the date to open the <strong>All Reports</strong> list, or use the arrows beside it.</li></ul><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sale-records" class="faq-related" data-faq-link="sale-records">How To Find A Sale In Sales Record</a></li><li><a href="#gen-notif" class="faq-related" data-faq-link="gen-notif">How To Check Notifications</a></li></ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Category: Extras & App Info -->
        <section class="faq-category-section" id="extras">
            <h2 class="faq-category-header">
                <span class="faq-cat-icon">
                    <img src="{{ asset('img/faq/extras-app.jpg') }}" alt="Extras & App Info" width="34" height="34">
                </span>
                Extras & App Info
            </h2>
            <div class="faq-accordion-group">
                <div class="faq-accordion-card " id="extra-devices" data-faq="extra-devices">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">Can I Use The ShopKite App On Multiple Devices?</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <p class="faq-text">Yes. ShopKite works on Android phones and tablets, iPhones and iPads. Sign in with your number and PIN on each device and your records are shared between them.</p><p class="faq-text">Each staff member can sign in on their own phone, or several can share one phone using <strong>Switch Staff/Profile</strong>.</p><h5 class="faq-sub-heading">Devices that work with ShopKite</h5><ul class="faq-step-list"><li><strong>Receipt printers</strong>: Bluetooth and Wi-Fi receipt printers (58mm and 80mm paper), and A4 printers. See <strong>Which Printers Can I Use With ShopKite?</strong></li><li><strong>Barcode scanners</strong>: USB and Bluetooth scanners. See <strong>How To Use A Barcode Scanner Device</strong>.</li><li><strong>Customer display</strong>: on a Sunmi D3 Mini, the customer-facing display shows the total of the sale as you ring it up.</li></ul><p class="faq-text">See the devices ShopKite offers in our online store. <a href="https://shopkite.com.ng/pay" target="_blank" rel="noopener noreferrer">Visit store</a></p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#print-which" class="faq-related" data-faq-link="print-which">Which Printers Can I Use With ShopKite?</a></li><li><a href="#extra-scanner" class="faq-related" data-faq-link="extra-scanner">How To Use A Barcode Scanner Device</a></li><li><a href="#gen-signout" class="faq-related" data-faq-link="gen-signout">How To Sign Out Or Switch Staff</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="extra-scanner" data-faq="extra-scanner">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Use A Barcode Scanner Device</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="scanner" role="region" aria-label="Walkthrough: Using a barcode scanner device"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Besides your phone’s camera, you can scan with a USB or Bluetooth barcode scanner. ShopKite treats it like a keyboard, so there is nothing to set up in the app.</p><ol class="faq-step-list"><li>Connect the scanner: plug a USB scanner into your phone or tablet (you may need an OTG adapter), or pair a Bluetooth scanner in your device’s Bluetooth settings.</li><li>On the Sales page the scan card shows <strong>Scanner detected</strong> (“Scan items to add them to the sale”). Android notices the scanner straight away; on iPhone it shows after your first scan.</li><li>Scan a product: it is added to the sale and the sales list opens. Keep scanning to add more, then tap <strong>Continue</strong>.</li></ol><p class="faq-text">An unknown barcode shows <strong>Product not found</strong>, with <strong>Add product to store</strong>. On <strong>Add or Search Product</strong>, a scan opens <strong>Add Product</strong> with that barcode, and on the supply pages it adds the product to the supply.</p><div class="faq-callout-banner">If nothing happens when you scan, check that the scanner is in keyboard (HID) mode and is paired or plugged in.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sale-make" class="faq-related" data-faq-link="sale-make">How To Make A Sale (Scanning &amp; Searching)</a></li><li><a href="#extra-devices" class="faq-related" data-faq-link="extra-devices">Can I Use The ShopKite App On Multiple Devices?</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="extra-update" data-faq="extra-update">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Update The ShopKite Merchant App</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <p class="faq-text">To update the ShopKite Merchant app, follow these steps:</p><h5 class="faq-sub-heading">On iPhone and iPad</h5><ol class="faq-step-list"><li>Open the <strong>App Store</strong>.</li><li>Tap your profile picture at the top.</li><li>Scroll to see pending updates, find <strong>ShopKite Merchant</strong> and tap <strong>Update</strong>.</li></ol><h5 class="faq-sub-heading">On Android</h5><ol class="faq-step-list"><li>Open the <strong>Google Play Store</strong>.</li><li>Tap your profile picture at the top right, then <strong>Manage apps &amp; device</strong>.</li><li>Under <strong>Updates available</strong>, find <strong>ShopKite Merchant</strong> and tap <strong>Update</strong>.</li></ol><p class="faq-text">You can also turn on automatic updates so you always have the latest version.</p><div class="faq-callout-banner">When an important update is ready, ShopKite shows an <strong>Update required</strong> message with an <strong>Update now</strong> button.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#update-v5" class="faq-related" data-faq-link="update-v5">Updating From An Older Version (v4) To Version 5</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="extra-pin" data-faq="extra-pin">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How To Reset Your PIN</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="reset-pin" role="region" aria-label="Walkthrough: Resetting your PIN"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">If you have forgotten your PIN, you can set a new one using a code sent to your phone number.</p><ol class="faq-step-list"><li>On the sign-in page, tap <strong>Forgot your PIN?</strong>.</li><li>Choose your country code and enter your <strong>phone number</strong>.</li><li>Under <strong>Send the code by</strong>, choose <strong>WhatsApp</strong>, <strong>SMS</strong> or <strong>Phone call</strong>, then tap <strong>Send code</strong>.</li><li>Enter the <strong>code</strong> you receive, then type your <strong>new 4-digit PIN</strong> and confirm it. Easy PINs such as 1234 or 0000 are not allowed.</li><li>Tap <strong>Continue</strong>. You’ll see <strong>PIN changed</strong>.</li><li>Tap <strong>Sign in</strong>. Your number is already filled in on <strong>Login</strong>, so just enter your new PIN.</li></ol><p class="faq-text">For your safety, a new PIN signs you out on every device. If no code arrives, wait for the timer and tap <strong>Resend code</strong>, or tap <strong>I did not get the code</strong> for help.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#code-not-received" class="faq-related" data-faq-link="code-not-received">I Did Not Get My Verification Code</a></li><li><a href="#gs-signin" class="faq-related" data-faq-link="gs-signin">How To Sign In</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="extra-insights" data-faq="extra-insights">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">Where Is ShopKite Insights? (Now Reports)</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <p class="faq-text">Insights is now called <strong>Reports</strong>. Tap <strong>Reports</strong> at the bottom of the Sales page to see your Business Report: sales and profit, retail and wholesale, payment methods, top products, top sales agents, customers, expenses and supplies, for any day, month or year.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#rep-what" class="faq-related" data-faq-link="rep-what">What Is The Business Report &amp; How To Read It</a></li><li><a href="#rep-pdf" class="faq-related" data-faq-link="rep-pdf">How To Export A Report As A PDF</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="update-v5" data-faq="update-v5">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">Updating From An Older Version (v4) To Version 5</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="update-v5" role="region" aria-label="Walkthrough: Updating from the old app"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Version 5 is a big update. When you open it for the first time, ShopKite moves your phone to the new version for you. <strong>Your records are kept.</strong></p><ol class="faq-step-list"><li>Update the app from the App Store or Google Play and open it.</li><li>You’ll see <strong>Updating ShopKite</strong>: please wait while this phone is moved to the new version. ShopKite registers this device.</li><li>If the old app has sales it never sent, it shows <strong>Unsent sales found</strong>. Tap <strong>Send sales</strong>. (Or tap <strong>Discard sales</strong>, then <strong>Yes, discard and continue</strong>, or <strong>Go back</strong>.)</li><li>If sending fails, check your connection and tap <strong>Try sending again</strong>.</li><li>When it’s done you’ll see <strong>Welcome to ShopKite Merchant v5.0.0</strong>. Sign in as usual.</li></ol><div class="faq-callout-banner">Discarded sales are <strong>not</strong> sent and won’t show in your sales records. This can’t be undone.</div><h5 class="faq-sub-heading">What is new in version 5</h5><ul class="faq-step-list"><li>A phone number check by <strong>WhatsApp, SMS or a phone call</strong>, and stronger PINs.</li><li>The <strong>Business Report</strong>, <strong>Taxes</strong> and <strong>PDF</strong> export.</li><li><strong>Wholesale</strong> selling in packs, <strong>unit discounts</strong> and product <strong>manufacturers</strong>.</li><li>More ways to <strong>print</strong>: built-in, Bluetooth, Wi-Fi and A4.</li><li><strong>Transfer ownership</strong>, <strong>renew all stores</strong> in one payment and <strong>Pending Sales</strong>.</li></ul><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#extra-update" class="faq-related" data-faq-link="extra-update">How To Update The ShopKite Merchant App</a></li><li><a href="#gs-verify" class="faq-related" data-faq-link="gs-verify">How To Verify Your Phone Number</a></li></ul>
                        </div>
                    </div>
                </div>
                <div class="faq-accordion-card " id="extra-support" data-faq="extra-support">
                    <div class="faq-accordion-header">
                        <h3 class="faq-accordion-title">How Do I Contact ShopKite Support?</h3>
                        <span class="faq-chevron">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                    <div class="faq-accordion-body">
                        <div class="faq-accordion-content">
                            <div class="faq-demo" data-demo="support" role="region" aria-label="Walkthrough: Getting help from ShopKite"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">We are happy to help. You can reach us in the app or outside it:</p><ul class="faq-step-list"><li><strong>In the app</strong>: open the <strong>Menu</strong>, open <strong>Customer Support</strong> and tap <strong>Chat with us</strong>, then tap the <strong>Chat with us</strong> button to open WhatsApp with our team.</li><li><strong>WhatsApp</strong>: +234 906 2000 393</li><li><strong>Email</strong>: hello@shopkite.com.ng</li><li><strong>Phone</strong>: 09062000393</li></ul><p class="faq-text">If something goes wrong on our side, the error message has a <strong>Chat with us</strong> button. It opens WhatsApp with what happened already written out (the error, your store and device), so our team can look into it faster.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#extra-update" class="faq-related" data-faq-link="extra-update">How To Update The ShopKite Merchant App</a></li></ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Support Callout Box -->
        <div class="faq-support-box">
            <h3 class="faq-support-title">Still have questions or need personalized help?</h3>
            <p class="faq-support-desc">Our dedicated ShopKite support team is available Mondays to Fridays, 9AM - 5PM, Saturdays 10AM - 2PM to guide you through setup, device pairing, or account questions.</p>
            <a href="#" class="faq-support-btn" onclick="openPopupSupport(); return false;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                Get Help From A Human
            </a>
            <a href="{{ route('support') }}" class="faq-support-link">Visit the Support page</a>
        </div>
    </section>
</main>
@endsection

@push('scripts')
<script src="{{ asset('js/faq-demos.js') }}?v={{ filemtime(public_path('js/faq-demos.js')) }}"></script>
<script src="{{ asset('js/faq-demos/people.js') }}?v={{ filemtime(public_path('js/faq-demos/people.js')) }}"></script>
<script src="{{ asset('js/faq-demos/print.js') }}?v={{ filemtime(public_path('js/faq-demos/print.js')) }}"></script>
<script src="{{ asset('js/faq-demos/products.js') }}?v={{ filemtime(public_path('js/faq-demos/products.js')) }}"></script>
<script src="{{ asset('js/faq-demos/reports.js') }}?v={{ filemtime(public_path('js/faq-demos/reports.js')) }}"></script>
<script src="{{ asset('js/faq-demos/sales.js') }}?v={{ filemtime(public_path('js/faq-demos/sales.js')) }}"></script>
<script src="{{ asset('js/faq-demos/sales2.js') }}?v={{ filemtime(public_path('js/faq-demos/sales2.js')) }}"></script>
<script src="{{ asset('js/faq-demos/start.js') }}?v={{ filemtime(public_path('js/faq-demos/start.js')) }}"></script>
<script src="{{ asset('js/faq-demos/stores.js') }}?v={{ filemtime(public_path('js/faq-demos/stores.js')) }}"></script>
<script src="{{ asset('js/faq-demos/supply.js') }}?v={{ filemtime(public_path('js/faq-demos/supply.js')) }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const sidebar          = document.getElementById('faqSidebar');
        const sidebarToggle    = document.getElementById('faqSidebarToggle');
        const mobileDrawerBtn  = document.getElementById('faqMobileDrawerBtn');
        const sidebarOverlay   = document.getElementById('faqSidebarOverlay');
        const treeHeaders      = document.querySelectorAll('.faq-tree-header');
        const subItems         = document.querySelectorAll('.faq-tree-subitem');
        const accordionHeaders = document.querySelectorAll('.faq-accordion-header');
        const categorySections = document.querySelectorAll('.faq-category-section');

        // ── 1. Helper: Open only one category group in the sidebar ─────
        function openCategoryGroupOnly(catId) {
            document.querySelectorAll('.faq-tree-group').forEach(g => {
                if (g.getAttribute('data-category') === catId) {
                    g.classList.add('open');
                } else {
                    g.classList.remove('open');
                }
            });
            document.querySelectorAll('.faq-category-tag').forEach(t => {
                if (t.getAttribute('data-category') === catId) {
                    t.classList.add('active');
                } else {
                    t.classList.remove('active');
                }
            });
        }

        // ── 2. Helper: Set active sub-item highlight ───────────────────
        function setActiveSubItem(faqId) {
            subItems.forEach(item => {
                if (faqId && item.getAttribute('data-faq') === faqId) {
                    item.classList.add('sub-active');
                } else {
                    item.classList.remove('sub-active');
                }
            });
        }

        // ── 3. Helper: Smooth scroll to element header without glitch ──
        let isProgrammaticScroll = false;
        let programmaticScrollTimer = null;

        function scrollToTarget(element) {
            if (!element) return;

            // Lock intersection observer during programmatic scroll
            isProgrammaticScroll = true;
            clearTimeout(programmaticScrollTimer);
            programmaticScrollTimer = setTimeout(() => {
                isProgrammaticScroll = false;
            }, 800);

            const isMob = isMobile();
            const headerOffset = isMob ? 205 : 166;
            const headerEl = element.querySelector('.faq-accordion-header') || element;
            const rect = headerEl.getBoundingClientRect();
            const targetY = rect.top + window.pageYOffset - headerOffset;

            window.scrollTo({
                top: Math.max(0, targetY),
                behavior: 'smooth'
            });
        }

        // ── 4. Sidebar Collapse/Expand Toggle & Mobile Drawer ──────────
        function isMobile() {
            return window.innerWidth <= 900;
        }

        function openMobileDrawer() {
            if (sidebar) {
                sidebar.classList.add('open-mobile');
                sidebar.classList.add('mobile-open');
            }
            if (sidebarOverlay) sidebarOverlay.classList.add('active');
            document.body.classList.add('faq-drawer-open');
            document.body.style.overflow = 'hidden';
        }

        function closeMobileDrawer() {
            if (sidebar) {
                sidebar.classList.remove('open-mobile');
                sidebar.classList.remove('mobile-open');
            }
            if (sidebarOverlay) sidebarOverlay.classList.remove('active');
            document.body.classList.remove('faq-drawer-open');
            document.body.style.overflow = '';
        }

        // ── Category Tags Click -> Smooth Scroll ───────────────────────
        const categoryTags = document.querySelectorAll('.faq-category-tag');
        categoryTags.forEach(tag => {
            tag.addEventListener('click', (e) => {
                e.preventDefault();
                const catId = tag.getAttribute('data-category');
                const targetSection = document.getElementById(catId);
                if (targetSection) {
                    categoryTags.forEach(t => t.classList.remove('active'));
                    tag.classList.add('active');
                    openCategoryGroupOnly(catId);
                    scrollToTarget(targetSection);
                }
            });
        });

        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', () => {
                if (isMobile()) {
                    closeMobileDrawer();
                } else {
                    sidebar.classList.toggle('collapsed');
                }
            });
        }

        if (mobileDrawerBtn) {
            mobileDrawerBtn.addEventListener('click', () => {
                openMobileDrawer();
            });
        }

        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', () => {
                closeMobileDrawer();
            });
        }

        // ── 5. Sidebar Tree Parent Accordion ───────────────────────────
        treeHeaders.forEach(header => {
            header.addEventListener('click', () => {
                const group = header.closest('.faq-tree-group');
                if (group) {
                    if (sidebar && sidebar.classList.contains('collapsed') && !isMobile()) {
                        sidebar.classList.remove('collapsed');
                    }
                    const isOpen = group.classList.contains('open');
                    const catId = group.getAttribute('data-category');
                    if (isOpen) {
                        group.classList.remove('open');
                    } else {
                        openCategoryGroupOnly(catId);
                    }
                }
            });
        });

        // ── 6. Sub-Item Click -> Smooth Scroll & Expand Content Card ───
        subItems.forEach(subItem => {
            subItem.addEventListener('click', (e) => {
                e.preventDefault();
                const targetFaqId = subItem.getAttribute('data-faq');
                const targetCard  = document.getElementById(targetFaqId);

                if (targetCard) {
                    // Highlight sub-item
                    setActiveSubItem(targetFaqId);

                    // Ensure parent tree group is open
                    const parentGroup = subItem.closest('.faq-tree-group');
                    if (parentGroup) {
                        const catId = parentGroup.getAttribute('data-category');
                        openCategoryGroupOnly(catId);
                    }

                    // Open target card
                    targetCard.classList.add('open');

                    // Close mobile drawer on item selection
                    if (isMobile()) {
                        closeMobileDrawer();
                    }

                    // Scroll smoothly and accurately to target card
                    scrollToTarget(targetCard);
                }
            });
        });

        // ── 7. Main Content Accordion Cards Toggle ─────────────────────
        accordionHeaders.forEach(header => {
            header.addEventListener('click', () => {
                const card = header.closest('.faq-accordion-card');
                const isOpen = card.classList.contains('open');

                // Toggle card
                card.classList.toggle('open');

                const section = card.closest('.faq-category-section');
                const catId   = section ? section.getAttribute('id') : null;
                const faqId   = card.getAttribute('data-faq');

                if (!isOpen) {
                    // Card was EXPANDED
                    setActiveSubItem(faqId);
                    if (catId) {
                        openCategoryGroupOnly(catId);
                    }
                } else {
                    // Card was COLLAPSED
                    setActiveSubItem(null);
                    if (section) {
                        const anyOpen = section.querySelector('.faq-accordion-card.open');
                        if (!anyOpen && catId) {
                            const group = document.querySelector(`.faq-tree-group[data-category="${catId}"]`);
                            if (group) group.classList.remove('open');
                        }
                    }
                }
            });
        });

        // ── 8. Scroll observer: auto-expand ONLY active category section 
        const observerOptions = {
            root: null,
            rootMargin: '-20% 0px -60% 0px',
            threshold: 0
        };

        const catObserver = new IntersectionObserver((entries) => {
            if (isProgrammaticScroll) return;
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const catId = entry.target.getAttribute('id');
                    openCategoryGroupOnly(catId);
                }
            });
        }, observerOptions);

        categorySections.forEach(s => catObserver.observe(s));

        // ── 9. Live FAQ Search Filter (Multi-Word Combination & Highlight) ─
        const searchInput = document.getElementById('faqSearchInput');
        const searchClear = document.getElementById('faqSearchClear');
        const noResults   = document.getElementById('faqNoResults');
        let searchScrollTimeout = null;

        function updateClearButton() {
            if (!searchClear || !searchInput) return;
            if (searchInput.value.trim().length > 0) {
                searchClear.classList.add('visible');
            } else {
                searchClear.classList.remove('visible');
            }
        }

        function removeHighlights(container) {
            const marks = container.querySelectorAll('mark.faq-search-highlight');
            marks.forEach(mark => {
                const parent = mark.parentNode;
                if (parent) {
                    parent.replaceChild(document.createTextNode(mark.textContent), mark);
                    parent.normalize();
                }
            });
        }

        function highlightNode(node, regex) {
            if (node.nodeType === Node.TEXT_NODE) {
                const text = node.textContent;
                if (!text || !regex.test(text)) return;
                regex.lastIndex = 0;

                const fragment = document.createDocumentFragment();
                let lastIdx = 0;
                text.replace(regex, (match, p1, offset) => {
                    if (offset > lastIdx) {
                        fragment.appendChild(document.createTextNode(text.substring(lastIdx, offset)));
                    }
                    const mark = document.createElement('mark');
                    mark.className = 'faq-search-highlight';
                    mark.textContent = match;
                    fragment.appendChild(mark);
                    lastIdx = offset + match.length;
                });

                if (lastIdx < text.length) {
                    fragment.appendChild(document.createTextNode(text.substring(lastIdx)));
                }

                node.parentNode.replaceChild(fragment, node);
            } else if (node.nodeType === Node.ELEMENT_NODE) {
                const tag = node.tagName.toLowerCase();
                if (tag === 'script' || tag === 'style' || tag === 'iframe' || tag === 'svg' || tag === 'mark' || node.classList.contains('faq-demo')) {
                    return;
                }
                Array.from(node.childNodes).forEach(child => highlightNode(child, regex));
            }
        }

        function handleLiveSearch() {
            if (!searchInput) return;
            updateClearButton();
            const query = searchInput.value.toLowerCase().trim();
            // Match individual characters and words/phrases in sequence
            const rawTokens = query.split(/\s+/).filter(t => t.length > 0);
            let totalVisible = 0;
            let firstMatchCard = null;

            // Remove existing highlights from all category sections
            categorySections.forEach(section => {
                removeHighlights(section);
            });

            if (rawTokens.length === 0) {
                // Search bar cleared: restore default state
                categorySections.forEach(section => {
                    section.style.display = 'block';
                    section.querySelectorAll('.faq-accordion-card').forEach(card => {
                        card.style.display = 'block';
                    });
                });
                if (noResults) noResults.style.display = 'none';

                // Restore sidebar visibility
                document.querySelectorAll('.faq-tree-group').forEach(group => {
                    group.style.display = 'block';
                    group.querySelectorAll('.faq-tree-subitem').forEach(sub => {
                        sub.style.display = 'flex';
                        removeHighlights(sub);
                    });
                });
                return;
            }

            // Regex for highlighting exact sequential character sequences
            const escaped = rawTokens.map(t => t.replace(/[^a-zA-Z0-9]/g, '\$&'));
            const highlightRegex = new RegExp('(' + escaped.join('|') + ')', 'gi');

            // Filter content cards by exact sequential character matches
            categorySections.forEach(section => {
                let sectionCount = 0;
                section.querySelectorAll('.faq-accordion-card').forEach(card => {
                    const titleEl = card.querySelector('.faq-accordion-title');
                    const contentEl = card.querySelector('.faq-accordion-content');

                    const titleText = titleEl ? titleEl.textContent.toLowerCase() : '';
                    const contentText = contentEl ? contentEl.textContent.toLowerCase() : '';
                    const fullText = titleText + ' ' + contentText;

                    // Match every token as a contiguous character sequence
                    const matches = rawTokens.every(token => fullText.includes(token));

                    if (matches) {
                        card.style.display = 'block';
                        card.classList.add('open');
                        if (!firstMatchCard) firstMatchCard = card;
                        sectionCount++;
                        totalVisible++;

                        // Highlight matching character sequences
                        if (titleEl) highlightNode(titleEl, highlightRegex);
                        if (contentEl) highlightNode(contentEl, highlightRegex);
                    } else {
                        card.style.display = 'none';
                        card.classList.remove('open');
                    }
                });
                section.style.display = sectionCount > 0 ? 'block' : 'none';
            });

            // Sync sidebar categories
            document.querySelectorAll('.faq-tree-group').forEach(group => {
                let catMatches = 0;
                group.querySelectorAll('.faq-tree-subitem').forEach(sub => {
                    removeHighlights(sub);
                    const subFaqId = sub.getAttribute('data-faq');
                    const targetCard = document.getElementById(subFaqId);
                    const isVisible = targetCard && targetCard.style.display !== 'none';
                    sub.style.display = isVisible ? 'flex' : 'none';
                    if (isVisible) {
                        catMatches++;
                        highlightNode(sub, highlightRegex);
                    }
                });
                group.style.display = catMatches > 0 ? 'block' : 'none';
                if (catMatches > 0) {
                    group.classList.add('open');
                } else {
                    group.classList.remove('open');
                }
            });

            if (noResults) {
                noResults.style.display = totalVisible === 0 ? 'block' : 'none';
            }

            // Smoothly scroll to the first matching result OR no-results box below the sticky search bar
            clearTimeout(searchScrollTimeout);
            if (totalVisible === 0 && rawTokens.length > 0 && noResults) {
                searchScrollTimeout = setTimeout(() => {
                    scrollToTarget(noResults);
                }, 150);
            } else if (firstMatchCard) {
                searchScrollTimeout = setTimeout(() => {
                    scrollToTarget(firstMatchCard);
                }, 200);
            }
        }

        if (searchInput) {
            searchInput.addEventListener('input', handleLiveSearch);
            searchInput.addEventListener('search', handleLiveSearch);
        }

        if (searchClear) {
            searchClear.addEventListener('click', () => {
                if (searchInput) {
                    searchInput.value = '';
                    searchInput.focus();
                    handleLiveSearch();
                }
            });
        }

        // ── 9b. "Related questions" links inside answers: open the target card ──
        document.querySelectorAll('a[data-faq-link]').forEach(link => {
            link.addEventListener('click', (e) => {
                const targetId = link.getAttribute('data-faq-link');
                const targetCard = document.getElementById(targetId);
                if (!targetCard) return;
                e.preventDefault();
                targetCard.classList.add('open');
                setActiveSubItem(targetId);
                const section = targetCard.closest('.faq-category-section');
                if (section) openCategoryGroupOnly(section.getAttribute('id'));
                history.replaceState(null, '', '#' + targetId);
                scrollToTarget(targetCard);
            });
        });

        // ── 10. URL Hash deep link handling on initial load ────────────
        if (window.location.hash) {
            const hash = window.location.hash.substring(1);
            const targetCard = document.getElementById(hash);
            if (targetCard && targetCard.classList.contains('faq-accordion-card')) {
                targetCard.classList.add('open');
                setActiveSubItem(hash);
                const section = targetCard.closest('.faq-category-section');
                if (section) {
                    const catId = section.getAttribute('id');
                    openCategoryGroupOnly(catId);
                }
                setTimeout(() => {
                    scrollToTarget(targetCard);
                }, 400);
            }
        }
    });
</script>
@endpush
