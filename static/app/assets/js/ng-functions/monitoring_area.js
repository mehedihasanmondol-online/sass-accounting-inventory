Models.monitoring_area_manager = function ($http,options = {}) {
    let default_options = {
        element:".area-filter-selectize",
        permission_element:".area-permission-selectize",
        parent:'',
        filter_default_value:0,
        permission_default_value:[],
        user_id:'',
        permission_multiple:true,
        permission_without_exclude:false,
        permission_create:function(input) {
            let instance = this;
            let new_item = {};
            new_item.name = input;
            new_item.label = input;
            new_item.value = input;
            new_item.created = true;
            new_item.parent = default_options.parent;

            Models.request_sender($http,"post","add_monitoring_area",function (response) {
                instance.removeOption(input);
                if (response.status){
                    default_options.addOptions([response.data],instance);
                    instance.addItem(response.data.id);
                }

            },["'"+input+"'","'"+$(instance.$input).attr('data-type')+"'","'"+default_options.parent+"'"]);
            return new_item;
        },
        permission_plugin:{remove_button:{
                label: ''
            }
        },
        addOptions:function (options,instance) {
            options.forEach(function (item) {
                item.label = item.name;
                item.value = item.id;
                instance.addOption(item);
            });
        }
    };
    Object.assign(default_options,options);

    /// parent filter selectize
    Models.custom_selectize(default_options.element,{
        onChange:function(value){
            default_options.parent = value;

            let instance = Models.get_selectize_instance(default_options.permission_element);
            if (instance){
                instance.clearOptions();
                if (default_options.permission_without_exclude){
                    Models.request_sender($http,"get","monitoring_areas",function (response) {
                        if (response.data.length){
                            default_options.addOptions(response.data,instance);

                            if (default_options.permission_default_value.length){
                                default_options.permission_default_value.forEach(function (id) {
                                    instance.addItem(id);
                                })
                            }
                        }
                    },["'"+$(instance.$input).attr('data-type')+"'","'"+default_options.parent+"'"]);

                }
                else{
                    Models.request_sender($http,"get","monitoring_permission_areas",function (response) {
                        if (response.data.length){
                            default_options.addOptions(response.data,instance);

                            if (default_options.permission_default_value.length){
                                default_options.permission_default_value.forEach(function (id) {
                                    instance.addItem(id);
                                })
                            }
                        }
                    },["'"+$(instance.$input).attr('data-type')+"'","'"+default_options.parent+"'","'"+default_options.user_id+"'"]);

                }

            }


        },
        onInitialize:function () {
            let instance = this;
            Models.request_sender($http,"get","monitoring_areas",function (response) {
                if (response.data.length){
                    default_options.addOptions(response.data,instance);
                    instance.setValue(default_options.filter_default_value);

                }
            },["'"+$(instance.$input).attr('data-type')+"'"]);
        },
        render: {
            option: function(data, escape) {
                if (!data.parent_name && data.type === 'country'){
                    data.parent_name = "World";
                }
                let template = '<div class="option">';
                template += escape(data.name);
                template += '<span class="uk-display-block uk-text-small uk-text-muted">' + escape(data.parent_name) ;



                template += '</span>';
                template += '</div>';
                return template;

            },
            item: function(data, escape) {
                if (!data.parent_name && data.type === 'country'){
                    data.parent_name = "World";
                }

                let template = '<div class="item">';
                template += escape(data.name);
                template += '<span class="uk-display-block uk-text-small uk-text-muted">' + escape(data.parent_name) ;



                template += '</span>';
                template += '</div>';
                return template;
            }
        },
    });
    /// permission selectize


    Models.custom_selectize(default_options.permission_element,{
        create:default_options.permission_create,
        multiple:default_options.permission_multiple,
        plugins:default_options.permission_plugin,
        onInitialize:function () {

        }

    });


    return default_options;
};