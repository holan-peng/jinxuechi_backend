<?php


namespace app\api\controller\wap;

use mall\basic\Setting;
use mall\library\microapp\MicroApp;
use mall\library\tools\jwt\Token;
use mall\library\wechat\mini\WeMini;
use mall\utils\Tool;
use think\facade\Request;
use think\facade\Db;
use mall\basic\Users;

class Spread extends Base {

    public function index(){
        $setting = new \app\common\model\system\Setting();
        $config = $setting->getConfigData("wemini_base");
        return $this->returnAjax("ok",1,[
            "switch_1"=>$config["is_withdrawal"] == 0 ? 1 : 0,
            "amount"=>Users::get("spread_amount"),
            "amount_count"=>Db::name("users_withdraw_log")->where("user_id",Users::get("id"))->where("withdraw_type",0)->where("status",1)->sum("price"),
            "yesterday_amount"=>Db::name("users_log")->where("user_id",Users::get("id"))->where("action",4)->where("operation",0)->whereTime("create_time","-24 hours")->sum("amount")
        ]);
    }

    public function promotion_list(){
        $page = Request::param("page","1","intval");
        $size = 10;
        $type = Request::param("type",'1',"intval");
        if(!in_array($type,[1,2,3])){
            $type = 1;
        }

        switch($type){
            case 1:
                $count = Db::name("users")
                    ->alias("u")
                    ->field("u.*,SUM(o.order_amount) as sum_order_amount,COUNT(o.id) as order_count")
                    ->join("order o","u.id=o.user_id","LEFT")
                    ->where(["u.spread_id"=>Users::get("id")])
                    ->group("u.id")->count();
                break;
            case 2:
                $count = Db::name('users')
                    ->alias("u")
                    ->field("u.*,SUM(o.order_amount) as sum_order_amount,COUNT(o.id) as order_count")
                    ->join("order o","u.id=o.user_id","LEFT")
                    ->where('u.spread_id','IN',function($query){
                        $query->name('users')->where('spread_id',Users::get("id"))->field('id');
                    })->group("u.id")->count();
                break;
        }


        $total = ceil($count/$size);
        if($total == $page -1){
            return $this->returnAjax("empty",-1,[
                "list"=>[],
                "page"=>$page,
                "total"=>$total,
                "size"=>$size
            ]);
        }

        switch($type){
            case 1:
                $data = Db::name("users")
                    ->alias("u")
                    ->field("u.*,SUM(o.order_amount) as sum_order_amount,COUNT(o.id) as order_count")
                    ->join("order o","u.id=o.user_id","LEFT")
                    ->where(["u.spread_id"=>Users::get("id")])
                    ->group("u.id")
                    ->order("u.id","desc")->limit((($page - 1) * $size),$size)->select()->toArray();
                break;
            case 2:
                $data = Db::name('users')
                    ->alias("u")
                    ->field("u.*,SUM(o.order_amount) as sum_order_amount,COUNT(o.id) as order_count")
                    ->join("order o","u.id=o.user_id","LEFT")
                    ->where('u.spread_id','IN',function($query){
                        $query->name('users')->where('spread_id',Users::get("id"))->field('id');
                    })->group("u.id")->order("u.id","desc")->limit((($page - 1) * $size),$size)->select()->toArray();
                break;
        }

        $list = [];
        foreach($data as $k=>$v){
            $list[$k]["nickname"] = $v["username"];
            $list[$k]["avatar"] = Users::avatar($v["avatar"],true);
            $list[$k]["order_count"] = $v["order_count"];
            $list[$k]["sum_order_amount"] = number_format($v["sum_order_amount"],2);
            $list[$k]["time"] = date("Y-m-d H:i:s",$v["spread_time"]);
        }

        return $this->returnAjax("ok",1,[
            "list"=>$list,
            "page"=>$page,
            "total"=>$total,
            "size"=>$size
        ]);
    }

