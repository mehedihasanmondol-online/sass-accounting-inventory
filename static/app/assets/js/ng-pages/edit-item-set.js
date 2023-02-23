// add item_set
app.register.controller("edit_item_set",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {

    $scope.name = "";
    Models.get_basic_info($http,$rootScope,function () {
        Models.multiple_script_loader([
            "static/app/assets/js/ng-functions/item.js",
        ],function () {
            Models.item_resource(function () {
                Models.handlebars_resource(function () {
                    $scope.$applyAsync(function () {
                        Models.request_sender($http,"get","item_set_info",function (data) {
                            $scope.item_set = data;
                            $scope.total_units = 0;
                            $timeout(function () {
                                Models.init_requirement();

                                let wraper = $("[data-dynamic-fields]");
                                let template = $("#field_template_modal").html() || '';
                                let i = 0;

                                for (let set_unit of $scope.item_set.set_units){
                                    let output = Models.compiler(template,{
                                        index:i,
                                        id:set_unit.id,
                                        item_id:set_unit.item_id,
                                        quantity:set_unit.quantity,
                                        rate:set_unit.rate,
                                        delete_button:$scope.item_set.set_units.length - 1 !== i,
                                    });
                                    wraper.append(output);
                                    i++;
                                }
                                wraper.attr('dynamic-fields-counter',i);

                                altair_forms.dynamic_fields($(".items"),null,$scope.item_set.set_units.length,function (element,brand_new) {

                                    if (brand_new){
                                       $(element).find(".item-finder").removeAttr("data-default-value");
                                       $(element).find("input[name='quantity[]']").val(1);
                                    }
                                    Models.item_finder($http,$rootScope,{
                                        key_name:"only_item",
                                        dropDownAnimation:true,
                                    });

                                    altair_uikit.reinitialize_grid_margin();
                                    Models.init_requirement();

                                });

                                Models.qrcode_scanner($scope,{
                                    onScan:function (content) {
                                        Models.request_sender($http,"get","get_pos_scan_item",function (scan_response) {
                                            if (scan_response.status){
                                                let exist = 0;
                                                let blank_item = null;
                                                $(".items").find(".form_section select[name='item_id[]']").each(function () {
                                                    if ($(this).val() === scan_response.data.item_id){
                                                        exist++;
                                                    }

                                                    if ($(this).val() === ""){
                                                        blank_item = $(this);
                                                    }
                                                });

                                                if (!exist){
                                                    $rootScope["only_item"].items.push(scan_response.data);
                                                    if (!blank_item){
                                                        $(".btnSectionClone").click();
                                                    }

                                                    $timeout(function () {
                                                        let last_service_item = $("#items").find(".form_section:nth-last-of-type(1)");
                                                        let item_selectize = Models.get_selectize_instance(last_service_item.find("select[name='item_id[]']"));
                                                        if(blank_item){
                                                            item_selectize = Models.get_selectize_instance(blank_item);
                                                            item_selectize.addOption(Object.assign(scan_response.data,{
                                                                label:scan_response.data.name,
                                                                value:scan_response.data.item_id
                                                            }));
                                                        }
                                                        if (item_selectize){
                                                            item_selectize.setValue(scan_response.data.item_id);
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


                        },["'"+$routeParams.id+"'"]);

                    });
                })
            });
        });



    });

    $scope.submit = function () {
        let other = {
            form_name:".edit-item-set",
            data:{
                id:$routeParams.id
            }
        };
        Models.request_sender($http,"update","edit_item_set",function (data) {
            if (data.status){
                let url = "/item-sets";
                Models.add_action(data,$location,url);

            }
            // console.log(data);
        },[],other,$scope);
    };


}]);