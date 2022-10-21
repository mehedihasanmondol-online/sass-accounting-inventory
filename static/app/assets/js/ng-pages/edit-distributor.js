// customer vendor edit
app.register.controller("edit_distributor",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    let page_name = Models.page_name($location);
    $scope.is_main_domain = false;
    $scope.page_title = Models.readable_text(page_name);
    $scope.business_category_switch = 0;
    $scope.total_schedule_date = 0;

    $scope.rootScope = $rootScope;
    Models.handlebars_resource(function () {
        Models.dropify_resource(function () {
            Models.get_basic_info($http,$rootScope,function () {
                let user_id = $routeParams.user_id;
                $scope.is_main_domain = Models.is_main_domain($rootScope);
                $scope.item_additional_fields = Models.software_setting_by_key('item_additional_fields',$rootScope);

                Models.request_sender($http,"get","distributor_branch_items",function (response) {
                    $scope.branch_items = response.data;

                    Models.request_sender($http,"get","distributor_info",function (data) {
                        $scope.user = data;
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
                                default_value: $scope.user.location
                            };
                            Models.tag_chooser($http,$scope,function (element) {

                            },options);

                            setTimeout(function() {
                                // reinitialize uikit margin
                                altair_uikit.reinitialize_grid_margin();
                            },290);


                            if ($scope.item_additional_fields.stock_alert.active){
                                $scope.user.stocks.forEach(function (item) {
                                    $("#min_"+item.branch_item_id).val(item.min);
                                    $("#max_"+item.branch_item_id).val(item.max);
                                })
                            }

                        });

                    },["'"+user_id+"'"]);

                });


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

                    Models.request_sender($http,"update","edit_distributor",function (data) {
                        if (data.status){
                            if (Models.logged_user_type($rootScope) === 'distributor'){
                                Models.add_action(data,$location,'/distributor/'+$scope.user.member_id);
                            }
                            else{
                                Models.add_action(data,$location,'/distributors');
                            }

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
                            $scope.user.balance = data.balance;

                            $("[name='amount']").val(0);
                            Models.init_requirement();
                            Models.notify("Balance added");
                        }
                    },[],others,$scope);
                };
            });
        });
    });


}]);

