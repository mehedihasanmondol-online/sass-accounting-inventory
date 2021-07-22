//add business_category
app.register.controller("add_business_category",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.business_type_id = $routeParams.business_type_id;
    Models.get_basic_info($http,$rootScope,function () {

        // get settings model
        Models.request_sender($http,"get","get_document_element_maps",function (response) {
            Models.get_document_types($http,$rootScope,function (document_types) {
                $scope.document_types = document_types;
                $timeout(function () {
                    if (response.status){
                        for (let item of response.data){
                            $("[data-element-id='"+item.document_element_id+"']").find("select.account-head-selectize").attr("data-default-value",item.accounts_id);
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
                                let groups = [];
                                for (let item_info of accounts_response.data){
                                    let group_name = item_info.grand_parent_name+" -> " + item_info.parent_name;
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

            });


        },[$scope.business_type_id]);
        $timeout(function () {
            Models.init_requirement();
        });

        $scope.submit = function () {
            let other_data = {
                form_name:".document-element-form"
            };

            Models.request_sender($http,'update',"save_document_element_in_accounts",function (data) {
                // console.log(data);
                if (data.status){
                    let url = "/chart-of-accounts/settings/"+$scope.business_type_id;
                    Models.add_action(data,$location,url);
                }

            },[$scope.business_type_id],other_data);
        };
    });

}]);
