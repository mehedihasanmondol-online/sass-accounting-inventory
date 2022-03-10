Models.offline_instance = {
    $scope:null,
    $http:null,
    db_structure:{},
    set_db_structure:function(){
        this.db_structure = {
            name:'digitcare',
            tables:[
                {
                    name: 'server_responses',
                    columns: [
                        {
                            name:'id',
                            primaryKey: true,
                            autoIncrement: true
                        },
                        {
                            name:'response',
                            notNull: true,
                            dataType: 'object'
                        },
                        {
                            name:'method_name',
                            notNull: true,
                            dataType: 'string'
                        },

                    ]
                }
            ]
        };
    },
    init:function ($scope,$http,call_back=function () {}) {
        this.$scope = $scope;
        this.$http = $http;
        Models.offline_connection = new JsStore.Instance();
        Models.offline_instance.open_db().then(function () {
            call_back();
        });

    },

    open_db:function () {
        this.set_db_structure();
        let db_name = this.db_structure.name;
        return Models.offline_connection.isDbExist(db_name).then(function(isExist) {
            if (isExist) {
                return Models.offline_connection.openDb(db_name);

            } else {
                return Models.offline_connection.createDb(Models.offline_instance.db_structure);
            }
        }).catch(function(err) {
            console.error(err);
        });

    }
};

