// store
app.register.controller("admin_location_history",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.page_title = "Admin location history";
    Models.google_map_resource(function () {
        Models.handlebars_resource(function () {
            $scope.$applyAsync(function () {
                Models.get_basic_info($http,$rootScope,function () {

                    Models.controller_finder($http,$rootScope,{
                        key_name:'admin',
                        controller_type:'admin',
                        element:".admin-selectize",
                    });

                    Models.google_map.init(function (container) {
                        $scope.$applyAsync(function () {

                            $scope.markers = [];


                            $scope.filter = function(loading=true){

                                Models.request_sender($http,"get","last_day_admin_location_history",function (response) {
                                    console.log(response)
                                    $scope.markers.forEach(function (marker) {
                                        marker.setMap(null);
                                    });
                                    $scope.markers = [];

                                    if (response.data.length){
                                        response.data.forEach(function (user) {
                                            let current_marker = container.add_marker({
                                                lat:Number(user.last_latitude),
                                                lng:Number(user.last_longitude),
                                                icon:'user',
                                                title:user.last_active_time,

                                                window:Models.compiler($('.marker-window-template').html(),user)
                                            });

                                            $scope.markers.push(current_marker);
                                        })
                                    }
                                },[],{
                                    form_name:".filter-form"
                                },null,loading);
                            };
                            $scope.filter();

                            let sr_interval = null;

                            let interval_on = function(){
                                sr_interval = setInterval(function () {
                                    $scope.filter(false);
                                },10000);

                                Models.intervals.push({
                                    key:"sr_location",
                                    id:sr_interval
                                });
                            };
                            let interval_off = function(){
                                clearInterval(sr_interval);
                            };

                            interval_on();

                            container.map.addListener('mouseover',function (event) {
                                interval_off();
                            });
                            container.map.addListener('mouseout',function (event) {
                                interval_on();
                            });


                        });


                    },document.getElementById("map"),{
                        zoom:7
                    })
                })
            });
        });

    });

}]);
