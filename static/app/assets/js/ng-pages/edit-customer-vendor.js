// customer vendor edit
app.register.controller("edit_customer_vendor",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    let page_name = Models.page_name($location);
    $scope.is_main_domain = false;
    $scope.page_title = Models.readable_text(page_name);
    $scope.business_category_switch = 0;
    if (page_name === "edit-company"){
        $scope.business_category_switch = 1;
    }
    $scope.rootScope = $rootScope;
    Models.dropify_resource(function () {
        Models.get_basic_info($http,$rootScope,function () {
            let user_id = $routeParams.user_id;
            $scope.is_main_domain = Models.is_main_domain($rootScope);
            Models.request_sender($http,"get","customer_vendor_info",function (data) {
                $scope.user = data;
                $scope.user_type = Models.id_type_name(data.user_id,$rootScope);
                if ($scope.user_type === "vendor"){
                    $scope.page_title = "Edit supplier";
                }
                $scope.name = data.name;
                if (Models.connection){
                    $scope.member_id = data.member_id;
                }



                $timeout(function () {
                    Models.init_requirement();
                    let overlay = altair_md.card_overlay();
                    Models.dropify();
                    Models.dropify({
                        messages: {
                            'default': 'Upload',
                            'replace': '',
                            'remove': 'x',
                            'error': 'Ooops'
                        }
                    }, ".profile-dropify");
                    let options = {
                        type:"customer_vendor_area",
                        default_value: $scope.user.location_id
                    };
                    Models.tag_chooser($http,$scope,function (element) {

                    },options);

                    options = {
                        type:"ware_house_type",
                        class_name:".ware-house-type",
                        default_value: $scope.user.vendor_type_id
                    };
                    Models.tag_chooser($http,$scope,function (element) {

                    },options);


                    Models.controller_finder($http,$rootScope,{
                        element:".sales-person-selectize",
                        controller_type:'admin'
                    });
                    altair_uikit.reinitialize_grid_margin();
                    setTimeout(function() {
                        // reinitialize uikit margin
                        altair_uikit.reinitialize_grid_margin();
                    },290);

                });
            },["'"+user_id+"'"]);
            $scope.submit = function () {
                let others = {
                    form_name:".edit-vendor",
                    data: {
                        user_id:user_id,
                        before_member_id: $scope.user.member_id,
                        before_image:$scope.user.image,
                        before_nid:$scope.user.nid,
                        before_trade_license:$scope.user.trade_license,
                        before_active: $scope.user.active,
                        edit:1
                    }
                };

                if (!Models.connection){
                    others.data.member_id = $scope.user.member_id;
                }

                Models.request_sender($http,"update","edit_customer_vendor",function (data) {
                    if (data.status){
                        let user_type = Models.id_type_name(user_id,$rootScope);
                        if (page_name === "edit-company"){
                            user_type = "company";
                        }
                        let url = "/"+user_type+"/"+data.member_id;
                        if (user_type === "customer"){
                            url = "/customers";
                        }
                        else if (user_type === "vendor"){
                            url = "/vendors";
                        }

                        Models.add_action(data,$location,url);
                    }
                },[],others,$scope);
            };
            $scope.balance_update = function () {
                let others = {
                    data: {
                        user_id:user_id,
                        amount:$("[name='amount']").val()
                    }
                };

                Models.request_sender($http,"post","customer_vendor_balance_update",function (data) {
                    if (data.status){
                        $(".user-balance").val(data.balance);
                        $("[name='amount']").val(0);
                        Models.init_requirement();
                        Models.notify("Balance added");
                    }
                },[],others,$scope);
            };
        });
    });

}]);

