// edit service
app.register.controller("edit_service",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {

    Models.get_basic_info($http,$rootScope,function () {
        Models.request_sender($http,"get","service_info",function (data) {
            $scope.service = data;
            $timeout(function () {
                // service default status selector
                let options = {
                    type:"service_process_status",
                    class_name:".service-default-status-tag-chooser",
                    default_value:data.process_status_ids,
                    multiple:true

                };
                Models.tag_chooser($http,$scope,function (element) {},options);

                Models.init_requirement();

                setTimeout(function() {
                    // reinitialize uikit margin
                    altair_uikit.reinitialize_grid_margin();
                },290);

            });


        },["'"+$routeParams.id+"'"]);

    });

    $scope.submit = function () {
        let other = {
            form_name:".edit-service",
            data:{
                id:$routeParams.id
            }
        };
        Models.request_sender($http,"update","edit_service",function (data) {
            if (data.status){
                let url = "/services";
                Models.add_action(data,$location,url);

            }
            // console.log(data);
        },[],other,$scope);
    };
}]);