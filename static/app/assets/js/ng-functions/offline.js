Models.offline_request_handler = function(form_data,call_back,$scope=null){
    let request_name = form_data.get("request_name");
    let return_object = {
        status:1,
        messages:[],
        errors:[],
    };

    if (request_name){
        let split_request_name = request_name.split("(");
        let just_name_of_request = split_request_name[0];
        if (just_name_of_request !== undefined){
            let parameters_part  = split_request_name[1].split(")")[0];
            let parameters = parameters_part.split(",");

            let limit = 0;
            let skip = 0;
            let count = false;
            if(just_name_of_request === "basic_info"){
                connection.select({
                    from:"basic_requirements",
                    where:{
                        type:"basic_info"
                    }
                }).then(function (result) {
                    if (result.length){
                        let basic_info = result[0].data;
                        let logged_user_id = Cookies.get("logged_user_id");
                        if (logged_user_id === undefined){
                            let keys = Object.keys(basic_info);
                            let not_need = ["logged_user_id","logged_user","logged_branch","logged_branch_id","last_activate_branch"];
                            let new_basic_info = {};
                            for(let key of keys){
                                let index = not_need.indexOf(key);
                                if (index === -1){
                                    new_basic_info[key] = basic_info[key];
                                }
                            }
                            basic_info = new_basic_info;
                        }

                        return_object.basic_info = basic_info;
                        return_object.status = 1;
                        call_back(return_object);
                    }
                    else{
                        return_object.errors.push("Basic info not found");
                        call_back(return_object);
                    }

                }).catch(function (error) {
                    return_object.errors.push(error.message);
                    call_back(return_object);
                });
            }
            else{
                console.log(just_name_of_request);
                return_object.messages.push("This request only allow for online mode.");
                call_back(return_object);
            }

        }
    }
    else{
        return_object.errors.push("Request name undefined");
        call_back(return_object);
    }

};
Models.offline_payment = function(connection,form_data,$scope,call_back){
    let return_object = {
        status:0,
        messages:[],
        errors:[],
    };
    let document_row_id  = Number(form_data.get("document_row_id"));
    let amount = Number(form_data.get("amount"));
    let bank_id = form_data.get("bank_id");
    let bank_type = form_data.get("bank_type");
    let payment_mode = form_data.get("payment_mode");
    let check_date = form_data.get("check_date");
    let transaction_number = form_data.get("transaction_number");
    let note = form_data.get("note");
    let to_bank_id = form_data.get("to_bank_id");

    connection.select({
        from:"documents",
        where:{
            id:document_row_id,
        }
    }).then(function (result) {
        if (result.length){
            let document_id = result[0].document_id;
            Models.offline_get_document(connection,document_id,function (document_info) {
                if (document_info.id !== undefined){
                    let total_paid_amount = document_info.total_paid_amount;
                    let total_return_amount = document_info.total_return_amount;
                    let net_payable_amount = document_info.net_payable_amount;
                    total_paid_amount += total_return_amount;
                    let payment_amount = net_payable_amount - total_paid_amount;
                    let receiver_id = document_info.receiver_id;
                    // auto payment confirmation balance of user
                    function balance_confirmation(call_back) {
                        if (payment_mode === "self"){
                            connection.select({
                                from:"customer_vendors",
                                where:{
                                    user_id:receiver_id
                                }
                            }).then(function (result) {
                                if (result.length){
                                    let balance = result[0].balance;
                                    if (balance >= amount){
                                        call_back(1,"");
                                    }
                                    else{
                                        call_back(0,"Insufficient balance and not more than "+balance);
                                    }
                                }
                                else{
                                    call_back(0,"User not found");
                                }
                            }).catch(function (error) {
                                call_back(0,error.message);
                            });
                        }
                        else{
                            call_back(1,"");
                        }

                    }
                    balance_confirmation(function (status,message) {
                        if(status){
                            if(amount > payment_amount){
                                return_object.messages.push("Amount not more than "+payment_amount);
                                call_back(return_object);
                            }
                            else if(amount <= 0){
                                return_object.messages.push("Amount not less than 0");
                                call_back(return_object);
                            }
                            else{
                                /// get last payment request id
                                connection.select({
                                    from:"payment_requests",
                                    order:{
                                        by:"id",
                                        type:"desc"
                                    }
                                }).then(function (result) {
                                    let time = moment().format("YYYY-MM-DD hh:mm:ss");
                                    let date = moment().format("YYYY-MM-DD");
                                    let last_payment_request_id = 0;
                                    if (result.length){
                                        last_payment_request_id = result[0].id;
                                    }
                                    let $rootScope = $scope.rootScope;
                                    let logged_user_id = Models.logged_user_id($rootScope);
                                    let payment_request_row = {
                                        id:last_payment_request_id + 1,
                                        user_id:logged_user_id,
                                        document_row_id:document_row_id,
                                        bank_id:bank_id,
                                        amount:amount,
                                        check_date:check_date,
                                        transaction_number:transaction_number,
                                        note:note,
                                        active:1,
                                        time:time,
                                        payment_mode:payment_mode,
                                        to_bank_id:to_bank_id,
                                        reconciliation_payment:0,
                                        new_added:1,
                                        edited:0,
                                        deleted:0,
                                    };
                                    /// make a payment document
                                    Models.user_device_and_row_id($rootScope,function (user_info) {
                                        let device = user_info.device;
                                        let user_row_id = user_info.logged_user_row_id;
                                        /// get a new document id for payment
                                        Models.document_id_maker($rootScope,"invoice","cash_memo",user_row_id,device,function (document_id) {
                                            // get document member id for payment
                                            Models.document_member_id_maker($rootScope,"invoice","cash_memo",user_row_id,device,function (document_member_id) {
                                                /// get last document id
                                                connection.select({
                                                    from:"documents",
                                                    order:{
                                                        by:"id",
                                                        type:"desc"
                                                    }
                                                }).then(function (result) {
                                                    let last_document_id = 0;
                                                    if (result.length){
                                                        last_document_id = result[0].id;
                                                    }
                                                    let document_row = {
                                                        id:last_document_id + 1,
                                                        branch_id:Models.logged_branch_id($rootScope),
                                                        document_id:document_id,
                                                        member_id:document_member_id,
                                                        type:"invoice",
                                                        type_option:"cash_memo",
                                                        time:time,
                                                        active: 1,
                                                        authorization_status: 0,
                                                        payment_status:"unpaid",
                                                        new_added: 1,
                                                        edited: 0,
                                                        deleted: 0,
                                                    };

                                                    /// get last payment id
                                                    connection.select({
                                                        from:"payments",
                                                        order:{
                                                            by:"id",
                                                            type:"desc"
                                                        }
                                                    }).then(function (result) {
                                                        let last_payment_id = 0;
                                                        if (result.length){
                                                            last_payment_id = result[0].id;
                                                        }
                                                        let payment_row = {
                                                            id:last_payment_id + 1,
                                                            user_id:logged_user_id,
                                                            document_row_id:last_document_id + 1,
                                                            request_row_id: last_payment_request_id + 1,
                                                            active: 1,
                                                            time:time,
                                                            new_added: 1,
                                                            edited: 0,
                                                            deleted: 0,
                                                        };


                                                        /// insert all data

                                                        //insert payment request row
                                                        connection.insert({
                                                            into:"payment_requests",
                                                            values:[payment_request_row]
                                                        }).then(function (inserted_rows) {
                                                            if (inserted_rows){
                                                                connection.insert({
                                                                    into:"documents",
                                                                    values:[document_row]
                                                                }).then(function (inserted_rows) {
                                                                    if (inserted_rows){
                                                                        connection.insert({
                                                                            into:"payments",
                                                                            values:[payment_row]
                                                                        }).then(function (inserted_rows) {
                                                                            if (inserted_rows){
                                                                                // adjust invoice information
                                                                                connection.select({
                                                                                    from:"payment_requests",
                                                                                    where:{
                                                                                        document_row_id:document_row_id
                                                                                    }
                                                                                }).then(function (result) {
                                                                                    let payment_modes = [];
                                                                                    for(let item of result){
                                                                                        payment_modes.push(Models.readable_text(item.payment_mode));
                                                                                    }
                                                                                    payment_modes = Models.unique_array(payment_modes);
                                                                                    payment_modes = payment_modes.join(", ");

                                                                                    // update total paid amount of invoice and update payment modes
                                                                                    connection.update({
                                                                                        in:"invoice_bills",
                                                                                        set:{
                                                                                            total_paid_amount:{
                                                                                                "+":amount
                                                                                            },
                                                                                            payment_modes:payment_modes
                                                                                        },
                                                                                        where:{
                                                                                            document_row_id:document_row_id
                                                                                        }
                                                                                    }).then(function (update_rows) {
                                                                                        if(update_rows){
                                                                                            /// assign payment status
                                                                                            connection.select({
                                                                                                from:"invoice_bills",
                                                                                                where:{
                                                                                                    document_row_id:document_row_id
                                                                                                }
                                                                                            }).then(function (result) {
                                                                                                if (result.length){
                                                                                                    let simple_document_info = result[0];
                                                                                                    let total_paid_amount = simple_document_info.total_paid_amount;
                                                                                                    let net_payable_amount = simple_document_info.net_payable_amount;
                                                                                                    let total_return_amount = simple_document_info.total_return_amount;
                                                                                                    total_paid_amount += total_return_amount;
                                                                                                    let payment_status = "unpaid";
                                                                                                    if (total_paid_amount < net_payable_amount && total_paid_amount != 0){
                                                                                                        payment_status = "partial_paid";
                                                                                                    }
                                                                                                    else if(total_paid_amount >= net_payable_amount){
                                                                                                        payment_status = "paid";
                                                                                                    }
                                                                                                    else if (total_paid_amount == 0){
                                                                                                        payment_status = "unpaid";
                                                                                                    }

                                                                                                    connection.update({
                                                                                                        in:"documents",
                                                                                                        where:{
                                                                                                            id:document_row_id
                                                                                                        },
                                                                                                        set:{
                                                                                                            payment_status:payment_status
                                                                                                        }
                                                                                                    }).then(function (updated_rows) {
                                                                                                        if (updated_rows){
                                                                                                            /// adjust user balance
                                                                                                            return_object.payment_status = payment_status;
                                                                                                            if (payment_mode === "auto_payment"){
                                                                                                                let receiver_id = simple_document_info.receiver_id;
                                                                                                                connection.update({
                                                                                                                    in:"customer_vendors",
                                                                                                                    set:{
                                                                                                                        balance:{
                                                                                                                            "-":amount
                                                                                                                        }
                                                                                                                    },
                                                                                                                    where:{
                                                                                                                        user_id:receiver_id
                                                                                                                    }
                                                                                                                }).then(function (updated_rows) {
                                                                                                                    if (updated_rows){
                                                                                                                        return_object.status = 1;
                                                                                                                        return_object.messages.push("Payment done");
                                                                                                                        call_back(return_object);
                                                                                                                    }
                                                                                                                    else{
                                                                                                                        return_object.error.push("User balance not updated");
                                                                                                                        call_back(return_object);
                                                                                                                    }
                                                                                                                }).catch(function (error) {
                                                                                                                    return_object.errors.push(error.message);
                                                                                                                    call_back(return_object);
                                                                                                                });
                                                                                                            }
                                                                                                            else{
                                                                                                                return_object.status = 1;
                                                                                                                return_object.messages.push("Payment done");
                                                                                                                call_back(return_object);
                                                                                                            }
                                                                                                        }
                                                                                                        else{
                                                                                                            return_object.error.push("Payment status not changed");
                                                                                                            call_back(return_object);
                                                                                                        }
                                                                                                    }).catch(function (error) {
                                                                                                        return_object.errors.push(error.message);
                                                                                                        call_back(return_object);
                                                                                                    })
                                                                                                }
                                                                                                else{
                                                                                                    return_object.error.push("DocumentType info not found");
                                                                                                    call_back(return_object);
                                                                                                }
                                                                                            }).catch(function (error) {
                                                                                                return_object.errors.push(error.message);
                                                                                                call_back(return_object);
                                                                                            });
                                                                                        }
                                                                                        else{
                                                                                            return_object.error.push("DocumentType info not updates");
                                                                                            call_back(return_object);
                                                                                        }
                                                                                    }).catch(function (error) {
                                                                                        return_object.errors.push(error.message);
                                                                                        call_back(return_object);
                                                                                    })


                                                                                }).catch(function (error) {
                                                                                    return_object.errors.push(error.message);
                                                                                    call_back(return_object);
                                                                                });



                                                                            }
                                                                            else{
                                                                                return_object.error.push("Payments data not insert");
                                                                                call_back(return_object);
                                                                            }
                                                                        }).catch(function (error) {
                                                                            return_object.errors.push(error.message);
                                                                            call_back(return_object);
                                                                        });
                                                                    }
                                                                    else{
                                                                        return_object.error.push("DocumentType data not insert");
                                                                        call_back(return_object);
                                                                    }
                                                                }).catch(function (error) {
                                                                    return_object.errors.push(error.message);
                                                                    call_back(return_object);
                                                                });
                                                            }
                                                            else{
                                                                return_object.error.push("Payment request data not insert");
                                                                call_back(return_object);
                                                            }
                                                        }).catch(function (error) {
                                                            return_object.errors.push(error.message);
                                                            call_back(return_object);
                                                        });

                                                    }).catch(function (error) {
                                                        return_object.errors.push(error.message);
                                                        call_back(return_object);
                                                    });

                                                }).catch(function (error) {
                                                    return_object.errors.push(error.message);
                                                    call_back(return_object);
                                                });


                                            });
                                        });
                                    });


                                }).catch(function (error) {
                                    return_object.errors.push(error.message);
                                    call_back(return_object);
                                });

                            }
                        }
                        else{
                            return_object.messages.push(message);
                            call_back(return_object);
                        }
                    });


                }
                else{
                    return_object.errors.push("DocumentType info not found");
                    call_back(return_object);
                }
            });
        }
        else{
            return_object.errors.push("DocumentType row not found");
            call_back(return_object);
        }
    }).catch(function (error) {
        return_object.errors.push(error.message);
        call_back(return_object);
    });
};

