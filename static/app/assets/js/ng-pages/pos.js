// POS
app.register.controller("pos",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {

    $scope.limit = '50';
    $scope.total = 0;
    $scope.skip = 0;
    $scope.query_data = {
        pos:true
    };
    $scope.next_load = 1;
    $scope.collection_name = "branch_items";
    $scope.rows = [];
    $scope.rootScope = $rootScope;
    $scope.layout_type = $routeParams.layout;
    $rootScope.search_switch = true;
    /// mobile pos
    $rootScope.shortcut_important_list_switch = 1;
    $scope.doc_type = 'invoice';
    $scope.document_sub_type = 'sale';

    Models.pos_resource(function () {
        $scope.$applyAsync(function () {
            $rootScope.search_bar_init = function(){
                $scope.pos_switch = false;
                Models.get_basic_info($http,$rootScope,function (data) {
                    $scope.software_info = Models.software_info($rootScope);

                    $scope.payment_selectize_init = function(){
                        let payment_template = $("#payment_form_template").html();

                        if (payment_template !== undefined){
                            $(".payment-form").html(Models.compiler(payment_template,{
                                payment_amount:data.payment_amount,
                                payment_switch:data.payment_switch,
                                bank_reconciliation:0,
                            }));
                            Models.payment_selectize($http,$scope);

                        }

                        Models.customer_vendor_finder($http,$rootScope,{
                            key_name:'customer',
                            user_type:'customer',
                            element:".user-selector",
                            shortcut_tooltip:false,

                        },$scope);
                    };
                    $scope.items_load = function(){
                        $scope.contact_list_init = function(){
                            Models.request_data_load($http,$scope,$rootScope,$timeout,function (data) {
                                $timeout(function () {
                                    $scope.first_load = true;
                                    Models.scroll_finish(".products",function () {
                                        $scope.$apply(function () {
                                            $scope.contact_list_load(function () {
                                            });
                                        });
                                    });

                                });
                            })
                        };
                        $scope.contact_list_load = function(call_back=function () {}){
                            Models.request_data_load($http,$scope,$rootScope,$timeout,function (data) {
                                call_back(data);
                            });
                        };

                        $scope.contact_list_init();


                        $timeout(function () {
                            altair_main_header.init();
                            Models.init_requirement();
                        });

                        $scope.search_value = "";
                        $rootScope.product_search = function () {
                            $scope.search_value = $(".header_main_search_input").val();
                            if ($scope.search_value.length >= 0){
                                $scope.query_data.search_keyword = $scope.search_value;
                                $scope.rows = [];
                                $scope.skip = 0;
                                $scope.next_load = 1;
                                $scope.contact_list_load();
                            }

                        };
                    };
                    $scope.load_cart =  function(){

                        // for cart
                        $rootScope.cart_switch = 1;
                        $scope.rows = [];
                        $scope.cart = [];
                        $scope.products_switch = 1;
                        let before_item = [];
                        let cookies = Cookies.getJSON();
                        // console.log(cookies);
                        for (let x in cookies){
                            if(x !== 'PHPSESSID' && x !== 'holds' && x !== 'logged_user_id'){
                                before_item.push(x);
                            }
                        }

                        Models.request_sender($http,"get","cart_items",function (response) {
                            for (let branch_item_id of before_item){
                                let item = Models.filter_in_array(response.data,{branch_item_id:branch_item_id});
                                if (item){
                                    let cart_ob = cookies[branch_item_id];
                                    item.quantity = cart_ob.quantity;
                                    $scope.cart.push(item);
                                }
                                else{
                                    Cookies.remove(branch_item_id);
                                }
                            }

                            $scope.calculate();
                            $scope.items_load_switch = 1;
                            $timeout(function () {
                                $scope.items_load();

                            });

                        },["'"+before_item+"'"]);

                        $scope.add_to_cart = function(branch_item_id,$event=0){
                            if ($event){
                                $event.stopImmediatePropagation();
                            }
                            Models.add_to_cart($rootScope,$scope, branch_item_id);
                            // console.log($scope.products);
                        };
                        $scope.delete_cart_item = function($index,branch_item_id){
                            $scope.cart.splice($index, 1);
                            Cookies.remove(branch_item_id);
                            $scope.calculate();
                        };
                        $scope.left_to_cart = function(branch_item_id,$event){
                            $event.stopImmediatePropagation();
                            let index = Models.index_number($scope.cart,"branch_item_id",branch_item_id);
                            let item = $scope.cart[index];
                            let before_quantity = item.quantity;
                            let net_quantity = Number(before_quantity)-1;
                            if(net_quantity > 0 ){
                                Models.add_to_cart($rootScope,$scope, branch_item_id,net_quantity,true);
                            }
                            else{
                                $scope.delete_cart_item(index,branch_item_id);
                            }

                        };


                        $scope.total_amount = 0;
                        $scope.total_item = 0;
                        $scope.calculate = function(){
                            let cart_items = $scope.cart;
                            let calculation = Models.invoice_bill_calculation($scope,true,cart_items);
                            let calculate_data = calculation.calculation();
                            $scope.grand_total = calculate_data.grand_total;
                            $scope.actual_total_price = calculate_data.actual_total_price;
                            $scope.total_item = cart_items.length;
                            $scope.net_payable_amount = calculate_data.net_payable_amount;
                            $scope.round_amount = calculate_data.round_amount;
                            $scope.total_vat = calculate_data.total_vat;
                            $scope.discount = calculate_data.discount;
                            $scope.offer_discount = calculate_data.offer_discount;
                            $scope.total_bonus_amount = calculate_data.total_bonus_amount;
                            // $('.odometer').html($scope.total_amount);


                            Models.init_requirement();
                            if (!cart_items.length){
                                Models.cart_size();
                            }



                        };
                        $scope.clear_cart = function(){
                            for (let item of $scope.cart){
                                Cookies.remove(item.branch_item_id);
                            }
                            $scope.cart = [];
                            $("[name='discount']").val("");
                            $scope.calculate();
                            Models.init_requirement();
                        };
                        //
                        // $scope.hold_rows = [];
                        // $scope.add_to_hold = function(){
                        //     let discount = $("[name='discount']").val();
                        //     let cart_name = $("[name='cart_name']").val();
                        //     let discount_type = $(".pos-discount-type button.uk-active").attr("data-type");
                        //     let user_id = $(".cart-user-search").val();
                        //     let items = {};
                        //     for(let item of $scope.cart){
                        //         items[item.branch_item_id] = item.quantity;
                        //     }
                        //     let hold_data = {
                        //         items:items,
                        //         discount:discount,
                        //         discount_type:discount_type,
                        //         user_id: user_id,
                        //         name:cart_name
                        //     };
                        //     let holds = $scope.holds();
                        //     holds.push(hold_data);
                        //     Cookies.set("holds",holds);
                        //     $scope.clear_cart();
                        //     Models.notify("Added in hold");
                        //     $scope.hold_rows_details_data();
                        //     let user_selector_1 = $(".cart-user-search").get(0).selectize;
                        //     user_selector_1.setValue("");
                        //
                        // };
                        // $scope.holds = function(){
                        //     let holds = [];
                        //     let hold_cookies = Cookies.getJSON("holds");
                        //     if (hold_cookies !== undefined){
                        //         holds = hold_cookies;
                        //     }
                        //     return holds;
                        // };
                        //
                        // $scope.hold_rows_details_data = function(){
                        //     $scope.hold_rows = [];
                        //     let branch_item_ids = [];
                        //     let user_ids = [];
                        //     for (let item of $scope.holds()){
                        //         branch_item_ids = branch_item_ids.concat(Object.keys(item.items));
                        //         user_ids.push(item.user_id);
                        //     }
                        //     Models.request_sender($http,"get","cart_users",function (response) {
                        //         let users = response.find_data;
                        //
                        //         Models.request_sender($http,"get","cart_items",function (response) {
                        //             let finds = response.find_data;
                        //             for(let item of $scope.holds()){
                        //                 let item_keys = Object.keys(item.items);
                        //                 let items_data = [];
                        //                 for (let branch_item_id of item_keys){
                        //                     let item_info = Models.filter_in_array(finds,{branch_item_id:branch_item_id});
                        //                     item_info.quantity = item.items[branch_item_id];
                        //                     items_data.push(item_info);
                        //                 }
                        //                 item.items_data = items_data;
                        //                 let user_info = Models.filter_in_array(users,{user_id:item.user_id});
                        //                 item.user_info = user_info;
                        //                 $scope.hold_rows.push(item);
                        //             }
                        //
                        //
                        //         },["'"+branch_item_ids+"'"]);
                        //
                        //
                        //
                        //     },["'"+user_ids+"'"]);
                        //
                        //
                        // };
                        //
                        // $scope.hold_rows_details_data();
                        // $scope.restore_in_cart = function($index){
                        //     let hold_data = $scope.hold_rows[$index];
                        //     if (hold_data !== undefined){
                        //         if (hold_data.user_info){
                        //             hold_data.user_info.label = hold_data.user_info.name;
                        //             hold_data.user_info.value = hold_data.user_info.user_id;
                        //             $(".cart-actions").each(function () {
                        //                 let user_selector = $(this).find(".cart-user-search").get(0).selectize;
                        //                 user_selector.addOption(hold_data.user_info);
                        //                 user_selector.setValue(hold_data.user_info.user_id);
                        //             });
                        //
                        //         }
                        //         $timeout(function () {
                        //             $scope.clear_cart();
                        //             $("[name='discount']").val(hold_data.discount);
                        //             $(".pos-discount-type button").removeClass("uk-active");
                        //             $(".pos-discount-type button[data-type='"+hold_data.discount_type+"']").addClass("uk-active");
                        //
                        //             for(let cart_item of hold_data.items_data){
                        //                 Cookies.set(cart_item.branch_item_id,{"quantity": cart_item.quantity});
                        //             }
                        //             $scope.cart = hold_data.items_data;
                        //             $scope.calculate();
                        //             Models.init_requirement();
                        //             let holds = $scope.holds();
                        //             holds.splice($index,1);
                        //             Cookies.set("holds",holds);
                        //             $scope.hold_rows_details_data();
                        //         });
                        //
                        //
                        //     }
                        //     else{
                        //         Models.notify("Hold data undefined");
                        //     }
                        // };
                        //
                        // //// sales list
                        // $scope.sales_other = {};
                        // $scope.sales_function_name = "documents";
                        // $scope.sales_limit = 10;
                        // $scope.sales_skip = 0;
                        // $scope.sales_rows = [];
                        // $scope.sales_total = 0;
                        // $scope.sales_other.data = {
                        //     document_type:"invoice",
                        //     type_option: "cash_sale"
                        // };
                        // // initiate common function
                        // $scope.sales_load_data = function(call_back=function () {}){
                        //     Models.sales_load_data_with_limit($http,$scope,$timeout,function (data) {
                        //         call_back(data);
                        //     });
                        //
                        // };
                        // $scope.sales_list_maker = function(call_back,empty_call_back=function () {}){
                        //     Models.sales_load_data_with_limit_total_counter($http,$scope,function (data) {
                        //         let total = data.total;
                        //         $scope.sales_total = total;
                        //         if (total){
                        //             $scope.sales_load_data(function (data) {
                        //                 call_back(data);
                        //             })
                        //         }
                        //         else{
                        //             empty_call_back();
                        //         }
                        //
                        //
                        //     })
                        // };
                        // $scope.sales_list_maker(function () {});
                        // /// document delete
                        // $("#page_content").on("click",".sales-delete",function () {
                        //     let document_id = $(this).attr("data-id");
                        //     $scope.document_sub_type = "cash_sale";
                        //     let other = {};
                        //
                        //     Models.confirm(function () {
                        //         Models.request_sender($http,"other","document_deleter",function (data) {
                        //             if (data.status){
                        //                 let index = Models.index_number($scope.sales_rows,"document_id",document_id);
                        //                 if (index !== -1){
                        //                     $scope.sales_rows.splice(index,1);
                        //                 }
                        //                 else{
                        //                     Models.notify("Delete row item not found");
                        //                 }
                        //                 Models.notify("Delete done");
                        //                 Models.document_delete_in_offline_by_response(Number(data.document_row_id),$rootScope);
                        //             }
                        //         },["'"+document_id+"'","'"+$scope.document_sub_type+"'"]);
                        //     });
                        //
                        // });
                        //
                        // $("#page_content").on("click",".user-save",function (e) {
                        //     e.stopImmediatePropagation();
                        //
                        //     let user_action_parent = $(e.target).closest(".cart-actions");
                        //     let user_type = "customer";
                        //     let user_form = user_action_parent.find(".new-user-form");
                        //     let name_field = user_form.find("[name='name']");
                        //     let address_line_1_field = user_form.find("[name='address_line_1']");
                        //     let mobile_field = user_form.find("[name='mobile']");
                        //
                        //     let name = name_field.val();
                        //     let address_line_1 = address_line_1_field.val();
                        //     let mobile = mobile_field.val();
                        //
                        //     let other = {
                        //         data:{
                        //             name:name,
                        //             address_line_1:address_line_1,
                        //             mobile:mobile,
                        //             active:1,
                        //             from_pos:1
                        //         }
                        //     };
                        //
                        //     Models.request_sender($http,"post","add_customer_vendor",function (data) {
                        //         if (data.status){
                        //             Models.insert_customer_data_by_response_in_offline(data,$rootScope);
                        //
                        //             let member_id = data.member_id;
                        //             let other = {
                        //
                        //             };
                        //             Models.request_sender($http,"get","customer_vendor_info",function (data) {
                        //                 if (data.user_id !== undefined) {
                        //                     let user_selectize = user_action_parent.find(".cart-user-search").get(0).selectize;
                        //                     let user_name = data.name;
                        //                     data.label = user_name;
                        //                     data.value = data.user_id;
                        //                     user_selectize.removeOption(user_name);
                        //                     user_selectize.addOption(data);
                        //                     user_selectize.setValue(data.user_id);
                        //                     name_field.val("");
                        //                     address_line_1_field.val("");
                        //                     mobile_field.val("");
                        //                     user_form.addClass("uk-hidden");
                        //
                        //                     let template = $(".user-template").html();
                        //                     let compile = Handlebars.compile(template)(data);
                        //                     user_action_parent.find(".user-info").html(compile);
                        //                 }
                        //                 else{
                        //                     Models.notify("user info not found");
                        //                 }
                        //             },["'"+member_id+"'",true]);
                        //         }
                        //
                        //         // console.log(data);
                        //     },["'"+user_type+"'"],other);
                        // });
                        // $("#page_content").on("click",".user-cancel",function (e) {
                        //     let user_action_parent = $(e.target).closest(".cart-actions");
                        //     let user_form = user_action_parent.find(".new-user-form");
                        //     let user_selectize = user_action_parent.find(".cart-user-search").get(0).selectize;
                        //     let options = Models.get_list_from_selectize(user_selectize);
                        //     user_selectize.setValue("");
                        //     $(".user-info").html("");
                        //     for (let item of options){
                        //         let user_id = item.user_id;
                        //         let value = item.value;
                        //         if (user_id === undefined){
                        //             user_selectize.removeOption(value);
                        //         }
                        //     }
                        //
                        //     user_form.addClass("uk-hidden");
                        // });
                        //
                        // $("#page_content").on("show.uk.dropdown",".hold-dropdown",function () {
                        //     // next hold
                        //     let total_hold = $scope.holds().length+1;
                        //     $(".hold-form [name='cart_name']").val("Hold "+total_hold);
                        //     Models.init_requirement();
                        // });
                        //
                        // $("#page_content").on("change keyup",".quantity",function () {
                        //     let quantity = Number($(this).val());
                        //     let branch_item_id = $(this).closest("tr").attr("data-id");
                        //
                        //     $scope.$apply(function () {
                        //         $scope.products = $rootScope.products;
                        //         Models.add_to_cart($rootScope,$scope, branch_item_id,quantity,true);
                        //     });
                        // });
                        $("#page_content").on("click",".cart .discount-type button",function (e) {
                            $scope.$apply(function () {
                                $scope.calculate();
                            });
                        });
                        $("#page_content").on("keyup",".cart [name='discount']",function () {
                            $scope.$apply(function () {
                                $scope.calculate();
                            });
                        });
                        // $scope.submit = function($event){
                        //     let logged_user_type = Models.logged_user_type($rootScope);
                        //     if (!Models.logged_user_id($rootScope)){
                        //         Models.notify("Your are not logged yet!. <a href='login'>Login</a> required, if you want to checkout");
                        //         return;
                        //     }
                        //     let cart_actions = $($event.target).closest(".cart-actions");
                        //     let form = cart_actions.find(".checkout-form");
                        //     let other = {
                        //         form_name:form,
                        //         data:{
                        //             type_option:"cash_sale",
                        //             document_sub_type:"cash_sale",
                        //             document_type:"invoice",
                        //         }
                        //     };
                        //     let bank_id_selectize = cart_actions.find(".payment-method-selectize").get(0).selectize;
                        //     let options = Models.get_list_from_selectize(bank_id_selectize);
                        //     let bank_id = bank_id_selectize.getValue();
                        //     if (bank_id === ""){
                        //         Models.notify("Select payment method");
                        //         return;
                        //     }
                        //     // get this bank info
                        //     let bank_info = Models.custom_filter(options,"value",bank_id);
                        //     if (bank_info !== undefined){
                        //         let type_name = bank_info.type;
                        //         other.data.bank_type = type_name;
                        //         other.data.payment_mode = type_name;
                        //     }
                        //     else{
                        //         Models.notify("Bank type undefined");
                        //         return ;
                        //     }
                        //
                        //     let user_selector,user_selectize;
                        //     let user_id = "";
                        //     user_selector = cart_actions.find(".cart-user-search");
                        //     if (user_selector.length){
                        //         user_selectize = user_selector.get(0).selectize;
                        //         user_id = user_selectize.getValue();
                        //         other.data.receiver_id = user_id;
                        //     }
                        //     let data_list = [];
                        //     for (let item of $scope.cart){
                        //         let rate = item.selling_price;
                        //         if (item.offer_price > 0){
                        //             rate = item.offer_price;
                        //         }
                        //         data_list = data_list.concat([
                        //             {
                        //                 name:"branch_item_id[]",
                        //                 value: item.branch_item_id
                        //             },
                        //             {
                        //                 name:"rate[]",
                        //                 value: rate
                        //             },
                        //             {
                        //                 name:"quantity[]",
                        //                 value: item.quantity
                        //             },
                        //             {
                        //                 name:"item_unit[]",
                        //                 value: item.default_unit_id
                        //             },
                        //             {
                        //                 name:"commission[]",
                        //                 value: 0
                        //             },
                        //
                        //         ]);
                        //
                        //     }
                        //     other.data_list = data_list;
                        //     let discount = $(".calculation").find("[name='discount']").val();
                        //     let discount_type = $(".discount-type .uk-active").attr("data-type");
                        //     other.data.discount = discount;
                        //     other.data.discount_type = discount_type;
                        //     $(".pos-payment-button").text("Loading...");
                        //     $scope.rootScope = $rootScope;
                        //     Models.request_sender($http,"post","order",function (response) {
                        //         if(response.status){
                        //             $(".pos-payment-button").text("Done");
                        //             $scope.clear_cart();
                        //             let net_item_stocks = response.stock_updates;
                        //             for (let item of net_item_stocks){
                        //                 let index = Models.index_number($scope.rows,"branch_item_id",item.branch_item_id);
                        //                 if (index !== -1){
                        //                     if (Number(item.stock)){
                        //                         $scope.rows[index].stock = item.stock;
                        //                     }
                        //                     else{
                        //                         $scope.rows.splice(index,1);
                        //                     }
                        //
                        //                 }
                        //             }
                        //             // $rootScope.bag_switch();
                        //             if (user_selector.length){
                        //                 user_selectize.setValue("");
                        //             }
                        //             Models.insert_invoice_bill_data_by_response_in_offline(response,$rootScope);
                        //
                        //             let pos_print_active = Models.software_setting_by_key("pos",$rootScope);
                        //             if (pos_print_active){
                        //                 let document_id = response.data.document_id;
                        //                 let form_data = Models.form_data_maker("",{document_id:document_id});
                        //                 if (Models.connection){
                        //                     Models.$http($http,form_data,function (data) {
                        //                         let print_setting = Models.user_setting_by_key("pos_print",$rootScope);
                        //                         if (typeof data == "object"){
                        //                             Models.informer(data);
                        //                         }
                        //                         else{
                        //                             if(print_setting){
                        //                                 if (print_setting.printer_type === "mobile_bluetooth"){
                        //                                     window.location.href = data;
                        //                                 }
                        //                                 else{
                        //                                     Models.server_response(data);
                        //                                 }
                        //
                        //                             }
                        //                             else{
                        //                                 Models.notify("Pos print setting not found");
                        //                             }
                        //                         }
                        //                     },true,"pos-print",false);
                        //                 }
                        //                 else{
                        //                     Models.notify("Done and connection required for pos print");
                        //                 }
                        //
                        //             }
                        //         }
                        //         else{
                        //             $(".pos-payment-button").text("Failed");
                        //         }
                        //     },[],other,$scope);
                        // };
                        // $scope.payment_method_init = function () {
                        //     /// payment method
                        //     if ($(".payment-method-selectize").length){
                        //         $scope.customer_payments = false;
                        //         let branch_id = null;
                        //         let customer_payments = $scope.customer_payments;
                        //         Models.custom_selectize(".payment-method-selectize",{
                        //             onInitialize: function () {
                        //                 let selectize = this;
                        //                 Models.get_bank_cashes($http,$rootScope,function (data) {
                        //
                        //                     for (let item of data){
                        //                         let new_object = new Object();
                        //                         Object.assign(new_object,item);
                        //                         if (!item.account_number){
                        //                             item.account_number = '';
                        //                         }
                        //                         if (item.type === "cash"){
                        //                             new_object.account_number = "";
                        //                         }
                        //                         else{
                        //                             new_object.account_number = "Ac: "+item.account_number;
                        //                         }
                        //
                        //                         new_object.label = item.name;
                        //                         new_object.value = item.bank_id;
                        //                         selectize.addOption(new_object);
                        //                         if (item.type === "cash"){
                        //                             selectize.setValue(item.bank_id,"silent");
                        //                         }
                        //
                        //
                        //                     }
                        //
                        //                 },branch_id,customer_payments,true);
                        //
                        //             },
                        //             onChange:function (value) {
                        //                 let instance = this;
                        //                 let bank_reconciliation_checkbox = $("#bank_reconciliation");
                        //                 let mobile_bank_reconciliation_checkbox = $("#mobile_bank_reconciliation");
                        //                 mobile_bank_reconciliation_checkbox.iCheck("uncheck");
                        //                 bank_reconciliation_checkbox.iCheck("uncheck");
                        //                 let reconciliation_required = false;
                        //                 if ($scope.customer_payments){
                        //                     reconciliation_required = true;
                        //                 }
                        //                 else if ($scope.public_view){
                        //                     reconciliation_required = true;
                        //                 }
                        //
                        //                 let bank_id_selectize = this;
                        //                 let options = Models.get_list_from_selectize(bank_id_selectize);
                        //                 let bank_id = bank_id_selectize.getValue();
                        //                 // get this bank info
                        //                 let bank_info = Models.custom_filter(options,"value",bank_id);
                        //                 if (bank_info !== undefined){
                        //                     let type_name = bank_info.type;
                        //                     Models.payment_details_switch(type_name,reconciliation_required);
                        //                 }
                        //                 else{
                        //                     // Models.notify("Bank type undefined");
                        //                 }
                        //                 let other_payment_select = $("select.payment-method-selectize").not(instance.$input);
                        //                 if (other_payment_select.length){
                        //                     let other_payment_selectize = other_payment_select.get(0).selectize;
                        //                     if (bank_info !== undefined){
                        //                         other_payment_selectize.addOption(bank_info);
                        //                     }
                        //                     other_payment_selectize.setValue(value,"silent");
                        //                 }
                        //
                        //                 UIkit.dropdown(".pos-payment-button [data-uk-dropdown]",{mode:'click',pos:'bottom-left'}).show();
                        //                 Models.init_requirement();
                        //                 $(".reconciliation-box [name='note']").closest(".uk-width-medium-1-1").addClass("uk-margin-top");
                        //
                        //             },
                        //             render: {
                        //                 option: function(data, escape) {
                        //                     return  '<div class="option">' +
                        //                         '' + escape(data.name) +
                        //                         '<span class="uk-display-block account-number">' + escape(data.account_number) + '</span>' +
                        //                         '</div>';
                        //                 },
                        //                 item: function(data, escape) {
                        //                     return '<div class="item">' +
                        //                         '' + escape(data.name) +
                        //                         '<span class="uk-display-block account-number">' + escape(data.account_number) + '</span>' +
                        //                         '</div>';
                        //                 }
                        //             },
                        //         });
                        //     }
                        // };

                        $timeout(function () {
                            Models.cart_size();
                            Models.cart_items_columns_manage();
                            $scope.payment_selectize_init();

                        },1000);

                        $(window).resize(function () {
                            Models.cart_size();
                        });

                        $(".cart .uk-overflow-container").resize(function () {
                            Models.cart_items_columns_manage();
                        });
                        // logged_user_id = Models.logged_user_id($rootScope);
                        // logged_user_type = Models.logged_user_type($rootScope);
                        // if (logged_user_id && logged_user_type !== "worker"){
                        //     $rootScope.user_chooser = true;
                        // }
                        // $scope.cart_user_search = function(){
                        //     Models.custom_selectize(".cart-user-search",{
                        //         searchField: ['label','value','member_id','company_name'],
                        //         create:function(input) {
                        //             return {
                        //                 value: input,
                        //                 label: input,
                        //                 name: input,
                        //                 mobile: $(".new-user-form #mobile").val(),
                        //             }
                        //         },
                        //         onInitialize:function () {
                        //             let that = this;
                        //             let instance = this;
                        //             Models.get_document_save_customers($rootScope,function (data) {
                        //                 let users = data;
                        //
                        //                 for (let user_info of users){
                        //                     user_info.label = user_info.name;
                        //                     user_info.value = user_info.user_id;
                        //                     that.addOption(user_info);
                        //                 }
                        //                 if (!users.length){
                        //                     let user_type = "customer";
                        //                     Models.request_sender($http,"get","estimate_customer_vendors",function (data) {
                        //                         // console.log(data);
                        //                         let other_user_selectize = null;
                        //                         let other_user_select = $("select.cart-user-search").not(instance.$input);
                        //
                        //                         if (other_user_select.length) {
                        //                             other_user_selectize = other_user_select.get(0).selectize;
                        //                         }
                        //
                        //                         if (data.find_data !== undefined){
                        //                             for (let user_info of data.find_data){
                        //                                 $rootScope.document_save_customers.push(user_info);
                        //                                 user_info.label = user_info.name;
                        //                                 user_info.value = user_info.user_id;
                        //                                 that.addOption(user_info);
                        //                                 if (other_user_selectize){
                        //                                     other_user_selectize.addOption(user_info);
                        //                                 }
                        //
                        //                             }
                        //                             // that.refreshOptions();
                        //                         }
                        //
                        //                     },["'"+user_type+"'","''"]);
                        //                 }
                        //             });
                        //         },
                        //         onType:function (value) {
                        //             let that = this;
                        //             let instance = this;
                        //             let user_id = "";
                        //             if (!that.currentResults.total){
                        //                 let user_type = "customer";
                        //                 Models.request_sender($http,"get","estimate_customer_vendors",function (data) {
                        //                     // console.log(data);
                        //                     let other_user_selectize = null;
                        //                     let other_user_select = $("select.cart-user-search").not(instance.$input);
                        //
                        //                     if (other_user_select.length) {
                        //                         other_user_selectize = other_user_select.get(0).selectize;
                        //                     }
                        //
                        //                     if (data.find_data !== undefined){
                        //                         for (let user_info of data.find_data){
                        //                             $rootScope.document_save_customers.push(user_info);
                        //                             user_info.label = user_info.name;
                        //                             user_info.value = user_info.user_id;
                        //                             that.addOption(user_info);
                        //                             if (other_user_selectize){
                        //                                 other_user_selectize.addOption(user_info);
                        //                             }
                        //
                        //                         }
                        //                         that.refreshOptions();
                        //                     }
                        //
                        //                 },["'"+user_type+"'","'"+value+"'"]);
                        //             }
                        //
                        //         },
                        //         render: {
                        //             option: function(data, escape) {
                        //                 return  '<div class="option">' +
                        //                     '' + escape(data.name) +
                        //                     '<span class="uk-display-block mobile-number">' + escape(data.mobile) + '</span>' +
                        //                     '</div>';
                        //             },
                        //             item: function(data, escape) {
                        //                 return '<div class="item">' +
                        //                     '' + escape(data.name) +
                        //                     '<span class="uk-display-block mobile-number">' + escape(data.mobile) + '</span>' +
                        //                     '</div>';
                        //             }
                        //         },
                        //         onChange:function (value) {
                        //             let instance = this;
                        //             let options = Models.get_list_from_selectize(this);
                        //             let icon_content = '<i class="material-icons">person_add</i>';
                        //             let filter = Models.filter_in_array(options,{user_id:value});
                        //
                        //             let other_user_select = $("select.cart-user-search").not(instance.$input);
                        //             let cart_action_parent = $(instance.$input).closest(".cart-actions");
                        //             if (other_user_select.length){
                        //                 let other_user_selectize = other_user_select.get(0).selectize;
                        //                 if (filter){
                        //                     other_user_selectize.addOption(filter);
                        //                 }
                        //                 other_user_selectize.setValue(value,"silent");
                        //             }
                        //
                        //             if (value !== ""){
                        //                 if (filter){
                        //                     icon_content = "<img src='"+filter.image+"' class='user-search-image'>";
                        //                 }
                        //                 Models.add_self_payment_method();
                        //             }
                        //             else{
                        //                 Models.remove_self_payment_method();
                        //             }
                        //             $(".add-cart-user").children("span").html(icon_content);
                        //
                        //
                        //             /// new user generate
                        //             let user_info = Models.custom_filter(options,"user_id",value);
                        //             if (user_info !== undefined){
                        //                 let template = $(".user-template").html();
                        //                 let compile = Handlebars.compile(template)(user_info);
                        //                 $(".user-info").html(compile);
                        //                 if (value === ""){
                        //                     $(".user-info").html("");
                        //                 }
                        //
                        //             }
                        //             else{
                        //                 if (value !== ""){
                        //                     let user_form = cart_action_parent.find(".new-user-form");
                        //                     user_form.removeClass("uk-hidden");
                        //                     let name_field = user_form.find("[name='name']");
                        //                     name_field.val(value);
                        //                     altair_uikit.reinitialize_grid_margin();
                        //                     Models.update_inputs();
                        //                     name_field.focus();
                        //                     $(".user-info").html("");
                        //                 }
                        //
                        //             }
                        //             if (value === ""){
                        //                 $(".user-info").html("");
                        //             }
                        //
                        //             if (value !== ''){
                        //                 let dropdown_element = cart_action_parent.find(".add-cart-user[data-uk-dropdown]");
                        //                 UIkit.dropdown(dropdown_element,{pos:'top-right',mode:'click'}).show();
                        //
                        //             }
                        //
                        //         }
                        //     });
                        // };
                        //
                        // $(document).pos({
                        //     scan_dependencies: ".cart"
                        // });
                        // $(document).on('scan.pos.barcode', function(event){
                        //     let barcode = event.code;
                        //     $("[name='barcode']").val(event.code);
                        //     Models.request_sender($http,"get","item_info",function (item_info) {
                        //         let branch_item_id = item_info.branch_item_id;
                        //         if (branch_item_id !== undefined){
                        //             Models.add_to_cart($rootScope,$scope,branch_item_id,1,replace=false,item_info);
                        //             $("[name='barcode']").val("");
                        //         }
                        //     },["'"+barcode+"'",true]);
                        // });
                        // // $rootScope.bag_open();
                        // $timeout(function () {
                        //     $("[name='barcode']").focus();
                        // },500);
                        //
                        //
                        // altair_secondary_sidebar.init(true,function () {
                        //     let active_tab_type = $("#tabbed_sidebar").children("li.uk-active").find("a").attr("data-type");
                        //     let sale_item_shown = $(".sales ul li.item-shown").length;
                        //     if (active_tab_type === "sales" && !sale_item_shown){
                        //         $scope.sales_load_data(function () {
                        //
                        //         });
                        //     }
                        // });
                        //
                        // /// .sales
                        // let side_bar_list_instance = Models.side_bar_list_init();
                        //
                        // // $("#page_content").on("change.uk.tab","#tabbed_sidebar",function (event,active) {
                        // //     let tab_name = active.find("a").attr('data-type');
                        // //     console.log(tab_name);
                        // //
                        // // });
                        //
                        // side_bar_list_instance.init({
                        //     expandDependency: ".item-option",
                        //     onExpand:function (element) {
                        //         element.find(".rotate_initialize").addClass("reverse_rotation");
                        //         element.addClass("mail-box-item-shown");
                        //         element.find(".md-card-list-item-subject").addClass("initial");
                        //
                        //         if (element.closest(".sales").length){
                        //
                        //             let document_id = element.attr("data-document-id");
                        //             $scope.doc_type = "invoice";
                        //             $scope.document_sub_type = "cash_sale";
                        //             Models.get_document($http,$scope,document_id,function (document) {
                        //                 if (document.document_row_id !== undefined){
                        //                     let template = $(".sales-info-template").html();
                        //                     if (template !== undefined){
                        //                         let compile = Models.compiler(template,document);
                        //                         element.find(".md-card-list-item-content").html(compile);
                        //                     }
                        //                 }
                        //                 else{
                        //                     element.find(".md-card-list-item-content").html("<h4 class='uk-text-center'>Sale details not found</h4>");
                        //                 }
                        //             });
                        //         }
                        //     },
                        //     onContact:function (element) {
                        //         element.find(".rotate_initialize").removeClass("reverse_rotation");
                        //         element.removeClass("mail-box-item-shown");
                        //         element.find(".md-card-list-item-subject").removeClass("initial");
                        //
                        //     },
                        //
                        // });

                    };

                    Models.request_sender($http,"get","settings_by_controller",function (response) {
                        $scope.user_settings = response.data;
                        if ($scope.layout_type === undefined){
                            $scope.layout_type = $scope.user_settings.pos_layout_type;
                        }

                        else{
                            let update_other = {
                                data:{
                                    "type": "pos_layout",
                                    "value": $scope.layout_type
                                }
                            };
                            Models.request_sender($http,"update","user_setting_update",function (response) {

                            },[],update_other);
                        }

                        $timeout(function () {
                            if ($scope.layout_type === "list"){
                                $scope.edit_item = function($event){
                                    let form = $($event.target);
                                    let branch_item_id = form.attr("data-id");
                                    let other = {
                                        form_name:form,
                                        data:{
                                            branch_item_id:branch_item_id
                                        }
                                    };

                                    Models.request_sender($http,"update","edit_item_from_pos",function (response) {
                                        if (response.status){
                                            let index_in_rows = Models.index_number($scope.rows,"branch_item_id",branch_item_id);
                                            if (index_in_rows !== -1){
                                                if (response.data !== undefined){
                                                    let merge = Object.assign($scope.rows[index_in_rows],response.data);

                                                }
                                            }
                                            Models.notify("Changed has been saved");
                                        }
                                    },[],other);
                                };
                                let mailbox_instance = Models.mailbox_init();
                                mailbox_instance.init({
                                    mailbox_2:false,
                                    expandDependency: ".item-option",
                                    onExpand:function (element) {
                                        element.find(".stock-view").removeClass("uk-hidden");
                                        element.find(".md-card-list-item-subject").addClass("initial");
                                        element.find(".rotate_initialize").addClass("reverse_rotation");
                                        setTimeout(function() {
                                            // reinitialize uikit margin
                                            altair_uikit.reinitialize_grid_margin();
                                        },290);
                                        Models.init_requirement();

                                    },
                                    onContact:function (element) {
                                        element.find(".md-card-list-item-subject").removeClass("initial");
                                        element.find(".stock-view").addClass("uk-hidden");
                                        element.find(".rotate_initialize").removeClass("reverse_rotation");

                                    },


                                });
                                $scope.pos_switch = true;
                            }
                            else{
                                $scope.pos_switch = true;

                            }

                        });
                    });


                });
            };
            if ($scope.layout_type !== undefined && $rootScope.search_switch){
                $rootScope.search_bar_init();
            }
            else if($scope.layout_type === undefined && $(".header_main_search_form").length){
                $rootScope.search_bar_init();
            }
        });
    });





}]);

