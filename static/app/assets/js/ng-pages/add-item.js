// add item
app.register.controller("add_item",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {
    $scope.vat_switch = 0;
    $scope.commission_switch = 0;
    $scope.labor_cost_switch = 0;

    $scope.rootScope = $rootScope;

    let ck_instance_1 = null;
    let ck_instance_short_desc = null;
    let ck_instance_feature = null;
    $scope.short_description_word_limit = 100;
    $scope.feature_word_limit = 400;


    Models.item_resource(function () {
        Models.clip_board_resource(function () {
            Models.script_load("static/app/assets/js/ng-functions/image_size.js",function () {
                Models.dropify_resource(function () {
                    Models.fancy_tree_resource(function () {
                        $scope.$applyAsync(function () {
                            Models.get_basic_info($http,$rootScope,function () {
                                $scope.item_additional_fields = Models.software_setting_by_key('item_additional_fields',$rootScope);
                                $scope.manufacture_switch = Models.is_manufacture_switch_on($rootScope);
                                $scope.inventory_type_tag_recommend = Models.inventory_type_tag_recommend($rootScope);
                                $scope.ecommerce = Models.software_setting_by_key("ecommerce",$rootScope);

                                Models.request_sender($http,"get","branches",function (response) {
                                    if (response.data !== undefined){
                                        $scope.permission_branches = response.data;
                                        $timeout(function () {
                                            let tree = altair_tree.tree_a(".access-permission-branches");
                                            let node = tree.getNodeByKey('all');
                                            if (node){
                                                node.setSelected(true);
                                            }
                                        });
                                    }
                                });


                                let invoice_optional_inputs = Models.software_setting_by_key("invoice_optional_inputs",$rootScope);
                                if (invoice_optional_inputs){
                                    if (invoice_optional_inputs.vat == 1 && invoice_optional_inputs.vat_type === 'item'){
                                        $scope.vat_switch = 1;
                                    }


                                }
                                $timeout(function () {


                                    Models.init_requirement();
                                    altair_forms.textarea_autosize();
                                    let upload_image_size = Models.get_upload_image_size("square");
                                    Models.image_size_adjustment();
                                    $(".dropify")
                                        // .attr("data-min-width",upload_image_size.width)
                                        // .attr("data-max-width",upload_image_size.width)
                                        // .attr("data-min-height",upload_image_size.height)
                                        // .attr("data-max-height",upload_image_size.height);
                                    $(".image-messages .width").text(upload_image_size.width);
                                    $(".image-messages .height").text(upload_image_size.height);
                                    Models.dropify();

                                    if ($scope.ecommerce || $scope.item_additional_fields.extra_image.active){
                                        Models.multiple_image_uploader().init({
                                            minHeight:upload_image_size.height,
                                            maxHeight:upload_image_size.height,
                                            minWidth:upload_image_size.width,
                                            maxWidth:upload_image_size.width,
                                            message:"Add more images"
                                        });
                                    }
                                    if ($scope.ecommerce){
                                        $("#page_content").on("keyup",".item-video-field",function () {
                                            let url = "https://www.youtube.com/embed/"+$(this).val();
                                            $(".item-video").attr("src",url);
                                        });


                                        let editor = Models.ck_editor_init();
                                        editor.init({
                                            element:"short_description",
                                            word_limit:$scope.short_description_word_limit,
                                            limit_counter:function(instance){
                                                let message_elem = $("[data-editor-id='"+this.element+"']");
                                                let value = instance.getData();
                                                let count_word = Models.word_count(value);
                                                if (count_word <= this.word_limit){
                                                    message_elem.find(".message").removeClass("uk-text-danger");
                                                }
                                                else{
                                                    message_elem.find(".message").addClass("uk-text-danger");
                                                }
                                                let remain = this.word_limit - count_word;
                                                message_elem.find(".word-remaining").text(remain);
                                            },
                                            onInit:function (instance) {
                                                ck_instance_short_desc = instance;
                                                $("[data-editor-id='"+this.element+"']").find(".word-remaining").text(this.word_limit);
                                            },
                                            onChange:function (instance) {
                                                this.limit_counter(instance);
                                            }
                                        });

                                        $timeout(function () {
                                            editor.init({
                                                element:"description",
                                                onInit:function (instance) {
                                                    ck_instance_1 = instance;
                                                },
                                            });
                                        },1000);
                                    }
                                    if($scope.item_additional_fields.feature.active){
                                        $timeout(function () {
                                            let editor = Models.ck_editor_init();
                                            editor.init({
                                                element:"feature",
                                                word_limit:$scope.feature_word_limit,
                                                limit_counter:function(instance){
                                                    let message_elem = $("[data-editor-id='"+this.element+"']");
                                                    let value = instance.getData();
                                                    let count_word = Models.word_count(value);
                                                    if (count_word <= this.word_limit){
                                                        message_elem.find(".message").removeClass("uk-text-danger");
                                                    }
                                                    else{
                                                        message_elem.find(".message").addClass("uk-text-danger");
                                                    }
                                                    let remain = this.word_limit - count_word;
                                                    message_elem.find(".word-remaining").text(remain);
                                                },
                                                onInit:function (instance) {
                                                    ck_instance_feature = instance;
                                                    $("[data-editor-id='"+this.element+"']").find(".word-remaining").text(this.word_limit);
                                                    this.limit_counter(instance);
                                                },
                                                onChange:function (instance) {
                                                    this.limit_counter(instance);
                                                }
                                            });
                                        },1000);
                                    }

                                    altair_forms.dynamic_fields_2();
                                    Models.tags_maker("#item-size-selectize",{
                                        plugins: {
                                            'remove_button': {
                                                label: ''
                                            }
                                        },
                                        onChange:function () {
                                            Models.selectize_height_reinitialized(this);
                                        },

                                    });



                                    setTimeout(function() {
                                        // reinitialize uikit margin
                                        altair_uikit.reinitialize_grid_margin();
                                    },290);
                                    let options = {
                                        type:"item_brand",
                                        class_name:".brand-chooser",
                                    };
                                    Models.tag_chooser($http,$scope,function (element) {

                                    },options);

                                    options = {
                                        type:"item_group",
                                        class_name:".group-chooser",
                                    };
                                    Models.tag_chooser($http,$scope,function (element) {

                                    },options);

                                    options = {
                                        type:"item_rack",
                                        class_name:".rack-chooser",
                                        multiple:true
                                    };
                                    Models.tag_chooser($http,$scope,function (element) {

                                    },options);
                                    options = {
                                        type:"item_size",
                                        class_name:".size-chooser",
                                    };
                                    Models.tag_chooser($http,$scope,function (element) {

                                    },options);
                                    options = {
                                        type:"item_inventory_type",
                                        class_name:".inventory-type-chooser",
                                    };
                                    Models.tag_chooser($http,$scope,function (element) {

                                    },options);

                                    options = {
                                        type:"item_category",
                                        class_name:".category-chooser",
                                    };
                                    Models.tag_chooser($http,$scope,function (element) {

                                    },options);

                                    Models.tags_maker(".parts-number-tags",{});
                                    Models.tags_maker(".seo-tags",{
                                        onChange:function (value) {
                                            $(this.$input).closest(".seo-tags-area").find("[data-clipboard-text]").attr("data-clipboard-text",value);
                                        }
                                    });
                                    let clipboard = new ClipboardJS('.tag-copy');
                                    clipboard.on('success', function(e) {
                                        $(e.trigger).attr("title","Tag copied");
                                        UIkit.tooltip(e.trigger).show();
                                        setTimeout(function () {
                                            $(e.trigger).attr("title","Copy to clipboard");
                                            UIkit.tooltip(e.trigger).hide();
                                        },1000)

                                    });



                                    $(".notification-switch").on('ifChecked', function(event){
                                        $(".notification-amount-field").removeClass("uk-hidden");
                                    });
                                    $(".notification-switch").on('ifUnchecked', function(event){
                                        $(".notification-amount-field").addClass("uk-hidden");
                                    });
                                    $("#first_in_first_out").on('change', function(event){
                                        let status = $(this).prop("checked");
                                        if (!status){
                                            $(".average-price-day").removeClass("uk-hidden");
                                        }
                                        else{
                                            $(".average-price-day").addClass("uk-hidden");
                                        }
                                    });

                                    $scope.fields_update = function(option){
                                        $("[name='item_name']").val("Copy of "+option.name);
                                        $("[name='item_unit']").val(option.unit_name);
                                        $("[name='model_number']").val("Copy of "+option.model_number);
                                        $("[name='delivery_time']").val(option.delivery_time);
                                        $("[name='selling_price']").val(option.selling_price);
                                        $("[name='purchase_price']").val(option.purchase_price);
                                        $("[name='parts_number']").val(option.parts_number);
                                        $("[name='style']").val(option.style);
                                        $("[name='expire_day']").val(option.expire_day);
                                        $("[name='barcode']").val("Copy of "+option.barcode);
                                        $("[name='code']").val("Copy of "+option.item_code);
                                        $("[name='country_of_origin']").val(option.country_of_origin);
                                        $("[name='weight_per_unit']").val(option.weight_per_unit);

                                        if ($(".category-chooser select").length){
                                            Models.get_selectize_instance(".category-chooser select").setValue(option.category_id);
                                        }

                                        if ($(".group-chooser select").length){
                                            Models.get_selectize_instance(".group-chooser select").setValue(option.group_id);
                                        }
                                        if ($(".brand-chooser select").length){
                                            Models.get_selectize_instance(".brand-chooser select").setValue(option.brand_id);
                                        }

                                        if ($(".size-chooser select").length){
                                            option.sizes.forEach(function (size_item) {
                                                Models.get_selectize_instance(".size-chooser select").addItem(size_item.size_id);
                                            });

                                        }
                                        if ($(".rack-chooser select").length){
                                            option.racks.forEach(function (rack_item) {
                                                Models.get_selectize_instance(".rack-chooser select").addItem(rack_item.rack_id);
                                            });

                                        }


                                        Models.request_sender($http,"get","item_info",function (item_info) {
                                            if (ck_instance_short_desc){
                                                ck_instance_short_desc.setData(item_info.short_description);
                                            }
                                            if (ck_instance_1){
                                                ck_instance_1.setData(item_info.description);
                                            }

                                            if ($(".seo-tags").length){
                                                let tag_selectize = Models.get_selectize_instance(".seo-tags");
                                                item_info.seo_tags.split(",").forEach(function (tag) {
                                                    tag_selectize.addOption({
                                                        label:tag,
                                                        value:tag
                                                    });
                                                    tag_selectize.addItem(tag);
                                                });


                                            }

                                            if ($(".size-chooser select").length){
                                                option.sizes.forEach(function (size_item) {
                                                    Models.get_selectize_instance(".size-chooser select").addItem(size_item.size_id);
                                                });

                                            }

                                            if ($(".inventory-type-chooser select").length){
                                                option.inventory_types.forEach(function (inventory_type_item) {
                                                    Models.get_selectize_instance(".inventory-type-chooser select").addItem(inventory_type_item.inventory_type_id);
                                                });

                                            }


                                        },["'"+option.item_id+"'"]);






                                        Models.init_requirement();
                                    };


                                    Models.item_finder($http,$rootScope,{
                                        key_name:"only_item",
                                        clone_view:true,
                                        onInitialize:function(){

                                        },
                                        onChange:function (value,instance) {
                                            let option = Models.filter_in_array(Models.get_list_from_selectize(instance),{
                                                value
                                            });

                                            if (option){
                                                $scope.$applyAsync(function () {
                                                    $scope.fields_update(option);
                                                });
                                            }
                                        }
                                    });

                                    if ($scope.item_additional_fields.qrcode.active){


                                        Models.request_sender($http,"get","new_qrcode",function (response) {
                                            if (response.status) {
                                                $scope.qrcode = response.data;
                                                Models.init_requirement();

                                            }
                                        });

                                        Models.qrcode_scanner($scope,{
                                            onScan:function (content) {
                                                // $("input[name='qrcode']").val(content);
                                                Models.request_sender($http,"get","get_pos_scan_clone_item",function (scan_response) {
                                                    if (scan_response.status){
                                                        $scope.fields_update(scan_response.data);
                                                    }
                                                },["'"+content+"'"]);
                                            }
                                        })
                                    }



                                    // Models.item_vat_adjustment($http,$rootScope);

                                });
                            });
                        });
                    });

                });
            });
        });
    });


    $scope.submit = function () {
        let other = {
            form_name:".add-item"
        };
        let tree = [
            {
                element_name: ".tree-radio",
                selected_name: "category",
                active_name: "parent"
            },
            {
                element_name:".access-permission-branches" ,
                selected_name:"permission_branches[]" ,
                active_name:"parent"
            }
        ];
        other.fancy_tree = tree;
        let vat_type = "flat";
        let vat_data_type = $(".vat-type .uk-active").attr("data-type");
        if (vat_data_type){
            if (vat_data_type === "percent"){
                vat_type = "percent";
            }
        }


        other.data = {
            vat_type:vat_type,
        };

        if ($scope.ecommerce){
            other.data.short_description = ck_instance_short_desc.getData();
            other.data.description = ck_instance_1.getData();
            if (Models.word_count(other.data.short_description) > $scope.short_description_word_limit){
                Models.notify("Too large short description");
                return;
            }
        }
        else if ($scope.item_additional_fields.feature.active){
            other.data.feature = ck_instance_feature.getData();
            if (Models.word_count(other.data.feature) > $scope.feature_word_limit){
                Models.notify("Too large feature");
                return;
            }
        }

        if (!$scope.vat_switch){
            other.data.vat_amount = 0;
            other.data.vat = 0;
        }
        if (!$scope.commission_switch){
            other.data.sale_commission_amount = 0;
            other.data.purchase_commission_amount = 0;
        }
        if (!$scope.labor_cost_switch){
            other.data.sale_labor_cost_amount = 0;
            other.data.purchase_labor_cost_amount = 0;
        }
        // sales labor cost type
        let sale_labor_cost_type = "flat";
        let sale_labor_cost_data_type = $(".sales-labor-cost-type .uk-active").attr("data-type");
        if (sale_labor_cost_data_type){
            if (sale_labor_cost_data_type === "percent"){
                sale_labor_cost_type = "percent";
            }
        }
        other.data.sale_labor_cost_type = sale_labor_cost_type;

        // purchase labor cost type
        let purchase_labor_cost_type = "flat";
        let purchase_labor_cost_data_type = $(".purchase-labor-cost-type .uk-active").attr("data-type");
        if (purchase_labor_cost_data_type){
            if (purchase_labor_cost_data_type === "percent"){
                purchase_labor_cost_type = "percent";
            }
        }

        other.data.purchase_labor_cost_type = purchase_labor_cost_type;

        // sales commission type
        let sale_commission_type = "flat";
        let sale_commission_data_type = $(".sales-commission-type .uk-active").attr("data-type");
        if (sale_commission_data_type){
            if (sale_commission_data_type === "percent"){
                sale_commission_type = "percent";
            }
        }

        other.data.sale_commission_type = sale_commission_type;

        // purchase commission type
        let purchase_commission_type = "flat";
        let purchase_commission_data_type = $(".purchase-commission-type .uk-active").attr("data-type");
        if (purchase_commission_data_type){
            if (purchase_commission_data_type === "percent"){
                purchase_commission_type = "percent";
            }
        }

        other.data.purchase_commission_type = purchase_commission_type;
        $scope.rootScope = $rootScope;
        Models.request_sender($http,"post","add_item",function (data) {
            if (data.status){
                let url = "/items";
                Models.add_action(data,$location,url);

            }
            // console.log(data);
        },[],other,$scope);
    };
}]);