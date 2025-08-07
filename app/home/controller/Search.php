<?php


namespace app\home\controller;

use think\facade\View;
use think\facade\Request;
use mall\utils\Tool;
use mall\utils\CString;
use think\facade\Db;

class Search extends Common {

    public function index(){
        $keywords = urldecode(Request::param("keywords","","trim,strip_tags"));

        if(empty($keywords)){
            return $this->_404("请输入需要搜索的关键词");
        }

        $refe = str_replace("=","",base64_encode($keywords));

        $salt = Db::name("goods")->where("status",0)->order('sale','DESC')->limit(10)->select()->toArray();
        foreach ($salt as $key=>$value){
            $salt[$key]['thumb'] = Tool::thumb($value["photo"],'medium');
            $salt[$key]['url'] = createUrl("goods/view",["id"=>$value["id"],"search"=>$refe]);
        }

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

        $goods = Db::name("goods")->alias("g")
            ->field('g.*,count(IF(c.status=1 and o.type=0,true,null)) as comment_count')
            ->join("users_comment c","g.id=c.goods_id","LEFT")
            ->join("order o","c.order_no=o.order_no","LEFT")
            ->where('g.status',0)
            ->where("g.title|g.content","like","%{$keywords}%")
            ->group('g.id')
            ->order($string)
            ->paginate(44);

        $list = $goods->items();
        foreach ($list as $key=>$val){
            $list[$key]['photo'] = Tool::thumb($val["photo"],"medium");
            $list[$key]['url'] = createUrl("goods/view",["id"=>$val['id'],"search"=>$refe]);
        }

        if(Db::name("statistics_search")->where(["name"=>$keywords])->count()){
            Db::name("statistics_search")->where(["name"=>$keywords])->inc("num")->update();
        }else{
            Db::name("statistics_search")->insert(["name"=>$keywords,"num"=>1]);
        }

        return View::fetch("search/index",[
            "sort"=>$sort,
            "order"=>($order == "asc" ? "desc" : "asc"),
            "keywords"=>$keywords,
            "salt"=>$salt,
            "data"=>$list,
            "page"=>$goods->render(),
            "web_name"=>"搜索商品",
            "web_title"=>G("web_name"),
            "web_keywords"=>"",
            "web_description"=>""
        ]);
    }

}