<?php


namespace app\common\model\base;

class DataItem extends A3Mall{

    protected $type = [
        "id"=>"integer",
        "pid"=>"integer",
        "sort"=>"integer",
        "target"=>"integer",
        "status"=>"integer"
    ];

    public function setNameAttr($value){
        return strip_tags(trim($value));
    }

    public function setUrlAttr($value){
        return strip_tags(trim($value));
    }

    public function setPhotoAttr($value){
        return strip_tags(trim($value));
    }


}