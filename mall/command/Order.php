<?php


namespace mall\command;

use app\common\model\system\Setting;
use think\facade\Db;

class Order {

    public static function cancle($data){
        if(empty($data)){
            return ;
        }

        Db::name("system_queue")->where("id",$data["id"])->update([
            "status"=>2,
            "start_time"=>microtime(true)
        ]);

        $config = new Setting();
        $setting = $config->getConfigData("order");
        try{
            $time = $setting["cancel_time"];
            $count = Db::name("order")->where(["pay_status"=>0,"status"=>1])->where("create_time","<=",(time() - ($time * 60 * 60 * 24)))->count();
            Db::name("order")->where(["pay_status"=>0,"status"=>1])->where("create_time","<=",(time() - ($time * 60 * 60 * 24)))->update(["status"=>4]);
            Db::name("system_queue")->where("id",$data["id"])->update([
                "exec_time"=>$data["exec_time"],
                "status"=>$data["exec_type"] == 1 ? 1 : 3,
                "exec_desc"=>"执行完成,处理订单数:{$count} 条",
                "end_time"=>microtime(true),
                "count"=>Db::raw("count +1")
            ]);
        }catch (\Exception $ex){
            Db::name("system_queue")->where("id",$data["id"])->update([
                "status"=>4,
                "exec_desc"=>$ex->getMessage(),
                "end_time"=>microtime(true),
                "count"=>Db::raw("count +1")
            ]);
        }
    }

    public static function complete($data){
        if(empty($data)){
            return ;
        }

        Db::name("system_queue")->where("id",$data["id"])->update([
            "status"=>2,
            "start_time"=>microtime(true)
        ]);

        $config = new Setting();
        $setting = $config->getConfigData("order");

        try{
            $time = $setting["complete_time"];
            $condition = [];
            $condition[] = ["delivery_status","=","1"];
            $condition[] = ["status","=","2"];
            $condition[] = ["evaluate_status","=","0"];
            $condition[] = ["accept_time",">","0"];
            $condition[] = ["accept_time","<=",(time() - ($time * 60 * 60 * 24))];

            $count = Db::name("order")->where($condition)->count();
            Db::name("order")->where($condition)->update([
                "evaluate_time"=>time(),"evaluate_status"=>1
            ]);

            Db::name("system_queue")->where("id",$data["id"])->update([
                "exec_time"=>$data["exec_time"],
                "status"=>$data["exec_type"] == 1 ? 1 : 3,
                "exec_desc"=>"执行完成,处理订单数:{$count} 条",
                "end_time"=>microtime(true),
                "count"=>Db::raw("count +1")
            ]);
        }catch (\Exception $ex){
            Db::name("system_queue")->where("id",$data["id"])->update([
                "status"=>4,
                "exec_desc"=>$ex->getMessage(),
                "end_time"=>microtime(true),
                "count"=>Db::raw("count +1")
            ]);
        }
    }

    public static function sign($data){
        if(empty($data)){
            return ;
        }

        Db::name("system_queue")->where("id",$data["id"])->update([
            "status"=>2,
            "start_time"=>microtime(true)
        ]);

        $config = new Setting();
        $setting = $config->getConfigData("order");
        try{
            $time = $setting["confirm_time"];
            $condition = [];
            $condition[] = ["pay_status","=","1"];
            $condition[] = ["status","=","2"];
            $condition[] = ["send_time",">","0"];
            $condition[] = ["send_time","<=",(time() - ($time * 60 * 60 * 24))];

            $count = Db::name("order")->where($condition)->count();
            Db::name("order")->where($condition)->chunk(100,function($order){
                foreach($order as $value){
                    Db::name("order")->where(['id'=>$value["id"]])->update([ "accept_time"=>time(),'status' => 5, 'delivery_status'=>1, 'completion_time' => time() ]);
                    \mall\basic\Order::complete($value["order_no"]);
                }
            });

            Db::name("system_queue")->where("id",$data["id"])->update([
                "exec_time"=>$data["exec_time"],
                "status"=>$data["exec_type"] == 1 ? 1 : 3,
                "exec_desc"=>"执行完成,处理订单数:{$count} 条",
                "end_time"=>microtime(true),
                "count"=>Db::raw("count +1")
            ]);
        }catch (\Exception $ex){
            Db::name("system_queue")->where("id",$data["id"])->update([
                "status"=>4,
                "exec_desc"=>$ex->getMessage(),
                "end_time"=>microtime(true),
                "count"=>Db::raw("count +1")
            ]);
        }
    }

}