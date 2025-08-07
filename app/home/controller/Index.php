<?php

namespace app\home\controller;

use think\facade\View;
use mall\utils\Tool;
use mall\utils\CString;
use think\facade\Db;

class Index extends Common {

    public function index(){
        $slider = Db::name("data")->where(["sign"=>"banner","status"=>0])->find();
        $slider["children"] = Db::name("data_item")->where(["pid"=>$slider["id"]])->select()->toArray() ?? [];

        foreach($slider["children"] as $k=>$v){
            $slider["children"][$k]['photo'] = Tool::thumb($v["photo"]);
        }

        View::assign("slider",$slider);

        $ad = Db::name("data")->where(["sign"=>"home-bottom-ad","status"=>0])->find();
        $ad["children"] = Db::name("data_item")->where(["pid"=>$ad["id"]])->select()->toArray() ?? [];
        foreach($ad["children"] as $k=>$v){
            $ad["children"][$k]['photo'] = Tool::thumb($v["photo"]);
        }
        View::assign("ad",$ad);

        $second = $goods = Db::name("promotion_second")
            ->alias("p")->field("p.*,g.photo,g.id as goods_id")
            ->join("goods g","p.goods_id=g.id","LEFT")
            ->where("p.status=0")
            ->where("p.end_time > " . time())
            ->group('g.id')
            ->order('p.id','desc')->limit(4)->select()->toArray();
        foreach($second as $key=>$item){
            $second[$key]["now_time"] = time();
            $second[$key]['photo'] = Tool::thumb($item["photo"],"medium");
            $second[$key]['url'] = url("seckill/view",["id"=>$item['id']]);
        }
        View::assign("second",$second);

        $archives = Db::name("archives")
            ->where("pid","59")
            ->where("status",0)->order('id','DESC')->limit(3)->select()->toArray();
        foreach($archives as $k=>$v){
            $archives[$k]['url'] = url('article/view',["id"=>$v['id']]);
        }

        View::assign("article",$archives);

        $ad_botton = Db::name("data")->where(["sign"=>"home-bottom-ad","status"=>0])->find();
        if(!empty($ad_botton)){
            $ad_botton["children"] = Db::name("data_item")->where(["pid"=>$ad_botton["id"]])->find();
            $ad_botton["children"]['photo'] = Tool::thumb($ad_botton["children"]['photo']);
        }

        View::assign("ad_botton",$ad_botton??[]);

        $get_channel_data = $this->getRecommendData();
//        if(!$get_channel_data = Cache::get("getRecommendData")){
//            $get_channel_data = $this->getRecommendData();
//            Cache::set("getRecommendData",$get_channel_data);
//        }

        View::assign("channel",$get_channel_data);
        return View::fetch();
    }

    private function getRecommendData() {
        $category = Db::name("category")->where(["pid"=>0,"status"=>0,'is_hot'=>0,"module"=>"goods"])->order("sort","DESC")->order("id","ASC")->select()->toArray();
        $data = [];
        $i=0;

        $recommend = Db::name("data")->where("sign","recommend")->find();
        $recommend["children"] = Db::name("data_item")->where("pid",$recommend["id"])->select()->toArray();

        foreach($category as $item){
            $item["url"] = createUrl("category/index",["id"=>$item["id"]]);
            $data[$item["id"]] = $item;

            $categoryChildrenID = $this->getCategoryChildren($item["id"]);
            $data[$item["id"]]["children"] = Db::name("category")
                ->where("id","in",$categoryChildrenID)
                ->where(["status"=>0,"module"=>"goods","is_hot"=>0])
                ->order("id","ASC")->order("sort","ASC")->select()->toArray();

            foreach($data[$item["id"]]["children"] as $key=>$value){
                $data[$item["id"]]["children"][$key]['url'] = createUrl("category/index",["id"=>$value["id"]]);
            }

            if(!empty($recommend["children"][$i])){
                $data[$item["id"]]['a'] = $recommend["children"][$i];
                $data[$item["id"]]['a']['photo'] = Tool::thumb($recommend["children"][$i]['photo']);
            }

            $i++;
            $cat = $categoryChildrenID;
            $cat_id = empty($cat) ? array(0) : $cat;
            $cat_id[] = $item["id"];

            $goods = Db::name("goods")
                ->field("g.*")
                ->alias("g")
                ->join("goods_extends e","g.id=e.goods_id","LEFT")
                ->where(["g.status"=>0,"e.attribute"=>"news"])
                ->where("g.cat_id","in",$cat_id)
                ->order("g.id","DESC")->limit("10")->select()->toArray();


            $data[$item["id"]]['goods'] = [];
            foreach($goods as $k=>$v){
                $v['url'] = createUrl('goods/view',["id"=>$v['id']]);
                $v["photo"] = Tool::thumb($v['photo'],"medium");
                $v["small_title"] = CString::msubstr($v["title"],12);
                $data[$item["id"]]['goods'][$k]= $v;
            }

        }

        return $data;
    }
}
