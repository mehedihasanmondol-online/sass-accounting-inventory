
Models.get_dynamic_pages = function ($http,$rootScope,call_back) {
    if ($rootScope.dynamic_pages !== undefined){
        call_back($rootScope.dynamic_pages);
    }
    else{
        Models.request_sender($http,"get","dynamic_pages",function (response) {
            if (response.data.length){
                call_back(response.data);
                $rootScope.dynamic_pages = response.data;
            }

        });
    }
};



Models.dynamic_page_selectize = function($http,$rootScope){
    Models.custom_selectize(".page-selectize",{
        onInitialize:function () {
            let instance = this;
            Models.get_dynamic_pages($http,$rootScope,function (data) {
                for (let item of data){
                    instance.addOption({
                        label:item.name,
                        value:item.id
                    });
                }
                let default_value = $(instance.$input).attr("data-default-value");
                instance.setValue(default_value)
            });

        }
    });
};

Models.footer_section_type_selectize = function ($http,$rootScope) {
    Models.custom_selectize(".type-selectize",{
        options:[
            {
                label:"Manual",
                value:"manual"
            },
            {
                label:"Page",
                value:"page"
            },

        ],
        onInitialize:function () {
            let instance = this;
            let default_value = $(instance.$input).attr("data-default-value");
            instance.setValue(default_value)

        },
        onChange:function (value) {
            let line_item = $(this.$input).closest(".form_section");
            if (value !== ""){
                if (value === "manual"){
                    line_item.find(".manual-link").removeClass("uk-hidden");
                    line_item.find(".page-selectize").addClass("uk-hidden");
                }
                else{
                    line_item.find(".manual-link").addClass("uk-hidden");
                    line_item.find(".page-selectize").removeClass("uk-hidden");
                }
                altair_uikit.reinitialize_grid_margin();
            }

        }
    });
};

