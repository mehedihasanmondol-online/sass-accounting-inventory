app.service('service',['$rootScope',function ($rootScope) {
    this.basic_info = {};
    this.set_basic_info = function () {
        $rootScope.$emit("set_basic_info");
        this.basic_info = $rootScope.basic_info;
    };
    this.get_basic_info = function () {
        return this.basic_info;
    };

    this.main_menu_reload = function () {
        $rootScope.$emit("main_menu_reload");
    };



}]);

