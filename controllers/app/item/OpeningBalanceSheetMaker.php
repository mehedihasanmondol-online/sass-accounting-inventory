<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 10/20/2021
 * Time: 3:39 PM
 */

class OpeningBalanceSheetMaker extends BranchItem
{
    public $headers = array(
        "name" ,
        "unit",
        "amount" ,
        "rate" ,
        "branch_id" ,
        "branch_item_id" ,
        "unit_id"
    );

    public function make_sheet(){

        $debugger = new Debugger();
        try{

            $onesheet = new \OneSheet\ExcelWriter();

            $boldHeader = (new OneSheet\Style\Style())->setFontBold();


            $branches = (new Branch($this->assistant->crud->connection))->all_type_branches()->data;
            foreach ($branches as $branch){
                $sheet_name = $branch['name']."_".$branch['type'];
                $onesheet->switchSheet($sheet_name)
                $items = $this->get_export_branch_items($branch['branch_id']);
                if ($items){
                    $onesheet->addRow($this->headers,$boldHeader);
                    foreach ($items as $item){
                        $row = array();
                        foreach ($this->headers as $key){
                            $row[] = $item[$key];
                        }
                        $onesheet->addRow($row);

                    }
                }


            }

            $onesheet->writeToFile(PROJECT_ROOT.'initializer/items-opening-balance-importer.xlsx');


        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
        }
        return $debugger;


    }
}