<?php


namespace app\home\controller;

use mall\basic\Area;
use mall\basic\Payment;
use mall\basic\Users;
use mall\library\delivery\aliyun\Aliyun;
use think\facade\Config;
use think\facade\Cookie;
use think\facade\Db;
use think\facade\Request;
use think\facade\Session;
use think\facade\View;
use mall\basic\Order;
use mall\utils\Check;
use mall\utils\Tool;
use function Stringy\create;

class Ucenter extends Common {

    protected function initialize(){
        parent::initialize();
        View::assign("web_name","会员中心");
        View::assign("web_title",G("web_name"));
        View::assign("ucenter_menu",Config::get("menu"));
    }

    public function index(){
        $order = Db::name("order")
            ->where("user_id",Session::get("user_id"))
            ->order('id',"DESC")->limit(8)->select()->toArray();

        foreach($order as $key=>$value){
            $order[$key]['order_status'] = Order::getStatus($value);
            $order[$key]['order_status_text'] = Order::getStatusText($order[$key]['order_status']);
        }

        $condition = 'user_id=' . Session::get("user_id");
        return View::fetch("",[
            "count"=>Db::name("order")->where("user_id",Session::get("user_id"))->where("status",5)->count(),
            "order"=>$order,
            "order_1"=>Db::name("order")->where($condition. " and status=1 and pay_status=0")->count(),
            "order_2"=>Db::name("order")->where($condition. " and status=2 and pay_status=1 and distribution_status=0")->count(),
            "order_3"=>Db::name("order")->where($condition. " and status=2 and pay_status=1 and distribution_status in(1,2)")->count(),
            "order_4"=>Db::name("order")->where($condition. " and status=5 and pay_status=1 and delivery_status=1 and evaluate_status in(0,2)")->count(),
            "order_5"=>Db::name("order")->where($condition. " and status=5 and pay_status=1 and delivery_status=1 and evaluate_status=1")->count(),
        ]);
    }

    public function order(){
        $type = Request::param("type","0","intval");

        $condition = 'user_id=' . Session::get("user_id");
        switch($type){
            case 1: // 待付款
                $condition .= ' and status=1 and pay_status=0';
                break;
            case 2: // 待发货
                $condition .= ' and status=2 and pay_status=1 and distribution_status=0';
                break;
            case 3: // 待收货
                $condition .= ' and status=2 and pay_status=1 and distribution_status in(1,2)';
                break;
            case 4: // 待评价
                $condition .= ' and status=5 and pay_status=1 and delivery_status=1 and evaluate_status in(0,2)';
                break;
            case 5: // 己完成
                $condition .= ' and status=5 and pay_status=1 and delivery_status=1 and evaluate_status=1';
                break;
        }

        $order = Db::name("order")
            ->where($condition)
            ->order("id","DESC")
            ->paginate([
                'query'     => ["type"=>$type], //url额外参数
                'list_rows' => 10, //每页数量
            ]);

        $data = [];
        foreach($order as $key=>$value){
            $data[$key] = [
                "order_id"=>$value["id"],
                "shipping_type"=>$value["shipping_type"],
                "order_no"=>$value["order_no"],
                "type"=>Order::getOrderTypeText($value["type"],1),
                "pay_status"=>Order::getPaymentStatusText($value["pay_status"]),
                "order_status"=>Order::getStatusText(\mall\basic\Order::getStatus($value)),
                "order_amount"=>$value["order_amount"],
                "create_time"=>date("Y-m-d H:i:s",$value["create_time"]),
                "active"=>Order::getStatus($value)
            ];

            $goods = Db::name("order_goods")->where("order_id",$value["id"])->select()->toArray();
            foreach($goods as $k=>$v){
                $goods_array = json_decode($v["goods_array"],true);
                $data[$key]['item'][$k] = [
                    "goods_id"=>$v["goods_id"],
                    "title"=>$goods_array["title"],
                    "spec"=>$goods_array["spec"],
                    "thumb_image"=>Tool::thumb($v["thumb_image"],"medium",true),
                    "nums"=>$v["goods_nums"],
                    "price"=>$v["sell_price"]
                ];
            }
        }

        return View::fetch("",[
            "type"=>$type,
            "data"=>$data,
            "page"=>$order->render(),
            "empty"=>"<tr><td colspan='6'>暂无订单</td></tr>"
        ]);
    }

