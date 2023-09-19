// add item_set
app.register.controller("add_lc_shipment",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {

    $scope.name = "";
    $scope.shipping_advance_permission = 0;
    Models.get_basic_info($http,$rootScope,function () {
        Models.multiple_script_loader([
            "static/app/assets/js/ng-functions/document.js",
        ],function () {
            Models.item_resource(function () {
                Models.handlebars_resource(function () {
                    $scope.$applyAsync(function () {
                        $scope.shipping_advance_permission = Models.permission_of_part("shipping_advance_fields",$rootScope);

                        Models.request_sender($http,"get","new_lc_shipment_name",function (response) {
                            if (response.status){
                                $scope.name = response.data;

                            }
                            $timeout(function () {
                                Models.init_requirement();
                                altair_forms.dynamic_fields(null,null,null,function (element,brand_new) {
                                    altair_uikit.reinitialize_grid_margin();
                                    Models.init_requirement();

                                    Models.item_finder($http,$rootScope,{
                                        key_name:"only_item",
                                        dropDownAnimation:true,
                                        create:true,
                                        onChange:function (value,instance) {
                                            $(instance.$input).closest(".form_section").find("input[name='unit_id[]']").val(0);
                                            let option = Models.filter_in_array(Models.get_list_from_selectize(instance),{value});
                                            if (option){
                                                $(instance.$input).closest(".form_section").find("input[name='unit_id[]']").val(option.default_unit_id);
                                            }
                                        }
                                    });


                                });

                                $("#page_content").on("click",".btnSectionCopy",function () {
                                    let row = $(this).closest(".form_section");
                                    let clean_row = row.clone();
                                    clean_row.find("[name='unit_id[]'],[name='time[]']").val("").end();
                                    clean_row.find(".selectize-control.item-finder").remove().end();
                                    clean_row.find("select.item-finder").removeClass("selectized");
                                    let item_id = clean_row.find("select.item-finder").val();
                                    clean_row.find("select.item-finder").removeAttr("data-default-value");
                                    clean_row.find("select.item-finder option").val("").text("Item");
                                    clean_row.addClass('new-copy');

                                    // for (let i=1;i<=Number($(".copy-amount").val());i++){
                                    //     row.after(clean_row);
                                    // }
                                    row.after(clean_row);

                                    Models.item_finder($http,$rootScope,{
                                        key_name:"only_item",
                                        create:true,
                                        dropDownAnimation:true,
                                        onInitialize:function(instance){
                                            instance.setValue(item_id);
                                            // instance.updatePlaceholder("Item");
                                        },
                                        onChange:function (value,instance) {
                                            $(instance.$input).closest(".form_section").find("input[name='unit_id[]']").val(0);
                                            let option = Models.filter_in_array(Models.get_list_from_selectize(instance),{value});
                                            if (option){
                                                $(instance.$input).closest(".form_section").find("input[name='unit_id[]']").val(option.default_unit_id);
                                            }
                                        }
                                    });
                                    row.find('.btnSectionClone').replaceWith('<a href="#" class="btnSectionRemove"><i class="material-icons md-24">&#xE872;</i></a>');

                                    altair_uikit.reinitialize_grid_margin();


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
            form_name:".add-shipment"
        };
        Models.request_sender($http,"post","add_lc_shipment",function (data) {
            if (data.status){
                let url = "/lc-shipments";
                Models.add_action(data,$location,url);

            }
            // console.log(data);
        },[],other,$scope);
    };
}]);