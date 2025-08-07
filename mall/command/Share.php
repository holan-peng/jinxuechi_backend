<?php


namespace mall\command;


use think\facade\Db;

class Share {

    public static function clear($data){
        if(empty($data)){
            return ;
        }

        Db::name("system_queue")->where("id",$data["id"])->update([
            "status"=>2,
            "start_time"=>microtime(true)
        ]);

        try{
            $time = 15;
            $temp = Db::name("users_share_temp")->where("create_time","<=",(time() - ($time * 60 * 60 * 24)))->select()->toArray();
            foreach($temp as $value){
                $path = trim($value['path'],'/');
                !empty($value['path']) && file_exists($path) && unlink($path);
            }
            Db::name("users_share_temp")->where("create_time","<=",(time() - ($time * 60 * 60 * 24)))->delete();
            Db::name("system_queue")->where("id",$data["id"])->update([
                "exec_time"=>$data["exec_time"],
                "status"=>$data["exec_type"] == 1 ? 1 : 3,
                "exec_desc"=>"执行完成,清理临时分享图片:".count($data)." 条",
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