// POS
app.register.controller("shopping",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {

    $scope.limit = '50';
    $scope.total = 0;
    $scope.skip = 0;
    $scope.query_data = {
        shopping:true
    };
    $scope.next_load = 1;
    $scope.collection_name = "branch_items";
    $scope.rows = [];
    $scope.rootScope = $rootScope;
    $scope.root = $rootScope;
    $scope.layout_type = $routeParams.layout;
    $rootScope.search_switch = false;
    $scope.layout_found = 0;
    /// mobile pos
    $rootScope.shortcut_important_list_switch = 0;
    $scope.doc_type = 'invoice';
    $scope.document_sub_type = 'sale';
    $scope.default_customer_id = "";

    $rootScope.category_switch = 1;
    $scope.group_filter_switch = 0;
    $scope.brand_filter_switch = 0;

    $scope.slider_type = $rootScope.mobile_device ? "mobile_main" : "main";


    $scope.slider_init = function(type){
        Models.request_sender($http,"get","get_slider",function (slider) {
            $scope.slider_loaded = true;

            if (slider.id !== undefined){
                $scope.main_slider = slider;
            }
            else{

            }
        },["'"+type+"'"]);

    };

    $scope.main_slider_uikit = function(){
        $timeout(function () {
            Models.image_size_adjustment();
            UIkit.slideshow(".main-slider",{autoplay:true,animation:'swipe'});
        });
    };
    $scope.section_slider_uikit = function(id){
        $timeout(function () {
            let slider = $("#slider_"+id).closest(".section-slider");
            Models.image_size_adjustment();
            UIkit.slider(slider,{infinite:false,autoplayInterval: '5000'});
        });
    };

    $scope.sections_init = function(){
        Models.request_sender($http,"get","product_sections",function (section_data) {
            $scope.sections_loaded = true;
            if (section_data.data.length){
                $scope.sections = section_data.data;
            }
        });
    };

    $scope.filter_tags_load = function(){
        Models.script_load("static/app/assets/js/ng-functions/search-filter-tag.js",function () {
            Models.get_brands($http,$rootScope,function (data) {
                $scope.item_brands = data;
            });

            Models.get_groups($http,$rootScope,function (data) {
                $scope.item_groups = data;
            });

        });
    };

    $rootScope.shopping_url_updater.set_params_from_url();
    if ($rootScope.shopping_url_updater.is_param_exist()){
        $rootScope.shopping_url_param = true;
        $rootScope.navigator_switch = 1;
    }
    else{
        $rootScope.shopping_url_param = false;
        $rootScope.navigator_switch = 0;
    }



    $rootScope.shopping_url_updater.set_search_param_from_url();
    $rootScope.shopping_url_updater.set_category_param_from_url();

    $rootScope.ecommerce_route = $rootScope.navigation_generator($location);

    $scope.filter_tags_load();

    $scope.brand_filter_loaded = function(){
        $timeout(function () {
            $rootScope.shopping_url_updater.params.brand.split(",").forEach(function (item) {
                $(".brand-checkbox[data-name='"+item+"']").iCheck('check');
            });
            
            $('.brand-checkbox').on('ifChanged', function(event){
                $scope.$applyAsync(function () {
                    let names = [];
                    $('.brand-checkbox').each(function () {
                        if ($(this).prop("checked")){
                            names.push($(this).attr("data-name"));
                        }
                    });
                    names = Models.unique_array(names);

                    if (names.length){
                        $rootScope.shopping_url_updater.params.brand = names.join(",");
                    }
                    else{
                        $rootScope.shopping_url_updater.params.brand = $rootScope.shopping_url_updater.default_params.brand;
                    }
                    $rootScope.shopping_url_updater.execute();


                });
            });
        },1000);

    };
    
    $scope.group_filter_loaded = function(){
        $timeout(function () {
            $rootScope.shopping_url_updater.params.group.split(",").forEach(function (item) {
                $(".group-checkbox[data-name='"+item+"']").iCheck('check');
            });
            
            $('.group-checkbox').on('ifChanged', function(event){
                $scope.$applyAsync(function () {
                    let names = [];
                    $('.group-checkbox').each(function () {
                        if ($(this).prop("checked")){
                            names.push($(this).attr("data-name"));
                        }
                    });
                    names = Models.unique_array(names);

                    if (names.length){
                        $rootScope.shopping_url_updater.params.group = names.join(",");
                    }
                    else{
                        $rootScope.shopping_url_updater.params.group = $rootScope.shopping_url_updater.default_params.group;
                    }
                    $rootScope.shopping_url_updater.execute();


                });
            });
        },1000);

    };

    $scope.price_filter = function(){
        $rootScope.shopping_url_updater.params.min_price = $("[name='min_price']").val();
        $rootScope.shopping_url_updater.params.max_price = $("[name='max_price']").val();
        $rootScope.shopping_url_updater.execute();
    };

    $scope.price_filter_loaded = function(){
        $timeout(function () {
            $("[name='min_price']").val($rootScope.shopping_url_updater.params.min_price);
            $("[name='max_price']").val($rootScope.shopping_url_updater.params.max_price);
        },1000);

    };
    Models.script_load("static/app/assets/js/ng-functions/shopping-cart.js",function () {
        Models.script_load("static/app/assets/js/ng-functions/image_size.js",function () {
            Models.pos_resource(function () {
                $scope.$applyAsync(function () {

                    if ($routeParams.layout !== undefined){
                        $scope.layout_type = $routeParams.layout;
                        $scope.layout_found = 1;
                    }
                    Models.get_basic_info($http,$rootScope,function (data) {
                        $scope.software_info = Models.software_info($rootScope);
                        $rootScope.size_switch = $scope.software_info.item_additional_fields.size.active;
                        $rootScope.manufacture_switch = Models.is_manufacture_switch_on($rootScope);
                        $scope.group_filter_switch = $scope.software_info.item_additional_fields.group.active;
                        $scope.brand_filter_switch = $scope.software_info.item_additional_fields.brand.active;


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
                            $(".category-button[data-name='"+$rootScope.shopping_url_updater.params.category+"']").addClass("uk-active");

                            $scope.merge_params_of_item_load = function(){
                                if ($rootScope.shopping_url_updater.is_param_exist()){
                                    for (let key in $rootScope.shopping_url_updater.params){
                                        if ($rootScope.shopping_url_updater.params[key] !== $rootScope.shopping_url_updater.default_params[key]){
                                            $scope.query_data["ecommerce_"+key] = $rootScope.shopping_url_updater.params[key];
                                        }
                                    }
                                }
                            };
                            $scope.contact_list_init = function(){

                                $scope.merge_params_of_item_load();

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
                                $scope.merge_params_of_item_load();
                                Models.request_data_load($http,$scope,$rootScope,$timeout,function (data) {
                                    call_back(data);

                                });
                            };

                            $scope.contact_list_init();

                            $scope.inventory_type_selectize_init = function(){
                                $timeout(function () {
                                    Models.custom_selectize(".inventory-type-selectize",{
                                        onInitialize:function () {
                                            let default_option = Models.filter_in_array(Models.get_list_from_selectize(this),{
                                                label:Models.basic_info_by_key('inventory_types',$scope.root).finish_goods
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
                            $scope.size_selectize_init = function(){
                                $timeout(function () {
                                    Models.custom_selectize(".size-selectize",{
                                        onInitialize:function () {
                                            this.setValue($(this.$input).attr("data-default-value"),"silent");
                                        },
                                        onChange:function (value) {
                                            let instance = this;
                                            if (value === ''){
                                                Models.notify('Select a size');
                                            }
                                            else{
                                                let inventory_type_selectize = Models.get_selectize_instance($(instance.$input).closest(".products-item").find(".inventory-type-selectize"));
                                                let inventory_type_id = 0;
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
                        $scope.total_amount = 0;
                        $scope.total_item = 0;
                        $scope.change_amount = 0;

                        $scope.rows = [];
                        $scope.products_switch = 1;




                        $scope.pos_switch = true;


                        altair_secondary_sidebar.init(true,function () {});


                    });
                });
            });
        });

    });






}]);

