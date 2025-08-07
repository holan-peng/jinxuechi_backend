<?php


namespace app\common\model\users;

use app\common\model\base\A3Mall;

class Bonus extends A3Mall {

    protected $name = "users_bonus";

    protected $type = [
        "id"=>"integer",
        "user_id"=>"integer",
        "order_id"=>"integer",
        "bonus_id"=>"integer",
        "type"=>"integer",
        "used_time"=>"integer",
        "status"=>"integer",
        "create_time"=>"integer"
    ];

    public function setNameAttr($value){
        return strip_tags(trim($value));
    }

    public function getStartTimeAttr($value){
        return date("Y-m-d H:i:s",$value);
    }

    public function getEndTimeAttr($value){
        return date("Y-m-d H:i:s",$value);
    }

}