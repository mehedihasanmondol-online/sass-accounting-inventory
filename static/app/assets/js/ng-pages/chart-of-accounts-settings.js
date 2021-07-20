//Chart of accounts
app.register.controller("chart_of_accounts_settings",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.business_id = $routeParams.id;
    Models.handlebars_resource(function () {
        $scope.$applyAsync(function () {
            Models.get_basic_info($http,$rootScope,function () {
                Models.request_sender($http,"get","settings_business_category",function (data) {
                    // console.log(data);
                    $scope.data = data;

                    $timeout(function () {
                        let template = $(".chart-of-account-template").html();
                        if (template !== undefined){
                            let output = Models.compiler(template,$scope.data.primary_accounts);
                            $(".chart-of-accounts-content").html(output);
                            $("#chart_of_accounts_tabs").on("change.uk.tab",function (event,active_item) {
                                let parent_id = $(active_item).attr("data-id");
                                let secondary_accounts = Models.filter_in_array($scope.data.secondary_accounts,{
                                    parent_id: parent_id
                                },true);
                                let sub_category_template = $(".sub-category-template").html();
                                if (sub_category_template !== undefined){
                                    let sub_category_output = Models.compiler(sub_category_template,secondary_accounts);
                                    $("#chart_of_accounts_content li[data-id='"+parent_id+"']").html(sub_category_output);


                                    for (let child of secondary_accounts){
                                        let parent_id = child.id;

                                        Models.request_sender($http,"get","account_source_childes",function (response) {
                                            // console.log(response.data);
                                            if (response.data !== undefined){
                                                let grand_child_template = $(".grand-child-template").html();
                                                if (grand_child_template !== undefined){
                                                    let grand_child_output = Models.compiler(grand_child_template,response.data);
                                                    $("#chart_of_accounts_content .sub-category [data-id='"+parent_id+"']").html(grand_child_output);
                                                    for(let account of response.data){
                                                        let account_id = account.id;
                                                        let child_element = $("[data-grand-child-id='"+account_id+"']");

                                                        child_element.find(".account-info").data("account_info",account);
                                                    }

                                                }
                                            }
                                        },["'"+parent_id+"'"]);
                                    }

                                }
                            });

                            $("#page_content").on("click",".add-new-account-button",function () {
                                $(this).addClass("uk-hidden");
                                let form = $(this).next(".new-account-source-form").removeClass("uk-hidden");
                                altair_uikit.reinitialize_grid_margin();
                                Models.init_requirement();

                            });
                            $("#page_content").on("click",".cancel-button",function () {
                                let form = $(this).closest(".new-account-source-form").addClass("uk-hidden");
                                $(form).prev(".add-new-account-button").removeClass("uk-hidden");
                            });



                            $("#page_content").on('submit',".new-account-source-form",function (e) {
                                e.preventDefault();
                                let parent_id = $(this).closest(".sub-category").attr("data-sub-category-id");
                                let other = {
                                    form_name:this,
                                    data:{
                                        secondary_account_id: parent_id,
                                        business_type_id: $scope.business_id
                                    }
                                };
                                Models.request_sender($http,"post","accounts_type_add_from_chart_of_account",function (response) {

                                    if (response.status){
                                        Models.notify("New account saved");
                                        $(".cancel-button").click();

                                        let grand_child_template = $(".grand-child-template").html();
                                        if (grand_child_template !== undefined){
                                            let grand_child_output = Models.compiler(grand_child_template,[response.data]);
                                            let parent_container = $("#chart_of_accounts_content .sub-category [data-id='"+parent_id+"']");
                                            parent_container.append(grand_child_output);
                                            parent_container.find(".empty-message").remove();


                                        }

                                    }
                                },["'"+$scope.business_id+"'"],other);
                            });

                            $("#page_content").on("click",".edit",function () {
                                $(".grand-child").removeClass("active").click();
                                $(".grand-child .edit-content-area").empty();
                                let item_area = $(this).closest(".grand-child");
                                item_area.addClass("active");
                                let account_id = item_area.attr("data-grand-child-id");

                                let account_info = item_area.data("account_info");
                                let template = $(".account-type-edit-content").html();
                                if (template !== undefined){
                                    let output = Models.compiler(template,account_info);
                                    item_area.find(".edit-content-area").html(output);

                                    Models.init_requirement();
                                    altair_uikit.reinitialize_grid_margin();
                                }

                            });
                            $("#page_content").on("click",".delete",function () {
                                let item_area = $(this).closest(".grand-child");
                                let account_id = item_area.attr("data-grand-child-id");
                                Models.deleter($http,$rootScope,"accounts_heads",account_id,function (response) {
                                    if (response.status){
                                        item_area.remove();
                                        Models.notify("Deleted");
                                    }

                                });

                            });

                            $("#page_content").on("click",".edit-cancel-button",function () {
                                let item_area = $(this).closest(".grand-child");
                                item_area.removeClass("active");
                                item_area.find(".edit-content-area").empty()
                            });
                            $("#page_content").on("submit",".edit-account-source-form",function (e) {
                                e.preventDefault();
                                let item_area = $(this).closest(".grand-child");

                                let before_data = item_area.find(".account-info").data("account_info");

                                let id = before_data.id;
                                let other = {
                                    form_name:$(this),
                                    data:{
                                        id:id,
                                        source_type:"account",
                                        secondary_account_id:before_data.secondary_account_id,
                                        business_type_id:$scope.business_id,
                                        icon:before_data.source_icon,
                                    }
                                };
                                Models.request_sender($http,"update","edit_map_source",function (response) {
                                    if (response.status){
                                        item_area.find(".account-info .account-name").html(response.data.name);
                                        item_area.find(".account-info").data("account_info",response.data);
                                        // item_area.find(".account-info .account-comment").html(response.data.comment);
                                        Models.notify("Changed has been saved");
                                        $(".edit-account-source-form .edit-cancel-button").click();


                                    }
                                },[],other);
                            });


                        }
                    });

                },["'"+$scope.business_id+"'"]);



            });
        });
    });


}]);