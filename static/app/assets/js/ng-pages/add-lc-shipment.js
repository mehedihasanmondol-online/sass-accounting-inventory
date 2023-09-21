// add item_set
app.register.controller("add_lc_shipment",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {

    $scope.name = "";
    $scope.shipping_advance_permission = 0;
    $scope.issue_date = moment().format("YYYY-MM-DD");
    Models.get_basic_info($http,$rootScope,function () {
        Models.multiple_script_loader([
            "static/app/assets/js/ng-functions/document.js",
            "static/app/assets/js/ng-functions/sale-calculation.js",
            "static/app/assets/js/pages/page_documents.js",
        ],function () {
            Models.item_resource(function () {
                Models.handlebars_resource(function () {
                    $scope.$applyAsync(function () {
                        $scope.shipping_advance_permission = Models.permission_of_part("shipping_advance_fields",$rootScope);
                        $scope.item_additional_fields = Models.software_setting_by_key('item_additional_fields',$rootScope);
                        $scope.manufacture_switch = Models.is_manufacture_switch_on($rootScope);

                        $scope.root = $rootScope;
                        $scope.template_data = JSON.stringify({
                            item_additional_fields:$scope.item_additional_fields,
                            manufacture_switch:$scope.manufacture_switch,
                        });
                        Models.request_sender($http,"get","new_lc_shipment_name",function (response) {
                            if (response.status){
                                $scope.name = response.data;

                            }
                            $timeout(function () {
                                Models.init_requirement();
                                Models.customer_vendor_finder($http,$rootScope,{
                                    key_name:'supplier',
                                    user_type:'vendor',
                                    element:".supplier-finder",
                                    onInitialize:function (instance) {
                                    }
                                },$scope);

                                altair_forms.dynamic_fields(null,null,null,function (element,brand_new) {
                                    altair_uikit.reinitialize_grid_margin();
                                    Models.init_requirement();

                                    altair_documents.item_selectize_requirement('lc_shipment_items',false,$http,$scope,false,false);

                                    Models.customer_vendor_finder($http,$rootScope,{
                                        key_name:'customer',
                                        user_type:'customer',
                                        element:".user-selector,.end-user-finder",
                                        onInitialize:function (instance) {
                                        }
                                    },$scope);

                                });

                                $("#page_content").on("click",".btnSectionCopy",function () {
                                    let row = $(this).closest(".form_section");
                                    let clean_row = row.clone();
                                    clean_row.find("[name='unit_id[]'],[name='time[]']").val("").end();

                                    clean_row.find(".selectize-control.branch-item-finder").remove().end();
                                    clean_row.find("select.branch-item-finder").removeClass("selectized");
                                    let branch_item_id = clean_row.find("select.branch-item-finder").val();
                                    clean_row.find("select.branch-item-finder").removeAttr("data-default-value");
                                    clean_row.find("select.branch-item-finder option").val("").text("Item");

                                    clean_row.find(".selectize-control.end-user-finder").remove().end();
                                    clean_row.find("select.end-user-finder").removeClass("selectized");
                                    let customer_id = clean_row.find("select.end-user-finder").val();
                                    clean_row.find("select.end-user-finder").removeAttr("data-default-value");
                                    clean_row.find("select.end-user-finder option").val("").text("Customer");
                                    
                                    clean_row.find(".selectize-control.document-service-unit").remove().end();
                                    clean_row.find("select.document-service-unit").removeClass("selectized");
                                    let unit_id = clean_row.find("select.document-service-unit").val();
                                    clean_row.find("select.document-service-unit").removeAttr("data-default-value");
                                    clean_row.find("select.document-service-unit option").val("").text("Unit");
                                    
                                    
                                    
                                    clean_row.addClass('new-copy');
                                    row.after(clean_row);


                                    altair_documents.item_selectize_requirement('lc_shipment_items',false,$http,$scope,false,false,true,true,true,{
                                        itemOnInitialize:function (instance) {
                                            instance.setValue(branch_item_id)
                                        }
                                    });

                                    Models.customer_vendor_finder($http,$rootScope,{
                                        key_name:'customer',
                                        user_type:'customer',
                                        element:".user-selector,.end-user-finder",
                                        onInitialize:function (instance) {
                                            instance.setValue(customer_id)
                                        }
                                    },$scope);

                                    Models.item_finder($http,$rootScope,{
                                        key_name:"only_item",
                                        create:true,
                                        dropDownAnimation:true,
                                        onInitialize:function(instance){
                                            instance.setValue(item_id);
                                            // instance.updatePlaceholder("Item");
                                        },
                                        onChange:function (value,instance) {
                                            $(instance.$input).closest(".form_section").find("input[name='unit_id[]']").val(0);
                                            let option = Models.filter_in_array(Models.get_list_from_selectize(instance),{value});
                                            if (option){
                                                $(instance.$input).closest(".form_section").find("input[name='unit_id[]']").val(option.default_unit_id);
                                            }
                                        }
                                    });
                                    row.find('.btnSectionClone').replaceWith('<a href="#" class="btnSectionRemove"><i class="material-icons md-24">&#xE872;</i></a>');

                                    altair_uikit.reinitialize_grid_margin();


                                });


                                setTimeout(function() {
                                    // reinitialize uikit margin
                                    altair_uikit.reinitialize_grid_margin();
                                },290);

                            });

                        });


                    });
                })
            });
        });



    });

    $scope.submit = function () {
        let other = {
            form_name:".add-shipment"
        };
        Models.request_sender($http,"post","add_lc_shipment",function (data) {
            if (data.status){
                let url = "/lc-shipments";
                Models.add_action(data,$location,url);

            }
            // console.log(data);
        },[],other,$scope);
    };
}]);