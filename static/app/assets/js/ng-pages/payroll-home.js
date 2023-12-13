// Home page
app.register.controller("payroll_home",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.payroll_loading = true;
    $scope.payroll_load_status = 0;
    $scope.quick_links = [
        // {
        //     name:"Employees",
        //     link:$routeParams.institute_id !== undefined ? "admins/"+$routeParams.institute_id : "teachers",
        //     class:'md-btn-primary'
        // },
        {
            name:"Leave application",
            link:"payroll/leave_application",
            class:'md-btn-success'
        },


    ];


    Models.handlebars_resource(function () {
        $scope.$applyAsync(function () {
            Models.get_basic_info($http,$rootScope,function () {

                $scope.dashboard_branch_switch_change = function () {
                    Models.init_requirement();
                    $("#payroll_dashboard_branch").change(function () {
                        let other = {
                            data:{
                                type: "software_dashboard_only_logged_branch",
                                value: $("#payroll_dashboard_branch").prop("checked") ? 1 : 0,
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

                if (!Models.logged_user_id($rootScope)){
                    window.location = "login";
                }
                else{
                    let peity_chart = Models.peity_charts_init();
                    // // let chartist = Models.chartist_init();

                    $scope.load_dashboard = function(other_data={},call_back=function () {}){
                        Models.request_sender($http,"get","institute_dashboard_data",function (response) {
                            $scope.payroll_loading = false;
                            if (response.status){
                                $scope.payroll_load_status = 1;
                                $scope.notice = response.data.notice;
                                $scope.pending_application = response.data.pending_application;
                                $timeout(function () {
                                    let chartist_options = {
                                        columns:[

                                        ],
                                        element:".teacher-container #c3_chart_donut",
                                    };

                                    response.data['admin'].forEach(function (item) {
                                        if (item.card_type === 'peity_orders'){
                                            chartist_options.columns.push([item.name, item.current])
                                        }
                                    });

                                    // chartist.init(chartist_options,function (instance) {
                                    //     $timeout(function () {
                                    //         instance.resize();
                                    //     },250);
                                    //
                                    // });


                                    let card_template = $(".info-card").html();

                                    if (card_template !== undefined){
                                        let template_output = Models.compiler(card_template,response.data.uncategorized_card);
                                        $(".uncategorized-card-container .payroll-top-cards").html(template_output);

                                    }


                                    if (card_template !== undefined){
                                        let template_output = Models.compiler(card_template,response.data.admin);
                                        $(".uncategorized-card-container .payroll-top-cards").append(template_output);


                                    }


                                    // altair_helpers.hierarchical_show();
                                    peity_chart.init();



                                })

                            }
                            else{
                                $scope.payroll_load_status = 2;
                            }

                            call_back();
                        },[],{
                            data:other_data
                        });
                    };

                    $scope.load_dashboard({
                        institute_id:$routeParams.institute_id || ''
                    },function () {
                        $timeout(function () {
                            $scope.dashboard_branch_switch_change();
                        })

                    });




                }
            });
        });
    });



}]);