    public function order_detail(){
        $id = Request::param("id","0","intval");

        if(($order = Db::name("order")->where([
                "user_id"=>Session::get("user_id"),"id"=>$id
            ])->find()) == false){
            return $this->_404("您要查找的订单不存在！");
        }

        $order["active"] = Order::getStatus($order);
        $order["create_time"] = date("Y-m-d H:i:s",$order["create_time"]);
        $order["type"] = Order::getOrderTypeText($order["type"]);
        $order["pay_status"]= Order::getPaymentStatusText($order["pay_status"]);
        $order["order_status"]= Order::getStatusText(Order::getStatus($order));
        $order["pay_type"] = Db::name("payment")->where(["id"=>$order["pay_type"]])->value("name");
        $order["region"] = Area::get_area([$order['province'],$order['city'],$order['area']],' ');
        $order["payable_freight"] = Tool::moneyPrefix($order["payable_freight"]);
        $order["order_amount"] = Tool::moneyPrefix($order["order_amount"]);
        $order["promotions"] = Tool::moneyPrefix($order["promotions"]);
        $order["real_amount"] = Tool::moneyPrefix($order["real_amount"]);
        $order["payable_amount"] = Tool::moneyPrefix($order["payable_amount"]);
        $order["users_price"] = Users::get("amount");

        $order_goods = Db::name("order_goods")->where([
            "order_id"=>$id
        ])->select()->toArray();

        $fictitiousArray = [];
        foreach($order_goods as $key=>$value){
            $goods_array = json_decode($value["goods_array"],true);
            $fictitious_array = json_decode($value["fictitious_array"],true);
            if(!empty($fictitious_array) && in_array($order["status"],["2","5"]) && in_array($order["distribution_status"],[1,2])){
                if($fictitious_array["goods_type"] == 1){
                    $fictitious_array["value"] = $fictitious_array["card"];
                }else if($fictitious_array["goods_type"] == 3){
                    $fictitious_array["value"] = Request::domain(). "/" . trim($fictitious_array["value"],"/");
                }

                $fictitiousArray[] = [
                    "type"=>$fictitious_array["goods_type"],
                    "title"=>$goods_array["title"],
                    "content"=>$fictitious_array["value"]
                ];
            }
            $order["item"][$key] = [
                "title"=>$goods_array["title"],
                "spec"=>!empty($goods_array["spec"]) ? $goods_array["spec"] : "",
                "goods_id"=>$value["goods_id"],
                "goods_no"=>$value["goods_no"],
                "thumb_image"=>Tool::thumb($value["thumb_image"],"medium",true),
                "sell_price"=>$value["sell_price"],
                "nums"=>$value["goods_nums"]
            ];
        }

        $order["goods_info"] = $fictitiousArray;

        if($order["shipping_type"] == 2){
            $order["store"] = Db::name("store")->where("id",$order["store_id"])->find();
            $order["area_name"] = Area::get_area([
                $order["store"]["province"],$order["store"]["city"],$order["store"]["area"]
            ],",");
        }

        return View::fetch("",[
            "order"=>$order
        ]);
    }

    public function order_cancel(){
        $id = Request::param("id/d");
        if(($order = Db::name("order")->where('id',$id)->where("user_id",Session::get("user_id"))->find()) == false){
            return $this->_404();
        }

        Db::name("order")
            ->where(["id"=>$id,"distribution_status"=>0,"status"=>1,"user_id"=>Session::get("user_id")])
            ->update(['status' => 3]);

        return redirect(createUrl("ucenter/order_detail",["id"=>$id]));
    }

    public function order_confirm(){
        $id = Request::param("id","0","intval");
        if(($order = Db::name("order")->where([
                "user_id"=>Session::get("user_id"),"id"=>$id
            ])->find()) == false){
            return $this->_404("您要查找的订单不存在！");
        }

        if(!in_array($order["status"],[2,6,7])){
            return $this->_404("该订单不允许此操作");
        }

        try{
            Db::name("order")->where(['id'=>$id])->update([
                'status' => 5,
                'delivery_status'=>1,
                'completion_time' => time()
            ]);

            Order::complete($order["order_no"]);
        }catch (\Exception $e){
            return $this->_404($e->getMessage());
        }

        return redirect(createUrl("order_detail",["id"=>$id]));
    }

