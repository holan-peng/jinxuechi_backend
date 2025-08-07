<?php

namespace app\admin\controller\users;

use app\admin\controller\Auth;
use mall\basic\Attachments;
use mall\response\Response;
use mall\utils\Tool;
use think\facade\Db;
use think\facade\Request;
use think\facade\View;
use app\common\model\system\Setting as SettingConfig;

class Setting extends Auth {

    public function index(){
        $setting = new SettingConfig();
        if(Request::isAjax()){
            $data = Request::post();
            $data["type"] = (int)$data["type"];
            $data["is_goods_rebate"] = (int)$data["is_goods_rebate"];
            $data["one"] = (int)$data["one"];
            $data["two"] = (int)$data["two"];
            $data["three"] = (int)$data["three"];
            $setting->saveConfigData("spread",$data);
            return Response::returnArray("操作成功",1);
        }

        return View::fetch("",[
            "data"=>$setting->getConfigData("spread")
        ]);
    }

    public function spread(){
        $setting = new SettingConfig();
        if(Request::isAjax()){
            $data = Request::post();

            $share = [];
            foreach($data["share"]['photo'] as $key=>$value){
                $in[] = $value;
                $share[$key] = [
                    "name"=>!empty($data["share"]["name"][$key]) ? $data["share"]["name"][$key] : "",
                    "photo"=>!empty($data["share"]["photo"][$key]) ? $data["share"]["photo"][$key] : ""
                ];
            }

            $data["share"] = $share;
            $setting->saveConfigData("share",$data);
            return Response::returnArray("操作成功",1);
        }

        $data = $setting->getConfigData("share");
        return View::fetch("",[
            "data"=>$data
        ]);
    }

    public function base(){
        $setting = new SettingConfig();
        if(Request::isAjax()){
            $data = Request::post();
            $data["username"] = strip_tags(trim($data["username"]));
            $data["amount"] = (float)$data["amount"];
            $data["bank"] = strip_tags(trim($data["bank"]));
            $setting->saveConfigData("users",$data);
            return Response::returnArray("操作成功",1);
        }

        return View::fetch("",[
            "data"=>$setting->getConfigData("users")
        ]);
    }

    public function register(){
        $setting = new SettingConfig();
        if(Request::isAjax()){
            $data = Request::post();
            $setting->saveConfigData("register",Tool::editor($data["content"]));
            return Response::returnArray("操作成功",1);
        }

        return View::fetch("",[
            "data"=>$setting->getConfigData("register",false)
        ]);
    }

    public function sign(){
        $setting = new SettingConfig();
        if(Request::isAjax()){
            $data = Request::post();

            $list = $data['list'];

            $i=0;
            $array = [];
            foreach($list['name'] as $key=>$value){
                $array[] = [
                    "name"=>!empty($list["name"][$key]) ? $list["name"][$key] : "",
                    "point"=>!empty($list["point"][$key]) ? $list["point"][$key] : "",
                    "sort"=>$i
                ];

                $i++;
            }

            $setting->saveConfigData("users_sign",[
                "list"=>$array,
                "status"=>(int)$data["status"]
            ]);
            $setting->saveConfigData("users_rule",$data["content"]);
            return Response::returnArray("操作成功",1);
        }

        return View::fetch("",[
            "data"=>$setting->getConfigData("users_sign"),
            "content"=>$setting->getConfigData("users_rule",false)
        ]);
    }

}