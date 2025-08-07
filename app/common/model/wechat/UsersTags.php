<?php

namespace app\common\model\wechat;

use app\common\model\base\A3Mall;

class UsersTags extends A3Mall {

    protected $name = "wechat_users_tags";

    protected $type = [
        "id"=>"integer",
        "count"=>"integer"
    ];

    public function setAppidAttr($value){
        return strip_tags(trim($value));
    }

    public function setNameAttr($value){
        return strip_tags(trim($value));
    }

}