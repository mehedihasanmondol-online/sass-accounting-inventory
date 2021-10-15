<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/31/2021
 * Time: 10:21 AM
 */

class Document
{
    public $model;
    public $assistant;

    use \App\Document\Model\DocumentTrait;

    public function __construct($connection=null)
    {
        $this->model = new App\Document\Model\Document();
        $this->assistant = new CommonAssistant($connection);
    }
    public function update_properties($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Document\Model\DocumentView());
        $sql = "
        where documents.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        $result = $this->assistant->crud->retriever("documents",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;

    }

    public function create(){
        //save document
        $this->assistant->crud->creator("documents",$this->assistant->crud->prepare_insert_data($this->model,$this));

        $this->id = $this->assistant->crud->last_insert_id();
    }


    public function create_document($document_type_id,$document_type_option_id,$branch_id,$receiver_id){
        $array_instance = new ArrayAction();
        $string_instance = new StringAction();

        $id_maker_instance = new IdMaker($this->assistant->crud->connection);
        $member_id_maker_instance = new MemberIdMaker($this->assistant->crud->connection);

        $prefix = "";
        $id_type_name = $document_type_id.$document_type_option_id;
        $document_type_info = null;
        if ($document_type_id == 1){
            $document_type_info = (new InvoiceType())->get_meta();
        }
        elseif($document_type_id == 2){
            $document_type_info = (new BillType())->get_meta();
        }
        elseif($document_type_id == 3){
            $document_type_info = (new RequisitionType())->get_meta();
        }
        elseif($document_type_id == 4){
            $document_type_info = (new ManufactureType())->get_meta();
        }
        elseif($document_type_id == 5){
            $document_type_info = (new ReceiptType())->get_meta();
        }
        elseif($document_type_id == 6){
            $document_type_info = (new OpeningBalanceType())->get_meta();
        }
        elseif($document_type_id == 7){
            $document_type_info = (new PaymentType())->get_meta();
        }
        elseif($document_type_id == 8){
            $document_type_info = (new TransferType())->get_meta();
        }




        if ($document_type_info){

            $name = $document_type_info['name'];
            $type_option = $array_instance->query_in_array($document_type_info['options'],array(
                'id' => $document_type_option_id
            ));
            if ($type_option){
                $name .= " ".$type_option['name'];
            }
            $prefix = $string_instance->short_form_of_sentence($name);
        }

        /// new member id prefix add dynamically
        $member_id_maker_instance->member_id_prefix[$id_type_name] = $prefix;

        $id_maker_instance->create("document",$this->assistant->client->logged_user_row_id(),$this->assistant->client->logged_user_row_id(),$document_type_option_id);
        $member_id_maker_instance->create($id_type_name,$this->assistant->client->logged_user_row_id(),$this->assistant->client->logged_user_row_id());

        /// prepare data for document
        $this->branch_id = $branch_id;
        $this->receiver_id = $receiver_id;
        $this->creator_id = $this->assistant->client->logged_user_id();
        $this->member_id = $member_id_maker_instance->generated_id;
        $this->document_id = $id_maker_instance->generated_id;
        $this->type = $document_type_id;
        $this->type_option = $document_type_option_id;
        $this->time = $this->assistant->time->current_time_stamp();
        $this->active = 1;
        $this->create();

        return new DocumentMeta($id_maker_instance->generated_id,$member_id_maker_instance->generated_id);
    }
    public function document_type_option_info($document_type_id,$document_type_option_id){
        $array_instance = new ArrayAction();
        $document_type_info = null;
        if ($document_type_id == 1){
            $document_type_info = (new InvoiceType())->get_meta();
        }
        elseif($document_type_id == 2){
            $document_type_info = (new BillType())->get_meta();
        }
        elseif($document_type_id == 3){
            $document_type_info = (new RequisitionType())->get_meta();
        }
        elseif($document_type_id == 4){
            $document_type_info = (new ManufactureType())->get_meta();
        }
        elseif($document_type_id == 5){
            $document_type_info = (new ReceiptType())->get_meta();
        }
        elseif($document_type_id == 6){
            $document_type_info = (new OpeningBalanceType())->get_meta();
        }
        elseif($document_type_id == 7){
            $document_type_info = (new PaymentType())->get_meta();
        }
        elseif($document_type_id == 8){
            $document_type_info = (new TransferType())->get_meta();
        }



        $type_name = "";
        $type_label = "";
        $type_option_name = "";
        $type_option_label = "";
        if ($document_type_info){
            $type_name = $document_type_info['name'];
            $type_label = $document_type_info['label'];

            $type_option = $array_instance->query_in_array($document_type_info['options'],array(
                'id' => $document_type_option_id
            ));
            if ($type_option){
                $type_option_name = $type_option['name'];
                $type_option_label = $type_option['label'];
            }

        }
        return new DocumentTypeOptionInfoMeta($type_name,$type_option_name,$type_label,$type_option_label);
    }
    public function update_delivery_status($document_id,$status){
        return $this->assistant->crud->modifier("documents","where document_id = :document_id",array(
            "updates" => array(
                "delivery_status" => $status
            ),
            "condition_data" => array(
                ":document_id" => $document_id
            )
        ));
    }
    public function update_check_status($document_id,$status){
        return $this->assistant->crud->modifier("documents","where document_id = :document_id",array(
            "updates" => array(
                "check_status" => $status
            ),
            "condition_data" => array(
                ":document_id" => $document_id
            )
        ));
    }
    public function update_payment_status($document_id,$status){
        return $this->assistant->crud->modifier("documents","where document_id = :document_id",array(
            "updates" => array(
                "payment_status" => $status
            ),
            "condition_data" => array(
                ":document_id" => $document_id
            )
        ));
    }
    public function update_requisition_status($document_id,$status){
        return $this->assistant->crud->modifier("documents","where document_id = :document_id",array(
            "updates" => array(
                "requisition_status" => $status
            ),
            "condition_data" => array(
                ":document_id" => $document_id
            )
        ));
    }


