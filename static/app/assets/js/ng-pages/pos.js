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
    $scope.root = $rootScope;
    $scope.layout_type = $routeParams.layout;
    $rootScope.search_switch = true;
    /// mobile pos
    $rootScope.shortcut_important_list_switch = 1;
    $scope.doc_type = 'invoice';
    $scope.document_sub_type = 'sale';
    $scope.default_customer_id = "";

    $scope.item_categories = [
        {
            id:"",
            tag:"All"
        }
    ];
    $scope.category_switch = 0;

    Models.script_load("static/app/assets/js/ng-functions/document.js",function () {
        Models.pos_resource(function () {
            $scope.$applyAsync(function () {
                $rootScope.search_bar_init = function(){
                    $scope.pos_switch = false;
                    Models.get_basic_info($http,$rootScope,function (data) {
                        $scope.software_info = Models.software_info($rootScope);
                        $rootScope.size_switch = $scope.software_info.item_additional_fields.size.active;
                        $rootScope.manufacture_switch = Models.is_manufacture_switch_on($rootScope);

                        $scope.payment_selectize_init = function(){
                            let payment_template = $("#payment_form_template").html();

                            if (payment_template !== undefined){
                                $(".payment-form").html(Models.compiler(payment_template,{
                                    payment_amount:data.payment_amount,
                                    payment_switch:data.payment_switch,
                                    bank_reconciliation:0,
                                }));

                                Models.payment_selectize($http,$scope,{
                                    onInitialize:function (instance) {
                                        if ($scope.user_settings.payment_method === ""){
                                            let options = Models.get_list_from_selectize(instance);
                                            if (options.length){
                                                instance.setValue(options[0].value);
                                            }
                                        }
                                        else{
                                            instance.setValue($scope.user_settings.payment_method);
                                        }
                                    },
                                    onChange:function (value,instance) {
                                        $('.payment-method-names').text('');

                                        let payment_form = $(instance.$input).closest(".payment-form");
                                        let methods = [];
                                        payment_form.find("select.payment-method-selectize").each(function () {
                                            let instance = Models.get_selectize_instance(this);
                                            let options = Models.get_list_from_selectize(instance);
                                            let option = Models.filter_in_array(options,{
                                                value:instance.getValue()
                                            });
                                            if (option){
                                                methods.push(option.name);
                                            }
                                        });

                                        $('.payment-method-names').text(methods.join(", "));

                                    }
                                });

                            }

                            Models.request_sender($http,"get","get_default_customer",function (response) {
                                $scope.default_customer_id = response.data.user_id;
                                Models.customer_vendor_finder($http,$rootScope,{
                                    key_name:'customer',
                                    user_type:'customer',
                                    element:".user-selector",
                                    shortcut_tooltip:false,
                                    create:true,
                                    onInitialize:function (instance) {
                                        if (response.data.user_id !== undefined){
                                            response.data.label = response.data.name;
                                            response.data.value = response.data.user_id;
                                            instance.addOption(response.data);
                                            instance.setValue(response.data.user_id);
                                        }

                                        $(".procceed-buttons .uk-button-dropdown").on("show.uk.dropdown",function (e) {
                                            setTimeout(function () {
                                                altair_uikit.reinitialize_grid_margin();
                                            });



                                        });


                                    },
                                    onChange:function (value,instance) {

                                        let button_dropdown = $(instance.$input).closest('.uk-button-dropdown');
                                        let list = Models.get_list_from_selectize(instance);
                                        let user_info = Models.filter_in_array(list,{user_id:value});

                                        if(!user_info){
                                            if (value !== ""){

                                                let user_form = $(instance.$input).closest('.payment-form').find(".new-user-form");
                                                user_form.removeClass("uk-hidden");
                                                let name_field = user_form.find("[name='name']");
                                                name_field.val(value);
                                                Models.update_inputs();
                                                name_field.focus();
                                                UIkit.dropdown(button_dropdown).hide();
                                                UIkit.dropdown(button_dropdown).show();
                                            }

                                        }


                                    }

                                });
                            });


                        };

                        $scope.items_load = function(){
                            $scope.contact_list_init = function(){

                                let keyword_input = $(".header_main_search_input");
                                if(keyword_input.length){
                                    $scope.query_data.search_keyword = keyword_input.val();
                                }

                                Models.request_data_load($http,$scope,$rootScope,$timeout,function (data) {
                                    $timeout(function () {
                                        $scope.first_load = true;
                                        Models.scroll_finish(".products",function () {
                                            $scope.$applyAsync(function () {
                                                $scope.contact_list_load(function () {
                                                });
                                            });
                                        });

                                    });
                                });
                            };
                            $scope.contact_list_maker = function(call_back=function () {}){
                                $scope.total = 0;
                                $scope.skip = 0;
                                $scope.rows = [];
                                $scope.next_load = 1;

                                $scope.contact_list_load(function () {
                                    call_back();
                                });
                            };
                            $scope.contact_list_load = function(call_back=function () {}){

                                let keyword_input = $(".header_main_search_input");
                                if(keyword_input.length){
                                    $scope.query_data.search_keyword = keyword_input.val();
                                }

                                if($(".category-button.uk-active").length){
                                    $scope.query_data.category_id = $(".category-button.uk-active").attr("data-id");
                                }

                                Models.request_data_load($http,$scope,$rootScope,$timeout,function (data) {
                                    call_back(data);

                                });
                            };

                            $scope.contact_list_init();

                            $rootScope.inventory_type_selectize_init = function(inventory_types,branch_item_id){
                                $timeout(function () {
                                    Models.custom_selectize(".inventory-type-selectize[data-branch-item-id='"+branch_item_id+"']",{
                                        onInitialize:function () {
                                            let instance = this;
                                            inventory_types.forEach(function (item) {
                                                instance.addOption({
                                                    label:item.inventory_type,
                                                    value:item.branch_item_inventory_type_id,
                                                });
                                            });
                                            let default_option = Models.filter_in_array(Models.get_list_from_selectize(this),{
                                                label:Models.basic_info_by_key('inventory_types',$rootScope).finish_goods
                                            });
                                            if (default_option){
                                                this.setValue(default_option.value);
                                            }
                                            else{
                                                Models.notify("Finish goods stock not found");
                                            }
                                        },
                                    });
                                });
                            };
                            $rootScope.size_selectize_init = function(sizes,branch_item_id){

                                $timeout(function () {
                                    Models.custom_selectize($(".size-selectize[data-branch-item-id='"+branch_item_id+"']"),{
                                        plugins:[],
                                        onInitialize:function () {
                                            let instance = this;
                                            sizes.forEach(function (item) {
                                                instance.addOption({
                                                    label:item.size,
                                                    value:item.branch_item_size_id,
                                                });
                                            });

                                            this.setValue($(this.$input).attr("data-default-value"),"silent");
                                        },
                                        onChange:function (value) {
                                            let instance = this;
                                            if (value === ''){
                                                Models.notify('Select a size');
                                            }
                                            else{
                                                let inventory_type_selectize = Models.get_selectize_instance($(instance.$input).closest(".products-item").find(".inventory-type-selectize"));
                                                let inventory_type_id = '';
                                                if (inventory_type_selectize){
                                                    inventory_type_id = inventory_type_selectize.getValue();
                                                }

                                                let branch_item_id = $(this.$input).closest('.products-item').attr("data-item-id");
                                                let index = Models.index_number($rootScope.cart,"branch_item_id",branch_item_id);
                                                if (index !== -1){
                                                    let item = $rootScope.cart[index];
                                                    $scope.$applyAsync(function () {
                                                        if (!Models.add_to_cart($rootScope,$scope, branch_item_id,item.quantity,true,null,value,inventory_type_id)){
                                                            instance.setValue(item.branch_item_size_id,'silent');
                                                        }

                                                    });

                                                }

                                            }
                                        }
                                    });
                                });
                            };


                            Models.request_sender($http,"get","tags",function (data) {
                                if (data.status){

                                    data.data.forEach(function (item) {
                                        $scope.item_categories.push(item);
                                    });

                                    $scope.category_switch = 1;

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


                                                });
                                            });
                                        });
                                    });

                                }
                            },["'item_category'"]);




                            $timeout(function () {
                                altair_main_header.init();
                                Models.init_requirement();
                            });

                            $scope.search_value = "";
                            $rootScope.product_search = function () {


                            };

                            let search_field = Models.search_field_init(".header_main_search_input");
                            search_field.init({
                                onAfter:function () {
                                    $scope.contact_list_maker();
                                },
                                delay:700
                            });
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
                                        item.branch_item_size_id = cart_ob.branch_item_size_id;
                                        item.branch_item_inventory_type_id = cart_ob.branch_item_inventory_type_id;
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

                            $scope.add_to_cart = function(branch_item_id,$event=null,quantity=0){
                                let branch_item_size_id = '';
                                let branch_item_inventory_type_id = '';
                                if (quantity === ''){
                                    quantity = 1;
                                }
                                quantity = Number(quantity);

                                if ($event){
                                    $event.stopImmediatePropagation();
                                    if ($rootScope.size_switch){
                                        let size_selectize = Models.get_selectize_instance($($event.target).closest(".products-item").find("select.size-selectize"));
                                        if (size_selectize){
                                            branch_item_size_id = size_selectize.getValue();
                                            if (branch_item_size_id === ''){
                                                Models.notify("Select a size first");
                                                return false;
                                            }
                                        }
                                        else{
                                            let cookie = Cookies.get(branch_item_id);

                                            if (cookie !== undefined){
                                                cookie = JSON.parse(cookie);
                                                branch_item_size_id = cookie.branch_item_size_id;
                                            }
                                        }





                                    }

                                    if ($rootScope.manufacture_switch){
                                        let inventory_type_selectize = Models.get_selectize_instance($($event.target).closest(".products-item").find("select.inventory-type-selectize"));
                                        if (inventory_type_selectize){
                                            branch_item_inventory_type_id = inventory_type_selectize.getValue();
                                            if (branch_item_inventory_type_id === ''){
                                                Models.notify("Select a inventory type first");
                                                return false;
                                            }
                                        }
                                        else{
                                            let cookie = Cookies.get(branch_item_id);

                                            if (cookie !== undefined){
                                                cookie = JSON.parse(cookie);
                                                branch_item_inventory_type_id = cookie.branch_item_inventory_type_id;
                                            }
                                        }

                                    }

                                }
                                Models.add_to_cart($rootScope,$scope, branch_item_id,quantity ? quantity : 1,quantity,null,branch_item_size_id,branch_item_inventory_type_id);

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
                                    Models.add_to_cart($rootScope,$scope, branch_item_id,net_quantity,true,null,item.branch_item_size_id,item.branch_item_inventory_type_id);
                                }
                                else{
                                    $scope.delete_cart_item(index,branch_item_id);
                                }

                            };


                            $scope.total_amount = 0;
                            $scope.total_item = 0;
                            $scope.change_amount = 0;
                            $scope.calculate = function(){
                                let calculation = Models.invoice_bill_calculation($scope,true,$scope.cart);
                                let calculate_data = calculation.calculation();
                                $scope.grand_total = calculate_data.grand_total;
                                $scope.actual_total_price = calculate_data.actual_total_price;
                                $scope.total_item = $scope.cart.length;
                                $scope.net_payable_amount = calculate_data.net_payable_amount;
                                $scope.round_amount = calculate_data.round_amount;
                                $scope.total_vat = calculate_data.total_vat;
                                $scope.discount = calculate_data.discount;
                                $scope.offer_discount = calculate_data.offer_discount;
                                $scope.total_bonus_amount = calculate_data.total_bonus_amount;
                                // $('.odometer').html($scope.total_amount);


                                if ($scope.cart.length){
                                    $scope.change_calculation();
                                }

                                Models.init_requirement();
                                if (!$scope.cart.length){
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

                            $scope.hold_rows = [];
                            $scope.add_to_hold = function(){
                                let discount = $("[name='discount']").val();
                                let cart_name = $("[name='cart_name']").val();
                                let discount_type = $(".pos-discount-type button.uk-active").attr("data-type");
                                let user_id = $(".cart-user-search").val();
                                let items = {};
                                for(let item of $scope.cart){
                                    items[item.branch_item_id] = {
                                        quantity:item.quantity,
                                        branch_item_size_id:item.branch_item_size_id,
                                        branch_item_inventory_type_id:item.branch_item_inventory_type_id,
                                    };
                                }
                                let hold_data = {
                                    items:items,
                                    discount:discount,
                                    discount_type:discount_type,
                                    user_id: user_id,
                                    name:cart_name
                                };
                                let holds = $scope.holds();
                                holds.push(hold_data);
                                Cookies.set("holds",holds);
                                $scope.clear_cart();
                                Models.notify("Added in hold");
                                $scope.hold_rows_details_data();
                                let user_selector_1 = Models.get_selectize_instance($(".cart-user-search"));
                                if (user_selector_1){
                                    user_selector_1.setValue("");
                                }


                            };
                            $scope.holds = function(){
                                let holds = [];
                                let hold_cookies = Cookies.getJSON("holds");
                                if (hold_cookies !== undefined){
                                    holds = hold_cookies;
                                }
                                return holds;
                            };
                            //
                            $scope.hold_rows_details_data = function(){
                                $scope.hold_rows = [];
                                let branch_item_ids = [];
                                let user_ids = [];
                                for (let item of $scope.holds()){
                                    branch_item_ids = branch_item_ids.concat(Object.keys(item.items));
                                    user_ids.push(item.user_id);
                                }

                                Models.request_sender($http,"get","cart_users",function (response) {
                                    let users = response.data;

                                    Models.request_sender($http,"get","cart_items",function (response) {
                                        let finds = response.data;
                                        for(let item of $scope.holds()){
                                            let item_keys = Object.keys(item.items);
                                            let items_data = [];

                                            for (let branch_item_id of item_keys){
                                                let item_info = Models.filter_in_array(finds,{branch_item_id:branch_item_id});
                                                item_info.quantity = item.items[branch_item_id].quantity;
                                                item_info.branch_item_size_id = item.items[branch_item_id].branch_item_size_id;
                                                item_info.branch_item_inventory_type_id = item.items[branch_item_id].branch_item_inventory_type_id;
                                                items_data.push(item_info);

                                            }
                                            item.items_data = items_data;
                                            let user_info = Models.filter_in_array(users,{user_id:item.user_id});
                                            item.user_info = user_info;
                                            $scope.hold_rows.push(item);
                                        }


                                    },["'"+branch_item_ids+"'"]);



                                },["'"+user_ids+"'"]);


                            };

                            $scope.hold_rows_details_data();
                            $scope.restore_in_cart = function($index){
                                let hold_data = $scope.hold_rows[$index];
                                if (hold_data !== undefined){
                                    if (hold_data.user_info){
                                        hold_data.user_info.label = hold_data.user_info.name;
                                        hold_data.user_info.value = hold_data.user_info.user_id;
                                        $(".cart-actions").each(function () {
                                            let user_selector = $(this).find(".cart-user-search").get(0).selectize;
                                            user_selector.addOption(hold_data.user_info);
                                            user_selector.setValue(hold_data.user_info.user_id);
                                        });

                                    }
                                    $timeout(function () {
                                        $scope.clear_cart();
                                        $("[name='discount']").val(hold_data.discount);
                                        $(".pos-discount-type button").removeClass("uk-active");
                                        $(".pos-discount-type button[data-type='"+hold_data.discount_type+"']").addClass("uk-active");

                                        for(let cart_item of hold_data.items_data){
                                            Cookies.set(cart_item.branch_item_id,{
                                                "quantity": cart_item.quantity,
                                                "branch_item_size_id": cart_item.branch_item_size_id || '',
                                                "branch_item_inventory_type_id": cart_item.branch_item_inventory_type_id || '',
                                            });
                                        }
                                        $scope.cart = hold_data.items_data;
                                        $scope.calculate();
                                        Models.init_requirement();
                                        let holds = $scope.holds();
                                        holds.splice($index,1);
                                        Cookies.set("holds",holds);
                                        $scope.hold_rows_details_data();
                                    });


                                }
                                else{
                                    Models.notify("Hold data undefined");
                                }
                            };

                            $scope.change_calculation = function(event){
                                if (event !== undefined){
                                    $scope.change_amount = Number($(event.target).val()) - $scope.net_payable_amount;

                                }

                            };


                            //
                            // //// sales list
                            $scope.sales_limit = '50';
                            $scope.sales_total = 0;
                            $scope.sales_skip = 0;
                            $scope.sales_query_data = {
                                pos:true,
                                document_type:'invoice',
                                type_option:'sale'
                            };
                            $scope.sales_next_load = 1;
                            $scope.sales_collection_name = "documents";
                            $scope.sales_rows = [];

                            $scope.sale_list_load = function(call_back=function () {}){
                                Models.sales_request_data_load($http,$scope,$rootScope,$timeout,function (data) {
                                    call_back(data);
                                });
                            };

                            $(".hold-dropdown").on("show.uk.dropdown",function (e) {
                                setTimeout(function () {
                                    $("input[name='cart_name']").focus();
                                },500);

                            });


                            $("#page_content").on("click",".cart .discount-type button",function (e) {
                                $scope.$applyAsync(function () {
                                    $scope.calculate();
                                });
                            });
                            $("#page_content").on("keyup",".cart [name='discount']",function () {
                                $scope.$applyAsync(function () {
                                    $scope.calculate();
                                });
                            });

                            $scope.payment_requirement = function(cart_actions){
                                let result = {
                                    bank_id:0,
                                    receiver_id:'',
                                    transaction_number:'',
                                    bank_reconciliation:0,
                                    date:'',
                                    note:'',
                                };

                                let bank_id_selectize = Models.get_selectize_instance(cart_actions.find(".payment-method-selectize"));
                                if (bank_id_selectize){
                                    result.bank_id = bank_id_selectize.getValue();
                                    if (result.bank_id === ''){
                                        result.bank_id = 0;
                                    }
                                }

                                let receiver_id_selectize = Models.get_selectize_instance(cart_actions.find(".user-selector"));
                                if (receiver_id_selectize){
                                    result.receiver_id = receiver_id_selectize.getValue();
                                    if (result.receiver_id === ''){
                                        result.receiver_id = '';
                                    }
                                }

                                if (cart_actions.find('input.bank_reconciliation').prop('checked')){
                                    result.bank_reconciliation = 1;
                                }
                                result.transaction_number = cart_actions.find("[name='transaction_number']").val();
                                result.date = cart_actions.find("[name='date']").val();
                                result.note = cart_actions.find("[name='note']").val();

                                return result;
                            };

                            $scope.submit = function($event){
                                let logged_user_type = Models.logged_user_type($rootScope);
                                if (!Models.logged_user_id($rootScope)){
                                    Models.notify("Your are not logged yet!. <a href='login'>Login</a> required, if you want to checkout");
                                    return;
                                }
                                let cart_actions = $($event.target).closest(".cart-actions");
                                let form = cart_actions.find(".checkout-form");
                                let other = {
                                    form_name:form,
                                    data:{
                                        type_option:"sale",
                                        document_type:"invoice",
                                    }
                                };


                                let payment_requirement = $scope.payment_requirement(cart_actions);
                                Object.assign(other.data,payment_requirement);
                                if (!payment_requirement.bank_id){
                                    Models.notify("Payment method required");
                                    return;
                                }

                                if (!payment_requirement.receiver_id){
                                    Models.notify("Customer required");
                                    return;
                                }

                                let data_list = [];
                                for (let item of $scope.cart){
                                    let rate = item.selling_price;

                                    data_list = data_list.concat([
                                        {
                                            name:"branch_item_id[]",
                                            value: item.branch_item_id
                                        },
                                        {
                                            name:"rate[]",
                                            value: rate
                                        },
                                        {
                                            name:"quantity[]",
                                            value: item.quantity
                                        },
                                        {
                                            name:"item_unit[]",
                                            value: item.default_unit_id
                                        },
                                        {
                                            name:"item_size[]",
                                            value: item.branch_item_size_id
                                        },
                                        {
                                            name:"item_inventory_type[]",
                                            value: item.branch_item_inventory_type_id
                                        },


                                        {
                                            name:"commission[]",
                                            value: 0
                                        },

                                    ]);

                                }
                                other.data_list = data_list;
                                let discount = $(".calculation").find("[name='discount']").val();
                                let discount_type = $(".discount-type .uk-active").attr("data-type");
                                other.data.discount = discount;
                                other.data.discount_type = discount_type;
                                $(".pos-payment-button").text("Loading...");
                                $scope.rootScope = $rootScope;
                                Models.request_sender($http,"post","order",function (response) {
                                    if(response.status){
                                        $(".pos-payment-button").text("Payment");
                                        $scope.clear_cart();
                                        $scope.sales_rows.unshift(response.data);

                                        /// update stock by last stock updates from response data
                                        Models.update_stocks($rootScope,response.stock_updates,$scope.rows);

                                        // $rootScope.bag_switch();
                                        $(".procceed-buttons").each(function () {
                                            let user_selectize = Models.get_selectize_instance($(this).find(".user-selector"));
                                            if (user_selectize){
                                                user_selectize.setValue($scope.default_customer_id);
                                            }
                                        });

                                        $("[name='cash_given']").val('');

                                        Models.pos_print($http,response.data.document_id,$rootScope,'get_pos_print_data',function () {
                                            $scope.$applyAsync(function () {
                                                $rootScope.basic_info.company_balance = response.company_balance;
                                                $timeout(function () {
                                                    $scope.payment_check($rootScope,$location);
                                                },1000);
                                            });

                                        });


                                    }
                                    else{
                                        $(".pos-payment-button").text("Failed");
                                    }
                                },[],other);
                            };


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

                            $("#page_content").on("click",".user-save",function (e) {
                                let user_type = "customer";
                                if ($scope.doc_type === "bill"){
                                    user_type = "vendor";
                                }
                                e.stopImmediatePropagation();
                                let user_form = $(this).closest(".new-user-form");
                                let name_field = user_form.find("[name='name']");
                                let mobile_field = user_form.find("[name='mobile']");
                                let address_line_1_field = user_form.find("[name='address_line_1']");
                                let name = name_field.val();
                                let mobile = mobile_field.val();
                                let address_line_1 = address_line_1_field.val();
                                let other = {
                                    data:{
                                        name:name,
                                        email:'',
                                        company_name:name,
                                        mobile:mobile,
                                        address_line_1:address_line_1,
                                        contact_person:name,
                                        active:1,
                                        from_pos:1
                                    }
                                };


                                $scope.rootScope = $rootScope;
                                Models.request_sender($http,"post","add_customer_vendor",function (data) {
                                    if (data.status){
                                        let member_id = data.member_id;
                                        let other = {

                                        };
                                        Models.request_sender($http,"get","customer_vendor_info",function (data) {
                                            if (data.user_id !== undefined) {
                                                let user_selectize = user_form.closest('.payment-form').find(".user-selector").get(0).selectize;
                                                let user_name = data.name;
                                                data.label = user_name;
                                                data.value = data.user_id;
                                                user_selectize.removeOption(user_name);
                                                user_selectize.addOption(data);
                                                user_selectize.setValue(data.user_id);
                                                name_field.val("");
                                                mobile_field.val("");
                                                address_line_1_field.val("");
                                                user_form.addClass("uk-hidden");
                                                let button_dropdown = $(user_selectize.$input).closest('.uk-button-dropdown');
                                                UIkit.dropdown(button_dropdown).hide();
                                                UIkit.dropdown(button_dropdown).show();
                                            }
                                            else{
                                                Models.notify("user info not found");
                                            }
                                        },["'"+member_id+"'",true]);
                                    }

                                    // console.log(data);
                                },["'"+user_type+"'"],other,$scope);
                            });

                            $("#page_content").on("click",".user-cancel",function () {
                                let user_form = $(this).closest(".new-user-form");
                                let user_selectize = user_form.closest('.payment-form').find(".user-selector").get(0).selectize;
                                let options = Models.get_list_from_selectize(user_selectize);
                                user_selectize.setValue($scope.default_customer_id);
                                $(".user-info").html("");
                                for (let item of options){
                                    let user_id = item.user_id;
                                    let value = item.value;
                                    if (user_id === undefined){
                                        user_selectize.removeOption(value);
                                    }
                                }
                                user_form.addClass("uk-hidden");
                            });

                            /// document pos print
                            $("#page_content").on("click",".pos-print",function () {
                                Models.pos_print($http,$(this).attr("data-id"),$rootScope);

                            });

                            //

                            $(document).pos({
                                scan_dependencies: ".cart"
                            });
                            $(document).on('scan.pos.barcode', function(event){
                                let barcode = event.code;
                                $("[name='barcode']").val(event.code);
                                Models.request_sender($http,"get","get_pos_scan_item",function (response) {
                                    if (response.status){
                                        let item_info = response.data;
                                        let branch_item_id = item_info.branch_item_id;
                                        if (branch_item_id !== undefined){
                                            let inventory_type = item_info.inventory_types[0] || {};
                                            let branch_item_inventory_type_id = inventory_type.branch_item_inventory_type_id || 0;
                                            Models.add_to_cart($rootScope,$scope,branch_item_id,1,replace=false,item_info,0,branch_item_inventory_type_id);


                                            $("[name='barcode']").val("");
                                        }
                                    }

                                },["'"+barcode+"'"]);
                            });
                            $rootScope.bag_open();
                            $timeout(function () {
                                $("[name='barcode']").focus();
                            },500);
                            //
                            //

                            $scope.sale_list_load();

                            altair_secondary_sidebar.init(true,function () {
                                let active_tab_type = $("#tabbed_sidebar").children("li.uk-active").find("a").attr("data-type");
                                let sale_item_shown = $(".sales ul li.item-shown").length;
                                if (active_tab_type === "sales" && !sale_item_shown){
                                    $scope.sale_list_load();
                                }
                            });

                            /// .sales
                            let side_bar_list_instance = Models.side_bar_list_init();

                            // $("#page_content").on("change.uk.tab","#tabbed_sidebar",function (event,active) {
                            //     let tab_name = active.find("a").attr('data-type');
                            //     console.log(tab_name);
                            //
                            // });

                            side_bar_list_instance.init({
                                expandDependency: ".item-option",
                                onExpand:function (element) {
                                    element.find(".rotate_initialize").addClass("reverse_rotation");
                                    element.addClass("mail-box-item-shown");
                                    element.find(".md-card-list-item-subject").addClass("initial");

                                    if (element.closest(".sales").length){

                                        let document_id = element.attr("data-document-id");
                                        $scope.doc_type = "invoice";
                                        $scope.document_sub_type = "sale";
                                        Models.get_document($http,$scope,document_id,function (document) {
                                            document.software_info = Models.software_info($rootScope);
                                            if (document.document_id !== undefined){
                                                let template = $(".sale-info-template").html();
                                                if (template !== undefined){
                                                    let compile = Models.compiler(template,document);
                                                    element.find(".md-card-list-item-content").html(compile);
                                                }
                                            }
                                            else{
                                                element.find(".md-card-list-item-content").html("<h4 class='uk-text-center'>Sale details not found</h4>");
                                            }
                                        });
                                    }
                                },
                                onContact:function (element) {
                                    element.find(".rotate_initialize").removeClass("reverse_rotation");
                                    element.removeClass("mail-box-item-shown");
                                    element.find(".md-card-list-item-subject").removeClass("initial");

                                },

                            });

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

                        $scope.category_search = function(){
                            $timeout(function () {
                                $scope.contact_list_maker();
                            });

                        };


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
    });






}]);

