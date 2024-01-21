// branch edit
app.register.controller("edit_branch",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.page_title = "Edit branch";
    let latitude = 0;
    let longitude = 0;

    $scope.map_resource_loaded = 0;
    $scope.total_device = 0;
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
    $scope.payroll = 0;
    Models.handlebars_resource(function () {
        Models.dropify_resource(function () {
            $scope.$applyAsync(function () {
                Models.get_basic_info($http,$rootScope,function () {
                    $scope.payroll = Models.software_setting_by_key("payroll",$rootScope);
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
                    else if ($scope.type === "outlet"){
                        $scope.page_title = "Edit outlet";
                    }
                    else if ($scope.type === "distribution_center"){
                        $scope.page_title = "Edit distribution center";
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
                                            });
                                            if ($scope.branch.shifts.length){
                                                $scope.branch.shifts.forEach(function (shift) {
                                                    instance.addItem(shift.shift_id);
                                                })
                                            }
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

                                            district_instance.setValue($(district_instance.$input).attr("data-default-value") || 0);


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





                            let wraper = $("[data-dynamic-fields]");
                            let template = $("#field_template_modal").html() || '';
                            let i = 0;
                            for (let device of $scope.branch.devices){
                                let output = Models.compiler(template,{
                                    index:i,
                                    serial_number:device.serial_number,
                                    name:device.name,
                                    delete_button:$scope.branch.devices.length - 1 !== i,
                                });
                                wraper.append(output);
                                i++;
                            }
                            wraper.attr('dynamic-fields-counter',i);

                            altair_forms.dynamic_fields($(".institute-device-schedule"),null,$scope.branch.devices.length,function (element) {
                                altair_uikit.reinitialize_grid_margin();
                                Models.init_requirement();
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
    });


}]);