Models.offline_add_invoice_bill = function(connection,$scope,call_back,pos=false,just_calculation=false){
    let $rootScope = $scope.rootScope;
    let return_object = {
        status:0,
        messages:[],
        errors:[],
    };

    /// stock check
    let items = [];
    if (pos){
        items = $scope.cart;
    }
    let calculation_data = Models.invoice_bill_calculation($scope,pos,items,true);
    let invoice_info = calculation_data.calculation();
    if (just_calculation){
        call_back(invoice_info);
        return true;
    }


    let item_ids = [];
    for (let item of invoice_info.items_for_offline){
        item_ids.push(item.item_id);
    }

    let join_logic_1 = {
        table1:{
            table:"items",
            column:"item_id",
            where:{
                item_id:{
                    in:item_ids
                }
            }
        },
        join:'inner',
        table2:{
            table:'branch_items',
            column:'item_id'
        },

    };

    let query = {
        from:join_logic_1,
    };

    connection.select(query).then(function (result) {

        // last updates of branch items stock
        connection.select({
            from:"item_units",
            where:{
                item_id:{
                    in:item_ids
                }
            }
        }).then(function (units) {
            let items = [];
            for (let item of result){
                let new_item = item.branch_items;
                let item_info = item.items;
                new_item.image = "static/app/assets/img/default/item.png";
                new_item.notification_switch = item_info.notification_switch;
                new_item.notification_amount = item_info.notification_amount;
                new_item.name = item_info.name;
                let item_id = new_item.item_id;
                let filter_units = Models.filter_in_array(units,{item_id:item_id},true);
                new_item.units = filter_units;
                let default_unit = Models.filter_in_array(filter_units,{id:item_info.default_unit_id});
                if (default_unit){
                    new_item.unit_name = default_unit.unit_name;
                }
                items.push(new_item);
            }
            let i = 1;
            for(let line_item of invoice_info.items_for_offline){
                let sl = i;
                let item_id = line_item.item_id;
                let filter = Models.filter_in_array(items,{item_id:item_id});
                if (filter){
                    let stock = filter.stock;
                    if (stock < line_item.flat_quantity){
                        return_object.messages.push("Stock out and not more than "+stock+ " "+filter.unit_name);
                    }
                }
                else{
                    return_object.errors.push(i + " Item not found in offline");
                }
                i++;
            }
            if (return_object.messages.length || return_object.errors.length){
                call_back(return_object);
            }
            else{
                Models.user_device_and_row_id($rootScope,function (user_info) {
                    /// last invoice bill id
                    connection.select({
                        from:"invoice_bills",
                        limit: 1,
                        order:{
                            by: "id",
                            type:"desc"
                        }
                    }).then(function (result) {
                        let last_invoice_bill_id = 0;
                        if (result.length){
                            last_invoice_bill_id = result[0].id;
                        }
                        // last invoice bill items
                        connection.select({
                            from:"invoice_bill_items",
                            limit: 1,
                            order:{
                                by: "id",
                                type:"desc"
                            }
                        }).then(function (result) {
                            let last_invoice_bill_item_id = 0;
                            if (result.length){
                                last_invoice_bill_item_id = result[0].id;
                            }
                            /// last document id in documents collection
                            connection.select({
                                from:"documents",
                                limit: 1,
                                order:{
                                    by: "id",
                                    type:"desc"
                                }
                            }).then(function (result) {
                                let last_document_id = 0;
                                if (result.length){
                                    last_document_id = result[0].id;
                                }
                                /// last invoice creator
                                connection.select({
                                    from:"invoice_creators",
                                    limit: 1,
                                    order:{
                                        by: "id",
                                        type:"desc"
                                    }
                                }).then(function (result) {
                                    let last_invoice_creator_id = 0;
                                    if (result.length) {
                                        last_invoice_creator_id = result[0].id;
                                    }

                                    function invoice_creator_entry(last_invoice_creator_id,call_back) {

                                        /// creator existence check
                                        connection.select({
                                            from:"invoice_creators",
                                            where:{
                                                user_id:user_info.logged_user_id
                                            }
                                        }).then(function (result) {
                                            if (!result.length){
                                                /// creator info
                                                connection.select({
                                                    from:"controllers",
                                                    where:{
                                                        user_id:user_info.logged_user_id
                                                    }
                                                }).then(function (result) {
                                                    if (result.length){
                                                        let invoice_creator_row = result[0];
                                                        invoice_creator_row.id = last_invoice_creator_id + 1;
                                                        /// insert document row into database
                                                        connection.insert({
                                                            into:"invoice_creators",
                                                            values:[invoice_creator_row]
                                                        }).then(function (inserted_rows) {
                                                            if (inserted_rows){
                                                                call_back(1);
                                                            }
                                                            else{
                                                                call_back(0,"Invoice creator data not save");
                                                            }
                                                        }).catch(function (error) {
                                                            call_back(0,error.message);
                                                        });
                                                    }
                                                    else{
                                                        call_back(0,"Controller info not found");
                                                    }
                                                })

                                            }
                                            else{
                                                call_back(1);
                                            }
                                        }).catch(function (error) {
                                            call_back(0,error.message);
                                        });
                                    }

                                    /// check receiver for pos
                                    function receiver_id(call_back) {
                                        if (pos){
                                            if(!invoice_info.receiver_id){
                                                /// find no name user
                                                connection.select({
                                                    from:"customer_vendors",
                                                    where:{
                                                        name:"Noname"
                                                    }
                                                }).then(function (result) {
                                                    if (result.length){
                                                        call_back(result[0].user_id);
                                                    }
                                                    else{
                                                        call_back(0);
                                                        Models.notify("Noname user not found");
                                                    }
                                                }).catch(function (error) {
                                                    Models.notify(error.message);
                                                    call_back(0);
                                                })
                                            }
                                            else{
                                                call_back(invoice_info.receiver_id);
                                            }
                                        }
                                        else{
                                            if(!invoice_info.receiver_id){
                                                call_back(0);
                                            }
                                            else{
                                                call_back(invoice_info.receiver_id);
                                            }
                                        }
                                        return true;
                                    }
                                    receiver_id(function (receiver_id) {
                                        if (receiver_id){
                                            let user_row_id = user_info.logged_user_row_id;
                                            let device = user_info.device;
                                            let user_id = user_info.logged_user_id;
                                            // make document id
                                            Models.document_id_maker($rootScope,"invoice","cash_sale",user_row_id,device,function (document_id) {
                                                // make document member id
                                                Models.document_member_id_maker($rootScope,"invoice","cash_sale",user_row_id,device,function (document_member_id) {
                                                    let time = moment().format("YYYY-MM-DD hh:mm:ss");
                                                    let date = moment().format("YYYY-MM-DD");
                                                    let due_date = moment().add(invoice_info.due_day,"days").format("YYYY-MM-DD");
                                                    let logged_branch_id = Models.logged_branch_id($rootScope);
                                                    let document_row = {
                                                        document_id:document_id,
                                                        member_id:document_member_id,
                                                        branch_id:logged_branch_id,
                                                        type:"invoice",
                                                        type_option:"cash_sale",
                                                        time:time,
                                                        active: 1,
                                                        authorization_status: 0,
                                                        payment_status:"unpaid",
                                                        id:last_document_id + 1,
                                                        new_added: 1
                                                    };

                                                    let invoice_bill_row = {
                                                        id:last_invoice_bill_id + 1,
                                                        document_row_id:last_document_id + 1,
                                                        receiver_id:receiver_id,
                                                        grand_total:invoice_info.grand_total,
                                                        actual_total_price:invoice_info.actual_total_price,
                                                        total_vat:invoice_info.total_vat,
                                                        total_labor_cost:invoice_info.total_labor_cost,
                                                        total_transport_cost:invoice_info.total_transport_cost,
                                                        total_commission:invoice_info.total_commission,
                                                        net_payable_amount:invoice_info.net_payable_amount,
                                                        issue_date:date,
                                                        due_day:invoice_info.due_day.toString(),
                                                        due_date:due_date,
                                                        note:invoice_info.note,
                                                        discount:invoice_info.discount_amount,
                                                        discount_type:invoice_info.discount_type,
                                                        flat_discount:invoice_info.discount,
                                                        active:1,
                                                        time:time,
                                                        total_paid_amount:0,
                                                        creator_id:user_id,
                                                        total_return_amount:0,
                                                        distribution_status:0,
                                                        payment_modes:"",
                                                        bank_reconciliation:0,
                                                        bank_reconciliation_type:"",
                                                        notify_date:moment().add(7,"days").format("YYYY-MM-DD"),
                                                        item_discounts:JSON.stringify(invoice_info.item_wise_discounts),
                                                        new_added: 1
                                                    };
                                                    let invoice_bill_items = [];
                                                    let stock_updates = [];
                                                    for(let item of invoice_info.items_for_offline){
                                                        invoice_bill_items.push({
                                                            id:last_invoice_bill_item_id + 1,
                                                            document_row_id: last_document_id + 1,
                                                            item_id:item.item_id,
                                                            unit_id:Number(item.unit_id),
                                                            quantity:item.quantity,
                                                            flat_quantity:item.flat_quantity,
                                                            rate:item.rate,
                                                            line_total:item.line_total,
                                                            labor_cost:item.labor_cost,
                                                            labor_cost_amount:Number(item.labor_cost_amount),
                                                            labor_cost_type:item.labor_cost_type,
                                                            commission:item.commission,
                                                            active:1,
                                                            time:time,
                                                            commission_amount:item.commission_amount,
                                                            commission_type:item.commission_type,
                                                            vat:item.vat,
                                                            vat_amount:Number(item.vat_amount),
                                                            vat_type:item.vat_type,
                                                            grand_line_total:item.grand_line_total,
                                                            rate_per_unit:item.rate_per_unit,
                                                            distribution_amount:0,
                                                            return_quantity:0,
                                                            new_added: 1,
                                                            tax_account_id: item.tax_account_id.toString(),
                                                        });

                                                        stock_updates.push({
                                                            item_id:item.item_id,
                                                            update_amount:item.flat_quantity
                                                        });
                                                    }


                                                    /// insert document row into database
                                                    connection.insert({
                                                        into:"documents",
                                                        values:[document_row]
                                                    }).then(function (inserted_rows) {
                                                        if (inserted_rows){

                                                            // insert invoice bill row into datbase
                                                            connection.insert({
                                                                into:"invoice_bills",
                                                                values:[invoice_bill_row]
                                                            }).then(function (inserted_rows) {
                                                                if (inserted_rows){
                                                                    /// insert invoice bill items into database
                                                                    connection.insert({
                                                                        into:"invoice_bill_items",
                                                                        values:invoice_bill_items
                                                                    }).then(function (inserted_rows) {
                                                                        if (inserted_rows){
                                                                            invoice_creator_entry(last_invoice_creator_id,function (creator_entry_status,error_message) {
                                                                                if (creator_entry_status){
                                                                                    /// update stocks
                                                                                    let fns = {};
                                                                                    fns.multiple_insert = function(stock_updates,call_back){
                                                                                        let update_data = stock_updates[0];

                                                                                        connection.update({
                                                                                            in:"branch_items",
                                                                                            set:{
                                                                                                stock:{
                                                                                                    "-":Number(update_data.update_amount)
                                                                                                }
                                                                                            },
                                                                                            where:{
                                                                                                item_id:update_data.item_id
                                                                                            }
                                                                                        }).then(function () {
                                                                                            stock_updates.shift();
                                                                                            if (stock_updates.length){
                                                                                                fns.multiple_insert(stock_updates,function () {
                                                                                                    call_back(1);
                                                                                                });
                                                                                            }
                                                                                            else{
                                                                                                call_back(1);
                                                                                            }

                                                                                        }).catch(function (error) {
                                                                                            Models.notify(error.message);
                                                                                            call_back(0,error.message);
                                                                                        });
                                                                                    };

                                                                                    fns.multiple_insert(stock_updates,function (status) {
                                                                                        if (status){
                                                                                            function offline_get_simple_document(call_back){
                                                                                                let table_1_query = {
                                                                                                    table:'documents',
                                                                                                    column:'id',
                                                                                                    where:{
                                                                                                        document_id:document_id
                                                                                                    }
                                                                                                };
                                                                                                let join_login_1 = {
                                                                                                    table1:table_1_query,
                                                                                                    join:'inner',
                                                                                                    table2:{
                                                                                                        table:'invoice_bills',
                                                                                                        column:'document_row_id'
                                                                                                    },
                                                                                                    nextJoin: {
                                                                                                        table: "invoice_bills",
                                                                                                        column: "receiver_id"
                                                                                                    }
                                                                                                };
                                                                                                let join_logic_2 = {
                                                                                                    table1: join_login_1,
                                                                                                    join: 'left',
                                                                                                    table2: {
                                                                                                        table: "customer_vendors",
                                                                                                        column: "user_id"
                                                                                                    }
                                                                                                };
                                                                                                let query = {
                                                                                                    from:join_logic_2,
                                                                                                };
                                                                                                let return_object = {
                                                                                                    status: 1,
                                                                                                    messages:[],
                                                                                                    errors:[]
                                                                                                };
                                                                                                connection.select(query).then(function (result) {

                                                                                                    let results = [];
                                                                                                    for (let document of result){
                                                                                                        let new_result = document.documents;
                                                                                                        let customer_vendor = document.customer_vendors;
                                                                                                        let invoice_bill = document.invoice_bills;
                                                                                                        new_result.authorized = new_result.authorization_status;
                                                                                                        new_result.doc_time = moment(new_result.time,"YYYY-MM-DD hh:mm:ss").format("DD MMMM");
                                                                                                        new_result.receiver_name = customer_vendor.name;
                                                                                                        new_result.distribution_status = invoice_bill.distribution_status;
                                                                                                        new_result.receiver_image = "static/app/assets/img/default/profile.png";

                                                                                                        results.push(new_result)
                                                                                                    }
                                                                                                    return_object.data = results[0];
                                                                                                    return_object.net_payable_amount = invoice_info.net_payable_amount;
                                                                                                    return_object.last_updates = {
                                                                                                        note:invoice_info.note
                                                                                                    };
                                                                                                    return_object.user_wise_data = [];
                                                                                                    return_object.receiver_id = receiver_id;

                                                                                                    let item_ids = [];
                                                                                                    for (let item of stock_updates){
                                                                                                        item_ids.push(item.item_id);
                                                                                                    }

                                                                                                    let join_logic_1 = {
                                                                                                        table1:{
                                                                                                            table:"items",
                                                                                                            column:"item_id",
                                                                                                            where:{
                                                                                                                item_id:{
                                                                                                                    in:item_ids
                                                                                                                }
                                                                                                            }
                                                                                                        },
                                                                                                        join:'inner',
                                                                                                        table2:{
                                                                                                            table:'branch_items',
                                                                                                            column:'item_id'
                                                                                                        },

                                                                                                    };

                                                                                                    let query = {
                                                                                                        from:join_logic_1,
                                                                                                    };

                                                                                                    connection.select(query).then(function (result) {

                                                                                                        // last updates of branch items stock
                                                                                                        connection.select({
                                                                                                            from:"item_units",
                                                                                                            where:{
                                                                                                                item_id:{
                                                                                                                    in:item_ids
                                                                                                                }
                                                                                                            }
                                                                                                        }).then(function (units) {
                                                                                                            let items = [];
                                                                                                            for (let item of result){
                                                                                                                let new_item = item.branch_items;
                                                                                                                let item_info = item.items;
                                                                                                                new_item.image = "static/app/assets/img/default/item.png";
                                                                                                                new_item.notification_switch = item_info.notification_switch;
                                                                                                                new_item.notification_amount = item_info.notification_amount;
                                                                                                                new_item.name = item_info.name;
                                                                                                                let item_id = new_item.item_id;
                                                                                                                let filter_units = Models.filter_in_array(units,{item_id:item_id},true);
                                                                                                                new_item.units = filter_units;
                                                                                                                let default_unit = Models.filter_in_array(filter_units,{id:item_info.default_unit_id});
                                                                                                                if (default_unit){
                                                                                                                    new_item.unit_name = default_unit.unit_name;
                                                                                                                }
                                                                                                                items.push(new_item);
                                                                                                            }
                                                                                                            return_object.stock_updates = items;
                                                                                                            call_back(return_object);
                                                                                                        }).catch(function (error) {
                                                                                                            return_object.errors.push(error.message);
                                                                                                            call_back(return_object);
                                                                                                        });

                                                                                                    }).catch(function (error) {
                                                                                                        return_object.errors.push(error.message);
                                                                                                        call_back(return_object);
                                                                                                    });
                                                                                                }).catch(function (error) {
                                                                                                    return_object.errors.push(error.message);
                                                                                                    call_back(return_object);
                                                                                                });
                                                                                            };

                                                                                            if (!pos){
                                                                                                /// if user have advance balance then a auto payment true
                                                                                                connection.select({
                                                                                                    from:"customer_vendors",
                                                                                                    where:{
                                                                                                        user_id:receiver_id,
                                                                                                    }
                                                                                                }).then(function (result) {
                                                                                                    if (result.length){
                                                                                                        let user_info = result[0];
                                                                                                        let auto_payment_amount = 0;
                                                                                                        if (user_info.balance > 0){
                                                                                                            if (user_info.balance >= invoice_info.net_payable_amount){
                                                                                                                auto_payment_amount = invoice_info.net_payable_amount;
                                                                                                            }
                                                                                                            else{
                                                                                                                auto_payment_amount = user_info.balance;
                                                                                                            }

                                                                                                            function self_bank_cash(call_back){
                                                                                                                connection.select({
                                                                                                                    from:"bank_cashes",
                                                                                                                    where:{
                                                                                                                        type:"self"
                                                                                                                    }
                                                                                                                }).then(function (results) {
                                                                                                                    if (results.length){
                                                                                                                        call_back(results[0]);
                                                                                                                    }
                                                                                                                    else{
                                                                                                                        call_back(0,"Self bank cash not found");
                                                                                                                    }
                                                                                                                }).catch(function (error) {
                                                                                                                    call_back(0,error.message);
                                                                                                                });
                                                                                                            }
                                                                                                            self_bank_cash(function (bank_info,error_message) {
                                                                                                                if (bank_info){
                                                                                                                    let form_data = Models.form_data_maker("",{
                                                                                                                        document_row_id:invoice_bill_row.document_row_id,
                                                                                                                        amount:auto_payment_amount,
                                                                                                                        bank_id:bank_info.bank_id,
                                                                                                                        bank_type:"self",
                                                                                                                        payment_mode:"self",
                                                                                                                        check_date:"",
                                                                                                                        transaction_number:"",
                                                                                                                        note:"Self payment",
                                                                                                                        to_bank_id:"",
                                                                                                                    });

                                                                                                                    Models.offline_payment(connection,form_data,$scope,function (payment_return_object) {
                                                                                                                        return_object.messages.concat(payment_return_object.messages);
                                                                                                                        return_object.errors.concat(payment_return_object.errors);
                                                                                                                        offline_get_simple_document(function (return_object) {
                                                                                                                            call_back(return_object);
                                                                                                                        })
                                                                                                                    });
                                                                                                                }
                                                                                                                else{
                                                                                                                    return_object.errors.push(error_message);
                                                                                                                    call_back(return_object);
                                                                                                                }
                                                                                                            })


                                                                                                        }
                                                                                                        else{
                                                                                                            offline_get_simple_document(function (return_object) {
                                                                                                                call_back(return_object);
                                                                                                            })
                                                                                                        }
                                                                                                    }
                                                                                                    else{
                                                                                                        return_object.errors.push("Receiver info not found for auto payment");
                                                                                                        call_back(return_object);
                                                                                                    }
                                                                                                }).catch(function (error) {
                                                                                                    return_object.errors.push(error.message);
                                                                                                    call_back(return_object);
                                                                                                });
                                                                                            }
                                                                                            else{
                                                                                                offline_get_simple_document(function (return_object) {
                                                                                                    call_back(return_object);
                                                                                                });

                                                                                            }

                                                                                        }
                                                                                        else{
                                                                                            return_object.errors.push("All item stock not adjust");
                                                                                            call_back(return_object);
                                                                                        }

                                                                                    });

                                                                                }
                                                                                else{
                                                                                    return_object.errors.push(error_message);
                                                                                    call_back(return_object);
                                                                                }
                                                                            });

                                                                        }
                                                                        else{
                                                                            return_object.errors.push("Invoice bill items not insert");
                                                                            call_back(return_object);
                                                                        }
                                                                    }).catch(function (error) {
                                                                        return_object.errors.push(error.message);
                                                                        call_back(return_object);
                                                                    })
                                                                }
                                                                else{
                                                                    return_object.errors.push("Invoice bill row not insert");
                                                                    call_back(return_object);
                                                                }
                                                            }).catch(function (error) {
                                                                return_object.errors.push(error.message);
                                                                call_back(return_object);
                                                            })
                                                        }
                                                        else{
                                                            return_object.errors.push("DocumentType row not insert");
                                                            call_back(return_object);
                                                        }
                                                    }).catch(function (error) {
                                                        return_object.errors.push(error.message);
                                                        call_back(return_object);
                                                    })
                                                })
                                            });
                                        }
                                        else{
                                            return_object.messages.push("Receiver not select");
                                            call_back(return_object);
                                        }


                                    });
                                }).catch(function (error) {
                                    return_object.errors.push(error.message);
                                    call_back(return_object);
                                });

                            }).catch(function (error) {
                                return_object.errors.push(error.message);
                                call_back(return_object);
                            });
                        })
                    })



                });
            }

        }).catch(function (error) {
            return_object.errors.push(error.message);
            call_back(return_object);
        });

    }).catch(function (error) {
        return_object.errors.push(error.message);
        call_back(return_object);
    });
    // stock check end


};

