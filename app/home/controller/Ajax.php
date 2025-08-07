<?php


namespace app\home\controller;

use app\common\model\base\Cart as ShopCart;
use Endroid\QrCode\QrCode;
use mall\basic\Shopping;
use think\facade\Request;
use think\facade\Db;
use think\facade\Session;
use think\facade\View;

class Ajax extends Common {

    public function get_area(){
        if(!Request::isAjax()){
            return $this->returnAjax("本页面不允许直接访问",0);
        }

        $id = Request::param("id","0","intval");

        if(($result = Db::name("area")->where(["pid"=>$id])->select()->toArray()) == false){
            return $this->returnAjax("error",0);
        }

        $string = '<option value="">请选择</option>';
        foreach($result as $val){
            $string .= '<option value="'.$val['id'].'">'.$val['name'].'</option>';
        }

        return $this->returnAjax("ok",1,$string);
    }

    public function get_cart(){
        if(!Request::isAjax()){
            return $this->_404();
        }

        $shopCart = new ShopCart();
        $list = $shopCart->getGoodsData(Db::name("cart")->where(["user_id"=>Session::get("user_id")])->order("id","DESC")->limit(5)->select()->toArray());
        $html = View::fetch("cart/get_cart",[
            "data"=>$list
        ]);

        return $this->returnAjax("ok",1,[
            "content"=>$html,
            "total"=>Shopping::cartAmount()
        ]);
    }

    public function get_attr(){
        $id = Request::param("id","0","intval");
        if(($goods = Db::name("goods")->where(["id"=>$id,"status"=>0])->find()) == false){
            return $this->returnAjax("您要查找的内容不存在！",0);
        }

        $data = [];
        $data['goods'] = $goods;

        // 商品规格
        $attr = Db::name("goods_attribute")->where("goods_id",$id)->select()->toArray();

        $goods_attr = [];
        foreach ($attr as $key=>$val){
            if(!in_array($val["attr_id"],array_keys($goods_attr))){
                $goods_attr[$val["attr_id"]] = [
                    "id"=>$val["attr_id"],
                    "name"=>$val["name"],
                    "list"=>[]
                ];
            }

            $goods_attr[$val["attr_id"]]["list"][$val["attr_data_id"]] = [
                "id"=>$val["attr_data_id"],
                "pid"=>$val["attr_id"],
                "value"=>$val["value"],
                "selected"=>false,
                "disable"=>false
            ];
        }

        $goods_attr = array_values($goods_attr);
        foreach($goods_attr as $key=>$val){
            $goods_attr[$key]['list'] = array_values($val["list"]);

        }
        $data["attribute"] = $goods_attr;


        $item = Db::name("goods_item")->where("goods_id",$id)->select()->toArray();
        $goods_item = [];
        $store_nums = 0;
        foreach($item as $key=>$val){
            $store_nums += $val["store_nums"];
            $sku_id = str_replace([",",":"],["_","_"], $val["spec_key"]);
            $goods_item[$sku_id]["key"] = $val["spec_key"];
            $goods_item[$sku_id]["sell_price"] = $val["sell_price"];
            $goods_item[$sku_id]["market_price"] = $goods["market_price"];
            $goods_item[$sku_id]["goods_weight"] = $val["goods_weight"];
            $goods_item[$sku_id]["store_nums"] = $val["store_nums"];
            $goods_item[$sku_id]["goods_no"] = $val["goods_number"];
            $goods_item[$sku_id]["product_id"] = $val["id"];
        }
        $data['products'] = $goods_item;

        return View::fetch("card/get_attr",[
            "data"=>$data
        ]);
    }

    public function qrcode(){
        $data = trim(Request::param("data","","urldecode"));
        $content = empty($data) ? "text" : $data;
        if($content == "spread_id"){
            $content = createUrl("index/index",["u"=>G("users.id")]);
        }
        $qr = new QrCode();
        $qr->setText($content)->setSize(300)->setPadding(10)->setImageType('png');
        return \think\Response::create($qr->get(),"html", 200, [
            'Content-Type' => $qr->getContentType()
        ])->send();
    }
}