// add item_set
app.register.controller("add_item_set",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {

    $scope.name = "";
    Models.get_basic_info($http,$rootScope,function () {
        Models.multiple_script_loader([
            "static/app/assets/js/ng-functions/document.js",
        ],function () {
            Models.item_resource(function () {
                Models.handlebars_resource(function () {
                    $scope.$applyAsync(function () {
                        Models.request_sender($http,"get","new_item_set_name",function (response) {
                            if (response.status){
                                $scope.name = response.data;

                            }
                            $timeout(function () {
                                Models.init_requirement();
                                altair_forms.dynamic_fields(null,null,null,function (element,brand_new) {
                                    altair_uikit.reinitialize_grid_margin();
                                    Models.init_requirement();
                                    Models.branch_item_finder($http,$rootScope,{
                                        key_name:"branch_item",
                                        dropDownAnimation:true,
                                        onChange:function (value,instance) {
                                            let option = Models.filter_in_array(Models.get_list_from_selectize(instance),{
                                                value
                                            });

                                            if (option){
                                                // $scope.$applyAsync(function () {
                                                //     $scope.fields_update(option);
                                                // });
                                            }
                                        }
                                    });

                                });

                                Models.qrcode_scanner($scope,{
                                    onScan:function (content) {
                                        Models.request_sender($http,"get","get_pos_scan_item",function (scan_response) {
                                            if (scan_response.status){
                                                let exist = 0;
                                                let blank_item = null;
                                                $(".items").find(".form_section select[name='branch_item_id[]']").each(function () {
                                                    if ($(this).val() === scan_response.data.branch_item_id){
                                                        exist++;
                                                    }

                                                    if ($(this).val() === ""){
                                                        blank_item = $(this);
                                                    }
                                                });

                                                if (!exist){
                                                    $rootScope["branch_item"].items.push(scan_response.data);
                                                    if (!blank_item){
                                                        $(".btnSectionClone").click();
                                                    }

                                                    $timeout(function () {
                                                        let last_service_item = $("#items").find(".form_section:nth-last-of-type(1)");
                                                        let item_selectize = Models.get_selectize_instance(last_service_item.find("select[name='branch_item_id[]']"));
                                                        if(blank_item){
                                                            item_selectize = Models.get_selectize_instance(blank_item);
                                                            item_selectize.addOption(Object.assign(scan_response.data,{
                                                                label:scan_response.data.name,
                                                                value:scan_response.data.branch_item_id
                                                            }));
                                                        }
                                                        if (item_selectize){
                                                            item_selectize.setValue(scan_response.data.branch_item_id);
                                                        }
                                                    },0);
                                                }




                                            }
                                        },["'"+content+"'"]);
                                    }
                                });


                                setTimeout(function() {
                                    // reinitialize uikit margin
                                    altair_uikit.reinitialize_grid_margin();
                                },290);

                            });

                        });


                    });
                })
            });
        });



    });

    $scope.submit = function () {
        let other = {
            form_name:".add-item-set"
        };
        Models.request_sender($http,"post","add_item_set",function (data) {
            if (data.status){
                let url = "/item-sets";
                Models.add_action(data,$location,url);

            }
            // console.log(data);
        },[],other,$scope);
    };
}]);