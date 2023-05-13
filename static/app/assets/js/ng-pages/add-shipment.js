// add item_set
app.register.controller("add_shipment",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {

    $scope.name = "";
    Models.get_basic_info($http,$rootScope,function () {
        Models.multiple_script_loader([
            "static/app/assets/js/ng-functions/document.js",
        ],function () {
            Models.item_resource(function () {
                Models.handlebars_resource(function () {
                    $scope.$applyAsync(function () {
                        Models.request_sender($http,"get","new_shipment_name",function (response) {
                            if (response.status){
                                $scope.name = response.data;

                            }
                            $timeout(function () {
                                Models.init_requirement();
                                altair_forms.dynamic_fields(null,null,null,function (element,brand_new) {
                                    altair_uikit.reinitialize_grid_margin();
                                    Models.init_requirement();

                                    Models.branch_item_finder($http,$rootScope,{
                                        key_name:"branch_item",
                                        dropDownAnimation:true,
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