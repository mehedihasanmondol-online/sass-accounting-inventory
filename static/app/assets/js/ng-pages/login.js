// login
app.register.controller("login",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {
    let elements,body,page_content;
    let page_name = Models.page_name($location);
    $timeout(function () {
        elements = $("#header_main,#sidebar_main");
        body = $("body");
        page_content = $("#page_content");
        elements.addClass("uk-hidden");
        page_content.removeAttr("id");
        body.addClass("login_page login_page_v2");

        Models.init_requirement();
        $scope.login_card_in_middle = function () {
            let height_of_window = $(window).height();
            let card_height = $(".uk-container-center").closest("div").outerHeight();
            if (height_of_window > card_height){
                let net_height = height_of_window - card_height;
                if (Models.is_divisional(net_height,2)){
                    let one_side_height = net_height / 2;
                    // $(".login_page").css({
                    //     padding:one_side_height+"px 24px"
                    // });

                    $(".login_page").addClass("middle-padding");
                    $(".dynamic-class").append(" .login_page.middle-padding{padding:"+one_side_height+"px 24px} ");

                }
            }
        };
        $scope.login_card_in_middle();

        $(window).resize(function () {
            if ($(".login_page_info ").length){
                $scope.login_card_in_middle();
            }
        });

    });
    $scope.login = function () {
        let others = {
            form_name: ".login-form"
        };
        Models.request_sender($http,"get","login",function (data) {
            // console.log(data);
            if (data.status){
                $(".login_page").removeClass("middle-padding");

                if (data.redirect_url !== undefined){
                    window.location = data.redirect_url;
                    return true;
                }

                $rootScope.basic_info = data.basic_info;
                $rootScope.main_menus = undefined;

                let logged_user = $rootScope.basic_info.logged_user;
                let member_id = logged_user.member_id;

                $scope.main_menu_switch = 0;
                service.main_menu_reload();
                $rootScope.logged_user_type = Models.logged_user_type($rootScope);

                if ($rootScope.logged_user_type !== 'system_designer'){
                    if ($rootScope.basic_info.software_info.app_active_status == 3){
                        window.location = '/suspend-domain.php';
                        return;
                    }
                    else if ($rootScope.basic_info.software_info.app_active_status == 0){
                        window.location = '/unregister-domain.php';
                        return;
                    }

                }

                let branch_selectize = $(".branch-selectize").get(0).selectize;
                let available_branches = $rootScope.basic_info.branches;
                branch_selectize.clear("silent");
                branch_selectize.clearOptions();

                for (let branch of available_branches){
                    branch.label = branch.name;
                    branch.value = branch.branch_id;
                    branch_selectize.addOption(branch);
                }
                let last_active_branch = $rootScope.basic_info.last_activate_branch;
                branch_selectize.setValue(last_active_branch);
                $(".sidebar_actions").removeClass("uk-hidden");

                elements.removeClass("uk-hidden");
                page_content.attr("id","page_content");
                body.removeClass("login_page login_page_v2");

                let redirect_page = "/profile/"+member_id;
                if (data.last_routed_page){
                    redirect_page = data.last_routed_page;
                }
                $location.path(redirect_page);


                altair_main_sidebar.init();
                $timeout(function () {
                    let offline_settings = Models.user_setting_by_key("offline",$rootScope);
                    if (offline_settings && Models.connection && Models.offline_switch){
                        ///if logged user available then preparing offline notice on
                        if (Models.logged_user_id($rootScope) && Number(offline_settings.active)){
                            Models.main_header_status(1, "Preparing for offline mode...");
                        }
                    }
                });


            }

        },[],others);
    }

}]);

