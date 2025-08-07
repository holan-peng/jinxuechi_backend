<?php


namespace app\admin\controller\authorize;

use app\admin\controller\Auth;
use think\facade\View;
use think\facade\Cache;

class Upgrade extends Auth {

    public function index(){
        $array = [];
        try{
            $upgradeModel = new \mall\basic\Upgrade();
            $array = $upgradeModel->getInfo();
        }catch (\Exception $ex){}

        return View::fetch("",[
            "data"=>$array
        ]);
    }

    public function system(){
        $array = [];
        try{
            $upgradeModel = new \mall\basic\Upgrade();
            $array = $upgradeModel->getUpdateList();
        }catch (\Exception $ex){
            $array["list"] = [];
        }
        //halt($array);
        return View::fetch("",[
            "data"=>empty($array["list"]) ? [] : $array["list"]
        ]);
    }

    public function log(){
        return View::fetch();
    }

}