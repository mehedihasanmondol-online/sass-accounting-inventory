// Wallet logs
app.register.controller("wallet",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function () {
        Models.request_sender($http,"get","wallet_data",function (data) {
            $scope.account = data;
            // console.log(data);
            $timeout(function () {
                Models.init_requirement();
                let overlay = altair_md.card_overlay();

                Models.custom_selectize(".payment-method-selectize",{
                    onInitialize: function () {
                        for (let item of data.payment_methods){
                            item.value = item.id;
                            item.label = item.account_name;
                            this.addOption(item);
                        }
                        this.setValue(Models.logged_user($rootScope).default_payment_method);
                        $scope.timeout(function () {
                            altair_uikit.reinitialize_grid_margin();
                        },250);

                    },

                    onChange:function (value) {
                        overlay.rearrange();
                        Models.selectize_height_reinitialized(this);
                    },
                    render: {
                        option: function(data, escape) {
                            return  '<div class="option">' +
                                '' + escape(data.account_name) +
                                '<span class="uk-display-block account-number">' + escape(data.account_number) + '</span>' +
                                '</div>';
                        },
                        item: function(data, escape) {
                            return '<div class="item">' +
                                '' + escape(data.account_name) +
                                '<span class="uk-display-block account-number">' + escape(data.account_number) + '</span>' +
                                '</div>';
                        }
                    },
                });

            });


        });
    });

    $scope.submit = function () {
        let other_data = {
            form_name:".recharge-form",
        };
        Models.request_sender($http,'post',"add_referrer_withdrawal",function (data) {
            if (data.status){
                Models.notify("Done");
                Models.request_sender($http,"get","wallet_data",function (data) {
                    $scope.account = data;
                });
            }
            else{
                Models.notify("Failed");
            }
        },[true],other_data)
    };

}]);
