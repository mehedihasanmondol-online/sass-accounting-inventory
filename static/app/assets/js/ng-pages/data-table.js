// data tables
app.register.controller("data_table",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.list_of_add_buttons = function () {
        let data = [
            {
                link:"add-item",
                name:"Add item",
                label:"items"
            },
            {
                link:"chart-of-accounts",
                name:"Add Bank cash",
                label:"bank-cashes"
            },


            {
                link:"add-item",
                name:"Add item",
                label:"branch-items"
            },

            {
                link:"add-customer",
                name:"Add customer",
                label:"customers"
            },
            {
                link:"add-distributor",
                name:"Add distributor",
                label:"distributors"
            },

            {
                link:"add-vendor",
                name:"Add vendor",
                label:"vendors"
            },
            {
                link:"add-company",
                name:"Add company",
                label:"companies"
            },
            {
                link:"add-transport",
                name:"Add transport",
                label:"transports"
            },
            {
                link:"add-special-item",
                name:"Add special item",
                label:"special-items"
            },
            {
                link:"add-business-category",
                name:"Add business category",
                label:"business-categories"
            },
            {
                link:"add-accounts-map",
                name:"Add accounts map",
                label:"accounts-maps"
            },
            {
                link:"add-accounts-category",
                name:"Add accounts category",
                label:"accounts-categories"
            },
            {
                link:"add-new-dynamic-page",
                name:"Add new page",
                label:"dynamic-page-manager"
            },
            {
                link:"add-new-blog",
                name:"Blog",
                label:"blog-manager"
            },
            {
                link:"add-shift",
                name:"Shift",
                label:"shifts"
            },


            {
                link:"add-new-video",
                name:"Add new video",
                label:"video-manager"
            },
            {
                link:"add-manufacture-template",
                name:"Add new BOM",
                label:"manufacture-templates"
            },
            {
                link:"add-service",
                name:"Add new service",
                label:"services"
            },

            {
                link:"add-item-set",
                name:"Add new item set",
                label:"item-sets"
            },
            {
                link:"add-pay-structure-template",
                name:"Add new pay structure template",
                label:"pay-structure-templates"
            },

            {
                link:"add-shipment",
                name:"Add new shipment",
                label:"shipments"
            },
            {
                link:"add-lc-shipment",
                name:"Add new LC shipment",
                label:"lc-shipments"
            },




            {
                link:"add-courier-pricing-rule",
                name:"Add courier pricing rule",
                label:"courier-pricing-rules"
            },
            {
                link:"add-courier",
                name:"Add courier",
                label:"couriers"
            },
            {
                link:"add-product-section",
                name:"Add product section",
                label:"product-sections"
            },
            {
                link:"add-product-section-block/"+$routeParams.section_id,
                name:"Add product section block",
                label:"product-section-blocks"
            },
            {
                link:"add-slider",
                name:"Add slider",
                label:"sliders"
            },
            {
                link:"add-footer-section",
                name:"Add footer section",
                label:"footer-sections"
            },









        ];
        return data;
    };
    Models.get_branch_info = function(branch_id,call_back=function () {}){
        Models.request_sender($http,"get","branch_info",function (response) {
            call_back(response)
        },["'"+branch_id+"'"]);
    };

    Models.shipment_status_html = function(status){
        if (status === "Draft"){
            return "<span class='uk-badge uk-badge-default' style='background: blue;color:white;border: 1px solid;'>"+status+"</span>";
        }
        if (status === "Running"){
            return "<span class='uk-badge uk-badge-default' style='background: white;color:red;border: 1px solid;'>"+status+"</span>";
        }

        else if (status === "Completed"){
            return "<span class='uk-badge uk-badge-default' style='background: green;color:white;border: 1px solid;'>"+status+"</span>";
        }
        else if (status === "Canceled"){
            return "<span class='uk-badge uk-badge-default' style='background: purple;color:white;border: 1px solid;'>"+status+"</span>";
        }
        else if (status === "Important"){
            return "<span class='uk-badge uk-badge-default' style='background: red;color:white;border: 1px solid;'>"+status+"</span>";
        }
        else if (status === "Emergency"){
            return "<span class='uk-badge uk-badge-default' style='background: yellow;color:black;border: 1px solid;'>"+status+"</span>";
        }
        else{
            return "";
        }

    };


    Models.data_table_resource(function () {
        Models.handlebars_resource(function () {
            Models.get_basic_info($http,$rootScope,function (basic_info) {
                $scope.$applyAsync(function () {
                    $timeout(function () {
                        let branch_id = basic_info.logged_branch_id;
                        $scope.columnDefs = [];
                        $scope.order = [];
                        let page_name = Models.page_name($location);
                        if (page_name === "items"){
                            $scope.query_data = {
                            };
                            $scope.page_title = "Items";
                            $scope.collection_name = "items";
                            $scope.columnDefs = [
                                {
                                    targets:-1,
                                    render:function (data) {
                                        let html = $(".item-action").html() || '';
                                        let logged_user_type = Models.logged_user_type($rootScope);
                                        data.logged_user_type = logged_user_type;
                                        let template = Handlebars.compile(html)(data);
                                        return template;
                                    },
                                    orderable:false
                                },
                                {
                                    targets:1,
                                    orderable:false
                                },
                                {
                                    targets:0,
                                    render:function (data,m,row_data) {
                                        return "<a href='item/"+row_data.item_id+"'>"+data+"</a>"
                                    },
                                    orderable:false
                                },

                            ];
                            $scope.table_columns_format = [
                                {
                                    label:"name",
                                    name:"Item name"
                                },
                                {
                                    label:"model_number",
                                    name:"Model number"
                                },
                                
                                {
                                    label:"bag_size",
                                    name:"Bag size"
                                },

                                {
                                    label:"code",
                                    name:"Code"
                                },
                                {
                                    label:"qrcode",
                                    name:"Qrcode"
                                },
                                {
                                    label:"barcode",
                                    name:"Barcode"
                                },



                                {
                                    label:"size",
                                    name:"Size"
                                },
                                {
                                    label:"brand",
                                    name:"Brand"
                                },
                                {
                                    label:"group_name",
                                    name:"Group"
                                },
                                {
                                    label:"category",
                                    name:"Category"
                                },
                                {
                                    label:"rack",
                                    name:"Rack"
                                },

                                {
                                    label:"parts_number",
                                    name:"Parts No"
                                },

                                {
                                    label:"style",
                                    name:"Style"
                                },


                                {
                                    label:"time",
                                    name:"Time"
                                },

                                {
                                    label:null,
                                    name:"Action"
                                },

                            ];

                            let item_additional_fields = Models.software_setting_by_key("item_additional_fields",$rootScope);
                            if (!item_additional_fields.model_number.active){
                                let index_number = Models.index_number($scope.table_columns_format,'label','model_number');
                                if (index_number !== -1){
                                    $scope.table_columns_format.splice(index_number,1);
                                }
                            }
                            if (!item_additional_fields.bag_size.active){
                                let index_number = Models.index_number($scope.table_columns_format,'label','bag_size');
                                if (index_number !== -1){
                                    $scope.table_columns_format.splice(index_number,1);
                                }
                            }

                            if (!item_additional_fields.style.active){
                                let index_number = Models.index_number($scope.table_columns_format,'label','style');
                                if (index_number !== -1){
                                    $scope.table_columns_format.splice(index_number,1);
                                }
                            }

                            if (!item_additional_fields.rack.active){
                                let index_number = Models.index_number($scope.table_columns_format,'label','rack');
                                if (index_number !== -1){
                                    $scope.table_columns_format.splice(index_number,1);
                                }
                            }
                            if (!item_additional_fields.parts_number.active){
                                let index_number = Models.index_number($scope.table_columns_format,'label','parts_number');
                                if (index_number !== -1){
                                    $scope.table_columns_format.splice(index_number,1);
                                }
                            }

                            if (!item_additional_fields.size.active){
                                let index_number = Models.index_number($scope.table_columns_format,'label','size');
                                if (index_number !== -1){
                                    $scope.table_columns_format.splice(index_number,1);
                                }
                            }
                            if (!item_additional_fields.group.active){
                                let index_number = Models.index_number($scope.table_columns_format,'label','group_name');
                                if (index_number !== -1){
                                    $scope.table_columns_format.splice(index_number,1);
                                }
                            }
                            if (!item_additional_fields.brand.active){
                                let index_number = Models.index_number($scope.table_columns_format,'label','brand');
                                if (index_number !== -1){
                                    $scope.table_columns_format.splice(index_number,1);
                                }
                            }
                            if (!item_additional_fields.category.active){
                                let index_number = Models.index_number($scope.table_columns_format,'label','category');
                                if (index_number !== -1){
                                    $scope.table_columns_format.splice(index_number,1);
                                }
                            }
                            if (!item_additional_fields.code.active){
                                let index_number = Models.index_number($scope.table_columns_format,'label','code');
                                if (index_number !== -1){
                                    $scope.table_columns_format.splice(index_number,1);
                                }
                            }
                            if (!item_additional_fields.qrcode.active){
                                let index_number = Models.index_number($scope.table_columns_format,'label','qrcode');
                                if (index_number !== -1){
                                    $scope.table_columns_format.splice(index_number,1);
                                }
                            }
                            if (!item_additional_fields.barcode.active){
                                let index_number = Models.index_number($scope.table_columns_format,'label','barcode');
                                if (index_number !== -1){
                                    $scope.table_columns_format.splice(index_number,1);
                                }
                            }


                            






                        }
                        else if (page_name === "branch-items"){
                            $scope.query_data = {
                                add_to_branch:true
                            };
                            $scope.page_title = "Branch item enrolement items";
                            $scope.collection_name = "items";
                            $scope.columnDefs = [
                                {
                                    targets:-1,
                                    render:function (data) {
                                        let html = $(".item-add-action-template").html();
                                        html = Models.compiler(html,data);
                                        return html;
                                    },
                                    orderable:false
                                },

                                {
                                    targets:0,
                                    render:function (data,type,row) {
                                        let html = $(".item-view-link").html();
                                        html = Models.compiler(html,row);
                                        return html;
                                    },
                                },
                                {
                                    targets:1,
                                    render:function (data,type,row) {
                                        if (row.stock){
                                            return "Added";
                                        }

                                    },
                                    orderable:false
                                },


                            ];
                            $scope.table_columns_format = [
                                {
                                    label:"name",
                                    name:"Item name"
                                },
                                {
                                    label:null,
                                    name:"Status"
                                },
                                {
                                    label:"model_number",
                                    name:"Model number"
                                },
                                {
                                    label:"code",
                                    name:"Code"
                                },

                                {
                                    label:"size",
                                    name:"Size"
                                },
                                {
                                    label:"brand",
                                    name:"Brand"
                                },
                                {
                                    label:"group_name",
                                    name:"Group"
                                },
                                {
                                    label:"category",
                                    name:"Category"
                                },
                                {
                                    label:"rack",
                                    name:"Rack"
                                },

                                {
                                    label:"parts_number",
                                    name:"Parts No"
                                },

                                {
                                    label:"style",
                                    name:"Style"
                                },

                                {
                                    label:null,
                                    name:"Status"
                                },



                            ];

                            let item_additional_fields = Models.software_setting_by_key("item_additional_fields",$rootScope);
                            if (!item_additional_fields.model_number.active){
                                let index_number = Models.index_number($scope.table_columns_format,'label','model_number');
                                if (index_number !== -1){
                                    $scope.table_columns_format.splice(index_number,1);
                                }
                            }
                            if (!item_additional_fields.bag_size.active){
                                let index_number = Models.index_number($scope.table_columns_format,'label','bag_size');
                                if (index_number !== -1){
                                    $scope.table_columns_format.splice(index_number,1);
                                }
                            }

                            if (!item_additional_fields.code.active){
                                let index_number = Models.index_number($scope.table_columns_format,'label','code');
                                if (index_number !== -1){
                                    $scope.table_columns_format.splice(index_number,1);
                                }
                            }
                            if (!item_additional_fields.style.active){
                                let index_number = Models.index_number($scope.table_columns_format,'label','style');
                                if (index_number !== -1){
                                    $scope.table_columns_format.splice(index_number,1);
                                }
                            }

                            if (!item_additional_fields.rack.active){
                                let index_number = Models.index_number($scope.table_columns_format,'label','rack');
                                if (index_number !== -1){
                                    $scope.table_columns_format.splice(index_number,1);
                                }
                            }
                            if (!item_additional_fields.parts_number.active){
                                let index_number = Models.index_number($scope.table_columns_format,'label','parts_number');
                                if (index_number !== -1){
                                    $scope.table_columns_format.splice(index_number,1);
                                }
                            }

                            if (!item_additional_fields.size.active){
                                let index_number = Models.index_number($scope.table_columns_format,'label','size');
                                if (index_number !== -1){
                                    $scope.table_columns_format.splice(index_number,1);
                                }
                            }
                            if (!item_additional_fields.group.active){
                                let index_number = Models.index_number($scope.table_columns_format,'label','group_name');
                                if (index_number !== -1){
                                    $scope.table_columns_format.splice(index_number,1);
                                }
                            }
                            if (!item_additional_fields.brand.active){
                                let index_number = Models.index_number($scope.table_columns_format,'label','brand');
                                if (index_number !== -1){
                                    $scope.table_columns_format.splice(index_number,1);
                                }
                            }
                            if (!item_additional_fields.category.active){
                                let index_number = Models.index_number($scope.table_columns_format,'label','category');
                                if (index_number !== -1){
                                    $scope.table_columns_format.splice(index_number,1);
                                }
                            }



                        }
                        else if (page_name === "courier-pricing-rules"){
                            $scope.query_data = {
                            };
                            $scope.page_title = "Courier pricing rules";
                            $scope.collection_name = "courier_pricing_rules";
                            $scope.columnDefs = [
                                {
                                    targets:-1,
                                    render:function (data) {
                                        let html = $(".courier-pricing-rule-action").html();
                                        html = Models.compiler(html,data);
                                        return html;
                                    },
                                    orderable:false
                                },




                            ];
                            $scope.table_columns_format = [
                                {
                                    label:"name",
                                    name:"Name"
                                },

                                {
                                    label:"time",
                                    name:"Time"
                                },
                                {
                                    label:null,
                                    name:"Action"
                                },

                            ];
                        }
                        else if (page_name === "couriers"){
                            $scope.query_data = {
                            };
                            $scope.page_title = "Couriers";
                            $scope.collection_name = "couriers";
                            $scope.columnDefs = [
                                {
                                    targets:-1,
                                    render:function (data) {
                                        let html = $(".courier-action").html();
                                        html = Models.compiler(html,data);
                                        return html;
                                    },
                                    orderable:false
                                },
                                {
                                    targets:1,
                                    render:function (data) {
                                        let result = "";
                                        if (Number(data)){
                                            result = "<span class='uk-badge uk-badge-success'>Yes</span>";
                                        }
                                        return result;
                                    },
                                    orderable:false
                                },



                            ];
                            $scope.table_columns_format = [
                                {
                                    label:"name",
                                    name:"Name"
                                },
                                {
                                    label:"default_courier",
                                    name:"Default"
                                },


                                {
                                    label:"time",
                                    name:"Time"
                                },
                                {
                                    label:null,
                                    name:"Action"
                                },

                            ];
                        }
                        else if (page_name === "product-sections"){
                            $scope.query_data = {
                            };
                            $scope.page_title = "Product sections";
                            $scope.collection_name = "product_sections";
                            $scope.columnDefs = [
                                {
                                    targets:-1,
                                    render:function (data) {
                                        let html = $(".product-section-action").html();
                                        html = Models.compiler(html,data);
                                        return html;
                                    },
                                    orderable:false
                                },
                                {
                                    targets:1,
                                    render:function (data) {
                                        let html = $(".active-status-action").html() || '';
                                        return Handlebars.compile(html)({
                                            active:data
                                        });
                                    },
                                },

                            ];
                            $scope.table_columns_format = [
                                {
                                    label:"name",
                                    name:"Name"
                                },
                                {
                                    label:"active",
                                    name:"Active"
                                },
                                {
                                    label:"block_per_line",
                                    name:"Block per line"
                                },



                                {
                                    label:"time",
                                    name:"Time"
                                },
                                {
                                    label:null,
                                    name:"Action"
                                },

                            ];
                        }
                        else if (page_name === "sliders"){
                            $scope.query_data = {
                            };
                            $scope.page_title = "Sliders";
                            $scope.collection_name = "sliders";
                            $scope.columnDefs = [
                                {
                                    targets:-1,
                                    render:function (data) {
                                        let html = $(".slider-action").html();
                                        html = Models.compiler(html,data);
                                        return html;
                                    },
                                    orderable:false
                                },
                                {
                                    targets:1,
                                    render:function (data) {
                                        let result = "";
                                        if (Number(data)){
                                            result = "<span class='uk-badge uk-badge-success'>Yes</span>";
                                        }
                                        return result;
                                    },
                                    orderable:false
                                },

                            ];
                            $scope.table_columns_format = [
                                {
                                    label:"name",
                                    name:"Name"
                                },
                                {
                                    label:"active",
                                    name:"Active"
                                },
                                {
                                    label:"location",
                                    name:"Location"
                                },



                                {
                                    label:"time",
                                    name:"Time"
                                },
                                {
                                    label:null,
                                    name:"Action"
                                },

                            ];
                        }
                        else if (page_name === "footer-sections"){
                            $scope.query_data = {
                            };
                            $scope.page_title = "Footer sections";
                            $scope.collection_name = "footer_sections";
                            $scope.columnDefs = [
                                {
                                    targets:-1,
                                    render:function (data) {
                                        let html = $(".footer-section-action").html();
                                        html = Models.compiler(html,data);
                                        return html;
                                    },
                                    orderable:false
                                },
                                {
                                    targets:1,
                                    render:function (data) {
                                        let result = "";
                                        if (Number(data)){
                                            result = "<span class='uk-badge uk-badge-success'>Yes</span>";
                                        }
                                        return result;
                                    },
                                    orderable:false
                                },

                            ];
                            $scope.table_columns_format = [
                                {
                                    label:"name",
                                    name:"Name"
                                },
                                {
                                    label:"active",
                                    name:"Active"
                                },

                                {
                                    label:"time",
                                    name:"Time"
                                },
                                {
                                    label:null,
                                    name:"Action"
                                },

                            ];
                        }

                        else if (page_name === "product-section-blocks"){
                            $scope.query_data = {
                                "section_id":$routeParams.section_id,
                            };
                            $scope.page_title = "Product section blocks";
                            $scope.collection_name = "product_section_blocks";
                            $scope.columnDefs = [
                                {
                                    targets:-1,
                                    render:function (data) {
                                        let html = $(".section-block-action").html();
                                        html = Models.compiler(html,data);
                                        return html;
                                    },
                                    orderable:false
                                },
                                {
                                    targets:1,
                                    render:function (data) {
                                        let html = $(".active-status-action").html() || '';
                                        return Handlebars.compile(html)({
                                            active:data
                                        });
                                    },
                                },

                            ];
                            $scope.table_columns_format = [
                                {
                                    label:"name",
                                    name:"Name"
                                },
                                {
                                    label:"active",
                                    name:"Active"
                                },
                                {
                                    label:"block_type",
                                    name:"Block type"
                                },
                                {
                                    label:"time",
                                    name:"Time"
                                },
                                {
                                    label:null,
                                    name:"Action"
                                },

                            ];
                        }
                        else if (page_name === "vendors"){

                            $scope.query_data = {};
                            $scope.page_title = "Suppliers";
                            $scope.collection_name = "vendors";
                            $scope.columnDefs = [
                                {
                                    targets:-1,
                                    render:function (data) {
                                        let id_type = Models.id_type_name(data.user_id,$rootScope);
                                        data.user_type = id_type;
                                        let html = $(".customer-vendor-action").html();
                                        let logged_user_type = Models.logged_user_type($rootScope);
                                        data.logged_user_type = logged_user_type;
                                        let template = Handlebars.compile(html)(data);
                                        return template;
                                    },
                                    orderable:false
                                },
                                {
                                    targets:0,
                                    render:function (data,m,row_data) {
                                        return "<a href='vendor/"+row_data.member_id+"'>"+data+"</a>"
                                    },
                                    orderable:false
                                },
                            ];
                            $scope.table_columns_format = [
                                {
                                    label:"name",
                                    name:"Name"
                                },
                                {
                                    label:"mobile",
                                    name:"Mobile"
                                },
                                {
                                    label:"member_id",
                                    name:"Supplier id"
                                },
                                {
                                    label:"contact_person",
                                    name:"Contact person"
                                },

                                {
                                    label:"time",
                                    name:"Time"
                                },

                                {
                                    label:null,
                                    name:"Action"
                                },

                            ];
                        }

                        else if (page_name === "customers"){

                            $scope.query_data = {};
                            $scope.page_title = "Customers";
                            $scope.collection_name = "customers";
                            $scope.columnDefs = [
                                {
                                    targets:-1,
                                    render:function (data) {
                                        let id_type = Models.id_type_name(data.user_id,$rootScope);
                                        data.user_type = id_type;
                                        let html = $(".customer-vendor-action").html() || '';
                                        let logged_user_type = Models.logged_user_type($rootScope);
                                        data.logged_user_type = logged_user_type;
                                        let template = Handlebars.compile(html)(data);
                                        return template;
                                    },
                                    orderable:false
                                }
                            ];

                            $scope.table_columns_format = [
                                {
                                    label:"name",
                                    name:"Name"
                                },
                                {
                                    label:"mobile",
                                    name:"Mobile"
                                },
                                {
                                    label:"member_id",
                                    name:"Customer id"
                                },
                                {
                                    label:"contact_person",
                                    name:"Contact person"
                                },

                                {
                                    label:"time",
                                    name:"Time"
                                },

                                {
                                    label:null,
                                    name:"Action"
                                },

                            ];
                        }
                        else if (page_name === "distributors"){

                            $scope.query_data = {};
                            $scope.page_title = "Distributors";
                            $scope.collection_name = "customers";
                            $scope.columnDefs = [
                                {
                                    targets:-1,
                                    render:function (data) {
                                        let id_type = Models.id_type_name(data.user_id,$rootScope);
                                        data.user_type = id_type;
                                        let html = $(".customer-vendor-action").html();
                                        let logged_user_type = Models.logged_user_type($rootScope);
                                        data.logged_user_type = logged_user_type;
                                        let template = Handlebars.compile(html)(data);
                                        return template;
                                    },
                                    orderable:false
                                },
                                {
                                    targets:0,
                                    render:function (data,m,row_data) {
                                        return "<a href='distributor/"+row_data.member_id+"'>"+data+"</a>"
                                    },
                                    orderable:false
                                },

                            ];

                            $scope.table_columns_format = [
                                {
                                    label:"name",
                                    name:"Name"
                                },
                                {
                                    label:"mobile",
                                    name:"Mobile"
                                },
                                {
                                    label:"member_id",
                                    name:"Member id"
                                },
                                {
                                    label:"contact_person",
                                    name:"Contact person"
                                },

                                {
                                    label:"time",
                                    name:"Time"
                                },

                                {
                                    label:null,
                                    name:"Action"
                                },

                            ];
                        }

                        else if (page_name === "services"){

                            $scope.query_data = {};
                            $scope.page_title = "Services";
                            $scope.collection_name = "services";
                            $scope.columnDefs = [
                                {
                                    targets:-1,
                                    render:function (data) {

                                        let html = $(".service-action").html();
                                        let logged_user_type = Models.logged_user_type($rootScope);
                                        data.logged_user_type = logged_user_type;
                                        let template = Handlebars.compile(html)(data);
                                        return template;
                                    },
                                    orderable:false
                                },

                                {
                                    targets:-3,
                                    render:function (data) {
                                        let html = $(".active-status-action").html() || '';
                                        return Handlebars.compile(html)({
                                            active:data
                                        });
                                    },
                                },
                                {
                                    targets:0,
                                    render:function (data,m,row_data) {
                                        return "<a href='service/"+row_data.id+"'>"+data+"</a>"
                                    },
                                    orderable:false
                                },


                            ];

                            let service_setting = Models.software_setting_by_key("service",$rootScope);

                            if (service_setting.process){
                                $scope.columnDefs.push({
                                    targets:2,
                                    render:function (data) {
                                        return data.process_status
                                    },
                                    orderable:false
                                });
                            }

                            $scope.table_columns_format = [
                                {
                                    label:"name",
                                    name:"Name"
                                },
                                {
                                    label:"cost",
                                    name:"Cost"
                                },



                            ];

                            if (service_setting.process){
                                $scope.table_columns_format.push({
                                    label:null,
                                    name:"Process status"
                                });
                            }

                            $scope.table_columns_format = $scope.table_columns_format.concat([
                                {
                                    label:'active',
                                    name:"Active"
                                },



                                {
                                    label:"time",
                                    name:"Time"
                                },

                                {
                                    label:null,
                                    name:"Action"
                                },
                            ]);

                        }
                        else if (page_name === "item-sets"){

                            $scope.query_data = {};
                            $scope.page_title = "Item sets";
                            $scope.collection_name = "item_sets";
                            $scope.columnDefs = [
                                {
                                    targets:-1,
                                    render:function (data) {

                                        let html = $(".item-set-action").html();
                                        let logged_user_type = Models.logged_user_type($rootScope);
                                        data.logged_user_type = logged_user_type;
                                        let template = Handlebars.compile(html)(data);
                                        return template;
                                    },
                                    orderable:false
                                },

                            ];

                            $scope.table_columns_format = [
                                {
                                    label:"name",
                                    name:"Name"
                                },
                                {
                                    label:'active',
                                    name:"Active"
                                },
                                {
                                    label:"time",
                                    name:"Time"
                                },

                                {
                                    label:null,
                                    name:"Action"
                                },

                            ];
                        }
                        else if (page_name === "pay-structure-templates"){

                            $scope.query_data = {};
                            $scope.page_title = "Pay structure templates";
                            $scope.collection_name = "pay_structure_templates";
                            $scope.columnDefs = [
                                {
                                    targets:-1,
                                    render:function (data) {

                                        let html = $(".pay-structure-template-action").html();
                                        let logged_user_type = Models.logged_user_type($rootScope);
                                        data.logged_user_type = logged_user_type;
                                        let template = Handlebars.compile(html)(data);
                                        return template;
                                    },
                                    orderable:false
                                },
                                {
                                    targets:3,
                                    render:function (data) {
                                        let html = $(".active-status-action").html() || '';
                                        return Handlebars.compile(html)({
                                            active:data
                                        });
                                    },
                                },

                            ];

                            $scope.table_columns_format = [
                                {
                                    label:"title",
                                    name:"Title"
                                },
                                {
                                    label:"basic_amount",
                                    name:"Basic"
                                },
                                {
                                    label:"service_hour",
                                    name:"Service hour"
                                },


                                {
                                    label:'active',
                                    name:"Active"
                                },
                                {
                                    label:"time",
                                    name:"Time"
                                },

                                {
                                    label:null,
                                    name:"Action"
                                },

                            ];
                        }

                        else if (page_name === "shipments"){

                            $scope.query_data = {};
                            $scope.page_title = "Shipments";
                            $scope.collection_name = "shipments";
                            $scope.columnDefs = [
                                {
                                    targets:-1,
                                    render:function (data) {

                                        let html = $(".shipment-action").html();
                                        let logged_user_type = Models.logged_user_type($rootScope);
                                        data.logged_user_type = logged_user_type;
                                        let template = Handlebars.compile(html)(data);
                                        return template;
                                    },
                                    orderable:false
                                },
                                {
                                    targets:0,
                                    render:function (data,d,row_data) {
                                        if (Number(row_data.transfer)){
                                            return "<a href='shipment-to-invoice/"+row_data.id+"'>" + row_data.name +"<a/>";
                                        }
                                        else{
                                            return "<a href='shipment/"+row_data.id+"'>" + row_data.name +"<a/>";
                                        }
                                    },
                                    orderable:false
                                },
                                {
                                    targets:1,
                                    render:function (data,d,row_data) {
                                        if (data === "Booked"){
                                            return "<span class='uk-badge uk-badge-primary'>"+data+"</span>";
                                        }
                                        else if (data === "Forwarded"){
                                            return "<span class='uk-badge uk-badge-success'>"+data+"</span>";
                                        }
                                        else if (data === "Flight done"){
                                            return "<span class='uk-badge uk-badge-danger'>"+data+"</span>";
                                        }
                                        else if (data === "Released"){
                                            return "<span class='uk-badge'>"+data+"</span>";
                                        }
                                        else if (data === "Ready for D/L"){
                                            return "<span class='uk-badge uk-badge-warning'>"+data+"</span>";
                                        }





                                    },
                                },


                            ];

                            $scope.table_columns_format = [
                                {
                                    label:"name",
                                    name:"Name"
                                },
                                {
                                    label:"status_text",
                                    name:"Status"
                                },

                                {
                                    label:"time",
                                    name:"Time"
                                },

                                {
                                    label:null,
                                    name:"Action"
                                },

                            ];
                        }
                        else if (page_name === "shipment"){



                            $scope.query_data = {
                                shipment_id:$routeParams.id,
                            };
                            $scope.page_title = "Shipment items";
                            $scope.collection_name = "shipment_items";

                            $scope.columnDefs = [

                            ];

                            $scope.table_columns_format = [
                                {
                                    label:"ctn_number",
                                    name:"CTN"
                                },
                                {
                                    label:"shipping_mark",
                                    name:"Shipping mark"
                                },
                                {
                                    label:"item_name",
                                    name:"Item"
                                },
                                {
                                    label:"china_name",
                                    name:"China name"
                                },

                                {
                                    label:"quantity",
                                    name:"Quantity"
                                },
                                {
                                    label:"weight",
                                    name:"Weight"
                                },
                                {
                                    label:"cmb",
                                    name:"CMB"
                                },
                                {
                                    label:"tracking_number",
                                    name:"Tracking number"
                                },

                                {
                                    label:"time",
                                    name:"Time"
                                },


                            ];
                        }
                        else if (page_name === "shipment-to-invoice"){

                            $scope.query_data = {
                                shipment_id:$routeParams.id,
                                shipment_to_invoice:true,
                                include_ids:function () {
                                    let checked_ids = [];
                                    $("#dt_tableHeeshab_wrapper tr").each(function () {
                                        if ($(this).find(".shipment-mark-checkbox input").prop("checked")) {
                                            checked_ids.push($(this).find(".shipment-mark-checkbox input").attr("data-id"))
                                        }
                                    });
                                    return checked_ids.join(",");
                                },
                                // include_ids:checked_ids.join(","),
                            };
                            $scope.page_title = "Shipment items";
                            $scope.collection_name = "shipment_items";

                            $scope.columnDefs = [
                                {
                                    targets:-1,
                                    render:function (data,d,row_data) {
                                        return Handlebars.compile($(".shipment-mark-action-template").html())(row_data);

                                    },
                                    orderable:false
                                },
                                {
                                    targets:6,
                                    render:function (data,d,row_data) {
                                        if (Number(data)){
                                            return "<span class='uk-badge uk-badge-success'>Done</span>";
                                        }
                                        else{
                                            return "<span class='uk-badge'>Pending</span>";
                                        }


                                    },
                                },


                            ];

                            $scope.table_columns_format = [
                                {
                                    label:"ctn_number",
                                    name:"CTN"
                                },
                                {
                                    label:"shipping_mark",
                                    name:"Shipping mark"
                                },
                                {
                                    label:"item_name",
                                    name:"Item"
                                },
                                {
                                    label:"quantity",
                                    name:"Quantity"
                                },
                                {
                                    label:"weight",
                                    name:"Weight"
                                },
                                {
                                    label:"cmb",
                                    name:"CMB"
                                },

                                {
                                    label:"status",
                                    name:"Status"
                                },
                                {
                                    label:"time",
                                    name:"Time"
                                },

                                {
                                    label:null,
                                    name:"Action"
                                },


                            ];
                        }
                        else if (page_name === "lc-shipments"){

                            $scope.query_data = {};
                            $scope.page_title = "LC Shipments";
                            $scope.collection_name = "lc_shipments";
                            $scope.columnDefs = [
                                {
                                    targets:-1,
                                    render:function (data) {

                                        let html = $(".lc-shipment-action").html();
                                        let logged_user_type = Models.logged_user_type($rootScope);
                                        data.logged_user_type = logged_user_type;
                                        let template = Handlebars.compile(html)(data);
                                        return template;
                                    },
                                    orderable:false
                                },
                                {
                                    targets:0,
                                    render:function (data,d,row_data) {
                                        return "<a href='lc-shipment/"+row_data.id+"'>" + row_data.name +"<a/>";

                                    },
                                    orderable:false
                                },
                                {
                                    targets:1,
                                    render:function (data,d,row_data) {
                                        return Models.shipment_status_html(data);

                                    },
                                },


                            ];

                            $scope.table_columns_format = [
                                {
                                    label:"name",
                                    name:"Name"
                                },
                                {
                                    label:"status_text",
                                    name:"Status"
                                },
                                {
                                    label:"supplier_name",
                                    name:"Exporter"
                                },

                                {
                                    label:"exchange_currency",
                                    name:"Currency"
                                },

                                {
                                    label:"exchange_rate",
                                    name:"Exchange rate"
                                },
                                {
                                    label:"dhl",
                                    name:"DHL"
                                },



                                {
                                    label:"issue_date",
                                    name:"Issue date"
                                },

                                {
                                    label:"time",
                                    name:"Time"
                                },


                                {
                                    label:null,
                                    name:"Action"
                                },

                            ];
                        }
                        else if (page_name === "lc-shipment"){



                            $scope.query_data = {
                                shipment_id:$routeParams.id,
                            };
                            $scope.page_title = "LC Shipment items";
                            $scope.collection_name = "lc_shipment_items";

                            $scope.columnDefs = [
                                {
                                    targets:2,
                                    render:function (data,m,row_data) {
                                        return row_data.quantity + " " + row_data.unit_name;
                                    },
                                },
                                {
                                    targets:7,
                                    render:function (data,m,row_data) {
                                        return row_data.delivery_remarks
                                    },
                                },
                                {
                                    targets:8,
                                    render:function (data,m,row_data) {
                                        row_data.lc_status_update_permission = Models.permission_of_part("lc_status_update",$rootScope);

                                        return Models.compiler($(".lc-claim-template").html(),row_data)
                                    },
                                },


                            ];

                            $scope.table_columns_format = [
                                {
                                    label:"lc_price",
                                    name:"LC price"
                                },
                                {
                                    label:"item_name",
                                    name:"Item"
                                },
                                {
                                    label:"quantity",
                                    name:"Quantity"
                                },


                                {
                                    label:"container_number",
                                    name:"Container no."
                                },

                                {
                                    label:"bl_number",
                                    name:"BL no."
                                },

                                {
                                    label:"arrival_date",
                                    name:"Arrival date"
                                },
                                {
                                    label:"cnf",
                                    name:"CNF"
                                },

                                {
                                    label:null,
                                    name:"Delivery note"
                                },
                                {
                                    label:'claim',
                                    name:"Claim"
                                },


                                {
                                    label:"customer_name",
                                    name:"Customer"
                                },

                                {
                                    label:"time",
                                    name:"Time"
                                },


                            ];
                        }


                        else if (page_name === "manufacture-templates"){

                            $scope.query_data = {};
                            $scope.page_title = "BOM list";
                            $scope.collection_name = "manufacture_templates";
                            $scope.columnDefs = [
                                {
                                    targets:-1,
                                    render:function (data) {
                                        let html = $(".manufacture-template-action").html();
                                        return Handlebars.compile(html)(data);
                                    },
                                    orderable:false
                                },
                                {
                                    targets:0,
                                    render:function (data,m,row_data) {
                                        return "<a href='manufacture-template/"+row_data.id+"'>"+data+"</a>"
                                    },
                                    orderable:false
                                },
                            ];



                            $scope.table_columns_format = [
                                {
                                    label:"job_title",
                                    name:"Job title"
                                },
                                {
                                    label:"template_id",
                                    name:"Template id"
                                },



                            ];
                            if (Models.software_setting_by_key("manufacture_workflow",$rootScope)){
                                $scope.table_columns_format.push({
                                    label:"workflow",
                                    name:"Workflow"
                                });
                                $scope.columnDefs.push({
                                    targets:2,
                                    render:function (data,m,row_data) {

                                        return Number(data) ? "<a href='manufacture-workflow/"+row_data.id+"'>Goto workflow</a>" : "<a href='edit-manufacture-template/"+row_data.id+"'>N/A</a>";
                                    },
                                    orderable:false
                                },);
                            }
                            $scope.table_columns_format = $scope.table_columns_format.concat([
                                {
                                    label:"time",
                                    name:"Time"
                                },

                                {
                                    label:null,
                                    name:"Action"
                                },
                            ]);

                        }
                        else if (page_name === "courier-reconciliation"){

                            $scope.query_data = {
                                api_id:Models.get_selectize_instance(".courier-api-selectize").getValue(),
                                type:$routeParams.status || 'delivered'
                            };
                            $scope.page_title = "";
                            $scope.collection_name = "courier_reconciliation";
                            $scope.columnDefs = [
                                // {
                                //     targets:-1,
                                //     render:function (data) {
                                //         // let html = $(".manufacture-template-action").html();
                                //         // return Handlebars.compile(html)(data);
                                //     },
                                //     orderable:false
                                // },
                                {
                                    targets:0,
                                    render:function (data,m,row_data) {
                                        return '<a href="invoice/sale/'+row_data.invoice_document_id+'" target="_blank">'+data+' <i class="material-icons">call_made</i></a>'
                                    },
                                },
                                {
                                    targets:1,
                                    render:function (data,m,row_data) {
                                        return '<a href="invoice/challan/'+row_data.document_id+'" target="_blank">'+data+' <i class="material-icons">call_made</i></a>'
                                    },
                                },
                                {
                                    targets:2,
                                    render:function (data,m,row_data) {
                                        return row_data.parcel_weight;
                                    },
                                },
                                {
                                    targets:3,
                                    render:function (data,m,row_data) {
                                        return row_data.charge;
                                    },
                                },
                                {
                                    targets:5,
                                    render:function (data,m,row_data) {
                                        return row_data.cash_collection_amount;
                                    },
                                },
                                {
                                    targets:10,
                                    render:function (data,m,row_data) {
                                        let checked = 'checked';
                                        if (($routeParams.status || 'delivered') == "pending"){
                                            checked = "";
                                        }
                                        return '<input type="checkbox" '+checked+'  value="'+row_data.document_id+'" data-md-icheck name="challan_document_ids[]" />' +
                                            '' + (!checked ? '<label class="inline-label">If deleted</label>' : '') +
                                            '<input type="hidden" name="charge['+row_data.document_id+']" value="'+row_data.charge+'">'

                                    },
                                },






                            ];

                            $scope.table_columns_format = [
                                {
                                    label:"invoice_member_id",
                                    name:"Invoice"
                                },
                                {
                                    label:"member_id",
                                    name:"Challan"
                                },

                                {
                                    label:null,
                                    name:"Parcel weight"
                                },
                                {
                                    label:null,
                                    name:"Charge"
                                },
                                {
                                    label:"delivery_area",
                                    name:"Delivery area"
                                },

                                {
                                    label:null,
                                    name:"Collection amount"
                                },
                                {
                                    label:"customer_name",
                                    name:"Customer"
                                },
                                {
                                    label:"mobile",
                                    name:"Mobile"
                                },

                                {
                                    label:"doc_time",
                                    name:"Time"
                                },
                                {
                                    label:"tracking_id",
                                    name:"Tracking id"
                                },


                                {
                                    label:null,
                                    name:"Action"
                                },


                            ];
                        }


                        else if (page_name === "companies"){

                            $scope.query_data = {
                                "sql":"where customer_vendors.user_id like :user_type",
                                "sql_data": {
                                    ":user_type": Models.id_type("customer",$rootScope)+"%"
                                },
                                "companies": true
                            };
                            $scope.page_title = "Companies";
                            $scope.collection_name = "customer_vendors";
                            $scope.columnDefs = [
                                {
                                    targets:4,
                                    render:function (data) {
                                        let html = $(".db-update-action").html();
                                        let template = Handlebars.compile(html)(data);
                                        return template;
                                    },
                                },
                                {
                                    targets:5,
                                    render:function (data) {
                                        let html = $(".company-activity").html();
                                        let template = Handlebars.compile(html)(data);
                                        return template;
                                    },
                                },

                                {
                                    targets:3,
                                    render:function (data,type,row) {
                                        let link_type = null;
                                        if (row.referrer_member_id){
                                            let user_type = Models.id_type_name(row.referrer_user_id,$rootScope);
                                            if (user_type === "customer"){
                                                link_type = "company";
                                            }
                                            else{
                                                link_type = "profile";
                                            }
                                        }
                                        row.link_type = link_type;
                                        let html = $(".referrer-link").html();
                                        let template = Handlebars.compile(html)(row);
                                        return template;
                                    },
                                    orderable:false
                                },
                                {
                                    targets:0,
                                    render:function (data,type,row) {
                                        let main_domain = Models.main_domain($rootScope);
                                        let site_protocol = Models.site_protocol($rootScope);
                                        let company_link = site_protocol + "://" + row.sub_domain + "." + main_domain;
                                        row.company_link = company_link;
                                        let html = $(".company-link").html();
                                        let template = Handlebars.compile(html)(row);
                                        return template;
                                    },
                                },
                                {
                                    targets:-1,
                                    render:function (data) {
                                        let id_type = Models.id_type_name(data.user_id,$rootScope);
                                        data.user_type = id_type;
                                        let html = $(".company-action").html();
                                        let template = Handlebars.compile(html)(data);
                                        return template;
                                    },
                                    orderable:false
                                }


                            ];
                            if (!Models.connection){
                                $scope.columnDefs.push({
                                    targets:2,
                                    orderable:false
                                });
                                $scope.columnDefs.push({
                                    targets:6,
                                    orderable:false
                                });

                            }
                            $scope.table_columns_format = [
                                {
                                    label:"name",
                                    name:"Company name"
                                },
                                {
                                    label:"mobile",
                                    name:"Phone"
                                },
                                {
                                    label:"date_of_registration",
                                    name:"Date of reg"
                                },
                                {
                                    label:"referrer_mobile",
                                    name:"Ref phone"
                                },
                                {
                                    label:"database_update",
                                    name:"DB update"
                                },


                                {
                                    label:"active",
                                    name:"Status"
                                },
                                {
                                    label:"business_category_name",
                                    name:"Business category"
                                },

                                {
                                    label:null,
                                    name:"Action"
                                },


                            ];
                        }

                        else if (page_name === "payment-reconciliations"){
                            $scope.query_data = {
                                bank_reconciliation:true
                            };
                            $scope.page_title = "Payment reconciliations";
                            $scope.collection_name = "payments";
                            $scope.columnDefs = [
                                {
                                    targets:2,
                                    orderable:false,
                                },
                                {
                                    targets:-1,
                                    render:function (data) {
                                        if (Models.logged_user_type($rootScope) === "auditor"){
                                            return "";
                                        }

                                        let html = $(".payment-request-action").html();
                                        let template = Handlebars.compile(html)(data);
                                        return template;
                                    },
                                    orderable:false
                                },
                                {
                                    targets:-3,
                                    render:function (data) {
                                        let status = Number(data);
                                        let result = "Pending";
                                        if (status === 1){
                                            result = "Honored";
                                        }
                                        if (status === 3){
                                            result = "Canceled";
                                        }
                                        return data = result;

                                    },
                                },
                                {
                                    targets:0,
                                    render:function (data,type,row) {
                                        let html = $(".payment-request-sender").html();
                                        let template = Handlebars.compile(html)(row);
                                        return template;
                                    }
                                },
                                {
                                    targets:7,
                                    render:function (data,type,row) {
                                        return Handlebars.compile($(".payment-note").html() || '')(row);
                                    }
                                },






                            ];
                            $scope.table_columns_format = [
                                {
                                    label:"sender_name",
                                    name:"Via"
                                },
                                {
                                    label:"receiver_name",
                                    name:"From"
                                },
                                {
                                    label:"document_type_option",
                                    name:"Document type"
                                },


                                {
                                    label:"bank_name",
                                    name:"Bank name"
                                },
                                {
                                    label:"amount",
                                    name:"Amount."
                                },

                                {
                                    label:"date",
                                    name:"Date"
                                },
                                {
                                    label:"transaction_number",
                                    name:"Tnx/Check Number"
                                },
                                {
                                    label:"note",
                                    name:"Note"
                                },
                                {
                                    label:"active",
                                    name:"Status"
                                },
                                {
                                    label:"time",
                                    name:"Time"
                                },

                                {
                                    label:null,
                                    name:"Action"
                                },

                            ];
                        }
                        else if (page_name === "mobile-bank-reconciliations"){
                            $scope.query_data = {
                                mobile_bank_reconciliation:true
                            };
                            $scope.page_title = "Mobile bank reconciliations";
                            $scope.collection_name = "payment_requests";
                            $scope.columnDefs = [
                                {
                                    targets:-1,
                                    render:function (data) {
                                        let html = $(".payment-request-action").html();
                                        let template = Handlebars.compile(html)(data);
                                        return template;
                                    },
                                    orderable:false
                                },
                                {
                                    targets:-3,
                                    render:function (data) {
                                        let status = Number(data);
                                        let result = "Pending";
                                        if (status === 1){
                                            result = "Honored";
                                        }
                                        if (status === 3){
                                            result = "Canceled";
                                        }
                                        return data = result;

                                    },
                                },
                                {
                                    targets:0,
                                    render:function (data,type,row) {
                                        let html = $(".payment-request-sender").html();
                                        let template = Handlebars.compile(html)(row);
                                        return template;
                                    },
                                    orderable:false
                                },



                            ];
                            $scope.table_columns_format = [
                                {
                                    label:"sender_name",
                                    name:"To"
                                },
                                {
                                    label:"bank_name",
                                    name:"Bank name"
                                },
                                {
                                    label:"amount",
                                    name:"Amount."
                                },
                                {
                                    label:"transaction_number",
                                    name:"Transaction number"
                                },
                                {
                                    label:"note",
                                    name:"Note"
                                },
                                {
                                    label:"active",
                                    name:"Status"
                                },
                                {
                                    label:"time",
                                    name:"Time"
                                },

                                {
                                    label:null,
                                    name:"Action"
                                },

                            ];
                        }

                        else if (page_name === "bank-cashes"){
                            $scope.query_data = {

                            };
                            $scope.page_title = "Bank cashes";
                            $scope.collection_name = "bank_cashes";
                            $scope.columnDefs = [
                                {
                                    targets:3,
                                    render:function (data) {
                                        let html = $(".bank-cash-new-amount-template").html();
                                        let template = Handlebars.compile(html)(data);
                                        return template;
                                    },
                                    orderable:false
                                },
                                {
                                    targets:-1,
                                    render:function (data) {
                                        let html = $(".bank-cash-new-balance-button-template").html();
                                        let template = Handlebars.compile(html)(data);
                                        return template;
                                    },
                                    orderable:false
                                },
                                {
                                    targets:1,
                                    render:function (data) {
                                        return Models.readable_number(data,1);
                                    }
                                },



                            ];
                            $scope.table_columns_format = [
                                {
                                    label:"name",
                                    name:"Name"
                                },

                                {
                                    label:"balance",
                                    name:"Balance"
                                },

                                {
                                    label:"time",
                                    name:"Time"
                                },
                                {
                                    label:null,
                                    name:"New amount"
                                },
                                {
                                    label:null,
                                    name:"Action"
                                },


                            ];
                        }


                        else if (page_name === "branch-bank-cashes"){
                            $scope.query_data = {
                                branch_permission:true
                            };
                            $scope.page_title = "Branch bank cashes";
                            $scope.collection_name = "bank_cashes";
                            $scope.columnDefs = [
                                {
                                    targets:-1,
                                    render:function (data) {
                                        // console.log(data);
                                        let html = $(".bank-cash-permission").html();
                                        html = Models.compiler(html,data);
                                        return html;
                                    },
                                    orderable:false
                                },

                            ];
                            $scope.table_columns_format = [
                                {
                                    label:"name",
                                    name:"Bank name"
                                },
                                {
                                    label:"account_number",
                                    name:"Account number"
                                },


                                {
                                    label:"balance",
                                    name:"Balance"
                                },

                                {
                                    label:"time",
                                    name:"Time"
                                },
                                {
                                    label:null,
                                    name:""
                                },

                            ];
                        }
                        else if (page_name === "reports"){
                            $scope.query_data = {};
                            $scope.page_title = "Reports";
                            $scope.collection_name = "reports";
                            $scope.columnDefs = [
                                {
                                    targets:-1,
                                    render:function (data) {
                                        let html = $(".report-action").html();
                                        let template = Handlebars.compile(html)(data);
                                        return template;
                                    },
                                    orderable:false
                                },
                            ];
                            $scope.table_columns_format = [
                                {
                                    label:"name",
                                    name:"Name"
                                },

                                // {
                                //     label:"source_name",
                                //     name:"Source name"
                                // },

                                {
                                    label:"time",
                                    name:"Time"
                                },
                                {
                                    label:null,
                                    name:"Action"
                                },

                            ];
                        }
                        else if (page_name === "sms-logs"){
                            $scope.query_data = {};
                            $scope.page_title = "SMS logs";
                            $scope.collection_name = "sms_reports";
                            $scope.columnDefs = [
                                {
                                    targets:4,
                                    render:function (data) {
                                        let html = $(".status-template").html();
                                        let template = Handlebars.compile(html)(data);
                                        return template;
                                    },
                                },
                                {
                                    targets:3,
                                    render:function (data,type,row) {
                                        let html = $(".read-more").html();
                                        let template = Handlebars.compile(html)(row);
                                        return template;
                                    },
                                },

                                {
                                    targets:1,
                                    render:function (data) {
                                        return Models.readable_text(data);
                                    },
                                },

                            ];
                            $scope.table_columns_format = [
                                {
                                    label:"user_name",
                                    name:"Customer"
                                },
                                {
                                    label:"type",
                                    name:"Type"
                                },
                                {
                                    label:"amount",
                                    name:"Amount"
                                },
                                {
                                    label:"message",
                                    name:"Message"
                                },

                                {
                                    label:"status",
                                    name:"Status"
                                },




                                {
                                    label:"time",
                                    name:"Time"
                                },

                            ];
                        }
                        else if (page_name === "business-categories"){
                            $scope.query_data = {};
                            $scope.page_title = "Business categories";
                            $scope.collection_name = "business_categories";
                            $scope.columnDefs = [
                                {
                                    targets:-1,
                                    render:function (data) {
                                        let html = $(".business-category-action-template").html();
                                        let template = Handlebars.compile(html)(data);
                                        return template;
                                    },
                                    orderable:false
                                },
                            ];

                            $scope.table_columns_format = [
                                {
                                    label:"name",
                                    name:"Name"
                                },

                                {
                                    label:"time",
                                    name:"Time"
                                },
                                {
                                    label:null,
                                    name:"Action"
                                },

                            ];
                        }
                        else if ((page_name === "home" || page_name === "dashboard" || page_name === "" ) && Models.logged_user_type($rootScope) !== "referrer"){

                            $scope.query_data = {
                            };
                            $scope.page_title = "Documents flow";
                            $scope.collection_name = "documents";
                            $scope.columnDefs = [



                            ];

                            $scope.table_columns_format = [
                                {
                                    label:"member_id",
                                    name:"Id"
                                },
                                {
                                    label:"type_option",
                                    name:"Type"
                                },
                                {
                                    label:"creator_name",
                                    name:"Prepared by"
                                },
                                {
                                    label:"status",
                                    name:"Status"
                                },
                                {
                                    label:"time",
                                    name:"Time"
                                },

                            ];
                        }
                        

                        else if ((page_name === "home" || page_name === "dashboard" || page_name === "" ) && Models.logged_user_type($rootScope) === "referrer"){

                            $scope.query_data = {
                                "referrer_customers": true
                            };
                            $scope.page_title = "Business";
                            $scope.collection_name = "customers";
                            $scope.columnDefs = [

                            ];

                            $scope.table_columns_format = [
                                {
                                    label:"name",
                                    name:"Name"
                                },

                                {
                                    label:"time",
                                    name:"Time"
                                },

                            ];
                        }



                        else if (page_name === "wallet"){

                            $scope.query_data = {
                                receiver_id:Models.logged_user_id($rootScope)
                            };
                            $scope.page_title = "Withdrawals";
                            $scope.collection_name = "withdrawals";
                            $scope.columnDefs = [
                                {
                                    targets:4,
                                    render:function (data,type,row) {
                                        if (row.total_paid_amount > 0 && data == 0){
                                            data = '4';
                                        }

                                        let html = $(".withdrawal-status-action").html() || '';
                                        return Handlebars.compile(html)({
                                            active:data
                                        });
                                    },
                                },
                            ];

                            $scope.table_columns_format = [
                                {
                                    label:"member_id",
                                    name:"Id"
                                },
                                {
                                    label:"amount",
                                    name:"amount"
                                },
                                {
                                    label:"bank_account_name",
                                    name:"Bank"
                                },
                                {
                                    label:"bank_account_number",
                                    name:"Account"
                                },
                                {
                                    label:"active",
                                    name:"Status"
                                },
                                {
                                    label:"total_paid_amount",
                                    name:"Paid"
                                },


                                {
                                    label:"time",
                                    name:"Time"
                                },

                            ];
                        }


                        else if (page_name === "domain-adjustment"){
                            $scope.query_data = {
                            };
                            $scope.page_title = "Sub domains";
                            $scope.collection_name = "sub_domains";
                            $scope.columnDefs = [
                                {
                                    targets:-1,
                                    render:function (data) {
                                        let html = $(".sub-domain-action").html();
                                        let template = Handlebars.compile(html)(data);
                                        return template;
                                    },
                                    orderable:false
                                }
                            ];
                            $scope.table_columns_format = [
                                {
                                    label:"sub_domain",
                                    name:"Sub domain"
                                },

                                {
                                    label:"time",
                                    name:"Time"
                                },

                                {
                                    label:null,
                                    name:"Action"
                                },

                            ];
                        }
                        else if (page_name === "appointments"){
                            $scope.query_data = {};
                            $scope.page_title = "Appointments";
                            $scope.collection_name = "custom_software_appointments";
                            $scope.columnDefs = [
                                {
                                    targets:-1,
                                    render:function (data) {
                                        let html = $(".appointment-request-action").html();
                                        let template = Handlebars.compile(html)(data);
                                        return template;
                                    },
                                    orderable:false
                                },
                                {
                                    targets:-2,
                                    render:function (data) {
                                        let status = Number(data);
                                        let result = "Pending";
                                        if (status === 1){
                                            result = "Done";
                                        }
                                        if (status === 3){
                                            result = "Canceled";
                                        }
                                        return data = result;

                                    },
                                }
                            ];

                            $scope.table_columns_format = [
                                {
                                    label:"name",
                                    name:"Name"
                                },
                                {
                                    label:"name",
                                    name:"Company name"
                                },
                                {
                                    label:"mobile",
                                    name:"Mobile"
                                },
                                {
                                    label:"address",
                                    name:"Address"
                                },

                                {
                                    label:"meeting_time_start",
                                    name:"Start time"
                                },
                                {
                                    label:"meeting_time_end",
                                    name:"End time"
                                },
                                {
                                    label:"active",
                                    name:"Status"
                                },


                                {
                                    label:null,
                                    name:"Action"
                                },

                            ];
                        }
                        else if (page_name === "contact-requests"){
                            $scope.query_data = {};
                            $scope.page_title = "Contact requests";
                            $scope.collection_name = "contact_requests";
                            $scope.columnDefs = [

                                {
                                    targets:-1,
                                    render:function (data) {
                                        let html = $(".contact-request-confirm").html() || '';
                                        let template = Models.compiler(html,{
                                            status:data.active
                                        });
                                        return template;
                                    },
                                    orderable:false
                                },
                                {
                                    targets:1,
                                    render:function (data) {
                                        return data === '0' ? 'Pening' : 'Done';
                                    },
                                    orderable:false
                                }

                            ];

                            $scope.table_columns_format = [
                                {
                                    label:"mobile",
                                    name:"Mobile"
                                },

                                {
                                    label:"active",
                                    name:"Status"
                                },
                                {
                                    label:"time",
                                    name:"Time"
                                },
                                {
                                    label:null,
                                    name:"Action"
                                },

                            ];
                        }
                        else if (page_name === "dynamic-page-manager"){
                            $scope.query_data = {};
                            $scope.page_title = "Dynamic page manager";
                            $scope.collection_name = "dynamic_pages";
                            $scope.columnDefs = [
                                {
                                    targets:-1,
                                    render:function (data) {
                                        let html = $(".dynamic-page-action").html();
                                        let template = Handlebars.compile(html)(data);
                                        return template;
                                    },
                                    orderable:false
                                },

                                {
                                    targets:-3,
                                    render:function (data,type,row) {
                                        let html = $(".about-dynamic-page-status").html();
                                        let template = Handlebars.compile(html)(data);
                                        return template;
                                    },
                                }

                            ];

                            $scope.table_columns_format = [
                                {
                                    label:"name",
                                    name:"Name"
                                },
                                {
                                    label:"label",
                                    name:"Label"
                                },
                                {
                                    label:"title",
                                    name:"Title"
                                },


                                {
                                    label:"description",
                                    name:"Description"
                                },

                                {
                                    label:"active",
                                    name:"Status"
                                },

                                {
                                    label:"time",
                                    name:"Time"
                                },
                                {
                                    label:null,
                                    name:"Action"
                                },

                            ];
                        }
                        else if (page_name === "blog-manager"){
                            $scope.query_data = {};
                            $scope.page_title = "Blog manager";
                            $scope.collection_name = "blogs";
                            $scope.columnDefs = [
                                {
                                    targets:-1,
                                    render:function (data) {
                                        let html = $(".blog-action").html();
                                        let template = Handlebars.compile(html)(data);
                                        return template;
                                    },
                                    orderable:false
                                },
                                {
                                    targets:0,
                                    render:function (data,type,row) {
                                        let template = Handlebars.compile("<a href='edit-blog/{{id}}'>{{name}}</a>")(row);
                                        return template;
                                    },
                                    orderable:false
                                },


                                {
                                    targets:-3,
                                    render:function (data,type,row) {
                                        let html = $(".blog-status").html();
                                        let template = Handlebars.compile(html)(data);
                                        return template;
                                    },
                                }

                            ];

                            $scope.table_columns_format = [
                                {
                                    label:"name",
                                    name:"Name"
                                },
                                {
                                    label:"label",
                                    name:"Label"
                                },
                                {
                                    label:"title",
                                    name:"Title"
                                },
                                {
                                    label:"category",
                                    name:"Category"
                                },
                                {
                                    label:"description",
                                    name:"Description"
                                },

                                {
                                    label:"active",
                                    name:"Status"
                                },

                                {
                                    label:"time",
                                    name:"Time"
                                },
                                {
                                    label:null,
                                    name:"Action"
                                },

                            ];
                        }
                        else if (page_name === "shifts"){

                            $scope.query_data = {};
                            $scope.page_title = "Shifts";
                            $scope.collection_name = "shifts";
                            $scope.columnDefs = [
                                {
                                    targets:-1,
                                    render:function (data) {
                                        let html = $(".shift-action").html();
                                        data.logged_user_type = Models.logged_user_type($rootScope);
                                        return Handlebars.compile(html)(data);
                                    },
                                    orderable:false
                                }
                            ];

                            $scope.table_columns_format = [
                                {
                                    label:"name",
                                    name:"Name"
                                },
                                {
                                    label:"time",
                                    name:"Time"
                                },

                                {
                                    label:null,
                                    name:"Action"
                                },

                            ];
                        }
                        else if (page_name === "attendance-report"){

                            $scope.query_data = {
                                user_type:$routeParams.user_type || '',
                                institute_id:$routeParams.institute_id || '',
                                user_id:$routeParams.user_id || '',
                                event_type:$routeParams.event_type || '',
                                date:$('.attendance-date').val() || moment().format("YYYY-MM-DD"),
                            };


                            $scope.page_title = Models.readable_text($routeParams.user_type+" attendance");


                            if ($routeParams.event_type !==undefined){
                                $scope.page_title += " ("+Models.readable_text($routeParams.event_type)+")";
                            }

                            Models.get_branch_info($scope.query_data.institute_id,function (branch_info) {
                                if (branch_info.name !== ""){
                                    $scope.page_title += " of " + branch_info.name;
                                }
                            });

                            $scope.collection_name = "attendance";
                            $scope.columnDefs = [
                                {
                                    targets:2,
                                    render:function (data) {
                                        if (data.status == "Present"){
                                            return "<span class='uk-badge uk-badge-success'>"+data.status+"</span>"
                                        }
                                        else if (data.status == "Leave"){
                                            return "<span class='uk-badge uk-badge-warning'>"+data.status+"</span>"
                                        }
                                        else if (data.status == "Training"){
                                            return "<span class='uk-badge uk-badge-warning'>"+data.status+"</span>"
                                        }
                                        else if (data.status == "Holiday"){
                                            return "<span class='uk-badge uk-badge-primary'>"+data.status+"</span>"
                                        }

                                        else{
                                            return "<span class='uk-badge uk-badge-danger'>"+data.status+"</span>"
                                        }

                                    },
                                },
                                {
                                    targets:3,
                                    render:function (data) {
                                        let html = $(".attendance-method-action").html() || '';
                                        return Handlebars.compile(html)({
                                            method:data
                                        });
                                    },
                                },


                            ];

                            $scope.time_based_event = ["present_time","late_time","early_time","late_and_early_time",""];

                            $scope.columnDefs.push({
                                targets:4,
                                render:function (data) {
                                    let html = $(".attendance-log-time-action").html() || '';
                                    return Handlebars.compile(html)(data);
                                },
                                orderable:false
                            });
                            $scope.table_columns_format = [
                                {
                                    label:"name",
                                    name:"Name"
                                },
                                {
                                    label:"member_id",
                                    name:"Employee ID"
                                },

                                {
                                    label:null,
                                    name:"Status"
                                },
                                {
                                    label:"mode",
                                    name:"Mode"
                                },
                            ];
                            $scope.table_columns_format.push({
                                label:null,
                                name:"Log time (In - Out)"
                            });
                            $scope.table_columns_format = $scope.table_columns_format.concat([
                                {
                                    label:"mobile",
                                    name:"Mobile"
                                },
                                {
                                    label:"designation",
                                    name:"Designation"
                                },
                                // {
                                //     label:"description",
                                //     name:"Description"
                                // },
                            ]);


                            if (!(Number($routeParams.institute_id) || 0)){
                                $scope.table_columns_format.push({
                                    label:"institute_name",
                                    name:"Branch"
                                },);
                            }

                            $scope.table_columns_format = $scope.table_columns_format.concat([
                                {
                                    label:"time",
                                    name:"Time"
                                },
                            ])


                        }
                        else if (page_name === "attendance-logs"){

                            $scope.query_data = {
                                user_type:$routeParams.user_type || '',
                                institute_id:$routeParams.institute_id || '',
                                user_id:$routeParams.user_id || '',
                            };

                            $scope.page_title = Models.readable_text($routeParams.user_type+" attendance logs");
                            Models.get_branch_info($scope.query_data.institute_id,function (branch_info) {
                                $scope.page_title += " of " + branch_info.name || '';
                            });
                            $scope.collection_name = "attendance_logs";
                            $scope.columnDefs = [

                            ];

                            $scope.table_columns_format = [
                                {
                                    label:"id",
                                    name:"Entry Sl."
                                },
                                {
                                    label:"name",
                                    name:"Name"
                                },

                                {
                                    label:"device_user_id",
                                    name:"User id"
                                },
                                {
                                    label:"device_sn",
                                    name:"Device"
                                },

                                {
                                    label:"method",
                                    name:"Method"
                                },

                                {
                                    label:"time",
                                    name:"Time"
                                },


                            ];

                        }
                        else if (page_name === "devices"){

                            $scope.query_data = {};
                            $scope.page_title = "Device list";
                            $scope.collection_name = "institute_devices";

                            $scope.columnDefs = [
                                {
                                    targets:0,
                                    render:function (name,type,data) {
                                        return "<a href='branch/"+data.type+"/"+data.member_id+"'>"+name+"</a>"
                                    },
                                },
                                
                                {
                                    targets:3,
                                    render:function (name,type,data) {
                                        return "<button class='md-btn md-btn-small delete'><i class='material-icons'>delete_forever</i> Remove</button>"
                                    },
                                },





                            ];
                            $scope.table_columns_format = [
                                {
                                    label:"institute_name",
                                    name:"Branch name"
                                },
                                {
                                    label:"name",
                                    name:"Name/Model"
                                },

                                {
                                    label:"serial_number",
                                    name:"Device sn"
                                },
                                
                                {
                                    label:null,
                                    name:"Action"
                                },


                            ];
                        }
                        else if (page_name === "video-manager"){
                            $scope.query_data = {};
                            $scope.page_title = "Video manager";
                            $scope.collection_name = "page_videos";
                            $scope.columnDefs = [
                                {
                                    targets:-1,
                                    render:function (data) {
                                        let html = $(".page-video-action").html();
                                        let template = Handlebars.compile(html)(data);
                                        return template;
                                    },
                                    orderable:false
                                },
                            ];

                            $scope.table_columns_format = [
                                {
                                    label:"title",
                                    name:"Title"
                                },
                                {
                                    label:"page_name",
                                    name:"Page"
                                },
                                {
                                    label:"category",
                                    name:"Category"
                                },
                                {
                                    label:"source_key",
                                    name:"Source key"
                                },

                                {
                                    label:"time",
                                    name:"Time"
                                },
                                {
                                    label:null,
                                    name:"Action"
                                },

                            ];
                        }
                        else if (page_name === "customer-bulk-push-pull"){
                            $scope.query_data = {};
                            $scope.page_title = "Promotions";
                            $scope.collection_name = "customer_conversation_bulk";
                            $scope.columnDefs = [
                                // {
                                //     targets: -1,
                                //     render: function (data, type, row) {
                                //         let html = $(".bulk-sms-continue").html();
                                //         let template = data;
                                //         if (html !== undefined) {
                                //             if (row.total_customer !== row.total_push_pull_processed){
                                //                 template = Handlebars.compile(html)(row);
                                //             }
                                //
                                //         }
                                //         return template;
                                //     },
                                // }

                            ];
                            $scope.table_columns_format = [
                                {
                                    label:"title",
                                    name:"Title"
                                },
                                {
                                    label:"message",
                                    name:"Message"
                                },
                                {
                                    label:"total_customer",
                                    name:"Total customer"
                                },

                                // {
                                //     label:"total_push_pull_processed",
                                //     name:"Total processed"
                                // },
                                // {
                                //     label:"total_push_pull_delivered",
                                //     name:"Total delivered"
                                // },
                                // {
                                //     label:"total_seen",
                                //     name:"Total seen"
                                // },


                                {
                                    label:"time",
                                    name:"Time"
                                },
                                // {
                                //     label:null,
                                //     name:"Action"
                                // },

                            ];
                        }
                        else if (page_name === "payroll-coverage"){
                            $scope.query_data = {};
                            $scope.page_title = "Coverage list";
                            $scope.collection_name = "coverage";
                            $scope.columnDefs = [
                                {
                                    targets:-1,
                                    render:function (data) {
                                        return `
                                            <button data-id="${data.user_id}" class="proxy-disable md-btn md-btn-flat-primary">Cancel<i class="material-icons">delete</i> </button>
                                        `;
                                    },
                                    orderable:false
                                },

                            ];
                            $scope.table_columns_format = [
                                {
                                    label:"coverage_from",
                                    name:"Assigned"
                                },
                                {
                                    label:"designation_from",
                                    name:"Designation"
                                },

                                {
                                    label:"coverage_to",
                                    name:"On behalf of"
                                },
                                {
                                    label:null,
                                    name:"Action"
                                },

                            ];
                        }

                        if (Models.logged_user_type($rootScope) === 'auditor'){
                            let index_number = Models.index_number($scope.table_columns_format,'name','Action');
                            if (index_number !== -1){
                                $scope.table_columns_format.splice(index_number,1);
                            }

                            index_number = Models.index_number($scope.columnDefs,'targets',-1);
                            if (index_number !== -1){
                                $scope.columnDefs.splice(index_number,1);
                            }

                        }

                        // make table required format
                        $scope.column_format = [];
                        let i = 0;
                        for(let item of $scope.table_columns_format){
                            let ob = {
                                data:item.label
                            };
                            if (item.label === null){
                                ob.defaultContent = "";
                            }
                            // if label is time sortable by time assign
                            if (Models.connection) {
                                if (item.label === "time" || item.label === "date_of_registration") {
                                    $scope.order = [[i, 'desc']]
                                }
                            }
                            if (!Models.connection){
                                if (item.label === "time"){
                                    $scope.order = [[i,'desc']]
                                }
                            }

                            $scope.column_format.push(ob);
                            i++;
                        }

                        // console.log(data_object);
                        // let form_data = Models.form_data_maker("",data_object);
                        $timeout(function () {
                            let options = {
                                "processing": true,
                                "serverSide": true,
                                "ajax":{
                                    url:"request",
                                    // data:data_object,
                                    data:function ( d ) {
                                        let data = {
                                            "columns": "*",
                                            "sql":"",
                                            "sql_data": {},
                                            "table_name":$scope.collection_name,
                                            "data_table":true
                                        };



                                        Object.assign(data,$scope.query_data);

                                        for (const [key, value] of Object.entries(data)) {
                                            if (typeof value === 'function'){
                                                data[key] = data[key]();
                                            }
                                        }

                                        let data_object = Models.retrive_request_object("request_data_list()");
                                        data_object['query_data']=JSON.stringify(data);

                                        return  $.extend(d, data_object);
                                    },
                                },
                                "columns":$scope.column_format,
                                "columnDefs":$scope.columnDefs,
                                "order":$scope.order,
                                pressExport:function (e, dt, node, config) {
                                    let params = dt.ajax.params();
                                    let options = {
                                        table_name:$scope.collection_name,
                                        limit:0,
                                        skip:params.start,
                                        data:{
                                            title:$scope.page_title,
                                        },
                                    };


                                    Models.export_data_from_data_table($http,options);
                                },
                                onTableInit:function (table) {

                                    if (Models.logged_user_type($rootScope) !== "auditor"){
                                        let button_template = $(".add-button").html();
                                        let button_list = Models.list_of_add_buttons();
                                        let button_data = Models.filter_in_array(button_list,{label:page_name});
                                        if (button_template !== undefined && button_data){
                                            let button_html = Models.compiler(button_template,button_data);
                                            $(".dt_colVis_buttons .btn-group").append(button_html);
                                        }
                                    }

                                    $timeout(function () {
                                        $(".dataTables_filter [type='search']").attr("placeholder", "Search...");
                                    },500);

                                    if(page_name === 'bank-cashes'){


                                        let columns_numbers = [3,-1];
                                        function columns_visible(){
                                            for(let column_number of columns_numbers){
                                                table.column(column_number).visible(true);
                                            }
                                        }
                                        function columns_disable(){
                                            for(let column_number of columns_numbers){
                                                table.column(column_number).visible(false);
                                            }
                                        }
                                        columns_disable();

                                        if (Models.logged_user_type($rootScope) !== "auditor"){
                                            let button_template = $(".bank-cash-display-template").html();
                                            $(".dt_colVis_buttons .btn-group").append(button_template);

                                            $("#page_content").on("click",".view-mode",function () {
                                                columns_disable();
                                            });
                                            $("#page_content").on("click",".input-mode",function () {
                                                columns_visible();
                                            });
                                        }

                                        $("#dt_tableHeeshab_wrapper .dataTables_length").append($(".bank-type-template").html());
                                        $(".dt_colVis_buttons .btn-group .buttons-print").addClass("uk-hidden");
                                        $(".dt_colVis_buttons .btn-group .buttons-copy").after($(".window-print-button-template").html());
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
                                                    instance.addOption({
                                                        label:'All',
                                                        value:'all'
                                                    });

                                                    instance.setValue('all');
                                                });
                                            },
                                            onChange:function (value) {
                                                $scope.$applyAsync(function () {
                                                    $scope.query_data = {
                                                        bank_type:value
                                                    };
                                                    table.ajax.reload();
                                                })
                                            }

                                        });




                                    }

                                    else if(page_name === 'items'){
                                        let button_template = $(".export-branch-items").html();
                                        let item_additional_fields = Models.software_setting_by_key("item_additional_fields",$rootScope);
                                        $(".heading-addition").html(Models.compiler(button_template,{item_additional_fields,code_image: (item_additional_fields.barcode.active || item_additional_fields.qrcode.active) ? 1 : 0}));

                                        $(".export-branch-items").click(function () {
                                            Models.request_sender($http,'other','items_opening_balance_importer',function (data,status) {
                                                if (data.status){
                                                    Models.add_action(data,$location);
                                                    Models.file_downloader($http,{
                                                        file_path:data.data,
                                                        file_name:"Item opening balance importer "
                                                    },function () {

                                                    },true);

                                                }

                                            });
                                        })

                                    }
                                    else if(page_name === 'attendance-report' || page_name === 'attendance-logs'){
                                        $(".buttons-print").remove();
                                        let button_container = table.buttons().container();
                                        button_container.append(
                                            Models.compiler($(".print-button-template").html() || '',{})
                                        );

                                    }

                                    else if(page_name === 'home' || page_name === 'dashboard' || page_name === '' ){
                                        let button_template = $(".full-screen-action").html();
                                        $(".dt_colVis_buttons").append(button_template);
                                        altair_helpers.full_screen("#table_full_screen_toggle",".documents-flow-table #page_content_inner");
                                        let table_load_interval;
                                        function table_load_on() {
                                            table_load_interval = setInterval(function () {
                                                table.draw();
                                            },10000);
                                            Models.intervals.push({
                                                key:"dashboard_documents_table",
                                                id:table_load_interval
                                            });
                                        }
                                        function table_load_off(){
                                            clearInterval(table_load_interval);
                                        }

                                        table_load_on();
                                        $("#page_content").on("mouseover",".documents-flow-table #page_content_inner",function () {

                                            table_load_off();
                                        });
                                        $("#page_content").on("mouseout",".documents-flow-table #page_content_inner",function () {
                                            table_load_on();
                                        });



                                    }


                                    if (page_name === 'attendance-report'){
                                        let button_container = table.buttons().container();
                                        let institute_select_element = $(".attendance-date-option-template").html();
                                        if (institute_select_element !== undefined){
                                            button_container.append( Models.compiler(institute_select_element,{
                                                date:moment().format("YYYY-MM-DD"),
                                                institute_id:$routeParams.institute_id || '',
                                                user_id:$routeParams.user_id || '',
                                                user_type:$routeParams.user_type || '',
                                            }) );

                                            $('.attendance-date').change(function () {
                                                let that = this;
                                                $scope.$applyAsync(function () {
                                                    $scope.query_data.date = $(that).val();
                                                    table.draw();

                                                });
                                            });

                                            $(".report-institute-selectize-area").removeClass("uk-hidden");

                                            Models.branch_finder($http,$rootScope,{
                                                element:".report-institute-selectize",
                                                onInitialize:function(instance){
                                                    instance.addOption({
                                                        label:"All branch",
                                                        name:"All branch",
                                                        address:"",
                                                        value:"",
                                                        code:"",
                                                    });

                                                    instance.setValue($routeParams.institute_id || '',"silent");
                                                },
                                                onChange:function (value) {
                                                    $scope.$applyAsync(function () {
                                                        $location.path("attendance-report/"+$routeParams.user_type+"/"+(value || 0 )+"/"+($routeParams.user_id || '')+"/"+($routeParams.event_type || ''));

                                                    });

                                                }
                                            });





                                        }
                                    }


                                    if (page_name === "product-sections"){
                                        let button_template = $(".sorting-link").html();
                                        if (button_template !== undefined) {
                                            let button_html = Models.compiler(button_template,{
                                                link:"section-sorting",
                                                name:"Sorting",
                                            });
                                            $(".dt_colVis_buttons .btn-group").append(button_html);
                                        }

                                    }
                                    else if (page_name === "product-section-blocks"){
                                        let button_template = $(".sorting-link").html();
                                        if (button_template !== undefined) {
                                            let button_html = Models.compiler(button_template,{
                                                link:"section-block-sorting/"+$routeParams.section_id,
                                                name:"Sorting",
                                            });
                                            $(".dt_colVis_buttons .btn-group").append(button_html);
                                        }

                                    }
                                    else if (page_name === "shipment"){
                                        Models.request_sender($http,"get","get_shipment_basic",function (response) {
                                            $scope.page_title = "Shipment items of "+response.data.name;

                                            if (Models.logged_branch_id($rootScope) === response.data.branch_id && Number(response.data.transfer)){
                                                $location.path("/shipment-to-invoice/"+$routeParams.id);
                                                return;
                                            }
                                            response.data.shipping_advance_fields = Models.permission_of_part("shipping_advance_fields",$rootScope);
                                            $("#dt_tableHeeshab_processing").after(Models.compiler($(".shipment-calculation-template").html(),response.data));

                                            Models.branch_finder($http,$rootScope,{
                                                element:".branch-selectize",
                                                onInitialize:function (instance) {
                                                    instance.removeOption(Models.logged_branch_id($rootScope));
                                                }
                                            });
                                            $(".shipment-transfer").click(function () {
                                                Models.request_sender($http,"post","shipment_transfer",function (response) {
                                                    if (response.status){
                                                        Models.notify("Shipment transfer done.");
                                                        $route.reload();
                                                    }
                                                },[],{
                                                    form_name:$(this).closest("form")
                                                })
                                            });
                                        },["'"+$routeParams.id+"'"]);

                                    }
                                    else if (page_name === "lc-shipment"){
                                        Models.request_sender($http,"get","get_lc_shipment_basic",function (response) {
                                            $scope.page_title = "LC Shipment items of "+response.data.name;

                                            response.data.shipping_advance_fields = Models.permission_of_part("shipping_advance_fields",$rootScope);
                                            response.data.lc_status_update_permission = Models.permission_of_part("lc_status_update",$rootScope);
                                            $("#dt_tableHeeshab_processing").after(Models.compiler($(".lc-shipment-calculation-template").html(),response.data));
                                            Models.custom_selectize(".shipment-status-selectize",{
                                                options:[
                                                    {
                                                        "label":"Emergency",
                                                        "value":"Emergency",
                                                    },
                                                    {
                                                        "label":"Important",
                                                        "value":"Important",
                                                    },
                                                ],
                                                onInitialize:function () {
                                                    this.setValue(response.data.status_text);
                                                }
                                            });


                                            $(".shipment-status-form").submit(function (e) {
                                                e.preventDefault();
                                                Models.request_sender($http,"update","lc_shipment_status_update",function (response) {
                                                    if (response.status){
                                                        Models.notify("LC Shipment status updated.");
                                                        $route.reload();
                                                    }
                                                },[],{
                                                    form_name:$(this)
                                                })
                                            });

                                            $("#page_content").on("submit",".claim-form",function (e) {
                                                e.stopImmediatePropagation();
                                                e.preventDefault();

                                                let that = this;
                                                Models.request_sender($http,"update","lc_shipment_claim_update",function (response) {
                                                    if (response.status){
                                                        Models.notify("Claim has been saved.");
                                                        $(that).addClass("uk-hidden");
                                                        $(that).closest(".claim-content-area").find(".claim-content").text(response.data);
                                                        $(that).closest(".claim-content-area").find(".claim-button").removeClass("uk-hidden");
                                                    }
                                                },[],{
                                                    form_name:$(this)
                                                })
                                            });

                                            $("#page_content").on("click",".claim-button",function (e) {
                                                e.stopImmediatePropagation();
                                                e.preventDefault();

                                                $(this).addClass("uk-hidden");
                                                $(this).closest(".claim-content-area").find(".claim-form").removeClass("uk-hidden");
                                            });


                                            $(".dt_colVis_buttons .btn-group").append("<div class='uk-display-inline-block uk-margin-large-left' style='min-width:300px;vertical-align: top'>"+
                                                Models.shipment_status_html(response.data.status_text)
                                                + Models.compiler($(".shipment-purchase-info-template").html(),response.data)
                                                +"</div>");

                                            $(".shipment-transfer").click(function () {
                                                Models.request_sender($http,"post","lc_shipment_transfer",function (response) {
                                                    if (response.status){
                                                        Models.notify("LC Shipment confirmed.");
                                                        $route.reload();
                                                    }
                                                },[],{
                                                    form_name:$(this).closest("form")
                                                })
                                            });

                                        },["'"+$routeParams.id+"'"]);

                                    }

                                    else if (page_name === "shipment-to-invoice"){
                                        Models.request_sender($http,"get","get_shipment_basic",function (response) {
                                            $scope.page_title = "Shipment items of "+response.data.name;
                                            $("#dt_tableHeeshab").before(Models.compiler($(".shipment-profit-calculation-template").html(),response.data));
                                        },["'"+$routeParams.id+"'"]);

                                    }


                                }
                            };
                            let table = altair_datatables.dt_tableHeeshab(options);
                            if (table !== undefined){
                                let container = table.table_container;
                                table.on("draw",function (e,dt) {
                                    // console.log(dt.json);
                                    // let params = table.ajax.params();

                                    if ($(".item-unit:visible").length){
                                        Models.custom_selectize(".item-unit");
                                        altair_md.checkbox_radio();
                                    }
                                    else if ($(".bank-cash-permission-checkbox:visible").length){
                                        Models.init_requirement();
                                    }


                                    if (page_name === "branch-items" || page_name === "warehouse-items"  ){
                                        let action_column = container.find("thead tr:first th:last");
                                        let mark_template = $(".mark-action-template").html();
                                        let footer_action_column = container.find("tfoot tr:first th:last");
                                        action_column.html(mark_template);
                                        footer_action_column.html(mark_template);
                                        let mark_save_button = $(".mark-save-button").html();
                                        footer_action_column.append(mark_save_button);
                                    }
                                    else if (page_name === "shipment-to-invoice" ){
                                        Models.request_sender($http,"get","get_shipment_basic",function (response) {
                                            if (response.data.branch_id === Models.logged_branch_id($rootScope)){
                                                if (Number(response.data.status) !== 1) {
                                                    let action_column = container.find("thead tr:first th:last");
                                                    let mark_template = $(".shipment-mark-dropdown-action-template").html();
                                                    let footer_action_column = container.find("tfoot tr:first th:last");
                                                    action_column.html(mark_template);
                                                    footer_action_column.html(mark_template);
                                                    let mark_save_button = $(".shipment-mark-save-button").html();
                                                    footer_action_column.append(mark_save_button);
                                                    altair_md.checkbox_radio();

                                                    $('.shipment-mark-checkbox [data-md-icheck]').each(function () {
                                                        $(this).on('ifChanged', function(event){
                                                            let total_checked = 0;
                                                            $("#dt_tableHeeshab_wrapper tr").each(function () {
                                                                if ($(this).find('.shipment-mark-checkbox [data-md-icheck]').prop("checked")) {
                                                                    total_checked++;
                                                                }
                                                            });

                                                            if ($("#dt_tableHeeshab_wrapper tbody tr").length === total_checked){
                                                                $(".shipment-unmark-all").removeClass("uk-hidden");
                                                                $(".shipment-mark-all").addClass("uk-hidden");
                                                            }
                                                            else{
                                                                $(".shipment-unmark-all").addClass("uk-hidden");
                                                                $(".shipment-mark-all").removeClass("uk-hidden");
                                                            }

                                                        });
                                                    });

                                                }
                                                else{
                                                    table.column(-1).visible(false);
                                                }

                                            }
                                            else{
                                                table.column(-1).visible(false);
                                            }


                                        },["'"+$routeParams.id+"'"]);
                                        

                                    }

                                    else if (page_name === 'sms-logs'){
                                        $timeout(function () {
                                            $('.more_content').readmore({
                                                speed: 100,
                                                collapsedHeight: 40,
                                                heightMargin: 16,
                                                moreLink: '<a href="#">Read More</a>',
                                                lessLink: '<a href="#">Close</a>',
                                                embedCSS: true,
                                                blockCSS: 'display: block; width: 100%;',
                                                startOpen: false,
                                                blockProcessed: function() {},
                                                beforeToggle: function(){},
                                                afterToggle: function(){}
                                            });
                                        });

                                    }
                                    else if(page_name === 'bank-cashes'){
                                        let mark_template = $(".total-bank-balance-template").html();
                                        let total_balance = 0;
                                        table.ajax.json().data.forEach(function (item) {
                                            total_balance += Number(item.balance);
                                        });

                                        let button_html = Models.compiler(mark_template,{
                                            total_balance
                                        });
                                        $("#dt_tableHeeshab tfoot").empty();
                                        if (table.ajax.json().data.length){
                                            $("#dt_tableHeeshab tbody").append(button_html);
                                        }




                                    }

                                    if (page_name === "registration-requests"){
                                        let clipboard = new ClipboardJS('.copy-btn');
                                        clipboard.on('success', function(e) {
                                            Models.notify("Copied");
                                            e.clearSelection();
                                        });

                                    }
                                    if (page_name === "courier-reconciliation"){
                                        Models.init_requirement();

                                    }


                                    if (page_name === "attendance-report"){
                                        $scope.$applyAsync(function () {

                                            $scope.page_title = $scope.page_title.replace(/\d*\)/," "+dt.json.recordsTotal+")")
                                        })

                                    }



                                });

                                container.on("click",".default-courier",function () {
                                    let row = table.row( $(this).closest("tr") );
                                    let data = row.data();
                                    let id = data.id;
                                    Models.confirm(function () {
                                        Models.request_sender($http,"update","set_default_courier",function (data) {
                                            if (data.status){
                                                row.draw(false);
                                            }
                                        },["'"+id+"'"]);
                                    });


                                });
                                container.on("click",".delete",function () {
                                    let row = table.row( $(this).closest("tr") );
                                    let data = row.data();
                                    let id = data.id;
                                    let user_id_collection_names = ['customers','vendors'];
                                    if (user_id_collection_names.indexOf($scope.collection_name) !== -1){
                                        id = data.user_id;
                                    }
                                    else if($scope.collection_name === "items"){
                                        id = data.item_id;
                                    }

                                    let table_name = $scope.collection_name;
                                    let logged_user_type = Models.logged_user_type($rootScope);
                                    if (logged_user_type !== "system_designer"){
                                        Models.delete_confirm(function () {
                                            let form_content = $(".modal-with-delete-reason");
                                            let password = form_content.find("[name='password']").val();
                                            let reason = form_content.find("[name='reason']").val();
                                            let password_confirm_data = {
                                                data:{
                                                    password:password,
                                                    reason:reason,
                                                }
                                            };
                                            Models.request_sender($http,"get","password_checker",function (response) {
                                                if (response.status){
                                                    Models.request_sender($http,"other","deleter",function (data) {
                                                        if (data.status){
                                                            let delete_type = "";

                                                            if ($scope.collection_name === "items"){
                                                                delete_type = "item_delete";
                                                            }
                                                            else if (page_name === "customers"){
                                                                delete_type = "customer_delete";
                                                            }
                                                            else if (page_name === "vendors"){
                                                                delete_type = "vendor_delete";
                                                            }
                                                            else{
                                                                delete_type = $scope.collection_name;
                                                            }

                                                            password_confirm_data.data.table_name = table_name;
                                                            password_confirm_data.data.affected_id = id;
                                                            password_confirm_data.data.delete_type = delete_type;
                                                            password_confirm_data.data.description = data.description || '';
                                                            Models.request_sender($http,"post","add_delete_reason",function (reason_response) {
                                                                if(reason_response.status){

                                                                }
                                                            },[],password_confirm_data);


                                                            row.remove().draw(false);

                                                        }
                                                    },["'"+table_name+"'",id]);
                                                }
                                            },[],password_confirm_data);

                                        },function () {

                                        },{onModalShow:function (modal) {
                                                $(".modal-with-delete-reason").css({"font-size":"14px"});
                                                Models.init_requirement();
                                            }});
                                    }
                                    else{
                                        Models.confirm(function () {

                                            Models.request_sender($http,"other","deleter",function (data) {
                                                if (data.status){
                                                    row.remove().draw(false);

                                                }
                                            },["'"+table_name+"'","'"+id+"'"]);
                                        });

                                    }


                                });
                                container.on("click", ".bulk-continue", function () {
                                    let id = $(this).attr("data-id");
                                    Models.request_sender($http,"update","resend_bulk_push_pull",function (response) {
                                        if (response.status){
                                            Models.notify("All message delivered");
                                        }
                                        table.draw(false);


                                    },["'"+id+"'"],{
                                        data:{
                                            campaign_id:id
                                        }
                                    });

                                });

                                container.on("click", ".proxy-disable", function () {
                                    let id = $(this).attr("data-id");
                                    Models.request_sender($http,"update","disable_coverage",function (response) {
                                        if (response.status){
                                            Models.notify("Deactivated");
                                        }
                                        table.draw(false);


                                    },["'"+id+"'"]);

                                });

                                container.on("click",".mark-all",function () {
                                    container.find("tbody .add-item-to-branch").addClass("uk-hidden");
                                    container.find("tbody .mark-checkbox").removeClass("uk-hidden");
                                    container.find("tbody .mark-checkbox").each(function() {
                                        let check_box = $(this).find("input");
                                        check_box.iCheck('check');
                                    });
                                    container.find(".save-marked").removeClass("uk-hidden");
                                    container.find(".unmark-all").removeClass("uk-hidden");

                                });
                                container.on("click",".unmark-all",function () {
                                    container.find("tbody .add-item-to-branch").removeClass("uk-hidden");
                                    container.find("tbody .mark-checkbox").addClass("uk-hidden");
                                    container.find("tbody .mark-checkbox").each(function() {
                                        let check_box = $(this).find("input");
                                        check_box.iCheck('uncheck');
                                    });
                                    container.find(".save-marked").addClass("uk-hidden");
                                    container.find(".unmark-all").addClass("uk-hidden");

                                });
                                container.on("click",".save-marked",function () {
                                    let form_data = [];
                                    container.find("tbody tr").each(function () {
                                        let this_row = $(this);
                                        let checkbox = this_row.find(".mark-checkbox input").prop("checked");
                                        if (checkbox){
                                            let price = this_row.find("[name='price']").val();
                                            let quantity = this_row.find("[name='quantity']").val();
                                            let date = this_row.find("[name='date']").val();
                                            let unit = this_row.find(".item-unit").val();
                                            let row_data = table.row( this_row ).data();
                                            let item_id = row_data.item_id;
                                            let branch_item_id = row_data.branch_item_id;
                                            let default_unit_id = row_data.default_unit_id;
                                            let assign = 0;
                                            if (row_data.stock){
                                                assign = 1;
                                            }
                                            form_data = form_data.concat([
                                                {
                                                    name:"price[]",
                                                    value: price
                                                },
                                                {
                                                    name:"quantity[]",
                                                    value: quantity
                                                },
                                                {
                                                    name:"date[]",
                                                    value: date
                                                },
                                                {
                                                    name:"unit[]",
                                                    value: unit
                                                },
                                                {
                                                    name:"item_id[]",
                                                    value: item_id
                                                },
                                                {
                                                    name:"assign[]",
                                                    value: assign
                                                },
                                                {
                                                    name:"default_unit_id[]",
                                                    value: default_unit_id
                                                },
                                                {
                                                    name:"branch_item_id[]",
                                                    value: branch_item_id
                                                },



                                            ])
                                        }

                                    });
                                    let other_options = {
                                        data_list:form_data
                                    }

                                    if (!form_data.length){
                                        Models.notify("At least 1 item required");
                                        return;
                                    }
                                    Models.confirm(function () {
                                        Models.request_sender($http,"post","add_item_to_branch_multiple",function (response) {
                                            if (response.status){
                                                Models.notify("Add to store done.");
                                                table.draw(false);

                                            }
                                            else{
                                                Models.notify("Data initiate failed");
                                            }
                                        },[],other_options);
                                    })
                                });


                                container.on("click",".shipment-mark-all",function () {
                                    container.find("tbody .shipment-mark-checkbox").each(function() {
                                        let check_box = $(this).find("input");
                                        check_box.iCheck('check');
                                    });
                                    // container.find(".shipment-save-marked").removeClass("uk-hidden");
                                    container.find(".shipment-unmark-all").removeClass("uk-hidden");
                                    container.find(".shipment-mark-all").addClass("uk-hidden");

                                });
                                container.on("click",".shipment-unmark-all",function () {
                                    container.find("tbody .shipment-mark-checkbox").each(function() {
                                        let check_box = $(this).find("input");
                                        check_box.iCheck('uncheck');
                                    });
                                    // container.find(".shipment-save-marked").addClass("uk-hidden");
                                    container.find(".shipment-unmark-all").addClass("uk-hidden");
                                    container.find(".shipment-mark-all").removeClass("uk-hidden");

                                });

                                container.on("click",".shipment-save-marked",function () {
                                    let form_data = [];
                                    container.find("tbody tr").each(function () {
                                        let this_row = $(this);
                                        let checkbox = this_row.find(".shipment-mark-checkbox input").prop("checked");
                                        if (checkbox){
                                            form_data = form_data.concat([
                                                {
                                                    name:"shipment_item_row_id[]",
                                                    value: this_row.find(".shipment-mark-checkbox input").attr("data-id")
                                                },
                                            ])
                                        }

                                    });


                                    if (!form_data.length){
                                        Models.notify("At least 1 item required");
                                        return;
                                    }

                                    Models.request_sender($http,"post","shipment_to_invoice",function (response) {
                                        if (response.status){
                                            $location.path("/invoice/draft");

                                        }
                                        else{
                                            Models.notify("Shipment marking data save failed");
                                        }
                                    },[],{
                                        data_list:form_data,
                                        data:{
                                            shipment_id:$routeParams.id
                                        }
                                    });

                                });




                                container.on("click",".add-item-to-branch",function () {
                                    let this_tr =$(this).closest("tr");
                                    let row = table.row( this_tr );
                                    Models.confirm(function () {
                                        let data = row.data();
                                        let item_id = data.item_id;
                                        let branch_item_id = data.branch_item_id;
                                        let user_item_id = data.user_item_id;
                                        let quantity = this_tr.find("[name='quantity']").val();
                                        let item_unit = this_tr.find("[name='item_unit']").val();
                                        let date = this_tr.find("[name='date']").val();
                                        let price = this_tr.find("[name='price']").val();
                                        let assign = 0;
                                        if (data.stock){
                                            assign = 1;
                                        }

                                        let other_option= {
                                            data:{
                                                item_id:item_id,
                                                quantity:quantity,
                                                item_unit:item_unit,
                                                date:date,
                                                assign:assign,
                                                price:price,
                                                branch_item_id:branch_item_id
                                            }
                                        };
                                        let request_name = "add_item_to_branch";
                                        if (page_name === 'warehouse-items'){
                                            request_name = "add_item_to_ware_house";
                                            let ware_house_id = $(".ware-house-selectize").val();
                                            if (ware_house_id !== ''){
                                                other_option.data.ware_house_id = ware_house_id;
                                                other_option.data.user_item_id = user_item_id;
                                            }
                                            else{
                                                Models.notify("Select a warehouse");
                                                return false;
                                            }
                                        }
                                        Models.request_sender($http,"post",request_name,function (data) {
                                            if (data.status){
                                                Models.notify("Add to delivery center done.");
                                                table.draw(false);

                                            }
                                        },[],other_option);
                                    });

                                });
                                container.on("click",".bank-cash-new-balance-button",function () {
                                    let this_tr =$(this).closest("tr");
                                    let row = table.row( this_tr );
                                    Models.confirm(function () {
                                        let data = row.data();
                                        let bank_id = data.id;
                                        let amount = this_tr.find("[name='amount']").val();
                                        let other_option= {
                                            data:{
                                                account_id:bank_id,
                                                amount
                                            }
                                        };

                                        Models.request_sender($http,"post",'bank_balance_increment',function (data) {
                                            if (data.status){
                                                Models.notify("Bank balance added");
                                                table.draw(false);

                                            }
                                        },[],other_option);
                                    });

                                });

                                container.on("click",".contact-request-confirm",function () {
                                    let this_tr =$(this).closest("tr");
                                    let row = table.row( this_tr ).data();
                                    Models.confirm(function () {
                                        Models.request_sender($http,"update",'contact_request_status_change',function (data) {
                                            if (data.status){
                                                Models.notify("Changed has been saved");
                                                table.draw(false);

                                            }
                                        },[row.id]);
                                    });

                                });

                                container.on("ifChanged",".bank-cash-permission-checkbox input",function () {
                                    let check_box = $(this);
                                    let status = check_box.prop("checked");
                                    let this_tr =$(this).closest("tr");
                                    let row = table.row( this_tr );
                                    let data = row.data();
                                    if (status){
                                        status = 1;
                                    }
                                    else{
                                        status = 0;
                                    }
                                    let bank_id = data.bank_id;
                                    let assign = 0;
                                    if (data.branch_id){
                                        assign = 1;
                                    }
                                    let other_option= {
                                        data:{
                                            bank_id:bank_id,
                                            status:status,
                                            assign:assign
                                        }
                                    };

                                    Models.request_sender($http,"post","bank_cash_permission",function (data) {
                                        if (data.status){
                                            Models.notify("Done.");
                                            if (Models.is_offline_permission($rootScope)){
                                                // save the new data into offline database
                                                Models.set_offline_connection($rootScope,function (connection) {
                                                    let prepare_data = {
                                                        bank_cashes: data.offline_bank_info,
                                                    };

                                                    Models.insert_offline_data(connection,prepare_data,function (status,error) {
                                                        if (!status){
                                                            Models.notify(error);
                                                        }

                                                    });

                                                });
                                            }
                                            // table.draw();
                                        }
                                    },[],other_option);

                                });

                                container.on("click",".request-honor,.request-cancel",function () {
                                    let activity_type = 1;
                                    if ($(this).hasClass("request-cancel")){
                                        activity_type = 3;
                                    }
                                    let row = table.row( $(this).closest("tr") );
                                    let data = row.data();
                                    Models.confirm(function () {
                                        let tb_row = $(this).closest("tr");

                                        let other = {
                                            data:{
                                                document_id:data.document_id,
                                                activity:activity_type
                                            }
                                        };
                                        Models.request_sender($http,"update","change_payment_request_status",function (data) {
                                            if (data.status){
                                                table.draw(false);

                                            }

                                        },[],other);
                                    });



                                });
                                container.on("click",".appointment-request-honor,.appointment-request-cancel",function () {
                                    let activity_type = 1;
                                    if ($(this).hasClass("appointment-request-cancel")){
                                        activity_type = 3;
                                    }
                                    let row = table.row( $(this).closest("tr") );
                                    let data = row.data();
                                    Models.confirm(function () {
                                        let tb_row = $(this).closest("tr");

                                        let request_id = data.id;
                                        let other = {
                                            data:{
                                                request_id:request_id,
                                                activity:activity_type
                                            }
                                        };
                                        Models.request_sender($http,"update","change_appointment_request_status",function (data) {
                                            if (data.status){
                                                table.draw(false);
                                            }

                                        },[],other);
                                    });



                                });

                                container.on("click",".db-update",function () {
                                    let row = table.row( $(this).closest("tr") );
                                    let data = row.data();
                                    Models.confirm(function () {
                                        let tb_row = $(this).closest("tr");

                                        let user_id = data.user_id;
                                        Models.request_sender($http,"other","sub_domain_database_update",function (data) {
                                            if (data.status){
                                                table.draw(false);
                                            }

                                        },["'"+user_id+"'"]);
                                    });



                                });
                                container.on("click",".switch-site",function () {
                                    let row = table.row( $(this).closest("tr") );
                                    let data = row.data();
                                    let sub_domain = data.sub_domain;
                                    Models.request_sender($http,"other","authorize_token_generate",function (response) {
                                        if (response.status){
                                            let new_window = window.open(data.company_link+"/switch-site/"+response.token,"_blank");
                                            new_window.focus();
                                        }
                                    },["'"+sub_domain+"'"]);
                                });



                            }

                        });
                    },200)
                });



            });
        })

    });

}]);