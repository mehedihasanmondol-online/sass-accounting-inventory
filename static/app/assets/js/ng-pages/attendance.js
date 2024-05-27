// manual attendance
app.register.controller("attendance",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.institute_id = "";
    Models.get_basic_info($http,$rootScope,function () {
        $scope.current_date = moment().format("YYYY-MM-DD");
        Models.custom_selectize(".institute-device-selectize");
        Models.branch_finder($http,$rootScope,{
            element:".report-institute-selectize",
            onInitialize:function(instance){
                let list = Models.get_list_from_selectize(instance);
                instance.setValue(Models.logged_branch_id($rootScope));
            },
            onChange:function (value) {
                let device_instance = Models.get_selectize_instance(".institute-device-selectize");
                device_instance.setValue("");
                device_instance.clearOptions();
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
                Models.request_sender($http,"get","estimate_profiles",function (response) {

                    $scope.teachers = response.data;
                    $timeout(function () {
                        Models.init_requirement();
                        // default checked
                        $(".md-list li").each(function () {
                            let element = $(this);
                            let absent_input = element.find("[value='none']");
                            absent_input.iCheck('check');
                        });
                        $scope.assign_attendance = function (institute_id,date) {
                            Models.request_sender($http,"get","manual_attendance",function (response) {
                                for(let item of response.data){
                                    let event_type = item.event_type;
                                    let note = item.note;
                                    let user_id = item.user_id;
                                    let element = $("[data-id='"+user_id+"']");
                                    let input = element.find("[value='"+event_type+"']");

                                    input.iCheck('check');
                                    element.find("[name='time[]']").val(item.event_time_string);
                                    element.find("[name='notes[]']").val(note);

                                }
                                if (!response.data.length){
                                    $("[name='notes[]']").each(function () {
                                        $(this).val("");
                                    });
                                    $("[name='time[]']").each(function () {
                                        $(this).val("");
                                    });


                                }
                                Models.update_inputs();
                            },["'"+institute_id+"'","'"+date+"'"]);

                            Models.request_sender($http,"get","get_admins_attendance",function (response) {
                                for(let item of response.data){
                                    let user_id = item.user_id;
                                    let element = $("[data-id='"+user_id+"']");
                                    let in_out_time_string = "";
                                    in_out_time_string += item.in_time ? item.in_time : "N/A";
                                    in_out_time_string += item.out_time ? " - " + item.out_time : " - N/A";
                                    element.find(".in-out-time-string").html(in_out_time_string);

                                }
                                if (!response.data.length){
                                    $(".in-out-time-string").html("");

                                }
                                Models.update_inputs();
                            },["'"+date+"'","'"+institute_id+"'"]);


                        };

                        $scope.assign_attendance(Models.get_selectize_instance(".report-institute-selectize").getValue(),$scope.current_date);
                        $("[name='date']").on("change",function (e) {

                            e.stopImmediatePropagation();
                            let this_date = $(this).val();
                            $scope.assign_attendance(Models.get_selectize_instance(".report-institute-selectize").getValue(),this_date);
                        });


                        $(".mark-all [data-md-icheck]").on('ifChecked', function(event){

                            $('.mark-checkbox [data-md-icheck]').each(function () {
                                $(this).iCheck("check");
                            })

                        });
                        $(".mark-all [data-md-icheck]").on('ifUnchecked', function(event){
                            $('.mark-checkbox [data-md-icheck]').each(function () {
                                $(this).iCheck("uncheck");
                            })
                        });

                    });
                    
               
                },["''",0,"'admin'"],{
                    data:{
                        depended_id:value
                    }
                });

            }
        });

        // $timeout(function () {
        //     Models.init_requirement();
        // });

    });

    $scope.submit = function () {

        let other_data = {
            form_name:".add-attendance",
        };

        Models.request_sender($http,'post',"manual_attendance",function (data) {
            if (data.status){
                Models.notify("Manual attendance saved in 'Attendance request' for authorization.");

            }
            else{
                Models.notify("Failed");
            }

        },[],other_data)
    };

}]);