Models.offline_get_document = function(connection,document_id,call_back){
    let return_object = {
        status:0,
        messages:[],
        errors:[],
    };
    let join_logic_1 = {
        table1:{
            table:'documents',
            column:'id',
            where:{
                document_id:document_id
            }
        },
        join:'inner',
        table2:{
            table:'invoice_bills',
            column:'document_row_id'
        },
        nextJoin: {
            table: "invoice_bills",
            column: "receiver_id"
        }
    };
    let join_logic_2 = {
        table1: join_logic_1,
        join: 'inner',
        table2: {
            table: "customer_vendors",
            column: "user_id"
        },
    };


    connection.select({
        from:join_logic_2,
    }).then(function (result) {
        if (result.length){
            let expected_result = result[0];
            let document_row_id = expected_result.invoice_bills.document_row_id;
            // next join with document creators and and return document

            let join_logic_3 = {
                table1: {
                    table:"invoice_bills",
                    column:"creator_id",
                    where:{
                        document_row_id: document_row_id
                    }
                },
                join: 'inner',
                table2: {
                    table: "invoice_creators",
                    column: "user_id"
                },
                // nextJoin: {
                //     table: "invoice_bills",
                //     column: "document_row_id"
                // }
            };

            connection.select({
                from:join_logic_3
            }).then(function (result) {
                if (result.length){
                    expected_result.invoice_creator = result[0].invoice_creators;
                    Object.assign(expected_result,result[0]);

                    /// authorized documents with user
                    let join_logic_5 = {
                        table1: {
                            table: "authorized_documents",
                            column:"user_id",
                            where:{
                                document_row_id: document_row_id
                            }
                        },
                        join: 'inner',
                        table2: {
                            table: "invoice_authorizers",
                            column: "user_id"
                        },
                    };
                    connection.select({
                        from:join_logic_5
                    }).then(function (result) {
                        if (result.length){
                            expected_result.invoice_authorizer = result[0].invoice_authorizers;
                        }

                        /// return raw document
                        let join_logic_6 = {
                            table1: {
                                table: "invoice_bill_returns",
                                column:"document_row_id",
                                where:{
                                    document_row_id_of: document_row_id
                                }
                            },
                            join: 'inner',
                            table2: {
                                table: "documents",
                                column: "id"
                            },
                        };
                        connection.select({
                            from:join_logic_6
                        }).then(function (result) {
                            if (result.length){
                                let return_info = result[0];
                                let new_return_info = return_info.invoice_bill_returns;
                                new_return_info.document_id = return_info.documents.document_id;
                                expected_result.invoice_bill_returns = new_return_info;
                            }

                            /// invoice items
                            let join_logic_7 = {
                                table1: {
                                    table: "invoice_bill_items",
                                    column:"item_id",
                                    where:{
                                        document_row_id: document_row_id
                                    }
                                },
                                join: 'inner',
                                table2: {
                                    table: "items",
                                    column: "item_id"
                                },
                                nextJoin: {
                                    table: "invoice_bill_items",
                                    column: "unit_id"
                                }
                            };
                            let join_logic_8 = {
                                table1: join_logic_7,
                                join: 'inner',
                                table2: {
                                    table: "item_units",
                                    column: "id"
                                },
                            };
                            connection.select({
                                from:join_logic_8
                            }).then(function (result) {
                                let invoice_bill_items = [];
                                let i = 1;
                                for(let item of result){
                                    let item_info = item.items;
                                    let unit_info = item.item_units;
                                    let new_item_info = item.invoice_bill_items;
                                    new_item_info.sl = i;
                                    new_item_info.name = item_info.name;
                                    new_item_info.code = item_info.code;
                                    new_item_info.unit_name = unit_info.unit_name;
                                    invoice_bill_items.push(new_item_info);
                                    i++;
                                }
                                expected_result['items'] = invoice_bill_items;

                                /// invoice bill transports
                                let join_logic_9 = {
                                    table1: {
                                        table: "invoice_bill_transports",
                                        column:"transport",
                                        where:{
                                            document_row_id: document_row_id
                                        }
                                    },
                                    join: 'inner',
                                    table2: {
                                        table: "transports",
                                        column: "transport_id"
                                    },
                                    nextJoin: {
                                        table: "invoice_bill_transports",
                                        column: "cost_type"
                                    }
                                };
                                let join_logic_10 = {
                                    table1: join_logic_9,
                                    join: 'inner',
                                    table2: {
                                        table: "tags",
                                        column: "id"
                                    },
                                };
                                connection.select({
                                    from:join_logic_10
                                }).then(function (result) {
                                    let invoice_bill_transports = [];
                                    for (let item of result){
                                        let new_transport_info = item.invoice_bill_transports;
                                        let transport_info = item.transports;
                                        let tag_info = item.tags;
                                        new_transport_info.transport = transport_info.name;
                                        new_transport_info.cost_type = tag_info.tag;
                                        invoice_bill_transports.push(new_transport_info);
                                    }
                                    expected_result['transports'] = invoice_bill_transports;

                                    /////make full info for this document
                                    let document_info = expected_result.invoice_bills;
                                    let document_raw_info = expected_result.documents;
                                    let payment_info = expected_result.payments;
                                    let customer_info = expected_result.customer_vendors;

                                    document_info.document_type = "Invoice";
                                    document_info.type_option_name = "Cash sales";
                                    document_info.invoice_time = document_raw_info.time;
                                    document_info.receiver_name = customer_info.name;
                                    document_info.receiver_mobile = customer_info.mobile;
                                    document_info.receiver_address_line_1 = customer_info.address_line_1;
                                    document_info.receiver_address_line_2 = customer_info.address_line_2;
                                    document_info.receiver_email = customer_info.email;
                                    document_info.receiver_image = "static/app/assets/img/default/profile.png";
                                    document_info.items = expected_result.items;
                                    document_info.transports = expected_result.transports;
                                    document_info.transports_available = 0;
                                    if (document_info.transports.length){
                                        document_info.transports_available = 1;
                                    }
                                    document_info.authorized = document_raw_info.authorization_status;
                                    document_info.document_id = document_raw_info.document_id;
                                    document_info.member_id = document_raw_info.member_id;
                                    document_info.payment_status = document_raw_info.payment_status;
                                    document_info.print_date = moment().format("YYYY-MM-DD");
                                    document_info.invoice_date = moment(document_info.invoice_time).format("YYYY-MM-DD");

                                    if (expected_result.invoice_bill_returns !== undefined){
                                        document_info.sale_return = expected_result.invoice_bill_returns.document_id;
                                    }
                                    document_info.amount_as_words = Models.convertNumberToWords(document_info.net_payable_amount);
                                    let sender = expected_result.invoice_creator;
                                    let authorizer = expected_result.invoice_authorizer;
                                    document_info.sender_name = sender.name;
                                    document_info.sender_member_id = sender.member_id;
                                    document_info.prepare_user_name = sender.name;
                                    document_info.prepare_signature = "";
                                    document_info.prepare_signature_switch = 0;

                                    document_info.authorize_user_name = "";
                                    document_info.authorize_signature = "";
                                    document_info.authorize_signature_switch = 0;
                                    if (authorizer !== undefined){
                                        document_info.authorize_user_name = authorizer.name;
                                    }
                                    call_back(document_info);

                                }).catch(function (error) {
                                    return_object.errors.push(error.message);
                                    call_back(return_object);
                                });


                            }).catch(function (error) {
                                return_object.errors.push(error.message);
                                call_back(return_object);
                            });

                        }).catch(function (error) {
                            return_object.errors.push(error.message);
                            call_back(return_object);
                        });

                    }).catch(function (error) {
                        return_object.errors.push(error.message);
                        call_back(return_object);
                    });


                }
                else {
                    return_object.messages.push("DocumentType creator information not found");
                    call_back(return_object);
                }

            }).catch(function (error) {
                return_object.errors.push(error.message);
                call_back(return_object);
            });


        }
        else{
            return_object.messages.push("DocumentType not found");
            call_back(return_object);
        }

    }).catch(function (error) {
        return_object.errors.push(error.message);
        call_back(return_object);
    });
};
Models.offline_init = function (call_back) {
    if (Models.offline_switch){
        if (Models.connection){
            Models.main_header_status(1,"Offline resource collecting...");
        }
        Models.offline_script_load(function () {
            Models.script_load("static/app/assets/js/offline.js",function () {
                Models.main_header_status(0);
                call_back();
            });
        });
    }


};
Models.offline_script_load = function (call_back) {
    Models.script_load("static/app/assets/js/plugins/JsStore-master/dist/jsstore.min.js",function () {
        Models.script_load("static/app/assets/js/plugins/JsStore-master/dist/jsstore.worker-fixed.js",function () {
            call_back();
        });

    });

};

