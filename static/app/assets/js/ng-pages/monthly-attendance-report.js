// Monthly attendance report
app.register.controller("monthly_attendance_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    /// attendance report datatable
    $scope.user_name = null;
    let years = [];
    let current_year = moment().format("YYYY");
    let current_month = moment().format("MM");
    let days_in_month = moment().daysInMonth();
    for (let i = 2018;i<=current_year;i++){
        years.push({
            label:i,
            value:i
        });
    }
    let months = [
        {
            label:"January",
            value:"01",
        },
        {
            label:"February",
            value:"02",
        },
        {
            label:"March",
            value:"03",
        },
        {
            label:"April",
            value:"04",
        },
        {
            label:"May",
            value:"05",
        },
        {
            label:"June",
            value:"06",
        },
        {
            label:"July",
            value:"07",
        },
        {
            label:"August",
            value:"08",
        },
        {
            label:"September",
            value:"09",
        },
        {
            label:"October",
            value:"10",
        },
        {
            label:"November",
            value:"11",
        },
        {
            label:"December",
            value:"12",
        },

    ];
    Models.handlebars_resource(function () {
        Models.data_table_resource(function () {
            $scope.$applyAsync(function () {
                Models.get_basic_info($http,$rootScope,function (basic_info) {

                    $scope.institute_id = $routeParams.institute_id || 0;
                    $scope.user_type = $routeParams.user_type || 0;
                    $scope.user_id = $routeParams.user_id || 0;
                    $scope.view_mode = $routeParams.view_mode || 0;

                    $scope.columnDefs = [
                    ];
                    $scope.table_columns_format = [
                        {
                            label:"name",
                            name:"User name"
                        },
                        // {
                        //     label:"institute_name",
                        //     name:"Institute name"
                        // },


                    ];
                    if ($scope.view_mode === 'time'){
                        $scope.table_columns_format.push(
                            {
                                label:null,
                                name:""
                            },
                        );
                        $scope.columnDefs.push({
                            targets:1,
                            orderable:false,
                            render: function (data) {
                                return "IN<br>OUT";
                            },
                        });

                    }
                    let manual_column_length = $scope.table_columns_format.length;

                    for (let i = 1;i<=31;i++){
                        $scope.table_columns_format.push({
                            label:i,
                            name:i
                        });
                        let index = Models.index_number($scope.table_columns_format,"label",i);
                        if (index !== -1){
                            $scope.columnDefs.push({
                                targets:index,
                                orderable:false,
                                render: function (data) {
                                    return "<span data-attendance-character='"+data+"'>"+data+"</span>";
                                },
                                createdCell: function (td, cellData, rowData, row, col) {
                                    if ( cellData === "H" ) {
                                        $(td).addClass("holiday-column")
                                    }
                                }
                            });
                        }
                    }
                    $scope.table_columns_format.push({
                        label:"total_symbols",
                        name:"Total"
                    });

                    // make table required format
                    $scope.column_format = [];
                    let i = 0;
                    for(let item of $scope.table_columns_format){
                        let ob = {
                            data:item.label
                        };
                        if (item.label === null){
                            ob.defaultContent = "";
                        }
                        // if label is time sortable by time assign
                        if (item.label === "time" || item.label === "attendance_time"){
                            $scope.order = [[i,'desc']]
                        }

                        $scope.column_format.push(ob);
                        i++;
                    }

                    $scope.table_instance = null;
                    $scope.table_load = function(){
                        let institute_instance = Models.get_selectize_instance(".report-institute-selectize");
                        let month_instance = Models.get_selectize_instance(".month-selectize");
                        let year_instance = Models.get_selectize_instance(".year-selectize");
                        let month,year,institute_id = 0;
                        if (month_instance){
                            month = month_instance.getValue();
                        }
                        if (year_instance){
                            year = year_instance.getValue();
                        }
                        if (institute_instance){
                            institute_id = institute_instance.getValue();
                        }

                        let other = {
                            data:{
                                user_type:$scope.user_type,
                                user_id:$scope.user_id,
                                view_mode:$scope.view_mode,
                            }
                        };
                        Models.request_sender($http,"get","monthly_events_of_institute",function (data) {

                            $scope.date_string = data.date_string;
                            $scope.report_date_string = data.report_date_string;
                            if (data.data.length){
                                $("title").html($(".heading_a").text() + ($scope.user_type ? " | " + Models.readable_text($scope.user_type) : '') + " | "+data.report_date_string);
                                let table_headers = data.headers;
                                let days_of_month = Number(data.days_of_month);
                                // console.log(days_of_month);
                                //// visible last 5 columns
                                for (let i = 1;i <= 5; i++){
                                    $scope.table_instance.column(Models.negative_number(i)).visible(true);
                                }
                                if (days_of_month < 31){
                                    let extra_days = 31 - days_of_month;
                                    let j = 0;
                                    for(let item of data.data){
                                        for (let i = 1; i <= extra_days;i++){
                                            let key = i+days_of_month;
                                            let column_number = manual_column_length + key - 1;
                                            item[key] = "";
                                            $scope.table_instance.column(column_number).visible(false);
                                        }
                                        data.data[j] = item;
                                        j++;
                                    }
                                }


                                for(let item of data.data){
                                    $scope.table_instance.row.add(item).draw();
                                }
                            }
                        },["'"+institute_id+"'","'"+year+"'","'"+month+"'"],other);
                    };

                    $scope.table_initiate = function(headers=null){
                        if (headers){
                            $scope.table_columns_format = headers;
                        }
                        $timeout(function () {
                            $scope.table_instance = altair_datatables.dt_tableHeeshab({
                                "columns":$scope.column_format,
                                "columnDefs":$scope.columnDefs,
                                "order":$scope.order,
                                buttons:[
                                    {
                                        extend: 'colvis',
                                        fade: 0,
                                        text:      '<i class="material-icons" data-uk-tooltip="" title="Column selector">view_module</i>',
                                    },
                                    {
                                        extend:    'copyHtml5',
                                        text:      '<i class="uk-icon-files-o" data-uk-tooltip="" title="Copy"></i>',
                                        exportOptions: {
                                            columns: ':visible'
                                        }
                                    },
                                ],
                                onTableInit:function (table_instance) {
                                    let button_container = table_instance.buttons().container();
                                    button_container.append(
                                        Models.compiler($(".print-button-template").html() || '',{})
                                    );
                                    let institute_select_element = $(".option-select-template").html();
                                    if (institute_select_element !== undefined){
                                        button_container.append( Models.compiler(institute_select_element,{
                                            institute_id:$routeParams.institute_id || '',
                                            user_id:$routeParams.user_id || '',
                                            user_type:$routeParams.user_type || '',
                                            view_mode:$scope.view_mode,
                                        }) );

                                        if ($scope.institute_id){
                                            $("select.report-institute-selectize").attr("data-default-value",$scope.institute_id);
                                        }
                                        Models.custom_selectize(".year-selectize",{
                                            options:years,
                                            onInitialize:function () {
                                                this.setValue(current_year,"silent");
                                            },
                                            onChange:function (value) {
                                                table_instance.clear().draw();
                                                if (value !== ""){
                                                    $scope.table_load();
                                                }

                                            }
                                        });
                                        Models.custom_selectize(".month-selectize",{
                                            options:months,
                                            onInitialize:function () {
                                                this.setValue(current_month,"silent");
                                            },
                                            onChange:function (value) {
                                                table_instance.clear().draw();
                                                if (value !== ""){
                                                    $scope.table_load();
                                                }

                                            }
                                        });

                                        Models.branch_finder($http,$rootScope,{
                                            element:".report-institute-selectize",
                                            onChange:function (value,instance) {
                                                table_instance.clear().draw();
                                                if (value !== ""){
                                                    $scope.table_load();
                                                }

                                                $scope.$applyAsync(function () {
                                                    $scope.institute_info = Models.filter_in_array(Models.get_list_from_selectize(instance),{branch_id:value});
                                                })
                                            },
                                            onInitialize:function (instance) {
                                                instance.addOption({
                                                    label:"All branch",
                                                    name:"All branch",
                                                    address:"",
                                                    value:"",
                                                    code:"",
                                                });
                                            }
                                        });

                                        // if ($scope.institute_id){
                                        //     $(".institute-chooser").addClass("uk-hidden");
                                        // }




                                    }

                                    button_container.find("button").after(
                                        Models.compiler($(".attendance-event-details-info").html() || '',basic_info.event_types)
                                    );
                                }
                            });


                        });


                    };
                    $scope.table_initiate();



                });
            });

        });
    });


}]);
