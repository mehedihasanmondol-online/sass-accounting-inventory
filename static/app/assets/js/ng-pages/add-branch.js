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
    else if ($routeParams.type === "outlet"){
        $scope.page_title = "Add new Outlet";
        $scope.type = $routeParams.type;
    }
    else if ($routeParams.type === "distribution_center"){
        $scope.page_title = "Add new Distribution center";
        $scope.type = $routeParams.type;
    }


    $scope.payroll = 0;
    Models.handlebars_resource(function () {
        Models.dropify_resource(function () {
            $scope.$applyAsync(function () {
                Models.get_basic_info($http,$rootScope,function () {
                    $scope.default_branch_names = Models.default_branch_names($rootScope);
                    $scope.payroll = Models.software_setting_by_key("payroll",$rootScope);
                    $timeout(function () {

                        Models.request_sender($http,"get",'shifts',function (response) {
                            Models.custom_selectize('.shift-selectize',{
                                plugins: {
                                    'remove_button': {
                                        label: ''
                                    }
                                },
                                onInitialize:function () {
                                    if (response.data.length){
                                        let instance = this;
                                        response.data.forEach(function (item) {
                                            item.label = item.name;
                                            item.value = item.id;
                                            instance.addOption(item);
                                        })
                                    }

                                }
                            });


                        });
                        Models.request_sender($http,"get",'divisions',function (response) {
                            Models.custom_selectize('.division-selectize',{
                                plugins: {
                                    'remove_button': {
                                        label: ''
                                    }
                                },
                                onInitialize:function () {
                                    if (response.data.length){
                                        let instance = this;
                                        response.data.forEach(function (item) {
                                            item.label = item.name;
                                            item.value = item.id;
                                            instance.addOption(item);
                                        });
                                    }

                                    this.setValue($(this.$input).attr("data-default-value"));


                                },
                                onChange:function (value) {
                                    let district_instance = Models.get_selectize_instance('.district-selectize');
                                    district_instance.setValue("");
                                    district_instance.clearOptions();
                                    Models.request_sender($http,"get",'districts',function (response) {

                                        response.data.forEach(function (item) {
                                            item.label = item.name;
                                            item.value = item.id;
                                            district_instance.addOption(item);
                                        });


                                    },["'"+value+"'"]);
                                }
                            });

                        });

                        Models.custom_selectize('.district-selectize',{
                            plugins: {
                                'remove_button': {
                                    label: ''
                                }
                            },
                        });

                        Models.init_requirement();
                        Models.dropify({
                            messages: {
                                'default': 'Upload banner',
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
                        Models.dropify({
                            messages: {
                                'default': 'Upload footer banner',
                            }
                        },".footer-banner-dropify");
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
                        altair_forms.dynamic_fields(false,false,false,function () {
                            altair_uikit.reinitialize_grid_margin();
                            Models.init_requirement();
                        });

                        altair_uikit.reinitialize_grid_margin();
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
