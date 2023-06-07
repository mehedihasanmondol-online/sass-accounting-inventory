// add item_set
app.register.controller("add_shipment",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {

    $scope.name = "";
    $scope.shipping_advance_permission = 0;
    Models.get_basic_info($http,$rootScope,function () {
        Models.multiple_script_loader([
            "static/app/assets/js/ng-functions/document.js",
        ],function () {
            Models.item_resource(function () {
                Models.handlebars_resource(function () {
                    $scope.$applyAsync(function () {
                        $scope.shipping_advance_permission = Models.permission_of_part("shipping_advance_fields",$rootScope);

                        Models.request_sender($http,"get","new_shipment_name",function (response) {
                            if (response.status){
                                $scope.name = response.data;

                            }
                            $timeout(function () {
                                Models.init_requirement();
                                altair_forms.dynamic_fields(null,null,null,function (element,brand_new) {
                                    altair_uikit.reinitialize_grid_margin();
                                    Models.init_requirement();

                                    Models.item_finder($http,$rootScope,{
                                        key_name:"only_item",
                                        dropDownAnimation:true,
                                        create:true,
                                        onChange:function (value,instance) {
                                            $(instance.$input).closest(".form_section").find("input[name='unit_id[]']").val(0);
                                            let option = Models.filter_in_array(Models.get_list_from_selectize(instance),{value});
                                            if (option){
                                                $(instance.$input).closest(".form_section").find("input[name='unit_id[]']").val(option.default_unit_id);
                                            }
                                        }
                                    });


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
        Models.request_sender($http,"post","add_shipment",function (data) {
            if (data.status){
                let url = "/shipments";
                Models.add_action(data,$location,url);

            }
            // console.log(data);
        },[],other,$scope);
    };
}]);