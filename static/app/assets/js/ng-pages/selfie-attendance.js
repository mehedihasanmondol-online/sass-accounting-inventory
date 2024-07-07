// add database_backup
app.register.controller("selfie_attendance",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.permitted = 0;
    $scope.athorization_url = "";
    $scope.checking = 1;
    $scope.last_time = 0;
    Models.get_basic_info($http,$rootScope,function () {

        Models.request_sender($http,"get","last_selfie_time",function (response){
            if (response.status){
                $scope.last_time = response.data.entry_time;
            }

        },["'"+Models.logged_user_id($rootScope)+"'"]);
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
            $(".done-message").html("");




            
            Models.script_load('static/app/assets/js/ng-functions/google_map.js',function () {
                Models.google_map.get_current_position(function (la,lo) {
                    $(".uk-progress-bar").text("0%");
                    $(".uk-progress").removeClass("uk-hidden");

                    Models.request_sender($http,"update",'set_user_location_activity',function (response) {
                        $scope.online_request_sending = 0;
                        $scope.last_time = response.data.last_time;

                        $(".uk-progress").addClass("uk-hidden");
                        $(".done-message").html(
                            `<div class="uk-alert uk-alert-success" data-uk-alert="">
                                <a href="#" class="uk-alert-close uk-close"></a>
                                Done. 
                            </div>`
                        );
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