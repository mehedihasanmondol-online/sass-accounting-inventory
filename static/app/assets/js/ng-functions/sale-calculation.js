Models.transport_cost_calculation = function(){
    let total = 0;
    // $(".transport-item").each(function () {
    //     let service_item = $(this);
    //     let rate = service_item.find("[name='amount[]']").val();
    //     rate = Models.number_conversion(rate,"b2e");
    //     total += rate;
    // });
    if ($("[name='transport_cost']").length){
        total = $("[name='transport_cost']").val();
    }

    total = Models.number_conversion(total,"b2e");

    let calculate_object = {
        total: total
    };
    return calculate_object;
};
Models.labor_cost_calculation = function(){
    let total = 0;
    if ($("[name='labor_cost']").length){
        total = $("[name='labor_cost']").val();
    }

    total = Models.number_conversion(total,"b2e");

    let calculate_object = {
        total: total
    };
    return calculate_object;
};
Models.item_unit_quantity = function(quantity,input_unit_id,item_info,output_unit_id="default",unit_name=false,bangla=false){
    let result = 0;
    let item_units = item_info.units;

    let default_unit_id = item_info.default_unit_id;
    let output_unit_name = "";
    let default_unit_amount,output_unit_amount,input_unit_amount = 0;
    let item_name = item_info.name;
    if (item_units === undefined){
        Models.notify("Item units undefined of "+item_name);
    }
    else if(!item_units.length){
        Models.notify("Item units empty of "+item_name);
    }

    if (!default_unit_id){
        Models.notify("Item default unit id undefined");
    }

    let default_unit_info = Models.filter_in_array(item_units,{id:default_unit_id});
    if (default_unit_info){
        default_unit_amount = default_unit_info['unit_amount'];
    }
    else{
        Models.notify("Default unit info not found");
    }

    if(output_unit_id==="default"){
        output_unit_id=default_unit_id;
    }
    if(input_unit_id==="default"){
        input_unit_id=default_unit_id;
    }

    let output_unit_info = Models.filter_in_array(item_units,{id:output_unit_id});
    if (output_unit_info){
        output_unit_amount = output_unit_info['unit_amount'];
        output_unit_name = output_unit_info['unit_name'];
    }
    else{
        Models.notify("Output unit info not found");
    }
    let input_unit_info = Models.filter_in_array(item_units,{id:input_unit_id});
    if (input_unit_info){
        input_unit_amount = input_unit_info['unit_amount'];
    }
    else{
        Models.notify("Input unit info not found");
    }

    let item_unit_qnt=(default_unit_amount/input_unit_amount)*quantity*output_unit_amount;
//            item_unit_qnt = this->amount(item_unit_qnt);
    if(unit_name){
//                if (bangla){
//                    item_unit_qnt = this->number_conversion(item_unit_qnt);
//                }
        item_unit_qnt=item_unit_qnt+" "+output_unit_name;
    }
    result = item_unit_qnt;
    return result;

};

Models.item_unit_price = function(price,input_unit_id,item_info,output_unit_id="default",unit_name=false,bangla=false){
    let result = false;
    let item_units = item_info.units;
    let default_unit_id = item_info.default_unit_id;
    let output_unit_name = "";
    let default_unit_amount,output_unit_amount,input_unit_amount = 0;
    let item_name = item_info.name;
    if (item_units === undefined){
        Models.notify("Item units undefined of "+item_name);
    }
    else if(!item_units.length){
        Models.notify("Item units empty of "+item_name);
    }

    if (!default_unit_id){
        Models.notify("Item default unit id undefined");
    }

    let default_unit_info = Models.filter_in_array(item_units,{id:default_unit_id});
    if (default_unit_info){
        default_unit_amount = default_unit_info['unit_amount'];
    }
    else{
        Models.notify("Default unit info not found");
    }

    if(output_unit_id==="default"){
        output_unit_id=default_unit_id;
    }
    if(input_unit_id==="default"){
        input_unit_id=default_unit_id;
    }

    let output_unit_info = Models.filter_in_array(item_units,{id:output_unit_id});
    if (output_unit_info){
        output_unit_amount = output_unit_info['unit_amount'];
        output_unit_name = output_unit_info['unit_name'];
    }
    else{
        Models.notify("Output unit info not found");
    }
    let input_unit_info = Models.filter_in_array(item_units,{id:input_unit_id});
    if (input_unit_info){
        input_unit_amount = input_unit_info['unit_amount'];
    }
    else{
        Models.notify("Input unit info not found");
    }

    let item_unit_qnt=(default_unit_amount/output_unit_amount)*price*input_unit_amount;
//            item_unit_qnt = this->amount(item_unit_qnt);
    if(unit_name){
//                if (bangla){
//                    item_unit_qnt = this->number_conversion(item_unit_qnt);
//                }
        item_unit_qnt=item_unit_qnt+" "+output_unit_name;
    }
    result = item_unit_qnt;
    return result;

};

