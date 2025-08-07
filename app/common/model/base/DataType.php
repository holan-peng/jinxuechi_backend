<?php


namespace app\common\model\base;

class DataType extends A3Mall{

    protected $type = [
        "id"=>"integer",
        "type"=>"integer",
        "create_time"=>"integer"
    ];

    public function setNameAttr($value){
        return strip_tags(trim($value));
    }

    public function setSignAttr($value){
        return strip_tags(trim($value));
    }

    public function setDescriptionAttr($value){
        return strip_tags(trim($value));
    }

}