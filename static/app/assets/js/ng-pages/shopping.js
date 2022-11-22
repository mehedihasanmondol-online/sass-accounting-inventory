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
    $rootScope.rows = [];
    $scope.layout_type = $routeParams.layout;

    $scope.layout_found = 0;
    /// mobile pos
    $rootScope.shortcut_important_list_switch = 0;
    $scope.doc_type = 'invoice';
    $scope.document_sub_type = 'sale';
    $scope.default_customer_id = "";

    $rootScope.category_switch = 1;
    $scope.group_filter_switch = 0;
    $scope.brand_filter_switch = 0;
    $scope.style_filter_switch = 0;
    $scope.size_filter_switch = 0;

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
            $timeout(function () {
                $rootScope.content_loading_permission = 1;
            },2000);
        });
    };

    $scope.shopping_without_slider = function(){
        $rootScope.content_loading_permission = 1;
    };

    $scope.section_slider_uikit = function(id){
        $timeout(function () {
            let slider = $("#slider_"+id).closest(".section-slider");
            Models.image_size_adjustment();
            UIkit.slider(slider,{infinite:false,autoplayInterval: '5000'});
        });
    };

    $scope.brand_slider_uikit = function(){
        $timeout(function () {
            Models.image_size_adjustment();
            UIkit.slider($(".brand-slider"),{infinite:false,autoplayInterval: '5000'});
        });
    };

    $scope.sections_init = function(){
        Models.request_sender($http,"get","product_sections",function (section_data) {
            $scope.sections_loaded = true;
            if (section_data.data.length){
                $scope.sections = section_data.data;

                $scope.sections.forEach(function (item) {
                    item.blocks.forEach(function (block) {
                        if (block.block_type === 'item'){
                            $rootScope.rows.push(block);
                        }
                    })
                });

                $timeout(function () {
                    $(".product-sections").each(function () {
                        let max_height = 0;
                        $(this).find(".section-block-item").each(function () {
                            if (max_height < $(this).outerHeight()){
                                max_height = $(this).outerHeight();
                            }
                        });
                        $(this).find(".section-block-item").css("min-height",max_height);

                    })
                },1000);
            }
        });
    };

    $scope.brands_loaded = false;
    $scope.brands_init = function(){
        Models.request_sender($http,"get","brands_data",function (brand_data) {
            $scope.brands_loaded = true;
            if (brand_data.data.length){
                $scope.brands = brand_data.data;
            }
        });
    };


    $scope.filter_tags_load = function(){
        Models.script_load("static/app/assets/js/ng-functions/search-filter-tag.js",function () {
            Models.get_brand_tags($http,$rootScope,function (data) {
                $scope.item_brands = data;
            });

            Models.get_group_tags($http,$rootScope,function (data) {
                $scope.item_groups = data;
            });
            Models.get_style_tags($http,$rootScope,function (data) {
                $scope.item_styles = data;
            });
            Models.get_size_tags($http,$rootScope,function (data) {
                $scope.item_sizes = data;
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
    $scope.shopping_resource_loaded = 0;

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

    $scope.size_filter_loaded = function(){
        $timeout(function () {
            $rootScope.shopping_url_updater.params.size.split(",").forEach(function (item) {
                $(".size-checkbox[data-name='"+item+"']").iCheck('check');
            });
            
            $('.size-checkbox').on('ifChanged', function(event){
                $scope.$applyAsync(function () {
                    let names = [];
                    $('.size-checkbox').each(function () {
                        if ($(this).prop("checked")){
                            names.push($(this).attr("data-name"));
                        }
                    });
                    names = Models.unique_array(names);

                    if (names.length){
                        $rootScope.shopping_url_updater.params.size = names.join(",");
                    }
                    else{
                        $rootScope.shopping_url_updater.params.size = $rootScope.shopping_url_updater.default_params.size;
                    }
                    $rootScope.shopping_url_updater.execute();


                });
            });
        },1000);

    };

    
    $scope.style_filter_loaded = function(){
        $timeout(function () {
            $rootScope.shopping_url_updater.params.style.split(",").forEach(function (item) {
                $(".style-checkbox[data-name='"+item+"']").iCheck('check');
            });
            
            $('.style-checkbox').on('ifChanged', function(event){
                $scope.$applyAsync(function () {
                    let names = [];
                    $('.style-checkbox').each(function () {
                        if ($(this).prop("checked")){
                            names.push($(this).attr("data-name"));
                        }
                    });
                    names = Models.unique_array(names);

                    if (names.length){
                        $rootScope.shopping_url_updater.params.style = names.join(",");
                    }
                    else{
                        $rootScope.shopping_url_updater.params.style = $rootScope.shopping_url_updater.default_params.style;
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
    Models.script_load("static/app/assets/js/ng-functions/image_size.js",function () {
        $scope.$applyAsync(function () {
            Models.get_basic_info($http,$rootScope,function (data) {
                $scope.software_info = Models.software_info($rootScope);
                $rootScope.size_switch = $scope.software_info.item_additional_fields.size.active;
                $rootScope.manufacture_switch = Models.is_manufacture_switch_on($rootScope);
                $scope.group_filter_switch = $scope.software_info.item_additional_fields.group.active;
                $scope.brand_filter_switch = $scope.software_info.item_additional_fields.brand.active;
                $scope.style_filter_switch = $scope.software_info.item_additional_fields.style.active;
                $scope.size_filter_switch = $scope.software_info.item_additional_fields.size.active;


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
                            $rootScope.rows = $scope.rows;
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
                            $rootScope.rows = $scope.rows;

                        });
                    };

                    $scope.contact_list_init();

                    $scope.inventory_type_selectize_init = function(){
                        $timeout(function () {
                            Models.custom_selectize(".inventory-type-selectize",{
                                onInitialize:function () {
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
                $scope.shopping_resource_loaded = 1;

                altair_secondary_sidebar.init(true,function () {});


            });
        });
    });

}]);

