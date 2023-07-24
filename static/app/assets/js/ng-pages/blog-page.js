// dynamic_page
app.register.controller("blog_page",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.comments = [];
    Models.get_basic_info($http,$rootScope,function () {
        Models.request_sender($http,"get","blog_info",function (data) {
            data.tag_list = data.tags.split(",");
            $scope.dynamic_page = data;
            Models.request_sender($http,"get","get_comments",function (data) {
                $scope.comments = data.data;
            },["'"+data.id+"'"]);
            // console.log(data);
        },["'"+$routeParams.id+"'"]);
    });

    $scope.delete = function (id) {
        Models.deleter($http,$rootScope,"blog_comments",id,function (data) {
            if (data.status){
                let index = Models.index_number($scope.comments,"id",id);
                if (index !==-1){
                    $scope.comments.splice(index, 1);
                }
            }
        })

    };
}]);