    public function order_refund(){
        $id = Request::param("id","0","intval");
        if(($order = Db::name("order")->where(["user_id"=>Users::get("id"),"id"=>$id])->find()) == false){
            if(Request::isAjax()){
                return $this->returnAjax("您要查找的订单不存在!",0);
            }else{
                return $this->_404("您要查找的订单不存在!");
            }
        }

        if(Request::isAjax()){
            $message = Request::param("message","","trim,strip_tags");

            if(empty($message)){
                return $this->returnAjax("请填写退款说明",0);
            }else if(Check::strlen($message) < 5){
                return $this->returnAjax("退款说明请控制在5-120字符内",0);
            }else if(Check::strlen($message) > 120){
                return $this->returnAjax("退款说明请控制在5-120字符内",0);
            }

            try{
                Order::refundmentApply($order,$message);
            }catch(\Exception $e){
                return $this->returnAjax($e->getMessage(),$e->getCode());
            }

            return $this->returnAjax("您的退款申请己提交，请等待管理员审核",create("ucenter/order_detail",["id"=>$order['id']]));
        }

        if(!in_array($order["status"],[2,6,7])){
            return $this->_404("该订单不允许此操作");
        }

        $order_goods = Db::name("order_goods")->where([
            "order_id"=>$id
        ])->select()->toArray();

        $refundment = Db::name("order_refundment")->where("order_id",$id)->find();
        $array = !empty($refundment["order_goods_id"]) ? explode(",",$refundment["order_goods_id"]) : [];
        foreach($order_goods as $key=>$value){
            $goods_array = json_decode($value["goods_array"],true);
            $order["item"][$key] = [
                "title"=>$goods_array["title"],
                "spec"=>!empty($goods_array["spec"]) ? $goods_array["spec"] : "",
                "goods_id"=>$value["goods_id"],
                "goods_no"=>$value["goods_no"],
                "thumb_image"=>Tool::thumb($value["thumb_image"],"medium",true),
                "sell_price"=>$value["sell_price"],
                "nums"=>$value["goods_nums"]
            ];

            $order["item"][$key]["is_refund"] = (!empty($array) && in_array($value["goods_id"],$array)) ? 1 : 0;
        }

        $order["payable_freight"] = Tool::moneyPrefix($order["payable_freight"]);
        $order["order_amount"] = Tool::moneyPrefix($order["order_amount"]);
        $order["promotions"] = Tool::moneyPrefix($order["promotions"]);
        $order["real_amount"] = Tool::moneyPrefix($order["real_amount"]);
        $order["payable_amount"] = Tool::moneyPrefix($order["payable_amount"]);
        $order["is_refund"] = !empty($refundment);
        $order["order_status"] = !empty($refundment) ? Order::getRefundmentText($refundment["pay_status"]) : '';

        return View::fetch("",[
            "order"=>$order,
            "refund"=>$refundment
        ]);
    }

    public function order_express(){
        $id = Request::param("id","0","intval");
        if(($order = Db::name("order")
                ->where(["user_id"=>Session::get("user_id"),"id"=>$id])
                ->where("distribution_status","in","1,2")
                ->find()) == false){
            return $this->_404("您要查找的订单不存在！");
        }

        $orderDelivery = Db::name("order_delivery")->where("order_id",$id)->find();
        if(empty($orderDelivery)){
            return $this->_404("您要查找的订单不存在！");
        }

        $type = strtolower(Db::name("freight")->where("id",$orderDelivery["freight_id"])->value("type"));
        if($type == 'sfexpress'){
            $orderDelivery["distribution_code"] = $orderDelivery["distribution_code"] . ":" . substr($orderDelivery["mobile"],-4);
        }

        $order["region"] = Area::get_area([$order['province'],$order['city'],$order['area']],' ');

        $express = ["expName"=>"", "number"=>"", "takeTime"=>"", "updateTime"=>""];
        try{
            $express = Aliyun::query($orderDelivery["distribution_code"],$type);
        }catch(\Exception $ex){
            $express["list"][] = [
                "status"=>"商家正在通知快递公司",
                "time"=>date("Y-m-d H:i:s",$order["send_time"])
            ];
        }

        return View::fetch("",[
            "order"=>$order,
            "express"=>$express
        ]);
    }

