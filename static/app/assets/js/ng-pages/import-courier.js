// import courier
app.register.controller("import_courier",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {

    Models.get_basic_info($http,$rootScope,function () {
        Models.request_sender($http,"get","courier_api_requirement",function (response) {
            $timeout(function () {
                let options = [];
                response.data.forEach(function (item,index) {
                    if (index){
                        options.push({label:item,value:index})
                    }

                });


                Models.custom_selectize(".courier-api-selectize",{
                    options,
                    onInitialize:function () {
                        this.setValue(1);
                    }
                });
                Models.init_requirement();
            });
        });

        $scope.submit = function () {
            let other_data = {
                form_name:".import-courier",
            };
            Models.request_sender($http,'post',"import_courier",function (data) {
                if (data.status){
                    Models.add_action(data,$location,"/couriers");
                }

            },[],other_data)
        };
    });

}]);
