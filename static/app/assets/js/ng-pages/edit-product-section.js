// edit product section
app.register.controller("edit_product_section",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function () {
        Models.request_sender($http,"get","product_section_info",function (data) {
            $scope.product_section = data;
            $timeout(function () {
                Models.init_requirement();
                Models.custom_selectize(".layout-type-selectize",{
                    options:[
                        {
                            label:"Slider",
                            value:"slider",
                        },
                        {
                            label:"Image block",
                            value:"block",
                        },

                    ],
                    onInitialize:function () {
                        this.setValue($scope.product_section.layout_type);
                    }
                });



            });
            // console.log(data);
        },["'"+$routeParams.id+"'"]);

        $scope.submit = function () {
            let others = {
                form_name:".edit-product-section",
                data: {
                    section_id:$routeParams.id,
                    edit:1,
                }
            };

            Models.request_sender($http,"update","edit_product_section",function (data) {
                if (data.status){
                    Models.add_action(data,$location,"/product-sections");
                }
                // console.log(data);
            },[],others);
        };
    })
}]);
