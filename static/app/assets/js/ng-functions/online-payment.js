Models.auto_transaction_online_payment = function ($http,options) {
    let default_options = {
        amount:0,
        document_id:"",
        api_type:"",
        bank_id:"",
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
                    Models.popupWindowCenter(response.data,"Online payment",window,500,600);
                    // window.open(response.data, "_blank", "width=400");

                    let before_interval = Models.filter_in_array(Models.intervals,{key:"payment_check_interval"});
                    if (before_interval){
                        clearInterval(before_interval.id);
                    }
                    let call_back_fired = false;

                    let payment_check_interval = setInterval(function () {
                        Models.request_sender($http,"get","get_auto_transaction",function (auto_transaction) {
                            if (!call_back_fired){
                                if (auto_transaction.data == 1){
                                    clearInterval(payment_check_interval);
                                    default_options.onSuccessPayment();
                                    call_back_fired = true;
                                }
                                else if (auto_transaction.data == 0){

                                }
                                else{
                                    clearInterval(payment_check_interval);
                                    default_options.onFailPayment();
                                    call_back_fired = true;
                                }
                            }

                        },["'"+response.paymentID+"'"],{},null,false);

                    },2000);

                    Models.intervals.push({
                        key:"payment_check_interval",
                        id:payment_check_interval
                    });

                }
                else{
                    default_options.onFailPayment();
                }
            },[],{
                data:default_options
            });
        }
    },[],{data:{bank_id:default_options.bank_id}});

};