// edit courier pricing rule
app.register.controller("edit_courier_pricing_rule",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.total_rule_item = 0;
    Models.handlebars_resource(function () {
        $scope.$applyAsync(function () {
            Models.get_basic_info($http,$rootScope,function () {
                Models.request_sender($http,"get","courier_pricing_rule_info",function (data) {
                    $scope.rule = data;
                    $timeout(function () {
                        Models.init_requirement();
                        let wraper = $("[data-dynamic-fields]");
                        let template = $("#field_template_modal").html() || '';
                        let i = 0;
                        for (let item of $scope.rule.rule_items){
                            let output = Models.compiler(template,{
                                index:i,
                                unit:item.unit,
                                rate:item.rate,
                                delete_button:$scope.rule.rule_items.length - 1 !== i,
                            });
                            wraper.append(output);
                            i++;
                        }
                        wraper.attr('dynamic-fields-counter',i);

                        altair_forms.dynamic_fields($(".rule-items"),null,$scope.rule.rule_items.length,function (element) {
                            altair_uikit.reinitialize_grid_margin();
                            Models.init_requirement();
                        });
                    });
                    // console.log(data);
                },["'"+$routeParams.id+"'"]);

                $scope.submit = function () {
                    let others = {
                        form_name:".edit-courier-pricing-rule",
                        data: {
                            id:$routeParams.id,
                            edit:1,
                        }
                    };

                    Models.request_sender($http,"update","edit_courier_pricing_rule",function (data) {
                        if (data.status){
                            Models.add_action(data,$location,"/courier-pricing-rules");
                        }
                    },[],others);
                };
            })
        });
    });

}]);
