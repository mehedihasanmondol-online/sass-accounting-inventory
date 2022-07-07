var css_element = document.createElement("link");
css_element.href =  "static/app/assets/css/compress.min.css?version=" + AppVersion;
css_element.rel = "stylesheet";
css_element.media = "all";
var head = document.getElementsByTagName('head')[0];
head.appendChild(css_element);
// css_element.onload = function(){
//     document.getElementById("css-load").innerHTML = "CSS laod";
// };

var js_element = document.createElement("script");
js_element.src =  "static/app/assets/js/compress.min.js?version=" + AppVersion;
var body = document.getElementsByTagName('body')[0];
body.appendChild(js_element);

js_element.onload = function(){
    // $.ajax({
    //     url: "static/app/assets/js/run.js",
    //     dataType: "script",
    //     cache: true,
    //     success: function() {
    //
    //     }
    // });
};