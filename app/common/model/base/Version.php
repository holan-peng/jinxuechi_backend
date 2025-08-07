<?php


namespace app\common\model\base;

use mall\utils\Tool;

class Version extends A3Mall{

    public function getList($condition=[],$size=10,$page=1){
        $count = $this->where($condition)->count();
        $data = $this->where($condition)->paginate($size);

        return [
            "count"=>$count,
            "data"=>$data->items()
        ];
    }

}