// Add branch
app.register.controller("add_branch",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {

    $scope.page_title = "Add new branch";
    $scope.type = "branch";
    if ($routeParams.type === "delivery_center"){
        $scope.page_title = "Add new Delivery center";
        $scope.type = $routeParams.type;
    }
    else if ($routeParams.type === "office"){
        $scope.page_title = "Add new Office";
        $scope.type = $routeParams.type;
    }
    else if ($routeParams.type === "showroom"){
        $scope.page_title = "Add new Showroom";
        $scope.type = $routeParams.type;
    }
    else if ($routeParams.type === "factory"){
        $scope.page_title = "Add new Factory";
        $scope.type = $routeParams.type;
    }
    else if ($routeParams.type === "warehouse"){
        $scope.page_title = "Add new Warehouse";
        $scope.type = $routeParams.type;
    }

    Models.dropify_resource(function () {
        $scope.$applyAsync(function () {
            Models.get_basic_info($http,$rootScope,function () {
                $timeout(function () {
                    Models.init_requirement();
                    Models.dropify({
                        messages: {
                            'default': 'Upload banner (1650 x 290)',
                        }
                    });
                    Models.dropify({
                        messages: {
                            'default': 'Upload',
                            'replace': '',
                            'remove':  'x',
                            'error':   'Ooops'
                        }
                    },".profile-dropify");

                    let tag_options = {
                        class_name: ".country-tag-chooser",
                        type: "country"
                    };
                    Models.tag_chooser($http,$scope,function () {

                    },tag_options);
                    Models.controller_finder($http,$rootScope,{
                        element:".incharge-person-selectize",
                        controller_type:'admin'
                    });
                });
            });
        });
    });


    $scope.submit = function () {
        let other_data = {
            form_name:".add-branch",
        };
        Models.request_sender($http,'post',"add_branch",function (data) {
            if (data.status){
                let url = "/branches/"+$scope.type;

                Models.add_action(data,$location,url);
                Models.insert_branch_data_by_response_in_offline(data,$rootScope);
            }

        },["'"+$scope.type+"'"],other_data)
    };


}]);
