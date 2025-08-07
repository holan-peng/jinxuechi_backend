<?php


namespace app\common\model\custom;

use app\common\model\base\A3Mall;

class PagesType extends A3Mall{

    protected $type = [
        "id"=>"integer",
        "status"=>"integer"
    ];

    public function setTypeAttr($value){
        return strip_tags(trim($value));
    }

    public function setNameAttr($value){
        return strip_tags(trim($value));
    }

}