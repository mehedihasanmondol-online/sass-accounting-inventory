// ecommerce other settings
app.register.controller("ecommerce_other_settings",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.set_iframe = function(){
        $("#tab_rsc iframe").attr("src",$scope.software.ecommerce_rsc.video_link);
    };
    $scope.brands = [];
    $scope.edit_content = {};
    $scope.edit_switch = 0;


    Models.script_load("static/app/assets/js/ng-functions/image_size.js",function () {
        Models.dropify_resource(function () {
            $scope.$applyAsync(function () {
                Models.get_basic_info($http,$rootScope,function () {
                    Models.request_sender($http,"get","ecommerce_other_settings_data",function (data) {
                        $scope.software = data.software_info;
                        $scope.brands = data.brands;
                        $timeout(function () {



                            let upload_image_size = Models.get_upload_image_size('mini_rectangular');
                            $(".brand-add-form .dropify")
                                .attr("data-min-width",upload_image_size.width)
                                .attr("data-max-width",upload_image_size.width)
                                .attr("data-min-height",upload_image_size.height)
                                .attr("data-max-height",upload_image_size.height);
                            $(".brand-add-form .image-messages .width").text(upload_image_size.width);
                            $(".brand-add-form .image-messages .height").text(upload_image_size.height);
                            Models.dropify('.brand-add-form .dropify');

                            upload_image_size = Models.get_upload_image_size('medium_rectangular');
                            $(".ecommerce-login_banner-form .dropify")
                                .attr("data-min-width",upload_image_size.width)
                                .attr("data-max-width",upload_image_size.width)
                                .attr("data-min-height",upload_image_size.height)
                                .attr("data-max-height",upload_image_size.height);
                            $(".ecommerce-login_banner-form .image-messages .width").text(upload_image_size.width);
                            $(".ecommerce-login_banner-form .image-messages .height").text(upload_image_size.height);
                            Models.dropify('.ecommerce-login_banner-form .dropify');



                            Models.init_requirement();
                            Models.dropify({});

                            Models.tags_maker(".seo-form [name='keywords']",{
                                plugins: {
                                    'remove_button': {
                                        label: ''
                                    }
                                },
                                placeholder:"Add keywords. Separated by comma(,)",
                                onInitialize:function () {
                                    let instance = this;
                                    let options = $scope.software.ecommerce_seo.keywords.split(",");
                                    for(let item of options){
                                        if (item !== ""){
                                            instance.addOption({
                                                label:item,
                                                value:item
                                            });
                                            instance.addItem(item);
                                        }

                                    }
                                }
                            });

                            altair_forms.dynamic_fields_2();




                        });

                    });
                });
            })
        });
        let brand_condition = false;
        // seo
        $scope.seo_submit = function () {
            let other_data = {
                form_name:".seo-form",
                data:{
                    before_image:$scope.software.ecommerce_seo.image
                }
            };

            Models.request_sender($http,'update',"update_ecommerce_seo",function (data) {
                if (data.status){
                    $scope.software.ecommerce_seo = data.data;
                    Models.notify("Update done");
                }
                else{
                    Models.notify("Update failed");
                }

            },[],other_data)
        };

        $scope.seo_edit = function () {
            $scope.edit_switch = 1;
            $(".seo-form [name='image']").attr("data-default-file",$scope.software.ecommerce_seo.image);
            $(".seo-form [name='title']").val($scope.software.ecommerce_seo.title);
            $(".seo-form [name='content']").val($scope.software.ecommerce_seo.content);
            $(".seo-form [name='keywords']").val($scope.software.ecommerce_seo.keywords);
            $(".seo-form [name='script']").val($scope.software.ecommerce_seo.script);
            let keyword_selectize = $(".seo-form [name='keywords']").get(0).selectize;
            let options = $scope.software.ecommerce_seo.keywords.split(",");
            for(let item of options){
                if (item !== ""){
                    keyword_selectize.addOption({
                        label:item,
                        value:item
                    });
                    keyword_selectize.addItem(item);
                }

            }
            let dropify_input = $(".seo .image");
            let main_input = dropify_input.find("input[name='image']");
            dropify_input.empty();
            dropify_input.html(main_input);
            $timeout(function () {
                Models.init_requirement();
                Models.dropify();
            });
        };

        /// ecommerce logo
        $scope.ecommerce_logo_submit = function () {
            let other_data = {
                form_name:".ecommerce-logo-form",
                data:{
                    before_image:$scope.software.ecommerce_logo.image
                }
            };
            Models.request_sender($http,'update',"update_ecommerce_logo",function (data) {
                if (data.status){
                    $scope.software.ecommerce_logo = data.data;
                    Models.notify("Update done");
                    $timeout(function () {
                        Models.init_requirement();
                    });

                }
                else{
                    Models.notify("Update failed");
                }

            },[],other_data)
        };

        /// ecommerce login_banner
        $scope.ecommerce_login_banner_submit = function () {
            let other_data = {
                form_name:".ecommerce-login_banner-form",
                data:{
                    before_image:$scope.software.ecommerce_login_banner
                }
            };
            Models.request_sender($http,'update',"update_ecommerce_login_banner",function (data) {
                if (data.status){
                    $scope.software.ecommerce_login_banner = data.data;
                    Models.notify("Update done");

                }
                else{
                    Models.notify("Update failed");
                }

            },[],other_data)
        };

        
        // brand heading
        $scope.brand_heading_submit = function () {
            let other_data = {
                form_name:".form-heading-form",
            };
            Models.request_sender($http,'update',"update_ecommerce_brand_heading",function (data) {
                if (data.status){
                    $scope.software.ecommerce_brand_heading = data.data;
                    Models.notify("Update done");
                }
                else{
                    Models.notify("Update failed");
                }

            },[],other_data)
        };
        $scope.brand_heading_edit = function () {
            $scope.edit_switch = 1;
            $(".form-heading-form [name='heading']").val($scope.software.ecommerce_brand_heading);

            $timeout(function () {
                Models.init_requirement();
            });
        };

        // social
        $scope.socials_submit = function () {
            let other_data = {
                form_name:".socials-form",
            };
            Models.request_sender($http,'update',"update_ecommerce_socials",function (data) {
                if (data.status){
                    $scope.software.ecommerce_socials = data.data;
                    Models.notify("Update done");
                }
                else{
                    Models.notify("Update failed");
                }

            },[],other_data)
        };
        $scope.socials_edit = function () {
            $scope.edit_switch = 1;
            $(".socials-form [name='facebook']").val($scope.software.ecommerce_socials.facebook);
            $(".socials-form [name='twitter']").val($scope.software.ecommerce_socials.twitter);
            $(".socials-form [name='linkedin']").val($scope.software.ecommerce_socials.linkedin);
            $(".socials-form [name='youtube']").val($scope.software.ecommerce_socials.youtube);

            $timeout(function () {
                Models.init_requirement();
                Models.dropify();
            });
        };

        $scope.assurance_submit = function () {
            let other_data = {
                form_name:".assurance-form",
            };
            Models.request_sender($http,'update',"update_ecommerce_assurance",function (data) {
                if (data.status){
                    $scope.software.ecommerce_assurance = data.data;
                    $scope.software.ecommerce_assurance_switch = data.ecommerce_assurance_switch;
                    Models.notify("Update done");
                }
                else{
                    Models.notify("Update failed");
                }
                $timeout(function () {
                    Models.init_requirement();
                });


            },[],other_data)
        };

        $scope.assurance_edit = function () {
            $scope.edit_switch = 1;
            $(".assurance-form [name='bonus']").val($scope.software.ecommerce_assurance.bonus);
            $(".assurance-form [name='shipping']").val($scope.software.ecommerce_assurance.shipping);
            $(".assurance-form [name='guarantee']").val($scope.software.ecommerce_assurance.guarantee);
            $(".assurance-form [name='support']").val($scope.software.ecommerce_assurance.support);

            $timeout(function () {
                Models.init_requirement();
                Models.dropify();
            });
        };

        $scope.script_submit = function () {
            let other_data = {
                form_name:".script-form",
            };
            Models.request_sender($http,'update',"update_ecommerce_script",function (data) {
                if (data.status){
                    $scope.software.ecommerce_script = data.data;
                    Models.notify("Update done");
                }
                else{
                    Models.notify("Update failed");
                }

            },[],other_data)
        };
        $scope.script_edit = function () {
            $scope.edit_switch = 1;
            $(".script-form [name='script']").val($scope.software.ecommerce_script);

            $timeout(function () {
                Models.init_requirement();
                Models.dropify();
            });
        };

        // brand
        $scope.new_brand_submit = function () {
            let other_data = {
                form_name:".brand-add-form",
            };
            Models.request_sender($http,'post',"add_brand",function (data) {
                if (data.status){
                    $scope.brands.push(data.data);
                    Models.notify("New brand added");
                    $("[type='reset']").click();
                }


            },[],other_data)
        };
        $scope.brand_delete = function ($event) {
            let id = $($event.target).closest(".gallery_grid_item").find("[data-image-id]").attr("data-image-id");
            Models.confirm(function () {
                Models.request_sender($http,"other","deleter",function (response) {
                    if (response.status){
                        let index = Models.index_number($scope.brands,"id",id);
                        if (index !== -1){
                            $scope.brands.splice(index,1);
                        }

                        $timeout(function () {
                            $(window).resize();
                        });

                    }
                },["'ecommerce_page_brands'","'"+id+"'"]);
            })

        };
        $scope.brand_edit_show = function(){
            $("#brand_taber .edit").removeClass("uk-disabled").click();
            $scope.edit_switch = 1;
            $(".brand-edit-form [name='heading']").val($scope.edit_content.heading);
            $(".brand-edit-form [name='description']").val($scope.edit_content.description);
            $(".brand-edit-form [name='link']").val($scope.edit_content.link);
            $(".brand-edit-form [name='image']").attr("data-default-file",$scope.edit_content.image);
            let dropify_input = $(".brand-edit-form .image");
            let main_input = dropify_input.find("input[name='image']");
            dropify_input.empty();
            dropify_input.html(main_input);
            $timeout(function () {
                Models.init_requirement();

                let upload_image_size = Models.get_upload_image_size('mini_rectangular');
                $(".brand-edit-form .dropify")
                    .attr("data-min-width",upload_image_size.width)
                    .attr("data-max-width",upload_image_size.width)
                    .attr("data-min-height",upload_image_size.height)
                    .attr("data-max-height",upload_image_size.height);
                $(".brand-edit-form .image-messages .width").text(upload_image_size.width);
                $(".brand-edit-form .image-messages .height").text(upload_image_size.height);
                Models.dropify('.brand-edit-form .dropify');
            });

        };
        $scope.brand_edit_hide = function(){
            $("#brand_taber .edit").addClass("uk-disabled");
            $scope.edit_switch = 0;
        };

        $("#page_content").on("paste change",".video-source-key",function () {
            let video_source = $(this).val();
            let iframe_embed = 'https://www.youtube.com/embed/' + video_source + '?rel=0';
            $("#preview_video_player iframe").attr('src',iframe_embed);
        });

        // brand
        $scope.brand_edit_cancel = function(){
            $scope.brand_edit_hide();
            $("#brand_taber .view").click();

        };
        $scope.brand_edit = function ($event) {
            let id = $($event.target).closest(".gallery_grid_item").find("[data-image-id]").attr("data-image-id");
            let filter_content = Models.filter_in_array($scope.brands,{id:id});
            if (filter_content){
                $scope.edit_content = filter_content;
            }
            $scope.brand_edit_show();
        };
        $scope.edit_brand_submit = function () {
            let other_data = {
                form_name:".brand-edit-form",
                data:{
                    id:$scope.edit_content.id,
                    before_image:$scope.edit_content.image,
                    edit:true,
                }
            };
            Models.request_sender($http,'update',"edit_brand",function (data) {
                if (data.status){
                    Models.notify("brand updated");
                    let index = Models.index_number($scope.brands,"id",data.id);
                    if (index !== -1){
                        $scope.brands[index]['heading'] = data.data.heading;
                        $scope.brands[index]['description'] = data.data.description;
                        $scope.brands[index]['link'] = data.data.link;
                        $scope.brands[index]['image'] = data.data.image;
                    }
                    else{
                        Models.notify("brand info not exist in list");
                    }
                }


            },[],other_data)
        };

        $("#tabs_1").on("change.uk.tab",function (event,active) {
            let tab_name = active.find("a").text();
            if (tab_name === "Brands"){
                if (!brand_condition){
                    $("#brand_taber").on("change.uk.tab",function (event,active) {
                        let sub_tab_name = active.find("a").text();
                        if (sub_tab_name !== "Edit"){
                            $scope.brand_edit_hide();

                        }
                    });
                    brand_condition = true;
                }
            }


        });
    });





}]);