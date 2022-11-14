// item view
app.register.controller("item",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.vat_switch = 0;
    $scope.commission_switch = 0;
    $scope.labor_cost_switch = 0;
    let item_id = $routeParams.item_id;
    $scope.customize_permission = 0;
    Models.get_basic_info($http,$rootScope,function () {
        if (Models.logged_user_type($rootScope) !== "auditor"){
            $scope.customize_permission = 1;
        }
        let invoice_optional_inputs = Models.software_setting_by_key("invoice_optional_inputs",$rootScope);
        if (invoice_optional_inputs){
            if (invoice_optional_inputs.vat == 1 && invoice_optional_inputs.vat_type === 'item'){
                $scope.vat_switch = 1;
            }


        }
        $scope.item_additional_fields = Models.software_setting_by_key('item_additional_fields',$rootScope);
        $scope.manufacture_switch = Models.is_manufacture_switch_on($rootScope);
        $scope.ecommerce = Models.software_setting_by_key("ecommerce",$rootScope);


        Models.request_sender($http,"get","item_info",function (data) {
            $scope.item = data;
            $timeout(function () {
                altair_md.checkbox_radio();
                altair_forms.switches();
            });
        },["'"+item_id+"'"]);
    });


}]);
