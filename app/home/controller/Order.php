<?php


namespace app\home\controller;


use mall\basic\Area;
use mall\basic\Bonus;
use mall\basic\Distribution;
use mall\basic\Payment;
use mall\basic\Promotion;
use mall\basic\Shopping;
use mall\basic\Users;
use mall\utils\Check;
use think\facade\Db;
use think\facade\Request;
use think\facade\Session;
use think\facade\View;
use mall\basic\Store;

class Order extends Common {

    public function confirm(){
        $id = Request::param("id","","intval");
        $bonus_id = Request::param("bonus_id","0","trim,strip_tags");
        $address_id = Request::param("address_id","0","trim,strip_tags");
        $shipping_type = Request::param("shipping_type","0","intval");
        $store_id = Request::param("store_id","0","intval");
        $product_id = Request::param("sku_id","0","trim,strip_tags");
        $type = Request::param("type","cart","trim,strip_tags");
        $num = Request::param("num","1","intval");

        if(!is_array($id)){
            $id = explode(",",$id);
        }

        //$array = array_map("intval",explode(",",$id));
        $array = array_filter($id,function ($res){
            return $res != 0;
        });

        if(count($array) <= 0){
            return $this->_404("请选择需要购买的商品");
        }else if(empty($type) || !in_array($type,["buy","cart","group","point","second","special","regiment"])){
            return $this->_404("非法操作");
        }

        $cart = [];
        if($type == "cart"){
            $rs = Db::name("cart")
                ->where("user_id",Session::get("user_id"))
                ->where("id","in", implode(",",$array))
                ->select()->toArray();

            if(empty($rs)){
                return $this->_404("请选择商品后在提交订单");
            }

            foreach($rs as $k=>$v){
                $cart[$k] = [
                    "activity_id"=>0,
                    "type"=>0,
                    "goods_id"=>$v["goods_id"],
                    "product_id"=>$v["product_id"],
                    "spec_key"=>$v["spec_key"],
                    "nums"=>$v["goods_nums"]
                ];
            }
        }else{
            if($num <= 0){
                $num = 1;
            }

            try{
                $promotion = Promotion::checkOrderType($id,$product_id,$num,$type);
            }catch (\Exception $e){
                return $this->_404($e->getMessage());
            }

            array_push($cart,$promotion);
        }

        try {
            $data = Shopping::get($cart);
        }catch (\Exception $e){
            return $this->_404($e->getMessage());
        }

        $bonus = Db::name("users_bonus")
            ->alias("u")
            ->field("b.*,u.id as users_bonus_id")
            ->join("promotion_bonus b","u.bonus_id=b.id","LEFT")
            ->where("u.user_id",Users::get("id"))
            ->where("u.status",0)
            ->where("b.end_time > " . time())
            ->where('order_amount <= 0 OR ' . $data["real_amount"] . ' >= order_amount')
            ->select()->toArray();

        $coupon = [];
        foreach($bonus as $key=>$value){
            $coupon[$key] = [
                "id"=>$value["users_bonus_id"],
                "name"=>$value["name"],
                "condition"=>$value["order_amount"] <= 0 ? "无门槛" : "满".$value["order_amount"].'可用',
                "startAt"=>date("Y-m-d",$value["start_time"]),
                "endAt"=>date("Y-m-d",$value["end_time"]),
                "price"=>(int)$value["amount"],
                "valueDesc"=>number_format($value["amount"]),
                "unitDesc"=>"元",
                "reason"=>""
            ];
        }

        $data["bonus"] = $coupon;

        // 检查是否开启到店自提
        $data["is_shipping"] = Db::name("setting")->where("name","is_shipping")->value("value");

        $address = Db::name("users_address")
            ->where("user_id",Users::get("id"))
            ->select()->toArray();

        $addressData = ["default"=>[],"list"=>[],"store"=>[]];
        foreach ($address as $key=>$value){
            $v = [
                "id"=>$value["id"],
                "name"=>$value["accept_name"],
                "tel"=>$value["mobile"],
                "province"=>$value["province"],
                "city"=>$value["city"],
                "area"=>$value["area"],
                "address"=>Area::get_area([$value["province"],$value["city"],$value["area"]],',') . ' ' . $value["address"],
            ];

            if($address_id == $value["id"] || (empty($addressData["default"]) && $value["is_default"])){
                $addressData["default"] = $v;
            }

            $addressData["list"][] = $v;
        }

        $data["address"] = $addressData;
        $addressData["default"] = empty($addressData["default"]) ? (isset($addressData["list"][0]) ? $addressData["list"][0] : []) : $addressData["default"];

        try {
            if($shipping_type == 2){
                $store = Db::name("store")->where("id",$store_id)->find();
                Store::get($data,$store);
            }else{
                Distribution::get($data,$addressData["default"]);
            }

            if($bonus_id > 0){
                Bonus::apply($data,$bonus_id);
            }

        }catch (\Exception $e){
            return $this->_404($e->getMessage());
        }

        $payment = Db::name("payment")->where("code","in",["balance","wechat-qrcode","alipay-web"])->where(["is_show"=>0,"status"=>0])->order("sort","ASC")->select()->toArray();
        $data["users_price"] = Users::get("amount");
        $data["store"] = [];
        if($data["is_shipping"]){
            $store = Db::name("store")->where(["status"=>0,"is_del"=>0])->select()->toArray();
            $data["store"] = array_map(function ($value){
                return [
                    "id"=>$value["id"],
                    "name"=>$value["shop_name"],
                    "tel"=>$value["phone"],
                    "address"=>Area::get_area([$value["province"],$value["city"],$value["area"]],',') . ' ' . $value["address"]
                ];
            }, $store);
        }

        return View::fetch("",[
            "order"=>$data,
            "formData"=>[
                "id"=>is_array($id) ? implode(",",$id) : $id,
                "shipping_type"=>$shipping_type,
                "sku_id"=>$product_id,
                "type"=>$type,
                "num"=>$num
            ],
            "payment"=>$payment
        ]);
    }

