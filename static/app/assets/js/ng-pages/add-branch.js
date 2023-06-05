// Add branch
app.register.controller("add_branch",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {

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

    $scope.page_title = "Add new branch";
    $scope.type = "branch";
    if ($routeParams.type === "delivery_center"){
        $scope.page_title = "Add new Delivery center";
        $scope.type = $routeParams.type;
    }
    else if ($routeParams.type === "office"){
        $scope.page_title = "Add new Office";
        $scope.type = $routeParams.type;
    }
    else if ($routeParams.type === "showroom"){
        $scope.page_title = "Add new Showroom";
        $scope.type = $routeParams.type;
    }
    else if ($routeParams.type === "factory"){
        $scope.page_title = "Add new Factory";
        $scope.type = $routeParams.type;
    }
    else if ($routeParams.type === "warehouse"){
        $scope.page_title = "Add new Warehouse";
        $scope.type = $routeParams.type;
    }
    else if ($routeParams.type === "project"){
        $scope.page_title = "Add new Project";
        $scope.type = $routeParams.type;
    }


    Models.dropify_resource(function () {
        $scope.$applyAsync(function () {
            Models.get_basic_info($http,$rootScope,function () {
                $scope.default_branch_names = Models.default_branch_names($rootScope);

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

                    $('#map_switch').on('change', function(event){
                        if ($(this).prop('checked')){
                            $scope.load_map();

                        }
                        else{
                            $(".map-container").addClass("uk-hidden");
                        }


                    });

                });
            });
        });
    });


    $scope.submit = function () {
        let other_data = {
            form_name:".add-branch",
        };
        Models.request_sender($http,'post',"add_branch",function (data) {
            if (data.status){
                let url = "/branches/"+$scope.type;

                Models.add_action(data,$location,url);
            }

        },["'"+$scope.type+"'"],other_data)
    };


}]);
