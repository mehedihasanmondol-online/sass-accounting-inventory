// add slider
app.register.controller("add_slider",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {

    Models.dropify_resource(function () {
        Models.script_load("static/app/assets/js/ng-functions/image_size.js",function () {
            Models.handlebars_resource(function () {
                $scope.$applyAsync(function () {

                    $timeout(function () {
                        let upload_image_size = Models.get_upload_image_size("long");
                        Models.init_requirement();
                        Models.custom_selectize(".location-selectize",{
                            options:[
                                {
                                    label:"Main",
                                    value:"main"
                                }
                            ],
                            onInitialize:function () {
                                let instance = this;
                                instance.setValue("main");

                            }
                        });

                        altair_forms.dynamic_fields(null,true,false,function () {
                            $(".dropify")
                                .attr("data-min-width",upload_image_size.width)
                                .attr("data-max-width",upload_image_size.width)
                                .attr("data-min-height",upload_image_size.height)
                                .attr("data-max-height",upload_image_size.height);
                            $(".image-messages .width").text(upload_image_size.width);
                            $(".image-messages .height").text(upload_image_size.height);

                            Models.dropify();
                            Models.init_requirement();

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
