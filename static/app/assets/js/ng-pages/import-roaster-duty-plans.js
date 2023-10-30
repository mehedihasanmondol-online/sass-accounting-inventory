/// import items
app.register.controller("import_roaster_duty_plans",['$scope','$http','$rootScope','service','$timeout',function ($scope,$http,$rootScope,service,$timeout) {

    ///upload new collection
    let  token = Models.csrftoken;
    let params = {
        request_type: "post",
        request_name: "import_roaster_duty_plans()",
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
            let link = site_protocol + "://" + main_domain + "/initializer/import-sheet/Roster duty plan.xlsx";

            Models.file_downloader($http,{
                file_path:link,
                file_name:"Roaster duty plan import sample "
            },function () {

            },true);
        };
    });


}]);