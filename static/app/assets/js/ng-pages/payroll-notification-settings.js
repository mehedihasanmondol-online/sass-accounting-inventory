// customer system notification settings
app.register.controller("payroll_notification_settings",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.page_title = "Email notification settings";

    $scope.template_types = [];
    $scope.customers = [];
    let ck_instance = {};

    $scope.default_template = {};



    Models.get_basic_info($http,$rootScope,function () {
        Models.request_sender($http,"get","payroll_template_types",function (response) {
            $scope.default_template = response.data;
            for (let index in response.data){
                $scope.template_types.push(index);
                ck_instance[index] = null;
            }

            Models.request_sender($http,"get","payroll_message_template",function (response) {
                $scope.templates = response.data.payroll_message_templates;
                $scope.switches = response.data.payroll_message_switches;
                $scope.subjects = response.data.payroll_message_subjects;
                console.log($scope.subjects);
                let template_params = [
                    {
                        label:"Branch name",
                        value:"{{branch_name}}",
                    },
                    {
                        label:"Date",
                        value:"{{date}}",
                    },

                    {
                        label:"Preview link",
                        value:"{{preview_link}}",
                    },



                ];

                $timeout(function () {
                    let editor = Models.ck_editor_init();

                    $("#template_tab_handler").on("change.uk.tab",function (event,active) {
                        let sub_tab_name = active.attr('data-type');

                        if (!ck_instance[sub_tab_name]){
                            editor.init({
                                element:sub_tab_name,
                                onInit:function (instance) {
                                    instance.setData($scope.templates[sub_tab_name]);
                                    ck_instance[sub_tab_name] = instance;
                                },
                                template_params_option:true,
                                template_params:template_params,
                            });
                        }


                    });
                    $timeout(function () {
                        $("#template_tab_handler").find("li.uk-active:visible").click();
                    });

                    Models.init_requirement();

                    $(".switches input[type='checkbox']").change(function (e) {
                        let status = $(this).prop('checked');
                        let template_type = $(this).attr("id");

                        let other_data = {
                            data:{
                                value:status ? 1 : 0,
                                template_type
                            }
                        };

                        Models.request_sender($http,'update',"payroll_message_switches_update",function (data) {
                            if (data.status){
                                Models.notify("Updated");
                            }
                            else{
                                Models.notify("Update failed");
                            }

                        },[],other_data);
                    });

                });

            });
        });



        $scope.submit = function ($event) {

            let form = $($event.target).closest("form");
            let template_type = form.attr("data-type");

            let other_data = {
                form_name:form,
                data:{
                    value:ck_instance[template_type].getData(),
                    template_type
                }
            };

            Models.request_sender($http,'update',"payroll_message_template_update",function (data) {
                if (data.status){
                    Models.notify("Updated");
                }
                else{
                    Models.notify("Update failed");
                }

            },[],other_data);
        };
        $scope.reset = function ($event) {
            let form = $($event.target).closest("form");
            let template_type = form.attr("data-type");
            ck_instance[template_type].setData($scope.default_template[template_type]);
        };

    });

}]);
