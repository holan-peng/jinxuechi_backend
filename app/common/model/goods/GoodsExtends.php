<?php


namespace app\common\model\goods;

use app\common\model\base\A3Mall;

class GoodsExtends extends A3Mall {

    protected $type = [
        "id"=>"integer",
        "goods_id"=>"integer"
    ];

    public function setAttributeAttr($value){
        return strip_tags(trim($value));
    }
}