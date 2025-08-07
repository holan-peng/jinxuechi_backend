<?php


namespace app\common\model\promotion;

use app\common\model\base\A3Mall;

class PriceItem extends A3Mall {

    protected $name = "promotion_price_item";

    protected $type = [
        "id"=>"integer",
        "pid"=>"integer",
        "group_id"=>"integer",
        "price"=>"float",
    ];
}