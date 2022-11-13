// add slider
app.register.controller("add_slider",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {

    Models.dropify_resource(function () {
        Models.script_load("static/app/assets/js/ng-functions/image_size.js",function () {
            Models.handlebars_resource(function () {
                $scope.$applyAsync(function () {
                    $timeout(function () {
                        $scope.image_requirement = function () {
                            let location = $(".location-selectize").val();
                            if (location !== ""){
                                let upload_image_size = Models.get_upload_image_size(Models.filter_in_array(Models.get_list_from_selectize(Models.get_selectize_instance(".location-selectize")),{value:location}).size);
                                $(".dropify")
                                    .attr("data-min-width",upload_image_size.width)
                                    .attr("data-max-width",upload_image_size.width)
                                    .attr("data-min-height",upload_image_size.height)
                                    .attr("data-max-height",upload_image_size.height);
                                $(".image-messages .width").text(upload_image_size.width);
                                $(".image-messages .height").text(upload_image_size.height);
                                Models.dropify();
                            }

                        };


                        Models.init_requirement();
                        Models.custom_selectize(".location-selectize",{
                            options:[
                                {
                                    label:"Main",
                                    value:"main",
                                    size:'over_long'
                                },
                                {
                                    label:"Mobile main",
                                    value:"mobile_main",
                                    size:'rectangular'
                                },

                            ],
                            onInitialize:function () {
                                this.setValue("main");

                            },
                            onChange:function (value) {
                                $(".image").each(function () {
                                    $(this).html($(this).find('.dropify'));
                                });
                                $scope.image_requirement();

                            }
                        });

                        altair_forms.dynamic_fields(null,true,false,function () {
                            Models.init_requirement();
                            $scope.image_requirement();

                        });



                    });

                    $scope.submit = function () {
                        let other_data = {
                            form_name:".add-slider",
                        };

                        Models.request_sender($http,'post',"add_slider",function (data) {
                            // console.log(data);
                            if (data.status){
                                Models.add_action(data,$location,"/sliders");
                            }

                        },[],other_data)
                    };
                });
            });

        });

    });


}]);
