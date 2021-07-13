// item view
app.register.controller("item",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.vat_switch = 0;
    $scope.commission_switch = 0;
    $scope.labor_cost_switch = 0;
    let item_id = $routeParams.item_id;
    Models.get_basic_info($http,$rootScope,function () {
        let invoice_bill_options = Models.software_setting_by_key("invoice_bill_options",$rootScope);
        if (invoice_bill_options){
            if (invoice_bill_options.vat == 1){
                $scope.vat_switch = 1;
            }
            if (invoice_bill_options.commission == 1){
                $scope.commission_switch = 1;
            }
            if (invoice_bill_options.labor_cost == 1){
                $scope.labor_cost_switch = 1;
            }

        }

        Models.request_sender($http,"get","item_info",function (data) {
            $scope.item = data;
            $timeout(function () {
                altair_md.checkbox_radio();
                altair_forms.switches();
            });
        },["'"+item_id+"'"]);
    });


}]);
