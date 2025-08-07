<?php


namespace mall\command;


use think\facade\Db;

class Cart {

    public static function clear($data){
        if(empty($data)){
            return ;
        }

        Db::name("system_queue")->where("id",$data["id"])->update([
            "status"=>2,
            "start_time"=>microtime(true)
        ]);

        try{
            $time = 30;
            $count = Db::name("cart")->where("create_time","<=",(time() - ($time * 60 * 60 * 24)))->count();
            Db::name("cart")->where("create_time","<=",(time() - ($time * 60 * 60 * 24)))->delete();
            Db::name("system_queue")->where("id",$data["id"])->update([
                "exec_time"=>$data["exec_time"],
                "status"=>$data["exec_type"] == 1 ? 1 : 3,
                "exec_desc"=>"执行完成,清理购物车数据:{$count} 条",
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