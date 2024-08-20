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
    $scope.member_id = '';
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

                        $scope.admin_id_update_permission = Models.permission_of_part("admin_id_update",$rootScope);

                        if ($scope.controller_type != 'admin'){
                            $scope.admin_id_update_permission = 0;
                        }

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


                            $scope.branch_access_init = function(estimate_branches,permitted_branches,call_back=function () {}){
                                $scope.permission_branches = estimate_branches;
                                $timeout(function () {
                                    let tree = $(".access-permission-branches");
                                    if (tree.find(".ui-fancytree").length){
                                        tree = tree.fancytree("getTree");
                                        tree.widget.destroy();

                                    }
                                    altair_tree.tree_a(".access-permission-branches");
                                    //// initial checked items for access menus
                                    tree = $(".access-permission-branches").fancytree("getTree");

                                    for (let x of permitted_branches) {
                                        let node = tree.getNodeByKey(x.value);
                                        if (node && !node.children){
                                            node.setSelected(true);
                                        }

                                    }
                                    call_back();

                                });
                            };

                            $scope.estimate_branch_collection = function(){
                                Models.request_sender($http,"get","estimated_access_branch_enrolment_data",function (data) {
                                    // console.log(data);
                                    if (data.status){
                                        $scope.branch_access_init(data.data.access_branches,[],function () {
                                            let tree = $(".access-permission-branches").fancytree("getTree");
                                            let branches = [];
                                            for (let f_item of data.data.access_branches){
                                                for (let s_item of f_item.childes){
                                                    branches.push(s_item);
                                                }
                                            }

                                            let institute_selectize = Models.get_selectize_instance(".institute-selectize");
                                            institute_selectize.setValue();
                                            institute_selectize.clearOptions();
                                            institute_selectize.custom_options.add_options(institute_selectize,branches);

                                            institute_selectize.setValue($(institute_selectize.$input).attr("data-default-value"));

                                        });

                                    }

                                },["'"+Models.get_selectize_instance(".division-selectize").getValue()+"'","'"+Models.get_selectize_instance(".district-selectize").getValue()+"'"]);


                            };

                            // if multiple branch switch off . the branch selector hidden
                            let multiple_branch_setting = Models.software_setting_by_key("multiple_branch", $rootScope);
                            if (!multiple_branch_setting) {
                                $scope.permission_branches_switch = 0;
                            }

                            Models.request_sender($http, "get", "controller_enrol_basic_info", function (data) {


                                $scope.member_id = data.data.member_id;
                                $scope.password = data.data.password;
                                if (data.status) {
                                    $scope.estimate_access_menus = Models.tree_maker(data.data.access_menus);
                                    $scope.permission_parts = Models.tree_maker(data.data.access_page_components);


                                    if ($scope.controller_type === "admin") {
                                        $timeout(function () {
                                            altair_tree.tree_a();
                                            altair_tree.tree_a(".access-permission-parts");
                                        });
                                    }
                                    else if ($scope.controller_type === "auditor") {
                                        $timeout(function () {
                                            altair_tree.tree_a();
                                        });
                                    }
                                    else if ($scope.controller_type === "worker") {
                                        $timeout(function () {
                                            altair_tree.tree_a(".access-permission-parts");
                                        });
                                    }

                                    $scope.branch_access_init(data.data.access_branches,[]);
                                    Models.init_requirement();

                                    altair_uikit.reinitialize_grid_margin();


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

                                Models.custom_selectize(".staff-type-selectize",{
                                    options:[
                                        {
                                            label:"Casual",
                                            value:"Casual",
                                        },
                                        {
                                            label:"Contractual",
                                            value:"Contractual",
                                        },

                                        {
                                            label:"Permanent",
                                            value:"Permanent",
                                        },

                                    ]
                                });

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

                                        }
                                    });

                                    Models.branch_finder($http,$rootScope,{
                                        element:".institute-selectize",
                                        onInitialize:function (instance) {},
                                        onChange:function (value) {
                                            let instance = Models.get_selectize_instance(".shift-selectize");
                                            instance.setValue("");
                                            instance.clearOptions();
                                            if(value !== ""){
                                                Models.request_sender($http,"get","shifts",function (response) {
                                                    if (response.data.length){
                                                        response.data.forEach(function (item) {
                                                            item.label = item.name;
                                                            item.value = item.id;
                                                            instance.addOption(item);
                                                        });
                                                    }
    
                                                },["'"+value+"'"]);
                                            }
                                            
                                        }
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
                                                $scope.estimate_branch_collection();
                                            }
                                        });

                                    });

                                    Models.custom_selectize('.district-selectize',{
                                        plugins: {
                                            'remove_button': {
                                                label: ''
                                            }
                                        },
                                        onChange:function (value) {

                                            if (value !== ""){
                                                $scope.branch_access_init($scope.permission_branches,[]);
                                            }
                                            $scope.estimate_branch_collection();

                                        }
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