/// registration when place order but user not logged
app.register.controller("customer_login_registration",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {

    $scope.reference = $routeParams.reference || null;
    Models.get_basic_info($http,$rootScope,function () {
        $timeout(function () {
            Models.init_requirement();
        });

        $scope.submit = function () {
            let other_data = {
                form_name:".registration-form"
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
