<?php


namespace mall\model\chat;

use mall\model\Model;

class ChatServiceModel extends Model {

    protected $name = "chat_service";
    protected $type = [
        "id"                => "integer",
        "online"            => "integer",
        "is_del"            => "integer",
        "create_time"       => "integer",
        "delete_time"       => "integer",
        "last_online_time"  => "integer"
    ];

    public function getList($condition=[],$size=10){
        $count = $this->where($condition)->count();
        $data = $this->where($condition)->order('id','desc')->paginate($size);

        $list = array_map(function ($res){
            $res['format_last_online_time'] = date("Y-m-d H:i:s",$res['last_online_time']);
            return $res;
        },$data->items());

        return [
            "count"=>$count,
            "data"=>$list
        ];
    }

    public function setUsernameAttr($value){
        return strip_tags($value);
    }

    public function setPasswordAttr($value){
        return strip_tags($value);
    }

    public function setNicknameAttr($value){
        return strip_tags($value);
    }

    public function setAvatarAttr($value){
        return strip_tags(trim($value));
    }

    public function setConfigAttr($value){
        return strip_tags(trim($value));
    }

}