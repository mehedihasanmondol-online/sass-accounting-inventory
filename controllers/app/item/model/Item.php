<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/16/2021
 * Time: 10:48 AM
 */

namespace App\Item\Model;


use System\Tag\Model\TagListView;

trait ItemTrait
{
    public $id = "";
    public $item_id = "";
    public $account_id = "";
    public $name = "";
    public $code = "";
    public $category_id = "";
    public $selling_price = "";
    public $purchase_price = "";
    public $offer_price = "";
    public $barcode = "";
    public $image = "";
    public $notification_switch = "";
    public $notification_amount = "";
    public $vat_type = "";
    public $vat_amount = "";
    public $default_unit_id = "";
    public $preview_unit_id = "";
    public $active = "";
    public $time = "";
    public $for_sale = "";
    public $for_purchase = "";
    public $service = "";
    public $tax_account_id = "";
    public $model_number = "";
    public $brand_id = "";
    public $group_id = "";
    public $bangla_item_name = "";
    public $promotion_status = "";
    public $promotion_start_time = "";
    public $promotion_end_time = "";
    public $promotion_category = "";
    public $member_id = "";
    public $country_of_origin = "";
    public $style = "";
    public $expire_day = "";
    public $weight_per_unit = "";
    public $short_description = "";
    public $description = "";
    public $video = "";
    public $url_name = "";
    public $delivery_time = "";
    public $warranty_day = "";
    public $warranty_switch = "";
    public $qrcode = "";
    public $parts_number = "";
    public $last_purchase_rate = "";
    public $last_purchase_extra_cost = "";
    public $bag_size = "";
    public $seo_tags = "";
    public $feature = "";

}

class Item{
    use ItemTrait;
}

class ItemSchema implements \ModelInterface{
    use ItemTrait;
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

class ItemView {
    use ItemTrait;
    public $category = "category_tag.tag as category";
    public $brand = "brand_tag.tag as brand";
    public $group_name = "group_tag.tag as group_name";
    public $default_unit_name = "default_unit_info.unit_name as default_unit_name";
    public function __construct()
    {
        $this->item_id = "items.item_id";
        $this->account_id = "items.account_id";
        $this->name = "items.name";
        $this->bangla_item_name = "items.bangla_item_name";
        $this->code = "items.code";
        $this->category_id = "items.category_id";
        $this->selling_price = "items.selling_price";
        $this->purchase_price = "items.purchase_price";
        $this->offer_price = "items.offer_price";
        $this->barcode = "items.barcode";
        $this->image = "items.image";
        $this->notification_switch = "items.notification_switch";
        $this->notification_amount = "items.notification_amount";
        $this->vat_type = "items.vat_type";
        $this->vat_amount = "items.vat_amount";
        $this->default_unit_id = "items.default_unit_id";
        $this->tax_account_id = "items.tax_account_id";
        $this->model_number = "items.model_number";
        $this->bag_size = "items.bag_size";
        $this->brand_id = "items.brand_id";
        $this->group_id = "items.group_id";
        $this->promotion_status = "items.promotion_status";
        $this->promotion_category = "items.promotion_category";
        $this->promotion_end_time = "items.promotion_end_time";
        $this->promotion_start_time = "items.promotion_start_time";
        $this->member_id = "items.member_id";
        $this->active = "items.active";
        $this->country_of_origin = "items.country_of_origin";
        $this->style = "items.style";
        $this->expire_day = "items.expire_day";
        $this->weight_per_unit = "items.weight_per_unit";
        $this->short_description = "items.short_description";
        $this->description = "items.description";
        $this->video = "items.video";
        $this->url_name = "items.url_name";
        $this->delivery_time = "items.delivery_time";
        $this->warranty_day = "items.warranty_day";
        $this->warranty_switch = "items.warranty_switch";
        $this->qrcode = "items.qrcode";
        $this->parts_number = "items.parts_number";
        $this->seo_tags = "items.seo_tags";
        $this->service = "items.service";
        $this->feature = "items.feature";

    }
}

class ItemSelectizeView extends Item{
    public $unit_name = "default_unit_info.unit_name";
    public $brand = "brand_tag.tag as brand_name";
    public $group_name = "group_tag.tag as group_name";
    public $category_name = "category_tag.tag as category_name";
    public function __construct()
    {
        $this->item_id = "items.item_id";
        $this->name = "items.name";
        $this->code = "items.code as item_code";
        $this->model_number = "items.model_number";
        $this->bag_size = "items.bag_size";
        $this->style = "items.style";
        $this->qrcode = "items.qrcode";
        $this->barcode = "items.barcode";
        $this->parts_number = "items.parts_number";
        $this->default_unit_id = "items.default_unit_id";
        $this->purchase_price = "items.purchase_price";
        $this->selling_price = "items.selling_price";
    }
}
class ItemSelectizeCloneView extends ItemSelectizeView{
    public function __construct()
    {
        parent::__construct();

        $this->delivery_time = "items.delivery_time";
        $this->selling_price = "items.selling_price";
        $this->purchase_price = "items.purchase_price";
        $this->category_id = "items.category_id";
        $this->brand_id = "items.brand_id";
        $this->group_id = "items.group_id";
        $this->expire_day = "items.expire_day";
        $this->country_of_origin = "items.country_of_origin";
        $this->weight_per_unit = "items.weight_per_unit";
    }
}

class ItemBasicView extends Item{
    public $unit_name = "default_unit_info.unit_name";
    public function __construct()
    {
        $this->item_id = "items.item_id";
        $this->name = "items.name";
        $this->category_id = "items.category_id";
    }
}

class ItemStyleTags extends TagListView {
    public function __construct()
    {
        parent::__construct();
        $this->tag = "items.style as tag";
        $this->id = "items.id";
        $this->type = "style";
    }

}

class ItemSearchKeyword extends Item{
    public function __construct()
    {
        $this->name = "items.name";
    }
}



class ItemBarcodeView extends Item{
    public $unit_name = "default_unit_info.unit_name";
    public $brand = "brand_tag.tag as brand_name";
    public $group_name = "group_tag.tag as group_name";
    public $category_name = "category_tag.tag as category_name";

