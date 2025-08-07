<?php


namespace app\common\model\promotion;

use app\common\model\base\A3Mall;

class Price extends A3Mall {

    protected $name = "promotion_price";

    protected $type = [
        "id"=>"integer",
        "goods_id"=>"integer",
        "product_id"=>"integer",
        "create_time"=>"integer"
    ];

}