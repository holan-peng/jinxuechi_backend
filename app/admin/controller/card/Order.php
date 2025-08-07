<?php


namespace app\admin\controller\card;

use app\admin\controller\Auth;
use mall\basic\Area;
use mall\library\delivery\aliyun\Aliyun;
use mall\response\Response;
use think\facade\Db;
use think\facade\Request;
use think\facade\View;

class Order extends Auth {

    public function index(){
        if(Request::isAjax()){
            $limit = Request::get("limit");

            $count = Db::name("card_order")->count();
            $data = Db::name("card_order")->order('id','desc')->paginate($limit);

            $list = array_map(function ($res){
                $res["create_time"] = date("Y-m-d H:i:s",$res["create_time"]);
                $res['username'] = $res["user_id"] == 0 ? "游客" : getUserName($res);
                return $res;
            },$data->items());


            if(empty($list)){
                return Response::returnArray("当前还没有数据哦！",1);
            }

            return Response::returnArray("ok",0,$list,$count);
        }

        return View::fetch();
    }

    public function detail(){
        if(Request::isAjax()){
            $post = Request::post();
            try {
                if($post["status"] == 2){
                    $post['distribution_status'] = 1;
                    $post["send_time"] = time();
                }else if($post["status"] == 5){
                    $post["completion_time"] = time();
                }

                Db::name("card_order")->where("id",$post["id"])->update($post);
            }catch (\Exception $e){
                return Response::returnArray("操作失败，请稍后在试",0);
            }

            return Response::returnArray("操作成功",1,createUrl("index"));
        }

        $row = Db::name("card_order")->where("id",Request::param("id","0","intval"))->find();
        if(empty($row)){
            $this->error("非法操作");
        }

        $row["freight"] = Db::name("freight")->where(['status' => 0])->select()->toArray();
        $row["goods_info"] = json_decode($row["goods_info"],true);
        $row["area_name"] = Area::get_area([$row["province"],$row["city"],$row["area"]],"，");
        $row["username"] = $row["user_id"] == 0 ? "游客" : getUserName($row);
        return View::fetch("",[
            "data"=>$row
        ]);
    }

    public function delete(){
        $id = Request::param("id","0","intval");
        try {
            Db::name("card_order")->where("id",$id)->delete();
            return Response::returnArray("删除成功",0);
        }catch (\Exception $e){
            return Response::returnArray("删除失败：".$e->getMessage(),0);
        }
    }

    public function express(){
        $id = Request::get("id","0","intval");
        $order = Db::name("card_order")->where("id",$id)->where("distribution_status",1)->find();

        $order['delivery'] = Db::name("order_delivery")->where("order_id",$id)->find();

        $type = strtolower(Db::name("freight")->where("id",$order['delivery']["freight_id"])->value("type"));
        if($type == 'sfexpress'){
            $order["distribution_code"] = $order["distribution_code"] . ":" . substr($order["mobile"],-4);
        }

        $order["region"] = Area::get_area([$order['province'],$order['city'],$order['area']],' ');

        $express = ["expName"=>"", "number"=>"", "takeTime"=>"", "updateTime"=>""];
        try{
            $express = Aliyun::query($order["distribution_code"],$type);
        }catch(\Exception $ex){
            $express["list"][] = [
                "status"=>"商家正在通知快递公司",
                "time"=>date("Y-m-d H:i:s",$order["send_time"])
            ];
        }

        return View::fetch("",[
            "accept_name"=>$order["accept_name"],
            "mobile"=>$order["mobile"],
            "region"=>$order["region"],
            "address"=>$order["address"],
            "order_no"=>$order["order_no"],
            "express"=>$express
        ]);
    }

}