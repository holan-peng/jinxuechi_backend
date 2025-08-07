<?php


namespace app\admin\controller\promotion;


use app\admin\controller\Auth;
use app\common\model\system\Setting as SettingConfig;
use mall\basic\Attachments;
use mall\response\Response;
use think\facade\Db;
use think\facade\Request;
use think\facade\View;

class Luckdraw extends Auth {

    public function index(){
        $setting = new SettingConfig();
        if(Request::isAjax()){
            $data = Request::post();

            $luckdrawInId = [];
            Db::name("luckdraw")->where("1=1")->delete();
            foreach($data["luckdraw"]["data"]['photo'] as $key=>$value){
                $luckdraw_id = isset($data["luckdraw"]["data"]['id'][$key]) ? intval($data["luckdraw"]["data"]['id'][$key]) : 0;
                $luckdraw = [
                    "name"=>isset($data["luckdraw"]["data"]["name"][$key]) ? $data["luckdraw"]["data"]["name"][$key] : "",
                    "photo"=>isset($data["luckdraw"]["data"]["photo"][$key]) ? $data["luckdraw"]["data"]["photo"][$key] : "",
                    "type"=>isset($data["luckdraw"]["data"]["type"][$key]) ? (int)$data["luckdraw"]["data"]["type"][$key] : "",
                    "value"=>isset($data["luckdraw"]["data"]["value"][$key]) ? $data["luckdraw"]["data"]["value"][$key] : "",
                    "store_nums"=>isset($data["luckdraw"]["data"]["num"][$key]) ? (int)$data["luckdraw"]["data"]["num"][$key] : "",
                    "chance"=>isset($data["luckdraw"]["data"]["chance"][$key]) ? (int)$data["luckdraw"]["data"]["chance"][$key] : ""
                ];

                if(Db::name("luckdraw")->where("id",$luckdraw_id)->count()){
                    $luckdrawInId[] = $luckdraw_id;
                    Db::name("luckdraw")->where("id",$luckdraw_id)->save($luckdraw);
                }else{
                    $luckdrawInId[] = Db::name("luckdraw")->insert($luckdraw,true);
                }
            }

            $setting->saveConfigData("luckdraw",$data);
            return Response::returnArray("操作成功",1);
        }

        $data = $setting->getConfigData("luckdraw");
        $data["luckdraw"]["data"] = Db::name("luckdraw")->select()->toArray();
        return View::fetch("",[
            "data"=>!empty($data["luckdraw"]) ? $data["luckdraw"] : []
        ]);
    }

}