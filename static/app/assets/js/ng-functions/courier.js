Models.get_courier_pricing_rules = function ($http,$rootScope,call_back) {
    if ($rootScope.courier_pricing_rules !== undefined){
        call_back($rootScope.courier_pricing_rules);
    }
    else{
        Models.request_sender($http,"get","courier_pricing_rules",function (response) {
            if (response.data.length){
                call_back(response.data);
                $rootScope.courier_pricing_rules = response.data;
            }

        });
    }
};
