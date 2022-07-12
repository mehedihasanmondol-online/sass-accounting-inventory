// logout
app.register.controller("logout",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.request_sender($http,"other","logout",function (data) {
        if (data.status){
            window.location = data.redirect_url;
        }
    })
}]);