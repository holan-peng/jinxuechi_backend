<?php


namespace app\home\middleware;

use Closure;
use mall\utils\Hash;
use think\facade\Cookie;
use think\facade\Db;
use think\facade\Session;
use think\Request;
use think\Response;

class Users {

    /**
     * @param Request $request
     * @param Closure $next
     * @return Response
     */
    public function handle(Request $request, Closure $next){
        if(Session::has("user_id")){
            return $this->returnAjax();
        }

        if(Cookie::has("user") && ($data = Hash::decrypt(Cookie::get("user"))) != false){
            if(Db::name("users")->where("id",(int)$data["value"])->count()){
                return $this->returnAjax();
            }
        }

        return $next($request);
    }

    private function returnAjax(){
        if(\think\facade\Request::isAjax()){
            return json(["status"=>2001,"info"=>"您己登录，请勿重复登录","data"=>createUrl('ucenter/index')]);
        }else{
            return redirect(createUrl('ucenter/index'));
        }
    }
}