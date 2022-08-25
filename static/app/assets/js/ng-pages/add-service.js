// add service
app.register.controller("add_service",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {

    Models.get_basic_info($http,$rootScope,function () {
        $timeout(function () {
            Models.init_requirement();

            setTimeout(function() {
                // reinitialize uikit margin
                altair_uikit.reinitialize_grid_margin();
            },290);

            Models.request_sender($http,"get","initial_software_info",function (data) {
                // service default status selector
                let options = {
                    type:"service_process_status",
                    class_name:".service-default-status-tag-chooser",
                    default_value:data.service.default_process_status,
                    multiple:true

                };
                Models.tag_chooser($http,$scope,function (element) {

                },options);
            });



        });
    });

    $scope.submit = function () {
        let other = {
            form_name:".add-service"
        };
        Models.request_sender($http,"post","add_service",function (data) {
            if (data.status){
                let url = "/services";
                Models.add_action(data,$location,url);

            }
            // console.log(data);
        },[],other,$scope);
    };
}]);