// edit slider
app.register.controller("edit_footer_section",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {

    $scope.total_item = 0;
    Models.script_load("static/app/assets/js/ng-functions/footer-section.js",function () {
        Models.handlebars_resource(function () {
            $scope.$applyAsync(function () {
                Models.get_basic_info($http,$rootScope,function () {
                    Models.request_sender($http,"get","footer_section_info",function (data) {
                        $scope.item = data;
                        $timeout(function () {
                            Models.init_requirement();

                            let wraper = $("[data-dynamic-fields]");
                            let template = $("#field_template_modal").html() || '';
                            let i = 0;
                            for (let item of $scope.item.items){
                                let output = Models.compiler(template,{
                                    index:i,
                                    caption:item.caption,
                                    link:item.link,
                                    type:item.type,
                                    delete_button:$scope.item.items.length - 1 !== i,
                                });
                                wraper.append(output);
                                i++;
                            }
                            wraper.attr('dynamic-fields-counter',i);

                            altair_forms.dynamic_fields($(".footer-section-items"),null,$scope.item.items.length,function () {
                                Models.dynamic_page_selectize($http,$rootScope);
                                Models.footer_section_type_selectize($http,$rootScope);

                                Models.init_requirement();
                                altair_uikit.reinitialize_grid_margin();
                            });

                        });
                        // console.log(data);
                    },["'"+$routeParams.id+"'"]);


                    $scope.deleter = function(footer_section_id = null,call_back = function () {}){

                    };

                    $scope.submit = function () {
                        let others = {
                            form_name:".edit-footer-section",
                            data: {
                                id:$routeParams.id,
                                edit:1,
                            }
                        };

                        Models.request_sender($http,"update","edit_footer_section",function (data) {
                            if (data.status){
                                let url = "/footer-sections";
                                Models.add_action(data,$location,url);
                            }
                            // console.log(data);
                        },[],others);
                    };
                })
            });
        });
    });


}]);