    public function order_evaluate(){
        $id = Request::param("id","0","intval");
        if(($order = Db::name("order")->where([
                "user_id"=>Session::get("user_id"),"id"=>$id
        ])->find()) == false){
            return $this->_404("您要查找的订单不存在！");
        }

        if(Request::isAjax()){
            $message = Request::post("message","","trim,strip_tags");
            $rate = Request::post("rate","5","intval");

            if(empty($message)){
                return $this->returnAjax("请填写评价说明",0);
            }else if(Check::strlen($message) < 5){
                return $this->returnAjax("评价说明请控制在5-120字符内",0);
            }else if(Check::strlen($message) > 120){
                return $this->returnAjax("评价说明请控制在5-120字符内",0);
            }

            if($rate >=5){
                $rate = 5;
            }else if($rate <= 0){
                $rate = 1;
            }

            if(($order = Db::name("order")->where([
                "user_id"=>Session::get("user_id"),"id"=>$id
            ])->find()) == false){
                return $this->returnAjax("您要查找的订单不存在！",0);
            }

            if($order["evaluate_status"] == 1){
                return $this->returnAjax("您的订单己评价！",0);
            }

            $comment = Db::name("users_comment")->where([
                "user_id"=>Session::get("user_id"),
                "order_no"=>$order["order_no"],
                "status"=>0
            ])->select()->toArray();

            Db::startTrans();
            try {
                foreach($comment as $value){
                    Db::name("users_comment")->where('id',$value["id"])->update([
                        "status"=>1,
                        "contents"=>$message,
                        "point"=>$rate,
                        "comment_time"=>time()
                    ]);
                }

                Db::name("order")->where([
                    "user_id"=>Session::get("user_id"),"id"=>$id
                ])->update(["evaluate_status"=>1]);

                Db::commit();
            }catch (\Exception $e){
                Db::rollback();
                return $this->returnAjax("请求出错，请稍后在试",0);
            }

            return $this->returnAjax("评价成功",1,createUrl("order_detail",["id"=>$id]));
        }

        if($order["status"] != 5){
            return $this->_404("该订单不允许此操作");
        }else if($order["evaluate_status"] == 1){
            return $this->_404("该订单己评价");
        }

        $order_goods = Db::name("order_goods")->where([
            "order_id"=>$id
        ])->select()->toArray();

        foreach($order_goods as $key=>$value){
            $goods_array = json_decode($value["goods_array"],true);
            $order["item"][$key] = [
                "title"=>$goods_array["title"],
                "spec"=>!empty($goods_array["spec"]) ? $goods_array["spec"] : "",
                "goods_id"=>$value["goods_id"],
                "goods_no"=>$value["goods_no"],
                "thumb_image"=>Tool::thumb($value["thumb_image"],"medium",true),
                "sell_price"=>$value["sell_price"],
                "nums"=>$value["goods_nums"]
            ];
        }

        $order["payable_freight"] = Tool::moneyPrefix($order["payable_freight"]);
        $order["order_amount"] = Tool::moneyPrefix($order["order_amount"]);
        $order["promotions"] = Tool::moneyPrefix($order["promotions"]);
        $order["real_amount"] = Tool::moneyPrefix($order["real_amount"]);
        $order["payable_amount"] = Tool::moneyPrefix($order["payable_amount"]);

        return View::fetch("",[
            "order"=>$order
        ]);
    }

    public function point(){
        $result = Db::name("users_log")
            ->where(["user_id"=>Session::get("user_id"),"action"=>1])
            ->order("id","DESC")->paginate(10);

        return View::fetch('point',[
            "data"=>$result->items(),
            "page"=>$result->render(),
            "empty"=>"<tr><td colspan='3'>暂无内容</td></tr>"
        ]);
    }

    public function coupon(){
        $type = Request::param("type","1","intval");

        $condition = '';
        $nowTime = time();
        switch($type){
            case 2:
                $condition = 'u.status=1 || ' . $nowTime . ' > b .end_time';
                break;
            case 1:
            default:
                $condition = 'u.status=0 and b.end_time > ' . $nowTime;
        }


        $bonus = Db::name("users_bonus")
            ->alias("u")
            ->field("b.*")
            ->join("promotion_bonus b","u.bonus_id=b.id","LEFT")
            ->where($condition)->where("u.user_id",Session::get("user_id"))
            ->order("u.id","DESC")
            ->paginate(20);

        $data = [];
        foreach($bonus as $key=>$value){
            $data[$key] = [
                "name"=>$value["name"],
                "amount"=>number_format($value["amount"]),
                "price"=>$value["order_amount"],
                "end_time"=>date('Y-m-d H:i:s',$value["end_time"]),
            ];
        }

        return View::fetch("",[
            "type"=>$type,
            "data"=>$data,
            "page"=>$bonus->render(),
            "empty"=>"<tr><td colspan='4'>暂无内容</td></tr>"
        ]);
    }