Models.transfer_item_line_total_calculation = function(item_info,$rootScope=null,service_item=null){
    let return_object = {
        line_total: 0,
        rate: 0,
        quantity: 0,
        labor_cost: 0,
        name:"",
        item_id:"",
        unit_id:"",
        flat_quantity:0,

    };
    let data_item_id = item_info['item_id'];
    if (data_item_id === ""){
        return return_object;
    }
    return_object.item_id = data_item_id;

    if (data_item_id !== undefined){
        let quantity,rate,unit_id;
        if (service_item){
            quantity = service_item.find("[name='quantity[]']").val();
            quantity = Models.number_conversion(quantity,"b2e");

            unit_id = service_item.find("[name='item_unit[]']").val();
            return_object.unit_id = unit_id;

            return_object.flat_quantity = Models.amount(Models.item_unit_quantity(quantity,unit_id,item_info));
            rate = service_item.find("[name='rate[]']").val();
            rate = Models.number_conversion(rate,"b2e");
        }

        return_object.quantity = quantity;
        return_object.rate = rate;


        // actual total price
        let line_total = quantity*rate;
        line_total = Models.amount(line_total);
        if (service_item){
            service_item.find("[name='total[]']").val(Models.number_conversion(line_total,"e2b"));
        }
        return_object.line_total = line_total;

    }
    return return_object;
};
Models.stock_checker = function($rootScope,item_info,stock_ids,item_additional_fields=null,stock_types=[],stock_out_message=false){
    let current_stock = 0;
    if (Models.stock_additional_filed_switch($rootScope)){
        if (!stock_types.length){
            stock_types = Models.basic_info_by_key('stock_types',$rootScope);
        }
        if (!item_additional_fields){
            item_additional_fields = Models.software_setting_by_key('item_additional_fields',$rootScope);
        }
        if (item_additional_fields['size']['active'] && Models.is_manufacture_switch_on($rootScope)){

            let size_info = Models.filter_in_array(item_info.sizes,{
                branch_item_size_id:stock_ids.branch_item_size_id
            });

            let inventory_type_info = Models.filter_in_array(item_info.inventory_types,{
                branch_item_inventory_type_id:stock_ids.branch_item_inventory_type_id
            });
            if (size_info && inventory_type_info){
                let combined_stock = Models.filter_in_array(item_info.combined_stocks,{
                    size_id:size_info.item_size_id || '',
                    inventory_type_id:inventory_type_info.item_inventory_type_id || '',
                });

                if (combined_stock && combined_stock.stock > 0){
                    current_stock = combined_stock.stock;
                }
                else{
                    if (stock_out_message){
                        Models.notify(item_info.name + " - " + size_info.size + " - " + inventory_type_info.inventory_type + " out of stock");
                    }
                }
            }

        }
        else{

            stock_types.forEach(function (item,index) {
                if (item_additional_fields[item['additional_field_key']]['active']) {
                    let stocks = item_info[item['data_list_key']] || [];
                    let filter_obj = {};
                    filter_obj[item['column_name']] = stock_ids[item['column_name']];
                    let expected_stock = Models.filter_in_array(stocks,filter_obj);
                    if (expected_stock && expected_stock.stock > 0){
                        current_stock = expected_stock.stock;
                    }
                    else{
                        if (stock_out_message){
                            Models.notify(item_info.name + " - " + (expected_stock[item.name_column] || '') + " out of stock");
                        }
                    }



                }
            });
        }

    }
    else{
        if (item_info && item_info.stock > 0) {
            current_stock = item_info.stock;
        }
        else{
            if (stock_out_message){
                Models.notify(item_info.name + " out of stock");
            }
        }
    }

    return Number(current_stock);

};


Models.courier_charge_calculation = function($rootScope){
    /// courier charge calculation
    let total_transport_cost = 0;
    let courier_unit = 0;
    let courier_instance = Models.get_selectize_instance(".courier-selectize");
    if (courier_instance){
        let rules = $(courier_instance.$input).data("rules");
        if (rules !== undefined && rules.length){

            for (let item of $rootScope.cart){
                courier_unit += item.weight_per_unit * (item.flat_quantity + Number(item.bonus_quantity));

            }

            let rule_found = false;

            for(let rule_item of rules){
                if (courier_unit <= rule_item.unit){
                    total_transport_cost += Number(rule_item.rate);
                    rule_found = true;
                    break;
                }

            }

            if(!rule_found){
                let last_rule = rules[rules.length - 1];
                total_transport_cost += Number(last_rule.rate);
            }


        }
    }
    return total_transport_cost;
};

