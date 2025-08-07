<?php


namespace app\common\model\products;

use app\common\model\base\A3Mall;


class AttributeData extends A3Mall {

    protected $name = "products_attribute_data";

    protected $type = [
        "id"=>"integer",
        "pid"=>"integer",
        "sort"=>"integer"
    ];

    public function setValueAttr($value){
        return strip_tags(trim($value));
    }
}