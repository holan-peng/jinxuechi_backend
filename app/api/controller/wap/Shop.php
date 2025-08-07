<?php

namespace app\api\controller\wap;


use mall\basic\Order;
use mall\basic\Users;
use mall\response\Response;
use mall\utils\Tool;
use mall\utils\Check;
use think\facade\Db;
use think\facade\Request;
use think\facade\Session;

class Shop extends Base {

    public function index(){
        $shop = Db::name("store_users")->where("user_id",Users::get("id"))->find();

        // 查询今天
        $nowOrderCount = Db::name("order")->where("store_id",$shop["shop_id"])->where("status","=","5")->whereDay("create_time")->count();
        $nowOrderAmount = Db::name("order")->where("store_id",$shop["shop_id"])->where("status","=","5")->whereDay("create_time")->sum("order_amount");

        // 查询昨天
        $yesterdayOrderCount = Db::name("order")->where("store_id",$shop["shop_id"])->where("status","=","5")->whereDay("create_time","yesterday")->count();
        $yesterdayOrderAmount = Db::name("order")->where("store_id",$shop["shop_id"])->where("status","=","5")->whereDay("create_time","yesterday")->sum("order_amount");

        return $this->returnAjax("ok",1,[
            "now"=>$nowOrderCount . " / ￥" . $nowOrderAmount,
            "yesterday"=>$yesterdayOrderCount . " / ￥" . $yesterdayOrderAmount,
            "order_count"=>Db::name("order")->where("store_id",$shop["shop_id"])->where("status","=","5")->count(),
            "order_amount"=>Db::name("order")->where("store_id",$shop["shop_id"])->where("status","=","5")->sum("order_amount")
        ]);
    }

    public function check(){
        $code = Request::param("code","","trim,strip_tags");
        $shop = Db::name("store_users")->where("user_id",Users::get("id"))->find();
        if(($row=Db::name("order")->where(["shipping_code"=>$code])->find()) == false){
            return $this->returnAjax("核销订单不存在!",0);
        }

        if($row["pay_status"] == 0){
            return $this->returnAjax("该订单还未支付",0);
        }else if($row["status"] == 5){
            return $this->returnAjax("该订单己完成，不允许此操作",0);
        }else if($row["status"] == 3){
            return $this->returnAjax("该订单己取消",0);
        }else if(in_array($row["status"],[6,7])){
            return $this->returnAjax("该订单己退款",0);
        }else if($row["status"] == 4){
            return $this->returnAjax("该订单己作废",0);
        }

        if($row["store_id"] != $shop["shop_id"]){
            return $this->returnAjax("该核销订单不属于本门店!",0);
        }

        return $this->returnAjax("ok",1,$row["id"]);
    }