Models.item_line_total_calculation = function(item_info,$rootScope=null,service_item=null,with_offer_price=true){
    let return_object = {
        line_total: 0,
        rate: 0,
        quantity: 0,
        labor_cost: 0,
        labor_cost_amount: 0,
        labor_cost_type: 0,
        commission: 0,
        vat: 0,
        grand_total:0,
        discount:0,
        name:"",
        item_id:"",
        unit_id:"",
        flat_quantity:0,
        commission_amount: 0,
        commission_type: "flat",
        vat_amount: 0,
        vat_type:"flat",
        grand_line_total:0,
        rate_per_unit:0,
        distribution_amount: 0,
        return_quantity:0,
        bonus_quantity:0,
        bonus_amount:0,
        tax_account_id:item_info.tax_account_id,

    };
    let data_item_id = item_info['item_id'];
    if (data_item_id === ""){
        return return_object;
    }
    return_object.item_id = data_item_id;

    if (data_item_id !== undefined){
        // console.log(item_info);
        let quantity,rate,unit_id;
        if (service_item){
            quantity = service_item.find("[name='quantity[]']").val();
            quantity = Models.number_conversion(quantity,"b2e");

            unit_id = service_item.find("[name='item_unit[]']").val();
            return_object.unit_id = unit_id;
            return_object.flat_quantity = Models.amount(Models.item_unit_quantity(quantity,unit_id,item_info));
            rate = service_item.find("[name='rate[]']").val();
            rate = Models.number_conversion(rate,"b2e");
        }
        else{
            quantity = Number(item_info.quantity);
            rate = Number(item_info.selling_price);
            if (with_offer_price){
                if (Number(item_info.offer_price)){
                    rate = Number(item_info.offer_price);
                }
            }
            unit_id = item_info.default_unit_id;
            return_object.unit_id = unit_id;
            return_object.flat_quantity = Models.amount(Models.item_unit_quantity(quantity,unit_id,item_info));

        }
        return_object.quantity = quantity;
        return_object.rate = rate;


        // actual total price
        let line_total = quantity*rate;
        line_total = Models.amount(line_total);
        if (service_item){
            service_item.find("[name='total[]']").val(Models.number_conversion(line_total,"e2b"));
        }
        return_object.line_total = line_total;

        /// promotion bonus calculation

        if (Number(item_info.promotion_status)){
            let rule_of_bonus = null;
            let item_bonus_rules = item_info.bonus_rules || [];
            if (item_bonus_rules.length){
                if (item_info.promotion_category === "manual"){
                    for(let rule of item_bonus_rules){
                        if (rule.sale_quantity <= return_object.flat_quantity){
                            rule_of_bonus = rule;
                            break;
                        }
                    }
                }
                else{
                    rule_of_bonus = item_bonus_rules[0];
                }
            }
            let bonus_quantity = 0;
            let bonus_amount = 0;

            if (rule_of_bonus){
                if (rule_of_bonus['bonus_category'] === "ratio"){
                    let number_of_stage = 0;
                    let depend_on_amount = rule_of_bonus['sale_quantity'];
                    let bonus_type = rule_of_bonus['bonus_type'];
                    if(Models.is_divisional(return_object.flat_quantity, depend_on_amount)){
                        number_of_stage = Math.floor(return_object.flat_quantity / depend_on_amount);
                    }
                    if (bonus_type === "quantity"){
                        bonus_quantity = number_of_stage * rule_of_bonus['amount'];
                        bonus_amount = bonus_quantity * rate;
                    }
                    else{
                        bonus_amount = number_of_stage * rule_of_bonus['amount'];
                    }
                }
                else{
                    let bonus_type = rule_of_bonus['bonus_type'];

                    if (bonus_type === "quantity"){
                        bonus_quantity = rule_of_bonus['amount'];
                        bonus_amount = bonus_quantity * rate;
                    }
                    else{
                        bonus_amount = rule_of_bonus['amount'];
                    }
                }
            }

            bonus_amount = Number(bonus_amount);
            if ($rootScope.doc_type === "invoice"){
                if (bonus_quantity){
                    return_object.line_total += bonus_amount;
                }
                return_object.bonus_quantity = bonus_quantity;
                return_object.bonus_amount = bonus_amount;
            }

        }


        let grand_total = line_total ;

        // vat
        if ($rootScope.doc_type === "invoice"){
            let vat_amount = item_info.vat_amount;
            return_object.vat_amount = vat_amount;
            let vat_type = item_info.vat_type;

            let vat_settings = Models.software_setting_by_key('invoice_optional_inputs',$rootScope);
            if (vat_settings.vat == 1 && vat_settings.vat_type === 'item'){
                if (vat_type === "percent"){
                    vat_amount = (line_total*vat_amount)/100;
                }

            }
            else{
                vat_amount = 0;
            }
            vat_amount = Models.amount(vat_amount);

            return_object.vat = vat_amount;
            return_object.vat_type = vat_type;

            if (service_item){
                service_item.find("[name='total_vat[]']").val(Models.number_conversion(vat_amount,"e2b"));
            }
            grand_total += vat_amount;
        }

        return_object.grand_total = grand_total;
        return_object.grand_line_total = grand_total;
        if (Models.is_divisional(grand_total,quantity)){
            return_object.rate_per_unit = grand_total / quantity;
        }


    }
    return return_object;
};

