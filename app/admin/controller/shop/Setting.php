<?php

namespace app\admin\controller\shop;


use app\admin\controller\Auth;
use mall\response\Response;
use think\facade\Db;
use think\facade\Request;
use think\facade\View;

class Setting extends Auth {

    public function index(){
        if(Request::isAjax()){
            return Response::returnArray("更新配置成功",1,Db::name("setting")->where("name","is_shipping")->update([
                "value"=>(int)Request::post("is_shipping")
            ]));
        }

        return View::fetch("",[
            "data"=>["is_shipping"=>Db::name("setting")->where("name","is_shipping")->value("value")]
        ]);
    }

}