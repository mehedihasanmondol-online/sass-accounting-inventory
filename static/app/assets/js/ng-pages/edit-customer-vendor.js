// customer vendor edit
app.register.controller("edit_customer_vendor",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    let page_name = Models.page_name($location);
    $scope.is_main_domain = false;
    $scope.page_title = Models.readable_text(page_name);
    $scope.business_category_switch = 0;
    $scope.total_schedule_date = 0;
    if (page_name === "edit-company"){
        $scope.business_category_switch = 1;
    }
    $scope.rootScope = $rootScope;
    $scope.additional_update = 0;
    $scope.my_profile = 1;
    $scope.customer_id_update_permission = 0;
    Models.handlebars_resource(function () {
        Models.dropify_resource(function () {
            Models.get_basic_info($http,$rootScope,function (basic_info) {

                let user_id = $routeParams.user_id;
                $scope.is_main_domain = Models.is_main_domain($rootScope);
                $scope.doctor_and_patient = Models.software_setting_by_key('doctor_and_patient',$rootScope);


                Models.request_sender($http,"get","customer_vendor_info",function (data) {
                    if (basic_info.logged_user_id !== data.user_id){
                        $scope.additional_update = 1;
                        $scope.my_profile = 0;
                    }
                    $scope.user = data;
                    $scope.user.patient = Number(data.patient);
                    $scope.user_type = Models.id_type_name(data.user_id,$rootScope);
                    if ($scope.user_type === "vendor"){
                        $scope.page_title = "Edit supplier";
                    }

                    if ($scope.user_type == 'customer' && Models.software_setting_by_key("invoice_optional_inputs",$rootScope).customer_id_show){
                        $scope.customer_id_update_permission = 1;
                    }



                    $scope.name = data.name;
                    if (Models.connection){
                        $scope.member_id = data.member_id;
                    }

                    $timeout(function () {
                        Models.init_requirement();
                        let overlay = altair_md.card_overlay();
                        Models.dropify();
                        Models.dropify({
                            messages: {
                                'default': 'Upload',
                                'replace': '',
                                'remove': 'x',
                                'error': 'Ooops'
                            }
                        }, ".profile-dropify");
                        let options = {
                            type:"customer_vendor_area",
                            default_value: $scope.user.location_id
                        };
                        Models.tag_chooser($http,$scope,function (element) {

                        },options);

                        options = {
                            type:"ware_house_type",
                            class_name:".ware-house-type",
                            default_value: $scope.user.vendor_type_id
                        };
                        Models.tag_chooser($http,$scope,function (element) {

                        },options);

                        $scope.patient_requirement = {
                            open:function () {
                                $('.patient-requirement').removeClass("uk-hidden");
                                altair_uikit.reinitialize_grid_margin();
                            },
                            close:function () {
                                $('.patient-requirement').addClass("uk-hidden");
                            }
                        };

                        if ($scope.user.patient){
                            $scope.patient_requirement.open();
                        }
                        else{
                            $scope.patient_requirement.close();
                        }

                        $("#user_edit_patient").change(function () {
                            let status = $(this).prop("checked");
                            if (status){
                                $scope.patient_requirement.open();
                            }
                            else{
                                $scope.patient_requirement.close();
                            }

                        });


                        $scope.options = [];
                        for (let i=0; i<=100; i++){
                            let current_year = moment().format("YYYY") - i;
                            $scope.options.push({
                                label:i+" Year",
                                value:current_year+"-01-01"
                            });
                        }

                        Models.custom_selectize(".age-selectize",{
                            options:$scope.options,
                            sortField:false,
                            onInitialize:function () {
                                this.setValue($(this.$input).attr("data-default-value"));
                            }
                        });
                        Models.custom_selectize(".gender-selectize",{
                            onInitialize:function () {
                                this.setValue($(this.$input).attr("data-default-value"));
                            }
                        });

                        Models.custom_selectize(".status-type-selectize",{
                            onInitialize:function () {
                                this.setValue($(this.$input).attr("data-default-value"));
                            },
                            options:[
                                {
                                    label:"Death",
                                    name:"Death",
                                    value:0,
                                },
                                {
                                    label:"Txn",
                                    name:"Txn",
                                    value:1,
                                },
                                {
                                    label:"HD",
                                    name:"HD",
                                    value:2,
                                },

                            ],
                            onChange:function(value){
                                let place_holder = this.options[value] !== undefined ? this.options[value].label : this.options[0].label;
                                $("#death_date").closest("div").find("label").text(place_holder + " date");

                            }
                        });


                        Models.custom_selectize(".doctor-institute-selectize");

                        Models.controller_finder($http,$rootScope,{
                            element:".doctor-selectize",
                            controller_type:'doctor',
                            onChange:function (value,instance) {
                                Models.request_sender($http,"get","doctor_institutes",function (response) {
                                    let institute_instance = Models.get_selectize_instance(".doctor-institute-selectize");
                                    if (institute_instance){
                                        institute_instance.clearOptions();

                                        response.data.forEach(function (option) {
                                            institute_instance.addOption({
                                                label:option.tag_name,
                                                value:option.tag_id
                                            });
                                        });


                                        institute_instance.setValue($(institute_instance.$input).attr("data-default-value"));

                                    }
                                },["'"+value+"'"]);
                            }
                        });

                        if ($scope.doctor_and_patient && $scope.user_type === "customer"){
                            let wraper = $("[data-dynamic-fields]");
                            let template = $("#field_template_modal").html() || '';
                            let i = 0;
                            for (let date of $scope.user.therapy_schedule_dates){
                                let output = Models.compiler(template,{
                                    index:i,
                                    date:date,
                                    delete_button:$scope.user.therapy_schedule_dates.length - 1 !== i,
                                });
                                wraper.append(output);
                                i++;
                            }
                            wraper.attr('dynamic-fields-counter',i);

                            altair_forms.dynamic_fields($(".therapy-schedule"),null,$scope.user.therapy_schedule_dates.length,function (element) {
                                altair_uikit.reinitialize_grid_margin();
                                Models.init_requirement();
                            });

                        }


                        Models.controller_finder($http,$rootScope,{
                            element:".sales-person-selectize",
                            controller_type:'admin'
                        });
                        altair_uikit.reinitialize_grid_margin();
                        setTimeout(function() {
                            // reinitialize uikit margin
                            altair_uikit.reinitialize_grid_margin();
                        },290);

                    });
                },["'"+user_id+"'"]);
                $scope.submit = function () {
                    let others = {
                        form_name:".edit-vendor",
                        data: {
                            user_id:user_id,
                            before_member_id: $scope.user.member_id,
                            before_image:$scope.user.image,
                            before_nid:$scope.user.nid,
                            before_trade_license:$scope.user.trade_license,
                            before_active: $scope.user.active,
                            edit:1
                        }
                    };

                    if (!Models.connection){
                        others.data.member_id = $scope.user.member_id;
                    }

                    Models.request_sender($http,"update","edit_customer_vendor",function (data) {
                        if (data.status){
                            let user_type = Models.id_type_name(user_id,$rootScope);
                            if (page_name === "edit-company"){
                                user_type = "company";
                            }
                            let url = "/"+user_type+"/"+data.member_id;
                            if (user_type === "customer"){
                                url = "/customers";
                            }
                            else if (user_type === "vendor"){
                                url = "/vendors";
                            }

                            if ($scope.my_profile){
                                url = "/"+user_type+"/"+$scope.user.member_id;
                            }

                            Models.add_action(data,$location,url);
                        }
                    },[],others,$scope);
                };
                $scope.balance_update = function () {
                    let others = {
                        data: {
                            user_id:user_id,
                            amount:$("[name='amount']").val()
                        }
                    };

                    Models.request_sender($http,"post","customer_vendor_balance_update",function (data) {
                        if (data.status){
                            $scope.user.balance = data.balance;
                            $("[name='amount']").val(0);
                            Models.init_requirement();
                            Models.notify("Balance added");
                        }
                    },[],others,$scope);
                };
            });
        });
    });


}]);