Models.invoice_bill_calculation = function ($rootScope,pos=false,items=[],full_data=false) {
    let return_object = {};
    return_object.calculation = function (calculate_force=false) {

        if (!calculate_force){
            if (Models.fast_sale_mode()){
                return false;
            }
        }


        let actual_total_price = 0;
        let service_total = 0;
        let total_labor_cost = 0;
        let total_transport_cost = 0;
        let total_commission = 0;
        let total_vat = 0;
        let discount = 0;
        let grand_total = 0;
        let net_payable_amount = 0;
        let round_amount = 0;
        let item_wise_discounts = [];
        let offer_discount = 0;
        let total_bonus_amount = 0;
        let items_for_offline = [];
        let discount_amount = 0;
        let discount_type = "flat";
        if(pos){
            for (let item_info of items){
                if (item_info.item_id !== "demo_item"){
                    let line_total_calculation = Models.item_line_total_calculation(item_info,$rootScope,null,true,$scope);
                    if (full_data){
                        items_for_offline.push(line_total_calculation);

                    }

                    actual_total_price += line_total_calculation.line_total;
                    total_vat += line_total_calculation.vat;
                    if (line_total_calculation.discount > 0){
                        offer_discount += line_total_calculation.discount;
                        item_wise_discounts.push({
                            name:line_total_calculation.name,
                            amount:line_total_calculation.discount
                        });
                    }

                    total_bonus_amount += line_total_calculation.bonus_amount;
                    item_info.bonus_amount = line_total_calculation.bonus_amount;
                    item_info.bonus_quantity = line_total_calculation.bonus_quantity;
                    item_info.flat_quantity = line_total_calculation.flat_quantity;


                }


            }
        }
        else{
            $(".service-item").each(function () {
                let service_item = $(this);
                let item_info = service_item.data();
                if (item_info.item_id !== "demo_item"){

                    let line_total_calculation = Models.item_line_total_calculation(item_info,$rootScope,service_item,true);
                    if (full_data){
                        items_for_offline.push(line_total_calculation);
                    }
                    actual_total_price += line_total_calculation.line_total;
                    total_labor_cost += line_total_calculation.labor_cost;
                    // total_commission += line_total_calculation.commission;
                    total_vat += line_total_calculation.vat;
                    if (line_total_calculation.discount > 0){
                        offer_discount += line_total_calculation.discount;
                        item_wise_discounts.push({
                            name:line_total_calculation.name,
                            amount:line_total_calculation.discount
                        });
                    }
                    total_bonus_amount += line_total_calculation.bonus_amount;
                }


            });

            if(Models.software_setting_by_key('service',$rootScope).active == 1){
                $(".additional-service-item").each(function () {
                    service_total += Number($(this).find("[name='cost[]']").val());

                });


            }



            // total transport cost
            let transport_cost_calculation = Models.transport_cost_calculation();
            total_transport_cost = Number(transport_cost_calculation.total);

            let labor_cost_calculation = Models.labor_cost_calculation();
            total_labor_cost = Number(labor_cost_calculation.total);

        }



        let vat_settings = Models.software_setting_by_key('invoice_optional_inputs',$rootScope);
        if (vat_settings.vat == 1 && vat_settings.vat_type === 'invoice'){
            total_vat = $(".add-document").find("[name='vat']").val() || 0;
            total_vat = Number(total_vat);
            let vat_type = $(".vat-type .uk-active").attr("data-type");

            if (vat_type === "percent"){
                total_vat = (actual_total_price * total_vat) / 100;
            }


        }

        let courier_charge = Models.courier_charge_calculation($rootScope);
        if (courier_charge > 0){
            total_transport_cost += courier_charge;
        }

        // grand total
        grand_total = (actual_total_price + total_labor_cost + total_transport_cost + total_vat + service_total) - total_commission - total_bonus_amount;
        grand_total = Models.amount(grand_total);

        // discount
        if (pos){
            discount = $(".calculation").find("[name='discount']").val() || 0;
            discount = Number(discount);
            discount_type = $(".discount-type .uk-active").attr("data-type");
        }
        else{
            discount = $("#document").find("[name='discount']").val() || 0;
            discount = Number(discount);
            discount_type = $(".discount-type .uk-active").attr("data-type");
        }
        discount_amount = discount;

        discount = Models.number_conversion(discount,"b2e");

        if (discount_type === "percent"){
            discount = (grand_total*discount)/100;
            discount = Models.amount(discount);
        }
        net_payable_amount = grand_total - discount;
        /// action for round figure of net payable amount
        let round_info = Models.round(net_payable_amount);
        round_amount = round_info.round_amount;
        net_payable_amount = round_info.amount;
        let calculate_object = {
            grand_total:grand_total,
            actual_total_price:actual_total_price,
            total_labor_cost: total_labor_cost,
            total_transport_cost: total_transport_cost,
            total_commission: total_commission,
            discount:discount,
            net_payable_amount:net_payable_amount,
            round_amount:round_amount,
            total_vat:total_vat,
            offer_discount:offer_discount,
            total_bonus_amount:total_bonus_amount,
            item_wise_discounts:item_wise_discounts,
            discount_amount:discount_amount,
            discount_type:discount_type,
            due_day:0,
            note:"",

        };
        if (full_data){
            calculate_object.items_for_offline = items_for_offline;
            // customer id
            if(!pos){
                calculate_object.receiver_id = $("[name='receiver_id']").val() || null;
                let due_day = $("[name='due_day']").val() || 0;
                calculate_object.due_day = Models.number_conversion(due_day,"b2e");
                calculate_object.note = $("[name='note']").val() || null;
            }
            else{
                calculate_object.receiver_id = $("[name='pos_user']").val() || null;

            }

        }
        if (!pos){
            $(".grand_total span").html(Models.number_conversion(calculate_object.grand_total,"e2b"));
            $(".actual_price span").html(Models.number_conversion(calculate_object.actual_total_price,"e2b"));
            $(".total_labor_cost span").html(Models.number_conversion(calculate_object.total_labor_cost,"e2b"));
            $(".total_transport_cost span").html(Models.number_conversion(calculate_object.total_transport_cost,"e2b"));
            $(".total_commission span").html(Models.number_conversion(calculate_object.total_commission,"e2b"));
            $(".total_discount span").html(Models.number_conversion(calculate_object.discount,"e2b"));
            $(".net_payable_amount span").html(Models.number_conversion(calculate_object.net_payable_amount,"e2b"));
            $(".round_amount span").html(Models.number_conversion(calculate_object.round_amount,"e2b"));
            $(".total_vat span").html(Models.number_conversion(calculate_object.total_vat,"e2b"));

        }
        if (!Models.fast_sale_mode()){
            Models.update_inputs();
        }

        return calculate_object;
    };

    if (!pos){
        $("#page_content").on("keyup paste","#document_form input,#document_edit_form input",function (e) {
            let selectize_parent = $(this).closest(".selectize-control");
            if (!selectize_parent.length){
                return_object.calculation();
            }

        });

        $("#page_content").on("click","#document_form .discount-type button,#document_edit_form .discount-type button",function (e) {
            return_object.calculation();
        });
    }

    return return_object;
};

