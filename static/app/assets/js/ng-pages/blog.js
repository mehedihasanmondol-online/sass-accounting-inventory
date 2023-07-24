// dynamic_page
app.register.controller("blog",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.categories = [];
    $scope.recent_posts = [];
    Models.get_basic_info($http,$rootScope,function () {
        Models.request_sender($http,"get","blog_info",function (data) {
            data.tag_list = data.tags.split(",");
            $scope.dynamic_page = data;
        },["'"+$routeParams.label+"'",1]);

        Models.request_sender($http,"get","get_counting_categories",function (data) {
            $scope.categories = data.data;
        });

        Models.request_sender($http,"get","recent_posts",function (data) {
            $scope.recent_posts = data.data;
        });


    })
}]);