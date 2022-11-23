//for add item category an spcifications manage

Models.image_zoom_plugin = function () {
    let image_zoom_plugin = {
        script_load:function (call_back) {
            Models.css_load("static/app/assets/js/plugins/Feature-rich-Product-Gallery-With-Image-Zoom-xZoom/dist/xzoom.css",function () {
                Models.script_load("static/app/assets/js/plugins/Feature-rich-Product-Gallery-With-Image-Zoom-xZoom/dist/xzoom.min.js",function () {
                    call_back();
                });
            });

        },
        init:function (options={},call_back = function () {}) {
            let default_options = {
                element:".multiple-file-uploader"
            };
            Object.assign(default_options,options);
            this.script_load(function () {
                let instance = $(".xzoom, .xzoom-gallery").xzoom({tint: '#333', Xoffset: 15,hover:true});
                call_back(instance);
            });
            return default_options;

        }

    };
    return image_zoom_plugin;
};
Models.countdown_plugin = function () {
    let countdown_plugin = {
        script_load:function (call_back) {
            Models.script_load("static/app/assets/js/plugins/Basic-jQuery-Countdown-Clock-Plugin-revolver-js/sample/assets/js/plugin/jquery.revolver.js",function () {
                call_back();
            });

        },
        init:function (options={}) {
            let default_options = {
                element:"#countDown",
                end_time:null,
                onFinish:function () {

                }
            };
            Object.assign(default_options,options);
            this.script_load(function () {
                let time_instance = moment(default_options.end_time);
                $(default_options.element).revolver({
                    year : time_instance.format("YYYY"),
                    month : time_instance.format("MM"),
                    day : time_instance.format("DD"),
                    hour : time_instance.format("HH"),
                    minute : time_instance.format("mm"),
                    second : time_instance.format("ss"),
                    daysDel : "days ",
                    onFinish:function () {
                        default_options.onFinish();
                    }
                });
            });
            return default_options;

        }

    };
    return countdown_plugin;
};

Models.rating_plugin = function () {
    let rating_plugin = {
        script_load:function (call_back) {
            Models.css_load("static/app/assets/js/plugins/Fractional-Star-Rating-jsRapStar/jsRapStar.css",function () {
                Models.script_load("static/app/assets/js/plugins/Fractional-Star-Rating-jsRapStar/jsRapStar.js",function () {
                    call_back();
                });
            });

        },
        rating:function(options={}){
            let default_options = {
                element:"#rating",
                length:5,
                colorFront: 'red'
            };
            Object.assign(default_options,options);
            $(default_options.element).jsRapStar(default_options);

        },
        init:function (options={},script_load=function () {}) {
            let default_options = {
                element:"#rating",
                length:5,
                colorFront: 'red'
            };
            Object.assign(default_options,options);
            this.script_load(function () {
                $(default_options.element).jsRapStar(default_options);
                script_load();
            });
            return default_options;

        }

    };
    return rating_plugin;
};