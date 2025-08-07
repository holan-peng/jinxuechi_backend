<?php


namespace app\api\controller\wap;


use app\common\model\system\Setting;
use app\common\model\users\Bonus as UsersBonus;
use mall\basic\Users;
use think\facade\Db;
use think\facade\Request;

class UsersSign extends Base {

    public function index(){
        $info = Users::info(Users::get("id"));
        $setting = new Setting();
        $config = $setting->getConfigData("users_sign",true);

        $isDay = Db::name("users_sign")->where('user_id', Users::get("id"))->whereTime("create_time","today")->count();
        $isYesterDay = Db::name("users_sign")->where('user_id', Users::get("id"))->whereTime("create_time","yesterday")->count();

        $coupon = Db::name("promotion_bonus")->where("type",1)->where("status",0)->where(time() . "> start_time and end_time > " . time())->select()->toArray();
        $list = [];
        foreach($coupon as $k=>$v){
            $list[$k] = [
                "id"=>$v["id"],
                "name"=>$v["name"],
                "point"=>$v["point"],
                "start_time"=>date("Y-m-d",$v["start_time"]),
                "end_time"=>date("Y-m-d",$v["end_time"]),
                "active"=>Db::name("users_bonus")->where([
                    "user_id"=>Users::get("id"),
                    "bonus_id"=>$v['id'],
                    "type"=>$v["type"],
                    "status"=>0
                ])->count()
            ];
        }

        return $this->returnAjax("ok",1,[
            "username"=>!empty($info["nickname"]) ? $info["nickname"]: $info["username"],
            "point"=>(int)$info["point"],
            "time"=>strtotime("-1 day"),
            "config"=>$config,
            "avatar"=>Users::avatar($info["avatar"]),
            "is_day"=>$isDay,
            "is_yester_day"=>$isYesterDay,
            "sign_count"=> ( !$isDay && !$isYesterDay ? 0 : $info["sign_count"] ),
            "sing_total"=>Db::name("users_sign")->where('user_id', Users::get("id"))->count(),
            "coupon"=>$list
        ]);
    }

    public function send(){
        $setting = new Setting();
        $config = $setting->getConfigData("users_sign",true);

        if(!$config["status"]){
            return $this->returnAjax("签到功能己被管理员关闭",0);
        }

        if(count($config["list"]) <= 0){
            return $this->returnAjax("您还没有配置签到天数，请到后台设置签到相关功能。");
        }

        if(Db::name("users_sign")->where('user_id', Users::get("id"))->whereTime("create_time","today")->count()){
            return $this->returnAjax("您己签到",0);
        }

        $users = Db::name("users")->where("id",Users::get("id"))->find();
        $point = 0;

        // 检查昨天是否签到
        if(Db::name("users_sign")->where('user_id', Users::get("id"))->whereTime("create_time","yesterday")->count()){
            if($users["sign_count"] > (count($config["list"]) -1)) {
                $users["sign_count"] = 0;
            }
        }else{
            $users["sign_count"] = 0;
        }

        foreach ($config["list"] as $key=>$item){
            if($users["sign_count"] == $key){
                $point = $item['point'];
                break;
            }
        }

        $users["sign_count"] += 1;
        $text = "签到奖励";
        if($users["sign_count"] == count($config["list"])){
            $text = "连续签到奖励";
        }

        Db::startTrans();
        try{
            Db::name("users")->where('id', Users::get("id"))->update([
                "sign_count"=>$users["sign_count"],
                "point"=>Db::raw("point+" . $point)
            ]);

            Db::name("users_log")->insert([
                "user_id"=>Users::get("id"),
                "action"=>1,
                "operation"=>0,
                "point"=>$point,
                "description"=>$text,
                "create_time"=>time()
            ]);

            Db::name("users_sign")->insert([
                "user_id"=>Users::get("id"),
                "description"=>$text,
                "point"=>$point,
                "create_time"=>time()
            ]);

            Db::commit();
        }catch (\Exception $ex){
            Db::rollback();
            return $this->returnAjax("签到失败,请稍后在试",0);
        }

        return $this->returnAjax("签到成功",1,[
            "sign_count"=>$users["sign_count"],
            "point"=>Db::name("users")->where('id', Users::get("id"))->value("point")
        ]);
    }

    public function receive(){
        $id = Request::param("id","0","intval");
        if(($row=Db::name("promotion_bonus")
                ->where("id",$id)
                ->where('type=1 and status=0 and end_time > ' . time())->find()) == false){
            return $this->returnAjax("优惠劵己过期",0,2);
        }

        if($row["giveout"] != 0 && ($row["used"] >= $row["giveout"])){
            return $this->returnAjax("优惠劵己领完",0,1);
        }

        if(Db::name("users_bonus")
            ->where(["user_id"=>Users::get("id"),"bonus_id"=>$id,"status"=>0])->count()){
            return $this->returnAjax("该优惠劵您己领取过了",0,1);
        }

        $users = Db::name("users")->where(["id"=>Users::get("id")])->find();
        if($row["point"] > $users["point"]){
            return $this->returnAjax("兑换失败，您的积分不足",0);
        }

        try{
            Db::name("users")->where(["id"=>Users::get("id")])->update([
                "point"=>Db::raw("point-".$row["point"])
            ]);

            Db::name("users_log")->insert([
                "user_id"=>Users::get("id"),
                "action"=>1,
                "operation"=>1,
                "point"=>$row["point"],
                "description"=>"兑换" . $row["name"],
                "create_time"=>time()
            ]);

            $bonus = new UsersBonus();
            $bonus->save([
                "user_id"=>Users::get("id"),
                "type"=>$row["type"],
                "bonus_id"=>$id,
                "create_time"=>time()
            ]);

            Db::name("promotion_bonus")->where("id",$id)->inc("used")->update();
        }catch (\Exception $ex){
            return $this->returnAjax("兑换失败，请稍后在试",0);
        }

        return $this->returnAjax("领取成功",1,Db::name("users")->where('id', Users::get("id"))->value("point"));
    }

    public function point(){
        $page = Request::param("page","1","intval");
        $size = 10;

        $count = Db::name("users_sign")->where([
            "user_id"=>Users::get("id")
        ])->count();

        $total = ceil($count/$size);
        if($total == $page -1){
            return $this->returnAjax("empty",-1,[
                "list"=>[],
                "page"=>$page,
                "total"=>$total,
                "size"=>$size
            ]);
        }

        $result = Db::name("users_sign")
            ->field("description,point,create_time")
            ->where("user_id",Users::get("id"))
            ->order("id","DESC")
            ->limit((($page - 1) * $size),$size)->select()->toArray();

        $data = [];
        foreach($result as $key=>$value){
            $data[$key] = [
                "point"=>'+'.$value["point"],
                "operation"=>'',
                "description"=>$value["description"],
                "time"=>date("Y-m-d H:i:s",$value["create_time"]),
            ];
        }

        return $this->returnAjax("ok",1,[
            "list"=>$data,
            "page"=>$page,
            "total"=>$total,
            "size"=>$size
        ]);
    }

}