Models.insert_offline_data = function (connection,object_format_data,insert_call_back) {
    let table_names = Object.keys(object_format_data);
    let fns = {};

    fns.multiple_insert = function(table_names,data,call_back){
        let table_name = table_names[0];
        let row = data[table_name];
        connection.select({
            from:table_name,
            where:{
                id:row.id
            }
        }).then(function (result) {
            if (result.length){
                connection.update({
                    in:table_name,
                    set:row,
                    where:{
                        id:row.id
                    }
                }).then(function (update_rows) {
                    table_names.shift();
                    if (table_names.length){
                        fns.multiple_insert(table_names,data,function () {
                            call_back(1);
                        });
                    }
                    else{
                        call_back(1);
                    }
                }).catch(function (error) {
                    call_back(0,error.message);
                });

            }
            else{
                connection.insert({
                    into:table_name,
                    values:[row]
                }).then(function (inserted_rows) {
                    table_names.shift();
                    if (table_names.length){
                        fns.multiple_insert(table_names,data,function () {
                            call_back(1);
                        });
                    }
                    else{
                        call_back(1);
                    }

                }).catch(function (error) {
                    call_back(0,error.message);
                });
            }
        }).catch(function (error) {
            call_back(0,error.message);
        });

    };

    fns.multiple_insert(table_names,object_format_data,function (status,error) {
        insert_call_back(status,error);
    });
};
Models.insert_multiple_offline_data = function (connection,collection_name,items,insert_call_back) {
    let fns = {};
    fns.offline_multiple_insert = function(items,call_back){
        let update_data = items[0];
        let prepare_data = {

        };
        prepare_data[collection_name] = update_data;

        Models.insert_offline_data(connection,prepare_data,function (status,error) {
            if (!status){
                call_back(0,error);
            }
            else{
                items.shift();
                if (items.length){
                    fns.offline_multiple_insert(items,function () {
                        call_back(1);
                    });
                }
                else{
                    call_back(1);
                }
            }

        });
    };

    fns.offline_multiple_insert(items,function (status,error) {
        if (!status){
            insert_call_back(0,error);
        }
        else{
            insert_call_back(1);
        }

    });
};

