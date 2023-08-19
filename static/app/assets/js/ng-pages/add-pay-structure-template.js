// add item_set
app.register.controller("add_pay_structure_template",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {

    $scope.name = "";
    Models.get_basic_info($http,$rootScope,function () {
        Models.multiple_script_loader([
            "static/app/assets/js/ng-functions/document.js",
        ],function () {
            Models.item_resource(function () {
                Models.handlebars_resource(function () {
                    $scope.$applyAsync(function () {
                        $timeout(function () {
                            let options = {
                                type: "designation",
                                class_name: ".designation-chooser",
                            };
                            Models.tag_chooser($http, $scope, function (element) {
                            }, options);

                            Models.init_requirement();
                            altair_forms.dynamic_fields(null,null,null,function (element,brand_new) {
                                Models.custom_selectize(".cost-type-selectize",{
                                    options:[
                                        {
                                            label:"Basic",
                                            value:"basic",
                                        },
                                        {
                                            label:"Gross",
                                            value:"gross",
                                        },
                                        {
                                            label:"Standard",
                                            value:"manual",
                                        },

                                    ],
                                    onInitialize:function () {
                                        this.setValue('manual')
                                    },
                                    onChange:function (value) {
                                        $(this.$input).closest(".uk-grid").find(".discount-type").addClass("uk-hidden");
                                        if (value !== 'manual'){
                                            $(this.$input).closest(".uk-grid").find(".discount-type").removeClass("uk-hidden");

                                        }

                                    }
                                });
                                altair_uikit.reinitialize_grid_margin();
                                Models.init_requirement();

                            });

                            setTimeout(function() {
                                // reinitialize uikit margin
                                altair_uikit.reinitialize_grid_margin();
                            },290);

                        });


                    });
                })
            });
        });



    });

    $scope.submit = function () {
        let other = {
            form_name:".add-item-set"
        };
        Models.request_sender($http,"post","add_pay_structure_template",function (data) {
            if (data.status){
                let url = "/pay-structure-templates";
                Models.add_action(data,$location,url);

            }
            // console.log(data);
        },[],other,$scope);
    };
}]);