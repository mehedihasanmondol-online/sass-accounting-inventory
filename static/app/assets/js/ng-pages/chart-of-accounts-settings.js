//Chart of accounts
app.register.controller("chart_of_accounts_settings",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.business_type_id = $routeParams.id;

    Models.handlebars_resource(function () {
        $scope.$applyAsync(function () {
            Models.get_basic_info($http,$rootScope,function () {
                Models.request_sender($http,"other","document_type_options",function (response) {
                    $scope.document_types = response.data;
                    $timeout(function () {
                        let tab = UIkit.tab("#document_tabs_menu",{
                            target    : '>li:not(.uk-tab-responsive, .uk-disabled)',
                            connect   : "#document_tabs",
                            animation : false,
                            duration  : 200,
                            swiping   : true
                        });
                        tab.on('change.uk.tab',function (event,active) {
                            let id = active.attr("data-document-type-id");
                            let content_elem = $("#document_tabs [data-document-type-id='"+id+"']");
                            $("#document_tabs li").empty();
                            $scope.render_accounts(content_elem,id);
                        });
                        $scope.first_document_option_tab_load();
                    });
                });
                $scope.first_document_option_tab_load = function(){
                    $("#document_tabs_menu li:nth-child(1)").click();
                };
                $scope.selected_account_type_tab_load = function(){
                    $("#chart_of_accounts_tabs > li.uk-active:visible").click();
                };



                $("#page_content").on("click",".add-new-account-button",function (e) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    $(this).addClass("uk-hidden");
                    let form = $(this).next(".new-account-source-form").removeClass("uk-hidden");
                    altair_uikit.reinitialize_grid_margin();
                    Models.init_requirement();

                });
                $("#page_content").on("click",".cancel-button",function (e) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    let form = $(this).closest(".new-account-source-form").addClass("uk-hidden");
                    $(form).prev(".add-new-account-button").removeClass("uk-hidden");
                });
                $("#page_content").on("click",".map-cancel-button",function (e) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    let grand_child = $(this).closest(".grand-child");
                    let tab = grand_child.find('.uk-tab').find("li").eq(0);
                    tab.click();

                });



                $("#page_content").on("click",".default-map-button",function (e) {
                    let that = this;
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    let grand_child_id = $(this).closest(".grand-child").attr('data-grand-child-id');
                    let secondary_account_id = $(this).closest(".sub-category").attr('data-sub-category-id');
                    let document_type_option_id = $("#document_tabs > li.uk-active:visible").attr("data-document-type-id");

                    Models.request_sender($http,"update","update_accounts_default_map",function (response) {
                        if (response.status){
                            Models.add_action(response);
                            let secondary_element = $(that).closest('.sub-category').find(".grand-child").removeClass('default-map');
                            $(that).closest(".grand-child").addClass('default-map');
                            let dropdown = $(that).closest(".grand-child").find('.uk-dropdown');
                            if (dropdown.find(".remove-default-map").length){
                                dropdown.find(".remove-default-map").attr('data-id',response.id);
                            }
                            else{
                                let template = $(".default-map-remover-template").html();
                                if (template !== undefined){
                                    dropdown.find(".uk-nav-dropdown").append(Models.compiler(template,{
                                        default_map_id:response.id
                                    }));
                                }
                            }
                        }
                    },[],{
                        data:{
                            account_id:grand_child_id,
                            secondary_account_id,
                            document_type_option_id,
                            business_type_id:$scope.business_type_id
                        }
                    });

                });



                $("#page_content").on('submit',".new-account-source-form",function (e) {
                    e.stopImmediatePropagation();
                    e.preventDefault();
                    let parent_id = $(this).closest(".sub-category").attr("data-sub-category-id");
                    let map_exist = $(this).closest(".sub-category").attr("data-map-exist");
                    let grand_parent_name = $("#chart_of_accounts_tabs > li.uk-active:visible > a").text().trim();
                    let parent_name = $(this).closest(".sub-category").find('.sub-category-name').text().trim();
                    let other = {
                        form_name:this,
                        data:{
                            secondary_account_id: parent_id,
                            business_type_id: $scope.business_type_id
                        }
                    };

                    Models.request_sender($http,"post","accounts_type_add_from_chart_of_account",function (response) {

                        if (response.status){
                            Models.notify("New account saved");
                            $(".cancel-button").click();

                            response.data.grand_parent_name = grand_parent_name;
                            response.data.parent_name = parent_name;

                            $scope.accounts_types_data.push(response.data);
                            let grand_child_template = $(".grand-child-template").html();
                            if (grand_child_template !== undefined){
                                response.data.document_element_assign = '0';
                                let grand_child_output = Models.compiler(grand_child_template,[response.data]);
                                let parent_container = $("#chart_of_accounts_content .sub-category [data-id='"+parent_id+"']");

                                parent_container.append(grand_child_output);
                                parent_container.find(".empty-message").remove();

                                $(".grand-child[data-grand-child-id='"+response.data.id+"']").find(".account-info").data("account_info",response.data);


                                $scope.map_selectize_initiate();


                            }

                        }
                    },["'"+$scope.business_type_id+"'"],other);
                });
                $("#page_content").on('submit',".map-form",function (e) {
                    e.stopImmediatePropagation();
                    e.preventDefault();
                    let document_type_option_id = $("#document_tabs > li.uk-active:visible").attr("data-document-type-id");
                    let other = {
                        form_name:this,
                        data:{
                            business_type_id: $scope.business_type_id,
                            document_type_option_id: document_type_option_id
                        }
                    };
                    Models.request_sender($http,"post","accounts_head_map",function (response) {

                        if (response.status){
                            Models.notify("Map saved");
                            // $(".map-cancel-button").click();


                        }
                    },[],other);
                });


                $("#page_content").on("click",".edit",function (e) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    if ($(this).hasClass('group-action')){
                        let account_id = $(this).closest('.sub-category').attr('data-sub-category-id');

                        let parent_id = $("#chart_of_accounts_tabs > li.uk-active:visible").attr("data-id");
                        let parent_name = $("#chart_of_accounts_tabs > li.uk-active:visible > a").text();

                        Models.request_sender($http,"get",'secondary_account_info',function (response) {

                            if (response.id !== undefined){
                                response.heading = 'Edit group of '+parent_name;
                                let template = $(".add-type-form-template").html();
                                if (template !== undefined){
                                    let output = Models.compiler(template,response);
                                    Models.confirm_positive(output,function (modal) {
                                        let other = {
                                            data:{
                                                parent_id:parent_id,
                                                id:account_id,
                                                business_type_id:$scope.business_type_id,
                                            },
                                            form_name:$(modal.dialog).find("form")
                                        };

                                        Models.request_sender($http,"update","edit_map_source",function (data) {
                                            if (data.status){

                                                Models.notify("Group updated");
                                                let index = Models.index_number($scope.data.secondary_accounts,'id',account_id);
                                                if (index !== -1){
                                                    $scope.data.secondary_accounts[index] = data.data;
                                                }
                                                $scope.selected_account_type_tab_load();

                                            }
                                        },["'account'"],other);
                                    },function () {

                                    },{
                                        onModalShow:function (modal) {
                                            $(modal.dialog).addClass('content-modal');
                                            Models.init_requirement();

                                        }
                                    });
                                }
                            }
                        },[account_id]);

                    }
                    else{
                        $(".grand-child").removeClass("active").click();
                        $(".grand-child .edit-content-area").empty();
                        let item_area = $(this).closest(".grand-child");
                        item_area.addClass("active");
                        let account_id = item_area.attr("data-grand-child-id");

                        let account_info = item_area.find(".account-info").data("account_info");
                        console.log(account_info);
                        let template = $(".account-type-edit-content").html();
                        if (template !== undefined){
                            let output = Models.compiler(template,account_info);
                            item_area.find(".edit-content-area").html(output);
                            $scope.bank_type_initiate();
                            Models.init_requirement();
                            altair_uikit.reinitialize_grid_margin();
                        }
                    }


                });

                $("#page_content").on("click",".delete",function (e) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    if ($(this).hasClass('group-action')){
                        let item_area = $(this).closest(".sub-category");
                        let account_id = item_area.attr("data-sub-category-id");

                        Models.deleter($http,$rootScope,"secondary_accounts",account_id,function (response) {
                            if (response.status){
                                item_area.remove();
                                Models.notify("Deleted");
                                let index = Models.index_number($scope.data.secondary_accounts,'id',account_id);
                                if (index !== -1){
                                    $scope.data.secondary_accounts.splice(index,1);
                                }
                                $scope.selected_account_type_tab_load();
                            }

                        });
                    }
                    else{
                        let item_area = $(this).closest(".grand-child");
                        let account_id = item_area.attr("data-grand-child-id");
                        Models.deleter($http,$rootScope,"accounts_heads",account_id,function (response) {
                            if (response.status){
                                item_area.remove();
                                Models.notify("Deleted");
                            }

                        });
                    }


                });



                $("#page_content").on("click",".edit-cancel-button",function (e) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    let item_area = $(this).closest(".grand-child");
                    item_area.removeClass("active");
                    item_area.find(".edit-content-area").empty()
                });
                $("#page_content").on("click",".remove-default-map",function (e) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    let map_id = $(this).attr("data-id");
                    let that = $(this);

                    Models.request_sender($http,"other","remove_default_map",function (response) {
                        if (response.status){
                            that.closest(".grand-child").removeClass("default-map");
                            that.closest("li").remove();
                        }
                    },["'"+map_id+"'"]);
                });

                $("#page_content").on("click",".map-remove-element",function (e) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    let map_id = $(this).attr("data-id");
                    let that = $(this);
                    let parent_form = that.closest(".map-form");

                    Models.request_sender($http,"other","remove_map",function (response) {
                        if (response.status){
                            let transaction_method_selectize = Models.get_selectize_instance(parent_form.find("select.transaction-method-selectize"));
                            let account_head_selectize = Models.get_selectize_instance(parent_form.find("select.account-head-selectize").eq(1));
                            if (transaction_method_selectize){
                                transaction_method_selectize.clear();
                            }
                            if (account_head_selectize){
                                account_head_selectize.clear();
                            }

                            let transaction_type_selectize = null;
                            parent_form.find("select.transaction-type-selectize").each(function () {
                                let transaction_type_selectize = Models.get_selectize_instance(this);
                                if (transaction_type_selectize){
                                    transaction_type_selectize.clear();
                                }
                            });



                        }
                    },["'"+map_id+"'"]);
                });




                $("#page_content").on("click","#add_type",function (e) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    let template = $(".add-type-form-template").html();
                    if (template !== undefined){
                        let output = Models.compiler(template,{
                            heading:"Add type"
                        });
                        Models.confirm_positive(output,function (modal) {
                            let other = {
                                data:{
                                    parent_id:'start',
                                    business_type_id:$scope.business_type_id,
                                },
                                form_name:$(modal.dialog).find("form")
                            };

                            Models.request_sender($http,"post","add_map_source",function (data) {
                                if (data.status){
                                    $scope.first_document_option_tab_load();
                                    Models.notify("New type added");

                                }
                            },["'account'"],other);
                        },function () {

                        },{
                            onModalShow:function (modal) {
                                $(modal.dialog).addClass('content-modal');
                                Models.init_requirement();

                                // console.log($scope.business_type_id);
                            }
                        });
                    }
                });

                $("#page_content").on("click","#add_group",function (e) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    let parent_id = $("#chart_of_accounts_tabs > li.uk-active:visible").attr("data-id");
                    let parent_name = $("#chart_of_accounts_tabs > li.uk-active:visible > a").text();

                    let template = $(".add-type-form-template").html();
                    if (template !== undefined){
                        let output = Models.compiler(template,{
                            heading: "Add group of "+ parent_name
                        });
                        Models.confirm_positive(output,function (modal) {
                            let other = {
                                data:{
                                    parent_id:parent_id,
                                    business_type_id:$scope.business_type_id,
                                },
                                form_name:$(modal.dialog).find("form")
                            };

                            Models.request_sender($http,"post","add_map_source",function (data) {
                                if (data.status){
                                    $scope.data.secondary_accounts.push(data.data);
                                    $scope.selected_account_type_tab_load();
                                    Models.notify("New group added");

                                }
                            },["'account'"],other);
                        },function () {

                        },{
                            onModalShow:function (modal) {
                                $(modal.dialog).addClass('content-modal');
                                Models.init_requirement();

                            }
                        });
                    }
                });


                $("#page_content").on("submit",".edit-account-source-form",function (e) {
                    e.stopImmediatePropagation();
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
                            business_type_id:$scope.business_type_id,
                            icon:before_data.source_icon,
                        }
                    };
                    Models.request_sender($http,"update","edit_map_source",function (response) {
                        if (response.status){
                            item_area.find(".account-info .account-name").html(response.data.name);
                            item_area.find(".account-info .account-comment").html(response.data.description);
                            item_area.find(".account-info").data("account_info",response.data);
                            Models.notify("Changed has been saved");
                            $(".edit-account-source-form .edit-cancel-button").click();


                        }
                    },[],other);
                });

                $("#page_content").on("ifChecked ifUnchecked",".branch-bank-assign",function (e) {
                    e.stopImmediatePropagation();
                    let status = e.type === 'ifChecked' ? 1 : 0;

                    let item_area = $(this).closest(".grand-child");

                    let before_data = item_area.find(".account-info").data("account_info");

                    let id = item_area.attr('data-grand-child-id');
                    let other = {
                        data:{
                            id,
                            status
                        }
                    };
                    Models.request_sender($http,"update","branch_bank_assign",function (response) {
                        if (response.status){
                            Models.notify("Changed has been saved");
                        }
                    },[],other);
                });


                $scope.accounts_types_data = [];

                $scope.map_selectize_initiate = function(){
                    Models.custom_selectize(".transaction-method-selectize",{
                        options:Models.transaction_methods(),
                        onInitialize:function () {
                            this.setValue('accural');
                            this.setValue($(this.$input).attr("data-default-value"));
                        }
                    });

                    Models.accounts_selectize({
                        element:".account-head-selectize",
                        data: $scope.accounts_types_data
                    });
                     Models.custom_selectize(".transaction-type-selectize",{
                        options:[
                            {
                                label:"Credit",
                                value:"credit"
                            },
                            {
                                label:"Debit",
                                value:"debit"
                            },

                        ],
                        onInitialize:function () {
                            this.setValue($(this.$input).attr("data-default-value"));
                        }
                    });

                };
                $scope.bank_type_initiate = function(){
                    Models.custom_selectize(".bank-type-selectize",{
                        onInitialize:function () {
                            let instance = this;
                            Models.get_bank_cash_types($http,$rootScope,function (types) {
                                for (let item of types){
                                    instance.addOption({
                                        label:item.name,
                                        value:item.label
                                    });
                                }
                                if ($(instance.$input).attr("data-default-value") !== undefined){
                                    instance.setValue($(instance.$input).attr("data-default-value"));
                                }
                            })
                        }
                    });
                };

                $scope.render_accounts = function(container_elem,document_type_option_id){
                    Models.request_sender($http,"get","settings_business_category",function (data) {
                        // console.log(data);
                        $scope.data = data;
                        

                        Models.request_sender($http,"get","accounts_types_data",function (accounts_response) {
                            $scope.accounts_types_data = accounts_response.data;
                            $timeout(function () {
                                if ($scope.data.primary_accounts.length){
                                    let template = $(".chart-of-account-template").html();
                                    if (template !== undefined){
                                        let output = Models.compiler(template,$scope.data.primary_accounts);
                                        $(container_elem).html("<div class='chart-of-accounts-content'>"+output+"</div>");


                                        $("#chart_of_accounts_tabs li .uk-button-dropdown").click(function (e) {
                                             e.stopPropagation();
                                             e.preventDefault();
                                             let target = $(e.target).hasClass('type-action') ? $(e.target) : $(e.target).closest("a.type-action").length ? $(e.target).closest("a.type-action") : null;
                                             if (target && target.hasClass('edit')){
                                                 let account_id = $(target).closest('li.type-tab').attr('data-id');

                                                 Models.request_sender($http,"get",'primary_account_info',function (response) {

                                                     if (response.id !== undefined){
                                                         response.heading = "Edit type";
                                                         let template = $(".add-type-form-template").html();
                                                         if (template !== undefined){
                                                             let output = Models.compiler(template,response);
                                                             Models.confirm_positive(output,function (modal) {
                                                                 let other = {
                                                                     data:{
                                                                         parent_id:0,
                                                                         id:account_id,
                                                                         business_type_id:$scope.business_type_id,
                                                                     },
                                                                     form_name:$(modal.dialog).find("form")
                                                                 };

                                                                 Models.request_sender($http,"update","edit_map_source",function (data) {
                                                                     if (data.status){
                                                                         $scope.first_document_option_tab_load();
                                                                         Models.notify("Type updated");

                                                                     }
                                                                 },["'account'"],other);
                                                             },function () {

                                                             },{
                                                                 onModalShow:function (modal) {
                                                                     $(modal.dialog).addClass('content-modal');
                                                                     Models.init_requirement();

                                                                 }
                                                             });
                                                         }
                                                     }
                                                 },[account_id]);

                                             }
                                             else if (target && target.hasClass('delete')){
                                                 let account_id = $(target).closest('li.type-tab').attr('data-id');
                                                 Models.deleter($http,$rootScope,'primary_accounts',account_id,function (response) {
                                                     if (response.status){
                                                         Models.add_action(response);
                                                         $scope.first_document_option_tab_load();
                                                     }
                                                 })
                                             }

                                        });
                                        $("#chart_of_accounts_tabs").on("change.uk.tab",function (event,active_item) {
                                            let parent_id = $(active_item).attr("data-id");
                                            let document_type_option_id = $("#document_tabs > li.uk-active:visible").attr("data-document-type-id");

                                            let secondary_accounts = Models.filter_in_array($scope.data.secondary_accounts,{
                                                parent_id: parent_id
                                            },true);
                                            let sub_category_template = $(".sub-category-template").html();
                                            if (sub_category_template !== undefined){
                                                let sub_category_output = Models.compiler(sub_category_template,secondary_accounts);
                                                $("#chart_of_accounts_content li[data-id='"+parent_id+"']").html(sub_category_output);


                                                for (let child of secondary_accounts){
                                                    let parent_id = child.id;

                                                    Models.request_sender($http,"get","account_source_childes_with_elements",function (response) {
                                                        // console.log(response);
                                                        if (response.data !== undefined){
                                                            let account_ids = [];
                                                            for(let account of response.data){
                                                                account_ids.push(account.id);
                                                            }

                                                            Models.request_sender($http,"get","accounts_head_maps",function (map_response) {
                                                                if (map_response.status){
                                                                    let grand_child_template = $(".grand-child-template").html();
                                                                    if (grand_child_template !== undefined){
                                                                        let available_default_maps = Models.filter_in_array(map_response.data,{accounts_head_map_id:null},true,true);
                                                                        for(let account of response.data){
                                                                            for (let element of account.elements){
                                                                                element.map = Models.filter_in_array(map_response.data,{
                                                                                    account_id:account.id,
                                                                                    document_element_id:element.document_element_id,
                                                                                    document_type_option_id:document_type_option_id
                                                                                });
                                                                            }

                                                                            let default_map = false;
                                                                            let filter_default_map = Models.filter_in_array(available_default_maps,{account_id:account.id});
                                                                            if (filter_default_map){
                                                                                default_map = true;
                                                                            }

                                                                            account.accounts_head_map_id = default_map;
                                                                            account.default_map_id = filter_default_map ? filter_default_map.default_map_id : 0;

                                                                        }


                                                                        let grand_child_output = Models.compiler(grand_child_template,response.data);
                                                                        $("#chart_of_accounts_content .sub-category [data-id='"+parent_id+"']").html(grand_child_output);
                                                                        for(let account of response.data){
                                                                            let account_id = account.id;

                                                                            let child_element = $("[data-grand-child-id='"+account_id+"']");
                                                                            child_element.find(".account-info").data("account_info",account);

                                                                        }
                                                                        altair_md.checkbox_radio();

                                                                    }

                                                                    $scope.map_selectize_initiate();



                                                                }

                                                            },["'"+account_ids+"'",document_type_option_id]);




                                                        }
                                                        $scope.bank_type_initiate();
                                                    },["'"+parent_id+"'",document_type_option_id]);
                                                }

                                            }

                                            if (!secondary_accounts.length){
                                                $("#chart_of_accounts_content > li.uk-active:visible").html(Models.compiler($(".empty-group-template").html(),{}));
                                            }
                                        });


                                    }
                                }
                                else{
                                    $(container_elem).html(Models.compiler($(".empty-type-template").html(),{id:$scope.data.id}));
                                }

                            });

                        },[$scope.business_type_id]);




                    },["'"+$scope.business_type_id+"'",document_type_option_id]);

                };



            });
        });
    });


}]);