    public function __construct()
    {
        $this->item_id = "items.item_id";
        $this->name = "items.name";
        $this->code = "items.code as item_code";
        $this->model_number = "items.model_number";
        $this->bag_size = "items.bag_size";
        $this->style = "items.style";
        $this->barcode = "items.barcode";
        $this->qrcode = "items.qrcode";
        $this->parts_number = "items.parts_number";
        $this->selling_price = "items.selling_price";
    }
}
class ItemBarcodeSetView extends ItemBarcodeView{
    public $set_name = "case when item_sets.id is null then 'unassigned_set' else item_sets.name end as set_name";
    public $set_qrcode = "case when item_sets.id is null then '' else item_sets.qrcode end as set_qrcode";
}

class ItemStockValueCommonField extends Item{
    public $unit_name = "default_unit_info.unit_name";
    public $brand = "brand_tag.tag as brand_name";
    public $group_name = "group_tag.tag as group_name";
    public $category_name = "category_tag.tag as category_name";

    public $total_assigned = "count(branch_items.id) as total_assigned";
    public $branch_item_id = "branch_items.branch_item_id";
    public $total_stock = " case when sum(stock_update.accural_balance) is null then 0 else  sum(stock_update.accural_balance) end as total_stock";
    public $stock_value = "sum(value_stock_update.accural_balance) as total_stock_value ";
    public $stock_alert_min = "item_stock_alerts.min as stock_alert_min";
    public $stock_alert_max = "item_stock_alerts.max as stock_alert_max";

    public function __construct()
    {
        $this->item_id = "items.item_id";
        $this->name = "items.name";
        $this->code = "items.code as item_code";
        $this->model_number = "items.model_number";
        $this->bag_size = "items.bag_size";
        $this->parts_number = "items.parts_number";
        $this->style = "items.style";
        $this->purchase_price = "items.purchase_price";
    }

}
class ItemStockValueView extends ItemStockValueCommonField{

}

class ItemSizeStockValueView extends ItemStockValueCommonField{

    public $size = "size_tag.tag as size";
    public $branch_item_size_id = "branch_item_sizes.branch_item_size_id";

    public function __construct()
    {
        parent::__construct();
    }
}

class ItemInventoryTypeStockValueView extends ItemStockValueCommonField{


