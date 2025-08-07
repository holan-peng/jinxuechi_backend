<?php


namespace app\api\controller\wap;

use mall\utils\Tool;
use think\facade\Db;
use think\facade\Request;
use mall\basic\Users;

class Group extends Base {

    public function index(){
        $page = Request::param("page","1","intval");
        $size = 10;

        $count = Db::name("promotion_group")
            ->alias('pg')
            ->join("goods g","pg.goods_id=g.id","LEFT")
            ->where('g.status',0)->count();


        $total = ceil($count/$size);
        if($total == $page -1){
            return $this->returnAjax("empty",-1,[]);
        }

        $result = Db::name("promotion_group")
            ->alias('pg')
            ->field("pg.*,g.photo")
            ->join("goods g","pg.goods_id=g.id","LEFT")
            ->where('g.status',0)
            ->order('pg.id','desc')->limit((($page - 1) * $size),$size)->select()->toArray();

        $data = array_map(function ($rs){
            $rs["photo"] = Tool::thumb($rs["photo"],"medium",true);
            return $rs;
        },$result);

        return $this->returnAjax("ok",1, [
            "list"=>$data,
            "page"=>$page,
            "total"=>$total,
            "size"=>$size
        ]);
    }

    public function view(){
        $id = Request::param("id","0","intval");
        $goods = Db::name("promotion_group")
            ->alias("pg")
            ->field("g.*,pg.id as group_id,pg.people,pg.sell_price as pg_sell_price,pg.store_nums as pg_store_nums,pg.sum_count as pg_sum_count,pg.start_time,pg.end_time")
            ->join("goods g","pg.goods_id=g.id","LEFT")
            ->where("g.status",0)->where("pg.id",$id)->find();

        if(empty($goods)){
            return $this->returnAjax("拼团商品不存在",0);
        }

        $data = [];

        $data["photo"] = array_map(function ($result){
            return Tool::thumb($result["photo"],"",true);
        }, Db::name("attachments")->field("path as photo")->where([
            "pid"=>$goods["id"],
            "module"=>"goods",
            "method"=>"photo"
        ])->select()->toArray());

        $promotionGroupItem = Db::name("promotion_group_item")
            ->where("pid",$id)->select()->toArray();

        $spec_key = [];
        $groupItems = [];
        foreach($promotionGroupItem as $v){
            $groupItems[$v["spec_key"]] = $v;
            $spec_key[] = $v["spec_key"];
        }

        $goods_item = Db::name("goods_item")
            ->where("spec_key",'in',$spec_key)
            ->where("goods_id",$goods['id'])->select()->toArray();

        $goods_attribute = [];
        $___attr = [];
        foreach($goods_item as $val){
            $spec = explode(",",$val["spec_key"]);
            foreach($spec as $v){
                $spec_Key = explode(":",$v);
                if(!in_array($spec_Key[0].'_'.$spec_Key[1],$___attr)){
                    $___attr[] = $spec_Key[0].'_'.$spec_Key[1];
                    $goods_attribute[] = Db::name("goods_attribute")->where([
                        "goods_id"=>$goods["id"],
                        "attr_id"=>$spec_Key[0],
                        "attr_data_id"=>$spec_Key[1],
                    ])->find();
                }
            }
        }

        $goods_attr = [];
        foreach ($goods_attribute as $key=>$val){
            if(!in_array($val["attr_id"],array_keys($goods_attr))){
                $goods_attr[$val["attr_id"]] = [
                    "id"=>$val["attr_id"],
                    "name"=>$val["name"],
                    "list"=>[]
                ];
            }

            $goods_attr[$val["attr_id"]]["list"][$val["attr_data_id"]] = [
                "id"=>$val["attr_data_id"],
                "pid"=>$val["attr_id"],
                "value"=>$val["value"]
            ];
        }

        $goods_attr = array_values($goods_attr);
        foreach($goods_attr as $key=>$val){
            $goods_attr[$key]['list'] = array_values($val["list"]);
        }

        $data["attr"] = $goods_attr;

        $item = [];
        foreach($goods_item as $key=>$val){
            $value = $groupItems[$val["spec_key"]];
            $sku_id = str_replace([",",":"],["_","_"], $val["spec_key"]);
            $item[$sku_id]["key"] = $val["spec_key"];
            $item[$sku_id]["sell_price"] = $value["sell_price"];
            $item[$sku_id]["goods_weight"] = $val["goods_weight"];
            $item[$sku_id]["store_nums"] = $value["store_nums"];
            $item[$sku_id]["goods_no"] = $val["goods_number"];
            $item[$sku_id]["product_id"] = $val["id"];
        }

        $data['item'] = $item;

        $goods["content"] = Tool::replaceContentImage(Tool::removeContentAttr($goods["content"]));

        $data["goods"] = [
            "id"=>$goods["group_id"],
            "goods_id"=>$goods["id"],
            "title"=>$goods["title"],
            "photo"=>Tool::thumb($goods["photo"],'medium',true),
            "sell_price"=>$goods["pg_sell_price"],
            "market_price"=>$goods["sell_price"],
            "store_nums"=>$goods["pg_store_nums"],
            "sale"=>$goods["pg_sum_count"],
            "now_time"=>time(),
            "start_time"=>$goods["start_time"],
            "end_time"=>$goods["end_time"],
            "content"=>$goods["content"]
        ];

        $data["comments"] = [];
        try{
            $comments = Users::getComments($goods["id"],5);
            $data["comments"] = $comments["data"];
        }catch (\Exception $e){}

        $data["group"]["count"] = Db::name("order_group")
            ->alias("og")
            ->field("og.id,og.people,og.end_time,u.avatar,u.nickname")->where([
                "og.pid"=>0,
                "og.group_id"=>$id,
                "og.is_refund"=>0,
                "og.status"=>1
            ])
            ->join("order o","og.order_id=o.id")
            ->join("users u","u.id=og.user_id","LEFT")
            ->where("og.end_time",">",time())
            ->where("o.pay_status","1")
            //->where('og.people','<',$goods['people'])
            ->count();

        $group = Db::name("order_group")
            ->alias("og")
            ->field("og.id,og.order_id,og.people,og.start_time,og.end_time,og.user_id,u.avatar,u.nickname")->where([
                "og.pid"=>0,
                "og.group_id"=>$id,
                "og.is_refund"=>0,
                "og.status"=>1
            ])
            ->join("order o","og.order_id=o.id")
            ->join("users u","u.id=og.user_id","LEFT")
            ->where("og.end_time",">",time())
            //->where('og.people','<',$goods['people'])
            ->where("o.pay_status","1")
            ->order("og.id","desc")
            ->select()->toArray();

        $data["group"]['list'] = [];
        $i = $j = 0;
        foreach($group as $k=>$v){
            if($k%2 == 0){
                $i++;
                $j = 0;
            }

            $data["group"]['list'][$i][$j] = [
                "id"=>$v["id"],
                "kid"=>$v["user_id"],
                "now_time"=>time(),
                "start_time"=>$v["start_time"],
                "end_time"=>$v['end_time'],
                "people"=>(($goods['people'] - $v['people']) <= 0 ? 0 : $goods['people'] - $v['people']),
                "people_count"=>$v['people'],
                "nickname"=>$v["nickname"],
                "avatar"=>Users::avatar($v["avatar"])
            ];

            $j++;
        }

        return $this->returnAjax("ok",1,$data);
    }

    public function check(){
        if(Users::isEmpty("id")){
            return $this->returnAjax("您还没有登录，请先登录",0);
        }

        $id = Request::param("id","0","intval");
        $orderGroup = Db::name("order_group")->where(["id"=>$id,"is_refund"=>0,"status"=>1])->find();
        if(empty($orderGroup)){
            return $this->returnAjax("获取拼团信息失败",0);
        }

        if($orderGroup["user_id"] == Users::get("id")){
            return $this->returnAjax("亲不能和自己拼单哦！",0);
        }

        $orderGroupList = Db::name("order_group")->where("pid",$id)->select()->toArray();
        $ids = [];
        foreach($orderGroupList as $value){
            $ids[] = $value["user_id"];
        }

        if(in_array(Users::get("id"),$ids)){
            return $this->returnAjax("您己加入该团，请勿重复加入！",0);
        }

        return $this->returnAjax("ok",1);
    }

}