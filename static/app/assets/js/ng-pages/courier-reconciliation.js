// route history report
app.register.controller("logged_device_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Courier reconciliation";
    let visible_columns = [];

    let loaded = 0;
    $scope.status = $routeParams.status || 'delivered';

    Models.handlebars_resource(function () {
        $scope.$applyAsync(function () {
            Models.get_basic_info($http,$rootScope,function () {
                $scope.update_report = function(){
                    $scope.report_switch = 0;
                    $scope.total = 0;
                    $scope.total_data = {};
                    let other = {
                        form_name:".report-form",
                        data:{
                            type: $scope.status
                        }
                    };
                    Models.request_sender($http,"get","courier_reconciliations",function (response) {
                        $scope.report_switch = 1;
                        $scope.api_id = response.api_id;
                        $scope.rows = response.data;
                        $timeout(function () {

                            Models.init_requirement();
                        });
                    },[],other);
                };

                Models.request_sender($http,"get","courier_api_requirement",function (response) {
                    $timeout(function () {
                        Models.custom_selectize(".courier-api-selectize",{
                            onInitialize:function () {
                                let instance = this;
                                response.data.apis.forEach(function (item,index) {
                                    if (index){
                                        instance.addOption({label:item,value:index})
                                    }

                                });
                                this.setValue(1);


                            },
                            onChange:function () {
                                $scope.update_report();
                            }
                        });
                        Models.init_requirement();
                    });
                });

                $scope.save_reconciliation = function(){
                    let other = {
                        form_name:".save-reconciliation",
                        data:{
                            type: $scope.status
                        }
                    };
                    Models.request_sender($http,"post","save_courier_reconciliation",function (response) {
                        if (response.status){
                            Models.notify("Changed has been saved");
                            $scope.update_report();
                        }
                    },[],other);
                };

            });
        });
    });

}]);
