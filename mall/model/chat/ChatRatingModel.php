<?php


namespace mall\model\chat;

use mall\model\Model;

class ChatRatingModel extends Model {

    protected $name = "chat_rating";
    protected $type = [
        "id"            => "integer",
        "service_id"   => "integer",
        "user_id"       => "integer",
        "score"         => "integer",
        "creat_time"    => "integer"
    ];

    public function getList($condition=[],$size=10){
        $count = $this->where($condition)->count();
        $data = $this->where($condition)->order('id','desc')->paginate($size);

        $list = array_map(function ($res){
            $res["username"] = getUserName($res);
            $row = ChatServiceModel::where("id",$res["servicer_id"])->find();
            $res["servicer_name"] = !empty($row["nickname"]) ? $row["nickname"] : "客服";

            $res['format_create_time'] = date("Y-m-d H:i:s",$res['create_time']);
            return $res;
        },$data->items());

        return [
            "count"=>$count,
            "data"=>$list
        ];
    }

    public function setMsgAttr($value){
        return strip_tags(trim($value));
    }

}