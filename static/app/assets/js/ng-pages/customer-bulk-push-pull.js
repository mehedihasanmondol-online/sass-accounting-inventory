// customer promotion
app.register.controller("customer_bulk_push_pull",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.page_title = "Customer push pull message";

    $scope.template_types = [];
    let ck_instance = {};
    $scope.default_template = {};
    Models.get_basic_info($http,$rootScope,function () {
        Models.request_sender($http,"get","customer_bulk_push_pull_template_types",function (response) {
            $scope.default_template = response.data;
            for (let index in response.data){
                $scope.template_types.push(index);
                ck_instance[index] = null;
            }

            Models.request_sender($http,"get","customer_bulk_message_template",function (response) {
                $scope.templates = response.data.customer_bulk_message_templates;
                let template_params = Models.template_params();

                $timeout(function () {
                    let editor = Models.ck_editor_init();
                    $("#template_tab_handler").on("change.uk.tab",function (event,active) {
                        let sub_tab_name = active.find("a").text();

                        if (!ck_instance[sub_tab_name]){
                            editor.init({
                                element:sub_tab_name,
                                onInit:function (instance) {
                                    instance.setData($scope.templates[sub_tab_name]);
                                    ck_instance[sub_tab_name] = instance;
                                },
                                template_params_option:true,
                                template_params:template_params,
                            });
                        }


                    });
                    $timeout(function () {
                        $("#template_tab_handler").find("li.uk-active").click();
                    });





                    Models.init_requirement();

                });

            });
        });



        $scope.submit = function ($event) {

            let form = $($event.target).closest("form");
            let template_type = form.attr("data-type");

            let other_data = {
                form_name:form,
                data:{
                    value:ck_instance[template_type].getData(),
                    template_type
                }
            };

            Models.request_sender($http,'update',"customer_bulk_message_template_update",function (data) {
                if (data.status){
                    Models.notify("Updated");
                }
                else{
                    Models.notify("Update failed");
                }

            },[],other_data);
        };
        $scope.reset = function ($event) {
            let form = $($event.target).closest("form");
            let template_type = form.attr("data-type");
            ck_instance[template_type].setData($scope.default_template[template_type]);
        }
    });
}]);
