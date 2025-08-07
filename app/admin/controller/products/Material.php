<?php

namespace app\admin\controller\products;


use app\admin\controller\Auth;
use think\facade\View;

class Material extends Auth {

    public function index(){
        return View::fetch();
    }

}