<?php


namespace app\common\model\products;

use app\common\model\base\A3Mall;


class ModelData extends A3Mall {

    protected $name = "products_model_data";

    protected $type = [
        "id"=>"integer",
        "pid"=>"integer",
        "type"=>"integer",
        "sort"=>"integer"
    ];

    public function setNameAttr($value){
        return strip_tags(trim($value));
    }

    public function setValueAttr($value){
        return strip_tags(trim($value));
    }

}