// recognition slip
app.register.controller("recognition_slip",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.page_title = "Recognition slip";

    Models.get_basic_info($http,$rootScope,function () {
        let member_id = $routeParams.member_id;
        Models.request_sender($http,"get","recognition_slip_info",function (data) {
            // console.log(data);
            $scope.slip = data;
            $timeout(function () {
                if ($scope.slip.member_id !== undefined){
                    $scope.page_title += " of "+ data.member_id;
                }
                Models.init_requirement();
                Models.custom_selectize(".unit-selectize",{
                    onInitialize:function () {
                        let instance = this;
                        let item_id = $(instance.$input).attr('data-item-id');
                        let default_unit = $(instance.$input).attr('data-default-value');
                        let units = Models.filter_in_array($scope.slip.items,{item_id:item_id},true);
                        for (let item of units){
                            instance.addOption({
                                label:item.unit_name,
                                value:item.id
                            });
                        }
                        instance.setValue(default_unit);
                    }
                });

                let sl = 1;
                $(".heading-row th").each(function () {
                    let heading_width = $(this).outerWidth();
                    $(".sub-table tr").each(function () {
                        $(this).find("td:nth-of-type("+sl+")").width(heading_width+"px");
                    });
                    sl++;
                });

                $("#page_content").on("click",".stock-recognition-cancel,.stock-recognition-accept",function () {
                    let form = $(this).closest(".line-recognition-form");
                    let status = 0;
                    if ($(this).hasClass("stock-recognition-accept")){
                        status = 1;
                    }
                    let other = {
                        form_name:form,
                        data:{
                            status:status
                        }
                    };
                    Models.request_sender($http,"post","")
                })

            });


        },["'"+member_id+"'",true]);
    });
}]);
