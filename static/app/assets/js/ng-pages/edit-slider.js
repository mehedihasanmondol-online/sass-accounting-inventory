// edit slider
app.register.controller("edit_slider",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {

    Models.dropify_resource(function () {
        Models.script_load("static/app/assets/js/ng-functions/image_size.js", function () {
            Models.handlebars_resource(function () {
                $scope.$applyAsync(function () {
                    Models.get_basic_info($http,$rootScope,function () {
                        Models.request_sender($http,"get","slider_info",function (data) {
                            $scope.item = data;
                            $timeout(function () {
                                let upload_image_size = Models.get_upload_image_size("over_long");


                                $(".dropify")
                                    .attr("data-min-width",upload_image_size.width)
                                    .attr("data-max-width",upload_image_size.width)
                                    .attr("data-min-height",upload_image_size.height)
                                    .attr("data-max-height",upload_image_size.height);
                                $(".image-messages .width").text(upload_image_size.width);
                                $(".image-messages .height").text(upload_image_size.height);

                                Models.dropify();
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
                                        instance.setValue($scope.item.location);

                                    }
                                });

                                let fields_on_load = false;
                                if (data.images.length){
                                    fields_on_load = true;
                                }
                                let instance = altair_forms.dynamic_fields(null,true,fields_on_load,function () {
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

                                if (data.images.length){
                                    $("#dynamic_area").attr('dynamic-fields-counter',data.images.length-1)
                                }

                            });
                            // console.log(data);
                        },["'"+$routeParams.id+"'"]);


                        $scope.submit = function () {
                            let others = {
                                form_name:".edit-slider",
                                data: {
                                    id:$routeParams.id,
                                    edit:1,
                                }
                            };

                            Models.request_sender($http,"update","edit_slider",function (data) {
                                if (data.status){
                                    Models.add_action(data,$location,"/sliders");
                                }
                                // console.log(data);
                            },[],others);
                        };
                    })
                });
            });
        });
    });


}]);
