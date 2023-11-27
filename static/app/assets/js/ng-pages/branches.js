// branches list
app.register.controller("branches",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.limit = '50';
    $scope.total = 0;
    $scope.skip = 0;
    $scope.next_load = 1;
    $scope.query_data = {};
    $scope.collection_name = "branches";
    $scope.rows = [];
    $scope.page_title = "Branches";
    $scope.type = "branch";

    if ($routeParams.type === "delivery_center"){
        $scope.page_title = "Delivery centers";
        $scope.type = $routeParams.type;
    }
    else if ($routeParams.type === "office"){
        $scope.page_title = "Offices";
        $scope.type = $routeParams.type;
    }
    else if ($routeParams.type === "showroom"){
        $scope.page_title = "Showrooms";
        $scope.type = $routeParams.type;
    }
    else if ($routeParams.type === "factory"){
        $scope.page_title = "Factories";
        $scope.type = $routeParams.type;
    }
    else if ($routeParams.type === "warehouse"){
        $scope.page_title = "Warehouses";
        $scope.type = $routeParams.type;
    }
    else if ($routeParams.type === "project"){
        $scope.page_title = "Projects";
        $scope.type = $routeParams.type;
    }
    else if ($routeParams.type === "outlet"){
        $scope.page_title = "Outlets";
        $scope.type = $routeParams.type;
    }
    else if ($routeParams.type === "distribution_center"){
        $scope.page_title = "Distribution centers";
        $scope.type = $routeParams.type;
    }



    $scope.query_data.type = $scope.type;

    $scope.customize_permission = 0;
    Models.get_basic_info($http,$rootScope,function (data) {
        if (Models.logged_user_type($rootScope) !== "auditor"){
            $scope.customize_permission = 1;
        }
        // console.log(Models.id_types);
        $scope.contact_list_init = function(){
            Models.request_data_load($http,$scope,$rootScope,$timeout,function (data) {
                $timeout(function () {
                    Models.scroll_finish(".branches",function () {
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
            })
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

        $scope.delete = function (id) {
            Models.deleter($http,$rootScope,$scope.collection_name,id,function (data) {
                if (data.status){
                    let index = Models.index_number($scope.rows,"branch_id",id);
                    if (index !==-1){
                        $scope.rows.splice(index, 1);
                    }
                }
                // console.log(data);
            })

        };


        $scope.export = function () {
            let prefix = $("#contact_list_filter li.uk-active a").text();
            let options = {
                table_name:"controllers",
                data:{},
                sql:$scope.query_data.sql,
                sql_data:$scope.query_data.sql_data,
                data:{
                    prefix: prefix
                }
            };
            Models.export_data_from_data_table($http,options);
        }
    });


}]);