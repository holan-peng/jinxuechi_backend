<?php

namespace mall\basic;

use mall\library\wechat\chat\WeChat;
use think\facade\Db;

class WechatTemplate {

    public static function refund($openid,$order_no){
        $config = self::getConfig("order_refund_template");
        if(!$config){
            return false;
        }

        $refund = Db::name("order_refundment")->where("order_no",$order_no)->find();
        if(empty($refund)){
            return false;
        }

        $data = [];
        foreach($config['attribute'] as $key=>$value){
            if($value["field"] == "first"){
                $data[$value["value"]] = ["value" => "退款处理结果", "color" => "#173177"];
            }else if($value["field"] == "remark"){
                $data[$value["value"]] = ["value" => $refund['pay_status'] == 2 ? '退款成功' : '拒绝退款', "color" => "#173177"];
            }else if($value["field"] == "create_time"){
                $data[$value["value"]] = ["value" => date("Y年m月d日 H:i:s",$refund["create_time"]), "color" => "#173177"];
            }else{
                $field = isset($refund[$value['field']]) ? $refund[$value['field']] : "";
                $data[$value["value"]] = [
                    "value" => $field, "color" => "#173177"
                ];
            }
        }

        try{
            WeChat::Template()->send([
                "touser"=>$openid,
                "template_id"=>$config["template_id"],
                "url"=>"",
                "topcolor"=>"#173177",
                "data"=>$data
            ]);
            return true;
        }catch (\Exception $ex){}

        return false;
    }

    public static function delivery($openid,$delivery_id){
        $config = self::getConfig("order_delivery_template");
        if(!$config){
            return false;
        }

        $orderDelivery = Db::name("order_delivery")->where("id",$delivery_id)->find();
        if(empty($orderDelivery)){
            return false;
        }

        $order = Db::name("order")->where("id",$orderDelivery["order_id"])->find();
        if(empty($order)){
            return false;
        }

        $data = [];
        foreach($config['attribute'] as $key=>$value){
            if($value["field"] == "first"){
                $data[$value["value"]] = ["value" => "您的订单己发货", "color" => "#173177"];
            }else if($value["field"] == "remark"){
                $data[$value["value"]] = ["value" => '请注意关注签收', "color" => "#173177"];
            }else if($value["field"] == "send_time"){
                $data[$value["value"]] = ["value" => date("Y年m月d日 H:i:s",$order["send_time"]), "color" => "#173177"];
            }else if($value["field"] == "address") {
                $area = Area::get_area([$order["province"],$order["city"],$order["area"]],",");
                $data[$value["value"]] = [
                    "value" => $area . $order["address"],
                    "color" => "#173177"
                ];
            }else{
                $field = isset($refund[$value['field']]) ? $refund[$value['field']] : "";
                $data[$value["value"]] = [
                    "value" => $field, "color" => "#173177"
                ];
            }
        }

        try{
            WeChat::Template()->send([
                "touser"=>$openid,
                "template_id"=>$config["template_id"],
                "url"=>"",
                "topcolor"=>"#173177",
                "data"=>$data
            ]);
            return true;
        }catch (\Exception $ex){}

        return false;
    }

    public static function pay($openid,$order_id){
        $config = self::getConfig("order_delivery_template");
        if(!$config){
            return false;
        }

        $order = Db::name("order")->where("id",$order_id)->find();
        if(empty($order)){
            return false;
        }

        if($order['pay_status'] != 1){
            return false;
        }

        $data = [];
        foreach($config['attribute'] as $key=>$value){
            if($value["field"] == "first"){
                $data[$value["value"]] = ["value" => "您的订单已支付成功！", "color" => "#173177"];
            }else if($value["field"] == "remark"){
                $data[$value["value"]] = ["value" => '您还可以在会员中心“我的订单”中查看订单状态。', "color" => "#173177"];
            }else{
                $field = isset($refund[$value['field']]) ? $refund[$value['field']] : "";
                $data[$value["value"]] = [
                    "value" => $field, "color" => "#173177"
                ];
            }
        }

        try{
            WeChat::Template()->send([
                "touser"=>$openid,
                "template_id"=>$config["template_id"],
                "url"=>"",
                "topcolor"=>"#173177",
                "data"=>$data
            ]);
            return true;
        }catch (\Exception $ex){}

        return false;
    }

    public static function getConfig($sign=""){
        $result = Db::name("wechat_mini_subscribe_message")->where("sign",$sign)->find();
        if(empty($result) || empty($result["content"])){
            return false;
        }

        if($result["status"]){
            return false;
        }

        $attr = json_decode($result["content"],true);
        if(is_null($attr)){
            return false;
        }

        $array = [];
        foreach($attr["name"] as $k=>$v){
            $value = str_replace(["{{","}}",".DATA"],["","",""],$attr["value"][$k]);
            $array[$k] = [
                "name"=>$v,
                "field"=>$attr["field"][$k],
                "value"=>$value,
            ];
        }

        return [
            "template_id"=>$result["temp_id"],
            "attribute"=>$array
        ];
    }

}