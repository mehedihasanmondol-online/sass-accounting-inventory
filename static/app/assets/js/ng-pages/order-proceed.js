/// order proceed
app.register.controller("order_proceed",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {

    Models.get_couriers = function ($http,$rootScope,call_back) {
        if ($rootScope.couriers !== undefined){
            call_back($rootScope.couriers);
        }
        else{
            Models.request_sender($http,"get","couriers",function (data) {
                if (data.status){
                    call_back(data.data);
                    $rootScope.couriers = data.data;
                }

            },[1]);
        }
    };

    Models.get_courier_pricing_rules = function ($http,$rootScope,call_back) {
        if ($rootScope.courier_pricing_rules !== undefined){
            call_back($rootScope.courier_pricing_rules);
        }
        else{
            Models.request_sender($http,"get","courier_pricing_rules",function (data) {
                if (data.status){
                    call_back(data.data);
                    $rootScope.courier_pricing_rules = data.data;
                }

            });
        }
    };

    $scope.mobile_number = "";



    $scope.get_customer_by_mobile = function(){
        $scope.mobile_number = $("#mobile_number").val();
        if ($scope.mobile_number.length === 11){
            Models.request_sender($http,"get","get_customer_for_order",function (response) {
                if (response.status){
                    $("[name='shipping_address']").val(response.data.last_shipping_address);
                    $("[name='name']").val(response.data.name);

                    if (Models.software_setting_by_key("invoice_optional_inputs",$rootScope).ecommerce_courier){
                        if (response.data.last_courier) {
                            Models.get_selectize_instance(".courier-selectize").setValue(response.data.last_courier);
                            Models.get_selectize_instance(".location-selectize").setValue(response.data.last_courier_area);

                        }
                    }


                    Models.init_requirement();

                }
            },["'"+$scope.mobile_number+"'"]);
        }

    };
    $rootScope.navigator_switch = 1;
    $rootScope.ecommerce_route = $rootScope.navigation_generator($location);

    $scope.order_proceed_init = function(){
        Models.get_basic_info($http,$rootScope,function () {
            $timeout(function () {




                Models.payment_selectize($http,$scope,{
                    onInitialize:function (instance) {

                        instance.addOption({
                            name:"Cash on delivery",
                            label:"Cash on delivery",
                            value:"cash_on_delivery",
                            id:"cash_on_delivery",
                            bank_type:"cash",
                            account_number:"",
                        });
                        instance.setValue('cash_on_delivery')

                    },
                    onChange:function (value,instance) {


                    },
                    cash:false,
                    reconciliation_required:true,
                    auto_transaction_mode:true,
                    onClickAutoTransaction:function (api_type,bank_id,e) {

                        return;
                        $scope.$applyAsync(function () {
                            $rootScope.shopping_cart.auto_transaction_mode = true;
                            $rootScope.shopping_cart.order(e,function (response) {
                                if (response.status){
                                    Models.script_load("static/app/assets/js/ng-functions/online-payment.js",function () {
                                        Models.auto_transaction_online_payment($http,{
                                            amount:$rootScope.net_payable_amount,
                                            document_id:response.data.document_id,
                                            bank_id,
                                            api_type,
                                            onSuccessPayment:function () {
                                                $scope.$applyAsync(function () {
                                                    $rootScope.clear_cart();
                                                    $location.path("/invoice/sale/"+response.data.member_id);
                                                });
                                            },
                                            onFailPayment:function () {
                                                Models.notify("Payment failed! Retry again by invoice");
                                                $scope.$applyAsync(function () {
                                                    $rootScope.clear_cart();
                                                    $location.path("/invoice/sale/"+response.data.member_id);
                                                });
                                            },

                                        });
                                    });


                                }

                            });
                        });
                    }
                });
                if (Models.software_setting_by_key("invoice_optional_inputs",$rootScope).ecommerce_courier){
                    let options = {
                        type:"courier_area",
                        class_name:".area-chooser",
                        editable:false
                    };
                    Models.tag_chooser($http,$scope,function (element) {

                    },options);
                    Models.custom_selectize(".location-selectize",{
                        onChange:function (value) {
                            let instance = Models.get_selectize_instance(".courier-selectize");
                            if (value !== ""){
                                let option = Models.filter_in_array(Models.get_list_from_selectize(this),{value:value});
                                Models.get_courier_pricing_rules($http,$rootScope,function (rules) {
                                    let rule_info = Models.filter_in_array(rules,{id:option.rule_id});
                                    if (rule_info){
                                        $(instance.$input).data("rules",rule_info.rule_items);
                                    }
                                    else{
                                        $(instance.$input).data("rules",[]);

                                    }

                                    $scope.$applyAsync(function () {
                                        $rootScope.calculate();
                                    });

                                });
                            }
                            else{
                                $(instance.$input).data("rules",[]);
                                $scope.$applyAsync(function () {
                                    $rootScope.calculate();
                                });

                            }
                        }
                    });

                    Models.custom_selectize(".courier-selectize",{
                        onInitialize: function () {
                            let selectize = this;
                            Models.get_couriers($http,$rootScope,function (data) {

                                let default_found = false;
                                let default_courier = 0;
                                for (let item of data){
                                    item.label = item.name;
                                    item.value = item.id;
                                    selectize.addOption(item);
                                    if (Number(item.default_courier)){
                                        default_found = true;
                                        default_courier = item.id;
                                    }
                                }

                                if (!default_found && data.length){
                                    default_courier = data[0].id;
                                }

                                if (Number(Models.logged_user($rootScope).last_courier)){
                                    default_courier = Models.logged_user($rootScope).last_courier;
                                }

                                selectize.setValue(default_courier);


                            });
                        },
                        onChange:function (value) {
                            let instance = this;
                            let location_selectize = Models.get_selectize_instance(".location-selectize");

                            location_selectize.clearOptions();
                            location_selectize.clearOptions();

                            if (value !== "" && location_selectize){
                                localStorage.setItem('default_courier',value);
                                let couriers = Models.get_list_from_selectize(this);
                                let current_courier = Models.filter_in_array(couriers,{id:value});
                                if (current_courier) {
                                    let current_courier_areas = current_courier.areas;
                                    for (let area of current_courier.areas){
                                        area.label = area.area_name;
                                        area.value = area.area_id;
                                        location_selectize.addOption(area);
                                    }
                                    if (Number(Models.logged_user($rootScope).last_courier_area)){
                                        location_selectize.setValue(Models.logged_user($rootScope).last_courier_area);
                                    }

                                }
                            }


                        },

                    });

                }

                $("[name='shipping_address']").val(Models.logged_user($rootScope).last_shipping_address);

                Models.init_requirement();

            });

            $scope.submit = function ($event) {


                $rootScope.shopping_cart.auto_transaction_mode = $("#pm_live_card").prop("checked");
                $rootScope.shopping_cart.order($event,function (response) {
                    if (response.status){
                        if ($("#pm_live_card").prop("checked")){
                            let api_type = $(".auto-payment-transaction-button.uk-active").attr("data-api-type");
                            let bank_id = $(".auto-payment-transaction-button.uk-active").attr("data-bank-id");
                            Models.script_load("static/app/assets/js/ng-functions/online-payment.js",function () {
                                Models.auto_transaction_online_payment($http,{
                                    amount:$rootScope.net_payable_amount,
                                    document_id:response.data.document_id,
                                    bank_id,
                                    api_type,
                                    onSuccessPayment:function () {
                                        $scope.$applyAsync(function () {
                                            $rootScope.clear_cart();
                                            $location.path("/invoice/sale/"+response.data.member_id);
                                        });
                                    },
                                    onFailPayment:function () {
                                        Models.notify("Payment failed! Retry again by invoice");
                                        $scope.$applyAsync(function () {
                                            $rootScope.clear_cart();
                                            $location.path("/invoice/sale/"+response.data.member_id);
                                        });
                                    },

                                });
                            });
                        }
                        else{
                            $location.path("/invoice/sale/"+response.data.member_id);
                        }

                    }

                });
            };
        });
    }




}]);
