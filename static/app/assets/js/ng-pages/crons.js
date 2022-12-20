// crons
app.register.controller("crons",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function () {
        $scope.cron_types = Models.cron_types($rootScope);
        $scope.url_start = "/crons";
        $scope.active = "invoice_overdue_reminder";
        $scope.title = "";
        $scope.error = 0;
        if ($scope.cron_types){
            if ($routeParams.cron_type !== undefined){
                $scope.active = $routeParams.cron_type;
            }
            else{
                let page = Models.page_name($location,[2]);
                $location.path("/" + page + "/" + $scope.active);
                return;
            }
            let cron_info = Models.filter_in_array($scope.cron_types,{label:$scope.active});
            if (cron_info){
                $scope.title = cron_info.name;
            }

            // mails
            $scope.limit = '50';
            $scope.total = 0;
            $scope.skip = 0;
            $scope.next_load = 1;
            $scope.query_data = {};
            $scope.collection_name = "cron_reports";
            $scope.rows = [];
            $scope.type = $scope.active;

            $scope.query_data.type = $scope.type;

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
                let mailbox_instance = Models.mailbox_init();
                mailbox_instance.init({});


                Models.request_sender($http,"get","cron_status",function (response) {
                    let switch_element = $("#switch");
                    if (response.data){
                        switch_element.iCheck("check");
                    }

                    $scope.update_status = function(status){
                        Models.request_sender($http,"update","update_cron_status",function (data) {
                            if (data.status){
                                Models.notify("Switch " + (status ? 'on' : 'off'));

                            }
                            else{
                                Models.notify("Change failed");
                            }
                            switch_element.iCheck("enable");
                        },["'"+$scope.active+"'",status]);
                    };

                    switch_element.on("ifChecked",function () {
                        switch_element.iCheck("disable");
                        $scope.update_status(1);
                    });

                    switch_element.on("ifUnchecked",function () {
                        $scope.update_status(0);
                    });

                },["'"+$scope.active+"'"]);
                $(".page_aside_inner [data-type='"+$scope.active+"']").addClass("uk-active");
            });




            $scope.solve = function ($event,report_id) {
                let target_elem = $(event.target);
                Models.small_loading(target_elem);
                Models.request_sender($http,"update","cron_error_solve",function (data) {
                    if (data.status){
                        Models.small_loading(target_elem, 0, "Done");
                        let row_index = Models.index_number($scope.rows,"id",report_id);
                        if (row_index !== -1){
                            $scope.rows[row_index].active = 1;
                            $scope.rows[row_index].solutioner = data.solutioner;
                        }

                    }
                    else{
                        Models.small_loading(target_elem, 0, "Failed");
                    }
                },["'"+report_id+"'"]);
            }


        }



    });

    $scope.submit = function () {
        let other_data = {
            form_name:".notice",
        };

        Models.request_sender($http,'post',"send_notice",function (data) {
            if (data.status){
                Models.notify("Done");
                if (data.data !== undefined){
                    for (let notice of data.data){
                        $scope.rows.unshift(notice);
                    }
                    $timeout(function () {
                        Models.init_requirement();
                    });
                }
                else{
                    Models.notify("New data retrieve failed");
                }

            }
            else{
                Models.notify("Failed");
            }
            $(".uk-modal-close").click();

        },[],other_data)
    };

}]);