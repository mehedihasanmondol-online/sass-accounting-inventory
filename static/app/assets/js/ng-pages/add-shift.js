// add item
app.register.controller("add_shift",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {

    $scope.days = [
        "Sunday",
        "Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"
    ];

    Models.get_basic_info($http,$rootScope,function () {
        $timeout(function () {
            Models.init_requirement();

            $("#with_next_day_switch").change(function () {
                if ($(this).prop("checked")){
                    $('.with-next-day-explain').removeClass("uk-hidden");
                }
                else{
                    $('.with-next-day-explain').addClass("uk-hidden");
                }

            });
            setTimeout(function() {
                // reinitialize uikit margin
                altair_uikit.reinitialize_grid_margin();
            },290);


        });


    });

    $scope.submit = function () {
        let other = {
            form_name:".add-shift",
        };

        $scope.rootScope = $rootScope;
        Models.request_sender($http,"post","add_shift",function (data) {
            if (data.status){
                Models.notify("Shift saved");
                $location.path("/shifts");
            }
        },[],other,$scope);
    };
    $scope.copy_line = function (e) {
        let current_line = $(e.target).closest(".time-line");
        let next_line = current_line.next();

        next_line.find(".in-time").val(current_line.find(".in-time").val());
        next_line.find(".late-time").val(current_line.find(".late-time").val());
        next_line.find(".in-from").val(current_line.find(".in-from").val());
        next_line.find(".in-to").val(current_line.find(".in-to").val());
        next_line.find(".out-time").val(current_line.find(".out-time").val());
        next_line.find(".early-time").val(current_line.find(".early-time").val());
        next_line.find(".out-from").val(current_line.find(".out-from").val());
        next_line.find(".out-to").val(current_line.find(".out-to").val());
        Models.update_inputs();

    };
}]);