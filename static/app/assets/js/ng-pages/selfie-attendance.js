// add database_backup
app.register.controller("selfie_attendance",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.permitted = 0;
    $scope.athorization_url = "";
    $scope.checking = 1;
    Models.get_basic_info($http,$rootScope,function () {

        document.getElementById('cameraInput').addEventListener('change', function(event) {
            const file = event.target.files[0];

            // console.log(file);
            // if (file) {
            //     const img = document.getElementById('capturedImage');
            //     img.src = URL.createObjectURL(file);
            //     img.style.display = 'block';
            // }

            $(".uk-progress-bar").css({
                width:"0%"
            });



            
            Models.script_load('static/app/assets/js/ng-functions/google_map.js',function () {
                Models.google_map.get_current_position(function (la,lo) {
                    $(".uk-progress-bar").text("0%");
                    $(".uk-progress").removeClass("uk-hidden");

                    Models.request_sender($http,"update",'set_user_location_activity',function () {
                        $scope.online_request_sending = 0;
                    },[],{
                        form_name:".image-form",
                        data:{
                            latitude:la,
                            longitude:lo
                        }
                    },null,false);
                });


            });


        });

    });


}]);