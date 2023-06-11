// store edit
app.register.controller("edit_store",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.page_title = "Edit store";
    let latitude = 0;
    let longitude = 0;
    $scope.reference_id = $routeParams.reference_id || null;
    Models.dropify_resource(function () {
        Models.google_map_resource(function () {
            $scope.$applyAsync(function () {
                Models.get_basic_info($http,$rootScope,function () {
                    $scope.type = Models.id_type_name($routeParams.store_id,$rootScope);
                    let store_id = $routeParams.store_id;
                    let member_id = "";

                    // Get profile information
                    Models.request_sender($http,"get","store_info",function (data) {
                        console.log(data);
                        $scope.store = data;
                        $scope.name = data.name;
                        $scope.member_id = data.member_id;
                        member_id = data.member_id;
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
                                type: "country",
                                default_value: $scope.store.country
                            };
                            Models.tag_chooser($http,$scope,function () {

                            },tag_options);

                            Models.controller_finder($http,$rootScope,{
                                element:".sale-representative-selectize",
                                controller_type:'sale_representative'
                            });


                            Models.google_map.init(function (container,) {
                                let current_marker = null;
                                if ($scope.store.latitude != 0){
                                    current_marker = container.add_marker({
                                        lat:Number($scope.store.latitude),
                                        lng:Number($scope.store.longitude),
                                        icon:'store',
                                        set_center:true
                                    });
                                }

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
                                        $scope.store.latitude = event.latLng.lat();
                                        $scope.store.longitude = event.latLng.lng();
                                    });

                                })



                            },document.getElementById("map"))

                        });

                    },["'"+store_id+"'"]);

                    $scope.submit = function () {
                        let others = {
                            form_name:".edit-store",
                            data: {
                                store_id:store_id,
                                member_id:$scope.member_id,
                                before_banner:$scope.store.banner,
                                before_logo:$scope.store.logo,
                                edit:1,
                            }
                        };

                        Models.request_sender($http,"update","edit_store",function (data) {
                            if (data.status){
                                let url = "/stores"+($scope.reference_id ? '/' + $scope.reference_id : '');
                                Models.add_action(data,$location,url);

                            }
                        },[],others);
                    };
                });
            });
        });

    });

}]);