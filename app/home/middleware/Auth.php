<?php


namespace app\home\middleware;

use Closure;
use mall\utils\Hash;
use think\facade\Cookie;
use think\facade\Db;
use think\facade\Session;
use think\Request;
use think\Response;

class Auth {

    /**
     * @param Request $request
     * @param Closure $next
     * @return Response
     */
    public function handle(Request $request, Closure $next){
        if(!Session::has("user_id")){
            $cookie = Cookie::get("user");
            if(empty($cookie)){
                return $this->returnAjax();
            }

            if(($r = Hash::decrypt($cookie)) == false){
                return $this->returnAjax();
            }

            if(Db::name("users")->where("id",(int)$r["value"])->count() <= 0){
                return $this->returnAjax();
            }

            Session::set("user_id",(int)$r["value"]);
        }

        if(($users = Db::name("users")->where("id",Session::get("user_id"))->find()) == false){
            return $this->returnAjax();
        }

        if(in_array($users["status"],[1,2,3])){
            Cookie::delete("user");
            Session::delete("user_id");
            return $this->returnAjax();
        }

        return $next($request);
    }

    private function returnAjax(){
        if(\think\facade\Request::isAjax()){
            return json(["status"=>1001,"info"=>"您还未登录，请先登录","data"=>createUrl('users/login')]);
        }else{
            return redirect(createUrl('users/login'));
        }
    }

}