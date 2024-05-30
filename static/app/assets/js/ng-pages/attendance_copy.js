// manual attendance
app.register.controller("attendance",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.institute_id = "";
    $scope.institute_device = "";
    Models.get_basic_info($http,$rootScope,function () {
        $scope.current_date = moment().format("YYYY-MM-DD");
        $scope.current_date_string = moment().format("DD-MM-YYYY");
        Models.custom_selectize(".institute-device-selectize",{
            onChange:function (d_value){
                $scope.$applyAsync(function () {
                    $scope.institute_device = d_value;
                });
            }
        });
        Models.branch_finder($http,$rootScope,{
            element:".report-institute-selectize",
            onInitialize:function(instance){
                let list = Models.get_list_from_selectize(instance);
                instance.setValue(Models.logged_branch_id($rootScope));
            },
            onChange:function (value) {
                $scope.$applyAsync(function () {
                    $scope.institute_id = value;
                });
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

                        $(".mark-checkbox [data-md-icheck]").on('ifUnchecked', function(event){
                            $(this).closest(".md-list-addon-element").find(".deselect-checkbox").iCheck("check");
                        });
                        $(".mark-checkbox [data-md-icheck]").on('ifChecked', function(event){
                            $(this).closest(".md-list-addon-element").find(".deselect-checkbox").iCheck("uncheck");
                        });
                        $("[name='in_time[]'],[name='out_time[]']").change(function (){
                            let list_item = $(this).closest("li[data-id]");
                            if ($(this).val() === "00:00 AM"){
                                $(this).val("");
                                Models.update_inputs();
                                return;
                            }
                            if ($(this).val() !== ""){
                                list_item.find("[data-md-icheck]").iCheck("check");
                            }
                            if (list_item.find("[name='in_time[]']").val() === "" && list_item.find("[name='out_time[]']").val() === ""){
                                list_item.find("[data-md-icheck]").iCheck("uncheck");
                            }

                        });



                        $scope.assign_attendance = function (institute_id,date) {
                            Models.request_sender($http,"get","manual_attendance",function (response) {
                                for(let item of response.data){
                                    let event_type = item.event_type;
                                    let note = item.note;
                                    let user_id = item.user_id;
                                    let element = $("[data-id='"+user_id+"']");
                                    let input = element.find("[data-md-icheck]");


                                    if (item.event_in_time !== ""){
                                        element.find("[name='in_time[]']").val(item.event_in_time_string);
                                        input.iCheck('check');
                                    }
                                    if (item.event_out_time !== "") {
                                        element.find("[name='out_time[]']").val(item.event_out_time_string);
                                        input.iCheck('check');
                                    }
                                    element.find("[name='notes[]']").val(note);

                                }
                                if (!response.data.length){
                                    $("[name='notes[]']").each(function () {
                                        $(this).val("");
                                    });
                                    $("[name='in_time[]']").each(function () {
                                        $(this).val("");
                                    });
                                    $("[name='out_time[]']").each(function () {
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

    $scope.save_and_approved = function (e,approve=0) {
        $(e.target).addClass("force-disabled");
        let other_data = {
            data:{
                user_id:$(e.target).closest("li").attr("data-id"),
                date:$scope.current_date,
                institute_id:$scope.institute_id,
                institute_device:$scope.institute_device,
                event_in_time:$(e.target).closest("li").find("input[name='in_time[]']").val(),
                event_out_time:$(e.target).closest("li").find("input[name='out_time[]']").val(),

            }
        };

        Models.request_sender($http,'post',"save_single_manual_attendance",function (data) {
            $(e.target).removeClass("force-disabled");
            if (data.status){
                $(e.target).text(approve ? "Saved & approved" : "Saved");
                // Models.notify("Manual attendance saved in 'Attendance request' for authorization.");
            }
            else{
                $(e.target).text("Retry");
            }

        },[approve],other_data);
    };


}]);
