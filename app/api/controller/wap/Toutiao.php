<?php

namespace app\api\controller\wap;

use mall\library\microapp\MicroApp;
use think\facade\Request;

class Toutiao extends Base {

    public function login(){
        try{
            return $this->returnAjax("ok",1,MicroApp::login(Request::param()));
        }catch (\Exception $ex){
            return $this->returnAjax($ex->getMessage(),0);
        }
    }

    public function user(){
        try{
            return $this->returnAjax("ok",1,MicroApp::user(Request::param()));
        }catch (\Exception $ex){
            return $this->returnAjax($ex->getMessage(),0);
        }
    }

    // 支付回调
    public function notify(){

    }

}