<?php


namespace app\admin\controller\service;


use app\admin\controller\Auth;
use app\common\model\system\Setting as SettingConfig;
use mall\response\Response;
use think\facade\Request;
use think\facade\View;

class Setting extends Auth {

    public function index(){
        $setting = new SettingConfig();
        if(Request::isAjax()){
            $data = Request::post();
            $data["type"] = (int)$data["type"];
            $setting->saveConfigData("service",$data);
            return Response::returnArray("操作成功",1);
        }

        return View::fetch("",[
            "data"=>$setting->getConfigData("service")
        ]);
    }

}