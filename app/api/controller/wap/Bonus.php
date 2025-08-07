<?php

namespace app\api\controller\wap;

use think\facade\Db;
use think\facade\Request;
use app\common\model\promotion\Bonus as PromotionBonus;
use app\common\model\users\Bonus as UsersBonus;
use mall\basic\Users;

class Bonus extends Base {

    public function index(){
        $page = Request::param("page","1","intval");
        $size = 10;

        try{
            $condition = 'type=0 and status=0 and end_time > ' . time();
            $bonus = new PromotionBonus();
            $list = $bonus->getList($condition,$size,$page);
        }catch(\Exception $ex){
            return $this->returnAjax($ex->getMessage(),$ex->getCode());
        }

        $data = [];
        foreach($list['data'] as $key=>$value){
            $data[$key] = [
                "id"=>$value["id"],
                "name"=>$value["name"],
                "amount"=>number_format($value["amount"]),
                "price"=>$value["order_amount"],
                "end_time"=>date('Y-m-d',$value->getData("end_time"))
            ];

            if($value["giveout"] != 0 && ($value["used"] >= $value["giveout"])){
                $data[$key]['is_receive'] = 2;
            }else{
                $data[$key]['is_receive'] = Db::name("users_bonus")
                    ->where("bonus_id",$value["id"])
                    ->where("user_id",Users::get("id"))
                    ->count();
            }
        }

        return $this->returnAjax("ok",1,[
            "list"=>$data,
            "page"=>$page,
            "total"=>$list["total"],
            "size"=>$size
        ]);
    }


    /**
     * 员工可发放的优惠券
     */
    public function staffBonus(){
        $page = Request::param("page","1","intval");
        $size = 10;

        try{
            $condition = 'type=4 and status=0 and end_time > ' . time();
            $bonus = new PromotionBonus();
            $list = $bonus->getList($condition,$size,$page);
        }catch(\Exception $ex){
            return $this->returnAjax($ex->getMessage(),$ex->getCode());
        }

        $data = [];
        foreach($list['data'] as $key=>$value){
            $data[$key] = [
                "id"=>$value["id"],
                "name"=>$value["name"],
                "amount"=>number_format($value["amount"]),
                "price"=>$value["order_amount"],
                "end_time"=>date('Y-m-d',$value->getData("end_time"))
            ];

            if($value["giveout"] != 0 && ($value["used"] >= $value["giveout"])){
                $data[$key]['is_receive'] = 2;
            }else{
                $data[$key]['is_receive'] = Db::name("users_bonus")
                    ->where("bonus_id",$value["id"])
                    ->where("user_id",Users::get("id"))
                    ->count();
            }
        }

        return $this->returnAjax("ok",1,[
            "list"=>$data,
            "page"=>$page,
            "total"=>$list["total"],
            "size"=>$size
        ]);
    }

    public function receive(){
        $id = Request::param("id","0","intval");
        if(($row=Db::name("promotion_bonus")
            ->where("id",$id)
            ->where('type=0 and status=0 and end_time > ' . time())->find()) == false){
            return $this->returnAjax("优惠劵己过期",0,2);
        }

        if($row["giveout"] != 0 && ($row["used"] >= $row["giveout"])){
            return $this->returnAjax("优惠劵己领完",0,1);
        }

        if(Db::name("users_bonus")
            ->where(["user_id"=>Users::get("id"),"bonus_id"=>$id])->count()){
            return $this->returnAjax("该优惠劵您己领取过了",0,1);
        }

        $bonus = new UsersBonus();
        $bonus->save([
            "user_id"=>Users::get("id"),
            "type"=>$row["type"],
            "bonus_id"=>$id,
            "create_time"=>time()
        ]);

        Db::name("promotion_bonus")->where("id",$id)->inc("used")->update();
        return $this->returnAjax("领取成功",1,1);
    }


    /**
     * 由员工为用户添加优惠券
     */
    public function addForClient(){
        $bonus_id = Request::post('bonus_id',0,'intval');
        $user_id = Request::post('user_id',0,'intval');
        $nums = Request::post('bonus_num',1,'intval');
        if($bonus_id == 0 || $user_id == 0){
            return $this->returnAjax("参数错误",0);
        }
        if($nums > 1){
            try {
                for ($i=0; $i < $nums; $i++) { 
                    Db::name('users_bonus')->insert([
                        'bonus_id'=>$bonus_id,
                        'user_id'=>$user_id,
                        'type'=>4,
                        'create_time'=>time()]
                    );
                };
                return $this->returnAjax("操作成功",1);
            } catch (\Exception $e) {
                return $this->returnAjax($e->getMessage(),0);
            }
        }else{
            try {
                Db::name('users_bonus')->insert([
                    'bonus_id'=>$bonus_id,
                    'user_id'=>$user_id,
                    'type'=>4,
                    'create_time'=>time()]
                );
                return $this->returnAjax("操作成功",1);
            } catch (\Exception $e) {
                return $this->returnAjax($e->getMessage(),0);
            }
        }
        // try {
        //     Db::name('users_bonus')->insert([
        //         'bonus_id'=>$bonus_id,
        //         'user_id'=>$user_id,
        //         'type'=>4,
        //         'create_time'=>time()]
        //     );
        //     return $this->returnAjax("操作成功",1);
        // } catch (\Exception $e) {
        //     return $this->returnAjax($e->getMessage(),0);
        // }

    }
}