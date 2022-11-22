//for add item category an spcifications manage

Models.get_brand_tags = function ($http,$rootScope,call_back) {
    if($rootScope.brand_tags !== undefined){
        call_back($rootScope.brand_tags);
    }
    else{
        Models.request_sender($http,"get","tags",function (data) {
            if (data.status){
                $rootScope.brand_tags = [

                ].concat(data.data);

                call_back($rootScope.brand_tags);
            }
        },["'item_brand'"])
    }
};
Models.get_size_tags = function ($http,$rootScope,call_back) {
    if($rootScope.size_tags !== undefined){
        call_back($rootScope.size_tags);
    }
    else{
        Models.request_sender($http,"get","tags",function (data) {
            if (data.status){
                $rootScope.size_tags = [

                ].concat(data.data);

                call_back($rootScope.size_tags);
            }
        },["'item_size'"])
    }
};

Models.get_style_tags = function ($http,$rootScope,call_back) {
    if($rootScope.style_tags !== undefined){
        call_back($rootScope.style_tags);
    }
    else{
        Models.request_sender($http,"get","get_style_tags",function (data) {
            if (data.status){
                $rootScope.style_tags = [

                ].concat(data.data);

                call_back($rootScope.style_tags);
            }
        })
    }
};

Models.get_group_tags = function ($http,$rootScope,call_back) {
    if($rootScope.group_tags !== undefined){
        call_back($rootScope.group_tags);
    }
    else{
        Models.request_sender($http,"get","tags",function (data) {
            if (data.status){
                $rootScope.group_tags = [

                ].concat(data.data);

                call_back($rootScope.group_tags);
            }
        },["'item_group'"])
    }
};

Models.get_country_of_origin_tags = function ($http,$rootScope,call_back) {
    if($rootScope.country_of_origin_tags !== undefined){
        call_back($rootScope.country_of_origin_tags);
    }
    else{
        Models.request_sender($http,"get","tags",function (data) {
            if (data.status){
                $rootScope.country_of_origin_tags = [

                ].concat(data.data);

                call_back($rootScope.country_of_origin_tags);
            }
        },["'item_country_of_origin'"])
    }
};
