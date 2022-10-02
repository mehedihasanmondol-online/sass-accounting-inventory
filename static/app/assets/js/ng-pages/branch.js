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

        let member_id = $routeParams.member_id;
        Models.request_sender($http,"get","branch_info",function (data) {
            $scope.page_title = Models.readable_text(data.type)+" info";

            $scope.branch = data;
            // console.log(data);
        },["'"+member_id+"'",1]);
    })
}]);
