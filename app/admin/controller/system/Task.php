<?php


namespace app\admin\controller\system;

use app\admin\controller\Auth;
use think\facade\Db;
use think\facade\Request;
use mall\response\Response;
use think\facade\View;
use app\common\model\system\Queue;
use app\common\model\system\Setting as SettingConfig;

class Task extends Auth {

    public function index(){
        if(Request::isAjax()){
            $limit = Request::get("limit");
            $queue = new Queue();
            $list = $queue->getList([],$limit);

            if(empty($list["data"])){
                return Response::returnArray("当前还没有数据哦！",1);
            }

            return Response::returnArray("ok",0,$list["data"],$list["count"]);
        }

        return View::fetch();
    }

    public function editor(){
        if(!Request::isAjax()){
            $id = (int)Request::param("id");
            $rs = empty($id) ? [] : Db::name("system_queue")->where("id",$id)->find();

            return View::fetch("",[
                "data"=>$rs
            ]);
        }

        $data = Request::post();
        $queue = new Queue();
        try{
            if($queue->where("id",$data["id"])->count()){
                $queue->where("id",$data["id"])->save($data);
            }else{
                $queue->create($data);
            }
        } catch (\Exception $ex) {
            return Response::returnArray("操作失败，请重试。",0);
        }

        return Response::returnArray("操作成功！");
    }

    public function reset(){
        $id = (int)Request::get("id");
        try {
            $row = Db::name("system_queue")->where('id',$id)->find();
            if(empty($row)){
                throw new \Exception("您要查找的数据不存在！",0);
            }

            Db::name("system_queue")->where("id",$id)->update([
                "status"=>1,
                "exec_desc"=>"",
                "count"=>"0",
                "exec_time"=>time(),
                "create_time"=>time()
            ]);
        } catch (\Exception $ex) {
            return Response::returnArray("操作失败，请稍候在试。",0);
        }

        return Response::returnArray("ok");
    }

    public function delete(){
        $id = (int)Request::get("id");
        try {
            $row = Db::name("system_queue")->where('id',$id)->find();
            if(empty($row)){
                throw new \Exception("您要查找的数据不存在！",0);
            }

            Db::name("system_queue")->delete($id);
        } catch (\Exception $ex) {
            return Response::returnArray("操作失败，请稍候在试。",0);
        }

        return Response::returnArray("ok");
    }

    public function setting(){
        $setting = new SettingConfig();
        if(Request::isAjax()){
            $data = Request::post();
            $data["unit"] = (int)$data["unit"];
            $setting->saveConfigData("task",$data);
            return Response::returnArray("操作成功",1);
        }

        return View::fetch("",[
            "data"=>$setting->getConfigData("task")
        ]);
    }
}