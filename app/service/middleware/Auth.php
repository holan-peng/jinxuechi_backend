<?php


namespace app\service\middleware;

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
        if(!Session::has("service_user_id")){
            return $this->returnAjax();
        }

        if(($service = Db::name("chat_service")->where(["id"=>Session::get("service_user_id"),"is_del"=>0])->find()) == false){
            return $this->returnAjax();
        }

        if(in_array($service["status"],[1])){
            Session::delete("service_user_id");
            return $this->returnAjax();
        }

        Session::set("service",$service);

        return $next($request);
    }

    private function returnAjax(){
        if(\think\facade\Request::isAjax()){
            return json(["status"=>1001,"info"=>"您还未登录，请先登录","data"=>createUrl('login/index')]);
        }else{
            return redirect(createUrl('login/index'));
        }
    }

}