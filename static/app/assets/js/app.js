var base_path = '';
var template_dir = base_path+"templates/app/pages/";
var template_script_dir = base_path+"static/app/assets/js/ng-pages/";
var static_dir = "static/app/assets/";
var app = angular.module("heeshab",["ngRoute","ngSanitize"]);


/// url key for find location / keyword like /home and page is html file for which is content of this page
var urls = {
    home:{"url":"/","page":"home","controllers":["home","data-table","payroll-home","document-flow"]},
    test:{"url":"/test","page":"test"},
    home2:{"url":"/home","page":"home","controllers":["home","data-table","payroll-home","document-flow"]},
    home3:{"url":"/index","page":"home","controllers":["home","data-table","payroll-home","document-flow"]},
    customer_support:{"url":"/customer-support","page":"customer-support","controllers":['customer-support','customer-home']},
    customer_bulk_push_pull:{"url":"/customer-bulk-push-pull","page":"customer-bulk-push-pull","controllers":["customer-bulk-push-pull","data-table"]},
    payroll_coverage:{"url":"/payroll-coverage","page":"payroll-coverage","controllers":["payroll-coverage","data-table"]},
    system_notification_settings:{"url":"/system-notification-settings","page":"system-notification-settings"},
    payroll_notification_settings:{"url":"/payroll-notification-settings","page":"payroll-notification-settings"},
    logout:{"url":"/logout","page":"logout"},
    not_found:{"url":"/404","page":"404"},
    offline:{"url":"/offline","page":"offline"},
    undefined_branch:{"url":"/branch-error","page":"branch-error"},
    login:{"url":"/login","page":"login"},
    initiate:{"url":"/initiate","page":"initiate"},
    support:{"url":"/support","page":"customer-home"},
    import_items:{"url":"/import-items","page":"import-items"},
    import_admins:{"url":"/import-admins","page":"import-admins"},
    import_roaster_duty_plan:{"url":"/import-roster-duty-plans","page":"import-roaster-duty-plans"},
    import_opening_stock:{"url":"/import-opening-stock","page":"import-opening-stock"},
    import_customers:{"url":"/import-customers","page":"import-customers"},
    import_vendors:{"url":"/import-vendors","page":"import-vendors"},
    import_bank_cash:{"url":"/import-bank-cash","page":"import-bank-cash"},
    import_chart_of_accounts:{"url":"/import-chart-of-accounts","page":"import-chart-of-accounts"},
    import_new_db_schema:{"url":"/import-new-db-schema","page":"import-new-db-schema"},
    pwa_configuration:{"url":"/pwa-configuration","page":"pwa-configuration"},
    add_controller:{"url":"/add-controller/:controller_type/:reference_id?","page":"add-controller"},
    profile:{"url":"/profile/:member_id","page":"profile"},
    recognition_slip:{"url":"/recognition-slip/:member_id","page":"recognition-slip"},
    edit_profile:{"url":"/edit-profile/:user_id","page":"edit-profile"},
    login_info_helper:{"url":"/login-info-helper","page":"login-info-helper"},
    controllers:{"url":"/handlers/:controller_type?/:reference_id?/:institute_id?","page":"handlers"},
    add_item:{"url":"/add-item","page":"add-item"},
    sale_representative_location:{"url":"/sale-representative-location","page":"sale-representative-location"},
    admin_location:{"url":"/admin-location","page":"admin-location"},
    admin_location_history:{"url":"/admin-location-history","page":"admin-location-history"},
    user_location_activity:{"url":"/user-location-activity","page":"user-location-activity"},
    location_tracking:{"url":"/location-tracking/:type?","page":"location-tracking","controllers":['location-tracking','sale-representative-location','admin-location','user-location-activity','admin-location-history','sale-representative-location-history']},

    item:{"url":"/item/:item_id","page":"item"},
    edit_item:{"url":"/edit-item/:item_id","page":"edit-item"},
    add_service:{"url":"/add-service","page":"add-service"},
    service:{"url":"/service/:id","page":"service"},
    edit_service:{"url":"/edit-service/:id","page":"edit-service"},
    settings:{"url":"/settings","page":"settings"},
    items:{"url":"/items","page":"data-table"},

    vendors:{"url":"/vendors","page":"data-table"},
    customers:{"url":"/customers","page":"data-table"},
    distributors:{"url":"/distributors","page":"data-table"},
    companies:{"url":"/companies","page":"data-table"},
    transports:{"url":"/transports","page":"data-table"},
    bank_cashes:{"url":"/bank-cashes","page":"data-table"},
    branch_items:{"url":"/branch-items","page":"data-table"},
    manufacture_templates:{"url":"/manufacture-templates","page":"data-table"},
    ware_house_items:{"url":"/warehouse-items/:ware_house_id?","page":"data-table"},
    recognition_slips:{"url":"/recognition-slips","page":"data-table"},
    special_items:{"url":"/special-items","page":"data-table"},
    branch_bank_cashes:{"url":"/branch-bank-cashes","page":"data-table"},
    appointments:{"url":"/appointments","page":"data-table"},
    contact_requests:{"url":"/contact-requests","page":"data-table"},
    dynamic_report_templates:{"url":"/dynamic-report-templates","page":"data-table"},
    bank_reconciliations:{"url":"/payment-reconciliations","page":"data-table"},
    courier_reconciliations:{"url":"/courier-reconciliation/:status?","page":"courier-reconciliation","controllers":["courier-reconciliation","data-table"]},
    mobile_bank_reconciliations:{"url":"/mobile-bank-reconciliations","page":"data-table"},
    business_categories:{"url":"/business-categories","page":"data-table"},
    accounts_maps:{"url":"/accounts-maps","page":"data-table"},
    accounts_categories:{"url":"/accounts-categories","page":"data-table"},
    dynamic_page_manager:{"url":"/dynamic-page-manager","page":"data-table"},
    blog_manager:{"url":"/blog-manager","page":"data-table"},
    video_manager:{"url":"/video-manager","page":"data-table"},
    services:{"url":"/services","page":"data-table"},
    item_sets:{"url":"/item-sets","page":"data-table"},
    pay_structure_templates:{"url":"/pay-structure-templates","page":"data-table"},
    shipments:{"url":"/shipments","page":"data-table"},
    lc_shipments:{"url":"/lc-shipments","page":"data-table"},
    sms_logs:{"url":"/sms-logs","page":"sms-logs"},
    batch_maker:{"url":"/batch-maker","page":"data-table"},
    document_action_reminder:{"url":"/document-action-reminder","page":"document-action-reminder"},
    forgot_password:{"url":"/forgot-password","page":"forgot-password"},
    construction_mode:{"url":"/construction-mode","page":"construction-mode"},
    account_source:{"url":"/account-source/:id?","page":"account-source"},
    document_source:{"url":"/document-source","page":"document-source"},
    mapping:{"url":"/mapping/:id?","page":"mapping"},
    invoice:{"url":"/invoice/:document_sub_type?/:document_id?/:public_view?/:from_main_db?/:with_delete?","page":"document"},
    bill:{"url":"/bill/:document_sub_type?/:document_id?/:public_view?/:from_main_db?","page":"document"},
    receipt:{"url":"/receipt/:document_sub_type?/:document_id?/:public_view?/:from_main_db?","page":"document"},
    transfer:{"url":"/transfer/:document_sub_type?/:document_id?/:public_view?/:from_main_db?","page":"document"},
    payroll:{"url":"/payroll/:document_sub_type?/:document_id?/:public_view?/:from_main_db?","page":"document"},
    sms:{"url":"/sms/:document_sub_type?/:document_id?/:public_view?/:from_main_db?","page":"document"},
    manufacture:{"url":"/manufacture/:document_sub_type?/:document_id?/:public_view?/:from_main_db?","page":"document"},
    requisition:{"url":"/requisition/:document_sub_type?/:document_id?/:public_view?/:from_main_db?/:with_delete?","page":"document"},
    add_vendor:{"url":"/add-vendor","page":"add-customer-vendor"},
    add_customer:{"url":"/add-customer","page":"add-customer-vendor"},
    add_distributor:{"url":"/add-distributor","page":"add-distributor"},
    add_company:{"url":"/add-company/:referral_token?","page":"add-customer-vendor"},
    vendor:{"url":"/vendor/:member_id","page":"customer-vendor"},
    customer:{"url":"/customer/:member_id","page":"customer-vendor"},
    distributor:{"url":"/distributor/:member_id","page":"distributor"},
    company:{"url":"/company/:member_id","page":"customer-vendor"},
    edit_vendor:{"url":"/edit-vendor/:user_id","page":"edit-customer-vendor"},
    edit_customer:{"url":"/edit-customer/:user_id","page":"edit-customer-vendor"},
    edit_distributor:{"url":"/edit-distributor/:user_id","page":"edit-distributor"},
    edit_company:{"url":"/edit-company/:user_id","page":"edit-customer-vendor"},
    tree:{"url":"/network/:user_id?","page":"tree"},
    activities:{"url":"/activities","page":"activities"},
    edit_bank_cash:{"url":"/edit-bank-cash/:bank_cash_id","page":"edit-bank-cash"},
    bank_cash:{"url":"/bank-cash/:bank_cash_id","page":"bank-cash"},
    report_generate:{"url":"/report-generate","page":"report-generate"},
    add_branch:{"url":"/add-branch/:type","page":"add-branch"},
    edit_branch:{"url":"/edit-branch/:branch_id","page":"edit-branch"},

    add_store:{"url":"/add-store/:reference_id?","page":"add-store"},
    edit_store:{"url":"/edit-store/:store_id/:reference_id?","page":"edit-store"},
    store:{"url":"/store/:member_id","page":"store"},

    edit_show_room:{"url":"/edit-show-room/:show_room_id","page":"edit-show-room"},
    edit_my_company:{"url":"/edit-my-company/:branch_id","page":"edit-branch"},
    branch:{"url":"/branch/:type/:member_id","page":"branch"},
    show_room:{"url":"/show-room/:member_id","page":"show-room"},
    branches:{"url":"/branches/:type","page":"branches"},
    stores:{"url":"/stores/:reference_id?","page":"stores"},
    show_rooms:{"url":"/show-rooms","page":"show-rooms"},
    add_transport:{"url":"/add-transport","page":"add-transport"},
    edit_transport:{"url":"/edit-transport/:transport_id","page":"edit-transport"},
    transport:{"url":"/transport/:member_id","page":"transport"},
    add_special_item:{"url":"/add-special-item","page":"add-special-item"},
    edit_special_item:{"url":"/edit-special-item/:special_item_id","page":"edit-special-item"},
    special_item:{"url":"/special-item/:member_id","page":"special-item"},
    dynamic_report_maker:{"url":"/dynamic-report-maker/","page":"dynamic-report-maker"},
    report:{"url":"/report/:report_id","page":"report"},
    payment_reducer:{"url":"/payment-reducer","page":"payment-reducer"},
    notification_templates:{"url":"/notification-templates","page":"notification-templates"},
    mail_templates:{"url":"/mail-templates","page":"mail-templates"},
    sms_templates:{"url":"/sms-templates","page":"sms-templates"},
    edit_dynamic_report_template:{"url":"/edit-dynamic-report-template/:report_id","page":"edit-dynamic-report-template"},
    switch_site:{"url":"/switch-site/:token","page":"switch-site"},
    db_settings:{"url":"/db-settings/:company_id","page":"db-settings"},
    payments:{"url":"/payments/:document_sub_type?/:document_id?","page":"document"},
    corns:{"url":"/crons/:cron_type?","page":"crons"},
    self_corns:{"url":"/crons/:company_id?/:cron_type?","page":"crons"},
    notifications:{"url":"/notifications/:type?","page":"notifications"},
    pos:{"url":"/pos/:layout?","page":"pos"},
    sale_order:{"url":"/sale-order/:layout?","page":"sale-order"},
    pos_print:{"url":"/pos-print/:order_id","page":"pos-print"},

    add_business_category:{"url":"/add-business-category","page":"add-business-category"},
    edit_business_category:{"url":"/edit-business-category/:id","page":"edit-business-category"},
    my_company:{"url":"/my-company/:member_id?","page":"my-company"},
    user_settings:{"url":"/user-settings","page":"user-settings"},
    add_accounts_map:{"url":"/add-accounts-map","page":"add-accounts-map"},
    edit_accounts_map:{"url":"/edit-accounts-map/:id","page":"edit-accounts-map"},
    add_accounts_category:{"url":"/add-accounts-category","page":"add-accounts-category"},
    edit_accounts_category:{"url":"/edit-accounts-category/:id","page":"edit-accounts-category"},
    reports:{"url":"/reports","page":"reports"},
    profit_and_loss_report:{"url":"/profit-and-loss-report/:transactions_type?/:start_date?/:end_date?/:branch_id?","page":"profit-and-loss-report"},
    balance_sheet:{"url":"/balance-sheet-report","page":"balance-sheet-report"},
    transactions_report:{"url":"/transactions-report/:transactions_type?/:user_id?/:start_date?/:end_date?/:account_id?/:branch_id?","page":"transactions-report"},
    sales_taxes_report:{"url":"/sales-tax-report/:transactions_type?/:user_id?/:start_date?/:end_date?/:account_id?/:branch_id?","page":"sales-tax-report","controllers":['sales-tax-report','transactions-report']},
    customer_accounts_report:{"url":"/customer-accounts-report/:transactions_type?/:user_id?/:start_date?/:end_date?/:account_id?/:branch_id?","page":"customer-accounts-report","controllers":['customer-accounts-report','transactions-report']},
    customer_statement_report:{"url":"/customer-statement-report/:transactions_type?/:user_id?/:start_date?/:end_date?/:account_id?/:branch_id?","page":"customer-statement-report","controllers":['customer-statement-report','transactions-report']},
    supplier_statement_report:{"url":"/supplier-statement-report/:transactions_type?/:user_id?/:start_date?/:end_date?/:account_id?/:branch_id?","page":"supplier-statement-report","controllers":['supplier-statement-report','transactions-report']},
    supplier_accounts_report:{"url":"/supplier-accounts-report/:transactions_type?/:user_id?/:start_date?/:end_date?/:account_id?/:branch_id?","page":"supplier-accounts-report","controllers":['supplier-accounts-report','transactions-report']},
    stock_transactions_report:{"url":"/stock-transactions-report/:transactions_type?/:user_id?/:start_date?/:end_date?/:account_id?/:branch_id?","page":"stock-transactions-report"},
    income_by_customer_report:{"url":"/income-by-customer-report","page":"income-by-customer-report"},
    expense_by_vendor_report:{"url":"/expense-by-vendor-report","page":"income-by-customer-report"},
    trial_balance_report:{"url":"/trial-balance-report","page":"trial-balance-report"},
    cash_flow_report:{"url":"/cash-flow-report","page":"cash-flow-report"},
    chart_of_accounts:{"url":"/chart-of-accounts/:id?","page":"chart-of-accounts"},
    chart_of_accounts_settings:{"url":"/chart-of-accounts/settings/:id?","page":"chart-of-accounts-settings"},
    domain_adjustment:{"url":"/domain-adjustment","page":"domain-adjustment"},
    balance_sheet_template_adjustment:{"url":"/balance-sheet-template-adjustment","page":"balance-sheet-template-adjustment"},
    cash_flow_template_adjustment:{"url":"/cash-flow-template-adjustment","page":"cash-flow-template-adjustment"},
    voucher_accounts_mask:{"url":"/voucher-accounts-mask/:business_type_id","page":"voucher-accounts-mask"},
    account_balances_report:{"url":"/account-balances-report","page":"account-balances-report"},
    cash_book_report:{"url":"/cash-book-report","page":"cash-book-report"},
    item_barcode_report:{"url":"/item-barcode-report","page":"item-barcode-report"},
    add_new_dynamic_page:{"url":"/add-new-dynamic-page","page":"add-new-dynamic-page"},
    edit_dynamic_page:{"url":"/edit-dynamic-page/:id","page":"edit-dynamic-page"},
    add_new_video:{"url":"/add-new-video","page":"add-new-video"},
    edit_video:{"url":"/edit-video/:id","page":"edit-video"},
    sale_report:{"url":"/sales-report/:report_type","page":"sales-report","controllers":["sales-report","sale-report","customer-sale-report","service-sale-report","overdue-sale-report"]},
    patient_report:{"url":"/patient-report/:report_type","page":"patient-report","controllers":["patient-report","patient-statement-report","new-patient-statement-report","patient-therapy-report"]},
    draft_sale_report:{"url":"/sale-draft-report","page":"sale-draft-report"},
    customer_balance_report:{"url":"/customer-balance-report","page":"customer-balance-report"},
    supplier_balance_report:{"url":"/supplier-balance-report","page":"supplier-balance-report"},
    purchase_report:{"url":"/purchase-report","page":"purchase-report"},
    lc_shipment_report:{"url":"/lc-shipment-report","page":"lc-shipment-report"},
    sale_delete_report:{"url":"/sales-delete-report","page":"sales-delete-report"},
    customer_report:{"url":"/customer-report","page":"customer-report"},
    vendor_report:{"url":"/vendor-report","page":"vendor-report"},
    transfer_report:{"url":"/transfer-report","page":"transfer-report"},
    receive_report:{"url":"/receive-report","page":"receive-report"},
    damage_out_report:{"url":"/damage-out-report","page":"damage-out-report"},
    sale_return_report:{"url":"/sales-return-report","page":"sales-return-report"},
    undelivered_report:{"url":"/undelivered-report","page":"undelivered-report"},
    average_sale_report:{"url":"/average-sales-report","page":"average-sales-report"},
    delete_report:{"url":"/delete-report","page":"delete-report"},
    route_history_report:{"url":"/route-history-report","page":"route-history-report"},
    logged_device_report:{"url":"/logged-device-report","page":"logged-device-report"},
    delivered_report:{"url":"/delivered-report","page":"delivered-report"},
    promotion_delivered_report:{"url":"/promotion-delivered-report","page":"promotion-delivered-report"},
    promotion_item_report:{"url":"/promotion-item-report","page":"promotion-item-report"},
    stock_in_report:{"url":"/stock-in-report","page":"stock-in-report"},
    audit_report:{"url":"/audit-report","page":"audit-report"},
    document_note_report:{"url":"/document-note-report","page":"document-note-report"},
    stock_in_delete_report:{"url":"/stock-in-delete-report","page":"stock-in-delete-report"},
    delivered_delete_report:{"url":"/delivered-delete-report","page":"delivered-delete-report"},
    stock_out_report:{"url":"/stock-out-report","page":"stock-out-report"},
    sale_recognition_report:{"url":"/sales-recognition-report","page":"sales-recognition-report"},
    stock_increment_report:{"url":"/stock-increment-report","page":"stock-increment-report"},
    bank_cash_transfer_report:{"url":"/bank-cash-transfer-report","page":"bank-cash-transfer-report"},
    stock_report:{"url":"/stock-report/:stock_sort?/:stock_sort_order?/:rate_sort?/:rate_sort_order?","page":"stock-report"},
    generate_stock_requisition:{"url":"/generate-stock-requisition","page":"generate-stock-requisition"},
    item_report:{"url":"/item-report","page":"item-report"},
    cold_storage_report:{"url":"/cold-storage-report","page":"cold-storage-report"},
    local_purchase_report:{"url":"/local-purchase-report","page":"local-purchase-report"},
    document_elements_in_accounts:{"url":"/document-elements-in-accounts/:business_type_id","page":"document-elements-in-accounts"},
    accounts_mask:{"url":"/accounts-mask/:business_type_id","page":"accounts-mask"},
    app_activation:{"url":"/app-activation","page":"app-activation"},
    database_backup:{"url":"/database-backup","page":"database-backup"},
    selfie_attendance:{"url":"/selfie-attendance","page":"selfie-attendance"},
    manufacture_template:{"url":"/manufacture-template","page":"manufacture-template"},
    add_manufacture_template:{"url":"/add-manufacture-template","page":"add-manufacture-template"},
    edit_manufacture_template:{"url":"/edit-manufacture-template/:id","page":"edit-manufacture-template"},
    manufacture_temaplate:{"url":"/manufacture-template/:id","page":"manufacture-template"},

    add_courier_pricing_rule:{"url":"/add-courier-pricing-rule","page":"add-courier-pricing-rule"},
    edit_courier_pricing_rule:{"url":"/edit-courier-pricing-rule/:id","page":"edit-courier-pricing-rule"},
    courier_pricing_rules:{"url":"/courier-pricing-rules","page":"data-table"},
    courier_pricing_rule:{"url":"/courier-pricing-rule/:id","page":"courier-pricing-rule"},


    import_courier:{"url":"/import-courier","page":"import-courier"},
    add_courier:{"url":"/add-courier","page":"add-courier"},
    edit_courier:{"url":"/edit-courier/:id","page":"edit-courier"},
    edit_courier_area:{"url":"/edit-courier-area/:id","page":"edit-courier-area"},
    add_courier_area:{"url":"/add-courier-areas/:id","page":"add-courier-areas"},
    courier:{"url":"/courier/:id","page":"courier"},
    couriers:{"url":"/couriers","page":"data-table"},


    product_sections:{"url":"/product-sections","page":"data-table"},
    add_product_section:{"url":"/add-product-section","page":"add-product-section"},
    product_section:{"url":"/product-section/:id","page":"product-section"},
    edit_product_section:{"url":"/edit-product-section/:id","page":"edit-product-section"},


    product_section_blocks:{"url":"/product-section-blocks/:section_id","page":"data-table"},
    add_product_section_block:{"url":"/add-product-section-block/:section_id","page":"add-product-section-block"},
    product_section_block:{"url":"/product-section-block/:id","page":"product-section-block"},
    edit_product_section_block:{"url":"/edit-product-section-block/:id","page":"edit-product-section-block"},


    footer_section_sorting:{"url":"/footer-section-sorting/:id","page":"footer-section-sorting"},
    section_sorting:{"url":"/section-sorting","page":"section-sorting"},
    section_block_sorting:{"url":"/section-block-sorting/:id","page":"section-block-sorting"},

    add_slider:{"url":"/add-slider","page":"add-slider"},
    slider:{"url":"/slider/:id","page":"slider"},
    edit_slider:{"url":"/edit-slider/:id","page":"edit-slider"},
    sliders:{"url":"/sliders","page":"data-table"},
    slider_sorting:{"url":"/slider-sorting/:id","page":"slider-sorting"},

    dynamic_page:{"url":"/dynamic-page/:id","page":"dynamic-page"},
    dynamic_page_public:{"url":"/page/:label","page":"page"},

    add_footer_section:{"url":"/add-footer-section","page":"add-footer-section"},
    footer_section:{"url":"/footer-section/:id","page":"footer-section"},
    edit_footer_section:{"url":"/edit-footer-section/:id","page":"edit-footer-section"},
    footer_sections:{"url":"/footer-sections","page":"data-table"},

    ecommerce_other_settings:{"url":"/ecommerce-other-settings","page":"ecommerce-other-settings"},

    item_public_view:{"url":"/item-details/:item_id","page":"item-details"},
    shopping:{"url":"/shopping/:category?/:keyword?/:brand?/:min_price?/:max_price?/:group?/:style?/:size?","page":"shopping"},
    customer_registration:{"url":"/customer-registration/:reference?/:redirection?","page":"customer-login-registration"},
    customer_login:{"url":"/customer-login/:reference?/:redirection?","page":"customer-login-registration"},
    order_proceed:{"url":"/order-proceed","page":"order-proceed"},

    wallet:{"url":"/wallet","page":"wallet",controllers:["wallet","data-table"]},
    add_item_set:{"url":"/add-item-set","page":"add-item-set"},
    item_set:{"url":"/item-set/:id","page":"item-set"},
    edit_item_set:{"url":"/edit-item-set/:id","page":"edit-item-set"},

    add_shipment:{"url":"/add-shipment","page":"add-shipment"},
    shipment:{"url":"/shipment/:id","page":"data-table"},
    shipment_to_invoice:{"url":"/shipment-to-invoice/:id","page":"data-table"},
    edit_shipment:{"url":"/edit-shipment/:id","page":"edit-shipment"},
    
    add_lc_shipment:{"url":"/add-lc-shipment","page":"add-lc-shipment"},
    lc_shipment:{"url":"/lc-shipment/:id","page":"data-table"},
    lc_shipment_to_invoice:{"url":"/lc-shipment-to-invoice/:id","page":"data-table"},
    edit_lc_shipment:{"url":"/edit-lc-shipment/:id","page":"edit-lc-shipment"},
    
    manufacture_workflow:{"url":"/manufacture-workflow/:template_id","page":"manufacture-workflow"},


    add_new_blog:{"url":"/add-new-blog","page":"add-new-blog"},
    edit_blog:{"url":"/edit-blog/:id","page":"edit-blog"},
    blog_page:{"url":"/blog-page/:id","page":"blog-page"},
    blog_public:{"url":"/blog/:label","page":"blog"},
    blogs:{"url":"/blogs/:category?","page":"blogs"},

    shifts:{"url":"/shifts","page":"data-table"},
    add_shift:{"url":"/add-shift","page":"add-shift"},
    edit_shift:{"url":"/edit-shift/:id","page":"edit-shift"},
    calendar:{"url":"/calendar/:type/:source_id/:institute_id?","page":"calendar"},
    attendance_report:{"url":"/attendance-report/:user_type/:institute_id?/:user_id?/:event_type?","page":"data-table"},
    monthly_attendance_report:{"url":"/monthly-attendance-report/:user_type/:institute_id/:user_id?/:view_mode?","page":"monthly-attendance-report"},
    attendance_logs:{"url":"/attendance-logs/:user_type/:institute_id?/:user_id?","page":"data-table"},
    devices:{"url":"/devices","page":"data-table"},

    add_pay_structure_template:{"url":"/add-pay-structure-template","page":"add-pay-structure-template"},
    pay_structure_template:{"url":"/pay-structure-template/:id","page":"pay-structure-template"},
    edit_pay_structure_template:{"url":"/edit-pay-structure-template/:id","page":"edit-pay-structure-template"},
    admin_pay_structure:{"url":"/admin-pay-structure/:user_id/:id","page":"admin-pay-structure","controllers":["edit-pay-structure-template","admin-pay-structure"]},
    salary_generate:{"url":"/salary-generate","page":"salary-generate"},
    roster_duty_plan:{"url":"/roster-duty-plan","page":"roaster-duty-plan"},
    salary_sheet_report:{"url":"/salary-sheet-report","page":"salary-sheet-report"},
    salary_report:{"url":"/salary-report/:salary_sheet_id?","page":"salary-report"},
    working_hour_report:{"url":"/working-hour-report","page":"working-hour-report"},
    staff_monitor_report:{"url":"/staff-monitor-report","page":"staff-monitor-report"},
    day_off_configuration:{"url":"/day-off-configuration","page":"day-off-configuration"},
    log_report:{"url":"/log-report","page":"log-report"},
    admin_access_report:{"url":"/admin-access-report","page":"admin-access-report"},
    coverage_report:{"url":"/coverage-report","page":"coverage-report"},
    download_zkt_middleware:{"url":"/zkt-middleware-download","page":"zkt-middleware-download"},

    manual_attendance:{"url":"/attendance/:action?","page":"attendance"},
    staff_movement:{"url":"/staff-movement/:action?","page":"staff-movement"},
    staff_movement_report:{"url":"/staff-movement-report/:action?","page":"staff-movement-report"},
};


