// add item_set
app.register.controller("manufacture_workflow",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {

    $scope.name = "";
    $scope.shipping_advance_permission = 0;
    $scope.issue_date = moment().format("YYYY-MM-DD");
    $scope.template_id = $routeParams.template_id || 0;
    Models.get_basic_info($http,$rootScope,function () {
        Models.multiple_script_loader([
            "static/app/assets/js/custom/gantt_chart.js",
            "static/app/assets/js/pages/plugins_gantt_chart.js",
        ],function () {
            Models.handlebars_resource(function () {
                $scope.$applyAsync(function () {
                    Models.request_sender($http,"get","manufacture_template",function (template_data) {
                        $scope.template = template_data;
                        Models.request_sender($http,"get","manufacture_workflow_operations_data",function (operation_data) {

                            $scope.operation_data = operation_data.data;


                            $timeout(function () {
                                ganttData = [

                                ];
                                
                                operation_data.data.forEach(function (operation) {
                                    let gant_item = {
                                        name:operation.operation_name+Models.compiler($(".operation-toolbar-template").html(),{
                                            id:operation.id
                                        }),
                                        series:[]
                                    };
                                    
                                    operation.actions.forEach(function (action) {
                                        Object.assign(action,{
                                            start: moment(action.start_date).format("MM/DD/YYYY"),
                                            end: moment(action.end_date).format("MM/DD/YYYY"),
                                            color: action.status == 0 ? "#039BE5" : "#8BC34A",
                                            user_name: action.admin_name,
                                            user_avatar: action.admin_image,
                                        });

                                        gant_item.series.push({
                                            name:action.action_name,
                                            sub_series:[
                                                action
                                            ]
                                        });
                                    });

                                    ganttData.push(gant_item);

                                });

                                $scope.update_action = function(action_id,start_date,end_date){
                                    Models.request_sender($http,"update","update_workflow_action",function (response) {
                                        
                                    },[],{
                                        data:{
                                            id:action_id,
                                            start_date,
                                            end_date
                                        }
                                    })
                                };
                                altair_gantt.init({
                                    startDate: moment($scope.template.workflow_start_date).format("MM/DD/YYYY"),
                                    endDate: moment($scope.template.workflow_end_date).format("MM/DD/YYYY"),
                                    behavior: {
                                        clickable:true,
                                        onClick: function (data) {

                                            Models.confirm_positive(Models.compiler($(".operation-action-status-template").html(),data),
                                                function (modal) {
                                                    Models.request_sender($http,"update","update_workflow_action_status",function (response) {

                                                        if (response.status){
                                                            Models.notify("Status updated");
                                                            $route.reload();
                                                        }
                                                    },[],{
                                                        data:{
                                                            id:$(modal.dialog).find("select").attr("data-id"),

                                                        },
                                                        form_name:$(modal.dialog).find("form")
                                                    });

                                                },function () {

                                                },{
                                                    onModalShow:function (modal) {
                                                        $(modal.dialog).addClass('content-modal');
                                                        Models.custom_selectize(".action-status-selectize",{
                                                            options:[
                                                                {
                                                                    label:"Done",
                                                                    value:1,
                                                                },
                                                                {
                                                                    label:"Pending",
                                                                    value:0,
                                                                },

                                                            ],
                                                            onInitialize:function () {
                                                                this.setValue($(this.$input).attr("data-default-value"));
                                                            }
                                                        });
                                                        Models.init_requirement();

                                                    }
                                            });


                                        },
                                        onResize: function (data) {
                                            console.log(data)
                                            $scope.update_action(data.id,moment(data.start._d).format("YYYY-MM-DD"),moment(data.end._d).format("YYYY-MM-DD"));

                                        },
                                        onDrag: function (data) {
                                            $scope.update_action(data.id,moment(data.start._d).format("YYYY-MM-DD"),moment(data.end._d).format("YYYY-MM-DD"));
                                        }
                                    }
                                });

                            });
                        },["'"+$scope.template_id+"'"]);

                    },["'"+$scope.template_id+"'"]);
                })
            });

        });

    });

    $scope.add_operation = function(){

        let output = Models.compiler($(".operation-template").html(),{
            json_string:JSON.stringify({
                start_date:$scope.template.workflow_start_date,
                end_date:$scope.template.workflow_end_date,
            })
        });


        Models.confirm_positive(output,function (modal) {
            let other = {
                data:{
                    template_id:$scope.template_id,
                },
                form_name:$(modal.dialog).find("form")
            };

            Models.request_sender($http,"post","add_workflow_operation",function (data) {
                if (data.status){
                    Models.notify("Operation added");
                    $route.reload();

                }
            },[],other);
        },function () {

        },{
            onModalShow:function (modal) {
                $(modal.dialog).addClass('content-modal');
                altair_forms.dynamic_fields(null,null,null,function (element,brand_new) {

                    Models.controller_finder($http,$rootScope,{
                        key_name:"operators",
                        dropDownAnimation:true,
                        controller_type:"admin",
                    });

                    setTimeout(function () {
                        altair_uikit.reinitialize_grid_margin();
                    },300);
                    Models.init_requirement();

                });




            }
        });
    };

    $scope.copy = function(){
        let output = Models.compiler($(".clone-template").html(),{
            job_title:$scope.template.job_title,
            template_id:$scope.template.template_id,
            customer_id:$scope.template.customer_id
        });

        Models.confirm_positive(output,function (modal) {
            let other = {
                data:{
                    id:$scope.template_id,
                },
                form_name:$(modal.dialog).find("form")
            };

            Models.request_sender($http,"post","manufacture_template_copy",function (response) {
                if (response.status){
                    Models.notify("Cloned");
                    $location.path("manufacture-workflow/"+response.data.id);

                }
            },[],other);
        },function () {

        },{
            onModalShow:function (modal) {
                $(modal.dialog).addClass('content-modal');

                Models.customer_vendor_finder($http,$rootScope,{
                    key_name:'customer',
                    user_type:'customer',
                    element:".user-selector,.end-user-finder",
                    onInitialize:function (instance) {
                    }
                },$scope);

                setTimeout(function () {
                    altair_uikit.reinitialize_grid_margin();
                },300);
                Models.init_requirement();
            }
        });

        // Models.request_sender($http,"post","manufacture_template_copy",function (response) {
        //     Models.notify("Cloned");
        //     $location.path("manufacture-workflow/"+response.data.id);
        //
        // },["'"+$scope.template_id+"'"]);
    };
    $("#page_content").on("click",".operation-delete",function (e) {
        e.stopImmediatePropagation();
        e.preventDefault();
        Models.deleter($http,$rootScope,"manufacture_workflow_operations",$(e.target).attr("data-id"),function (response) {
            if (response.status){
                Models.notify("Operation deleted");
                $route.reload();
            }
        })
    });

    $("#page_content").on("click",".operation-edit",function (e) {
        e.stopImmediatePropagation();
        e.preventDefault();

        let operation_id = $(e.target).attr("data-id");
        let operation_info = Models.filter_in_array($scope.operation_data,{id:operation_id});
        let output = Models.compiler($(".operation-template").html(),{
            json_string:JSON.stringify({
                start_date:$scope.template.workflow_start_date,
                end_date:$scope.template.workflow_end_date,
            }),
            operation_name:operation_info.operation_name
        });

        Models.confirm_positive(output,function (modal) {
            let other = {
                data:{
                    id:operation_id,
                    template_id:$scope.template_id,
                },
                form_name:$(modal.dialog).find("form")
            };

            Models.request_sender($http,"update","edit_workflow_operation",function (data) {
                if (data.status){
                    Models.notify("Operation updated");
                    $route.reload();

                }
            },[],other);
        },function () {

        },{
            onModalShow:function (modal) {
                $(modal.dialog).addClass('content-modal');

                let wraper = $("[data-dynamic-fields]");
                let template = $("#field_template_modal").html() || '';
                let i = 0;


                let actions = operation_info.actions;

                for (let action of actions){
                    Object.assign(action,{
                        index:i,
                        workflow_start_date:action.start_date,
                        workflow_end_date:action.end_date,
                        delete_button:actions.length - 1 !== i,
                    });

                    let output = Models.compiler(template,action);
                    wraper.append(output);
                    i++;
                }
                wraper.attr('dynamic-fields-counter',i);

                altair_forms.dynamic_fields($(".items"),null,actions.length,function (element,brand_new) {

                    if (brand_new){
                        // $(element).find(".item-finder").removeAttr("data-default-value");
                        // $(element).find("input[name='quantity[]']").val(1);
                    }
                    Models.controller_finder($http,$rootScope,{
                        key_name:"operators",
                        dropDownAnimation:true,
                        controller_type:"admin",
                    });

                    setTimeout(function () {
                        altair_uikit.reinitialize_grid_margin();
                    },300);
                    Models.init_requirement();

                });
                setTimeout(function () {
                    altair_uikit.reinitialize_grid_margin();
                },300);
            }
        });

    });


}]);