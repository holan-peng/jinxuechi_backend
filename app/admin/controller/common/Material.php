<?php

namespace app\admin\controller\common;

use app\admin\controller\Auth;
use mall\basic\Attachments;
use mall\response\Response;
use think\facade\Db;
use mall\utils\Tool;
use think\facade\Request;
use think\facade\View;

class Material extends Auth {

    public function index(){
        return View::fetch("",[
            "type"=>Request::param("type","image","trim"),
            "callback"=>Request::param("callback","handle","trim")
        ]);
    }

    public function get_cat(){
        return Response::returnArray("ok",1,Db::name("attachment_category")->where("type",Request::param("type","image","trim"))->select()->toArray());
    }

    public function get_list(){
        $type = Request::param("type","image","trim,strip_tags");
        $condition = [];

        switch ($type){
            case "video":
                $condition[] = ["suffix","=","mp4"];
                break;
            case "file":
                $condition[] = ["suffix","in",["zip","rar","txt"]];
                break;
            case "image":
            default:
                $condition[] = ["suffix","in",["jpg","png","gif","jpeg","bmp"]];
        }

        $cat_id = Request::param("cat_id","0","intval");
        if($cat_id > 0){
            $condition[] = ["cat_id","=",$cat_id];
        }

        $data = Db::name("attachments")->where($condition)->order('id','desc')->paginate([
            "list_rows" => 18,
            "query"=>[
                "type"=>$type,
                "cat_id"=>$cat_id
            ]
        ]);

        $list = array_map(function ($res){
            if(in_array(strtolower($res["suffix"]),["zip","rar","txt","mp4"])){
                $res["path"] = '/static/system/images/' . strtolower($res["suffix"]).'.png';
            }else{
                $res["path"] = Tool::thumb($res["path"]);
            }
            $res["create_time"] = date("Y-m-d H:i:s",$res["time"]);
            $res["size"] = Tool::convert($res["size"]);
            return $res;
        },$data->items());

        return Response::returnArray("ok",1,[
            "result"=>$list,
            "count"=>Db::name("attachments")->where($condition)->count(),
            "page"=>$data->render()
        ]);
    }

    public function create_category(){
        $name = Request::param("name","","strip_tags,trim");
        if(empty($name)){
            return Response::returnArray("请填写分类名称",0);
        }

        if(Db::name("attachment_category")->where([ "name"=>$name])->count()){
            return Response::returnArray("分类名称己存在",0);
        }

        Db::name("attachment_category")->insert([ "name"=>$name,"type"=>Request::param("type","image","trim,strip_tags") ]);
        return Response::returnArray("添加成功",1);
    }

    public function delete_category(){
        $id = Request::param("id","0","intval");
        if($row = Db::name("attachment_category")->where(["id"=>$id])->delete()){
            Db::name("attachments")->where(["cat_id"=>$id])->chunk(100,function ($array) {
                foreach($array as $value){
                    if(Db::name("attachments")->where("id",$value["id"])->delete()){
                        Attachments::deleteImage($value);
                    }
                }
            });
            return Response::returnArray("删除成功",1);
        }

        return Response::returnArray("删除失败，请稍后在试",0);
    }

    public function delete(){
        try{
            $id = Request::param("id","","strip_tags");
            $array = array_map("intval",explode(",",$id));
            if(count($array) <= 0){
                return Response::returnArray("请选择需要删除的图片",0);
            }

            Db::name("attachments")->where("id","in",$array)->chunk(100,function ($array) {
                foreach($array as $value){
                    if(Db::name("attachments")->where("id",$value["id"])->delete()){
                        Attachments::deleteImage($value);
                    }
                }
            });

            return Response::returnArray("删除成功",1);
        }catch (\Exception $ex){
            return Response::returnArray($ex->getMessage(),0);
        }
    }

}