Models.insert_invoice_bill_for_offline = function (connection,data,insert_call_back) {
    let prepare_data = {
        documents: data.offline_document_info,
        invoice_bills: data.offline_invoice_bill_info,
        invoice_creators: data.offline_creator_info,
    };

    Models.insert_offline_data(connection,prepare_data,function (status,error) {
        if (!status){
            insert_call_back(0,error);
        }
        else{
            /// save invoice bill items
            let invoice_bill_items = data.offline_invoice_bill_items_info;
            Models.insert_multiple_offline_data(connection,"invoice_bill_items",invoice_bill_items,function (status,error) {
                if (!status){
                    insert_call_back(0,error);
                }
                else{
                    let payment_requests = data.offline_payment_requests_info;
                    if (payment_requests !== undefined){
                        Models.insert_multiple_offline_data(connection,"payment_requests",payment_requests,function (status,error) {
                            if (!status){
                                insert_call_back(0,error);
                            }
                            else{
                                let payments = data.offline_payments_info;
                                if (payments !== undefined){
                                    Models.insert_multiple_offline_data(connection,"payments",payments,function (status,error) {
                                        if (!status){
                                            insert_call_back(0,error);
                                        }
                                        else{
                                            insert_call_back(1);
                                        }
                                    })
                                }
                                else{
                                    insert_call_back(1);
                                }
                            }

                        })
                    }
                    else{
                        insert_call_back(1);
                    }
                }
            });
        }

    });



};
Models.insert_item_data_by_response_in_offline = function (data,$rootScope) {
    if (Models.is_offline_permission($rootScope) && Models.connection){
        // save the new data into offline database
        Models.set_offline_connection($rootScope,function (connection) {
            let prepare_data = {
                items: data.offline_item_info,
            };
            if (data.offline_category_info !== undefined){
                prepare_data.categories = data.offline_category_info;
            }
            if (data.offline_branch_item_info !== undefined){
                prepare_data.branch_items = data.offline_branch_item_info;
            }

            Models.insert_offline_data(connection,prepare_data,function (status,error) {
                if (!status){
                    Models.notify(error);
                }

            });

            // insert units data
            Models.insert_multiple_offline_data(connection,"item_units",data.offline_units_info,function (status,error) {
                if (!status){
                    Models.notify(error);
                }
            });

        });
    }
};
Models.insert_customer_data_by_response_in_offline = function (data,$rootScope) {
    if (Models.is_offline_permission($rootScope) && Models.connection){
        // save the new data into offline database
        Models.set_offline_connection($rootScope,function (connection) {
            // check limitation is available
            connection.count({
                from:"customer_vendors",
            }).then(function (total_customer) {
                let offline_settings = Models.user_setting_by_key("offline",$rootScope);
                if (offline_settings){
                    if (total_customer < Number(offline_settings.customer_limit)){
                        let prepare_data = {
                            customer_vendors: data.customer_offline_data,
                        };
                        if (data.customer_area_offline_data !== undefined){
                            prepare_data.tags = data.customer_area_offline_data;
                        }
                        Models.insert_offline_data(connection,prepare_data,function (status,error) {
                            if (!status){
                                Models.notify(error);
                            }

                        });
                    }
                    else{
                        connection.select({
                            from:"customer_vendors",
                            limit:1
                        }).then(function (result) {
                            if (result.length){
                                connection.remove({
                                    from:"customer_vendors",
                                    where:{
                                        id:result[0].id
                                    }
                                }).then(function (rows_deleted) {
                                    if (rows_deleted){
                                        let prepare_data = {
                                            customer_vendors: data.customer_offline_data,
                                        };
                                        if (data.customer_area_offline_data !== undefined){
                                            prepare_data.tags = data.customer_area_offline_data;
                                        }
                                        Models.insert_offline_data(connection,prepare_data,function (status,error) {
                                            if (!status){
                                                Models.notify(error);
                                            }

                                        });
                                    }
                                    else{
                                        Models.notify("First customer vendor not delete");
                                    }
                                }).catch(function (error) {
                                    Models.notify(error.message);
                                })
                            }
                        }).catch(function (error) {
                            Models.notify(error.message);
                        })
                    }

                }

            }).catch(function (error) {
                Models.notify(error.message);
            });

        });
    }
};
Models.insert_invoice_bill_data_by_response_in_offline = function (data,$rootScope) {
    if (Models.is_offline_permission($rootScope) && Models.connection){
        let offline_settings = Models.user_setting_by_key("offline",$rootScope);
        if (offline_settings){
            // save the new data into offline database
            Models.set_offline_connection($rootScope,function (connection) {
                let invoice_limit = offline_settings.invoice_limit;
                connection.count({
                    from: "invoice_bills"
                }).then(function (total) {
                    if (total < invoice_limit){
                        Models.insert_invoice_bill_for_offline(connection,data,function (status,error) {
                            if (!status){
                                Models.notify(error);
                            }
                        })
                    }
                    else{
                        connection.select({
                            from:"invoice_bills",
                            limit:1
                        }).then(function (result) {
                            if (result.length){
                                let document_row_id = result[0].document_row_id;
                                connection.remove({
                                    from:"invoice_bills",
                                    where:{
                                        document_row_id:document_row_id
                                    }
                                }).then(function (deleted_rows) {
                                    if (deleted_rows){
                                        connection.remove({
                                            from:"documents",
                                            where:{
                                                id:document_row_id
                                            }
                                        }).then(function (deleted_rows) {
                                            if (deleted_rows){
                                                connection.remove({
                                                    from:"invoice_bill_items",
                                                    where:{
                                                        document_row_id:document_row_id
                                                    }
                                                }).then(function (deleted_rows) {
                                                    if (deleted_rows){
                                                        connection.remove({
                                                            from:"payment_requests",
                                                            where:{
                                                                document_row_id:document_row_id
                                                            }
                                                        }).then(function (deleted_rows) {
                                                            Models.insert_invoice_bill_for_offline(connection,data,function (status,error) {
                                                                if (!status){
                                                                    Models.notify(error);
                                                                }
                                                            })
                                                        }).catch(function (error) {
                                                            Models.notify(error.message);
                                                        });
                                                    }
                                                    else{
                                                        Models.notify("First invoice bill items not delete");
                                                    }
                                                }).catch(function (error) {
                                                    Models.notify(error.message);
                                                });
                                            }
                                            else{
                                                Models.notify("First document row not delete");
                                            }
                                        }).catch(function (error) {
                                            Models.notify(error.message);
                                        });
                                    }
                                    else{
                                        Models.notify("First invoice bill row not delete");
                                    }
                                }).catch(function (error) {
                                    Models.notify(error.message);
                                })
                            }
                            else{
                                Models.notify("First document not found for delete");
                            }
                        }).catch(function (error) {

                        });
                    }
                }).catch(function (error) {
                    Models.notify(error.message);
                });



            });
        }

    }
};
Models.insert_item_unit_data_by_response_in_offline = function (data,$rootScope) {
    if (Models.is_offline_permission($rootScope) && Models.connection){
        // save the new data into offline database
        Models.set_offline_connection($rootScope,function (connection) {
            let prepare_data = {
                item_units: data.offline_unit_info,
            };
            Models.insert_offline_data(connection,prepare_data,function (status,error) {
                if (!status){
                    Models.notify(error);
                }

            });

        });
    }
};
Models.insert_branch_data_by_response_in_offline = function (data,$rootScope) {
    if (Models.is_offline_permission($rootScope) && Models.connection){
        // save the new data into offline database
        Models.set_offline_connection($rootScope,function (connection) {
            let prepare_data = {
                branches: data.offline_branch_info,
            };
            Models.insert_offline_data(connection,prepare_data,function (status,error) {
                if (!status){
                    Models.notify(error);
                }

            });

        });
    }
};

