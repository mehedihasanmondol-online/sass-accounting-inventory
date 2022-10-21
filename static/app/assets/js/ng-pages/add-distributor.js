//add customer vendor
app.register.controller("add_distributor",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.sub_domain_generator = false;
    $scope.main_domain = "";
    $scope.user_type = "distributor";
    $scope.registration = false;
    $scope.referrer_field = false;
    $scope.is_main_domain = false;
    $scope.page_title = "Add distributor";
    let page_name = Models.page_name($location);
    $scope.rootScope = $rootScope;
    Models.handlebars_resource(function () {
        Models.dropify_resource(function () {
            $scope.$applyAsync(function () {
                Models.get_basic_info($http,$rootScope,function () {
                    $scope.is_main_domain = Models.is_main_domain($rootScope);
                    $scope.item_additional_fields = Models.software_setting_by_key('item_additional_fields',$rootScope);

                    Models.request_sender($http,"get","distributor_branch_items",function (response) {
                        $scope.branch_items = response.data;
                    });

                    let vendor_other = {
                        data:{}
                    };


                    /// let's work here for add information
                    $timeout(function () {

                        Models.dropify({
                            messages: {
                                'default': 'Upload',
                                'replace': '',
                                'remove':  'x',
                                'error':   'Ooops'
                            }
                        },".profile-dropify");
                        Models.dropify({});

                        let options = {
                            type:"customer_vendor_area",
                        };
                        Models.tag_chooser($http,$scope,function (element) {

                        },options);


                        Models.init_requirement();
                        altair_uikit.reinitialize_grid_margin();



                    });

                });
            })

        });
    });



    $scope.submit = function () {
        let other_data = {
            form_name:".add-vendor",
            data:{
                member_id:$scope.member_id
            }
        };

        Models.request_sender($http,'post',"add_distributor",function (data) {
            // console.log(data);
            if (data.status){
                Models.add_action(data,$location,"/distributors");
            }

        },["'"+$scope.user_type+"'"],other_data,$scope)

    };


}]);
