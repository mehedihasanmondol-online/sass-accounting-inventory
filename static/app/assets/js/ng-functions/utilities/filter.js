
app.filter('range', [function() {
    return function(input, total) {
        total = parseInt(total);

        for (let i=0; i<total; i++) {
            if (i>0){
                input.push(i);
            }

        }

        return input;
    };
}]);

app.filter('if', [function() {
    return function(input, result, comparism='',else_result) {
        if (comparism !== ""){
            if (input==comparism) {
                return result;
            }
            else{
                return else_result;
            }
        }
        else{
            if(input){
                return result;
            }
            else{
                return else_result;
            }
        }
    };
}]);

app.filter('item_size', [function() {
    return function(input,sizes) {
        let size = Models.filter_in_array(sizes || [],{branch_item_size_id:input});
        if (size){
            return size.size || 'Unknown';
        }
        else{
            return "Unknown";
        }

    };
}]);

app.filter('time', [function() {
    return function(input) {
        return moment(input).format("MMMM Do YYYY, h:mm:ss a");
    };
}]);
app.filter('formatted_date', [function() {
    return function(input) {
        if (input === "0000-00-00"){
            return "N/A";
        }
        return moment(input).format("DD-MM-YYYY");

    };
}]);

app.filter('activity_icon', ['$rootScope',function($rootScope) {
    return function(input) {
        let type_of_activities = $rootScope.type_of_activities;
        if (type_of_activities !== undefined){
            let filter = Models.custom_filter(type_of_activities,"label",input);
            if(filter !== undefined){
                return filter.icon;
            }
        }
    };
}]);

app.filter('activity_template', ['$rootScope',function($rootScope) {
    return function(input) {
        return Models.activity_template(input,$rootScope);
    };
}]);

app.filter('controller_type_name', ['$rootScope',function($rootScope) {
    return function(input) {
        let id_type_name = Models.id_type_name(input,$rootScope);
        let text = Models.readable_text(id_type_name);
        return text;
    };
}]);

app.filter('activate_worker', ['$rootScope',function($rootScope) {
    return function(input, result="",else_result="") {
        let activate_worker_id = Models.activate_worker_id($rootScope);
        if (activate_worker_id === input){
            return result;
        }
        else{
            return else_result;
        }
    };
}]);

app.filter('default', [function() {
    return function(input, result) {
        if (input === undefined){
            return result
        }
    };
}]);
app.filter('line_total', function() {
    return function(input, objects,key_name) {
        let item = Models.custom_filter(objects,key_name,input);
        if(item !== undefined){
            let price = Models.amount(item.selling_price * item.quantity);
            return price;
        }
        else{
            return 0;
        }

    };
});
app.filter('line_quantity', function() {
    return function(input, objects,key_name) {
        let item = Models.custom_filter(objects,key_name,input);
        if(item !== undefined){
            return item.quantity;
        }
        else{
            return 0;
        }

    };
});

app.filter('net_stock', function() {
    return function(item_id,stock, cart) {
        let item_info = Models.filter_in_array(cart,{item_id:item_id});
        if (item_info){
            let reserve = item_info.quantity;
            let net_quantity = stock - reserve;
            return net_quantity;
        }
        else{
            return stock;
        }

    };
});

app.filter('item_url_id', function() {
    return function(item,settings) {
        let result = item.branch_item_id;
        if (item.url_name !== ""){
            result = item.url_name;
        }
        else if (settings.model_number.active){
            result = item.model_number;
        }
        else if (settings.code.active){
            result = item.code;
        }
        return result;

    };
});

app.filter('object_line_total', [function() {
    return function(input) {
        let item = input;
        let price = item.price;
        let sale = item.sale;
        let vat = item.vat;
        let quantity = item.quantity;

        //for gather rice grand total
        let line_total = 0;
        if (item.sale){
            line_total = item.sale*item.quantity;
        }
        else{
            line_total = item.price*item.quantity;
        }
        let line_vat = line_total*(vat/100);
        let line_total_with_vat = line_total+line_vat;
        return line_total_with_vat;

    };
}]);

app.filter('object_exist', function() {
    return function(input, objects,key_name, result = 0,else_result='not found') {
        let item = Models.custom_filter(objects,key_name,input);
        if (item !== undefined){
            if (result){
                return result;
            }
            else{
                return 0;
            }
        }
        else{
            return else_result;
        }

    };
});

app.filter('point', ['$rootScope',function($rootScope) {
    return function(input,quantity=0) {
        return  Models.point_maker($rootScope,input,quantity);
    };
}]);

app.filter('user_tooltip', function() {
    return function(input) {
        let html = $(".user-tooltip").html();
        let compile = Handlebars.compile(html)(input);
        return compile;
    };
});
app.filter('readable_text', function() {
    return function(input) {
        return Models.readable_text(input);
    };
});

app.filter('readable_number', function() {
    return function(input,fraction_digit) {
        input = input || 0;
        return Models.readable_number(input,fraction_digit);
    };
});
app.filter('image_type_by_block', [function() {
    return function(input) {
        return Models.image_type_by_block(input);
    };
}]);
app.filter('branch_item_size_id', function() {
    return function(branch_item_id,sizes,cart_items) {
        let branch_item_size_id = 0;
        if (sizes !== undefined){
            let cart_item = Models.filter_in_array(cart_items,{branch_item_id:branch_item_id});
            if (cart_item){
                branch_item_size_id = cart_item.branch_item_size_id;
            }
            else if (sizes.length) {
                branch_item_size_id = sizes[0].branch_item_size_id;
            }
        }

        return branch_item_size_id;

    };
});