    public $inventory_type = "inventory_type_tag.tag as inventory_type";
    public $branch_item_inventory_type_id = "branch_item_inventory_types.branch_item_inventory_type_id";
    public function __construct()
    {
        parent::__construct();
    }
}

class ItemSizeAndInventoryTypeStockValueView extends ItemStockValueCommonField{


    public $inventory_type = "inventory_type_tag.tag as inventory_type";
    public $size = "size_tag.tag as size";
    public $branch_item_inventory_type_id = "branch_item_inventory_types.branch_item_inventory_type_id";
    public $branch_item_size_id = "branch_item_sizes.branch_item_size_id";
    public function __construct()
    {
        parent::__construct();
    }
}

class ItemBatchStockValueView extends ItemStockValueCommonField{
    public $total_stock = " case when sum(document_base_stocks.stock) is null then 0 else  sum(document_base_stocks.stock) end as total_stock";
    public $document_base_total_stock = " case when sum(document_base_stocks.stock) is null then 0 else  sum(document_base_stocks.stock) end as document_base_total_stock";
    public $stock_value = "sum(document_base_stocks.stock * document_base_stocks.rate) as total_stock_value ";
    public $batch_name = "item_batches.batch as batch_name ";
    public $expire_date = "document_base_stocks.expire_date ";
}



class ItemDataTableView {
    use ItemTrait;
    public $brand = "brand_tag.tag as brand";
    public $group_name = "group_tag.tag as group_name";
    public $category = "category_tag.tag as category";
    public $rack = "case when rack_tag.id is null then 'Uncategorized' else rack_tag.tag end as rack";
    public function __construct()
    {
        $this->item_id = "items.item_id";
        $this->name = "items.name";
        $this->code = "items.code";
        $this->qrcode = "items.qrcode";
        $this->barcode = "items.barcode";
        $this->time = "items.time";
        $this->model_number = "items.model_number";
        $this->bag_size = "items.bag_size";
        $this->parts_number = "items.parts_number";
        $this->style = "items.style";

    }
}

class ItemDataTableEnrolmentView {
    use ItemTrait;
    public $brand = "brand_tag.tag as brand";
    public $stock = "branch_items.stock";
    public $group_name = "group_tag.tag as group_name";
    public $category = "category_tag.tag as category";
    public $rack = "case when rack_tag.id is null then 'Uncategorized' else rack_tag.tag end as rack";

    public function __construct()
    {
        $this->item_id = "items.item_id";
        $this->name = "items.name";
        $this->time = "items.time";
        $this->model_number = "items.model_number";
        $this->bag_size = "items.bag_size";
        $this->parts_number = "items.parts_number";
        $this->style = "items.style";
        $this->code = "items.code";
        $this->qrcode = "items.qrcode";

    }
}

class ItemConfigView {
    use ItemTrait;
    public function __construct()
    {
        $this->name = "items.name";
        $this->default_unit_id = "items.default_unit_id";
        $this->notification_switch = "items.notification_switch";
        $this->promotion_status = "items.promotion_status";
        $this->warranty_day = "items.warranty_day";
        $this->warranty_switch = "items.warranty_switch";

    }
}

class ItemSEOView {
    use ItemTrait;
    public function __construct()
    {
        $this->name = "items.name";
        $this->short_description = "items.short_description";
        $this->image = "items.image";
        $this->seo_tags = "items.seo_tags";

    }
}

class ItemSimpleView {
    use ItemTrait;
    public function __construct()
    {
        $this->item_id = "items.item_id";
        $this->name = "items.name";


    }
}

class ItemPropertyView extends ItemView {
    public $item_units = true;
    public $assigned_branches = true;
    public $promotion_rules = true;
    public $promotion_start_date = true;
    public $promotion_start_hour = true;
    public $promotion_end_date = true;
    public $promotion_end_hour = true;
    public $rack = true;
    public $rack_ids = true;
    public $size = true;
    public $size_ids = true;
    public $sizes = true;
    public $stock_alerts = true;
    public $inventory_type = true;
    public $inventory_type_ids = true;
    public $inventory_types = true;
    public $barcode_blob = true;
    public $qrcode_blob = true;
    public $images = true;

}

class ItemEcommercePropertyView extends ItemPropertyView {
    public $rating_info = true;


}