app.config(['$interpolateProvider','$routeProvider','$locationProvider','$httpProvider','$controllerProvider',function($interpolateProvider,$routeProvider,$locationProvider,$httpProvider,$controllerProvider) {
    $interpolateProvider.startSymbol('((');
    $interpolateProvider.endSymbol('))');

    // $httpProvider.defaults.headers.common['Cache-Control'] = 'no-store, no-cache, must-revalidate, proxy-revalidate, max-age=0';
    // $httpProvider.defaults.headers.common['Pragma'] = 'no-cache';
    // $httpProvider.defaults.headers.common['Expires'] = 0;

    $locationProvider.html5Mode(true);
    //provider for csft token security reason
    $httpProvider.defaults.xsrfCookieName = 'csrftoken';
    $httpProvider.defaults.xsrfHeaderName = 'X-CSRFToken';

    app.register =
    {
        controller: $controllerProvider.register,
    };

    //single page development
    for (let url_info in urls){
        let url = urls[url_info].url;
        let page = urls[url_info].page;

        $routeProvider
            .when(url, {
                templateUrl : template_dir+page+".html?version="+AppVersion,
                resolve:{
                    script_load:function () {
                        return new Promise(function (resolve,reject) {
                            let list_of_script = [template_script_dir+page+".js"];
                            if (urls[url_info].controllers !== undefined){
                                list_of_script = [];
                                for (let controller_name of urls[url_info].controllers){
                                    list_of_script.push(template_script_dir+controller_name+".js")
                                }
                            }

                            Models.multiple_script_loader(list_of_script,function () {
                                resolve();
                            });
                        })
                    }
                }
            })
    }
    $routeProvider
    .otherwise(urls.not_found.url,{
        redirect: urls.not_found.page
    });
}]);

