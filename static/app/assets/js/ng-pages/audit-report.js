// audit report
app.register.controller("audit_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Audit report";
    let visible_columns = [];

    let loaded = 0;

    Models.handlebars_resource(function () {
        $scope.$applyAsync(function () {
            Models.get_basic_info($http,$rootScope,function (basic_info) {
                Models.get_main_menus($http,$rootScope,function () {
                    let all_document_types = basic_info.document_types || [];
                    $scope.update_report = function(){
                        $scope.report_switch = 0;
                        $scope.total = 0;
                        $scope.total_data = {};
                        let other = {
                            form_name:".report-form",
                            data:{

                            }
                        };


                        Models.request_sender($http,"get","audit_report",function (response) {

                            $scope.report_switch = 1;
                            $timeout(function () {
                                $scope.total = response.total;
                                $scope.total_data = response.total_data;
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
                            form_name:".report-form",
                            data:{

                            }
                        };
                        let document_type_selectize = Models.get_selectize_instance(".document-type-selectize");
                        if (document_type_selectize){
                            let value = document_type_selectize.getValue();
                            let document_info = Models.filter_in_array(all_document_types,{label:value});
                            if (document_info){
                                other.data.document_type = document_info.value;
                            }
                        }
                        Models.request_sender($http,"get","audit_report",function (response) {;
                            if (response.status){
                                Models.file_downloader($http,response,function () {

                                })
                            }
                        },[true],other);

                    };
                    let first_time_load = 0;

                    Models.request_sender($http,"get","audit_dates",function (response) {

                        if (response.status) {
                            $scope.date_range_start_date = response.data.start_date;
                            $scope.date_range_end_date = response.data.end_date;
                        }




                        Models.date_shortcut_of_report(function () {
                            Models.controller_finder($http,$rootScope,{
                                element:".sales-person-selectize",
                                controller_type:'admin',
                            });
                            Models.branch_finder($http,$rootScope,{
                                element:".report-branch-selectize",
                                onInitialize:function (instance) {
                                    instance.addOption({
                                        label:"All branch",
                                        name:"All branch",
                                        address:"",
                                        value:"all",
                                    });

                                    instance.setValue('all','silent');
                                }
                            });


                        },{
                            start_date:response.data.start_date,
                            end_date:response.data.end_date,
                            default_value:'Today'
                        });

                        Models.custom_selectize(".status-type-selectize",{
                            options:[
                                {
                                    label:"Pending",
                                    value:"pending",
                                },
                                {
                                    label:"Verified",
                                    value:"verified",
                                },
                                {
                                    label:"Doubtful",
                                    value:"doubtful",
                                },

                            ],
                            onInitialize:function () {
                                this.setValue("pending");
                            }
                        });

                        Models.custom_selectize(".document-sub-type-selectize",{
                            sortField: [
                            ],
                            onChange:function () {
                                first_time_load = 1;
                            }
                        });

                        Models.custom_selectize(".document-type-selectize",{
                            sortField: [
                            ],
                            onInitialize:function () {
                                let instance = this;
                                all_document_types.forEach(function (item) {
                                    instance.addOption({
                                        label:item.name,
                                        value:item.id
                                    });
                                })
                                if (all_document_types.length){
                                    instance.setValue(all_document_types[0].id);
                                }


                            },
                            onChange:function (value) {
                                let sub_type_selectize = Models.get_selectize_instance(".document-sub-type-selectize");
                                if (sub_type_selectize){
                                    sub_type_selectize.clearOptions();
                                    let document_info = Models.filter_in_array(all_document_types,{
                                        id:value
                                    });

                                    if (document_info){
                                        document_info.options.forEach(function (item) {
                                            sub_type_selectize.addOption({
                                                label:item.name,
                                                value:item.id
                                            })
                                        });

                                        if (document_info.options.length){
                                            sub_type_selectize.setValue(document_info.options[0].id);
                                            $scope.update_report(function () {

                                            });

                                        }
                                    }

                                }


                            }
                        });

                        Models.init_requirement();

                    });





                    Models.report_content_copier();
                })


            });
        });
    });

}]);