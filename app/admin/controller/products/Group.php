<?php
namespace app\admin\controller\products;

use app\admin\controller\Auth;
use app\common\model\order\Group as OrderGroup;
use mall\response\Response;
use think\facade\Db;
use think\facade\Request;
use think\facade\View;

class Group extends Auth {

    public function index(){
        if(Request::isAjax()){
            $limit = Request::get("limit","1","intval");

            $orderGroup = new OrderGroup();
            $list = $orderGroup->getList(["pid"=>0],$limit);

            if(empty($list['data'])){
                return Response::returnArray("当前还没有数据哦！",1);
            }

            return Response::returnArray("ok",0,$list['data'],$list['count']);
        }

        return View::fetch("",[]);
    }

    public function detail(){
        $id = Request::param("id","0","intval");
        if(($row = Db::name("order_group")->where("id",$id)->find()) == false){
            $this->error("您查找的内容不存在！");
        }

        $row["username"] = getUserName($row);
        $row["create_time"] = date("Y-m-d H:i:s",$row["create_time"]);
        $row['url'] = createUrl('order.index/detail',['id'=>$row['order_id']]);
        $list = Db::name("order_group")
            ->alias("og")
            ->field("og.*,u.username")
            ->join("users u","u.id=og.user_id","LEFT")
            ->where("pid",$id)->select()->toArray();

        foreach($list as $k=>$v){
            $list[$k]["create_time"] = date("Y-m-d H:i:s",$v["create_time"]);
            $list[$k]['url'] = createUrl('order.index/detail',['id'=>$v['order_id']]);
        }

        return View::fetch("",[
            "data"=>array_merge([$row],$list)
        ]);
    }

}