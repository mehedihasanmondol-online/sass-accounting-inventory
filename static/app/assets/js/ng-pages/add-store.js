// Add store
app.register.controller("add_store",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {

    $scope.page_title = "Add new store";


    Models.dropify_resource(function () {
        Models.google_map_resource(function () {
            $scope.$applyAsync(function () {
                Models.get_basic_info($http,$rootScope,function () {
                    $scope.store = {};

                    $timeout(function () {
                        Models.init_requirement();
                        Models.dropify({
                            messages: {
                                'default': 'Upload banner (1650 x 290)',
                            }
                        });
                        Models.dropify({
                            messages: {
                                'default': 'Upload',
                                'replace': '',
                                'remove':  'x',
                                'error':   'Ooops'
                            }
                        },".profile-dropify");

                        let tag_options = {
                            class_name: ".country-tag-chooser",
                            type: "country"
                        };

                        Models.tag_chooser($http,$scope,function () {

                        },tag_options);
                        Models.controller_finder($http,$rootScope,{
                            element:".sale-representative-selectize",
                            controller_type:'sale_representative'
                        });

                        Models.google_map.init(function (container) {
                            let current_marker = null;

                            container.get_current_position(function (la,lo) {
                                current_marker = container.add_marker({
                                    lat:la,
                                    lng:lo,
                                    icon:'store'
                                });
                                $scope.$applyAsync(function () {
                                    $scope.latitude = la;
                                    $scope.longitude = lo;
                                });

                            });
                            container.map.addListener('click',function (event) {
                                if (current_marker){
                                    current_marker.setMap(null);
                                }
                                current_marker = container.add_marker({
                                    lat:event.latLng.lat(),
                                    lng:event.latLng.lng(),
                                    icon:'store'
                                });

                                $scope.$applyAsync(function () {
                                    $scope.latitude = event.latLng.lat();
                                    $scope.longitude = event.latLng.lng();
                                });

                            })



                        },document.getElementById("map"))

                    });
                });
            });
        });

    });


    $scope.submit = function () {
        let other_data = {
            form_name:".add-store",
        };
        Models.request_sender($http,'post',"add_store",function (data) {
            if (data.status){
                let url = "/stores"+($scope.reference_id ? '/'+$scope.reference_id : '');

                Models.add_action(data,$location,url);
            }

        },[],other_data)
    };


}]);
