// sales report
app.register.controller("log_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Log report";
    let visible_columns = [];

    let loaded = 0;
    $scope.default_bank_id = "";
    $scope.salary_sheet_id = $routeParams.salary_sheet_id || "";
    Models.script_load("static/app/assets/js/ng-functions/sale-calculation.js",function () {
        Models.handlebars_resource(function () {
            $scope.$applyAsync(function () {
                Models.get_basic_info($http,$rootScope,function (basic_info) {
                    $scope.update_report = function(){
                        $scope.report_switch = 0;
                        let other = {
                            form_name:".report-form"
                        };

                        Models.request_sender($http,"get","log_report",function (response) {
                            // console.log(response);
                            $scope.report_switch = 1;
                            $timeout(function () {
                                $scope.salary_report = response.salary_report;

                                $scope.start_date = response.start_date;
                                $scope.end_date = response.end_date;
                                $scope.report_info = response.report_info;
                                $scope.print_time = response.print_time;


                                Models.load_data_by_scroll(response.data,$rootScope,function () {


                                });

                                let table = $(".uk-table").eq(0);
                                if (table.length){
                                    let headings = [];
                                    let i = 1;
                                    $(table).find("th").each(
                                        function () {
                                            let ob = {
                                                name:$(this).text(),
                                                id:i
                                            };
                                            let check_status = 1;
                                            if (visible_columns[i-1] !== undefined){
                                                check_status = visible_columns[i-1];
                                            }
                                            ob.status = check_status;
                                            headings.push(ob);
                                            i++;
                                        }
                                    );

                                    let columns_template = $(".columns-template").html();
                                    if (columns_template !== undefined){
                                        let output = Models.compiler(columns_template,headings);
                                        $(".column-selector-parent").html(output);
                                        Models.init_requirement();
                                        function column_arrange(visible_change=false){
                                            let i = 0;
                                            $(".column-selector-parent [type='checkbox']").each(function () {
                                                let status = $(this).prop("checked");
                                                let head = table.find("th").eq(i);
                                                table.find("tr").each(function () {
                                                    let column = $(this).find("td").eq(i);
                                                    if (status){
                                                        column.removeClass("uk-hidden");
                                                    }
                                                    else{
                                                        column.addClass("uk-hidden");
                                                    }
                                                });

                                                if (status){
                                                    head.removeClass("uk-hidden");
                                                    if (visible_change){
                                                        visible_columns[i] = 1;
                                                    }

                                                }
                                                else{
                                                    head.addClass("uk-hidden");
                                                    if (visible_change){
                                                        visible_columns[i] = 0;
                                                    }

                                                }

                                                i++;
                                            });
                                        }
                                        column_arrange();

                                        $(".column-selector-parent [type='checkbox']").on("ifChanged",function () {
                                            column_arrange(true);
                                        });
                                    }

                                    if (!loaded){
                                        table.find("th").each(function () {
                                            visible_columns.push(1);
                                        });
                                        loaded = 1;
                                    }
                                }

                            });
                        },[],other);

                    };

                    $scope.export_as_excel = function(){
                        let other = {
                            form_name:".report-form"
                        };
                        Models.request_sender($http,"get","log_report",function (response) {
                            if (response.status){
                                Models.file_downloader($http,response,function () {

                                })
                            }
                        },[true],other);

                    };
                    $scope.export_as_pdf = function(){
                        let other = {
                            form_name:".report-form"
                        };
                        Models.request_sender($http,"get","log_report",function (response) {
                            if (response.status){
                                // let newWin = open('','working_hour_report','_blank');
                                // newWin.document.write(response.html);

                                Models.file_downloader($http,response,function () {

                                });
                            }
                        },["'pdf'"],other);

                    };



                    $scope.all_payment_button = function(){
                        let other = {
                            form_name:".salary-generate-form",
                            data:{
                                document_type:9,
                                document_sub_type: 63
                            }
                        };
                        Models.request_sender($http,"post","bulk_salary_payment",function (response) {
                            if (response.status){
                                Models.add_action(response);

                            }

                            $scope.update_report();
                        },[true],other);

                    };
                    $("#page_content").on("click",".payment-button",function (e) {
                        e.stopImmediatePropagation();

                        let other = {
                            form_name:".salary-generate-form",
                            data:{
                                document_id: $(this).attr("data-id"),
                                document_type:9,
                                document_sub_type: 63
                            }
                        };

                        Models.request_sender($http,"post","salary_payment",function (response) {
                            if (response.status){
                                Models.add_action(response);
                                $scope.update_report();
                            }
                        },["'"+$(this).attr("data-id")+"'"],other);

                    });

                    $scope.report_content_ready = function(){
                        Models.payment_selectize($http,$rootScope,{
                            branch_id:Models.logged_branch_id($rootScope),
                            onChange:function (value) {
                                $scope.$applyAsync(function () {
                                    $scope.default_bank_id = value;
                                })
                            },
                            onInitialize:function (instance) {
                                instance.setValue($scope.default_bank_id)
                            }
                        });
                    };

                    Models.request_sender($http,"get","admin_dates",function (response) {
                        if (response.status) {
                            $scope.date_range_start_date = response.data.start_date;
                            $scope.date_range_end_date = response.data.end_date;
                        }

                        Models.date_type_selectize();

                        Models.date_shortcut_of_report(function () {
                            Models.custom_selectize(".institute-device-selectize",{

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

                            Models.custom_selectize(".template-selectize",{
                                options:[
                                    // {
                                    //     label:"Summary",
                                    //     value:"summary",
                                    // },
                                    {
                                        label:"Extra benefit",
                                        value:"extra_benefit",
                                    },

                                    {
                                        label:"Details",
                                        value:"details",
                                    },
                                    {
                                        label:"Salary",
                                        value:"salary",
                                    },


                                ],
                                onInitialize:function () {
                                    this.setValue('details');
                                }
                            });


                            Models.branch_finder($http,$rootScope,{
                                element:".report-branch-selectize",
                                onInitialize:function (instance) {
                                    instance.addOption({
                                        label:"All branch",
                                        name:"All branch",
                                        address:"",
                                        value:"",
                                    });

                                    if (!$scope.salary_sheet_id){
                                        instance.setValue(Models.logged_branch_id($rootScope));
                                    }
                                    else{
                                        instance.setValue("");
                                    }

                                    $scope.update_report();
                                },
                                onChange:function (value) {
                                    let device_instance = Models.get_selectize_instance(".institute-device-selectize");
                                    device_instance.setValue("","silent");
                                    device_instance.clearOptions("silent");
                                    Models.request_sender($http,"get","institute_devices",function (device_response) {

                                        device_response.data.forEach(function (item) {
                                            item.label = item.name;
                                            item.value = item.serial_number;
                                            device_instance.addOption(item);
                                        });

                                    },["'"+value+"'"]);
                                }
                            });

                            Models.controller_finder($http,$rootScope,{
                                element:".admin-selectize",
                                controller_type:'admin',
                                onInitialize:function () {

                                }
                            });






                        },{
                            year:0,
                            start_date:response.data.start_date,
                            end_date:response.data.end_date,
                            default_value:'Today'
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
                        }, options);



                        Models.init_requirement();

                        $timeout(function () {
                            altair_uikit.reinitialize_grid_margin();


                        });




                    });


                    Models.date_type_selectize();
                    Models.report_content_copier();
                    
                    


                });
            });
        });
    });




}]);