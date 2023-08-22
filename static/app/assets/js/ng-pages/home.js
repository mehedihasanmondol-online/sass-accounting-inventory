// Home page
app.register.controller("home",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {
    $scope.loading = true;
    $scope.load_status = 0;
    $scope.page_permission = 1;
    $scope.customer_home = 0;
    $scope.distributor_home = 0;
    $scope.admin_home = 0;
    $scope.referrer_home = 0;
    Models.handlebars_resource(function () {
        $scope.$applyAsync(function () {
            Models.get_basic_info($http,$rootScope,function () {

                $scope.dashboard_branch_switch_change = function () {
                    Models.init_requirement();
                    $("#dashbload_branch").change(function () {

                        let other = {
                            data:{
                                type: "software_dashboard_only_logged_branch",
                                value: $("#dashbload_branch").prop("checked") ? 1 : 0,
                            }
                        };

                        Models.request_sender($http,"update",'software_info_update',function (data) {
                            if (data.status){
                                $rootScope.basic_info.software_info.dashboard_only_logged_branch = other.data.value;
                                $route.reload();
                            }
                        },[],other);
                    });
                };

                if (Models.logged_user_type($rootScope) === 'distributor' || Models.logged_user_type($rootScope) === 'sale_representative'){
                    $scope.distributor_home = 1;

                    $scope.dash_board_request_pending = 1;
                    $scope.finish = 0;
                    $scope.assign = 0;

                    $scope.process_data = {};

                    let peity_chart = Models.peity_charts_init();

                    $scope.load_dashboard = function(other_data={},call_back=function () {}){
                        if (Models.logged_user_type($rootScope) === 'distributor'){
                            Object.assign(other_data,{
                                distributor_id:Models.logged_user_id($rootScope)
                            });
                        }

                        if (Models.logged_user_type($rootScope) === 'sale_representative'){
                            Object.assign(other_data,{
                                sale_representative_id:Models.logged_user_id($rootScope)
                            });
                        }

                        Models.request_sender($http,"get","distributor_dashboard_data",function (response) {

                            $scope.loading = false;
                            $scope.dash_board_request_pending = 0;
                            call_back(response);
                            if (response.status){
                                $scope.sale_order_offset = response.sale_order_offset;
                                $scope.sale_order_finish = response.sale_order_finish;
                                
                                $scope.order_item_variation_offset = response.order_item_variation_offset;
                                $scope.order_item_variation_finish = response.order_item_variation_finish;
                                

                                $scope.load_status = 1;

                                response.data.forEach(function (item) {
                                    $scope.process_data[item.name] = {
                                        data:item.data,
                                        total:item.total
                                    };
                                });

                                $timeout(function () {

                                    if (!$scope.assign){
                                        let card_template = $(".info-card").html();
                                        if (card_template !== undefined){
                                            let template_output = Models.compiler(card_template,response.data);
                                            $(".top-cards").html(template_output);
                                            altair_helpers.hierarchical_show();
                                            peity_chart.init();
                                        }
                                        $scope.assign = 1;
                                    }
                                    else{

                                        for (let name in $scope.process_data){
                                            $("#"+name).find(".peity_data").text($scope.process_data[name].data);
                                            $("#"+name).find(".countUpMe").text($scope.process_data[name].total);
                                        }

                                        peity_chart.init();
                                    }



                                });


                                if ($scope.sale_order_finish){
                                    $scope.finish = 1;
                                }
                                else{
                                    $scope.load_dashboard({
                                        sale_order_offset:response.sale_order_offset,
                                        sale_order_finish:response.sale_order_finish,
                                        order_item_variation_offset:response.order_item_variation_offset,
                                        order_item_variation_finish:response.order_item_variation_finish,
                                        
                                        before_data:JSON.stringify(response.data),
                                    });
                                }


                            }
                            else{
                                $scope.load_status = 2;
                            }
                        },[],{
                            data:other_data
                        });
                    };


                    $scope.load_dashboard({},function () {
                        $timeout(function () {
                            $scope.dashboard_branch_switch_change();
                        })
                    });

                }
                else if (Models.logged_user_type($rootScope) === 'referrer'){
                    $scope.referrer_home = 1;
                    $scope.dash_board_request_pending = 1;
                    $scope.finish = 0;
                    $scope.assign = 0;

                    $scope.process_data = {};

                    let peity_chart = Models.peity_charts_init();

                    $scope.load_dashboard = function(other_data={},call_back=function () {}){
                        Models.request_sender($http,"get","referrer_dashboard_data",function (response) {
                            $scope.loading = false;
                            $scope.dash_board_request_pending = 0;
                            call_back(response);
                            
                            if (response.status){
                                $scope.commission_offset = response.commission_offset;
                                $scope.commission_finish = response.commission_finish;

                                $scope.withdrawal_offset = response.withdrawal_offset;
                                $scope.withdrawal_finish = response.withdrawal_finish;


                                $scope.load_status = 1;

                                response.data.forEach(function (item) {
                                    $scope.process_data[item.name] = {
                                        data:item.data,
                                        total:item.total
                                    };
                                });

                                $timeout(function () {

                                    if (!$scope.assign){
                                        let card_template = $(".info-card").html();
                                        if (card_template !== undefined){
                                            let template_output = Models.compiler(card_template,response.data);
                                            $(".top-cards").html(template_output);
                                            altair_helpers.hierarchical_show();
                                            peity_chart.init();
                                        }
                                        $scope.assign = 1;
                                    }
                                    else{

                                        for (let name in $scope.process_data){
                                            $("#"+name).find(".peity_data").text($scope.process_data[name].data);
                                            $("#"+name).find(".countUpMe").text($scope.process_data[name].total);
                                        }

                                        peity_chart.init();
                                    }



                                });
                                if ($scope.commission_finish){
                                    $scope.finish = 1;
                                }
                                else{
                                    $scope.load_dashboard({
                                        commission_offset:response.commission_offset,
                                        commission_finish:response.commission_finish,
                                        withdrawal_offset:response.withdrawal_offset,
                                        withdrawal_finish:response.withdrawal_finish,

                                        before_data:JSON.stringify(response.data),
                                    });
                                }


                            }
                            else{
                                $scope.load_status = 2;
                            }
                        },[],{
                            data:other_data
                        });
                    };


                    $scope.load_dashboard({},function () {
                        $timeout(function () {
                            $scope.dashboard_branch_switch_change();
                        })
                    });

                }

                else{
                    $scope.admin_home = 1;
                    if (!Models.logged_user_id($rootScope)){
                        if (Models.software_setting_by_key("ecommerce",$rootScope)){
                            $location.path("/shopping");
                        }
                        else{
                            window.location = "login";
                        }

                    }
                    else{
                        let page_permission = Models.permission_of_part("dashboard",$rootScope);
                        if (Models.logged_user_type($rootScope) === 'auditor'){
                            page_permission = 1;
                        }
                        if (page_permission){
                            $scope.dash_board_request_pending = 1;
                            $scope.finish = 0;
                            $scope.assign = 0;

                            $scope.process_data = {};

                            let peity_chart = Models.peity_charts_init();

                            $scope.load_dashboard = function(other_data={},call_back=function () {}){
                                Models.request_sender($http,"get","dashboard_data",function (response) {


                                    $scope.loading = false;
                                    $scope.dash_board_request_pending = 0;
                                    call_back(response);
                                    if (response.status){
                                        $scope.sale_purchase_offset = response.sale_purchase_offset;
                                        $scope.cash_flow_offset = response.cash_flow_offset;
                                        $scope.sale_purchase_finish = response.sale_purchase_finish;
                                        $scope.cash_flow_finish = response.cash_flow_finish;

                                        $scope.load_status = 1;

                                        response.data.forEach(function (item) {
                                            $scope.process_data[item.name] = {
                                                data:item.data,
                                                total:item.total
                                            };
                                        });

                                        $timeout(function () {

                                            if (!$scope.assign){
                                                let card_template = $(".info-card").html();
                                                if (card_template !== undefined){
                                                    let template_output = Models.compiler(card_template,response.data);
                                                    $(".top-cards").html(template_output);
                                                    altair_helpers.hierarchical_show();
                                                    peity_chart.init();
                                                }
                                                $scope.assign = 1;
                                            }
                                            else{

                                                for (let name in $scope.process_data){
                                                    $("#"+name).find(".peity_data").text($scope.process_data[name].data);
                                                    $("#"+name).find(".countUpMe").text($scope.process_data[name].total);
                                                }

                                                peity_chart.init();
                                            }



                                        });


                                        if ($scope.sale_purchase_finish && $scope.cash_flow_finish){
                                            $scope.finish = 1;
                                        }
                                        else{
                                            $scope.load_dashboard({
                                                sale_purchase_offset:response.sale_purchase_offset,
                                                cash_flow_offset:response.cash_flow_offset,
                                                sale_purchase_finish:response.sale_purchase_finish,
                                                cash_flow_finish:response.cash_flow_finish,
                                                before_data:JSON.stringify(response.data),
                                            });
                                        }


                                    }
                                    else{
                                        $scope.load_status = 2;
                                    }
                                },[],{
                                    data:other_data
                                });
                            };

                            $scope.load_dashboard({},function () {

                                $timeout(function () {
                                    $scope.dashboard_branch_switch_change();
                                })
                            });

                        }
                        else{
                            $scope.loading = 0;
                            $scope.load_status = 1;
                            $scope.page_permission = 0;

                            if (Models.logged_user_type($rootScope) === 'customer'){
                                if (Models.software_setting_by_key("ecommerce",$rootScope)){
                                    $location.path("/shopping");
                                }
                                else{
                                    $location.path("/invoice/sale")
                                }
                            }
                            else if (Models.logged_user_type($rootScope) === 'vendor'){
                                $location.path("/bill/purchase")
                            }

                        }


                    }
                }


            });
        });
    });



}]);