Models.document_delete_in_offline_by_response = function (document_row_id,$rootScope) {
    if (Models.is_offline_permission($rootScope) && Models.connection){
        // save the new data into offline database
        Models.set_offline_connection($rootScope,function (connection) {
            connection.select({
                from:"invoice_bills",
                where:{
                    document_row_id:document_row_id
                }
            }).then(function (result) {
                if (result.length){
                    connection.remove({
                        from:"invoice_bills",
                        where:{
                            document_row_id:document_row_id
                        }
                    }).then(function (deleted_rows) {
                        if (deleted_rows){
                            connection.remove({
                                from:"documents",
                                where:{
                                    id:document_row_id
                                }
                            }).then(function (deleted_rows) {
                                if (deleted_rows){
                                    connection.remove({
                                        from:"invoice_bill_items",
                                        where:{
                                            document_row_id:document_row_id
                                        }
                                    }).then(function (deleted_rows) {
                                        if (deleted_rows){
                                            connection.remove({
                                                from:"payment_requests",
                                                where:{
                                                    document_row_id:document_row_id
                                                }
                                            }).then(function (deleted_rows) {

                                            }).catch(function (error) {
                                                Models.notify(error.message);
                                            });
                                        }
                                        else{
                                            Models.notify("First invoice bill items not delete");
                                        }
                                    }).catch(function (error) {
                                        Models.notify(error.message);
                                    });
                                }
                                else{
                                    Models.notify("First document row not delete");
                                }
                            }).catch(function (error) {
                                Models.notify(error.message);
                            });
                        }
                        else{
                            Models.notify("First invoice bill row not delete");
                        }
                    }).catch(function (error) {
                        Models.notify(error.message);
                    })
                }
            }).catch(function (error) {
                Models.notify(error.message);
            });


        });
    }
};
Models.db_init = function (schema) {
    let db_name ='tims';

    let db =  {
        name: db_name,
        tables: schema
    };
    return connection.isDbExist(db_name).then(function(isExist) {
        if (isExist) {
            connection.openDb(db_name);
        } else {
            connection.createDb(db);
        }
    }).catch(function(err) {
        console.error(err);
    });
};
Models.id_maker = function($rootScope,type,user_row_id,device,option,call_back){
    let result = null;

    if (offline_connection){
        let type_option = "user_id";
        // get last update information
        offline_connection.select({
            from:"last_updates",
            where:{
                type:type,
                type_option:type_option,
                device:device.toString(),
                user_row_id:user_row_id.toString()
            }
        }).then(function (result) {
            let last_update_exist = false;
            let last_amount = 0;
            if (result.length){
                last_amount = Number(result[0].value);
                last_update_exist = true;
            }
            let next_amount = last_amount + 1;
            let id_type_digit_part = Models.id_type(type,$rootScope);
            let serial_part = next_amount.toString().padStart(10,"0");
            let user_row_id_part = user_row_id.toString().padStart(10,"0");
            let device_part = device.toString().padStart(10,"0");
            let type_option_id = "";
            if (option !== ""){
                type_option_id = Models.id_type_option(option,$rootScope);

                if (!type_option_id){
                    Models.notify("Undefined option for new id");
                }
            }

            if (option.length === 66){
                option = Models.id_info(option,"self");

            }
            else if(type_option_id){
                option = type_option_id;
            }
            else if(option.length > 33){
                Models.notify("Option is too big");
            }

            let option_part = option.toString().padStart(33,"0");
            let id = id_type_digit_part + serial_part + user_row_id_part + device_part + option_part;
            result = id;
            function update_last_amount(call_back){
                if (!last_update_exist){
                    //get last id of last updates
                    offline_connection.select({
                        from:"last_updates",
                        order:{
                            by:"id",
                            type:"desc"
                        },
                        limit:1
                    }).then(function (result) {
                        let last_id_of_last_updates = 0;
                        if (result.length){
                            last_id_of_last_updates = result[0].id;
                        }
                        offline_connection.insert({
                            into:"last_updates",
                            values:[{
                                type:type,
                                type_option:type_option,
                                device:device.toString(),
                                user_row_id:user_row_id.toString(),
                                value:next_amount.toString(),
                                new_added: 1,
                                edited: 0,
                                deleted: 0,
                                id:last_id_of_last_updates + 1
                            }]
                        }).then(function (row_inserted) {
                            if (row_inserted){
                                call_back();
                            }
                        }).catch(function (error) {
                            Models.notify(error.message);
                        });

                    }).catch(function (error) {
                        Models.notify(error.message);
                    });

                }
                else{
                    offline_connection.update({
                        in:"last_updates",
                        set:{
                            value:next_amount.toString(),
                            edited: 1
                        },
                        where:{
                            type:type,
                            type_option:type_option,
                            device:device.toString(),
                            user_row_id:user_row_id.toString(),
                        }
                    }).then(function (row_updated) {
                        if (row_updated){
                            call_back();
                        }
                    }).catch(function (error) {
                        Models.notify(error.message);
                    });
                }

            }
            update_last_amount(function () {
                call_back(result);
            })

        }).catch(function (error) {
            Models.notify(error.message);
        });
    }
    else{
        Models.notify("Offline connection not stablish");
    }
    return result;

};
Models.member_id_maker = function($rootScope,type,user_row_id,device,call_back){
    let result = null;
    if (offline_connection){
        let type_option = "member_id";
        // get last update information
        offline_connection.select({
            from:"last_updates",
            where:{
                type:type,
                type_option:type_option,
                device:device.toString(),
                user_row_id:user_row_id.toString()
            }
        }).then(function (result) {
            let last_amount = 0;
            let last_update_exist = false;
            if (result.length){
                last_amount = Number(result[0].value);
                last_update_exist = true;
            }
            let next_amount = last_amount + 1;
            let prefix = Models.member_id_prefix(type,$rootScope);
            if (!prefix){
                Models.notify("Member id prefix not found");
            }

            let id = prefix + user_row_id + device + next_amount;
            result = id;
            function update_last_amount(call_back){
                if (!last_update_exist){
                    /// get last id of last updates
                    offline_connection.select({
                        from:"last_updates",
                        order:{
                            by:"id",
                            type:"desc"
                        },
                        limit:1
                    }).then(function (result) {
                        let last_id_of_last_updates = 0;
                        if (result.length) {
                            last_id_of_last_updates = result[0].id;
                        }
                        offline_connection.insert({
                            into:"last_updates",
                            values:[{
                                type:type,
                                type_option:type_option,
                                device:device.toString(),
                                user_row_id:user_row_id.toString(),
                                value:next_amount.toString(),
                                new_added: 1,
                                edited: 0,
                                deleted: 0,
                                id:last_id_of_last_updates + 1
                            }]
                        }).then(function (row_inserted) {
                            if (row_inserted){
                                call_back();
                            }
                        }).catch(function (error) {
                            Models.notify(error.message);
                        });

                    }).catch(function (error) {
                        Models.notify(error.message);
                    });

                }
                else{
                    offline_connection.update({
                        in:"last_updates",
                        set:{
                            value:next_amount.toString(),
                            edited: 1
                        },
                        where:{
                            type:type,
                            type_option:type_option,
                            device:device.toString(),
                            user_row_id:user_row_id.toString(),
                        }
                    }).then(function (row_updated) {
                        if (row_updated){
                            call_back();
                        }
                    }).catch(function (error) {
                        Models.notify(error.message);
                    });
                }

            }
            update_last_amount(function () {
                call_back(result);
            })
        }).catch(function (error) {
            Models.notify(error.message);
        });
    }
    else{
        Models.notify("Offline connection not stablish");
    }
    return result;

};
Models.document_id_maker = function($rootScope,type,type_option,user_row_id,device,call_back){
    Models.id_maker($rootScope,"document",user_row_id,device,type,function (generated_id) {
        call_back(generated_id);
    })
};
Models.document_member_id_maker = function($rootScope,type,type_option,user_row_id,device,call_back){
    Models.member_id_maker($rootScope,type_option,user_row_id,device,function (generated_id) {
        call_back(generated_id);
    })
};


