// sales report
app.register.controller("manual_attendance",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Manual attendance";
    let visible_columns = [];
    $scope.current_date = moment().format("YYYY-MM-DD");
    $scope.current_date_string = moment().format("DD-MM-YYYY");
    $scope.institute_id = "";
    $scope.institute_device = "";
    let loaded = 0;
    $scope.confirm_permission = 0;


    Models.script_load("static/app/assets/js/ng-functions/sale-calculation.js",function () {
        Models.handlebars_resource(function () {
            $scope.$applyAsync(function () {
                Models.get_basic_info($http,$rootScope,function (basic_info) {
                    Models.request_sender($http,"get","attendance_confirm_permission",function (permission_response) {
                        $scope.confirm_permission = permission_response.data;

                        $scope.update_report = function(){
                            $scope.report_switch = 0;
                            let other = {
                                form_name:".report-form"
                            };

                            $scope.$applyAsync(function () {
                                $scope.current_date = $("[name='date']").val();
                                $scope.current_date_string = moment($scope.current_date).format("DD-MM-YYYY");

                            });

                            Models.request_sender($http,"get","manual_attendace_report",function (response) {
                                // console.log(response);
                                $scope.report_switch = 1;
                                $scope.rows = response.data;
                                $timeout(function () {
                                    $("[name='in_time'],[name='out_time']").change(function (){
                                        if ($(this).val() === "00:00 AM"){
                                            $(this).val("");
                                            Models.update_inputs();
                                            s
                                        }

                                    });
                                    Models.init_requirement();
                                })
                            },[],other);

                        };
                        $scope.save_and_approved = function (e,approve=0) {
                            $(e.target).addClass("force-disabled");
                            let other_data = {
                                data:{
                                    user_id:$(e.target).closest("tr").attr("data-id"),
                                    date:$scope.current_date,
                                    institute_id:$scope.institute_id,
                                    institute_device:$scope.institute_device,
                                    event_in_time:$(e.target).closest("tr").find("input[name='in_time']").val(),
                                    event_out_time:$(e.target).closest("tr").find("input[name='out_time']").val(),

                                }
                            };

                            Models.request_sender($http,'post',"save_single_manual_attendance",function (data) {
                                $(e.target).removeClass("force-disabled");
                                if (data.status){
                                    $(e.target).text(approve ? "Accepted" : "Modified");
                                    // Models.notify("Manual attendance saved in 'Attendance request' for authorization.");
                                }
                                else{
                                    $(e.target).text("Retry");
                                }

                            },[approve],other_data);
                        };

                        Models.custom_selectize(".template-selectize",{
                            options:[
                                {
                                    value:"in_pending",
                                    label:"In pending",
                                },
                                {
                                    value:"out_pending",
                                    label:"Out pending",
                                },
                                {
                                    value:"in_out_pending",
                                    label:"In/Out pending",
                                },
                            ],
                        });

                        Models.custom_selectize(".institute-device-selectize",{
                            onChange:function (d_value){

                                $scope.$applyAsync(function () {
                                    $scope.institute_device = d_value;
                                });
                                $scope.update_report();

                            },
                            render: {
                                option: function(data, escape) {

                                    let template = '<div class="option">';
                                    template += escape(data.name);
                                    template += '<span class="uk-display-block uk-text-small uk-text-muted">' + escape(data.serial_number) ;
                                    template += '</span>';
                                    template += '</div>';
                                    return template;

                                },
                                item: function(data, escape) {
                                    data.code = data.code || '';
                                    let template = '<div class="item">';
                                    template += escape(data.name);
                                    template += '<span class="uk-display-block uk-text-small uk-text-muted">' + escape(data.serial_number) ;
                                    template += '</span>';
                                    template += '</div>';
                                    return template;
                                }
                            },
                        });
                        Models.branch_finder($http,$rootScope,{
                            element:".report-branch-selectize",
                            onInitialize:function (instance) {
                                instance.setValue(Models.logged_branch_id($rootScope));

                            },
                            onChange:function (value){
                                $scope.$applyAsync(function () {
                                    $scope.institute_id = value;
                                });
                                let device_instance = Models.get_selectize_instance(".institute-device-selectize");
                                device_instance.setValue("","silent");
                                device_instance.clearOptions("silent");
                                Models.request_sender($http,"get","institute_devices",function (device_response) {

                                    device_response.data.forEach(function (item) {
                                        item.label = item.name;
                                        item.value = item.serial_number;
                                        device_instance.addOption(item);
                                    });
                                    if (device_response.data.length){
                                        device_instance.setValue(device_response.data[0].serial_number);
                                    }
                                },["'"+value+"'"]);
                            }
                        });

                        Models.controller_finder($http,$rootScope,{
                            element:".admin-selectize",
                            controller_type:'admin',
                            onInitialize:function () {

                            }
                        });


                        let options = {
                            type: "designation",
                            class_name: ".designation-chooser",
                            editable:false
                        };

                        Models.tag_chooser($http, $scope, function (element) {
                        }, options);

                        options = {
                            type: "department",
                            class_name: ".department-chooser",
                            editable:false
                        };

                        Models.tag_chooser($http, $scope, function (element) {
                            element.addOption({
                                label:"Unknown",
                                value:"unknown"
                            });
                        }, options);



                        Models.init_requirement();

                        $timeout(function () {
                            altair_uikit.reinitialize_grid_margin();


                        });


                        Models.report_content_copier();


                    });




                });
            });
        });
    });




}]);