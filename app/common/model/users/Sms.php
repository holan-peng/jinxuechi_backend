<?php


namespace app\common\model\users;

use app\common\model\base\A3Mall;

class Sms extends A3Mall{

    protected $name = "users_sms";

    protected $type = [
        "id"=>"integer",
        "user_id"=>"integer",
        "status"=>"integer",
        "create_time"=>"integer"
    ];

    public function setMobileAttr($value){
        return strip_tags(trim($value));
    }

    public function setCodeAttr($value){
        return strip_tags(trim($value));
    }

}