/// import customers
app.register.controller("import_opening_stock",['$scope','$http','$rootScope','service','$timeout','$location',function ($scope,$http,$rootScope,service,$timeout,$location) {

    ///upload new collection
    let  token = Models.csrftoken;
    let params = {
        request_type: "post",
        request_name: "import_stock()",
    };
    Models.drug_drop_upload(params,function (response) {
        if (response.status){
            Models.notify("Import done");
        }
        else{
            Models.notify("Import failed");
        }
    },{allow : '*.(xlsx)',param:"file"});

    Models.get_basic_info($http,$rootScope,function () {
        $scope.export_sample_sheet = function () {
            Models.request_sender($http,'other','items_opening_balance_importer',function (data,status) {
                if (data.status){
                    Models.add_action(data,$location);
                    Models.file_downloader($http,{
                        file_path:data.data,
                        file_name:"Item opening balance importer "
                    },function () {

                    },true);

                }

            });
        };
    });


}]);