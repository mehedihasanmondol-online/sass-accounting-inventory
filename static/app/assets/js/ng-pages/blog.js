// dynamic_page
app.register.controller("blog",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function () {
        Models.request_sender($http,"get","blog_info",function (data) {
            data.tag_list = data.tags.split(",");
            console.log(data.tag_list)
            $scope.dynamic_page = data;

            // console.log(data);
        },["'"+$routeParams.id+"'"]);
    })
}]);