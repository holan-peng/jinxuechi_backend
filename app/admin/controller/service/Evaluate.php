<?php


namespace app\admin\controller\service;


use app\admin\controller\Auth;
use mall\model\chat\ChatMessageModel;
use mall\model\chat\ChatRatingModel;
use mall\response\Response;
use think\facade\Request;
use think\facade\View;

class Evaluate extends Auth {

    public function index(){
        if(Request::isAjax()){
            $limit = Request::get("limit");

            $condition = [];
            $users = new ChatRatingModel();
            $list = $users->getList($condition,$limit);

            if(empty($list['data'])){
                return Response::returnArray("当前还没有数据哦！",1);
            }

            return Response::returnArray("ok",0,$list['data'],$list['count']);
        }

        return View::fetch("");
    }

    public function delete(){
        if(!Request::isAjax()){
            return Response::returnArray("本页面不允许直接访问！",0);
        }

        $id = Request::get("id","");
        try {
            ChatRatingModel::where("id",$id)->delete();
        } catch (\Exception $ex) {
            return Response::returnArray("操作失败，请稍候在试。",0);
        }

        return Response::returnArray("ok");
    }

}