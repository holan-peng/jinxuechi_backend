<?php


namespace app\home\controller;

use mall\utils\Check;
use mall\utils\CString;
use mall\utils\Tool;
use think\facade\Config;
use think\facade\Db;
use think\facade\Request;
use think\facade\View;

class Group extends Common {

    public function index(){
        $sort = Request::param("sort","default","trim,strip_tags");
        $order = Request::param("order","desc","trim,strip_tags");
        if(!in_array($order, ["asc","desc"])){
            $order = 'desc';
        }

        switch($sort){
            case "default":
                $string = 'g.id DESC';
                break;
            case "price":
                $string = 'g.sell_price ' . $order;
                break;
            case "salt":
                $string = 'g.sale ' . $order;
                break;
            default :
                $string = 'g.id DESC';
        }

        $goods = Db::name("promotion_group")
            ->alias("p")->field("p.*,g.photo,g.id as goods_id,count(IF(c.status=1 and o.type=5,true,null)) as comment_count")
            ->join("goods g","p.goods_id=g.id","LEFT")
            ->join("users_comment c","g.id=c.goods_id","LEFT")
            ->join("order o","c.order_no=o.order_no","LEFT")
            ->where("p.status=0")
            ->group('g.id')
            ->order($string)
            ->paginate(44);

        $list = $goods->items();

        $miniUrl = Db::name("version")->where(["type"=>3,"sign"=>"mini"])->value("url");
        if(!empty($miniUrl)){
            if(Check::url($miniUrl)){
                $miniUrl = createUrl("ajax/qrcode",["data"=>urlencode($miniUrl)]);
            }else{
                $miniUrl = Tool::thumb($miniUrl);
            }
        }else{
            $miniUrl = urlencode("未设置小程序码");
        }

        foreach ($list as $key=>$val){
            $list[$key]['photo'] = Tool::thumb($val["photo"],"medium");
            if(Config::get("base.app_mode") == "mini"){
                $list[$key]['url'] = $miniUrl;
            }else{
                $url = urlencode(trim(Request::domain(),"/") . "/wap/group/view/" . $val['id']);
                $list[$key]['url'] = createUrl("ajax/qrcode",["data"=>$url]);
            }
        }

        $salt = Db::name("promotion_group")->alias('r')
            ->field("r.*,g.photo")
            ->join("goods g","r.goods_id=g.id","LEFT")
            ->where("r.status",0)->order('r.sum_count','DESC')->limit(10)->select()->toArray();

        foreach ($salt as $key=>$value){
            $salt[$key]['thumb'] = Tool::thumb($value["photo"],'medium');
            $salt[$key]['small_title'] = CString::msubstr($value["title"],30);
            $url = urlencode(trim(Request::domain(),"/") . "/wap/group/view/" . $value['id']);
            $salt[$key]['url'] = createUrl("ajax/qrcode",["data"=>$url]);
        }

        return View::fetch("",[
            "sort"=>$sort,
            "order"=>($order == "asc" ? "desc" : "asc"),
            "data"=>$list,
            "salt"=>$salt,
            "page"=>$goods->render(),
            "web_name"=>"拼团",
            "web_title"=>G("web_name"),
            "web_keywords"=>"",
            "web_description"=>""
        ]);
    }

}