Models.sales_tax_account_id = function($rootScope,vat_type,vat_amount,form_tax_account_id,call_back){
    Models.user_device_and_row_id($rootScope,function (user_info) {
        let user_row_id = user_info.logged_user_row_id;
        let device = user_info.device;
        if (form_tax_account_id){
            call_back(form_tax_account_id);
        }
        else{
            let estimate_additional_name = vat_amount;
            if (vat_type === "percent"){
                estimate_additional_name += "%";
            }

            let query = {
                from:"map_sources",
                where:{
                    additional_name:estimate_additional_name
                },
                limit:1
            };

            if (offline_connection){
                let connection = offline_connection;
                connection.select(query).then(function (result) {
                    if (result.length){
                        call_back(result[0].id);
                    }
                    else{
                        Models.id_maker($rootScope,"map_source",user_row_id,device,"",function (generated_id) {
                            connection.select({
                                from:"map_sources",
                                order:{
                                    by:"id",
                                    type:"desc"
                                }
                            }).then(function (result) {
                                let last_map_source_id = 0;
                                if (result.length) {
                                    last_map_source_id = result[0].id;
                                }
                                let time = moment().format("YYYY-MM-DD hh:mm:ss");
                                let name = vat_amount;
                                if (vat_type === "percent"){
                                    name += " %";
                                }
                                name += " tax";
                                let basic_info = $rootScope.basic_info;
                                let parent_id = basic_info.sales_taxes_category_id;
                                let accounts_category = basic_info.accounts_category;
                                let map_source_row = {
                                    id:last_map_source_id + 1,
                                    name:name,
                                    parent_id:Number(parent_id),
                                    comment:"From offline",
                                    active:1,
                                    time:time,
                                    source_icon:"",
                                    source_type:"account",
                                    negative:"",
                                    transaction_type:"",
                                    fixed:0,
                                    advance_type:"out",
                                    category_id:accounts_category,
                                    dependency:"",
                                    additional_name:estimate_additional_name.toString(),
                                    map_source_id:generated_id,
                                    new_added:1,
                                    edited:0,
                                    deleted:0,
                                };
                                connection.insert({
                                    into:"map_sources",
                                    values:[map_source_row]
                                }).then(function (inserted_rows) {
                                    if (inserted_rows){
                                        call_back(last_map_source_id + 1);
                                    }
                                    else{
                                        Models.notify("New map source row insert failed");
                                    }
                                }).catch(function (error) {
                                    Models.notify(error.message);
                                });

                            }).catch(function (error) {
                                Models.notify(error.message);
                            });
                        });
                    }
                }).catch(function (error) {
                    Models.notify(error.message);
                });
            }
            else{
                Models.notify("Offline connection not assign");
            }

        }
    });
};

Models.user_device_and_row_id = function($rootScope,call_back){
    let user = Models.logged_user($rootScope);
    if (user){
        let user_id = user.user_id;
        let user_row_id = user.id;
        if (offline_connection){
            offline_connection.select({
                from:"devices",
                where:{
                    user_id: user_id
                }
            }).then(function (result) {
                if (result.length){
                    let device = result[0];
                    let device_id = device.id;
                    call_back({
                        logged_user_id:user_id,
                        device:device_id,
                        logged_user_row_id:user_row_id
                    });
                }
            }).catch(function (error) {
                Models.notify(error.message);
            })
        }
        else{
            Models.notify("Offline connection not stable");
        }
    }
    else{
        Models.notify("logged user info not found");
    }

};
