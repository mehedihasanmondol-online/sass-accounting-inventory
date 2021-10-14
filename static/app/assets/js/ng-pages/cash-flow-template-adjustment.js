// which accounts is accounts_receivable,accounts_payable,cost of goods sold,operating expenses etc
app.register.controller("accounts_report_template",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.template = "cash_flow";
    Models.script_load("static/app/assets/js/ng-functions/account_report.js",function () {
        $scope.$applyAsync(function () {
            Models.get_basic_info($http,$rootScope,function () {
                $scope.business_type_id = Models.software_setting_by_key("business_type_id",$rootScope);

                // get settings model
                Models.request_sender($http,"get","get_accounts_report_template",function (response) {
                    if (response.status){
                        $scope.mask_list = response.data;
                    }
                    Models.request_sender($http,"get",'get_accounts_report_template_mask_list',function (response) {
                        Models.request_sender($http,"get",'settings_business_category',function (business_type_response) {
                            $timeout(function () {
                                if (response.status){
                                    for (let item of response.data){
                                        $("[data-element-id='"+item.mask+"']").find("select.account-head-selectize").attr("data-default-value",item.accounts_ids);
                                    }
                                }

                                $("select.account-head-selectize").each(function () {
                                    $(this).data('selected_items',[]);
                                });

                                Models.accounts_selectize($http,$scope.business_type_id,{
                                    secondary_accounts:business_type_response.secondary_accounts,
                                    multiple:true,
                                    // onItemAdd:function (value,instance) {
                                    //     $(instance.$input).data("selected_items").push(value);
                                    //     console.log($(instance.$input).data("selected_items"));
                                    // },
                                    // onItemRemove:function (value,instance) {
                                    //     let selected_items = $(instance.$input).data("selected_items");
                                    //     let index = selected_items.indexOf(value);
                                    //     if (index > -1) {
                                    //         selected_items.splice(index, 1);
                                    //     }
                                    //     console.log($(instance.$input).data("selected_items"));
                                    //
                                    // },

                                    // onItemAdd:function (value,instance,accounts_heads) {
                                    //     let current_id = $(instance.$input).attr("id");
                                    //     $("select.account-head-selectize").each(function () {
                                    //         if ($(this).attr("id") !== current_id){
                                    //             let line_instance = Models.get_selectize_instance(this);
                                    //             if (line_instance){
                                    //                 line_instance.addItem(value);
                                    //             }
                                    //         }
                                    //     });
                                    // },
                                    //
                                });
                            });
                        },[$scope.business_type_id]);
                    },["'"+$scope.template+"'"]);




                },["'"+$scope.template+"'"]);
                $timeout(function () {
                    Models.init_requirement();
                });

                $scope.submit = function () {
                    let other_data = {
                        form_name:".document-element-form"
                    };

                    Models.request_sender($http,'update',"save_accounts_report_template",function (data) {
                        // console.log(data);
                        if (data.status){
                            let url = "/cash-flow-report";
                            // Models.add_action(data,$location,url);
                        }

                    },["'"+$scope.template+"'"],other_data);
                };
            });
        });
    });



}]);
