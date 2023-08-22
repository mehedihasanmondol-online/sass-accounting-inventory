// Home page
app.register.controller("payroll_home",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.loading = true;
    $scope.load_status = 0;
    $scope.page_permission = 1;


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
                if (!Models.logged_user_id($rootScope)){
                    window.location = "login";
                }
                else{
                    let peity_chart = Models.peity_charts_init();
                    // let chartist = Models.chartist_init();

                    $scope.load_dashboard = function(other_data={},call_back=function () {}){
                        Models.request_sender($http,"get","institute_dashboard_data",function (response) {
                            $scope.loading = false;
                            if (response.status){
                                $scope.load_status = 1;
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
                                        let template_output = Models.compiler(card_template,response.data.admin);
                                        $(".teacher-container .payroll-top-cards").html(template_output);


                                    }


                                    if (card_template !== undefined){
                                        let template_output = Models.compiler(card_template,response.data.uncategorized_card);
                                        $(".uncategorized-card-container .payroll-top-cards").html(template_output);

                                    }


                                    // altair_helpers.hierarchical_show();
                                    peity_chart.init();



                                })

                            }
                            else{
                                $scope.load_status = 2;
                            }
                        },[],{
                            data:other_data
                        });
                    };

                    $scope.load_dashboard({
                        institute_id:$routeParams.institute_id || 0
                    });




                }
            });
        });
    });



}]);
