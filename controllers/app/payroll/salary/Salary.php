<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/14/2021
 * Time: 2:35 PM
 */

class Salary
{
    public $model;
    public $assistant;

    use \App\Salary\Model\SalaryTrait;
    use SupportImageActionTrait;
    use ActivityActionTrait;

    public $document_type_option_id = 63;
    public $document_type_id = 9;

    public $table_name = "salaries";

    public $items = array();
    public $account_ids = array();
    
    public $receiver_id = "";
    public $edit_Salary_info;
    public $assigned = 0;
    public $start_date = "";
    public $end_date = "";
    public $pay_structure_id = "";
    public $service_hour = 0;

    public function __construct($connection = null)
    {
        $this->model = new App\Salary\Model\Salary();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Salary\Model\SalaryView());
        $sql = "
        where salaries.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        $result = $this->assistant->crud->retriever("salaries",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        if ($result){
            $this->assigned = 1;
        }
        else{
            $this->assigned = 0;
        }

        return true;

    }

    public function get_salary(){
        return $this->assistant->crud->object_vars_by_model(new App\Salary\Model\SalaryView(),$this);
    }
    public function get_net_payable_amount(){
        return $this->assistant->number->amount($this->net_payable_amount - $this->total_paid_amount);
    }

    public function get_activities($document_id){
       $payment_records = (new Payment($this->assistant->crud->connection))->get_payments_basic($document_id);
        $affected_ids = array($document_id);
        foreach ($payment_records as $item){
            $affected_ids[] = $item['document_id'];
        }

        $affected_ids = array_unique($affected_ids);

        return (new Activity($this->assistant->crud->connection))->get_list(array('affected_ids'=>$affected_ids))->data;


    }

    public function get_salary_document($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Salary\Model\SalaryDocumentView());
        $sql = " left join documents on documents.document_id = salaries.document_id 
        left join checked_documents on checked_documents.document_id = salaries.document_id 
        left join salary_sheets on salaries.reference_document_id = salary_sheets.id 
        where salaries.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        //নিচের মডেলটাকে Document view ধরে query result থেকে যা আসবে তা এই মডেল্ এর সাথে merge করে দিতে হবে।
        $salary_document = new \App\Salary\Model\SalaryDocumentView();

        foreach ($this->assistant->crud->retriever("salaries",$columns,$sql,$data) as $key => $value){
            $salary_document->$key = $value;
        }
        $this->update_properties($document_id);
        $salary_document->net_payable_amount = $this->assistant->number->amount($salary_document->net_payable_amount);
        $salary_document->grand_total = $this->assistant->number->amount($salary_document->grand_total,2);


        $salary_document_custom_property_view = new \App\Salary\Model\SalaryDocumentCustomPropertyView();
        $array_instance = new ArrayAction();
        $string_instance = new StringAction();
        $number_instance = new NumberAction();
        $salary_instance = new PayrollType();
        $salary_item_instance = new SalaryItem($this->assistant->crud->connection);
        $support_image_instance = new SupportImage($this->assistant->crud->connection);
        $filter = $array_instance->query_in_array($salary_instance->options,array(
            "id" => $this->document_type_option_id ///
        ));

        if ($filter){
            $salary_document_custom_property_view->document_type_option_name = $filter['name'];
        }
        if ($salary_document->document_id){
            $salary_document_custom_property_view->different_date = 0;
            $salary_document_custom_property_view->document_time = $this->assistant->time->text_date_time(TIME_FORMAT,$salary_document->time);
            $salary_document_custom_property_view->date_format_issue_date = $this->assistant->time->text_date_time("Y-m-d",$salary_document->issue_date);
            if ($this->assistant->time->text_date_time("Y-m-d",$salary_document->time) != $this->assistant->time->text_date_time("Y-m-d",$salary_document->issue_date)){
                $salary_document_custom_property_view->different_date = 1;
                $salary_document_custom_property_view->date_format_issue_date = $this->assistant->time->text_date_time("Y-m-d",$salary_document->time);

            }
            $salary_document_custom_property_view->print_date = $this->assistant->time->current_time_stamp();
            $salary_document_custom_property_view->issue_date = $this->assistant->time->text_date_time(TIME_FORMAT,$salary_document->issue_date);
            $salary_document_custom_property_view->start_date = $this->assistant->time->text_date_time(TIME_FORMAT,$salary_document->start_date);
            $salary_document_custom_property_view->end_date = $this->assistant->time->text_date_time(TIME_FORMAT,$salary_document->end_date);

            if ($salary_document->check_status_text){
                $salary_document->check_status_text = $string_instance->readable_text($salary_document->check_status_text);
            }

            $salary_document_custom_property_view->items = $salary_item_instance->get_salary_items($document_id);

            $salary_document_custom_property_view->amount_as_words = $number_instance->convertNumberToWordEn($salary_document->net_payable_amount);
            $salary_document_custom_property_view->support_images = $support_image_instance->get_images($document_id);
            if ($salary_document_custom_property_view->support_images){
                $salary_document_custom_property_view->support_image_available = 1;
            }

            $salary_document_custom_property_view->payment_amount = $this->assistant->number->amount($this->get_net_payable_amount());
            $salary_document_custom_property_view->payment_switch = 1;
            if ($salary_document_custom_property_view->payment_amount <= 0){
                $salary_document_custom_property_view->payment_switch = 0;
            }

            $salary_document_custom_property_view->payment_button_text = "Payment";

            $salary_document_custom_property_view->payments = (new Payment($this->assistant->crud->connection))->get_payment_records($salary_document->document_id);

            if ($this->assistant->client->logged_user_id()) {
                $salary_document_custom_property_view->activities = $this->get_activities($document_id);
            }


        }