    public function collect(){
        if(Request::isAjax()){
            $id = Request::param("id","0","intval");
            if(!Db::name("users_favorite")->where(["id"=>$id,"user_id"=>Session::get("user_id")])->delete()){
                return $this->returnAjax("操作失败，请稍后在试。",0);
            }

            return $this->returnAjax("取消关注成功",1);
        }

        $result = Db::name("users_favorite")
            ->field("g.*,f.create_time as add_time,f.id as favorite_id")
            ->alias('f')
            ->join("goods g","f.goods_id=g.id","LEFT")
            ->where(["f.user_id"=>Session::get("user_id")])
            ->order("f.id","DESC")->paginate(10);

        return View::fetch('collect',[
            "data"=>$result->items(),
            "page"=>$result->render(),
            "empty"=>"<tr><td colspan='4'>暂无内容</td></tr>"
        ]);
    }

    public function consult(){
        $result = Db::name("users_consult")
            ->alias("c")
            ->field("c.*,g.title")
            ->join("goods g","c.goods_id=g.id","LEFT")
            ->where(["user_id"=>Session::get("user_id")])
            ->order("c.id","DESC")->paginate(10);

        return View::fetch("",[
            "data"=>$result->items(),
            "page"=>$result->render(),
            "empty"=>"<tr><td colspan='4'>暂无内容</td></tr>"
        ]);
    }

    public function consult_detail(){
        $id = Request::param("id","0","intval");
        $row = Db::name("users_consult")
            ->alias("c")
            ->field("c.*,g.title")
            ->join("goods g","c.goods_id=g.id","LEFT")
            ->where("user_id",Session::get("user_id"))
            ->where("c.pid",0)->find();

        if(empty($row)){
            return $this->_404();
        }

        $row["children"] = Db::name("users_consult")
            ->where("pid",$id)->select()->toArray();

        return View::fetch("",[
            "data"=>$row
        ]);
    }

    public function report(){
        $result = Db::name("users_report")
            ->alias("c")
            ->field("c.*,g.title")
            ->join("goods g","c.goods_id=g.id","LEFT")
            ->where(["user_id"=>Session::get("user_id")])
            ->order("c.id","DESC")->paginate(10);

        return View::fetch("",[
            "data"=>$result->items(),
            "page"=>$result->render(),
            "empty"=>"<tr><td colspan='4'>暂无内容</td></tr>"
        ]);
    }

    public function report_detail(){
        $id = Request::param("id","0","intval");
        $row = Db::name("users_report")
            ->alias("c")
            ->field("c.*,g.title")
            ->join("goods g","c.goods_id=g.id","LEFT")
            ->where("user_id",Session::get("user_id"))
            ->where("c.id",$id)
            ->find();

        if(empty($row)){
            return $this->_404();
        }

        return View::fetch("",[
            "data"=>$row
        ]);
    }

    public function suggest(){
        $result = Db::name("users_suggest")
            ->alias("c")
            ->field("c.*")
            ->where(["user_id"=>Session::get("user_id")])
            ->order("c.id","DESC")->paginate(10);

        return View::fetch("",[
            "data"=>$result->items(),
            "page"=>$result->render(),
            "empty"=>"<tr><td colspan='4'>暂无内容</td></tr>"
        ]);
    }

    public function suggest_detail(){
        $id = Request::param("id","0","intval");
        $row = Db::name("users_suggest")
            ->alias("c")
            ->field("c.*")
            ->where("user_id",Session::get("user_id"))
            ->where("c.id",$id)
            ->find();

        if(empty($row)){
            return $this->_404();
        }

        return View::fetch("",[
            "data"=>$row
        ]);
    }

    public function suggest_editor(){
        $id = Request::param("id/d");
        $data = Db::name("users_suggest")->where(["id"=>$id,"user_id"=>Session::get("user_id")])->find();

        View::assign("data",$data);
        $html = View::fetch("suggest_editor");

        return $this->returnAjax("ok",1,$html);
    }