    public function done(){
        $id = Request::param("id","","trim,strip_tags");
        $bonus_id = Request::param("bonus_id","0","trim,strip_tags");
        $address_id = Request::param("address_id","0","trim,strip_tags");
        $shipping_type = Request::param("shipping_type","0","intval");
        $store_id = Request::param("store_id","0","trim,strip_tags");
        $product_id = Request::param("sku_id","","trim,strip_tags");
        $type = Request::param("type","","trim,strip_tags");
        $payment_id = Request::param("payment","","trim,strip_tags");
        $remarks = Request::param("remarks","","trim,strip_tags");
        $num = Request::param("num","1","intval");
        $source = Request::param("source","1","intval");

        $array = array_map("intval",explode(",",$id));
        $array = array_filter($array,function ($res){
            return $res != 0;
        });

        if(count($array) <= 0){
            return $this->returnAjax("请选择需要购买的商品",0);
        }else if(empty($type) || !in_array($type,["buy","cart","group","point","second","special","regiment"])){
            return $this->returnAjax("非法操作",0);
        }

        if(!in_array($source,[1,2,3])){
            $source = 1;
        }

        if(!in_array($payment_id,["balance","wechat-qrcode","alipay-web"])){
            return $this->returnAjax("您选择的支付方式不存在",0);
        }

        $cart = [];
        if($type == "cart"){
            $rs = Db::name("cart")
                ->where("user_id",Users::get("id"))
                ->where("id","in", implode(",",$array))
                ->select()->toArray();

            if(empty($rs)){
                return $this->returnAjax("请选择商品后在提交订单",0);
            }

            foreach($rs as $k=>$v){
                $cart[$k] = [
                    "activity_id"=>0,
                    "type"=>0,
                    "cart_id"=>$v["id"],
                    "goods_id"=>$v["goods_id"],
                    "product_id"=>$v["product_id"],
                    "spec_key"=>$v["spec_key"],
                    "nums"=>$v["goods_nums"]
                ];
            }
        }else{
            if($num <= 0){
                $num = 1;
            }

            try{
                $promotion = Promotion::checkOrderType($id,$product_id,$num,$type);
            }catch (\Exception $e){
                return $this->returnAjax($e->getMessage(),0);
            }

            array_push($cart,$promotion);
        }

        // 检查是否开启到店自提
        $is_shipping = Db::name("setting")->where("name","is_shipping")->value("value");
        if($shipping_type == 2 && $is_shipping){
            if(($store = Db::name("store")->where("id",$store_id)->find()) == false){
                return $this->returnAjax("您选择的到店自提地址不存在，请重新选择",0);
            }
        }else{
            if(($address = Db::name("users_address")->where(["id"=>$address_id,"user_id"=>Users::get("id")])->find()) == false){
                return $this->returnAjax("您选择的地址不存在，请重新选择",0);
            }
        }

        if($bonus_id > 0 && ($bonus = Db::name("users_bonus")->where("user_id",Users::get("id"))->where("id",$bonus_id)->find()) == false){
            return $this->returnAjax("您选择的优惠劵不存在！",0);
        }

        if(($payment = Db::name("payment")->where("code",$payment_id)->where("status",0)->find()) == false){
            return $this->returnAjax("您选择的支付方式不存在！",0);
        }

        if(Check::strlen($remarks) > 100){
            return $this->returnAjax("留言内容不得超过100个字符",0);
        }

        try {
            $data = Shopping::get($cart);

            if($shipping_type == 2){
                $data["shipping_type"] = $shipping_type;
                $data["store_id"] = $store["id"];
                Store::get($data,$store);
            }else{
                Distribution::get($data,$address);
                $data["address"] = $address;
            }
            if($bonus_id > 0){
                Bonus::apply($data,$bonus_id);
            }

            if(isset($data["real_point"]) && $data["real_point"] > Users::get("point")){
                throw new \Exception("您的积分不足，不能兑换商品",0);
            }

            $data["payment"] = $payment;
            $data["remarks"] = $remarks;
            $data["source"] = $source;
            $data['order_id'] = \mall\basic\Order::create($data);
            Bonus::updateStatus($bonus_id,$data['order_id']);
            if($payment["code"] == "balance"){
                $result = Payment::handle($data['order_id']);
            }else{
                $result = [
                    "pay"=>2,
                    "order_id"=>$data['order_id'],
                    "msg"=>"ok"
                ];
            }

            if($type == 'cart'){
                Shopping::delete(array_map(function ($res){
                    return $res["cart_id"];
                },$cart));
            }

            Promotion::updateStatus($data);
        }catch (\Exception $e){
            return $this->returnAjax($e->getMessage(),$e->getCode() > 0 ? 1 : 0);
        }

        Session::set("order_id",$result["order_id"]);
        $result['url'] = createUrl('order/complete',["id"=>$result["order_id"]]);
        return $this->returnAjax("ok",1,$result);
    }