    public function promotion_order(){
        $page = Request::param("page","1","intval");
        $size = 10;

        $count = Db::name("users_log")
            ->alias("l")
            ->field("l.*,o.create_time as order_time,u.username")
            ->join("order o","l.order_no=o.order_no","LEFT")
            ->join("users u","l.user_id=u.id","LEFT")
            ->where("l.user_id",Users::get("id"))
            ->where("l.action","4")->count();

        $total = ceil($count/$size);
        if($total == $page -1){
            return $this->returnAjax("empty",-1,[
                "list"=>[],
                "page"=>$page,
                "total"=>$total,
                "size"=>$size
            ]);
        }

        $data = Db::name("users_log")
            ->alias("l")
            ->field("l.*,o.create_time as order_time,u.username,o.order_no")
            ->join("order o","l.order_no=o.order_no","LEFT")
            ->join("users u","l.user_id=u.id","LEFT")
            ->where("l.user_id",Users::get("id"))
            ->where("l.action","4")->order('l.id DESC')
            ->limit((($page - 1) * $size),$size)->select()->toArray();

        $list = [];
        foreach($data as $key=>$value){
            $list[$key]['nickname'] = $value['username'];
            $list[$key]['order_no'] = $value['order_no'];
            $list[$key]['amount'] = $value['amount'];
            $list[$key]["avatar"] = Users::avatar(empty($value["avatar"]) ? '' : $value["avatar"],true);
            $list[$key]['time'] = date("Y-m-d H:i:s",$value["order_time"]);
        }

        return $this->returnAjax("ok",1,[
            "list"=>$list,
            "page"=>$page,
            "total"=>$total,
            "size"=>$size
        ]);
    }

    public function commission(){
        $page = Request::param("page","1","intval");
        $size = 10;

        $count = Db::name("users_log")
            ->where("user_id",Users::get("id"))
            ->where("action","4")
            ->where("operation","0")
            ->count();

        $total = ceil($count/$size);
        if($total == $page -1){
            return $this->returnAjax("empty",-1,[
                "list"=>[],
                "page"=>$page,
                "total"=>0,
                "size"=>$size
            ]);
        }

        $data = Db::name("users_log")
            ->where("user_id",Users::get("id"))
            ->where("action","4")
            ->where("operation","0")
            ->order('id DESC')
            ->limit((($page - 1) * $size),$size)->select()->toArray();

        $list = [];
        foreach($data as $key=>$value){
            $list[$key]["description"] = $value["description"];
            $list[$key]["amount"] = $value["amount"];
            $list[$key]['time'] = date("Y-m-d H:i:s",$value["create_time"]);
        }

        return $this->returnAjax("ok",1,[
            "list"=>$list,
            "page"=>$page,
            "total"=>$total,
            "size"=>$size
        ]);
    }

    public function cashrecord(){
        $page = Request::param("page","1","intval");
        $size = 10;

        $count = Db::name("users_withdraw_log")
            ->where("user_id",Users::get("id"))
            ->where("withdraw_type","0")
            ->count();

        $total = ceil($count/$size);
        if($total == $page -1){
            return $this->returnAjax("empty",-1,[
                "list"=>[],
                "page"=>$page,
                "total"=>$total,
                "size"=>$size
            ]);
        }

        $data = Db::name("users_withdraw_log")
            ->where("user_id",Users::get("id"))
            ->where("withdraw_type","0")
            ->order('id DESC')
            ->limit((($page - 1) * $size),$size)->select()->toArray();

        $list = [];
        $status = ["0"=>"审核中","1"=>"己提现","2"=>"未通过"];
        foreach($data as $key=>$value){
            $list[$key]["description"] = $value["msg"];
            $list[$key]["amount"] = $value["price"];
            $list[$key]['status'] = $value["status"];
            $list[$key]['text'] = $status[$value["status"]];
            $list[$key]['time'] = date("Y-m-d H:i:s",$value["create_time"]);
        }

        return $this->returnAjax("ok",1,[
            "list"=>$list,
            "page"=>$page,
            "total"=>$total,
            "size"=>$size
        ]);
    }

    public function settlement(){
        $setting = Db::name("setting")->where(["name"=>"users"])->value("value");
        $setting = json_decode($setting,true);
        $setting["bank"] = explode("|",$setting["bank"]);
        return $this->returnAjax("ok",1,[
            "bank"=>$setting["bank"],
            "money"=>Users::get("spread_amount")
        ]);
    }

