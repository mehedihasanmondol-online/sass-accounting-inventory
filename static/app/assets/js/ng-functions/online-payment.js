Models.auto_transaction_online_payment = function ($http,options) {
    let default_options = {
        amount:0,
        document_id:"",
        api_type:"",
        bank_id:"",
        onClosePaymentWindow:function () {
            
        },
        onSuccessPayment:function () {

        },
        onFailPayment:function () {

        },


    };

    Object.assign(default_options,options);

    Models.request_sender($http,"update","set_token",function (response) {
        if (response.status){
            Models.request_sender($http,"post","create_payment_url",function (response) {
                if (response.status) {
                    let payment_window = window.open(response.data, "_blank", "width=400");
                    payment_window.addEventListener("beforeunload",function () {
                        Models.request_sender($http,"get","get_auto_transaction",function (auto_transaction) {
                            if (auto_transaction.data == 1){
                                default_options.onSuccessPayment();
                            }
                            else{
                                default_options.onFailPayment();
                            }
                        },["'"+response.paymentID+"'"]);

                        default_options.onClosePaymentWindow();
                    });
                }
            },[],{
                data:default_options
            });
        }
    },[],{data:{bank_id:default_options.bank_id}});

};