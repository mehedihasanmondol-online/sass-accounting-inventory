// profile
app.register.controller("profile",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.customize_permission = 0;
    $scope.payroll = 0;
    Models.get_basic_info($http,$rootScope,function () {
        if (Models.logged_user_type($rootScope) !== "auditor"){
            $scope.customize_permission = 1;
        }
        $scope.logged_member_id = Models.logged_user($rootScope).member_id || '';
        $routeParams.member_id = $routeParams.member_id || $scope.logged_member_id;
        $scope.payroll = Models.software_setting_by_key("payroll",$rootScope);
        Models.request_sender($http,"get","controller_info",function (data) {
            $scope.user = data;
            if (Models.logged_user_type($rootScope) === 'distributor' && Models.logged_user_id($rootScope) === data.user_id){
                $location.path('/distributor/'+ $routeParams.member_id);
            }
            else if (Models.logged_user_type($rootScope) === 'customer' && Models.logged_user_id($rootScope) === data.user_id){
                $location.path('/customer/'+ $routeParams.member_id);
            }
            else if (Models.logged_user_type($rootScope) === 'vendor' && Models.logged_user_id($rootScope) === data.user_id){
                $location.path('/vendor/'+ $routeParams.member_id);
            }



            // reformat joining date for date picker
            let joining_date = $scope.user.joining_date;
            let split = joining_date || "0000-00-00 00:00:00".split(" ");
            let date = split[0];
            $scope.user.joining_date = date;
            $scope.user_type = Models.id_type_name($scope.user.user_id,$rootScope);
            $timeout(function () {
                altair_uikit.reinitialize_grid_margin();
            });

            Models.clip_board_resource(function () {
                let clipboard = new ClipboardJS('.link-copy');
                clipboard.on('success', function(e) {
                    $(e.trigger).attr("title","Link copied");
                    UIkit.tooltip(e.trigger).show();
                    setTimeout(function () {
                        $(e.trigger).attr("title","Copy to clipboard");
                        UIkit.tooltip(e.trigger).hide();
                    },1000)

                });
            });
        },["'"+$routeParams.member_id+"'",true],);
    });
}]);
