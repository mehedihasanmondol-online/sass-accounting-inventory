// customer promotion
app.register.controller("customer_bulk_push_pull",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.page_title = "Customer push pull message";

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
                label:"Company logo",
                value:"{{company_logo}}",
            },
            {
                label:"Branch name",
                value:"{{branch_name}}",
            },
            {
                label:"User name",
                value:"{{user_name}}",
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
                            $("#tabs_1").on("change.uk.tab",function (event,active) {
                                let tab_name = active.find("a").text();
                                if (tab_name.toLowerCase() === 'settings'){
                                    $timeout(function () {
                                        $("#template_tab_handler").find("li.uk-active:visible").click();
                                    });
                                }
                            });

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

                            Models.init_requirement();

                            $(".switches input[type='checkbox']").change(function (e) {
                                let status = $(this).prop('checked');
                                let template_type = $(this).attr("id");

                                let other_data = {
                                    data:{
                                        value:status ? 1 : 0,
                                        template_type
                                    }
                                };

                                Models.request_sender($http,'update',"customer_bulk_promotion_switches_update",function (data) {
                                    if (data.status){
                                        Models.notify("Updated");
                                    }
                                    else{
                                        Models.notify("Update failed");
                                    }

                                },[],other_data);
                            });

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
                };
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
