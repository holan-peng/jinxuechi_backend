<?php


namespace app\home\controller;

use think\facade\View;
use think\facade\Db;
use think\facade\Request;
use app\common\model\base\Cart as ShopCart;
use mall\basic\Users;
use mall\basic\Shopping;
use think\facade\Session;

class Cart extends Common {

    public function index(){
        $shopCart = new ShopCart();
        $list = $shopCart->getGoodsData(Db::name("cart")->where(["user_id"=>Session::get("user_id")])->order("id","DESC")->select()->toArray());
        return View::fetch("", [
            "data"=>$list,
            "web_name"=>"购物车",
            "web_title"=>G("web_name")
        ]);
    }

    public function add(){
        $id = Request::param("id","","intval");
        $sku_id = Request::param("sku_id","","intval");
        $num = Request::param("num","0","intval");

        try {
            Shopping::add($id,$sku_id,$num);
        }catch (\Exception $ex){
            return $this->returnAjax($ex->getMessage(),0);
        }

        return $this->returnAjax("商品添加至购物车成功",1,[
            "count" => Db::name("cart")->where('user_id',Users::get("id"))->sum("goods_nums")
        ]);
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

        return $this->returnAjax("ok",1);
    }

    public function delete(){
        try {
            Shopping::delete(Request::param("id","0","strip_tags"));
        }catch (\Exception $ex){
            return $this->returnAjax($ex->getMessage(),0);
        }

        return $this->returnAjax("ok",1);
    }

}