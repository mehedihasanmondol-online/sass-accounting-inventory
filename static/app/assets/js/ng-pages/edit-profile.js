// profile edit
app.register.controller("edit-profile",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.controller_type = '';
    $scope.payroll = 0;
    Models.handlebars_resource(function () {
        Models.dropify_resource(function () {
            Models.fancy_tree_resource(function () {
                $scope.$applyAsync(function () {
                    Models.get_basic_info($http,$rootScope,function () {
                        let user_id = $routeParams.user_id;
                        let member_id = "";
                        $scope.controller_type = Models.id_type_name(user_id,$rootScope);
                        $scope.mpo_switch = 0;
                        $scope.distributor_switch = 0;
                        $scope.admin_tag_recommend = Models.admin_tag_recommend($rootScope);
                        $scope.designation_tag_recommend = Models.designation_tag_recommend($rootScope);
                        $scope.total_payment_method = 0;
                        $scope.ditribution_switch = Models.software_setting_by_key("distribution",$rootScope);
                        $scope.payroll = Models.software_setting_by_key("payroll",$rootScope);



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
                                    $scope.branch_access_init(data.data.access_branches,$scope.user.access_branches,function () {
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

                        Models.request_sender($http,"get",'controller_info',function (data) {
                            $scope.user = data;
                            if ($scope.user.login_schedule === ""){
                                $scope.user.login_schedule = null;
                            }

                            if (Models.id_type_name(data.user_id,$rootScope) === 'sale_representative' && (Models.logged_user_type($rootScope) === 'admin' || Models.logged_user_type($rootScope) === 'system_designer')){
                                $scope.distributor_switch = 1;
                            }

                            $scope.admin_id_update_permission = Models.permission_of_part("admin_id_update",$rootScope);

                            if ($scope.controller_type != 'admin'){
                                $scope.admin_id_update_permission = 0;
                            }
                            if ($rootScope.basic_info.logged_user_id === $scope.user.user_id){
                                $scope.admin_id_update_permission = 0;
                            }
                            
                            


                            $scope.name = data.name;
                            $scope.member_id = data.member_id;
                            member_id = data.member_id;
                            // reformat joining date for date picker
                            let joining_date = $scope.user.joining_date;
                            let split = joining_date.split(" ");
                            let date = split[0];
                            $scope.user.joining_date = date;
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
                                },".signature-dropify");
                                Models.dropify({
                                    messages: {
                                        'default': 'Upload',
                                        'replace': '',
                                        'remove':  'x',
                                        'error':   'Ooops'
                                    }
                                },".profile-dropify");
                                /// assign designation selector
                                let options = {
                                    type:"designation",
                                    default_value:data.designation_id,
                                    class_name:".designation-chooser",
                                };

                                /// monitoring area for distribution switch on
                                if ($scope.ditribution_switch && ($scope.controller_type === "admin" || $scope.controller_type === "sale_representative")){

                                    Models.script_load("static/app/assets/js/ng-functions/monitoring_area.js",function () {

                                        if ($scope.controller_type === "admin"){
                                            options = {
                                                type:"designation",
                                                default_value:data.designation_id,
                                                class_name:".designation-chooser",
                                                onChange:function (value,instance) {
                                                    let option = Models.filter_in_array(Models.get_list_from_selectize(instance),{
                                                        value:value
                                                    });

                                                    if (option){
                                                        let position = Models.basic_info_by_key('monitoring_positions',$rootScope)[option.label] || null;
                                                        if (position){
                                                            $('.area-selection-container').html(Models.compiler($(".area-selection-container-template").html() || '',position));
                                                            Models.monitoring_area_manager($http,{
                                                                element:".area-filter-selectize",
                                                                permission_element:".area-permission-selectize",
                                                                filter_default_value:$scope.user.permission_area_parent,
                                                                permission_default_value:$scope.user.permission_area_ids,
                                                                user_id:$scope.user.user_id
                                                            });

                                                        }
                                                    }

                                                },
                                            };

                                            Models.tag_chooser($http,$scope,function (element) {
                                                element.trigger('change',element.getValue(),true);
                                            },options);

                                            options.onChange = function () {};
                                        }
                                        else{

                                            options = {
                                                type:"designation",
                                                default_value:data.designation_id,
                                                class_name:".designation-chooser",
                                            };

                                            Models.tag_chooser($http,$scope,function (element) {},options);

                                            if ($scope.controller_type === "sale_representative"){
                                                let position = Models.basic_info_by_key('monitoring_positions',$rootScope)[Models.basic_info_by_key("last_monitoring_position",$rootScope)] || null;
                                                if (position){
                                                    $('.area-selection-container').html(Models.compiler($(".area-selection-container-cluster-template").html() || '',position));
                                                    Models.monitoring_area_manager($http,{
                                                        element:".area-filter-selectize",
                                                        permission_element:".area-permission-selectize",
                                                        permission_multiple:false,
                                                        permission_create:false,
                                                        permission_without_exclude:true,
                                                        // permission_plugin:null,
                                                        filter_default_value:$scope.user.area_id,
                                                        permission_default_value:[$scope.user.cluster_id]
                                                    });

                                                }
                                            }

                                        }

                                    });
                                }
                                else{

                                    Models.tag_chooser($http,$scope,function (element) {

                                    },options);
                                }



                                // assign chamber/institute selector
                                options = {
                                    type:"doctor_institute",
                                    class_name:".institute-tag-chooser",
                                    default_value:data.institute_ids,
                                    multiple:true

                                };
                                Models.tag_chooser($http,$scope,function (element) {

                                },options);

                                // assign blood group selector
                                options = {
                                    type:"blood_group",
                                    class_name:".blood-tag-chooser",
                                    default_value:data.blood_group_id

                                };
                                Models.tag_chooser($http,$scope,function (element) {

                                },options);


                                // assign department selector
                                options = {
                                    type:"department",
                                    class_name:".department-tag-chooser",
                                    default_value:data.department_id

                                };
                                Models.tag_chooser($http,$scope,function (element) {

                                },options);

                                let tag_editable = false;
                                if (Models.logged_user_type($rootScope) === "system_designer"){
                                    tag_editable = true;
                                }

                                options = {
                                    type:"tag",
                                    default_value:data.tag_ids,
                                    class_name:".admin-tag-chooser",
                                    editable:tag_editable,
                                    multiple:true
                                };
                                Models.tag_chooser($http,$scope,function (element) {

                                },options);

                                if ($scope.distributor_switch){
                                    Models.customer_vendor_finder($http,$rootScope,{
                                        key_name:'distributor',
                                        user_type:'distributor',
                                        element:".distributor-selectize",
                                    });
                                }

                                if ($scope.payroll){
                                    Models.controller_finder($http,$rootScope,{
                                        element:".admin-selectize",
                                        controller_type:'admin',
                                        onInitialize:function () {

                                        }
                                    });

                                    if (Number($scope.user.proxy)){
                                        $(".proxy-container").removeClass("uk-hidden");
                                    }

                                    $(".proxy [data-switchery]").change(function () {
                                        let status = $(this).prop("checked");
                                        if (status){
                                            $(".proxy-container").removeClass("uk-hidden");
                                        }
                                        else{
                                            $(".proxy-container").addClass("uk-hidden");
                                        }
                                        altair_uikit.reinitialize_grid_margin();

                                    });

                                }


                                // console.log($scope.user);
                                let weekly_calender = null;
                                let weekly_calender_init = null;
                                if (Number($scope.user.login_schedule_switch)){
                                    $(".schedule-container").removeClass("uk-hidden");
                                    weekly_calender = Models.working_schedule_calendar_init();
                                    let schedule_data = $scope.user.login_schedule;
                                    schedule_data = JSON.parse(schedule_data);
                                    let calender_option = {};
                                    if (schedule_data){
                                        calender_option.data = schedule_data;
                                    }
                                    weekly_calender_init = weekly_calender.init($(".scheduler").not(".jqs"),calender_option);
                                }
                                $(".login-schedule [data-switchery]").change(function () {
                                    let status = $(this).prop("checked");
                                    if (status){
                                        if (!weekly_calender){
                                            weekly_calender = Models.working_schedule_calendar_init();
                                        }
                                        if (!weekly_calender_init){
                                            let schedule_data = $scope.user.login_schedule;
                                            schedule_data = JSON.parse(schedule_data);
                                            let calender_option = {};
                                            if (schedule_data){
                                                calender_option.data = schedule_data;
                                            }
                                            weekly_calender_init = weekly_calender.init($(".scheduler").not(".jqs"),calender_option);
                                        }

                                        $(".schedule-container").removeClass("uk-hidden");
                                    }
                                    else{
                                        $(".schedule-container").addClass("uk-hidden");
                                    }

                                });

                                if (Number($scope.user.login_expire_switch)){
                                    $(".login-expire-container").removeClass("uk-hidden");
                                }

                                $(".login-expire [data-switchery]").change(function () {
                                    let status = $(this).prop("checked");
                                    if (status){

                                        $(".login-expire-container").removeClass("uk-hidden");
                                    }
                                    else{
                                        $(".login-expire-container").addClass("uk-hidden");
                                    }

                                });


                                if ($scope.controller_type === "referrer"){
                                    let wraper = $("[data-dynamic-fields]");
                                    let template = $("#field_template_modal").html() || '';
                                    let i = 0;
                                    for (let payment_method of $scope.user.payment_methods){
                                        let output = Models.compiler(template,{
                                            index:i,
                                            id:payment_method.id,
                                            account_number:payment_method.account_number,
                                            default_account:payment_method.id == $scope.user.default_payment_method,
                                            account_name:payment_method.account_name,
                                            delete_button:$scope.user.payment_methods.length - 1 !== i,
                                        });
                                        wraper.append(output);
                                        i++;
                                    }
                                    wraper.attr('dynamic-fields-counter',i);

                                    altair_forms.dynamic_fields($(".payment-method"),null,$scope.user.payment_methods.length,function (element,brand_new) {
                                        if (brand_new){
                                            i++;
                                            $(element).find("[data-md-icheck]").attr("id","method_"+i);
                                            $(element).find(".radio-label").attr("for","method_"+i);
                                            $(element).find("[name='default_payment_method[]']").val(0);
                                        }


                                        altair_uikit.reinitialize_grid_margin();
                                        Models.init_requirement();

                                        $(element).find("[data-md-icheck]").on('ifChecked', function(event){
                                            wraper.find("[name='default_payment_method[]']").val(0);
                                            $(element).find("[name='default_payment_method[]']").val(1);
                                        });



                                    });
                                }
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
                                            Models.request_sender($http,"get","shifts",function (response) {
                                                if (response.data.length){
                                                    response.data.forEach(function (item) {
                                                        item.label = item.name;
                                                        item.value = item.id;
                                                        instance.addOption(item);
                                                    });
                                                }
                                                instance.setValue($scope.user.shift_id);

                                            },["'"+value+"'"]);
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
                                                $scope.branch_access_init($scope.permission_branches,$scope.user.access_branches);
                                            }
                                            $scope.estimate_branch_collection();

                                        }
                                    });


                                }



                                altair_uikit.reinitialize_grid_margin();



                            });
                            if ($rootScope.basic_info.logged_user_id !== $scope.user.user_id){
                                // access menu and permission parts switch on
                                if ($scope.controller_type === "admin"){
                                    $scope.access_menus_switch = 1;
                                    $scope.permission_parts_switch = 1;
                                    $scope.permission_branches_switch = 1;
                                    if (Models.permission_of_part("reset_device_information",$rootScope)){
                                        $scope.device_permission = 1;
                                    }


                                }
                                else if ($scope.controller_type === "auditor"){
                                    $scope.access_menus_switch = 1;
                                    $scope.permission_branches_switch = 1;
                                }
                                else if ($scope.controller_type === "worker"){
                                    $scope.permission_parts_switch = 1;
                                }

                                // if multiple branch switch off . the branch selector hidden
                                let multiple_branch_setting = Models.software_setting_by_key("multiple_branch",$rootScope);
                                if (!multiple_branch_setting){
                                    $scope.permission_branches_switch = 0;
                                }



                                //get initial data for access menus and permission parts
                                Models.request_sender($http,"get","controller_enrol_basic_info",function (data) {
                                    // console.log(data);
                                    if (data.status){
                                        $scope.estimate_access_menus = Models.tree_maker(data.data.access_menus);
                                        $scope.permission_parts = Models.tree_maker(data.data.access_page_components);
                                        // console.log($scope.permission_parts);


                                        $timeout(function () {
                                            altair_tree.tree_a();
                                            if ($scope.controller_type === "admin" || $scope.controller_type === "worker" || $scope.controller_type === "auditor"){

                                                altair_tree.tree_a(".access-permission-parts");
                                                if ($scope.controller_type === "admin"){
                                                    //// initial checked items for access menus
                                                    let access_menus = $scope.user.access_menus;

                                                    let tree = $(".tree-checkbox").fancytree("getTree");
                                                    for (let x of access_menus) {
                                                        let node = tree.getNodeByKey(x.value);
                                                        if (node && !node.children){
                                                            node.setSelected(true);
                                                        }

                                                    }

                                                    //// initial checked items for permission parts
                                                    let permission_parts = $scope.user.access_page_components;

                                                    tree = $(".access-permission-parts").fancytree("getTree");
                                                    for (let x of permission_parts) {
                                                        let node = tree.getNodeByKey(x.value);
                                                        if (node && !node.children){
                                                            node.setSelected(true);
                                                        }

                                                    }

                                                }
                                                else if ($scope.controller_type === "auditor"){
                                                    //// initial checked items for access menus
                                                    let access_menus = $scope.user.access_menus;

                                                    let tree = $(".tree-checkbox").fancytree("getTree");
                                                    for (let x of access_menus) {
                                                        let node = tree.getNodeByKey(x.value);
                                                        if (node && !node.children){
                                                            node.setSelected(true);
                                                        }

                                                    }


                                                }

                                                $scope.branch_access_init(data.data.access_branches,$scope.user.access_branches);

                                            }

                                        });
                                    }

                                },["'"+$scope.controller_type+"'"]);

                            }

                        },["'"+user_id+"'"]);
                        $scope.device_reset = function(user_id){
                            Models.confirm(function () {
                                Models.request_sender($http,"other","device_reset",function (response) {
                                    if (response.status){
                                        Models.notify("Device reset done");
                                    }
                                },["'"+user_id+"'"]);
                            },"Are you sure? Reset device information.");

                        };


                        $scope.submit = function () {
                            let others = {
                                form_name:".edit-profile",
                                data: {
                                    user_id:user_id,
                                    before_member_id: member_id,
                                    before_password:$scope.user.password,
                                    before_mobile:$scope.user.mobile,
                                    before_image:$scope.user.image,
                                    before_nid: $scope.user.nid,
                                    before_signature: $scope.user.signature,
                                    before_active: $scope.user.active,
                                    before_login_schedule: "",
                                    login_schedule: "",
                                    edit:1
                                }
                            };
                            if ($scope.user.login_schedule){
                                others.data.login_schedule = $scope.user.login_schedule;
                            }
                            others.data.login_schedule_switch = 0;
                            if ($rootScope.basic_info.logged_user_id !== $scope.user.user_id) {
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
                                    tree = [

                                    ];
                                    others.fancy_tree = tree;
                                }


                                if ($scope.controller_type === "worker" || $scope.controller_type === "admin" || $scope.controller_type === "auditor"){
                                    // if multiple branch switch off . the branch selector hidden
                                    let multiple_branch_setting = Models.software_setting_by_key("multiple_branch",$rootScope);
                                    if(multiple_branch_setting){
                                        tree.push(
                                            {
                                                element_name:".access-permission-branches" ,
                                                selected_name:"permission_branches[]" ,
                                                active_name:"parent"
                                            }
                                        );
                                    }
                                }

                                others.data.login_schedule = "";
                                let login_schedule_switch = $(".login-schedule [data-switchery]").prop("checked");
                                if (login_schedule_switch){
                                    others.data.login_schedule_switch = 1;
                                    if ($(".scheduler:visible").length){
                                        let export_data = $(".scheduler").jqs('export');
                                        let json_data = JSON.parse(export_data);
                                        let readable_data = [];
                                        for (let item of json_data){
                                            let new_periods = [];
                                            for (let period of item.periods){
                                                let new_period = [period.start,period.end];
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
                            }
                            // console.log(others);
                            // return;
                            Models.request_sender($http,"update","edit_profile",function (data) {
                                // console.log(data);
                                if (data.status){
                                    if (data.profile_info !== undefined){
                                        $rootScope.basic_info.logged_user = data.profile_info;
                                    }
                                    let url = "/profile/"+data.data.member_id;
                                    Models.add_action(data,$location,url);
                                }
                            },[],others);
                        };
                    });
                });

            });
        });
    });


}]);
