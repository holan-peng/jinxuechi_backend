<?php

namespace app\admin\controller\users;

use app\admin\controller\Auth;
use app\common\model\users\Users;
use mall\response\Response;
use think\facade\Db;
use think\facade\Request;
use think\facade\View;

class Spread extends Auth {

    public function index(){
        $pid = Request::param("pid","0","intval");
        if(Request::isAjax()){
            $limit = Request::get("limit");
            $key = Request::get("key/a","","trim,strip_tags");

            $condition = "(users.is_spread=1 || users.spread_time > 0)";

            if(!empty($key["title"])){
                $condition .= ' AND (users.username LIKE "%'.$key['title'].'%" OR users.nickname LIKE "%'.$key['title'].'%")';
            }

            if($pid > 0){
                $condition .= ' AND users.spread_id=' . $pid;
            }

            $users = new Users();
            $list = $users->getList($condition,$limit);

            if(empty($list['data'])){
                return Response::returnArray("当前还没有数据哦！",1);
            }

            foreach($list['data'] as $key=>$value){
                $spread = $value["spread_id"] == 0 ? '分销商' : Db::name("users")->where("id",$value["spread_id"])->find();
                $list['data'][$key]['spread_name'] = is_array($spread) ? getUserName($spread) : $spread;
                $list['data'][$key]['username'] = getUserName($value);

                $log = Db::name("users_log")->field("SUM(amount) as count")
                    ->where(["user_id" => $value["id"], "action" => 4, "operation" => 0])->find();
                $list['data'][$key]['brokerage_amount'] = number_format($log["count"], 2);

                $list['data'][$key]['pay_count'] = Db::name("users_log")
                    ->where(["user_id" => $value["id"], "action" => 4, "operation" => 0])->count();

                $users_withdraw_log = Db::name("users_withdraw_log")
                    ->field("SUM(price) as count")->where(["user_id" => $value["id"], "status" => 1])->find();
                $list['data'][$key]['withdraw_amount'] = number_format($users_withdraw_log["count"], 2);

                $list['data'][$key]['order_amount'] = number_format(Db::name("order")
                    ->alias("o")->join("users_log ul","o.order_no=ul.order_no","LEFT")
                    ->where(["ul.user_id" => $value["id"], "ul.action" => 4, "ul.operation" => 0])
                    ->sum("order_amount"),2);
            }

            return Response::returnArray("ok",0,$list['data'],$list['count']);
        }

        return View::fetch("",[
            'pid'=>$pid
        ]);
    }

    public function log(){
        if(Request::isAjax()){
            $limit = Request::get("limit");
            $key = Request::get("key/a","","trim,strip_tags");
            $id = Request::param("id","0","intval");

            $condition = "user_id={$id}";

            $count = Db::name("users_log")
                ->where(["user_id" => $id, "action" => 4, "operation" => 0])
                ->where($condition)->count();

            $data = Db::name("users_log")
                ->where(["user_id" => $id, "action" => 4, "operation" => 0])
                ->where($condition)
                ->paginate($limit);

            if($data->isEmpty()){
                return Response::returnArray("当前还没有数据哦！",1);
            }

            $list = $data->items();
            foreach($list as $key=>$value){
                $list[$key]['create_time'] = date("Y-m-d H:i:s",$value["create_time"]);
            }

            return Response::returnArray("ok",0,$list,$count);
        }

        return View::fetch("",[
            "id"=>Request::param("id","0","intval")
        ]);
    }

    public function add(){
        $id = Request::param("id","0","intval");
        Db::name("users")->where("id",$id)->update([
            "is_spread"=>1,
            "spread_time"=>time()
        ]);
        return Response::returnArray("ok",1);
    }

    public function close(){
        $id = Request::param("id","0","intval");
        Db::name("users")->where("id",$id)->update(["is_spread"=>0]);
        return Response::returnArray("ok",1);
    }

}