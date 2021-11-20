var ResouceInitializer = {
    script_load: function (url,call_back=function () {}) {
        if ($("script[src='"+url+"']").length){
            let fns = {
                total_loop:0,
                check_load:function(load_call_back) {
                    if (fns.total_loop > 10){
                        load_call_back();
                    }
                    else{
                        fns.total_loop += 1;
                        let loaded = $("script[src='"+url+"']").attr("loaded");
                        if (loaded !== undefined){
                            load_call_back();
                        }
                        else{
                            fns.check_load(function () {
                                load_call_back();
                            })
                        }
                    }

                }
            };

            fns.check_load(function () {
                call_back();

            })
        }
        else{
            let script = document.createElement('script');
            script.onload = function () {
                $("script[src='"+url+"']").attr("loaded",true);
                call_back();
            };
            script.src = url;

            document.body.appendChild(script);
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
        if ($("link[href='"+url+"']").length){
            let fns = {
                total_loop:0,
                check_load:function(load_call_back) {
                    if (fns.total_loop > 10){
                        load_call_back();
                    }
                    else{
                        setTimeout(function () {
                            fns.total_loop += 1;
                            let loaded = $("link[href='"+url+"']").attr("loaded");
                            if (loaded !== undefined){
                                load_call_back();
                            }
                            else{
                                fns.check_load(function () {
                                    load_call_back();
                                })
                            }
                        },1000);
                    }

                }
            };

            fns.check_load(function () {
                call_back();

            })
        }
        else{
            let script = document.createElement('link');
            script.onload = function () {
                $("link[href='"+url+"']").attr("loaded",true);
                call_back();
            };
            script.rel = "stylesheet";
            script.media = "all";
            script.href = url;
            document.head.appendChild(script);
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



