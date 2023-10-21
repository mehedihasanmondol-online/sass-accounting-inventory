// customer promotion
app.register.controller("payroll_coverage",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.page_title = "Set Coverage";

    $scope.template_types = [];
    $scope.customers = [];
    let ck_instance = {};
    let promotion_ck_instance = null;
    $scope.default_template = {};

    Models.fancy_tree_resource(function () {
        $scope.$applyAsync(function () {
            Models.get_basic_info($http,$rootScope,function () {

                $scope.current_branch_name = Models.logged_branch($rootScope).name;
                $scope.current_date = moment().format("Do MMMM, YYYY");
                $scope.current_shift_name = 'Not selected';
                Models.controller_finder($http,$rootScope,{
                    element:".admin-selectize",
                    controller_type:'admin',
                    image:true,
                    onInitialize:function () {

                    }
                });
                Models.controller_finder($http,$rootScope,{
                    element:".admin-selectize-2",
                    controller_type:'admin',
                    image:true,
                    onChange:function (value) {
                        $scope.$applyAsync(function () {
                            $scope.current_shift_name = 'Finding...';
                        });

                        Models.request_sender($http,"get","get_user_shift_name",function (response) {
                            if (response.status){
                                $scope.current_shift_name = response.data;
                            }
                            else{
                                $scope.current_shift_name = 'Not found';
                            }
                        },["'"+value+"'"])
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