    public function complete(){
        if(!Session::has("order_id")){
            return $this->_404("您所访问的页面不存在");
        }

        $order = Db::name("order")->where("id",Session::get("order_id"))->find();

        if(empty($order)){
            return $this->_404("您所访问的页面不存在");
        }

        if($order["shipping_type"] == 2){
            $order["store"] = Db::name("store")->where("id",$order["store_id"])->find();
            $order["area_name"] = Area::get_area([
                $order["store"]["province"],$order["store"]["city"],$order["store"]["area"]
            ],",");
        }else{
            $order["area_name"] = Area::get_area([
                $order["province"],$order["city"],$order["area"]
            ],",");
        }

        $order["payment"] = Db::name("payment")->where("id",$order["pay_type"])->find();

        $payment = [];
        try {
            $payment = Payment::handle(Session::get("order_id"));
        }catch (\Exception $ex){}
        Session::delete("order_id");

        return View::fetch("complete",[
            "payment"=>$payment,
            "order"=>$order,
            "web_name"=>"订单完成",
            "web_title"=>G("web_name"),
            "web_keywords"=>"",
            "web_description"=>""
        ]);
    }

    public function pay(){
        $id = Request::param("id","0","intval");
        $order = Db::name("order")->where("id",$id)->find();
        if(empty($order)){
            return $this->_404("您所访问的页面不存在");
        }

        if($order["shipping_type"] == 2){
            $order["store"] = Db::name("store")->where("id",$order["store_id"])->find();
            $order["area_name"] = Area::get_area([
                $order["store"]["province"],$order["store"]["city"],$order["store"]["area"]
            ],",");
        }else{
            $order["area_name"] = Area::get_area([
                $order["province"],$order["city"],$order["area"]
            ],",");
        }

        $order["payment"] = Db::name("payment")->where("id",$order["pay_type"])->find();
        $payment = [];
        try {
            $payment = Payment::handle($id);
        }catch (\Exception $ex){}

        return View::fetch("pay",[
            "payment"=>$payment,
            "order"=>$order,
            "web_name"=>"支付订单",
            "web_title"=>G("web_name"),
            "web_keywords"=>"",
            "web_description"=>""
        ]);
    }

