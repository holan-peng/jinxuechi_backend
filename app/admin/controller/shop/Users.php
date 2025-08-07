<?php

namespace app\admin\controller\shop;

use app\admin\controller\Auth;
use mall\response\Response;
use think\facade\Db;
use think\facade\Request;
use think\facade\View;

class Users extends Auth {

    public function index(){
        if(Request::isAjax()){
            $limit = Request::get("limit");
            $count = Db::name("store_users")->alias("su")
                ->join("store s","su.shop_id=s.id","LEFT")
                ->count();
            $data = Db::name("store_users")->alias("su")
                ->field("su.*, s.shop_name")
                ->join("store s","su.shop_id=s.id","LEFT")
                ->order('id','DESC')->paginate($limit);

            $array = array_map(function ($res){
                $res["create_time"] = date("Y-m-d H:i:s",$res["create_time"]);
                $res["username"] = getUserName(["user_id"=>$res["user_id"]]);
                $res["type"] = ($res["type"]==1)?"<span style='color:#5FB878'>店长</span>":"员工";
                return $res;
            }, $data->items());

            if(empty($array)){
                return Response::returnArray("当前还没有数据哦！",1);
            }

            return Response::returnArray("ok",0,$array,$count);
        }

        return View::fetch();
    }

    public function editor(){
        if(!Request::isAjax()){
            $id = (int)Request::param("id");
            $rs = empty($id) ? [] : Db::name("store_users")->where("id",$id)->find();
            if(!empty($rs)){
                $rs["users"] = Db::name("users")->where("id",$rs["user_id"])->find();
            }

            return View::fetch("",[
                "data"=>$rs,"shop"=>Db::name("store")->where(["is_del"=>0])->select()->toArray()
            ]);
        }

        try {
            $data = Request::post();
            if($data["type"]==1){
                $has_manager = Db::name("store_users")->where(["shop_id"=>$data["shop_id"],"type"=>1])->findOrEmpty();
                if(!empty($has_manager)){
                    return Response::returnArray("当前门店已有店长，不可再次指定",0);
                }
            }
            if(!empty($data["id"])){
                Db::name("store_users")->where("id",$data["id"])->update($data);
            }else{
                $data["create_time"] = time();
                Db::name("store_users")->insert($data);
            }
        } catch (\Exception $ex) {
            return Response::returnArray("操作失败，请重试。",0);
        }

        return Response::returnArray("操作成功！");
    }

    public function delete(){
        $id = (int)Request::get("id");
        try {
            $row = Db::name("store_users")->where('id',$id)->find();
            if(empty($row)){
                throw new \Exception("您要查找的数据不存在！",0);
            }

            Db::name("store_users")->where("id",$id)->delete();
        } catch (\Exception $ex) {
            return Response::returnArray("操作失败，请稍候在试。",0);
        }

        return Response::returnArray("删除成功");
    }

    public function field(){
        if(!Request::isAjax()){
            return Response::returnArray("本页面不允许直接访问！",0);
        }

        $id = (int)Request::get("id");
        $name = strip_tags(trim(Request::get("name")));
        $value = (int)Request::get("value");

        $row = Db::name("store_users")->where('id',$id)->find();
        if(empty($row)){
            throw new \Exception("您要查找的数据不存在！",0);
        }

        try {
            Db::name("store_users")->where("id",$id)->update([$name=>$value]);
        } catch (\Exception $ex) {
            return Response::returnArray("操作失败，请稍候在试！",0);
        }

        return Response::returnArray("ok");
    }

}