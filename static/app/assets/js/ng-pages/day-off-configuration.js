// sales report
app.register.controller("day_off_configuration",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Day off configuration";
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

                        Models.request_sender($http,"get","day_off_report",function (response) {
                            // console.log(response);
                            $scope.report_switch = 1;


                            $timeout(function () {
                                $scope.total_entry = response.total_entry;



                                Models.load_data_by_scroll(response.data,$rootScope,function () {


                                },{},function () {
                                    Models.custom_selectize(".days-selectize",{
                                        options:[
                                            {
                                                label:"Sunday",
                                                value:"Sunday",
                                            },

                                            {
                                                label:"Monday",
                                                value:"Monday",
                                            },
                                            {
                                                label:"Tuesday",
                                                value:"Tuesday",
                                            },
                                            {
                                                label:"Wednesday",
                                                value:"Wednesday",
                                            },
                                            {
                                                label:"Thursday",
                                                value:"Thursday",
                                            },
                                            {
                                                label:"Friday",
                                                value:"Friday",
                                            },
                                            {
                                                label:"Saturday",
                                                value:"Saturday",
                                            },
                                        ],
                                        onInitialize:function () {
                                            this.setValue($(this.$input).attr("data-default-value"));
                                        }
                                    });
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
                        Models.request_sender($http,"get","day_off_report",function (response) {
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

                    $("#page_content").on("click",".off-day-save-button",function (e) {
                        $(e.target).addClass("force-disabled");
                        let other_data = {
                            data:{
                                user_id:$(e.target).closest("tr").attr("data-user-id"),
                                year:$(".year-selectize").val(),
                                institute_id:$(".report-branch-selectize").val(),
                                week_day:$(e.target).closest("tr").find(".days-selectize").val(),

                            }
                        };

                        Models.request_sender($http,'post',"save_day_off_configuration",function (data) {
                            $(e.target).removeClass("force-disabled");
                            if (data.status){
                                $(e.target).text("Saved");
                                $timeout(function () {

                                    $scope.update_report();
                                },1000);
                                // Models.notify("Manual attendance saved in 'Attendance request' for authorization.");
                            }
                            else{
                                $(e.target).text("Retry");
                            }

                        },[],other_data);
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

                            instance.setValue(Models.logged_branch_id($rootScope));


                        }
                    });


                    Models.custom_selectize(".year-selectize",{
                        options:[


                        ],
                        onInitialize:function (instance) {
                            let current_year = 2024;
                            for (let i = current_year; i<=current_year+5; i++){
                                this.addOption(
                                    {
                                        label:i,
                                        value:i
                                    }
                                );
                            }
                            this.setValue(current_year);

                        }

                    });


                    Models.request_sender($http,"get","get_first_institute_user",function (response){

                        if (response.status){
                            $("select.admin-selectize").attr("data-default-value",response.data.user_id);

                        }

                        Models.controller_finder($http,$rootScope,{
                            element:".admin-selectize",
                            controller_type:'admin',
                            set_first:!response.status,
                            onInitialize:function (instance) {
                                $scope.update_report();

                            }

                        });

                    });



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