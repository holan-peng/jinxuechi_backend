<?php


namespace app\admin\controller\order;

use app\admin\controller\Auth;
use mall\basic\Area;
use think\facade\Request;
use think\facade\View;
use think\facade\Db;
use app\common\model\system\Setting;

class Printing extends Auth {

    public function cart(){
        $id = Request::param("id","","intval");
        $order = Db::name('order')->where(["id" => $id])->find();
        if (empty($order)) {
            $this->error("订单不存在");
        }

        $order["order_goods"] = Db::name("order_goods")->where("order_id",$id)->select()->toArray();
        foreach($order["order_goods"] as $key=>$item){
            $goods_array = json_decode($item["goods_array"],true);
            $order["order_goods"][$key]['goods_info'] = $goods_array;
        }

        $setting = new Setting();
        return View::fetch("",[
            "order"=>$order,
            "area"=>Area::get_area([$order["province"],$order["city"],$order["area"]],","),
            "store"=>$setting->getConfigData("address")
        ]);
    }

    public function distribution(){
        $id = Request::param("id","","intval");
        $order = Db::name('order')->where(["id" => $id])->find();
        if (empty($order)) {
            $this->error("订单不存在");
        }

        $order["order_goods"] = Db::name("order_goods")->where("order_id",$id)->select()->toArray();
        foreach($order["order_goods"] as $key=>$item){
            $goods_array = json_decode($item["goods_array"],true);
            $order["order_goods"][$key]['goods_info'] = $goods_array;
        }

        $delivery = Db::name("order_delivery")->where("order_id",$id)->find();
        if(!empty($delivery)){
            $delivery["freight"] = Db::name("freight")->where("id",$delivery["freight_id"])->value("title");
        }

        $setting = new Setting();
        return View::fetch("",[
            "order"=>$order,
            "delivery"=> $delivery,
            "area"=>Area::get_area([$order["province"],$order["city"],$order["area"]],","),
            "store"=>$setting->getConfigData("address")
        ]);
    }

    public function detail(){
        $id = Request::param("id","","intval");
        $order = Db::name('order')->where(["id" => $id])->find();
        if (empty($order)) {
            $this->error("订单不存在");
        }

        $order["order_goods"] = Db::name("order_goods")->where("order_id",$id)->select()->toArray();
        foreach($order["order_goods"] as $key=>$item){
            $goods_array = json_decode($item["goods_array"],true);
            $order["order_goods"][$key]['goods_info'] = $goods_array;
        }

        $delivery = Db::name("order_delivery")->where("order_id",$id)->find();
        if(!empty($delivery)){
            $delivery["freight"] = Db::name("freight")->where("id",$delivery["freight_id"])->value("title");
        }

        $setting = new Setting();
        return View::fetch("",[
            "order"=>$order,
            "delivery"=> $delivery,
            "area"=>Area::get_area([$order["province"],$order["city"],$order["area"]],","),
            "store"=>$setting->getConfigData("address")
        ]);
    }

    public function express(){

    }

}