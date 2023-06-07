// POS
app.register.controller("sale_order",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {

    $scope.limit = '50';
    $scope.total = 0;
    $scope.skip = 0;
    $scope.query_data = {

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
    $scope.map_loaded = false;
    $scope.store_loaded = 0;

    $scope.map_resource_loaded = 0;
    $scope.item_categories = [
        {
            id:"",
            tag:"All"
        }
    ];
    $scope.category_switch = 0;

    $scope.load_map_resource = function(call_back){
        if (!$scope.map_resource_loaded){
            Models.google_map_resource(function () {
                $scope.$applyAsync(function () {
                    $scope.map_resource_loaded = 1;
                    call_back();
                })
            });
        }
        else {
            call_back();
        }

    };

    Models.script_load('static/app/assets/js/ng-functions/google_map.js',function () {
        Models.sale_order_resource(function () {
            $scope.$applyAsync(function () {
                $rootScope.search_bar_init = function(){
                    $scope.pos_switch = false;
                    Models.get_basic_info($http,$rootScope,function (data) {
                        $scope.software_info = Models.software_info($rootScope);
                        $rootScope.size_switch = $scope.software_info.item_additional_fields.size.active;
                        $rootScope.manufacture_switch = Models.is_manufacture_switch_on($rootScope);


                        $scope.set_payment_form_height = function(){
                            let net_height = $(window).height() - ($("#header_main").outerHeight() + $("#top_bar").outerHeight());
                            $('.cart-actions .procceed-buttons .uk-button-dropdown ul li').height(net_height - 50);
                        };
                        $scope.payment_selectize_init = function(){
                            let payment_template = $("#payment_form_template").html();

                            if (payment_template !== undefined){
                                $(".payment-form").html(Models.compiler(payment_template,{
                                    payment_amount:data.payment_amount,
                                    payment_switch:data.payment_switch,
                                    bank_reconciliation:0,
                                }));

                            }




                            Models.google_map.get_current_position(function (la,lo) {
                                Models.store_finder($http,$rootScope,{
                                    element:".report-store-selectize",
                                    create:true,
                                    initial_load:false,
                                    map_radius:{
                                        latitude:la,
                                        longitude:lo
                                    },
                                    sale_representative_id:Models.logged_user_id($rootScope),
                                    onInitialize:function (instance) {

                                        $(instance.$input).closest(".uk-button-dropdown").on("show.uk.dropdown",function (e) {
                                            setTimeout(function () {
                                                altair_uikit.reinitialize_grid_margin();
                                            },200)

                                        });
                                    },
                                    onChange:function(value,instance){

                                        let button_dropdown = $(instance.$input).closest('.uk-button-dropdown');
                                        let list = Models.get_list_from_selectize(instance);
                                        let store_info = Models.filter_in_array(list,{store_id:value});

                                        if(!store_info){
                                            if (value !== ""){

                                                $(".map").each(function () {
                                                    let that = this;
                                                    $scope.load_map_resource(function () {
                                                        Models.google_map.init(function (container) {

                                                            let current_marker = null;

                                                            container.get_current_position(function (la,lo) {
                                                                current_marker = container.add_marker({
                                                                    lat:la,
                                                                    lng:lo,
                                                                    icon:'store'
                                                                });

                                                                $("[name='latitude']").val(la);
                                                                $("[name='longitude']").val(lo);

                                                            });

                                                            container.map.addListener('click',function (event) {
                                                                if (current_marker){
                                                                    current_marker.setMap(null);
                                                                }
                                                                current_marker = container.add_marker({
                                                                    lat:event.latLng.lat(),
                                                                    lng:event.latLng.lng(),
                                                                    icon:'store'
                                                                });

                                                                $("[name='latitude']").val(event.latLng.lat());
                                                                $("[name='longitude']").val(event.latLng.lng());

                                                            })

                                                        },that);
                                                    });

                                                });



                                                let user_form = $(instance.$input).closest('.payment-form').find(".new-store-form");
                                                user_form.removeClass("uk-hidden");
                                                let name_field = user_form.find("[name='name']");
                                                name_field.val(value);
                                                Models.init_requirement();
                                                name_field.focus();
                                                UIkit.dropdown(button_dropdown).hide();
                                                UIkit.dropdown(button_dropdown).show();
                                                setTimeout(function () {
                                                    altair_uikit.reinitialize_grid_margin();
                                                },200)

                                            }

                                        }


                                        $('.payment-method-names').text('');

                                        let payment_form = $(instance.$input).closest(".payment-form");
                                        let methods = [];
                                        payment_form.find("select.report-store-selectize").each(function () {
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
                                    },
                                    set_first:true
                                });
                            });


                            $scope.set_payment_form_height();



                        };

                        $scope.load_store = function(){
                            $('select.report-store-selectize').each(function () {
                                let selectize = Models.get_selectize_instance(this);
                                if (selectize){
                                    Models.google_map.get_current_position(function (la,lo) {
                                        selectize.custom_options.map_radius = {latitude:la, longitude:lo};
                                        selectize.custom_options.search(selectize,'',function (data) {
                                            if (data.length){
                                                selectize.setValue(data[0].store_id);
                                            }

                                        })

                                    });

                                }
                            })
                        };
                        $scope.clear_store = function(){


                            $('select.report-store-selectize').each(function () {
                                let selectize = Models.get_selectize_instance(this);
                                if (selectize){
                                    $rootScope[selectize.custom_options.key_name].items = [];
                                    selectize.clearOptions();
                                    selectize.refreshOptions();
                                }
                            })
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
                                    $timeout(function () {
                                        altair_uikit.reinitialize_grid_margin();
                                    })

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

                            },["'"+before_item+"'",0]);

                            $scope.add_to_cart = function(branch_item_id,$event=null,quantity=0){
                                let branch_item_size_id = 0;
                                let branch_item_inventory_type_id = 0;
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
                                Models.add_to_cart($rootScope,$scope, branch_item_id,quantity ? quantity : 1,quantity,null,branch_item_size_id,branch_item_inventory_type_id,false,false);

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
                                    Models.add_to_cart($rootScope,$scope, branch_item_id,net_quantity,true,null,item.branch_item_size_id,item.branch_item_inventory_type_id,false,false);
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

                                if (!$scope.store_loaded && $scope.cart.length == 1){
                                    $scope.load_store();
                                    $scope.store_loaded = 1;
                                }
                                else if($scope.store_loaded && $scope.cart.length == 0){
                                    $scope.clear_store();
                                    $scope.store_loaded = 0;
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
                                sale_representative_id:Models.logged_user_id($rootScope),
                                type_option:'sale_order'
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

                                let receiver_id_selectize = Models.get_selectize_instance(cart_actions.find(".report-store-selectize"));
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
                                        type_option:"sale_order",
                                        document_type:"invoice",
                                    }
                                };


                                let payment_requirement = $scope.payment_requirement(cart_actions);
                                Object.assign(other.data,payment_requirement);


                                if (!payment_requirement.receiver_id){
                                    Models.notify("Store required");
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
                                let discount = $(".calculation").find("[name='discount']").val() || 0;
                                let discount_type = $(".discount-type .uk-active").attr("data-type");
                                other.data.discount = discount;
                                other.data.discount_type = discount_type;
                                $(".pos-payment-button").text("Loading...");
                                $scope.rootScope = $rootScope;
                                Models.request_sender($http,"post","sale_order",function (response) {
                                    if(response.status){
                                        $(".pos-payment-button").text("Order");
                                        $scope.clear_cart();
                                        $scope.sales_rows.unshift(response.data);

                                        // $rootScope.bag_switch();
                                        $(".procceed-buttons").each(function () {
                                            let user_selectize = Models.get_selectize_instance($(this).find(".user-selector"));
                                            if (user_selectize){
                                                user_selectize.setValue($scope.default_customer_id);
                                            }
                                        });

                                        $("[name='cash_given']").val('');

                                        Models.pos_print($http,response.data.document_id,$rootScope,'get_pos_sale_order_print_data');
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

                            $("#page_content").on("click",".store-save",function (e) {
                                e.stopImmediatePropagation();
                                let store_form = $(this).closest(".new-store-form");
                                let name_field = store_form.find("[name='name']");
                                let mobile_field = store_form.find("[name='mobile']");
                                let address_line_1_field = store_form.find("[name='address_line_1']");
                                let latitude_field = store_form.find("[name='latitude']");
                                let longitude_field = store_form.find("[name='longitude']");
                                let name = name_field.val();
                                let mobile = mobile_field.val();
                                let address_line_1 = address_line_1_field.val();
                                let other = {
                                    data:{
                                        name:name,
                                        contact_number:mobile,
                                        address:address_line_1,
                                        latitude:latitude_field.val(),
                                        longitude:longitude_field.val(),
                                        active:1,
                                        from_pos:1
                                    }
                                };

                                if (Models.logged_user_type($rootScope) === 'sale_representative'){
                                    other.data.sale_representative_id = Models.logged_user_id($rootScope);
                                }


                                $scope.rootScope = $rootScope;
                                Models.request_sender($http,"post","add_store",function (data) {
                                    if (data.status){
                                        let member_id = data.member_id;
                                        let other = {

                                        };
                                        Models.request_sender($http,"get","store_info",function (data) {
                                            if (data.store_id !== undefined) {
                                                let store_selectize = store_form.closest('.payment-form').find(".report-store-selectize").get(0).selectize;
                                                data.label = data.name;
                                                data.value = data.store_id;


                                                $(".payment-form").each(function () {
                                                    if (!$(this).is(store_form.closest('.payment-form')))  {
                                                        let store_selectize_2 = $(this).find(".report-store-selectize").get(0).selectize;
                                                        store_selectize_2.addOption(data);
                                                        store_selectize_2.setValue(data.store_id);

                                                    }
                                                });


                                                store_selectize.removeOption(data.name);
                                                store_selectize.addOption(data);
                                                store_selectize.setValue(data.store_id);
                                                name_field.val("");
                                                mobile_field.val("");
                                                address_line_1_field.val("");
                                                latitude_field.val("");
                                                longitude_field.val("");
                                                store_form.addClass("uk-hidden");
                                                let button_dropdown = $(store_selectize.$input).closest('.uk-button-dropdown');
                                                UIkit.dropdown(button_dropdown).hide();
                                                UIkit.dropdown(button_dropdown).show();
                                            }
                                            else{
                                                Models.notify("store info not found");
                                            }
                                        },["'"+member_id+"'",true]);
                                    }

                                    // console.log(data);
                                },[],other,$scope);
                            });

                            $("#page_content").on("click",".store-cancel",function () {
                                let store_form = $(this).closest(".new-store-form");
                                let store_selectize = store_form.closest('.payment-form').find(".report-store-selectize").get(0).selectize;
                                let options = Models.get_list_from_selectize(store_selectize);
                                store_selectize.setValue($scope.default_customer_id);
                                $(".store-info").html("");
                                for (let item of options){
                                    let store_id = item.store_id;
                                    let value = item.value;
                                    if (store_id === undefined){
                                        store_selectize.removeOption(value);
                                    }
                                }
                                store_form.addClass("uk-hidden");
                            });

                            /// document pos print
                            $("#page_content").on("click",".pos-print",function () {
                                Models.pos_print($http,$(this).attr("data-id"),$rootScope,'get_pos_sale_order_print_data');

                            });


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

                            side_bar_list_instance.init({
                                expandDependency: ".item-option",
                                onExpand:function (element) {
                                    element.find(".rotate_initialize").addClass("reverse_rotation");
                                    element.addClass("mail-box-item-shown");
                                    element.find(".md-card-list-item-subject").addClass("initial");

                                    if (element.closest(".sales").length){

                                        let document_id = element.attr("data-document-id");
                                        $scope.doc_type = "invoice";
                                        $scope.document_sub_type = "sale_order";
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

                        $scope.online_request_sending = 0;
                        $scope.set_online = function () {
                            if (!$scope.online_request_sending){
                                $scope.online_request_sending = 1;
                                Models.google_map.get_current_position(function (la,lo) {
                                    Models.request_sender($http,"update",'set_sale_representative_online',function () {
                                        $scope.online_request_sending = 0;
                                    },[],{
                                        data:{
                                            latitude:la,
                                            longitude:lo
                                        }
                                    },null,false);
                                });
                            }
                        };

                        $scope.set_online();

                        let online_interval = setInterval(function () {
                            $scope.set_online();
                        },60000);

                        Models.intervals.push({
                            key:"set_online_sr",
                            id:online_interval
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
    });






}]);

