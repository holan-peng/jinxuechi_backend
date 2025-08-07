<?php


namespace app\api\controller\wap;

use app\common\model\system\Setting;
use mall\library\tools\jwt\Token;
use mall\utils\Tool;
use think\facade\Db;
use mall\basic\Users;

class Activity extends Base {

    public function index(){
        $setting = new Setting();
        $rs = $setting->getConfigData("luckdraw");
        $luckdraw = Db::name("luckdraw")->select()->toArray();
        if(empty($rs["luckdraw"]) || empty($luckdraw)){
            return $this->returnAjax("活动己结束",0);
        }

        $data = $rs["luckdraw"];
        $user_id = 0;
        try {
            $token = Token::check();
            $result  = Token::parse($token,"id");
            if(!is_array($result)){
                throw new \Exception("您还未登录，请先登录",401);
            }

            $users = Users::info($result["value"]);
        }catch (\Exception $ex){
            //return json(["info"=>$ex->getMessage(),"status"=>"-1001"]);
        }

        if($data["type"] == 0){
            $count = Db::name("users_luckdraw")->where("user_id", $user_id)->count();
        }else{
            $startDate = date("Y-m-d 00:00:00");
            $endDate = date("Y-m-d 23:59:59");
            $count = Db::name('users_luckdraw')
                ->where("user_id",$user_id)
                ->whereTime('create_time', '<=', strtotime($endDate))
                ->whereTime('create_time', '>=', strtotime($startDate))->count();
        }

        $num = $data["num"] - $count;
        if($data["status"] == 1){
            $num = 0;
        }

        $result = [];
        foreach($luckdraw as $key=>$val){
            $result[$key] = [
                "prizeId"=>$val["id"],
                "name"=>$val["name"],
                "prizeImage"=>Tool::thumb($val["photo"],null,true)
            ];
        }

        $tips = Db::name("users_luckdraw")
            ->where("type",1)
            ->where("user_id", Users::get("id"))->select()->toArray();
        return $this->returnAjax("ok",1,[
            "point"=>$data["point"],
            "pointTotal"=>empty($users["point"]) ? 0 : $users["point"],
            "content"=>$data["content"],
            "count"=> ($num <= 0 ? 0 : $num),
            "data"=>$result,
            "tips"=>array_map(function ($res){
                return [
                    "content"=>$res["description"]
                ];
            },$tips)
        ]);
    }

    public function prize(){
        $setting = new Setting();
        $rs = $setting->getConfigData("luckdraw");
        $luckdraw = Db::name("luckdraw")->select()->toArray();
        if(empty($rs["luckdraw"]) || empty($luckdraw)){
            return $this->returnAjax("活动己结束",0);
        }

        $data = $rs["luckdraw"];

        if($data["type"] == 0){
            $count = Db::name("users_luckdraw")->where("user_id", Users::get("id"))->count();
        }else{
            $startDate = date("Y-m-d 00:00:00");
            $endDate = date("Y-m-d 23:59:59");
            $count = Db::name('users_luckdraw')
                ->where("user_id",Users::get("id"))
                ->whereTime('create_time', '<=', strtotime($endDate))
                ->whereTime('create_time', '>=', strtotime($startDate))->count();
        }

        $num = $data["num"] - $count;
        if($data["status"] == 1){
            $num = 0;
        }

        if($num <= 0){
            return $this->returnAjax("您的抽奖次数己用完",0);
        }

        if($data["point"] > Users::get("point")){
            return $this->returnAjax("您的积分不足",0);
        }

        $result = [];
        foreach($luckdraw as $key=>$val){
            $result[$key] = [
                "prizeId"=>$val["id"],
                "name"=>$val["name"],
                "store_nums"=>$val["store_nums"],
                "chance"=>$val["chance"],
                "type"=>$val["type"],
                "value"=>$val["value"],
            ];
        }

        $arr = [];
        foreach ($result as $key => $val) {
            $arr[$val['prizeId']] = $val['chance'];
        }

        $index = Tool::getRandPrize($arr);

        $res = [];
        foreach($result as $item){
            if($item["prizeId"] == $index){
                $res = $item;
                break;
            }
        }

        if($res["store_nums"] <= 0){
            return $this->returnAjax("很抱歉，您来晚了，当前奖品 {$res['name']} 已无库存，本次抽奖不扣除积分",0);
        }

        try{
            Db::startTrans();
            Db::name("users")->where("id",Users::get("id"))->dec("point",$data["point"])->update();
            Db::name("users_log")->insert([
                "user_id"=>Users::get("id"),
                "action"=>1,"operation"=>1,"point"=>$data["point"],
                "description"=>"您在抽奖活动消费了 {$data["point"]} 积分"
            ]);

            $description = "";
            if($res["type"] == 1){
                Db::name("users")->where("id",Users::get("id"))->inc("point",$res["value"])->update();
                $description = "您参与抽奖活动抽中了 {$res["value"]} 积分";
                Db::name("users_log")->insert([
                    "user_id"=>Users::get("id"),
                    "action"=>1,"operation"=>0,"point"=>$data["point"],
                    "description"=>$description
                ]);
            }else if($res["type"] == 0){
                $description = "很遗憾，没有中奖，请再接再厉！";
            }

            // 减少库存
            if($res["type"] != 0){
                Db::name("luckdraw")->where("id",$index)->update([
                    "store_nums"=>Db::raw("store_nums - 1")
                ]);
            }

            // 写入日志
            Db::name('users_luckdraw')->insert([
                "user_id"=>Users::get("id"),
                "type"=>$res["type"],
                "description"=>$description,
                "point"=>$res["value"],
                "result"=>json_encode($res,JSON_UNESCAPED_UNICODE),
                "create_time"=>time()
            ]);
            Db::commit();
        }catch (\Exception $ex){
            Db::rollback();
        }

        return $this->returnAjax("ok",1,[
            "prizeId"=>$index,"res"=>[
                "description"=>$description,
            ]
        ]);
    }

}