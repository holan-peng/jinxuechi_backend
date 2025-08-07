<?php


namespace app\common\model\promotion;

use app\common\model\base\A3Mall;

class RegimentItem extends A3Mall {

    protected $name = "promotion_regiment_item";
    
    protected $type = [
        "id"=>"integer",
        "pid"=>"integer",
        "store_nums"=>"integer",
        "market_price"=>"float",
        "sell_price"=>"float",
        "cost_price"=>"float",
    ];

    public function setSpecKeyAttr($value){
        return strip_tags($value);
    }

}