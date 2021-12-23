// which accounts is accounts_receivable,accounts_payable,cost of goods sold,operating expenses etc
app.register.controller("voucher_accounts_mask",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.template = "voucher_accounts";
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


                                Models.request_sender($http,"get","accounts_types_data",function (accounts_response) {

                                    Models.request_sender($http,"get",'get_accounts_report_template_mask_list',function (user_mask_response) {

                                        Models.request_sender($http,"get",'get_accounts_report_template_mask_list',function (other_mask_response) {
                                            ///user accounts selectize
                                            Models.accounts_selectize({
                                                data:[],
                                                secondary_accounts:[],
                                                multiple:true,
                                                element:".user-account-head-selectize"
                                            });
                                            Models.accounts_selectize({
                                                data:[],
                                                secondary_accounts:[],
                                                multiple:true,
                                                element:".other-account-head-selectize"
                                            });


                                            Models.accounts_selectize({
                                                data:accounts_response.data,
                                                secondary_accounts:business_type_response.secondary_accounts,
                                                multiple:true,
                                                onChange:function (values,instance) {

                                                    let mask = $(instance.$input).attr("id");
                                                    let user_selectize = Models.get_selectize_instance($("select.user-account-head-selectize#"+mask));
                                                    let other_selectize = Models.get_selectize_instance($("select.other-account-head-selectize#"+mask));

                                                    if (user_selectize){
                                                        user_selectize.clearOptions();
                                                        other_selectize.clearOptions();
                                                        let options = [];
                                                        for (let id of values) {
                                                            let filter = Models.filter_in_array(business_type_response.secondary_accounts,{
                                                                id:id
                                                            });
                                                            options.push(filter);
                                                        }

                                                        user_selectize.custom_options.addOptions(options,options,user_selectize,'secondary_account');
                                                        other_selectize.custom_options.addOptions(options,options,other_selectize,'secondary_account');

                                                        let current_mask_info = Models.filter_in_array(user_mask_response.data,{
                                                            mask:mask
                                                        });

                                                        if (current_mask_info){
                                                            let selected_ids = current_mask_info.accounts_ids.split(",");
                                                            for(let id of selected_ids){
                                                                user_selectize.addItem(id);
                                                            }
                                                        }

                                                        current_mask_info = Models.filter_in_array(other_mask_response.data,{
                                                            mask:mask
                                                        });

                                                        if (current_mask_info){
                                                            let selected_ids = current_mask_info.accounts_ids.split(",");
                                                            for(let id of selected_ids){
                                                                other_selectize.addItem(id);
                                                            }
                                                        }


                                                    }




                                                }
                                            });
                                        },["'voucher_other_accounts'"]);



                                    },["'voucher_user_accounts'"]);




                                },[$scope.business_type_id]);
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
                            Models.notify("Changed has been saved");
                        }

                    },["'"+$scope.template+"'"],other_data);
                };

                $scope.user_accounts_submit = function () {
                    let other_data = {
                        form_name:".voucher-document-element-form"
                    };

                    Models.request_sender($http,'update',"save_accounts_report_template",function (data) {
                        // console.log(data);
                        if (data.status){
                            Models.notify("Changed has been saved");
                        }

                    },["'voucher_user_accounts'"],other_data);
                };

                $scope.other_accounts_submit = function () {
                    let other_data = {
                        form_name:".voucher-other-document-element-form"
                    };

                    Models.request_sender($http,'update',"save_accounts_report_template",function (data) {
                        // console.log(data);
                        if (data.status){
                            Models.notify("Changed has been saved");
                        }

                    },["'voucher_other_accounts'"],other_data);
                };


            });
        });
    });



}]);
