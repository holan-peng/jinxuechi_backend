<?php


namespace app\admin\controller\service;

use app\admin\controller\Auth;
use mall\basic\Attachments;
use mall\model\chat\ChatServiceModel;
use mall\response\Response;
use think\facade\Db;
use think\facade\Request;
use think\facade\View;

class Index extends Auth {

    public function index(){
        if(Request::isAjax()){
            $limit = Request::get("limit");
            $key = Request::get("key/a","","trim,strip_tags");

            $condition = [];

            if(!empty($key["title"])){
                $condition[] = ["username","like",'%'.$key["title"].'%'];
            }
            $condition[] = ["is_del","=","0"];

            $users = new ChatServiceModel();
            $list = $users->getList($condition,$limit);

            if(empty($list['data'])){
                return Response::returnArray("当前还没有数据哦！",1);
            }

            return Response::returnArray("ok",0,$list['data'],$list['count']);
        }

        return View::fetch("");
    }

    public function editor(){
        if(!Request::isAjax()){
            $id = (int)Request::param("id");
            $rs = empty($id) ? [] : ChatServiceModel::where("id",$id)->find();

            return View::fetch("",[
                "data"=>$rs
            ]);
        }

        $data = Request::post();
        $users = new ChatServiceModel();
        try{
            if($users->where("id",$data["id"])->count()){
                if(!empty($data["password"]) || !empty($data["confirm_password"])){
                    if($data["password"] != $data["confirm_password"]){
                        return Response::returnArray("您输入的两次密码不致。",0);
                    }

                    $data["password"] = md5($data["password"]);
                }else{
                    unset($data['password'],$data['confirm_password']);
                }

                if($users->where("username",$data["username"])->where("id","<>",$data["id"])->count()){
                    return Response::returnArray("该用户名己存在，请更换用户名。",0);
                }

                $users->where("id",$data["id"])->save($data);
            }else{
                if(empty($data["password"])){
                    return Response::returnArray("请填写密码",0);
                }else if(empty($data["confirm_password"])){
                    return Response::returnArray("请填写确认密码",0);
                }else if($data["password"] != $data["confirm_password"]){
                    return Response::returnArray("您输入的两次密码不致。",0);
                }

                if($users->where("username",$data["username"])->count()){
                    return Response::returnArray("该用户名己存在，请更换用户名。",0);
                }

                $data["password"] = md5($data["password"]);
                $users->create($data);
            }
        } catch (\Exception $ex) {
            return Response::returnArray("操作失败，请重试。",0);
        }

        return Response::returnArray("操作成功！");
    }

    public function delete(){
        if(!Request::isAjax()){
            return Response::returnArray("本页面不允许直接访问！",0);
        }

        $id = Request::get("id","");
        try {
            if (ChatServiceModel::where('id', $id)->count()) {
                ChatServiceModel::where('id', $id)->update([
                    "is_del"=>1,"delete_time"=>time()
                ]);
            }
        } catch (\Exception $ex) {
            return Response::returnArray("操作失败，请稍候在试。",0);
        }

        return Response::returnArray("ok");
    }

}