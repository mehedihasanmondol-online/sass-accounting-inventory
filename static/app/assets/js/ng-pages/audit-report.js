// audit report
app.register.controller("audit_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Audit report";
    let visible_columns = [];

    let loaded = 0;
    let document_types = [
        {
            label:"Sales",
            value:"invoice",
            options:[
                "cash_sale","delivery_challan","undelivered_cash_sale","undelivered_cancel",
                "sale_return","delivery_change",
            ]
        },
        {
            label:"Purchase",
            value:"bill",
            options:[
                "cash_bill","bill_return"
            ]
        },
        {
            label:"Requisition",
            value:"recognition",
            options:[
                "sale_recognition","stock_recognition","stock_out_recognition"
            ]
        },
        {
            label:"Transfer",
            value:"bill",
            options:[
                "transfer_bill","transferred_bill","damage_out"
            ]
        },
    ];
    Models.get_basic_info($http,$rootScope,function (basic_info) {
        Models.get_main_menus($http,$rootScope,function () {
            let all_document_types = basic_info.document_types;
            $scope.update_report = function(){
                $scope.report_switch = 0;
                $scope.total = 0;
                $scope.total_data = {};
                let other = {
                    form_name:".report-form",
                    data:{

                    }
                };

                let document_type_selectize = Models.get_selectize_instance(".document-type-selectize");
                if (document_type_selectize){
                    let value = document_type_selectize.getValue();
                    let document_info = Models.filter_in_array(document_types,{label:value});
                    if (document_info){
                        other.data.document_type = document_info.value;
                    }
                }

                Models.request_sender($http,"get","audit_report",function (response) {
                    // console.log(response);

                    $scope.report_switch = 1;
                    $timeout(function () {
                        $scope.total = response.total;
                        $scope.total_data = response.total_data;
                        $scope.start_date = response.start_date;
                        $scope.end_date = response.end_date;
                        $scope.report_info = response.report_info;
                        $scope.print_time = response.print_time;
                        Models.load_data_by_scroll(response.rows,$rootScope,function () {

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
                    let document_info = Models.filter_in_array(document_types,{label:value});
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

            Models.init_requirement();
            let options = {
                type:"ware_house_type",
                class_name:".ware-house-type",
                editable:false,
                onChange:function (value,instance) {
                    let user_selector = $(".user-selector");
                    if (user_selector.length && user_selector.get(0) !== undefined){
                        user_selector.get(0).selectize.clearOptions();
                        user_selector.get(0).selectize.trigger("initialize");
                    }
                }
            };
            Models.tag_chooser($http,$scope,function (element) {
                let options = Models.get_list_from_selectize(element);
                let filter_local_purchase = Models.filter_in_array(options,{label:'local purchase'},false,false,true);
                if (filter_local_purchase){
                    element.removeOption(filter_local_purchase.value);
                }
            },options);
            Models.custom_selectize(".report-branch-selectize",{
                onInitialize:function () {
                    let instance = this;
                    Models.get_branches($http,$rootScope,function (branches) {
                        for(let branch of branches){
                            instance.addOption({
                                value:branch.branch_id,
                                label:branch.name
                            });
                        }
                        let logged_branch = Models.logged_branch_id($rootScope);
                        instance.setValue(logged_branch);
                    });
                    instance.addOption({
                        label:"All delivery center",
                        value:"all"
                    });
                }
            });
            Models.date_shortcut_of_report(function () {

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
                    if (!first_time_load){
                        $scope.update_report();
                        first_time_load = 1;
                    }

                }
            });

            Models.custom_selectize(".document-type-selectize",{
                sortField: [
                ],
                onInitialize:function () {
                    if (basic_info !== undefined){
                        if (all_document_types !== undefined){
                            for (let item of document_types){
                                let select_object = {
                                    label:item.label,
                                    value:item.label
                                };
                                if (Models.logged_user_type($rootScope) !== 'system_designer'){
                                    let type_link = item.value;
                                    if (Models.menu_permission(type_link,$rootScope)){
                                        this.addOption(select_object);
                                    }
                                }
                                else{
                                    this.addOption(select_object);
                                }
                            }
                            let options = Models.get_list_from_selectize(this);
                            if (options.length){
                                this.setValue(options[0].value);
                            }

                        }
                    }

                },
                onChange:function (value) {
                    let sub_type_selectize = Models.get_selectize_instance(".document-sub-type-selectize");
                    if (sub_type_selectize){
                        sub_type_selectize.clearOptions();
                        let document_type = Models.filter_in_array(document_types,{label:value});
                        if (document_type){
                            let document_info = Models.filter_in_array(all_document_types,{
                                label:document_type.value
                            });
                            if (document_info){
                                let options = document_info.options;
                                for(let sub_type of document_type.options){
                                    let sub_type_info = Models.filter_in_array(options,{label:sub_type});
                                    if (sub_type_info){
                                        let select_object = {
                                            label:sub_type_info.name,
                                            value:sub_type_info.label
                                        };
                                        if (Models.logged_user_type($rootScope) !== 'system_designer'){
                                            let type_link = document_info.label+"/"+sub_type_info.label;
                                            if (Models.menu_permission(type_link,$rootScope)){
                                                sub_type_selectize.addOption(select_object);
                                            }
                                        }
                                        else{
                                            sub_type_selectize.addOption(select_object);
                                        }
                                    }
                                }

                                let get_options = Models.get_list_from_selectize(sub_type_selectize);
                                if (get_options){
                                    sub_type_selectize.setValue(get_options[0].value);
                                }
                            }
                        }

                    }

                }
            });
            Models.report_content_copier();
        })


    });
}]);