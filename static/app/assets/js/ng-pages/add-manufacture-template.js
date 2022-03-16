// Add manufacture template
app.register.controller("add_manufacture_template",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function () {
        $scope.software_info = Models.software_info($rootScope);

        Models.multiple_script_loader([
            "static/app/assets/js/ng-functions/document.js",
        ],function () {
            Models.handlebars_resource(function () {
                $scope.$applyAsync(function () {

                    $scope.line_initialize = function(){
                        let size_switch = Models.software_setting_by_key('item_additional_fields',$rootScope).size;
                        Models.custom_selectize(".document-service-unit",{});

                        Models.custom_selectize(".document-service-size",{});

                        Models.branch_item_finder($http,$rootScope,{
                            key_name:'branch_item',
                            document_type:'',
                            shortcut_tooltip:false,
                            onChange:function (value,instance) {
                                let list = Models.get_list_from_selectize(instance);
                                // filter this item info
                                let item_info = Models.custom_filter(list,"branch_item_id",value);
                                let this_service = $(instance.$input).closest(".service-item");
                                let this_unit_selecter = Models.get_selectize_instance(this_service.find(".document-service-unit"));
                                let this_size_selecter = Models.get_selectize_instance(this_service.find(".document-service-size"));

                                if (this_unit_selecter){
                                    if (item_info !== undefined){
                                        Models.item_sizes($http,item_info,function (sizes) {
                                            Models.item_units($http,item_info,function (units) {
                                                //কোন একটা অজানা কারনে একবার clear করলে হয়না । তাই দুইবার  clear করা হয়েছে।
                                                this_unit_selecter.clearOptions();
                                                this_unit_selecter.clearOptions();
                                                if (size_switch){
                                                    this_size_selecter.clearOptions();
                                                    this_size_selecter.clearOptions();
                                                }


                                                let i=0;
                                                for (let item of units){
                                                    item.label = item.unit_name;
                                                    item.value = item.id;
                                                    this_unit_selecter.addOption(item);
                                                    if (i===0){
                                                        this_unit_selecter.setValue(item.id,"silent");
                                                    }
                                                    i++;
                                                }

                                                if (size_switch) {
                                                    i = 0;

                                                    for (let item of sizes) {
                                                        item.label = item.size;
                                                        item.value = item.branch_item_size_id;
                                                        this_size_selecter.addOption(item);
                                                        if (i === 0) {
                                                            this_size_selecter.setValue(item.branch_item_size_id, "silent");
                                                        }
                                                        i++;
                                                    }
                                                }


                                                /// if default value available
                                                if (instance.getValue() === $(instance.$input).attr("data-default-value")){
                                                    let default_unit_id = $(this_unit_selecter.$input).attr("data-default-value");
                                                    if (default_unit_id !== undefined){
                                                        this_unit_selecter.setValue(default_unit_id,"silent");
                                                    }

                                                    if (size_switch) {
                                                        let default_size_id = $(this_size_selecter.$input).attr("data-default-value");
                                                        if (default_size_id !== undefined) {
                                                            this_size_selecter.setValue(default_size_id, "silent");
                                                        }
                                                    }
                                                }
                                            });
                                        });


                                    }
                                }

                            }
                        },$scope);
                    };
                    altair_forms.dynamic_fields(null,null,0,function (element) {
                        $scope.line_initialize();
                        Models.init_requirement();
                    });
                });
            });
        });

    });


    $scope.submit = function () {
        let other_data = {
            form_name:".add-branch",
        };
        Models.request_sender($http,'post',"add_show_room",function (data) {
            if (data.status){
                let url = "/show-room/"+data.member_id;
                Models.add_action(data,$location,url);
            }

        },[],other_data)
    };


}]);