Models.estimate_bonus_quantity = function (bonus_quantities,amount) {
    /// get all number in array of bonus minimum quantities
    amount = Number(amount);
    let minimum_list = [];
    for (let minimum_info of bonus_quantities){
        minimum_list.push(Number(minimum_info.minimum));
    }
    let sort_minimum_list = minimum_list.sort(function (a,b) {
        return b-a;
    });
    let estimate_number = 0;
    for (let current_number of sort_minimum_list){
        if (current_number <= amount){
            estimate_number = current_number;
            break;
        }
    }
    if (estimate_number){
        /// find out the estimate number info
        let info = Models.custom_filter(bonus_quantities,"minimum",estimate_number.toString());
        if (info !== undefined){
            return Number(info.bonus);
        }
    }
    return 0;
};

Models.fast_sale_mode = function(){
    let result = false;
    let faster_mode_elem = $("#faster_switch");
    if (faster_mode_elem.length && faster_mode_elem.prop("checked")){
        result = true;
    }
    return result;
};

Models.payment_selectize = function($http,$rootScope,options={}){
    let default_options = {
        onInitialize:function () {

        },
        onChange:function () {

        },
        onClickAutoTransaction:function(){

        },
        cash:true,
        branch_id:null,
        auto_transaction_mode:false,
        only_auto_transaction:false,
        reconciliation_required:false

    };

    Object.assign(default_options,options);

    if (Models.connection){
        $(".reconciliation-box").removeClass("hidden");
    }
    else{
        $(".reconciliation-box").addClass("hidden");
    }

    if (default_options.only_auto_transaction){
        Models.get_bank_cashes($http,$rootScope,function (bank_cashes) {
            if (!default_options.cash){
                bank_cashes = Models.filter_in_array(bank_cashes,{
                    bank_type:'cash'
                },true,true);

            }
            let api_based_banks = Models.filter_in_array(bank_cashes,{api_configuration_type:""},true,true);
            if (api_based_banks.length){
                let button_content = "<div>";
                api_based_banks.forEach(function (item) {
                    button_content += "<button class='auto-payment-transaction-button md-btn' type='button' data-api-type='"+item.api_configuration_type+"' data-bank-id='"+item.id+"'>"
                });

                button_content += "</div>";

                $(".auto-transaction-payment-methods").append(button_content);
                if (api_based_banks.length){
                    $(".auto-transaction-payment-methods-heading").removeClass("uk-hidden");
                }

                $("#page_content").on("click",".auto-payment-transaction-button",function (e) {
                    e.stopImmediatePropagation();
                    default_options.onClickAutoTransaction($(this).attr("data-api-type"),$(this).attr("data-bank-id"),e);

                });

            }

        },default_options.branch_id,true);
    }
    else{
        Models.custom_selectize(".payment-method-selectize",{
            onInitialize: function () {
                let instance = this;
                Models.get_bank_cashes($http,$rootScope,function (bank_cashes) {
                    if (!default_options.cash){
                        bank_cashes = Models.filter_in_array(bank_cashes,{
                            bank_type:'cash'
                        },true,true);

                    }
                    for (let bank of bank_cashes){
                        bank.label = bank.name;
                        bank.value = bank.id;
                        bank.account_number = bank.description;
                        if (bank.bank_type === "cash"){
                            bank.account_number = "";
                        }
                        instance.addOption(bank);
                    }

                    if (default_options.auto_transaction_mode){
                        let api_based_banks = Models.filter_in_array(bank_cashes,{api_configuration_type:""},true,true);
                        if (api_based_banks.length){
                            let button_content = '<div>';
                            api_based_banks.forEach(function (item,index) {
                                button_content += '<div class="uk-input-group uk-margin-bottom">' +
                                    '<span class="uk-input-group-addon">\n' +
                                    '        <input type="radio" name="pm" id="bank_id_'+item.id+'" value="auto" data-md-icheck required />\n' +
                                    '</span>\n' +
                                    '<label for="bank_id_'+item.id+'" class="inline-label">' +
                                    "<button class='auto-payment-transaction-button md-btn' type='button' data-api-type='"+item.api_configuration_type+"' data-bank-id='"+item.id+"'>" +
                                    '</label>' +
                                    '</div>';

                            });

                            button_content += "</div>";

                            if ($(".auto-transaction-payment-methods").length){
                                $(".auto-transaction-payment-methods").append(button_content);
                            }
                            else{
                                $(instance.$input).parent().append(button_content);
                            }

                            $(".auto-transaction-payment-methods").removeClass("uk-hidden");
                            //
                            // $("[data-uk-button-radio]").each(function() {
                            //     var element = $(this);
                            //     if (!element.data("buttonRadio")) {
                            //         $.UIkit.buttonRadio(element, $.UIkit.Utils.options(element.attr("data-uk-button-radio")));
                            //     }
                            // });


                            $("#page_content").on("click",".auto-payment-transaction-button",function (e) {
                                e.stopImmediatePropagation();
                                default_options.onClickAutoTransaction($(this).attr("data-api-type"),$(this).attr("data-bank-id"),e);

                            });

                        }

                    }

                    altair_uikit.reinitialize_grid_margin();
                    Models.init_requirement();
                    altair_md.checkbox_radio();
                    default_options.onInitialize(instance);
                })

            },
            onChange:function (value) {
                let payment_form = $(this.$input).closest(".payment-form");
                let bank_reconciliation_checkbox = payment_form.find("#bank_reconciliation");
                bank_reconciliation_checkbox.iCheck("uncheck");

                let bank_id_selectize = this;
                let options = Models.get_list_from_selectize(bank_id_selectize);
                let bank_id = bank_id_selectize.getValue();
                // get this bank info
                let bank_info = Models.custom_filter(options,"value",bank_id);
                let type_name = "";
                if (bank_info !== undefined){
                    type_name = bank_info.bank_type;
                }

                Models.payment_details_switch(type_name,default_options.reconciliation_required);
                default_options.onChange(value,this);

            },
            render: {
                option: function(data, escape) {
                    return  '<div class="option">' +
                        '' + escape(data.name) +
                        '<span class="uk-display-block account-number">' + escape(data.account_number) + '</span>' +
                        '</div>';
                },
                item: function(data, escape) {
                    return '<div class="item">' +
                        '' + escape(data.name) +
                        '<span class="uk-display-block account-number">' + escape(data.account_number) + '</span>' +
                        '</div>';
                }
            },
        });
    }

};


