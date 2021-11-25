//add business_category
app.register.controller("document_elements_in_accounts",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.business_type_id = $routeParams.business_type_id;
    Models.get_basic_info($http,$rootScope,function () {

        // get settings model
        Models.request_sender($http,"get","get_document_element_maps",function (response) {
            Models.request_sender($http,"get",'settings_business_category',function (business_type_response) {
                Models.get_document_types($http,$rootScope,function (document_types) {
                    $scope.document_types = document_types;
                    $timeout(function () {
                        if (response.status){
                            for (let item of response.data){
                                $("[data-element-id='"+item.document_element_id+"']").find("select.account-head-selectize").attr("data-default-value",item.accounts_id);
                            }
                        }

                        Models.request_sender($http,"get","accounts_types_data",function (accounts_response) {

                            Models.accounts_selectize({
                                data:accounts_response.data,
                                secondary_accounts:business_type_response.secondary_accounts,
                            });

                        },[$scope.business_type_id]);

                    });

                },$scope.business_type_id,true);
            },[$scope.business_type_id]);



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
