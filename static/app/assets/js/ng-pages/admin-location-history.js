// store
app.register.controller("admin_location_history",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.page_title = "Admin location history";
    $scope.report_info = "";
    $scope.layout_fixing = 0;
    $scope.times = [];
    Models.google_map_resource(function () {
        Models.handlebars_resource(function () {
            $scope.$applyAsync(function () {
                Models.get_basic_info($http,$rootScope,function () {

                    Models.controller_finder($http,$rootScope,{
                        key_name:'admin',
                        controller_type:'admin',
                        element:".admin-selectize",
                    });
                    Models.custom_selectize(".date-type-selectize",{
                        options:[
                            {
                                label:"Today",
                                value:"current_date"
                            },
                            {
                                label:"Last day",
                                value:"last_date"
                            },

                        ],
                        onInitialize:function () {
                            this.setValue("current_date")
                        }
                    });

                    Models.google_map.init(function (container) {
                        $scope.$applyAsync(function () {

                            $scope.markers = [];


                            $scope.filter = function(loading=true){

                                Models.request_sender($http,"get","last_day_admin_location_history",function (response) {
                                    $scope.report_info = response.report_info;
                                    $scope.markers.forEach(function (marker) {
                                        marker.setMap(null);
                                    });
                                    $scope.markers = [];
                                    $scope.times = [];

                                    if (response.data.length){
                                        response.data.forEach(function (user) {
                                            let current_marker = container.add_marker({
                                                lat:Number(user.last_latitude),
                                                lng:Number(user.last_longitude),
                                                icon:'custom',
                                                data:{image:user.image == '' ? response.image : user.image,caption:user.caption},
                                                title:user.last_active_time,
                                                window:Models.compiler($('.marker-window-template').html(),{image:user.image == '' ? response.image : user.image,caption:user.caption})
                                            });

                                            $scope.markers.push(current_marker);
                                            $scope.times.push(user.caption);
                                        });

                                        if (!$scope.layout_fixing){
                                            $scope.layout_fixing = 1;

                                            $timeout(function () {
                                                $scope.filter(false);
                                            },1000);

                                        }
                                        $scope.times = $scope.times.filter((value, index, array) => array.indexOf(value) === index);

                                        $scope.times.reverse();

                                    }

                                },[],{
                                    form_name:".filter-form"
                                },null,loading);
                            };

                        });


                    },document.getElementById("map"),{
                        zoom:7
                    })
                })
            });
        });

    });

}]);
