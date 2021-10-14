Models.transaction_method_selectize = function (options) {
    let default_options = {
        element:".report-type-selectize",
        default_value:null,
        onInitialize:function () {

        }
    };
    Object.assign(default_options,options);
    Models.custom_selectize(default_options.element,{
        options:[
            {
                label:"Accural (Paid and unpaid)",
                value:"accural"
            },
            {
                label:"Cash and cash equivalents",
                value:"cash_equivalent"
            },
            {
                label:"Cash only",
                value:"cash"
            },


        ],
        onInitialize:function () {
            this.setValue("accural");
            if (default_options.default_value){
                this.setValue(default_options.default_value);
            }
            default_options.onInitialize(this);
        }
    });
};

Models.accounts_selectize = function($http,business_type_id,options = {}) {
    let default_options = {
        secondary_accounts:[],
        multiple:false,
        onChange:function () {

        },
        onItemRemove:function () {
            
        },
        onItemAdd:function () {
            
        }
        
    };
    Object.assign(default_options,options);

    let plugins = {};
    if (default_options.multiple){
        plugins = {
            'remove_button': {
                label: ''
            }
        };
    }

    Models.request_sender($http,"get","accounts_types_data",function (accounts_response) {
        Models.custom_selectize(".account-head-selectize",{
            optgroupField:"grand_parent_name",
            searchField:["label","grand_parent_name"],
            options:[

            ],
            plugins,
            onInitialize:function () {
                let that = this;
                let default_account_id = $(that.$input).attr("data-default-value");
                let accounts_selection_type = $(that.$input).attr('data-selection-type');

                let groups = [];
                let option_list = accounts_response.data;
                if (accounts_selection_type === 'secondary_account'){
                    option_list = default_options.secondary_accounts;
                }

                for (let item_info of option_list){
                    let group_name =  "";
                    if (accounts_selection_type === 'accounts_head'){
                        group_name += item_info.grand_parent_name+" -> ";
                        group_name +=  item_info.parent_name;
                    }
                    else{
                        group_name = item_info.parent_name;
                    }

                    let new_option = {
                        label:item_info.name,
                        value:item_info.id,
                        grand_parent_name:group_name,

                    };
                    that.addOption(new_option);
                    groups.push(group_name);

                }



                groups = Models.unique_array(groups);
                for (let group_name of groups){
                    that.addOptionGroup(group_name,{
                        value:group_name,
                        label:group_name,
                    });
                }
                if (default_account_id !== undefined){
                    for(let account_id of default_account_id.split(",")){
                        that.addItem(account_id);
                    }


                }
            },
            onChange:function (value) {
                Models.selectize_height_reinitialized(this);
                default_options.onChange(value,this,accounts_response.data);

            },
            onItemAdd:function (value) {
                default_options.onItemAdd(value,this,accounts_response.data);
            },
            onItemRemove:function (value) {
                default_options.onItemRemove(value,this,accounts_response.data);
            },

        });

    },[business_type_id]);

};