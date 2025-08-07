<?php


namespace app\admin\controller\system;

use app\admin\controller\Auth;
use mall\basic\Backup;
use think\facade\Db;
use think\facade\View;
use think\facade\Request;
use mall\response\Response;

class Data extends Auth {

    public function optimize(){
        if(Request::isAjax()){
            return Response::returnArray("ok",0,Db::query("show table status"));
        }

        return View::fetch();
    }

    public function backups(){
        if(Request::isAjax()){
            $backup = new Backup();

            $type = Request::param("type","","trim,strip_tags");
            if($type == 'backup'){
                $backup->export();
                return Response::returnArray("ok",1);
            }

            $arr = [];
            $file = $backup->getDirFile();
            foreach($file as $key=>$value){
                $a = explode("/",$value);
                $arr[$key]['name'] = end($a);
                $arr[$key]['time'] = date("Y-m-d H:i:s",filectime($value));
            }

            return Response::returnArray("ok",0,$arr);
        }

        return View::fetch();
    }

    public function import(){
        $backup = new Backup();
        $file = Request::get("file","","trim,strip_tags");
        try {
            $backup->import($file);
        }catch (\Exception $ex){
            return Response::returnArray($ex->getMessage(),0);
        }

        return Response::returnArray("还原数据成功",1);
    }

    public function delete(){
        $file = Request::get("file","","trim,strip_tags");
        $backup = new Backup();
        $backup->deleteFile($file);
        return Response::returnArray("ok",1);
    }
}