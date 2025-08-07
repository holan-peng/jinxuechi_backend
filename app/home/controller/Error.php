<?php


namespace app\home\controller;

use think\facade\Session;
use think\facade\View;

class Error extends Common {

    public function index(){
        return View::fetch("error/index",[
            "title"=>Session::get("error_title"),
            "content"=>Session::get("error_content")
        ]);
    }

    public function __call($method, $args){
        return redirect(createUrl("error/index"));
    }

}