 function filter_in_array(filter_list,filter_keys,list=false,negative=false,lower_string = false){
    let keys_list = Object.keys(filter_keys);
    let total_keys = keys_list.length;
    let find_item=filter_list.filter(function(item){
        let true_count = 0;
        if (negative) {
            for (let key in filter_keys){
                let value = filter_keys[key];
                if (item[key] === undefined){
                    true_count++;

                }
                else{
                    if (lower_string){
                        if (typeof item[key] === 'string'){
                            if (item[key].toLowerCase() != value.toLowerCase()){
                                true_count++;
                            }
                        }
                        else{
                            if (item[key]!=value){
                                true_count++;
                            }
                        }
                    }
                    else{
                        if (item[key]!=value){
                            true_count++;
                        }
                    }


                }
            }

        }
        else{
            for (let key in filter_keys){
                let value = filter_keys[key];
                if (item[key] !== undefined){
                    if (lower_string){
                        if (typeof item[key] === 'string'){
                            if (item[key].toLowerCase() == value.toLowerCase()){
                                true_count++;
                            }
                        }
                        else{
                            if (item[key] == value){
                                true_count++;
                            }
                        }
                    }
                    else{
                        if (item[key] == value){
                            true_count++;
                        }
                    }


                }
            }

        }

        if (true_count == total_keys){
            return true;
        }
        else{
            return false;
        }

    });
    if(list){
        return find_item;
    }
    else{
        if (!find_item.length){
            return null;
        }
        else{
            return find_item[0];
        }
    }
};

document.addEventListener('DOMContentLoaded', () => {
    fetch('subscriptions.php', {
        method: 'GET',

    }).then(function (response) {
        response.json().then(function (data) {
            // compile the template
            var template = document.getElementById("template").innerHTML;

             template = Handlebars.compile(template)(data);
             document.getElementById("container").innerHTML = template;
             let rows = document.getElementsByClassName("send-message");
             for (let element of rows){
               element.addEventListener("click",function (event) {
                   var id = event.target.getAttribute("data-id");
                   var filter = filter_in_array(data,{
                     id:id
                   });
                   if (filter){
                      var subscription = {
                          contentEncoding:"aesgcm",
                          endpoint:filter.endpoint,
                          keys:{
                              auth:filter.authToken,
                              p256dh:filter.publicKey,
                          }
                      };
                       fetch('send_push_notification.php', {
                           method: 'POST',
                           body: JSON.stringify(subscription),
                       });
                   }
               })
             }

             let delete_buttons = document.getElementsByClassName("delete-subscription");
             for (let element of delete_buttons){
               element.addEventListener("click",function (event) {
                   var id = event.target.getAttribute("data-id");
                   var filter = filter_in_array(data,{
                     id:id
                   });

                   if (filter){
                       fetch('push_subscription.php', {
                           method: 'DELETE',
                           body: JSON.stringify({
                               endpoint: filter.endpoint,
                               publicKey: filter.publicKey,
                               authToken: filter.authToken,
                               contentEncoding:"aesgcm",
                           }),
                       }).then(function (response) {
                           response.json().then(function (result) {
                              console.log(result);
                               if (result.status){
                                  document.getElementById(id).remove();
                               }
                           })
                       });
                   }
               })
             }

        })
    });

  // sendPushButton.addEventListener('click', () =>
  //   navigator.serviceWorker.ready
  //     .then(serviceWorkerRegistration => serviceWorkerRegistration.pushManager.getSubscription())
  //     .then(subscription => {
  //       if (!subscription) {
  //         alert('Please enable push notifications');
  //         return;
  //       }
  //
  //       const contentEncoding = (PushManager.supportedContentEncodings || ['aesgcm'])[0];
  //       const jsonSubscription = subscription.toJSON();
  //       fetch('send_push_notification.php', {
  //         method: 'POST',
  //         body: JSON.stringify(Object.assign(jsonSubscription, { contentEncoding })),
  //       });
  //     })
  // );
  /**
   * END send_push_notification
   */
});
