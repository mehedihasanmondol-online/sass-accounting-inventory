// import courier
app.register.controller("import_courier",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {

    Models.get_basic_info($http,$rootScope,function () {
        Models.request_sender($http,"get","courier_api_requirement",function (response) {
            $timeout(function () {
                Models.custom_selectize(".courier-api-selectize",{
                    onInitialize:function () {
                        let instance = this;
                        response.data.apis.forEach(function (item,index) {
                            if (index){
                                instance.addOption({label:item,value:index})
                            }

                        });
                        this.setValue(1);
                    }
                });
                Models.custom_selectize(".courier-api-area-selectize",{
                    onInitialize:function () {
                        let instance = this;

                    }
                });

                $scope.set_areas = function(){
                    Models.get_selectize_instance(".courier-api-area-selectize").clearOptions();
                    Models.request_sender($http,"get","courier_api_areas",function (response) {
                        response.data.forEach(function (item) {
                            Models.get_selectize_instance(".courier-api-area-selectize").addOption({label:item.name,value:item.id})

                        });
                    },["'"+$("[name='token']").val()+"'"]);

                };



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
