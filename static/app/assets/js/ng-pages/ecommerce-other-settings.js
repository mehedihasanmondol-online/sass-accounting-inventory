// ecommerce other settings
app.register.controller("ecommerce_other_settings",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.set_iframe = function(){
        $("#tab_rsc iframe").attr("src",$scope.software.about_page_rsc.video_link);
    };
    $scope.brands = [];
    $scope.edit_content = {};
    $scope.edit_switch = 0;


    Models.dropify_resource(function () {
        $scope.$applyAsync(function () {
            Models.get_basic_info($http,$rootScope,function () {
                Models.request_sender($http,"get","ecommerce_other_settings_data",function (data) {
                    // console.log(data);
                    $scope.software = data.software_info;
                    $scope.brands = data.brands;
                    $timeout(function () {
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
                                let options = $scope.software.about_page_seo.keywords.split(",");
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
                before_image:$scope.software.about_page_seo.image
            }
        };

        Models.request_sender($http,'update',"update_about_seo",function (data) {
            if (data.status){
                $scope.software.about_page_seo = data.data;
                Models.notify("Update done");
            }
            else{
                Models.notify("Update failed");
            }

        },[],other_data)
    };

    $scope.seo_edit = function () {
        $scope.edit_switch = 1;
        $(".seo-form [name='image']").attr("data-default-file",$scope.software.about_page_seo.image);
        $(".seo-form [name='title']").val($scope.software.about_page_seo.title);
        $(".seo-form [name='content']").val($scope.software.about_page_seo.content);
        $(".seo-form [name='keywords']").val($scope.software.about_page_seo.keywords);
        $(".seo-form [name='script']").val($scope.software.about_page_seo.script);
        let keyword_selectize = $(".seo-form [name='keywords']").get(0).selectize;
        let options = $scope.software.about_page_seo.keywords.split(",");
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

    /// banner bg
    $scope.banner_bg_submit = function () {
        let other_data = {
            form_name:".banner-bg-form",
            data:{
                before_image:$scope.software.about_page_banner_bg
            }
        };
        Models.request_sender($http,'update',"update_about_banner_bg",function (data) {
            if (data.status){
                $scope.software.about_page_banner_bg = data.data;
                Models.notify("Update done");
            }
            else{
                Models.notify("Update failed");
            }

        },[],other_data)
    };
    /// Custom price logo
    $scope.banner_bg_submit = function () {
        let other_data = {
            form_name:".banner-bg-form",
            data:{
                before_image:$scope.software.about_page_custom_price_logo
            }
        };
        Models.request_sender($http,'update',"update_about_custom_price_logo",function (data) {
            if (data.status){
                $scope.software.about_page_custom_price_logo = data.data;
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
        Models.request_sender($http,'update',"update_about_brand_heading",function (data) {
            if (data.status){
                $scope.software.about_page_brand_heading = data.data;
                Models.notify("Update done");
            }
            else{
                Models.notify("Update failed");
            }

        },[],other_data)
    };
    $scope.brand_heading_edit = function () {
        $scope.edit_switch = 1;
        $(".form-heading-form [name='heading']").val($scope.software.about_page_brand_heading);

        $timeout(function () {
            Models.init_requirement();
        });
    };

   // social
    $scope.socials_submit = function () {
        let other_data = {
            form_name:".socials-form",
        };
        Models.request_sender($http,'update',"update_about_socials",function (data) {
            if (data.status){
                $scope.software.about_page_socials = data.data;
                Models.notify("Update done");
            }
            else{
                Models.notify("Update failed");
            }

        },[],other_data)
    };
    $scope.socials_edit = function () {
        $scope.edit_switch = 1;
        $(".socials-form [name='facebook']").val($scope.software.about_page_socials.facebook);
        $(".socials-form [name='twitter']").val($scope.software.about_page_socials.twitter);
        $(".socials-form [name='linkedin']").val($scope.software.about_page_socials.linkedin);
        $(".socials-form [name='youtube']").val($scope.software.about_page_socials.youtube);

        $timeout(function () {
            Models.init_requirement();
            Models.dropify();
        });
    };

    $scope.script_submit = function () {
        let other_data = {
            form_name:".script-form",
        };
        Models.request_sender($http,'update',"update_about_script",function (data) {
            if (data.status){
                $scope.software.about_page_script = data.data;
                Models.notify("Update done");
            }
            else{
                Models.notify("Update failed");
            }

        },[],other_data)
    };
    $scope.script_edit = function () {
        $scope.edit_switch = 1;
        $(".script-form [name='script']").val($scope.software.about_page_script);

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
            },["'about_page_brands'","'"+id+"'"]);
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
            Models.dropify();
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

        if (tab_name === "Features"){
            if (!feature_condition){
                $("#feature_taber").on("change.uk.tab",function (event,active) {
                    let sub_tab_name = active.find("a").text();
                    if (sub_tab_name !== "Edit"){
                        $scope.feature_edit_hide();

                    }
                });
                feature_condition = true;
            }
            Models.custom_selectize('.image-alignment-selectize');
        }
        else if (tab_name === "Brands"){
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
        

        else if (tab_name === "Teams"){
            if (!teams_condition){
                $("#team_taber").on("change.uk.tab",function (event,active) {
                    let sub_tab_name = active.find("a").text();
                    if (sub_tab_name !== "Edit"){
                        $scope.team_edit_hide();

                    }
                });
                teams_condition = true;
            }
        }
        else if (tab_name === "QNA"){
            if (!qna_condition){
                $("#qna_taber").on("change.uk.tab",function (event,active) {
                    let sub_tab_name = active.find("a").text();
                    if (sub_tab_name !== "Edit"){
                        $scope.qna_edit_hide();

                    }
                });
                qna_condition = true;
            }
        }
        else if (tab_name === "Videos"){
            if (!about_page_videos_condition){
                $("#about_page_videos_taber").on("change.uk.tab",function (event,active) {
                    let sub_tab_name = active.find("a").text();
                    if (sub_tab_name !== "Edit"){
                        $scope.about_page_videos_edit_hide();

                    }
                });
                about_page_videos_condition = true;
            }

        }

        else if (tab_name === "Price plans"){
            if (!price_plan_condition){
                $("#price_plan_taber").on("change.uk.tab",function (event,active) {
                    let sub_tab_name = active.find("a").text();
                    if (sub_tab_name !== "Edit"){
                        $scope.price_plan_edit_hide();

                    }
                });
                price_plan_condition = true;
            }
        }



    });




}]);