    public function change(){
        if(!Request::isAjax()){
            return $this->_404();
        }

        $id = Request::param("id","","trim,strip_tags");
        $bonus_id = Request::param("bonus_id","0","trim,strip_tags");
        $address_id = Request::param("address_id","0","trim,strip_tags");
        $shipping_type = Request::param("shipping_type","0","intval");
        $store_id = Request::param("store_id","0","intval");
        $product_id = Request::param("sku_id","0","trim,strip_tags");
        $type = Request::param("type","cart","trim,strip_tags");
        $num = Request::param("num","1","intval");

        $array = array_map("intval",explode(",",$id));
        $array = array_filter($array,function ($res){
            return $res != 0;
        });

        if(count($array) <= 0){
            return $this->returnAjax("请选择需要购买的商品",0);
        }else if(empty($type) || !in_array($type,["buy","cart","group","point","second","special","regiment"])){
            return $this->returnAjax("非法操作",0);
        }

        $cart = [];
        if($type == "cart"){
            $rs = Db::name("cart")
                ->where("user_id",Users::get("id"))
                ->where("id","in", implode(",",$array))
                ->select()->toArray();

            if(empty($rs)){
                return $this->returnAjax("请选择商品后在提交订单",0);
            }

            foreach($rs as $k=>$v){
                $cart[$k] = [
                    "activity_id"=>0,
                    "type"=>0,
                    "goods_id"=>$v["goods_id"],
                    "product_id"=>$v["product_id"],
                    "spec_key"=>$v["spec_key"],
                    "nums"=>$v["goods_nums"]
                ];
            }
        }else{
            if($num <= 0){
                $num = 1;
            }

            try{
                $promotion = Promotion::checkOrderType($id,$product_id,$num,$type);
            }catch (\Exception $e){
                return $this->returnAjax($e->getMessage(),0);
            }

            array_push($cart,$promotion);
        }

        try {
            $data = Shopping::get($cart);
        }catch (\Exception $e){
            return $this->returnAjax($e->getMessage(),$e->getCode() > 0 ? 1 : 0,$e->getCode());
        }

        $bonus = Db::name("users_bonus")
            ->alias("u")
            ->field("b.*,u.id as users_bonus_id")
            ->join("promotion_bonus b","u.bonus_id=b.id","LEFT")
            ->where("u.user_id",Users::get("id"))
            ->where("u.status",0)
            ->where("b.end_time > " . time())
            ->where('order_amount <= 0 OR ' . $data["real_amount"] . ' >= order_amount')
            ->select()->toArray();

        $coupon = [];
        foreach($bonus as $key=>$value){
            $coupon[$key] = [
                "id"=>$value["users_bonus_id"],
                "name"=>$value["name"],
                "condition"=>$value["order_amount"] <= 0 ? "无门槛" : "满".$value["order_amount"].'可用',
                "startAt"=>date("Y-m-d",$value["start_time"]),
                "endAt"=>date("Y-m-d",$value["end_time"]),
                "price"=>(int)$value["amount"],
                "valueDesc"=>number_format($value["amount"]),
                "unitDesc"=>"元",
                "reason"=>""
            ];
        }

        $data["bonus"] = $coupon;

        // 检查是否开启到店自提
        $data["is_shipping"] = Db::name("setting")->where("name","is_shipping")->value("value");

        $address = Db::name("users_address")
            ->where("user_id",Users::get("id"))
            ->select()->toArray();

        $addressData = ["default"=>[],"list"=>[],"store"=>[]];
        foreach ($address as $key=>$value){
            $v = [
                "id"=>$value["id"],
                "name"=>$value["accept_name"],
                "tel"=>$value["mobile"],
                "province"=>$value["province"],
                "city"=>$value["city"],
                "area"=>$value["area"],
                "address"=>Area::get_area([$value["province"],$value["city"],$value["area"]],',') . ' ' . $value["address"],
            ];

            if($address_id == $value["id"] || (empty($addressData["default"]) && $value["is_default"])){
                $addressData["default"] = $v;
            }

            $addressData["list"][] = $v;
        }

        $data["address"] = $addressData;
        $addressData["default"] = empty($addressData["default"]) ? (isset($addressData["list"][0]) ? $addressData["list"][0] : []) : $addressData["default"];

        try {
            if($shipping_type == 2){
                $store = Db::name("store")->where("id",$store_id)->find();
                Store::get($data,$store);
            }else{
                Distribution::get($data,$addressData["default"]);
            }
            if($bonus_id > 0){
                Bonus::apply($data,$bonus_id);
            }

        }catch (\Exception $e){
            return $this->returnAjax($e->getMessage(),$e->getCode() > 0 ? 1 : 0,$e->getCode());
        }

        $data["users_price"] = Users::get("amount");
        $content = View::fetch("order/confirm_order",["order"=>$data]);
        return $this->returnAjax("ok",1,$content);
    }

    public function check_pay(){
        $id = Request::param("id","0","intval");
        $order = Db::name("order")->where("id",$id)->find();
        if(empty($order)){
            return $this->returnAjax("订单不存在",2);
        }

        return $this->returnAjax("ok",$order['pay_status']);
    }

}