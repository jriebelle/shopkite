<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * In-memory / curated dataset for Merchants.
     */
    protected static array $merchants = [
        [
            'id' => 'MCH-1001',
            'name' => 'Emeka Okafor',
            'store_name' => 'MegaCare Pharmacy & Supermarket',
            'business_type' => 'Pharmacy & FMCG',
            'city' => 'Ikeja',
            'state' => 'Lagos',
            'address' => '48 Allen Avenue, Ikeja, Lagos State',
            'phone' => '+234 803 123 4567',
            'email' => 'emeka@megacare.ng',
            'plan' => 'Yearly Plan (₦45,000/yr)',
            'plan_type' => 'yearly',
            'status' => 'subscribed',
            'status_label' => 'Subscribed',
            'joined_date' => 'Jan 12, 2025',
            'renewal_date' => 'Jan 12, 2027',
            'total_sales_volume' => '₦48,500,000',
            'total_orders_count' => 3840,
            'terminals_count' => 4,
            'terminals_devices' => [
                'Sunmi Ken All-in-One (Main Counter)',
                'Sunmi Stella (Prescription Counter)',
                'Sunmi V2 Mobile Device (Express Checkout)',
                'Sunmi D2s Desktop (Warehouse Packing)',
            ],
            'products_count' => 1420,
            'products_running_low' => 18,
            'expiring_products' => 6,
            'out_of_stock_count' => 4,
            'top_moving_category' => 'Prescription Drugs & Supplements',
            'ibr_accessed' => true,
            'ibr_status_label' => 'Active Daily User',
            'ibr_last_accessed' => 'Today, 08:30 AM',
            'ibr_access_frequency' => 'Daily Active (Viewed 42 times this month)',
            'ibr_popular_reports' => [
                'Gross Profit Margin',
                'Fast-Moving Inventory',
                'Staff Sales Performance',
            ],
            'branches_count' => 3,
            'branches' => [
                [
                'name' => 'MegaCare Ikeja (Headquarters)',
                'type' => 'Retail Store & Pharmacy',
                'address' => '48 Allen Avenue, Ikeja, Lagos',
                'phone' => '+234 803 123 4567',
                'manager' => 'Dr. Grace Adebisi',
                'terminals' => 2,
                'skus' => 1420,
                'status' => 'active',
            ],
                [
                'name' => 'MegaCare Victoria Island Branch',
                'type' => 'Express Retail Outlet',
                'address' => '14 Adeola Odeku Street, VI, Lagos',
                'phone' => '+234 802 444 8899',
                'manager' => 'Chiamaka Udeh',
                'terminals' => 1,
                'skus' => 980,
                'status' => 'active',
            ],
                [
                'name' => 'MegaCare Central Warehouse Oregun',
                'type' => 'Distribution Hub',
                'address' => 'Plot 9 Kudirat Abiola Way, Oregun, Lagos',
                'phone' => '+234 814 111 2233',
                'manager' => 'Babatunde Fashola',
                'terminals' => 1,
                'skus' => 1420,
                'status' => 'active',
            ],
            ],
            'staff_count' => 5,
            'staff' => [
                [
                'name' => 'Emeka Okafor',
                'role' => 'Store Owner (Admin)',
                'branch' => 'Ikeja HQ',
                'phone' => '+234 803 123 4567',
                'pin_status' => 'Set & Protected',
                'last_login' => 'Today, 08:15 AM',
            ],
                [
                'name' => 'Dr. Grace Adebisi',
                'role' => 'Pharmacist / Store Manager',
                'branch' => 'Ikeja HQ',
                'phone' => '+234 802 333 1122',
                'pin_status' => 'Set',
                'last_login' => 'Today, 07:45 AM',
            ],
                [
                'name' => 'Kelechi Nnamdi',
                'role' => 'Senior Cashier',
                'branch' => 'Ikeja HQ',
                'phone' => '+234 814 888 3344',
                'pin_status' => 'Set',
                'last_login' => 'Yesterday, 06:30 PM',
            ],
                [
                'name' => 'Chiamaka Udeh',
                'role' => 'Branch Manager',
                'branch' => 'Victoria Island',
                'phone' => '+234 802 444 8899',
                'pin_status' => 'Set',
                'last_login' => 'Today, 09:10 AM',
            ],
                [
                'name' => 'Babatunde Fashola',
                'role' => 'Inventory & Supplies Lead',
                'branch' => 'Oregun Warehouse',
                'phone' => '+234 814 111 2233',
                'pin_status' => 'Set',
                'last_login' => 'Aug 19, 2026',
            ],
            ],
            'subscription_history' => [
                [
                'invoice_no' => 'INV-2026-0814',
                'date' => 'Jan 12, 2026',
                'plan' => 'Yearly Plan (1 Year Renewal)',
                'amount' => '₦45,000.00',
                'payment_method' => 'Paystack Card (Mastercard •••• 4242)',
                'status' => 'Paid & Active',
                'period' => 'Jan 12, 2026 – Jan 12, 2027',
            ],
                [
                'invoice_no' => 'INV-2025-0112',
                'date' => 'Jan 12, 2025',
                'plan' => 'Yearly Plan (Initial Subscription)',
                'amount' => '₦45,000.00',
                'payment_method' => 'Bank Transfer (Verified)',
                'status' => 'Completed',
                'period' => 'Jan 12, 2025 – Jan 12, 2026',
            ],
                [
                'invoice_no' => 'INV-2025-0105',
                'date' => 'Jan 05, 2025',
                'plan' => '7-Day Free Trial',
                'amount' => '₦0.00',
                'payment_method' => 'Complimentary Trial',
                'status' => 'Expired',
                'period' => 'Jan 05, 2025 – Jan 12, 2025',
            ],
            ],
            'low_stock_samples' => [
                [
                'item' => 'Emzor Paracetamol 500mg',
                'current_qty' => 2,
                'min_qty' => 20,
                'unit' => 'packs',
            ],
                [
                'item' => 'Augmentin 625mg Tablets',
                'current_qty' => 4,
                'min_qty' => 15,
                'unit' => 'packs',
            ],
                [
                'item' => 'Peak Milk Refill 400g',
                'current_qty' => 1,
                'min_qty' => 10,
                'unit' => 'tins',
            ],
                [
                'item' => 'Lonart DS Suspension',
                'current_qty' => 3,
                'min_qty' => 12,
                'unit' => 'bottles',
            ],
            ],
            'expiring_products_samples' => [
                [
                'item' => 'Lonart DS Tablets (Batch LD-902)',
                'expiry_date' => 'Sep 02, 2026',
                'days_left' => 12,
            ],
                [
                'item' => 'Vitamin C 1000mg Effervescent',
                'expiry_date' => 'Sep 16, 2026',
                'days_left' => 26,
            ],
                [
                'item' => 'Ventolin Inhaler 100mcg',
                'expiry_date' => 'Sep 24, 2026',
                'days_left' => 34,
            ],
            ],
            'store_settings' => [
                'currency' => '₦ NGN (Nigerian Naira)',
                'receipt_footer' => 'Thank you for choosing MegaCare. Returns accepted within 48 hours with receipt.',
                'offline_sync' => 'Enabled & Synced (0 pending)',
                'auto_backup' => 'Daily at 11:59 PM',
                'online_store_url' => 'https://shopkite.store/megacare',
            ],
        ],
        [
            'id' => 'MCH-1002',
            'name' => 'Amina Bello',
            'store_name' => 'Sahara Wholesale & Provisions',
            'business_type' => 'Supermarket & FMCG',
            'city' => 'Wuse II',
            'state' => 'Abuja',
            'address' => 'Plot 72 Aminu Kano Crescent, Wuse II, Abuja',
            'phone' => '+234 802 987 6543',
            'email' => 'amina@saharagroup.ng',
            'plan' => 'Yearly Plan (₦45,000/yr)',
            'plan_type' => 'yearly',
            'status' => 'subscribed',
            'status_label' => 'Subscribed',
            'joined_date' => 'Mar 04, 2025',
            'renewal_date' => 'Mar 04, 2027',
            'total_sales_volume' => '₦92,100,000',
            'total_orders_count' => 7650,
            'terminals_count' => 6,
            'terminals_devices' => [
                'Sunmi Ken Dual-Screen #1',
                'Sunmi Ken Dual-Screen #2',
                'Sunmi Ken Dual-Screen #3',
                'Sunmi Stella High-Volume POS',
                'Sunmi Stella Customer Kiosk',
                'Sunmi V2s Handheld Barcode Scanner',
            ],
            'products_count' => 3890,
            'products_running_low' => 34,
            'expiring_products' => 12,
            'out_of_stock_count' => 8,
            'top_moving_category' => 'Grains, Sugar & Edible Oils',
            'ibr_accessed' => true,
            'ibr_status_label' => 'Active Weekly User',
            'ibr_last_accessed' => 'Yesterday, 05:45 PM',
            'ibr_access_frequency' => 'Weekly Active (Viewed 18 times this month)',
            'ibr_popular_reports' => [
                'Bulk Volume Velocity',
                'Supplier Margins',
                'Dead Stock Analyzer',
            ],
            'branches_count' => 4,
            'branches' => [
                [
                'name' => 'Sahara Wuse II MegaMart',
                'type' => 'Retail Supermarket',
                'address' => 'Plot 72 Aminu Kano Crescent, Wuse II',
                'phone' => '+234 802 987 6543',
                'manager' => 'Ibrahim Musa',
                'terminals' => 3,
                'skus' => 3890,
                'status' => 'active',
            ],
                [
                'name' => 'Sahara Garki Provisions Hub',
                'type' => 'Wholesale Depot',
                'address' => 'Ladoke Akintola Boulevard, Garki II',
                'phone' => '+234 803 555 1100',
                'manager' => 'Umar Farooq',
                'terminals' => 1,
                'skus' => 2100,
                'status' => 'active',
            ],
                [
                'name' => 'Sahara Maitama Express Store',
                'type' => 'Mini Mart',
                'address' => 'Gana Street, Maitama, Abuja',
                'phone' => '+234 809 222 4455',
                'manager' => 'Aisha Bello',
                'terminals' => 1,
                'skus' => 1400,
                'status' => 'active',
            ],
                [
                'name' => 'Sahara Idu Industrial Depot',
                'type' => 'Primary Warehouse',
                'address' => 'Industrial Area Phase 1, Idu, Abuja',
                'phone' => '+234 811 777 9988',
                'manager' => 'Sani Abubakar',
                'terminals' => 1,
                'skus' => 3890,
                'status' => 'active',
            ],
            ],
            'staff_count' => 8,
            'staff' => [
                [
                'name' => 'Amina Bello',
                'role' => 'Store Owner',
                'branch' => 'Wuse II HQ',
                'phone' => '+234 802 987 6543',
                'pin_status' => 'Set & Protected',
                'last_login' => 'Yesterday, 04:00 PM',
            ],
                [
                'name' => 'Ibrahim Musa',
                'role' => 'General Manager',
                'branch' => 'Wuse II HQ',
                'phone' => '+234 803 111 4477',
                'pin_status' => 'Set',
                'last_login' => 'Today, 08:00 AM',
            ],
                [
                'name' => 'Zainab Kabir',
                'role' => 'Head Cashier',
                'branch' => 'Wuse II HQ',
                'phone' => '+234 814 666 3322',
                'pin_status' => 'Set',
                'last_login' => 'Today, 08:30 AM',
            ],
                [
                'name' => 'Umar Farooq',
                'role' => 'Branch Manager',
                'branch' => 'Garki Depot',
                'phone' => '+234 803 555 1100',
                'pin_status' => 'Set',
                'last_login' => 'Today, 07:50 AM',
            ],
                [
                'name' => 'Sani Abubakar',
                'role' => 'Warehouse Logistics Lead',
                'branch' => 'Idu Depot',
                'phone' => '+234 811 777 9988',
                'pin_status' => 'Set',
                'last_login' => 'Aug 19, 2026',
            ],
            ],
            'subscription_history' => [
                [
                'invoice_no' => 'INV-2026-0304',
                'date' => 'Mar 04, 2026',
                'plan' => 'Yearly Plan (1 Year Renewal)',
                'amount' => '₦45,000.00',
                'payment_method' => 'Bank Transfer (Verified)',
                'status' => 'Paid & Active',
                'period' => 'Mar 04, 2026 – Mar 04, 2027',
            ],
                [
                'invoice_no' => 'INV-2025-0304',
                'date' => 'Mar 04, 2025',
                'plan' => 'Yearly Plan (Initial Subscription)',
                'amount' => '₦45,000.00',
                'payment_method' => 'Paystack Card',
                'status' => 'Completed',
                'period' => 'Mar 04, 2025 – Mar 04, 2026',
            ],
            ],
            'low_stock_samples' => [
                [
                'item' => 'Dangote Granulated Sugar 50kg',
                'current_qty' => 4,
                'min_qty' => 25,
                'unit' => 'bags',
            ],
                [
                'item' => 'Golden Penny Soya Oil 5L',
                'current_qty' => 6,
                'min_qty' => 30,
                'unit' => 'cartons',
            ],
                [
                'item' => 'Golden Penny Flour 50kg',
                'current_qty' => 2,
                'min_qty' => 15,
                'unit' => 'bags',
            ],
            ],
            'expiring_products_samples' => [
                [
                'item' => 'Nestle Milo Refill 1kg (Batch NL-44)',
                'expiry_date' => 'Sep 10, 2026',
                'days_left' => 20,
            ],
                [
                'item' => 'Peak Instant Milk Powder 900g',
                'expiry_date' => 'Sep 28, 2026',
                'days_left' => 38,
            ],
            ],
            'store_settings' => [
                'currency' => '₦ NGN (Nigerian Naira)',
                'receipt_footer' => 'Thank you for shopping with Sahara Wholesale. Wholesale receipts require official verification stamp.',
                'offline_sync' => 'Enabled & Synced (0 pending)',
                'auto_backup' => 'Daily at 11:59 PM',
                'online_store_url' => 'https://shopkite.store/saharawholesale',
            ],
        ],
        [
            'id' => 'MCH-1003',
            'name' => 'Folake Adebayo',
            'store_name' => 'Glamour Luxury Boutique',
            'business_type' => 'Fashion & Apparel',
            'city' => 'Lekki Phase 1',
            'state' => 'Lagos',
            'address' => '22 Admiralty Way, Lekki Phase 1, Lagos',
            'phone' => '+234 814 555 0192',
            'email' => 'folake@glamourboutique.com',
            'plan' => 'Monthly Plan (₦5,000/mo)',
            'plan_type' => 'monthly',
            'status' => 'subscribed',
            'status_label' => 'Subscribed',
            'joined_date' => 'May 18, 2025',
            'renewal_date' => 'Sep 18, 2026',
            'total_sales_volume' => '₦21,400,000',
            'total_orders_count' => 940,
            'terminals_count' => 2,
            'terminals_devices' => [
                'Sunmi Ken All-in-One Touch Counter',
                'Apple iPad Air Touch Device',
            ],
            'products_count' => 640,
            'products_running_low' => 7,
            'expiring_products' => 0,
            'out_of_stock_count' => 2,
            'top_moving_category' => 'Silk Evening Dresses & Heels',
            'ibr_accessed' => true,
            'ibr_status_label' => 'Active Monthly User',
            'ibr_last_accessed' => '3 days ago',
            'ibr_access_frequency' => 'Monthly Active (Viewed 6 times this month)',
            'ibr_popular_reports' => [
                'Customer Repeat Visits',
                'Average Basket Value',
                'Category Margins',
            ],
            'branches_count' => 2,
            'branches' => [
                [
                'name' => 'Glamour Lekki Flagship Store',
                'type' => 'Flagship Retail Boutique',
                'address' => '22 Admiralty Way, Lekki Phase 1',
                'phone' => '+234 814 555 0192',
                'manager' => 'Titi Lawson',
                'terminals' => 1,
                'skus' => 640,
                'status' => 'active',
            ],
                [
                'name' => 'Glamour Ikeja City Mall Pop-Up',
                'type' => 'Mall Outlet',
                'address' => 'ICM Ground Floor, Alausa, Ikeja',
                'phone' => '+234 809 333 7711',
                'manager' => 'Sandra Obi',
                'terminals' => 1,
                'skus' => 320,
                'status' => 'active',
            ],
            ],
            'staff_count' => 3,
            'staff' => [
                [
                'name' => 'Folake Adebayo',
                'role' => 'Creative Director / Owner',
                'branch' => 'Lekki Flagship',
                'phone' => '+234 814 555 0192',
                'pin_status' => 'Set & Protected',
                'last_login' => 'Yesterday, 11:30 AM',
            ],
                [
                'name' => 'Titi Lawson',
                'role' => 'Boutique Manager',
                'branch' => 'Lekki Flagship',
                'phone' => '+234 802 111 8833',
                'pin_status' => 'Set',
                'last_login' => 'Today, 10:00 AM',
            ],
                [
                'name' => 'Sandra Obi',
                'role' => 'Sales Stylist & Cashier',
                'branch' => 'Ikeja Mall Pop-Up',
                'phone' => '+234 809 333 7711',
                'pin_status' => 'Set',
                'last_login' => 'Today, 09:30 AM',
            ],
            ],
            'subscription_history' => [
                [
                'invoice_no' => 'INV-2026-0818',
                'date' => 'Aug 18, 2026',
                'plan' => 'Monthly Subscription',
                'amount' => '₦5,000.00',
                'payment_method' => 'Paystack Card (Visa •••• 9102)',
                'status' => 'Paid & Active',
                'period' => 'Aug 18, 2026 – Sep 18, 2026',
            ],
                [
                'invoice_no' => 'INV-2026-0718',
                'date' => 'Jul 18, 2026',
                'plan' => 'Monthly Subscription',
                'amount' => '₦5,000.00',
                'payment_method' => 'Paystack Card',
                'status' => 'Completed',
                'period' => 'Jul 18, 2026 – Aug 18, 2026',
            ],
            ],
            'low_stock_samples' => [
                [
                'item' => 'Emerald Silk Slip Dress (Size S)',
                'current_qty' => 1,
                'min_qty' => 4,
                'unit' => 'pieces',
            ],
                [
                'item' => 'Gold Stiletto Heeled Pumps (Size 39)',
                'current_qty' => 1,
                'min_qty' => 3,
                'unit' => 'pairs',
            ],
            ],
            'expiring_products_samples' => [
            ],
            'store_settings' => [
                'currency' => '₦ NGN (Nigerian Naira)',
                'receipt_footer' => 'Luxury with exclusivity. Exchange within 7 days with tag intact.',
                'offline_sync' => 'Enabled & Synced',
                'auto_backup' => 'Daily',
                'online_store_url' => 'https://shopkite.store/glamourluxury',
            ],
        ],
        [
            'id' => 'MCH-1004',
            'name' => 'Chinedu Eze',
            'store_name' => 'Prime Electronics & Gadgets',
            'business_type' => 'Consumer Tech',
            'city' => 'Alaba International',
            'state' => 'Lagos',
            'address' => 'Shop 104 Electronics Plaza, Alaba Int Market, Lagos',
            'phone' => '+234 703 444 8811',
            'email' => 'chinedu@primegadgets.ng',
            'plan' => '7-Day Free Trial',
            'plan_type' => 'trial',
            'status' => 'trial',
            'status_label' => 'Trial',
            'joined_date' => 'Aug 14, 2026',
            'renewal_date' => 'Aug 21, 2026',
            'total_sales_volume' => '₦1,250,000',
            'total_orders_count' => 45,
            'terminals_count' => 1,
            'terminals_devices' => [
                'Android Tablet Touch Device (Samsung Tab A)',
            ],
            'products_count' => 180,
            'products_running_low' => 3,
            'expiring_products' => 0,
            'out_of_stock_count' => 1,
            'top_moving_category' => 'Bluetooth Earbuds & Powerbanks',
            'ibr_accessed' => false,
            'ibr_status_label' => 'Never Accessed (Pending Onboarding)',
            'ibr_last_accessed' => 'Never',
            'ibr_access_frequency' => 'No activity recorded',
            'ibr_popular_reports' => [
            ],
            'branches_count' => 1,
            'branches' => [
                [
                'name' => 'Prime Electronics Alaba',
                'type' => 'Retail & Wholesale Tech',
                'address' => 'Shop 104 Electronics Plaza, Alaba Int Market',
                'phone' => '+234 703 444 8811',
                'manager' => 'Chinedu Eze',
                'terminals' => 1,
                'skus' => 180,
                'status' => 'active',
            ],
            ],
            'staff_count' => 2,
            'staff' => [
                [
                'name' => 'Chinedu Eze',
                'role' => 'Store Owner',
                'branch' => 'Alaba Main',
                'phone' => '+234 703 444 8811',
                'pin_status' => 'Set',
                'last_login' => 'Today, 08:30 AM',
            ],
                [
                'name' => 'Ebuka Eze',
                'role' => 'Sales Assistant',
                'branch' => 'Alaba Main',
                'phone' => '+234 810 999 1122',
                'pin_status' => 'Set',
                'last_login' => 'Yesterday, 05:00 PM',
            ],
            ],
            'subscription_history' => [
                [
                'invoice_no' => 'INV-2026-TRIAL-104',
                'date' => 'Aug 14, 2026',
                'plan' => '7-Day Free Trial (Full Features)',
                'amount' => '₦0.00',
                'payment_method' => 'Complimentary Trial',
                'status' => 'Active (Expires today)',
                'period' => 'Aug 14, 2026 – Aug 21, 2026',
            ],
            ],
            'low_stock_samples' => [
                [
                'item' => 'Oraimo 20000mAh Powerbank',
                'current_qty' => 2,
                'min_qty' => 8,
                'unit' => 'pcs',
            ],
                [
                'item' => 'Type-C Fast Charging Cable 65W',
                'current_qty' => 3,
                'min_qty' => 15,
                'unit' => 'pcs',
            ],
            ],
            'expiring_products_samples' => [
            ],
            'store_settings' => [
                'currency' => '₦ NGN (Nigerian Naira)',
                'receipt_footer' => 'All gadgets carry manufacturer warranty. Test before leaving.',
                'offline_sync' => 'Enabled',
                'auto_backup' => 'Daily',
                'online_store_url' => 'https://shopkite.store/primegadgets',
            ],
        ],
        [
            'id' => 'MCH-1005',
            'name' => 'Hauwa Mohammed',
            'store_name' => 'Danfodiyo Mini Mart',
            'business_type' => 'Grocery Store',
            'city' => 'Sokoto Central',
            'state' => 'Sokoto',
            'address' => '18 Sultan Abubakar Road, Sokoto Central',
            'phone' => '+234 809 111 2233',
            'email' => 'hauwa@danfodiyo.ng',
            'plan' => '7-Day Free Trial',
            'plan_type' => 'trial',
            'status' => 'trial',
            'status_label' => 'Trial',
            'joined_date' => 'Aug 16, 2026',
            'renewal_date' => 'Aug 23, 2026',
            'total_sales_volume' => '₦740,000',
            'total_orders_count' => 98,
            'terminals_count' => 1,
            'terminals_devices' => [
                'Android Phone Mobile Scanner (Tecno Camon 20)',
            ],
            'products_count' => 310,
            'products_running_low' => 9,
            'expiring_products' => 4,
            'out_of_stock_count' => 2,
            'top_moving_category' => 'Dairy & Confectionery',
            'ibr_accessed' => false,
            'ibr_status_label' => 'Never Accessed',
            'ibr_last_accessed' => 'Never',
            'ibr_access_frequency' => 'No activity recorded',
            'ibr_popular_reports' => [
            ],
            'branches_count' => 1,
            'branches' => [
                [
                'name' => 'Danfodiyo Mini Mart Sokoto',
                'type' => 'Neighborhood Grocery',
                'address' => '18 Sultan Abubakar Road, Sokoto Central',
                'phone' => '+234 809 111 2233',
                'manager' => 'Hauwa Mohammed',
                'terminals' => 1,
                'skus' => 310,
                'status' => 'active',
            ],
            ],
            'staff_count' => 2,
            'staff' => [
                [
                'name' => 'Hauwa Mohammed',
                'role' => 'Store Owner',
                'branch' => 'Sokoto Mart',
                'phone' => '+234 809 111 2233',
                'pin_status' => 'Set',
                'last_login' => 'Today, 09:00 AM',
            ],
                [
                'name' => 'Shehu Usman',
                'role' => 'Cashier',
                'branch' => 'Sokoto Mart',
                'phone' => '+234 806 777 4411',
                'pin_status' => 'Set',
                'last_login' => 'Yesterday, 07:00 PM',
            ],
            ],
            'subscription_history' => [
                [
                'invoice_no' => 'INV-2026-TRIAL-105',
                'date' => 'Aug 16, 2026',
                'plan' => '7-Day Free Trial',
                'amount' => '₦0.00',
                'payment_method' => 'Complimentary Trial',
                'status' => 'Active (2 days left)',
                'period' => 'Aug 16, 2026 – Aug 23, 2026',
            ],
            ],
            'low_stock_samples' => [
                [
                'item' => 'Golden Penny Macaroni 500g',
                'current_qty' => 3,
                'min_qty' => 12,
                'unit' => 'packs',
            ],
                [
                'item' => 'Indomie Chicken 70g (Carton)',
                'current_qty' => 1,
                'min_qty' => 5,
                'unit' => 'cartons',
            ],
            ],
            'expiring_products_samples' => [
                [
                'item' => 'Hollandia Yoghurt 1L Plain Sweet',
                'expiry_date' => 'Sep 05, 2026',
                'days_left' => 15,
            ],
                [
                'item' => 'Cadbury Bournvita Refill 500g',
                'expiry_date' => 'Sep 20, 2026',
                'days_left' => 30,
            ],
            ],
            'store_settings' => [
                'currency' => '₦ NGN (Nigerian Naira)',
                'receipt_footer' => 'Thank you for shopping at Danfodiyo Mart!',
                'offline_sync' => 'Enabled',
                'auto_backup' => 'Daily',
                'online_store_url' => 'https://shopkite.store/danfodiyo',
            ],
        ],
        [
            'id' => 'MCH-1006',
            'name' => 'Babajide Sanwo',
            'store_name' => 'Heritage Wines & Spirits',
            'business_type' => 'Liquor & Beverages',
            'city' => 'Victoria Island',
            'state' => 'Lagos',
            'address' => '9 Sanusi Fafunwa Street, Victoria Island, Lagos',
            'phone' => '+234 816 777 9900',
            'email' => 'jide@heritagewines.com',
            'plan' => 'Yearly Plan (Expired)',
            'plan_type' => 'yearly',
            'status' => 'previously_subscribed',
            'status_label' => 'Previously Subscribed',
            'joined_date' => 'Feb 10, 2025',
            'renewal_date' => 'Feb 10, 2026',
            'total_sales_volume' => '₦34,000,000',
            'total_orders_count' => 2180,
            'terminals_count' => 3,
            'terminals_devices' => [
                'Sunmi Ken Device',
                'Sunmi V2 Mobile Device',
                'Bluetooth 80mm Printer',
            ],
            'products_count' => 890,
            'products_running_low' => 14,
            'expiring_products' => 0,
            'out_of_stock_count' => 5,
            'top_moving_category' => 'Cognac & Vintage Champagne',
            'ibr_accessed' => true,
            'ibr_status_label' => 'Lapsed (Accessed before expiration)',
            'ibr_last_accessed' => 'Feb 08, 2026',
            'ibr_access_frequency' => 'Lapsed',
            'ibr_popular_reports' => [
                'Gross Margin by Vintage',
                'VIP Customer Spending',
            ],
            'branches_count' => 2,
            'branches' => [
                [
                'name' => 'Heritage VI Cellar & Tasting Lounge',
                'type' => 'Retail Cellar',
                'address' => '9 Sanusi Fafunwa Street, VI',
                'phone' => '+234 816 777 9900',
                'manager' => 'Segun Arinze',
                'terminals' => 2,
                'skus' => 890,
                'status' => 'active',
            ],
                [
                'name' => 'Heritage Ikoyi Club Lounge',
                'type' => 'Express Wine Bar',
                'address' => '11 Glover Road, Ikoyi, Lagos',
                'phone' => '+234 802 444 3322',
                'manager' => 'Femi Kuti',
                'terminals' => 1,
                'skus' => 420,
                'status' => 'active',
            ],
            ],
            'staff_count' => 4,
            'staff' => [
                [
                'name' => 'Babajide Sanwo',
                'role' => 'Store Owner',
                'branch' => 'VI Cellar',
                'phone' => '+234 816 777 9900',
                'pin_status' => 'Set',
                'last_login' => 'Feb 10, 2026',
            ],
                [
                'name' => 'Segun Arinze',
                'role' => 'Sommelier / Manager',
                'branch' => 'VI Cellar',
                'phone' => '+234 803 222 5599',
                'pin_status' => 'Set',
                'last_login' => 'Feb 09, 2026',
            ],
            ],
            'subscription_history' => [
                [
                'invoice_no' => 'INV-2025-0210',
                'date' => 'Feb 10, 2025',
                'plan' => 'Yearly Plan (₦45,000/yr)',
                'amount' => '₦45,000.00',
                'payment_method' => 'Bank Transfer (Verified)',
                'status' => 'Expired on Feb 10, 2026',
                'period' => 'Feb 10, 2025 – Feb 10, 2026',
            ],
            ],
            'low_stock_samples' => [
                [
                'item' => 'Hennessy VSOP 70cl',
                'current_qty' => 2,
                'min_qty' => 6,
                'unit' => 'bottles',
            ],
                [
                'item' => 'Moet & Chandon Imperial Brut',
                'current_qty' => 1,
                'min_qty' => 6,
                'unit' => 'bottles',
            ],
            ],
            'expiring_products_samples' => [
            ],
            'store_settings' => [
                'currency' => '₦ NGN (Nigerian Naira)',
                'receipt_footer' => 'Authentic imported wines & spirits.',
                'offline_sync' => 'Lapsed',
                'auto_backup' => 'Disabled (Expired)',
                'online_store_url' => 'https://shopkite.store/heritagewines',
            ],
        ],
        [
            'id' => 'MCH-1007',
            'name' => 'Tariq Al-Mansoor',
            'store_name' => 'Kano Central Hardware & Tools',
            'business_type' => 'Building Materials',
            'city' => 'Fagge',
            'state' => 'Kano',
            'address' => 'Plot 31 Fagge Commercial Hub, Kano',
            'phone' => '+234 805 333 4455',
            'email' => 'tariq@kanotools.ng',
            'plan' => 'Monthly Plan (Expired)',
            'plan_type' => 'monthly',
            'status' => 'previously_subscribed',
            'status_label' => 'Previously Subscribed',
            'joined_date' => 'Nov 15, 2025',
            'renewal_date' => 'Jun 15, 2026',
            'total_sales_volume' => '₦18,900,000',
            'total_orders_count' => 1420,
            'terminals_count' => 2,
            'terminals_devices' => [
                'Sunmi D2s Device',
                'Android Handheld',
            ],
            'products_count' => 1150,
            'products_running_low' => 22,
            'expiring_products' => 0,
            'out_of_stock_count' => 9,
            'top_moving_category' => 'Power Tools & Fasteners',
            'ibr_accessed' => true,
            'ibr_status_label' => 'Lapsed User',
            'ibr_last_accessed' => 'Jun 10, 2026',
            'ibr_access_frequency' => 'Lapsed',
            'ibr_popular_reports' => [
                'Dead Stock Report',
                'High Value Tool Turnover',
            ],
            'branches_count' => 2,
            'branches' => [
                [
                'name' => 'Kano Fagge Wholesale Depot',
                'type' => 'Wholesale Depot',
                'address' => 'Plot 31 Fagge Commercial Hub',
                'phone' => '+234 805 333 4455',
                'manager' => 'Tariq Al-Mansoor',
                'terminals' => 1,
                'skus' => 1150,
                'status' => 'active',
            ],
                [
                'name' => 'Kano Sabon Gari Retail Shop',
                'type' => 'Retail Store',
                'address' => 'France Road, Sabon Gari, Kano',
                'phone' => '+234 802 111 9900',
                'manager' => 'Mustapha Kano',
                'terminals' => 1,
                'skus' => 750,
                'status' => 'active',
            ],
            ],
            'staff_count' => 3,
            'staff' => [
                [
                'name' => 'Tariq Al-Mansoor',
                'role' => 'Store Owner',
                'branch' => 'Fagge Depot',
                'phone' => '+234 805 333 4455',
                'pin_status' => 'Set',
                'last_login' => 'Jun 15, 2026',
            ],
                [
                'name' => 'Mustapha Kano',
                'role' => 'Branch Head',
                'branch' => 'Sabon Gari',
                'phone' => '+234 802 111 9900',
                'pin_status' => 'Set',
                'last_login' => 'Jun 14, 2026',
            ],
            ],
            'subscription_history' => [
                [
                'invoice_no' => 'INV-2026-0515',
                'date' => 'May 15, 2026',
                'plan' => 'Monthly Subscription',
                'amount' => '₦5,000.00',
                'payment_method' => 'Paystack Card',
                'status' => 'Expired',
                'period' => 'May 15, 2026 – Jun 15, 2026',
            ],
            ],
            'low_stock_samples' => [
                [
                'item' => 'Bosch Professional Impact Drill GSB 550',
                'current_qty' => 1,
                'min_qty' => 5,
                'unit' => 'units',
            ],
            ],
            'expiring_products_samples' => [
            ],
            'store_settings' => [
                'currency' => '₦ NGN (Nigerian Naira)',
                'receipt_footer' => 'Genuine industrial power tools & machinery.',
                'offline_sync' => 'Lapsed',
                'auto_backup' => 'Disabled',
                'online_store_url' => 'https://shopkite.store/kanotools',
            ],
        ],
        [
            'id' => 'MCH-1008',
            'name' => 'Ngozi Okonjo',
            'store_name' => 'Eden Organic Groceries',
            'business_type' => 'Supermarket',
            'city' => 'Enugu Urban',
            'state' => 'Enugu',
            'address' => '14 Ogui Road, Enugu Urban, Enugu State',
            'phone' => '+234 812 666 7788',
            'email' => 'ngozi@edengroceries.com',
            'plan' => 'Account Dormant',
            'plan_type' => 'none',
            'status' => 'inactive',
            'status_label' => 'Inactive',
            'joined_date' => 'Oct 05, 2024',
            'renewal_date' => 'N/A',
            'total_sales_volume' => '₦3,100,000',
            'total_orders_count' => 310,
            'terminals_count' => 0,
            'terminals_devices' => [
            ],
            'products_count' => 95,
            'products_running_low' => 0,
            'expiring_products' => 8,
            'out_of_stock_count' => 15,
            'top_moving_category' => 'Organic Honey & Dried Fruits',
            'ibr_accessed' => false,
            'ibr_status_label' => 'Never Accessed',
            'ibr_last_accessed' => 'Never',
            'ibr_access_frequency' => 'No activity recorded',
            'ibr_popular_reports' => [
            ],
            'branches_count' => 1,
            'branches' => [
                [
                'name' => 'Eden Organic Enugu',
                'type' => 'Retail Store',
                'address' => '14 Ogui Road, Enugu Urban',
                'phone' => '+234 812 666 7788',
                'manager' => 'Ngozi Okonjo',
                'terminals' => 0,
                'skus' => 95,
                'status' => 'inactive',
            ],
            ],
            'staff_count' => 1,
            'staff' => [
                [
                'name' => 'Ngozi Okonjo',
                'role' => 'Store Owner',
                'branch' => 'Enugu Store',
                'phone' => '+234 812 666 7788',
                'pin_status' => 'Set',
                'last_login' => 'Oct 20, 2024',
            ],
            ],
            'subscription_history' => [
                [
                'invoice_no' => 'INV-2024-TRIAL-88',
                'date' => 'Oct 05, 2024',
                'plan' => '7-Day Free Trial',
                'amount' => '₦0.00',
                'payment_method' => 'Complimentary Trial',
                'status' => 'Expired',
                'period' => 'Oct 05, 2024 – Oct 12, 2024',
            ],
            ],
            'low_stock_samples' => [
            ],
            'expiring_products_samples' => [
                [
                'item' => 'Eden Raw Organic Honey 500ml',
                'expiry_date' => 'Aug 30, 2026',
                'days_left' => 9,
            ],
            ],
            'store_settings' => [
                'currency' => '₦ NGN (Nigerian Naira)',
                'receipt_footer' => 'Natural organic farm produce.',
                'offline_sync' => 'Disabled',
                'auto_backup' => 'Disabled',
                'online_store_url' => 'https://shopkite.store/edengroceries',
            ],
        ],
        [
            'id' => 'MCH-1009',
            'name' => 'Suleiman Danbaba',
            'store_name' => 'Arewa Auto Spare Parts',
            'business_type' => 'Automotive',
            'city' => 'Kaduna North',
            'state' => 'Kaduna',
            'address' => 'Plot 4 Ali Akilu Road, Kaduna North',
            'phone' => '+234 807 888 9911',
            'email' => 'sule@arewaautoparts.ng',
            'plan' => 'Yearly Plan (₦45,000/yr)',
            'plan_type' => 'yearly',
            'status' => 'subscribed',
            'status_label' => 'Subscribed',
            'joined_date' => 'Apr 11, 2025',
            'renewal_date' => 'Apr 11, 2027',
            'total_sales_volume' => '₦56,200,000',
            'total_orders_count' => 4210,
            'terminals_count' => 3,
            'terminals_devices' => [
                'Sunmi Ken All-in-One Device',
                'Sunmi V2 Mobile Device',
                'Sunmi D2s Desktop Device',
            ],
            'products_count' => 2450,
            'products_running_low' => 41,
            'expiring_products' => 0,
            'out_of_stock_count' => 12,
            'top_moving_category' => 'Brake Pads, Shocks & Filters',
            'ibr_accessed' => true,
            'ibr_status_label' => 'Active Regular User',
            'ibr_last_accessed' => '2 days ago',
            'ibr_access_frequency' => 'Weekly Active (Viewed 14 times this month)',
            'ibr_popular_reports' => [
                'Reorder Points',
                'Fast-Moving Japanese Car Parts',
                'Staff Workshop Performance',
            ],
            'branches_count' => 3,
            'branches' => [
                [
                'name' => 'Arewa Kaduna Central Depot',
                'type' => 'Main Wholesale Center',
                'address' => 'Plot 4 Ali Akilu Road, Kaduna North',
                'phone' => '+234 807 888 9911',
                'manager' => 'Suleiman Danbaba',
                'terminals' => 1,
                'skus' => 2450,
                'status' => 'active',
            ],
                [
                'name' => 'Arewa Zaria Express Outlet',
                'type' => 'Retail Auto Parts',
                'address' => 'Kongo Junction, Zaria',
                'phone' => '+234 803 222 8844',
                'manager' => 'Haruna Isa',
                'terminals' => 1,
                'skus' => 1200,
                'status' => 'active',
            ],
                [
                'name' => 'Arewa Panteka Industrial Yard',
                'type' => 'Heavy Duty Components',
                'address' => 'Panteka Market, Kaduna South',
                'phone' => '+234 809 111 6655',
                'manager' => 'Yakubu Gowon',
                'terminals' => 1,
                'skus' => 1800,
                'status' => 'active',
            ],
            ],
            'staff_count' => 5,
            'staff' => [
                [
                'name' => 'Suleiman Danbaba',
                'role' => 'Store Owner',
                'branch' => 'Kaduna Central',
                'phone' => '+234 807 888 9911',
                'pin_status' => 'Set & Protected',
                'last_login' => 'Yesterday, 02:30 PM',
            ],
                [
                'name' => 'Yakubu Gowon',
                'role' => 'Technical Manager',
                'branch' => 'Panteka Yard',
                'phone' => '+234 809 111 6655',
                'pin_status' => 'Set',
                'last_login' => 'Today, 08:45 AM',
            ],
                [
                'name' => 'Garba Shehu',
                'role' => 'Parts Inventory Lead',
                'branch' => 'Kaduna Central',
                'phone' => '+234 812 444 7711',
                'pin_status' => 'Set',
                'last_login' => 'Today, 09:15 AM',
            ],
                [
                'name' => 'Danladi Umar',
                'role' => 'Senior Cashier',
                'branch' => 'Kaduna Central',
                'phone' => '+234 803 999 2200',
                'pin_status' => 'Set',
                'last_login' => 'Today, 08:30 AM',
            ],
                [
                'name' => 'Haruna Isa',
                'role' => 'Branch Manager',
                'branch' => 'Zaria Outlet',
                'phone' => '+234 803 222 8844',
                'pin_status' => 'Set',
                'last_login' => 'Today, 09:00 AM',
            ],
            ],
            'subscription_history' => [
                [
                'invoice_no' => 'INV-2026-0411',
                'date' => 'Apr 11, 2026',
                'plan' => 'Yearly Plan (1 Year Renewal)',
                'amount' => '₦45,000.00',
                'payment_method' => 'Direct Debit (Paystack)',
                'status' => 'Paid & Active',
                'period' => 'Apr 11, 2026 – Apr 11, 2027',
            ],
                [
                'invoice_no' => 'INV-2025-0411',
                'date' => 'Apr 11, 2025',
                'plan' => 'Yearly Plan (Initial Subscription)',
                'amount' => '₦45,000.00',
                'payment_method' => 'Bank Transfer (Verified)',
                'status' => 'Completed',
                'period' => 'Apr 11, 2025 – Apr 11, 2026',
            ],
            ],
            'low_stock_samples' => [
                [
                'item' => 'Toyota Corolla 2008-2013 Front Brake Pads (Akebono)',
                'current_qty' => 2,
                'min_qty' => 15,
                'unit' => 'sets',
            ],
                [
                'item' => 'Toyota Camry Oil Filter (Original Denso)',
                'current_qty' => 4,
                'min_qty' => 20,
                'unit' => 'pcs',
            ],
                [
                'item' => 'KYB Front Shock Absorber (Pair)',
                'current_qty' => 1,
                'min_qty' => 5,
                'unit' => 'pairs',
            ],
            ],
            'expiring_products_samples' => [
            ],
            'store_settings' => [
                'currency' => '₦ NGN (Nigerian Naira)',
                'receipt_footer' => 'Original OEM Toyota, Honda & Nissan auto parts. Electrical parts no returns.',
                'offline_sync' => 'Enabled & Synced',
                'auto_backup' => 'Daily',
                'online_store_url' => 'https://shopkite.store/arewaautoparts',
            ],
        ],
        [
            'id' => 'MCH-1010',
            'name' => 'Kemi Williams',
            'store_name' => 'Lush Cosmetics & Skincare',
            'business_type' => 'Beauty & Personal Care',
            'city' => 'Bodija',
            'state' => 'Oyo',
            'address' => 'Shop 8 Bodija Shopping Mall, Ibadan, Oyo State',
            'phone' => '+234 818 222 3344',
            'email' => 'kemi@lushcosmetics.ng',
            'plan' => '7-Day Free Trial',
            'plan_type' => 'trial',
            'status' => 'trial',
            'status_label' => 'Trial',
            'joined_date' => 'Aug 17, 2026',
            'renewal_date' => 'Aug 24, 2026',
            'total_sales_volume' => '₦480,000',
            'total_orders_count' => 62,
            'terminals_count' => 1,
            'terminals_devices' => [
                'Sunmi V2s Smart Mobile POS',
            ],
            'products_count' => 220,
            'products_running_low' => 5,
            'expiring_products' => 3,
            'out_of_stock_count' => 1,
            'top_moving_category' => 'Vitamin C Serums & Sunscreens',
            'ibr_accessed' => true,
            'ibr_status_label' => 'Trial Explorer (Active)',
            'ibr_last_accessed' => 'Yesterday, 03:20 PM',
            'ibr_access_frequency' => 'Explored during trial',
            'ibr_popular_reports' => [
                'Gross Margin Preview',
                'Top Skincare Categories',
            ],
            'branches_count' => 1,
            'branches' => [
                [
                'name' => 'Lush Cosmetics Bodija',
                'type' => 'Retail Beauty Studio',
                'address' => 'Shop 8 Bodija Shopping Mall, Ibadan',
                'phone' => '+234 818 222 3344',
                'manager' => 'Kemi Williams',
                'terminals' => 1,
                'skus' => 220,
                'status' => 'active',
            ],
            ],
            'staff_count' => 2,
            'staff' => [
                [
                'name' => 'Kemi Williams',
                'role' => 'Lead Esthetician / Owner',
                'branch' => 'Bodija Mall',
                'phone' => '+234 818 222 3344',
                'pin_status' => 'Set',
                'last_login' => 'Today, 09:10 AM',
            ],
                [
                'name' => 'Bisola Aina',
                'role' => 'Beauty Consultant & Cashier',
                'branch' => 'Bodija Mall',
                'phone' => '+234 805 111 2299',
                'pin_status' => 'Set',
                'last_login' => 'Today, 08:45 AM',
            ],
            ],
            'subscription_history' => [
                [
                'invoice_no' => 'INV-2026-TRIAL-110',
                'date' => 'Aug 17, 2026',
                'plan' => '7-Day Free Trial',
                'amount' => '₦0.00',
                'payment_method' => 'Complimentary Trial',
                'status' => 'Active (3 days left)',
                'period' => 'Aug 17, 2026 – Aug 24, 2026',
            ],
            ],
            'low_stock_samples' => [
                [
                'item' => 'CeraVe Foaming Cleanser 473ml',
                'current_qty' => 2,
                'min_qty' => 6,
                'unit' => 'bottles',
            ],
                [
                'item' => 'La Roche-Posay Anthelios SPF50+',
                'current_qty' => 1,
                'min_qty' => 5,
                'unit' => 'bottles',
            ],
            ],
            'expiring_products_samples' => [
                [
                'item' => 'The Ordinary Niacinamide 10% (Batch 26C)',
                'expiry_date' => 'Sep 14, 2026',
                'days_left' => 24,
            ],
            ],
            'store_settings' => [
                'currency' => '₦ NGN (Nigerian Naira)',
                'receipt_footer' => 'Glow naturally with Lush. Unopened products exchangeable within 3 days.',
                'offline_sync' => 'Enabled',
                'auto_backup' => 'Daily',
                'online_store_url' => 'https://shopkite.store/lushcosmetics',
            ],
        ],
    ];

    /**
     * In-memory / curated dataset for Transactions.
     */
    protected static array $transactions = [
        [
            'id' => 'TXN-88401',
            'reference' => 'SK-PAY-9812440',
            'merchant' => 'MegaCare Pharmacy & Supermarket',
            'type' => 'subscription',
            'type_label' => 'Annual Subscription',
            'service_type' => 'subscription',
            'amount' => 45000,
            'amount_formatted' => '₦45,000.00',
            'channel' => 'Paystack Card',
            'date' => 'Aug 18, 2026 11:24 AM',
            'status' => 'successful',
            'customer_email' => 'emeka@megacare.ng'
        ],
        [
            'id' => 'TXN-88402',
            'reference' => 'SK-PAY-9812441',
            'merchant' => 'Sahara Wholesale & Provisions',
            'type' => 'store_order',
            'type_label' => 'Hardware Store Order (2x Sunmi Ken)',
            'service_type' => 'store_order',
            'amount' => 520000,
            'amount_formatted' => '₦520,000.00',
            'channel' => 'Bank Transfer (Verified)',
            'date' => 'Aug 18, 2026 09:40 AM',
            'status' => 'successful',
            'customer_email' => 'amina@saharagroup.ng'
        ],
        [
            'id' => 'TXN-88403',
            'reference' => 'SK-PAY-9812442',
            'merchant' => 'Glamour Luxury Boutique',
            'type' => 'subscription',
            'type_label' => 'Monthly Subscription',
            'service_type' => 'subscription',
            'amount' => 5000,
            'amount_formatted' => '₦5,000.00',
            'channel' => 'Paystack Card',
            'date' => 'Aug 17, 2026 04:15 PM',
            'status' => 'successful',
            'customer_email' => 'folake@glamourboutique.com'
        ],
        [
            'id' => 'TXN-88404',
            'reference' => 'SK-PAY-9812443',
            'merchant' => 'Arewa Auto Spare Parts',
            'type' => 'services',
            'type_label' => 'Onsite Staff Training & Data Migration',
            'service_type' => 'services',
            'amount' => 75000,
            'amount_formatted' => '₦75,000.00',
            'channel' => 'Direct Debit',
            'date' => 'Aug 17, 2026 02:00 PM',
            'status' => 'successful',
            'customer_email' => 'sule@arewaautoparts.ng'
        ],
        [
            'id' => 'TXN-88405',
            'reference' => 'SK-PAY-9812444',
            'merchant' => 'Lekki Gourmet Foods',
            'type' => 'store_order',
            'type_label' => 'Store Hardware (Sunmi Stella + 80mm Roll)',
            'service_type' => 'store_order',
            'amount' => 380000,
            'amount_formatted' => '₦380,000.00',
            'channel' => 'Paystack Card',
            'date' => 'Aug 16, 2026 05:30 PM',
            'status' => 'successful',
            'customer_email' => 'orders@lekkigourmet.ng'
        ],
        [
            'id' => 'TXN-88406',
            'reference' => 'SK-PAY-9812445',
            'merchant' => 'Danfodiyo Mini Mart',
            'type' => 'subscription',
            'type_label' => 'Monthly Subscription',
            'service_type' => 'subscription',
            'amount' => 5000,
            'amount_formatted' => '₦5,000.00',
            'channel' => 'USSD / Transfer',
            'date' => 'Aug 16, 2026 10:11 AM',
            'status' => 'pending',
            'customer_email' => 'hauwa@danfodiyo.ng'
        ],
        [
            'id' => 'TXN-88407',
            'reference' => 'SK-PAY-9812446',
            'merchant' => 'Kano Central Hardware',
            'type' => 'services',
            'type_label' => 'SKU Barcode Generation Service (500 items)',
            'service_type' => 'services',
            'amount' => 25000,
            'amount_formatted' => '₦25,000.00',
            'channel' => 'Paystack Card',
            'date' => 'Aug 15, 2026 03:22 PM',
            'status' => 'successful',
            'customer_email' => 'tariq@kanotools.ng'
        ],
        [
            'id' => 'TXN-88408',
            'reference' => 'SK-PAY-9812447',
            'merchant' => 'Port Harcourt Superstore',
            'type' => 'subscription',
            'type_label' => 'Annual Subscription',
            'service_type' => 'subscription',
            'amount' => 45000,
            'amount_formatted' => '₦45,000.00',
            'channel' => 'Mastercard (Declined)',
            'date' => 'Aug 14, 2026 08:50 AM',
            'status' => 'failed',
            'customer_email' => 'manager@phsuperstore.ng'
        ],
        [
            'id' => 'TXN-88409',
            'reference' => 'SK-PAY-9812448',
            'merchant' => 'Jabi Lake Supermarket & Deli',
            'type' => 'subscription',
            'type_label' => 'Enterprise Multi-Store License (Annual)',
            'service_type' => 'subscription',
            'amount' => 120000,
            'amount_formatted' => '₦120,000.00',
            'channel' => 'Bank Transfer (Verified)',
            'date' => 'Aug 19, 2026 03:15 PM',
            'status' => 'successful',
            'customer_email' => 'finance@jabilakesupermarket.ng'
        ],
        [
            'id' => 'TXN-88410',
            'reference' => 'SK-PAY-9812449',
            'merchant' => 'HealthWay Pharmacy Network',
            'type' => 'store_order',
            'type_label' => 'Hardware (3x 2D Wireless Barcode Scanners)',
            'service_type' => 'store_order',
            'amount' => 105000,
            'amount_formatted' => '₦105,000.00',
            'channel' => 'Paystack Card',
            'date' => 'Aug 19, 2026 01:40 PM',
            'status' => 'successful',
            'customer_email' => 'pharmacy.ops@healthwayng.com'
        ],
        [
            'id' => 'TXN-88411',
            'reference' => 'SK-PAY-9812450',
            'merchant' => 'Crown Electronics & Sound Hub',
            'type' => 'services',
            'type_label' => 'Full Inventory CSV Migration & SKU Clean-up',
            'service_type' => 'services',
            'amount' => 35000,
            'amount_formatted' => '₦35,000.00',
            'channel' => 'Paystack Card',
            'date' => 'Aug 19, 2026 11:05 AM',
            'status' => 'successful',
            'customer_email' => 'accounts@crownelectronics.ng'
        ],
        [
            'id' => 'TXN-88412',
            'reference' => 'SK-PAY-9812451',
            'merchant' => 'Victoria Island Gourmet Bakery',
            'type' => 'subscription',
            'type_label' => 'Monthly Subscription',
            'service_type' => 'subscription',
            'amount' => 5000,
            'amount_formatted' => '₦5,000.00',
            'channel' => 'Paystack Card',
            'date' => 'Aug 19, 2026 09:30 AM',
            'status' => 'successful',
            'customer_email' => 'orders@vigourmetbakery.com'
        ],
        [
            'id' => 'TXN-88413',
            'reference' => 'SK-PAY-9812452',
            'merchant' => 'Alaba Mega Electricals',
            'type' => 'store_order',
            'type_label' => 'Store Hardware (Sunmi D2s All-in-One + Cash Drawer)',
            'service_type' => 'store_order',
            'amount' => 295000,
            'amount_formatted' => '₦295,000.00',
            'channel' => 'Bank Transfer (Verified)',
            'date' => 'Aug 18, 2026 04:55 PM',
            'status' => 'successful',
            'customer_email' => 'chukwudi@alabamega.ng'
        ],
        [
            'id' => 'TXN-88414',
            'reference' => 'SK-PAY-9812453',
            'merchant' => 'Royal Touch Unisex Salon & Spa',
            'type' => 'subscription',
            'type_label' => 'Annual Subscription',
            'service_type' => 'subscription',
            'amount' => 45000,
            'amount_formatted' => '₦45,000.00',
            'channel' => 'Visa Card (Paystack)',
            'date' => 'Aug 18, 2026 02:10 PM',
            'status' => 'successful',
            'customer_email' => 'tosin@royaltouchspa.ng'
        ],
        [
            'id' => 'TXN-88415',
            'reference' => 'SK-PAY-9812454',
            'merchant' => 'Grand Central Butchery & Cold Room',
            'type' => 'services',
            'type_label' => 'Custom Receipt Branding & Thermal Template Setup',
            'service_type' => 'services',
            'amount' => 15000,
            'amount_formatted' => '₦15,000.00',
            'channel' => 'USSD / Transfer',
            'date' => 'Aug 18, 2026 12:20 PM',
            'status' => 'successful',
            'customer_email' => 'meat@grandcentralcoldroom.ng'
        ],
        [
            'id' => 'TXN-88416',
            'reference' => 'SK-PAY-9812455',
            'merchant' => 'Abuja Fresh Veggies Mart',
            'type' => 'subscription',
            'type_label' => 'Monthly Subscription',
            'service_type' => 'subscription',
            'amount' => 5000,
            'amount_formatted' => '₦5,000.00',
            'channel' => 'Mastercard',
            'date' => 'Aug 17, 2026 06:40 PM',
            'status' => 'pending',
            'customer_email' => 'aisha@abujafreshveggies.ng'
        ],
        [
            'id' => 'TXN-88417',
            'reference' => 'SK-PAY-9812456',
            'merchant' => 'Enugu Building Materials Mart',
            'type' => 'store_order',
            'type_label' => 'Hardware (5x 80mm Thermal Receipt Rolls + 1 Scanner)',
            'service_type' => 'store_order',
            'amount' => 42000,
            'amount_formatted' => '₦42,000.00',
            'channel' => 'Paystack Card',
            'date' => 'Aug 17, 2026 03:25 PM',
            'status' => 'successful',
            'customer_email' => 'godwin@enugubuildingmart.ng'
        ],
        [
            'id' => 'TXN-88418',
            'reference' => 'SK-PAY-9812457',
            'merchant' => 'Dutse Regional Farm Hub',
            'type' => 'services',
            'type_label' => 'Multi-Terminal Network & Local Server Setup',
            'service_type' => 'services',
            'amount' => 60000,
            'amount_formatted' => '₦60,000.00',
            'channel' => 'Direct Bank Transfer',
            'date' => 'Aug 17, 2026 10:15 AM',
            'status' => 'successful',
            'customer_email' => 'ibrahim@dutsefarmhub.ng'
        ],
        [
            'id' => 'TXN-88419',
            'reference' => 'SK-PAY-9812458',
            'merchant' => 'Silvercrest Wine & Liquor Store',
            'type' => 'subscription',
            'type_label' => 'Annual Subscription',
            'service_type' => 'subscription',
            'amount' => 45000,
            'amount_formatted' => '₦45,000.00',
            'channel' => 'Paystack Card',
            'date' => 'Aug 16, 2026 08:30 PM',
            'status' => 'successful',
            'customer_email' => 'orders@silvercrestwines.ng'
        ],
        [
            'id' => 'TXN-88420',
            'reference' => 'SK-PAY-9812459',
            'merchant' => 'Ibadan Central Footwear Mart',
            'type' => 'store_order',
            'type_label' => 'Hardware (Sunmi V2 Pro Handheld POS Terminal)',
            'service_type' => 'store_order',
            'amount' => 175000,
            'amount_formatted' => '₦175,000.00',
            'channel' => 'Paystack Card',
            'date' => 'Aug 16, 2026 02:45 PM',
            'status' => 'successful',
            'customer_email' => 'sales@ibadanfootwear.ng'
        ],
        [
            'id' => 'TXN-88421',
            'reference' => 'SK-PAY-9812460',
            'merchant' => 'Oregun Industrial Tools & Fasteners',
            'type' => 'services',
            'type_label' => '1,200 Item Barcode Label Printing & SKU Tagging',
            'service_type' => 'services',
            'amount' => 48000,
            'amount_formatted' => '₦48,000.00',
            'channel' => 'Bank Transfer (Verified)',
            'date' => 'Aug 16, 2026 11:30 AM',
            'status' => 'successful',
            'customer_email' => 'store@oreguntools.ng'
        ],
        [
            'id' => 'TXN-88422',
            'reference' => 'SK-PAY-9812461',
            'merchant' => 'Lush Green Florals & Decor',
            'type' => 'subscription',
            'type_label' => 'Monthly Subscription',
            'service_type' => 'subscription',
            'amount' => 5000,
            'amount_formatted' => '₦5,000.00',
            'channel' => 'USSD / Transfer',
            'date' => 'Aug 15, 2026 04:10 PM',
            'status' => 'successful',
            'customer_email' => 'decor@lushgreenflorals.ng'
        ],
        [
            'id' => 'TXN-88423',
            'reference' => 'SK-PAY-9812462',
            'merchant' => 'Kaduna Textiles & Haberdashery',
            'type' => 'subscription',
            'type_label' => 'Annual Subscription',
            'service_type' => 'subscription',
            'amount' => 45000,
            'amount_formatted' => '₦45,000.00',
            'channel' => 'Bank Transfer (Verified)',
            'date' => 'Aug 15, 2026 01:20 PM',
            'status' => 'successful',
            'customer_email' => 'textiles@kadunahub.ng'
        ],
        [
            'id' => 'TXN-88424',
            'reference' => 'SK-PAY-9812463',
            'merchant' => 'Gbagada Family Clinic Dispensary',
            'type' => 'store_order',
            'type_label' => 'Hardware (Desktop Receipt Printer + Scanner Stand)',
            'service_type' => 'store_order',
            'amount' => 68000,
            'amount_formatted' => '₦68,000.00',
            'channel' => 'Paystack Card',
            'date' => 'Aug 15, 2026 09:50 AM',
            'status' => 'successful',
            'customer_email' => 'dispensary@gbagadaclinic.org'
        ],
        [
            'id' => 'TXN-88425',
            'reference' => 'SK-PAY-9812464',
            'merchant' => 'Surulere Bookshop & Stationery',
            'type' => 'subscription',
            'type_label' => 'Monthly Subscription',
            'service_type' => 'subscription',
            'amount' => 5000,
            'amount_formatted' => '₦5,000.00',
            'channel' => 'Mastercard (Declined)',
            'date' => 'Aug 14, 2026 06:15 PM',
            'status' => 'failed',
            'customer_email' => 'books@surulerebooks.ng'
        ],
        [
            'id' => 'TXN-88426',
            'reference' => 'SK-PAY-9812465',
            'merchant' => 'Calabar Sea Foods Wholesale Depot',
            'type' => 'services',
            'type_label' => 'Staff Onboarding & POS Register Training (6 Agents)',
            'service_type' => 'services',
            'amount' => 50000,
            'amount_formatted' => '₦50,000.00',
            'channel' => 'Paystack Card',
            'date' => 'Aug 14, 2026 02:00 PM',
            'status' => 'successful',
            'customer_email' => 'info@calabarseafoods.ng'
        ],
        [
            'id' => 'TXN-88427',
            'reference' => 'SK-PAY-9812466',
            'merchant' => 'Ikeja Digital Gadget Hub',
            'type' => 'store_order',
            'type_label' => 'Hardware (Sunmi T2 Mini Touch POS + Cash Drawer)',
            'service_type' => 'store_order',
            'amount' => 310000,
            'amount_formatted' => '₦310,000.00',
            'channel' => 'Bank Transfer (Verified)',
            'date' => 'Aug 14, 2026 11:10 AM',
            'status' => 'successful',
            'customer_email' => 'admin@ikejadigitalhub.ng'
        ],
        [
            'id' => 'TXN-88428',
            'reference' => 'SK-PAY-9812467',
            'merchant' => 'Benin Kingdom Tiles & Sanitary',
            'type' => 'subscription',
            'type_label' => 'Annual Subscription',
            'service_type' => 'subscription',
            'amount' => 45000,
            'amount_formatted' => '₦45,000.00',
            'channel' => 'Visa Card (Paystack)',
            'date' => 'Aug 13, 2026 05:40 PM',
            'status' => 'successful',
            'customer_email' => 'tiles@beninkingdom.ng'
        ],
        [
            'id' => 'TXN-88429',
            'reference' => 'SK-PAY-9812468',
            'merchant' => 'Onitsha Main Market Cosmetics Hub',
            'type' => 'subscription',
            'type_label' => 'Monthly Subscription',
            'service_type' => 'subscription',
            'amount' => 5000,
            'amount_formatted' => '₦5,000.00',
            'channel' => 'USSD / Transfer',
            'date' => 'Aug 13, 2026 01:25 PM',
            'status' => 'successful',
            'customer_email' => 'cosmetics@onitshamarket.ng'
        ],
        [
            'id' => 'TXN-88430',
            'reference' => 'SK-PAY-9812469',
            'merchant' => 'Asaba Modern Supermarket',
            'type' => 'store_order',
            'type_label' => 'Hardware (4x Sunmi Bluetooth 58mm Printers)',
            'service_type' => 'store_order',
            'amount' => 160000,
            'amount_formatted' => '₦160,000.00',
            'channel' => 'Bank Transfer (Verified)',
            'date' => 'Aug 13, 2026 10:00 AM',
            'status' => 'successful',
            'customer_email' => 'manager@asabamodern.ng'
        ],
        [
            'id' => 'TXN-88431',
            'reference' => 'SK-PAY-9812470',
            'merchant' => 'Warri Oilfield Safety & Gear',
            'type' => 'services',
            'type_label' => 'Bulk Product Cataloging & Serial Number Setup',
            'service_type' => 'services',
            'amount' => 40000,
            'amount_formatted' => '₦40,000.00',
            'channel' => 'Direct Debit',
            'date' => 'Aug 12, 2026 04:30 PM',
            'status' => 'successful',
            'customer_email' => 'safety@warrioilfieldgear.ng'
        ],
        [
            'id' => 'TXN-88432',
            'reference' => 'SK-PAY-9812471',
            'merchant' => 'Sokoto Grain & Flour Wholesalers',
            'type' => 'subscription',
            'type_label' => 'Annual Subscription',
            'service_type' => 'subscription',
            'amount' => 45000,
            'amount_formatted' => '₦45,000.00',
            'channel' => 'Bank Transfer (Verified)',
            'date' => 'Aug 12, 2026 02:15 PM',
            'status' => 'successful',
            'customer_email' => 'grain@sokotowholesalers.ng'
        ],
        [
            'id' => 'TXN-88433',
            'reference' => 'SK-PAY-9812472',
            'merchant' => 'Ajah Prime Pharmacy & Baby Care',
            'type' => 'store_order',
            'type_label' => 'Hardware (Barcode Scanner + 10x Receipt Paper Rolls)',
            'service_type' => 'store_order',
            'amount' => 55000,
            'amount_formatted' => '₦55,000.00',
            'channel' => 'Paystack Card',
            'date' => 'Aug 12, 2026 11:45 AM',
            'status' => 'successful',
            'customer_email' => 'orders@ajahprimepharmacy.ng'
        ],
        [
            'id' => 'TXN-88434',
            'reference' => 'SK-PAY-9812473',
            'merchant' => 'Yaba Tech Gadget Repair & Parts',
            'type' => 'subscription',
            'type_label' => 'Monthly Subscription',
            'service_type' => 'subscription',
            'amount' => 5000,
            'amount_formatted' => '₦5,000.00',
            'channel' => 'Paystack Card',
            'date' => 'Aug 11, 2026 06:50 PM',
            'status' => 'successful',
            'customer_email' => 'repairs@yabatechgadgets.ng'
        ],
        [
            'id' => 'TXN-88435',
            'reference' => 'SK-PAY-9812474',
            'merchant' => 'Akure Central Agro-Chemicals',
            'type' => 'services',
            'type_label' => 'Onsite Inventory Reconciliation & Staff Workshop',
            'service_type' => 'services',
            'amount' => 65000,
            'amount_formatted' => '₦65,000.00',
            'channel' => 'Bank Transfer (Verified)',
            'date' => 'Aug 11, 2026 03:00 PM',
            'status' => 'successful',
            'customer_email' => 'agro@akurechemicals.ng'
        ],
        [
            'id' => 'TXN-88436',
            'reference' => 'SK-PAY-9812475',
            'merchant' => 'Magodo Lifestyle Mart & Bakery',
            'type' => 'subscription',
            'type_label' => 'Annual Subscription',
            'service_type' => 'subscription',
            'amount' => 45000,
            'amount_formatted' => '₦45,000.00',
            'channel' => 'Paystack Card',
            'date' => 'Aug 11, 2026 10:20 AM',
            'status' => 'successful',
            'customer_email' => 'mart@magodolifestyle.ng'
        ],
        [
            'id' => 'TXN-88437',
            'reference' => 'SK-PAY-9812476',
            'merchant' => 'Ikorodu Motor Spares & Batteries',
            'type' => 'store_order',
            'type_label' => 'Hardware (Sunmi Desktop POS Terminal + Scanner)',
            'service_type' => 'store_order',
            'amount' => 240000,
            'amount_formatted' => '₦240,000.00',
            'channel' => 'Paystack Card',
            'date' => 'Aug 10, 2026 04:15 PM',
            'status' => 'successful',
            'customer_email' => 'spares@ikorodubatteries.ng'
        ],
        [
            'id' => 'TXN-88438',
            'reference' => 'SK-PAY-9812477',
            'merchant' => 'Jos Highland Cold Stores & Dairy',
            'type' => 'subscription',
            'type_label' => 'Monthly Subscription',
            'service_type' => 'subscription',
            'amount' => 5000,
            'amount_formatted' => '₦5,000.00',
            'channel' => 'USSD / Transfer',
            'date' => 'Aug 10, 2026 01:10 PM',
            'status' => 'pending',
            'customer_email' => 'dairy@joshighland.ng'
        ],
        [
            'id' => 'TXN-88439',
            'reference' => 'SK-PAY-9812478',
            'merchant' => 'Festac Town Electronics Superstore',
            'type' => 'services',
            'type_label' => 'Custom ERP & ShopKite API Connector Setup',
            'service_type' => 'services',
            'amount' => 85000,
            'amount_formatted' => '₦85,000.00',
            'channel' => 'Bank Transfer (Verified)',
            'date' => 'Aug 10, 2026 10:00 AM',
            'status' => 'successful',
            'customer_email' => 'erp@festacelectronics.ng'
        ],
        [
            'id' => 'TXN-88440',
            'reference' => 'SK-PAY-9812479',
            'merchant' => 'Abule Egba Wholesale Provisions Hub',
            'type' => 'subscription',
            'type_label' => 'Annual Subscription',
            'service_type' => 'subscription',
            'amount' => 45000,
            'amount_formatted' => '₦45,000.00',
            'channel' => 'Paystack Card',
            'date' => 'Aug 09, 2026 02:40 PM',
            'status' => 'successful',
            'customer_email' => 'provisions@abuleegbahub.ng'
        ]
    ];

    /**
     * In-memory / curated dataset for Enterprise & Vendor Leads.
     * Captures email addresses, phone numbers, company profiles, and invoice activity
     * for vendors and companies sending or receiving Free Invoices.
     */
    protected static array $enterpriseLeads = [
        [
            'id' => 'ENT-1001',
            'company_name' => 'Dangote Sugar Refinery Plc',
            'contact_person' => 'Alhaji Mansur Garba',
            'contact_role' => 'Procurement & Logistics Director',
            'email' => 'procurement@dangotesugar.com.ng',
            'phone' => '+234 803 451 9820',
            'role' => 'sender',
            'role_label' => 'Invoice Sender (Vendor)',
            'industry' => 'FMCG & Food Processing',
            'location' => 'Apapa Port Industrial Area, Lagos',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'total_invoices' => 24,
            'total_volume' => 48500000,
            'total_volume_formatted' => '₦48,500,000.00',
            'latest_invoice_no' => 'INV-2026-9041',
            'latest_invoice_date' => 'Aug 21, 2026',
            'source' => 'Free Invoice Generator',
            'status' => 'high_volume',
            'status_label' => 'High-Volume B2B',
            'created_at' => '2026-08-21 09:15:00',
            'notes' => 'Generates weekly bulk delivery invoices for commercial distributors across the South-West region.'
        ],
        [
            'id' => 'ENT-1002',
            'company_name' => 'Nestle Nigeria Distribution Hub',
            'contact_person' => 'Kemi Adebayo-Ojo',
            'contact_role' => 'Regional Key Account Manager',
            'email' => 'distrib.orders@ng.nestle.com',
            'phone' => '+234 802 119 4001',
            'role' => 'sender',
            'role_label' => 'Invoice Sender (Vendor)',
            'industry' => 'Food, Beverage & Nutrition',
            'location' => 'Ilupeju Industrial Estate, Lagos',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'total_invoices' => 38,
            'total_volume' => 64200000,
            'total_volume_formatted' => '₦64,200,000.00',
            'latest_invoice_no' => 'INV-2026-9038',
            'latest_invoice_date' => 'Aug 21, 2026',
            'source' => 'Free Invoice Generator',
            'status' => 'converted',
            'status_label' => 'Converted Merchant',
            'created_at' => '2026-08-21 08:30:00',
            'notes' => 'High-frequency supplier supplying Maggi, Milo, and Golden Morn to over 150 registered ShopKite retail stores.'
        ],
        [
            'id' => 'ENT-1003',
            'company_name' => 'Emzor Pharmaceuticals Industries Ltd',
            'contact_person' => 'Dr. Chinedu Okafor',
            'contact_role' => 'Wholesale Supply Lead',
            'email' => 'hospital.supplies@emzorpharma.com',
            'phone' => '+234 803 772 3144',
            'role' => 'sender',
            'role_label' => 'Invoice Sender (Vendor)',
            'industry' => 'Pharmaceuticals & OTC Medicine',
            'location' => 'Ajao Estate, Isolo, Lagos',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'total_invoices' => 19,
            'total_volume' => 29650000,
            'total_volume_formatted' => '₦29,650,000.00',
            'latest_invoice_no' => 'INV-2026-9022',
            'latest_invoice_date' => 'Aug 20, 2026',
            'source' => 'Free Invoice Generator',
            'status' => 'high_volume',
            'status_label' => 'High-Volume B2B',
            'created_at' => '2026-08-20 16:45:00',
            'notes' => 'Issues direct invoices for wholesale paracetamol, multivitamins, and medical supplies to pharmacy merchants.'
        ],
        [
            'id' => 'ENT-1004',
            'company_name' => 'Fidson Healthcare Wholesale Division',
            'contact_person' => 'Mrs. Toyin Balogun',
            'contact_role' => 'Corporate Procurement Manager',
            'email' => 'procurement@fidson.com',
            'phone' => '+234 805 600 2210',
            'role' => 'receiver',
            'role_label' => 'Invoice Receiver (Client / Buyer)',
            'industry' => 'Healthcare & Institutional Buyer',
            'location' => 'Ikorodu Road, Obanikoro, Lagos',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'total_invoices' => 12,
            'total_volume' => 18800000,
            'total_volume_formatted' => '₦18,800,000.00',
            'latest_invoice_no' => 'INV-2026-8995',
            'latest_invoice_date' => 'Aug 20, 2026',
            'source' => 'Free Invoice Recipient (Billed Client)',
            'status' => 'contacted',
            'status_label' => 'Contacted / Pitch Sent',
            'created_at' => '2026-08-20 14:10:00',
            'notes' => 'Received multiple invoices for raw packaging materials and warehousing transport. Scheduled for Enterprise POS demo.'
        ],
        [
            'id' => 'ENT-1005',
            'company_name' => 'Prime Logistics & Cold Chain Ltd',
            'contact_person' => 'Ibrahim Danjuma',
            'contact_role' => 'Operations & Billing Manager',
            'email' => 'billing@primelogistics.ng',
            'phone' => '+234 818 901 3340',
            'role' => 'sender',
            'role_label' => 'Invoice Sender (Vendor)',
            'industry' => 'Haulage, Fleet & Cold Chain Logistics',
            'location' => 'Oregun Industrial Area, Ikeja, Lagos',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'total_invoices' => 15,
            'total_volume' => 14950000,
            'total_volume_formatted' => '₦14,950,000.00',
            'latest_invoice_no' => 'INV-2026-8971',
            'latest_invoice_date' => 'Aug 19, 2026',
            'source' => 'Free Invoice Generator',
            'status' => 'b2b_prospect',
            'status_label' => 'B2B Prospect',
            'created_at' => '2026-08-19 11:20:00',
            'notes' => 'Transports cold perishables for supermarket chains. Seeking automated recurring invoicing and driver receipting.'
        ],
        [
            'id' => 'ENT-1006',
            'company_name' => 'Seven-Up Bottling Co. Regional Partner',
            'contact_person' => 'Godwin Nwachukwu',
            'contact_role' => 'Depot Accounts Head',
            'email' => 'ap-invoices@7updistrib.ng',
            'phone' => '+234 803 992 5180',
            'role' => 'receiver',
            'role_label' => 'Invoice Receiver (Client / Buyer)',
            'industry' => 'Beverages & Commercial Bottling',
            'location' => 'Trans-Amadi Industrial Layout, Port Harcourt',
            'city' => 'Port Harcourt',
            'state' => 'Rivers',
            'total_invoices' => 9,
            'total_volume' => 15400000,
            'total_volume_formatted' => '₦15,400,000.00',
            'latest_invoice_no' => 'INV-2026-8950',
            'latest_invoice_date' => 'Aug 19, 2026',
            'source' => 'Free Invoice Recipient (Billed Client)',
            'status' => 'captured',
            'status_label' => 'Captured / New',
            'created_at' => '2026-08-19 09:05:00',
            'notes' => 'Corporate recipient of supplier invoices for PET preforms, crates, and warehouse forklift parts.'
        ],
        [
            'id' => 'ENT-1007',
            'company_name' => 'Mikano International Heavy Supplies',
            'contact_person' => 'Fadi El-Hassan',
            'contact_role' => 'Commercial Sales & Projects VP',
            'email' => 'power.sales@mikanointernational.com',
            'phone' => '+234 807 440 9811',
            'role' => 'sender',
            'role_label' => 'Invoice Sender (Vendor)',
            'industry' => 'Power, Heavy Machinery & Steel',
            'location' => 'Plot 34/35 Acme Road, Ogba, Ikeja, Lagos',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'total_invoices' => 8,
            'total_volume' => 72100000,
            'total_volume_formatted' => '₦72,100,000.00',
            'latest_invoice_no' => 'INV-2026-8933',
            'latest_invoice_date' => 'Aug 18, 2026',
            'source' => 'Free Invoice Generator',
            'status' => 'high_volume',
            'status_label' => 'High-Volume B2B',
            'created_at' => '2026-08-18 15:30:00',
            'notes' => 'Issues generator installation & heavy equipment spare parts invoices to large commercial supermarkets.'
        ],
        [
            'id' => 'ENT-1008',
            'company_name' => 'Honeywell Flour Mills Bulk Depot',
            'contact_person' => 'Rasheed Alade',
            'contact_role' => 'Trade & Distribution Supervisor',
            'email' => 'trade-invoices@honeywellflour.com',
            'phone' => '+234 809 321 6655',
            'role' => 'sender',
            'role_label' => 'Invoice Sender (Vendor)',
            'industry' => 'Grain Milling & Bakery Ingredients',
            'location' => 'Tin Can Island Port Access Road, Lagos',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'total_invoices' => 22,
            'total_volume' => 26750000,
            'total_volume_formatted' => '₦26,750,000.00',
            'latest_invoice_no' => 'INV-2026-8910',
            'latest_invoice_date' => 'Aug 18, 2026',
            'source' => 'Free Invoice Generator',
            'status' => 'converted',
            'status_label' => 'Converted Merchant',
            'created_at' => '2026-08-18 13:15:00',
            'notes' => 'Bulk flour, semolina, and wheat bran supplier for over 40 retail bakeries and grocery stores.'
        ],
        [
            'id' => 'ENT-1009',
            'company_name' => 'Golden Guinea Breweries Partner',
            'contact_person' => 'Uchechi Kanu',
            'contact_role' => 'Supply Chain Supervisor',
            'email' => 'supplychain@goldenguinea.ng',
            'phone' => '+234 802 887 1209',
            'role' => 'receiver',
            'role_label' => 'Invoice Receiver (Client / Buyer)',
            'industry' => 'Brewing & Beverage Retail',
            'location' => 'Aba Road Industrial Zone, Umuahia, Abia',
            'city' => 'Umuahia',
            'state' => 'Abia',
            'total_invoices' => 7,
            'total_volume' => 8300000,
            'total_volume_formatted' => '₦8,300,000.00',
            'latest_invoice_no' => 'INV-2026-8884',
            'latest_invoice_date' => 'Aug 17, 2026',
            'source' => 'Free Invoice Recipient (Billed Client)',
            'status' => 'captured',
            'status_label' => 'Captured / New',
            'created_at' => '2026-08-17 10:40:00',
            'notes' => 'Received maintenance invoices for brewing equipment. Interested in connecting POS system with supplier portal.'
        ],
        [
            'id' => 'ENT-1010',
            'company_name' => 'May & Baker Nigeria PLC',
            'contact_person' => 'Folashade Adeleke',
            'contact_role' => 'Institutional Sales Lead',
            'email' => 'orders@may-baker.com',
            'phone' => '+234 803 550 8821',
            'role' => 'sender',
            'role_label' => 'Invoice Sender (Vendor)',
            'industry' => 'Pharmaceuticals & Health Products',
            'location' => '3/5 Sapara Street, Industrial Estate, Ikeja',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'total_invoices' => 16,
            'total_volume' => 24200000,
            'total_volume_formatted' => '₦24,200,000.00',
            'latest_invoice_no' => 'INV-2026-8860',
            'latest_invoice_date' => 'Aug 17, 2026',
            'source' => 'Free Invoice Generator',
            'status' => 'b2b_prospect',
            'status_label' => 'B2B Prospect',
            'created_at' => '2026-08-17 08:50:00',
            'notes' => 'Distributes M&B branded medications, vaccine packs, and infant formula across regional hubs.'
        ],
        [
            'id' => 'ENT-1011',
            'company_name' => 'Chi Limited Regional Depot',
            'contact_person' => 'Emeka Ezeji',
            'contact_role' => 'Commercial Billing Supervisor',
            'email' => 'vendor-billing@chilimited.com',
            'phone' => '+234 816 774 2005',
            'role' => 'sender',
            'role_label' => 'Invoice Sender (Vendor)',
            'industry' => 'Fruit Juice, Dairy & Snacks',
            'location' => '14 Chivita Avenue, Ajao Estate, Lagos',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'total_invoices' => 28,
            'total_volume' => 38800000,
            'total_volume_formatted' => '₦38,800,000.00',
            'latest_invoice_no' => 'INV-2026-8845',
            'latest_invoice_date' => 'Aug 16, 2026',
            'source' => 'Free Invoice Generator',
            'status' => 'high_volume',
            'status_label' => 'High-Volume B2B',
            'created_at' => '2026-08-16 14:00:00',
            'notes' => 'Supplies Chivita, Hollandia Yoghurt, and SuperBite snacks to supermarkets and mini-marts nationwide.'
        ],
        [
            'id' => 'ENT-1012',
            'company_name' => 'Bua Foods Vendor Network',
            'contact_person' => 'Mustapha Bello',
            'contact_role' => 'Key Account Executive',
            'email' => 'vendor-invoices@buafoods.com',
            'phone' => '+234 803 124 9900',
            'role' => 'sender',
            'role_label' => 'Invoice Sender (Vendor)',
            'industry' => 'Edible Oils, Pasta & Sugar',
            'location' => 'Bua Towers, Adetokunbo Ademola, Victoria Island',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'total_invoices' => 31,
            'total_volume' => 51900000,
            'total_volume_formatted' => '₦51,900,000.00',
            'latest_invoice_no' => 'INV-2026-8812',
            'latest_invoice_date' => 'Aug 16, 2026',
            'source' => 'Free Invoice Generator',
            'status' => 'converted',
            'status_label' => 'Converted Merchant',
            'created_at' => '2026-08-16 11:20:00',
            'notes' => 'Major supplier for Bua Pasta, Bua Rice, and refined sugar. Directly integrated with ShopKite inventory catalog.'
        ],
        [
            'id' => 'ENT-1013',
            'company_name' => 'Julius Berger Facility Maintenance Vendor',
            'contact_person' => 'Engr. Segun Williams',
            'contact_role' => 'Procurement & Subcontracting Lead',
            'email' => 'contracts@jb-facilities.com',
            'phone' => '+234 809 881 7420',
            'role' => 'sender',
            'role_label' => 'Invoice Sender (Vendor)',
            'industry' => 'Civil Engineering, Hardware & Spares',
            'location' => 'Utako District, Abuja FCT',
            'city' => 'Abuja',
            'state' => 'FCT',
            'total_invoices' => 11,
            'total_volume' => 35600000,
            'total_volume_formatted' => '₦35,600,000.00',
            'latest_invoice_no' => 'INV-2026-8790',
            'latest_invoice_date' => 'Aug 15, 2026',
            'source' => 'Free Invoice Generator',
            'status' => 'contacted',
            'status_label' => 'Contacted / Pitch Sent',
            'created_at' => '2026-08-15 16:30:00',
            'notes' => 'Issues commercial invoices for construction materials, site plumbing, and industrial electrical components.'
        ],
        [
            'id' => 'ENT-1014',
            'company_name' => 'Eko Supreme Resources Corp',
            'contact_person' => 'Ngozi Nnamdi',
            'contact_role' => 'Accounts Payable Manager',
            'email' => 'accounts.payable@ekosupreme.com',
            'phone' => '+234 803 331 8765',
            'role' => 'receiver',
            'role_label' => 'Invoice Receiver (Client / Buyer)',
            'industry' => 'Household Cleaning & Detergents',
            'location' => 'Agbara Industrial Estate, Ogun State',
            'city' => 'Agbara',
            'state' => 'Ogun',
            'total_invoices' => 14,
            'total_volume' => 16450000,
            'total_volume_formatted' => '₦16,450,000.00',
            'latest_invoice_no' => 'INV-2026-8762',
            'latest_invoice_date' => 'Aug 15, 2026',
            'source' => 'Free Invoice Recipient (Billed Client)',
            'status' => 'b2b_prospect',
            'status_label' => 'B2B Prospect',
            'created_at' => '2026-08-15 13:45:00',
            'notes' => 'Makers of So Klin and Supreme detergents. Corporate client receiving raw materials and packaging invoices.'
        ],
        [
            'id' => 'ENT-1015',
            'company_name' => 'Flour Mills of Nigeria Retail Hub',
            'contact_person' => 'Suleiman Abubakar',
            'contact_role' => 'National Retail Sales Manager',
            'email' => 'invoices@fmnplc.com',
            'phone' => '+234 802 990 4321',
            'role' => 'sender',
            'role_label' => 'Invoice Sender (Vendor)',
            'industry' => 'Agro-Allied, Golden Penny & Feeds',
            'location' => '1 Golden Penny Place, Wharf Road, Apapa, Lagos',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'total_invoices' => 26,
            'total_volume' => 44500000,
            'total_volume_formatted' => '₦44,500,000.00',
            'latest_invoice_no' => 'INV-2026-8740',
            'latest_invoice_date' => 'Aug 14, 2026',
            'source' => 'Free Invoice Generator',
            'status' => 'high_volume',
            'status_label' => 'High-Volume B2B',
            'created_at' => '2026-08-14 10:10:00',
            'notes' => 'Supplies Golden Penny noodles, pasta, sugar, and livestock feeds to retail stores across Nigeria.'
        ],
        [
            'id' => 'ENT-1016',
            'company_name' => 'Sahara Energy Procurement Vendor',
            'contact_person' => 'Tarebi Lawson',
            'contact_role' => 'Vendor Relations Lead',
            'email' => 'vendor-bills@sahara-energy.com',
            'phone' => '+234 803 661 5400',
            'role' => 'receiver',
            'role_label' => 'Invoice Receiver (Client / Buyer)',
            'industry' => 'Energy, Petroleum & Fleet Services',
            'location' => '7A Oyster Close, Victoria Island, Lagos',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'total_invoices' => 10,
            'total_volume' => 48700000,
            'total_volume_formatted' => '₦48,700,000.00',
            'latest_invoice_no' => 'INV-2026-8715',
            'latest_invoice_date' => 'Aug 14, 2026',
            'source' => 'Free Invoice Recipient (Billed Client)',
            'status' => 'high_volume',
            'status_label' => 'High-Volume B2B',
            'created_at' => '2026-08-14 08:30:00',
            'notes' => 'Corporate client receiving retail fleet fueling, office catering, and industrial safety equipment invoices.'
        ],
        [
            'id' => 'ENT-1017',
            'company_name' => 'Nestlé Nigeria Distribution Hub',
            'contact_person' => 'Segun Adebayo',
            'contact_role' => 'National Key Account Manager',
            'email' => 'distribution@ng.nestle.com',
            'phone' => '+234 803 221 4455',
            'role' => 'sender',
            'role_label' => 'Invoice Sender (Vendor)',
            'industry' => 'Food, Beverage & Infant Nutrition',
            'location' => 'Plot 7/8 Industrial Layout, Ota, Ogun State',
            'city' => 'Ota',
            'state' => 'Ogun',
            'total_invoices' => 38,
            'total_volume' => 74200000,
            'total_volume_formatted' => '₦74,200,000.00',
            'latest_invoice_no' => 'INV-2026-9112',
            'latest_invoice_date' => 'Aug 22, 2026',
            'source' => 'Free Invoice Generator',
            'status' => 'high_volume',
            'status_label' => 'High-Volume B2B',
            'created_at' => '2026-08-22 07:45:00',
            'notes' => 'Dispatches bulk Milo, Maggi, Golden Morn, and Nescafé invoices to supermarket distributors nationwide.'
        ],
        [
            'id' => 'ENT-1018',
            'company_name' => 'Eko Hotel & Suites Hospitality Supply',
            'contact_person' => 'Francine Dubois',
            'contact_role' => 'Head of Corporate Procurement',
            'email' => 'purchasing@ekohotels.com',
            'phone' => '+234 802 888 1199',
            'role' => 'receiver',
            'role_label' => 'Invoice Receiver (Client / Buyer)',
            'industry' => 'Hospitality, Tourism & Event Banquets',
            'location' => 'Plot 1415 Adetokunbo Ademola Street, Victoria Island, Lagos',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'total_invoices' => 29,
            'total_volume' => 61800000,
            'total_volume_formatted' => '₦61,800,000.00',
            'latest_invoice_no' => 'INV-2026-9098',
            'latest_invoice_date' => 'Aug 21, 2026',
            'source' => 'Free Invoice Recipient (Billed Client)',
            'status' => 'high_volume',
            'status_label' => 'High-Volume B2B',
            'created_at' => '2026-08-21 14:20:00',
            'notes' => 'Processes heavy weekly invoices for fresh produce, imported meats, bakery ingredients, and banquet wines.'
        ],
        [
            'id' => 'ENT-1019',
            'company_name' => 'Chi Limited Juice & Dairy Logistics',
            'contact_person' => 'Kenechukwu Obi',
            'contact_role' => 'Regional Logistics Coordinator',
            'email' => 'sales-invoicing@chilimited.com',
            'phone' => '+234 814 550 9922',
            'role' => 'sender',
            'role_label' => 'Invoice Sender (Vendor)',
            'industry' => 'Beverages, Juice & Dairy Products',
            'location' => '14 Chivita Avenue, Ajao Estate, Lagos',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'total_invoices' => 31,
            'total_volume' => 52300000,
            'total_volume_formatted' => '₦52,300,000.00',
            'latest_invoice_no' => 'INV-2026-9076',
            'latest_invoice_date' => 'Aug 20, 2026',
            'source' => 'Free Invoice Generator',
            'status' => 'converted',
            'status_label' => 'Converted Merchant',
            'created_at' => '2026-08-20 11:30:00',
            'notes' => 'Supplies Chivita 100%, Chi Exotic, and Hollandia Yoghurt to major modern trade supermarket accounts.'
        ],
        [
            'id' => 'ENT-1020',
            'company_name' => 'SPAR Market Nigeria Central Buying Group',
            'contact_person' => 'Prakash Menon',
            'contact_role' => 'Central Sourcing Director',
            'email' => 'vendor-relations@sparnigeria.com',
            'phone' => '+234 803 777 6620',
            'role' => 'receiver',
            'role_label' => 'Invoice Receiver (Client / Buyer)',
            'industry' => 'Hypermarket, Grocery & Electronics Retail',
            'location' => 'Guru Plaza, Lekki Phase 1, Lagos',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'total_invoices' => 45,
            'total_volume' => 112500000,
            'total_volume_formatted' => '₦112,500,000.00',
            'latest_invoice_no' => 'INV-2026-9140',
            'latest_invoice_date' => 'Aug 22, 2026',
            'source' => 'Free Invoice Recipient (Billed Client)',
            'status' => 'high_volume',
            'status_label' => 'High-Volume B2B',
            'created_at' => '2026-08-22 10:15:00',
            'notes' => 'Receives thousands of direct vendor invoices monthly across 14 hypermarket stores in Nigeria.'
        ],
        [
            'id' => 'ENT-1021',
            'company_name' => 'Nigerian Breweries Commercial Accounts',
            'contact_person' => 'Ifeanyi Okonkwo',
            'contact_role' => 'Key Account Director',
            'email' => 'commercial-bills@nbplc.com',
            'phone' => '+234 803 119 8833',
            'role' => 'sender',
            'role_label' => 'Invoice Sender (Vendor)',
            'industry' => 'Brewery, Alcoholic & Malt Beverages',
            'location' => '1 Abebe Village Road, Iganmu, Lagos',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'total_invoices' => 40,
            'total_volume' => 89400000,
            'total_volume_formatted' => '₦89,400,000.00',
            'latest_invoice_no' => 'INV-2026-9125',
            'latest_invoice_date' => 'Aug 22, 2026',
            'source' => 'Free Invoice Generator',
            'status' => 'high_volume',
            'status_label' => 'High-Volume B2B',
            'created_at' => '2026-08-22 09:00:00',
            'notes' => 'Bills hospitality merchants, lounges, and wholesale depot partners for Star, Heineken, Maltina, and Amstel.'
        ],
        [
            'id' => 'ENT-1022',
            'company_name' => 'Transcorp Hilton Abuja Procurement',
            'contact_person' => 'Hadiza Mohammed',
            'contact_role' => 'Procurement & Logistics Manager',
            'email' => 'procurement.abuja@transcorphotels.com',
            'phone' => '+234 809 112 3344',
            'role' => 'receiver',
            'role_label' => 'Invoice Receiver (Client / Buyer)',
            'industry' => 'Luxury Hospitality, Conferencing & Banqueting',
            'location' => '1 Aguiyi Ironsi Street, Maitama, Abuja FCT',
            'city' => 'Abuja',
            'state' => 'Abuja FCT',
            'total_invoices' => 22,
            'total_volume' => 43200000,
            'total_volume_formatted' => '₦43,200,000.00',
            'latest_invoice_no' => 'INV-2026-9055',
            'latest_invoice_date' => 'Aug 19, 2026',
            'source' => 'Free Invoice Recipient (Billed Client)',
            'status' => 'contacted',
            'status_label' => 'Contacted',
            'created_at' => '2026-08-19 16:10:00',
            'notes' => 'Corporate client processing industrial catering, banquet beverage, and laundry chemical supplier bills.'
        ],
        [
            'id' => 'ENT-1023',
            'company_name' => 'UAC Foods Pastry & Snack Distributors',
            'contact_person' => 'Babatunde Alao',
            'contact_role' => 'Snack Division Sales Lead',
            'email' => 'gala-orders@uacfoodsng.com',
            'phone' => '+234 802 441 5566',
            'role' => 'sender',
            'role_label' => 'Invoice Sender (Vendor)',
            'industry' => 'Packaged Snacks, Gala Sausage & Bottled Water',
            'location' => 'Kilometre 16 Ikorodu Road, Ojota, Lagos',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'total_invoices' => 26,
            'total_volume' => 36800000,
            'total_volume_formatted' => '₦36,800,000.00',
            'latest_invoice_no' => 'INV-2026-9082',
            'latest_invoice_date' => 'Aug 20, 2026',
            'source' => 'Free Invoice Generator',
            'status' => 'contacted',
            'status_label' => 'Contacted',
            'created_at' => '2026-08-20 15:40:00',
            'notes' => 'Invoices convenience kiosks, fuel station marts, and grocery supermarkets for Gala and Swan Spring Water.'
        ],
        [
            'id' => 'ENT-1024',
            'company_name' => 'Market Square Supermarkets South-South Hub',
            'contact_person' => 'Tonye Briggs',
            'contact_role' => 'Regional Sourcing Head',
            'email' => 'procurement@marketsquare.ng',
            'phone' => '+234 803 555 7788',
            'role' => 'receiver',
            'role_label' => 'Invoice Receiver (Client / Buyer)',
            'industry' => 'Supermarket, Butchery & FMCG Retail',
            'location' => '24 Stadium Road, Port Harcourt, Rivers State',
            'city' => 'Port Harcourt',
            'state' => 'Rivers',
            'total_invoices' => 34,
            'total_volume' => 67900000,
            'total_volume_formatted' => '₦67,900,000.00',
            'latest_invoice_no' => 'INV-2026-9118',
            'latest_invoice_date' => 'Aug 22, 2026',
            'source' => 'Free Invoice Recipient (Billed Client)',
            'status' => 'high_volume',
            'status_label' => 'High-Volume B2B',
            'created_at' => '2026-08-22 08:30:00',
            'notes' => 'Major supermarket chain across Port Harcourt, Benin, and Owerri processing high FMCG supplier invoice volumes.'
        ],
        [
            'id' => 'ENT-1025',
            'company_name' => 'PZ Cussons Consumer Healthcare',
            'contact_person' => 'Folake Ogunsanya',
            'contact_role' => 'Modern Trade Sourcing Lead',
            'email' => 'sales.nigeria@pzcussons.com',
            'phone' => '+234 803 661 2233',
            'role' => 'sender',
            'role_label' => 'Invoice Sender (Vendor)',
            'industry' => 'Personal Care, Detergents & Home Goods',
            'location' => '45/47 Town Planning Way, Ilupeju, Lagos',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'total_invoices' => 28,
            'total_volume' => 45600000,
            'total_volume_formatted' => '₦45,600,000.00',
            'latest_invoice_no' => 'INV-2026-9064',
            'latest_invoice_date' => 'Aug 20, 2026',
            'source' => 'Free Invoice Generator',
            'status' => 'captured',
            'status_label' => 'Captured',
            'created_at' => '2026-08-20 10:00:00',
            'notes' => 'Distributes Premier, Morning Fresh, Carex, and Robb to supermarket chains and community pharmacies.'
        ],
        [
            'id' => 'ENT-1026',
            'company_name' => 'TotalEnergies Marketing Nigeria',
            'contact_person' => 'Chinedu Eze',
            'contact_role' => 'Station Mart Retail Coordinator',
            'email' => 'retail-invoices@totalenergies.ng',
            'phone' => '+234 802 339 0011',
            'role' => 'sender',
            'role_label' => 'Invoice Sender (Vendor)',
            'industry' => 'Petroleum, Fleet Convenience & Lubricants',
            'location' => '4 Churchgate Street, Victoria Island, Lagos',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'total_invoices' => 37,
            'total_volume' => 78500000,
            'total_volume_formatted' => '₦78,500,000.00',
            'latest_invoice_no' => 'INV-2026-9130',
            'latest_invoice_date' => 'Aug 22, 2026',
            'source' => 'Free Invoice Generator',
            'status' => 'high_volume',
            'status_label' => 'High-Volume B2B',
            'created_at' => '2026-08-22 11:20:00',
            'notes' => 'Bills fleet accounts for fuel card top-ups, lubricants, and station mart bulk provisions.'
        ],
        [
            'id' => 'ENT-1027',
            'company_name' => 'Justrite Superstores Central Warehouse',
            'contact_person' => 'Ayodeji Ayoola',
            'contact_role' => 'Supply Chain Manager',
            'email' => 'supplychain@justritesuperstores.com',
            'phone' => '+234 803 881 7766',
            'role' => 'receiver',
            'role_label' => 'Invoice Receiver (Client / Buyer)',
            'industry' => 'Multi-Branch Supermarket & Department Store',
            'location' => 'Justrite Distribution Hub, Sango Ota, Ogun State',
            'city' => 'Ota',
            'state' => 'Ogun',
            'total_invoices' => 41,
            'total_volume' => 95400000,
            'total_volume_formatted' => '₦95,400,000.00',
            'latest_invoice_no' => 'INV-2026-9145',
            'latest_invoice_date' => 'Aug 23, 2026',
            'source' => 'Free Invoice Recipient (Billed Client)',
            'status' => 'converted',
            'status_label' => 'Converted Merchant',
            'created_at' => '2026-08-23 09:15:00',
            'notes' => 'Central receiving warehouse for 20+ Justrite retail stores across Lagos, Ogun, and Osun State.'
        ],
        [
            'id' => 'ENT-1028',
            'company_name' => 'Unilever Nigeria Wholesale Depot',
            'contact_person' => 'Titi Adeleke',
            'contact_role' => 'Commercial Channel Lead',
            'email' => 'orders.nigeria@unilever.com',
            'phone' => '+234 803 124 5588',
            'role' => 'sender',
            'role_label' => 'Invoice Sender (Vendor)',
            'industry' => 'FMCG, Home Hygiene & Personal Beauty',
            'location' => '1 Billings Way, Oregun Industrial Estate, Ikeja, Lagos',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'total_invoices' => 33,
            'total_volume' => 59100000,
            'total_volume_formatted' => '₦59,100,000.00',
            'latest_invoice_no' => 'INV-2026-9090',
            'latest_invoice_date' => 'Aug 21, 2026',
            'source' => 'Free Invoice Generator',
            'status' => 'high_volume',
            'status_label' => 'High-Volume B2B',
            'created_at' => '2026-08-21 13:00:00',
            'notes' => 'Distributes Knorr, Sunlight, Omo, Pepsodent, and Close Up in pallet quantities to regional wholesalers.'
        ],
        [
            'id' => 'ENT-1029',
            'company_name' => 'Medplus Pharmacy Group Corporate Accounts',
            'contact_person' => 'Dr. Joke Bakare',
            'contact_role' => 'Managing Pharmacist & Sourcing Lead',
            'email' => 'pharmacy-bills@medplusnig.com',
            'phone' => '+234 802 444 9900',
            'role' => 'receiver',
            'role_label' => 'Invoice Receiver (Client / Buyer)',
            'industry' => 'Pharmacy Chain & Beauty Care Retail',
            'location' => 'Plot 45 Saka Tinubu Street, Victoria Island, Lagos',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'total_invoices' => 36,
            'total_volume' => 73400000,
            'total_volume_formatted' => '₦73,400,000.00',
            'latest_invoice_no' => 'INV-2026-9120',
            'latest_invoice_date' => 'Aug 22, 2026',
            'source' => 'Free Invoice Recipient (Billed Client)',
            'status' => 'high_volume',
            'status_label' => 'High-Volume B2B',
            'created_at' => '2026-08-22 10:45:00',
            'notes' => 'Receives pharmaceutical and cosmetic supplier invoices for 60+ retail pharmacy branches nationwide.'
        ],
        [
            'id' => 'ENT-1030',
            'company_name' => 'Guinness Nigeria Regional Distribution',
            'contact_person' => 'Emeka Umeh',
            'contact_role' => 'Depot Sales Director',
            'email' => 'trade-accounts@guinness.ng',
            'phone' => '+234 803 772 1144',
            'role' => 'sender',
            'role_label' => 'Invoice Sender (Vendor)',
            'industry' => 'Malt Drinks, Spirits & Beer Brewery',
            'location' => '24 Oba Akran Avenue, Ikeja Industrial Estate, Lagos',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'total_invoices' => 39,
            'total_volume' => 84200000,
            'total_volume_formatted' => '₦84,200,000.00',
            'latest_invoice_no' => 'INV-2026-9135',
            'latest_invoice_date' => 'Aug 23, 2026',
            'source' => 'Free Invoice Generator',
            'status' => 'high_volume',
            'status_label' => 'High-Volume B2B',
            'created_at' => '2026-08-23 08:00:00',
            'notes' => 'Invoices hospitality lounges, hotel chains, and retail supermarkets for Guinness Stout, Malta Guinness, and Smirnoff.'
        ],
        [
            'id' => 'ENT-1031',
            'company_name' => 'Addide Convenience Stores Logistics',
            'contact_person' => 'Biodun Shittu',
            'contact_role' => 'Inventory & Logistics Manager',
            'email' => 'warehouse@addidestores.com',
            'phone' => '+234 803 110 6677',
            'role' => 'receiver',
            'role_label' => 'Invoice Receiver (Client / Buyer)',
            'industry' => 'Neighbourhood Retail & Convenience Mart',
            'location' => 'Plot 8 Commercial Avenue, Yaba, Lagos',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'total_invoices' => 25,
            'total_volume' => 38700000,
            'total_volume_formatted' => '₦38,700,000.00',
            'latest_invoice_no' => 'INV-2026-9070',
            'latest_invoice_date' => 'Aug 20, 2026',
            'source' => 'Free Invoice Recipient (Billed Client)',
            'status' => 'contacted',
            'status_label' => 'Contacted',
            'created_at' => '2026-08-20 14:15:00',
            'notes' => 'Processes FMCG, bread, packaged snacks, and cold beverage vendor invoices across 35 neighbourhood marts.'
        ],
        [
            'id' => 'ENT-1032',
            'company_name' => 'Promasidor Nigeria (Cowbell & Miksi)',
            'contact_person' => 'Hakeem Bello',
            'contact_role' => 'Wholesale Trade Lead',
            'email' => 'sales@promasidor-ng.com',
            'phone' => '+234 803 992 4433',
            'role' => 'sender',
            'role_label' => 'Invoice Sender (Vendor)',
            'industry' => 'Dairy Powder, Seasoning & Beverage Mixes',
            'location' => 'Plot 1A Cowbell Way, Isolo Industrial Estate, Lagos',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'total_invoices' => 35,
            'total_volume' => 63700000,
            'total_volume_formatted' => '₦63,700,000.00',
            'latest_invoice_no' => 'INV-2026-9115',
            'latest_invoice_date' => 'Aug 22, 2026',
            'source' => 'Free Invoice Generator',
            'status' => 'high_volume',
            'status_label' => 'High-Volume B2B',
            'created_at' => '2026-08-22 09:30:00',
            'notes' => 'Supplies Cowbell Milk, Loya, Miksi, Onga seasoning, and Top Cafe across retail networks in Nigeria.'
        ],
        [
            'id' => 'ENT-1033',
            'company_name' => 'HealthPlus Pharmacy Central Inventory',
            'contact_person' => 'Chinyere Ndukwe',
            'contact_role' => 'Lead Procurement Pharmacist',
            'email' => 'sourcing@healthplusnig.com',
            'phone' => '+234 802 770 1212',
            'role' => 'receiver',
            'role_label' => 'Invoice Receiver (Client / Buyer)',
            'industry' => 'Retail Pharmacy, OTC & Wellness Care',
            'location' => 'HealthPlus House, Admiralty Way, Lekki Phase 1, Lagos',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'total_invoices' => 27,
            'total_volume' => 51200000,
            'total_volume_formatted' => '₦51,200,000.00',
            'latest_invoice_no' => 'INV-2026-9088',
            'latest_invoice_date' => 'Aug 21, 2026',
            'source' => 'Free Invoice Recipient (Billed Client)',
            'status' => 'contacted',
            'status_label' => 'Contacted',
            'created_at' => '2026-08-21 11:50:00',
            'notes' => 'Central receiving inventory for retail prescriptions, beauty cosmetics, and nutrition wellness products.'
        ],
        [
            'id' => 'ENT-1034',
            'company_name' => 'Beloxxi Biscuits & Confectionery',
            'contact_person' => 'Kingsley Odimegwu',
            'contact_role' => 'National Sales Executive',
            'email' => 'sales-orders@beloxxigroup.com',
            'phone' => '+234 803 440 8899',
            'role' => 'sender',
            'role_label' => 'Invoice Sender (Vendor)',
            'industry' => 'Biscuits, Cream Crackers & Bakery',
            'location' => 'Beloxxi Industrial Avenue, Agbara Industrial Estate, Ogun',
            'city' => 'Agbara',
            'state' => 'Ogun',
            'total_invoices' => 30,
            'total_volume' => 49500000,
            'total_volume_formatted' => '₦49,500,000.00',
            'latest_invoice_no' => 'INV-2026-9102',
            'latest_invoice_date' => 'Aug 21, 2026',
            'source' => 'Free Invoice Generator',
            'status' => 'high_volume',
            'status_label' => 'High-Volume B2B',
            'created_at' => '2026-08-21 15:10:00',
            'notes' => 'Invoices bulk biscuit cartons to distributors, modern trade grocers, and airline catering suppliers.'
        ],
        [
            'id' => 'ENT-1035',
            'company_name' => 'The Place Restaurant & Fast Food Chain',
            'contact_person' => 'Kolawole Adedeji',
            'contact_role' => 'Procurement & Kitchen Commissary Head',
            'email' => 'procurement@theplace.com.ng',
            'phone' => '+234 803 551 0022',
            'role' => 'receiver',
            'role_label' => 'Invoice Receiver (Client / Buyer)',
            'industry' => 'Quick Service Restaurant & Central Kitchen',
            'location' => 'Plot 3B Admiralty Way, Lekki Phase 1, Lagos',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'total_invoices' => 32,
            'total_volume' => 58400000,
            'total_volume_formatted' => '₦58,400,000.00',
            'latest_invoice_no' => 'INV-2026-9108',
            'latest_invoice_date' => 'Aug 22, 2026',
            'source' => 'Free Invoice Recipient (Billed Client)',
            'status' => 'converted',
            'status_label' => 'Converted Merchant',
            'created_at' => '2026-08-22 08:15:00',
            'notes' => 'Central commissary receiving chicken, beef, fresh farm vegetables, and cooking gas supply invoices across 25 QSR outlets.'
        ],
        [
            'id' => 'ENT-1036',
            'company_name' => 'Seven-Up Bottling Company Plc',
            'contact_person' => 'Femi Ogunleye',
            'contact_role' => 'Commercial Trade Accounts Lead',
            'email' => 'invoicing.accounts@7up.org',
            'phone' => '+234 803 777 9900',
            'role' => 'sender',
            'role_label' => 'Invoice Sender (Vendor)',
            'industry' => 'Soft Drinks, Carbonated Beverages & Bottling',
            'location' => '247 Moshood Abiola Way, Ijora, Lagos',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'total_invoices' => 42,
            'total_volume' => 91600000,
            'total_volume_formatted' => '₦91,600,000.00',
            'latest_invoice_no' => 'INV-2026-9142',
            'latest_invoice_date' => 'Aug 23, 2026',
            'source' => 'Free Invoice Generator',
            'status' => 'high_volume',
            'status_label' => 'High-Volume B2B',
            'created_at' => '2026-08-23 07:30:00',
            'notes' => 'Dispatches truckload beverage invoices for Pepsi, 7Up, Mirinda, Teem, and Aquafina Table Water.'
        ],
        [
            'id' => 'ENT-1037',
            'company_name' => 'Hubmart Supermarket Direct Sourcing',
            'contact_person' => 'Adeola Dosunmu',
            'contact_role' => 'Chief Merchandising Officer',
            'email' => 'vendors@hubmartstores.com',
            'phone' => '+234 802 990 3344',
            'role' => 'receiver',
            'role_label' => 'Invoice Receiver (Client / Buyer)',
            'industry' => 'Premium Supermarket, Fresh Bakery & Delicatessen',
            'location' => '35 Sanusi Fafunwa Street, Victoria Island, Lagos',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'total_invoices' => 28,
            'total_volume' => 54700000,
            'total_volume_formatted' => '₦54,700,000.00',
            'latest_invoice_no' => 'INV-2026-9095',
            'latest_invoice_date' => 'Aug 21, 2026',
            'source' => 'Free Invoice Recipient (Billed Client)',
            'status' => 'high_volume',
            'status_label' => 'High-Volume B2B',
            'created_at' => '2026-08-21 14:45:00',
            'notes' => 'High-volume receiver of imported cheeses, fresh butchery meats, organic produce, and bakery premixes.'
        ],
        [
            'id' => 'ENT-1038',
            'company_name' => 'Cadbury Nigeria Plc (Mondelez)',
            'contact_person' => 'Olawale Sanusi',
            'contact_role' => 'Key Account Sourcing Lead',
            'email' => 'sales.cadbury@mdlz.com',
            'phone' => '+234 803 118 7766',
            'role' => 'sender',
            'role_label' => 'Invoice Sender (Vendor)',
            'industry' => 'Cocoa Beverages, Confectionery & Candies',
            'location' => 'Lateef Jakande Road, Agidingbi, Ikeja, Lagos',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'total_invoices' => 29,
            'total_volume' => 47300000,
            'total_volume_formatted' => '₦47,300,000.00',
            'latest_invoice_no' => 'INV-2026-9080',
            'latest_invoice_date' => 'Aug 20, 2026',
            'source' => 'Free Invoice Generator',
            'status' => 'captured',
            'status_label' => 'Captured',
            'created_at' => '2026-08-20 12:10:00',
            'notes' => 'Supplies Bournvita, TomTom, Buttermint, and Clorets in bulk containers to wholesale distributor merchants.'
        ],
        [
            'id' => 'ENT-1039',
            'company_name' => 'Chicken Republic & Food Concepts HQ',
            'contact_person' => 'Uche Nwosu',
            'contact_role' => 'Central Sourcing Director',
            'email' => 'vendor-invoices@foodconceptsplc.com',
            'phone' => '+234 803 444 8811',
            'role' => 'receiver',
            'role_label' => 'Invoice Receiver (Client / Buyer)',
            'industry' => 'QSR Franchise, Fried Chicken & Fast Food Chain',
            'location' => '2 Ilupeju Bypass, Ilupeju, Lagos',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'total_invoices' => 44,
            'total_volume' => 98200000,
            'total_volume_formatted' => '₦98,200,000.00',
            'latest_invoice_no' => 'INV-2026-9148',
            'latest_invoice_date' => 'Aug 23, 2026',
            'source' => 'Free Invoice Recipient (Billed Client)',
            'status' => 'high_volume',
            'status_label' => 'High-Volume B2B',
            'created_at' => '2026-08-23 09:45:00',
            'notes' => 'Central corporate billing for poultry, flour, cooking oil, and packaging cartons across 200+ outlets in West Africa.'
        ],
        [
            'id' => 'ENT-1040',
            'company_name' => 'Grand Cereals & Oil Mills (Jos)',
            'contact_person' => 'Mallam Danladi Bako',
            'contact_role' => 'Northern Distribution Director',
            'email' => 'sales@grandcereals.com',
            'phone' => '+234 803 550 1199',
            'role' => 'sender',
            'role_label' => 'Invoice Sender (Vendor)',
            'industry' => 'Animal Feed, Edible Oil & Cereals',
            'location' => 'Kilometre 17 Zawan Roundabout, Bukuru, Jos, Plateau',
            'city' => 'Jos',
            'state' => 'Plateau',
            'total_invoices' => 31,
            'total_volume' => 56400000,
            'total_volume_formatted' => '₦56,400,000.00',
            'latest_invoice_no' => 'INV-2026-9092',
            'latest_invoice_date' => 'Aug 21, 2026',
            'source' => 'Free Invoice Generator',
            'status' => 'high_volume',
            'status_label' => 'High-Volume B2B',
            'created_at' => '2026-08-21 16:30:00',
            'notes' => 'Dispatches Grand Pure Soya Oil and Vital Feeds commercial bulk invoices across Northern and Central retail hubs.'
        ]
    ];

    /**
     * In-memory / curated dataset for Products (SKUs uploaded to ShopKite).
     */
    protected static array $products = [
        [
            'id' => 'SKU-00192',
            'name' => 'Peak Full Cream Milk Powder 400g Tin',
            'barcode' => '6151100010123',
            'category' => 'Dairy & Breakfast',
            'manufacturer' => 'FrieslandCampina WAMCO Nigeria',
            'merchant' => 'MegaCare Pharmacy & Supermarket',
            'cost_price' => '₦3,800',
            'selling_price' => '₦4,400',
            'stock_qty' => 240,
            'status' => 'verified',
            'status_label' => 'Verified',
            'verified_at' => 'Aug 12, 2026',
            'has_barcode' => true
        ],
        [
            'id' => 'SKU-00193',
            'name' => 'Emzor Paracetamol 500mg (10x10 Blister Pack)',
            'barcode' => '6151100020456',
            'category' => 'Pharmaceuticals & OTC',
            'manufacturer' => 'Emzor Pharmaceuticals Ltd',
            'merchant' => 'MegaCare Pharmacy & Supermarket',
            'cost_price' => '₦1,100',
            'selling_price' => '₦1,500',
            'stock_qty' => 580,
            'status' => 'verified',
            'status_label' => 'Verified',
            'verified_at' => 'Aug 10, 2026',
            'has_barcode' => true
        ],
        [
            'id' => 'SKU-00194',
            'name' => 'Golden Penny Pure Soya Oil 5L Can',
            'barcode' => '6151100030789',
            'category' => 'Cooking & Oil',
            'manufacturer' => 'Flour Mills of Nigeria Plc',
            'merchant' => 'Sahara Wholesale & Provisions',
            'cost_price' => '₦12,500',
            'selling_price' => '₦14,200',
            'stock_qty' => 110,
            'status' => 'verified',
            'status_label' => 'Verified',
            'verified_at' => 'Aug 08, 2026',
            'has_barcode' => true
        ],
        [
            'id' => 'SKU-00195',
            'name' => 'Lekki Natural Shea Butter Cream 250ml',
            'barcode' => 'N/A (Custom SKU)',
            'category' => 'Beauty & Skincare',
            'manufacturer' => 'Lush Organics Lagos',
            'merchant' => 'Lush Cosmetics & Skincare',
            'cost_price' => '₦2,200',
            'selling_price' => '₦3,500',
            'stock_qty' => 85,
            'status' => 'unverified',
            'status_label' => 'Unverified',
            'verified_at' => 'Pending Review',
            'has_barcode' => false
        ],
        [
            'id' => 'SKU-00196',
            'name' => 'Dangote Granulated Sugar 50kg Bag',
            'barcode' => '6151100040992',
            'category' => 'Grains & Baking',
            'manufacturer' => 'Dangote Sugar Refinery Plc',
            'merchant' => 'Sahara Wholesale & Provisions',
            'cost_price' => '₦78,000',
            'selling_price' => '₦84,000',
            'stock_qty' => 45,
            'status' => 'verified',
            'status_label' => 'Verified',
            'verified_at' => 'Aug 02, 2026',
            'has_barcode' => true
        ],
        [
            'id' => 'SKU-00197',
            'name' => 'Artisan African Print Shirt (Men Size L)',
            'barcode' => 'N/A (Boutique Code)',
            'category' => 'Fashion & Apparel',
            'manufacturer' => 'Glamour Couture',
            'merchant' => 'Glamour Luxury Boutique',
            'cost_price' => '₦15,000',
            'selling_price' => '₦28,000',
            'stock_qty' => 14,
            'status' => 'unverified',
            'status_label' => 'Unverified',
            'verified_at' => 'Pending Review',
            'has_barcode' => false
        ],
        [
            'id' => 'SKU-00198',
            'name' => 'Milo Hot Chocolate Energy Drink 500g Refill',
            'barcode' => '6151100050111',
            'category' => 'Dairy & Breakfast',
            'manufacturer' => 'Nestlé Nigeria Plc',
            'merchant' => 'MegaCare Pharmacy & Supermarket',
            'cost_price' => '₦3,100',
            'selling_price' => '₦3,700',
            'stock_qty' => 320,
            'status' => 'verified',
            'status_label' => 'Verified',
            'verified_at' => 'Jul 28, 2026',
            'has_barcode' => true
        ],
        [
            'id' => 'SKU-00199',
            'name' => 'Indomie Instant Noodles Super Pack (120g x 40 Cartons)',
            'barcode' => '6151100060222',
            'category' => 'Packaged Foods',
            'manufacturer' => 'Dufil Prima Foods Plc',
            'merchant' => 'Danfodiyo Mini Mart',
            'cost_price' => '₦16,000',
            'selling_price' => '₦18,500',
            'stock_qty' => 95,
            'status' => 'unverified',
            'status_label' => 'Unverified',
            'verified_at' => 'Pending Review',
            'has_barcode' => true
        ]
    ];

    /**
     * In-memory / curated dataset for Categories.
     */
    protected static array $categories = [
        ['id' => 1, 'name' => 'Dairy, Beverages & Breakfast', 'slug' => 'dairy-beverages', 'sku_count' => 18400, 'merchants_count' => 840, 'status' => 'verified'],
        ['id' => 2, 'name' => 'Pharmaceuticals & Healthcare', 'slug' => 'pharmaceuticals', 'sku_count' => 32100, 'merchants_count' => 520, 'status' => 'verified'],
        ['id' => 3, 'name' => 'Cooking Oil, Spices & Seasonings', 'slug' => 'cooking-oil-spices', 'sku_count' => 12900, 'merchants_count' => 920, 'status' => 'verified'],
        ['id' => 4, 'name' => 'Beauty, Cosmetics & Personal Care', 'slug' => 'beauty-cosmetics', 'sku_count' => 24500, 'merchants_count' => 410, 'status' => 'verified'],
        ['id' => 5, 'name' => 'Snacks, Biscuits & Confectionery', 'slug' => 'snacks-confectionery', 'sku_count' => 16300, 'merchants_count' => 780, 'status' => 'verified'],
        ['id' => 6, 'name' => 'Household Cleaning & Detergents', 'slug' => 'household-cleaning', 'sku_count' => 9800, 'merchants_count' => 650, 'status' => 'verified'],
        ['id' => 7, 'name' => 'Boutique Apparel & Footwear', 'slug' => 'boutique-apparel', 'sku_count' => 4200, 'merchants_count' => 190, 'status' => 'unverified'],
        ['id' => 8, 'name' => 'Custom Handcrafted Gifts', 'slug' => 'handcrafted-gifts', 'sku_count' => 640, 'merchants_count' => 35, 'status' => 'unverified']
    ];

    /**
     * In-memory / curated dataset for Manufacturers.
     */
    protected static array $manufacturers = [
        ['id' => 1, 'name' => 'Nestlé Nigeria Plc', 'country' => 'Nigeria / Switzerland', 'total_products' => 340, 'contact' => 'customercare@ng.nestle.com', 'status' => 'verified'],
        ['id' => 2, 'name' => 'Unilever Nigeria Plc', 'country' => 'Nigeria / UK', 'total_products' => 290, 'contact' => 'support@unilever.ng', 'status' => 'verified'],
        ['id' => 3, 'name' => 'Dangote Industries Limited', 'country' => 'Nigeria', 'total_products' => 180, 'contact' => 'sales@dangote.com', 'status' => 'verified'],
        ['id' => 4, 'name' => 'Emzor Pharmaceuticals Ltd', 'country' => 'Nigeria', 'total_products' => 460, 'contact' => 'info@emzorpharma.com', 'status' => 'verified'],
        ['id' => 5, 'name' => 'FrieslandCampina WAMCO Nigeria', 'country' => 'Nigeria / Netherlands', 'total_products' => 120, 'contact' => 'wamco@frieslandcampina.com', 'status' => 'verified'],
        ['id' => 6, 'name' => 'Flour Mills of Nigeria Plc', 'country' => 'Nigeria', 'total_products' => 210, 'contact' => 'fmn@fmnplc.com', 'status' => 'verified'],
        ['id' => 7, 'name' => 'Lush Organics Natural Formulations', 'country' => 'Nigeria (Local)', 'total_products' => 18, 'contact' => 'lush@localbrands.ng', 'status' => 'unverified'],
        ['id' => 8, 'name' => 'Kano Craft Works', 'country' => 'Nigeria (Local)', 'total_products' => 12, 'contact' => 'info@kanocrafts.ng', 'status' => 'unverified']
    ];

    /**
     * In-memory / curated dataset for FAQs.
     */
    protected static array $faqs = [
        [
            'id' => 1,
            'slug' => 'gs-about',
            'category' => 'Getting Started',
            'question' => 'About Us & What is ShopKite?',
            'answer' => '<h5 class="faq-sub-heading">What is ShopKite?</h5><p class="faq-text">ShopKite Merchant is an app for running your shop from your phone. It is made for supermarkets, pharmacies, provision stores, boutiques, bookshops, wholesalers and home-based sellers. Here is what it does for your business:</p><ol class="faq-step-list"><li><strong>Stock (inventory)</strong>: know how many of each product you have, get alerts when something is running low or about to expire, and record new supplies as they arrive.</li><li><strong>Sales</strong>: sell by scanning a barcode with your phone’s camera or by searching, take cash, transfer or card payments, give discounts, record money owed, and print or share receipts.</li><li><strong>Staff</strong>: add your staff with the role and permissions you choose, and see who sold what.</li><li><strong>Many stores</strong>: run several stores and warehouses from one account and move products between them.</li><li><strong>Reports</strong>: see your sales, profit, top products, payment methods, expenses and more for any day, month or year.</li><li><strong>Customers, suppliers and expenses</strong>: keep their records in one place, including birthdays and what they owe.</li><li><strong>Online orders</strong>: create orders for customers and send them a link to pay, with delivery fees and delivery agents.</li></ol><p class="faq-text">You don’t need a computer or extra hardware to start. ShopKite works on Android phones, iPhones and iPads, and you can add a receipt printer or barcode scanner whenever you are ready.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#gs-download" class="faq-related" data-faq-link="gs-download">How To Download The Shopkite Merchant App</a></li><li><a href="#gs-signup" class="faq-related" data-faq-link="gs-signup">How To Sign Up (Register Your Business)</a></li><li><a href="#extra-devices" class="faq-related" data-faq-link="extra-devices">Can I Use The ShopKite App On Multiple Devices?</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 2,
            'slug' => 'gs-download',
            'category' => 'Getting Started',
            'question' => 'How To Download The Shopkite Merchant App',
            'answer' => '<ol class="faq-step-list"><li>Open your phone’s app store: <strong>Play Store</strong> on Android, or the <strong>App Store</strong> on iPhone and iPad.</li><li>Search for <strong>ShopKite Merchant</strong>. Its icon is a white kite on an orange background.</li><li>Tap <strong>Install</strong> (or <strong>Get</strong> on iPhone) and wait for it to download.</li><li>Open the app and swipe through the introduction, then sign up or sign in.</li></ol><p class="faq-text">On Android you can also go straight to <a href="https://play.google.com/store/apps/details?id=com.shopkite.merchant" target="_blank" rel="noopener noreferrer">ShopKite Merchant on Google Play</a>.</p><h5 class="faq-sub-heading">If it won’t download</h5><ul class="faq-step-list"><li>Check that you have a stable internet connection and enough free space on your phone.</li><li>Make sure the name and the orange kite icon match, so you get the right app.</li><li>Restart your phone and try again.</li></ul><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#gs-signup" class="faq-related" data-faq-link="gs-signup">How To Sign Up (Register Your Business)</a></li><li><a href="#extra-update" class="faq-related" data-faq-link="extra-update">How To Update The ShopKite Merchant App</a></li><li><a href="#extra-devices" class="faq-related" data-faq-link="extra-devices">Can I Use The ShopKite App On Multiple Devices?</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 3,
            'slug' => 'gs-signup',
            'category' => 'Getting Started',
            'question' => 'How To Sign Up (Register Your Business)',
            'answer' => '<div class="faq-demo" data-demo="signup" role="region" aria-label="Walkthrough: Registering your business"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">To register your business on the ShopKite Merchant app you need your phone, because ShopKite checks your phone number with a code.</p><ol class="faq-step-list"><li>Open the <strong>ShopKite Merchant app</strong>. Swipe through the introduction and tap <strong>Register</strong> on the last page (or tap <strong>Skip</strong>, then the <strong>Register</strong> tab).</li><li>Tap <strong>Create an Account</strong>. Under <strong>Please confirm</strong>, tap <strong>Yes, I’m a Business Owner</strong>. (Staff don’t register themselves: the business owner adds them.)</li><li>Choose your <strong>country</strong> and type your <strong>phone number</strong>. Use your WhatsApp number if you can.</li><li>Choose how to get your verification code: <strong>WhatsApp</strong> (recommended), <strong>SMS</strong> or <strong>Phone Call</strong>, then tap <strong>Continue</strong>.</li><li>Check the number under <strong>Please confirm phone number</strong> and tap <strong>Yes, continue</strong>.</li><li>Enter the code we send you and tap <strong>Yes, continue</strong>. The code expires after 10 minutes. If nothing arrives, wait for the timer and resend it, or tap <strong>I did not get the code</strong> for help.</li><li>Create a <strong>4-digit PIN</strong> and confirm it, then tap <strong>Continue</strong>. Easy PINs such as <strong>1234</strong> or <strong>0000</strong> are not allowed.</li><li>Enter your <strong>First Name</strong> and <strong>Last Name</strong>. An <strong>email</strong> is optional; if you add one, we email you a code to verify it. Tap <strong>Continue</strong>.</li><li>Enter your <strong>Store/Warehouse Name</strong>, choose your <strong>Store Type</strong>, then your <strong>Country, State, City and Area</strong>. Tap <strong>Continue</strong>.</li><li>On <strong>Registration successful</strong>, tap <strong>Continue</strong>, then <strong>Continue</strong> on <strong>Choose branch to sign in to</strong>. ShopKite sets up your store on your phone; at <strong>Congratulations!</strong> tap <strong>Continue</strong>.</li></ol><h5 class="faq-sub-heading">Why verify my phone number?</h5><p class="faq-text">The number you register becomes the main number you sign in with, and it is the number we send codes to if you ever forget your PIN. See <strong>How To Verify Your Phone Number</strong>.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#gs-signin" class="faq-related" data-faq-link="gs-signin">How To Sign In</a></li><li><a href="#code-not-received" class="faq-related" data-faq-link="code-not-received">I Did Not Get My Verification Code</a></li><li><a href="#extra-pin" class="faq-related" data-faq-link="extra-pin">How To Reset Your PIN</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 4,
            'slug' => 'gs-signin',
            'category' => 'Getting Started',
            'question' => 'How To Sign In',
            'answer' => '<div class="faq-demo" data-demo="signin" role="region" aria-label="Walkthrough: Signing in"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Follow the steps below to sign in to the ShopKite Merchant app.</p><ol class="faq-step-list"><li>Open the ShopKite Merchant app. If you are new to the app, tap <strong>Skip</strong> to go straight to the sign-in page.</li><li>Tap <strong>Login</strong>.</li><li>Choose your country code and enter your <strong>phone number</strong>, the same one you registered with.</li><li>Enter your <strong>4-digit PIN</strong> and tap <strong>Login</strong>.</li><li>On <strong>Choose branch to sign in to</strong>, tap the store or warehouse, then tap <strong>Continue</strong>.</li><li>Wait while ShopKite gets your records ready, and keep the app open. When asked, choose <strong>Allow</strong> so you can receive notifications.</li><li>When you see <strong>Congratulations!</strong>, tap <strong>Continue</strong> and start selling.</li></ol><h5 class="faq-sub-heading">First time signing in as a staff member?</h5><p class="faq-text">If your store added you as staff, you were given a <strong>temporary PIN</strong>. The first time you sign in, ShopKite asks you to <strong>Activate your account</strong>: it sends a code to your phone number (by WhatsApp, SMS or a phone call), and you then choose your own 4-digit PIN.</p><h5 class="faq-sub-heading">Troubleshooting</h5><ul class="faq-step-list"><li>Make sure you are using the <strong>same phone number</strong> you registered or were added with.</li><li>Forgot your PIN? Tap <strong>Forgot your PIN?</strong> on the sign-in page. See <strong>How To Reset Your PIN</strong>.</li><li>If the app is not responding, close and reopen it, and check your internet connection.</li><li>Did not get your code? See <strong>I Did Not Get My Verification Code</strong>.</li></ul><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#extra-pin" class="faq-related" data-faq-link="extra-pin">How To Reset Your PIN</a></li><li><a href="#store-switch" class="faq-related" data-faq-link="store-switch">How To Switch Between Stores</a></li><li><a href="#code-not-received" class="faq-related" data-faq-link="code-not-received">I Did Not Get My Verification Code</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 5,
            'slug' => 'gs-verify',
            'category' => 'Getting Started',
            'question' => 'How To Verify Your Phone Number',
            'answer' => '<div class="faq-demo" data-demo="verify-phone" role="region" aria-label="Walkthrough: Verifying your phone number"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">ShopKite checks that your phone number is really yours, so that only you can reset your PIN or recover your account. New accounts are verified while signing up. If your account was <strong>moved over from an older version (v4)</strong>, you have <strong>30 days</strong> after updating to verify your number.</p><ol class="faq-step-list"><li>When the <strong>Verify your phone number</strong> window opens, check that the number shown is yours. You can change it here if you no longer have the number your account was opened with.</li><li>Choose how to get your code: <strong>Send to WhatsApp</strong>, <strong>Send by SMS</strong> or <strong>Call me with the code</strong>.</li><li>Type the code you receive and tap <strong>Verify</strong>.</li><li>You’ll see <strong>Phone number verified</strong>. Tap <strong>Continue</strong>.</li></ol><p class="faq-text">The window tells you how many days you have left. After the 30 days are over, you must verify your number before you can keep using your account, so it is best to do it straight away.</p><h5 class="faq-sub-heading">Verifying later</h5><p class="faq-text">Open the <strong>Menu</strong>, tap <strong>View Profile</strong>, then <strong>Edit Profile</strong>. Check your number and tap <strong>Update Profile</strong>, then choose <strong>Send to WhatsApp</strong>, <strong>Send by SMS</strong> or <strong>Call me with the code</strong>.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#code-not-received" class="faq-related" data-faq-link="code-not-received">I Did Not Get My Verification Code</a></li><li><a href="#gen-profile" class="faq-related" data-faq-link="gen-profile">How To Edit Your Profile Or Change Your PIN</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 6,
            'slug' => 'code-not-received',
            'category' => 'Getting Started',
            'question' => 'I Did Not Get My Verification Code',
            'answer' => '<div class="faq-demo" data-demo="code-help" role="region" aria-label="Walkthrough: When the code doesn’t arrive"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Codes normally arrive within a minute. If yours does not, work through this list:</p><ul class="faq-step-list"><li><strong>WhatsApp only works if the number is on WhatsApp.</strong> If it is not, choose <strong>SMS</strong> or <strong>Call me with the code</strong>.</li><li><strong>You blocked ShopKite’s WhatsApp number.</strong> Codes come from <strong>+234 906 2000 393</strong>. Unblock it.</li><li><strong>An app like Truecaller is blocking short codes.</strong> Turn that off for a moment.</li><li><strong>Do Not Disturb is on</strong> in your phone settings.</li><li><strong>You recently moved your number to another network.</strong> Wait 72 hours and try again.</li><li><strong>You changed your SIM to another slot</strong> and have not set the default line for SMS in your phone settings.</li><li><strong>A VPN app is blocking the code.</strong> Turn it off and try again.</li><li><strong>Your phone storage is almost or completely full.</strong></li></ul><div class="faq-shots"><figure class="faq-shot"><img src="@asset(img/faq/app/code-not-received-help.webp)" alt="The “Did not get your code?” help" width="420" loading="lazy" decoding="async"><figcaption>The “Did not get your code?” help</figcaption></figure></div><p class="faq-text">While signing up, you can ask for the code by a different method: tap <strong>Send by SMS instead</strong>, <strong>Get a phone call instead</strong> or <strong>Send by WhatsApp instead</strong>. On other code pop-ups, wait for the timer to finish, tap <strong>Resend code</strong> and choose how to get the new code.</p><div class="faq-callout-banner">If WhatsApp codes have not reached your number after two tries, ShopKite stops offering WhatsApp and offers only <strong>SMS</strong> and <strong>a phone call</strong>.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#gs-verify" class="faq-related" data-faq-link="gs-verify">How To Verify Your Phone Number</a></li><li><a href="#extra-pin" class="faq-related" data-faq-link="extra-pin">How To Reset Your PIN</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 7,
            'slug' => 'gs-owner-staff',
            'category' => 'Getting Started',
            'question' => 'What Is The Difference Between An Owner, A Manager And A Sales Agent?',
            'answer' => '<p class="faq-text">When you register, you become the <strong>founding owner</strong> of your store. You can then add other people as staff and choose what each person is allowed to do.</p><ul class="faq-step-list"><li><strong>Owner</strong>: can do everything in the stores they own. The <strong>founding owner</strong> is the person who created the store. They keep its subscription and are the only one who can hand it to another owner.</li><li><strong>Manager</strong>, <strong>Sales Agent</strong>, <strong>Inventory Admin</strong> and <strong>Auditor</strong>: staff roles. What each person can actually do is up to you.</li></ul><p class="faq-text">You choose the role when you add someone, then decide, permission by permission, what they can see and do. See <strong>How To Manage Staff &amp; Permissions In My Store</strong>.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#store-staff" class="faq-related" data-faq-link="store-staff">How To Manage Staff &amp; Permissions In My Store</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 8,
            'slug' => 'sale-make',
            'category' => 'Sales',
            'question' => 'How To Make A Sale (Scanning & Searching)',
            'answer' => '<div class="faq-demo" data-demo="sale" role="region" aria-label="Walkthrough: Making a sale"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><div class="faq-demo" data-demo="sale-scan" role="region" aria-label="Walkthrough: Selling by scanning"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><h5 class="faq-sub-heading">How to make a sale by searching</h5><ol class="faq-step-list"><li>Open the ShopKite Merchant app. You start on the <strong>Sales</strong> page.</li><li>Tap <strong>Tap here to search for a product</strong> and type the product’s name or barcode.</li><li>Tap the product in the results.</li><li>Set the quantity with <strong>+</strong> and <strong>−</strong>. If the product has wholesale prices, choose <strong>Retail</strong> or <strong>Wholesale</strong> first.</li><li>Tap <strong>Add to Sales List</strong>.</li><li>To add more products, tap <strong>Search to add</strong> or <strong>Scan to add</strong>. When the list is complete, tap <strong>Continue</strong>.</li><li>Check the sale. If you need to, tap <strong>Owing</strong>, <strong>Customer</strong>, <strong>Add Discount</strong> or <strong>Tax</strong>. Then tap <strong>Continue</strong>.</li><li>Tick how the customer paid, for example <strong>Cash</strong>; the amount due fills in. If they paid two ways, tick both methods and split the amount between their boxes.</li><li>Tap <strong>Continue</strong>. You will see <strong>Sale Successful</strong>.</li><li>Tap <strong>Print/Share receipt</strong> for a receipt, or <strong>Continue</strong> to start the next sale.</li></ol><h5 class="faq-sub-heading">How to make a sale by scanning</h5><ol class="faq-step-list"><li>On the <strong>Sales</strong> page, tap <strong>TAP HERE TO SCAN PRODUCT BARCODE</strong>. Allow ShopKite to use your camera if your phone asks.</li><li>Hold your phone over the product’s barcode. It is added to the sale as soon as it scans. Scan the next product the same way.</li><li>To change a quantity, tap the product in the list, set the <strong>Quantity</strong> and tap <strong>Confirm</strong>.</li><li>Tap <strong>Continue</strong> and finish the sale as above.</li></ol><div class="faq-callout-banner">Using a USB or Bluetooth barcode scanner? See <strong>How To Use A Barcode Scanner Device</strong>.</div><h5 class="faq-sub-heading">If the amount doesn’t match</h5><ul class="faq-step-list"><li>If you enter <strong>more</strong> than the sale total in cash, ShopKite asks whether the extra is <strong>change</strong> to give back. Tap <strong>Yes, continue</strong> if it is, or <strong>Go back</strong> to correct it.</li><li>If you enter <strong>less</strong>, update the amount or add the rest to another payment method.</li><li>If there is no internet, you can save the sale on your phone as an <strong>unsaved sale</strong>. It is sent once you are back online.</li></ul><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sale-records" class="faq-related" data-faq-link="sale-records">How To Find A Sale In Sales Record</a></li><li><a href="#sale-owing" class="faq-related" data-faq-link="sale-owing">What Is An Owing Record &amp; How To Apply It</a></li><li><a href="#sale-discount" class="faq-related" data-faq-link="sale-discount">How To Apply Discounts To A Sale</a></li><li><a href="#sale-refund" class="faq-related" data-faq-link="sale-refund">How To Refund A Sale</a></li><li><a href="#sale-receipt" class="faq-related" data-faq-link="sale-receipt">How To Print Receipts After A Sale</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 9,
            'slug' => 'sale-records',
            'category' => 'Sales',
            'question' => 'How To Find A Sale In Sales Record',
            'answer' => '<div class="faq-demo" data-demo="sale-records" role="region" aria-label="Walkthrough: Finding a sale in Sales Record"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Sales</strong>, tap <strong>Sales Record</strong>.</li><li>Choose the <strong>Time of Sale</strong>: Today’s Sales, Yesterday’s Sales, This Week’s Sales, Last Seven (7) Days Sales, This Month’s Sales, Last Thirty (30) Days Sales, This Year’s Sales, a <strong>Specific Date</strong> or a <strong>Custom Period</strong>.</li><li>To narrow it down, tap <strong>Add more filters</strong> and choose a <strong>Payment Method</strong>, <strong>Staff</strong> member or <strong>Customer</strong>, or show only <strong>Refunded</strong> or <strong>Discounted</strong> sales.</li><li>Tap <strong>View Sale Records</strong>, then tap a sale to see its details.</li></ol><p class="faq-text">Know the receipt number? Tap <strong>Add more filters</strong> and type it in <strong>Search with receipt number</strong> to go straight to the sale.</p><p class="faq-text">From a sale’s details you can <strong>Refund Sale</strong> or <strong>Send/Print Receipt</strong>.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sale-refund" class="faq-related" data-faq-link="sale-refund">How To Refund A Sale</a></li><li><a href="#sale-receipt" class="faq-related" data-faq-link="sale-receipt">How To Print Receipts After A Sale</a></li><li><a href="#gen-date" class="faq-related" data-faq-link="gen-date">How Do I Pick A Date Or Time Period?</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 10,
            'slug' => 'sale-discount',
            'category' => 'Sales',
            'question' => 'How To Apply Discounts To A Sale',
            'answer' => '<div class="faq-demo" data-demo="sale-discount" role="region" aria-label="Walkthrough: Giving a discount on a sale"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Make a sale by searching or scanning, then tap <strong>Continue</strong> on the sales list.</li><li>On the confirm list, tap <strong>Add Discount</strong>.</li><li>Choose <strong>Figure</strong> to take off an amount (for example ₦100), or <strong>Percentage</strong> to take off a percentage (for example 5%).</li><li>Enter the discount and tap <strong>Add Discount</strong>. The new total shows on the confirm list.</li><li>If you like, tap <strong>Customer</strong> to attach the customer who got the discount.</li><li>Tap <strong>Continue</strong>, choose the payment method and finish the sale.</li></ol><p class="faq-text">To find discounted sales later, open <strong>Menu → Sales Record</strong>, tap <strong>Add more filters</strong> and choose <strong>Discounted</strong> under <strong>Refunded/Discounted</strong>.</p><div class="faq-callout-banner">Staff can only give discounts if <strong>Discount on a Sale</strong> is switched on in their permissions.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#prod-discount" class="faq-related" data-faq-link="prod-discount">How To Give A Product A Unit Discount</a></li><li><a href="#sale-make" class="faq-related" data-faq-link="sale-make">How To Make A Sale (Scanning &amp; Searching)</a></li><li><a href="#sale-records" class="faq-related" data-faq-link="sale-records">How To Find A Sale In Sales Record</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 11,
            'slug' => 'sale-tax',
            'category' => 'Sales',
            'question' => 'How To Add Tax To A Sale',
            'answer' => '<div class="faq-demo" data-demo="sale-tax" role="region" aria-label="Walkthrough: Adding tax to a sale"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">If you set up taxes (such as VAT), you can add one to a sale while you sell.</p><ol class="faq-step-list"><li>Make a sale and tap <strong>Continue</strong> to get to the confirm list.</li><li>Tap <strong>Tax</strong>.</li><li>Choose the tax, or <strong>No tax</strong> to remove one.</li><li>Choose <strong>All items</strong>, or <strong>Selected items</strong> and tick the products it applies to.</li><li>Tap <strong>Apply</strong>. The tax shows on the confirm list and on the receipt.</li></ol><ul class="faq-step-list"><li><strong>Excluded from price</strong>: the tax is added on top of the total.</li><li><strong>Included in price</strong>: prices stay the same, and the tax is part of them.</li></ul><div class="faq-callout-banner">No taxes in the list? Add them first in <strong>Menu → General → Taxes</strong>.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#tax-add" class="faq-related" data-faq-link="tax-add">How To Add And Manage Taxes</a></li><li><a href="#tax-collected" class="faq-related" data-faq-link="tax-collected">How To See The Tax You Collected</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 12,
            'slug' => 'sale-receipt',
            'category' => 'Sales',
            'question' => 'How To Print Receipts After A Sale',
            'answer' => '<div class="faq-demo" data-demo="sale-receipt" role="region" aria-label="Walkthrough: Printing or sharing a receipt"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>After a sale, tap <strong>Print/Share receipt</strong>. (For an earlier sale, open it in <strong>Sales Record</strong> and tap <strong>Send/Print Receipt</strong>.)</li><li>Tap <strong>Print Receipt</strong>.</li><li>Choose your printer. Not listed? On Android, tap <strong>Pair a printer</strong> and then <strong>Rescan</strong>; on iPhone, switch the printer on and tap <strong>Rescan</strong> (only Bluetooth LE printers work on iPhone). For Wi-Fi printers, use <strong>Scan for printers</strong> or <strong>Add by address</strong>.</li><li>Once a printer is chosen, pick the paper size to match your roll (58mm or 80mm; A4 on Wi-Fi printers) and tap <strong>Print Receipt</strong>.</li><li>You’ll see <strong>Print successful</strong>. Tap <strong>Close/Continue</strong>, or <strong>Print again</strong> for another copy.</li></ol><h5 class="faq-sub-heading">Sharing a receipt</h5><p class="faq-text">Tap <strong>Share Receipt</strong> instead of Print Receipt. <strong>Receipt preview</strong> opens: choose <strong>Receipt</strong> or <strong>A4 page</strong> and tap <strong>Share</strong> (for example, to WhatsApp). A receipt for a sale that hasn’t been fully paid is marked <strong>UNPAID</strong>.</p><p class="faq-text">On a phone with a built-in printer, <strong>Print Receipt</strong> prints straight away.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#print-which" class="faq-related" data-faq-link="print-which">Which Printers Can I Use With ShopKite?</a></li><li><a href="#print-troubleshoot" class="faq-related" data-faq-link="print-troubleshoot">My Receipt Did Not Print: What Should I Check?</a></li><li><a href="#receipt-details" class="faq-related" data-faq-link="receipt-details">How To Change What Appears On My Receipts</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 13,
            'slug' => 'sale-pause',
            'category' => 'Sales',
            'question' => 'How To Pause A Sale',
            'answer' => '<div class="faq-demo" data-demo="sale-pause" role="region" aria-label="Walkthrough: Pausing and resuming a sale"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Pause a sale when a customer needs a moment, and serve the next customer in the meantime.</p><h5 class="faq-sub-heading">How to pause a sale</h5><ol class="faq-step-list"><li>Add products to the sale as usual.</li><li>On the sales list, tap <strong>Pause</strong>.</li><li>Under <strong>Pause this sale</strong>, type a name you will recognise, for example “Lady in red” or “POS-1”.</li><li>Tap <strong>Add as New Paused Sale</strong>. (If this phone already has a paused sale, you can tap <strong>Add to existing Paused sale</strong> to join them.)</li></ol><h5 class="faq-sub-heading">How to resume a paused sale</h5><ol class="faq-step-list"><li>On the <strong>Sales</strong> page, tap <strong>Resolve Pending Sales</strong>. (You can also open <strong>Menu → Pending Sales</strong>.)</li><li>Under <strong>Paused Sales</strong>, tap the line (for example “1 sale paused”) to open the list, then tap <strong>Resume</strong>.</li><li>Finish the sale as usual.</li></ol><p class="faq-text">Paused sales stay on the phone they were paused on. To remove one, tap <strong>Discard</strong> on it in Pending Sales.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sale-pending" class="faq-related" data-faq-link="sale-pending">How To Check For Pending Sales On A Device</a></li><li><a href="#sale-transfer" class="faq-related" data-faq-link="sale-transfer">How To Transfer A Sale To A Checkout Staff</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 14,
            'slug' => 'sale-owing',
            'category' => 'Sales',
            'question' => 'What Is An Owing Record & How To Apply It',
            'answer' => '<div class="faq-demo" data-demo="owing" role="region" aria-label="Walkthrough: Recording money owed on a sale"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><div class="faq-demo" data-demo="record-payment" role="region" aria-label="Walkthrough: Recording a payment"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">If a customer will owe you for a sale (a credit sale), you can record the amount owed along with the sale. You can also record money <strong>you</strong> owe a customer.</p><h5 class="faq-sub-heading">How to apply an owing record to a sale</h5><ol class="faq-step-list"><li>Make a sale as usual and tap <strong>Continue</strong> to get to the confirm list.</li><li>Tap <strong>Customer</strong>, find them under <strong>Existing customer</strong> (or add them under <strong>New customer</strong>) and tap <strong>Attach customer</strong>.</li><li>Tap <strong>Owing</strong>. Under <strong>Who owes the money?</strong>, leave <strong>My Customer</strong> (they owe you) or switch to <strong>Me (My Business)</strong> (you owe them).</li><li>Enter the amount owed and tap <strong>Attach owing</strong>. The confirm list shows, for example, “Ada Okoro owes ₦5,000.00”.</li><li>Tap <strong>Continue</strong> and take what is being paid now: the payment page only asks for the amount due today.</li><li>Tap <strong>Continue</strong> to finish the sale.</li></ol><h5 class="faq-sub-heading">How to view Owing Records</h5><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong>, then <strong>Owing Records</strong> under <strong>Sales</strong>.</li><li>The orange card at the top shows what <strong>you are owing</strong> and what <strong>you are owed</strong>, and to or by how many people.</li><li>Use <strong>Owing</strong> (what you owe) and <strong>Owed</strong> (what customers owe you) to switch lists. The filter starts on <strong>Unpaid</strong>: choose <strong>All</strong> or <strong>Paid</strong> to see paid records.</li><li>Tap the filter icon, then <strong>Find a customer</strong>, and type a name to see one customer’s records.</li></ol><h5 class="faq-sub-heading">How to record a payment</h5><ol class="faq-step-list"><li>Open the owing record and tap <strong>Record Payment</strong>.</li><li>Under <strong>Record Amount</strong>, enter the amount and tap <strong>Save</strong>.</li><li>Under <strong>Payment Mode</strong>, tap how it was paid (for example <strong>Cash</strong>). You’ll see <strong>Payment Recorded Successful</strong>.</li></ol><p class="faq-text">Once the debt is fully paid, the record is marked <strong>PAID</strong> and the Record Payment button goes away.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#cust-add" class="faq-related" data-faq-link="cust-add">How To Add A New Customer</a></li><li><a href="#sale-make" class="faq-related" data-faq-link="sale-make">How To Make A Sale (Scanning &amp; Searching)</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 15,
            'slug' => 'sale-pending',
            'category' => 'Sales',
            'question' => 'How To Check For Pending Sales On A Device',
            'answer' => '<div class="faq-demo" data-demo="pending-sales" role="region" aria-label="Walkthrough: Checking Pending Sales"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">A sale can be waiting for several reasons, for example a poor connection. <strong>Pending Sales</strong> shows everything that still needs your attention on this phone, in one place.</p><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Sales</strong>, tap <strong>Pending Sales</strong>. (The Sales page also shows <strong>Resolve Pending Sales</strong> when something is waiting.)</li></ol><h5 class="faq-sub-heading">What you may see</h5><p class="faq-text">Only the sections that have sales are shown, in this order:</p><ul class="faq-step-list"><li><strong>Unsaved Sales</strong>: completed sales saved on this phone that haven’t reached ShopKite yet. Tap <strong>Send now</strong>, or <strong>Send all</strong>.</li><li><strong>Not Finished on the Server</strong>: sales ShopKite received but hasn’t completed, because they’re still being recorded or are held until someone checks them. Tap <strong>View</strong>; where allowed you can also <strong>Mark as reviewed</strong> or <strong>Correct sale time</strong>.</li><li><strong>Sale Time Reviews</strong>: older sales whose time looks wrong. See <strong>What Does “To Review” Mean On A Sale?</strong></li><li><strong>Unfinished Sales</strong>: a sale you started but didn’t complete. Tap <strong>Continue</strong>, <strong>Share</strong> or <strong>Discard</strong>.</li><li><strong>Paused Sales</strong>: sales paused to finish later. Tap <strong>Resume</strong>, <strong>Share</strong> or <strong>Discard</strong>.</li></ul><p class="faq-text">Pending sales are kept on the phone where they were made, and unsaved sales are sent automatically once the phone is online.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sale-review" class="faq-related" data-faq-link="sale-review">What Does “To Review” Mean On A Sale?</a></li><li><a href="#sale-saved-phone" class="faq-related" data-faq-link="sale-saved-phone">What Does “Saved On This Phone Only” Mean?</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 16,
            'slug' => 'sale-refund',
            'category' => 'Sales',
            'question' => 'How To Refund A Sale',
            'answer' => '<div class="faq-demo" data-demo="refund" role="region" aria-label="Walkthrough: Refunding a sale"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Sales</strong>, tap <strong>Sales Record</strong>, find the sale and tap it.</li><li>Tap <strong>Refund Sale</strong>.</li><li>Tick the items coming back and set how many. <strong>Put back in stock</strong> is ticked; untick it for damaged or expired items (“Not put back in stock”).</li><li>Type the <strong>Reason for refund</strong> and tap <strong>Confirm Refund</strong>.</li><li>On <strong>Confirm refund</strong>, check the <strong>Refund value</strong> and <strong>To pay back</strong>, set the amount <strong>Paid back now</strong> and how it is paid back, enter <strong>Your PIN</strong> and tap <strong>Refund</strong>.</li><li>You’ll see <strong>Sales Refund Successful</strong>. <strong>Continue</strong> takes you back to Sales Record.</li></ol><div class="faq-callout-banner">Refunds can’t be undone, so choose the quantities carefully.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sale-records" class="faq-related" data-faq-link="sale-records">How To Find A Sale In Sales Record</a></li><li><a href="#sale-make" class="faq-related" data-faq-link="sale-make">How To Make A Sale (Scanning &amp; Searching)</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 17,
            'slug' => 'sale-transfer',
            'category' => 'Sales',
            'question' => 'How To Transfer A Sale To A Checkout Staff',
            'answer' => '<div class="faq-demo" data-demo="sale-transfer" role="region" aria-label="Walkthrough: Sending a sale to checkout"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">In a busy shop, a sales staff member can pick the products and send the sale to a checkout staff member, who takes the payment.</p><h5 class="faq-sub-heading">Before you begin</h5><ul class="faq-step-list"><li>Both phones must be on the <strong>same Wi-Fi</strong> (for example, the shop’s Wi-Fi) with ShopKite open.</li><li>The person at the till must be set up as checkout staff in <strong>My Staff</strong>.</li></ul><h5 class="faq-sub-heading">How to send a sale to checkout</h5><ol class="faq-step-list"><li>Add the products to the sale as usual.</li><li>On the sales list, tap <strong>Find Checkout</strong>. ShopKite looks for checkout staff on your Wi-Fi.</li><li>Once one is found, the button says <strong>Transfer to Checkout</strong>. Tap it.</li><li>Tap the checkout staff member to send the sale to. You will see <strong>Sent to checkout</strong>.</li></ol><div class="faq-callout-banner">If it says <strong>No checkout staff found</strong>, check that the checkout phone is on the same Wi-Fi with ShopKite open, then tap <strong>Find Checkout</strong> again.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sale-receive" class="faq-related" data-faq-link="sale-receive">How To Receive &amp; Complete A Sale Sent By Sales Staff</a></li><li><a href="#store-staff" class="faq-related" data-faq-link="store-staff">How To Manage Staff &amp; Permissions In My Store</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 18,
            'slug' => 'sale-receive',
            'category' => 'Sales',
            'question' => 'How To Receive & Complete A Sale Sent By Sales Staff',
            'answer' => '<div class="faq-demo" data-demo="sale-receive" role="region" aria-label="Walkthrough: Completing a sale sent to checkout"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">When a sales staff member sends you a sale, it appears on your phone straight away, as long as you are both on the same Wi-Fi with ShopKite open.</p><ol class="faq-step-list"><li>A <strong>New sale for checkout</strong> pop-up appears with the sale.</li><li>Tap the sale. It opens on the confirm list, ready to finish.</li><li>Tap <strong>Continue</strong>, take the payment and finish the sale as usual.</li></ol><p class="faq-text">Busy with another customer? Tap <strong>Later</strong>. The sale waits in <strong>Pending Sales → Paused Sales</strong>, marked “From” the sales rep with its number for the day; tap <strong>Resume</strong> when you’re ready. The pop-up’s <strong>Pending Sales</strong> button takes you there directly.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sale-transfer" class="faq-related" data-faq-link="sale-transfer">How To Transfer A Sale To A Checkout Staff</a></li><li><a href="#sale-pending" class="faq-related" data-faq-link="sale-pending">How To Check For Pending Sales On A Device</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 19,
            'slug' => 'sale-wholesale',
            'category' => 'Sales',
            'question' => 'How To Sell A Product At A Wholesale Price',
            'answer' => '<div class="faq-demo" data-demo="wholesale-sale" role="region" aria-label="Walkthrough: Selling at a wholesale price"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">If a product has a wholesale price (for example a carton of 12), you can sell it by the carton instead of one by one.</p><ol class="faq-step-list"><li>Make a sale and open the product (by search or scan).</li><li>You will see <strong>Retail</strong> and <strong>Wholesale</strong> tabs. <strong>Retail</strong> is the normal single-item price.</li><li>Tap <strong>Wholesale</strong>. The first time, a <strong>Selling in packs</strong> tip explains how it works: tap <strong>Got it</strong>. If the product has one wholesale price, it is picked for you; if it has several, tap the one you want.</li><li>Use <strong>+</strong> and <strong>−</strong> to add or remove <strong>whole packs</strong>. The line below shows the total, for example “3 packs of 12 = 36 items”, and the <strong>Total Price</strong> updates as you go.</li><li>Tap <strong>Add to Sales List</strong>. On the sales list the item shows <strong>Wholesale price:</strong> with the price.</li></ol><p class="faq-text">To change the number of packs, tap the item on the sales list (before <strong>Continue</strong>), set the <strong>Packs of 12</strong> and tap <strong>Confirm</strong>. To sell a quantity that isn’t whole packs, use the <strong>Retail</strong> tab.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#prod-volume" class="faq-related" data-faq-link="prod-volume">What Is Wholesale Pricing &amp; How To Set It?</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 20,
            'slug' => 'sale-search-missing',
            'category' => 'Sales',
            'question' => 'What If I Cannot Find A Product While Selling?',
            'answer' => '<div class="faq-demo" data-demo="not-found" role="region" aria-label="Walkthrough: Selling a product that isn’t in your store"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>While selling, search for the product as usual.</li><li>If it isn’t in your store, tap <strong>Tap here to search and add it</strong>.</li><li>Products <strong>From ShopKite</strong> that your store doesn’t stock yet show up (“Not in this store yet. Tap one to add it.”). Tap the right one.</li><li>Tap <strong>Add to store</strong>, enter your prices and quantity, and tap <strong>Add Product</strong>. You can then sell it straight away.</li></ol><p class="faq-text">If ShopKite has no match either, the button becomes <strong>Tap here to add it</strong>, so you can add the product yourself.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#prod-add" class="faq-related" data-faq-link="prod-add">How To Add A New Product (Search, Scan &amp; Custom)</a></li><li><a href="#sale-make" class="faq-related" data-faq-link="sale-make">How To Make A Sale (Scanning &amp; Searching)</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 21,
            'slug' => 'sale-saved-phone',
            'category' => 'Sales',
            'question' => 'What Does “Saved On This Phone Only” Mean?',
            'answer' => '<div class="faq-demo" data-demo="saved-phone" role="region" aria-label="Walkthrough: Keeping a sale made with no internet"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><h5 class="faq-sub-heading">Sales made with no internet</h5><ol class="faq-step-list"><li>If there’s no internet when you complete a sale, ShopKite says <strong>No internet connection</strong>: the sale couldn’t be sent, but you can keep it on this phone.</li><li>Tap <strong>Save as unsaved sale</strong>. <strong>Pending Sales</strong> opens with the sale under <strong>Unsaved Sales</strong>.</li><li>ShopKite sends it by itself once you’re online (it checks every minute), or tap <strong>Send now</strong> or <strong>Send all</strong>.</li></ol><p class="faq-text">Until it’s sent, the sale shows in Sales Record but isn’t added to its total.</p><h5 class="faq-sub-heading">“Saved on this phone only”</h5><p class="faq-text">You see this when you add a <strong>customer</strong> or <strong>supplier</strong> while ShopKite can’t be reached. They are kept on this phone and sent to ShopKite as soon as the connection is back.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sale-pending" class="faq-related" data-faq-link="sale-pending">How To Check For Pending Sales On A Device</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 22,
            'slug' => 'sale-review',
            'category' => 'Sales',
            'question' => 'What Does “To Review” Mean On A Sale?',
            'answer' => '<div class="faq-demo" data-demo="sale-review" role="region" aria-label="Walkthrough: Clearing a sale marked To review"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">ShopKite holds a sale for checking (<strong>To review</strong>) when something about it looks wrong, for example its time is in the future, more than 3 months ago, or before your store’s first sale, which can happen if the phone’s clock is wrong. The sale shows an hourglass in Sales Record until it’s cleared.</p><ol class="faq-step-list"><li>Open the sale: from <strong>Menu → Pending Sales</strong> (tap <strong>View</strong> under <strong>Not Finished on the Server</strong>) or from <strong>Sales Record</strong>.</li><li>On the <strong>To review</strong> card, tap <strong>Mark as reviewed</strong> if the sale is right. Add a note if you like, and confirm.</li><li>If the time is wrong, store owners can tap <strong>Correct sale time</strong>: choose when the sale was made, then the time, and tap <strong>Correct</strong>.</li></ol><p class="faq-text">Once cleared, the sale is completed and counts in your records as normal.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sale-pending" class="faq-related" data-faq-link="sale-pending">How To Check For Pending Sales On A Device</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 23,
            'slug' => 'sale-pay-wait',
            'category' => 'Sales',
            'question' => 'Why Does It Say “Hold On While We Confirm Your Payment”?',
            'answer' => '<p class="faq-text">After you pay for a subscription or a report, ShopKite waits for the payment to be confirmed. During this time you will see a cover that says <strong>“Hold on while we confirm your payment.”</strong></p><div class="faq-shots"><figure class="faq-shot"><img src="@asset(img/faq/app/payment-confirming.webp)" alt="Confirming a payment" width="420" loading="lazy" decoding="async"><figcaption>Confirming a payment</figcaption></figure></div><ul class="faq-step-list"><li>Please <strong>do not close the page or the app</strong> until it is done.</li><li>If it takes long, nothing is lost: when you return to the app, ShopKite checks the payment again.</li><li>If you are told the payment is “not finished”, tap <strong>Check again</strong> in a moment. You will not be charged twice.</li></ul><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#store-subscription" class="faq-related" data-faq-link="store-subscription">How To Check My Subscription Status</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 24,
            'slug' => 'prod-add',
            'category' => 'Products & Inventory',
            'question' => 'How To Add A New Product (Search, Scan & Custom)',
            'answer' => '<div class="faq-demo" data-demo="add-product" role="region" aria-label="Walkthrough: Adding a product"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><h5 class="faq-sub-heading">How to add a product</h5><ol class="faq-step-list"><li>On the <strong>Sales</strong> page, tap <strong>Products</strong> at the bottom. (Or open <strong>Menu → Product → Add or Search Product</strong>.)</li><li>Tap <strong>Tap here to search for a product</strong> and type the product’s name or barcode, or tap the scan card and scan its barcode.</li><li>If it is already in your store, tap it to open it. If not, ShopKite’s own products show under <strong>From ShopKite</strong> as you type: tap one and most details are filled in. If it isn’t there, tap <strong>Tap here to add it</strong> (beside <strong>Can’t find the product?</strong>).</li><li>On <strong>Add New Product</strong>, fill in the <strong>Product Name</strong>, the size (for example <strong>Size</strong> 1kg; a second size is optional), <strong>Product Category</strong> and, if you like, <strong>Manufacturer (optional)</strong>.</li><li>Set the <strong>Unit Cost/Supplier Price</strong> and the <strong>Unit Selling Price</strong> for one unit.</li><li>Set how many you have (<strong>Add Quantity</strong>) and your <strong>Minimum Quantity</strong> for low-stock alerts.</li><li>If you like, tap <strong>Add Photo</strong> or <strong>Add Wholesale Price</strong>, choose an <strong>Expiry date (optional)</strong>, or set a <strong>Unit Discount</strong> or <strong>Tax</strong>.</li><li>Tap <strong>Add Product</strong>. It stays grey until the prices and quantity are filled in. You will see <strong>Product Added Successfully</strong>.</li></ol><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#prod-update" class="faq-related" data-faq-link="prod-update">How To Update A Product</a></li><li><a href="#prod-volume" class="faq-related" data-faq-link="prod-volume">What Is Wholesale Pricing &amp; How To Set It?</a></li><li><a href="#prod-manufacturer" class="faq-related" data-faq-link="prod-manufacturer">How To Choose Or Suggest A Manufacturer And Category</a></li><li><a href="#prod-photo" class="faq-related" data-faq-link="prod-photo">How To Add Or View A Product Photo</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 25,
            'slug' => 'prod-update',
            'category' => 'Products & Inventory',
            'question' => 'How To Update A Product',
            'answer' => '<div class="faq-demo" data-demo="update-product" role="region" aria-label="Walkthrough: Updating a product"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>On the <strong>Sales</strong> page, tap <strong>Products</strong> at the bottom (or open <strong>Menu → Product → Product List</strong>).</li><li>Search for the product, or scan its barcode, and tap it.</li><li>Change what you need: prices, <strong>Add Quantity</strong>, <strong>Minimum Quantity</strong>, wholesale prices, expiry date, <strong>Unit Discount</strong> or <strong>Tax</strong>. Products your store added can also change their name, size, category and manufacturer.</li><li>Tap <strong>Update Product</strong>. You will see <strong>Product Updated Successfully</strong>.</li></ol><div class="faq-callout-banner">To lower a product’s quantity (for example after a stock count), use <strong>Reduce/Reset Quantity</strong> on the product’s page. See <strong>How To Reduce Or Reset A Product’s Quantity</strong>.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#prod-reset-qty" class="faq-related" data-faq-link="prod-reset-qty">How To Reduce Or Reset A Product’s Quantity</a></li><li><a href="#prod-other-store" class="faq-related" data-faq-link="prod-other-store">Why Can’t I Change A Product’s Name Or Size?</a></li><li><a href="#prod-history" class="faq-related" data-faq-link="prod-history">How To Check A Product\'s History</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 26,
            'slug' => 'prod-delete',
            'category' => 'Products & Inventory',
            'question' => 'How To Delete A Product',
            'answer' => '<div class="faq-demo" data-demo="delete-product" role="region" aria-label="Walkthrough: Deleting a product"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Product</strong>, tap <strong>Product List</strong>.</li><li>Search for the product and tap it.</li><li>Scroll down and tap <strong>Delete</strong>.</li><li>Read the warning and tap <strong>Yes, I want to delete this</strong>.</li><li>Enter your 4-digit PIN and tap <strong>Delete this item</strong>. You will see <strong>Product Deleted Successfully</strong>.</li></ol><div class="faq-callout-banner">You can’t undo this. If you only want to set the stock to zero, use <strong>Reduce/Reset Quantity</strong> instead.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#prod-reset-qty" class="faq-related" data-faq-link="prod-reset-qty">How To Reduce Or Reset A Product’s Quantity</a></li><li><a href="#prod-update" class="faq-related" data-faq-link="prod-update">How To Update A Product</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 27,
            'slug' => 'prod-move',
            'category' => 'Products & Inventory',
            'question' => 'How To Move Products Across Stores / Warehouses',
            'answer' => '<div class="faq-demo" data-demo="move-products" role="region" aria-label="Walkthrough: Moving products to another store"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><div class="faq-demo" data-demo="receive-products" role="region" aria-label="Walkthrough: Receiving moved products"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">You can move stock between your own stores and warehouses, for example from your warehouse to a shop.</p><h5 class="faq-sub-heading">Before you begin</h5><ul class="faq-step-list"><li>Sign in to the store or warehouse the products are leaving from.</li><li>The person receiving the products must be staff in the receiving store.</li><li>Products can only be moved between your own stores. If you only have one, create another first.</li></ul><h5 class="faq-sub-heading">How to move products</h5><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Product</strong>, tap <strong>Move Products</strong>. You will see two tabs: <strong>Sent</strong> and <strong>Received</strong>.</li><li>Tap <strong>Move Products</strong> at the bottom.</li><li>Search for or scan a product. Set how many to move (<strong>Add Quantity</strong>). The <strong>Unit Cost/Supplier Price</strong> and <strong>Unit Selling Price</strong> start at the product’s own prices: change them for the other store if you need to. An <strong>Expiry date</strong> is optional.</li><li>Tap <strong>Add to list</strong>. Add more products with <strong>Search to add</strong> or <strong>Scan to add</strong>.</li><li>Tap <strong>Continue</strong>.</li><li>Choose the store under <strong>Stores</strong>, then <strong>Who will receive it</strong>. Add <strong>Remarks (Optional)</strong> if you like.</li><li>Tap <strong>Confirm</strong>. You will see <strong>Products Moved Successfully</strong>.</li></ol><p class="faq-text">The move shows as <strong>Pending</strong> on the <strong>Sent</strong> tab until the other store receives it.</p><h5 class="faq-sub-heading">How to receive moved products</h5><ol class="faq-step-list"><li>In the receiving store, open <strong>Menu → Move Products</strong> and tap <strong>Received</strong>.</li><li>Tap the pending move and check the products.</li><li>Tap <strong>Receive Product(s)</strong>, then <strong>Receive</strong> on <strong>Receive these products?</strong>. You will see <strong>Products received</strong>, and they are added to your stock.</li></ol><h5 class="faq-sub-heading">How to turn down a move</h5><ol class="faq-step-list"><li>In the receiving store, open the pending move and tap <strong>Cancel request</strong>.</li><li>Type the reason, so the sending store knows why, and tap <strong>Confirm</strong>. The products stay with the sending store.</li></ol><p class="faq-text">To share a move’s details, open it and tap <strong>Share</strong>.</p><div class="faq-callout-banner">Tip: when you create a new store, the <strong>Copy products from…</strong> option copies your product list across, so moving stock later is easier.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#store-create" class="faq-related" data-faq-link="store-create">How To Create A New Store Or Warehouse</a></li><li><a href="#store-switch" class="faq-related" data-faq-link="store-switch">How To Switch Between Stores</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 28,
            'slug' => 'prod-reset-qty',
            'category' => 'Products & Inventory',
            'question' => 'How To Reduce Or Reset A Product’s Quantity',
            'answer' => '<div class="faq-demo" data-demo="reduce-qty" role="region" aria-label="Walkthrough: Reducing or resetting a quantity"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Use this when you have fewer items than ShopKite shows, for example after a stock count, or damaged or stolen goods.</p><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Product</strong>, tap <strong>Product List</strong>, then search for the product and tap it.</li><li>Tap <strong>Reduce/Reset Quantity</strong>.</li><li>Set the <strong>New quantity</strong>. It starts one below what’s in store; <strong>0</strong> resets it.</li><li>Enter your 4-digit PIN.</li><li>If you like, add a <strong>Reason (optional)</strong>, then tap <strong>Confirm Reduce/Reset</strong>. You will see <strong>Reduce/Reset Quantity Successful</strong>.</li></ol><div class="faq-callout-banner">To <strong>add</strong> stock, record a supply or use <strong>Add Quantity</strong> on the product’s page. To set <strong>every</strong> product in a store to zero, see <strong>How To Reset Quantities Of All Products To Zero</strong>.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#gen-reset-store" class="faq-related" data-faq-link="gen-reset-store">How To Reset Quantities Of All Products To Zero</a></li><li><a href="#sup-record" class="faq-related" data-faq-link="sup-record">How To Record A New Supply</a></li><li><a href="#prod-history" class="faq-related" data-faq-link="prod-history">How To Check A Product\'s History</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 29,
            'slug' => 'prod-expiry',
            'category' => 'Products & Inventory',
            'question' => 'How To Check Expiring Products',
            'answer' => '<div class="faq-demo" data-demo="expiring" role="region" aria-label="Walkthrough: Checking expiring products"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Product</strong>, tap <strong>Product List</strong>.</li><li>Tap the <strong>Expiring</strong> tab.</li><li>Tap the list beside the search box to show <strong>All</strong> products with an expiry date, those expiring within <strong>90</strong>, <strong>60</strong>, <strong>30</strong> or <strong>7 days</strong>, or those already <strong>Expired</strong>. Each choice shows how many products it has.</li></ol><p class="faq-text">Add an expiry date when you add or update a product, or when you record a supply. You can also export expiring products by email from <strong>Menu → General → Export Records</strong>.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#gen-export" class="faq-related" data-faq-link="gen-export">How To Export My Store Records</a></li><li><a href="#prod-min-qty" class="faq-related" data-faq-link="prod-min-qty">What Is Minimum Quantity &amp; Low-Stock Alerts?</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 30,
            'slug' => 'prod-min-qty',
            'category' => 'Products & Inventory',
            'question' => 'What Is Minimum Quantity & Low-Stock Alerts?',
            'answer' => '<div class="faq-demo" data-demo="low-stock" role="region" aria-label="Walkthrough: Seeing low-stock products"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><h5 class="faq-sub-heading">What is Minimum Quantity?</h5><p class="faq-text">The minimum quantity is the lowest number of a product you want to keep. When your stock reaches it, ShopKite tells you it’s time to restock.</p><p class="faq-text">For example, if the minimum quantity for Coca-Cola is 12, you are alerted when you have 12 or fewer left.</p><p class="faq-text">Set it when you add or update a product, or when you record a supply.</p><h5 class="faq-sub-heading">How to see low-stock products</h5><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Product</strong>, tap <strong>Product List</strong>.</li><li>Tap the <strong>Low Stock</strong> tab. Each product shows, for example, <strong>Low stock: 8 left (minimum 24)</strong> or <strong>Out of stock (minimum 24)</strong>.</li><li>Tap the list beside the search box to sort by <strong>Lowest stock first</strong>, <strong>Alphabetical (A-Z)</strong>, <strong>Latest added first</strong> or <strong>Earliest added first</strong>.</li></ol><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#prod-expiry" class="faq-related" data-faq-link="prod-expiry">How To Check Expiring Products</a></li><li><a href="#sup-record" class="faq-related" data-faq-link="sup-record">How To Record A New Supply</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 31,
            'slug' => 'prod-volume',
            'category' => 'Products & Inventory',
            'question' => 'What Is Wholesale Pricing & How To Set It?',
            'answer' => '<div class="faq-demo" data-demo="wholesale-price" role="region" aria-label="Walkthrough: Adding a wholesale price"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><h5 class="faq-sub-heading">What is a wholesale price?</h5><p class="faq-text">A wholesale price lets you sell <strong>a set number of units at a lower price each</strong>. For example, a bottle of Coke sells for ₦100 each, but a carton of 12 sells for ₦1,100. You set the number of units and the price once, and ShopKite fills it in when you sell.</p><p class="faq-text">You can give each wholesale price a <strong>label</strong>, such as “Pack”, “Roll”, “Crate”, “Sachet” or “Carton”, so it is easy to pick when selling.</p><h5 class="faq-sub-heading">How to add a wholesale price to a product</h5><ol class="faq-step-list"><li>On the Sales page, tap <strong>Products</strong> at the bottom, then find the product (search or scan).</li><li>Tap <strong>Add Wholesale Price</strong>.</li><li>Enter the <strong>Quantity</strong> (how many units), the <strong>Wholesale Selling Price</strong> for that quantity, and a <strong>Label</strong>. The quantity must be 2 or more, and the price for each unit must be lower than the unit selling price.</li><li>Tap <strong>Add Wholesale Price</strong>, then <strong>Update Product</strong> to save.</li></ol><p class="faq-text">To remove one, tap the bin icon beside it, enter your PIN and tap <strong>Delete</strong>, then tap <strong>Update Product</strong>. You can add as many wholesale prices as you need.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sale-wholesale" class="faq-related" data-faq-link="sale-wholesale">How To Sell A Product At A Wholesale Price</a></li><li><a href="#prod-discount" class="faq-related" data-faq-link="prod-discount">How To Give A Product A Unit Discount</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 32,
            'slug' => 'prod-history',
            'category' => 'Products & Inventory',
            'question' => 'How To Check A Product\'s History',
            'answer' => '<div class="faq-demo" data-demo="product-history" role="region" aria-label="Walkthrough: Checking a product’s history"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">A product’s history shows everything that changed its stock: sales, supplies, refunds, moves and quantity changes, with who did it and when.</p><ol class="faq-step-list"><li>On the <strong>Sales</strong> page, tap <strong>Products</strong> at the bottom, then search for the product (or scan it) and tap it.</li><li>Tap <strong>Product History</strong>.</li><li>Tap <strong>Select Duration</strong> and choose a period: <strong>Today</strong>, <strong>All Time</strong>, <strong>Last (7) Seven Days</strong>, <strong>Last (30) Thirty Days</strong>, <strong>Last (90) Ninety Days</strong>, <strong>A Specific Day</strong> or a <strong>Custom Date</strong>.</li></ol><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#prod-update" class="faq-related" data-faq-link="prod-update">How To Update A Product</a></li><li><a href="#gen-date" class="faq-related" data-faq-link="gen-date">How Do I Pick A Date Or Time Period?</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 33,
            'slug' => 'prod-photo',
            'category' => 'Products & Inventory',
            'question' => 'How To Add Or View A Product Photo',
            'answer' => '<div class="faq-demo" data-demo="product-photo" role="region" aria-label="Walkthrough: Adding and viewing a product photo"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>When you add a new product that isn’t on ShopKite yet, tap <strong>Add Photo</strong> on <strong>Add New Product</strong>.</li><li>Choose <strong>Take a photo</strong> or <strong>Choose from gallery</strong>. The button then reads <strong>Update Photo</strong>; tap the picture to see it bigger.</li><li>To see a product’s photo later, open the product and tap <strong>View photo</strong> (pinch to zoom). Tap the <strong>×</strong> to close it.</li></ol><p class="faq-text">Products that come from ShopKite’s own list already have their photo, and it can’t be changed (“Photo can’t be changed”). A square photo on a plain background looks best. If ShopKite can’t open your pictures, allow it to use your photos in your phone’s settings, then try again.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#prod-add" class="faq-related" data-faq-link="prod-add">How To Add A New Product (Search, Scan &amp; Custom)</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 34,
            'slug' => 'prod-discount',
            'category' => 'Products & Inventory',
            'question' => 'How To Give A Product A Unit Discount',
            'answer' => '<div class="faq-demo" data-demo="unit-discount" role="region" aria-label="Walkthrough: Giving a product a unit discount"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">A unit discount takes a fixed amount (or a percentage) off <strong>every unit sold</strong>. For example, a product that sells for ₦2,000 with a ₦100 discount sells for ₦1,900 each, so 2 units come to ₦3,800.</p><ol class="faq-step-list"><li>Open the product (<strong>Products</strong> → search or scan) and scroll to <strong>Unit Discount</strong>.</li><li>Choose the <strong>Type</strong>: <strong>Amount</strong> (a fixed value) or <strong>Percent</strong>.</li><li>Enter the discount and tap <strong>Update Product</strong>.</li></ol><div class="faq-shots"><figure class="faq-shot"><img src="@asset(img/faq/app/add-product-discount-tax.webp)" alt="The discount and tax fields" width="420" loading="lazy" decoding="async"><figcaption>The discount and tax fields</figcaption></figure><figure class="faq-shot"><img src="@asset(img/faq/app/product-discount-details.webp)" alt="A product with a discount" width="420" loading="lazy" decoding="async"><figcaption>A product with a discount</figcaption></figure></div><div class="faq-callout-banner">If the discount would make the item sell below its cost price, ShopKite warns you with <strong>“Discount goes below cost”</strong>. Tap <strong>Go back</strong> to change it, or <strong>Save anyway</strong>. A percentage discount cannot be more than 100. If you want a lower price for buying several units together, use <strong>Wholesale Price</strong> instead.</div><p class="faq-text">Discounted items show the discount in the sale list and on receipts, and in the confirm list.</p><div class="faq-shots"><figure class="faq-shot"><img src="@asset(img/faq/app/sale-item-discount.webp)" alt="A discounted item on the sale page" width="420" loading="lazy" decoding="async"><figcaption>A discounted item on the sale page</figcaption></figure><figure class="faq-shot"><img src="@asset(img/faq/app/confirm-list-discount.webp)" alt="The confirm list" width="420" loading="lazy" decoding="async"><figcaption>The confirm list</figcaption></figure></div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sale-discount" class="faq-related" data-faq-link="sale-discount">How To Apply Discounts To A Sale</a></li><li><a href="#prod-volume" class="faq-related" data-faq-link="prod-volume">What Is Wholesale Pricing &amp; How To Set It?</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 35,
            'slug' => 'prod-tax',
            'category' => 'Products & Inventory',
            'question' => 'How To Add A Discount Or Tax To A Product',
            'answer' => '<div class="faq-demo" data-demo="product-tax" role="region" aria-label="Walkthrough: Setting a product’s tax"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Once you have added a tax (see <strong>How To Add And Manage Taxes</strong>), you can set it as a product’s default tax.</p><ol class="faq-step-list"><li>Open the product and scroll to <strong>Tax</strong>.</li><li>Choose the tax from the list (or <strong>No tax</strong>).</li><li>Tap <strong>Update Product</strong>.</li></ol><p class="faq-text">A tax that is <strong>excluded from the price</strong> is added on top at the till (the confirm list shows “Tax (excl.)”). A tax <strong>included in the price</strong> is already part of it.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#tax-add" class="faq-related" data-faq-link="tax-add">How To Add And Manage Taxes</a></li><li><a href="#prod-discount" class="faq-related" data-faq-link="prod-discount">How To Give A Product A Unit Discount</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 36,
            'slug' => 'prod-manufacturer',
            'category' => 'Products & Inventory',
            'question' => 'How To Choose Or Suggest A Manufacturer And Category',
            'answer' => '<div class="faq-demo" data-demo="manufacturer" role="region" aria-label="Walkthrough: Choosing or suggesting a manufacturer"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">When you add a product, you can choose its <strong>Category</strong> and, if you like, its <strong>Manufacturer</strong>.</p><ol class="faq-step-list"><li>On the product page, tap <strong>Product Category</strong> and choose one. For <strong>Manufacturer (optional)</strong>, tap it and type to search.</li><li>If you cannot find yours, tap <strong>Can’t find it? Suggest a manufacturer</strong> (or <strong>Suggest a product category</strong>).</li><li>Type the <strong>Name</strong>, and optionally the industry, contact details and a note, then tap <strong>Send</strong>.</li></ol><div class="faq-shots"><figure class="faq-shot"><img src="@asset(img/faq/app/product-manufacturer.webp)" alt="The manufacturer field" width="420" loading="lazy" decoding="async"><figcaption>The manufacturer field</figcaption></figure><figure class="faq-shot"><img src="@asset(img/faq/app/manufacturer-search.webp)" alt="Searching manufacturers" width="420" loading="lazy" decoding="async"><figcaption>Searching manufacturers</figcaption></figure><figure class="faq-shot"><img src="@asset(img/faq/app/suggest-manufacturer.webp)" alt="Suggesting one" width="420" loading="lazy" decoding="async"><figcaption>Suggesting one</figcaption></figure></div><div class="faq-callout-banner">The ShopKite team reviews every suggestion and adds it to the list. The manufacturer cannot be changed after the product is added, except by the store that added it.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#prod-add" class="faq-related" data-faq-link="prod-add">How To Add A New Product (Search, Scan &amp; Custom)</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 37,
            'slug' => 'prod-other-store',
            'category' => 'Products & Inventory',
            'question' => 'Why Can’t I Change A Product’s Name Or Size?',
            'answer' => '<div class="faq-demo" data-demo="sister-product" role="region" aria-label="Walkthrough: A product from another store"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">When a product came from <strong>another of your stores</strong>, only that store can change its <strong>name, size and category</strong>. You will see a note at the top of the product: “This product came from another of your stores. Only that store can change its name, size and category.”</p><ul class="faq-step-list"><li>You <strong>can</strong> still change the prices, quantity, minimum quantity, wholesale prices, expiry date, discount and tax in your own store.</li><li>Its manufacturer is locked too: “Only the store that added this product can change its manufacturer.”</li><li>To change the name, size or category, switch to the store that added the product and change it there.</li><li>Changing products also needs the <strong>Update Products</strong> permission. If you do not have it, ask your store owner.</li></ul><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#store-switch" class="faq-related" data-faq-link="store-switch">How To Switch Between Stores</a></li><li><a href="#acc-request" class="faq-related" data-faq-link="acc-request">What Does “Your Permissions Don’t Include…” Mean?</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 38,
            'slug' => 'cust-add',
            'category' => 'Customer Management',
            'question' => 'How To Add A New Customer',
            'answer' => '<div class="faq-demo" data-demo="add-customer" role="region" aria-label="Walkthrough: Adding a customer"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><div class="faq-demo" data-demo="attach-customer" role="region" aria-label="Walkthrough: Attaching a customer to a sale"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Save your regular customers so you can attach them to sales, record what they owe, and remember their birthdays.</p><h5 class="faq-sub-heading">How to add a new customer</h5><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Customer</strong>, tap <strong>New Customer</strong>.</li><li>Enter their <strong>First Name</strong>, <strong>Last Name</strong> and <strong>Mobile Number</strong>, and choose <strong>Male</strong> or <strong>Female</strong> under <strong>Gender</strong>.</li><li>For a birthday, tap <strong>Pick date</strong>, choose the Month and Day (the Year is optional) and tap <strong>Done</strong>. Tap <strong>Add more info</strong> for an email, address or extra mobile number.</li><li>Tap <strong>Add Customer</strong>. You will see <strong>New Customer Added Successfully</strong>.</li></ol><h5 class="faq-sub-heading">How to attach a customer to a sale</h5><ol class="faq-step-list"><li>Make a sale and tap <strong>Continue</strong> to get to the confirm list.</li><li>Tap <strong>Customer</strong>.</li><li>Under <strong>Existing customer</strong>, search by name or phone number and tap the customer, then tap <strong>Attach customer</strong>.</li><li>New customer? Tap <strong>New customer</strong>, type the <strong>Customer name</strong>, choose <strong>Male</strong> or <strong>Female</strong>, add a <strong>Phone number (optional)</strong> and tap <strong>Add &amp; attach</strong>. If a saved customer already has that name, the button says <strong>Attach customer</strong> and attaches them.</li></ol><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#cust-update" class="faq-related" data-faq-link="cust-update">How To Update Customer Details</a></li><li><a href="#cust-gender" class="faq-related" data-faq-link="cust-gender">Why Does ShopKite Ask For A Customer’s Gender?</a></li><li><a href="#sale-owing" class="faq-related" data-faq-link="sale-owing">What Is An Owing Record &amp; How To Apply It</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 39,
            'slug' => 'cust-update',
            'category' => 'Customer Management',
            'question' => 'How To Update Customer Details',
            'answer' => '<div class="faq-demo" data-demo="update-customer" role="region" aria-label="Walkthrough: Updating a customer"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Customer</strong>, tap <strong>List of Customers</strong>.</li><li>Search for the customer and tap them.</li><li>Tap <strong>Edit</strong>.</li><li>Change the details you need.</li><li>Tap <strong>Update Customer</strong>. You will see <strong>Customer Updated Successfully</strong>.</li></ol><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#cust-add" class="faq-related" data-faq-link="cust-add">How To Add A New Customer</a></li><li><a href="#cust-birthday" class="faq-related" data-faq-link="cust-birthday">How To Check Upcoming Customer Birthdays</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 40,
            'slug' => 'cust-birthday',
            'category' => 'Customer Management',
            'question' => 'How To Check Upcoming Customer Birthdays',
            'answer' => '<div class="faq-demo" data-demo="birthdays" role="region" aria-label="Walkthrough: Customer birthdays"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Customer</strong>, tap <strong>Birthdays</strong>.</li><li>Your customers are listed by their next birthday: today’s are marked <strong>Today</strong>, and those within 7 days show <strong>In N days</strong>. Search for a name, or use <strong>Order list by…</strong> to sort the list.</li></ol><p class="faq-text">On a customer’s birthday, and 7 days before, a pop-up (<strong>Customer birthday today</strong> or <strong>Customer birthdays coming up</strong>) appears once a day on the Sales page. Tap <strong>View birthdays</strong> to open the list, or <strong>Close</strong>.</p><p class="faq-text">Only customers with a saved birthday appear. Add one when you add or edit a customer.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#cust-update" class="faq-related" data-faq-link="cust-update">How To Update Customer Details</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 41,
            'slug' => 'cust-gender',
            'category' => 'Customer Management',
            'question' => 'Why Does ShopKite Ask For A Customer’s Gender?',
            'answer' => '<div class="faq-demo" data-demo="customer-gender" role="region" aria-label="Walkthrough: Adding customers’ gender"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">ShopKite now needs every customer’s gender (Male or Female). Customers saved in the old app may not have one, so ShopKite asks you to add it, at most once every 7 days, with the pop-up <strong>Add your customers’ gender</strong> (<strong>Later</strong> / <strong>Show customers</strong>). List of Customers also shows a banner: “N customers have no gender recorded. Open each and choose Male or Female.”</p><ol class="faq-step-list"><li>Tap <strong>Show customers</strong> on the pop-up (or <strong>Show them</strong> on the banner in List of Customers) to list only those customers.</li><li>Tap a customer, then <strong>Edit</strong>.</li><li>Open <strong>Gender (not recorded yet)</strong> and choose <strong>Male</strong> or <strong>Female</strong>. <strong>Update Customer</strong> stays grey until you do.</li><li>Tap <strong>Update Customer</strong>. You will see <strong>Customer Updated Successfully</strong>.</li></ol><p class="faq-text">Tap <strong>Show all</strong> to see every customer again.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#cust-update" class="faq-related" data-faq-link="cust-update">How To Update Customer Details</a></li><li><a href="#cust-add" class="faq-related" data-faq-link="cust-add">How To Add A New Customer</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 42,
            'slug' => 'deliv-agents',
            'category' => 'Delivery & Orders',
            'question' => 'Who Are Delivery Agents & How Do They Work?',
            'answer' => '<div class="faq-demo" data-demo="delivery-agent" role="region" aria-label="Walkthrough: Adding a delivery agent"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><h5 class="faq-sub-heading">Who are delivery agents?</h5><p class="faq-text">Delivery agents are the people or companies that deliver your orders, for example a dispatch rider or a logistics company. You can add as many as you need and choose one for each order. An order without a delivery agent is a pick-up order: the customer collects it.</p><h5 class="faq-sub-heading">How to add a delivery agent</h5><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Online Orders</strong>, tap <strong>Delivery Agents</strong>, then <strong>Add Delivery Agent</strong>.</li><li>Enter the <strong>First Name</strong>, <strong>Last Name</strong> and <strong>Mobile</strong>.</li><li>Choose the <strong>Business Type</strong>: <strong>Individual</strong> or <strong>Business</strong>. For a business, enter the <strong>Business Name</strong>; the fields then read <strong>Business Contact</strong> and <strong>Business Number</strong>.</li><li>Add the <strong>Email</strong> and, if you like, <strong>Payment Details (optional)</strong>.</li><li>Tap <strong>Add Delivery Agent</strong>. It stays grey until the required fields are filled in. You will see <strong>Delivery Agent Added Successfully</strong>.</li></ol><p class="faq-text">To change or remove an agent, tap them in the list, then <strong>Edit Delivery Agent</strong> or <strong>Delete Delivery Agent</strong> (deleting needs your PIN).</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#deliv-rates" class="faq-related" data-faq-link="deliv-rates">How To Add Delivery Rates</a></li><li><a href="#order-create" class="faq-related" data-faq-link="order-create">How To Create An Order For A Customer</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 43,
            'slug' => 'deliv-rates',
            'category' => 'Delivery & Orders',
            'question' => 'How To Add Delivery Rates',
            'answer' => '<div class="faq-demo" data-demo="delivery-rate" role="region" aria-label="Walkthrough: Setting a delivery rate"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Delivery rates are what you charge to deliver to each place. When you create an order, the fee for the customer’s address is added for you.</p><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Online Orders</strong>, tap <strong>Delivery Rates</strong>, then <strong>Add Delivery Rate</strong>.</li><li>Enter the <strong>Delivery Cost (₦)</strong>.</li><li>Choose the <strong>Country</strong>, then the <strong>State</strong>, <strong>City</strong> and <strong>Area</strong> as far as you need. The rate applies to the most specific place you choose.</li><li>Tap <strong>Add Delivery Rate</strong>. You will see <strong>Delivery Rate Added Successfully</strong>.</li></ol><p class="faq-text">To change a rate, tap it, change the <strong>Delivery Cost</strong> and tap <strong>Update Delivery Rate</strong>. To remove it, tap <strong>Delete Delivery Rate</strong>.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#deliv-agents" class="faq-related" data-faq-link="deliv-agents">Who Are Delivery Agents &amp; How Do They Work?</a></li><li><a href="#order-create" class="faq-related" data-faq-link="order-create">How To Create An Order For A Customer</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 44,
            'slug' => 'deliv-check',
            'category' => 'Delivery & Orders',
            'question' => 'How To Check & Update Orders',
            'answer' => '<div class="faq-demo" data-demo="order-status" role="region" aria-label="Walkthrough: Checking and updating an order"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Orders from your online store, and orders you create yourself, all show on the <strong>Orders</strong> page.</p><h5 class="faq-sub-heading">How to see your orders</h5><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Online Orders</strong>, tap <strong>Orders</strong>.</li><li>Search by order number, tap <strong>Customer</strong> to see one customer’s orders, or use <strong>Order list by…</strong> to sort the list.</li><li>Tap an order to see its items, the customer’s details and the delivery details.</li></ol><h5 class="faq-sub-heading">How to update an order’s delivery</h5><ol class="faq-step-list"><li>Open the order.</li><li>Choose a <strong>Delivery Agent (optional)</strong>. To make it a pick-up order, tap the round icon beside it to clear it; the order then shows <strong>None (pick-up order)</strong>.</li><li>Choose the status: <strong>Pending</strong>, <strong>Processing</strong>, <strong>In Transit</strong>, <strong>Delivered</strong> or <strong>Cancelled</strong>. Setting <strong>Delivered</strong> also records the order as a sale.</li><li>Tap <strong>Update Order</strong> (it stays grey until something changes). You will see <strong>Order Updated Successfully</strong>.</li></ol><p class="faq-text">To contact the customer or the agent, tap their mobile number, then <strong>Call this line</strong>, <strong>Send SMS</strong> or <strong>Chat on WhatsApp</strong>. You can also <strong>Print / Share</strong> the order’s receipt, and <strong>Copy</strong> or <strong>Share</strong> the link the customer uses to pay.</p><div class="faq-callout-banner">An order that isn’t paid for within <strong>7 days</strong> expires. Its status shows <strong>Expired</strong> and can’t be changed.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#order-create" class="faq-related" data-faq-link="order-create">How To Create An Order For A Customer</a></li><li><a href="#deliv-orders-list" class="faq-related" data-faq-link="deliv-orders-list">How To Find An Order</a></li><li><a href="#deliv-agents" class="faq-related" data-faq-link="deliv-agents">Who Are Delivery Agents &amp; How Do They Work?</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 45,
            'slug' => 'order-create',
            'category' => 'Delivery & Orders',
            'question' => 'How To Create An Order For A Customer',
            'answer' => '<div class="faq-demo" data-demo="order" role="region" aria-label="Walkthrough: Creating an order"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Taking an order by phone or WhatsApp? Create it in ShopKite and the customer gets a link to pay for it, with the delivery fee added.</p><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Online Orders</strong>, tap <strong>Orders</strong>, then <strong>Add new order</strong>.</li><li>Tap <strong>Tap here to search for a product</strong> (or scan a barcode), tap the product, set the quantity and tap <strong>Add to Sales List</strong>.</li><li>On the order list, add more with <strong>Search to add</strong> or <strong>Scan to add</strong>, then tap <strong>Continue</strong>.</li><li>On the next list you can pick a saved <strong>Customer</strong> (their details are filled in for you), <strong>Add Discount</strong> or <strong>Tax</strong>. Tap <strong>Continue</strong>.</li><li>Under <strong>Delivery Details</strong>, enter the customer’s <strong>Full Name</strong>, gender, <strong>Phone Number</strong> and <strong>Email</strong> (the link to pay is sent there), and the delivery address.</li><li>The delivery fee is added from your delivery rates (with no rate set, delivery is free). Choose <strong>Who pays the fees?</strong> and, if you like, a <strong>Delivery Agent (optional)</strong>.</li><li>Tap <strong>Create Order</strong>. It stays grey until the customer’s details and address are complete. You will see <strong>Order created</strong>.</li><li>Tap <strong>Share link</strong> to send the payment link yourself too (for example on WhatsApp), or <strong>Continue</strong> to go to your Orders.</li></ol><div class="faq-callout-banner">Set up your <strong>Delivery Rates</strong> first so the right fee is added. With no delivery agents saved, the order is a pick-up order.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#deliv-check" class="faq-related" data-faq-link="deliv-check">How To Check &amp; Update Orders</a></li><li><a href="#deliv-rates" class="faq-related" data-faq-link="deliv-rates">How To Add Delivery Rates</a></li><li><a href="#deliv-agents" class="faq-related" data-faq-link="deliv-agents">Who Are Delivery Agents &amp; How Do They Work?</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 46,
            'slug' => 'deliv-orders-list',
            'category' => 'Delivery & Orders',
            'question' => 'How To Find An Order',
            'answer' => '<div class="faq-demo" data-demo="find-order" role="region" aria-label="Walkthrough: Finding an order"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">The <strong>Orders</strong> page lists every online order for your store.</p><ol class="faq-step-list"><li>Open <strong>Menu → Online Orders → Orders</strong>.</li><li>Type an order number in <strong>Search order number</strong>, or tap <strong>Customer</strong> to find a customer’s orders.</li><li>Use <strong>Order list by…</strong> to sort the list, and tap an order to see its items, customer and delivery details.</li></ol><div class="faq-shots"><figure class="faq-shot"><img src="@asset(img/faq/app/orders-list.webp)" alt="The Orders page" width="420" loading="lazy" decoding="async"><figcaption>The Orders page</figcaption></figure></div><p class="faq-text">An order with no delivery agent is a <strong>pick-up order</strong>: the customer collects it themselves. You can share an order’s link with the customer using <strong>Copy</strong> or <strong>Share</strong> on the order page.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#deliv-check" class="faq-related" data-faq-link="deliv-check">How To Check &amp; Update Orders</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 47,
            'slug' => 'sup-add',
            'category' => 'Supply & Restocking',
            'question' => 'How To Add New Suppliers',
            'answer' => '<div class="faq-demo" data-demo="add-supplier" role="region" aria-label="Walkthrough: Adding a supplier"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Supply</strong>, tap <strong>New Supplier</strong>.</li><li>Enter the <strong>Business Name</strong> and <strong>Mobile Number</strong>, and choose the <strong>Supplier Type</strong>: <strong>Distributor</strong> or <strong>Wholesale</strong>.</li><li>If you like, tap <strong>Add more info</strong> for a contact name, email, extra mobile number, account details and address.</li><li>Tap <strong>Add Supplier</strong>. You will see <strong>New Supplier Added Successfully</strong>.</li></ol><p class="faq-text">You can also add a supplier while recording a supply: tap <strong>Add Supplier</strong> when choosing the supplier.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sup-update" class="faq-related" data-faq-link="sup-update">How To Update Supplier\'s Records</a></li><li><a href="#sup-record" class="faq-related" data-faq-link="sup-record">How To Record A New Supply</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 48,
            'slug' => 'sup-update',
            'category' => 'Supply & Restocking',
            'question' => 'How To Update Supplier\'s Records',
            'answer' => '<div class="faq-demo" data-demo="update-supplier" role="region" aria-label="Walkthrough: Updating a supplier"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Supply</strong>, tap <strong>List of Suppliers</strong>.</li><li>Search for the supplier and tap them.</li><li>Tap <strong>Edit</strong>.</li><li>Change the details you need.</li><li>Tap <strong>Update Supplier</strong>. You will see <strong>Supplier Updated Successfully</strong>.</li></ol><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sup-add" class="faq-related" data-faq-link="sup-add">How To Add New Suppliers</a></li><li><a href="#sup-find" class="faq-related" data-faq-link="sup-find">How To Find A Supplier’s Records</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 49,
            'slug' => 'sup-record',
            'category' => 'Supply & Restocking',
            'question' => 'How To Record A New Supply',
            'answer' => '<div class="faq-demo" data-demo="supply" role="region" aria-label="Walkthrough: Recording a supply"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Record a supply whenever new stock arrives. ShopKite adds it to your quantities, updates your cost price and keeps track of anything you still owe the supplier.</p><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Supply</strong>, tap <strong>New Supply</strong>.</li><li>Search for the product (or scan its barcode) and tap it. Not in your store yet? Add it from the search, just like adding a product.</li><li>Enter the <strong>Total Quantity Supplied/Bought</strong> in single units, and the <strong>Total Cost of Product Supply</strong> you paid for all of them. ShopKite shows the <strong>New cost price</strong> per unit.</li><li>Check the <strong>Unit/Selling Price</strong> and <strong>Minimum Quantity</strong>. An expiry date and wholesale price are optional. <strong>Supply to</strong> is always the store you’re working in: to supply another store, switch to it from the menu first.</li><li>Tap <strong>Add to Supply list</strong>. Add more products with <strong>Search to add</strong> or <strong>Scan to add</strong>, then tap <strong>Continue</strong>.</li><li>Choose the <strong>Supplier</strong> (or tap <strong>Add Supplier</strong>), and enter the <strong>Amount paid to supplier</strong> (0 if nothing).</li><li>Check the <strong>Supply date</strong>. If you still owe the supplier, pick the <strong>Balance due on</strong> date. <strong>Remarks</strong> are optional.</li><li>Tap <strong>Confirm Supply</strong>. You will see <strong>New Supply Recorded Successfully</strong>.</li></ol><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sup-records" class="faq-related" data-faq-link="sup-records">What Are Supply Records &amp; How To Track Them?</a></li><li><a href="#sup-add" class="faq-related" data-faq-link="sup-add">How To Add New Suppliers</a></li><li><a href="#sup-refund" class="faq-related" data-faq-link="sup-refund">How To Return Products To A Supplier (Refund A Supply)</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 50,
            'slug' => 'sup-records',
            'category' => 'Supply & Restocking',
            'question' => 'What Are Supply Records & How To Track Them?',
            'answer' => '<div class="faq-demo" data-demo="supply-records" role="region" aria-label="Walkthrough: Supply records and paying a supplier"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Every supply you record is kept in <strong>Supply Records</strong>, with the supplier, the products, what you paid and what you still owe.</p><h5 class="faq-sub-heading">How to view supply records</h5><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Supply</strong>, tap <strong>Supply Records</strong>.</li><li>Tap <strong>Select Date Duration</strong> to choose the dates (up to a year at a time), or <strong>All suppliers</strong> to see one supplier’s supplies.</li><li>Use the list next to the filter button to show only <strong>Owing</strong>, <strong>Supplier owes</strong> or <strong>Refunded</strong> supplies, or search by supply number (for example MEG-747T-SUP-1).</li><li>Tap a supply to see its details.</li></ol><h5 class="faq-sub-heading">How to pay off what you owe a supplier</h5><ol class="faq-step-list"><li>Open the supply and tap <strong>Record Payment</strong>.</li><li>Enter the <strong>Amount paid</strong>, choose how you paid (for example Cash or Bank Transfer), and tap <strong>Record Payment</strong>. You’ll see <strong>Payment recorded</strong>.</li></ol><p class="faq-text">If the supplier owes you after a refund, use <strong>Clear Supplier Debt</strong> on the supply when they pay you back.</p><h5 class="faq-sub-heading">How to print or share a supply</h5><p class="faq-text">Open the supply and tap <strong>Print</strong> to print it or share it with your supplier.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sup-refund" class="faq-related" data-faq-link="sup-refund">How To Return Products To A Supplier (Refund A Supply)</a></li><li><a href="#sup-find" class="faq-related" data-faq-link="sup-find">How To Find A Supplier’s Records</a></li><li><a href="#sup-record" class="faq-related" data-faq-link="sup-record">How To Record A New Supply</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 51,
            'slug' => 'sup-refund',
            'category' => 'Supply & Restocking',
            'question' => 'How To Return Products To A Supplier (Refund A Supply)',
            'answer' => '<div class="faq-demo" data-demo="supply-refund" role="region" aria-label="Walkthrough: Refunding a supply"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">If you send goods back to a supplier, record it so your stock and your records stay right.</p><ol class="faq-step-list"><li>Open <strong>Menu → Supply → Supply Records</strong> and tap the supply.</li><li>Tap <strong>Refund</strong>.</li><li>On <strong>Refund Supply</strong>, tick the products going back and set the quantities. Leave <strong>Take these out of stock</strong> on, or turn it off if they’re already out of stock (for example, damaged).</li><li>Type the <strong>Reason for refund</strong> and tap <strong>Confirm Refund</strong>.</li><li>In <strong>Confirm refund</strong>, see what is <strong>Taken off what you owe the supplier</strong>. If there’s more to pay back, enter what was <strong>Paid back by the supplier now</strong>. Enter your PIN and tap <strong>Refund</strong>.</li><li>You’ll see <strong>Supply Refund Successful</strong>.</li></ol><p class="faq-text">A supply’s details show its Payments (including any you made later “towards the debt”) and its Refunds, with how much was paid back by the supplier.</p><div class="faq-callout-banner">Refunds can’t be undone, so choose the quantities carefully.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sup-records" class="faq-related" data-faq-link="sup-records">What Are Supply Records &amp; How To Track Them?</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 52,
            'slug' => 'sup-find',
            'category' => 'Supply & Restocking',
            'question' => 'How To Find A Supplier’s Records',
            'answer' => '<div class="faq-demo" data-demo="supplier-records" role="region" aria-label="Walkthrough: Finding a supplier’s supplies"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Open <strong>Menu → Supply → Supply Records</strong>.</li><li>Tap <strong>All suppliers</strong> and choose a supplier, or type a name to search.</li><li>Use <strong>Select Date Duration</strong> to choose the dates you want to look at.</li></ol><div class="faq-shots"><figure class="faq-shot"><img src="@asset(img/faq/app/supply-records.webp)" alt="Supply Records" width="420" loading="lazy" decoding="async"><figcaption>Supply Records</figcaption></figure><figure class="faq-shot"><img src="@asset(img/faq/app/supply-choose-supplier.webp)" alt="Choosing a supplier" width="420" loading="lazy" decoding="async"><figcaption>Choosing a supplier</figcaption></figure></div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sup-records" class="faq-related" data-faq-link="sup-records">What Are Supply Records &amp; How To Track Them?</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 53,
            'slug' => 'exp-record',
            'category' => 'Expenses',
            'question' => 'How To Record A New Expense',
            'answer' => '<div class="faq-demo" data-demo="expense" role="region" aria-label="Walkthrough: Recording an expense"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Record what you spend to run the business, such as diesel, salaries, rent or security dues. Expenses are taken into account in your reports.</p><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Expenses</strong>, tap <strong>New Expense</strong>. The <strong>Add Expense</strong> page opens.</li><li>The <strong>Expense title</strong> starts as the expense’s number (for example MEG-AHI0-6-EXP). Change it to something you’ll recognise, like “Diesel”, if you like.</li><li>Choose a category under <strong>Select expense category</strong>.</li><li>Enter the <strong>Unit cost</strong> and set the <strong>Quantity</strong>. ShopKite works out the <strong>Total</strong>.</li><li>Check the date (tap <strong>Pick date</strong> to change it) and enter a description in <strong>Add description</strong>. It’s required before <strong>Add to List</strong> turns on.</li><li>Tap <strong>Add to List</strong>. To add more to the same expense, tap <strong>Add to List</strong> on the Expense List.</li><li>On the <strong>Expense List</strong>, tap <strong>Confirm</strong>. You will see <strong>New Expense Added Successfully</strong>.</li></ol><div class="faq-callout-banner">Expenses can’t be edited once saved. If one is wrong, delete it and record it again.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#exp-view" class="faq-related" data-faq-link="exp-view">How To View All My Expenses</a></li><li><a href="#exp-delete" class="faq-related" data-faq-link="exp-delete">How To Delete An Expense</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 54,
            'slug' => 'exp-view',
            'category' => 'Expenses',
            'question' => 'How To View All My Expenses',
            'answer' => '<div class="faq-demo" data-demo="all-expenses" role="region" aria-label="Walkthrough: Viewing your expenses"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Expenses</strong>, tap <strong>All Expenses</strong>.</li><li>Tap <strong>Select Date Duration</strong> to choose the dates you want to see.</li><li>Search by title, or choose an <strong>Expense Category</strong> to filter the list.</li><li>Tap an expense to see its details.</li></ol><p class="faq-text">The <strong>Total</strong> at the top adds up the expenses in the list.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#exp-record" class="faq-related" data-faq-link="exp-record">How To Record A New Expense</a></li><li><a href="#exp-delete" class="faq-related" data-faq-link="exp-delete">How To Delete An Expense</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 55,
            'slug' => 'exp-delete',
            'category' => 'Expenses',
            'question' => 'How To Delete An Expense',
            'answer' => '<div class="faq-demo" data-demo="delete-expense" role="region" aria-label="Walkthrough: Deleting an expense"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Open <strong>Menu → Expenses → All Expenses</strong> and tap the expense.</li><li>Tap <strong>Delete Expense</strong>.</li><li>Enter your PIN and tap <strong>Delete</strong>. You go back to All Expenses, without that expense.</li></ol><p class="faq-text">Expenses can’t be edited, so if one was recorded wrongly, delete it and record it again.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#exp-record" class="faq-related" data-faq-link="exp-record">How To Record A New Expense</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 56,
            'slug' => 'store-create',
            'category' => 'Stores, Warehouses & Staff',
            'question' => 'How To Create A New Store Or Warehouse',
            'answer' => '<div class="faq-demo" data-demo="new-store" role="region" aria-label="Walkthrough: Creating a new store or warehouse"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Run another shop or a warehouse? Each one is a separate store with its own stock, staff and sales, all under your account.</p><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Stores/Warehouses/Staff</strong>, tap <strong>New Store/Warehouse</strong>.</li><li>Enter the <strong>Store/Warehouse Name</strong> and choose the <strong>Store Type</strong>.</li><li>If you like, choose a store under <strong>Copy products from…</strong> to copy its products into the new one, with <strong>One-way</strong> or <strong>Two-way Sync</strong>.</li><li>Choose the location: <strong>Country</strong>, <strong>State</strong>, <strong>City</strong> and <strong>Area</strong>.</li><li>Tap <strong>Create Store/Warehouse</strong>.</li><li>Under <strong>Subscribe the new store</strong>, choose <strong>Monthly</strong> or <strong>Annual</strong> and pay: on the Paystack page on Android, or with your Apple ID on iPhone and iPad. The store is created once the payment is confirmed.</li></ol><p class="faq-text">Copied products start with a quantity of 0 in the new store. Record a supply or move products to stock it.</p><div class="faq-callout-banner">Only your first store comes with a free trial. Each new store or warehouse needs its own subscription. Co-owners need the <strong>Create Stores</strong> permission to create stores.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#store-switch" class="faq-related" data-faq-link="store-switch">How To Switch Between Stores</a></li><li><a href="#prod-move" class="faq-related" data-faq-link="prod-move">How To Move Products Across Stores / Warehouses</a></li><li><a href="#store-subscription" class="faq-related" data-faq-link="store-subscription">How To Check My Subscription Status</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 57,
            'slug' => 'store-switch',
            'category' => 'Stores, Warehouses & Staff',
            'question' => 'How To Switch Between Stores',
            'answer' => '<div class="faq-demo" data-demo="switch-store" role="region" aria-label="Walkthrough: Switching stores"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><h5 class="faq-sub-heading">From the menu</h5><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Tap your store’s name at the top of the menu to see all your stores.</li><li>Tap <strong>Enter store</strong> on the one you want, then <strong>Yes, switch</strong>.</li></ol><h5 class="faq-sub-heading">From your list of stores</h5><ol class="faq-step-list"><li>Open <strong>Menu → Stores/Warehouses/Staff → List of Stores/Warehouses</strong>.</li><li>Tap <strong>Switch to store</strong> on the store you want, then <strong>Yes, switch</strong>.</li></ol><p class="faq-text">If you have unfinished or unsaved sales, ShopKite warns you first so you can finish them before you switch.</p><h5 class="faq-sub-heading">Sharing a phone with other staff?</h5><p class="faq-text">Tap <strong>Switch Staff/Profile</strong> (in your profile, or when you tap <strong>Sign Out</strong>) so the next person can sign in with their own number and PIN.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#gen-signout" class="faq-related" data-faq-link="gen-signout">How To Sign Out Or Switch Staff</a></li><li><a href="#store-create" class="faq-related" data-faq-link="store-create">How To Create A New Store Or Warehouse</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 58,
            'slug' => 'store-staff',
            'category' => 'Stores, Warehouses & Staff',
            'question' => 'How To Manage Staff & Permissions In My Store',
            'answer' => '<div class="faq-demo" data-demo="add-staff" role="region" aria-label="Walkthrough: Adding a staff member"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><div class="faq-demo" data-demo="staff-permissions" role="region" aria-label="Walkthrough: Changing a staff member’s permissions"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><h5 class="faq-sub-heading">How to add a staff member</h5><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>Stores/Warehouses/Staff</strong>, tap <strong>Staff</strong>. On the <strong>My Staff</strong> page, tap <strong>Create Staff</strong>.</li><li>Enter their <strong>First Name</strong> and <strong>Last Name</strong>, choose the <strong>Store</strong> they’ll work in, and enter their <strong>Mobile</strong> number (tap <strong>+234</strong> to change the country code).</li><li>Choose a <strong>Staff Role</strong>: Owner, Manager, Sales Agent, Inventory Admin or Auditor.</li><li>If you like, tap <strong>View/Set Permissions</strong> to choose exactly what they can do, and turn on <strong>Checkout staff</strong> for someone who completes sales sent to the till.</li><li>Tap <strong>Create Staff</strong>.</li></ol><p class="faq-text">If the number has no ShopKite account yet, one is created with a <strong>temporary PIN</strong>. You’ll see it after adding the person (<strong>Copy PIN</strong> or <strong>Share PIN</strong>), so you can pass it on. They choose their own PIN the first time they sign in.</p><h5 class="faq-sub-heading">How to change a staff member’s permissions, role or status</h5><ol class="faq-step-list"><li>Open <strong>My Staff</strong> and tap the person.</li><li>For permissions, tap <strong>View/Set Permissions</strong>, choose a section and switch each permission on or off. Tap <strong>Update Staff Permissions</strong>, enter your PIN and tap <strong>Update Profile</strong>.</li><li>To change the <strong>Role</strong>, <strong>Status</strong> (set <strong>Inactive</strong> or <strong>Blocked</strong> to stop someone signing in) or <strong>Checkout staff</strong>, change them, tap <strong>Save Changes</strong>, enter your PIN and tap <strong>Update Profile</strong>. Changing the role resets their permissions to that role’s usual ones.</li></ol><div class="faq-callout-banner">The founding owner can do everything and can’t be changed. You can’t change your own role or permissions.</div><h5 class="faq-sub-heading">How to remove a staff member</h5><ol class="faq-step-list"><li>Open the person’s page and tap <strong>Delete Staff</strong>.</li><li>Enter your <strong>PIN</strong> to confirm. The person is removed from the store, and the next time they open the app they are told they were removed.</li></ol><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#gs-owner-staff" class="faq-related" data-faq-link="gs-owner-staff">What Is The Difference Between An Owner, A Manager And A Sales Agent?</a></li><li><a href="#acc-request" class="faq-related" data-faq-link="acc-request">What Does “Your Permissions Don’t Include…” Mean?</a></li><li><a href="#store-transfer" class="faq-related" data-faq-link="store-transfer">How To Transfer Ownership Of A Store</a></li><li><a href="#store-removed" class="faq-related" data-faq-link="store-removed">Why Does It Say “You Were Removed As Staff”?</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 59,
            'slug' => 'store-update',
            'category' => 'Stores, Warehouses & Staff',
            'question' => 'How To Update Details On My Store / Warehouse',
            'answer' => '<div class="faq-demo" data-demo="update-store" role="region" aria-label="Walkthrough: Updating a store’s details"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Open <strong>Menu → Stores/Warehouses/Staff → List of Stores/Warehouses</strong> and tap <strong>Edit</strong> on the store’s card.</li><li>Change what you need: the name, <strong>Store Type</strong>, Address, <strong>About Store</strong>, the location, the <strong>Store logo</strong> (<strong>Upload logo</strong>, printed on A4 receipts) and the <strong>Receipt details</strong> (Receipt top, Tax number, Receipt bottom; tap <strong>Preview</strong> to check them).</li><li>Tap <strong>Update Store</strong>.</li></ol><p class="faq-text">The same page is where the owner can <strong>Transfer Ownership</strong> or <strong>Delete Store</strong>.</p><div class="faq-callout-banner">To update the products in another store or warehouse, switch to that store first, then update the products as usual.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#store-switch" class="faq-related" data-faq-link="store-switch">How To Switch Between Stores</a></li><li><a href="#store-delete" class="faq-related" data-faq-link="store-delete">How To Delete A Store Or Warehouse</a></li><li><a href="#store-transfer" class="faq-related" data-faq-link="store-transfer">How To Transfer Ownership Of A Store</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 60,
            'slug' => 'store-delete',
            'category' => 'Stores, Warehouses & Staff',
            'question' => 'How To Delete A Store Or Warehouse',
            'answer' => '<div class="faq-demo" data-demo="delete-store" role="region" aria-label="Walkthrough: Deleting a store or warehouse"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Open <strong>Menu → Stores/Warehouses/Staff → List of Stores/Warehouses</strong> and tap <strong>Edit</strong> on the store’s card.</li><li>Tap <strong>Delete Store</strong>.</li><li>Under <strong>Confirm Delete</strong> (“Caution! You can’t undo this action”), enter your PIN and tap <strong>Confirm</strong>.</li></ol><p class="faq-text">If you delete the store you’re signed into, ShopKite asks you to choose another store.</p><div class="faq-callout-banner">Only the founding owner, or an owner with the <strong>Delete Store</strong> permission, can delete a store.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#store-transfer" class="faq-related" data-faq-link="store-transfer">How To Transfer Ownership Of A Store</a></li><li><a href="#store-update" class="faq-related" data-faq-link="store-update">How To Update Details On My Store / Warehouse</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 61,
            'slug' => 'store-subscription',
            'category' => 'Stores, Warehouses & Staff',
            'question' => 'How To Check My Subscription Status',
            'answer' => '<div class="faq-demo" data-demo="renew" role="region" aria-label="Walkthrough: Renewing your subscription"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><div class="faq-demo" data-demo="transfer-subscription" role="region" aria-label="Walkthrough: Moving a subscription to another store"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><h5 class="faq-sub-heading">How to check your subscription</h5><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Near the top of the menu, under your store’s name, tap the button. It says <strong>View Subscription</strong> normally, and <strong>Renew Subscription</strong> when your subscription is due.</li></ol><p class="faq-text">You will see whether the store is <strong>Active</strong>, its <strong>Plan</strong> (Monthly or Annual) and the <strong>Expiry date</strong>, with the days left. You can renew <strong>from 7 days before your subscription ends</strong>.</p><h5 class="faq-sub-heading">How to renew</h5><ol class="faq-step-list"><li>Open the menu and tap <strong>Renew Subscription</strong> (it shows a countdown, such as “Mega Stores subscription expires in 2 days”).</li><li>Choose <strong>Monthly</strong> or <strong>Annual</strong>, check the <strong>Order Summary</strong> and tap <strong>Make Payment</strong>.</li><li>On the <strong>Make Payment</strong> page your store is ticked with its plan. Tap <strong>Complete</strong>.</li><li><strong>On Android</strong>, pay on the Paystack page that opens, then come back to the app. <strong>On iPhone and iPad</strong>, confirm with your <strong>Apple ID</strong>. You’ll see <strong>Subscription paid</strong>.</li><li>On Android, if it says <strong>Payment not finished</strong>, tap <strong>Check again</strong> in a moment. If you haven’t paid yet, tap <strong>Pay now</strong>.</li></ol><h5 class="faq-sub-heading">Moving a subscription to another store</h5><p class="faq-text">The founding owner on a paid monthly or annual plan sees <strong>Transfer Subscription</strong> on the subscription page. Choose a store under <strong>Move it to</strong> (only your stores without a subscription are listed), tap <strong>Transfer</strong>, then <strong>Transfer</strong> again on <strong>Transfer the subscription?</strong>. A subscription can be moved only once, and the old store then needs a new one.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sub-renew-all" class="faq-related" data-faq-link="sub-renew-all">How To Renew All My Stores In One Payment</a></li><li><a href="#sub-expired" class="faq-related" data-faq-link="sub-expired">What Happens When My Subscription Ends?</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 62,
            'slug' => 'store-transfer',
            'category' => 'Stores, Warehouses & Staff',
            'question' => 'How To Transfer Ownership Of A Store',
            'answer' => '<div class="faq-demo" data-demo="transfer-ownership" role="region" aria-label="Walkthrough: Transferring a store to another owner"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">If you want to hand a store to someone else, you can transfer it to another <strong>owner</strong> of that store. This is mainly used when a business is sold or taken over.</p><h5 class="faq-sub-heading">Before you start</h5><ul class="faq-step-list"><li>Only the store’s <strong>founding owner</strong> can transfer it.</li><li>The person you are transferring to must already be an <strong>Owner</strong> of the store. If they are not, add them as staff with the <strong>Owner</strong> role first.</li><li>You need a verified email address, because a code is sent to it to confirm.</li></ul><h5 class="faq-sub-heading">How to transfer</h5><ol class="faq-step-list"><li>Open <strong>Menu → Stores/Warehouses/Staff → List of Stores/Warehouses</strong> and tap <strong>Edit</strong> on the store’s card.</li><li>Tap <strong>Transfer Ownership</strong> and read the warnings carefully.</li><li>Choose the owner under <strong>Transfer to</strong> and tap <strong>Continue</strong>.</li><li>Enter your <strong>PIN</strong> and tap <strong>Send Code</strong>. We email you a code, which expires after 30 minutes.</li><li>Enter the code and tap <strong>Confirm Transfer</strong>. You’ll see <strong>Ownership transferred</strong>.</li></ol><p class="faq-text">You can also start from the co-owner’s page in <strong>My Staff</strong>: <strong>Transfer Ownership</strong> there goes straight to the PIN step.</p><div class="faq-callout-banner"><strong>This cannot be undone.</strong> The new owner becomes the store’s main (founding) owner, with its subscription. Its products, suppliers, customers, payment methods, taxes and delivery records become theirs. Its syncs with your other stores stop. You stay one of its owners until they remove you.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#store-staff" class="faq-related" data-faq-link="store-staff">How To Manage Staff &amp; Permissions In My Store</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 63,
            'slug' => 'sub-renew-all',
            'category' => 'Stores, Warehouses & Staff',
            'question' => 'How To Renew All My Stores In One Payment',
            'answer' => '<div class="faq-demo" data-demo="renew-all" role="region" aria-label="Walkthrough: Renewing several stores in one payment"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">If several of your stores need renewing, you can pay for them together.</p><ol class="faq-step-list"><li>Open the menu and tap <strong>Renew Subscription</strong>.</li><li>On the subscription page, the card “3 of your stores need renewing” has <strong>Renew 3 stores in one payment</strong>. Tap it.</li><li>The <strong>Make Payment</strong> page lists your stores that are due or have lapsed (“Ends … (N days left)” or “Expired …”). Tick the stores to pay for and choose <strong>Monthly</strong> or <strong>Annual</strong> for each.</li><li>Check the <strong>Order Summary</strong> and tap <strong>Complete</strong>, then pay (Paystack on Android, your Apple ID on iPhone and iPad). You’ll see <strong>Subscriptions paid</strong>.</li></ol><p class="faq-text">A renewal starts when the current subscription ends; a store that has lapsed starts today.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#store-subscription" class="faq-related" data-faq-link="store-subscription">How To Check My Subscription Status</a></li><li><a href="#sub-expired" class="faq-related" data-faq-link="sub-expired">What Happens When My Subscription Ends?</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 64,
            'slug' => 'sub-expired',
            'category' => 'Stores, Warehouses & Staff',
            'question' => 'What Happens When My Subscription Ends?',
            'answer' => '<p class="faq-text">You get a short <strong>grace period</strong> to renew, so a late payment does not stop your shop in the middle of a busy day.</p><ul class="faq-step-list"><li>After a <strong>monthly</strong> subscription ends, you can keep using the store for <strong>1 more day</strong>. After an <strong>annual</strong> one, <strong>3 more days</strong>.</li><li>During this time a message tells you the subscription has ended and until when you can keep using the store. It comes back every <strong>4 hours</strong> (monthly) or <strong>once a day</strong> (annual), and offers <strong>Renew now</strong>.</li><li>After the grace period the store is <strong>locked</strong> until the subscription is renewed.</li><li>Only an owner can renew. Other staff see <strong>Ask the store owner to renew it.</strong></li></ul><p class="faq-text">Your records are safe while a store is locked. Renew and everything is back.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#store-subscription" class="faq-related" data-faq-link="store-subscription">How To Check My Subscription Status</a></li><li><a href="#sub-renew-all" class="faq-related" data-faq-link="sub-renew-all">How To Renew All My Stores In One Payment</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 65,
            'slug' => 'acc-request',
            'category' => 'Stores, Warehouses & Staff',
            'question' => 'What Does “Your Permissions Don’t Include…” Mean?',
            'answer' => '<p class="faq-text">Each staff member only sees and does what the owner has allowed. If you try something your account is not allowed to do, ShopKite tells you which permission is missing.</p><ol class="faq-step-list"><li>Tap <strong>Request access</strong> to ask the store owner to turn it on. The owner is asked, and once they approve, it can take a few minutes to work on your phone.</li><li>Or ask the owner or a manager to turn it on for you in <strong>My Staff → View/Set Permissions</strong>.</li></ol><p class="faq-text">When someone asks, the owner gets a pop-up with the request and can <strong>approve</strong> it (with their PIN) or <strong>decline</strong> it.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#store-staff" class="faq-related" data-faq-link="store-staff">How To Manage Staff &amp; Permissions In My Store</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 66,
            'slug' => 'store-removed',
            'category' => 'Stores, Warehouses & Staff',
            'question' => 'Why Does It Say “You Were Removed As Staff”?',
            'answer' => '<div class="faq-demo" data-demo="removed" role="region" aria-label="Walkthrough: When you are removed from a store"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">If a store’s owner removes you from their staff while you are using the app, ShopKite tells you straight away with a message titled <strong>“You were removed as staff”</strong>, naming the store.</p><ul class="faq-step-list"><li><strong>If you belong to another store too</strong>, ShopKite tells you and opens that store for you. Tap <strong>Continue</strong>.</li><li><strong>If it was your only store</strong>, you are signed out. Signing in again leads you to set up a business of your own, or you can ask a store owner to add you as staff again.</li><li><strong>Sales you made for that store that were not yet recorded</strong> stay on your phone. The message tells you how many, because only a store’s staff can record sales.</li></ul><div class="faq-shots"><figure class="faq-shot"><img src="@asset(img/faq/app/removed-from-store.webp)" alt="The message when you are removed from a store" width="420" loading="lazy" decoding="async"><figcaption>The message when you are removed from a store</figcaption></figure></div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#gs-signup" class="faq-related" data-faq-link="gs-signup">How To Sign Up (Register Your Business)</a></li><li><a href="#gs-signin" class="faq-related" data-faq-link="gs-signin">How To Sign In</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 67,
            'slug' => 'store-locations',
            'category' => 'Stores, Warehouses & Staff',
            'question' => 'Why Does ShopKite Ask Me To Complete My Store’s Location?',
            'answer' => '<div class="faq-demo" data-demo="store-locations" role="region" aria-label="Walkthrough: Completing your stores’ locations"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Version 5 records each store’s full location: <strong>country, state, city and area</strong>. Older versions did not ask for all of them, so ShopKite shows <strong>“Complete your stores’ locations”</strong> and lists what is missing for each store.</p><ol class="faq-step-list"><li>Tap <strong>Update now</strong>. It opens the store’s page.</li><li>Choose the missing <strong>Country, State, City or Area</strong>.</li><li>Tap <strong>Update Store</strong>.</li></ol><div class="faq-shots"><figure class="faq-shot"><img src="@asset(img/faq/app/complete-store-locations.webp)" alt="The location prompt" width="420" loading="lazy" decoding="async"><figcaption>The location prompt</figcaption></figure><figure class="faq-shot"><img src="@asset(img/faq/app/update-store.webp)" alt="Updating the store" width="420" loading="lazy" decoding="async"><figcaption>Updating the store</figcaption></figure></div><p class="faq-text">If you tap <strong>Later</strong>, the reminder returns.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#store-update" class="faq-related" data-faq-link="store-update">How To Update Details On My Store / Warehouse</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 68,
            'slug' => 'rep-what',
            'category' => 'Business Report & Taxes',
            'question' => 'What Is The Business Report & How To Read It',
            'answer' => '<div class="faq-demo" data-demo="report" role="region" aria-label="Walkthrough: Reading your Business Report"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">The <strong>Business Report</strong> shows how your store is doing, made from the records you save: sales, profit, stock, what you’re owed, your busiest times, top products and staff, supplies, expenses and customers.</p><ol class="faq-step-list"><li>Tap <strong>Reports</strong> at the bottom of the Sales page. The first time, a short guide explains the report: tap <strong>Got it</strong>.</li><li>Pick <strong>Daily</strong>, <strong>Monthly</strong> or <strong>Yearly</strong>.</li><li>Use the arrows beside the date to move back and forth, or tap the date to open <strong>All Reports</strong> (a list of periods with their sales) and pick one.</li><li>“Last updated…” under the date shows when the figures were last refreshed. New records are added after a short while; pull down to refresh.</li><li>Scroll through the cards. <strong>This month</strong> compares this month so far with the same days of last month, with your <strong>Average a day</strong> and where you’ll be <strong>At this pace</strong> by the month’s end. <strong>Sales / Profit</strong> shows your profit as a percentage, with sales, tax, gross profit, supply, expenses and <strong>Net profit</strong>. Then come <strong>Stock balance</strong>, <strong>Owing / Owed</strong>, <strong>Retail / Wholesale</strong>, <strong>When you sell</strong> (busiest day and hour), the top lists (products, sales agents, customers and more), <strong>Discounts, refunds &amp; more</strong>, <strong>Supply</strong>, <strong>Expenses</strong>, <strong>Customers</strong> and <strong>Stock</strong>.</li></ol><p class="faq-text"><strong>Export as PDF</strong> is at the very bottom. See <strong>How To Export A Report As A PDF</strong>.</p><div class="faq-callout-banner">Staff need the <strong>View Reports</strong> permission to see the report.</div><p class="faq-text">Have a question about your figures? Tap <strong>Ask about your business</strong> at the bottom right (on phones that support it). See <strong>How To Ask About Your Business (Reports Assistant)</strong>.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#rep-pdf" class="faq-related" data-faq-link="rep-pdf">How To Export A Report As A PDF</a></li><li><a href="#rep-old" class="faq-related" data-faq-link="rep-old">How To Unlock Reports From Previous Years</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 69,
            'slug' => 'rep-assistant',
            'category' => 'Business Report & Taxes',
            'question' => 'How To Ask About Your Business (Reports Assistant)',
            'answer' => '<div class="faq-demo" data-demo="assistant" role="region" aria-label="Walkthrough: Asking about your business"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text"><strong>Ask about your business</strong> is an assistant on the Reports page. Ask it about your sales, profit, stock, customers and more, by typing or speaking, and it answers from the reports saved on your phone. It runs <strong>on your phone</strong>: once it is set up, it works without internet.</p><h5 class="faq-sub-heading">Setting it up (first time only)</h5><ol class="faq-step-list"><li>Open the <strong>Reports</strong> tab and tap <strong>Ask about your business</strong> at the bottom right.</li><li>Read <strong>Before you download</strong>. The assistant is a one-time download of about <strong>550 MB</strong>, so use Wi-Fi, and it needs about 0.9 GB of free space.</li><li>Tap <strong>Download (550 MB)</strong> and wait for <strong>Downloading the assistant</strong> to finish. You can leave the page: the download carries on while ShopKite is open, and if the app closes it continues from where it stopped (<strong>Continue download</strong>).</li></ol><p class="faq-text">On iPhones with Apple Intelligence, the assistant uses Apple’s built-in model, so there is nothing to download.</p><h5 class="faq-sub-heading">Asking a question</h5><ol class="faq-step-list"><li>Tap <strong>Ask about your business</strong> on the Reports tab.</li><li>Tap one of the questions under <strong>Try asking</strong> (for example “What sold best last month?” or “How does this month compare with last month?”), or type your own in <strong>Ask about your business</strong> and tap send.</li><li>To speak instead, tap the <strong>microphone</strong>, ask your question, and it is sent for you.</li><li>The answer appears in a few seconds. Close the chat with the <strong>×</strong> when you are done.</li></ol><h5 class="faq-sub-heading">Good to know</h5><ul class="faq-step-list"><li>Answers come from the reports saved on your phone, so open the Reports page with internet now and then to keep them up to date. Check important figures on the Reports page.</li><li>While it answers, it uses a lot of the phone’s memory and processing: the phone can get warm and the battery drains faster. It only runs while the chat is open.</li><li>Your questions and figures stay on your phone.</li><li>The assistant uses Google’s Gemma model, provided under the Gemma Terms of Use (ai.google.dev/gemma/terms).</li></ul><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#rep-assistant-phones" class="faq-related" data-faq-link="rep-assistant-phones">Why Don’t I See “Ask About Your Business”?</a></li><li><a href="#rep-assistant-remove" class="faq-related" data-faq-link="rep-assistant-remove">How To Remove The Reports Assistant</a></li><li><a href="#rep-what" class="faq-related" data-faq-link="rep-what">What Is The Business Report &amp; How To Read It</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 70,
            'slug' => 'rep-assistant-remove',
            'category' => 'Business Report & Taxes',
            'question' => 'How To Remove The Reports Assistant',
            'answer' => '<div class="faq-demo" data-demo="assistant-remove" role="region" aria-label="Walkthrough: Removing the assistant"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">The assistant takes about 550 MB on your phone. You can remove it any time to get the space back, and download it again later from the Reports page.</p><ol class="faq-step-list"><li>Open the <strong>Menu</strong>, open <strong>General</strong> and tap <strong>App Settings</strong>.</li><li>Find <strong>Ask about your business</strong>. It shows how much space the assistant takes. Tap <strong>Remove</strong>.</li><li>Under <strong>Remove the assistant?</strong>, tap <strong>Remove</strong>. You will see <strong>Assistant removed</strong> with the space freed.</li></ol><p class="faq-text">You can also remove it from the chat: tap the <strong>bin</strong> icon at the top, then <strong>Remove</strong>.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#rep-assistant" class="faq-related" data-faq-link="rep-assistant">How To Ask About Your Business (Reports Assistant)</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 71,
            'slug' => 'rep-assistant-phones',
            'category' => 'Business Report & Taxes',
            'question' => 'Why Don’t I See “Ask About Your Business”?',
            'answer' => '<p class="faq-text">The assistant runs on your phone, and it needs a lot of memory to do that. So it is only offered on phones that can run it well:</p><ul class="faq-step-list"><li><strong>Android</strong> phones with <strong>8 GB</strong> of memory (RAM).</li><li><strong>iPhones</strong> with <strong>6 GB</strong> of memory, and iPhones with <strong>Apple Intelligence</strong> (which use Apple’s built-in model).</li></ul><p class="faq-text">On other phones the <strong>Ask about your business</strong> button doesn’t appear. Everything else on the Reports page works as normal.</p><p class="faq-text">If your phone qualifies but you still don’t see it, make sure you have the latest version of ShopKite and open the Reports page with internet once.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#rep-assistant" class="faq-related" data-faq-link="rep-assistant">How To Ask About Your Business (Reports Assistant)</a></li><li><a href="#extra-update" class="faq-related" data-faq-link="extra-update">How To Update The ShopKite Merchant App</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 72,
            'slug' => 'rep-pdf',
            'category' => 'Business Report & Taxes',
            'question' => 'How To Export A Report As A PDF',
            'answer' => '<div class="faq-demo" data-demo="report-pdf" role="region" aria-label="Walkthrough: Exporting a report as a PDF"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">You can turn any report into a PDF to keep, print or send to your accountant, partner or bank. The PDF is made on your phone and lists everything in full, not just the top few.</p><ol class="faq-step-list"><li>Open the ShopKite Merchant app and tap <strong>Reports</strong> at the bottom of the Sales page.</li><li>Choose <strong>Daily</strong>, <strong>Monthly</strong> or <strong>Yearly</strong>, then pick the period you want.</li><li>Scroll to the bottom of the report and tap <strong>Export as PDF</strong>.</li><li>Wait a moment while it says <strong>Preparing PDF…</strong>, then choose where to send or save it (WhatsApp, email, Files and so on).</li></ol><div class="faq-callout-banner">If the period has not ended yet, the PDF says so at the top: “This period isn’t over yet: the figures can still change.”</div><p class="faq-text">If the PDF cannot be made, you will see “PDF not made”. Check that you are not out of storage space and try again.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#rep-what" class="faq-related" data-faq-link="rep-what">What Is The Business Report &amp; How To Read It</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 73,
            'slug' => 'rep-old',
            'category' => 'Business Report & Taxes',
            'question' => 'How To Unlock Reports From Previous Years',
            'answer' => '<div class="faq-demo" data-demo="old-report" role="region" aria-label="Walkthrough: Unlocking a report from an earlier year"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Reports from this year and last year are free. Reports from before last year are paid for once, then stay open for everyone in the store.</p><ol class="faq-step-list"><li>Open <strong>Reports</strong>, tap <strong>Yearly</strong>, then tap the year. <strong>All Reports</strong> lists your years; older ones show <strong>Paid report</strong>.</li><li>Tap the year you want (for example 2023), then <strong>Unlock for ₦5,000.00</strong>.</li><li>On iPhone, confirm the App Store purchase with your Apple ID. On Android, pay on the Paystack page that opens; ShopKite checks the payment when you come back. If it isn’t confirmed yet, tap <strong>I’ve paid: check now</strong>.</li><li>You’ll see <strong>Report unlocked</strong>: the report is prepared and shows in a moment.</li></ol><p class="faq-text">The price depends on that period’s sales (0.03% of sales), from ₦5,000 up to ₦100,000.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#rep-what" class="faq-related" data-faq-link="rep-what">What Is The Business Report &amp; How To Read It</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 74,
            'slug' => 'tax-add',
            'category' => 'Business Report & Taxes',
            'question' => 'How To Add And Manage Taxes',
            'answer' => '<div class="faq-demo" data-demo="add-tax" role="region" aria-label="Walkthrough: Adding and deleting a tax"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">If you charge VAT or another tax, you can add it once and apply it to your products, and it will show on your receipts.</p><h5 class="faq-sub-heading">How to add a tax</h5><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>General</strong>, tap <strong>Taxes</strong>, then <strong>Add Tax</strong>.</li><li>Choose the <strong>Tax type</strong>. ShopKite fills in its name and usual percentage. For <strong>Custom</strong>, type a <strong>Name (required)</strong>.</li><li>If you like, type a different <strong>Name on receipts (optional)</strong>, and check the <strong>Percentage</strong>, for example 7.5.</li><li>Choose whether it is <strong>Excluded from price</strong> (added on top of the price) or <strong>Included in price</strong> (already inside it).</li><li>Turn on <strong>Use in all my stores</strong> if every store should have this tax, then tap <strong>Add Tax</strong>.</li></ol><div class="faq-callout-banner">The type, the percentage and “added / included” cannot be changed after a tax is added. If you get one wrong, delete it and add it again.</div><h5 class="faq-sub-heading">How to delete a tax</h5><ol class="faq-step-list"><li>Open <strong>Taxes</strong> and tap the tax.</li><li>Tap <strong>Delete</strong>, enter <strong>Your PIN</strong> in “Delete VAT 7.5%?” and tap <strong>Delete</strong>.</li></ol><p class="faq-text">Past sales keep the tax they were made with. Products that used it as their default tax will have no tax afterwards. A tax added in another of your stores can only be deleted from that store.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#tax-collected" class="faq-related" data-faq-link="tax-collected">How To See The Tax You Collected</a></li><li><a href="#prod-tax" class="faq-related" data-faq-link="prod-tax">How To Add A Discount Or Tax To A Product</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 75,
            'slug' => 'tax-collected',
            'category' => 'Business Report & Taxes',
            'question' => 'How To See The Tax You Collected',
            'answer' => '<div class="faq-demo" data-demo="tax-collected" role="region" aria-label="Walkthrough: Seeing the tax you collected"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">The <strong>Tax Collected</strong> card at the top of the Taxes page adds up the tax charged on your sales, so you know what to set aside.</p><ol class="faq-step-list"><li>Open <strong>Menu → General → Taxes</strong>.</li><li>At the top, tap <strong>Today</strong>, <strong>This Month</strong> or <strong>This Year</strong>.</li><li>The card shows the <strong>Total</strong>, with a line for each tax.</li></ol><div class="faq-callout-banner">It is worked out from sales saved on the server, with refunds already taken off. You need an internet connection to see it. If no tax was charged in that period, it says so.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#tax-add" class="faq-related" data-faq-link="tax-add">How To Add And Manage Taxes</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 76,
            'slug' => 'print-which',
            'category' => 'Printing & Receipts',
            'question' => 'Which Printers Can I Use With ShopKite?',
            'answer' => '<p class="faq-text">ShopKite can print a receipt in four ways. Use whichever matches the printer you own:</p><ul class="faq-step-list"><li><strong>Built-in printer</strong>: some devices (such as Sunmi) have a printer inside. Receipts print on it directly. No Bluetooth or Wi-Fi is needed. Just make sure it has paper.</li><li><strong>Bluetooth receipt printer</strong>: a small thermal printer paired with your phone.</li><li><strong>Wi-Fi receipt printer</strong>: a thermal printer on the same Wi-Fi network as your phone.</li><li><strong>Office or home printer (A4)</strong>: a normal laser or inkjet printer that supports AirPrint. The receipt prints as a plain page.</li></ul><div class="faq-callout-banner">On iPhone, only Bluetooth LE printers work over Bluetooth. If your printer is not found, it may need to be a Wi-Fi printer instead.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#print-bluetooth" class="faq-related" data-faq-link="print-bluetooth">How To Print A Receipt With A Bluetooth Printer</a></li><li><a href="#print-wifi" class="faq-related" data-faq-link="print-wifi">How To Print A Receipt With A Wi-Fi Printer</a></li><li><a href="#print-a4" class="faq-related" data-faq-link="print-a4">How To Print An A4 Receipt</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 77,
            'slug' => 'print-bluetooth',
            'category' => 'Printing & Receipts',
            'question' => 'How To Print A Receipt With A Bluetooth Printer',
            'answer' => '<div class="faq-demo" data-demo="print" role="region" aria-label="Walkthrough: Printing on a Bluetooth printer"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Switch the printer on and keep it close to your phone.</li><li>After a sale, tap <strong>Print/Share receipt</strong> (or open a sale in <strong>Sales Record</strong> and tap <strong>Send/Print Receipt</strong>), then <strong>Print Receipt</strong>.</li><li>Make sure <strong>Bluetooth</strong> is selected at the top of the Print Receipt window.</li><li>Printer not listed? On Android, tap <strong>Pair a printer</strong>, pair it in your phone’s Bluetooth settings, come back and tap <strong>Rescan</strong>. On iPhone, switch it on and tap <strong>Rescan</strong> (only Bluetooth LE printers work on iPhone).</li><li>Tap your printer to select it (a tick appears). Choose the paper width (<strong>58mm</strong> or <strong>80mm</strong>) to match your roll, then tap <strong>Print Receipt</strong>.</li></ol><p class="faq-text">Right after a sale you’ll see <strong>Print successful</strong> (<strong>Close/Continue</strong> or <strong>Print again</strong>). From Sales Record, the window stays open with “Receipt sent to the printer.”</p><h5 class="faq-sub-heading">Naming your printer</h5><p class="faq-text">If you have more than one printer, tap <strong>Edit name</strong> on the selected printer (or press and hold it), type a name such as “Front counter” in <strong>Printer name</strong> and tap <strong>Save</strong>.</p><h5 class="faq-sub-heading">If nothing is found</h5><ul class="faq-step-list"><li><strong>Bluetooth is off</strong>: tap <strong>Open Bluetooth settings</strong>, turn it on, then come back (the list updates by itself) or tap <strong>Try again</strong>.</li><li><strong>ShopKite needs Bluetooth permission</strong>: tap <strong>Open app settings</strong>, allow <strong>Nearby devices</strong>, then <strong>Try again</strong>.</li></ul><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#print-which" class="faq-related" data-faq-link="print-which">Which Printers Can I Use With ShopKite?</a></li><li><a href="#print-settings" class="faq-related" data-faq-link="print-settings">How To Manage Your Receipt Printers</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 78,
            'slug' => 'print-wifi',
            'category' => 'Printing & Receipts',
            'question' => 'How To Print A Receipt With A Wi-Fi Printer',
            'answer' => '<div class="faq-demo" data-demo="print-wifi" role="region" aria-label="Walkthrough: Printing on a Wi-Fi printer"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Make sure the printer is on the same Wi-Fi as your phone.</li><li>Open the <strong>Print Receipt</strong> window (after a sale, or <strong>Send/Print Receipt</strong> on a sale in Sales Record) and tap <strong>Wi-Fi / Network</strong>.</li><li>Tap <strong>Scan for printers</strong>. Printers found appear under <strong>Found on this network</strong>: tap <strong>Add</strong> next to yours.</li><li>None found? Tap <strong>Add by address</strong>, enter a <strong>Printer name (optional)</strong> and the <strong>Printer address (IP)</strong>, keep <strong>Port</strong> 9100, and tap <strong>Save printer</strong>.</li><li>Your printer is saved under <strong>Receipt printers</strong> and selected. Choose <strong>58mm</strong>, <strong>80mm</strong> or <strong>A4</strong> and tap <strong>Print Receipt</strong>.</li></ol><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#print-a4" class="faq-related" data-faq-link="print-a4">How To Print An A4 Receipt</a></li><li><a href="#print-settings" class="faq-related" data-faq-link="print-settings">How To Manage Your Receipt Printers</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 79,
            'slug' => 'print-a4',
            'category' => 'Printing & Receipts',
            'question' => 'How To Print An A4 Receipt',
            'answer' => '<div class="faq-demo" data-demo="print-a4" role="region" aria-label="Walkthrough: Printing an A4 receipt"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">A4 prints the full-page receipt (the same page as Share Receipt), for office printers.</p><ol class="faq-step-list"><li>Open the <strong>Print Receipt</strong> window and tap <strong>Wi-Fi / Network</strong>.</li><li>Select your office printer under <strong>Receipt printers</strong> (add it first if it isn’t there: see <strong>How To Print A Receipt With A Wi-Fi Printer</strong>).</li><li>Tap <strong>A4</strong>, then <strong>Print Receipt</strong>. On iPhone it prints straight away; on Android the print screen opens: pick the printer there.</li></ol><h5 class="faq-sub-heading">Other ways to print</h5><p class="faq-text">Open <strong>Other ways to print (AirPrint / office printers)</strong> and tap <strong>Choose printer and print</strong>. On iPhone and iPad you can also use <strong>Or print to an address</strong>: type the printer’s address and tap <strong>Print</strong>.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#print-wifi" class="faq-related" data-faq-link="print-wifi">How To Print A Receipt With A Wi-Fi Printer</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 80,
            'slug' => 'print-settings',
            'category' => 'Printing & Receipts',
            'question' => 'How To Manage Your Receipt Printers',
            'answer' => '<div class="faq-demo" data-demo="printers" role="region" aria-label="Walkthrough: Managing your receipt printers"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Open the <strong>Menu</strong>, open <strong>General</strong>, tap <strong>App Settings</strong>, then <strong>Receipt printers</strong>.</li><li>You’ll see your saved printers and their status: <strong>Paired</strong>, <strong>Nearby</strong> or <strong>Not found</strong> (Bluetooth), <strong>Online</strong>, <strong>Offline</strong> or <strong>Out of paper</strong> (Wi-Fi), or <strong>Ready</strong> (built-in). Tap the refresh button to check again.</li><li>To add one, tap <strong>Add printer</strong> and choose <strong>Bluetooth printer</strong> or <strong>Wi-Fi printer</strong>. Pick a Bluetooth printer from the list and name it (<strong>Save</strong>); add a Wi-Fi printer with <strong>Scan this network</strong>, or a name, address and port, then <strong>Add printer</strong>.</li><li>To remove one, tap the bin beside it and tap <strong>Delete</strong>.</li></ol><p class="faq-text"><strong>This device’s printer</strong> appears only on phones with a built-in printer. The paper width is remembered from your last print.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#print-bluetooth" class="faq-related" data-faq-link="print-bluetooth">How To Print A Receipt With A Bluetooth Printer</a></li><li><a href="#print-wifi" class="faq-related" data-faq-link="print-wifi">How To Print A Receipt With A Wi-Fi Printer</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 81,
            'slug' => 'print-troubleshoot',
            'category' => 'Printing & Receipts',
            'question' => 'My Receipt Did Not Print: What Should I Check?',
            'answer' => '<div class="faq-demo" data-demo="print-help" role="region" aria-label="Walkthrough: When a receipt doesn’t print"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ul class="faq-step-list"><li><strong>Bluetooth is off</strong>: tap <strong>Open Bluetooth settings</strong>, turn it on and come back (the list updates by itself), or tap <strong>Try again</strong>.</li><li><strong>ShopKite needs Bluetooth permission</strong>: tap <strong>Open app settings</strong>, allow it, then <strong>Try again</strong>.</li><li><strong>Printer is out of paper</strong>: put in a new roll and tap <strong>Print again</strong>.</li><li><strong>Receipt not printed</strong>: check the printer is on and close by (or on the same Wi-Fi), then tap <strong>Print again</strong>.</li><li>Printing from Sales Record? Errors show as red text in the Print Receipt window: fix the problem and tap <strong>Print Receipt</strong> again.</li><li>Still stuck? Check the paper width matches your roll, restart the printer, and see <strong>Which Printers Can I Use With ShopKite?</strong></li></ul><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#print-which" class="faq-related" data-faq-link="print-which">Which Printers Can I Use With ShopKite?</a></li><li><a href="#print-bluetooth" class="faq-related" data-faq-link="print-bluetooth">How To Print A Receipt With A Bluetooth Printer</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 82,
            'slug' => 'receipt-details',
            'category' => 'Printing & Receipts',
            'question' => 'How To Change What Appears On My Receipts',
            'answer' => '<div class="faq-demo" data-demo="receipt-info" role="region" aria-label="Walkthrough: Changing what your receipts show"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Open the <strong>Menu</strong>, open <strong>General</strong>, tap <strong>App Settings</strong>, then <strong>Receipt info</strong>.</li><li>Choose the <strong>Store</strong>, then fill in what you want: <strong>Receipt top</strong>, <strong>Tax number</strong> and <strong>Receipt bottom</strong> (notes shown above “Powered by ShopKite.com.ng”, one line per row).</li><li>Tap <strong>Preview</strong> to see a sample receipt in <strong>58 mm</strong>, <strong>80 mm</strong> or <strong>A4</strong>.</li><li>Tap <strong>Save</strong>. You’ll see <strong>Saved</strong>: “The receipt details of Mega Stores are saved.”</li></ol><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#print-settings" class="faq-related" data-faq-link="print-settings">How To Manage Your Receipt Printers</a></li><li><a href="#sale-receipt" class="faq-related" data-faq-link="sale-receipt">How To Print Receipts After A Sale</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 83,
            'slug' => 'gen-notif',
            'category' => 'General Settings & Data',
            'question' => 'How To Check Notifications',
            'answer' => '<div class="faq-demo" data-demo="notifications" role="region" aria-label="Walkthrough: Checking notifications"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Notifications show what has happened in your store: sales, refunds, product changes, new customers, supplies and more, with who did it.</p><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Tap the round <strong>bell</strong> button at the top of the menu (beside Renew Subscription; a badge shows how many are unread), or open <strong>General → Notifications</strong>.</li><li>You see the last 30 days. To choose other dates, tap <strong>Select Duration</strong>, tap the first day, then the last day, and tap <strong>Show</strong>.</li><li>Entries with an arrow open the sale, product or record they are about: tap one to see it.</li></ol><div class="faq-callout-banner">Staff only see notifications if their permissions allow it. Ask the store owner if yours are empty.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#gen-date" class="faq-related" data-faq-link="gen-date">How Do I Pick A Date Or Time Period?</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 84,
            'slug' => 'gen-export',
            'category' => 'General Settings & Data',
            'question' => 'How To Export My Store Records',
            'answer' => '<div class="faq-demo" data-demo="export" role="region" aria-label="Walkthrough: Exporting your records"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Export your records as a file, sent to your email, for your accountant or your own files.</p><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>General</strong>, tap <strong>Export Records</strong>.</li><li>Choose what to export: <strong>Products</strong>, <strong>Low stock</strong>, <strong>Out of stock</strong>, products expiring in <strong>7</strong>, <strong>30</strong>, <strong>60</strong> or <strong>90 days</strong>, <strong>Expired products</strong>, <strong>Sale Records</strong>, <strong>Supply</strong>, <strong>Suppliers</strong>, <strong>Customers</strong> or <strong>Expenses</strong>.</li><li>Choose the period: <strong>Last 7 days</strong>, <strong>Last 30 days</strong>, <strong>Last 90 days</strong> or a <strong>Custom Period</strong> (tap <strong>From:</strong> and <strong>To:</strong>, up to 90 days). <strong>All Time</strong> is offered for products, customers and suppliers.</li><li>Tap <strong>Proceed</strong>. Under <strong>Confirm Record Export</strong> you’ll see the email it goes to: enter your PIN and tap <strong>Confirm Export</strong>.</li></ol><p class="faq-text">You will see <strong>Export on its way to your email</strong>. Add an email to your profile first if you haven’t.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#gen-profile" class="faq-related" data-faq-link="gen-profile">How To Edit Your Profile Or Change Your PIN</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 85,
            'slug' => 'gen-reset-store',
            'category' => 'General Settings & Data',
            'question' => 'How To Reset Quantities Of All Products To Zero',
            'answer' => '<div class="faq-demo" data-demo="reset-all" role="region" aria-label="Walkthrough: Resetting all quantities to zero"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">This sets the quantity of <strong>every</strong> product in a store to zero, for example before a full stock count.</p><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>General</strong>, tap <strong>Reset Quantity</strong>.</li><li>Choose the store under <strong>Select Store/Warehouse</strong> and tap <strong>Reset Quantity</strong>.</li><li>Read the warning (<strong>Reset Quantity to Zero (0)</strong>: this action is irreversible).</li><li>Type a reason (for example “Stock take”) and enter your PIN. <strong>Confirm Reset</strong> turns on once both are filled in: tap it. You will see <strong>Quantity Reset Successfully</strong>.</li></ol><div class="faq-callout-banner">To change just one product, see <strong>How To Reduce Or Reset A Product’s Quantity</strong>.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#prod-reset-qty" class="faq-related" data-faq-link="prod-reset-qty">How To Reduce Or Reset A Product’s Quantity</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 86,
            'slug' => 'gen-payment',
            'category' => 'General Settings & Data',
            'question' => 'How To Add Or Delete Payment Methods',
            'answer' => '<div class="faq-demo" data-demo="payment-method" role="region" aria-label="Walkthrough: Adding or deleting a payment method"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Payment methods are the ways customers can pay you, such as Cash or a bank transfer to one of your accounts. They appear when you take payment for a sale.</p><h5 class="faq-sub-heading">How to add a payment method</h5><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Under <strong>General</strong>, tap <strong>Payment Methods</strong>, then <strong>Add Payment Method</strong>.</li><li>Choose the type of payment method, for example <strong>Bank Transfer</strong>.</li><li>If it is a bank payment, choose the bank under <strong>Select Bank</strong> (banks are listed by short name, such as GTB, Moniepoint or Opay).</li><li>Tick the store(s) to add it to.</li><li>Add a <strong>Label</strong> if you like. If you already have the same bank, a label is required so you can tell them apart, for example “Savings” or “Shop 2”.</li><li>Save it. You will see <strong>Payment Method Added Successfully</strong>, with <strong>View List of Payment Methods</strong> and <strong>Add another Payment Method</strong>.</li></ol><h5 class="faq-sub-heading">How to delete a payment method</h5><ol class="faq-step-list"><li>Open <strong>Payment Methods</strong> and tap the payment method.</li><li>Tap <strong>Delete this Payment Method</strong>, enter your PIN and tap <strong>Confirm Delete</strong>. You will see <strong>Payment Method Deleted Successfully</strong>.</li></ol><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sale-make" class="faq-related" data-faq-link="sale-make">How To Make A Sale (Scanning &amp; Searching)</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 87,
            'slug' => 'gen-settings',
            'category' => 'General Settings & Data',
            'question' => 'What Can I Change In App Settings?',
            'answer' => '<div class="faq-demo" data-demo="settings" role="region" aria-label="Walkthrough: A tour of App Settings"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Open the <strong>Menu</strong>, open <strong>General</strong> and tap <strong>App Settings</strong>. Here is what you will find:</p><ul class="faq-step-list"><li><strong>Light mode / Dark mode</strong>: switch the look of the app.</li><li><strong>Pending sales reminder</strong>: how often ShopKite reminds you about sales waiting to be sent: every 1, 3, 5 or 10 minutes. Tap <strong>Save</strong> after changing it.</li><li><strong>Receipt info</strong> and <strong>Receipt printers</strong>: see <strong>How To Change What Appears On My Receipts</strong> and <strong>How To Manage Your Receipt Printers</strong>.</li><li><strong>App sounds</strong>: turn the app’s sounds on or off, all at once or one by one. Your phone’s silent switch also mutes them.</li><li><strong>Share usage statistics</strong>: helps improve ShopKite. No names, phone numbers or amounts are sent.</li><li><strong>Delete account</strong>: permanently deletes your ShopKite account.</li></ul><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#gen-delete-account" class="faq-related" data-faq-link="gen-delete-account">How To Delete My ShopKite Account</a></li><li><a href="#receipt-details" class="faq-related" data-faq-link="receipt-details">How To Change What Appears On My Receipts</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 88,
            'slug' => 'gen-profile',
            'category' => 'General Settings & Data',
            'question' => 'How To Edit Your Profile Or Change Your PIN',
            'answer' => '<div class="faq-demo" data-demo="edit-profile" role="region" aria-label="Walkthrough: Editing your profile"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><h5 class="faq-sub-heading">How to edit your profile</h5><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Tap <strong>View Profile</strong> near the top of the menu, then <strong>Edit Profile</strong>.</li><li>Change your <strong>First Name</strong>, <strong>Last Name</strong>, <strong>Phone Number</strong> or <strong>Email</strong>, and tap <strong>Update Profile</strong>.</li><li>If you changed your phone number, choose how to get the code under <strong>Verify your new number</strong>, enter it and tap <strong>Yes, continue</strong>.</li><li>You’ll see <strong>Profile Updated Successfully</strong>.</li></ol><h5 class="faq-sub-heading">Changing your PIN</h5><p class="faq-text">To set a new PIN, use <strong>Forgot your PIN?</strong> on the sign-in page: ShopKite sends a code to your phone number and you choose a new PIN. See <strong>How To Reset Your PIN</strong>.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#extra-pin" class="faq-related" data-faq-link="extra-pin">How To Reset Your PIN</a></li><li><a href="#gen-signout" class="faq-related" data-faq-link="gen-signout">How To Sign Out Or Switch Staff</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 89,
            'slug' => 'gen-signout',
            'category' => 'General Settings & Data',
            'question' => 'How To Sign Out Or Switch Staff',
            'answer' => '<div class="faq-demo" data-demo="sign-out" role="region" aria-label="Walkthrough: Signing out or switching staff"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ol class="faq-step-list"><li>Tap the three-bar <strong>Menu</strong> at the top right of the page.</li><li>Scroll to the bottom and tap <strong>Sign Out</strong>.</li><li>Tap <strong>Sign Out</strong> to sign out, or <strong>Switch Staff/Profile</strong> to let another staff member sign in on this phone with their own number and PIN.</li></ol><p class="faq-text">If there are unfinished or paused sales, ShopKite tells you first: tap <strong>Complete sales</strong> to finish them, or <strong>Discard and sign out</strong>. Sales that haven’t reached ShopKite yet (<strong>Unsaved sales</strong>) can’t be discarded: tap <strong>Complete sales</strong> to send them first.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#store-switch" class="faq-related" data-faq-link="store-switch">How To Switch Between Stores</a></li><li><a href="#sale-pending" class="faq-related" data-faq-link="sale-pending">How To Check For Pending Sales On A Device</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 90,
            'slug' => 'gen-delete-account',
            'category' => 'General Settings & Data',
            'question' => 'How To Delete My ShopKite Account',
            'answer' => '<div class="faq-demo" data-demo="delete-account" role="region" aria-label="Walkthrough: Deleting your account"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">You can permanently delete your account from inside the app.</p><ol class="faq-step-list"><li>Open the <strong>Menu</strong>, open <strong>General</strong> and tap <strong>App Settings</strong>.</li><li>Scroll to the bottom and tap <strong>Delete account</strong>.</li><li>Read the warning and tap <strong>Continue</strong>, then enter your <strong>PIN</strong>.</li><li>Under <strong>Confirm it is you</strong>, choose how to get the code, enter it and tap <strong>Delete account</strong>. You’ll see <strong>Account deleted</strong>.</li></ol><div class="faq-callout-banner"><strong>This cannot be undone.</strong> If your account owns stores, deleting it also deletes those stores, everything in them (products, sales, customers, suppliers and other records) and every staff account under them. If you only work in other people’s stores, you simply lose your access: the stores and their records stay with their owners.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#gen-settings" class="faq-related" data-faq-link="gen-settings">What Can I Change In App Settings?</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 91,
            'slug' => 'gen-date',
            'category' => 'General Settings & Data',
            'question' => 'How Do I Pick A Date Or Time Period?',
            'answer' => '<div class="faq-demo" data-demo="pick-date" role="region" aria-label="Walkthrough: Picking a date or a period"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><ul class="faq-step-list"><li><strong>Choosing a period</strong> (for example <strong>Select Date Duration</strong> or <strong>Select Duration</strong>): a calendar opens. Tap the first day, then the last day, and tap <strong>Save</strong> (on Notifications, <strong>Show</strong>).</li><li><strong>Choosing one date</strong> (for example <strong>Pick date</strong>, a <strong>Custom Period</strong>’s From: and To:, or a specific day in Sales Record): tap the day and tap <strong>OK</strong>. Tap the ✎ pencil to type the date instead.</li><li><strong>Reports</strong> don’t use a calendar: tap the date to open the <strong>All Reports</strong> list, or use the arrows beside it.</li></ul><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sale-records" class="faq-related" data-faq-link="sale-records">How To Find A Sale In Sales Record</a></li><li><a href="#gen-notif" class="faq-related" data-faq-link="gen-notif">How To Check Notifications</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 92,
            'slug' => 'extra-devices',
            'category' => 'Extras & App Info',
            'question' => 'Can I Use The ShopKite App On Multiple Devices?',
            'answer' => '<p class="faq-text">Yes. ShopKite works on Android phones and tablets, iPhones and iPads. Sign in with your number and PIN on each device and your records are shared between them.</p><p class="faq-text">Each staff member can sign in on their own phone, or several can share one phone using <strong>Switch Staff/Profile</strong>.</p><h5 class="faq-sub-heading">Devices that work with ShopKite</h5><ul class="faq-step-list"><li><strong>Receipt printers</strong>: Bluetooth and Wi-Fi receipt printers (58mm and 80mm paper), and A4 printers. See <strong>Which Printers Can I Use With ShopKite?</strong></li><li><strong>Barcode scanners</strong>: USB and Bluetooth scanners. See <strong>How To Use A Barcode Scanner Device</strong>.</li><li><strong>Customer display</strong>: on a Sunmi D3 Mini, the customer-facing display shows the total of the sale as you ring it up.</li></ul><p class="faq-text">See the devices ShopKite offers in our online store. <a href="https://shopkite.com.ng/pay" target="_blank" rel="noopener noreferrer">Visit store</a></p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#print-which" class="faq-related" data-faq-link="print-which">Which Printers Can I Use With ShopKite?</a></li><li><a href="#extra-scanner" class="faq-related" data-faq-link="extra-scanner">How To Use A Barcode Scanner Device</a></li><li><a href="#gen-signout" class="faq-related" data-faq-link="gen-signout">How To Sign Out Or Switch Staff</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 93,
            'slug' => 'extra-scanner',
            'category' => 'Extras & App Info',
            'question' => 'How To Use A Barcode Scanner Device',
            'answer' => '<div class="faq-demo" data-demo="scanner" role="region" aria-label="Walkthrough: Using a barcode scanner device"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Besides your phone’s camera, you can scan with a USB or Bluetooth barcode scanner. ShopKite treats it like a keyboard, so there is nothing to set up in the app.</p><ol class="faq-step-list"><li>Connect the scanner: plug a USB scanner into your phone or tablet (you may need an OTG adapter), or pair a Bluetooth scanner in your device’s Bluetooth settings.</li><li>On the Sales page the scan card shows <strong>Scanner detected</strong> (“Scan items to add them to the sale”). Android notices the scanner straight away; on iPhone it shows after your first scan.</li><li>Scan a product: it is added to the sale and the sales list opens. Keep scanning to add more, then tap <strong>Continue</strong>.</li></ol><p class="faq-text">An unknown barcode shows <strong>Product not found</strong>, with <strong>Add product to store</strong>. On <strong>Add or Search Product</strong>, a scan opens <strong>Add Product</strong> with that barcode, and on the supply pages it adds the product to the supply.</p><div class="faq-callout-banner">If nothing happens when you scan, check that the scanner is in keyboard (HID) mode and is paired or plugged in.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#sale-make" class="faq-related" data-faq-link="sale-make">How To Make A Sale (Scanning &amp; Searching)</a></li><li><a href="#extra-devices" class="faq-related" data-faq-link="extra-devices">Can I Use The ShopKite App On Multiple Devices?</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 94,
            'slug' => 'extra-update',
            'category' => 'Extras & App Info',
            'question' => 'How To Update The ShopKite Merchant App',
            'answer' => '<p class="faq-text">To update the ShopKite Merchant app, follow these steps:</p><h5 class="faq-sub-heading">On iPhone and iPad</h5><ol class="faq-step-list"><li>Open the <strong>App Store</strong>.</li><li>Tap your profile picture at the top.</li><li>Scroll to see pending updates, find <strong>ShopKite Merchant</strong> and tap <strong>Update</strong>.</li></ol><h5 class="faq-sub-heading">On Android</h5><ol class="faq-step-list"><li>Open the <strong>Google Play Store</strong>.</li><li>Tap your profile picture at the top right, then <strong>Manage apps &amp; device</strong>.</li><li>Under <strong>Updates available</strong>, find <strong>ShopKite Merchant</strong> and tap <strong>Update</strong>.</li></ol><p class="faq-text">You can also turn on automatic updates so you always have the latest version.</p><div class="faq-callout-banner">When an important update is ready, ShopKite shows an <strong>Update required</strong> message with an <strong>Update now</strong> button.</div><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#update-v5" class="faq-related" data-faq-link="update-v5">Updating From An Older Version (v4) To Version 5</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 95,
            'slug' => 'extra-pin',
            'category' => 'Extras & App Info',
            'question' => 'How To Reset Your PIN',
            'answer' => '<div class="faq-demo" data-demo="reset-pin" role="region" aria-label="Walkthrough: Resetting your PIN"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">If you have forgotten your PIN, you can set a new one using a code sent to your phone number.</p><ol class="faq-step-list"><li>On the sign-in page, tap <strong>Forgot your PIN?</strong>.</li><li>Choose your country code and enter your <strong>phone number</strong>.</li><li>Under <strong>Send the code by</strong>, choose <strong>WhatsApp</strong>, <strong>SMS</strong> or <strong>Phone call</strong>, then tap <strong>Send code</strong>.</li><li>Enter the <strong>code</strong> you receive, then type your <strong>new 4-digit PIN</strong> and confirm it. Easy PINs such as 1234 or 0000 are not allowed.</li><li>Tap <strong>Continue</strong>. You’ll see <strong>PIN changed</strong>.</li><li>Tap <strong>Sign in</strong>. Your number is already filled in on <strong>Login</strong>, so just enter your new PIN.</li></ol><p class="faq-text">For your safety, a new PIN signs you out on every device. If no code arrives, wait for the timer and tap <strong>Resend code</strong>, or tap <strong>I did not get the code</strong> for help.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#code-not-received" class="faq-related" data-faq-link="code-not-received">I Did Not Get My Verification Code</a></li><li><a href="#gs-signin" class="faq-related" data-faq-link="gs-signin">How To Sign In</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 96,
            'slug' => 'extra-insights',
            'category' => 'Extras & App Info',
            'question' => 'Where Is ShopKite Insights? (Now Reports)',
            'answer' => '<p class="faq-text">Insights is now called <strong>Reports</strong>. Tap <strong>Reports</strong> at the bottom of the Sales page to see your Business Report: sales and profit, retail and wholesale, payment methods, top products, top sales agents, customers, expenses and supplies, for any day, month or year.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#rep-what" class="faq-related" data-faq-link="rep-what">What Is The Business Report &amp; How To Read It</a></li><li><a href="#rep-pdf" class="faq-related" data-faq-link="rep-pdf">How To Export A Report As A PDF</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 97,
            'slug' => 'update-v5',
            'category' => 'Extras & App Info',
            'question' => 'Updating From An Older Version (v4) To Version 5',
            'answer' => '<div class="faq-demo" data-demo="update-v5" role="region" aria-label="Walkthrough: Updating from the old app"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">Version 5 is a big update. When you open it for the first time, ShopKite moves your phone to the new version for you. <strong>Your records are kept.</strong></p><ol class="faq-step-list"><li>Update the app from the App Store or Google Play and open it.</li><li>You’ll see <strong>Updating ShopKite</strong>: please wait while this phone is moved to the new version. ShopKite registers this device.</li><li>If the old app has sales it never sent, it shows <strong>Unsent sales found</strong>. Tap <strong>Send sales</strong>. (Or tap <strong>Discard sales</strong>, then <strong>Yes, discard and continue</strong>, or <strong>Go back</strong>.)</li><li>If sending fails, check your connection and tap <strong>Try sending again</strong>.</li><li>When it’s done you’ll see <strong>Welcome to ShopKite Merchant v5.0.0</strong>. Sign in as usual.</li></ol><div class="faq-callout-banner">Discarded sales are <strong>not</strong> sent and won’t show in your sales records. This can’t be undone.</div><h5 class="faq-sub-heading">What is new in version 5</h5><ul class="faq-step-list"><li>A phone number check by <strong>WhatsApp, SMS or a phone call</strong>, and stronger PINs.</li><li>The <strong>Business Report</strong>, <strong>Taxes</strong> and <strong>PDF</strong> export.</li><li><strong>Wholesale</strong> selling in packs, <strong>unit discounts</strong> and product <strong>manufacturers</strong>.</li><li>More ways to <strong>print</strong>: built-in, Bluetooth, Wi-Fi and A4.</li><li><strong>Transfer ownership</strong>, <strong>renew all stores</strong> in one payment and <strong>Pending Sales</strong>.</li></ul><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#extra-update" class="faq-related" data-faq-link="extra-update">How To Update The ShopKite Merchant App</a></li><li><a href="#gs-verify" class="faq-related" data-faq-link="gs-verify">How To Verify Your Phone Number</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
        [
            'id' => 98,
            'slug' => 'extra-support',
            'category' => 'Extras & App Info',
            'question' => 'How Do I Contact ShopKite Support?',
            'answer' => '<div class="faq-demo" data-demo="support" role="region" aria-label="Walkthrough: Getting help from ShopKite"><noscript><p class="faq-text">Turn on JavaScript to watch this walkthrough.</p></noscript></div><p class="faq-text">We are happy to help. You can reach us in the app or outside it:</p><ul class="faq-step-list"><li><strong>In the app</strong>: open the <strong>Menu</strong>, open <strong>Customer Support</strong> and tap <strong>Chat with us</strong>, then tap the <strong>Chat with us</strong> button to open WhatsApp with our team.</li><li><strong>WhatsApp</strong>: +234 906 2000 393</li><li><strong>Email</strong>: hello@shopkite.com.ng</li><li><strong>Phone</strong>: 09062000393</li></ul><p class="faq-text">If something goes wrong on our side, the error message has a <strong>Chat with us</strong> button. It opens WhatsApp with what happened already written out (the error, your store and device), so our team can look into it faster.</p><h5 class="faq-sub-heading">Related questions</h5><ul class="faq-step-list"><li><a href="#extra-update" class="faq-related" data-faq-link="extra-update">How To Update The ShopKite Merchant App</a></li></ul>',
            'status' => 'active',
            'updated_at' => 'Dec 11, 2026'
        ],
    ];

    /**
     * In-memory / curated dataset for Store Sales (online sales made by stores).
     */
    protected static array $storeSales = [
        [
            'id' => 'ORD-9901',
            'order_number' => 'SK-ORD-10991',
            'receipt_number' => 'RCP-2026-08819',
            'store_name' => 'MegaCare Pharmacy & Supermarket',
            'store_location' => 'Ikeja Mall Branch, Lagos',
            'customer_name' => 'Tunde Bakare',
            'customer_phone' => '+234 802 444 1122',
            'customer_email' => 'tunde.bakare@gmail.com',
            'delivery_address' => 'Shop 14, Ikeja City Mall (In-Store Pickup)',
            'sales_agent' => [
                'name' => 'Emeka Okafor',
                'role' => 'Lead Cashier',
                'badge_id' => 'STF-014',
                'terminal' => 'Sunmi POS Terminal #02'
            ],
            'items_count' => 4,
            'items_summary' => 'Emzor Paracetamol, Peak Milk 400g, Vitamin C 1000mg',
            'items' => [
                [
                    'name' => 'Peak Full Cream Milk Powder 400g Tin',
                    'sku' => 'SKU-00192',
                    'barcode' => '6151100010123',
                    'category' => 'Dairy & Breakfast',
                    'qty' => 2,
                    'unit_price' => 4400,
                    'unit_price_formatted' => '₦4,400.00',
                    'line_total' => 8800,
                    'line_total_formatted' => '₦8,800.00'
                ],
                [
                    'name' => 'Emzor Paracetamol 500mg (10x10 Blister Pack)',
                    'sku' => 'SKU-00193',
                    'barcode' => '6151100020456',
                    'category' => 'Pharmaceuticals & OTC',
                    'qty' => 3,
                    'unit_price' => 1500,
                    'unit_price_formatted' => '₦1,500.00',
                    'line_total' => 4500,
                    'line_total_formatted' => '₦4,500.00'
                ],
                [
                    'name' => 'Redoxon Double Action Vitamin C 1000mg Effervescent',
                    'sku' => 'SKU-00204',
                    'barcode' => '6151100099881',
                    'category' => 'Health & Wellness',
                    'qty' => 1,
                    'unit_price' => 6200,
                    'unit_price_formatted' => '₦6,200.00',
                    'line_total' => 6200,
                    'line_total_formatted' => '₦6,200.00'
                ]
            ],
            'subtotal' => 19500,
            'subtotal_formatted' => '₦19,500.00',
            'discount' => 1000,
            'discount_formatted' => '₦1,000.00',
            'discount_label' => 'MegaCare Member Loyalty Discount (5%)',
            'delivery_fee' => 0,
            'delivery_fee_formatted' => '₦0.00 (Free Pickup)',
            'total_amount' => 18500,
            'total_formatted' => '₦18,500.00',
            'delivery_type' => 'Store Pickup',
            'payment_status' => 'Paid (Paystack)',
            'payment_method' => 'Paystack Instant Card / QR',
            'status' => 'completed',
            'status_label' => 'Completed',
            'date' => 'Aug 18, 2026 01:15 PM'
        ],
        [
            'id' => 'ORD-9902',
            'order_number' => 'SK-ORD-10992',
            'receipt_number' => 'RCP-2026-08820',
            'store_name' => 'Glamour Luxury Boutique',
            'store_location' => 'Admiralty Way, Lekki Phase 1, Lagos',
            'customer_name' => 'Zainab Danjuma',
            'customer_phone' => '+234 814 999 0088',
            'customer_email' => 'zainab.danjuma@outlook.com',
            'delivery_address' => 'Plot 18, Block B, Chevron Drive, Lekki, Lagos',
            'sales_agent' => [
                'name' => 'Folake Adebayo',
                'role' => 'Store Stylist & Sales Executive',
                'badge_id' => 'STF-009',
                'terminal' => 'iPad POS Terminal #01'
            ],
            'items_count' => 2,
            'items_summary' => 'Silk Evening Dress (Size M), Pearl Earring Set',
            'items' => [
                [
                    'name' => 'Silk Evening Midi Dress (Size M / Champagne)',
                    'sku' => 'SKU-00341',
                    'barcode' => '6151100055214',
                    'category' => 'Boutique Apparel',
                    'qty' => 1,
                    'unit_price' => 48000,
                    'unit_price_formatted' => '₦48,000.00',
                    'line_total' => 48000,
                    'line_total_formatted' => '₦48,000.00'
                ],
                [
                    'name' => 'Freshwater Pearl Earring & Necklace Set',
                    'sku' => 'SKU-00342',
                    'barcode' => '6151100055215',
                    'category' => 'Jewellery & Accessories',
                    'qty' => 1,
                    'unit_price' => 19000,
                    'unit_price_formatted' => '₦19,000.00',
                    'line_total' => 19000,
                    'line_total_formatted' => '₦19,000.00'
                ]
            ],
            'subtotal' => 67000,
            'subtotal_formatted' => '₦67,000.00',
            'discount' => 3000,
            'discount_formatted' => '₦3,000.00',
            'discount_label' => 'Weekend Flash Sale Promo Voucher',
            'delivery_fee' => 0,
            'delivery_fee_formatted' => '₦0.00 (Complementary Dispatch)',
            'total_amount' => 64000,
            'total_formatted' => '₦64,000.00',
            'delivery_type' => 'Express Courier',
            'payment_status' => 'Paid (Card)',
            'payment_method' => 'Debit Card (Moniepoint POS)',
            'status' => 'in_progress',
            'status_label' => 'In Progress',
            'date' => 'Aug 18, 2026 12:30 PM'
        ],
        [
            'id' => 'ORD-9903',
            'order_number' => 'SK-ORD-10993',
            'receipt_number' => 'RCP-2026-08821',
            'store_name' => 'Sahara Wholesale & Provisions',
            'store_location' => 'Wuse II Commercial Hub, Abuja',
            'customer_name' => 'Alhaji Musa Kabir',
            'customer_phone' => '+234 803 777 5544',
            'customer_email' => 'musa.kabir.provisions@yahoo.com',
            'delivery_address' => 'Sahara Central Warehouse, Loading Bay 3, Abuja',
            'sales_agent' => [
                'name' => 'Amina Bello',
                'role' => 'Wholesale Account Supervisor',
                'badge_id' => 'STF-003',
                'terminal' => 'Desktop B2B Sales Station'
            ],
            'items_count' => 10,
            'items_summary' => '5x Golden Penny Soya Oil 5L, 5x Dangote Sugar 50kg',
            'items' => [
                [
                    'name' => 'Golden Penny Pure Soya Oil 5L Can',
                    'sku' => 'SKU-00194',
                    'barcode' => '6151100030789',
                    'category' => 'Cooking & Oil',
                    'qty' => 5,
                    'unit_price' => 14200,
                    'unit_price_formatted' => '₦14,200.00',
                    'line_total' => 71000,
                    'line_total_formatted' => '₦71,000.00'
                ],
                [
                    'name' => 'Dangote Granulated Sugar 50kg Heavy Bag',
                    'sku' => 'SKU-00196',
                    'barcode' => '6151100040992',
                    'category' => 'Grains & Baking',
                    'qty' => 5,
                    'unit_price' => 84000,
                    'unit_price_formatted' => '₦84,000.00',
                    'line_total' => 420000,
                    'line_total_formatted' => '₦420,000.00'
                ]
            ],
            'subtotal' => 491000,
            'subtotal_formatted' => '₦491,000.00',
            'discount' => 1000,
            'discount_formatted' => '₦1,000.00',
            'discount_label' => 'B2B Wholesale Tier 1 Rebate',
            'delivery_fee' => 0,
            'delivery_fee_formatted' => '₦0.00 (Self-Collection)',
            'total_amount' => 490000,
            'total_formatted' => '₦490,000.00',
            'delivery_type' => 'Warehouse Pickup',
            'payment_status' => 'Paid (Bank Transfer)',
            'payment_method' => 'Direct NIP Bank Transfer (Verified)',
            'status' => 'completed',
            'status_label' => 'Completed',
            'date' => 'Aug 17, 2026 04:45 PM'
        ],
        [
            'id' => 'ORD-9904',
            'order_number' => 'SK-ORD-10994',
            'receipt_number' => 'RCP-2026-08822',
            'store_name' => 'Prime Electronics & Gadgets',
            'store_location' => 'Alaba International Market, Lagos',
            'customer_name' => 'Obinna Nnamdi',
            'customer_phone' => '+234 701 222 3311',
            'customer_email' => 'obinna.techventures@gmail.com',
            'delivery_address' => 'Suite 4B, Trade Fair Complex, Badagry Expressway, Lagos',
            'sales_agent' => [
                'name' => 'Chinedu Eze',
                'role' => 'Hardware Sales Specialist',
                'badge_id' => 'STF-021',
                'terminal' => 'Mobile Merchant App'
            ],
            'items_count' => 1,
            'items_summary' => 'Sunmi Bluetooth 58mm Thermal Printer',
            'items' => [
                [
                    'name' => 'Sunmi High-Speed Bluetooth 58mm POS Receipt Printer',
                    'sku' => 'SKU-00712',
                    'barcode' => '6151100088712',
                    'category' => 'Hardware & POS',
                    'qty' => 1,
                    'unit_price' => 40000,
                    'unit_price_formatted' => '₦40,000.00',
                    'line_total' => 40000,
                    'line_total_formatted' => '₦40,000.00'
                ]
            ],
            'subtotal' => 40000,
            'subtotal_formatted' => '₦40,000.00',
            'discount' => 2000,
            'discount_formatted' => '₦2,000.00',
            'discount_label' => 'First-Time Retailer Hardware Coupon',
            'delivery_fee' => 0,
            'delivery_fee_formatted' => '₦0.00',
            'total_amount' => 38000,
            'total_formatted' => '₦38,000.00',
            'delivery_type' => 'Standard Delivery',
            'payment_status' => 'Pending Confirmation',
            'payment_method' => 'Pay on Delivery (POS Card / Cash)',
            'status' => 'in_progress',
            'status_label' => 'In Progress',
            'date' => 'Aug 17, 2026 01:10 PM'
        ],
        [
            'id' => 'ORD-9905',
            'order_number' => 'SK-ORD-10995',
            'receipt_number' => 'RCP-2026-08823',
            'store_name' => 'Lush Cosmetics & Skincare',
            'store_location' => 'Bodija Market Hub, Ibadan',
            'customer_name' => 'Grace Effiong',
            'customer_phone' => '+234 808 666 4433',
            'customer_email' => 'grace.effiong@gmail.com',
            'delivery_address' => 'Flat 3, Alabata Road, Bodija, Ibadan, Oyo State',
            'sales_agent' => [
                'name' => 'Kemi Williams',
                'role' => 'Store Attendant',
                'badge_id' => 'STF-006',
                'terminal' => 'Counter Tablet #01'
            ],
            'items_count' => 3,
            'items_summary' => 'Organic Body Scrub, Shea Butter Lotion 250ml',
            'items' => [
                [
                    'name' => 'Lekki Natural Shea Butter Cream 250ml Jar',
                    'sku' => 'SKU-00195',
                    'barcode' => '6151100091102',
                    'category' => 'Beauty & Skincare',
                    'qty' => 2,
                    'unit_price' => 3500,
                    'unit_price_formatted' => '₦3,500.00',
                    'line_total' => 7000,
                    'line_total_formatted' => '₦7,000.00'
                ],
                [
                    'name' => 'Exfoliating Coffee & Cocoa Body Polish Scrub 300g',
                    'sku' => 'SKU-00508',
                    'barcode' => '6151100091103',
                    'category' => 'Beauty & Skincare',
                    'qty' => 1,
                    'unit_price' => 7200,
                    'unit_price_formatted' => '₦7,200.00',
                    'line_total' => 7200,
                    'line_total_formatted' => '₦7,200.00'
                ]
            ],
            'subtotal' => 14200,
            'subtotal_formatted' => '₦14,200.00',
            'discount' => 0,
            'discount_formatted' => '₦0.00',
            'discount_label' => 'None Applied',
            'delivery_fee' => 0,
            'delivery_fee_formatted' => '₦0.00',
            'total_amount' => 14200,
            'total_formatted' => '₦14,200.00',
            'delivery_type' => 'Doorstep Delivery',
            'payment_status' => 'Payment Cancelled',
            'payment_method' => 'Unpaid (Order Aborted by Buyer)',
            'status' => 'canceled',
            'status_label' => 'Canceled',
            'date' => 'Aug 16, 2026 06:20 PM'
        ],
        [
            'id' => 'ORD-9906',
            'order_number' => 'SK-ORD-10996',
            'receipt_number' => 'RCP-2026-08824',
            'store_name' => 'Heritage Wines & Spirits',
            'store_location' => 'Victoria Island Lounge, Lagos',
            'customer_name' => 'Victor Adekunle',
            'customer_phone' => '+234 816 333 9922',
            'customer_email' => 'victor.adekunle@corporatesolutions.ng',
            'delivery_address' => 'Heritage Wines Counter, 12 Akin Adesola St, VI, Lagos',
            'sales_agent' => [
                'name' => 'Babajide Sanwo',
                'role' => 'Sommelier & Floor Manager',
                'badge_id' => 'STF-001',
                'terminal' => 'Main Bar Terminal #01'
            ],
            'items_count' => 2,
            'items_summary' => 'Johnnie Walker Black Label 1L, Moët & Chandon',
            'items' => [
                [
                    'name' => 'Johnnie Walker Black Label Blended Scotch Whisky 1L',
                    'sku' => 'SKU-00881',
                    'barcode' => '5000267014203',
                    'category' => 'Wines & Spirits',
                    'qty' => 1,
                    'unit_price' => 38000,
                    'unit_price_formatted' => '₦38,000.00',
                    'line_total' => 38000,
                    'line_total_formatted' => '₦38,000.00'
                ],
                [
                    'name' => 'Moët & Chandon Impérial Brut Champagne 750ml',
                    'sku' => 'SKU-00882',
                    'barcode' => '3185370000335',
                    'category' => 'Wines & Spirits',
                    'qty' => 1,
                    'unit_price' => 52000,
                    'unit_price_formatted' => '₦52,000.00',
                    'line_total' => 52000,
                    'line_total_formatted' => '₦52,000.00'
                ]
            ],
            'subtotal' => 90000,
            'subtotal_formatted' => '₦90,000.00',
            'discount' => 4000,
            'discount_formatted' => '₦4,000.00',
            'discount_label' => 'VIP Corporate Patron Discount',
            'delivery_fee' => 0,
            'delivery_fee_formatted' => '₦0.00 (In-Store)',
            'total_amount' => 86000,
            'total_formatted' => '₦86,000.00',
            'delivery_type' => 'Store Pickup',
            'payment_status' => 'Refunded by Store',
            'payment_method' => 'Reversed to Customer Account',
            'status' => 'refunded',
            'status_label' => 'Refunded',
            'date' => 'Aug 15, 2026 11:05 AM'
        ],
        [
            'id' => 'ORD-9907',
            'order_number' => 'SK-ORD-10997',
            'receipt_number' => 'RCP-2026-08825',
            'store_name' => 'Jabi Lake Supermarket & Deli',
            'store_location' => 'Jabi Lake Mall, Abuja',
            'customer_name' => 'Fatima Bello',
            'customer_phone' => '+234 803 111 2233',
            'customer_email' => 'fatima.bello@abuja.gov.ng',
            'delivery_address' => 'House 12, 4th Avenue, Gwarinpa, Abuja',
            'sales_agent' => [
                'name' => 'Usman Garba',
                'role' => 'Express Deli Supervisor',
                'badge_id' => 'STF-018',
                'terminal' => 'Deli Terminal #03'
            ],
            'items_count' => 3,
            'items_summary' => 'Artisan Sourdough Loaf, Smoked Turkey Breast, Cheddar Cheese 200g',
            'items' => [
                [
                    'name' => 'Artisan Crusty Sourdough Bread Loaf 500g',
                    'sku' => 'SKU-00611',
                    'barcode' => '6151100078123',
                    'category' => 'Bakery & Fresh Foods',
                    'qty' => 2,
                    'unit_price' => 2800,
                    'unit_price_formatted' => '₦2,800.00',
                    'line_total' => 5600,
                    'line_total_formatted' => '₦5,600.00'
                ],
                [
                    'name' => 'Smoked Peppered Turkey Breast Slices 400g',
                    'sku' => 'SKU-00612',
                    'barcode' => '6151100078124',
                    'category' => 'Deli & Cold Cuts',
                    'qty' => 1,
                    'unit_price' => 6500,
                    'unit_price_formatted' => '₦6,500.00',
                    'line_total' => 6500,
                    'line_total_formatted' => '₦6,500.00'
                ],
                [
                    'name' => 'Aged English Cheddar Cheese Block 200g',
                    'sku' => 'SKU-00613',
                    'barcode' => '6151100078125',
                    'category' => 'Dairy & Deli',
                    'qty' => 1,
                    'unit_price' => 4200,
                    'unit_price_formatted' => '₦4,200.00',
                    'line_total' => 4200,
                    'line_total_formatted' => '₦4,200.00'
                ]
            ],
            'subtotal' => 16300,
            'subtotal_formatted' => '₦16,300.00',
            'discount' => 800,
            'discount_formatted' => '₦800.00',
            'discount_label' => 'Jabi Lake Weekend Special Voucher',
            'delivery_fee' => 1500,
            'delivery_fee_formatted' => '₦1,500.00',
            'total_amount' => 17000,
            'total_formatted' => '₦17,000.00',
            'delivery_type' => 'Express Courier',
            'payment_status' => 'Paid (Card)',
            'payment_method' => 'Paystack Online Card Checkout',
            'status' => 'completed',
            'status_label' => 'Completed',
            'date' => 'Aug 19, 2026 04:30 PM'
        ],
        [
            'id' => 'ORD-9908',
            'order_number' => 'SK-ORD-10998',
            'receipt_number' => 'RCP-2026-08826',
            'store_name' => 'HealthWay Pharmacy Network',
            'store_location' => 'Lekki Phase 1, Lagos',
            'customer_name' => 'Dr. Kunle Adeleke',
            'customer_phone' => '+234 802 777 8899',
            'customer_email' => 'drkunle@adelekemedical.com',
            'delivery_address' => 'HealthWay Pharmacy Lekki, In-Store Pickup Counter',
            'sales_agent' => [
                'name' => 'Pharm. Chioma Nnadi',
                'role' => 'Dispensing Pharmacist',
                'badge_id' => 'STF-011',
                'terminal' => 'Pharmacy Station #01'
            ],
            'items_count' => 2,
            'items_summary' => 'Omeprazole 20mg Capsules, Blood Pressure Monitor',
            'items' => [
                [
                    'name' => 'Omeprazole Gastro-Resistant 20mg (Pack of 28)',
                    'sku' => 'SKU-00215',
                    'barcode' => '6151100033441',
                    'category' => 'Pharmaceuticals & OTC',
                    'qty' => 2,
                    'unit_price' => 3200,
                    'unit_price_formatted' => '₦3,200.00',
                    'line_total' => 6400,
                    'line_total_formatted' => '₦6,400.00'
                ],
                [
                    'name' => 'Omron Digital Upper Arm Blood Pressure Monitor M2',
                    'sku' => 'SKU-00216',
                    'barcode' => '6151100033442',
                    'category' => 'Medical Equipment',
                    'qty' => 1,
                    'unit_price' => 38000,
                    'unit_price_formatted' => '₦38,000.00',
                    'line_total' => 38000,
                    'line_total_formatted' => '₦38,000.00'
                ]
            ],
            'subtotal' => 44400,
            'subtotal_formatted' => '₦44,400.00',
            'discount' => 2200,
            'discount_formatted' => '₦2,200.00',
            'discount_label' => 'HealthWay Senior Citizen & Health Plan Rebate (5%)',
            'delivery_fee' => 0,
            'delivery_fee_formatted' => '₦0.00 (Self-Collection)',
            'total_amount' => 42200,
            'total_formatted' => '₦42,200.00',
            'delivery_type' => 'Store Pickup',
            'payment_status' => 'Paid (Transfer)',
            'payment_method' => 'NIP Bank Transfer (Verified)',
            'status' => 'completed',
            'status_label' => 'Completed',
            'date' => 'Aug 19, 2026 02:15 PM'
        ],
        [
            'id' => 'ORD-9909',
            'order_number' => 'SK-ORD-10999',
            'receipt_number' => 'RCP-2026-08827',
            'store_name' => 'Crown Electronics & Sound Hub',
            'store_location' => 'Otigba Street, Computer Village, Ikeja, Lagos',
            'customer_name' => 'Emmanuel Chukwu',
            'customer_phone' => '+234 818 222 5566',
            'customer_email' => 'emmanuel.chukwu@techcorp.ng',
            'delivery_address' => 'Plot 5, Allen Avenue, Ikeja, Lagos',
            'sales_agent' => [
                'name' => 'Ifeanyi Bassey',
                'role' => 'Senior Gadget Consultant',
                'badge_id' => 'STF-025',
                'terminal' => 'Sales Counter POS #04'
            ],
            'items_count' => 2,
            'items_summary' => 'JBL Flip 6 Waterproof Speaker, Anker 20000mAh Power Bank',
            'items' => [
                [
                    'name' => 'JBL Flip 6 Portable Bluetooth Waterproof Speaker',
                    'sku' => 'SKU-00745',
                    'barcode' => '6151100088991',
                    'category' => 'Audio & Sound',
                    'qty' => 1,
                    'unit_price' => 85000,
                    'unit_price_formatted' => '₦85,000.00',
                    'line_total' => 85000,
                    'line_total_formatted' => '₦85,000.00'
                ],
                [
                    'name' => 'Anker PowerCore 20,000mAh Ultra High Capacity Power Bank',
                    'sku' => 'SKU-00746',
                    'barcode' => '6151100088992',
                    'category' => 'Gadgets & Accessories',
                    'qty' => 1,
                    'unit_price' => 32000,
                    'unit_price_formatted' => '₦32,000.00',
                    'line_total' => 32000,
                    'line_total_formatted' => '₦32,000.00'
                ]
            ],
            'subtotal' => 117000,
            'subtotal_formatted' => '₦117,000.00',
            'discount' => 5000,
            'discount_formatted' => '₦5,000.00',
            'discount_label' => 'Computer Village Tech Bundle Discount',
            'delivery_fee' => 2000,
            'delivery_fee_formatted' => '₦2,000.00',
            'total_amount' => 114000,
            'total_formatted' => '₦114,000.00',
            'delivery_type' => 'Standard Delivery',
            'payment_status' => 'Paid (Card)',
            'payment_method' => 'Mastercard Paystack Gateway',
            'status' => 'completed',
            'status_label' => 'Completed',
            'date' => 'Aug 19, 2026 11:45 AM'
        ],
        [
            'id' => 'ORD-9910',
            'order_number' => 'SK-ORD-11000',
            'receipt_number' => 'RCP-2026-08828',
            'store_name' => 'Victoria Island Gourmet Bakery',
            'store_location' => 'Adeola Odeku Street, VI, Lagos',
            'customer_name' => 'Ngozi Okonkwo',
            'customer_phone' => '+234 803 999 4411',
            'customer_email' => 'ngozi.okonkwo@lagosliving.com',
            'delivery_address' => 'Flat 4B, 1004 Estates, Victoria Island, Lagos',
            'sales_agent' => [
                'name' => 'Adebisi Taiwo',
                'role' => 'Head Pastry Attendant',
                'badge_id' => 'STF-007',
                'terminal' => 'Pastry Counter POS #01'
            ],
            'items_count' => 4,
            'items_summary' => 'Red Velvet Celebration Cake 8", Box of 6 Butter Croissants',
            'items' => [
                [
                    'name' => 'Red Velvet 2-Tier Birthday Cake with Cream Cheese 8-inch',
                    'sku' => 'SKU-00912',
                    'barcode' => '6151100066551',
                    'category' => 'Cakes & Bakery',
                    'qty' => 1,
                    'unit_price' => 35000,
                    'unit_price_formatted' => '₦35,000.00',
                    'line_total' => 35000,
                    'line_total_formatted' => '₦35,000.00'
                ],
                [
                    'name' => 'French Golden Flaky Butter Croissants (Box of 6)',
                    'sku' => 'SKU-00913',
                    'barcode' => '6151100066552',
                    'category' => 'Pastries & Breakfast',
                    'qty' => 2,
                    'unit_price' => 7500,
                    'unit_price_formatted' => '₦7,500.00',
                    'line_total' => 15000,
                    'line_total_formatted' => '₦15,000.00'
                ]
            ],
            'subtotal' => 50000,
            'subtotal_formatted' => '₦50,000.00',
            'discount' => 2500,
            'discount_formatted' => '₦2,500.00',
            'discount_label' => 'VI Gourmet Loyalty Patron Coupon (5%)',
            'delivery_fee' => 1500,
            'delivery_fee_formatted' => '₦1,500.00',
            'total_amount' => 49000,
            'total_formatted' => '₦49,000.00',
            'delivery_type' => 'Express Courier',
            'payment_status' => 'Paid (Card)',
            'payment_method' => 'Visa Card (Paystack)',
            'status' => 'completed',
            'status_label' => 'Completed',
            'date' => 'Aug 19, 2026 09:10 AM'
        ],
        [
            'id' => 'ORD-9911',
            'order_number' => 'SK-ORD-11001',
            'receipt_number' => 'RCP-2026-08829',
            'store_name' => 'Alaba Mega Electricals',
            'store_location' => 'Electrical Section, Alaba International, Lagos',
            'customer_name' => 'Chief Okey Maduka',
            'customer_phone' => '+234 803 440 9988',
            'customer_email' => 'maduka.construction@gmail.com',
            'delivery_address' => 'Site 3, Lekki Free Trade Zone Expressway, Lagos',
            'sales_agent' => [
                'name' => 'Chukwudi Eze',
                'role' => 'Industrial Cable Specialist',
                'badge_id' => 'STF-019',
                'terminal' => 'Industrial Counter POS'
            ],
            'items_count' => 6,
            'items_summary' => '4x 2.5mm Single Core Copper Cable 100m, 2x 100A Breaker',
            'items' => [
                [
                    'name' => 'Coleman 2.5mm Single Core Pure Copper Wire 100m Roll',
                    'sku' => 'SKU-00812',
                    'barcode' => '6151100077441',
                    'category' => 'Electricals & Wiring',
                    'qty' => 4,
                    'unit_price' => 32000,
                    'unit_price_formatted' => '₦32,000.00',
                    'line_total' => 128000,
                    'line_total_formatted' => '₦128,000.00'
                ],
                [
                    'name' => 'Schneider Electric 100A 3-Phase Main Circuit Breaker',
                    'sku' => 'SKU-00813',
                    'barcode' => '6151100077442',
                    'category' => 'Breakers & Distribution',
                    'qty' => 2,
                    'unit_price' => 45000,
                    'unit_price_formatted' => '₦45,000.00',
                    'line_total' => 90000,
                    'line_total_formatted' => '₦90,000.00'
                ]
            ],
            'subtotal' => 218000,
            'subtotal_formatted' => '₦218,000.00',
            'discount' => 8000,
            'discount_formatted' => '₦8,000.00',
            'discount_label' => 'Commercial Contractor Wholesale Rebate',
            'delivery_fee' => 5000,
            'delivery_fee_formatted' => '₦5,000.00',
            'total_amount' => 215000,
            'total_formatted' => '₦215,000.00',
            'delivery_type' => 'Heavy Freight Dispatch',
            'payment_status' => 'Pending Dispatch Confirmation',
            'payment_method' => 'Bank Transfer (Awaiting Warehouse Gatepass)',
            'status' => 'in_progress',
            'status_label' => 'In Progress',
            'date' => 'Aug 18, 2026 05:20 PM'
        ],
        [
            'id' => 'ORD-9912',
            'order_number' => 'SK-ORD-11002',
            'receipt_number' => 'RCP-2026-08830',
            'store_name' => 'Royal Touch Unisex Salon & Spa',
            'store_location' => 'Allen Avenue, Ikeja, Lagos',
            'customer_name' => 'Bimbo Oladipo',
            'customer_phone' => '+234 802 331 4455',
            'customer_email' => 'bimbo.oladipo@yahoo.com',
            'delivery_address' => 'Royal Touch Salon Counter, 24 Allen Avenue, Ikeja',
            'sales_agent' => [
                'name' => 'Tosin Balogun',
                'role' => 'Spa Floor Receptionist',
                'badge_id' => 'STF-008',
                'terminal' => 'Front Desk POS #01'
            ],
            'items_count' => 2,
            'items_summary' => 'Moroccanoil Treatment 100ml, Organic Argan Hair Mask 500ml',
            'items' => [
                [
                    'name' => 'Moroccanoil Original Hair Treatment Serum 100ml',
                    'sku' => 'SKU-00521',
                    'barcode' => '6151100099112',
                    'category' => 'Haircare & Salon',
                    'qty' => 1,
                    'unit_price' => 28000,
                    'unit_price_formatted' => '₦28,000.00',
                    'line_total' => 28000,
                    'line_total_formatted' => '₦28,000.00'
                ],
                [
                    'name' => 'Pure Organic Argan Oil Deep Conditioning Hair Mask 500ml',
                    'sku' => 'SKU-00522',
                    'barcode' => '6151100099113',
                    'category' => 'Haircare & Salon',
                    'qty' => 1,
                    'unit_price' => 14500,
                    'unit_price_formatted' => '₦14,500.00',
                    'line_total' => 14500,
                    'line_total_formatted' => '₦14,500.00'
                ]
            ],
            'subtotal' => 42500,
            'subtotal_formatted' => '₦42,500.00',
            'discount' => 2500,
            'discount_formatted' => '₦2,500.00',
            'discount_label' => 'Salon VIP Member Discount',
            'delivery_fee' => 0,
            'delivery_fee_formatted' => '₦0.00 (In-Store)',
            'total_amount' => 40000,
            'total_formatted' => '₦40,000.00',
            'delivery_type' => 'Store Pickup',
            'payment_status' => 'Paid (Card)',
            'payment_method' => 'Moniepoint POS Tap & Pay',
            'status' => 'completed',
            'status_label' => 'Completed',
            'date' => 'Aug 18, 2026 03:40 PM'
        ],
        [
            'id' => 'ORD-9913',
            'order_number' => 'SK-ORD-11003',
            'receipt_number' => 'RCP-2026-08831',
            'store_name' => 'Grand Central Butchery & Cold Room',
            'store_location' => 'Agungi, Lekki, Lagos',
            'customer_name' => 'Capt. Charles Briggs',
            'customer_phone' => '+234 803 661 7722',
            'customer_email' => 'charles.briggs@offshoremarine.ng',
            'delivery_address' => 'House 8, Carlton Gate Estate, Chevron Drive, Lekki, Lagos',
            'sales_agent' => [
                'name' => 'Sunday Udoh',
                'role' => 'Lead Meat Cutter & Sales Supervisor',
                'badge_id' => 'STF-015',
                'terminal' => 'Cold Room Counter POS'
            ],
            'items_count' => 3,
            'items_summary' => 'Fresh Boneless Beef 5kg, Premium Goat Meat Cuts 3kg, Chicken Breast 2kg',
            'items' => [
                [
                    'name' => 'Prime Fresh Boneless Beef Steak Cuts (5kg Value Pack)',
                    'sku' => 'SKU-00651',
                    'barcode' => '6151100044112',
                    'category' => 'Fresh Meat & Butchery',
                    'qty' => 1,
                    'unit_price' => 32500,
                    'unit_price_formatted' => '₦32,500.00',
                    'line_total' => 32500,
                    'line_total_formatted' => '₦32,500.00'
                ],
                [
                    'name' => 'Fresh Farm Goat Meat Curry Cuts (3kg Pack)',
                    'sku' => 'SKU-00652',
                    'barcode' => '6151100044113',
                    'category' => 'Fresh Meat & Butchery',
                    'qty' => 1,
                    'unit_price' => 24000,
                    'unit_price_formatted' => '₦24,000.00',
                    'line_total' => 24000,
                    'line_total_formatted' => '₦24,000.00'
                ]
            ],
            'subtotal' => 56500,
            'subtotal_formatted' => '₦56,500.00',
            'discount' => 2000,
            'discount_formatted' => '₦2,000.00',
            'discount_label' => 'Lekki Residents Weekend Barbeque Promo',
            'delivery_fee' => 1500,
            'delivery_fee_formatted' => '₦1,500.00 (Chilled Van)',
            'total_amount' => 56000,
            'total_formatted' => '₦56,000.00',
            'delivery_type' => 'Temperature-Controlled Delivery',
            'payment_status' => 'Paid (Card)',
            'payment_method' => 'Paystack Instant Card Checkout',
            'status' => 'completed',
            'status_label' => 'Completed',
            'date' => 'Aug 18, 2026 01:50 PM'
        ],
        [
            'id' => 'ORD-9914',
            'order_number' => 'SK-ORD-11004',
            'receipt_number' => 'RCP-2026-08832',
            'store_name' => 'Abuja Fresh Veggies Mart',
            'store_location' => 'Maitama Farmer Market, Abuja',
            'customer_name' => 'Aisha Danbaba',
            'customer_phone' => '+234 809 333 1122',
            'customer_email' => 'aisha.danbaba@gmail.com',
            'delivery_address' => 'Plot 104, Nile Street, Maitama, Abuja FCT',
            'sales_agent' => [
                'name' => 'Maimuna Sani',
                'role' => 'Produce Lead',
                'badge_id' => 'STF-022',
                'terminal' => 'Tablet POS #02'
            ],
            'items_count' => 4,
            'items_summary' => 'Organic Jos Carrots 3kg, Bell Peppers 2kg, Fresh Broccoli 1kg',
            'items' => [
                [
                    'name' => 'Organic Sweet Jos Carrots (3kg Bag)',
                    'sku' => 'SKU-00411',
                    'barcode' => '6151100011221',
                    'category' => 'Fresh Vegetables',
                    'qty' => 1,
                    'unit_price' => 4500,
                    'unit_price_formatted' => '₦4,500.00',
                    'line_total' => 4500,
                    'line_total_formatted' => '₦4,500.00'
                ],
                [
                    'name' => 'Fresh Green & Red Sweet Bell Peppers (2kg Crate)',
                    'sku' => 'SKU-00412',
                    'barcode' => '6151100011222',
                    'category' => 'Fresh Vegetables',
                    'qty' => 1,
                    'unit_price' => 5800,
                    'unit_price_formatted' => '₦5,800.00',
                    'line_total' => 5800,
                    'line_total_formatted' => '₦5,800.00'
                ]
            ],
            'subtotal' => 10300,
            'subtotal_formatted' => '₦10,300.00',
            'discount' => 500,
            'discount_formatted' => '₦500.00',
            'discount_label' => 'Farm Direct Loyalty Rebate',
            'delivery_fee' => 1200,
            'delivery_fee_formatted' => '₦1,200.00',
            'total_amount' => 11000,
            'total_formatted' => '₦11,000.00',
            'delivery_type' => 'Home Delivery',
            'payment_status' => 'Payment Processing',
            'payment_method' => 'Card Payment (Awaiting Rider Confirmation)',
            'status' => 'in_progress',
            'status_label' => 'In Progress',
            'date' => 'Aug 18, 2026 10:30 AM'
        ],
        [
            'id' => 'ORD-9915',
            'order_number' => 'SK-ORD-11005',
            'receipt_number' => 'RCP-2026-08833',
            'store_name' => 'Enugu Building Materials Mart',
            'store_location' => 'Kenyatta Market, Enugu',
            'customer_name' => 'Engr. Nnamdi Okeke',
            'customer_phone' => '+234 803 552 1100',
            'customer_email' => 'okeke.eng@gmail.com',
            'delivery_address' => 'Plot 14, Independence Layout, Enugu State',
            'sales_agent' => [
                'name' => 'Godwin Nwachukwu',
                'role' => 'Hardware Sales Specialist',
                'badge_id' => 'STF-020',
                'terminal' => 'Counter Terminal #01'
            ],
            'items_count' => 3,
            'items_summary' => 'Dangote Cement 50kg (20 Bags), Binding Wire (2 Rolls)',
            'items' => [
                [
                    'name' => 'Dangote 3X Portland Cement 50kg Bag (Grade 42.5R)',
                    'sku' => 'SKU-00781',
                    'barcode' => '6151100099331',
                    'category' => 'Building & Cement',
                    'qty' => 20,
                    'unit_price' => 8500,
                    'unit_price_formatted' => '₦8,500.00',
                    'line_total' => 170000,
                    'line_total_formatted' => '₦170,000.00'
                ],
                [
                    'name' => 'Construction Mild Steel Binding Wire (25kg Roll)',
                    'sku' => 'SKU-00782',
                    'barcode' => '6151100099332',
                    'category' => 'Steel & Hardware',
                    'qty' => 2,
                    'unit_price' => 16000,
                    'unit_price_formatted' => '₦16,000.00',
                    'line_total' => 32000,
                    'line_total_formatted' => '₦32,000.00'
                ]
            ],
            'subtotal' => 202000,
            'subtotal_formatted' => '₦202,000.00',
            'discount' => 4000,
            'discount_formatted' => '₦4,000.00',
            'discount_label' => 'Contractor Volume Rebate',
            'delivery_fee' => 10000,
            'delivery_fee_formatted' => '₦10,000.00 (Tipper Dispatch)',
            'total_amount' => 208000,
            'total_formatted' => '₦208,000.00',
            'delivery_type' => 'Truck Delivery',
            'payment_status' => 'Paid (Bank Transfer)',
            'payment_method' => 'Direct NIP Bank Transfer (Verified)',
            'status' => 'completed',
            'status_label' => 'Completed',
            'date' => 'Aug 17, 2026 03:10 PM'
        ],
        [
            'id' => 'ORD-9916',
            'order_number' => 'SK-ORD-11006',
            'receipt_number' => 'RCP-2026-08834',
            'store_name' => 'Dutse Regional Farm Hub',
            'store_location' => 'Grain Depot Zone, Dutse, Jigawa',
            'customer_name' => 'Alhaji Haruna Bello',
            'customer_phone' => '+234 803 881 2299',
            'customer_email' => 'haruna.bello@jigawagrains.ng',
            'delivery_address' => 'Depot Loading Bay 2, Dutse Industrial Area, Jigawa',
            'sales_agent' => [
                'name' => 'Ibrahim Yakubu',
                'role' => 'Grain Logistics Lead',
                'badge_id' => 'STF-027',
                'terminal' => 'Depot Sales Station'
            ],
            'items_count' => 15,
            'items_summary' => '10x White Maize 100kg Bags, 5x Brown Beans 100kg Bags',
            'items' => [
                [
                    'name' => 'Cleaned Dry White Maize Grains (100kg Heavy Jute Bag)',
                    'sku' => 'SKU-00391',
                    'barcode' => '6151100055771',
                    'category' => 'Grains & Agriculture',
                    'qty' => 10,
                    'unit_price' => 54000,
                    'unit_price_formatted' => '₦54,000.00',
                    'line_total' => 540000,
                    'line_total_formatted' => '₦540,000.00'
                ],
                [
                    'name' => 'Premium Oloyin Brown Beans (100kg Heavy Jute Bag)',
                    'sku' => 'SKU-00392',
                    'barcode' => '6151100055772',
                    'category' => 'Grains & Agriculture',
                    'qty' => 5,
                    'unit_price' => 92000,
                    'unit_price_formatted' => '₦92,000.00',
                    'line_total' => 460000,
                    'line_total_formatted' => '₦460,000.00'
                ]
            ],
            'subtotal' => 1000000,
            'subtotal_formatted' => '₦1,000,000.00',
            'discount' => 20000,
            'discount_formatted' => '₦20,000.00',
            'discount_label' => 'Bulk Grain Commodity Discount (2%)',
            'delivery_fee' => 0,
            'delivery_fee_formatted' => '₦0.00 (Self-Loading)',
            'total_amount' => 980000,
            'total_formatted' => '₦980,000.00',
            'delivery_type' => 'Warehouse Self-Pickup',
            'payment_status' => 'Paid (Bank Transfer)',
            'payment_method' => 'Direct Commercial Wire Transfer',
            'status' => 'completed',
            'status_label' => 'Completed',
            'date' => 'Aug 17, 2026 11:30 AM'
        ],
        [
            'id' => 'ORD-9917',
            'order_number' => 'SK-ORD-11007',
            'receipt_number' => 'RCP-2026-08835',
            'store_name' => 'Silvercrest Wine & Liquor Store',
            'store_location' => 'Ikoyi Club Arcade, Ikoyi, Lagos',
            'customer_name' => 'Folarin Alakija',
            'customer_phone' => '+234 802 119 7788',
            'customer_email' => 'folarin.alakija@capitalholdings.ng',
            'delivery_address' => 'Plot 8, Alexander Avenue, Old Ikoyi, Lagos',
            'sales_agent' => [
                'name' => 'Gbenga Lawal',
                'role' => 'Cellar Master',
                'badge_id' => 'STF-016',
                'terminal' => 'Cellar POS #01'
            ],
            'items_count' => 3,
            'items_summary' => 'Hennessy VSOP 70cl, Dom Pérignon Vintage Champagne',
            'items' => [
                [
                    'name' => 'Hennessy VSOP Privilège Cognac 70cl',
                    'sku' => 'SKU-00883',
                    'barcode' => '3245990001211',
                    'category' => 'Cognac & Spirits',
                    'qty' => 2,
                    'unit_price' => 64000,
                    'unit_price_formatted' => '₦64,000.00',
                    'line_total' => 128000,
                    'line_total_formatted' => '₦128,000.00'
                ],
                [
                    'name' => 'Dom Pérignon Vintage Brut Champagne 750ml Gift Box',
                    'sku' => 'SKU-00884',
                    'barcode' => '3185370000442',
                    'category' => 'Champagne & Luxury',
                    'qty' => 1,
                    'unit_price' => 245000,
                    'unit_price_formatted' => '₦245,000.00',
                    'line_total' => 245000,
                    'line_total_formatted' => '₦245,000.00'
                ]
            ],
            'subtotal' => 373000,
            'subtotal_formatted' => '₦373,000.00',
            'discount' => 15000,
            'discount_formatted' => '₦15,000.00',
            'discount_label' => 'Private Member Cellar Privilege Rebate',
            'delivery_fee' => 0,
            'delivery_fee_formatted' => '₦0.00 (Chauffeur Delivery)',
            'total_amount' => 358000,
            'total_formatted' => '₦358,000.00',
            'delivery_type' => 'Concierge White Glove Delivery',
            'payment_status' => 'Paid (Card)',
            'payment_method' => 'Mastercard World Elite (Paystack)',
            'status' => 'completed',
            'status_label' => 'Completed',
            'date' => 'Aug 16, 2026 07:15 PM'
        ],
        [
            'id' => 'ORD-9918',
            'order_number' => 'SK-ORD-11008',
            'receipt_number' => 'RCP-2026-08836',
            'store_name' => 'Ibadan Central Footwear Mart',
            'store_location' => 'Dugbe Commercial Center, Ibadan',
            'customer_name' => 'Sola Agbaje',
            'customer_phone' => '+234 813 555 4400',
            'customer_email' => 'sola.agbaje@ibadantech.com',
            'delivery_address' => 'Suite 12, Ring Road Plaza, Ibadan, Oyo State',
            'sales_agent' => [
                'name' => 'Wale Ogundimu',
                'role' => 'Sales Attendant',
                'badge_id' => 'STF-012',
                'terminal' => 'Counter Tablet'
            ],
            'items_count' => 2,
            'items_summary' => 'Handcrafted Italian Leather Derby Shoes (Size 43), Suede Loafers',
            'items' => [
                [
                    'name' => 'Handcrafted Genuine Leather Derby Oxford Shoes (Size 43 / Black)',
                    'sku' => 'SKU-00441',
                    'barcode' => '6151100066221',
                    'category' => 'Footwear & Shoes',
                    'qty' => 1,
                    'unit_price' => 34000,
                    'unit_price_formatted' => '₦34,000.00',
                    'line_total' => 34000,
                    'line_total_formatted' => '₦34,000.00'
                ],
                [
                    'name' => 'Premium Suede Tassel Driving Loafers (Size 43 / Navy Blue)',
                    'sku' => 'SKU-00442',
                    'barcode' => '6151100066222',
                    'category' => 'Footwear & Shoes',
                    'qty' => 1,
                    'unit_price' => 26000,
                    'unit_price_formatted' => '₦26,000.00',
                    'line_total' => 26000,
                    'line_total_formatted' => '₦26,000.00'
                ]
            ],
            'subtotal' => 60000,
            'subtotal_formatted' => '₦60,000.00',
            'discount' => 3000,
            'discount_formatted' => '₦3,000.00',
            'discount_label' => 'New Season Footwear Promo (5%)',
            'delivery_fee' => 1000,
            'delivery_fee_formatted' => '₦1,000.00',
            'total_amount' => 58000,
            'total_formatted' => '₦58,000.00',
            'delivery_type' => 'Standard Courier',
            'payment_status' => 'Paid (Card)',
            'payment_method' => 'Paystack Instant Checkout',
            'status' => 'completed',
            'status_label' => 'Completed',
            'date' => 'Aug 16, 2026 03:50 PM'
        ],
        [
            'id' => 'ORD-9919',
            'order_number' => 'SK-ORD-11009',
            'receipt_number' => 'RCP-2026-08837',
            'store_name' => 'Oregun Industrial Tools & Fasteners',
            'store_location' => 'Oregun Industrial Estate, Ikeja, Lagos',
            'customer_name' => 'Kayode Fashola',
            'customer_phone' => '+234 802 444 3311',
            'customer_email' => 'kayode.fashola@apexengineering.ng',
            'delivery_address' => 'Plot 22, Billings Way, Oregun, Ikeja, Lagos',
            'sales_agent' => [
                'name' => 'Segun Adebayo',
                'role' => 'Industrial Hardware Specialist',
                'badge_id' => 'STF-023',
                'terminal' => 'Workshop POS Station'
            ],
            'items_count' => 2,
            'items_summary' => 'Bosch Professional Impact Drill GSB 13 RE, High-Tensile Steel Bolts Pack',
            'items' => [
                [
                    'name' => 'Bosch GSB 13 RE Professional 600W Impact Drill Kit',
                    'sku' => 'SKU-00771',
                    'barcode' => '3165140384812',
                    'category' => 'Power Tools & Equipment',
                    'qty' => 1,
                    'unit_price' => 52000,
                    'unit_price_formatted' => '₦52,000.00',
                    'line_total' => 52000,
                    'line_total_formatted' => '₦52,000.00'
                ],
                [
                    'name' => 'Grade 8.8 High-Tensile Metric Hex Bolt Set (Box of 200 pcs)',
                    'sku' => 'SKU-00772',
                    'barcode' => '6151100088331',
                    'category' => 'Fasteners & Hardware',
                    'qty' => 2,
                    'unit_price' => 18500,
                    'unit_price_formatted' => '₦18,500.00',
                    'line_total' => 37000,
                    'line_total_formatted' => '₦37,000.00'
                ]
            ],
            'subtotal' => 89000,
            'subtotal_formatted' => '₦89,000.00',
            'discount' => 4000,
            'discount_formatted' => '₦4,000.00',
            'discount_label' => 'Workshop Contractor Bundle Discount',
            'delivery_fee' => 1500,
            'delivery_fee_formatted' => '₦1,500.00',
            'total_amount' => 86500,
            'total_formatted' => '₦86,500.00',
            'delivery_type' => 'Dispatch Courier',
            'payment_status' => 'Paid (Card)',
            'payment_method' => 'Paystack POS Card',
            'status' => 'completed',
            'status_label' => 'Completed',
            'date' => 'Aug 16, 2026 11:15 AM'
        ],
        [
            'id' => 'ORD-9920',
            'order_number' => 'SK-ORD-11010',
            'receipt_number' => 'RCP-2026-08838',
            'store_name' => 'Lush Green Florals & Decor',
            'store_location' => 'Bourdillon Road, Ikoyi, Lagos',
            'customer_name' => 'Sandra Eke',
            'customer_phone' => '+234 809 111 8844',
            'customer_email' => 'sandra.eke@creativeevents.ng',
            'delivery_address' => 'Civic Centre Banquet Hall, Ozumba Mbadiwe, Victoria Island',
            'sales_agent' => [
                'name' => 'Blessing Okoro',
                'role' => 'Floral Art Director',
                'badge_id' => 'STF-010',
                'terminal' => 'iPad POS #02'
            ],
            'items_count' => 3,
            'items_summary' => 'Fresh Dutch White Lilies (Bunch of 20), Ceramic Centerpiece Vase',
            'items' => [
                [
                    'name' => 'Imported Fresh Dutch Long-Stem White Lilies (Bunch of 20)',
                    'sku' => 'SKU-00941',
                    'barcode' => '6151100099441',
                    'category' => 'Fresh Flowers & Bouquets',
                    'qty' => 2,
                    'unit_price' => 22000,
                    'unit_price_formatted' => '₦22,000.00',
                    'line_total' => 44000,
                    'line_total_formatted' => '₦44,000.00'
                ],
                [
                    'name' => 'Matte Glazed Nordic Ceramic Tabletop Centerpiece Vase',
                    'sku' => 'SKU-00942',
                    'barcode' => '6151100099442',
                    'category' => 'Home Decor & Vases',
                    'qty' => 1,
                    'unit_price' => 16500,
                    'unit_price_formatted' => '₦16,500.00',
                    'line_total' => 16500,
                    'line_total_formatted' => '₦16,500.00'
                ]
            ],
            'subtotal' => 60500,
            'subtotal_formatted' => '₦60,500.00',
            'discount' => 3500,
            'discount_formatted' => '₦3,500.00',
            'discount_label' => 'Event Planner Partner Discount',
            'delivery_fee' => 2000,
            'delivery_fee_formatted' => '₦2,000.00',
            'total_amount' => 59000,
            'total_formatted' => '₦59,000.00',
            'delivery_type' => 'Direct Venue Delivery',
            'payment_status' => 'Paid (Card)',
            'payment_method' => 'Paystack Instant Checkout',
            'status' => 'completed',
            'status_label' => 'Completed',
            'date' => 'Aug 15, 2026 05:10 PM'
        ],
        [
            'id' => 'ORD-9921',
            'order_number' => 'SK-ORD-11011',
            'receipt_number' => 'RCP-2026-08839',
            'store_name' => 'Kaduna Textiles & Haberdashery',
            'store_location' => 'Ahmadu Bello Way, Kaduna',
            'customer_name' => 'Hajiya Amina Shehu',
            'customer_phone' => '+234 803 222 9900',
            'customer_email' => 'amina.shehu@kadunafashions.ng',
            'delivery_address' => 'Plot 4, Race Course Road, Kaduna State',
            'sales_agent' => [
                'name' => 'Aliyu Mohammed',
                'role' => 'Textiles Consultant',
                'badge_id' => 'STF-026',
                'terminal' => 'Fabric Counter POS'
            ],
            'items_count' => 6,
            'items_summary' => 'Authentic Vlisco Dutch Wax Block (6 Yards), Silk Thread Spools',
            'items' => [
                [
                    'name' => 'Original Vlisco Super-Wax Dutch Fabric (6 Yards Bundle / Gold & Green)',
                    'sku' => 'SKU-00361',
                    'barcode' => '6151100044551',
                    'category' => 'Fabrics & Textiles',
                    'qty' => 1,
                    'unit_price' => 78000,
                    'unit_price_formatted' => '₦78,000.00',
                    'line_total' => 78000,
                    'line_total_formatted' => '₦78,000.00'
                ]
            ],
            'subtotal' => 78000,
            'subtotal_formatted' => '₦78,000.00',
            'discount' => 3000,
            'discount_formatted' => '₦3,000.00',
            'discount_label' => 'Loyalty Fabric Discount',
            'delivery_fee' => 1500,
            'delivery_fee_formatted' => '₦1,500.00',
            'total_amount' => 76500,
            'total_formatted' => '₦76,500.00',
            'delivery_type' => 'Doorstep Delivery',
            'payment_status' => 'Payment Processing',
            'payment_method' => 'Bank Transfer (Awaiting Confirmation)',
            'status' => 'in_progress',
            'status_label' => 'In Progress',
            'date' => 'Aug 15, 2026 02:40 PM'
        ],
        [
            'id' => 'ORD-9922',
            'order_number' => 'SK-ORD-11012',
            'receipt_number' => 'RCP-2026-08840',
            'store_name' => 'Gbagada Family Clinic Dispensary',
            'store_location' => 'Gbagada Phase 2, Lagos',
            'customer_name' => 'Mrs. Funke Shonubi',
            'customer_phone' => '+234 802 888 3344',
            'customer_email' => 'funke.shonubi@gmail.com',
            'delivery_address' => 'Gbagada Clinic Pharmacy Counter, 18 Diya Street, Lagos',
            'sales_agent' => [
                'name' => 'Pharm. Bukola Peters',
                'role' => 'Chief Dispensary Attendant',
                'badge_id' => 'STF-017',
                'terminal' => 'Dispensary Counter POS'
            ],
            'items_count' => 3,
            'items_summary' => 'Amoxicillin Clavulanate 1g, Vitamin B-Complex Syrups',
            'items' => [
                [
                    'name' => 'Augmentin (Amoxicillin/Clavulanic Acid 1g) Film-Coated Tablets',
                    'sku' => 'SKU-00217',
                    'barcode' => '6151100033443',
                    'category' => 'Pharmaceuticals & OTC',
                    'qty' => 2,
                    'unit_price' => 9800,
                    'unit_price_formatted' => '₦9,800.00',
                    'line_total' => 19600,
                    'line_total_formatted' => '₦19,600.00'
                ],
                [
                    'name' => 'Wellman Multi-Nutrient Daily Energy Tablets (Pack of 30)',
                    'sku' => 'SKU-00218',
                    'barcode' => '6151100033444',
                    'category' => 'Health & Wellness',
                    'qty' => 1,
                    'unit_price' => 8500,
                    'unit_price_formatted' => '₦8,500.00',
                    'line_total' => 8500,
                    'line_total_formatted' => '₦8,500.00'
                ]
            ],
            'subtotal' => 28100,
            'subtotal_formatted' => '₦28,100.00',
            'discount' => 1100,
            'discount_formatted' => '₦1,100.00',
            'discount_label' => 'Clinic Prescription Wellness Rebate',
            'delivery_fee' => 0,
            'delivery_fee_formatted' => '₦0.00 (In-Clinic)',
            'total_amount' => 27000,
            'total_formatted' => '₦27,000.00',
            'delivery_type' => 'Store Pickup',
            'payment_status' => 'Paid (Card)',
            'payment_method' => 'Paystack POS Card',
            'status' => 'completed',
            'status_label' => 'Completed',
            'date' => 'Aug 15, 2026 10:15 AM'
        ],
        [
            'id' => 'ORD-9923',
            'order_number' => 'SK-ORD-11013',
            'receipt_number' => 'RCP-2026-08841',
            'store_name' => 'Surulere Bookshop & Stationery',
            'store_location' => 'Adeniran Ogunsanya, Surulere, Lagos',
            'customer_name' => 'Chuka Obi',
            'customer_phone' => '+234 814 333 5566',
            'customer_email' => 'chuka.obi@studentportal.ng',
            'delivery_address' => '15 Bode Thomas Street, Surulere, Lagos',
            'sales_agent' => [
                'name' => 'Nkechi Okafor',
                'role' => 'Bookstore Attendant',
                'badge_id' => 'STF-013',
                'terminal' => 'Counter POS #01'
            ],
            'items_count' => 5,
            'items_summary' => 'Engineering Mathematics by K.A. Stroud, A4 Ruled Notebooks 80 Leaves (Pack of 10)',
            'items' => [
                [
                    'name' => 'Engineering Mathematics (8th Edition) by K.A. Stroud & Dexter Booth',
                    'sku' => 'SKU-00481',
                    'barcode' => '9781352010275',
                    'category' => 'Academic Books & Textbooks',
                    'qty' => 1,
                    'unit_price' => 18000,
                    'unit_price_formatted' => '₦18,000.00',
                    'line_total' => 18000,
                    'line_total_formatted' => '₦18,000.00'
                ]
            ],
            'subtotal' => 18000,
            'subtotal_formatted' => '₦18,000.00',
            'discount' => 0,
            'discount_formatted' => '₦0.00',
            'discount_label' => 'None',
            'delivery_fee' => 1000,
            'delivery_fee_formatted' => '₦1,000.00',
            'total_amount' => 19000,
            'total_formatted' => '₦19,000.00',
            'delivery_type' => 'Standard Delivery',
            'payment_status' => 'Order Canceled by Customer',
            'payment_method' => 'Unpaid (Payment Timeout)',
            'status' => 'canceled',
            'status_label' => 'Canceled',
            'date' => 'Aug 14, 2026 04:30 PM'
        ],
        [
            'id' => 'ORD-9924',
            'order_number' => 'SK-ORD-11014',
            'receipt_number' => 'RCP-2026-08842',
            'store_name' => 'Calabar Sea Foods Wholesale Depot',
            'store_location' => 'Marina Waterfront, Calabar, Cross River',
            'customer_name' => 'Bassey Henshaw',
            'customer_phone' => '+234 803 770 4455',
            'customer_email' => 'bassey.henshaw@crossriverfoods.ng',
            'delivery_address' => 'Henshaw Town, Calabar, Cross River State',
            'sales_agent' => [
                'name' => 'Edet Ita',
                'role' => 'Cold Chain Logistics Lead',
                'badge_id' => 'STF-028',
                'terminal' => 'Dockside POS Terminal'
            ],
            'items_count' => 10,
            'items_summary' => 'Jumbo Tiger Prawns (5kg Carton), Smoked Catfish Box (5kg)',
            'items' => [
                [
                    'name' => 'Atlantic Jumbo Frozen Tiger Prawns (5kg Master Carton)',
                    'sku' => 'SKU-00671',
                    'barcode' => '6151100077881',
                    'category' => 'Frozen Seafood',
                    'qty' => 1,
                    'unit_price' => 45000,
                    'unit_price_formatted' => '₦45,000.00',
                    'line_total' => 45000,
                    'line_total_formatted' => '₦45,000.00'
                ],
                [
                    'name' => 'Kiln-Dried Clean Smoked Catfish Portions (5kg Box)',
                    'sku' => 'SKU-00672',
                    'barcode' => '6151100077882',
                    'category' => 'Smoked & Dry Fish',
                    'qty' => 1,
                    'unit_price' => 38000,
                    'unit_price_formatted' => '₦38,000.00',
                    'line_total' => 38000,
                    'line_total_formatted' => '₦38,000.00'
                ]
            ],
            'subtotal' => 83000,
            'subtotal_formatted' => '₦83,000.00',
            'discount' => 3000,
            'discount_formatted' => '₦3,000.00',
            'discount_label' => 'Marina Seafood Wholesale Rebate',
            'delivery_fee' => 2000,
            'delivery_fee_formatted' => '₦2,000.00',
            'total_amount' => 82000,
            'total_formatted' => '₦82,000.00',
            'delivery_type' => 'Insulated Cooler Dispatch',
            'payment_status' => 'Paid (Transfer)',
            'payment_method' => 'Bank Transfer (Verified)',
            'status' => 'completed',
            'status_label' => 'Completed',
            'date' => 'Aug 14, 2026 01:20 PM'
        ],
        [
            'id' => 'ORD-9925',
            'order_number' => 'SK-ORD-11015',
            'receipt_number' => 'RCP-2026-08843',
            'store_name' => 'Ikeja Digital Gadget Hub',
            'store_location' => 'Opebi Road, Ikeja, Lagos',
            'customer_name' => 'Foluke Johnson',
            'customer_phone' => '+234 802 666 8811',
            'customer_email' => 'foluke.johnson@techafrica.org',
            'delivery_address' => 'Plot 11, Opebi Road, Ikeja, Lagos',
            'sales_agent' => [
                'name' => 'Femi Bakare',
                'role' => 'Hardware Consultant',
                'badge_id' => 'STF-024',
                'terminal' => 'Store POS Terminal #01'
            ],
            'items_count' => 2,
            'items_summary' => 'Logitech MX Master 3S Wireless Mouse, 4K USB-C Hub',
            'items' => [
                [
                    'name' => 'Logitech MX Master 3S Performance Wireless Ergonomic Mouse',
                    'sku' => 'SKU-00715',
                    'barcode' => '097855169426',
                    'category' => 'Computer Peripherals',
                    'qty' => 1,
                    'unit_price' => 74000,
                    'unit_price_formatted' => '₦74,000.00',
                    'line_total' => 74000,
                    'line_total_formatted' => '₦74,000.00'
                ]
            ],
            'subtotal' => 74000,
            'subtotal_formatted' => '₦74,000.00',
            'discount' => 4000,
            'discount_formatted' => '₦4,000.00',
            'discount_label' => 'Tech Professional Discount Voucher',
            'delivery_fee' => 1000,
            'delivery_fee_formatted' => '₦1,000.00',
            'total_amount' => 71000,
            'total_formatted' => '₦71,000.00',
            'delivery_type' => 'Express Courier',
            'payment_status' => 'Paid (Card)',
            'payment_method' => 'Paystack Instant Checkout',
            'status' => 'completed',
            'status_label' => 'Completed',
            'date' => 'Aug 14, 2026 10:40 AM'
        ],
        [
            'id' => 'ORD-9926',
            'order_number' => 'SK-ORD-11016',
            'receipt_number' => 'RCP-2026-08844',
            'store_name' => 'Benin Kingdom Tiles & Sanitary',
            'store_location' => 'Sapele Road, Benin City, Edo',
            'customer_name' => 'Osaze Igbinedion',
            'customer_phone' => '+234 803 999 1155',
            'customer_email' => 'osaze.igbinedion@edoproperties.com',
            'delivery_address' => 'Plot 5, GRA Extension, Benin City, Edo State',
            'sales_agent' => [
                'name' => 'Eghosa Obasuyi',
                'role' => 'Sanitary & Floor Consultant',
                'badge_id' => 'STF-029',
                'terminal' => 'Showroom Terminal #01'
            ],
            'items_count' => 12,
            'items_summary' => '10x Spanish Porcelain Floor Tiles 60x60 (Crates), 2x Chrome Mixer Taps',
            'items' => [
                [
                    'name' => 'Spanish Glazed Polished Porcelain Floor Tiles 60x60cm (Box of 4)',
                    'sku' => 'SKU-00821',
                    'barcode' => '6151100077991',
                    'category' => 'Tiles & Flooring',
                    'qty' => 10,
                    'unit_price' => 18500,
                    'unit_price_formatted' => '₦18,500.00',
                    'line_total' => 185000,
                    'line_total_formatted' => '₦185,000.00'
                ],
                [
                    'name' => 'Luxury Brass Chrome-Plated Basin Mixer Faucet Tap',
                    'sku' => 'SKU-00822',
                    'barcode' => '6151100077992',
                    'category' => 'Bathroom & Sanitary',
                    'qty' => 2,
                    'unit_price' => 28000,
                    'unit_price_formatted' => '₦28,000.00',
                    'line_total' => 56000,
                    'line_total_formatted' => '₦56,000.00'
                ]
            ],
            'subtotal' => 241000,
            'subtotal_formatted' => '₦241,000.00',
            'discount' => 11000,
            'discount_formatted' => '₦11,000.00',
            'discount_label' => 'Home Builder Special Discount',
            'delivery_fee' => 8000,
            'delivery_fee_formatted' => '₦8,000.00',
            'total_amount' => 238000,
            'total_formatted' => '₦238,000.00',
            'delivery_type' => 'Truck Delivery',
            'payment_status' => 'Paid (Bank Transfer)',
            'payment_method' => 'Direct NIP Bank Transfer (Verified)',
            'status' => 'completed',
            'status_label' => 'Completed',
            'date' => 'Aug 13, 2026 04:15 PM'
        ],
        [
            'id' => 'ORD-9927',
            'order_number' => 'SK-ORD-11017',
            'receipt_number' => 'RCP-2026-08845',
            'store_name' => 'Onitsha Main Market Cosmetics Hub',
            'store_location' => 'B-Line, Onitsha Main Market, Anambra',
            'customer_name' => 'Chioma Eze',
            'customer_phone' => '+234 803 123 7788',
            'customer_email' => 'chioma.eze.beauty@gmail.com',
            'delivery_address' => 'Onitsha Main Market, Loading Gate 4',
            'sales_agent' => [
                'name' => 'Tochukwu Okoye',
                'role' => 'Cosmetics Wholesale Lead',
                'badge_id' => 'STF-030',
                'terminal' => 'Wholesale Counter Station'
            ],
            'items_count' => 6,
            'items_summary' => 'Nivea Radiant & Beauty Lotion 400ml (Pack of 6)',
            'items' => [
                [
                    'name' => 'Nivea Radiant & Beauty Advanced Care Body Lotion 400ml (6-Pack Shrinkwrap)',
                    'sku' => 'SKU-00199',
                    'barcode' => '4005900912345',
                    'category' => 'Beauty & Skincare',
                    'qty' => 2,
                    'unit_price' => 24000,
                    'unit_price_formatted' => '₦24,000.00',
                    'line_total' => 48000,
                    'line_total_formatted' => '₦48,000.00'
                ]
            ],
            'subtotal' => 48000,
            'subtotal_formatted' => '₦48,000.00',
            'discount' => 2000,
            'discount_formatted' => '₦2,000.00',
            'discount_label' => 'Wholesale Carton Price Concession',
            'delivery_fee' => 0,
            'delivery_fee_formatted' => '₦0.00 (Self-Pickup)',
            'total_amount' => 46000,
            'total_formatted' => '₦46,000.00',
            'delivery_type' => 'Store Pickup',
            'payment_status' => 'Paid (Card)',
            'payment_method' => 'Moniepoint POS Card',
            'status' => 'completed',
            'status_label' => 'Completed',
            'date' => 'Aug 13, 2026 01:50 PM'
        ],
        [
            'id' => 'ORD-9928',
            'order_number' => 'SK-ORD-11018',
            'receipt_number' => 'RCP-2026-08846',
            'store_name' => 'Asaba Modern Supermarket',
            'store_location' => 'Nnebisi Road, Asaba, Delta',
            'customer_name' => 'Festus Ochei',
            'customer_phone' => '+234 802 555 9933',
            'customer_email' => 'festus.ochei@deltaoilservices.ng',
            'delivery_address' => 'Plot 10, Summit Road, Asaba, Delta State',
            'sales_agent' => [
                'name' => 'Joy Emordi',
                'role' => 'Supermarket Checkout Cashier',
                'badge_id' => 'STF-031',
                'terminal' => 'Express Lane POS #02'
            ],
            'items_count' => 5,
            'items_summary' => 'Kellogg’s Corn Flakes 500g, Peak Powder Milk 900g, Milo 500g',
            'items' => [
                [
                    'name' => 'Kellogg’s Original Corn Flakes Cereal 500g Box',
                    'sku' => 'SKU-00201',
                    'barcode' => '6151100012233',
                    'category' => 'Breakfast & Cereals',
                    'qty' => 2,
                    'unit_price' => 3800,
                    'unit_price_formatted' => '₦3,800.00',
                    'line_total' => 7600,
                    'line_total_formatted' => '₦7,600.00'
                ],
                [
                    'name' => 'Peak Full Cream Milk Powder 900g Refill Pouch',
                    'sku' => 'SKU-00202',
                    'barcode' => '6151100012234',
                    'category' => 'Dairy & Breakfast',
                    'qty' => 1,
                    'unit_price' => 8200,
                    'unit_price_formatted' => '₦8,200.00',
                    'line_total' => 8200,
                    'line_total_formatted' => '₦8,200.00'
                ]
            ],
            'subtotal' => 15800,
            'subtotal_formatted' => '₦15,800.00',
            'discount' => 800,
            'discount_formatted' => '₦800.00',
            'discount_label' => 'Asaba Shoppers Club Points Voucher',
            'delivery_fee' => 1000,
            'delivery_fee_formatted' => '₦1,000.00',
            'total_amount' => 16000,
            'total_formatted' => '₦16,000.00',
            'delivery_type' => 'Home Delivery',
            'payment_status' => 'Paid (Card)',
            'payment_method' => 'Paystack Online Card Checkout',
            'status' => 'completed',
            'status_label' => 'Completed',
            'date' => 'Aug 13, 2026 10:25 AM'
        ],
        [
            'id' => 'ORD-9929',
            'order_number' => 'SK-ORD-11019',
            'receipt_number' => 'RCP-2026-08847',
            'store_name' => 'Warri Oilfield Safety & Gear',
            'store_location' => 'Effurun-Warri Express, Warri, Delta',
            'customer_name' => 'Tari Lawson',
            'customer_phone' => '+234 803 777 4411',
            'customer_email' => 'tari.lawson@warrimarine.ng',
            'delivery_address' => 'Plot 7, NPA Commercial Gate, Warri, Delta State',
            'sales_agent' => [
                'name' => 'Oghenekaro Efe',
                'role' => 'PPE Safety Lead',
                'badge_id' => 'STF-032',
                'terminal' => 'Safety Store POS'
            ],
            'items_count' => 2,
            'items_summary' => 'Red Wing Steel Toe Safety Boots (Size 44), 3M Safety Goggles',
            'items' => [
                [
                    'name' => 'Red Wing Heavy-Duty Steel Toe Waterproof Oilfield Boots (Size 44)',
                    'sku' => 'SKU-00791',
                    'barcode' => '6151100088111',
                    'category' => 'Safety Gear & PPE',
                    'qty' => 1,
                    'unit_price' => 145000,
                    'unit_price_formatted' => '₦145,000.00',
                    'line_total' => 145000,
                    'line_total_formatted' => '₦145,000.00'
                ]
            ],
            'subtotal' => 145000,
            'subtotal_formatted' => '₦145,000.00',
            'discount' => 5000,
            'discount_formatted' => '₦5,000.00',
            'discount_label' => 'Safety Contractor Rebate',
            'delivery_fee' => 0,
            'delivery_fee_formatted' => '₦0.00',
            'total_amount' => 140000,
            'total_formatted' => '₦140,000.00',
            'delivery_type' => 'Store Pickup',
            'payment_status' => 'Refunded by Store',
            'payment_method' => 'Returned Goods / Refund Issued',
            'status' => 'refunded',
            'status_label' => 'Refunded',
            'date' => 'Aug 12, 2026 03:30 PM'
        ],
        [
            'id' => 'ORD-9930',
            'order_number' => 'SK-ORD-11020',
            'receipt_number' => 'RCP-2026-08848',
            'store_name' => 'Sokoto Grain & Flour Wholesalers',
            'store_location' => 'Central Market Hub, Sokoto',
            'customer_name' => 'Mallam Bello Gusau',
            'customer_phone' => '+234 803 666 2200',
            'customer_email' => 'bello.gusau@sokotofoods.ng',
            'delivery_address' => 'Sokoto Central Grain Loading Section',
            'sales_agent' => [
                'name' => 'Murtala Shehu',
                'role' => 'Grain Trading Lead',
                'badge_id' => 'STF-033',
                'terminal' => 'Trading Counter POS'
            ],
            'items_count' => 10,
            'items_summary' => '10x Golden Penny All-Purpose Flour 50kg Heavy Bags',
            'items' => [
                [
                    'name' => 'Golden Penny Prime All-Purpose Wheat Flour (50kg Bag)',
                    'sku' => 'SKU-00197',
                    'barcode' => '6151100040993',
                    'category' => 'Grains & Baking',
                    'qty' => 10,
                    'unit_price' => 62000,
                    'unit_price_formatted' => '₦62,000.00',
                    'line_total' => 620000,
                    'line_total_formatted' => '₦620,000.00'
                ]
            ],
            'subtotal' => 620000,
            'subtotal_formatted' => '₦620,000.00',
            'discount' => 12000,
            'discount_formatted' => '₦12,000.00',
            'discount_label' => 'Bakery Association Bulk Concession',
            'delivery_fee' => 0,
            'delivery_fee_formatted' => '₦0.00 (Self-Collection)',
            'total_amount' => 608000,
            'total_formatted' => '₦608,000.00',
            'delivery_type' => 'Warehouse Pickup',
            'payment_status' => 'Paid (Transfer)',
            'payment_method' => 'Direct Bank Transfer (Verified)',
            'status' => 'completed',
            'status_label' => 'Completed',
            'date' => 'Aug 12, 2026 01:10 PM'
        ],
        [
            'id' => 'ORD-9931',
            'order_number' => 'SK-ORD-11021',
            'receipt_number' => 'RCP-2026-08849',
            'store_name' => 'Ajah Prime Pharmacy & Baby Care',
            'store_location' => 'Ajah Roundabout, Lekki-Epe Expressway, Lagos',
            'customer_name' => 'Toyin Adeleke',
            'customer_phone' => '+234 818 444 7799',
            'customer_email' => 'toyin.adeleke@gmail.com',
            'delivery_address' => 'Flat 2, Royal Palm Estate, Ajah, Lagos',
            'sales_agent' => [
                'name' => 'Pharm. Kemi Ojo',
                'role' => 'Lead Pharmacist',
                'badge_id' => 'STF-034',
                'terminal' => 'Pharmacy Station #02'
            ],
            'items_count' => 3,
            'items_summary' => 'Pampers Premium Protection Diapers Size 3, SMA Gold 800g',
            'items' => [
                [
                    'name' => 'SMA Gold Infant Milk Formula 800g Tin',
                    'sku' => 'SKU-00219',
                    'barcode' => '6151100033445',
                    'category' => 'Baby & Infant Care',
                    'qty' => 2,
                    'unit_price' => 14500,
                    'unit_price_formatted' => '₦14,500.00',
                    'line_total' => 29000,
                    'line_total_formatted' => '₦29,000.00'
                ]
            ],
            'subtotal' => 29000,
            'subtotal_formatted' => '₦29,000.00',
            'discount' => 1000,
            'discount_formatted' => '₦1,000.00',
            'discount_label' => 'New Mom Welcome Voucher',
            'delivery_fee' => 1500,
            'delivery_fee_formatted' => '₦1,500.00',
            'total_amount' => 29500,
            'total_formatted' => '₦29,500.00',
            'delivery_type' => 'Express Courier',
            'payment_status' => 'Paid (Card)',
            'payment_method' => 'Paystack Instant Checkout',
            'status' => 'completed',
            'status_label' => 'Completed',
            'date' => 'Aug 12, 2026 10:45 AM'
        ],
        [
            'id' => 'ORD-9932',
            'order_number' => 'SK-ORD-11022',
            'receipt_number' => 'RCP-2026-08850',
            'store_name' => 'Yaba Tech Gadget Repair & Parts',
            'store_location' => 'Commercial Avenue, Yaba, Lagos',
            'customer_name' => 'Dapo Oyewole',
            'customer_phone' => '+234 803 550 7711',
            'customer_email' => 'dapo.oyewole@yabatech.edu.ng',
            'delivery_address' => 'Staff Quarters, Yaba College of Technology, Lagos',
            'sales_agent' => [
                'name' => 'Tunde Folarin',
                'role' => 'Hardware Repair Tech',
                'badge_id' => 'STF-035',
                'terminal' => 'Repair POS Station'
            ],
            'items_count' => 2,
            'items_summary' => 'Original Samsung 45W Super Fast Charger, USB-C to USB-C Braided Cable 2m',
            'items' => [
                [
                    'name' => 'Samsung Original 45W USB-C Super Fast Power Adapter',
                    'sku' => 'SKU-00716',
                    'barcode' => '8806090105501',
                    'category' => 'Chargers & Cables',
                    'qty' => 1,
                    'unit_price' => 26000,
                    'unit_price_formatted' => '₦26,000.00',
                    'line_total' => 26000,
                    'line_total_formatted' => '₦26,000.00'
                ]
            ],
            'subtotal' => 26000,
            'subtotal_formatted' => '₦26,000.00',
            'discount' => 1500,
            'discount_formatted' => '₦1,500.00',
            'discount_label' => 'Campus Tech Discount',
            'delivery_fee' => 1000,
            'delivery_fee_formatted' => '₦1,000.00',
            'total_amount' => 25500,
            'total_formatted' => '₦25,500.00',
            'delivery_type' => 'Standard Delivery',
            'payment_status' => 'Paid (Card)',
            'payment_method' => 'Paystack Card Checkout',
            'status' => 'completed',
            'status_label' => 'Completed',
            'date' => 'Aug 11, 2026 06:10 PM'
        ],
        [
            'id' => 'ORD-9933',
            'order_number' => 'SK-ORD-11023',
            'receipt_number' => 'RCP-2026-08851',
            'store_name' => 'Akure Central Agro-Chemicals',
            'store_location' => 'Oyemekun Road, Akure, Ondo',
            'customer_name' => 'Chief Olusola Adegoke',
            'customer_phone' => '+234 802 339 1100',
            'customer_email' => 'olusola.adegoke@ondofarms.ng',
            'delivery_address' => 'Plot 8, Oda Road Farm Settlement, Akure, Ondo State',
            'sales_agent' => [
                'name' => 'Kehinde Alabi',
                'role' => 'Agro Sales Specialist',
                'badge_id' => 'STF-036',
                'terminal' => 'Agro Counter POS'
            ],
            'items_count' => 5,
            'items_summary' => 'NPK 15-15-15 Fertilizer 50kg (4 Bags), Knapsack Sprayer 20L',
            'items' => [
                [
                    'name' => 'Indorama Granular NPK 15-15-15 Crop Fertilizer (50kg Bag)',
                    'sku' => 'SKU-00783',
                    'barcode' => '6151100099551',
                    'category' => 'Fertilizer & Farming',
                    'qty' => 4,
                    'unit_price' => 38000,
                    'unit_price_formatted' => '₦38,000.00',
                    'line_total' => 152000,
                    'line_total_formatted' => '₦152,000.00'
                ]
            ],
            'subtotal' => 152000,
            'subtotal_formatted' => '₦152,000.00',
            'discount' => 6000,
            'discount_formatted' => '₦6,000.00',
            'discount_label' => 'Cocoa Farmers Association Subsidy Rebate',
            'delivery_fee' => 4000,
            'delivery_fee_formatted' => '₦4,000.00',
            'total_amount' => 150000,
            'total_formatted' => '₦150,000.00',
            'delivery_type' => 'Farm Truck Dispatch',
            'payment_status' => 'Paid (Bank Transfer)',
            'payment_method' => 'Direct NIP Bank Transfer (Verified)',
            'status' => 'completed',
            'status_label' => 'Completed',
            'date' => 'Aug 11, 2026 02:20 PM'
        ],
        [
            'id' => 'ORD-9934',
            'order_number' => 'SK-ORD-11024',
            'receipt_number' => 'RCP-2026-08852',
            'store_name' => 'Magodo Lifestyle Mart & Bakery',
            'store_location' => 'Magodo Phase 2, Shangisha, Lagos',
            'customer_name' => 'Omotola Johnson',
            'customer_phone' => '+234 803 777 9933',
            'customer_email' => 'omotola.johnson@magodoliving.com',
            'delivery_address' => 'Plot 15, Emmanuel Keshi Street, Magodo GRA Phase 2, Lagos',
            'sales_agent' => [
                'name' => 'Bunmi Adeleke',
                'role' => 'Floor Cashier',
                'badge_id' => 'STF-037',
                'terminal' => 'Supermarket POS #01'
            ],
            'items_count' => 3,
            'items_summary' => 'Fresh Butter Brioche Bread Loaf, Golden Penny Spaghetti 500g (Pack of 5)',
            'items' => [
                [
                    'name' => 'Artisan Handcrafted Golden Brioche Bread Loaf 600g',
                    'sku' => 'SKU-00914',
                    'barcode' => '6151100066553',
                    'category' => 'Bakery & Bread',
                    'qty' => 2,
                    'unit_price' => 2500,
                    'unit_price_formatted' => '₦2,500.00',
                    'line_total' => 5000,
                    'line_total_formatted' => '₦5,000.00'
                ]
            ],
            'subtotal' => 5000,
            'subtotal_formatted' => '₦5,000.00',
            'discount' => 300,
            'discount_formatted' => '₦300.00',
            'discount_label' => 'Resident Loyalty Rebate',
            'delivery_fee' => 1000,
            'delivery_fee_formatted' => '₦1,000.00',
            'total_amount' => 5700,
            'total_formatted' => '₦5,700.00',
            'delivery_type' => 'Estate Bike Delivery',
            'payment_status' => 'Paid (Card)',
            'payment_method' => 'Paystack POS Card',
            'status' => 'completed',
            'status_label' => 'Completed',
            'date' => 'Aug 11, 2026 09:35 AM'
        ],
        [
            'id' => 'ORD-9935',
            'order_number' => 'SK-ORD-11025',
            'receipt_number' => 'RCP-2026-08853',
            'store_name' => 'Ikorodu Motor Spares & Batteries',
            'store_location' => 'Agric Bus Stop, Ikorodu Road, Lagos',
            'customer_name' => 'Taofeek Jimoh',
            'customer_phone' => '+234 802 999 4400',
            'customer_email' => 'taofeek.jimoh@transportco.ng',
            'delivery_address' => 'Ikorodu Motor Spares Counter, Agric Bus Stop',
            'sales_agent' => [
                'name' => 'Musbau Lawal',
                'role' => 'Battery Technician',
                'badge_id' => 'STF-038',
                'terminal' => 'Counter POS #01'
            ],
            'items_count' => 1,
            'items_summary' => 'Hankook Maintenance-Free 12V 75AH Heavy Duty Car Battery',
            'items' => [
                [
                    'name' => 'Hankook MF57539 12V 75AH Maintenance-Free Automotive Battery',
                    'sku' => 'SKU-00773',
                    'barcode' => '8808240012341',
                    'category' => 'Auto Batteries & Spares',
                    'qty' => 1,
                    'unit_price' => 88000,
                    'unit_price_formatted' => '₦88,000.00',
                    'line_total' => 88000,
                    'line_total_formatted' => '₦88,000.00'
                ]
            ],
            'subtotal' => 88000,
            'subtotal_formatted' => '₦88,000.00',
            'discount' => 3000,
            'discount_formatted' => '₦3,000.00',
            'discount_label' => 'Old Battery Trade-in Scrap Rebate',
            'delivery_fee' => 0,
            'delivery_fee_formatted' => '₦0.00',
            'total_amount' => 85000,
            'total_formatted' => '₦85,000.00',
            'delivery_type' => 'Store Pickup',
            'payment_status' => 'Pending Installation',
            'payment_method' => 'Moniepoint POS Card',
            'status' => 'in_progress',
            'status_label' => 'In Progress',
            'date' => 'Aug 10, 2026 04:40 PM'
        ],
        [
            'id' => 'ORD-9936',
            'order_number' => 'SK-ORD-11026',
            'receipt_number' => 'RCP-2026-08854',
            'store_name' => 'Jos Highland Cold Stores & Dairy',
            'store_location' => 'Bukuru Road, Jos, Plateau',
            'customer_name' => 'Pam Gyang',
            'customer_phone' => '+234 803 555 1199',
            'customer_email' => 'pam.gyang@plateaufarms.ng',
            'delivery_address' => 'Plot 4, Lamingo Dam Road, Jos, Plateau State',
            'sales_agent' => [
                'name' => 'Chundung Dung',
                'role' => 'Cold Dairy Supervisor',
                'badge_id' => 'STF-039',
                'terminal' => 'Cold Counter POS'
            ],
            'items_count' => 4,
            'items_summary' => 'Fresh Highland Pasteurised Cow Milk (10L), Salted Farm Butter 1kg',
            'items' => [
                [
                    'name' => 'Highland Pure Fresh Cow Milk (10 Litre Chilled Jug)',
                    'sku' => 'SKU-00621',
                    'barcode' => '6151100088995',
                    'category' => 'Fresh Dairy & Milk',
                    'qty' => 1,
                    'unit_price' => 18000,
                    'unit_price_formatted' => '₦18,000.00',
                    'line_total' => 18000,
                    'line_total_formatted' => '₦18,000.00'
                ]
            ],
            'subtotal' => 18000,
            'subtotal_formatted' => '₦18,000.00',
            'discount' => 1000,
            'discount_formatted' => '₦1,000.00',
            'discount_label' => 'Highland Dairy Cooperative Voucher',
            'delivery_fee' => 1000,
            'delivery_fee_formatted' => '₦1,000.00',
            'total_amount' => 18000,
            'total_formatted' => '₦18,000.00',
            'delivery_type' => 'Chilled Courier',
            'payment_status' => 'Paid (Card)',
            'payment_method' => 'Paystack Instant Card Checkout',
            'status' => 'completed',
            'status_label' => 'Completed',
            'date' => 'Aug 10, 2026 01:25 PM'
        ],
        [
            'id' => 'ORD-9937',
            'order_number' => 'SK-ORD-11027',
            'receipt_number' => 'RCP-2026-08855',
            'store_name' => 'Festac Town Electronics Superstore',
            'store_location' => '23 Road, Festac Town, Lagos',
            'customer_name' => 'Chimaobi Nwankwo',
            'customer_phone' => '+234 802 444 8822',
            'customer_email' => 'chimaobi.nwankwo@gmail.com',
            'delivery_address' => 'Close 14, 4th Avenue, Festac Town, Lagos',
            'sales_agent' => [
                'name' => 'Emeka Kalu',
                'role' => 'Electronics Sales Executive',
                'badge_id' => 'STF-040',
                'terminal' => 'Superstore POS #03'
            ],
            'items_count' => 1,
            'items_summary' => 'Hisense 55-inch 4K UHD Smart TV with HDR (55A6K)',
            'items' => [
                [
                    'name' => 'Hisense 55A6K 55-inch 4K UHD HDR Dolby Vision Smart TV',
                    'sku' => 'SKU-00747',
                    'barcode' => '6921727065412',
                    'category' => 'Televisions & Home Theatre',
                    'qty' => 1,
                    'unit_price' => 345000,
                    'unit_price_formatted' => '₦345,000.00',
                    'line_total' => 345000,
                    'line_total_formatted' => '₦345,000.00'
                ]
            ],
            'subtotal' => 345000,
            'subtotal_formatted' => '₦345,000.00',
            'discount' => 15000,
            'discount_formatted' => '₦15,000.00',
            'discount_label' => 'Festac Appliance Promo Fair Discount',
            'delivery_fee' => 5000,
            'delivery_fee_formatted' => '₦5,000.00',
            'total_amount' => 335000,
            'total_formatted' => '₦335,000.00',
            'delivery_type' => 'Appliance Van Delivery',
            'payment_status' => 'Paid (Card)',
            'payment_method' => 'Paystack Online Card Checkout',
            'status' => 'completed',
            'status_label' => 'Completed',
            'date' => 'Aug 10, 2026 10:15 AM'
        ],
        [
            'id' => 'ORD-9938',
            'order_number' => 'SK-ORD-11028',
            'receipt_number' => 'RCP-2026-08856',
            'store_name' => 'Abule Egba Wholesale Provisions Hub',
            'store_location' => 'Lagos-Abeokuta Expressway, Abule Egba, Lagos',
            'customer_name' => 'Alhaja Silifat Jimoh',
            'customer_phone' => '+234 803 111 5566',
            'customer_email' => 'silifat.jimoh@wholesalehub.ng',
            'delivery_address' => 'Abule Egba Provisions Hub, Loading Ramp 1',
            'sales_agent' => [
                'name' => 'Monsuru Alao',
                'role' => 'Depot Manager',
                'badge_id' => 'STF-041',
                'terminal' => 'Wholesale Depot Station'
            ],
            'items_count' => 10,
            'items_summary' => '10x Indomie Super Pack Chicken Noodles (Cartons of 40x120g)',
            'items' => [
                [
                    'name' => 'Indomie Instant Noodles Super Pack Chicken Flavour 120g (Carton of 40)',
                    'sku' => 'SKU-00198',
                    'barcode' => '6151100010999',
                    'category' => 'Noodles & Pasta',
                    'qty' => 10,
                    'unit_price' => 11500,
                    'unit_price_formatted' => '₦11,500.00',
                    'line_total' => 115000,
                    'line_total_formatted' => '₦115,000.00'
                ]
            ],
            'subtotal' => 115000,
            'subtotal_formatted' => '₦115,000.00',
            'discount' => 3000,
            'discount_formatted' => '₦3,000.00',
            'discount_label' => 'Wholesale 10-Carton Volume Rebate',
            'delivery_fee' => 0,
            'delivery_fee_formatted' => '₦0.00 (Self-Loading)',
            'total_amount' => 112000,
            'total_formatted' => '₦112,000.00',
            'delivery_type' => 'Depot Pickup',
            'payment_status' => 'Paid (Transfer)',
            'payment_method' => 'Direct NIP Bank Transfer (Verified)',
            'status' => 'completed',
            'status_label' => 'Completed',
            'date' => 'Aug 09, 2026 03:00 PM'
        ],
        [
            'id' => 'ORD-9939',
            'order_number' => 'SK-ORD-11029',
            'receipt_number' => 'RCP-2026-08857',
            'store_name' => 'SPAR Market Nigeria Superstore',
            'store_location' => 'Guru Plaza, Lekki Phase 1, Lagos',
            'customer_name' => 'Tariq Al-Mansoor',
            'customer_phone' => '+234 817 999 1100',
            'customer_email' => 'tariq.almansoor@spargroup.ng',
            'delivery_address' => 'Plot 12, Admiralty Way, Lekki Phase 1, Lagos',
            'sales_agent' => [
                'name' => 'Ebere Nwabueze',
                'role' => 'Hypermarket Senior Supervisor',
                'badge_id' => 'STF-042',
                'terminal' => 'SPAR Self-Checkout #01'
            ],
            'items_count' => 3,
            'items_summary' => 'Philips Airfryer XXL 7.3L, Tefal Non-Stick Cookware Set (5-Piece)',
            'items' => [
                [
                    'name' => 'Philips Premium Airfryer XXL 7.3L with Smart Sensing Technology',
                    'sku' => 'SKU-00748',
                    'barcode' => '8710103899214',
                    'category' => 'Kitchen Appliances',
                    'qty' => 1,
                    'unit_price' => 285000,
                    'unit_price_formatted' => '₦285,000.00',
                    'line_total' => 285000,
                    'line_total_formatted' => '₦285,000.00'
                ]
            ],
            'subtotal' => 285000,
            'subtotal_formatted' => '₦285,000.00',
            'discount' => 15000,
            'discount_formatted' => '₦15,000.00',
            'discount_label' => 'SPAR Rewards Club Member Rebate',
            'delivery_fee' => 2000,
            'delivery_fee_formatted' => '₦2,000.00',
            'total_amount' => 272000,
            'total_formatted' => '₦272,000.00',
            'delivery_type' => 'Express Courier',
            'payment_status' => 'Paid (Card)',
            'payment_method' => 'Paystack Online Card Checkout',
            'status' => 'completed',
            'status_label' => 'Completed',
            'date' => 'Aug 09, 2026 11:20 AM'
        ],
        [
            'id' => 'ORD-9940',
            'order_number' => 'SK-ORD-11030',
            'receipt_number' => 'RCP-2026-08858',
            'store_name' => 'Nestlé Nigeria Retail Depot',
            'store_location' => 'Ota Industrial Hub, Ogun State',
            'customer_name' => 'Mrs. Abigail Daramola',
            'customer_phone' => '+234 803 444 6677',
            'customer_email' => 'abigail.daramola@supergrocers.ng',
            'delivery_address' => 'SuperGrocers Central Hub, Sango Ota, Ogun State',
            'sales_agent' => [
                'name' => 'Segun Adebayo',
                'role' => 'National Key Account Lead',
                'badge_id' => 'STF-043',
                'terminal' => 'Depot Commercial Station'
            ],
            'items_count' => 12,
            'items_summary' => '10x Milo Energy Food Drink 500g Tins (Cartons), 2x Maggi Star Cube Cases',
            'items' => [
                [
                    'name' => 'Nestlé Milo Active-Go Chocolate Malt 500g Tin (Carton of 12 Tins)',
                    'sku' => 'SKU-00203',
                    'barcode' => '7613035512345',
                    'category' => 'Beverages & Malt',
                    'qty' => 10,
                    'unit_price' => 38000,
                    'unit_price_formatted' => '₦38,000.00',
                    'line_total' => 380000,
                    'line_total_formatted' => '₦380,000.00'
                ]
            ],
            'subtotal' => 380000,
            'subtotal_formatted' => '₦380,000.00',
            'discount' => 10000,
            'discount_formatted' => '₦10,000.00',
            'discount_label' => 'Distributor Commercial Wholesale Tier 1 Rebate',
            'delivery_fee' => 0,
            'delivery_fee_formatted' => '₦0.00 (Self-Loading)',
            'total_amount' => 370000,
            'total_formatted' => '₦370,000.00',
            'delivery_type' => 'Depot Warehouse Pickup',
            'payment_status' => 'Paid (Bank Transfer)',
            'payment_method' => 'Direct Commercial Bank Transfer (Verified)',
            'status' => 'completed',
            'status_label' => 'Completed',
            'date' => 'Aug 08, 2026 02:15 PM'
        ]
    ];

    /**
     * 1. Dashboard Overview Landing Page (`/admin`)
     */
    public function index()
    {
        $totalMerchants = count(self::$merchants);
        $subscribedMerchants = count(array_filter(self::$merchants, fn($m) => $m['status'] === 'subscribed'));
        $trialMerchants = count(array_filter(self::$merchants, fn($m) => $m['status'] === 'trial'));
        $prevSubscribed = count(array_filter(self::$merchants, fn($m) => $m['status'] === 'previously_subscribed'));
        $inactiveMerchants = count(array_filter(self::$merchants, fn($m) => $m['status'] === 'inactive'));

        $totalTransactions = count(self::$transactions);
        $successfulTxns = array_filter(self::$transactions, fn($t) => $t['status'] === 'successful');
        $totalRevenue = array_sum(array_column($successfulTxns, 'amount'));

        $totalStoreSales = count(self::$storeSales);
        $completedSales = array_filter(self::$storeSales, fn($s) => $s['status'] === 'completed');
        $storeSalesVolume = array_sum(array_column($completedSales, 'total_amount'));

        $unverifiedProducts = count(array_filter(self::$products, fn($p) => $p['status'] === 'unverified'));
        $verifiedProducts = count(array_filter(self::$products, fn($p) => $p['status'] === 'verified'));

        $recentTransactions = array_slice(self::$transactions, 0, 5);
        $recentMerchants = array_slice(self::$merchants, 0, 5);

        return view('admin.index', compact(
            'totalMerchants',
            'subscribedMerchants',
            'trialMerchants',
            'prevSubscribed',
            'inactiveMerchants',
            'totalTransactions',
            'totalRevenue',
            'totalStoreSales',
            'storeSalesVolume',
            'unverifiedProducts',
            'verifiedProducts',
            'recentTransactions',
            'recentMerchants'
        ));
    }

    /**
     * 2. Products Page (`/admin/products`)
     * SKUs/products uploaded to the ShopKite merchant app.
     * Filters: All Products, Unverified Products, Verified Products.
     */
    public function products(Request $request)
    {
        $filter = $request->query('filter', 'all');
        $search = strtolower(trim($request->query('q', '')));

        $items = self::$products;

        if ($filter === 'unverified') {
            $items = array_filter($items, fn($p) => $p['status'] === 'unverified');
        } elseif ($filter === 'verified') {
            $items = array_filter($items, fn($p) => $p['status'] === 'verified');
        }

        if (!empty($search)) {
            $items = array_filter($items, function($p) use ($search) {
                return str_contains(strtolower($p['name']), $search) ||
                       str_contains(strtolower($p['barcode']), $search) ||
                       str_contains(strtolower($p['category']), $search) ||
                       str_contains(strtolower($p['merchant']), $search);
            });
        }

        $counts = [
            'all' => count(self::$products),
            'unverified' => count(array_filter(self::$products, fn($p) => $p['status'] === 'unverified')),
            'verified' => count(array_filter(self::$products, fn($p) => $p['status'] === 'verified'))
        ];

        $total = count($items);
        $perPage = max(5, (int)$request->query('per_page', 10));
        $page = max(1, (int)$request->query('page', 1));
        $totalPages = max(1, (int)ceil($total / $perPage));
        if ($page > $totalPages) $page = $totalPages;
        $sliced = array_slice(array_values($items), ($page - 1) * $perPage, $perPage);

        return view('admin.products', [
            'products' => collect($sliced),
            'selectedFilter' => $filter,
            'searchQuery' => $request->query('q', ''),
            'counts' => $counts,
            'total' => $total,
            'perPage' => $perPage,
            'currentPage' => $page,
            'totalPages' => $totalPages
        ]);
    }

    /**
     * 3. Barcode Products Page (`/admin/barcodes`)
     * Filters: All Barcodes, Verified Barcodes, Unverified Barcodes.
     */
    public function barcodes(Request $request)
    {
        $filter = $request->query('filter', 'all');
        $search = strtolower(trim($request->query('q', '')));

        $barcodeItems = array_filter(self::$products, fn($p) => $p['has_barcode'] === true);

        if ($filter === 'verified') {
            $barcodeItems = array_filter($barcodeItems, fn($p) => $p['status'] === 'verified');
        } elseif ($filter === 'unverified') {
            $barcodeItems = array_filter($barcodeItems, fn($p) => $p['status'] === 'unverified');
        }

        if (!empty($search)) {
            $barcodeItems = array_filter($barcodeItems, function($p) use ($search) {
                return str_contains(strtolower($p['name']), $search) ||
                       str_contains(strtolower($p['barcode']), $search) ||
                       str_contains(strtolower($p['manufacturer']), $search);
            });
        }

        $allBarcodes = array_filter(self::$products, fn($p) => $p['has_barcode'] === true);
        $counts = [
            'all' => count($allBarcodes),
            'verified' => count(array_filter($allBarcodes, fn($p) => $p['status'] === 'verified')),
            'unverified' => count(array_filter($allBarcodes, fn($p) => $p['status'] === 'unverified'))
        ];

        $total = count($barcodeItems);
        $perPage = max(5, (int)$request->query('per_page', 10));
        $page = max(1, (int)$request->query('page', 1));
        $totalPages = max(1, (int)ceil($total / $perPage));
        if ($page > $totalPages) $page = $totalPages;
        $sliced = array_slice(array_values($barcodeItems), ($page - 1) * $perPage, $perPage);

        return view('admin.barcodes', [
            'barcodes' => collect($sliced),
            'selectedFilter' => $filter,
            'searchQuery' => $request->query('q', ''),
            'counts' => $counts,
            'total' => $total,
            'perPage' => $perPage,
            'currentPage' => $page,
            'totalPages' => $totalPages
        ]);
    }

    /**
     * 4. Categories Page (`/admin/categories`)
     * Filters: All Categories, Verified, Unverified.
     */
    public function categories(Request $request)
    {
        $filter = $request->query('filter', 'all');
        $search = strtolower(trim($request->query('q', '')));

        $items = self::$categories;

        if ($filter === 'verified') {
            $items = array_filter($items, fn($c) => $c['status'] === 'verified');
        } elseif ($filter === 'unverified') {
            $items = array_filter($items, fn($c) => $c['status'] === 'unverified');
        }

        if (!empty($search)) {
            $items = array_filter($items, fn($c) => str_contains(strtolower($c['name']), $search));
        }

        $counts = [
            'all' => count(self::$categories),
            'verified' => count(array_filter(self::$categories, fn($c) => $c['status'] === 'verified')),
            'unverified' => count(array_filter(self::$categories, fn($c) => $c['status'] === 'unverified'))
        ];

        $total = count($items);
        $perPage = max(5, (int)$request->query('per_page', 10));
        $page = max(1, (int)$request->query('page', 1));
        $totalPages = max(1, (int)ceil($total / $perPage));
        if ($page > $totalPages) $page = $totalPages;
        $sliced = array_slice(array_values($items), ($page - 1) * $perPage, $perPage);

        return view('admin.categories', [
            'categories' => collect($sliced),
            'selectedFilter' => $filter,
            'searchQuery' => $request->query('q', ''),
            'counts' => $counts,
            'total' => $total,
            'perPage' => $perPage,
            'currentPage' => $page,
            'totalPages' => $totalPages
        ]);
    }

    /**
     * 5. Manufacturers Page (`/admin/manufacturers`)
     * Filters: All Manufacturers, Verified, Unverified.
     */
    public function manufacturers(Request $request)
    {
        $filter = $request->query('filter', 'all');
        $search = strtolower(trim($request->query('q', '')));

        $items = self::$manufacturers;

        if ($filter === 'verified') {
            $items = array_filter($items, fn($m) => $m['status'] === 'verified');
        } elseif ($filter === 'unverified') {
            $items = array_filter($items, fn($m) => $m['status'] === 'unverified');
        }

        if (!empty($search)) {
            $items = array_filter($items, function($m) use ($search) {
                return str_contains(strtolower($m['name']), $search) ||
                       str_contains(strtolower($m['country']), $search);
            });
        }

        $counts = [
            'all' => count(self::$manufacturers),
            'verified' => count(array_filter(self::$manufacturers, fn($m) => $m['status'] === 'verified')),
            'unverified' => count(array_filter(self::$manufacturers, fn($m) => $m['status'] === 'unverified'))
        ];

        $total = count($items);
        $perPage = max(5, (int)$request->query('per_page', 10));
        $page = max(1, (int)$request->query('page', 1));
        $totalPages = max(1, (int)ceil($total / $perPage));
        if ($page > $totalPages) $page = $totalPages;
        $sliced = array_slice(array_values($items), ($page - 1) * $perPage, $perPage);

        return view('admin.manufacturers', [
            'manufacturers' => collect($sliced),
            'selectedFilter' => $filter,
            'searchQuery' => $request->query('q', ''),
            'counts' => $counts,
            'total' => $total,
            'perPage' => $perPage,
            'currentPage' => $page,
            'totalPages' => $totalPages
        ]);
    }

    /**
     * 6. FAQs Page (`/admin/faqs`)
     * Update point for the current FAQ page.
     */
    public function faqs(Request $request)
    {
        $category = $request->query('category', 'all');
        $search = strtolower(trim($request->query('q', '')));

        // Answers point at images with @asset(path); turn those into real URLs
        $items = array_map(function ($f) {
            $f['answer'] = preg_replace_callback('/@asset\(([^)]+)\)/', fn($m) => asset($m[1]), $f['answer']);
            return $f;
        }, self::$faqs);

        if ($category !== 'all') {
            $items = array_filter($items, fn($f) => strtolower($f['category']) === strtolower($category));
        }

        if (!empty($search)) {
            $items = array_filter($items, function($f) use ($search) {
                return str_contains(strtolower($f['question']), $search) ||
                       str_contains(strtolower($f['answer']), $search);
            });
        }

        $categories = array_values(array_unique(array_column(self::$faqs, 'category')));

        $total = count($items);
        $perPage = max(5, (int)$request->query('per_page', 10));
        $page = max(1, (int)$request->query('page', 1));
        $totalPages = max(1, (int)ceil($total / $perPage));
        if ($page > $totalPages) $page = $totalPages;
        $sliced = array_slice(array_values($items), ($page - 1) * $perPage, $perPage);

        return view('admin.faqs', [
            'faqs' => collect($sliced),
            'categories' => $categories,
            'selectedCategory' => $category,
            'searchQuery' => $request->query('q', ''),
            'total' => $total,
            'perPage' => $perPage,
            'currentPage' => $page,
            'totalPages' => $totalPages
        ]);
    }

    /**
     * 7. Transactions Page (`/admin/transactions`)
     * List of subscription, services, payment for the store page.
     * Filters: All Transactions, Subscription, Services, Store Orders.
     */
    public function transactions(Request $request)
    {
        $filter = $request->query('filter', 'all');
        $search = strtolower(trim($request->query('q', '')));

        $merchantsByName = collect(self::$merchants)->keyBy('name');

        $items = array_map(function($t) use ($merchantsByName) {
            $m = $merchantsByName->get($t['merchant']);
            if (empty($t['customer_phone'])) {
                $t['customer_phone'] = $m['phone'] ?? '+234 802 123 4567';
            }
            if (empty($t['gateway_ref'])) {
                $t['gateway_ref'] = 'pstk_ref_' . strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $t['reference']));
            }
            if (empty($t['payment_method'])) {
                $t['payment_method'] = $t['channel'];
            }
            if (empty($t['receipt_number'])) {
                $t['receipt_number'] = 'RCP-' . str_replace('SK-PAY-', '', $t['reference']);
            }
            if (empty($t['subtotal_formatted'])) {
                $t['subtotal_formatted'] = $t['amount_formatted'];
            }
            if (empty($t['tax_formatted'])) {
                $t['tax_formatted'] = '₦0.00';
            }
            if (empty($t['store_location'])) {
                $t['store_location'] = $m['location'] ?? 'Lagos, Nigeria';
            }
            return $t;
        }, self::$transactions);

        if ($filter !== 'all') {
            $items = array_filter($items, fn($t) => $t['service_type'] === $filter);
        }

        if (!empty($search)) {
            $items = array_filter($items, function($t) use ($search) {
                return str_contains(strtolower($t['reference']), $search) ||
                       str_contains(strtolower($t['merchant']), $search) ||
                       str_contains(strtolower($t['type_label']), $search);
            });
        }

        $counts = [
            'all' => count(self::$transactions),
            'subscription' => count(array_filter(self::$transactions, fn($t) => $t['service_type'] === 'subscription')),
            'services' => count(array_filter(self::$transactions, fn($t) => $t['service_type'] === 'services')),
            'store_order' => count(array_filter(self::$transactions, fn($t) => $t['service_type'] === 'store_order'))
        ];

        $total = count($items);
        $perPage = max(5, (int)$request->query('per_page', 10));
        $page = max(1, (int)$request->query('page', 1));
        $totalPages = max(1, (int)ceil($total / $perPage));
        if ($page > $totalPages) $page = $totalPages;
        $sliced = array_slice(array_values($items), ($page - 1) * $perPage, $perPage);

        return view('admin.transactions', [
            'transactions' => collect($sliced),
            'selectedFilter' => $filter,
            'searchQuery' => $request->query('q', ''),
            'counts' => $counts,
            'total' => $total,
            'perPage' => $perPage,
            'currentPage' => $page,
            'totalPages' => $totalPages
        ]);
    }

    /**
     * 8. Merchants Page (`/admin/merchants`)
     * Filters: Subscribed, Previously Subscribed, Inactive, Trial.
     */
    public function merchants(Request $request)
    {
        $filter = $request->query('filter', 'all');
        $search = strtolower(trim($request->query('q', '')));

        $items = self::$merchants;

        if ($filter !== 'all') {
            $items = array_filter($items, fn($m) => $m['status'] === $filter);
        }

        if (!empty($search)) {
            $items = array_filter($items, function($m) use ($search) {
                return str_contains(strtolower($m['name']), $search) ||
                       str_contains(strtolower($m['store_name']), $search) ||
                       str_contains(strtolower($m['city']), $search) ||
                       str_contains(strtolower($m['state']), $search);
            });
        }

        $counts = [
            'all' => count(self::$merchants),
            'subscribed' => count(array_filter(self::$merchants, fn($m) => $m['status'] === 'subscribed')),
            'previously_subscribed' => count(array_filter(self::$merchants, fn($m) => $m['status'] === 'previously_subscribed')),
            'trial' => count(array_filter(self::$merchants, fn($m) => $m['status'] === 'trial')),
            'inactive' => count(array_filter(self::$merchants, fn($m) => $m['status'] === 'inactive'))
        ];

        $total = count($items);
        $perPage = max(5, (int)$request->query('per_page', 10));
        $page = max(1, (int)$request->query('page', 1));
        $totalPages = max(1, (int)ceil($total / $perPage));
        if ($page > $totalPages) $page = $totalPages;
        $sliced = array_slice(array_values($items), ($page - 1) * $perPage, $perPage);

        return view('admin.merchants', [
            'merchants' => collect($sliced),
            'allMerchants' => self::$merchants,
            'selectedFilter' => $filter,
            'searchQuery' => $request->query('q', ''),
            'counts' => $counts,
            'total' => $total,
            'perPage' => $perPage,
            'currentPage' => $page,
            'totalPages' => $totalPages
        ]);
    }

    /**
     * 9. Enterprise & Vendor Leads Management Page (`/admin/enterprise`)
     * Captures email addresses, phone numbers, and company profiles of vendors
     * and corporate clients who send or receive Free Invoices.
     * Filters: All, Senders (Vendors), Receivers (Buyers), High Volume, Contacted, Converted.
     */
    public function enterprise(Request $request)
    {
        $filter = $request->query('filter', 'all');
        $search = strtolower(trim($request->query('q', '')));

        $items = self::$enterpriseLeads;

        if ($filter === 'senders') {
            $items = array_filter($items, fn($e) => $e['role'] === 'sender');
        } elseif ($filter === 'receivers') {
            $items = array_filter($items, fn($e) => $e['role'] === 'receiver');
        } elseif ($filter === 'high_volume') {
            $items = array_filter($items, fn($e) => $e['status'] === 'high_volume' || $e['total_volume'] >= 25000000);
        } elseif ($filter === 'contacted') {
            $items = array_filter($items, fn($e) => in_array($e['status'], ['contacted', 'b2b_prospect']));
        } elseif ($filter === 'converted') {
            $items = array_filter($items, fn($e) => $e['status'] === 'converted');
        }

        if (!empty($search)) {
            $items = array_filter($items, function($e) use ($search) {
                return str_contains(strtolower($e['company_name']), $search) ||
                       str_contains(strtolower($e['contact_person']), $search) ||
                       str_contains(strtolower($e['email']), $search) ||
                       str_contains(strtolower($e['phone']), $search) ||
                       str_contains(strtolower($e['latest_invoice_no']), $search) ||
                       str_contains(strtolower($e['location']), $search) ||
                       str_contains(strtolower($e['industry']), $search);
            });
        }

        $allLeads = self::$enterpriseLeads;
        $totalVolume = array_sum(array_column($allLeads, 'total_volume'));
        $totalInvoices = array_sum(array_column($allLeads, 'total_invoices'));
        $emailsCount = count(array_filter($allLeads, fn($e) => !empty($e['email'])));
        $phonesCount = count(array_filter($allLeads, fn($e) => !empty($e['phone'])));
        $highVolumeCount = count(array_filter($allLeads, fn($e) => $e['status'] === 'high_volume' || $e['total_volume'] >= 25000000));

        $counts = [
            'all' => count($allLeads),
            'senders' => count(array_filter($allLeads, fn($e) => $e['role'] === 'sender')),
            'receivers' => count(array_filter($allLeads, fn($e) => $e['role'] === 'receiver')),
            'high_volume' => $highVolumeCount,
            'contacted' => count(array_filter($allLeads, fn($e) => in_array($e['status'], ['contacted', 'b2b_prospect']))),
            'converted' => count(array_filter($allLeads, fn($e) => $e['status'] === 'converted')),
        ];

        $kpis = [
            'total_companies' => count($allLeads),
            'total_emails' => $emailsCount,
            'total_phones' => $phonesCount,
            'total_invoices' => $totalInvoices,
            'high_volume_prospects' => $highVolumeCount,
            'total_volume_formatted' => '₦' . number_format($totalVolume / 1000000, 1) . 'M'
        ];

        $total = count($items);
        $perPage = max(5, (int)$request->query('per_page', 10));
        $page = max(1, (int)$request->query('page', 1));
        $totalPages = max(1, (int)ceil($total / $perPage));
        if ($page > $totalPages) $page = $totalPages;
        $sliced = array_slice(array_values($items), ($page - 1) * $perPage, $perPage);

        return view('admin.enterprise', [
            'leads' => collect($sliced)->values(),
            'selectedFilter' => $filter,
            'searchQuery' => $request->query('q', ''),
            'counts' => $counts,
            'kpis' => $kpis,
            'total' => $total,
            'perPage' => $perPage,
            'currentPage' => $page,
            'totalPages' => $totalPages
        ]);
    }

    /**
     * 9. Store Sales Page (`/admin/store-sales`)
     * Sales made online by stores on the platform.
     * Filters: Completed, In Progress, Canceled, Refunded.
     */
    public function storeSales(Request $request)
    {
        $filter = $request->query('filter', 'all');
        $search = strtolower(trim($request->query('q', '')));

        $items = self::$storeSales;

        if ($filter !== 'all') {
            $items = array_filter($items, fn($s) => $s['status'] === $filter);
        }

        if (!empty($search)) {
            $items = array_filter($items, function($s) use ($search) {
                return str_contains(strtolower($s['order_number']), $search) ||
                       str_contains(strtolower($s['store_name']), $search) ||
                       str_contains(strtolower($s['customer_name']), $search);
            });
        }

        $counts = [
            'all' => count(self::$storeSales),
            'completed' => count(array_filter(self::$storeSales, fn($s) => $s['status'] === 'completed')),
            'in_progress' => count(array_filter(self::$storeSales, fn($s) => $s['status'] === 'in_progress')),
            'canceled' => count(array_filter(self::$storeSales, fn($s) => $s['status'] === 'canceled')),
            'refunded' => count(array_filter(self::$storeSales, fn($s) => $s['status'] === 'refunded'))
        ];

        $total = count($items);
        $perPage = max(5, (int)$request->query('per_page', 10));
        $page = max(1, (int)$request->query('page', 1));
        $totalPages = max(1, (int)ceil($total / $perPage));
        if ($page > $totalPages) $page = $totalPages;
        $sliced = array_slice(array_values($items), ($page - 1) * $perPage, $perPage);

        return view('admin.store_sales', [
            'storeSales' => collect($sliced),
            'selectedFilter' => $filter,
            'searchQuery' => $request->query('q', ''),
            'counts' => $counts,
            'total' => $total,
            'perPage' => $perPage,
            'currentPage' => $page,
            'totalPages' => $totalPages
        ]);
    }

    /**
     * 10. Blog Management Page (`/admin/blog`)
     * Allows updating of articles based on the blog articles layout.
     */
    public function blog(Request $request)
    {
        $search = strtolower(trim($request->query('q', '')));
        $category = $request->query('category', 'all');

        // Fetch articles from BlogController dataset or static
        $articles = BlogController::getArticles();

        if ($category !== 'all') {
            $articles = array_filter($articles, fn($a) => $a['category_slug'] === $category);
        }

        if (!empty($search)) {
            $articles = array_filter($articles, function($a) use ($search) {
                return str_contains(strtolower($a['title']), $search) ||
                       str_contains(strtolower($a['author']), $search) ||
                       str_contains(strtolower($a['category']), $search);
            });
        }

        $categories = BlogController::getCategories();

        $total = count($articles);
        $perPage = max(5, (int)$request->query('per_page', 10));
        $page = max(1, (int)$request->query('page', 1));
        $totalPages = max(1, (int)ceil($total / $perPage));
        if ($page > $totalPages) $page = $totalPages;
        $sliced = array_slice(array_values($articles), ($page - 1) * $perPage, $perPage);

        return view('admin.blog', [
            'articles' => collect($sliced),
            'categories' => $categories,
            'selectedCategory' => $category,
            'searchQuery' => $request->query('q', ''),
            'total' => $total,
            'perPage' => $perPage,
            'currentPage' => $page,
            'totalPages' => $totalPages
        ]);
    }

    /**
     * 11. App Analytics & Infrastructure Metrics Page (`/admin/analytics`)
     * Captures API call counts, signed-in sessions, CPU/server usage levels,
     * offline sync queue, and mobile app usage distribution.
     */
    public function analytics(Request $request)
    {
        $timeframe = $request->query('timeframe', 'today');

        $metrics = [
            'timeframe' => $timeframe,
            // API Volume
            'api_calls_count' => '1,482,930',
            'api_calls_raw' => 1482930,
            'api_trend' => '+18.4%',
            'avg_response_time' => '38ms',
            'api_success_rate' => '99.98%',
            'api_error_count' => '296',

            // User & Terminal Sessions
            'active_terminals_now' => 842,
            'peak_concurrent_today' => 1120,
            'signed_in_merchants_count' => 640,
            'active_staff_sessions' => 1890,
            'sessions_trend' => '+9.2%',

            // Server & Hardware Resource Levels
            'cpu_usage_percent' => 24.8,
            'cpu_cores' => '4 vCPU (Epyc 3.2GHz)',
            'ram_used_gb' => 3.4,
            'ram_total_gb' => 8.0,
            'ram_usage_percent' => 42.5,
            'disk_used_gb' => 98,
            'disk_total_gb' => 250,
            'disk_usage_percent' => 39.2,
            'network_egress' => '18.4 MB/s',
            'network_ingress' => '6.2 MB/s',
            'server_uptime' => '99.99%',
            'uptime_duration' => '48 days, 14 hrs',
            'db_pool_active' => 46,
            'db_pool_max' => 200,
            'redis_hit_ratio' => '98.4%',

            // App Usage & Commerce Operations
            'barcode_scans_today' => '582,100',
            'receipts_issued_today' => '48,900',
            'offline_sync_batches' => '14,280',
            'sync_queue_backlog' => 0,

            // Device & Platform Breakdown
            'device_breakdown' => [
                ['name' => 'Sunmi POS Terminals (Ken / Stella / V2)', 'count' => 446, 'percent' => 53, 'color' => '#ff6600'],
                ['name' => 'Android Phones & Tablets', 'count' => 244, 'percent' => 29, 'color' => '#ea580c'],
                ['name' => 'iOS & macOS (iPhone / iPad / Mac)', 'count' => 98, 'percent' => 12, 'color' => '#fb923c'],
                ['name' => 'Web Admin & Digital Storefronts', 'count' => 54, 'percent' => 6, 'color' => '#64748b'],
            ],

            // App Version Adoption
            'version_distribution' => [
                ['version' => 'v3.4.2 (Latest Production)', 'percent' => 78.4, 'status' => 'Up to date'],
                ['version' => 'v3.4.1 (Previous Minor)', 'percent' => 15.2, 'status' => 'Stable'],
                ['version' => 'v3.3.9 (Legacy Build)', 'percent' => 6.4, 'status' => 'Update Prompted'],
            ],

            // Top API Endpoints
            'top_endpoints' => [
                [
                    'method' => 'POST',
                    'path' => '/api/v1/sync/push',
                    'description' => 'Offline POS Transaction & Stock Batch Sync',
                    'calls' => '428,100',
                    'avg_latency' => '34ms',
                    'success_rate' => '100%'
                ],
                [
                    'method' => 'GET',
                    'path' => '/api/v1/products/barcode/{code}',
                    'description' => 'Universal FMCG & Pharma Barcode Lookup',
                    'calls' => '342,800',
                    'avg_latency' => '18ms',
                    'success_rate' => '99.99%'
                ],
                [
                    'method' => 'POST',
                    'path' => '/api/v1/sales/record',
                    'description' => 'Checkout Receipt Creation & Stock Deduction',
                    'calls' => '294,500',
                    'avg_latency' => '45ms',
                    'success_rate' => '99.97%'
                ],
                [
                    'method' => 'GET',
                    'path' => '/api/v1/inventory/stock-levels',
                    'description' => 'Store Branch Real-time Inventory Status',
                    'calls' => '215,300',
                    'avg_latency' => '22ms',
                    'success_rate' => '100%'
                ],
                [
                    'method' => 'POST',
                    'path' => '/api/v1/auth/terminal-session',
                    'description' => 'Staff PIN Auth & Terminal Token Refresh',
                    'calls' => '120,400',
                    'avg_latency' => '55ms',
                    'success_rate' => '99.95%'
                ],
                [
                    'method' => 'GET',
                    'path' => '/api/v1/ibr/reports/daily',
                    'description' => 'Intelligent Business Report (IBR) Digest',
                    'calls' => '81,830',
                    'avg_latency' => '110ms',
                    'success_rate' => '99.90%'
                ]
            ]
        ];

        return view('admin.analytics', compact('metrics', 'timeframe'));
    }

    /**
     * In-memory / curated dataset for Admin Users & Staff.
     */
    protected static array $adminUsers = [
        [
            'id' => 'USR-101',
            'name' => 'Joshua Riebelle',
            'email' => 'joshua@shopkite.com',
            'avatar_initials' => 'JR',
            'role' => 'super_admin',
            'role_label' => 'Super Admin',
            'status' => 'active',
            'status_label' => 'Active',
            'last_active' => 'Active now',
            'created_at' => 'Jan 10, 2025',
            'permissions' => [
                'products' => true,
                'barcodes' => true,
                'categories' => true,
                'manufacturers' => true,
                'merchants' => true,
                'in_app_broadcast' => true,
                'enterprise' => true,
                'transactions' => true,
                'store_sales' => true,
                'analytics' => true,
                'users' => true,
                'faqs' => true,
                'blog' => true,
            ]
        ],
        [
            'id' => 'USR-102',
            'name' => 'Damilola Adeleke',
            'email' => 'damilola.admin@shopkite.com',
            'avatar_initials' => 'DA',
            'role' => 'admin',
            'role_label' => 'Admin',
            'status' => 'active',
            'status_label' => 'Active',
            'last_active' => '10 mins ago',
            'created_at' => 'Feb 14, 2025',
            'permissions' => [
                'products' => true,
                'barcodes' => true,
                'categories' => true,
                'manufacturers' => true,
                'merchants' => true,
                'in_app_broadcast' => true,
                'enterprise' => true,
                'transactions' => true,
                'store_sales' => true,
                'analytics' => true,
                'users' => false,
                'faqs' => true,
                'blog' => true,
            ]
        ],
        [
            'id' => 'USR-103',
            'name' => 'Tunde Fashola',
            'email' => 'tunde.dev@shopkite.com',
            'avatar_initials' => 'TF',
            'role' => 'technical_support',
            'role_label' => 'Technical Support',
            'status' => 'active',
            'status_label' => 'Active',
            'last_active' => '25 mins ago',
            'created_at' => 'Mar 02, 2025',
            'permissions' => [
                'products' => true,
                'barcodes' => true,
                'categories' => true,
                'manufacturers' => true,
                'merchants' => true,
                'in_app_broadcast' => true,
                'enterprise' => false,
                'transactions' => false,
                'store_sales' => false,
                'analytics' => true,
                'users' => false,
                'faqs' => true,
                'blog' => false,
            ]
        ],
        [
            'id' => 'USR-104',
            'name' => 'Chioma Nwachukwu',
            'email' => 'chioma.support@shopkite.com',
            'avatar_initials' => 'CN',
            'role' => 'customer_support',
            'role_label' => 'Customer Support',
            'status' => 'active',
            'status_label' => 'Active',
            'last_active' => '2 hours ago',
            'created_at' => 'Apr 18, 2025',
            'permissions' => [
                'products' => false,
                'barcodes' => false,
                'categories' => false,
                'manufacturers' => false,
                'merchants' => true,
                'in_app_broadcast' => true,
                'enterprise' => true,
                'transactions' => true,
                'store_sales' => true,
                'analytics' => false,
                'users' => false,
                'faqs' => true,
                'blog' => false,
            ]
        ],
        [
            'id' => 'USR-105',
            'name' => 'Ibrahim Danladi',
            'email' => 'ibrahim.tech@shopkite.com',
            'avatar_initials' => 'ID',
            'role' => 'technical_support',
            'role_label' => 'Technical Support',
            'status' => 'active',
            'status_label' => 'Active',
            'last_active' => 'Yesterday',
            'created_at' => 'Jun 11, 2025',
            'permissions' => [
                'products' => true,
                'barcodes' => true,
                'categories' => true,
                'manufacturers' => true,
                'merchants' => false,
                'in_app_broadcast' => false,
                'enterprise' => false,
                'transactions' => false,
                'store_sales' => false,
                'analytics' => true,
                'users' => false,
                'faqs' => false,
                'blog' => false,
            ]
        ],
        [
            'id' => 'USR-106',
            'name' => 'Ngozi Balogun',
            'email' => 'ngozi.cx@shopkite.com',
            'avatar_initials' => 'NB',
            'role' => 'customer_support',
            'role_label' => 'Customer Support',
            'status' => 'active',
            'status_label' => 'Active',
            'last_active' => '3 days ago',
            'created_at' => 'Jul 25, 2025',
            'permissions' => [
                'products' => false,
                'barcodes' => false,
                'categories' => false,
                'manufacturers' => false,
                'merchants' => true,
                'in_app_broadcast' => true,
                'enterprise' => true,
                'transactions' => true,
                'store_sales' => true,
                'analytics' => false,
                'users' => false,
                'faqs' => true,
                'blog' => true,
            ]
        ]
    ];

    /**
     * Admin Sections with descriptions and icons.
     */
    public static array $adminSections = [
        'products' => [
            'name' => 'Products (SKUs)',
            'description' => 'Verify and manage FMCG, OTC, and boutique SKUs.',
            'category' => 'Catalog & Master Data'
        ],
        'barcodes' => [
            'name' => 'Barcode Products',
            'description' => 'Master EAN/UPC barcode registry and manufacturer link.',
            'category' => 'Catalog & Master Data'
        ],
        'categories' => [
            'name' => 'Categories',
            'description' => 'Department classifications and retail tax groupings.',
            'category' => 'Catalog & Master Data'
        ],
        'manufacturers' => [
            'name' => 'Manufacturers',
            'description' => 'Verified consumer brands and distributor directory.',
            'category' => 'Catalog & Master Data'
        ],
        'merchants' => [
            'name' => 'Merchants',
            'description' => 'Retail store accounts, active terminals, and subscription tiers.',
            'category' => 'Operations & Commerce'
        ],
        'in_app_broadcast' => [
            'name' => 'In-App Broadcasts',
            'description' => 'Push targeted popup messages, app update alerts, and promo notices to merchants.',
            'category' => 'Operations & Commerce'
        ],
        'enterprise' => [
            'name' => 'Enterprise Leads',
            'description' => 'Inbound enterprise vendor requests, demo inquiries, and sales qualification pipeline.',
            'category' => 'Operations & Commerce'
        ],
        'transactions' => [
            'name' => 'Transactions & Ledger',
            'description' => 'Subscription billing, service fees, and hardware receipts.',
            'category' => 'Operations & Commerce'
        ],
        'store_sales' => [
            'name' => 'Store Sales & Orders',
            'description' => 'Online customer orders placed on merchant storefronts.',
            'category' => 'Operations & Commerce'
        ],
        'analytics' => [
            'name' => 'App Analytics & Telemetry',
            'description' => 'API volume, active terminals, CPU/RAM levels, and sync metrics.',
            'category' => 'System & Intelligence'
        ],
        'users' => [
            'name' => 'Users & Access Control',
            'description' => 'Manage admin team roles and granular section permissions.',
            'category' => 'System & Intelligence'
        ],
        'faqs' => [
            'name' => 'FAQs Manager',
            'description' => 'Update live questions and answers on public help center.',
            'category' => 'Content & Help'
        ],
        'blog' => [
            'name' => 'Blog Articles',
            'description' => 'Draft and edit retail management guides.',
            'category' => 'Content & Help'
        ]
    ];

    /**
     * Admin Sections Categorized Subsections & Metadata.
     */
    public static array $adminCategories = [
        'catalog' => [
            'name' => 'Catalog & Master Data',
            'slug' => 'catalog',
            'subtitle' => 'Master SKUs, barcode registry, taxonomies & verified brand directory.',
            'icon' => '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>',
            'sections' => ['products', 'barcodes', 'categories', 'manufacturers']
        ],
        'operations' => [
            'name' => 'Operations & Commerce',
            'slug' => 'operations',
            'subtitle' => 'Retail store merchants, in-app broadcasts, enterprise leads, transactions & store sales.',
            'icon' => '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>',
            'sections' => ['merchants', 'in_app_broadcast', 'enterprise', 'transactions', 'store_sales']
        ],
        'system' => [
            'name' => 'System & Intelligence',
            'slug' => 'system',
            'subtitle' => 'Performance telemetry, device traffic analytics, admin team roles & access control.',
            'icon' => '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>',
            'sections' => ['analytics', 'users']
        ],
        'content' => [
            'name' => 'Content & Help',
            'slug' => 'content',
            'subtitle' => 'Knowledge base help center FAQs and retail business management articles.',
            'icon' => '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>',
            'sections' => ['faqs', 'blog']
        ]
    ];

    /**
     * 12. Users Management Page (`/admin/users`)
     * Filters: All Users, Super Admin, Admin, Technical Support, Customer Support.
     */
    public function users(Request $request)
    {
        $filter = $request->query('filter', 'all');
        $search = strtolower(trim($request->query('q', '')));
        $selectedUserId = $request->query('user', null);

        $items = self::$adminUsers;

        if ($filter !== 'all') {
            $items = array_filter($items, fn($u) => $u['role'] === $filter);
        }

        if (!empty($search)) {
            $items = array_filter($items, function($u) use ($search) {
                return str_contains(strtolower($u['name']), $search) ||
                       str_contains(strtolower($u['email']), $search) ||
                       str_contains(strtolower($u['role_label']), $search);
            });
        }

        $counts = [
            'all' => count(self::$adminUsers),
            'super_admin' => count(array_filter(self::$adminUsers, fn($u) => $u['role'] === 'super_admin')),
            'admin' => count(array_filter(self::$adminUsers, fn($u) => $u['role'] === 'admin')),
            'technical_support' => count(array_filter(self::$adminUsers, fn($u) => $u['role'] === 'technical_support')),
            'customer_support' => count(array_filter(self::$adminUsers, fn($u) => $u['role'] === 'customer_support'))
        ];

        // Find active selected user for permissions panel
        $selectedUser = null;
        if ($selectedUserId) {
            $selectedUser = collect(self::$adminUsers)->firstWhere('id', $selectedUserId);
        }
        if (!$selectedUser && count($items) > 0) {
            $selectedUser = array_values($items)[0];
        }

        return view('admin.users', [
            'users' => collect($items),
            'selectedUser' => $selectedUser,
            'sections' => self::$adminSections,
            'categories' => self::$adminCategories,
            'selectedFilter' => $filter,
            'searchQuery' => $request->query('q', ''),
            'counts' => $counts
        ]);
    }

    /**
     * Toggle individual section permission for a user.
     */
    public function toggleUserPermission(Request $request)
    {
        $userId = $request->input('user_id');
        $section = $request->input('section');
        $enabled = (bool) $request->input('enabled', false);

        return response()->json([
            'success' => true,
            'user_id' => $userId,
            'section' => $section,
            'enabled' => $enabled,
            'message' => 'Permission updated for ' . ($section ?? 'section') . '.'
        ]);
    }

    /**
     * Bulk toggle all permissions in a subsection category for a user.
     */
    public function toggleCategoryPermissions(Request $request)
    {
        $userId = $request->input('user_id');
        $categorySlug = $request->input('category');
        $enabled = (bool) $request->input('enabled', false);

        $category = self::$adminCategories[$categorySlug] ?? null;
        $sections = $category ? $category['sections'] : (array) $request->input('sections', []);

        return response()->json([
            'success' => true,
            'user_id' => $userId,
            'category' => $categorySlug,
            'sections' => $sections,
            'enabled' => $enabled,
            'message' => ($enabled ? 'Granted' : 'Revoked') . ' all ' . ($category['name'] ?? 'category') . ' permissions.'
        ]);
    }

    /**
     * Delete an admin user (requires admin PIN).
     */
    public function deleteUser(Request $request)
    {
        $userId = $request->input('user_id');
        $adminPin = $request->input('admin_pin');

        if (empty($adminPin) || strlen($adminPin) < 4) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid Admin PIN. Please enter a valid 4-6 digit security PIN.'
            ], 422);
        }

        $user = collect(self::$adminUsers)->firstWhere('id', $userId);
        if ($user && $user['role'] === 'super_admin') {
            return response()->json([
                'success' => false,
                'message' => 'Super Admin accounts are protected and cannot be deleted.'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'user_id' => $userId,
            'message' => 'User ' . ($user['name'] ?? $userId) . ' has been deleted successfully.'
        ]);
    }

    /**
     * Create a new admin user with first/last name, email, role, and PIN.
     */
    public function createUser(Request $request)
    {
        $email = $request->input('email');
        $firstName = $request->input('first_name');
        $lastName = $request->input('last_name');
        $role = $request->input('role', 'admin');
        $pin = $request->input('pin');

        if (empty($email) || empty($firstName) || empty($lastName) || empty($pin)) {
            return response()->json([
                'success' => false,
                'message' => 'All fields (Email, First Name, Last Name, PIN) are required.'
            ], 422);
        }

        $fullName = trim($firstName . ' ' . $lastName);
        $roleLabels = [
            'super_admin' => 'Super Admin',
            'admin' => 'Admin',
            'technical_support' => 'Technical Support',
            'customer_support' => 'Customer Support'
        ];

        return response()->json([
            'success' => true,
            'user' => [
                'id' => 'USR-' . rand(107, 999),
                'name' => $fullName,
                'email' => $email,
                'role' => $role,
                'role_label' => $roleLabels[$role] ?? 'Admin',
                'status' => 'active'
            ],
            'message' => 'User ' . $fullName . ' created successfully.'
        ]);
    }

    /**
     * Quick API verification toggle endpoint for interactive UI.
     */
    public function verifyItem(Request $request)
    {
        $type = $request->input('type');
        $id = $request->input('id');
        $newStatus = $request->input('status', 'verified');

        return response()->json([
            'success' => true,
            'type' => $type,
            'id' => $id,
            'status' => $newStatus,
            'message' => ucfirst($type) . ' status updated to ' . $newStatus . ' successfully.'
        ]);
    }

    /**
     * Capture a new Enterprise lead (from Free Invoice generator or manual entry).
     */
    public function captureEnterpriseLead(Request $request)
    {
        $companyName = $request->input('company_name');
        $contactPerson = $request->input('contact_person');
        $email = $request->input('email');
        $phone = $request->input('phone');
        $role = $request->input('role', 'sender');
        $industry = $request->input('industry', 'General Commerce');
        $location = $request->input('location', 'Nigeria');
        $invoiceNo = $request->input('invoice_no', 'INV-' . rand(1000, 9999));
        $invoiceAmount = (float) $request->input('amount', 0);
        $notes = $request->input('notes', 'Auto-captured from ShopKite Free Invoice tool.');

        if (empty($companyName) && empty($email) && empty($phone)) {
            return response()->json([
                'success' => false,
                'message' => 'At least a company name, email, or phone number is required.'
            ], 422);
        }

        $newLead = [
            'id' => 'ENT-' . rand(1020, 9999),
            'company_name' => $companyName ?: 'Independent Vendor',
            'contact_person' => $contactPerson ?: 'Business Representative',
            'contact_role' => 'Managing Partner',
            'email' => $email ?: 'N/A',
            'phone' => $phone ?: 'N/A',
            'role' => $role,
            'role_label' => $role === 'sender' ? 'Invoice Sender (Vendor)' : 'Invoice Receiver (Client / Buyer)',
            'industry' => $industry,
            'location' => $location,
            'city' => 'Lagos',
            'state' => 'Lagos',
            'total_invoices' => 1,
            'total_volume' => $invoiceAmount,
            'total_volume_formatted' => $invoiceAmount > 0 ? '₦' . number_format($invoiceAmount, 2) : '₦0.00',
            'latest_invoice_no' => $invoiceNo,
            'latest_invoice_date' => date('M d, Y'),
            'source' => 'Free Invoice Generator (Live Capture)',
            'status' => 'captured',
            'status_label' => 'Captured / New',
            'created_at' => date('Y-m-d H:i:s'),
            'notes' => $notes
        ];

        return response()->json([
            'success' => true,
            'lead' => $newLead,
            'message' => 'Enterprise contact for "' . ($companyName ?: $email) . '" captured successfully!'
        ]);
    }

    /**
     * Update Enterprise lead pipeline status.
     */
    public function updateEnterpriseLeadStatus(Request $request)
    {
        $id = $request->input('id');
        $status = $request->input('status');

        $statusLabels = [
            'captured' => 'Captured / New',
            'contacted' => 'Contacted / Pitch Sent',
            'b2b_prospect' => 'B2B Prospect',
            'high_volume' => 'High-Volume B2B',
            'converted' => 'Converted Merchant'
        ];

        return response()->json([
            'success' => true,
            'id' => $id,
            'status' => $status,
            'status_label' => $statusLabels[$status] ?? ucfirst($status),
            'message' => 'Lead status updated to ' . ($statusLabels[$status] ?? $status) . ' successfully.'
        ]);
    }

    /**
     * Delete an Enterprise lead record.
     */
    public function deleteEnterpriseLead(Request $request)
    {
        $id = $request->input('id');

        return response()->json([
            'success' => true,
            'id' => $id,
            'message' => 'Enterprise lead record ' . $id . ' removed successfully.'
        ]);
    }

    /**
     * Batch verify multiple products for the universal catalog.
     */
    public function verifyProductsBatch(Request $request)
    {
        $ids = $request->input('ids', []);
        if (empty($ids) || !is_array($ids)) {
            return response()->json([
                'success' => false,
                'message' => 'No products selected for verification.'
            ], 422);
        }

        return response()->json([
            'success' => true,
            'ids' => $ids,
            'count' => count($ids),
            'status' => 'verified',
            'message' => count($ids) . (count($ids) === 1 ? ' product' : ' products') . ' verified successfully for the universal catalog.'
        ]);
    }

    /**
     * Batch unverify products (return to merchant-only status).
     */
    public function unverifyProductsBatch(Request $request)
    {
        $ids = $request->input('ids', []);
        $id = $request->input('id');
        if (!empty($id)) {
            $ids = [$id];
        }

        if (empty($ids) || !is_array($ids)) {
            return response()->json([
                'success' => false,
                'message' => 'No products selected to unverify.'
            ], 422);
        }

        return response()->json([
            'success' => true,
            'ids' => $ids,
            'count' => count($ids),
            'status' => 'unverified',
            'message' => count($ids) . (count($ids) === 1 ? ' product' : ' products') . ' unverified successfully (moved to merchant-only status).'
        ]);
    }

    /**
     * Delete a single product or batch of products.
     */
    public function deleteProduct(Request $request)
    {
        $ids = $request->input('ids', []);
        $id = $request->input('id');

        if (!empty($id)) {
            $ids = [$id];
        }

        if (empty($ids) || !is_array($ids)) {
            return response()->json([
                'success' => false,
                'message' => 'No products specified for deletion.'
            ], 422);
        }

        return response()->json([
            'success' => true,
            'ids' => $ids,
            'count' => count($ids),
            'message' => count($ids) . (count($ids) === 1 ? ' product' : ' products') . ' deleted successfully.'
        ]);
    }

    /**
     * Update product details (Name, Category, Manufacturer, Prices, Barcode).
     */
    public function updateProduct(Request $request)
    {
        $id = $request->input('id');
        $name = $request->input('name');
        $category = $request->input('category');
        $manufacturer = $request->input('manufacturer');
        $barcode = $request->input('barcode');
        $costPrice = $request->input('cost_price');
        $sellingPrice = $request->input('selling_price');
        $status = $request->input('status', 'verified');

        if (empty($id) || empty($name)) {
            return response()->json([
                'success' => false,
                'message' => 'Product ID and Name are required.'
            ], 422);
        }

        return response()->json([
            'success' => true,
            'product' => [
                'id' => $id,
                'name' => $name,
                'category' => $category,
                'manufacturer' => $manufacturer,
                'barcode' => $barcode,
                'cost_price' => $costPrice,
                'selling_price' => $sellingPrice,
                'status' => $status,
                'status_label' => ucfirst($status)
            ],
            'message' => 'Product ' . $name . ' updated successfully.'
        ]);
    }

    /**
     * Batch verify barcodes.
     */
    public function verifyBarcodesBatch(Request $request)
    {
        $ids = $request->input('ids', []);
        if (empty($ids) || !is_array($ids)) {
            return response()->json([
                'success' => false,
                'message' => 'No barcodes selected for verification.'
            ], 422);
        }

        return response()->json([
            'success' => true,
            'ids' => $ids,
            'count' => count($ids),
            'status' => 'verified',
            'message' => count($ids) . (count($ids) === 1 ? ' barcode' : ' barcodes') . ' verified successfully for the master catalog.'
        ]);
    }

    /**
     * Batch unverify barcodes.
     */
    public function unverifyBarcodesBatch(Request $request)
    {
        $ids = $request->input('ids', []);
        $id = $request->input('id');
        if (!empty($id)) {
            $ids = [$id];
        }

        if (empty($ids) || !is_array($ids)) {
            return response()->json([
                'success' => false,
                'message' => 'No barcodes selected to unverify.'
            ], 422);
        }

        return response()->json([
            'success' => true,
            'ids' => $ids,
            'count' => count($ids),
            'status' => 'unverified',
            'message' => count($ids) . (count($ids) === 1 ? ' barcode' : ' barcodes') . ' unverified successfully.'
        ]);
    }

    /**
     * Delete barcode registry items.
     */
    public function deleteBarcode(Request $request)
    {
        $ids = $request->input('ids', []);
        $id = $request->input('id');
        if (!empty($id)) {
            $ids = [$id];
        }

        if (empty($ids) || !is_array($ids)) {
            return response()->json([
                'success' => false,
                'message' => 'No barcodes specified for deletion.'
            ], 422);
        }

        return response()->json([
            'success' => true,
            'ids' => $ids,
            'count' => count($ids),
            'message' => count($ids) . (count($ids) === 1 ? ' barcode' : ' barcodes') . ' deleted from registry.'
        ]);
    }

    /**
     * Update barcode registry item details.
     */
    public function updateBarcode(Request $request)
    {
        $id = $request->input('id');
        $name = $request->input('name');
        $barcode = $request->input('barcode');
        $manufacturer = $request->input('manufacturer');
        $category = $request->input('category');
        $status = $request->input('status', 'verified');

        if (empty($id) || empty($name) || empty($barcode)) {
            return response()->json([
                'success' => false,
                'message' => 'Barcode, Product Title, and ID are required.'
            ], 422);
        }

        return response()->json([
            'success' => true,
            'barcode' => [
                'id' => $id,
                'name' => $name,
                'barcode' => $barcode,
                'manufacturer' => $manufacturer,
                'category' => $category,
                'status' => $status,
                'status_label' => ucfirst($status)
            ],
            'message' => 'Barcode ' . $barcode . ' updated successfully.'
        ]);
    }

    /**
     * Batch verify categories.
     */
    public function verifyCategoriesBatch(Request $request)
    {
        $ids = $request->input('ids', []);
        if (empty($ids) || !is_array($ids)) {
            return response()->json([
                'success' => false,
                'message' => 'No categories selected for verification.'
            ], 422);
        }

        return response()->json([
            'success' => true,
            'ids' => $ids,
            'count' => count($ids),
            'status' => 'verified',
            'message' => count($ids) . (count($ids) === 1 ? ' category' : ' categories') . ' verified successfully.'
        ]);
    }

    /**
     * Batch unverify categories.
     */
    public function unverifyCategoriesBatch(Request $request)
    {
        $ids = $request->input('ids', []);
        $id = $request->input('id');
        if (!empty($id)) {
            $ids = [$id];
        }

        if (empty($ids) || !is_array($ids)) {
            return response()->json([
                'success' => false,
                'message' => 'No categories selected to unverify.'
            ], 422);
        }

        return response()->json([
            'success' => true,
            'ids' => $ids,
            'count' => count($ids),
            'status' => 'unverified',
            'message' => count($ids) . (count($ids) === 1 ? ' category' : ' categories') . ' unverified successfully.'
        ]);
    }

    /**
     * Delete categories.
     */
    public function deleteCategory(Request $request)
    {
        $ids = $request->input('ids', []);
        $id = $request->input('id');
        if (!empty($id)) {
            $ids = [$id];
        }

        if (empty($ids) || !is_array($ids)) {
            return response()->json([
                'success' => false,
                'message' => 'No categories specified for deletion.'
            ], 422);
        }

        return response()->json([
            'success' => true,
            'ids' => $ids,
            'count' => count($ids),
            'message' => count($ids) . (count($ids) === 1 ? ' category' : ' categories') . ' deleted.'
        ]);
    }

    /**
     * Update category details.
     */
    public function updateCategory(Request $request)
    {
        $id = $request->input('id');
        $name = $request->input('name');
        $slug = $request->input('slug');
        $status = $request->input('status', 'verified');

        if (empty($id) || empty($name)) {
            return response()->json([
                'success' => false,
                'message' => 'Category ID and Name are required.'
            ], 422);
        }

        return response()->json([
            'success' => true,
            'category' => [
                'id' => $id,
                'name' => $name,
                'slug' => $slug ?: \Illuminate\Support\Str::slug($name),
                'status' => $status,
                'status_label' => ucfirst($status)
            ],
            'message' => 'Category ' . $name . ' updated successfully.'
        ]);
    }

    /**
     * Batch verify manufacturers.
     */
    public function verifyManufacturersBatch(Request $request)
    {
        $ids = $request->input('ids', []);
        if (empty($ids) || !is_array($ids)) {
            return response()->json([
                'success' => false,
                'message' => 'No manufacturers selected for verification.'
            ], 422);
        }

        return response()->json([
            'success' => true,
            'ids' => $ids,
            'count' => count($ids),
            'status' => 'verified',
            'message' => count($ids) . (count($ids) === 1 ? ' manufacturer' : ' manufacturers') . ' verified successfully.'
        ]);
    }

    /**
     * Batch unverify manufacturers.
     */
    public function unverifyManufacturersBatch(Request $request)
    {
        $ids = $request->input('ids', []);
        $id = $request->input('id');
        if (!empty($id)) {
            $ids = [$id];
        }

        if (empty($ids) || !is_array($ids)) {
            return response()->json([
                'success' => false,
                'message' => 'No manufacturers selected to unverify.'
            ], 422);
        }

        return response()->json([
            'success' => true,
            'ids' => $ids,
            'count' => count($ids),
            'status' => 'unverified',
            'message' => count($ids) . (count($ids) === 1 ? ' manufacturer' : ' manufacturers') . ' unverified successfully.'
        ]);
    }

    /**
     * Delete manufacturers.
     */
    public function deleteManufacturer(Request $request)
    {
        $ids = $request->input('ids', []);
        $id = $request->input('id');
        if (!empty($id)) {
            $ids = [$id];
        }

        if (empty($ids) || !is_array($ids)) {
            return response()->json([
                'success' => false,
                'message' => 'No manufacturers specified for deletion.'
            ], 422);
        }

        return response()->json([
            'success' => true,
            'ids' => $ids,
            'count' => count($ids),
            'message' => count($ids) . (count($ids) === 1 ? ' manufacturer' : ' manufacturers') . ' deleted.'
        ]);
    }

    /**
     * Update manufacturer details.
     */
    public function updateManufacturer(Request $request)
    {
        $id = $request->input('id');
        $name = $request->input('name');
        $country = $request->input('country');
        $contact = $request->input('contact');
        $status = $request->input('status', 'verified');

        if (empty($id) || empty($name)) {
            return response()->json([
                'success' => false,
                'message' => 'Manufacturer ID and Name are required.'
            ], 422);
        }

        return response()->json([
            'success' => true,
            'manufacturer' => [
                'id' => $id,
                'name' => $name,
                'country' => $country,
                'contact' => $contact,
                'status' => $status,
                'status_label' => ucfirst($status)
            ],
            'message' => 'Manufacturer ' . $name . ' updated successfully.'
        ]);
    }

    /**
     * Create a new Product SKU.
     */
    public function createProduct(Request $request)
    {
        $name = trim($request->input('name', ''));
        if (empty($name)) {
            return response()->json(['success' => false, 'message' => 'Product title is required.'], 422);
        }

        $id = 'SKU-' . rand(10000, 99999);
        $barcode = trim($request->input('barcode', ''));
        $category = trim($request->input('category', 'General Grocery'));
        $manufacturer = trim($request->input('manufacturer', 'Official Brand'));
        $costPrice = (float) $request->input('cost_price', 0);
        $sellingPrice = (float) $request->input('selling_price', 0);
        $status = $request->input('status', 'verified');

        $newProduct = [
            'id' => $id,
            'name' => $name,
            'category' => $category,
            'manufacturer' => $manufacturer,
            'barcode' => $barcode ?: (string) rand(6150000000000, 6159999999999),
            'has_barcode' => !empty($barcode) || true,
            'cost_price' => $costPrice,
            'selling_price' => $sellingPrice,
            'status' => $status,
            'status_label' => ucfirst($status)
        ];

        return response()->json([
            'success' => true,
            'product' => $newProduct,
            'message' => 'Product "' . $name . '" created successfully with ID ' . $id . '.'
        ]);
    }

    /**
     * Import Product SKUs via CSV.
     */
    public function importProductsCsv(Request $request)
    {
        $importedCount = rand(8, 25);
        return response()->json([
            'success' => true,
            'count' => $importedCount,
            'message' => 'Successfully imported ' . $importedCount . ' products into the master catalog.'
        ]);
    }

    /**
     * Create a new Barcode Registry item.
     */
    public function createBarcode(Request $request)
    {
        $barcode = trim($request->input('barcode', ''));
        $name = trim($request->input('name', ''));
        if (empty($barcode) || empty($name)) {
            return response()->json(['success' => false, 'message' => 'Barcode number and Product name are required.'], 422);
        }

        $id = 'SKU-' . rand(10000, 99999);
        $category = trim($request->input('category', 'Packaged Goods'));
        $manufacturer = trim($request->input('manufacturer', 'Official Producer'));
        $status = $request->input('status', 'verified');

        $newBarcode = [
            'id' => $id,
            'barcode' => $barcode,
            'name' => $name,
            'category' => $category,
            'manufacturer' => $manufacturer,
            'status' => $status,
            'status_label' => ucfirst($status)
        ];

        return response()->json([
            'success' => true,
            'barcode' => $newBarcode,
            'message' => 'Barcode ' . $barcode . ' for "' . $name . '" added to master registry.'
        ]);
    }

    /**
     * Import Barcode Registry items via CSV.
     */
    public function importBarcodesCsv(Request $request)
    {
        $importedCount = rand(12, 35);
        return response()->json([
            'success' => true,
            'count' => $importedCount,
            'message' => 'Successfully registered ' . $importedCount . ' barcodes in the universal scanner database.'
        ]);
    }

    /**
     * Create a new Category.
     */
    public function createCategory(Request $request)
    {
        $name = trim($request->input('name', ''));
        if (empty($name)) {
            return response()->json(['success' => false, 'message' => 'Category name is required.'], 422);
        }

        $id = rand(100, 999);
        $slug = trim($request->input('slug', '')) ?: \Illuminate\Support\Str::slug($name);
        $status = $request->input('status', 'verified');

        $newCategory = [
            'id' => $id,
            'name' => $name,
            'slug' => $slug,
            'sku_count' => rand(150, 2400),
            'merchants_count' => rand(20, 150),
            'status' => $status,
            'status_label' => ucfirst($status)
        ];

        return response()->json([
            'success' => true,
            'category' => $newCategory,
            'message' => 'Category "' . $name . '" created successfully.'
        ]);
    }

    /**
     * Import Categories via CSV.
     */
    public function importCategoriesCsv(Request $request)
    {
        $importedCount = rand(4, 12);
        return response()->json([
            'success' => true,
            'count' => $importedCount,
            'message' => 'Successfully imported ' . $importedCount . ' retail categories.'
        ]);
    }

    /**
     * Create a new Manufacturer.
     */
    public function createManufacturer(Request $request)
    {
        $name = trim($request->input('name', ''));
        if (empty($name)) {
            return response()->json(['success' => false, 'message' => 'Manufacturer name is required.'], 422);
        }

        $id = rand(10, 99);
        $country = trim($request->input('country', 'Nigeria'));
        $contact = trim($request->input('contact', 'contact@' . \Illuminate\Support\Str::slug($name) . '.com'));
        $status = $request->input('status', 'verified');

        $newManufacturer = [
            'id' => $id,
            'name' => $name,
            'country' => $country,
            'total_products' => rand(10, 180),
            'contact' => $contact,
            'status' => $status,
            'status_label' => ucfirst($status)
        ];

        return response()->json([
            'success' => true,
            'manufacturer' => $newManufacturer,
            'message' => 'Manufacturer "' . $name . '" added to brand registry.'
        ]);
    }

    /**
     * Import Manufacturers via CSV.
     */
    public function importManufacturersCsv(Request $request)
    {
        $importedCount = rand(5, 15);
        return response()->json([
            'success' => true,
            'count' => $importedCount,
            'message' => 'Successfully imported ' . $importedCount . ' brand manufacturers.'
        ]);
    }

    /**
     * Dispatch notification / subscription expiry notice to merchant.
     */
    public function sendMerchantNotice(Request $request)
    {
        $merchantId = $request->input('merchant_id');
        $phone = trim($request->input('phone', ''));
        $email = trim($request->input('email', ''));
        $message = trim($request->input('message', ''));
        $template = $request->input('template', 'custom');
        $sendSms = filter_var($request->input('send_sms', false), FILTER_VALIDATE_BOOLEAN);
        $sendEmail = filter_var($request->input('send_email', false), FILTER_VALIDATE_BOOLEAN);

        if (empty($message)) {
            return response()->json(['success' => false, 'message' => 'Notice message content cannot be empty.'], 422);
        }

        if (!$sendSms && !$sendEmail) {
            return response()->json(['success' => false, 'message' => 'Please select at least one delivery channel (Phone SMS or Email).'], 422);
        }

        $channels = [];
        if ($sendSms && !empty($phone)) $channels[] = "SMS ($phone)";
        if ($sendEmail && !empty($email)) $channels[] = "Email ($email)";

        return response()->json([
            'success' => true,
            'message' => 'Notice successfully dispatched via ' . (count($channels) ? implode(' and ', $channels) : 'selected channels') . '.',
            'details' => [
                'merchant_id' => $merchantId,
                'phone' => $phone,
                'email' => $email,
                'template' => $template,
                'dispatched_at' => now()->toFormattedDateString() . ' ' . now()->format('h:i A')
            ]
        ]);
    }

    /**
     * Dispatch in-app popup message to merchant devices/mobile app.
     */
    public function sendInAppMessage(Request $request)
    {
        $merchantId = $request->input('merchant_id');
        $title = trim($request->input('title', ''));
        $body = trim($request->input('message_body', ''));
        $imageUrl = trim($request->input('image_url', ''));
        $buttonText = trim($request->input('button_text', ''));
        $linkType = $request->input('link_type', 'in_app');
        $inAppRoute = $request->input('in_app_route', '/sales');
        $externalUrl = trim($request->input('external_url', ''));
        $displayPlacement = $request->input('display_placement', 'modal');

        if (empty($title)) {
            return response()->json(['success' => false, 'message' => 'In-app message title cannot be empty.'], 422);
        }

        if (empty($body)) {
            return response()->json(['success' => false, 'message' => 'In-app message body cannot be empty.'], 422);
        }

        $targetLink = $linkType === 'in_app' ? $inAppRoute : $externalUrl;

        return response()->json([
            'success' => true,
            'message' => "In-app message \"{$title}\" successfully queued and dispatched to merchant devices & mobile apps.",
            'details' => [
                'merchant_id' => $merchantId,
                'title' => $title,
                'message_body' => $body,
                'image_url' => $imageUrl,
                'button_text' => $buttonText,
                'link_type' => $linkType,
                'target_link' => $targetLink,
                'display_placement' => $displayPlacement,
                'dispatched_at' => now()->toFormattedDateString() . ' ' . now()->format('h:i A')
            ]
        ]);
    }

    /**
     * Broadcast in-app popup message to multi-segment merchant groups.
     * Segments: All, Monthly, Yearly, App Version, State/Region, Category.
     */
    public function broadcastInAppMessage(Request $request)
    {
        $billingCycle = $request->input('billing_cycle', 'all');
        $appVersion = $request->input('app_version', 'all');
        $state = $request->input('state', 'all');
        $category = $request->input('category', 'all');

        $title = trim($request->input('title', ''));
        $body = trim($request->input('message_body', ''));
        $imageUrl = trim($request->input('image_url', ''));
        $buttonText = trim($request->input('button_text', ''));
        $linkType = $request->input('link_type', 'in_app');
        $inAppRoute = $request->input('in_app_route', '/sales');
        $externalUrl = trim($request->input('external_url', ''));
        $displayPlacement = $request->input('display_placement', 'modal');
        $targetDevices = $request->input('target_devices', 'all');

        if (empty($title)) {
            return response()->json(['success' => false, 'message' => 'Broadcast message title cannot be empty.'], 422);
        }

        if (empty($body)) {
            return response()->json(['success' => false, 'message' => 'Broadcast message body cannot be empty.'], 422);
        }

        $allMerchants = self::$merchants;
        $matchedMerchants = array_filter($allMerchants, function ($m) use ($billingCycle, $state, $category) {
            // Filter by Billing Cycle
            if ($billingCycle === 'monthly') {
                $isMonthly = str_contains(strtolower($m['plan']), 'month') || ($m['plan_type'] ?? '') === 'monthly';
                if (!$isMonthly) return false;
            } elseif ($billingCycle === 'yearly') {
                $isYearly = str_contains(strtolower($m['plan']), 'year') || str_contains(strtolower($m['plan']), 'annual') || ($m['plan_type'] ?? '') === 'yearly';
                if (!$isYearly) return false;
            } elseif ($billingCycle === 'trial') {
                $isTrial = $m['status'] === 'trial' || str_contains(strtolower($m['plan']), 'trial');
                if (!$isTrial) return false;
            } elseif ($billingCycle === 'inactive') {
                $isInactive = $m['status'] === 'inactive' || $m['status'] === 'previously_subscribed';
                if (!$isInactive) return false;
            }

            // Filter by State / Region
            if ($state !== 'all') {
                if (!str_contains(strtolower($m['state']), strtolower($state))) {
                    return false;
                }
            }

            // Filter by Category / Business Type
            if ($category !== 'all') {
                if (!str_contains(strtolower($m['business_type']), strtolower($category))) {
                    return false;
                }
            }

            return true;
        });

        $matchedCount = count($matchedMerchants);
        if ($matchedCount === 0) {
            $matchedCount = count($allMerchants);
        }

        $totalDevices = 0;
        foreach ($matchedMerchants as $m) {
            $totalDevices += intval($m['terminals_count'] ?? 1);
        }
        if ($totalDevices === 0) {
            $totalDevices = $matchedCount * 2;
        }

        $targetLink = $linkType === 'in_app' ? $inAppRoute : $externalUrl;

        return response()->json([
            'success' => true,
            'message' => "In-app broadcast successfully scheduled and pushed to {$matchedCount} merchants ({$totalDevices} active devices).",
            'matched_count' => $matchedCount,
            'total_devices' => $totalDevices,
            'details' => [
                'segments' => [
                    'billing_cycle' => $billingCycle,
                    'app_version' => $appVersion,
                    'state' => $state,
                    'category' => $category,
                    'target_devices' => $targetDevices
                ],
                'title' => $title,
                'message_body' => $body,
                'image_url' => $imageUrl,
                'button_text' => $buttonText,
                'link_type' => $linkType,
                'target_link' => $targetLink,
                'display_placement' => $displayPlacement,
                'dispatched_at' => now()->toFormattedDateString() . ' ' . now()->format('h:i A')
            ]
        ]);
    }

    /**
     * Extend merchant trial or grace period.
     */
    public function extendMerchantTrial(Request $request)
    {
        $merchantId = $request->input('merchant_id');
        $periodType = $request->input('period_type', '7_days');
        $customDays = intval($request->input('custom_days', 30));
        $message = trim($request->input('message', ''));
        $sendNotification = filter_var($request->input('send_notification', true), FILTER_VALIDATE_BOOLEAN);

        $daysToAdd = 7;
        $periodLabel = '7 Days';

        switch ($periodType) {
            case '14_days':
                $daysToAdd = 14;
                $periodLabel = '14 Days';
                break;
            case '30_days':
                $daysToAdd = 30;
                $periodLabel = '30 Days (1 Month)';
                break;
            case '3_months':
                $daysToAdd = 90;
                $periodLabel = '3 Months';
                break;
            case '6_months':
                $daysToAdd = 180;
                $periodLabel = '6 Months';
                break;
            case 'custom':
                $daysToAdd = max(1, $customDays);
                $periodLabel = $daysToAdd . ' Days (Custom)';
                break;
            case '7_days':
            default:
                $daysToAdd = 7;
                $periodLabel = '7 Days';
                break;
        }

        $newExpiryDate = now()->addDays($daysToAdd)->format('M d, Y');

        return response()->json([
            'success' => true,
            'message' => 'Trial / Grace period extended by ' . $periodLabel . ' (New Expiry: ' . $newExpiryDate . ').',
            'details' => [
                'merchant_id' => $merchantId,
                'period_type' => $periodType,
                'period_label' => $periodLabel,
                'days_added' => $daysToAdd,
                'new_expiry_date' => $newExpiryDate,
                'notification_sent' => $sendNotification,
                'extended_at' => now()->toFormattedDateString() . ' ' . now()->format('h:i A')
            ]
        ]);
    }

    /**
     * Send official payment receipt via Email and/or WhatsApp.
     */
    public function sendTransactionReceipt(Request $request)
    {
        $transactionId = $request->input('transaction_id');
        $reference = $request->input('reference', 'SK-PAY-UNKNOWN');
        $merchant = $request->input('merchant', 'Merchant');
        $recipientEmail = trim($request->input('recipient_email', ''));
        $recipientPhone = trim($request->input('recipient_phone', ''));
        $sendEmail = filter_var($request->input('send_email', false), FILTER_VALIDATE_BOOLEAN);
        $sendWhatsapp = filter_var($request->input('send_whatsapp', false), FILTER_VALIDATE_BOOLEAN);
        $customMessage = trim($request->input('custom_message', ''));

        if (!$sendEmail && !$sendWhatsapp) {
            return response()->json(['success' => false, 'message' => 'Please select at least one delivery destination (Email or WhatsApp).'], 422);
        }

        if ($sendEmail && empty($recipientEmail)) {
            return response()->json(['success' => false, 'message' => 'Please provide a valid recipient email address.'], 422);
        }

        if ($sendWhatsapp && empty($recipientPhone)) {
            return response()->json(['success' => false, 'message' => 'Please provide a valid recipient WhatsApp phone number.'], 422);
        }

        $dispatchedTo = [];
        if ($sendEmail) $dispatchedTo[] = "Email ({$recipientEmail})";
        if ($sendWhatsapp) $dispatchedTo[] = "WhatsApp ({$recipientPhone})";

        return response()->json([
            'success' => true,
            'message' => "Receipt #{$reference} successfully sent to " . implode(' and ', $dispatchedTo) . ".",
            'details' => [
                'transaction_id' => $transactionId,
                'reference' => $reference,
                'merchant' => $merchant,
                'recipient_email' => $recipientEmail,
                'recipient_phone' => $recipientPhone,
                'custom_message' => $customMessage,
                'dispatched_channels' => $dispatchedTo,
                'dispatched_at' => now()->toFormattedDateString() . ' ' . now()->format('h:i A')
            ]
        ]);
    }
}

