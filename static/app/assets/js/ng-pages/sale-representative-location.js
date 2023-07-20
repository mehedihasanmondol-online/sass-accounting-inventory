// store
app.register.controller("sale_representative_location",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.page_title = "Sale representative location";
    Models.google_map_resource(function () {
        Models.handlebars_resource(function () {
            $scope.$applyAsync(function () {
                Models.get_basic_info($http,$rootScope,function () {

                    Models.customer_vendor_finder($http,$rootScope,{
                        key_name:'distributor',
                        user_type:'distributor',
                        element:".distributor-selectize",
                    });

                    Models.google_map.init(function (container) {
                        $scope.$applyAsync(function () {

                            $scope.markers = [];


                            $scope.filter = function(loading=true){

                                Models.request_sender($http,"get","online_sale_representatives",function (response) {
                                    $scope.markers.forEach(function (marker) {
                                        marker.setMap(null);
                                    });
                                    $scope.markers = [];

                                    if (response.data.length){
                                        response.data.forEach(function (user) {
                                            let current_marker = container.add_marker({
                                                lat:Number(user.last_latitude),
                                                lng:Number(user.last_longitude),
                                                icon:'custom',
                                                data:user,
                                                title:user.name,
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
                                },60000*15);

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
