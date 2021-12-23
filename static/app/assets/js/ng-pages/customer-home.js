// Home page
app.register.controller("customer_home",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {
    $rootScope.document_switch = true;
    Models.script_load("static/app/assets/js/pages/page_chat.js",function () {
        $scope.$applyAsync(function () {
            Models.get_basic_info($http,$rootScope,function () {

                altair_md.card_single();
                altair_md.list_outside(function () {

                });
                altair_secondary_sidebar.init();
                $sidebar_secondary_toggle.attr("sidebar-active",true);

            });
        });
    });




}]);
