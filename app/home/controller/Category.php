<?php


namespace app\home\controller;

use think\facade\Db;
use think\facade\View;
use think\facade\Request;
use mall\utils\Tool;
use mall\utils\CString;

class Category extends Common {

    public function index(){
        $id = Request::param("id");
        if(($category = Db::name("category")->where(["id"=>$id,"module"=>"goods"])->find()) == false){
            return $this->_404();
        }

        $salt = Db::name("goods")
            ->where("status",0)
            ->order('sale',"DESC")->limit(10)->select()->toArray();

        foreach ($salt as $key=>$value){
            $salt[$key]['thumb'] = Tool::thumb($value["photo"],'medium');
            $salt[$key]['small_title'] = CString::msubstr($value["title"],30);
            $salt[$key]['url'] = createUrl("goods/view",["id"=>$value["id"]]);
        }

        $sort = Request::param("sort","default","trim,strip_tags");
        $order = Request::param("order","desc","trim,strip_tags");
        if(!in_array($order, ["asc","desc"])){
            $order = 'DESC';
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

        $children = $this->getCategoryChildren($id);
        $children[] = $id;
        $goods = Db::name("goods")
            ->field('g.*,count(IF(c.status=1 and o.type=0,true,null)) as comment_count')
            ->alias("g")
            ->join("users_comment c","g.id=c.goods_id","LEFT")
            ->join("order o","c.order_no=o.order_no","LEFT")
            ->where("g.cat_id","in",$children)
            ->where('g.status',0)
            ->group('g.id')
            ->order($string)
            ->paginate(44);

        $list = $goods->items();
        foreach ($list as $key=>$val){
            $list[$key]['photo'] = Tool::thumb($val["photo"],"medium");
            $list[$key]['url'] = createUrl("goods/view",["id"=>$val['id']]);
            $list[$key]['small_title'] = CString::msubstr($val["title"],30);
        }

        $nav = [];
        $nav[] = $row = $category;
        while($row = Db::name("category")->where("id",$row["pid"])->find()){
            $nav[] = $row;
        }

        $nav = array_reverse($nav);
        foreach($nav as $k=>$v){
            $nav[$k]['url'] = createUrl("category/index",['id'=>$v["id"]]);
            $nav[$k]['last'] = count($nav) == $k+1 ? true : false;
        }

        return View::fetch("index",[
            "nav"=>$nav,
            "category"=>$category,
            "sort"=>$sort,
            "order"=>($order == "asc" ? "desc" : "asc"),
            "salt"=>$salt,
            "data"=>$list,
            "page"=>$goods->render(),
            "web_name"=>$category["title"],
            "web_title"=>G("web_name")
        ]);
    }

}