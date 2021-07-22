//add business_category
app.register.controller("add_business_category",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.business_type_id = $routeParams.business_type_id;
    Models.get_basic_info($http,$rootScope,function () {
        // get settings model
        Models.request_sender($http,"get","get_document_element_maps",function (response) {
            if (response.status){

            }
            Models.get_document_types($http,$rootScope,function (document_types) {
                $scope.document_types = document_types;
                console.log(document_types);
                let model = [];
                // let settings_format = Models.settings_format();
                // for (let key in settings_format){
                //     model.push({
                //         key:key,
                //         name:Models.readable_text(key),
                //         structure:settings_format[key],
                //         info:settings_model[key]
                //     });
                // }
                // let template = $(".settings-template").html();
                // if (template !== undefined){
                //     $(".settings").html(Models.compiler(template,model));
                // }

                Models.custom_selectize(".account-map-selectize",{
                    onInitialize:function () {
                        let that = this;
                        Models.get_save_accounts_maps($rootScope,function (items) {
                            for (let item_info of items){
                                item_info.label = item_info.name;
                                item_info.value = item_info.id;
                                that.addOption(item_info);
                            }
                        });
                    },

                });
            });


        },[$scope.business_type_id]);
        $timeout(function () {
            Models.init_requirement();
        });

        $scope.submit = function () {
            let other_data = {
                form_name:".add-business-category"
            };

            let settings_data = {};
            // $(".setting-model-block").each(function () {
            //     let block = $(this);
            //     let block_data = 0;
            //     let data_type = block.attr("data-type");
            //     let data_key = block.attr("data-key");
            //     if (data_type === "json"){
            //         let setting_object = {};
            //         block.find(".json-key-line").each(function () {
            //             let key_line_elem = $(this).find(".uk-form-row");
            //             let line_key = key_line_elem.find("input").attr("name");
            //             let key_type = key_line_elem.attr("data-type");
            //             let key_value = "";
            //             if (key_type === "input"){
            //                 key_value = key_line_elem.find("input[type='text']").val();
            //             }
            //             else if(key_type === "switch"){
            //                 let checkbox = key_line_elem.find("input[type='checkbox']");
            //                 key_value = checkbox.prop("checked");
            //                 if (key_value){
            //                     key_value = 1;
            //                 }
            //                 else{
            //                     key_value = 0;
            //                 }
            //             }
            //             else if(key_type === "radios"){
            //                 let checkbox = key_line_elem.find("input[type='radio'][name='"+data_key+"']:checked");
            //                 key_value = checkbox.val();
            //             }
            //
            //             if (key_type === "radios"){
            //                 setting_object.active = key_value;
            //             }
            //             else{
            //                 setting_object[line_key] = key_value;
            //             }
            //
            //
            //         });
            //         block_data = setting_object;
            //     }
            //     else if(data_type === "switch"){
            //         let checkbox_elem = block.find("input[type='checkbox']");
            //         let value = checkbox_elem.prop("checked");
            //         if (value){
            //             value = 1;
            //         }
            //         else{
            //             value = 0;
            //         }
            //         block_data = value;
            //     }
            //     settings_data[data_key] = block_data;
            //
            //
            // });
            // other_data.data = {
            //     settings:JSON.stringify(settings_data)
            // };
            Models.request_sender($http,'post',"add_business_category",function (data) {
                // console.log(data);
                if (data.status){
                    let url = "/business-categories";
                    Models.add_action(data,$location,url);
                }

            },[],other_data);
        };
    });

}]);
