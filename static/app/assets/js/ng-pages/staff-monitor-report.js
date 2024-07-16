// sales report
app.register.controller("staff_monitor_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Staff monitor report";
    let visible_columns = [];

    let loaded = 0;
    $scope.default_bank_id = "";
    $scope.salary_sheet_id = $routeParams.salary_sheet_id || "";

    $scope.current_date = moment().format("YYYY-MM-DD");

    Models.script_load("static/app/assets/js/ng-functions/sale-calculation.js",function () {
        Models.handlebars_resource(function () {
            $scope.$applyAsync(function () {
                Models.get_basic_info($http,$rootScope,function (basic_info) {
                    $scope.update_report = function(){
                        $scope.report_switch = 0;
                        let other = {
                            form_name:".report-form"
                        };

                        Models.request_sender($http,"get","staff_monitor_report",function (response) {
                            // console.log(response);
                            $scope.report_switch = 1;


                            $timeout(function () {
                                $scope.report_info = response.report_info;

                                $scope.total_on_device = response.total_on_device;
                                $scope.total_on_map = response.total_on_map;
                                $scope.total_on_leave = response.total_on_leave;
                                $scope.total_on_day_off = response.total_on_day_off;
                                $scope.total_on_absent = response.total_on_absent;
                                $scope.total_staff = response.total_staff;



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
                        Models.request_sender($http,"get","staff_monitor_report",function (response) {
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
                        Models.request_sender($http,"get","staff_monitor_report",function (response) {
                            if (response.status){
                                // let newWin = open('','working_hour_report','_blank');
                                // newWin.document.write(response.html);

                                Models.file_downloader($http,response,function () {

                                });
                            }
                        },["'pdf'"],other);

                    };



                    Models.custom_selectize(".template-selectize",{
                        options:[
                            {
                                label:"On map",
                                value:"On map",
                            },
                            {
                                label:"Leave",
                                value:"Leave",
                            },

                            {
                                label:"Day off",
                                value:"Day off",
                            },
                            {
                                label:"On device",
                                value:"On device",
                            },
                            {
                                label:"Absent",
                                value:"Absent",
                            },


                        ],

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




}]);