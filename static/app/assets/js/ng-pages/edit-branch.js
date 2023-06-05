// branch edit
app.register.controller("edit_branch",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.page_title = "Edit branch";
    let latitude = 0;
    let longitude = 0;

    $scope.map_resource_loaded = 0;

    $scope.load_map_resource = function(call_back){
        if (!$scope.map_resource_loaded){
            Models.google_map_resource(function () {
                $scope.$applyAsync(function () {
                    $scope.map_resource_loaded = 1;
                    call_back();
                })
            });
        }
        else {
            call_back();
        }

    };

    Models.dropify_resource(function () {
        $scope.$applyAsync(function () {
            Models.get_basic_info($http,$rootScope,function () {
                $scope.default_branch_names = Models.default_branch_names($rootScope);
                $scope.type = Models.id_type_name($routeParams.branch_id,$rootScope);
                let page_name = Models.page_name($location);
                if (page_name === "edit-my-company"){
                    $scope.page_title = "Edit my company";
                }
                if ($scope.type === "delivery_center"){
                    $scope.page_title = "Edit delivery center";
                }
                else if ($scope.type === "office"){
                    $scope.page_title = "Edit office";
                }
                else if ($scope.type === "factory"){
                    $scope.page_title = "Edit factory";
                }
                else if ($scope.type === "warehouse"){
                    $scope.page_title = "Edit warehouse";
                }
                else if ($scope.type === "showroom"){
                    $scope.page_title = "Edit showroom";
                }
                else if ($scope.type === "project"){
                    $scope.page_title = "Edit project";
                }



                let branch_id = $routeParams.branch_id;
                let member_id = "";

                // Get profile information
                Models.request_sender($http,"get","branch_info",function (data) {
                    // console.log(data);
                    $scope.branch = data;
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
                            default_value: $scope.branch.country
                        };
                        Models.tag_chooser($http,$scope,function () {

                        },tag_options);

                        Models.controller_finder($http,$rootScope,{
                            element:".incharge-person-selectize",
                            controller_type:'admin'
                        });

                        $scope.load_map = function(latitude,longitude){
                            latitude = latitude !== undefined ? Number(latitude) : latitude;
                            longitude = longitude !== undefined ? Number(longitude) : longitude;
                            $(".map-container").removeClass("uk-hidden");
                            $scope.load_map_resource(function () {
                                Models.google_map.init(function (container) {
                                    let current_marker = null;

                                    container.get_current_position(function (la,lo) {
                                        la = latitude || la;
                                        lo = longitude || lo;
                                        current_marker = container.add_marker({
                                            lat:la,
                                            lng:lo,
                                            icon:'store'
                                        });

                                        $("[name='latitude']").val(la);
                                        $("[name='longitude']").val(lo);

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

                                        $("[name='latitude']").val(event.latLng.lat());
                                        $("[name='longitude']").val(event.latLng.lng());

                                    })

                                });
                            });
                            altair_uikit.reinitialize_grid_margin();
                        };

                        if ($scope.branch.map_switch){
                            $scope.load_map($scope.branch.latitude,$scope.branch.longitude);
                        }
                        $('#map_switch').on('change', function(event){
                            if ($(this).prop('checked')){
                                $scope.load_map();

                            }
                            else{
                                $(".map-container").addClass("uk-hidden");
                            }


                        });




                    });

                },["'"+branch_id+"'"]);

                $scope.submit = function () {
                    let others = {
                        form_name:".edit-branch",
                        data: {
                            branch_id:branch_id,
                            member_id:$scope.member_id,
                            before_banner:$scope.branch.banner,
                            before_logo:$scope.branch.logo,
                            edit:1,
                        }
                    };

                    Models.request_sender($http,"update","edit_branch",function (data) {
                        if (data.status){
                            if (page_name === "edit-my-company"){
                                let url = "/my-company/"+data.member_id;
                                Models.add_action(data,$location,url);
                            }
                            else{
                                let url = "/branches/"+$scope.type;
                                Models.add_action(data,$location,url);
                            }


                        }
                    },[],others);
                };
            });
        });
    });

}]);