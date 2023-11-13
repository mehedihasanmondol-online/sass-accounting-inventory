//add customer vendor
app.register.controller("add_customer_vendor",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.sub_domain_generator = false;
    $scope.main_domain = "";
    $scope.user_type = "vendor";
    $scope.registration = false;
    $scope.referrer_field = false;
    $scope.is_main_domain = false;
    $scope.page_title = "Add supplier";
    $scope.customer_id_update_permission = 0;
    let page_name = Models.page_name($location);

    $scope.rootScope = $rootScope;
    Models.handlebars_resource(function () {
        Models.dropify_resource(function () {
            $scope.$applyAsync(function () {
                Models.get_basic_info($http,$rootScope,function () {
                    if (page_name === "add-customer"){
                        $scope.page_title = "Add customer";
                        $scope.user_type = 'customer';
                    }
                    else if (page_name === "add-company"){
                        $scope.page_title = "Add company";
                        $scope.user_type = 'customer';
                    }

                    else if (page_name === "registration"){
                        $scope.page_title = "Registration";
                        $scope.user_type = 'customer';
                        $scope.registration = true;
                        $scope.referrer_field = true;
                        let referral_token_from_link = $routeParams.referral_token;
                        if(referral_token_from_link !== undefined){
                            $scope.referrer = referral_token_from_link;
                        }
                    }
                    $scope.is_main_domain = Models.is_main_domain($rootScope);
                    $scope.doctor_and_patient = Models.software_setting_by_key('doctor_and_patient',$rootScope);

                    if ($scope.user_type == 'customer' && Models.software_setting_by_key("invoice_optional_inputs",$rootScope).customer_id_show){
                        $scope.customer_id_update_permission = 1;

                        $timeout(function (){
                            Models.request_sender($http, "get", "customer_enrol_basic_info", function (data) {

                                $scope.member_id = data.data.member_id;
                                if (data.status) {

                                    Models.init_requirement();

                                    altair_uikit.reinitialize_grid_margin();


                                }

                            });
                        })


                    }



                    if (Models.is_main_domain($rootScope)){

                    }
                    else{
                        if (page_name === "registration"){
                            $location.path("/404");
                        }
                    }

                    let vendor_other = {
                        data:{}
                    };


                    /// let's work here for add information
                    $timeout(function () {

                        Models.dropify({
                            messages: {
                                'default': 'Upload',
                                'replace': '',
                                'remove':  'x',
                                'error':   'Ooops'
                            }
                        },".profile-dropify");
                        Models.dropify({});

                        let options = {
                            type:"customer_vendor_area",
                        };
                        Models.tag_chooser($http,$scope,function (element) {

                        },options);

                        options = {
                            type:"ware_house_type",
                            class_name:".ware-house-type",
                        };
                        Models.tag_chooser($http,$scope,function (element) {

                        },options);

                        $scope.patient_requirement = {
                            open:function () {
                                $('.patient-requirement,.therapy-schedule').removeClass("uk-hidden");
                                altair_uikit.reinitialize_grid_margin();
                            },
                            close:function () {
                                $('.patient-requirement,.therapy-schedule').addClass("uk-hidden");
                            }
                        };
                        $scope.patient_requirement.close();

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



                        Models.controller_finder($http,$rootScope,{
                            element:".sales-person-selectize",
                            controller_type:'admin'
                        });
                        altair_forms.dynamic_fields(false,false,false,function () {
                            altair_uikit.reinitialize_grid_margin();
                            Models.init_requirement();
                        });

                        Models.init_requirement();
                        altair_uikit.reinitialize_grid_margin();



                    });
                    if ($scope.sub_domain_generator){
                        $("#page_content").on("change keyup blur input","[name='company_name']",function () {
                            let this_value = $(this).val();
                            this_value = this_value.toLowerCase();
                            this_value = this_value.replace(/[^\w\s-]+/gi, '');
                            this_value = this_value.replace(/[\s]+/gi,"-");
                            let sub_domain_field = $("#sub_domain");
                            sub_domain_field.val(this_value).keyup();
                            altair_md.update_input(sub_domain_field);
                        });
                        $("#page_content").on("change keyup blur input","#sub_domain",function () {
                            let value = $(this).val();
                            Models.domain_validation(value);
                        });
                        $scope.domain_check = function (callback=function () {}) {
                            let value = $("#sub_domain").val();
                            let status = Models.domain_validation(value);
                            if (status){
                                Models.sub_domain_exist($http,value,function (status) {
                                    if (status){
                                        callback(false);
                                    }
                                    else{
                                        callback(true);
                                    }
                                })
                            }
                            else{
                                callback(false);
                            }
                        }
                    }


                });
            })

        });
    });



    $scope.submit = function () {
        let other_data = {
            form_name:".add-vendor",
            data:{
                // member_id:$scope.member_id
            }
        };
        Models.request_sender($http,'post',"add_customer_vendor",function (data) {
            // console.log(data);
            if (data.status){
                let url = "/"+$scope.user_type+"/"+data.data.member_id;
                if ($scope.user_type === "customer"){
                    url = "/customers";
                }
                if ($scope.user_type === "vendor"){
                    url = "/vendors";
                }

                Models.add_action(data,$location,url);
            }

        },["'"+$scope.user_type+"'"],other_data,$scope)

    };


}]);
