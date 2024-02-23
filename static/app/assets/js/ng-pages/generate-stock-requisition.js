// stock report
app.register.controller("generate_stock_requisition",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Generate stock requisition";
    let visible_columns = [];

    let loaded = 0;

    $scope.default_sort = function () {
        $scope.stock_sort_deactivate = 1;
        $scope.stock_sort_asc = 0;
        $scope.stock_sort_desc = 0;
        
        $scope.rate_sort_deactivate = 1;
        $scope.rate_sort_asc = 0;
        $scope.rate_sort_desc = 0;
        
        
        
        
    };

    $scope.default_sort();

    $scope.stock_sort_order = null;
    $scope.rate_sort_order = null;

    if ($routeParams.stock_sort !== undefined && $routeParams.stock_sort_order !== 'none' ){
        $scope.default_sort();

        $scope.stock_sort_asc = 1;
        $scope.stock_sort_deactivate = 0;
        $scope.stock_sort_order = 'asc';

    }

    if ($routeParams.stock_sort_order === 'asc' ){
        $scope.default_sort();
        $scope.stock_sort_asc = 1;
        $scope.stock_sort_deactivate = 0;
        $scope.stock_sort_order = 'asc';
    }
    else if ($routeParams.stock_sort_order === 'desc' ){
        $scope.default_sort();
        $scope.stock_sort_desc = 1;
        $scope.stock_sort_deactivate = 0;
        $scope.stock_sort_order = 'desc';
    }
    
    
    
    if ($routeParams.rate_sort_order === 'asc' ){
        $scope.default_sort();
        $scope.rate_sort_asc = 1;
        $scope.rate_sort_deactivate = 0;
        $scope.rate_sort_order = 'asc';
    }
    else if ($routeParams.rate_sort_order === 'desc' ){
        $scope.default_sort();
        $scope.rate_sort_desc = 1;
        $scope.rate_sort_deactivate = 0;
        $scope.rate_sort_order = 'desc';
    }
    






    Models.handlebars_resource(function () {
        Models.item_resource(function () {
            $scope.$applyAsync(function () {
                Models.get_basic_info($http,$rootScope,function () {
                    $scope.item_additional_fields = Models.software_setting_by_key('item_additional_fields',$rootScope);
                    $scope.manufacture_switch = Models.is_manufacture_switch_on($rootScope);

                    $scope.calculation = function(){
                        $scope.total_stock_value = 0;
                        $("[name='checked_id[]']").each(function () {
                            if ($(this).prop("checked")){
                                let quantity = Number($(this).closest("tr").find("[name='quantity[]']").val());
                                let rate = Number($(this).closest("tr").find("[name='purchase_price[]']").val());
                                $scope.$applyAsync(function () {
                                    $scope.total_stock_value += quantity * rate;
                                });


                            }
                        });
                    };


                    $scope.update_report = function(){
                        $scope.report_switch = 0;
                        let other = {
                            form_name:".report-form",
                            data:{

                            }
                        };

                        if ($scope.stock_sort_order){
                            other.data.stock_sort_order = $scope.stock_sort_order;
                        }
                        if ($scope.rate_sort_order){
                            other.data.rate_sort_order = $scope.rate_sort_order;
                        }
                        
                        Models.request_sender($http,"get","item_for_requisition",function (response) {
                            // console.log(response);
                            if (response.status){
                                $scope.rows = response.data;
                                $scope.report_info = response.report_info;
                                $scope.total_stock_value = response.total_stock_value;
                                $scope.print_time = response.print_time;


                            }
                            $scope.report_switch = 1;
                            $timeout(function () {
                                Models.custom_selectize(".unit-selectize");
                                $("[name='quantity[]']").keyup(function () {
                                    $scope.calculation();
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
                                        $scope.calculation();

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
                        Models.request_sender($http,"get","stock_report",function (response) {
                            if (response.status){
                                Models.file_downloader($http,response,function () {

                                });
                            }
                        },[true],other);

                    };
                    $scope.generate = function(){
                        let other = {
                            form_name:".report-form",
                            form_data_objects:[
                                new FormData($(".salary-generate-form")[0])
                            ]
                        };
                        Models.request_sender($http,"post","stock_requisition_generate",function (response) {
                            if (response.status){
                                Models.add_action(response);
                                $scope.update_report();
                            }
                        },[true],other);

                    };

                    $scope.date_shortcut_selectize_init = function(response,call_back){
                        if ($("input[name='start_date']").length){
                            Models.date_shortcut_of_report(function () {
                                call_back();
                            },{
                                start_date:response.data.start_date,
                                end_date:response.data.end_date,
                                // default_value:'This month'
                            });
                        }
                        else{
                            call_back();
                        }
                    };


                    $timeout(function () {
                        Models.request_sender($http,"get","stock_expire_dates",function (response) {

                            if (response.status) {
                                $scope.date_range_start_date = response.data.start_date;
                                $scope.date_range_end_date = response.data.end_date;
                            }

                            $scope.date_shortcut_selectize_init(response,function () {
                                Models.custom_selectize(".amount-type-selectize",{
                                    options:[
                                        {
                                            label:"Without zero",
                                            value:'without_zero',
                                        },
                                        {
                                            label:"Only zero",
                                            value:'zero',
                                        },
                                        {
                                            label:"All",
                                            value:'all',
                                        },

                                    ],
                                    onInitialize:function () {
                                        this.setValue('all');
                                    },
                                });



                                Models.branch_finder($http,$rootScope,{
                                    element:".to-report-branch-selectize",
                                    onInitialize:function (instance) {
                                        instance.removeOption(Models.logged_branch_id($rootScope));

                                    }
                                });

                                Models.branch_finder($http,$rootScope,{
                                    element:".report-branch-selectize",
                                    onInitialize:function (instance) {
                                        instance.setValue(Models.logged_branch_id($rootScope));
                                        $scope.update_report();
                                    }
                                });




                                let options = {
                                    type:"item_brand",
                                    editable:false,
                                    class_name:".brand-chooser"
                                };
                                Models.tag_chooser($http,$scope,function (element) {

                                },options);
                                options = {
                                    type:"item_group",
                                    editable:false,
                                    class_name:".group-chooser"
                                };
                                Models.tag_chooser($http,$scope,function (element) {

                                },options);

                                options = {
                                    type:"item_category",
                                    editable:false,
                                    class_name:".category-chooser"
                                };
                                Models.tag_chooser($http,$scope,function (element) {

                                },options);

                                options = {
                                    type:"item_size",
                                    class_name:".size-chooser"
                                };
                                Models.tag_chooser($http,$scope,function (element) {

                                },options);
                                options = {
                                    type:"item_inventory_type",
                                    class_name:".inventory-type-chooser"
                                };
                                Models.tag_chooser($http,$scope,function (element) {

                                },options);
                                Models.item_finder($http,$rootScope,{
                                    key_name:"only_item",
                                });
                                altair_uikit.reinitialize_grid_margin();
                                Models.report_content_copier();


                                Models.init_requirement();
                            });



                        });



                    });











                });
            });
        });
    });


}]);