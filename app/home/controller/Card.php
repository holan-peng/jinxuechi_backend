<?php


namespace app\home\controller;

use mall\basic\Area;
use mall\utils\Check;
use mall\utils\Tool;
use think\facade\Db;
use think\facade\Request;
use think\facade\Session;
use think\facade\View;

class Card extends Common {

    public function index(){
        if(Request::isAjax()){
            $sn = Request::param("sn","","trim,strip_tags");
            $pwd = Request::param("pwd","","trim,htmlspecialchars");

            if(empty($sn)){
                return $this->returnAjax("请输入卡号",0);
            }else if(empty($pwd)){
                return $this->returnAjax("请输入密码",0);
            }

            $row = Db::name("card_template")->where("code",$sn)->find();
            if(empty($row)){
                return $this->returnAjax("卡号不存在或者密码不正确",0);
            }

            if($row["pwd"] != $pwd){
                return $this->returnAjax("卡号不存在或者密码不正确",0);
            }

            if($row["status"] == 3){
                return $this->returnAjax("您的卡劵己过期",0);
            }

            $card = Db::name("card")->where("id",$row["tempate_id"])->where("status",0)->find();
            if(empty($card)){
                return $this->returnAjax("您的卡劵己过期",0);
            }

            if($row["order_id"] > 0){
                $order = Db::name("card_order")->where("id",$row["order_id"])->find();
                if(empty($order)){
                    return $this->returnAjax("您的卡劵己过期",0);
                }else if(in_array($order["status"],[3,4])){
                    return $this->returnAjax("您的卡劵己过期",0);
                }
            }

            Session::set("card",$row);
            return $this->returnAjax("ok",1,createUrl("card/goods"));
        }

        Session::delete("card");
        return View::fetch("",[
            "web_name"=>"卡劵兑换",
            "web_title"=>G("web_name")
        ]);
    }

    public function goods(){
        if(!Session::has("card")){
            if(Request::isAjax()){
                return $this->returnAjax("非法操作，本页面不允许直接访问!",0);
            }else{
                return redirect(createUrl("card/index"));
            }
        }

        if(Request::isAjax()){
            $id = Request::param("id","0","intval");
            $goods = Db::name("goods")->where("id",$id)->where("status",0)->find();
            if(empty($goods)){
                return $this->returnAjax("该商品己下架",0);
            }

            if(Db::name("goods_item")->where("goods_id",$id)->count()){
                return $this->returnAjax("ok",2,createUrl("ajax/get_attr",["id"=>$id]));
            }

            if($goods["store_nums"] <= 0){
                return $this->returnAjax("该商品正在补货中...",0);
            }

            return $this->returnAjax("ok",1,createUrl("card/address",["id"=>$id]));
        }

        $row = Session::get("card");
        $card = Db::name("card")->where("id",$row["tempate_id"])->where("status",0)->find();
        if(empty($card)){
            return redirect(createUrl("card/index"));
        }

        if($row["status"] == 2){
            Session::set("card_order_id",$row["order_id"]);
            return redirect(createUrl("card/order"));
        }else if($row["status"] == 3){
            Session::delete("card_order_id");
            return $this->_404("您的卡劵己过期！");
        }

        $list = Db::name("goods")->where('id',"in",$card["goods_id"])->where("status",0)->select()->toArray();
        $array = [];
        foreach($list as $k=>$v){
            $array[] = [
                "id"=>$v["id"],
                "title"=>$v["title"],
                "sell_price"=>$v["sell_price"],
                "photo"=>Tool::thumb($v["photo"],"",true),
            ];
        }

        return View::fetch("",[
            "web_name"=>"卡劵兑换",
            "web_title"=>G("web_name"),
            "list"=>$array
        ]);
    }

