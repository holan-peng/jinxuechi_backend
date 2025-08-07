<?php


namespace app\admin\controller\system;

use app\admin\controller\Auth;
use mall\response\Response;
use think\facade\Db;
use think\facade\Request;
use think\facade\View;

class Store extends Auth {

    public function index(){
        if(Request::isAjax()){
            if(Request::isPost()){
                return Response::returnArray("ok",1,Db::name("setting")->where("name","is_shipping")->update([
                    "value"=>(int)Request::post("checked")
                ]));
            }

            $limit = Request::get("limit");
            $count = Db::name("store")->where("is_del",0)->count();
            $data = Db::name("store")->where("is_del",0)->order('id','DESC')->paginate($limit);

            $array = array_map(function ($res){
                $res["create_time"] = date("Y-m-d H:i:s",$res["create_time"]);
                return $res;
            }, $data->items());

            return Response::returnArray("ok",0,$array,$count);
        }

        return View::fetch("",[
            "checked"=>Db::name("setting")->where("name","is_shipping")->value("value")
        ]);
    }

    public function editor(){
        if(!Request::isAjax()){
            $id = (int)Request::param("id");
            $rs = empty($id) ? [] : Db::name("store")->where("id",$id)->find();
            $province = Db::name('area')->where(['pid' => 0])->select();
            View::assign("province",$province);

            if(!empty($rs["province"])){
                $city = Db::name('area')->where(['pid' => $rs["province"]])->select();
                View::assign("city",$city);
            }

            if(!empty($rs["city"])){
                $area = Db::name('area')->where(['pid' => $rs["city"]])->select();
                View::assign("area",$area);
            }

            return View::fetch("",[
                "data"=>$rs
            ]);
        }

        $data = Request::post();

        try {
            if(!empty($data["id"])){
                Db::name("store")->where("id",$data["id"])->update($data);
            }else{
                $data["create_time"] = time();
                Db::name("store")->insert($data);
            }
        } catch (\Exception $ex) {
            return Response::returnArray("操作失败，请重试。",0);
        }

        return Response::returnArray("操作成功！");
    }

    public function delete(){
        $id = (int)Request::get("id");
        try {
            $row = Db::name("store")->where('id',$id)->find();
            if(empty($row)){
                throw new \Exception("您要查找的数据不存在！",0);
            }

            Db::name("store")->where("id",$id)->update([ "is_del"=>1 ]);
        } catch (\Exception $ex) {
            return Response::returnArray("操作失败，请稍候在试。",0);
        }

        return Response::returnArray("ok");
    }

}