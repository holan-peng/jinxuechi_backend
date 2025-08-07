<?php

namespace app\admin\controller\microapp;


use app\admin\controller\Auth;
use app\common\model\system\Setting as SettingConfig;
use mall\response\Response;
use think\facade\Request;
use think\facade\View;

class Setting extends Auth {

    public function index(){
        if(Request::isAjax()){
            (new SettingConfig())->saveConfigData("toutiao",Request::post());
            return Response::returnArray("操作成功！");
        }

        return View::fetch("",[
            "data"=>(new SettingConfig())->getConfigData("toutiao")
        ]);
    }

    public function pay(){
        if(Request::isAjax()){
            (new SettingConfig())->saveConfigData("toutiao_pay",Request::post());
            return Response::returnArray("操作成功！");
        }

        $data = (new SettingConfig())->getConfigData("toutiao_pay");
        if(empty($data)) $data = [];
        $data["url"] = createUrl("api/toutiao/notify",[],false,true);
        return View::fetch("",[ "data"=>$data ]);
    }

}