<?php


namespace app\admin\controller\products;

use app\admin\controller\Auth;
use app\common\model\PromotionGroup;
use mall\response\Response;
use mall\utils\Data;
use mall\utils\Date;
use mall\utils\Tool;
use think\facade\Db;
use think\facade\Request;
use think\facade\View;

class Goods extends Auth{

    public function index(){
        if(Request::isAjax()){
            $limit = Request::get("limit","1","intval");
            $key = Request::get("key/a","","trim,strip_tags");

            $condition = [];
            if(isset($key["cat_id"]) && $key["cat_id"] != '-1'){
                $condition["g.cat_id"] = $key["cat_id"];
            }

            if(isset($key["status"]) && $key["status"] != '-1'){
                $condition["g.status"] = $key["status"];
            }

            if(isset($key["brand_id"]) && $key["brand_id"] != '-1'){
                $condition["g.brand_id"] = $key["brand_id"];
            }

            if(!empty($key["title"])){
                $condition[] = ["g.title","like",'%'.$key["title"].'%'];
            }

            $count = Db::name("promotion_group")
                ->alias("p")
                ->join("goods g","g.id=p.goods_id","LEFT")
                ->join("category c","g.cat_id=c.id","LEFT")
                ->where($condition)->count();

            $data = Db::name("promotion_group")
                ->field("g.*,g.id as goods_id,p.id as goods_group_id,c.title as cat_name,p.end_time,p.sell_price as group_price,p.people")
                ->alias("p")
                ->join("goods g","g.id=p.goods_id","LEFT")
                ->join("category c","g.cat_id=c.id","LEFT")
                ->where($condition)->order('g.id desc')->paginate($limit);

            if($data->isEmpty()){
                return Response::returnArray("当前还没有数据哦！",1);
            }

            $list = $data->items();
            foreach($list as $key=>$item){
                $list[$key]['end_time'] = Date::format($item['end_time']);
                $list[$key]['url'] = createUrl("products.index/editor_group",["id"=>$item["id"]]);
                $list[$key]['photo'] = Tool::thumb($item["photo"],"small");
            }

            return Response::returnArray("ok",0,$list,$count);
        }

        $cat = Db::name("category")->where(["status"=>0,"module"=>"goods"])->select()->toArray();
        return View::fetch("",[
            "cat"=>Data::analysisTree(Data::familyProcess($cat)),
            "brand"=>Db::name("products_brand")->where("status",0)->select()->toArray()
        ]);
    }

    public function delete(){
        if(!Request::isAjax()){
            return Response::returnArray("本页面不允许直接访问！",0);
        }

        $id = (int)Request::get("id");
        try {
            $row = Db::name("promotion_group")->find($id);
            if(empty($row)){
                throw new \Exception("您要查找的数据不存在！",0);
            }

            Db::name("promotion_group")->delete($id);
            Db::name("promotion_group_item")->where('pid',$row["id"])->delete();
        } catch (\Exception $ex) {
            return Response::returnArray("操作失败，请稍候在试。",0);
        }

        return Response::returnArray("ok");
    }

}