Models.payment_details_switch = function (type_name,reconciliation_required=false) {
    let reconciliation_box = $(".reconciliation-box");
    let reconciliation = $(".reconciliation");
    let bank_details = $(".bank-details");
    let payment_switch = {
        init:function (type_name) {
            let that = this;
            let bank_reconciliation_checkbox = $(".bank_reconciliation,#bank_reconciliation");

            this.all_off();

            if (type_name !== "cash" && type_name !== "" ){
                this.bank_details_on();
                if (reconciliation_required){
                    that.reconciliation_on();
                    bank_reconciliation_checkbox.iCheck("check");
                }
            }

            /// for bank reconciliation
            bank_reconciliation_checkbox.on("ifChecked",function () {
                that.reconciliation_on();
            });
            bank_reconciliation_checkbox.on("ifUnchecked",function () {
                that.reconciliation_off();
            });


        },
        all_off:function () {
            this.reconciliation_box_off();
            this.reconciliation_off();
        },
        reconciliation_box_off:function () {
            reconciliation_box.addClass("uk-hidden");
            Models.dropdown_size_adjustment();
        },
        reconciliation_off:function () {
            reconciliation.addClass("uk-hidden");
            Models.dropdown_size_adjustment();
        },
        bank_details_off:function () {
            bank_details.addClass("uk-hidden");
            Models.dropdown_size_adjustment();
        },

        bank_details_on:function () {
            this.all_off();
            reconciliation_box.removeClass("uk-hidden");
            bank_details.removeClass("uk-hidden");
            Models.dropdown_size_adjustment();
        },

        reconciliation_on:function () {
            reconciliation.removeClass("uk-hidden");
            altair_uikit.reinitialize_grid_margin();
            Models.dropdown_size_adjustment();
        },

    };
    payment_switch.init(type_name);

};

