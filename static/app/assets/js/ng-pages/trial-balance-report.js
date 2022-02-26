//trial balance report
app.register.controller("trial_balance_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    Models.handlebars_resource(function () {
        Models.script_load("static/app/assets/js/ng-functions/account_report.js",function () {
            $scope.$applyAsync(function () {
                Models.get_basic_info($http,$rootScope,function () {
                    $scope.update_report = function(){
                        $scope.report_switch = 0;
                        let other = {
                            form_name:".report-form"
                        };
                        Models.request_sender($http,"get","trial_balance_report_data",function (response) {
                            // console.log(response);
                            if (response.status){
                                $scope.date_range_string = response.date_range_string;
                                $scope.report_info = response.report_info;
                                $scope.print_time = response.print_time;
                            }
                            $scope.report_switch = 1;
                            $timeout(function () {
                                let details_template = $(".details-view-template").html();

                                if (details_template !== undefined){
                                    let details_output = Models.compiler(details_template,{
                                        details:response.data,
                                        currency:$rootScope.currency,
                                        start_date:response.start_date,
                                        end_date:response.end_date,
                                        branch_id:response.branch_id,
                                        report_type:response.report_type,
                                        total_credit:response.total_credit,
                                        total_debit:response.total_debit,
                                    });
                                    $(".details table tbody").html(details_output);

                                }
                            });
                        },[],other);
                    };
                    $scope.export_as_excel = function(){
                        let other = {
                            form_name:".report-form"
                        };
                        Models.request_sender($http,"get","trial_balance_report_data",function (response) {
                            if (response.status){
                                Models.file_downloader($http,response,function () {

                                });
                            }
                        },[true],other);

                    };
                    $scope.start_date = moment().format("YYYY-MM-DD");
                    $scope.end_date = $scope.start_date;

                    Models.request_sender($http,"get","ending_balance_dates",function (response) {
                        if (response.status){
                            $scope.date_range_start_date = response.data.start_date;
                            $scope.date_range_end_date = response.data.end_date;
                        }
                        Models.transaction_method_selectize({});

                        Models.branch_finder($http,$rootScope,{
                            element:".report-branch-selectize",
                            onInitialize:function (instance) {
                                instance.addOption({
                                    label:"All branch",
                                    name:"All branch",
                                    address:"",
                                    value:"all",
                                });

                                // instance.setValue('all')
                                instance.setValue(Models.logged_branch_id($rootScope));
                            }
                        });

                        Models.date_shortcut_of_report(function () {
                            let required_data = {};
                            $scope.update_report(function () {

                            },required_data);
                        },{
                            start_date:response.data.start_date,
                            end_date:response.data.end_date,
                            default_value:'Today'
                        });
                        Models.init_requirement();
                    });



                    $("#page_content").on("click",".report-view-type button",function () {
                        let report_view_type = $(this).attr("data-type");
                        $(".summary,.details").addClass("uk-hidden");
                        $("."+report_view_type).removeClass("uk-hidden");

                    });

                });
            });
        });
    });


}]);