// admin access report
app.register.controller("admin_access_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Admin access report";
    let visible_columns = [];

    let loaded = 0;
    $scope.default_bank_id = "";
    $scope.salary_sheet_id = $routeParams.salary_sheet_id || "";
    Models.script_load("static/app/assets/js/ng-functions/sale-calculation.js",function () {
        Models.handlebars_resource(function () {
            $scope.$applyAsync(function () {
                Models.get_basic_info($http,$rootScope,function (basic_info) {


                    $scope.update_report = function(){
                        $scope.report_switch = 0;
                        let other = {
                            form_name:".report-form"
                        };

                        Models.request_sender($http,"get","admin_access_report",function (response) {
                            // console.log(response);
                            $scope.report_switch = 1;
                            $scope.rows = response.data;
                            $timeout(function () {
                                $scope.start_date = response.start_date;
                                $scope.end_date = response.end_date;
                                $scope.report_info = response.report_info;
                                $scope.print_time = response.print_time;

                                $scope.permission_menu_visible = function(element,permissions){
                                    let result = false;
                                    let id = $(element).attr("id");
                                    if (Models.filter_in_array(permissions,{value:id})){
                                        $(element).removeClass('uk-hidden');
                                        result = true;
                                    }
                                    return result;

                                };


                                $('.access-report-content').on("click",'.access-print-button',function () {
                                    $(".access-report-content ul.users > li").addClass('hidden-print');
                                    $(this).closest("li").removeClass('hidden-print');
                                    print();

                                });
                                let mailbox_instance = Models.mailbox_init();
                                mailbox_instance.init({
                                    // mailbox_2:false,
                                    // expandDependency: ".item-option",
                                    onExpand:function (element) {
                                        $('.access-print-button').addClass("uk-hidden");
                                        element.find(".access-data").html("<h4 class=''>Getting access data...</h4>");
                                        Models.request_sender($http,"get","get_admin_access_data",function (response) {
                                            $scope.permission_branches = response.data.estimate_branches;
                                            $scope.estimate_access_menus = Models.tree_maker(response.data.estimate_access_menus);
                                            element.find('.access-print-button').removeClass("uk-hidden");
                                            $timeout(function () {
                                                $(".access-content .access-permission-menus li").addClass("uk-hidden");
                                                $(".access-content .access-permission-branches li").addClass("uk-hidden");

                                                $(".access-content .access-permission-menus li").each(function () {
                                                    $scope.permission_menu_visible(this,response.data.access_menus);
                                                });

                                                $(".access-content .access-permission-branches li").each(function () {
                                                    if($scope.permission_menu_visible(this,response.data.access_branches)){
                                                        $(".access-content").find("#"+$(this).attr("data-type")).removeClass("uk-hidden");

                                                    }


                                                });

                                                element.find(".access-data").html($(".access-content").html());

                                                setTimeout(function() {
                                                    // reinitialize uikit margin
                                                    altair_uikit.reinitialize_grid_margin();
                                                },290);



                                            })
                                        },["'"+element.attr('data-id')+"'"])

                                    },
                                    onContact:function (element) {
                                        $('.access-print-button').addClass("uk-hidden");

                                    },


                                });


                            });
                        },[],other);

                    };

                    $scope.export_as_excel = function(){
                        let other = {
                            form_name:".report-form"
                        };
                        Models.request_sender($http,"get","admin_access_report",function (response) {
                            if (response.status){
                                Models.file_downloader($http,response,function () {

                                })
                            }
                        },[true],other);

                    };

                    Models.branch_finder($http,$rootScope,{
                        element:".report-branch-selectize",
                        onInitialize:function (instance) {
                            instance.addOption({
                                label:"All branch",
                                name:"All branch",
                                address:"",
                                value:"",
                            });

                            if (!$scope.salary_sheet_id){
                                instance.setValue(Models.logged_branch_id($rootScope));
                            }
                            else{
                                instance.setValue("");
                            }

                            $scope.update_report();
                        }
                    });

                    Models.controller_finder($http,$rootScope,{
                        element:".admin-selectize",
                        controller_type:'admin',
                        onInitialize:function () {

                        }
                    });
                    let options = {
                        type: "designation",
                        class_name: ".designation-chooser",
                        editable:false
                    };

                    Models.tag_chooser($http, $scope, function (element) {
                    }, options);

                    Models.custom_selectize(".profile-status-selectize",{
                        options:[
                            {
                                label:"Active",
                                value:"Active",
                            },
                            {
                                label:"Inactive",
                                value:"Inactive",
                            },

                        ],

                    });
                    Models.custom_selectize(".app-install-status-selectize",{
                        options:[
                            {
                                label:"Installed",
                                value:"Installed",
                            },
                            {
                                label:"Not installed",
                                value:"Not installed",
                            },

                        ],

                    });
                    Models.custom_selectize(".pay-structure-status-selectize",{
                        options:[
                            {
                                label:"Adjusted",
                                value:"Adjusted",
                            },
                            {
                                label:"Not set",
                                value:"Not set",
                            },

                        ],

                    });



                    Models.init_requirement();

                    $timeout(function () {
                        altair_uikit.reinitialize_grid_margin();


                    });

                    Models.report_content_copier();
                    
                    


                });
            });
        });
    });




}]);