    public function suggest_update(){
        if(Request::instance()->isAjax()){
            $post = Request::post();
            $data = [];
            $data["title"] = $post["title"];
            $data["content"] = $post["content"];
            $data["id"] = intval($post["id"]);
            $data["status"] = 0;

            $strlen = Check::strlen($data["content"]);
            if($strlen < 5 && $strlen >120){
                return $this->returnAjax("您输入的内容不合法，字符数在5-120个字符内。",0);
            }else if(empty ($data["title"])){
                return $this->returnAjax("请填写收货人姓名",0);
            }

            if(empty($data["id"])){
                $data["create_time"] = time();
                $data["user_id"] = Session::get("user_id");
                Db::name("users_suggest")->insert($data);
            }

            return $this->returnAjax("操作成功！",1);
        }
    }

    public function record_log(){
        $result = Db::name("users_log")
            ->where(["user_id"=>Session::get("user_id")])
            ->where("action","in","0,3")
            ->order("id","DESC")->paginate(10);

        return View::fetch('record_log',[
            "data"=>$result->items(),
            "page"=>$result->render(),
            "empty"=>"<tr><td colspan='4'>暂无内容</td></tr>"
        ]);
    }

    public function recharge(){
        $result = Db::name("users_rechange")
            ->where(["user_id"=>Session::get("user_id")])->where("status","in",[1,2])->order("id","desc")->paginate(10);

        $payment = Db::name("payment")->where("code","in",["wechat-qrcode","alipay-web"])->where(["is_show"=>0,"status"=>0])->order("sort","ASC")->select()->toArray();
        return View::fetch("",[
            "payment"=>$payment,
            "data"=>$result->items(),
            "page"=>$result->render()
        ]);
    }

    public function pay(){
        $payment = Request::param("payment_id","","trim,strip_tags");
        $price = Request::param("account/f","0");

        if(!in_array($payment,["wechat-qrcode","alipay-web"])){
            return $this->_404();
        }

        try{
            $rs = Payment::rechang($payment,$price);
            if($payment == "wechat-qrcode"){
                return $this->returnAjax($rs["msg"],1,[
                    "url"=>createUrl("ajax/qrcode",["data"=>isset($rs['result']['url']) ? $rs['result']['url'] : "生成qrcode失败"],false,true),
                    "id"=>$rs["order_id"]
                ]);
            }else{
                return $rs['result'];
            }
        }catch (\Exception $ex){
            if($payment == "wechat-qrcode"){
                return $this->returnAjax($ex->getMessage(),$ex->getCode());
            }else{
                return $this->_404($ex->getMessage());
            }
        }
    }

    public function check_pay(){
        $id = Request::param("id","0","intval");
        $order = Db::name("users_rechange")->where("id",$id)->find();
        if(empty($order)){
            return $this->returnAjax("订单不存在",2);
        }

        return $this->returnAjax("ok",$order['status']);
    }

    public function address(){
        $result = Db::name("users_address")->where(["user_id"=>Session::get("user_id")])->limit(5)->select()->toArray();
        foreach($result as $key=>$val){
            $result[$key]['area_name'] = Area::get_area([
                $val["province"],$val["city"],$val["area"]
            ],',');
        }

        return View::fetch("address",[
            "data"=>$result
        ]);
    }

    public function address_update(){
        if(Request::instance()->isAjax()){
            $post = Request::post();

            $post["is_default"] = !empty($post["is_default"]) && $post["is_default"] == "on" ? 1 : 0;
            $post["province"] = intval($post["province"]);
            $post["city"] = intval($post["city"]);
            $post["area"] = intval($post["area"]);
            $post["accept_name"] = htmlspecialchars(trim($post["accept_name"]));
            $post["mobile"] = strip_tags(trim($post["mobile"]));
            $post["address"] = trim($post["address"]);
            $post["id"] = intval($post["id"]);

            $strlen = Check::strlen($post["address"]);
            if(!Check::mobile($post["mobile"])){
                return $this->returnAjax("您填写的手机号码不合法！",0);
            }else if($strlen < 5 && $strlen >120){
                return $this->returnAjax("街道地址不合法，字符数在5-120个字符内。",0);
            }else if(empty ($post["accept_name"])){
                return $this->returnAjax("请填写收货人姓名",0);
            }

            if(Db::name("users_address")->where(["user_id"=>Session::get("user_id")])->count() >= 5){
                return $this->returnAjax("您使用的地址己达上限，收货地址不允许超过5个",0);
            }

            if(empty($post["id"])){
                $post["create_time"] = time();
                $post["user_id"] = Session::get("user_id");
                Db::name("users_address")->insert($post);
            }else{
                Db::name("users_address")
                    ->where(["user_id"=>Session::get("user_id"),"id"=>$post['id']])
                    ->update($post);
            }

            return $this->returnAjax("操作成功！",1);
        }
    }

