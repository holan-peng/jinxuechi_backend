<?php


namespace app\common\model\users;

use app\common\model\base\A3Mall;

class Group extends A3Mall{

    protected $name = "users_group";

    protected $type = [
        "id"=>"integer",
        "discount"=>"float",
        "minexp"=>"integer",
        "maxexp"=>"integer"
    ];

    public function getList($condition=[],$size=10){
        $count = $this->where($condition)->count();
        $data = $this->where($condition)->paginate($size);

        return [
            "count"=>$count,
            "data"=>$data->items()
        ];
    }

    public function setNameAttr($value){
        return strip_tags(trim($value));
    }

}