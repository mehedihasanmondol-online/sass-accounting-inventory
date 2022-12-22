// item view
app.register.controller("item_details",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.vat_switch = 0;
    $scope.commission_switch = 0;
    $scope.labor_cost_switch = 0;
    let item_id = $routeParams.item_id;
    $scope.customize_permission = 0;
    $rootScope.rows = [];
    $rootScope.navigator_switch = 1;
    $scope.item_loaded = 0;
    $scope.main_content_height_set = function(){
        let image_content = $(".image-content");
        let item_content = $(".item-content");
        image_content.height("auto");
        item_content.height("auto");

        let image_height = image_content.height();
        let item_height = item_content.height();
        if (item_height > image_height){
            item_content.height(item_height);
            image_content.height(item_height);
        }
        else if(item_height < image_height){
            item_content.height(image_height);
            image_content.height(image_height);
        }
    };

    let rating_instance;

    $scope.item_url = "";

    $scope.review_table_load = function(){
        Models.data_table_resource(function () {
            rating_instance.script_load(function () {
                Models.handlebars_resource(function () {
                    $scope.$applyAsync(function () {
                        $timeout(function () {
                            $scope.columnDefs = [];
                            $scope.order = [];
                            let page_name = Models.page_name($location);
                            $scope.query_data = {
                                item_id:$scope.item.item_id
                            };

                            $scope.page_title = "Item reviews";
                            $scope.collection_name = "item_reviews";
                            $scope.columnDefs = [
                                {
                                    targets:0,
                                    render:function (data) {
                                        data.time = moment(data.time).format("MMMM Do YYYY");
                                        return Handlebars.compile($(".review-template").html() || "")(data);
                                    },
                                    orderable:false
                                },
                            ];

                            $scope.table_columns_format = [
                                {
                                    label:null,
                                    name:"Review"
                                },
                            ];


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
                                    if (item.label === "time") {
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
                            let data = {
                                "columns": "*",
                                "sql":"",
                                "sql_data": {},
                                "table_name":$scope.collection_name,
                                "data_table":true
                            };

                            Object.assign(data,$scope.query_data);
                            let data_object = Models.retrive_request_object("request_data_list()");
                            data_object['query_data']=JSON.stringify(data);
                            // console.log(data_object);
                            // let form_data = Models.form_data_maker("",data_object);
                            $timeout(function () {
                                let options = {
                                    "processing": true,
                                    "serverSide": true,
                                    "ajax":{
                                        url:"request",
                                        data:data_object,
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
                                        $timeout(function () {
                                            $(".dataTables_filter [type='search']").attr("placeholder", "Search...");
                                            $(".item-review-table .dt_colVis_buttons,.item-review-table #dt_tableHeeshab_filter").addClass("uk-hidden");
                                        },500);

                                    }
                                };
                                let table = altair_datatables.dt_tableHeeshab(options);
                                if (table !== undefined){
                                    table.on("draw",function (e,dt) {

                                        rating_instance.rating({
                                            enabled: false,
                                            starHeight: 16,
                                            step: true,
                                            element:".rating"
                                        });
                                        $(".total-review").text(dt.json.recordsTotal);

                                        $("#tabs_1").on("change.uk.tab",function (event,active) {
                                            let tab_name = active.find("a").text();
                                            if (tab_name === "Review"){
                                                dt.json.data.forEach(function (item) {
                                                    rating_instance.rating({
                                                        enabled: false,
                                                        starHeight: 16,
                                                        step: true,
                                                        element:"#review_rating_" + item.id
                                                    });


                                                })
                                            }


                                        });
                                    });
                                }

                            });
                        },200)
                    });

                })
            });


        });
    };
    Models.multiple_script_loader([
        "static/app/assets/js/ng-functions/ecommerce-item.js",
        "static/app/assets/js/ng-functions/image_size.js",
        "static/app/assets/js/plugins/Lightweight-jQuery-Read-More-Link-Plugin-Readmore-js/readmore.js"
    ],function () {
        Models.clip_board_resource(function () {
            $scope.$applyAsync(function () {
                Models.get_basic_info($http,$rootScope,function () {
                    if (Models.logged_user_type($rootScope) !== "auditor"){
                        $scope.customize_permission = 1;
                    }
                    let invoice_optional_inputs = Models.software_setting_by_key("invoice_optional_inputs",$rootScope);
                    if (invoice_optional_inputs){
                        if (invoice_optional_inputs.vat == 1 && invoice_optional_inputs.vat_type === 'item'){
                            $scope.vat_switch = 1;
                        }


                    }
                    $scope.item_additional_fields = Models.software_setting_by_key('item_additional_fields',$rootScope);
                    $scope.manufacture_switch = Models.is_manufacture_switch_on($rootScope);
                    $scope.ecommerce = Models.software_setting_by_key("ecommerce",$rootScope);
                    $scope.item_url = Models.site_protocol($rootScope) + "://" + Models.main_domain($rootScope) + "/item-details/"+$routeParams.item_id;


                    Models.request_sender($http,"get","ecommerce_item_info",function (data) {
                        $scope.item = data;
                        $scope.item.size_field_show = 1;
                        $scope.item_loaded = 1;
                        $rootScope.ecommerce_route = [
                            {
                                link:"/shopping",
                                name:"Shopping",
                                click_able:true
                            },
                            {
                                link:"/shopping/"+$routeParams.item_id,
                                name:$scope.item.name,
                                click_able:false
                            },

                        ];

                        $rootScope.rows.push(data);
                        $timeout(function () {
                            $('.more_content').readmore({
                                speed: 100,
                                collapsedHeight: 140,
                                heightMargin: 10,
                                moreLink: '<a href="#">Read More</a>',
                                lessLink: '<a href="#">Close</a>',
                                embedCSS: true,
                                blockCSS: 'display: block; width: 100%;',
                                startOpen: false,
                                blockProcessed: function() {},
                                beforeToggle: function(){},
                                afterToggle: function(){
                                    if ($window.width() >= 768){
                                        $scope.main_content_height_set();

                                    }
                                }
                            });

                            $("#tabs_1").on("change.uk.tab",function (event,active) {
                                $(".item-review-table .md-card-content").css({
                                    "padding-top": "0px"
                                });
                                let tab_name = active.find("a").text();
                                if (tab_name.toLowerCase() === "review"){
                                    $(".item-review-table").removeClass("uk-hidden");
                                    let rating_instance = Models.rating_plugin();
                                    rating_instance.init({
                                        enabled: false,
                                        starHeight: 16,
                                        step: true,
                                        element:".rating"
                                    });
                                    rating_instance.init({
                                        enabled: false,
                                        starHeight: 16,
                                        step: true,
                                        element:"#rating2"
                                    })
                                }
                                else{
                                    $(".item-review-table").addClass("uk-hidden");
                                }

                            });

                            altair_md.checkbox_radio();
                            altair_forms.switches();

                            if (Number(data.promotion_status)){
                                Models.countdown_plugin().init({
                                    end_time:data.promotion_end_time,
                                    onFinish:function () {
                                        $route.reload();
                                    }
                                });
                            }
                            Models.image_zoom_plugin().init({},function (instance) {
                                altair_uikit.reinitialize_grid_margin();
                                if ($window.width() >= 768){
                                    $scope.main_content_height_set();
                                }

                                $(".video-thumbnail").on("mouseenter",function () {
                                    let video_preview = $(".video-preview");
                                    let video_link = $(this).attr("data-video-link");
                                    video_preview.removeClass("uk-hidden");
                                    $(".xzoom").addClass("uk-hidden");
                                    if ($(".video-preview").attr("src") === ""){
                                        video_preview.attr("src",video_link);
                                        $window.resize();
                                    }
                                    $(".xzoom-thumbs").find(".xzoom-gallery").removeClass("xactive");
                                    $(this).addClass("xactive").css({
                                        "border-color":"#4aaad2"
                                    });
                                });
                                $(".video-thumbnail").trigger("mouseenter");

                                $(".xzoom-gallery").on("mouseenter",function () {
                                    $(".video-preview").addClass("uk-hidden");
                                    $(".xzoom").removeClass("uk-hidden");
                                    $(".video-thumbnail").removeClass("xactive").css({
                                        "border-color":"#cecece"
                                    });
                                });


                            });
                            rating_instance = Models.rating_plugin();
                            rating_instance.init({
                                enabled: false,
                                starHeight: 16,
                                step: true
                            });
                            rating_instance.init({
                                enabled: false,
                                starHeight: 16,
                                step: true,
                                element:"#rating2"
                            });

                            Models.image_size_adjustment();
                            let clipboard = new ClipboardJS('.link-copy');
                            clipboard.on('success', function(e) {
                                $(e.trigger).attr("title","Link copied");
                                UIkit.tooltip(e.trigger).show();
                                setTimeout(function () {
                                    $(e.trigger).attr("title","Copy to clipboard");
                                    UIkit.tooltip(e.trigger).hide();
                                },1000)

                            });
                            $scope.review_table_load();



                        });
                    },["'"+item_id+"'"]);
                });
            })
        });


    });



}]);