    public function address_editor(){
        $id = Request::param("id/d");
        $data = Db::name("users_address")->where(["id"=>$id,"user_id"=>Session::get("user_id")])->find();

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

        View::assign("data",$data);
        $html = View::fetch("address_editor");

        return $this->returnAjax("ok",1,$html);
    }

    public function address_delete(){
        if(Request::isAjax()){
            $id = Request::param("id","0","intval");
            if(!Db::name("users_address")->where(["user_id"=>Session::get("user_id"),"id"=>$id])->delete()){
                return $this->returnAjax("删除失败，请稍后在试。",0);
            }

            return $this->returnAjax("删除地址成功！");
        }

        return $this->_404("本页面不允许直接访问！");
    }

    public function info(){
        if(Request::isAjax()){
            $post = Request::post();

            $data = [];
            $data["nickname"] = htmlspecialchars(trim($post['nickname']));
            $data["sex"] = in_array($post["sex"], [0,1,2]) ? $post["sex"] : 1;
            $data["birthday"] = !empty($post["birthday"]) ? strtotime($post["birthday"]) : 0;

            Db::name("users")->where("id",Session::get("user_id"))->update($data);
            return $this->returnAjax("更新资料成功！");
        }

        return View::fetch("",[
            "data"=>G("users")
        ]);
    }

    public function password(){
        if(Request::isAjax()){
            $data = Request::post();

            if(empty($data["old_password"])){
                return $this->returnAjax("请填写旧密码！",0);
            }

            if(empty($data["password"])){
                return $this->returnAjax("请填写新密码！",0);
            }else if(empty($data["confirm_password"])){
                return $this->returnAjax("请填写确认密码！",0);
            }else if(!Check::password($data["password"])){
                return $this->returnAjax("您填写的密码不合法，不能包含非法字符 长度在6-18个字符",0);
            }else if($data["password"] != $data["confirm_password"]){
                return $this->returnAjax("您填写的两次密码不相等",0);
            }

            $user = Db::name("users")->where(["id"=>Session::get("user_id")])->find();

            if(md5($data["old_password"]) != $user["password"]){
                return $this->returnAjax("您输入的旧密码错误！",0);
            }

            if(!Db::name("users")->where(["id"=>Session::get("user_id")])->update([
                "password"=>md5($data['password'])
            ])){
                return $this->returnAjax("更新密码出错，请稍后在试。",0);
            }

            Session::delete("user_id");
            Cookie::delete("user");
            return $this->returnAjax("修改密码成功！",1,createUrl("users/login"));
        }

        return View::fetch();
    }

    public function promotion_type(){
        return View::fetch("",[
            "amount_count"=>Db::name("users_withdraw_log")->where("user_id",Session::get("user_id"))->where("withdraw_type",0)->where("status",1)->sum("price"),
            "yesterday_amount"=>Db::name("users_log")->where("user_id",Session::get("user_id"))->where("action",4)->where("operation",0)->whereTime("create_time","-24 hours")->sum("amount"),
            "qrcode"=>createUrl("ajax/qrcode",["data"=>urlencode("spread_id")],false,true)
        ]);
    }

    public function promotion_list(){
        $type = Request::instance()->param("type",'1',"intval");
        if(!in_array($type,[1,2])){
            $type = 1;
        }

        if($type == 1){
            $data = Db::name("users")
                ->alias("u")
                ->field("u.*,SUM(o.order_amount) as sum_order_amount,COUNT(o.id) as order_count")
                ->join("order o","u.id=o.user_id","LEFT")
                ->where(["u.spread_id"=>G("users.id")])
                ->group("u.id")
                ->order("u.id","desc")->paginate(20);
        }else{
            $data = Db::name('users')
                ->alias("u")
                ->field("u.*,SUM(o.order_amount) as sum_order_amount,COUNT(o.id) as order_count")
                ->join("order o","u.id=o.user_id","LEFT")
                ->where('u.spread_id','IN',function($query){
                    $query->name('users')->where('spread_id',G("users.id"))->field('id');
                })->group("u.id")->order("u.id desc")->paginate(20);
        }

        $list = [];
        foreach($data as $k=>$v){
            $list[$k] = $v;
            $list[$k]["sum_order_amount"] = number_format($v["sum_order_amount"],2);
            $list[$k]["spread_time"] = date("Y-m-d H:i:s",$v["spread_time"]);
        }

        return View::fetch("",[
            "data"=>$list,
            "page"=>$data->render(),
            "type"=>$type,
            "empty"=>"<tr><td colspan='5'>暂无内容</td></tr>"
        ]);
    }

