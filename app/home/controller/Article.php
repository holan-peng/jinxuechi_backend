<?php


namespace app\home\controller;

use think\facade\Db;
use think\facade\View;
use think\facade\Request;
use mall\utils\Tool;

class Article extends Common {

    public function initialize(){
        parent::initialize();
        View::assign("article_menu",$this->getMenuCategory(0,"article"));
    }

    public function index(){
        $id = Request::param("id","0","intval");

        $cat = Db::name("category")->where(["id"=>$id,"status"=>0,"module"=>"article"])->find();

        if(empty($cat)){
            return $this->_404();
        }

        $nav = [];
        $nav[] = $row = $cat;
        while($row = Db::name("category")->where("id",$row["pid"])->find()){
            $nav[] = $row;
        }

        $nav = array_reverse($nav);
        foreach($nav as $k=>$v){
            $nav[$k]['url'] = createUrl("article/index",['id'=>$v["id"]]);
            $nav[$k]['last'] = count($nav) == $k+1 ? true : false;
        }

        $cat_id = [];
        $cat_id[] = $cat['id'];
        if($cat["pid"] == 0){
            $cat_id = array_merge($cat_id,$this->getCategoryChildren($cat['id']));
        }

        if(empty($cat_id)){
            return $this->_404();
        }

        $data = Db::name("archives")
            ->where("pid","in",$cat_id)
            ->where("status",0)
            ->order('id','DESC')->paginate(20);

        $list = $data->items();
        foreach($list as $k=>$v){
            $list[$k]["url"] = createUrl("view",["id"=>$v["id"]]);
            $list[$k]["time"] = date("Y-m-d H:i:s",$v["create_time"]);
        }

        return View::fetch("",[
            "nav"=>$nav,
            "article_category"=>$cat,
            "data"=>$list,
            "page"=>$data->render(),
            "web_name"=>$cat["title"],
            "web_title"=>G("web_name")
        ]);
    }

    public function view(){
        $id = Request::param("id");
        if(($row = Db::name("archives")->where(["id"=>$id,"status"=>0])->find()) == false){
            return $this->_404();
        }

        $cat = Db::name("category")->where(["id"=>$row['pid'],"status"=>0])->find();
        $nav = [];
        $nav[] = $cat;
        while($cat = Db::name("category")->where("id",$cat["pid"])->find()){
            $nav[] = $cat;
        }

        $nav = array_reverse($nav);
        foreach($nav as $k=>$v){
            $nav[$k]['url'] = createUrl("article/index",['id'=>$v["id"]]);
            $nav[$k]['last'] = count($nav) == $k+1 ? true : false;
        }


        $matches = [];
        preg_match_all('/<img([ ]+)src="([^\"]+)"/i', $row['content'], $matches);
        foreach($matches[2] as $val){
            $row["content"] = str_replace($val, Tool::thumb($val), $row['content']);
        }

        return View::fetch("",[
            "nav"=>$nav,
            "data"=>$row,
            "web_name"=>$row["title"],
            "web_title"=>G("web_name")
        ]);
    }

}