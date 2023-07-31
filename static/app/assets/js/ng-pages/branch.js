// branch
app.register.controller("branch",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.page_title = "Branch info";
    $scope.edit_page_name = "edit-branch";
    $scope.customize_permission = 0;
    Models.get_basic_info($http,$rootScope,function () {
        if (Models.logged_user_type($rootScope) !== "auditor"){
            $scope.customize_permission = 1;
        }
        let page_name = Models.page_name($location);
        if (page_name === "my-company"){
            $scope.page_title = "Company info";
            $scope.edit_page_name = "edit-my-company";
        }
        $scope.payroll = Models.software_setting_by_key("payroll",$rootScope);

        let member_id = $routeParams.member_id;
        Models.request_sender($http,"get","branch_info",function (data) {
            $scope.page_title = Models.readable_text(data.type)+" info";

            $scope.branch = data;

            $timeout(function () {
                Models.google_map_resource(function () {
                    Models.google_map.init(function (container) {
                        let current_marker = null;
                        if ($scope.branch.map_switch){
                            current_marker = container.add_marker({
                                lat:Number($scope.branch.latitude),
                                lng:Number($scope.branch.longitude),
                                icon:'store',
                                set_center:true
                            });
                        }

                    },document.getElementById("map"))
                });
                altair_uikit.reinitialize_grid_margin();

            })
            // console.log(data);
        },["'"+member_id+"'",1]);
    })
}]);
