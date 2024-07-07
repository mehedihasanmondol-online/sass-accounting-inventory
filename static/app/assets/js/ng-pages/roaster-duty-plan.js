// sales report
app.register.controller("roaster_duty_plan",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Roster duty plan";
    let visible_columns = [];

    let loaded = 0;

    Models.handlebars_resource(function () {
        $scope.$applyAsync(function () {
            Models.get_basic_info($http,$rootScope,function () {
                Handlebars.registerHelper('get_shift', function(data, day) {
                    return data["day_"+day] || '';
                });

                Handlebars.registerHelper('is_editable', function(data, day) {
                    return (data["day_"+day+"_editable"] || 0) ? '' : 'disabled';
                });


                $scope.update_report = function(){
                    $scope.report_switch = 0;
                    let other = {
                        form_name:".report-form"
                    };

                    Models.request_sender($http,"get","roaster_duty_list",function (response) {
                        // console.log(response);
                        $scope.report_switch = 1;
                        $timeout(function () {
                            $scope.start_date = response.start_date;
                            $scope.end_date = response.end_date;
                            $scope.report_info = response.report_info;
                            $scope.print_time = response.print_time;
                            $scope.columns = response.columns;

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


                            Models.load_data_by_scroll(response.data,$rootScope,function () {


                            },{columns:$scope.columns},function () {
                                $('.mark-checkbox [data-md-icheck]').each(function () {
                                    $(this).on('ifChanged', function(event){
                                        let total_checked = 0;

                                        $(".salary-generate-table tr").each(function () {
                                            if ($(this).find('.mark-checkbox [data-md-icheck]').prop("checked")) {
                                                total_checked++;
                                            }
                                        });

                                        if ($('.mark-checkbox [data-md-icheck]').length === total_checked){
                                            if (!$(".mark-all [data-md-icheck]").prop("checked")){
                                                $(".mark-all [data-md-icheck]").iCheck('check');
                                            }
                                        }
                                        else if(!total_checked){
                                            $(".mark-all [data-md-icheck]").iCheck('uncheck');
                                        }

                                    });
                                });

                                $('.save-line-button').each(function () {
                                    $(this).click(function () {

                                        let that = this;
                                        $(".line-form").removeClass('uk-hidden');

                                        $(".line-form tr").html($(this).closest("tr").html());

                                        $(".line-form tr input[data-md-icheck]").prop("checked",true);

                                        let other = {
                                            form_name:".report-form",
                                            form_data_objects:[
                                                new FormData($(".line-form")[0])
                                            ]
                                        };

                                        $(".line-form").addClass('uk-hidden');

                                        Models.request_sender($http,"post","roaster_duty_generate",function (response) {
                                            if (response.status){
                                                Models.add_action(response);
                                                $(that).closest("tr").find(".uk-badge-success").removeClass("uk-hidden");
                                                $(that).closest("tr").find(".uk-badge-default").addClass("uk-hidden");
                                                $(that).closest("tr").find('input[data-md-icheck]').iCheck('check');
                                                $(that).closest("tr").find('.mark-checkbox').addClass('disabled');
                                            }
                                        },[true],other);

                                    });
                                });

                                Models.init_requirement();
                                Models.request_sender($http,"get","shifts",function (response) {
                                    Models.custom_selectize(".shift-selectize",{
                                        // dropDownAnimation:false,
                                        onInitialize:function () {
                                            let instance = this;
                                            if (response.data.length){
                                                response.data.forEach(function (item) {
                                                    item.label = item.name;
                                                    item.value = item.id;
                                                    instance.addOption(item);
                                                });
                                            }
                                            instance.addOption({
                                                label:"Day off",
                                                value:'holiday'
                                            });
                                            instance.addOption({
                                                label:"Leave",
                                                value:'leave_application'
                                            });

                                            instance.addOption({
                                                label:"Not assigned",
                                                value:'not_assigned'
                                            });


                                            instance.setValue($(instance.$input).attr("data-default-value"));

                                        }
                                    });





                                },["'"+Models.logged_branch_id($rootScope)+"'"]);


                            },20);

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
                    Models.request_sender($http,"get","roaster_duty_list",function (response) {
                        if (response.status){
                            Models.file_downloader($http,response,function () {

                            })
                        }
                    },[true],other);

                };

                $scope.salary_generate = function(){
                    let other = {
                        form_name:".report-form",
                        form_data_objects:[
                            new FormData($(".salary-generate-form")[0])
                        ]
                    };
                    Models.request_sender($http,"post","roaster_duty_generate",function (response) {
                        if (response.status){
                            Models.add_action(response);
                            $scope.update_report();
                        }
                    },[true],other);

                };


                Models.request_sender($http,"get","admin_dates",function (response) {
                    if (response.status) {
                        $scope.date_range_start_date = response.data.start_date;
                        $scope.date_range_end_date = response.data.end_date;
                    }

                    Models.date_type_selectize();

                    Models.date_shortcut_of_report(function (instance) {
                        Models.request_sender($http,"get","get_weeks",function (response) {

                            if (response.status){
                                instance.setValue("");
                                instance.clearOptions();

                                response.data.forEach(function (item) {
                                    item.label = item.week_number + " week";
                                    item.value = item.week_number + " week";
                                    instance.addOption(item);
                                });
                                instance.setValue(moment().format('W')+" week")


                            }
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
                        });



                    },{
                        start_date:response.data.start_date,
                        end_date:response.data.end_date,
                        default_value:'Today'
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

                    Models.custom_selectize(".status-selectize",{
                        options:[
                            {
                                label:"Not set",
                                value:"Not set",
                            },
                            {
                                label:"Set",
                                value:"Set",
                            },

                        ],
                        onInitialize:function () {
                            // this.setValue('pending');
                        }
                    });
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


}]);