<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/7/2021
 * Time: 9:00 AM
 */

class AboutPageSetting extends Setting
{
    public $about_page_seo;
    public $about_page_rsc;
    public $about_page_custom_price_logo;
    public $about_page_thread;
    public $about_page_price_info;
    public $about_page_banner_bg;
    public $about_page_socials;
    public $about_page_footer_links;
    public $about_page_brand_heading;
    public $about_page_call_to_action;

    public function __construct($connection = null)
    {
        parent::__construct($connection);

        $this->about_page_seo = array(
            "title" => "title",
            "content" => "",
            "image" => "",
            "keywords" => "",
        );

        $this->about_page_rsc = array(
            "first_line" => "first_line",
            "second_line" => "",
            "third_line" => "",
            "fourth_line" => "",
            "video_link" => "",
            "third_line_icon" => "",
            "third_line_icon_title" => "",
            "video_title" => "video_title",
        );

        $this->about_page_price_info = array(
            "price_plan_heading" => "Price plan heading",
            "default_price_dialog" => "Default price dialog",
            "custom_price_dialog" => "Custom price dialog",
            "default_price_description" => "Default price description",
            "custom_price_button" => "Custom price button",

        );
        $this->about_page_thread = array(
            "heading" => " heading",
            "description" => " description",
            "button_name" => " button_name",
            "button_link" => " button_link",
            "image" => "",

        );


        $this->about_page_socials = array(
            "facebook" => "",
            "twitter" => "",
            "linkedin" => "",
            "youtube" => ""
        );
        $this->about_page_call_to_action = array(
            "heading" => "",
            "number" => "",
        );


        $this->about_page_banner_bg = "static/app/assets/img/default/no-image.png";
        $this->about_page_footer_links = array(
            "link_1" => array(
                "name" => "",
                "link" => ""
            ),
            "link_2" => array(
                "name" => "",
                "link" => ""
            ),
            "link_3" => array(
                "name" => "",
                "link" => ""
            ),
            "link_4" => array(
                "name" => "",
                "link" => ""
            ),
        );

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

        $debugger->add_property('features',(new AboutPageFeature($this->assistant->crud->connection))->get_features());
        $debugger->add_property('teams',(new AboutPageTeam($this->assistant->crud->connection))->get_teams());
        $debugger->add_property('price_facilities',(new AboutPagePriceFacility($this->assistant->crud->connection))->get_price_facilities());
        $debugger->add_property('qna',array());
        $debugger->add_property('brands',(new AboutPageBrand($this->assistant->crud->connection))->get_brands());
        $debugger->add_property('about_page_videos',(new AboutPageVideo($this->assistant->crud->connection))->get_videos());

        $this->update_about_page_property();

        $debugger->add_property('software_info',$this->get_about_page_setting());

        $debugger->add_property('price_calculation_data',array());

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
    public function update_thread(){
        $debugger = new Debugger();
        $image_path = $_REQUEST['before_image'] ?? '';
        $image_upload = (new FileAction())->image_uploader("image","about page thread");
        if ($image_upload->status){
            $image_path = $image_upload->data['file_path'];
        }

        $debugger->data = array(
            "heading" => $_REQUEST['heading'] ?? '',
            "description" => $_REQUEST['description'] ?? '',
            "button_name" => $_REQUEST['button_name'] ?? '',
            "button_link" => $_REQUEST['button_link'] ?? '',
            "image" => $image_path
        );

        // description update
        $_REQUEST['type'] = "software_about_page_thread";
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



    public function update_rsc(){ ///right side content = rsc
        $debugger = new Debugger();

        $debugger->data = array(
            "first_line" => $_REQUEST['first_line'] ?? '',
            "second_line" => $_REQUEST['second_line'] ?? '',
            "third_line" => $_REQUEST['third_line'] ?? '',
            "third_line_icon" => $_REQUEST['third_line_icon'] ?? '',
            "third_line_icon_title" => $_REQUEST['third_line_icon_title'] ?? '',
            "fourth_line" => $_REQUEST['fourth_line'] ?? '',
            "video_title" => $_REQUEST['video_title'] ?? '',
            "video_link" => $_REQUEST['video_link'] ?? ''
        );

        $_REQUEST['type'] = "software_about_page_rsc";
        $_REQUEST['value'] = json_encode($debugger->data);


        $update = $this->update_from_request();
        if ($update->status){
            $debugger->add_message('Changed has been saved');
            $debugger->status = 1;

        }

        return $debugger;

    }
    public function update_price_info(){
        $debugger = new Debugger();

        $debugger->data = array(
            "price_plan_heading" => $_REQUEST['price_plan_heading'] ?? '',
            "default_price_dialog" => $_REQUEST['default_price_dialog'] ?? '',
            "default_price_description" => $_REQUEST['default_price_description'] ?? '',
            "custom_price_dialog" => $_REQUEST['custom_price_dialog'] ?? '',
            "custom_price_button" => $_REQUEST['custom_price_button'] ?? ''
        );

        $_REQUEST['type'] = "software_about_page_price_info";
        $_REQUEST['value'] = json_encode($debugger->data);


        $update = $this->update_from_request();
        if ($update->status){
            $debugger->add_message('Changed has been saved');
            $debugger->status = 1;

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

    public function update_call_to_action(){
        $debugger = new Debugger();

        $debugger->data = array(
            "heading" => $_REQUEST['heading'] ?? '',
            "number" => $_REQUEST['number'] ?? '',
        );

        $_REQUEST['type'] = "software_about_page_call_to_action";
        $_REQUEST['value'] = json_encode($debugger->data);


        $update = $this->update_from_request();
        if ($update->status){
            $debugger->add_message('Changed has been saved');
            $debugger->status = 1;

        }

        return $debugger;

    }




}