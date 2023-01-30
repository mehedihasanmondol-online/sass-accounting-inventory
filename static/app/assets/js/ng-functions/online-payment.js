Models.bkash_online_payment = function ($http,options) {
    let default_options = {
        amount:0,
        merchantInvoiceNumber:"",
        onClosePaymentWindow:function () {
            
        }
    };

    Object.assign(default_options,options);

    Models.request_sender($http,"update","set_token",function (response) {
        if (response.status){
            Models.request_sender($http,"post","create_payment_url",function (response) {
                if (response.status) {
                    let payment_window = window.open(response.data, "_blank", "width=400");
                    payment_window.addEventListener("beforeunload",function () {
                        default_options.onClosePaymentWindow();
                    });
                }
            },[],{
                data:default_options
            });
        }
    });

};