//for add item category an spcifications manage

Models.get_brands = function ($http,$rootScope,call_back) {
    if($rootScope.brands !== undefined){
        call_back($rootScope.brands);
    }
    else{
        Models.request_sender($http,"get","tags",function (data) {
            if (data.status){
                $rootScope.brands = [
                    {
                        id:"All",
                        tag:"All"
                    }
                ].concat(data.data);

                call_back($rootScope.brands);
            }
        },["'item_brand'"])
    }
};

Models.get_groups = function ($http,$rootScope,call_back) {
    if($rootScope.groups !== undefined){
        call_back($rootScope.groups);
    }
    else{
        Models.request_sender($http,"get","tags",function (data) {
            if (data.status){
                $rootScope.groups = [
                    {
                        id:"All",
                        tag:"All"
                    }
                ].concat(data.data);

                call_back($rootScope.groups);
            }
        },["'item_group'"])
    }
};

Models.get_country_of_origins = function ($http,$rootScope,call_back) {
    if($rootScope.country_of_origins !== undefined){
        call_back($rootScope.country_of_origins);
    }
    else{
        Models.request_sender($http,"get","tags",function (data) {
            if (data.status){
                $rootScope.country_of_origins = [
                    {
                        id:"All",
                        tag:"All"
                    }
                ].concat(data.data);

                call_back($rootScope.country_of_origins);
            }
        },["'item_country_of_origin'"])
    }
};
