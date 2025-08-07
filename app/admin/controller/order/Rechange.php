<?php


namespace app\admin\controller\order;

use app\admin\controller\Auth;
use app\common\model\system\Setting as SettingConfig;
use think\facade\Db;
use think\facade\Request;
use app\common\model\users\Rechange as RechangeModel;
use think\facade\View;
use mall\response\Response;

class Rechange extends Auth{

    public function index(){
        if(Request::isAjax()){
            $limit = Request::get("limit");
            $key = Request::get("key/a","","trim,strip_tags");

            $condition = [];
            $arr = ["rechange.order_no","users.username"];
            if((isset($key["type"]) && isset($arr[$key["type"]])) && !empty($key["title"])){
                $condition[] = [$arr[$key["type"]],"like",'%'.$key["title"].'%'];
            }

            $orderDelivery = new RechangeModel();
            $list = $orderDelivery->getList($condition,$limit);

            if(empty($list["data"])){
                return Response::returnArray("当前还没有数据哦！",1);
            }

            return Response::returnArray("ok",0,$list["data"],$list['count']);
        }

        return View::fetch();
    }

    public function setting(){
        $setting = new SettingConfig();
        if(!Request::isAjax()){
            return View::fetch("",[
                "data"=>$setting->getConfigData("order_rechange")
            ]);
        }

        $data = Request::post();
        $list = $data['list'];

        $i=0;
        $array = [];
        foreach($list['num'] as $key=>$value){
            $array[] = [
                "num"=>!empty($list["num"][$key]) ? $list["num"][$key] : "",
            ];

            $i++;
        }

        $setting->saveConfigData("order_rechange",[ "list"=>$array ]);
        return Response::returnArray("操作成功",1);
    }

    public function delete(){
        if(!Request::isAjax()){
            return Response::returnArray("本页面不允许直接访问！",0);
        }

        $id = (int)Request::get("id");
        try {
            $row = Db::name("users_rechange")->where('id',$id)->find();
            if(empty($row)){
                throw new \Exception("您要查找的数据不存在！",0);
            }

            Db::name("users_rechange")->delete($id);
        } catch (\Exception $ex) {
            return Response::returnArray("操作失败，请稍候在试。",0);
        }

        return Response::returnArray("ok");
    }

}