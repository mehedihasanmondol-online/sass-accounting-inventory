// controller list
app.register.controller("controllers-contact-list",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.limit = '50';
    $scope.total = 0;
    $scope.skip = 0;
    $scope.next_load = 1;

    $scope.query_data = {};
    $scope.collection_name = "controllers";
    $scope.rows = [];
    $scope.all_switch = 1;
    $scope.admin_switch = 0;
    $scope.promoter_switch = 0;
    $scope.worker_switch = 0;
    $scope.system_designer_switch = 0;
    $scope.doctor_switch = 0;
    $scope.referrer_switch = 0;
    $scope.customize_permission = 0;
    $scope.reference_id = $routeParams.reference_id || null;
    $scope.institute_id = $routeParams.institute_id || null;
    $scope.reference_url_text = $scope.reference_id ? '/'+$scope.reference_id : '';
    $scope.all_switch_off = function(){
        $scope.all_switch = 0;
        $scope.admin_switch = 0;
        $scope.promoter_switch = 0;
        $scope.worker_switch = 0;
        $scope.system_designer_switch = 0;
        $scope.doctor_switch = 0;
        $scope.sale_representative_switch = 0;
    };
    let controller_type = $routeParams.controller_type;
    $scope.controller_type = controller_type;
    if (controller_type === undefined){
        $scope.all_switch_off();
        $scope.all_switch = 1;
    }
    else if(controller_type === "admin"){
        $scope.all_switch_off();
        $scope.admin_switch = 1;
        $scope.collection_name = "admins";
    }
    else if(controller_type === "auditor"){
        $scope.all_switch_off();
        $scope.auditor_switch = 1;
        $scope.collection_name = "auditors";
    }


    else if(controller_type === "system_designer"){
        $scope.all_switch_off();
        $scope.system_designer_switch = 1;
        $scope.collection_name = "system_designers";
    }
    else if(controller_type === "doctor"){
        $scope.all_switch_off();
        $scope.doctor_switch = 1;
        $scope.collection_name = "doctors";
    }
    else if(controller_type === "referrer"){
        $scope.all_switch_off();
        $scope.referrer_switch = 1;
        $scope.collection_name = "referrers";
    }

    else if(controller_type === "sale_representative"){
        $scope.all_switch_off();
        $scope.sale_representative_switch = 1;
        $scope.collection_name = "sale_representatives";
    }

    if ($scope.reference_id){
        $scope.query_data.reference_id = $scope.reference_id;
    }
    if ($scope.institute_id){
        $scope.query_data.institute_id = $scope.institute_id;
    }



    Models.get_basic_info($http,$rootScope,function (data) {
        if (Models.logged_user_type($rootScope) !== "auditor"){
            $scope.customize_permission = 1;
        }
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

        $scope.export = function () {
            let prefix = $("#contact_list_filter li.uk-active a").text();
            let options = {
                table_name:"controllers",
                sql:$scope.query_data.sql,
                sql_data:$scope.query_data.sql_data,
                data:{
                    prefix: prefix
                }
            };

            if ($scope.reference_id){
                options.data.reference_id = $scope.reference_id;
            }

            Models.export_data_from_data_table($http,options);
        }
    });


}]);
