// add item
app.register.controller("pwa_configuration",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {

    $scope.rootScope = $rootScope;
    Models.dropify_resource(function () {
        $scope.$applyAsync(function () {
            Models.get_basic_info($http,$rootScope,function () {
                Models.request_sender($http,"get","pwa_configuration",function (response) {

                    $scope.data = response.data;
                    $timeout(function () {
                        Models.init_requirement();
                        $(".dropify")
                            .attr("data-min-width",511)
                            .attr("data-max-width",513)
                            .attr("data-min-height",511)
                            .attr("data-max-height",513);

                        let drEvent = Models.dropify();

                        drEvent.on('dropify.error.minWidth', function(event, element){
                            Models.notify("Width must be 512px ");
                        });
                        drEvent.on('dropify.error.maxWidth', function(event, element){

                        });
                        drEvent.on('dropify.error.minHeight', function(event, element){

                            Models.notify(" Height must be 512px ");
                        });
                        drEvent.on('dropify.error.maxHeight', function(event, element){
                            // alert('Max height error message!');
                        });


                        setTimeout(function() {
                            // reinitialize uikit margin
                            altair_uikit.reinitialize_grid_margin();
                        },290);


                    });
                });


            });
        });

    });

    $scope.submit = function () {
        let other = {
            form_name:".configuration",
            data:{
                before_image:$scope.data.baseIcon || ''
            }
        };

        $scope.rootScope = $rootScope;
        Models.request_sender($http,"update","pwa_configuration",function (data) {
            if (data.status){
                Models.notify("Configuration saved");
            }
            console.log(data);
        },[],other,$scope);
    };
}]);