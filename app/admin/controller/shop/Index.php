<?php

namespace app\admin\controller\shop;

use app\admin\controller\Auth;
use mall\response\Response;
use think\facade\Db;
use think\facade\Request;
use think\facade\View;
use mall\utils\Tool;

class Index  extends Auth{

    public function index(){
        if(Request::isAjax()){
            $limit = Request::get("limit");
            $count = Db::name("store")->where("is_del",0)->count();
            $data = Db::name("store")->where("is_del",0)->order('id','DESC')->paginate($limit);

            $array = array_map(function ($res){
                $res["create_time"] = date("Y-m-d H:i:s",$res["create_time"]);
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
            $rs["store_types"] = Tool::storeTypes();
            // print_r($rs);
            // exit();
            return View::fetch("",[
                "data"=>$rs,
                "photo"=>json_decode($rs['pics'],true)
            ]);
        }

        $data = Request::post();
        $data["pics"] = "";
        if(isset($data['photo']) && $data['photo']!=''){
            $arr = [];
            $arr[0] = Request::domain().$data['photo'];
            $data["pics"] = json_encode($arr);
        }
        try {
            if(!empty($data["id"])){
                Db::name("store")->where("id",$data["id"])->update($data);
            }else{
                $data["create_time"] = time();
                Db::name("store")->insert($data);
            }
        } catch (\Exception $ex) {
            // return Response::returnArray("操作失败，请重试。",0);
            return Response::returnArray($ex->getMessage(),0);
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

    public function field(){
        if(!Request::isAjax()){
            return Response::returnArray("本页面不允许直接访问！",0);
        }

        $id = (int)Request::get("id");
        $name = strip_tags(trim(Request::get("name")));
        $value = (int)Request::get("value");

        $row = Db::name("store")->where('id',$id)->find();
        if(empty($row)){
            throw new \Exception("您要查找的数据不存在！",0);
        }

        try {
            Db::name("store")->where("id",$id)->update([$name=>$value]);
        } catch (\Exception $ex) {
            return Response::returnArray("操作失败，请稍候在试！",0);
        }

        return Response::returnArray("ok");
    }


    public function apply(){
        if(Request::isAjax()){
            $limit = Request::get("limit");
        
            $count = Db::name("store_apply")
                    ->alias("a")
                    ->field("a.*,b.realname")
                    ->join("users b","b.id=a.user_id","LEFT")
                    ->count();
            $data = Db::name("store_apply")
                    ->alias("a")
                    ->field("a.*,b.realname")
                    ->join("users b","b.id=a.user_id","LEFT")
                    ->order('a.id','DESC')
                    ->paginate($limit);

            $array = array_map(function ($res){
                $res["create_time"] = date("Y-m-d H:i:s",$res["create_time"]);
                $res["status"] = (intval($res["passed"]))?"<span style='color:#5FB878'>通过</span>":"<span style='color:#FF5722'>不通过</span>";
                return $res;
            }, $data->items());

            if(empty($array)){
                return Response::returnArray("当前还没有数据哦！",1);
            }

            return Response::returnArray("ok",0,$array,$count);
        }
        return View::fetch();
    }


    public function applyEdit(){
        if(Request::isAjax()){
            $post = Request::post("data");
            $data["id"] = intval($post["id"]);
            $data["user_id"] = intval($post["user_id"]);
            $data["address"] = trim($post["address"]);
            $data["location"] = trim($post["location"]);
            $data["type"] = trim($post["type"]);
            $data["lat"] = trim($post["lat"]);
            $data["lng"] = trim($post["lng"]);
            $data["shop_name"] = trim($post["shop_name"]);
            $data["intro"] = trim($post["intro"]);
            $data["passed"] = intval($post["passed"]);
            $data["mobile"] = trim($post["mobile"]);
            $data["realname"] = trim($post["realname"]);
            try {
                Db::name("store_apply")->save($data);
                if($data["passed"] == 1){
                    Db::transaction(function () use($data){
                        $info = [
                            "shop_name"=>$data["shop_name"],
                            "location"=>$data["location"],
                            "type"=>$data["type"],
                            "lat"=>$data["lat"],
                            "lng"=>$data["lng"],
                            "intro"=>$data["intro"],
                            "phone"=>$data["mobile"],
                            "province"=>3206,
                            "city"=>3207,
                            "address"=>$data["address"],
                            "create_time"=>time(),
                            "pics"=>""
                        ];
                        Db::name("store")->save($info);
                        $shop_id = Db::name("store")->getLastInsID();
                        Db::name("store_users")->insert([
                            "shop_id"=>$shop_id,
                            "user_id"=>$data["user_id"],
                            "type"=>1,
                            "create_time"=>time()
                        ]);
                    });
                }
                return Response::returnArray("操作成功",1);
            } catch (\Exception $e) {
                return Response::returnArray($e->getMessage(),0);
            }
        }
        $id = Request::get("id",0,"intval");
        if(!$id){
            return "<h5>参数错误</h5>";
        }
        $data = Db::name("store_apply")->where("id",$id)->find();
        $data["store_types"] = Tool::storeTypes();
        return View::fetch("",$data);
    }

}