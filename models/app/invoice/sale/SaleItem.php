<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/31/2021
 * Time: 4:57 PM
 */

namespace App\SaleItem\Model;

trait SaleItemTrait{
    public $id = "";
    public $document_id = "";
    public $branch_item_id = "";
    public $unit_id = "";
    public $quantity = "";
    public $flat_quantity = "";
    public $rate = "";
    public $line_total = "";
    public $vat = "";
    public $vat_amount = "";
    public $vat_type = "";
    public $grand_line_total = "";
    public $return_quantity = "";
    public $delivered_quantity = "";
    public $purchase_price_data = "";
    public $line_purchase_price = "";
    public $changed_quantity = "";
    public $canceled_quantity = "";
    public $bonus_quantity = "";
    public $bonus_amount = "";
    public $bonus_id = "";
    public $delivered_bonus_quantity = "";
}

class SaleItem
{
    use SaleItemTrait;
}

class SaleItemSchema implements \ModelInterface {
    use SaleItemTrait;
    public function get_schema(){
        /// to be continue when available time

//        $this->type = new \ModelFieldDesigner("type","30","varchar","index","");
//        $this->type_option = new \ModelFieldDesigner("type","30","varchar","index","");
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class SaleItemView extends SaleItem {
    public function __construct()
    {
        $this->document_id = "invoice_sale_items.document_id";
        $this->branch_item_id = "invoice_sale_items.branch_item_id";
        $this->unit_id = "invoice_sale_items.unit_id";
        $this->quantity = "invoice_sale_items.quantity";
        $this->flat_quantity = "invoice_sale_items.flat_quantity";
        $this->rate = "invoice_sale_items.rate";
        $this->line_total = "invoice_sale_items.line_total";
        $this->vat = "invoice_sale_items.vat";
        $this->grand_line_total = "invoice_sale_items.grand_line_total";
    }
}
