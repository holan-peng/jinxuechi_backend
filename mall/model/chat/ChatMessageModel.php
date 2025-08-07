<?php


namespace mall\model\chat;

use mall\utils\Tool;
use mall\model\Model;

class ChatMessageModel extends Model {

    protected $name = "chat_message";
    protected $type = [
        "id"                => "integer",
        "send_type"         => "integer",
        "service_id"       => "integer",
        "user_id"           => "integer",
        "is_read"           => "integer",
        "goods_id"          => "integer",
        "sku_id"            => "integer",
        "order_id"          => "integer",
        "create_time"       => "integer"
    ];

    public function getList($condition=[],$size=10){
        $count = $this->where($condition)->count();
        $data = $this->where($condition)->order('id','desc')->paginate($size);

        $list = array_map(function ($res){
            if($res["send_type"] == 1){
                $res["send_name"] = getUserName($res);
            }else{
                if($res["servicer_id"] == 0){
                    $res["send_name"] = "客服";
                }else{
                    $row = ChatServiceModel::where("id",$res["servicer_id"])->find();
                    $res["send_name"] = !empty($row["nickname"]) ? $row["nickname"] : "客服";
                }
            }

            if($res["send_type"] == 1){
                if($res["servicer_id"] == 0){
                    $res["to_name"] = "客服";
                }else{
                    $row = ChatServiceModel::where("id",$res["servicer_id"])->find();
                    $res["to_name"] = !empty($row["nickname"]) ? $row["nickname"] : "客服";
                }
            }else{
                $res["to_name"] = getUserName($res);
            }
            $res['format_create_time'] = date("Y-m-d H:i:s",$res['create_time']);
            return $res;
        },$data->items());

        return [
            "count"=>$count,
            "data"=>$list
        ];
    }

    public function setTypeAttr($value){
        return strip_tags(trim($value));
    }

    public function setContentAttr($value){
        return Tool::editor($value);
    }

}