Models.transfer_bill_calculation = function ($scope,items=[],full_data=false) {
    let return_object = {};
    return_object.calculation = function () {
        let total_transport_cost = 0;
        let grand_total = 0;
        let net_payable_amount = 0;
        let round_amount = 0;
        let actual_total_price = 0;
        $(".service-item").each(function () {
            let service_item = $(this);
            let item_info = service_item.data();
            if (item_info.item_id !== "demo_item"){
                let line_total_calculation = Models.transfer_item_line_total_calculation(item_info,$scope,service_item);
                actual_total_price += line_total_calculation.line_total;
            }
        });

        // total transport cost
        let transport_cost_calculation = Models.transport_cost_calculation();
        total_transport_cost = transport_cost_calculation.total;

        // grand total
        grand_total = (actual_total_price + total_transport_cost);
        grand_total = Models.amount(grand_total);

        net_payable_amount = grand_total;
        /// action for round figure of net payable amount
        let round_info = Models.round(net_payable_amount);
        round_amount = round_info.round_amount;
        net_payable_amount = round_info.amount;
        let calculate_object = {
            grand_total:grand_total,
            actual_total_price:actual_total_price,
            total_transport_cost: total_transport_cost,
            net_payable_amount:net_payable_amount,
            round_amount:round_amount,
            due_day:0,
            note:"",
        };

        $(".grand_total span").html(Models.number_conversion(calculate_object.grand_total,"e2b"));
        $(".actual_price span").html(Models.number_conversion(calculate_object.actual_total_price,"e2b"));
        $(".total_transport_cost span").html(Models.number_conversion(calculate_object.total_transport_cost,"e2b"));
        $(".net_payable_amount span").html(Models.number_conversion(calculate_object.net_payable_amount,"e2b"));
        $(".round_amount span").html(Models.number_conversion(calculate_object.round_amount,"e2b"));

        Models.update_inputs();
        return calculate_object;
    };

    $("#page_content").on("keyup paste","#document_form input",function (e) {
        let selectize_parent = $(this).closest(".selectize-control");
        if (!selectize_parent.length){
            return_object.calculation();

        }

    });

    return return_object;
};


Models.receipt_calculation = function ($scope) {
    let return_object = {};
    return_object.calculation = function () {
        let net_payable_amount = 0;
        $(".service-item").each(function () {
            let service_item = $(this);
            let item_info = service_item.data();
            let data_item_id = item_info['item_id'];
            let amount = service_item.find("[name='amount[]']").val();
            amount = Models.number_conversion(amount,"b2e");
            net_payable_amount += amount;
        });
        let calculate_object = {
            net_payable_amount:net_payable_amount,
        };
        $(".net_payable_amount span").html(Models.number_conversion(calculate_object.net_payable_amount,"e2b"));
        Models.update_inputs();
        return calculate_object;
    };
    // return_object.calculation();
    $("#page_content").on("keyup paste","#document_form input",function (e) {
        let selectize_parent = $(this).closest(".selectize-control");
        if (!selectize_parent.length){
            return_object.calculation();
        }
    });

    return return_object;
};

