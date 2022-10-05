// user location activity
app.register.controller("user_location_activity",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.page_title = "Location";
    Models.google_map_resource(function () {
        Models.handlebars_resource(function () {
            $scope.$applyAsync(function () {
                Models.get_basic_info($http,$rootScope,function () {

                    Models.custom_selectize(".profile-type-selectize",{
                        options:[
                            {
                                label:"Customer",
                                value:"customer"
                            },
                            {
                                label:"Supplier",
                                value:"vendor"
                            },
                            {
                                label:"Distributor",
                                value:"distributor"
                            },
                            {
                                label:"Admin",
                                value:"admin"
                            },
                            {
                                label:"Sale representative",
                                value:"sale_representative"
                            },
                            {
                                label:"Auditor",
                                value:"auditor"
                            },





                        ],
                        onInitialize:function () {
                            if (!Models.software_setting_by_key("distribution",$rootScope)){
                                this.removeOption("distributor");
                                this.removeOption("sale_representative");
                            }
                        }
                    });

                    Models.google_map.init(function (container) {
                        $scope.$applyAsync(function () {

                            $scope.markers = [];


                            $scope.filter = function(loading=true){

                                Models.request_sender($http,"get","user_location_activity",function (response) {
                                    $scope.markers.forEach(function (marker) {
                                        marker.setMap(null);
                                    });
                                    $scope.markers = [];

                                    if (response.data.length){
                                        response.data.forEach(function (user) {
                                            user.profile_type = user.profile_type === 'vendor' ? 'supplier' : user.profile_type;
                                            let current_marker = container.add_marker({
                                                lat:Number(user.last_latitude),
                                                lng:Number(user.last_longitude),
                                                icon:user.profile_type,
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
                                },10000);

                                Models.intervals.push({
                                    key:"user_location",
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