        $document_action_permissions = (new PageComponent($this->assistant->crud->connection))->document_action_permissions($this->document_type_id,$this->document_type_option_id);


        $document_action_instance = new \App\Document\Model\DocumentActionSwitch();
        foreach ($document_action_permissions as $action => $value){
            $document_action_instance->$action = $value;
        }

        $document_action_instance->payment = 0;

        /*এখানে action permission গুলো pagecomponent permission থেকে নিবো।
        আর dropdown available calculation এর জন্য document action switch ব্যবহার করব, যেহেতু pagecomponent permission দিয়ে
        document action switch update করছি। তাই dropdown এর জন্য যা প্রয়োজন তাছাড়াও অতিরিক্ত switch on হয়ে যাচ্ছে, তাই
         যে switch গুলো প্রয়োজন নেই সেগুলো manually off করে দিচ্ছি।
        */

        if (!($document_action_permissions['payment'] ?? 0)){
            $salary_document_custom_property_view->payment_switch = 0;
        }


        $maintainer_info = (new Document($this->assistant->crud->connection))->document_maintainer_info($salary_document->receiver_id,$salary_document->creator_id,$salary_document->check_user_id,"",$salary_document->branch_id);
        return array_merge($this->assistant->crud->object_vars_by_model(new \App\Salary\Model\SalaryDocumentView(),
            $salary_document),
            get_object_vars($salary_document_custom_property_view),
            $maintainer_info,
            $document_action_instance->get_action_data(),
            array(
                "reference" => $this->document_type_option_id == 15 or $this->document_type_option_id == 16
            ),
            $document_action_permissions);
    }

    public function get_list($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $document_id = $requirement['document_id'] ?? '';
        $search_keyword = $requirement['search_keyword'] ?? '';

        $multiple_result = true;
        if ($document_id){
            $multiple_result = false;
        }

        $columns = $this->assistant->crud->columns_by_model(new App\Salary\Model\SalaryBasicView());

        $sql = "left join documents on documents.document_id = salaries.document_id ";
        $sql .= "left join profiles on profiles.user_id = documents.receiver_id 
        left join profiles as creator_profile on creator_profile.user_id = documents.creator_id  ";
        $sql .= " where documents.active != :delete  and documents.type_option = :type_option ";

        $data = array(
            ":delete" => 2,
            ":type_option" => $this->document_type_option_id,
        );
        if ($document_id){
            $sql .= ' and (salaries.document_id = :document_id or documents.member_id = :member_id)';
            $data[':document_id'] = $document_id;
            $data[':member_id'] = $document_id;
        }
        if (!$document_id){
            $sql .= '  and documents.branch_id = :branch_id ';
            $data[':branch_id'] = $this->assistant->client->logged_branch_id();
        }

        if ($search_keyword){
            $sql .= " and 
            ( 
            creator_profile.name like :creator_name_keyword or 
            creator_profile.mobile like :creator_mobile_keyword or 
            profiles.name like :receiver_keyword or 
            profiles.mobile like :receiver_mobile_keyword or 
            salaries.memo_number like :memo_keyword or 
            documents.member_id like :member_keyword or 
            documents.time like :time_keyword 
            )
            ";
            $data = array_merge($data,array(
                ":creator_name_keyword" => "%$search_keyword%",
                ":creator_mobile_keyword" => "%$search_keyword%",
                ":receiver_keyword" => "%$search_keyword%",
                ":receiver_mobile_keyword" => "%$search_keyword%",
                ":member_keyword" => "%$search_keyword%",
                ":memo_keyword" => "%$search_keyword%",
                ":time_keyword" => "%$search_keyword%",
            ));
        }


        if ($limit and !$document_id){
            $sql .= " order by salaries.id desc limit $skip,$limit ";
        }
        $debugger->data = $this->assistant->crud->retriever("salaries",$columns,$sql,$data,$multiple_result);

        if ($multiple_result){
            foreach ($debugger->data as $index => $item){
                $debugger->data[$index]['doc_time'] = $this->assistant->time->text_date_time("d M",$item['time']);
                $debugger->data[$index]['document_check_switch'] = 1;
                $debugger->data[$index]['payment_status_switch'] = $this->document_type_option_id != 53 ? 1 : 0;
            }
        }
        elseif($debugger->data){
            $debugger->data['doc_time'] = $this->assistant->time->text_date_time("d M",$debugger->data['time']);
            $debugger->data['document_check_switch'] = 1;
            $debugger->data['payment_status_switch'] = $this->document_type_option_id != 53 ? 1 : 0;
        }

        $debugger->status = 1;
        return $debugger;

    }

    public function get_basic($document_id){
        return $this->get_list(array("document_id" => $document_id),1)->data;
    }

    public function get_reference_salaries($reference_document_id){
        $sql = "left join documents on salaries.document_id = documents.document_id 
        where salaries.reference_document_id = :document_id and documents.active != :delete  ";
        return $this->assistant->crud->retriever("salaries","salaries.document_id,documents.member_id",$sql,array(
            ":document_id" => $reference_document_id,
            ":delete" => 2,
        ),true);
    }

    public function is_exist($start_date,$end_date,$user_id){
        $exist = false;
        $columns = $this->assistant->crud->columns_by_model(new App\Salary\Model\SalaryExistView());
        $sql = "left join salaries on salaries.reference_document_id = salary_sheets.id  
        left join documents on documents.document_id = salaries.document_id 
        left join admins on admins.user_id = documents.receiver_id 
        left join profiles on profiles.user_id = admins.user_id 
        where salary_sheets.start_date >= :start_date 
        and salary_sheets.end_date <= :end_date and documents.active != :delete 
        and documents.receiver_id = :receiver_id 
        ";

        $data = array(
            ":start_date" => $start_date,
            ":end_date" => $end_date,
            ":receiver_id" => $user_id,
            ":delete" => 2,
        );
        $result = $this->assistant->crud->retriever("salary_sheets",$columns,$sql,$data);

        if ($result){
            $exist = true;
            throw new Exception("Salary of " .$result['name']." - ".$result['start_date']." to ".$result['end_date'].' exist ');

        }

        return $exist;

    }

    public function create(){
        //save bill Salary
        $this->assistant->crud->creator("salaries",$this->assistant->crud->prepare_insert_data($this->model,$this));

    }

    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
        ];

        $validation = $validation_instance->validate($rules,array(

        ));
        if (!$validation->status){
            $debugger_instance->messages = $validation->messages;
        }
        else{
            $debugger_instance->status = 1;
        }

        return $debugger_instance;
    }

    public function duplication_remove_of_request_items(){
        $array_instance = new ArrayAction();

        /// item duplication কত বার হয়েছে তা বের করে নিয়ে duplication item সবগুলির  amount যোগ করে unique item এর  amount update করে দিতে হবে।

        $merge_data = array();
        foreach ($_REQUEST['account_id'] as $index => $account_id){
            $amount = $_REQUEST['amount'][$index];

            $key = $account_id;
            if (isset($merge_data[$key])){
                $merge_data[$key]['amount'] += $amount;
                $merge_data[$key]['time_of_item'] += 1;
            }
            else{
                $merge_data[$key] = array(
                    "amount" => $amount,
                    "time_of_item" => 1,
                    "account_id" => $account_id,
                );
            }
        }

        $_REQUEST['account_id'] = array();
        $_REQUEST['amount'] = array();

        $i = 0;
        foreach ($merge_data as $key => $item){
            $_REQUEST['account_id'][$i] = $item['account_id'];
            $_REQUEST['amount'][$i] = $item['amount'];

            $i++;
        }

        return true;
    }
    public function late_pay_off_calculation($rules,$rule_category,$basic_salary){
        $result = array(
            'bonus_id' => 0,
            'bonus_quantity' => 0,
            'bonus_amount' => 0,
            'total_late' => 0,
        );
        $array_instance = new ArrayAction();
        $number_instance = $this->assistant->number;
        /// bonus calculation
        $rule_of_bonus = array();

        $total_late = (new Attendance($this->assistant->crud->connection))->get_attendance_data(array(
            "start_date" => $this->start_date,
            "end_date" => $this->end_date,
            "event_type" => "late",
            "user_id" => $this->receiver_id,
            "in_out_time" => 0,
        ),true);
        $result['total_late'] = $total_late;





        if ($rules){
            if ($rule_category == "manual"){
                $rules = $array_instance->aasort_by_order($rules,"sale_quantity","desc");

                foreach ($rules as $rule){
                    if ($rule['sale_quantity'] <= $total_late){
                        $rule_of_bonus = $rule;
                        break;
                    }
                }
            }
            else{
                $rule_of_bonus = $rules[0];
            }
        }

        if ($rule_of_bonus){
            $result['bonus_id'] = $rule_of_bonus['id'];

            if ($rule_of_bonus['bonus_category'] == "ratio"){
                $number_of_stage = 0;
                $depend_on_amount = $rule_of_bonus['sale_quantity'];
                $bonus_type = $rule_of_bonus['bonus_type'];

                if ($number_instance->is_divisional($total_late,$depend_on_amount)){
                    $number_of_stage = floor($total_late / $depend_on_amount);
                }

                if ($bonus_type == "quantity"){

                    $result['bonus_quantity'] = $number_of_stage * $rule_of_bonus['amount'];
                    $result['bonus_amount'] = $result['bonus_quantity'] * ($this->assistant->number->amount($basic_salary / 30));
                }
                else{
                    $result['bonus_amount'] = $number_of_stage * $rule_of_bonus['amount'];
                }

            }
            else{
                $bonus_type = $rule_of_bonus['bonus_type'];

                if ($bonus_type == "quantity"){
                    $result['bonus_quantity'] = $rule_of_bonus['amount'];
                    $result['bonus_amount'] = $result['bonus_quantity'] * ($this->assistant->number->amount($basic_salary / 30));
                }
                else{
                    $result['bonus_amount'] = $rule_of_bonus['amount'];
                }
            }
        }
        return $result;
    }
    public function early_out_pay_off_calculation($rules,$rule_category,$basic_salary){
        $result = array(
            'bonus_id' => 0,
            'bonus_quantity' => 0,
            'bonus_amount' => 0,
            'total_early_out' => 0,
        );
        $array_instance = new ArrayAction();
        $number_instance = $this->assistant->number;
        /// bonus calculation
        $rule_of_bonus = array();

        $total_early = (new Attendance($this->assistant->crud->connection))->get_attendance_data(array(
            "start_date" => $this->start_date,
            "end_date" => $this->end_date,
            "event_type" => "early",
            "user_id" => $this->receiver_id,
            "in_out_time" => 0,
        ),true);
        $result['total_early_out'] = $total_early;





        if ($rules){
            if ($rule_category == "manual"){
                $rules = $array_instance->aasort_by_order($rules,"sale_quantity","desc");

                foreach ($rules as $rule){
                    if ($rule['sale_quantity'] <= $total_early){
                        $rule_of_bonus = $rule;
                        break;
                    }
                }
            }
            else{
                $rule_of_bonus = $rules[0];
            }
        }

        if ($rule_of_bonus){
            $result['bonus_id'] = $rule_of_bonus['id'];

            if ($rule_of_bonus['bonus_category'] == "ratio"){
                $number_of_stage = 0;
                $depend_on_amount = $rule_of_bonus['sale_quantity'];
                $bonus_type = $rule_of_bonus['bonus_type'];

                if ($number_instance->is_divisional($total_early,$depend_on_amount)){
                    $number_of_stage = floor($total_early / $depend_on_amount);
                }

                if ($bonus_type == "quantity"){

                    $result['bonus_quantity'] = $number_of_stage * $rule_of_bonus['amount'];
                    $result['bonus_amount'] = $result['bonus_quantity'] * ($this->assistant->number->amount($basic_salary / 30));
                }
                else{
                    $result['bonus_amount'] = $number_of_stage * $rule_of_bonus['amount'];
                }

            }
            else{
                $bonus_type = $rule_of_bonus['bonus_type'];

                if ($bonus_type == "quantity"){
                    $result['bonus_quantity'] = $rule_of_bonus['amount'];
                    $result['bonus_amount'] = $result['bonus_quantity'] * ($this->assistant->number->amount($basic_salary / 30));
                }
                else{
                    $result['bonus_amount'] = $rule_of_bonus['amount'];
                }
            }
        }
        return $result;
    }
    public function over_time_calculation($rules,$rule_category,$basic_salary,$salary_per_day=0,$total_decimal_hours=''){
        $result = array(
            'bonus_id' => 0,
            'bonus_quantity' => 0,
            'bonus_amount' => 0,
            'total_over_time' => 0,
        );
        $array_instance = new ArrayAction();
        $number_instance = $this->assistant->number;
        /// bonus calculation
        $rule_of_bonus = array();

        $total_over_time = 0;

        if (!strlen($total_decimal_hours)){
            $over_times = (new Attendance($this->assistant->crud->connection))->get_attendance_data(array(
                "start_date" => $this->start_date,
                "end_date" => $this->end_date,
                "event_type" => "present",
                "user_id" => $this->receiver_id,
                "break_time" => 1,
            ));

            $attendance_instance = new Attendance($this->assistant->crud->connection);

            foreach ($over_times as $over_time){
                if ($over_time['in_time'] and $over_time['out_time']){
                    $working_hour_calculation = $attendance_instance->working_hour_calculator($over_time);
                    $decimal_total_hours = $this->assistant->time->time_to_decimal($working_hour_calculation['total_hours']);


                    if ($this->service_hour < $decimal_total_hours){
                        $over_time_hour = $decimal_total_hours - $this->service_hour;
                        if ($over_time_hour > 0){
                            $total_over_time += $over_time_hour;
                        }
                    }
                }
            }
        }
        else{
            $total_over_time = $total_decimal_hours;
        }


        $result['total_over_time'] = $total_over_time;

        if ($rules){
            if ($rule_category == "manual"){
                $rules = $array_instance->aasort_by_order($rules,"sale_quantity","desc");

                foreach ($rules as $rule){
                    if ($rule['sale_quantity'] <= $total_over_time){
                        $rule_of_bonus = $rule;
                        break;
                    }
                }
            }
            else{
                $rule_of_bonus = $rules[0];
            }
        }

        $salary_per_hour = ($basic_salary / 30) / $this->service_hour;

        if ($salary_per_day){
            $salary_per_hour = $salary_per_day / $this->service_hour;
        }

        if ($rule_of_bonus){
            $result['bonus_id'] = $rule_of_bonus['id'];

            if ($rule_of_bonus['bonus_category'] == "ratio"){
                $number_of_stage = 0;
                $depend_on_amount = $rule_of_bonus['sale_quantity'];
                $bonus_type = $rule_of_bonus['bonus_type'];

                if ($number_instance->is_divisional($total_over_time,$depend_on_amount)){
                    $number_of_stage = floor($total_over_time / $depend_on_amount);
                }

                if ($bonus_type == "quantity"){

                    $result['bonus_quantity'] = $number_of_stage * $rule_of_bonus['amount'];
                    $result['bonus_amount'] = $result['bonus_quantity'] * ($this->assistant->number->amount($salary_per_hour));
                }
                else{
                    $result['bonus_amount'] = $number_of_stage * $rule_of_bonus['amount'];
                }

            }
            else{
                $bonus_type = $rule_of_bonus['bonus_type'];

                if ($bonus_type == "quantity"){
                    $result['bonus_quantity'] = $rule_of_bonus['amount'];
                    $result['bonus_amount'] = $result['bonus_quantity'] * ($this->assistant->number->amount($salary_per_hour));
                }
                else{
                    $result['bonus_amount'] = $rule_of_bonus['amount'];
                }
            }
        }
        return $result;
    }

    public function form_item_data_collection(){
        $pay_structure = new PayStructure($this->assistant->crud->connection);
        $pay_structure->update_properties($this->pay_structure_id);

        $this->service_hour = $pay_structure->service_hour;

        $salary_per_day = $pay_structure->basic_amount / 30;

        $gross_total = 0;
        $manual_items = (new ArrayAction())->query_in_array($pay_structure->items,array(
            "cost_type" => "manual"
        ),true);

        $basic_items = (new ArrayAction())->query_in_array($pay_structure->items,array(
            "cost_type" => "basic"
        ),true);
        $gross_items = (new ArrayAction())->query_in_array($pay_structure->items,array(
            "cost_type" => "gross"
        ),true);

        $date_difference = $this->assistant->time->date_difference($this->start_date,$this->end_date,"%a") + 1;

        if ($date_difference > 31){
            throw new Exception("Salary not allow upto 31 days at a time!");
        }

        $monthly_salary = 0;
        if ($date_difference >= 28){
            $monthly_salary = 1;
        }

        if ($monthly_salary){
            $this->items[] = array(
                "description" => "Basic",
                "amount" => $pay_structure->basic_amount
            );
        }
        else{
            $this->items[] = array(
                "description" => "Basic",
                "amount" => $date_difference * $salary_per_day
            );
        }


        $gross_total += $pay_structure->basic_amount;

        foreach ($manual_items as $item){

            if (!$monthly_salary){
                $item['amount'] = $item['amount'] / 30 * $date_difference;
            }

            $amount = $item['calculation_type'] == 'positive' ?  $item['amount'] : $this->assistant->number->negative_number($item['amount']);
            $this->items[] = array(
                "description" => $item['service_title'],
                "amount" => $amount
            );
            $gross_total += $amount;
        }

        foreach ($basic_items as $item){
            $amount = $this->assistant->number->amount((($monthly_salary ? $pay_structure->basic_amount : $salary_per_day * $date_difference) * $item['amount'])/100);
            $amount = $item['calculation_type'] == 'positive' ? $amount   : $this->assistant->number->negative_number($amount);
            $this->items[] = array(
                "description" => $item['service_title']." basic ".$item['amount']."%",
                "amount" => $amount
            );
            $gross_total += $amount;
        }

        if ($pay_structure->late_pay_off_rule_status){
            // late pay off
            $late_pay_off_rules = (new LatePayOffRule($this->assistant->crud->connection))->get_promotion_rules($this->pay_structure_id);
            $late_pay_off_calculation = $this->late_pay_off_calculation($late_pay_off_rules,$pay_structure->late_pay_off_rule_category,$pay_structure->basic_amount);

            $late_pay_off = $this->assistant->number->negative_number($late_pay_off_calculation['bonus_amount']);
            $this->items[] = array(
                "description" => "Late pay off - ".$late_pay_off_calculation['total_late']." day ",
                "amount" => $late_pay_off
            );
            $gross_total += $late_pay_off;
        }

        if ($pay_structure->early_out_pay_off_rule_status) {
            // early out pay off
            $early_out_pay_off_rules = (new EarlyOutPayOffRule($this->assistant->crud->connection))->get_promotion_rules($this->pay_structure_id);
            $early_out_pay_off_calculation = $this->early_out_pay_off_calculation($early_out_pay_off_rules, $pay_structure->early_out_pay_off_rule_category, $pay_structure->basic_amount);

            $early_out_pay_off = $this->assistant->number->negative_number($early_out_pay_off_calculation['bonus_amount']);
            $this->items[] = array(
                "description" => "Early out pay off - " . $early_out_pay_off_calculation['total_early_out'] . " day ",
                "amount" => $early_out_pay_off
            );
            $gross_total += $early_out_pay_off;
        }

        if ($pay_structure->over_time_pay_off_rule_status) {
            // early out pay off
            $over_time_pay_off_rules = (new OverTimePayOffRule($this->assistant->crud->connection))->get_promotion_rules($this->pay_structure_id);
            $over_time_pay_off_calculation = $this->over_time_calculation($over_time_pay_off_rules, $pay_structure->over_time_pay_off_rule_category, $pay_structure->basic_amount);
//
//            $this->assistant->print_line( $over_time_pay_off_calculation['total_over_time']);
//            throw new Exception('ffffffffffffffffffffffffffffffff');
            $over_time_pay_off = $over_time_pay_off_calculation['bonus_amount'];
            $this->items[] = array(
                "description" => "Over time - " . $over_time_pay_off_calculation['total_over_time'] . " hour ",
                "amount" => $over_time_pay_off
            );
            $gross_total += $over_time_pay_off;
        }

        foreach ($gross_items as $item){
            $amount = $this->assistant->number->amount(($gross_total * $item['amount'])/100);
            $amount = $item['calculation_type'] == 'positive' ? $amount   : $this->assistant->number->negative_number($amount);
            $this->items[] = array(
                "description" => $item['service_title']." gross ".$item['amount']."%",
                "amount" => $amount
            );

        }



        /// attendance bonus calculation
        if ($pay_structure->attendance_bonus_status){
            $expected_attendance_bonus_day = $pay_structure->attendance_bonus_day;

            if ($expected_attendance_bonus_day > 28 and $date_difference >= 28){
                $expected_attendance_bonus_day =  $date_difference;
            }

            $total_present = (new Attendance($this->assistant->crud->connection))->get_attendance_data(array(
                "start_date" => $this->start_date,
                "end_date" => $this->end_date,
                "include_event_type" => array("present","holiday"),
                "user_id" => $this->receiver_id,
                "in_out_time" => 0,
            ),true);

            if ($total_present >= $expected_attendance_bonus_day){
                $this->items[] = array(
                    "description" => "Attendance bonus"  ,
                    "amount" => $pay_structure->attendance_bonus_amount
                );
                $gross_total += $pay_structure->attendance_bonus_amount;
            }
        }






    }

    public function calculation(){
        $calculated_data = array(
            "net_payable_amount" => 0,
            "grand_total" => 0,
        );

        foreach ($this->items as $index => $item){
            $calculated_data['grand_total'] += $item['amount'];

        }

        $this->grand_total = $calculated_data['grand_total'];
        $this->net_payable_amount = floor($calculated_data['grand_total']);

        if ($this->net_payable_amount < 0){
            throw new Exception("Insufficient salary");
        }

        return $calculated_data;
    }


    public function form_data_collection($default = array()){

        $this->issue_date = $_REQUEST['issue_date'] ?? $this->issue_date;
        $this->receiver_id = $_REQUEST['receiver_id'] ?? $this->receiver_id;
        $this->reference_document_id = $_REQUEST['reference_document_id'] ?? $this->reference_document_id;
        $this->note = $_REQUEST['note'] ?? $this->note;
        $this->memo_number = $_REQUEST['memo_number'] ?? $this->memo_number;
        $this->start_date = $_REQUEST['start_date'] ?? $this->start_date;
        $this->end_date = $_REQUEST['end_date'] ?? $this->end_date;

        $this->issue_date = date("Y-m-d");

        if ($default){
            $this->receiver_id = $default['receiver_id'] ?? $this->receiver_id;
        }
        $profile_instance = new Admin($this->assistant->crud->connection);
        $profile_instance->basic_update_properties($this->receiver_id);
        if ($profile_instance->pay_structure_template_id){
            $this->pay_structure_id = $profile_instance->pay_structure_template_id;
        }
        else{
            $this->pay_structure_id = (new PayStructure($this->assistant->crud->connection))->get_structure_id_by_designation($profile_instance->designation_id);

        }

        if (!$this->pay_structure_id){
            throw new Exception("Pay structure not assign for this admin - ".$profile_instance->name);
        }
        return true;
    }

    public function generate_financial_accounts(){
        $array_instance = new ArrayAction();
        $setting_instance = new Setting($this->assistant->crud->connection);
        $setting_instance->update_property();
        $accounts_manager_instance = new AccountsManager($this->assistant->crud->connection,$this->document_id,$setting_instance->business_type_id,$this->assistant->client->logged_branch_id(),$this->document_type_option_id);

        $get_accounts_information = (new AccountHead($this->assistant->crud->connection))->get_selected_accounts_heads($this->account_ids);

        foreach ($this->items as $item){
            // item account entry
            $accounts_manager_instance->add_registry(160,$this->receiver_id,'',$item['amount'],"Salary item ".$item['description'],'','',0);


        }

        return $accounts_manager_instance->execute();
    }




    public function save_salary_items(){

        $salary_item_instance = new SalaryItem($this->assistant->crud->connection);
        $salary_item_instance->document_id = $this->document_id;
        foreach ($this->items as $item){
            if ($item['amount']){
                $salary_item_instance->description = $item['description'];
                $salary_item_instance->amount = $item['amount'];
                $salary_item_instance->create();
            }

        }

        return true;
    }

    public function save_salary_sheet(){
        $_REQUEST['admin'] = $this->receiver_id;
        $_REQUEST['designation'] = 0;
        $_REQUEST['active'] = 1;
        return (new SalarySheet($this->assistant->crud->connection))->add();
    }



    public function add(){
        $debugger_instance = new Debugger();
        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }
            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();

            $this->is_exist($this->start_date,$this->end_date,$this->receiver_id);

            $this->form_item_data_collection();
            $this->calculation();

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){

                $this->assistant->crud->connection = $transaction->connection;

                if (!$this->reference_document_id){
                    $save_salary_sheet = $this->save_salary_sheet();
                    if (!$save_salary_sheet->status){
                        $debugger_instance->merge_issues_from_other($save_salary_sheet);
                    }
                    else{
                        $this->reference_document_id = $save_salary_sheet->data['id'];
                    }
                }


                $document_instance = new Document($this->assistant->crud->connection);
                $document_info = $document_instance->create_document($this->document_type_id,$this->document_type_option_id,$this->assistant->client->logged_branch_id(),$this->receiver_id);
                $this->document_id = $document_info->document_id;


                /// save bill Salary information
                $this->create();

                //save Salary items information
                $this->save_salary_items();

                // save document profs
                $image_upload = $this->save_images();
                if (!$image_upload->status){
                    $debugger_instance->merge_issues_from_other($image_upload);
                }

                /// save financial accounts entries
                $generate_accounts = $this->generate_financial_accounts();
                if (!$generate_accounts->status){
                    $debugger_instance->merge_issues_from_other($generate_accounts);
                }

                $this->save_activity($this->document_id,"add");

                $debugger_instance->add_property("document_id",$this->document_id);
                if (!$debugger_instance->issue_found()){
                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                }

            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
            },$this->assistant->crud->connection);

        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }

        if ($debugger_instance->status){

            $debugger_instance->data = $this->get_basic($this->document_id);
        }

        return $debugger_instance;
    }




    public function edit_form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'document_id' => 'required',
        ];

        $validation = $validation_instance->validate($rules,array(

        ));
        if (!$validation->status){
            $debugger_instance->messages = $validation->messages;
        }
        else{
            $debugger_instance->status = 1;
        }

        return $debugger_instance;
    }

    public function edit_form_data_collection(){
        $this->note = $_REQUEST['note'] ?? $this->note;
        $this->memo_number = $_REQUEST['memo_number'] ?? $this->memo_number;
        $this->document_id = $_REQUEST['document_id'] ?? $this->document_id;
        return true;
    }


    public function edit_basic(){
        return $this->assistant->crud->modifier("salaries","where document_id = :document_id",array(
            "updates" => array(
                "note" => $this->note,
            ),
            "condition_data" => array(
                ":document_id" => $this->document_id
            )
        ));
    }

    public function edit(){
        $debugger_instance = new Debugger();
        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->edit_form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }
            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->edit_form_data_collection();


            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){

                $this->assistant->crud->connection = $transaction->connection;


                /// update invoice sale information
                $this->edit_basic();
                (new DocumentNote($this->assistant->crud->connection))->save_note($this->document_id,$this->issue_date,$this->note);

                // save document profs
                $image_upload = $this->save_images();
                if (!$image_upload->status){
                    $debugger_instance->merge_issues_from_other($image_upload);
                }

                $this->save_activity($this->document_id,"edit");

                $debugger_instance->add_property("document_id",$this->document_id);
                if (!$debugger_instance->issue_found()){
                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                    $debugger_instance->add_message("Updated");
                }

            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
            },$this->assistant->crud->connection);

        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }

        return $debugger_instance;
    }

    public function salary_payment($document_id){
        $debugger = new Debugger();
        $original_branch_id = $this->assistant->client->logged_branch_id();
        try{
            $this->update_properties($document_id);

            $document_instance = new Document($this->assistant->crud->connection);
            $document_instance->update_properties($document_id);
            $_REQUEST['amount'] = $this->get_net_payable_amount();

            $this->assistant->client->set_logged_branch($document_instance->branch_id);
            $payment = (new Payment())->add();
            if (!$payment->status){
                $debugger->merge_issues_from_other($payment);
            }
            else{
                $debugger->status = 1;
                $debugger->add_message("Payment done");
            }

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        $this->assistant->client->set_logged_branch($original_branch_id);

        return $debugger;
    }

    public function bulk_salary_payment(){
        $debugger = new Debugger();
        $original_branch_id = $this->assistant->client->logged_branch_id();
        try{
            $document_ids = $_REQUEST['document_ids'] ?? array();

            $document_instance = new Document($this->assistant->crud->connection);

            foreach ($document_ids as $document_id){
                $this->update_properties($document_id);

                $document_instance->update_properties($document_id);
                $_REQUEST['amount'] = $this->get_net_payable_amount();
                $_REQUEST['document_id'] = $document_id;

                $this->assistant->client->set_logged_branch($document_instance->branch_id);
                $payment = (new Payment())->add();
                if (!$payment->status){
                    $debugger->merge_issues_from_other($payment);
                    return $debugger;
                }

            }

            if (!$debugger->issue_found()){
                $debugger->add_message("All payment done");
                $debugger->status = 1;

            }


        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }
        $this->assistant->client->set_logged_branch($original_branch_id);

        return $debugger;
    }



    public function delete($document_id){
        $debugger = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use($document_id,&$debugger){
                $this->assistant->crud->connection = $transaction->connection;

                $this->update_properties($document_id);

                $document_instance = new Document($this->assistant->crud->connection);
                $document_instance->update_properties($document_id);

                $delete_accounts_adjustment = (new AccountsDeleteAdjustment($this->assistant->crud->connection,$document_id,$document_instance->branch_id,$document_instance->type_option))->execute();

                if (!$delete_accounts_adjustment->status){
                    $debugger->merge_issues_from_other($delete_accounts_adjustment);
                }
                else{
                    $document_instance->delete($document_id);
                    $this->save_activity($document_id,"delete");
                }
                $debugger->add_property('document_id',$document_id);
                $debugger->add_property('description',$document_instance->member_id);



                if (!$debugger->issue_found()){
                    $transaction->status = 1;
                    $debugger->status = 1;
                    $debugger->add_message("Delete successful");
                }

            },function ($transaction) use(&$debugger){
                $debugger->add_error($transaction->error);
            },$this->assistant->crud->connection);

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        return $debugger;
    }

    public function paid_amount_increment($amount,$document_id){
        return $this->assistant->crud->modifier("salaries","total_paid_amount = total_paid_amount + :amount where document_id = :document_id",array(
            ":amount" => $amount,
            ":document_id" => $document_id
        ));

    }

    public function assign_payment_status($document_id){
        $this->update_properties($document_id);
        $status = 0;

        $net_payable_amount = $this->get_net_payable_amount();

        if ($net_payable_amount <= 0){
            $status = 1;
        }
        else if ($net_payable_amount > 0 and $this->total_paid_amount > 0){
            $status = 2;
        }

        (new Document($this->assistant->crud->connection))->update_payment_status($document_id,$status);

        return $status;

    }

    public function update_reconciliation_status($document_id,$status){
        return $this->assistant->crud->modifier("salaries","where document_id = :document_id",array(
            "updates" => array(
                "bank_reconciliation" => $status
            ),
            "condition_data" => array(
                ":document_id" => $document_id
            )
        ));
    }
}