<?php

namespace app\common\model\statistics;

use app\common\model\base\A3Mall;

class SearchGoods extends A3Mall {

    protected $name = "statistics_search_goods";

    protected $type = [
        "id"=>"integer",
        "goods_id"=>"integer",
        "referer"=>"integer",
        "type"=>"integer",
        "create_time"=>"integer",
    ];

    public function setNameAttr($value){
        return strip_tags(trim($value));
    }

}