    public function order_detail(){
        $id = Request::post("id","0","intval");
        if(($order = Db::name("order")->where(["id"=>$id])->find()) == false){
            return $this->returnAjax("您要查找的订单不存在！",0);
        }

        $shop = Db::name("store_users")->where("user_id",Users::get("id"))->find();
        if($order["store_id"] != $shop["shop_id"]){
            return $this->returnAjax("该核销订单不属于本门店!",0);
        }

        if($order["pay_status"] == 0){
            return $this->returnAjax("该订单还未支付",0);
        }else if($order["status"] == 5){
            return $this->returnAjax("该订单己完成，不允许此操作",0);
        }else if($order["status"] == 3){
            return $this->returnAjax("该订单己取消",0);
        }else if(in_array($order["status"],[6,7])){
            return $this->returnAjax("该订单己退款",0);
        }else if($order["status"] == 4){
            return $this->returnAjax("该订单己作废",0);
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

        return $this->returnAjax("ok",1,[
            "payable_freight"=>Tool::moneyPrefix($order["payable_freight"]),
            "order_amount"=>Tool::moneyPrefix($order["order_amount"]),
            "promotions"=>Tool::moneyPrefix($order["promotions"]),
            "real_amount"=>Tool::moneyPrefix($order["real_amount"]),
            "payable_amount"=>Tool::moneyPrefix($order["payable_amount"]),
            "item"=>$order["item"]
        ]);
    }

    public function order(){
        $id = Request::param("id","0","intval");
        $row = Db::name("order")->where(["id"=>$id])->find();
        if($row["pay_status"] == 0){
            return $this->returnAjax("该订单还未支付",0);
        }else if($row["status"] == 5){
            return $this->returnAjax("该订单己完成，不允许此操作",0);
        }else if($row["status"] == 3){
            return $this->returnAjax("该订单己取消",0);
        }else if(in_array($row["status"],[6,7])){
            return $this->returnAjax("该订单己退款",0);
        }else if($row["status"] == 4){
            return $this->returnAjax("该订单己作废",0);
        }

        $shop = Db::name("store_users")->where("user_id",Users::get("id"))->find();
        if($row["store_id"] != $shop["shop_id"]){
            return $this->returnAjax("该核销订单不属于本门店!",0);
        }

        $action = '完成';
        $note = '订单【' . $row['order_no'] . '】核销成功';
        Db::name("order")->where(['id'=>$id])->update([
            'status' => 5,
            'completion_time' => time()
        ]);

        // 完成订单并且进行支付
        Order::complete($row['order_no']);

        Db::name("order_log")->insert([
            'order_id' => $id,
            'username' => "核销员：".Users::get("username"),
            'action' => $action,
            'result' => '成功',
            'note' => $note,
            'create_time' => time()
        ]);

        return $this->returnAjax("核销成功",1);
    }


    public function apply(){
        $data["user_id"] = Request::param("user_id",0,"intval");
        $data["address"] = Request::param("address","","trim");
        $data["location"] = Request::param("location","","trim");
        $data["intro"] = "";
        $data["shop_name"] = Request::param("shop_name","","trim");
        $data["mobile"] = Request::param("mobile","","trim");
        $data["realname"] = Request::param("realname","","trim");
        $data["create_time"] = time();
        $data["lat"] = Request::param("lat");
        $data["lng"] = Request::param("lng");
        if(!$data["user_id"]){
            return $this->returnAjax("参数错误",0);
        }
        if($data["address"] == "" || $data["shop_name"]==""){
            return $this->returnAjax("请填写店铺名称及地址",0);
        }
        if($data["realname"] == ""){
            return $this->returnAjax("请填写真实姓名",0);
        }
        if(!Check::mobile($data["mobile"])){
            return $this->returnAjax("请输入有效手机号码",0);
        }
        $name_exist = Db::name("store")->where(["shop_name"=>$data["shop_name"]])->findOrEmpty();
        if(!empty($name_exist)){
            return $this->returnAjax("门店名称重复",0);
        }
        try {
            Db::name("store_apply")->insert($data);
            $user = Db::name("users")->where("id",$data["user_id"])->find();
            if($user["realname"]==""){
                Db::name("users")->where("id",$data["user_id"])->update(["realname"=>$data["realname"]]);
            }
            return $this->returnAjax("操作成功，请等待审核",1);
        } catch (\Exception $e) {
            return $this->returnAjax($e->getMessage(),0);
        }
        
    }


    public function infoByManager(){
        $user_id = Request::get("user_id",0,"intval");
        if(!$user_id){
            return $this->returnAjax("参数错误",0);
        }
        $store_user = Db::name("store_users")->where(["user_id"=>$user_id])->findOrEmpty();
        if(empty($store_user)){
            return $this->returnAjax("该账户下没有店铺",0);
        }
        if($store_user["type"] !=1 || $store_user["status"] !=0){
            return $this->returnAjax("您没有权限查看和修改店铺信息",0);
        }
        $store = Db::name("store")->where("id",$store_user["shop_id"])->find();
        if($store["status"] != 0){
            return $this->returnAjax("该门店暂时没有启用，请联系管理员",0);
        }
        $data = Db::name("store")->where("id",$store_user["shop_id"])->find();
        if(isset($data["day_time"]) && $data["day_time"] !=""){
            $day_time = explode("-",$data["day_time"]);
            $data["start_time"] = $day_time[0];
            $data["end_time"] = $day_time[1];
        }else{
            $data["start_time"] = "10:00";
            $data["end_time"] = "20:00";
        }
        // $day_time = explode("-",$data["day_time"]);
        // $data["start_time"] = $day_time[0];
        // $data["end_time"] = $day_time[1];
        $data["province_name"] = Db::name("area")->where("id",$data["province"])->value("name");
        $data["city_name"] = Db::name("area")->where("id",$data["city"])->value("name");
        $data["area_name"] = Db::name("area")->where("id",$data["area"])->value("name");
        return $this->returnAjax("",1,$data);
    }

    public function shopIdByManager(){
        $user_id = Request::get("user_id",0,"intval");
        $id = Db::name("store_users")->where(["user_id"=>$user_id,"type"=>1])->value("shop_id");
        return $this->returnAjax("",1,["shop_id"=>$id]);
    }


    public function edit(){
        // $data = Request::post();
        $data["id"] = Request::post("id",0,"intval");
        $data["shop_name"] = Request::post("shop_name","","trim,strip_tags");
        $data["intro"] = Request::post("intro","","trim,strip_tags");
        $data["phone"] = Request::post("phone","","trim,strip_tags");
        $data["address"] = Request::post("address","","trim,strip_tags");
        $data["pics"] = Request::post("pics");
        $data["pics"] = json_encode($data["pics"]);
        $data["location"] = Request::post("location","","trim,strip_tags");
        $data["start_time"] = Request::post("start_time","","trim,strip_tags");
        $data["end_time"] = Request::post("end_time","","trim,strip_tags");
        $data["day_time"] = $data["start_time"].'-'.$data["end_time"];
        $area = Request::post("areaCode");
        $data["province"] = $area[0];
        $data["city"] = $area[1];
        $data["area"] = $area[2];
        if($data["shop_name"]==""||$data["address"]==""||$data["phone"]==""||$data["start_time"]==""||$data["end_time"]==""){
            return $this->returnAjax("请填写完整信息",0);
        }
        try {
            Db::name("store")->save($data);
            return $this->returnAjax("操作成功",1);
        } catch (\Exception $e) {
            return $this->returnAjax($e->getMessage(),0);
        }
        
    }


    public function staffList(){
        $user_id = Request::get("user_id",0,"intval");
        if(!$user_id){
            return $this->returnAjax("参数错误",0,[]);
        }
        $store_user = Db::name("store_users")->where(["user_id"=>$user_id,"type"=>1])->findOrEmpty();
        if(empty($store_user)){
            return $this->returnAjax("您没有查看权限",0,[]);
        }
        $store = Db::name("store")->where("id",$store_user["shop_id"])->find();
        if($store["status"] != 0){
            return $this->returnAjax("该门店暂时没有启用，请联系管理员",0);
        }
        $data = Db::name("store_users")
                ->alias("a")
                ->field("a.*,b.realname,b.mobile")
                ->join("users b","b.id = a.user_id","LEFT")
                ->where(["a.shop_id"=>$store_user["shop_id"]])
                ->select()
                ->toArray();
        return $this->returnAjax("",1,$data);
    }

    public function staffEdit(){
        $realname = Request::post("realname","","trim,strip_tags");
        $mobile = Request::post("mobile","","trim,strip_tags");
        $user_id = Request::post("user_id",0,"intval");
        $shop_id = Request::post("shop_id",0,"intval");
        if($user_id == 0){
            // 新增
            // 判断手机号在users表中是否存在，不存在则先新增users，再关联store，反之则直接关联store
            $user = Db::name("users")->where(["mobile"=>$mobile])->findOrEmpty();
            if(empty($user)){
                $data["group_id"] = 1;
                $data["username"] = $mobile;
                $data["password"] = md5("jinxuechi123");
                $data["realname"] = $realname;
                $data["mobile"] = $mobile;
                $data["status"] = 0;
                $data["create_time"] = time();
                Db::name("users")->insert($data);
                $new_user_id =Db::name("users")->getLastInsID();
                $data = [];
                $data["shop_id"] = $shop_id;
                $data["user_id"] = $new_user_id;
                $data["status"] = 0;
                $data["type"] = 2;
                $data["create_time"] = time();
                Db::name("store_users")->insert($data);
                return $this->returnAjax("操作成功",1);
            }
        }else{
            // 修改
            $data["realname"] = $realname;
            $data["mobile"] = $mobile;
            Db::name("users")->where("id",$user_id)->update($data);
            return $this->returnAjax("操作成功",1);
        }
        
    }


    public function staffDel(){
        $id = Request::post("id",0,"intval");
        if(!$id){
            return $this->returnAjax("参数错误",0);
        }
        try {
            Db::name("store_users")->where("id",$id)->delete();
            return $this->returnAjax("操作成功",1);
        } catch (\Exception $e) {
            return $this->returnAjax($e->getMessage(),0);
        }
        
    }

    public function staffInfo(){
        $user_id = Request::get("user_id",0,"intval");
        if(!$user_id){
            return $this->returnAjax("参数错误",0);
        }
        try {
            $info = Db::name("users")->where("id",$user_id)->field("realname,mobile,id as user_id")->find();
            return $this->returnAjax("操作成功",1,$info);
        } catch (\Exception $e) {
            return $this->returnAjax($e->getMessage(),0);
        }
    }
    
    public function list(){
        $mylat = Request::get("lat","");
        $mylng = Request::get("lng","");
        $page = Request::get("page",1,"intval");
        $area_id = Request::get("area_id",0,"intval");
        $city_id = Request::get("city_id",0,"intval");
       
        $where = ["is_del"=>0,"status"=>0];
        if($area_id !=0){
            $where["area"] = $area_id;
        }
        if($city_id !=0){
            $where["city"] = $city_id;
        }
        $list = Db::name("store")->where($where)->page($page,5)->select()->toArray();
        if(!empty($list)){
        
            foreach ($list as $k => $v) {
                $list[$k]["area"] = Tool::getArea($v["province"],$v["city"],$v["area"]);
                $list[$k]["pics"] = json_decode($v["pics"],true);
                if(!is_array($list[$k]["pics"])){
                    $list[$k]["pics"] = [Request::domain()."/static/images/default_shop.png"];
                }
            }
            if($mylat != "" && $mylng != ""){
                foreach ($list as $k => $v) {
                    //计算坐标之间的距离
                    $list[$k]["distance"] = Tool::getDistance($mylng,$mylat,$v["lng"],$v["lat"],1,0);
                    $distance_list[$k] = $list[$k]["distance"];
                    $tmp[$k] = $list[$k]["distance"];
                }
                array_multisort($tmp,SORT_ASC,$list);
            }

        }
        return $this->returnAjax("success",1,$list);
    }
    
    public function uploadImg(){
        $pic = $_FILES["pic"]["name"];
        try{
            $r = move_uploaded_file($_FILES["pic"]["tmp_name"],"uploads/stores/".$_FILES["pic"]["name"]);
        }catch (\Exception $e){
            return $this->returnAjax($e->getMessage(),0);
        }
        if($r){
            return $this->returnAjax("success",1,["pic"=>Request::domain()."/uploads/stores/".$_FILES["pic"]["name"]]);
        }else{
            return $this->returnAjax("fail",0);
        }
    }

}