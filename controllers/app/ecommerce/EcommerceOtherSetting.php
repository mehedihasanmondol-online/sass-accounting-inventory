<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/7/2021
 * Time: 9:00 AM
 */

class EcommerceOtherSetting extends Setting
{
    public $ecommerce_seo;
    
    public $ecommerce_logo;
    public $ecommerce_socials;
    public $ecommerce_assurance;
    public $ecommerce_brand_heading;
    public $ecommerce_login_banner;
    public $ecommerce_assurance_switch = 1;

    public function __construct($connection = null)
    {
        parent::__construct($connection);

        $this->ecommerce_seo = array(
            "title" => "title",
            "content" => "",
            "image" => "",
            "keywords" => "",
        );




        $this->ecommerce_socials = array(
            "facebook" => "",
            "twitter" => "",
            "linkedin" => "",
            "youtube" => ""
        );

        $this->ecommerce_assurance = array(
            "bonus" => array(
                "icon" => 'card_giftcard',
                "heading" => 'BONUS PLUS',
                "description" => 'Make fun of shopping and collect bonuses',
            ),
            "shipping" => array(
                "icon" => 'local_shipping',
                "heading" => 'FREE SHIPPING',
                "description" => 'Free shipping on all orders over $99',
            ),
            "guarantee" => array(
                "icon" => 'monetization_on',
                "heading" => 'MONEY BACK GUARANTEE',
                "description" => '30 Days money return guarantee',
            ),
            "support" => array(
                "icon" => 'history',
                "heading" => 'ONLINE SUPPORT 24/7',
                "description" => 'Call us: (+100) 123 456 7890',
            )
        );



        $this->ecommerce_logo = array(
            "image" => "",
            "image_switch" => 0,
            "text" => "Logo"
        );


    }

    function update_ecommerce_property(){
        $default_setting = $this->assistant->crud->object_vars_by_model(new System\Setting\Model\EcommercePageSettingPropertyView(),$this);
        return $this->property_updater($default_setting);
    }

    function get_ecommerce_setting(){
        return array_merge(
            $this->assistant->crud->object_vars_by_model(new System\Setting\Model\EcommercePageSettingPropertyView(),$this)
        );
    }


    public function page_data(){
        $debugger = new Debugger();
        $debugger->add_property('brands',(new EcommercePageBrand($this->assistant->crud->connection))->get_brands());

        $this->update_ecommerce_property();

        $debugger->add_property('software_info',$this->get_ecommerce_setting());

        return $debugger;
    }

    public function update_seo(){
        $debugger = new Debugger();
        $image_path = $_REQUEST['before_image'] ?? '';
        $image_upload = (new FileAction())->image_uploader("image","ecommerce page seo");
        if ($image_upload->status){
            $image_path = $image_upload->data['file_path'];
        }

        $debugger->data = array(
            "title" => $_REQUEST['title'] ?? '',
            "content" => $_REQUEST['content'] ?? '',
            "keywords" => $_REQUEST['keywords'] ?? '',
            "script" => $_REQUEST['script'] ?? '',
            "image" => $image_path
        );

        // description update
        $_REQUEST['type'] = "software_ecommerce_seo";
        $_REQUEST['value'] = json_encode($debugger->data);

        $update = $this->update_from_request();
        if ($update->status){
            $debugger->status = 1;
            $debugger->add_message('Changed has been saved');
        }

        return $debugger;

    }

    public function update_logo(){
        $debugger = new Debugger();
        $image_path = $_REQUEST['before_image'] ?? '';
        $image_upload = (new FileAction())->image_uploader("image","ecommerce page logo");
        if ($image_upload->status){
            $image_path = $image_upload->data['file_path'];
        }

        $debugger->data = $image_path;
        $debugger->data = array(
            "image" => $image_path,
            "text" => $_REQUEST['text'] ?? '',
            "image_switch" => $_REQUEST['active'] ?? 0,
        );
        $debugger->data['image_switch'] = intval($debugger->data['image_switch']);

        // description update
        $_REQUEST['type'] = "software_ecommerce_logo";
        $_REQUEST['value'] = json_encode($debugger->data);

        $update = $this->update_from_request();
        if ($update->status){
            $debugger->status = 1;
            $debugger->add_message('Changed has been saved');
        }

        return $debugger;

    }
    
    public function update_login_banner(){
        $debugger = new Debugger();
        $image_path = $_REQUEST['before_image'] ?? '';
        $image_upload = (new FileAction())->image_uploader("image","ecommerce page login_banner");
        if ($image_upload->status){
            $image_path = $image_upload->data['file_path'];
        }

        $debugger->data = $image_path;

        // description update
        $_REQUEST['type'] = "software_ecommerce_login_banner";
        $_REQUEST['value'] = $debugger->data;

        $update = $this->update_from_request();
        if ($update->status){
            $debugger->status = 1;
            $debugger->add_message('Changed has been saved');
        }

        return $debugger;

    }
    



    public function update_brand_heading(){
        $debugger = new Debugger();

        $debugger->data = $_REQUEST['heading'] ?? '';

        // description update
        $_REQUEST['type'] = "software_ecommerce_brand_heading";
        $_REQUEST['value'] = $debugger->data;

        $update = $this->update_from_request();
        if ($update->status){
            $debugger->status = 1;
            $debugger->add_message('Changed has been saved');
        }

        return $debugger;

    }


    public function update_socials(){
        $debugger = new Debugger();

        $debugger->data = array(
            "facebook" => $_REQUEST['facebook'] ?? '',
            "twitter" => $_REQUEST['twitter'] ?? '',
            "linkedin" => $_REQUEST['linkedin'] ?? '',
            "youtube" => $_REQUEST['youtube'] ?? '',
        );

        $_REQUEST['type'] = "software_ecommerce_socials";
        $_REQUEST['value'] = json_encode($debugger->data);


        $update = $this->update_from_request();
        if ($update->status){
            $debugger->add_message('Changed has been saved');
            $debugger->status = 1;

        }

        return $debugger;

    }
    public function update_assurance(){
        $debugger = new Debugger();


        foreach ($this->ecommerce_assurance as $feature => $option){
            $debugger->data[$feature] = $option;
            foreach ($option as $key => $value){
                $debugger->data[$feature][$key] = $_REQUEST[$feature][$key] ?? $value;
            }
        }

        $_REQUEST['type'] = "software_ecommerce_assurance";
        $_REQUEST['value'] = json_encode($debugger->data);

        $update = $this->update_from_request();


        $switch_update = $this->update_assurance_switch();
        if (!$switch_update->status){
            $debugger->add_message('Assurance switch update failed');
        }
        else{
            $debugger->add_property("ecommerce_assurance_switch",intval($switch_update->data));
        }

        if ($update->status){
            $debugger->add_message('Changed has been saved');
            $debugger->status = 1;

        }

        return $debugger;

    }

    public function update_assurance_switch(){
        $debugger = new Debugger();

        $debugger->data = $_REQUEST['active'] ?? 0;

        $_REQUEST['type'] = "software_ecommerce_assurance_switch";
        $_REQUEST['value'] = $debugger->data;


        $update = $this->update_from_request();
        if ($update->status){
            $debugger->add_message('Changed has been saved');
            $debugger->status = 1;

        }

        return $debugger;

    }







}