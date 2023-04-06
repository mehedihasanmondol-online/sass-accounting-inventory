Models.load_cart = function ($http,$scope,$rootScope,$location,$timeout,options = {}) {
    let default_options = {
        ecommerce_mode:false,
        auto_transaction_mode:false,
        onInit:function () {
        },
        onCartItemsLoaded:function () {

        },
        onOrderButtonPress:function () {

        },

        order:function ($event,call_back=function () {}) {
            let logged_user_type = Models.logged_user_type($rootScope);
            if (!Models.logged_user_id($rootScope) && Models.software_setting_by_key("ecommerce_order_login_restriction",$rootScope)){
                Models.notify("Your are not logged yet!. <a href='login'>Login</a> required, if you want to checkout");
                return;
            }
            let cart_actions = $($event.target).closest(".cart-actions");
            let form = cart_actions.find(".checkout-form").length ? cart_actions.find(".checkout-form") : $(".checkout-form");
            let other = {
                form_name:form,
                data:{
                    type_option:"sale",
                    document_type:"invoice",
                    auto_transaction_mode:this.auto_transaction_mode,
                }
            };

            let data_list = [];
            for (let item of $rootScope.cart){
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
            if (!default_options.ecommerce_mode){
                let discount = $(".calculation").find("[name='discount']").val();
                let discount_type = $(".discount-type .uk-active").attr("data-type");
                other.data.discount = discount;
                other.data.discount_type = discount_type;
                $(".pos-payment-button").text("Loading...");
            }

            let function_name = "order";
            if (default_options.ecommerce_mode){
                function_name = "ecommerce_order"
            }


            Models.request_sender($http,"post",function_name,function (response) {
                if(response.status){
                    if ($("[name='name']").length && !(response.without_login || 0) ){
                        $rootScope.basic_info.logged_user.name = $("[name='name']").val();
                    }

                    if (!default_options.auto_transaction_mode){
                        $rootScope.clear_cart();
                    }


                    if (!default_options.ecommerce_mode){
                        $(".pos-payment-button").text("Payment");
                        $rootScope.sales_rows.unshift(response.data);

                        /// update stock by last stock updates from response data
                        Models.update_stocks($rootScope,response.stock_updates,$rootScope.rows);

                        $(".procceed-buttons").each(function () {
                            let user_selectize = Models.get_selectize_instance($(this).find(".user-selector"));
                            if (user_selectize){
                                user_selectize.setValue($rootScope.default_customer_id);
                            }
                        });

                        $("[name='cash_given']").val('');

                        Models.pos_print($http,response.data.document_id,$rootScope);
                    }



                }
                else{
                    if (!default_options.ecommerce_mode){
                        $(".pos-payment-button").text("Failed");
                    }

                }

                call_back(response);
            },[],other);
        }

    };

    Object.assign(default_options,options);

    $rootScope.cart = [];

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
                $rootScope.cart.push(item);
            }
            else{
                // Cookies.remove(branch_item_id);
            }
        }

        $rootScope.calculate();
        default_options.onCartItemsLoaded();

    },["'"+before_item+"'",0,1]);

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

    $rootScope.add_to_cart = function(branch_item_id,$event=null,quantity=0){
        if ($event) {
            $event.preventDefault();
        }
        let branch_item_size_id = '';
        let branch_item_inventory_type_id = '';
        if (quantity === ''){
            quantity = 1;
        }
        quantity = Number(quantity);

        if ($event){
            $event.stopImmediatePropagation();
            if (Models.software_setting_by_key("item_additional_fields",$rootScope).size.active){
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

            if (Models.software_setting_by_key("item_additional_fields",$rootScope).inventory_type.active){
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
        if (!$rootScope.mobile_device){
            if (Models.page_name($location) !== "order-proceed"){
                $rootScope.bag_open();
            }

        }
        else{
            Models.notify("Added in cart");
        }

    };
    $rootScope.delete_cart_item = function($index,branch_item_id){
        $rootScope.cart.splice($index, 1);
        Cookies.remove(branch_item_id);
        $rootScope.calculate();
    };
    $rootScope.left_to_cart = function(branch_item_id,$event){
        $event.stopImmediatePropagation();
        let index = Models.index_number($rootScope.cart,"branch_item_id",branch_item_id);
        let item = $rootScope.cart[index];
        let before_quantity = item.quantity;
        let net_quantity = Number(before_quantity)-1;
        if(net_quantity > 0 ){
            Models.add_to_cart($rootScope,$rootScope, branch_item_id,net_quantity,true,null,item.branch_item_size_id,item.branch_item_inventory_type_id);
        }
        else{
            $rootScope.delete_cart_item(index,branch_item_id);
        }

    };

    $rootScope.change_calculation = function(event){
        if (event !== undefined){
            $rootScope.change_amount = Number($(event.target).val()) - $rootScope.net_payable_amount;

        }

    };

    $rootScope.calculate = function(){
        let calculation = Models.invoice_bill_calculation($rootScope,true,$rootScope.cart);
        let calculate_data = calculation.calculation();
        $rootScope.grand_total = calculate_data.grand_total;
        $rootScope.actual_total_price = calculate_data.actual_total_price;
        $rootScope.total_item = $rootScope.cart.length;
        $rootScope.net_payable_amount = calculate_data.net_payable_amount;
        $rootScope.round_amount = calculate_data.round_amount;
        $rootScope.total_vat = calculate_data.total_vat;
        $rootScope.discount = calculate_data.discount;
        $rootScope.offer_discount = calculate_data.offer_discount;
        $rootScope.total_bonus_amount = calculate_data.total_bonus_amount;
        $rootScope.total_transport_cost = calculate_data.total_transport_cost;
        // $('.odometer').html($rootScope.total_amount);


        if ($rootScope.cart.length){
            $rootScope.change_calculation();
        }

        Models.init_requirement();
        if (!$rootScope.cart.length){
            Models.cart_size();
        }


    };
    $rootScope.clear_cart = function(){
        for (let item of $rootScope.cart){
            Cookies.remove(item.branch_item_id);
        }
        $rootScope.cart = [];
        $("[name='discount']").val("");
        $rootScope.calculate();
        Models.init_requirement();
    };

    $rootScope.cart_order = function($event){
        default_options.onOrderButtonPress();
    };

    default_options.onInit();

    $(".shopping-cart-content").removeClass("uk-hidden");

    return default_options;

}