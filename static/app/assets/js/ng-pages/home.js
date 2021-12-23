// Home page
app.register.controller("home",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {
    $scope.loading = true;
    $scope.load_status = 0;
    $scope.page_permission = 1;
    $scope.customer_home = 0;
    Models.handlebars_resource(function () {
        $scope.$applyAsync(function () {
            Models.get_basic_info($http,$rootScope,function () {
                if (!Models.logged_user_id($rootScope)){
                    window.location = "login";
                }
                else{
                    let page_permission = Models.permission_of_part("dashboard",$rootScope);
                    if (page_permission){
                        Models.request_sender($http,"get","dashboard_data",function (respopnse) {
                            $scope.loading = false;
                            if (respopnse.status){
                                $scope.load_status = 1;
                                $timeout(function () {

                                    let peity_chart = Models.peity_charts_init();
                                    let card_template = $(".info-card").html();

                                    if (card_template !== undefined){
                                        let template_output = Models.compiler(card_template,respopnse.data);
                                        $(".top-cards").html(template_output);
                                        altair_helpers.hierarchical_show();
                                        peity_chart.init();
                                    }


                                });

                            }
                            else{
                                $scope.load_status = 2;
                            }
                        });

                        let card_load_interval = setInterval(function () {
                            Models.request_sender($http,"get","dashboard_data",function (respopnse) {
                                if (respopnse.status){
                                    $timeout(function () {
                                        let peity_chart = Models.peity_charts_init();
                                        let card_template = $(".info-card").html();

                                        if (card_template !== undefined){
                                            let template_output = Models.compiler(card_template,respopnse.data);
                                            $(".top-cards").html(template_output);
                                            altair_helpers.hierarchical_show();
                                            peity_chart.init();
                                        }


                                    });

                                }
                            });
                        },10000);

                        Models.intervals.push({
                            key:"dashboard_cards",
                            id:card_load_interval
                        });



                    }
                    else{
                        $scope.loading = 0;
                        $scope.load_status = 1;
                        $scope.page_permission = 0;

                        if (Models.logged_user_type($rootScope) === 'customer'){
                            $scope.customer_home = 1;

                        }
                    }


                }
            });
        });
    });



}]);