    public function settlement_save(){
        $data = Request::post();
        $setting = Db::name("setting")->where(["name"=>"users"])->value("value");
        $setting = json_decode($setting,true);
        if(Db::name("users_withdraw_log")->where(["user_id"=>Users::get("id"),"status"=>0,"withdraw_type"=>0])->count()){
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

        if(Users::get("spread_amount") < $data["price"]){
            return $this->returnAjax("提现失败，您的余额不足",0);
        }

        Db::name("users_withdraw_log")->insert([
            "user_id"=>Users::get("id"),
            "withdraw_type"=>0,
            "bank_name"=>$data["bank_type"],
            "bank_real_name"=>$data["name"],
            "type"=>1,
            "code"=>$data["code"],
            "price"=>$data["price"],
            "status"=>0,
            "create_time"=>time()
        ]);

        return $this->returnAjax("申请提现成功，请等待管理员审核");
    }

    public function qrcode(){
        $post["id"] = Request::post("id","0","intval");
        $post["type"] = Request::post("type","0","intval");
        $post["client"] = Request::post("client","mp","trim,strip_tags");

        $pages = [
            // "pages/goods/view/index",
            "pages/goods/view",
            "pages/group/view/index",
            "pages/point/view/index",
            "pages/regiment/view/index",
            "pages/second/view/index",
            "pages/special/view/index"
        ];

        $params = [];
        $_type = "index";
        if(isset($pages[$post["type"]])){
            $params["page"] = $pages[$post["type"]];
            $_type = explode("/",$pages[$post["type"]])[1];
        }

        switch($_type){
            case "goods":
                if(!Db::name("goods")->where("id",$post["id"])->count()){
                    return $this->returnAjax("您查找的商品不存在",0);
                }
                break;
        }

        $users = Db::name("wechat_qrcode")->where([
            "user_id"=>0,
            "type"=>$post["type"],
            "goods_id"=>$post["id"],
            // "client_type"=>$post["client"]
            "type"=>$post["client"]
        ])->order("id","DESC")->find();
        if(!empty($users) && file_exists(Tool::getRootPath() . "public" . $users["path"])){
            return $this->returnAjax("ok",1,Tool::thumb($users["path"],"",true));
        }

        $params["scene"] = "id=".$post["id"];

        try{
            $token = Token::check();
            $result  = Token::parse($token,"id");
            if(is_array($result)){
                if($row=Db::name("users")->where("id",$result["value"])->find()){
                    $params["scene"] .= "&u=" . $row["id"];
                }
            }
        }catch(\Exception $ex){}

        if($post["client"] == "mp"){
            $result = WeMini::QRCode()->getUnlimited($params);
        }else if($post["client"] == "toutiao"){
            $result = MicroApp::create()->qrcode->create([
                "appname"=>"douyin",
                "path"=>"encode({$params["page"]}?{$params["scene"]})"
            ]);
        }

        if(!is_null(json_decode($result))){
            return $this->returnAjax("获取小程序码出错，请稍后在试。",0);
            // return $this->returnAjax($params,0);
        }

        $path = Tool::getRootPath() . "public/uploads/qrcode/" . date("Ymd") . '/' . $_type . '/' . date("YmdHis") . mt_rand(999,10000) . ".jpg";
        if(!is_dir(dirname($path))){
            mkdir(dirname($path),0777,true);
        }

        $file = fopen($path,"w");
        fwrite($file,$result);
        fclose($file);

        $qrcode = str_replace(Tool::getRootPath() . "public","",$path);
        Db::name("wechat_qrcode")->insert([
            "user_id"=>0,
            "type"=>$post["type"],
            "goods_id"=>$post["id"],
            "path"=>$qrcode,
            "client_type"=>$post["client"],
            "create_time"=>time()
        ]);

        return $this->returnAjax("ok",1,Tool::thumb($qrcode,"",true));
    }

    public function poster(){
        $config = Setting::get("wemini_base");

        $users = Db::name("wechat_qrcode")->where("user_id",Users::get("id"))->order("id","DESC")->find();

        if(!empty($users) && file_exists(Tool::getRootPath() . "public" . $users["path"])){
            return $this->returnAjax("ok",1,[
                "poster"=>Tool::thumb($config["images"],"",true),
                "qrcode"=>Tool::thumb($users["path"],"",true),
            ]);
        }

        $result = (WeMini::QRCode()->getUnlimited([
            "scene"=>"u=" . Users::get("id")
        ]));

        if(!is_null(json_decode($result))){
            return $this->returnAjax("获取小程序码出错，请稍后在试。",0);
        }

        $path = Tool::getRootPath() . "public/uploads/qrcode/" . date("Ymd") . '/' . Users::get("id") . ".jpg";
        if(!is_dir(dirname($path))){
            mkdir(dirname($path),0777,true);
        }

        $file = fopen($path,"w");
        fwrite($file,$result);
        fclose($file);

        $qrcode = str_replace(Tool::getRootPath() . "public","",$path);
        Db::name("wechat_qrcode")->insert([
            "user_id"=>Users::get("id"),
            "path"=>$qrcode,
            "create_time"=>time()
        ]);

        return $this->returnAjax("ok",1,[
            "poster"=>Tool::thumb($config["images"],"",true),
            "qrcode"=>Tool::thumb($qrcode,"",true),
        ]);
    }

}