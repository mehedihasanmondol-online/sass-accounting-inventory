// which accounts is accounts_receivable,accounts_payable,cost of goods sold,operating expenses etc
app.register.controller("accounts_mask",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.business_type_id = $routeParams.business_type_id;
    Models.get_basic_info($http,$rootScope,function () {

        // get settings model
        Models.request_sender($http,"get","get_accounts_mask_types",function (response) {
            if (response.status){
                $scope.mask_list = response.data;
            }
            Models.request_sender($http,"get",'get_accounts_mask_list',function (response) {
                Models.request_sender($http,"get",'settings_business_category',function (business_type_response) {
                    $timeout(function () {
                        if (response.status){
                            for (let item of response.data){
                                $("[data-element-id='"+item.mask+"']").find("select.account-head-selectize").attr("data-default-value",item.accounts_id);
                            }
                        }

                        Models.request_sender($http,"get","accounts_types_data",function (accounts_response) {
                            Models.custom_selectize(".account-head-selectize",{
                                optgroupField:"grand_parent_name",
                                searchField:["label","grand_parent_name"],
                                options:[

                                ],
                                onInitialize:function () {
                                    let that = this;
                                    let default_account_id = $(that.$input).attr("data-default-value");
                                    let accounts_selection_type = $(that.$input).attr('data-selection-type');

                                    let groups = [];
                                    let option_list = accounts_response.data;
                                    if (accounts_selection_type === 'secondary_account'){
                                        option_list = business_type_response.secondary_accounts;
                                    }

                                    for (let item_info of option_list){
                                        let group_name =  "";
                                        if (accounts_selection_type === 'accounts_head'){
                                            group_name += item_info.grand_parent_name+" -> ";
                                            group_name +=  item_info.parent_name;
                                        }
                                        else{
                                            group_name = item_info.parent_name;
                                        }

                                        let new_option = {
                                            label:item_info.name,
                                            value:item_info.id,
                                            grand_parent_name:group_name,

                                        };
                                        that.addOption(new_option);
                                        groups.push(group_name);

                                    }



                                    groups = Models.unique_array(groups);
                                    for (let group_name of groups){
                                        that.addOptionGroup(group_name,{
                                            value:group_name,
                                            label:group_name,
                                        });
                                    }
                                    if (default_account_id !== undefined){
                                        that.setValue(default_account_id);
                                    }
                                }
                            });

                        },[$scope.business_type_id]);

                    });
                },[$scope.business_type_id]);
            },[$scope.business_type_id]);




        },[$scope.business_type_id]);
        $timeout(function () {
            Models.init_requirement();
        });

        $scope.submit = function () {
            let other_data = {
                form_name:".document-element-form"
            };

            Models.request_sender($http,'update',"save_accounts_mask",function (data) {
                // console.log(data);
                if (data.status){
                    let url = "/chart-of-accounts/settings/"+$scope.business_type_id;
                    Models.add_action(data,$location,url);
                }

            },[$scope.business_type_id],other_data);
        };
    });

}]);
