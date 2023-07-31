app.register.controller("add_controller",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.page_title = "";
    $scope.controller_type = undefined;
    $scope.access_menus_switch = 0;
    $scope.permission_parts_switch = 0;
    $scope.permission_parts_branches = 0;
    $scope.device_permission = 0;
    $scope.mpo_switch = 0;
    $scope.distributor_switch = 0;
    $scope.reference_id = $routeParams.reference_id || null;

    let controller_type = $routeParams.controller_type;

    $scope.page_title = Models.readable_text($routeParams.controller_type || '');

    if ($scope.page_title !== ""){
        $scope.controller_type = controller_type;
    }

    $scope.payroll = 0;
    Models.handlebars_resource(function () {
        Models.dropify_resource(function () {
            Models.fancy_tree_resource(function () {
                $scope.$applyAsync(function () {
                    Models.get_basic_info($http, $rootScope, function () {
                        if ($scope.controller_type === 'sale_representative' && (Models.logged_user_type($rootScope) === 'admin' || Models.logged_user_type($rootScope) === 'system_designer')) {
                            $scope.distributor_switch = 1;
                        }
                        if ($scope.reference_id) {
                            $scope.distributor_switch = 0;
                        }
                        $scope.ditribution_switch = Models.software_setting_by_key("distribution", $rootScope);
                        $scope.payroll = Models.software_setting_by_key("payroll",$rootScope);

                        $scope.admin_tag_recommend = Models.admin_tag_recommend($rootScope);
                        $scope.designation_tag_recommend = Models.designation_tag_recommend($rootScope);
                        if ($scope.controller_type) {

                            if ($scope.controller_type === "admin") {
                                $scope.access_menus_switch = 1;
                                $scope.permission_parts_switch = 1;
                                $scope.permission_branches_switch = 1;
                                $scope.device_permission = 1;
                            }
                            else if ($scope.controller_type === "worker") {
                                $scope.permission_parts_switch = 1;
                            }
                            else if ($scope.controller_type === "auditor") {
                                $scope.access_menus_switch = 1;
                                $scope.permission_branches_switch = 1;
                            }


                            // if multiple branch switch off . the branch selector hidden
                            let multiple_branch_setting = Models.software_setting_by_key("multiple_branch", $rootScope);
                            if (!multiple_branch_setting) {
                                $scope.permission_branches_switch = 0;
                            }

                            Models.request_sender($http, "get", "controller_enrol_basic_info", function (data) {

                                if (data.status) {
                                    $scope.estimate_access_menus = Models.tree_maker(data.data.access_menus);
                                    $scope.permission_parts = Models.tree_maker(data.data.access_page_components);
                                    $scope.permission_branches = data.data.access_branches;

                                    if ($scope.controller_type === "admin") {
                                        $timeout(function () {
                                            altair_tree.tree_a();
                                            altair_tree.tree_a(".access-permission-parts");
                                            altair_tree.tree_a(".access-permission-branches");
                                        });
                                    }
                                    else if ($scope.controller_type === "auditor") {
                                        $timeout(function () {
                                            altair_tree.tree_a();
                                            altair_tree.tree_a(".access-permission-branches");
                                        });
                                    }
                                    else if ($scope.controller_type === "worker") {
                                        $timeout(function () {
                                            altair_tree.tree_a(".access-permission-parts");
                                        });
                                    }

                                    Models.init_requirement();


                                }

                            }, ["'" + $scope.controller_type + "'"]);

                            /// let's work here for add information
                            $timeout(function () {
                                Models.init_requirement();
                                Models.dropify();
                                Models.dropify({
                                    error: {
                                        'minWidth': 'The image width is too small 120px min.',
                                        'maxWidth': 'The image width is too big 120px max.',
                                        'minHeight': 'The image height is too small 50px min).',
                                        'maxHeight': 'The image height is too big 50px max.',
                                    }
                                }, ".signature-dropify");
                                Models.dropify({
                                    messages: {
                                        'default': 'Upload',
                                        'replace': '',
                                        'remove': 'x',
                                        'error': 'Ooops'
                                    }
                                }, ".profile-dropify");
                                let options = {
                                    type: "designation",
                                    class_name: ".designation-chooser",
                                };

                                /// monitoring area for distribution switch on
                                if ($scope.ditribution_switch && ($scope.controller_type === "admin" || $scope.controller_type === "sale_representative")) {

                                    Models.script_load("static/app/assets/js/ng-functions/monitoring_area.js", function () {

                                        if ($scope.controller_type === "admin") {
                                            options = {
                                                type: "designation",
                                                class_name: ".designation-chooser",
                                                onChange: function (value, instance) {
                                                    let option = Models.filter_in_array(Models.get_list_from_selectize(instance), {
                                                        value: value
                                                    });

                                                    if (option) {
                                                        let position = Models.basic_info_by_key('monitoring_positions', $rootScope)[option.label] || null;
                                                        if (position) {
                                                            $('.area-selection-container').html(Models.compiler($(".area-selection-container-template").html() || '', position));
                                                            Models.monitoring_area_manager($http, {
                                                                element: ".area-filter-selectize",
                                                                permission_element: ".area-permission-selectize",

                                                            });

                                                        }
                                                    }

                                                },
                                            };

                                            Models.tag_chooser($http, $scope, function (element) {
                                                element.trigger('change', element.getValue(), true);
                                            }, options);

                                            options.onChange = function () {
                                            };
                                        }
                                        else {

                                            options = {
                                                type: "designation",
                                                class_name: ".designation-chooser",
                                            };

                                            Models.tag_chooser($http, $scope, function (element) {
                                            }, options);

                                            console.log($scope.controller_type)
                                            if ($scope.controller_type === "sale_representative") {
                                                let position = Models.basic_info_by_key('monitoring_positions', $rootScope)[Models.basic_info_by_key("last_monitoring_position",$rootScope)] || null;
                                                if (position) {
                                                    $('.area-selection-container').html(Models.compiler($(".area-selection-container-cluster-template").html() || '', position));
                                                    Models.monitoring_area_manager($http, {
                                                        element: ".area-filter-selectize",
                                                        permission_element: ".area-permission-selectize",
                                                        permission_multiple: false,
                                                        permission_create: false,
                                                        permission_without_exclude: true,

                                                    });

                                                }
                                            }

                                        }

                                    });
                                }
                                else {

                                    Models.tag_chooser($http, $scope, function (element) {

                                    }, options);
                                }

                                // assign blood group selector
                                options = {
                                    type: "blood_group",
                                    class_name: ".blood-tag-chooser"

                                };
                                Models.tag_chooser($http, $scope, function (element) {

                                }, options);

                                let tag_editable = false;
                                if (Models.logged_user_type($rootScope) === "system_designer") {
                                    tag_editable = true;
                                }
                                options = {
                                    type: "tag",
                                    class_name: ".admin-tag-chooser",
                                    editable: tag_editable,
                                    multiple: true,
                                };
                                Models.tag_chooser($http, $scope, function (element) {

                                }, options);

                                // assign chamber/institute selector
                                options = {
                                    type: "doctor_institute",
                                    class_name: ".institute-tag-chooser",
                                    multiple: true

                                };
                                Models.tag_chooser($http, $scope, function (element) {

                                }, options);

                                // assign department selector
                                options = {
                                    type: "department",
                                    class_name: ".department-tag-chooser"

                                };
                                Models.tag_chooser($http, $scope, function (element) {

                                }, options);

                                if ($scope.distributor_switch) {
                                    Models.customer_vendor_finder($http, $rootScope, {
                                        key_name: 'distributor',
                                        user_type: 'distributor',
                                        element: ".distributor-selectize",
                                    });
                                }

                                let weekly_calender = null;
                                let weekly_calender_init = null;
                                $(".login-schedule [data-switchery]").change(function () {
                                    let status = $(this).prop("checked");
                                    if (status) {
                                        if (!weekly_calender) {
                                            weekly_calender = Models.working_schedule_calendar_init();
                                        }
                                        if (!weekly_calender_init) {
                                            let calender_option = {};
                                            weekly_calender_init = weekly_calender.init($(".scheduler").not(".jqs"), calender_option);
                                        }

                                        $(".schedule-container").removeClass("uk-hidden");
                                    }
                                    else {
                                        $(".schedule-container").addClass("uk-hidden");
                                    }

                                });
                                $(".login-expire [data-switchery]").change(function () {
                                    let status = $(this).prop("checked");
                                    if (status) {

                                        $(".login-expire-container").removeClass("uk-hidden");
                                    }
                                    else {
                                        $(".login-expire-container").addClass("uk-hidden");
                                    }

                                });

                                if ($scope.controller_type === "admin"){
                                    Models.custom_selectize(".shift-selectize",{
                                        onInitialize:function () {
                                            let instance = this;
                                            Models.request_sender($http,"get","shifts",function (response) {
                                                if (response.data.length){
                                                    response.data.forEach(function (item) {
                                                        item.label = item.name;
                                                        item.value = item.id;
                                                        instance.addOption(item);
                                                    });
                                                }

                                            },[]);
                                        }
                                    });

                                    Models.branch_finder($http,$rootScope,{
                                        element:".institute-selectize",
                                        onInitialize:function (instance) {}
                                    });


                                }


                            });
                            $scope.submit = function () {
                                let others = {
                                    form_name: ".add-controller",
                                    data: {}
                                };
                                others.data.login_schedule_switch = 0;
                                others.data.login_schedule = "";
                                if ($scope.reference_id) {
                                    others.data.reference_id = $scope.reference_id;
                                }

                                let login_schedule_switch = $(".login-schedule [data-switchery]").prop("checked");
                                if (login_schedule_switch) {
                                    others.data.login_schedule_switch = 1;
                                    if ($(".scheduler:visible").length) {
                                        let export_data = $(".scheduler").jqs('export');
                                        let json_data = JSON.parse(export_data);
                                        let readable_data = [];
                                        for (let item of json_data) {
                                            let new_periods = [];
                                            for (let period of item.periods) {
                                                let new_period = [period.start, period.end];
                                                new_periods.push(new_period);
                                            }
                                            let new_schedule = {
                                                day: item.day,
                                                periods: new_periods
                                            };
                                            readable_data.push(new_schedule);
                                        }

                                        others.data.login_schedule = JSON.stringify(readable_data);
                                    }

                                }
                                let tree = [];
                                if ($scope.controller_type === "admin") {
                                    tree = [
                                        {
                                            element_name: ".tree-checkbox",
                                            selected_name: "menu_ids[]",
                                            active_name: "parent"
                                        },
                                        {
                                            element_name: ".access-permission-parts",
                                            selected_name: "permission_parts[]",
                                            active_name: "parent"
                                        },

                                    ];
                                    others.fancy_tree = tree;
                                }
                                else if ($scope.controller_type === "auditor") {
                                    tree = [
                                        {
                                            element_name: ".tree-checkbox",
                                            selected_name: "menu_ids[]",
                                            active_name: "parent"
                                        },
                                    ];
                                    others.fancy_tree = tree;
                                }
                                else if ($scope.controller_type === "worker") {
                                    tree = [];
                                    others.fancy_tree = tree;
                                }

                                if ($scope.controller_type === "worker" || $scope.controller_type === "admin" || $scope.controller_type === "auditor") {
                                    // if multiple branch switch off . the branch selector hidden
                                    let multiple_branch_setting = Models.software_setting_by_key("multiple_branch", $rootScope);
                                    if (multiple_branch_setting) {
                                        tree.push(
                                            {
                                                element_name: ".access-permission-branches",
                                                selected_name: "permission_branches[]",
                                                active_name: "parent"
                                            }
                                        );
                                    }
                                }


                                Models.request_sender($http, 'post', "add_controller", function (data) {
                                    if (data.status) {
                                        if ($scope.controller_type === "system_designer") {
                                            $location.path("/login-info-helper");
                                            Models.add_action(data, $location);
                                        }
                                        else {
                                            let url = "/handlers/" + controller_type + ($scope.reference_id ? '/' + $scope.reference_id : '');
                                            Models.add_action(data, $location, url);
                                        }

                                    }

                                }, ["'" + $scope.controller_type + "'"], others)
                            };
                        }
                    })
                })
            });

        });
    });



}]);