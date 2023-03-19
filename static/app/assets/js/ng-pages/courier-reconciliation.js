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

                Models.request_sender($http,"get","courier_api_requirement",function (response) {
                    $scope.wallet_balance = response.data.redx_wallet_balance;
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

                                $scope.$applyAsync(function () {
                                    $scope.report_switch = 1;
                                });

                            },
                            onChange:function (value) {
                                $scope.$applyAsync(function () {
                                    $scope.api_id = value;
                                })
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
                            $( '#dt_tableHeeshab' ).dataTable().api().draw(false);
                        }
                    },[],other);
                };

                $scope.update_report = function(){
                    $( '#dt_tableHeeshab' ).dataTable().api().draw(false);
                };

            });
        });
    });

}]);