    public function delete($document_id){
        $this->update_properties($document_id);
        if ($this->active == 2){
            throw new Exception("Document already deleted");
        }
        return $this->assistant->crud->modifier("documents","where document_id = :document_id",array(
            "updates" => array(
                "active" => 2
            ),
            "condition_data" => array(
                ":document_id" => $document_id
            )
        ));
    }


    public function document_maintainer_info($receiver_id,$creator_id,$check_user_id,$sale_person_id){
        $data = array(
            "receiver_company_name" => "",
            "receiver_company_bangla_name" => "",
            "receiver_contact_person" => "",
            "receiver_mobile_number" => "",
            "receiver_address" => "",
            "receiver_address_in_english" => "",

            "sender_company_name" => "",
            "sender_company_bangla_name" => "",
            "sender_contact_person" => "",
            "sender_mobile_number" => "",
            "sender_address" => "",


            "sale_person_name" => "",
            "sale_person_mobile" => "",

            "check_user_name" => "",
            "check_user_signature" => "",
            "check_user_signature_switch" => 0,

            "creator_user_name" => "",
            "creator_user_signature" => "",
            "creator_user_signature_switch" => 0,

        );

        if ($sale_person_id){
            $data = array_merge($data,(new Profile($this->assistant->crud->connection))->get_document_sale_person($sale_person_id));
        }
        if ($check_user_id){
            $data = array_merge($data,(new Profile($this->assistant->crud->connection))->user_document_check_info($check_user_id));
        }
        if ($creator_id){
            $data = array_merge($data,(new Profile($this->assistant->crud->connection))->user_document_creator_info($creator_id));
        }
        if ($receiver_id){
            $id_information_instance = new IdInformation();
            $id_type_name = $id_information_instance->id_type_name($receiver_id);
            if ($id_type_name == "customer"){
                $data = array_merge($data,(new Customer($this->assistant->crud->connection))->customer_document_data($receiver_id));
            }
            else{
                $data = array_merge($data,(new Vendor($this->assistant->crud->connection))->vendor_document_data($receiver_id));
            }

        }
        return $data;

    }


}