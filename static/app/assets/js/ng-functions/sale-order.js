
Models.add_to_cart = function ($rootScope,$scope, branch_item_id, amount = 1,replace = false,force_item_info=null,branch_item_size_id=0,branch_item_inventory_type_id=0,message_show=true) {
    let item = Cookies.getJSON(branch_item_id);
    amount = Number(amount);

    let stock_ids = {
        branch_item_size_id,
        branch_item_id,
        branch_item_inventory_type_id,
    };

    if (item){
        let new_amount = 0;
        if (replace){
            new_amount = amount;
        }
        else{
            new_amount = amount+item.quantity;
        }

        /// This product info for match the stock
        let info_of_product = Models.custom_filter($rootScope.rows,"branch_item_id",branch_item_id);
        if (info_of_product === undefined){
            info_of_product = Models.custom_filter($rootScope.cart,"branch_item_id",branch_item_id);
        }


        if(info_of_product !== undefined){

            let index = Models.index_number($rootScope.cart,"branch_item_id",branch_item_id);
            $rootScope.cart[index].quantity = new_amount;
            $rootScope.cart[index].branch_item_size_id = branch_item_size_id;
            $rootScope.cart[index].branch_item_inventory_type_id = branch_item_inventory_type_id;
            let before_info = $rootScope.cart[index];
        }
        Cookies.set(branch_item_id,{
            "quantity": new_amount,
            "branch_item_size_id": branch_item_size_id,
            "branch_item_inventory_type_id": branch_item_inventory_type_id,
        });
    }
    else{
        let item_info;
        if (force_item_info){
            item_info = force_item_info;
        }
        else{
            item_info = Models.custom_filter($rootScope.rows,"branch_item_id",branch_item_id);
        }

        // item_info.quantity = amount;
        Cookies.set(branch_item_id,{
            "quantity": amount,
            "branch_item_size_id": branch_item_size_id,
            "branch_item_inventory_type_id": branch_item_inventory_type_id,
        });
        let new_object = Models.item_info_for_cart(item_info,1);
        new_object.branch_item_size_id = branch_item_size_id;
        new_object.branch_item_inventory_type_id = branch_item_inventory_type_id;
        $rootScope.cart.push(new_object);
    }
    $rootScope.calculate();
    return true;

};
