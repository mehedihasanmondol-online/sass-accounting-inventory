// add slider
app.register.controller("add_footer_section",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {

    Models.script_load("static/app/assets/js/ng-functions/footer-section.js",function () {
        Models.handlebars_resource(function () {
            $scope.$applyAsync(function () {

                $timeout(function () {
                    Models.init_requirement();


                    altair_forms.dynamic_fields(false,false,false,function () {
                        Models.dynamic_page_selectize($http,$rootScope);
                        Models.footer_section_type_selectize($http,$rootScope);
                        Models.init_requirement();
                        altair_uikit.reinitialize_grid_margin();

                    });
                });
                $scope.submit = function () {
                    let other_data = {
                        form_name:".add-footer-section",
                    };
                    Models.request_sender($http,'post',"add_footer_section",function (data) {
                        // console.log(data);
                        if (data.status){
                            let url = "/footer-sections";
                            Models.add_action(data,$location,url);
                        }

                    },[],other_data)
                };
            });
        });
    });



}]);
