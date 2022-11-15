<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/7/2021
 * Time: 9:00 AM
 */

class EcommerceOtherSetting extends Setting
{
    public $about_page_seo;

    public $about_page_custom_price_logo;

    public $about_page_banner_bg;
    public $about_page_socials;
    public $about_page_brand_heading;

    public function __construct($connection = null)
    {
        parent::__construct($connection);

        $this->about_page_seo = array(
            "title" => "title",
            "content" => "",
            "image" => "",
            "keywords" => "",
        );




        $this->about_page_socials = array(
            "facebook" => "",
            "twitter" => "",
            "linkedin" => "",
            "youtube" => ""
        );


        $this->about_page_banner_bg = "static/app/assets/img/default/no-image.png";


    }
    function update_about_page_property(){
        $default_setting = $this->assistant->crud->object_vars_by_model(new System\Setting\Model\AboutPageSettingPropertyView(),$this);
        return $this->property_updater($default_setting);
    }

    function get_about_page_setting(){
        return array_merge(
            $this->assistant->crud->object_vars_by_model(new System\Setting\Model\AboutPageSettingPropertyView(),$this)
        );
    }


    public function page_data(){
        $debugger = new Debugger();

        $debugger->add_property('qna',array());
        $debugger->add_property('brands',(new EcommercePageBrand($this->assistant->crud->connection))->get_brands());

        $this->update_about_page_property();

        $debugger->add_property('software_info',$this->get_about_page_setting());

        return $debugger;
    }

    public function update_seo(){
        $debugger = new Debugger();
        $image_path = $_REQUEST['before_image'] ?? '';
        $image_upload = (new FileAction())->image_uploader("image","about page seo");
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
        $_REQUEST['type'] = "software_about_page_seo";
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
        $image_upload = (new FileAction())->image_uploader("image","about page logo");
        if ($image_upload->status){
            $image_path = $image_upload->data['file_path'];
        }

        $debugger->data = $image_path;

        // description update
        $_REQUEST['type'] = "software_about_page_custom_price_logo";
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
        $_REQUEST['type'] = "software_about_page_brand_heading";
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

        $_REQUEST['type'] = "software_about_page_socials";
        $_REQUEST['value'] = json_encode($debugger->data);


        $update = $this->update_from_request();
        if ($update->status){
            $debugger->add_message('Changed has been saved');
            $debugger->status = 1;

        }

        return $debugger;

    }





}