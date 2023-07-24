// dynamic_page
app.register.controller("blog",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.categories = [];
    $scope.recent_posts = [];
    $scope.comments = [];
    $scope.current_path = $location.path();
    Models.get_basic_info($http,$rootScope,function (basic_Info) {
        Models.request_sender($http,"get","blog_info",function (data) {
            data.tag_list = data.tags.split(",").filter(function (v) {
                return v !== '';
            });
            $scope.dynamic_page = data;

            Models.request_sender($http,"get","get_comments",function (data) {
                $scope.comments = data.data;
            },["'"+data.id+"'"]);

        },["'"+$routeParams.label+"'",1]);

        Models.request_sender($http,"get","get_counting_categories",function (data) {
            $scope.categories = data.data;
        });

        Models.request_sender($http,"get","recent_posts",function (data) {
            $scope.recent_posts = data.data;
        });



        $scope.comment_submit = function () {
            if (Models.logged_user_id($rootScope)){
                let other = {
                    form_name:"#chat_submit_box",
                    data:{
                        blog_id:$scope.dynamic_page.id,

                    }
                };
                Models.request_sender($http,"post","add_blog_comment",function (data) {
                    if (data.status){
                        Models.notify("Comment added");
                        $scope.comments.unshift(data.data);

                    }
                    // console.log(data);
                },[],other,$scope);
            }

        };


    })
}]);