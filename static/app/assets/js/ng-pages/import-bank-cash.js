/// import customers
app.register.controller("import_bank_cash",['$scope','$http','$rootScope','service','$timeout',function ($scope,$http,$rootScope,service,$timeout) {

    ///upload new collection
    let  token = Models.csrftoken;
    let params = {
        request_type: "post",
        request_name: "import_bank_cash()",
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
            let main_domain = Models.main_domain($rootScope);
            let site_protocol = Models.site_protocol($rootScope);
            let link = site_protocol + "://" + main_domain + "/initializer/import-sheet/bank cash import format.xlsx";

            Models.file_downloader($http,{
                file_path:link,
                file_name:"Bank cash import sample "
            },function () {

            },true);
        };
    });



}]);