Models.invoice_bill_special_items_calculation = function ($scope) {
    let actual_total_price = 0;
    let total_labor_cost = 0;
    let total_commission = 0;
    let total_vat = 0;
    let i = 0;
    $(".special-service-item").each(function () {
        let i_sl = i+1;
        let service_item = $(this);
        let special_item_info = service_item.data();
        let data_item_id = special_item_info['item_id'];
        if (data_item_id !== "demo_item"){
            let line_total_quantity = 0;
            let line_actual_total_price = 0;
            let line_total_vat = 0;
            let line_total_commission = 0;
            let line_total_labor_cost = 0;

            if (data_item_id !== undefined){
                let root_unit_selectize = service_item.find(".document-special-service-unit").get(0).selectize;

                let j = 0;
                service_item.find(".service-item-specification").each(function () {
                    let j_sl = j+1;
                    let specification_element = $(this);
                    let item_id = specification_element.attr("data-id");
                    if (item_id !== undefined){
                        let item_info = Models.filter_in_array(special_item_info.items,{item_id:item_id});
                        if(item_info){
                            let quantity = specification_element.find("[name='sp_item_quantity[]']").val();
                            quantity = Models.number_conversion(quantity,"b2e");
                            let flat_quantity = 0;
                            line_total_quantity += Models.amount(quantity);
                            let rate = item_info.selling_price;
                            if ($scope.doc_type === "bill"){
                                rate = item_info.purchase_price;
                            }
                            let offer_price = item_info.offer_price;
                            if (Number(offer_price)){
                                rate = offer_price;
                            }
                            /// item rate convert by unit
                            let units = item_info.units;
                            let unit_name = root_unit_selectize.getValue();
                            if (unit_name !== ""){
                                let input_unit = Models.filter_in_array(units,{unit_name:unit_name});
                                let item_name = item_info.name;
                                if (input_unit){
                                    rate = Models.item_unit_price(rate,item_info.default_unit_id,item_info,input_unit.id);
                                    flat_quantity = Models.amount(Models.item_unit_quantity(quantity,input_unit.id,item_info));
                                }
                                else{
                                    Models.notify("Input unit info not found of "+item_name);
                                }
                            }

                            // actual total price
                            let line_total = quantity*rate;
                            line_total = Models.amount(line_total);
                            line_actual_total_price += line_total;
                            let tooltip_title = "Price: "+ Models.number_conversion(rate);
                            tooltip_title += " x Quantity: " + Models.number_conversion(quantity);
                            tooltip_title += " = Total: " + Models.number_conversion(line_total);
                            specification_element.attr("title",tooltip_title);
                            // labor cost
                            let labor_cost_amount = item_info.sale_labor_cost_amount;
                            let labor_cost_type = item_info.sale_labor_cost_type;
                            if ($scope.doc_type === "bill"){
                                labor_cost_amount = item_info.purchase_labor_cost_amount;
                                labor_cost_type = item_info.purchase_labor_cost_type;
                            }
                            if (labor_cost_type === "percent"){
                                labor_cost_amount = (line_total*labor_cost_amount)/100;
                            }
                            else{
                                labor_cost_amount = flat_quantity * labor_cost_amount;
                            }
                            labor_cost_amount = Models.amount(labor_cost_amount);
                            line_total_labor_cost += labor_cost_amount;

                            // commission
                            let commission_amount = item_info.sale_commission_amount;
                            let commission_type = item_info.sale_commission_type;
                            if ($scope.doc_type === "bill"){
                                commission_amount = item_info.purchase_commission_amount;
                                commission_type = item_info.purchase_commission_type;
                            }
                            if (commission_type === "percent"){
                                commission_amount = (line_total*commission_amount)/100;
                            }
                            else{
                                commission_amount = flat_quantity * commission_amount;
                            }
                            commission_amount = Models.amount(commission_amount);
                            line_total_commission += commission_amount;

                            // vat
                            let vat_amount = item_info.vat_amount;
                            let vat_type = item_info.vat_type;
                            if (vat_type === "percent"){
                                vat_amount = (line_total*vat_amount)/100;
                            }
                            vat_amount = Models.amount(vat_amount);
                            line_total_vat += vat_amount;
                        }
                        else{
                            Models.notify(j_sl+" no. item specification empty of "+i_sl+" no. row");
                        }
                    }
                    else{
                        Models.notify(j_sl+" no. item_id undefined of "+i_sl+" no. row");
                    }
                    j++;

                });

            }
            actual_total_price += line_actual_total_price;
            total_labor_cost += line_total_labor_cost;
            total_commission += line_total_commission;
            total_vat += line_total_vat;
            service_item.find("[name='special_item_vat[]']").val(Models.number_conversion(line_total_vat,"e2b"));
            service_item.find("[name='special_item_total[]']").val(Models.number_conversion(line_actual_total_price,"e2b"));
            service_item.find("[name='special_item_commission[]']").val(Models.number_conversion(line_total_commission,"e2b"));
            service_item.find("[name='special_item_total_quantity[]']").val(Models.number_conversion(line_total_quantity,"e2b"));
            i++;
        }


    });

    let calculate_object = {
        actual_total_price:actual_total_price,
        total_labor_cost: total_labor_cost,
        total_commission: total_commission,
        total_vat:total_vat,

    };
    return calculate_object;
};
