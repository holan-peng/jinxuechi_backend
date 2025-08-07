<?php


namespace app\common\model\base;

class Navigation extends A3Mall{

    protected $type = [
        "id"=>"integer",
        "pid"=>"integer",
        "sort"=>"integer",
        "target"=>"integer",
        "status"=>"integer"
    ];

    public function getList($condition=[],$size=10,$page=1){
        $count = $this->where($condition)->count();
        $data = $this->where($condition)->order('id','desc')->paginate($size);

        return [
            "count"=>$count,
            "data"=>$data->items()
        ];
    }

    public function setNameAttr($value){
        return strip_tags(trim($value));
    }

    public function setUrlAttr($value){
        return strip_tags(trim($value));
    }
}