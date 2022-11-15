// add product section block
app.register.controller("add_product_section_block",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {

    $scope.page_title = "Add product section block ";

    Models.item_resource(function () {
        Models.dropify_resource(function () {
            Models.script_load("static/app/assets/js/ng-functions/document.js",function () {
                Models.script_load("static/app/assets/js/ng-functions/image_size.js", function () {
                    Models.get_basic_info($http, $rootScope, function () {
                        Models.request_sender($http, "get", "product_section_info", function (data) {
                            $scope.product_section = data;
                            $scope.page_title += " of (" + $scope.product_section.name + ")";
                            $timeout(function () {
                                let upload_image_size = Models.image_size_by_block($scope.product_section.block_per_line);

                                $(".dropify")
                                    .attr("data-min-width", upload_image_size.width)
                                    .attr("data-max-width", upload_image_size.width)
                                    .attr("data-min-height", upload_image_size.height)
                                    .attr("data-max-height", upload_image_size.height);
                                $(".image-messages .width").text(upload_image_size.width);
                                $(".image-messages .height").text(upload_image_size.height);

                                Models.dropify();
                                Models.init_requirement();
                                Models.custom_selectize(".layout-type-selectize", {
                                    options: [
                                        {
                                            label: "Image",
                                            value: "image",
                                        },
                                        {
                                            label: "Item",
                                            value: "item",
                                        },
                                        // {
                                        //     label:"Flash sale",
                                        //     value:"flash_sale",
                                        // },
                                    ],
                                    onInitialize: function () {
                                        this.setValue('image');

                                    },
                                    onChange: function (value) {
                                        if (value !== "") {
                                            if (value === "item") {
                                                $(".item-section,.description").removeClass("uk-hidden");
                                                $(".image-section,.flash-sale-section,.link").addClass("uk-hidden");
                                                Models.init_requirement();
                                            }
                                            else if (value === "image") {
                                                $(".item-section,.flash-sale-section").addClass("uk-hidden");
                                                $(".image-section,.description,.link").removeClass("uk-hidden");
                                                Models.init_requirement();
                                            }
                                            else if (value === "flash_sale") {
                                                $(".item-section,.description").addClass("uk-hidden");
                                                $(".image-section,.flash-sale-section,.link").removeClass("uk-hidden");
                                                altair_uikit.reinitialize_grid_margin();
                                            }


                                        }
                                    }
                                });
                                $("#page_content").on("keyup change", "[name='start_date'],[name='start_time'],[name='end_date'],[name='end_time']", function () {
                                    let flash_page_url = "flash-sale";
                                    let start_date = $("[name='start_date']").val();
                                    let start_time = $("[name='start_time']").val();
                                    let end_date = $("[name='end_date']").val();
                                    let end_time = $("[name='end_time']").val();
                                    let full_url = flash_page_url + "/" + start_date + " " + start_time + ":00/" + end_date + " " + end_time + ":00";
                                    $("[name='link']").val(full_url);
                                    Models.init_requirement();
                                });
                                Models.branch_item_finder($http, $rootScope, {
                                    key_name: 'product_section_item',
                                    dropDownAnimation: true,
                                    stock_required: false,
                                    shopping: true,
                                    element: ".block-item-selectize",
                                    inventory_type: 'finish_goods',
                                }, $scope);

                            });

                            // console.log(data);
                        }, ["'" + $routeParams.section_id + "'", 1]);
                    });

                    $scope.submit = function () {
                        let other_data = {
                            form_name: ".add-product-section-block",
                            data: {
                                section_id: $routeParams.section_id
                            }
                        };
                        Models.request_sender($http, 'post', "add_product_section_block", function (data) {
                            // console.log(data);
                            if (data.status) {
                                Models.add_action(data, $location, "/product-section-blocks/" + $routeParams.section_id);
                            }

                        }, [], other_data)
                    };
                });
            });
        });
    });


}]);
