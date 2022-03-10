let AppVersion = 'digitcare-0.2';
let assets = [
    "templates/app/pages/offline.html?version="+AppVersion,
    "static/app/assets/img/default/no-image.png?version="+AppVersion,
    "static/app/assets/css/fonts/Roboto-Regular.ttf?version="+AppVersion,
    "static/app/assets/icons/material-design-icons/MaterialIcons-Regular.woff2?version="+AppVersion,
    "static/app/assets/icons/material-design-icons/MaterialIcons-Regular.woff?version="+AppVersion,
    "static/app/assets/icons/material-design-icons/MaterialIcons-Regular.ttf?version="+AppVersion,
    "manifest.json?version="+AppVersion,
    "static/app/assets/img/spinners/spinner.gif?version="+AppVersion,
    "/"
];

function messageHandler(event) {
    if (event.data === 'purge_cache') {
        caches.keys().then(cache_names => {
            Promise.all(cache_names.map(function (cache_name) {
                return caches.delete(cache_name);
            }));
        });

    }
    else if(event.data === 'GetVersion'){
        event.source.postMessage({
            version:AppVersion,
            type:event.data
        });
    }
}

self.addEventListener('message', (event) => {
    messageHandler(event);
});

self.addEventListener("install",function (event) {
    console.info("Service worker installed");
    event.waitUntil(
        caches.open(AppVersion).then(function (cache) {
            return cache.addAll(assets)
        })
    );
    self.skipWaiting();
});

self.addEventListener("activate",function (event) {
    event.waitUntil(
        caches.keys().then(cache_names => {
            return Promise.all(cache_names.map(function (cache_name) {
                if (cache_name !== AppVersion){
                    console.info("Old version delete");
                    return caches.delete(cache_name);
                }
            }))
        })
    );
    console.info("Service worker Activated");
    return self.clients.claim();

});
function extentionOfUrl(url){
    let parts_of_url = url.split("/");
    let last_part = parts_of_url[parts_of_url.length - 1];
    let devied_of_last_part = last_part.split(".");
    return devied_of_last_part[devied_of_last_part.length - 1];
}
self.addEventListener("fetch",function (event) {
    event.respondWith(
        caches.open(AppVersion).then(function (cache) {
            return cache.match(event.request).then(function (res) {
                let url =  new URL(event.request.url);
                let extension = extentionOfUrl(url.pathname);
                if (!navigator.onLine){
                    if (extension === "html"){
                        let path_arr = url.pathname.split('/');
                        let pages_path = path_arr[path_arr.length - 2] || '';
                        if (pages_path === 'pages'){
                            return caches.match("templates/app/pages/offline.html?version="+AppVersion);
                        }

                    }
                }

                if (res !== undefined){
                    return res;
                }
                else{

                    if (!navigator.onLine){

                        let image_extensions = ["png","jpg","gif","jpeg"];
                        if (image_extensions.indexOf(extension) !== -1){
                            return caches.match("static/app/assets/img/default/no-image.png?version="+AppVersion);
                        }
                        else if (extension === "html"){
                            return caches.match("templates/app/pages/offline.html?version="+AppVersion);
                        }
                        else if (extension === "request"){
                            let resolve_response = new Response();
                            let config = {
                                data:event.request.formData(),
                                url:event.request.url,
                                method:event.request.method,

                            };
                            resolve_response.data = {};
                            resolve_response.status = 200;
                            resolve_response.statusText = "OK";
                            resolve_response.xhrStatus = "complete";
                            resolve_response.config = config;
                            return new Promise(function (resolve,reject) {
                                resolve(resolve_response);
                            });

                        }

                    }

                    return fetch(event.request).then(response => {

                        let cacheables_extensions = ["png","jpg","gif","jpeg","js","css","html","ico"];

                        let extension_allow = 0;
                        if (cacheables_extensions.indexOf(extension) !== -1){
                            extension_allow = 1;
                        }
                        if (event.request.method.toLowerCase() !== "post" && response.status === 200 && extension_allow){
                            cache.put(event.request, response.clone());
                        }

                        // console.log(event.request.url);
                        return response;
                    });
                }




                // return res || fetch(event.request).then(response => {
                //
                //     let cacheables_extensions = ["png","jpg","gif","jpeg","js","css","html","ico"];
                //     const url =  new URL(event.request.url);
                //     let extension = extentionOfUrl(url.pathname);
                //
                //     let extension_allow = 0;
                //     if (cacheables_extensions.indexOf(extension) !== -1){
                //         extension_allow = 1;
                //     }
                //     if (event.request.method.toLowerCase() !== "post" && response.status === 200 && extension_allow){
                //         cache.put(event.request, response.clone());
                //     }
                //
                //     // console.log(event.request.url);
                //     return response;
                // });
            })
        }).catch(function (error) {
            console.info(error);
            return fetch(event.request);
        })

    );
});

self.addEventListener('push', function (event) {
    if (!(self.Notification && self.Notification.permission === 'granted')) {
        return;
    }

    const sendNotification = payload => {
        // you could refresh a notification badge here with postMessage API

        return self.registration.showNotification(payload.title, {
            body:payload.message,
            icon:payload.icon || "",
            data:payload.data || {},
            vibrate:payload.vibrate || [],
        });
    };

    if (event.data) {
        const payload = JSON.parse(event.data.text());

        event.waitUntil(sendNotification(payload));
    }
});
