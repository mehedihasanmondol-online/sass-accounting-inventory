Models.manufacture_template_item_line_total_calculation = function(item_info,service_item){
    let return_object = {
        line_total: 0,
        rate: 0,
        quantity: 0,
        name:"",
        item_id:"",
        unit_id:"",

    };

    let data_item_id = item_info['item_id'];
    if (data_item_id === ""){
        return return_object;
    }
    return_object.item_id = data_item_id;

    if (data_item_id !== undefined){
        let quantity,rate,unit_id;
        quantity = service_item.find(".quantity-field").val();
        quantity = Models.number_conversion(quantity,"b2e");

        unit_id = service_item.find(".document-service-unit").val();
        return_object.unit_id = unit_id;

        return_object.flat_quantity = Models.amount(Models.item_unit_quantity(quantity,unit_id,item_info));
        rate = service_item.find(".rate-field").val();
        rate = Models.number_conversion(rate,"b2e");

        return_object.quantity = quantity;
        return_object.rate = rate;


        // actual total price
        let line_total = quantity*rate;
        line_total = Models.amount(line_total);
        if (service_item){
            service_item.find(".total-field").val(Models.number_conversion(line_total,"e2b"));
        }
        return_object.line_total = line_total;

    }
    return return_object;
};
Models.manufacture_template_calculation = function ($scope=null) {
    let return_object = {};
    return_object.calculation = function () {
        let total_transport_cost = 0;
        let grand_total = 0;
        let net_payable_amount = 0;
        let round_amount = 0;
        let total_raw_material_price = 0;
        let total_pipeline_price = 0;
        let total_finish_goods_price = 0;
        let total_refurbished_price = 0;
        $(".service-item.raw-material").each(function () {
            let service_item = $(this);
            let item_info = service_item.data();
            if (item_info.item_id !== "demo_item" && item_info.units !== undefined){
                let line_total_calculation = Models.manufacture_template_item_line_total_calculation(item_info,service_item);
                total_raw_material_price += line_total_calculation.line_total;
            }
        });

        $(".service-item.finish-goods").each(function () {
            let service_item = $(this);
            let item_info = service_item.data();
            if (item_info.item_id !== "demo_item" && item_info.units !== undefined){
                let line_total_calculation = Models.manufacture_template_item_line_total_calculation(item_info,service_item);
                total_finish_goods_price += line_total_calculation.line_total;
            }
        });

        $(".service-item.pipeline").each(function () {
            let service_item = $(this);
            let item_info = service_item.data();
            if (item_info.item_id !== "demo_item" && item_info.units !== undefined){
                let line_total_calculation = Models.manufacture_template_item_line_total_calculation(item_info,service_item);
                total_pipeline_price += line_total_calculation.line_total;
            }
        });
        
        $(".service-item.refurbished").each(function () {
            let service_item = $(this);
            let item_info = service_item.data();
            if (item_info.item_id !== "demo_item" && item_info.units !== undefined){
                let line_total_calculation = Models.manufacture_template_item_line_total_calculation(item_info,service_item);
                total_refurbished_price += line_total_calculation.line_total;
            }
        });
        

        

        let transport_cost = Number($("[name='transport_cost']").val() || 0);
        let labor_cost = Number($("[name='labor_cost']").val() || 0);
        let other_cost = Number($("[name='other_cost']").val() || 0);
        let set_number = 1;

        $(".input-value-type").text("Raw material ");
        $(".output-value-type").text("Finish goods ");
        if ($scope){
            if ($scope.document_sub_type === 'pipeline_to_finish_goods'){
                total_raw_material_price = total_pipeline_price;
                $(".input-value-type").text("Pipeline ");
            }
            else if ($scope.document_sub_type === 'refurbished_to_finish_goods'){
                total_raw_material_price = total_refurbished_price;
                $(".input-value-type").text("Refurbished ");
            }


            if ($scope.document_sub_type === 'raw_to_pipeline'){
                total_finish_goods_price = total_pipeline_price;
                $(".output-value-type").text("Pipeline ");
            }

        }

        //// multiplication by set number
        total_raw_material_price *= set_number;
        total_pipeline_price *= set_number;
        total_finish_goods_price *= set_number;
        total_refurbished_price *= set_number;
        transport_cost *= set_number;
        labor_cost *= set_number;
        other_cost *= set_number;

        // grand total
        grand_total = total_raw_material_price + transport_cost + labor_cost + other_cost;
        grand_total = Models.amount(grand_total);

        net_payable_amount = grand_total;
        /// action for round figure of net payable amount
        let round_info = Models.round(net_payable_amount);
        round_amount = round_info.round_amount;
        net_payable_amount = round_info.amount;
        Models.update_inputs();

        $(".net_payable_amount span").html(Models.number_conversion(grand_total,"e2b"));

        $(".total-input span").html(Models.number_conversion(total_raw_material_price,"e2b"));
        $(".labor-cost span").html(Models.number_conversion(labor_cost,"e2b"));
        $(".transport-cost span").html(Models.number_conversion(transport_cost,"e2b"));
        $(".other-cost span").html(Models.number_conversion(other_cost,"e2b"));
        $(".total-cost span").html(Models.number_conversion(grand_total,"e2b"));
        $(".total-output span").html(Models.number_conversion(total_finish_goods_price,"e2b"));


        return {
            grand_total:grand_total,
            total_raw_material_price:total_raw_material_price,
            total_pipeline_price:total_pipeline_price,
            total_refurbished_price:total_refurbished_price,
            total_finish_goods_price:total_finish_goods_price,
            transport_cost: transport_cost,
            labor_cost: labor_cost,
            other_cost: other_cost,
            net_payable_amount:net_payable_amount,
            round_amount:round_amount,
        };

    };

    $("#page_content").on("keyup paste","#document_form input,#document_edit_form input",function (e) {
        let selectize_parent = $(this).closest(".selectize-control");
        if (!selectize_parent.length){
            return_object.calculation();
        }

    });

    $("#page_content").on("keyup paste","[name='set_number']",function (e) {
        e.stopImmediatePropagation();
        let set = $(this).val() || 1;
        $(".add-document [name='quantity[]']").each(function () {
            if ($(this).attr("data-original-value") !== undefined){
                $(this).val( $(this).attr("data-original-value") * set);
            }
        });

        if ($("[name='labor_cost']").attr("data-original-value") !== undefined){
            $("[name='labor_cost']").val( $("[name='labor_cost']").attr("data-original-value") * set);
        }
        if ($("[name='transport_cost']").attr("data-original-value") !== undefined){
            $("[name='transport_cost']").val( $("[name='transport_cost']").attr("data-original-value") * set);
        }
        if ($("[name='other_cost']").attr("data-original-value") !== undefined){
            $("[name='other_cost']").val( $("[name='other_cost']").attr("data-original-value") * set);
        }
        return_object.calculation();

        Models.update_inputs();

    });



    return return_object;
};

