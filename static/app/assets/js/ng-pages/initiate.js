app.register.controller("initiate",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {
    Models.get_basic_info($http,$rootScope,function () {
        Models.request_sender($http,"get","initiative_info",function (response) {
            $scope.initiate_data = response;
            $timeout(function () {
                Models.init_requirement();
                altair_md.card_overlay();
            });
        });


    });

    $scope.script_compress = function () {
        Models.request_sender($http,'get','initiate',function (data,status) {
            Models.add_action(data,$location);
        });
    };
    $scope.backup_format = function () {
        Models.request_sender($http,'other','sub_domain_db_format_backup',function (data,status) {
            if (data.status){
                Models.add_action(data,$location);
            }

        });
    };

    $scope.update_databases = function () {
        Models.request_sender($http,'other','sub_domain_database_update',function (data,status) {
            if(data.status){
                $scope.initiate_data.database_update = data.update_info;
                Models.add_action(data,$location);
            }

        });
    };
    $scope.main_domain_database_update = function () {
        Models.request_sender($http,'other','main_domain_database_update',function (data,status) {
            if (data.status){
                Models.add_action(data,$location);
            }

        });
    };
    $scope.main_database_backup = function () {
        Models.request_sender($http,'other','main_database_backup',function (data,status) {
            if (data.status){
                Models.add_action(data,$location);

                let main_domain = Models.main_domain($rootScope);
                let site_protocol = Models.site_protocol($rootScope);
                let link = site_protocol + "://" + main_domain + "/initializer/" + main_domain;
                if (Models.is_online_host($rootScope)){
                    link += '-production.sql';
                }
                else{
                    link += '-development.sql';
                }


                Models.file_downloader($http,{
                    file_path:link,
                    file_name:"Database file "
                },function () {

                },true);

            }

        });
    };

    $scope.accounts_requirement_backup = function () {
        Models.request_sender($http,'other','accounts_requirement_backup',function (data,status) {
            if (data.status){
                Models.add_action(data,$location);

                let main_domain = Models.main_domain($rootScope);
                let site_protocol = Models.site_protocol($rootScope);
                let link = site_protocol + "://" + main_domain + "/initializer/chart-of-accounts/accounts-requirement.sql";

                Models.file_downloader($http,{
                    file_path:link,
                    file_name:"Accounts requirement file "
                },function () {

                },true);

            }

        });
    };


    $scope.system_normal_reset = function () {
        Models.confirm(function () {
            Models.request_sender($http,'other','system_normal_reset',function (data,status) {
                if (data.status){
                    Models.add_action(data,$location);
                }

            });
        },"Are you sure? Your system data will be permanently deleted.");

    };
    $scope.clear_documents_and_stock = function () {
        Models.confirm(function () {
            Models.request_sender($http,'other','clear_documents_and_stock',function (data,status) {
                if (data.status){
                    Models.add_action(data,$location);
                }

            });
        },"Are you sure? Your Documents and stock permanently clear.");

    };
    $scope.clear_chart_of_accounts = function () {
        Models.confirm(function () {
            Models.request_sender($http,'other','clear_chart_of_accounts',function (data,status) {
                if (data.status){
                    Models.add_action(data,$location);
                }

            });
        },"Are you sure? Your chart of accounts settings permanently clear.");

    };

    $scope.accounts_recalculation = function () {
        Models.confirm(function () {
            Models.request_sender($http,'other','accounts_recalculation',function (data,status) {
                if (data.status){
                    Models.add_action(data,$location);
                }

            });
        },"Are you sure? Recalculate your accounts");

    };


    $scope.generated_systemd_file = function () {
        Models.request_sender($http,'other','generated_systemd_file',function (data,status) {
            if (data.status){
                Models.add_action(data,$location);
            }

        });

    };


    $scope.stock_fix_by_generated_data = function () {
        Models.confirm(function () {
            Models.request_sender($http,'other','stock_fix_by_generated_data',function (data,status) {
                if (data.status){
                    Models.add_action(data,$location);
                }

            });
        },"Are you sure? Last ending balance will be clear and stock has been changed.");

    };







}]);