    public function address(){
        if(!Session::has("card")){
            if(Request::isAjax()){
                return $this->returnAjax("非法操作，本页面不允许直接访问!",0);
            }else{
                return redirect(createUrl("card/index"));
            }
        }

        $card = Session::get("card");
        if(Request::instance()->isAjax()){
            $post = Request::post();

            $id = Request::param("goods_id","0","intval");
            $sku_id = Request::param("sku_id","0","intval");


            if($card["status"] == 2){
                Session::set("card_order_id",$card["order_id"]);
                return $this->returnAjax("ok！",1,createUrl("card/order"));
            }else if($card["status"] == 3){
                Session::delete("card_order_id");
                return $this->returnAjax("您的卡劵己过期！",0);
            }

            $goods = Db::name("goods")->where("id",$id)->find();
            if(empty($goods)){
                return $this->returnAjax("您选择的商品不存在",0);
            }

            if(Db::name("goods_item")->where("goods_id",$id)->count()){
                $products = Db::name("goods_item")->where("goods_id",$id)->where("id",$sku_id)->find();
                if(empty($products)){
                    return $this->returnAjax("您选择的商品不存在",0);
                }

                $arr = explode(",",$products["spec_key"]);
                $attr = [];
                foreach ($arr as $val){
                    $spec = explode(":",$val);
                    $attribute = Db::name("goods_attribute")->where([
                        "goods_id"=>$products["goods_id"],
                        "attr_id"=>$spec[0],
                        "attr_data_id"=>$spec[1]
                    ])->find();
                    $attr[] = $attribute["name"] . ":" . $attribute["value"];
                }

                $goods["products"] = $products["id"];
                $goods["attr"] = implode(",",$attr);
            }

            $post["province"] = intval($post["province"]);
            $post["city"] = intval($post["city"]);
            $post["area"] = intval($post["area"]);
            $post["accept_name"] = htmlspecialchars(trim($post["accept_name"]));
            $post["mobile"] = strip_tags(trim($post["mobile"]));
            $post["address"] = trim($post["address"]);

            $strlen = Check::strlen($post["address"]);
            if(!Check::mobile($post["mobile"])){
                return $this->returnAjax("您填写的手机号码不合法！",0);
            }else if($strlen < 5 && $strlen >120){
                return $this->returnAjax("街道地址不合法，字符数在5-120个字符内。",0);
            }else if(empty ($post["accept_name"])){
                return $this->returnAjax("请填写收货人姓名",0);
            }

            Db::startTrans();
            try{
                Db::name("card_order")->insert([
                    "user_id"=>Session::get("user_id",0),
                    "order_no"=>\mall\basic\Order::orderNo(),
                    "accept_name"=>$post["accept_name"],
                    "mobile"=>$post["mobile"],
                    "country"=>0,
                    "province"=>$post["province"],
                    "city"=>$post["city"],
                    "area"=>$post["area"],
                    "address"=>$post["address"],
                    "payable_amount"=>$goods["sell_price"],
                    "order_amount"=>$goods["sell_price"],
                    "source"=>1,
                    "create_time"=>time()
                ]);

                $order_id = Db::name("card_order")->getLastInsID();

                $cardData = [
                    "status"=>2,
                    "user_id"=>Session::get("user_id",0),
                    "order_id"=>$order_id
                ];

                $goods['card'] = array_merge($card,$cardData);
                Db::name("card_template")->where("id",$card["id"])->update($cardData);
                Db::name("card_order")->where("id",$order_id)->update([
                    "goods_info"=>json_encode($goods,JSON_UNESCAPED_UNICODE)
                ]);
                Session::set("card",array_merge($card,$cardData));
                Session::set("card_order_id",$order_id);
                Db::commit();
            }catch (\Exception $ex){
                Db::rollback();
                return $this->returnAjax("提交失败，请稍后在试",0);
            }

            return $this->returnAjax("ok！",1,createUrl("card/order"));
        }

        if($card["status"] == 2){
            Session::set("card_order_id",$card["order_id"]);
            return redirect(createUrl("card/order"));
        }else if($card["status"] == 3){
            Session::delete("card_order_id");
            return redirect(createUrl("card/index"));
        }

        $id = Request::param("id","0","intval");
        $sku_id = Request::param("sku_id","0","intval");

        $goods = Db::name("goods")->where("id",$id)->find();
        if(empty($goods)){
            return redirect(createUrl("card/goods"));
        }

        if(Db::name("goods_item")->where("goods_id",$id)->count()){
            $products = Db::name("goods_item")->where("goods_id",$id)->where("id",$sku_id)->find();
            if(empty($products)){
                return redirect(createUrl("card/goods"));
            }

            $arr = explode(",",$products["spec_key"]);
            $attr = [];
            foreach ($arr as $val){
                $spec = explode(":",$val);
                $attribute = Db::name("goods_attribute")->where([
                    "goods_id"=>$products["goods_id"],
                    "attr_id"=>$spec[0],
                    "attr_data_id"=>$spec[1]
                ])->find();
                $attr[] = $attribute["name"] . ":" . $attribute["value"];
            }

            $goods["sku_id"] = $products["id"];
            $goods["attr"] = implode(",",$attr);
        }

        $data = [];
        $province = Db::name('area')->where(['pid' => 0])->select();
        View::assign("province",$province);

        if(!empty($data["province"])){
            $city = Db::name('area')->where(['pid' => $data["province"]])->select();
            View::assign("city",$city);
        }

        if(!empty($data["city"])){
            $area = Db::name('area')->where(['pid' => $data["city"]])->select();
            View::assign("area",$area);
        }

        return View::fetch("",[
            "web_name"=>"卡劵兑换",
            "web_title"=>G("web_name"),
            "data"=>$data,
            "goods"=>$goods
        ]);
    }

    public function order(){
        $row = Session::get("card");
        $order_id = Session::get("card_order_id");
        $card = Db::name("card_template")->where("id",$row["id"])->find();
        if(empty($card)){
            return redirect(createUrl("card/index"));
        }

        if($card["status"] == 0){
            return redirect(createUrl("card/index"));
        }else if($card["status"] == 3){
            Session::delete("card_order_id");
            return $this->_404("您的卡劵己过期！");
        }

        $order = Db::name("card_order")->where("id",$order_id)->find();
        if(empty($order)){
            return $this->_404("您要查找的订单不存在！");
        }

        $order["goods_info"] = json_decode($order["goods_info"],true);
        $order["area_name"] = Area::get_area([$order["province"],$order["city"],$order["area"]],"，");
        return View::fetch("",[
            "web_name"=>"卡劵兑换",
            "web_title"=>G("web_name"),
            "order"=>$order
        ]);
    }

}