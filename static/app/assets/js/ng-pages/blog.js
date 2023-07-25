// dynamic_page
app.register.controller("blog",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.categories = [];
    $scope.item_categories = [];
    $scope.recent_posts = [];
    $scope.comments = [];
    $scope.current_path = $location.path();
    $scope.category_name = 'All';
    $scope.item_url = '';
    Models.get_basic_info($http,$rootScope,function (basic_Info) {
        Models.request_sender($http,"get","blog_info",function (data) {
            $scope.category_name = data.category_name;
            $scope.item_url = Models.site_protocol($rootScope) + "://" + Models.main_domain($rootScope) + "/blog/"+$routeParams.label;

            data.tag_list = data.tags.split(",").filter(function (v) {
                return v !== '';
            });
            $scope.dynamic_page = data;

            Models.request_sender($http,"get","get_comments",function (data) {
                $scope.comments = data.data;
            },["'"+data.id+"'"]);

            Models.clip_board_resource(function () {
                let clipboard = new ClipboardJS('.link-copy');
                clipboard.on('success', function(e) {
                    $(e.trigger).attr("title","Link copied");
                    UIkit.tooltip(e.trigger).show();
                    setTimeout(function () {
                        $(e.trigger).attr("title","Copy to clipboard");
                        UIkit.tooltip(e.trigger).hide();
                    },1000)

                });
            });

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

        Models.get_blog_blog_categories = function ($http,$scope,call_back) {
            if($scope.blog_categories !== undefined){
                call_back($scope.blog_categories);
            }
            else{
                Models.request_sender($http,"get","tags",function (data) {
                    if (data.status){
                        $scope.blog_categories = [
                            {
                                id:"All",
                                tag:"All"
                            }
                        ].concat(data.data);

                        call_back($scope.blog_categories);
                    }
                },["'blog_category'"])
            }
        };


        Models.get_blog_blog_categories($http,$scope,function (blog_categories) {
            $scope.blog_categories = blog_categories;
            $timeout(function () {
                Models.css_load("static/app/assets/js/plugins/splide-4.1.3/dist/css/splide.min.css",function () {
                    Models.script_load("static/app/assets/js/plugins/splide-4.1.3/dist/js/splide.min.js",function () {
                        $timeout(function () {
                            new Splide( '.splide',{
                                autoWidth: true,
                                pagination: false,
                            } ).mount();

                            $(".category-button").click(function () {
                                $(".category-button").removeClass("uk-active");
                                $(this).addClass("uk-active");
                            });

                            $("#blog_category_bar").on("active.uk.sticky",function (e) {
                                $("#blog_category_bar").closest(".uk-sticky-placeholder").css("margin-bottom","0");
                                // $("#ecommerce_category_bar .pos-item-category-container").css("margin-left",$(".uk-navbar-brand").outerWidth());
                            });

                            $("#blog_category_bar").on("inactive.uk.sticky",function (e) {
                                $("#blog_category_bar").closest(".uk-sticky-placeholder").css("margin-bottom","30px");
                                // $("#ecommerce_category_bar .pos-item-category-container").css("margin-left",0);
                            });

                            altair_uikit.reinitialize_grid_margin();



                        });
                    });
                });
            });

        });

        Models.script_load("static/app/assets/js/ng-functions/category-tag.js",function () {
            $timeout(function () {
                Models.get_categories($http, $rootScope, function (categories) {
                    $scope.$applyAsync(function () {
                        $scope.item_categories = categories;
                    });
                });
            },500);
        });


    })
}]);