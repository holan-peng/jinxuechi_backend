<?php


namespace app\common\model\system;

use app\common\model\base\A3Mall;

class Purview extends A3Mall {

    protected $name = "system_purview";

    protected $type = [
        "id"=>"integer",
        "pid"=>"integer",
        "status"=>"integer"
    ];

    public function setNameAttr($value){
        return strip_tags(trim($value));
    }

    public function setModuleAttr($value){
        return strip_tags(trim($value));
    }

    public function setControllerAttr($value){
        return strip_tags(trim($value));
    }

    public function setMethodAttr($value){
        return strip_tags(trim($value));
    }

    public function setParamAttr($value){
        return strip_tags(trim($value));
    }

}