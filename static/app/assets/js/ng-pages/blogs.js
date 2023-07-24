// controller list
app.register.controller("blogs",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.limit = '50';
    $scope.total = 0;
    $scope.skip = 0;
    $scope.next_load = 1;
    $scope.category_name = $routeParams.category || 'All';

    $scope.query_data = {
        category:$scope.category_name
    };
    $scope.collection_name = "blogs";
    $scope.rows = [];

    Models.get_basic_info($http,$rootScope,function (data) {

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

        $scope.contact_list_init = function(){
            Models.request_data_load($http,$scope,$rootScope,$timeout,function (data) {
                $timeout(function () {
                    Models.scroll_finish(".handlers",function () {
                        $scope.$apply(function () {
                            $scope.contact_list_load(function () {
                            });
                        });
                    });

                });
            })
        };
        $scope.contact_list_load = function(call_back=function () {}){
            Models.request_data_load($http,$scope,$rootScope,$timeout,function (data) {
                call_back(data);
            });
        };

        $scope.contact_list_init();

        $timeout(function () {
            Models.init_requirement();
        });

        $scope.search_value = "";
        let joining = 0;

        let search_field = Models.search_field_init("#contact_list_search");
        search_field.init({
            onAfter:function () {
                if ($scope.search_value.length >= 0){
                    $scope.query_data.search_keyword = $scope.search_value;
                    $scope.rows = [];
                    $scope.skip = 0;
                    $scope.next_load = 1;
                    $scope.contact_list_load();
                }

            },
            delay:700
        });

        $scope.delete = function (user_id) {
            Models.deleter($http,$rootScope,$scope.collection_name,user_id,function (data) {
                if (data.status){
                    let index = Models.index_number($scope.rows,"user_id",user_id);
                    if (index !==-1){
                        $scope.rows.splice(index, 1);
                    }
                }
            })

        };


    });


}]);
