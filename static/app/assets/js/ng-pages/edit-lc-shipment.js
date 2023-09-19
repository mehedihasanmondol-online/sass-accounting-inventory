// add shipment
app.register.controller("edit_lc_shipment",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {

    $scope.name = "";
    $scope.shipping_advance_permission = 0;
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
                        Models.request_sender($http,"get","lc_shipment_info",function (data) {
                            $scope.shipment = data.data;
                            $scope.total_items = 0;
                            Models.custom_selectize(".shipment-status-selectize",{
                                options:[
                                    {
                                        "name":"Booked",
                                        "label":"Booked",
                                        "value":"Booked",
                                    },
                                    {
                                        "name":"Forwarded",
                                        "label":"Forwarded",
                                        "value":"Forwarded",
                                    },
                                    {
                                        "name":"Flight done",
                                        "label":"Flight done",
                                        "value":"Flight done",
                                    },
                                    {
                                        "name":"Released",
                                        "label":"Released",
                                        "value":"Released",
                                    },
                                    {
                                        "name":"Ready for D/L",
                                        "label":"Ready for D/L",
                                        "value":"Ready for D/L",
                                    },

                                ],
                                onInitialize:function () {
                                    this.setValue($scope.shipment.status_text);
                                }
                            });
                            $timeout(function () {
                                Models.init_requirement();
                                Models.customer_vendor_finder($http,$rootScope,{
                                    key_name:'supplier',
                                    user_type:'vendor',
                                    element:".supplier-finder",
                                    onInitialize:function (instance) {
                                    }
                                },$scope);

                                let wraper = $("[data-dynamic-fields]");
                                let template = $("#field_template_modal").html() || '';
                                let i = 0;

                                for (let shipment_item of $scope.shipment.items){
                                    let output = Models.compiler(template,Object.assign(shipment_item,{
                                        index:i,
                                        disabled:$scope.shipment.status_text !== 'Booked' ? 'disabled' : '',
                                        delete_button:$scope.shipment.items.length - 1 !== i,
                                    }));
                                    wraper.append(output);
                                    i++;
                                }
                                wraper.attr('dynamic-fields-counter',i);

                                altair_forms.dynamic_fields($(".items"),null,$scope.shipment.items.length,function (element,brand_new) {

                                    if (brand_new){
                                       $(element).find(".branch-item-finder").removeAttr("data-default-value");
                                       $(element).find(".document-service-inventory-type").removeAttr("data-default-value");
                                       $(element).find(".document-service-size").removeAttr("data-default-value");
                                       $(element).find(".document-service-unit").removeAttr("data-default-value");
                                       $(element).find("input[name='quantity[]']").val(1);
                                    }

                                    altair_documents.item_selectize_requirement('lc_shipment_items',false,$http,$scope,false,false);

                                    Models.customer_vendor_finder($http,$rootScope,{
                                        key_name:'customer',
                                        user_type:'customer',
                                        element:".user-selector,.end-user-finder",
                                        onInitialize:function (instance) {
                                        }
                                    },$scope);

                                    // altair_uikit.reinitialize_grid_margin();
                                    Models.init_requirement();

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
                                },300);

                            });


                        },["'"+$routeParams.id+"'"]);

                    });
                })
            });
        });



    });

    $scope.submit = function () {
        let other = {
            form_name:".edit-item-set",
            data:{
                id:$routeParams.id
            }
        };
        Models.request_sender($http,"update","edit_lc_shipment",function (data) {
            if (data.status){
                let url = "/lc-shipments";
                Models.add_action(data,$location,url);

            }
            // console.log(data);
        },[],other,$scope);
    };


}]);