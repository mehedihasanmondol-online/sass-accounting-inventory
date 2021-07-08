
$(document).ready(function () {
    $("body").on("click","form button",function () {
        $("form button").removeAttr("active");
        $(this).attr("active",true)
    });

    $("body").on("click",":reset",function () {
        setTimeout(function () {
            Models.update_inputs();
        },100)

    });
    // When all resource loaded done. then <style> tag remove because sidebar menu dynamic change css is active
    $('head style.consider').remove();
    // manage password field
    $(document).on("click",".password-show-button",function () {

        let password_field = $(this).closest(".password-relative").find("input");
        let current_type = password_field.attr("type");
        if (current_type === "password"){
            password_field.attr("type","text");
        } else{
            password_field.attr("type","password");
        }
    });

    $("body").on("click",".block-delete-button i",function () {
        let service = $(this).closest(".service-item");
        let transport_item = $(this).closest(".transport-item");
        let special_service_item = $(this).closest(".special-service-item");
        if (service.length){
            let hr = service.prev("hr");
            hr.remove();
            service.remove();
        }
        else if(transport_item.length){
            let service = $(this).closest(".transport-item");
            let hr = service.prev("hr");
            hr.remove();
            service.remove();
        }
        else if(special_service_item.length){
            let service = $(this).closest(".special-service-item");
            let hr = service.prev("hr");
            hr.remove();
            service.remove();
        }
        $("#document_form input").eq(3).keyup();


    });
    $("body").on("click",".scroll-top,.scroll-bottom",function () {
        if ($(this).hasClass("scroll-top")){
            $(window).animate({ scrollTop: 0 }, 200);
        }
        else {
            $(window).animate({ scrollTop: $(document).height() }, 200);
        }

    });



    $(window).on("scroll",function(e){
        if($(window).scrollTop() + $(window).height() > $(document).height() - 100) {
            $(".scroll-top").removeClass("uk-hidden");
            $(".scroll-bottom").addClass("uk-hidden");
        }
        else if($(window).scrollTop() === 0) {
            $(".scroll-top").addClass("uk-hidden");
            $(".scroll-bottom").removeClass("uk-hidden");
        }
        else if($(window).scrollTop() !== 0) {
            $(".scroll-top").removeClass("uk-hidden");
            $(".scroll-bottom").removeClass("uk-hidden");
        }



    });

});

window.addEventListener("beforeprint", function(event) {
    if ($('body').find('.print-area').length){
        $("body").addClass('print-layout');
    }
});

// offline and compress variable comes from index page php execution


function setConnected(isConnected){
    let offline_links = ["pos","invoice","items","#list","branch-items","#","customers","companies"];
    if( isConnected ){
        Models.connection = 1;
        $("[href]").each(function () {
            $(this).removeClass("disabled");
        });
        $(".not-allow-offline").removeClass("disabled");
        if(Models.offline_switch){
            $(".notification-signal").removeClass("uk-hidden");
            $(".offline-symbol").remove();
        }



    } else {
        Models.connection = 0;
        $("[href]").not(".allow-offline").each(function () {
            let link = $(this).attr("href");
            let index = offline_links.indexOf(link);
            if (index === -1){
                $(this).addClass("disabled");
            }
        });
        $(".not-allow-offline").addClass("disabled");

        if (Models.offline_switch){
            $(".notification-signal").addClass("uk-hidden");
            let offline_template = $(".offline-pin-symbol").html();
            if (offline_template !== undefined && !$(".offline-symbol").length){
                $(".uk-navbar-nav.user_actions").prepend(offline_template);
            }
        }

    }
}
$(window).bind('online', function(){
    // set the connection status to true
    setConnected(true);
});
$(window).bind('offline', function(){
    // set the connection status to false
    setConnected(false);
});
if(navigator.onLine){
    // set the connection status to true
    setConnected(true);
} else {
    // Not online, set the connection status to false
    setConnected(false);
}

Models.connection = 1;
//
// if (Models.offline_switch && Number(offline_switch)){
//     if (compress){
//
//         if("serviceWorker" in navigator){
//             if(Models.connection){
//                 Models.main_header_status(1,"App mode initiating...");
//             }
//
//             navigator.serviceWorker.register("sw.js")
//                 .then(function () {
//                     if(Models.connection) {
//                         Models.main_header_status(1, "App mode initiate done");
//                         setTimeout(function () {
//                             Models.main_header_status(0);
//                         },2000);
//                     }
//                 }).catch(function (result) {
//                 if(Models.connection) {
//                     Models.main_header_status(1, "App mode initiate failed");
//                 }
//
//             });
//         }
//     }
//     else{
//
//         if("serviceWorker" in navigator){
//             if(Models.connection){
//                 Models.main_header_status(1,"App mode initiating...");
//             }
//
//             navigator.serviceWorker.register("uncompress-sw.js")
//                 .then(function () {
//                     if(Models.connection) {
//                         Models.main_header_status(1, "App mode initiate done");
//                         setTimeout(function () {
//                             Models.main_header_status(0);
//                         },2000);
//                     }
//                 }).catch(function (result) {
//                 if(Models.connection) {
//                     Models.main_header_status(1, "App mode initiate failed");
//                 }
//
//             });
//
//         }
//     }
//
//
// }
// else{
//     if("serviceWorker" in navigator){
//         navigator.serviceWorker.getRegistration()
//             .then((registration) => {
//
//                 if (registration !== undefined){
//                     registration.active.postMessage('purge_cache');
//                     registration.unregister()
//                         .then((success) => {
//                             // console.log('Service worker unregistration status: ' + success);
//                         })
//                         .catch((err) => {
//                             // console.log('Service worker unregistration failed', err);
//                         });
//                 }
//
//             })
//             .catch((err) => {
//                 // console.log(err);
//             });
//     }
//
// }
