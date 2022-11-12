//for add item category an spcifications manage

Models.get_categories = function ($http,$rootScope,call_back) {
    if($rootScope.categories !== undefined){
        call_back($rootScope.categories);
    }
    else{
        Models.request_sender($http,"get","tags",function (data) {
            if (data.status){
                $rootScope.categories = [
                    {
                        id:"All",
                        tag:"All"
                    }
                ].concat(data.data);

                call_back($rootScope.categories);
            }
        },["'item_category'"])
    }
};
