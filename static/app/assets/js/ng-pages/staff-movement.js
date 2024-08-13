// sales report
app.register.controller("staff_movement",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Staff movement register";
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

                            Models.request_sender($http,"get","staff_movement_search",function (response) {
                                // console.log(response);
                                $scope.report_switch = 1;
                                // $scope.rows = response.data;

                                function save_and_approved(e,approve=0) {
                                    $(e.target).addClass("force-disabled");
                                    let other_data = {
                                        data:{
                                            user_id:$(e.target).closest("tr").attr("data-id"),
                                            // date:$scope.current_date,
                                            institute_id:$scope.institute_id,
                                            movement_id:$(e.target).closest("tr").find("input[name='movement_id']").val() || '',
                                            time:$(e.target).closest("tr").find("input[name='time']").val() || '',
                                            date:$(e.target).closest("tr").find("input[name='date']").val() || '',
                                            rest_date:$(e.target).closest("tr").find("input[name='rest_date']").val() || '',
                                            place:$(e.target).closest("tr").find("select[name='place']").val() || '',
                                            status:$(e.target).closest("tr").find("select[name='status']").val() || '',

                                        }
                                    };


                                    Models.request_sender($http,'post',"save_single_staff_movement",function (data) {
                                        $(e.target).removeClass("force-disabled");
                                        if (data.status){
                                            $(e.target).text(approve ? "Accepted" : "Saved");
                                            $(e.target).closest("tr").find("input[name='movement_id']").val(data.data);
                                            // Models.notify("Manual attendance saved in 'Attendance request' for authorization.");
                                        }
                                        else{
                                            $(e.target).text("Retry");
                                        }

                                    },[approve],other_data);
                                }
                                $("#page_content").on("click",".save-button",function (event) {
                                    event.stopImmediatePropagation();
                                    save_and_approved(event,0);
                                });

                                $("#page_content").on("click",".save-and-approved-button",function (event) {
                                    event.stopImmediatePropagation();
                                    save_and_approved(event,1);
                                });



                                $timeout(function () {
                                    Models.load_data_by_scroll(response.data,$rootScope,function () {

                                    },{},function () {
                                        Models.custom_selectize(".area-selectize",{
                                            options:[
                                                {
                                                    value:"Near dhaka",
                                                    label:"Near dhaka",
                                                },
                                                {
                                                    value:"Outside dhaka",
                                                    label:"Outside dhaka",
                                                },
                                            ],
                                            onInitialize:function () {
                                                this.setValue($(this.$input).attr("data-default-value"));
                                            }
                                        });

                                        Models.custom_selectize(".template-selectize",{
                                            options:[
                                                {
                                                    value:"In",
                                                    label:"In",
                                                },
                                                {
                                                    value:"Out",
                                                    label:"Out",
                                                },
                                            ],
                                            onInitialize:function () {
                                                this.setValue($(this.$input).attr("data-default-value"));
                                            }

                                        });

                                    },20);

                                    $("[name='in_time'],[name='out_time']").change(function (){
                                        if ($(this).val() === "00:00 AM"){
                                            $(this).val("");
                                            Models.update_inputs();
                                        }

                                    });
                                    Models.init_requirement();
                                })
                            },[],other);

                        };


                        Models.custom_selectize(".template-selectize",{
                            options:[
                                {
                                    value:"In",
                                    label:"In",
                                },
                                {
                                    value:"Out",
                                    label:"Out",
                                },
                            ],
                            onInitialize:function () {
                                // this.setValue("Out");
                            }

                        });

                        Models.custom_selectize(".area-selectize",{
                            options:[
                                {
                                    value:"Near dhaka",
                                    label:"Near dhaka",
                                },
                                {
                                    value:"Outside dhaka",
                                    label:"Outside dhaka",
                                },
                            ],
                            onInitialize:function () {
                                // this.setValue("Near dhaka");
                            }
                        });


                        Models.custom_selectize(".staff-type-selectize",{
                            options:[
                                {
                                    label:"Without permanent",
                                    value:"Without permanent",
                                },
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
                            ],
                            onInitialize:function () {
                                // this.setValue('Without permanent');
                            }
                        });


                        Models.branch_finder($http,$rootScope,{
                            element:".report-branch-selectize",
                            onInitialize:function (instance) {
                                instance.setValue(Models.logged_branch_id($rootScope));
                                $scope.update_report();

                            },
                            onChange:function (value) {
                                $scope.$applyAsync(function () {
                                    $scope.institute_id = value;
                                });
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