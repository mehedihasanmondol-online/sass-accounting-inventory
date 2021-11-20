var ResouceInitializer = {
    script_load: function (url,call_back=function () {}) {
        if ($(".dynamic-resource[src='"+url+"']").length){
            let fns = {
                total_loop:0,
                check_load:function(load_call_back) {
                    if (fns.total_loop > 10){
                        load_call_back();
                    }
                    else{
                        fns.total_loop += 1;
                        let loaded = $(".dynamic-resource[src='"+url+"']").attr("loaded");
                        if (loaded !== undefined){
                            load_call_back();
                        }
                        else{
                            fns.check_load(function () {
                                load_call_back();
                            });
                        }
                    }

                }
            };

            fns.check_load(function () {
                call_back();

            });
        }
        else{
            $.ajax({
                url: url,
                dataType: "script",
                headers: {
                    'Cache-Control': 'no-store, no-cache, must-revalidate, proxy-revalidate, max-age=0',
                    'Pragma': 'no-cache',
                    'Expires': 0,
                },
                success: function(response) {
                    $("body").append("<div class='dynamic-resource' src='"+url+"'></div>");
                    $(".dynamic-resource[src='"+url+"']").attr("loaded",true);
                    call_back(response);

                },
                error:function (xhr,status,error) {
                    console.log(error)
                }
            });

        }

    },
    multiple_script_loader: function(script_list,call_back=function () {}){
        let fns = {
            loader:function (script_list,call_back) {
                let instance = this;
                if (script_list.length){
                    let current_script = script_list[0];

                    ResouceInitializer.script_load(current_script,function () {

                        script_list.shift();
                        instance.loader(script_list,function () {
                            call_back();
                        });
                    });
                }
                else{
                    call_back();
                }

            },
            init:function (script_list,call_back) {
                this.loader(script_list,function () {
                    call_back();
                });

            }
        };
        fns.init(script_list,function () {
            call_back();
        });
        return fns;
    },
    css_load:function (url,call_back=function () {}) {
        /// if the css file create by self then use this function
        if ($(".dynamic-resource[src='"+url+"']").length){
            let fns = {
                total_loop:0,
                check_load:function(load_call_back) {
                    if (fns.total_loop > 10){
                        load_call_back();
                    }
                    else{
                        fns.total_loop += 1;
                        let loaded = $(".dynamic-resource[src='"+url+"']").attr("loaded");
                        if (loaded !== undefined){
                            load_call_back();
                        }
                        else{
                            fns.check_load(function () {
                                load_call_back();
                            });
                        }
                    }

                }
            };

            fns.check_load(function () {
                call_back();

            });
        }
        else{
            $.ajax({
                url: url,
                headers: {
                    'Cache-Control': 'no-store, no-cache, must-revalidate, proxy-revalidate, max-age=0',
                    'Pragma': 'no-cache',
                    'Expires': 0,
                },
                success: function(response) {
                    if (!$(".dynamic-resource[src='"+url+"']").length){
                        $("head").append("<style class='new'>" + response + "</style>");
                    }

                    $("body").append("<div class='dynamic-resource' src='"+url+"'></div>");
                    $(".dynamic-resource[src='"+url+"']").attr("loaded",true);


                    call_back(response);

                },
                error:function (xhr,status,error) {
                    console.log(error)
                }
            });

        }
    }
};

ResouceInitializer.css_load('static/app/assets/css/print.css',function () {
    ResouceInitializer.css_load('static/app/assets/css/style.css',function () {
        ResouceInitializer.multiple_script_loader([
            'static/app/assets/js/angular.min.js',
            'static/app/assets/js/angular-route.min.js',
            'static/app/assets/js/angular-sanitize.min.js',

            'static/app/assets/js/functions.js',
            'static/app/assets/js/custom.js',
            'static/app/assets/js/app.js',
        ],function () {
        });
    });
});