    public function promotion_order(){
        $data = Db::name("users_log")
            ->alias("l")
            ->field("l.*,o.create_time as order_time,u.username")
            ->join("order o","l.order_no=o.order_no","LEFT")
            ->join("users u","l.user_id=u.id","LEFT")
            ->where("l.user_id",Session::get("user_id"))
            ->where("l.action","4")
            ->order('l.id',"DESC")->paginate(10);

        $list = $data->items();
        foreach($list as $key=>$value){
            $list[$key] = $value;
            $list[$key]['order_time'] = date("Y-m-d H:i:s",$value["order_time"]);
        }

        return View::fetch("",[
            "data"=>$list,
            "page"=>$data->render(),
            "empty"=>"<tr><td colspan='5'>暂无内容</td></tr>"
        ]);
    }

    public function commission(){
        $data = Db::name("users_log")
            ->where("user_id",Session::get("user_id"))
            ->where("action","4")
            ->order('id',"DESC")->paginate(10);

        $list = $data->items();
        foreach($list as $key=>$value){
            $list[$key] = $value;
            $list[$key]['create_time'] = date("Y-m-d H:i:s",$value["create_time"]);
        }

        return View::fetch("",[
            "data"=>$list,
            "page"=>$data->render(),
            "empty"=>"<tr><td colspan='5'>暂无内容</td></tr>"
        ]);
    }

    public function settlement(){
        $setting = Db::name("setting")->where(["name"=>"users"])->value("value");
        $setting = json_decode($setting,true);
        $setting["bank"] = explode("|",$setting["bank"]);
        if(Request::isAjax()){
            $data = Request::post();

            if(Db::name("users_withdraw_log")->where(["id"=>Session::get("user_id"),"status"=>0])->count()){
                return $this->returnAjax("您还有提现申请未处理。",0);
            }

            if(empty($data["name"])){
                return $this->returnAjax("请填写持卡人。",0);
            }

            if(empty($data["code"])){
                return $this->returnAjax("请填写卡号。",0);
            }

            if(empty($data["price"])){
                return $this->returnAjax("请填写金额。",0);
            }

            if($data["price"] < $setting["amount"]){
                return $this->returnAjax("提现金额不能小于" . $setting["amount"],0);
            }

            Db::name("users_withdraw_log")->insert([
                "user_id"=>Session::get("user_id"),
                "withdraw_type"=>0,
                "bank_name"=>$data["bank_type"],
                "bank_real_name"=>$data["name"],
                "type"=>1,
                "code"=>$data["code"],
                "price"=>$data["price"],
                "status"=>0,
                "create_time"=>time()
            ]);

            return $this->returnAjax("申请提现成功，请等待管理员审核！");
        }

        return View::fetch("",[
            "data"=>$setting
        ]);
    }

    public function cashrecord(){
        $data = Db::name("users_withdraw_log")
            ->where("user_id",Session::get("user_id"))
            ->order('id',"DESC")->paginate(10);

        $list = $data->items();
        $arr = ["审核中","已提现","未通过"];
        foreach($list as $key=>$value){
            $list[$key]['status'] = $arr[$value["status"]];
            $list[$key]['msg'] = $value["status"] == 0 ? "处理中" : $value["msg"];
            $list[$key]['create_time'] = date("Y-m-d H:i:s",$value["create_time"]);
            $list[$key]['update_time'] = empty($value["update_time"]) ? 'N/A' : date("Y-m-d H:i:s",$value["update_time"]);
        }

        return View::fetch("",[
            "data"=>$list,
            "page"=>$data->render(),
            "empty"=>"<tr><td colspan='5'>暂无内容</td></tr>"
        ]);
    }

}
