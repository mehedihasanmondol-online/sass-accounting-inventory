// add item
app.register.controller("edit_shift",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {

    Models.get_basic_info($http,$rootScope,function () {
        Models.request_sender($http,"get","shift_info",function (data) {
            $scope.shift = data;
            $timeout(function () {
                Models.init_requirement();
                altair_uikit.reinitialize_grid_margin();
                $("#with_next_day_switch").change(function () {
                    if ($(this).prop("checked")){
                        $('.with-next-day-explain').removeClass("uk-hidden");
                    }
                    else{
                        $('.with-next-day-explain').addClass("uk-hidden");
                    }

                });
                if (data.with_next_day == 1){
                    $('.with-next-day-explain').removeClass("uk-hidden");
                }
            });

        },["'"+$routeParams.id+"'"]);




    });

    $scope.submit = function () {
        let other = {
            form_name:".edit-shift",
            data: {
                id:$routeParams.id,
                edit:1
            }
        };

        $scope.rootScope = $rootScope;
        Models.request_sender($http,"update","edit_shift",function (data) {
            if (data.status){
                Models.notify("Shift changed has been saved");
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


        next_line.find(".tea-in-time").val(current_line.find(".tea-in-time").val());
        next_line.find(".tea-late-time").val(current_line.find(".tea-late-time").val());
        next_line.find(".tea-in-from").val(current_line.find(".tea-in-from").val());
        next_line.find(".tea-in-to").val(current_line.find(".tea-in-to").val());
        next_line.find(".tea-out-time").val(current_line.find(".tea-out-time").val());
        next_line.find(".tea-early-time").val(current_line.find(".tea-early-time").val());
        next_line.find(".tea-out-from").val(current_line.find(".tea-out-from").val());
        next_line.find(".tea-out-to").val(current_line.find(".tea-out-to").val());
        
        next_line.find(".lunch-in-time").val(current_line.find(".lunch-in-time").val());
        next_line.find(".lunch-late-time").val(current_line.find(".lunch-late-time").val());
        next_line.find(".lunch-in-from").val(current_line.find(".lunch-in-from").val());
        next_line.find(".lunch-in-to").val(current_line.find(".lunch-in-to").val());
        next_line.find(".lunch-out-time").val(current_line.find(".lunch-out-time").val());
        next_line.find(".lunch-early-time").val(current_line.find(".lunch-early-time").val());
        next_line.find(".lunch-out-from").val(current_line.find(".lunch-out-from").val());
        next_line.find(".lunch-out-to").val(current_line.find(".lunch-out-to").val());
        
        



        Models.update_inputs();

    };

}]);