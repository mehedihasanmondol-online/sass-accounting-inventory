// store
app.register.controller("sale_representative_location_history",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.page_title = "Sale representative location history";
    $scope.report_info = "";
    Models.google_map_resource(function () {
        Models.handlebars_resource(function () {
            $scope.$applyAsync(function () {
                Models.get_basic_info($http,$rootScope,function () {

                    Models.controller_finder($http,$rootScope,{
                        key_name:'sale_representative',
                        controller_type:'sale_representative',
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

                                    if (response.data.length){
                                        response.data.forEach(function (user) {
                                            let current_marker = container.add_marker({
                                                lat:Number(user.last_latitude),
                                                lng:Number(user.last_longitude),
                                                icon:'custom',
                                                data:{image:response.image,caption:user.caption},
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

                        });


                    },document.getElementById("map"),{
                        zoom:7
                    })
                })
            });
        });

    });

}]);
