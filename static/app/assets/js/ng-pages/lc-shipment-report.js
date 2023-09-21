// purchase tracking report
app.register.controller("lc_shipment_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "LC report";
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
                        
                        Models.request_sender($http,"get","lc_shipment_report",function (response) {
                            $scope.report_switch = 1;
                            // console.log(response);


                            $timeout(function () {
                                if (response.status){
                                    $scope.report_info = response.report_info;
                                    $scope.bill_total = response.bill_total;
                                    $scope.print_time = response.print_time;
                                    Models.load_data_by_scroll(response.data,$rootScope,function () {

                                    },{
                                        purchase_tracking_report:Models.software_setting_by_key("purchase_tracking_report",$rootScope)
                                    });
                                }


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
                        Models.request_sender($http,"get","lc_shipment_report",function (response) {
                            if (response.status){
                                Models.file_downloader($http,response,function () {

                                });
                            }
                        },[true],other);

                    };



                    $timeout(function () {

                        Models.request_sender($http,"get","lc_shipment_dates",function (response) {
                            if (response.status) {
                                $scope.date_range_start_date = response.data.start_date;
                                $scope.date_range_end_date = response.data.end_date;
                            }

                            Models.custom_selectize(".status-selectize",{
                                options:[
                                    {
                                        label:"Draft",
                                        value:'Draft',
                                    },
                                    {
                                        label:"Running",
                                        value:'Running',
                                    },

                                    {
                                        label:"Completed",
                                        value:'Completed',
                                    },
                                    {
                                        label:"Canceled",
                                        value:'Canceled',
                                    },
                                    {
                                        label:"Important",
                                        value:'Important',
                                    },
                                    {
                                        label:"Emergency",
                                        value:'Emergency',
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

                            Models.date_type_selectize();

                            Models.date_shortcut_of_report(function () {
                                let options = {
                                    type:"item_group",
                                    class_name:".group-chooser",
                                    editable:false,
                                };
                                Models.tag_chooser($http,$scope,function (element) {

                                },options);

                                options = {
                                    type:"item_category",
                                    class_name:".category-chooser",
                                    editable:false,
                                };
                                Models.tag_chooser($http,$scope,function (element) {

                                },options);


                                options = {
                                    type:"item_size",
                                    class_name:".size-chooser",
                                    editable:false,
                                };
                                Models.tag_chooser($http,$scope,function (element) {

                                },options);
                                options = {
                                    type:"item_inventory_type",
                                    class_name:".inventory-type-chooser",
                                    editable:false,
                                };
                                Models.tag_chooser($http,$scope,function (element) {

                                },options);

                                options = {
                                    type:"item_brand",
                                    editable:false,
                                    class_name:".brand-chooser"
                                };
                                Models.tag_chooser($http,$scope,function (element) {

                                },options);

                                Models.branch_finder($http,$rootScope,{
                                    element:".report-branch-selectize",
                                    onInitialize:function (instance) {
                                        instance.addOption({
                                            label:"All branch",
                                            name:"All branch",
                                            address:"",
                                            value:"all",
                                        });

                                        instance.setValue(Models.logged_branch_id($rootScope));
                                        $scope.update_report();
                                    }
                                });
                                Models.customer_vendor_finder($http,$rootScope,{
                                    key_name:'supplier',
                                    user_type:'vendor',
                                    element:".user-selector",
                                },$scope);
                                Models.customer_vendor_finder($http,$rootScope,{
                                    key_name:'customer',
                                    user_type:'customer',
                                    element:".customer-user-selector",
                                },$scope);


                                Models.item_finder($http,$rootScope,{
                                    key_name:"only_item",
                                });



                            },{
                                start_date:response.data.start_date,
                                end_date:response.data.end_date,
                                default_value:'Today'
                            });



                            $timeout(function () {
                                Models.init_requirement();
                                altair_uikit.reinitialize_grid_margin();
                            });


                        });

                    });


                    Models.report_content_copier();


                    Models.init_requirement();

                });
            });
        });
    });


}]);