app.run(['$rootScope','$location',function ($rootScope,$location) {
   $rootScope.currency = "৳";
   $rootScope.AppVersion = AppVersion;
   $rootScope.cart_switch = 0;
   $rootScope.site_logo = "static/app/assets/img/default/logo.png?version="+AppVersion;
   $rootScope.rows = [];
   $rootScope.require = function(){

   };
   $rootScope.error_page = function(){
        let url = "/404";
        $location.path(url);
    };
   $rootScope.bag_switch = function(){
       $(".cart").toggleClass("cart-hidden");
   };
   $rootScope.bag_open = function(){
       $(".cart").removeClass("cart-hidden");
   };
   $rootScope.bag_close = function(){
       $(".cart").addClass("cart-hidden");
   };


    $rootScope.branch_selectize_hidden = function () {
        $(".sidebar_actions").addClass("uk-hidden");
    };

    $rootScope.branch_selectize_visible = function () {
        $(".sidebar_actions").removeClass("uk-hidden");
    };


   $rootScope.registration_complete = 0;
   $rootScope.rows_load = function(){};
   $rootScope.stores = [];
   $rootScope.basic_info = undefined;
   $rootScope.main_menus = undefined;
   $rootScope.reload = function () {
        window.location = window.location.href;
   };

   $rootScope.previous_page = function () {
        window.history.back();
   };

   $rootScope.menu_called = 0;
   $rootScope.page_access = 1;
   $rootScope.logged = 1;
   $rootScope.denied_page_switch = 0;
   $rootScope.notification_switch = 0;
   $rootScope.total_notification = 0;
   $rootScope.notification_signal = 1;

   $rootScope.branch_undo_switch = 0;
   $rootScope.previous_page_url = "";
   $rootScope.redirectable_url = "";
   $rootScope.ecommerce_mode = 0;
   $rootScope.notification_informer = function ($http,$scope) {
       if (Models.software_setting_by_key("sms_gateway",$rootScope)){
           setInterval(function () {
               if (Models.logged_user_type($rootScope) === "admin"){
               // if (Models.logged_user_type($rootScope) === "admin" || Models.logged_user_type($rootScope) === "system_designer"){
                   Models.request_sender($http,"other","sms_balance_expired_soon",function (response) {
                       if (response.status){
                           $scope.$applyAsync(function () {
                               $rootScope.basic_info.sms_balance_expired_soon = response.data;
                           });
                       }
                   },[],{},null,false);
               }


           },5000);
       }



   };
   $rootScope.index_resources = {
       nav_url:'templates/app/body-parts/nav.html?version='+AppVersion,
       search_bar_url:'templates/app/body-parts/search-bar.html?version='+AppVersion,
       main_header_url:'templates/app/body-parts/main-header.html?version='+AppVersion,
       main_menu_url:'templates/app/body-parts/main-menu.html?version='+AppVersion,
       loading_image_url:'static/app/assets/img/spinners/dotted.gif?version='+AppVersion,
       denied_url:'templates/app/pages/505.html?version='+AppVersion,
       login_recommended_url:'templates/app/pages/login-recommend.html?version='+AppVersion,
       ecommerce_category:'templates/app/body-parts/ecommerce-category.html?version='+AppVersion,
       ecommerce_search_bar:'templates/app/body-parts/ecommerce-search-bar.html?version='+AppVersion,
       ecommerce_navigator:'templates/app/body-parts/ecommerce-navigator.html?version='+AppVersion,
   };

   $rootScope.active_status_action = function (exclude_pages=null) {
       let result = true;
       if ($rootScope.logged_user_type !== 'system_designer' && $rootScope.logged_user_type && Models.software_setting_by_key('app_active_status',$rootScope) == 3){
           let free_pages = ['login','logout'];
           if (exclude_pages){
               free_pages = exclude_pages;
           }
           if (free_pages.indexOf(Models.page_name($location)) === -1){
               window.location = 'suspend-domain.php';
               result = false;
           }
       }
       return result;
   };

}]);



