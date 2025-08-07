<?php

namespace app\common\model\statistics;

use app\common\model\base\A3Mall;

class Search extends A3Mall {

    protected $name = "statistics_search";

    protected $type = [
        "id"=>"integer",
        "num"=>"integer"
    ];

    public function setNameAttr($value){
        return strip_tags(trim($value));
    }

}