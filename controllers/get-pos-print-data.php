<?php
    require_once "../define.php";
    require_once(PROJECT_ROOT.'controllers/packages/vendor/autoload.php');

    use Mike42\Escpos\PrintConnectors\RawbtPrintConnector;
    use Mike42\Escpos\Printer;
    use Mike42\Escpos\EscposImage;
    use Mike42\Escpos\PrintConnectors\FilePrintConnector;
    use Mike42\Escpos\CapabilityProfile;
    use Mike42\Escpos\PrintConnectors\DummyPrintConnector;
    use Mike42\Escpos\PrintConnectors\CupsPrintConnector;
    use Mike42\Escpos\PrintConnectors\NetworkPrintConnector;
    use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;

    $assistant = new CommonAssistant();
    $debugger = new Debugger();

    if (isset($_REQUEST['document_id'])){
        $document_id = $_REQUEST['document_id'];
        $debugger->data['order_info'] = (new Sale($assistant->crud->connection))->get_sale_document($document_id);
        $branch_instance = new Branch();
        $branch_instance->update_properties($debugger->data['order_info']['branch_id']);
        $debugger->data['branch_info'] = $branch_instance->get_branch();
        $settings = new Setting($assistant->crud->connection);
        $settings->update_property();
        $settings->update_pos_print_view_property();
        $debugger->data['software_info'] = $settings->get_all_setting();

        $user_settings = new SettingsByProfile($assistant->crud->connection);
        $user_settings->update_property();
        $debugger->data['user_settings'] = $user_settings->get_all_setting();
        $debugger->status = 1;
    }
    else{
        $debugger->add_message("Order id undefined");
    }

    echo json_encode($debugger);


?>