/// install or import collections
app.controller("install",['$scope','$http','$rootScope','service','$timeout',function ($scope,$http,$rootScope,service,$timeout) {
    let function_name = "installed_collections()";
    let extra_data = Models.retrive_request_object(function_name);
    let form_data = Models.form_data_maker("",extra_data);
    $scope.collections = [
    ];
    Models.$http($http,form_data,function (response,status) {
        let find_data = response.find_data;
        for(let collection in find_data){
            $scope.collections.push(find_data[collection]);

        }
    });

    ///upload new collection
    let  token = Models.csrftoken;
    let params = {
        request_type: "post",
        request_name: "upload_collection(request)",
        csrfmiddlewaretoken: token
    };
    Models.drug_drop_upload(params,function (response) {
        let new_data = response.new_collection;
        let collection_name = new_data.collection_name;
        let available = Models.find_index($scope.collections,"collection_name",collection_name);
        $scope.$apply(function () {
            if (available === -1) {
                $scope.collections.push(new_data);
            }else{
                $scope.collections[available] = new_data;
            }
        })
    });



}]);

// Page header to footer basic controller
app.controller("basic",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    let non_requirement_pages = [
        'profile',
        'login',
        'logout',
        "add-controller/system_designer",
        "forgot-password",
        "login-info-helper",
        "branch-error",
        "offline",
        "app-activation",
    ];

    let public_pages = [
        "index",
        "",
        "home",
        "registration",
        "customer",
        "company",
        "switch-site",
        "shopping",
        "item-details",
        "page",
        "blog",
        "customer-login",
        "customer-registration",
        "invoice/sale",
        "invoice/quotation",
        "invoice/sales_contract",
        "bill/purchase",
        "order-proceed",
        "receipt/collection_from_recharge",
        "blogs",
        "blog",
    ];
    public_pages = public_pages.concat(non_requirement_pages);
    let branch_less_pages = [
        "index",
        "",
        "home",
        "branch",
        "add-branch",
        "add-controller/admin",
        "add-controller/worker",
        "add-customer",
        "edit-customer",
        "edit-vendor",
        "edit-company",
        "add-company",
        "company",
        "add-vendor",
        "add-transport",
        "edit-branch",
        "edit-profile",
        "branches",
        "branch-error",
        "add-special-item",
        "edit-special-item",
        "special-items",
        "special-item",
        "add-item",
        "edit-item",
        "items",
        "item",
        "registration",
        "customer",
        "vendor",
        "customers",
        "transports",
        "bank-reconciliations",
        "bank-cashes",
        "vendors",
        "handlers/worker",
        "handlers/admin",
        "reports",
        "initiate",
        "companies",
        "payment-reducer",
        "switch-site",
        "db-settings",
        "payments",
        "company_crons",
        "notification-templates",
        "mail-templates",
        "sms-templates",
        "sms-logs",
        "account-source",
        "document-source",
        "mapping",
        "manufacture-template",
        "order-proceed"
    ];
    let initial_pages = [
        "add-controller/system_designer",
        "settings",
        "account-source",
        "document-source",
        "mapping",
        "handlers/system_designer",
        "activities",
        "profile",
    ];
    initial_pages = initial_pages.concat(branch_less_pages);



    $scope.non_requirement_pages = non_requirement_pages;
    $scope.public_pages = public_pages;
    $scope.initial_pages = initial_pages;
    $scope.branch_less_pages = branch_less_pages;

    $rootScope.document_switch = 0;
    $rootScope.shortcut_important_list_switch = 0;
    $scope.nav_switch = 1;
    $scope.main_header_switch = 0;
    $scope.main_menu_switch = 0;
    $scope.rootScope = $rootScope;
    $rootScope.category_switch = 0;
    $rootScope.ecommerce_search_switch = 0;
    $rootScope.navigator_switch = 0;
    $rootScope.content_loading_permission = 0;

    $rootScope.item_categories = [];
    $rootScope.ecommerce_route = [];

    $scope.device_detector = function(){
        $rootScope.mobile_device = 0;
        if ($window.width() <= 960){
            $rootScope.mobile_device = 1;
        }
    };

    $rootScope.mobile_device = 0;
    $scope.device_detector();

    $(window).resize(function () {
        $scope.$applyAsync(function () {
            $scope.device_detector();
        });
    });


    $rootScope.category_slide_init = function(){
        Models.get_categories($http,$rootScope,function (categories) {
            $rootScope.item_categories = categories;
            $timeout(function () {
                Models.css_load("static/app/assets/js/plugins/splide-4.1.3/dist/css/splide.min.css",function () {
                    Models.script_load("static/app/assets/js/plugins/splide-4.1.3/dist/js/splide.min.js",function () {
                        $timeout(function () {
                            new Splide( '.splide',{
                                autoWidth: true,
                                pagination: false,
                            } ).mount();

                            $(".category-button").click(function () {
                                $(".category-button").removeClass("uk-active");
                                $(this).addClass("uk-active");
                            });

                            $("#ecommerce_category_bar").on("active.uk.sticky",function (e) {
                                $("#ecommerce_category_bar").closest(".uk-sticky-placeholder").css("margin-bottom","0");
                                // $("#ecommerce_category_bar .pos-item-category-container").css("margin-left",$(".uk-navbar-brand").outerWidth());
                            });

                            $("#ecommerce_category_bar").on("inactive.uk.sticky",function (e) {
                                $("#ecommerce_category_bar").closest(".uk-sticky-placeholder").css("margin-bottom","30px");
                                // $("#ecommerce_category_bar .pos-item-category-container").css("margin-left",0);
                            });

                            altair_uikit.reinitialize_grid_margin();



                        });
                    });
                });
            });

        });

    };

    $rootScope.navigation_generator = function($location){
        $scope.path_array = $location.path().split("/");
        $scope.path_array.shift();
        $scope.routes = [];
        $scope.path_array.forEach(function (path,index) {
            $scope.routes.push(
                {
                    link:$scope.path_array.slice(0,index+1).join("/"),
                    name:Models.readable_text(path),
                    click_able:true
                },
            );
        });
        return $scope.routes;

    };


    $rootScope.add_shopping_param = function(key,value){
        $rootScope.shopping_url_updater.params[key] = value;
        $rootScope.shopping_url_updater.execute();
    };

    $scope.ecommerce_search_bar_margin_set = function(){
        // $(".ecommerce-search-bar .md-top-bar").css("margin-left",225);
    };

    $rootScope.ecommerce_serach_bar_init = function(){
        Models.custom_selectize(".category-selectize",{
            onInitialize:function () {
                let that = this;
                Models.get_categories($http,$rootScope,function (categories) {
                    categories.forEach(function (item) {
                        item.label = item.tag;
                        item.value = item.tag;
                        that.addOption(item);
                    });

                    $rootScope.shopping_url_updater.set_search_param_from_url();
                });


            },
            plugins: [],
            onChange:function (value) {
                // let search_instance = Models.get_selectize_instance("select.item-search-selectize");
                // if (search_instance){
                //     search_instance.clearOptions();
                // }
                //

                $rootScope.shopping_url_updater.params.category = value;
                $rootScope.shopping_url_updater.execute();
            }
        });

        let item_search_options = {
            search:function (that,keyword,call_back=function () {}){
                let other = {
                    data:{
                        category_id:$(".category-selectize").val()
                    }
                };

                Models.request_sender($http,"get","item_keywords",function (response) {
                    if (response.data.length){
                        for (let item of response.data){
                            item.label = item.name;
                            item.value = item.name;
                            that.addOption(item);
                        }
                        if (keyword !== ""){
                            that.refreshOptions();
                        }

                        call_back();

                    }
                },["'"+keyword+"'"],other);
            }
        };

        Models.custom_selectize(".item-search-selectize",{
            onInitialize:function(){
                item_search_options.search(this,"");
                $rootScope.shopping_url_updater.set_search_param_from_url();
                $scope.ecommerce_search_bar_margin_set();
            },
            plugins: ["restore_on_backspace"],
            onType:function (value) {
                item_search_options.search(this,value)

            },
            onChange:function (value) {
                console.log(value)
                $rootScope.shopping_url_updater.params.keyword = value;
                $rootScope.shopping_url_updater.execute();
            }
        });





    };

    $rootScope.shopping_url_param = false;
    
    $rootScope.shopping_url_updater = {
        default_params:{
            category:'All',
            keyword:"Any",
            brand:"Any",
            min_price:"0",
            max_price:"0",
            group:"Any",
            style:"Any",
            size:"Any",
        },
        params:{},
        init:function () {
            Object.assign(this.params,this.default_params);
        },
        execute:function () {
            let url = "/shopping";
            if (this.is_param_exist()){
                let upto_index = 0;
                let i = 0;
                for (let index in this.params){

                    if (this.params[index] != this.default_params[index]){
                        upto_index = i;
                    }
                    i++;
                }
                url += "/"+ Object.values(this.params).slice(0,upto_index+1).join("/");
            }

            $scope.$applyAsync(function () {
                $location.path(url);
            });

        },
        is_param_exist:function () {
            return !angular.equals(this.default_params,this.params)
        },
        set_params_from_url:function () {
            for (let key in this.default_params){
                this.params[key] = $routeParams[key] || this.default_params[key];
            }
        },
        set_category_param_from_url:function () {
            if (this.default_params.category !== this.params.category ){
                let category_selectize = Models.get_selectize_instance(".category-selectize");
                if (category_selectize){
                    category_selectize.addOption(
                        {
                            label:this.params.category,
                            value:this.params.category,
                        }
                    );
                    category_selectize.setValue(this.params.category,"silent");
                }

            }
        },
        set_search_param_from_url:function () {
            if (this.default_params.keyword !== this.params.keyword ){
                let search_selectize = Models.get_selectize_instance(".item-search-selectize");
                if (search_selectize){
                    search_selectize.addOption(
                        {
                            label:this.params.keyword,
                            value:this.params.keyword,
                        }
                    );
                    search_selectize.setValue(this.params.keyword,"silent");
                }

            }
        },

    };

    $rootScope.shopping_url_updater.init();


    $rootScope.footer_sections = [];
    $rootScope.dynamic_page_path = "page/";
    $scope.shopping_mode_pages = ["shopping","item-details","page","login-signup","order-proceed","blogs","blog"];
    $rootScope.footer_init_permission_checker = function(){
        $scope.footer_switch = 0;
        $scope.footer_allow_pages = $scope.shopping_mode_pages;
        let page_name = Models.page_name($location);

        if ($scope.footer_allow_pages.indexOf(page_name) !== -1) {
            $scope.footer_switch = 1;
        }

        if ($scope.footer_switch){
            $("footer").removeClass("uk-hidden");
        }
        else{
            $("footer").addClass("uk-hidden");
        }

    };

    $rootScope.footer_init = function(){
        Models.request_sender($http,"get","footer_sections",function (response) {
            if (response.data.length){
                $rootScope.footer_sections = response.data;
                $timeout(function () {
                    $rootScope.footer_init_permission_checker();
                });
            }

            $("#footer").removeClass("uk-hidden");
        })
    };

    // When nav template data loaded
    $scope.nav_init = function(){
        $scope.main_header_switch = 1;
    };
    // When main header / logo and branch selector template data loaded
    $scope.main_header_init = function(){
        $scope.main_menu_switch = 1;
    };
    // When main menu template data loaded
    $scope.main_menu_init = function(){
        // altair_main_header.init();
        altair_helpers.full_screen();
        $scope.basic_info_init();

    };
    $scope.login_init = function(){
        $location.path("/login");
    };

    $scope.ecommerce_feature_set = function () {
        Models.css_load("static/app/assets/css/pages/ecommerce.css",function () {
            Models.init_requirement();
        });

        if (!$rootScope.item_categories.length){
            Models.script_load("static/app/assets/js/ng-functions/category-tag.js",function () {
                $timeout(function () {
                    Models.get_categories($http, $rootScope, function (categories) {
                        $scope.$applyAsync(function () {
                            $rootScope.item_categories = categories;
                        });
                    });
                },500);
            });
        }


        $rootScope.ecommerce_search_switch = 1;
        $timeout(function () {
            let double_size_header_pages = ['support','invoice','bill'];
            if (double_size_header_pages.indexOf(Models.page_name($location)) !== -1){
                $(".ecommerce-search-bar").addClass("uk-hidden");
                $("#page_content_inner").css("padding-top","0px");
                $("#page_content_inner").css("padding-bottom","100px");
                $rootScope.ecommerce_search_switch = 0;
            }
            else{
                $(".ecommerce-search-bar").removeClass("uk-hidden");
                $("#page_content_inner").css("padding-top","85px");
                $("#page_content_inner").css("padding-bottom","0px");
            }
        });

        $scope.branch_selectize_hidden();


    };


    $rootScope.ecommerce_mode_checker = function(){

        if ((Models.logged_user_type($rootScope) === 'customer' || !Models.logged_user_type($rootScope)) && Models.software_setting_by_key("ecommerce",$rootScope)){
            $rootScope.ecommerce_mode = 1;
            $scope.ecommerce_feature_set();
        }
        else{
            $rootScope.ecommerce_mode = 0;
            // $scope.branch_selectize_visible();
        }

        if (!$rootScope.ecommerce_mode && $scope.shopping_mode_pages.indexOf(Models.page_name($location)) !== -1) {
            $rootScope.ecommerce_mode = 1;
            $scope.ecommerce_feature_set();
        }

        if (Models.page_name($location) == "login"){
            $rootScope.ecommerce_mode = 0;
        }

        if (Models.page_name($location) !== "shopping" && $rootScope.ecommerce_mode){
            $rootScope.content_loading_permission = 1;
        }


    };

    $rootScope.ecommerce_cart_switch = 0;
    $rootScope.ecommerce_cart_loaded = 0;
    $scope.load_cart = function(){
        Models.shopping_cart_resource(function () {
            Models.script_load("static/app/assets/js/ng-functions/shopping-cart.js",function () {
                $scope.$applyAsync(function () {
                    $rootScope.shopping_cart = Models.load_cart($http,$scope,$rootScope,$location,$timeout,{
                        onInit:function () {
                            $timeout(function () {
                                Models.cart_size();
                                Models.cart_items_columns_manage();

                            },1000);

                            $(window).resize(function () {
                                Models.cart_size();
                            });

                            $(".cart .uk-overflow-container").resize(function () {
                                Models.cart_items_columns_manage();
                            });
                        },
                        onCartItemsLoaded:function () {
                            $scope.$applyAsync(function () {
                                $rootScope.ecommerce_cart_loaded = 1;
                            })
                        },
                        onOrderButtonPress:function () {
                            $scope.$applyAsync(function () {
                                if (!Models.logged_user_id($rootScope) && Models.software_setting_by_key("ecommerce_order_login_restriction",$rootScope)){
                                    $location.path("/customer-login/order");
                                    $rootScope.bag_close();

                                }
                                else{
                                    $location.path("/order-proceed");
                                    $rootScope.bag_close();
                                }
                            });

                        },
                        ecommerce_mode:true
                    });

                });
            });
        });
    };
    $scope.basic_info_init = function(){
        $("#sidebar_main,#header_main,.message-box").removeClass("uk-hidden-small");
        $("#page_content").removeClass("left-margin-remove-small");
        $(".menu_section").addClass("uk-hidden");
        /// When default information available asynchronously
        // Models.estimate_storage(function (space) {
        //     Models.smart_informer(1,"Net storage is "+space+" MB");
        // });
        // console.log(result);


        Models.offline_db_init($scope,$http,function () {
            $scope.$applyAsync(function () {
                Models.get_basic_info($http,$rootScope,function (data) {

                    let page_permission = Models.permission_of_part("dashboard",$rootScope);
                    if (Models.logged_user_type($rootScope) === 'auditor'){
                        page_permission = 1;
                    }

                    $rootScope.page_permission = page_permission;

                    let offline_settings = Models.user_setting_by_key("offline",$rootScope);

                    if (Models.connection){
                        Models.offline_connection.remove({
                            from:"server_responses",
                            where:{
                                method_name:'basic_info'
                            }
                        }).then(function (delete_rows) {
                            Models.offline_connection.insert({
                                into:"server_responses",
                                values:[
                                    {
                                        response:{
                                            status:1,
                                            messages:[],
                                            errors:[],
                                            data:{},
                                            basic_info:data
                                        },
                                        method_name:'basic_info'
                                    }
                                ]
                            }).then(function (inserted_rows) {
                                if (!inserted_rows){
                                    console.log("Basic info save failed");
                                }

                            })
                        });
                    }






                    let basic_info = data;
                    $rootScope.logged_user_type = Models.logged_user_type($rootScope);
                    $rootScope.engagement_switch = Models.software_setting_by_key("engagement",$rootScope);

                    if (!$rootScope.active_status_action()){
                        return;
                    }

                    if ($rootScope.logged_user_type !== 'customer' && Models.logged_user_id($rootScope)){
                        $rootScope.branch_selectize_visible();
                    }

                    if ($rootScope.logged_user_type === 'distributor' || $rootScope.logged_user_type === 'customer' || $rootScope.logged_user_type === 'sale_representative' || $rootScope.logged_user_type === 'referrer'){
                        $rootScope.branch_selectize_hidden();
                    }

                    if ($rootScope.logged_user_type === 'customer' && $rootScope.engagement_switch){
                        Models.script_load("static/app/assets/js/ng-functions/push_pull_notification.js",function () {
                            PushPullNotification.init($http);
                        });
                    }


                    $scope.set_default_logo = function(){
                        let image = basic_info.software_info.logo;
                        if (basic_info.software_info.ecommerce){
                            if (basic_info.software_info.ecommerce_logo.image_switch) {
                                image = basic_info.software_info.ecommerce_logo.image;
                            }
                        }
                        $(".sidebar_logo img,.nav-logo").attr("src",image);

                    };
                    $timeout(function () {
                        $scope.set_default_logo();
                    });


                    // branch selectize for switch branch for admin/system designer/employee
                    $scope.deactive_branch = function(instance){
                        $rootScope.basic_info.logged_branch_id = undefined;
                        $rootScope.basic_info.logged_branch = undefined;
                        $scope.set_default_logo();
                        instance.setValue("","silent");
                        $route.reload();
                    };

                    // if multiple branch switch off . the branch selectize hidden
                    let multiple_branch_setting = Models.software_setting_by_key("multiple_branch",$rootScope);
                    if (!multiple_branch_setting){
                        $(".branch-selectize").addClass("uk-hidden");
                        $rootScope.branch_undo_switch = 0;
                    }
                    else{
                        $rootScope.branch_undo_switch = 1;
                    }

                    $(".branch-selectize").attr("data-default-value",basic_info.logged_branch_id);


                    Models.branch_finder($http,$rootScope,{
                        element:".branch-selectize",
                        onInitialize:function (instance) {
                            if ($rootScope.logged_user_type !== 'customer' && $rootScope.logged_user_type){
                                this.add_options(instance,data.branches);
                                $(document).on("click",".return-normal",function () {
                                    Models.request_sender($http,"other","deactivate_branch",function (response) {
                                        if (response.status){
                                            $scope.deactive_branch(instance);
                                        }
                                    })
                                });

                                let logged_branch_id = basic_info.logged_branch_id;

                                if (logged_branch_id !== undefined){
                                    instance.setValue(logged_branch_id,"silent");
                                    $timeout(function () {
                                        if ($rootScope.basic_info !== undefined && $rootScope.basic_info.logged_branch !== undefined){
                                            $(".sidebar_logo img").attr("src",$rootScope.basic_info.logged_branch.logo);
                                        }

                                    });

                                }
                                else{
                                    let last_activate_branch = basic_info.last_activate_branch;
                                    instance.setValue(last_activate_branch);
                                }
                            }

                        },
                        onChange:function (value,instance) {
                            if ($rootScope.logged_user_type !== 'customer'){
                                if ($rootScope.basic_info.logged_branch_id !== value){
                                    if (value !== ""){
                                        Models.request_sender($http,"other","activate_branch",function (response) {
                                            if (response.status){
                                                if (response.basic_info !== undefined){
                                                    $rootScope.basic_info = response.basic_info;

                                                }
                                                else{
                                                    Models.notify("Basic info not found when activate branch");
                                                }

                                                if ($rootScope.basic_info !== undefined && $rootScope.basic_info.logged_branch !== undefined){
                                                    $(".sidebar_logo img").attr("src",$rootScope.basic_info.logged_branch.logo);
                                                }

                                                let page_name = Models.page_name($location);
                                                if (page_name === "branch-error") {
                                                    $rootScope.previous_page();
                                                }
                                                else{
                                                    window.location = $location.path();
                                                }

                                                /// empty before branch wise data
                                                $rootScope.document_save_items = [];
                                                $rootScope.bank_cashes = undefined;

                                            }
                                            else{
                                                Models.notify("Activate failed");
                                            }
                                        },["'"+value+"'"]);
                                    }
                                    else{
                                        $scope.$applyAsync(function () {
                                            $scope.deactive_branch(instance);
                                        });

                                    }
                                }
                                else{
                                    if ($rootScope.basic_info !== undefined && $rootScope.basic_info.logged_branch !== undefined){
                                        $(".sidebar_logo img").attr("src",$rootScope.basic_info.logged_branch.logo);
                                    }
                                }
                            }




                        },
                        initial_load:false,
                        address_view:false

                    });


                    // let db_config = Models.db_init($rootScope.basic_info.tables_schema);

                    // Get main menus data and initiate main menu
                    $scope.menu_init = function(){
                        if ($rootScope.basic_info!== undefined){

                            Models.user_menu_init($http,$rootScope,function (menu_list) {
                                $scope.menus = menu_list;
                                $timeout(function () {
                                    Models.active_menu($location);

                                    if (!$rootScope.ecommerce_mode){
                                        $body.addClass('sidebar_main_open sidebar_main_swipe');
                                    }

                                    altair_main_sidebar.init();
                                    $(".menu_section").removeClass("uk-hidden");
                                    setConnected(Models.connection);

                                });

                            });
                        }
                        else{
                            $scope.menus = [];
                        }

                    };
                    Models.get_main_menus($http,$rootScope,function (menu_list) {
                        $timeout(function () {
                            $scope.menu_init();


                            /// save menu list in offline db
                            if (Models.connection){
                                Models.offline_connection.remove({
                                    from:"server_responses",
                                    where:{
                                        method_name:'main_menus'
                                    }
                                }).then(function (delete_rows) {
                                    Models.offline_connection.insert({
                                        into:"server_responses",
                                        values:[
                                            {
                                                response:{
                                                    status:1,
                                                    messages:[],
                                                    errors:[],
                                                    data:{},
                                                    find_data:menu_list
                                                },
                                                method_name:'main_menus'
                                            }
                                        ]
                                    }).then(function (inserted_rows) {
                                        if (!inserted_rows){
                                            console.log("Main menus save failed");
                                        }

                                    })
                                });
                            }
                        });

                    });

                    if ($rootScope.basic_info !== undefined) {
                        if ($rootScope.basic_info.software_info !== undefined){
                            let software_info = $rootScope.basic_info.software_info;
                            $(".sidebar_logo img,.uk-navbar-brand img").attr('src',software_info.logo);
                            $scope.ecommerce_search_bar_margin_set();
                            $rootScope.currency = software_info.currency;
                        }
                    }
                    $rootScope.$on("main_menu_reload",function () {
                        $scope.menu_init();
                    });

                    $scope.login_check();

                    // get unread notifications
                    $rootScope.notification_informer($http,$scope);

                    $scope.invoice_notice_off = function ($event) {
                        $event.preventDefault();

                        Models.request_sender($http,"other","invoice_balance_notification_off",function (response) {
                            if (response.status){
                                $rootScope.basic_info.invoice_balance_expired_soon = 0;
                            }
                        })
                    };



                });
            });


        });



    };

    $scope.ecommerce_mode_event = function(){
        if ($rootScope.ecommerce_mode){
            $rootScope.ecommerce_cart_switch = 1;

        }
        else{
            $rootScope.ecommerce_cart_switch = 0;
        }
    };



    $scope.login_page_active = function(){
        $("#header_main,#sidebar_main").addClass("uk-hidden");
        $("#page_content").removeAttr("id");
        $("body").addClass("login_page login_page_v2");
    };

    $scope.login_page_deactivate = function(){
        $("#header_main,#sidebar_main").removeClass("uk-hidden");
        $("#page_content").attr("id","page_content");
        $("body").removeClass("login_page login_page_v2");
    };



    $scope.login_check = function(){
        ///public page
        let page_name = Models.page_name($location,[2]);
        let root_page_name = Models.page_name($location);

        for (let p of public_pages){
            if (page_name === p || p === root_page_name){
                $rootScope.logged = 1;
                return true;
            }
        }

        if(!$rootScope.basic_info.logged_user_id){
            // $location.path("/login");
            // $rootScope.logged = 0;
            // return false;
        }
        else{
            $rootScope.logged = 1;
            return true;
        }
    };

    $scope.payment_check = function($rootScope,$location){
        // check company balance is available
        if (Number(Models.basic_info_by_key('company_balance',$rootScope)) <= 0){
            if ($scope.non_requirement_pages.indexOf(Models.page_name($location,[2])) === -1 || $scope.non_requirement_pages.indexOf(Models.page_name($location)) === -1 ){
                $location.path("/app-activation");
            }
        }
    };


    $scope.page_video = null;
    $scope.page_video_suggesion = function(){
        Models.get_page_videos($http,$rootScope,function (page_videos) {
            let page_video = Models.filter_in_array(page_videos,{url:Models.page_name($location)}) || Models.filter_in_array(page_videos,{url:Models.page_name($location,[2])});
            if (page_video){
                if (page_video.video_id !== ""){
                    $scope.page_video = 'https://www.youtube.com/embed/' + page_video.video_id + '?rel=0';

                    $timeout(function () {
                        $("#page_video_modal").on("show.uk.modal",function () {
                            $(this).find("iframe").attr("src",$scope.page_video);
                        });
                        $("#page_video_modal").on("hide.uk.modal",function () {
                            $(this).find("iframe").attr("src","about:blank");
                        });

                    })
                }

            }
            else{
                $scope.page_video = null;
            }
        });
    };


    $scope.page_controller = function(){
        $scope.login_page_deactivate();
        Models.offline_db_init($scope,$http,function () {
           $scope.$applyAsync(function () {
               Models.get_basic_info($http,$rootScope,function (basic_data) {
                   Models.get_main_menus($http,$rootScope,function (menu_list) {
                       if (Models.logged_user_type($rootScope) !== 'admin'){
                           menu_list.forEach(function (item) {
                               $scope.public_pages.push(item.link.split('/')[0]);
                           });
                       }



                       let page = Models.page_name($location);
                       let page_name = Models.page_name($location,[2]);
                       let controller_type = Models.logged_user_type($rootScope);

                       $scope.denied_page = function () {
                           $rootScope.page_access = 0;
                           $rootScope.denied_page_switch = 1;
                           $rootScope.document_switch = 0;
                           $rootScope.logged = 1;
                           return false;
                       };


                       $scope.access_open = function () {
                           $rootScope.page_access = 1;
                           $rootScope.logged = 1;
                           $rootScope.denied_page_switch = 0;
                       };



                       let logged_user_id = $rootScope.basic_info.logged_user_id;

                       let public_page = $scope.public_pages.indexOf(page_name);
                       let root_public_page = $scope.public_pages.indexOf(page);

                       if (controller_type === "admin"){
                           $scope.payment_check($rootScope,$location);
                       }

                       if (public_page !== -1){
                           $scope.access_open();
                           return false;
                       }
                       else if (root_public_page !== -1 ){
                           $scope.access_open();
                           return false;
                       }
                       else{
                           basic_data = $rootScope.basic_info;
                           if (controller_type === "system_designer"){
                               let root_initial_page = $scope.initial_pages.indexOf(page_name);
                               let initial_page = $scope.initial_pages.indexOf(page);
                               if ((initial_page === -1) && (root_initial_page === -1)){
                                   /// if branch not selected
                                   let logged_branch_id = basic_data.logged_branch_id;
                                   if (logged_branch_id === undefined){
                                       if ($scope.login_check()) {
                                           $location.path("/branch-error");
                                       }

                                   }
                               }
                           }
                           else{
                               /// if branch not selected
                               let root_initial_page = $scope.branch_less_pages.indexOf(page_name);
                               let initial_page = $scope.branch_less_pages.indexOf(page);
                               if ((initial_page === -1) && (root_initial_page === -1)){
                                   /// if branch not selected
                                   let logged_branch_id = basic_data.logged_branch_id;
                                   if (logged_branch_id === undefined){
                                       if ($scope.login_check()) {
                                           $location.path("/branch-error");
                                       }

                                   }
                               }

                           }
                       }




                       if (controller_type === "system_designer"){
                           return ;
                       }
                       else{
                           let software_info = basic_data.software_info;
                           if (software_info !== undefined){
                               let construction_mode = software_info.construction_mode;
                               if (construction_mode !== undefined){
                                   let status = construction_mode.active;
                                   if (status){
                                       $rootScope.construction_time = construction_mode.date +" "+ construction_mode.time;
                                       // console.log($rootScope.construction_time);
                                       if (Date.parse($rootScope.construction_time) > Date.now()) {
                                           $location.path('/construction-mode');
                                           let logged_user = $rootScope.basic_info.logged_user;
                                           if (logged_user!==undefined){
                                               let access_menus = logged_user.access_menus;
                                               if (access_menus !== undefined){
                                                   $rootScope.basic_info.logged_user.access_menus = [];
                                                   service.main_menu_reload();
                                               }
                                           }
                                       }

                                   }
                                   else{
                                       $rootScope.construction_time = null;
                                   }
                               }
                           }
                       }
                       if (page === "profile"){
                           $rootScope.logged = 1;
                           return ;
                       }
                       let user_access_menus = Models.user_access_menus($rootScope);
                       let get_access_keys = [];

                       if ($rootScope.basic_info !== undefined && user_access_menus !== undefined){
                           for (let x of user_access_menus){
                               get_access_keys.push(Number(x.value));
                           }
                           Models.get_main_menus($http,$rootScope,function (main_menus) {
                               let menu_info = Models.custom_filter(main_menus,"link",page_name);
                               if (menu_info !== undefined){
                                   let menu_id = menu_info.id;
                                   let exist = get_access_keys.indexOf(menu_id);
                                   if (exist === -1){
                                       $scope.denied_page();

                                   }
                                   else{
                                       $scope.access_open();
                                   }
                               }
                               // else if (menu_info === undefined) {
                               //     $scope.denied_page();
                               // }
                               else{
                                   $scope.access_open();
                               }
                           })
                       }
                       else if(user_access_menus === undefined){
                           $scope.denied_page();
                       }


                   });


               });
           }) ;
        });



    };
    $scope.sidebar_manage = function(){
        let window_width = $(window).width();
        if (window_width <= 1220){
            altair_main_sidebar.hide_sidebar();
        }
    };


    $scope.$on('$routeChangeStart', function($event, next, current,prev) {
        Models.ng_page_nivigation_on();
        let invoice_content_open = $("#document_form #invoice-form-content:visible").length;
        let page_name = Models.page_name($location,[2],$rootScope.previous_page_url);
        let leave_confirm = false;
        if (invoice_content_open && (page_name === "invoice" || page_name === "invoice/sale")){
            leave_confirm = true;
        }
        else if (invoice_content_open && (page_name === "recognition/stock_recognition")){
            leave_confirm = true;
        }

        if (leave_confirm){
            if (!confirm("The draft dosen't save yet, save draft.")) {
                // $rootScope.redirectable_url = $location.path();
                // $event.preventDefault();
            }
            else{
                $rootScope.redirectable_url = $location.path();
                $event.preventDefault();
                $("#document_form [data-button-name='save_draft']").eq(0).click();
            }
        }
        else{
            feature_set();
        }
        function feature_set(){
            if (Models.intervals.length){
                for (let item of Models.intervals){
                    clearInterval(item.id);
                }
            }
            if (Models.scanners.length){
                for (let item of Models.scanners){
                    item.stop();
                }
            }

            $scope.page_controller();
            $scope.sidebar_manage();
            Models.page_title_generator($location,$scope,$rootScope);
            /// destroy the before initiate data table for error handle of invoice/document page
            if ($( '#dt_tableHeeshab' ).length){
                if ($( '#dt_tableHeeshab' ).dataTable !== undefined){
                    let table = $( '#dt_tableHeeshab' ).dataTable().api();
                    if (table.context.length){
                        table.destroy();
                    }
                }

            }

        }

    });
    $scope.$on('$routeChangeSuccess', function($event, next, current) {
        $rootScope.previous_page_url = $location.path();
        $rootScope.redirectable_url = "";
        $("body").click();
        $timeout(function () {
            Models.active_menu($location,true);
        });
        $("#page_content").removeClass("left-margin-remove-small");

        $rootScope.search_switch = 0;
        $rootScope.shortcut_important_list_switch = 0;
        $rootScope.document_switch = 0;
        $rootScope.public_document_view = 0;
        if (!Models.connection && Models.offline_switch){
            setConnected(false);
        }
        if (Models.connection){
            let page_name = Models.page_name($location,[2]);
            let other = {
                data:{
                    page:page_name
                }
            };
            Models.request_sender($http,"post","add_routed_history",function (response) {

            },[],other);

            Models.get_basic_info($http,$rootScope,function (basic_data) {
                $rootScope.ecommerce_mode_checker();
                $rootScope.footer_init_permission_checker();
                $scope.page_video_suggesion();

                // Models.script_load('static/app/assets/js/ng-functions/user-location-activity.js',function () {
                //     $timeout(function () {
                //         Models.user_location_activity($http,$scope,$rootScope);
                //     });
                //
                // });


            });
        }

        setTimeout(function () {
            Models.ng_page_nivigation_off();
        },500);


        $(window).animate({ scrollTop: 0 }, 200);



    });

}]);


// Home page
app.controller("test",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {
    Models.init_requirement();
    let elem = $('#price_required').data("ObjSwitchery");
    $('#price_required').change(function () {
        // console.los("dfd");
    })
    // console.log(elem);
}]);


// Shortcut important list like items,customer,invoices in secondary sidebar
app.controller("shortcut_important_list",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {
    $scope.shortcut_list_on = function () {
        altair_secondary_sidebar.init();
        // console.log("side initiage");
    }
}]);

// Help
app.controller("help",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {
    $timeout(function () {
        altair_md.video_player();
    });
}]);

Models.multiple_script_loader([
    "static/app/assets/js/ng-functions/utilities/filter.js",
    "static/app/assets/js/ng-functions/utilities/service.js",
    "static/app/assets/js/ng-functions/utilities/directive.js",
],function () {
    angular.bootstrap(document, ['heeshab']);
});


