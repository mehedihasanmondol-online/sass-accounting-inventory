/// registration when place order but user not logged
app.register.controller("customer_login_registration",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {

    $scope.reference = $routeParams.reference || null;
    $scope.redirection = $routeParams.redirection || null;
    $scope.page_title = "Login";
    Models.get_basic_info($http,$rootScope,function () {

        $timeout(function () {
            if (Models.page_name($location) == "customer-registration"){
                $scope.page_title = "Registration";
            }
            Models.init_requirement();
        });

        $scope.submit = function () {
            let other_data = {
                form_name:".registration-form",
                data:{
                    redirection:$scope.redirection
                }
            };

            Models.request_sender($http,'post',"login_signup",function (data) {
                if (data.status){
                    $rootScope.basic_info = data.basic_info;
                    $rootScope.main_menus = undefined;
                    $rootScope.logged_user_type = Models.logged_user_type($rootScope);

                    if ($rootScope.logged_user_type === 'customer'){
                        Models.script_load("static/app/assets/js/ng-functions/push_pull_notification.js",function () {
                            PushPullNotification.init($http);
                        });
                    }

                    if (data.redirection !== undefined){
                        $location.path(data.redirection);
                        return;
                    }

                    if ($scope.reference === 'order'){
                        $location.path("/order-proceed");
                    }
                    else{
                        $rootScope.previous_page();
                    }

                }
                else{
                    if (grecaptcha !== undefined){
                        grecaptcha.reset(recaptchaWidgetId1);
                    }

                }

            },[],other_data);
        };
    });



}]);
