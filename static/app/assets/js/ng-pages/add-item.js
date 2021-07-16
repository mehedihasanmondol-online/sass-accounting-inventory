// add item
app.register.controller("add_item",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {
    $scope.vat_switch = 0;
    $scope.commission_switch = 0;
    $scope.labor_cost_switch = 0;
    $scope.rootScope = $rootScope;
    Models.dropify_resource(function () {
        Models.fancy_tree_resource(function () {
            $scope.$applyAsync(function () {
                Models.get_basic_info($http,$rootScope,function () {
                    Models.request_sender($http,"get","branches",function (response) {
                        if (response.data !== undefined){
                            $scope.permission_branches = response.data;
                            $timeout(function () {
                                altair_tree.tree_a(".access-permission-branches");
                            });
                        }
                    });


                    let invoice_bill_options = Models.software_setting_by_key("invoice_bill_options",$rootScope);
                    if (invoice_bill_options){
                        if (invoice_bill_options.vat == 1){
                            $scope.vat_switch = 1;
                        }
                        if (invoice_bill_options.commission == 1){
                            $scope.commission_switch = 1;
                        }
                        if (invoice_bill_options.labor_cost == 1){
                            $scope.labor_cost_switch = 1;
                        }

                    }
                    $timeout(function () {
                        Models.init_requirement();
                        Models.dropify();

                        altair_forms.dynamic_fields_2();

                        setTimeout(function() {
                            // reinitialize uikit margin
                            altair_uikit.reinitialize_grid_margin();
                        },290);
                        let options = {
                            type:"item_brand",
                            class_name:".brand-chooser",
                        };
                        Models.tag_chooser($http,$scope,function (element) {

                        },options);

                        options = {
                            type:"item_group",
                            class_name:".group-chooser",
                        };
                        Models.tag_chooser($http,$scope,function (element) {

                        },options);

                        options = {
                            type:"item_category",
                            class_name:".category-chooser",
                        };
                        Models.tag_chooser($http,$scope,function (element) {

                        },options);


                        $(".notification-switch").on('ifChecked', function(event){
                            $(".notification-amount-field").removeClass("uk-hidden");
                        });
                        $(".notification-switch").on('ifUnchecked', function(event){
                            $(".notification-amount-field").addClass("uk-hidden");
                        });
                        $("#first_in_first_out").on('change', function(event){
                            let status = $(this).prop("checked");
                            if (!status){
                                $(".average-price-day").removeClass("uk-hidden");
                            }
                            else{
                                $(".average-price-day").addClass("uk-hidden");
                            }
                        });
                        // Models.item_vat_adjustment($http,$rootScope);

                    });
                });
            });
        });

    });

    $scope.submit = function () {
        let other = {
            form_name:".add-item"
        };
        let tree = [
            {
                element_name: ".tree-radio",
                selected_name: "category",
                active_name: "parent"
            },
            {
                element_name:".access-permission-branches" ,
                selected_name:"permission_branches[]" ,
                active_name:"parent"
            }
        ];
        other.fancy_tree = tree;
        let vat_type = "flat";
        let vat_data_type = $(".vat-type .uk-active").attr("data-type");
        if (vat_data_type){
            if (vat_data_type === "percent"){
                vat_type = "percent";
            }
        }


        other.data = {
            vat_type:vat_type,
        };
        if (!$scope.vat_switch){
            other.data.vat_amount = 0;
        }
        if (!$scope.commission_switch){
            other.data.sale_commission_amount = 0;
            other.data.purchase_commission_amount = 0;
        }
        if (!$scope.labor_cost_switch){
            other.data.sale_labor_cost_amount = 0;
            other.data.purchase_labor_cost_amount = 0;
        }
        // sale labor cost type
        let sale_labor_cost_type = "flat";
        let sale_labor_cost_data_type = $(".sale-labor-cost-type .uk-active").attr("data-type");
        if (sale_labor_cost_data_type){
            if (sale_labor_cost_data_type === "percent"){
                sale_labor_cost_type = "percent";
            }
        }
        other.data.sale_labor_cost_type = sale_labor_cost_type;

        // purchase labor cost type
        let purchase_labor_cost_type = "flat";
        let purchase_labor_cost_data_type = $(".purchase-labor-cost-type .uk-active").attr("data-type");
        if (purchase_labor_cost_data_type){
            if (purchase_labor_cost_data_type === "percent"){
                purchase_labor_cost_type = "percent";
            }
        }

        other.data.purchase_labor_cost_type = purchase_labor_cost_type;

        // sale commission type
        let sale_commission_type = "flat";
        let sale_commission_data_type = $(".sale-commission-type .uk-active").attr("data-type");
        if (sale_commission_data_type){
            if (sale_commission_data_type === "percent"){
                sale_commission_type = "percent";
            }
        }

        other.data.sale_commission_type = sale_commission_type;

        // purchase commission type
        let purchase_commission_type = "flat";
        let purchase_commission_data_type = $(".purchase-commission-type .uk-active").attr("data-type");
        if (purchase_commission_data_type){
            if (purchase_commission_data_type === "percent"){
                purchase_commission_type = "percent";
            }
        }

        other.data.purchase_commission_type = purchase_commission_type;
        $scope.rootScope = $rootScope;
        Models.request_sender($http,"post","add_item",function (data) {
            if (data.status){
                let url = "/item/"+data.item_id;
                Models.add_action(data,$location,url);
                Models.insert_item_data_by_response_in_offline(data,$rootScope);

            }
            // console.log(data);
        },[],other,$scope);
    };
}]);