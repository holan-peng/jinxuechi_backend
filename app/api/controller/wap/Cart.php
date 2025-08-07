<?php

namespace app\api\controller\wap;

use think\facade\Db;
use think\facade\Request;
use app\common\model\base\Cart as ShopCart;
use mall\basic\Users;
use mall\basic\Shopping;

class Cart extends Base {

    public function index(){
        $page = Request::param("page","1","intval");
        $user_id = Request::param("user_id",0,"intval");
        $fenzu_id = 0;
        if($user_id){
            $fenzu_id = Db::name('users')->where('id',$user_id)->value('fenzu_id');
        }
        $size = 10;

        try {
            $condition = ["user_id"=>Users::get("id")];
            $shopCart = new ShopCart();
            $list = $shopCart->getList($condition,$size,$page,$fenzu_id);
        }catch (\Exception $ex){
            return $this->returnAjax($ex->getMessage(),$ex->getCode(),[
                "list"=>[],
                "page"=>$page,
                "total"=>0,
                "size"=>$size
            ]);
        }

        return $this->returnAjax("ok",1, [
            "list"=>$list['data'],
            "page"=>$page,
            "total"=>$list['total'],
            "size"=>$size
        ]);
    }

    public function add(){
        $id = Request::param("id","","intval");
        $sku_id = Request::param("sku_id","","intval");
        $num = Request::param("num","0","intval");
        $user_id = Request::param("user_id",0,"intval");
        $fenzu_id = 0;
        if($user_id){
            $fenzu_id = Db::name('users')->where('id',$user_id)->value('fenzu_id');
        }
        try {
            Shopping::add($id,$sku_id,$num,$fenzu_id);
        }catch (\Exception $ex){
            return $this->returnAjax($ex->getMessage(),0);
        }

        return $this->returnAjax("商品添加至购物车成功",1,[
            "count" => Db::name("cart")->where('user_id',Users::get("id"))->sum("goods_nums")
        ]);
    }
    
    public function addList(){
        $list = Request::post("list");
        foreach ($list as $k => $v) {
            $list[$k]['create_time'] = time();
        }
        try {
            // Db::name("cart")->insertAll($list);
            $ids = [];
            foreach ($list as $k => $v) {
                Db::name("cart")->insert([
                    "goods_id"=>$v["goods_id"],
                    "sell_price"=>$v["sell_price"],
                    "cost_price"=>$v["cost_price"],
                    "market_price"=>$v["market_price"],
                    "goods_weight"=>$v["goods_weight"],
                    "goods_nums"=>$v["goods_nums"],
                    "spec_key"=>$v["spec_key"],
                    "user_id"=>$v["user_id"],
                    "create_time"=>$v["create_time"]
                ]);
                array_push($ids,Db::name("cart")->getLastInsID());
            }
            return $this->returnAjax("操作成功",1,$ids);
        } catch (\Exception $ex) {
            return $this->returnAjax($ex->getMessage(),0);
        }
    }

    public function change(){
        $id = Request::param("id","","intval");
        $sku_id = Request::param("sku_id","","intval");
        $num = Request::param("num","","intval");

        try {
            Shopping::add($id,$sku_id,$num);
        }catch (\Exception $ex){
            return $this->returnAjax($ex->getMessage(),0);
        }

        return $this->returnAjax("ok",1,[
            "count" => Db::name("cart")->where('user_id',Users::get("id"))->sum("goods_nums")
        ]);
    }

    public function delete(){
        try {
            Shopping::delete(Request::param("id","0","strip_tags"));
        }catch (\Exception $ex){
            return $this->returnAjax($ex->getMessage(),0);
        }

        return $this->returnAjax("ok",1,Db::name("cart")->where("user_id",Users::get("id"))->count());
    }
}