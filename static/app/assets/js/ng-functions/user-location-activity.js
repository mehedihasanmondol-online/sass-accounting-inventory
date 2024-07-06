Models.user_location_activity = function ($http,$scope,$rootScope) {
    if (Models.logged_user_id($rootScope) && Models.logged_user_type($rootScope) === 'admin' && Models.software_setting_by_key("user_location_activity",$rootScope)){
        Models.script_load('static/app/assets/js/ng-functions/google_map.js',function () {
            $scope.online_request_sending = 0;
            $scope.set_online = function () {
                if (!$scope.online_request_sending){
                    $scope.online_request_sending = 1;
                    Models.google_map.get_current_position(function (la,lo) {
                        Models.request_sender($http,"update",'set_user_location_activity',function () {
                            $scope.online_request_sending = 0;
                        },[],{
                            data:{
                                latitude:la,
                                longitude:lo
                            }
                        },null,false);
                    });
                }
            };

            $scope.set_online();

            let online_interval = setInterval(function () {
                $scope.set_online();
            },60000 * 15);

            Models.intervals.push({
                key:"set_online_user",
                id:online_interval
            });
        });
    }

};