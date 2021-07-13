// undelivered report
app.register.controller("undelivered_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Undelivered report";
    let visible_columns = [];

    let loaded = 0;

    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(){
            $scope.report_switch = 0;
            $scope.total = 0;
            $scope.total_data = {};
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","undelivered_report",function (response) {
                // console.log(response);
                $scope.report_switch = 1;
                $timeout(function () {
                    $scope.total = response.total;
                    $scope.start_date = response.start_date;
                    $scope.end_date = response.end_date;
                    $scope.report_info = response.report_info;
                    $scope.print_time = response.print_time;
                    $scope.total_data_action = response.total_data_action;
                    $scope.total_data = response.total_data;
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
                form_name:".report-form"
            };
            Models.request_sender($http,"get","undelivered_report",function (response) {
                if (response.status){
                    Models.file_downloader($http,response,function () {

                    })
                }
            },[true],other);

        };
        Models.init_requirement();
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
            $scope.update_report();
        });
        let key_name = "customer_sales_person";
        let ware_house_types = null;
        let user_type = "customer";
        $scope.http = $http;
        let customer_finder = Models.customer_vendor_finder($http,$rootScope,{
            key_name:key_name,
            user_type:user_type,
            ware_house_types:ware_house_types,
            create:false,
            // initial_load:false,
        },$scope);

        Models.custom_selectize(".sales-person-selectize",{
            onInitialize:function () {
                let that = this;
                Models.get_save_admins($rootScope,function (data) {
                    let items = data;
                    for (let item_info of items){
                        item_info.label = item_info.name;
                        item_info.value = item_info.user_id;
                        that.addOption(item_info);
                    }
                    if (!items.length){

                        Models.request_sender($http,"get","estimate_admins",function (data) {
                            // console.log(data);
                            if (data.find_data !== undefined){
                                let items = data.find_data;

                                for (let item_info of items){
                                    $rootScope.save_admins.push(item_info);
                                    item_info.label = item_info.name;
                                    item_info.value = item_info.user_id;
                                    that.addOption(item_info);
                                }

                            }

                        },["''"]);
                    }
                });
            },
            onType:function (value) {
                let that = this;
                if (!that.currentResults.total){
                    Models.request_sender($http,"get","estimate_admins",function (data) {
                        // console.log(data);
                        if (data.find_data !== undefined){
                            let items = data.find_data;

                            for (let item_info of items){
                                $rootScope.save_admins.push(item_info);
                                item_info.label = item_info.name;
                                item_info.value = item_info.item_id;
                                that.addOption(item_info);
                            }
                            that.refreshOptions();


                        }

                    },["'"+value+"'"]);
                }

            },
            render: {
                option: function(data, escape) {
                    return  '<div class="option">' +
                        '' + escape(data.name) +
                        '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                        '</div>';
                },
                item: function(data, escape) {
                    return '<div class="item">' +
                        '' + escape(data.name) +
                        '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                        '</div>';
                }
            },
            onChange:function (value) {
                // if (customer_finder.instance){
                //     customer_finder.instance.clearOptions();
                //     if(value !== ""){
                //         customer_finder.key_name = "customer_sales_person_"+value;
                //         customer_finder.initial_load = true;
                //         customer_finder.sales_person = value;
                //         customer_finder.key_assign(customer_finder.key_name);
                //         customer_finder.instance.trigger("initialize");
                //
                //     }
                // }
                Models.selectize_height_reinitialized(this);
            }
        });

        Models.item_finder($http,$rootScope,{
            key_name:"only_item",
        });
        Models.custom_selectize(".status-type-selectize",{
            options:[
                {
                    label:"All Pending",
                    value:"all",
                },
                {
                    label:"Absolutely undelivered",
                    value:"undelivered",
                },
                {
                    label:"Partial undelivered",
                    value:"partial_delivered",
                },
            ],
            onInitialize:function () {
                this.setValue("all");
            }
        });

        Models.report_content_copier();
        Models.date_type_selectize();


    });
}]);