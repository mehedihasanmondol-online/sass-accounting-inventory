// customer promotion
app.register.controller("payroll_coverage",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.page_title = "Coverage";

    $scope.template_types = [];
    $scope.customers = [];
    let ck_instance = {};
    let promotion_ck_instance = null;
    $scope.default_template = {};
    Models.promotion_template_params = function(){
        return [
            {
                label:"Company name",
                value:"{{company_name}}",
            },
            {
                label:"Branch name",
                value:"{{branch_name}}",
            },
            {
                label:"Branch address",
                value:"{{branch_address}}",
            },



        ];
    };


    Models.fancy_tree_resource(function () {
        $scope.$applyAsync(function () {
            Models.get_basic_info($http,$rootScope,function () {

                Models.controller_finder($http,$rootScope,{
                    element:".admin-selectize",
                    controller_type:'admin',
                    onInitialize:function () {

                    }
                });
                Models.controller_finder($http,$rootScope,{
                    element:".admin-selectize-2",
                    controller_type:'admin',
                    onInitialize:function () {

                    }
                });

                $scope.submit = function () {
                    let other = {
                        form_name:".coverage-form",
                    };

                    Models.request_sender($http,"update","save_coverage",function (response) {
                        if (response.status){
                            Models.notify("Coverage added.");
                            if ($( '#dt_tableHeeshab' ).dataTable !== undefined){
                                let table = $( '#dt_tableHeeshab' ).dataTable().api();
                                if (table.context.length){
                                    table.draw();
                                }
                            }
                        }
                    },[],other);


                };
            });
        });
    });

}]);
