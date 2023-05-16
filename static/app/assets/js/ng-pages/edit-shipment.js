// add shipment
app.register.controller("edit_shipment",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {

    $scope.name = "";
    Models.get_basic_info($http,$rootScope,function () {
        Models.multiple_script_loader([
            "static/app/assets/js/ng-functions/item.js",
        ],function () {
            Models.item_resource(function () {
                Models.handlebars_resource(function () {
                    $scope.$applyAsync(function () {
                        Models.request_sender($http,"get","shipment_info",function (data) {
                            $scope.shipment = data.data;
                            $scope.total_items = 0;
                            $timeout(function () {
                                Models.init_requirement();

                                let wraper = $("[data-dynamic-fields]");
                                let template = $("#field_template_modal").html() || '';
                                let i = 0;

                                for (let shipment_item of $scope.shipment.items){
                                    let output = Models.compiler(template,{
                                        index:i,
                                        id:shipment_item.id,
                                        item_id:shipment_item.item_id,
                                        unit_id:shipment_item.unit_id,
                                        quantity:shipment_item.quantity,
                                        ctn_number:shipment_item.ctn_number,
                                        shipping_mark:shipment_item.shipping_mark,
                                        weight:shipment_item.weight,
                                        cmb:shipment_item.cmb,
                                        time:shipment_item.time,
                                        delete_button:$scope.shipment.items.length - 1 !== i,
                                    });
                                    wraper.append(output);
                                    i++;
                                }
                                wraper.attr('dynamic-fields-counter',i);

                                altair_forms.dynamic_fields($(".items"),null,$scope.shipment.items.length,function (element,brand_new) {

                                    if (brand_new){
                                       $(element).find(".item-finder").removeAttr("data-default-value");
                                       $(element).find("input[name='quantity[]']").val(1);
                                    }
                                    Models.item_finder($http,$rootScope,{
                                        key_name:"only_item",
                                        create:true,
                                        dropDownAnimation:true,
                                        onChange:function (value,instance) {
                                            $(instance.$input).closest(".form_section").find("input[name='unit_id[]']").val(0);
                                            let option = Models.filter_in_array(Models.get_list_from_selectize(instance),{value});
                                            if (option){
                                                $(instance.$input).closest(".form_section").find("input[name='unit_id[]']").val(option.default_unit_id);
                                            }
                                        }
                                    });

                                    altair_uikit.reinitialize_grid_margin();
                                    Models.init_requirement();

                                });

                                setTimeout(function() {
                                    // reinitialize uikit margin
                                    altair_uikit.reinitialize_grid_margin();
                                },290);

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
        Models.request_sender($http,"update","edit_shipment",function (data) {
            if (data.status){
                let url = "/shipments";
                Models.add_action(data,$location,url);

            }
            // console.log(data);
        },[],other,$scope);
    };


}]);