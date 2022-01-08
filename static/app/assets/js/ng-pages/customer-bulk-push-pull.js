// customer promotion
app.register.controller("customer_bulk_push_pull",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.page_title = "Promotion";

    $scope.template_types = [];
    $scope.customers = [];
    let ck_instance = {};
    let promotion_ck_instance = null;
    $scope.default_template = {};
    Models.promotion_template_params = function(){
        return [
            {
                label:"Company name",
                value:"{{company_name}}",
            },
            {
                label:"Branch name",
                value:"{{branch_name}}",
            },
            {
                label:"Branch address",
                value:"{{branch_address}}",
            },



        ];
    };


    Models.fancy_tree_resource(function () {
        $scope.$applyAsync(function () {
            Models.get_basic_info($http,$rootScope,function () {
                Models.request_sender($http,"get","customer_bulk_push_pull_template_types",function (response) {
                    $scope.default_template = response.data;
                    for (let index in response.data){
                        $scope.template_types.push(index);
                        ck_instance[index] = null;
                    }
                    Models.request_sender($http,"get","all_customers",function (response) {
                        if (response.status){
                            $scope.customers = response.data;
                            $timeout(function () {
                                let tree = altair_tree.tree_a();
                                let node = tree.getNodeByKey('all');
                                if (node){
                                    node.setSelected(true);
                                }
                            });
                        }
                    });

                    Models.request_sender($http,"get","customer_bulk_message_template",function (response) {
                        $scope.templates = response.data.customer_bulk_message_templates;
                        $scope.switches = response.data.customer_bulk_promotion_switches;
                        let template_params = Models.template_params();

                        $timeout(function () {
                            let editor = Models.ck_editor_init();
                            editor.init({
                                element:'promotion_message_field',
                                onInit:function (instance) {
                                    promotion_ck_instance = instance;
                                },
                                template_params_option:true,
                                template_params:Models.promotion_template_params(),
                            });
                            Models.init_requirement();


                        });

                    });
                });

                $scope.bulk_message_send = function () {
                    let other = {
                        form_name:".fancy-tree-form",
                        data:{
                            title:$("input[name='title']").val(),
                            message:promotion_ck_instance.getData(),
                        },
                        fancy_tree:[
                            {
                                element_name: ".tree-checkbox",
                                selected_name: "customer_ids[]",
                                active_name: "parent"
                            }
                        ]
                    };

                    Models.request_sender($http,"post","send_customer_bulk_message",function (response) {
                        if (response.status){
                            promotion_ck_instance.setData("");
                            $("input[name='title']").val("");
                            Models.init_requirement();
                            Models.server_success_response(response);
                            if ($( '#dt_tableHeeshab' ).dataTable !== undefined){
                                let table = $( '#dt_tableHeeshab' ).dataTable().api();
                                if (table.context.length){
                                    table.draw();
                                }
                            }
                        }
                    },[],other);


                };
            });
        });
    });

}]);
