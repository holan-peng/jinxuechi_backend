<?php


namespace app\home\controller;

use think\facade\Db;
use think\facade\Request;
use mall\utils\Tool;
use think\facade\View;

class Single extends Common {

    public function view(){
        $id = Request::param("id");
        if(($row = Db::name("category")->where(["id"=>$id,"status"=>0])->find()) == false){
            return $this->_404();
        }

        $matches = [];
        preg_match_all('/<img([ ]+)src="([^\"]+)"/i', $row['content'], $matches);
        foreach($matches[2] as $val){
            $row["content"] = str_replace($val,  Tool::thumb($val), $row['content']);
        }

        return View::fetch("",[
            "data"=>$row,
            "web_name"=>$row["title"],
            "web_title"=>G("web_name"),
        ]);
    }

}