// Add new dynamic page
app.register.controller("add_blog",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.clip_board_resource(function () {
        Models.dropify_resource(function () {
            $scope.$applyAsync(function () {
                Models.get_basic_info($http,$rootScope,function (basic_info) {
                    let main_domain = Models.main_domain($rootScope);
                    let site_protocol = Models.site_protocol($rootScope);
                    let page_link = site_protocol + "://" + main_domain+"/blog/";
                    $scope.page_link = page_link;
                    let ck_instance_1 = null;
                    $timeout(function () {
                        let editor = Models.ck_editor_init("big");
                        editor.init({
                            element:"content_maker",
                            onInit:function (instance) {
                                ck_instance_1 = instance;
                            },
                        });
                        altair_md.card_fullscreen();

                        Models.init_requirement();

                        Models.tags_maker(".seo-tags",{
                            onChange:function (value) {
                                $(this.$input).closest(".seo-tags-area").find("[data-clipboard-text]").attr("data-clipboard-text",value);
                            },
                        });
                        let clipboard = new ClipboardJS('.tag-copy');
                        clipboard.on('success', function(e) {
                            $(e.trigger).attr("title","Tag copied");
                            UIkit.tooltip(e.trigger).show();
                            setTimeout(function () {
                                $(e.trigger).attr("title","Copy to clipboard");
                                UIkit.tooltip(e.trigger).hide();
                            },1000)

                        });

                        Models.dropify();
                        let options = {
                            type:"blog_category",
                            class_name:".category-chooser",
                        };
                        Models.tag_chooser($http,$scope,function (element) {

                        },options);

                    });

                    $("#page_content").on("change keyup blur input","[name='name']",function () {
                        let this_value = $(this).val();
                        this_value = this_value.toLowerCase();
                        this_value = this_value.replace(/[^\w\s-]+/gi, '');
                        this_value = this_value.replace(/[\s]+/gi,"-");
                        let label_field = $("[name='label']");
                        label_field.val(this_value);
                        altair_md.update_input(label_field);
                    });

                    $scope.submit = function () {
                        let other_data = {
                            form_name:".dynamic-page-form",
                            data:{

                            }
                        };

                        other_data.data.content = ck_instance_1.getData();
                        Models.request_sender($http,'post',"add_blog",function (data) {
                            if (data.status){
                                $location.path("/blog-page/"+data.id);
                                Models.add_action(data,$location);
                            }

                        },[],other_data)
                    };
                });

            })
        });

    });


}]);