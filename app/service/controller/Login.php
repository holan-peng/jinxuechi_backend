<?php


namespace app\service\controller;

use mall\response\Response;
use think\captcha\facade\Captcha;
use think\facade\Db;
use think\facade\Request;
use think\facade\Session;
use think\facade\View;

class Login extends Controller {

    public function index(){
        if (Session::has("service_user_id")) {
            return redirect(createUrl('index/index'));
        } else{
            return View::fetch();
        }
    }

    public function post(){
        if(Request::isAjax()){
            $username = Request::param("username","","trim,htmlspecialchars");
            $password = Request::param("password","","trim,htmlspecialchars");
            $code = Request::param("code","","trim,htmlspecialchars");

            if (empty($code)) {
                return Response::returnArray("请填写验证码", 0);
            }

            if(!captcha_check($code)){
                return Response::returnArray("您填写的验证码不正确", 0);
            }

            if (empty($username)) {
                return Response::returnArray("请填写用户名", 0);
            }

            if (empty($password)) {
                return Response::returnArray("请填写密码", 0);
            }

            $get_ip = Request::ip();

            if (($user = Db::name("chat_service")->where(['username' => $username,"is_del"=>0])->find()) == false) {
                Db::name("chat_service_log")->insert([
                    "intro" => "状态：用户 [ " . $username . " ] 用户不存在 时间：" . date("Y-m-d H:i:s") . "",
                    "ip" => $get_ip, "time" => time()
                ]);

                return Response::returnArray("用户名不存在", 0);
            }

            if(md5($password) != $user["password"]){
                Db::name("chat_service_log")->insert([
                    "user_id" => $user["id"],
                    "intro" => "状态：用户 [ " . $user['username'] . " ] 密码不正确 时间：" . date("Y-m-d H:i:s") . "",
                    "ip" => $get_ip, "time" => time()
                ]);

                return Response::returnArray("您填写的密码不正确！", 0);
            }

            if ($user['status'] == 1) {
                Db::name("chat_service_log")->insert(array(
                    "user_id" => $user["id"],
                    "intro" => "状态：用户 [ " . $user['username'] . " ] 帐号禁止使用 时间：" . date("Y-m-d H:i:s") . "",
                    "ip" => $get_ip, "time" => time()
                ));

                return Response::returnArray("您的帐号己被禁止使用！", 0);
            }

            Db::name("chat_service")->where(['id' => $user['id']])->update([
                'last_online_time' => time()
            ]);

            $session_id = sha1(uniqid(mt_rand(0,99999),true));
            Db::name("chat_session")->insert([
                "type"=>0,
                "user_id"=>$user['id'],
                "session_id"=>$session_id,
                "create_time"=>time()
            ]);

            Db::name("chat_service_log")->insert([
                "user_id" => $user["id"],
                "intro" => "状态：用户 [ " . $user['username'] . " ] 登录成功 时间：" . date("Y-m-d H:i:s") . " 登录地点：" . $get_ip,
                "ip" => $get_ip, "time" => time()
            ]);

            Db::name("chat_message")->where(["service_id"=>0,"is_read"=>0])->update([ "service_id"=>$user["id"] ]);
            Session::set("service_user_id", $user["id"]);
            Session::set("service_session_id", $session_id);
            return Response::returnArray("登录成功，正在为您跳转中…", 1, createUrl("index/index"));
        }else{
            $this->error("该页面不允许直接访问!");
        }
    }

    public function verify(){
        return Captcha::create();
    }

    public function logout() {
        if (!Session::has("service_user_id")) {
            return redirect(createUrl('login/index'));
        } else {
            Session::delete("service_user_id");
            Session::delete("service_session_id");
            Session::delete("service");
            return redirect(createUrl('login/index'));
        }
    }

}