app.register.controller("test",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {
    Models.get_basic_info($http,$rootScope,function () {
        let print_setting = Models.user_setting_by_key("pos_print",$rootScope);
        if (print_setting.printer_type !== ''){

            Models.request_sender($http,"get","get_pos_print_data",function (response) {
                if (response.status){

                    Models.$http($http,
                        Models.form_data_maker("",
                            {
                                order_info:JSON.stringify(response.data.order_info),
                                branch_info:JSON.stringify(response.data.branch_info),
                                settings:JSON.stringify(response.data.settings),
                                user_settings:JSON.stringify(response.data.user_settings),
                            })
                        ,function (response) {
                        console.log(response);
                        if (typeof response == "object"){
                            Models.informer(data);
                        }
                        else{
                            // if (print_setting.printer_type === "mobile_bluetooth"){
                            //     window.location.href = response;
                            // }
                            // else{
                            //     Models.server_response(response);
                            // }
                        }

                        },true,'http://127.0.0.1:5253/pos-print.php')
                    // },true,'http://localhost.com/pos-printer-middleware/pos-print.php')
                }
            },["'009000000051000000000110000000011000000000000000000000000000000001'"]);


        }
        else{
            /// temporary solution of pos print
            var myWindow = window.open("default-pos-print.php?document_id="+response.data.document_id, "_blank", "width=400");
            myWindow.print();
            myWindow.addEventListener('afterprint',function () {
                myWindow.close();
            });
        }

    });
}]);