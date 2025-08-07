<?php


namespace app\home\controller;

use app\common\model\system\Setting;
use mall\basic\Sms;
use mall\utils\Check;
use think\App;
use think\captcha\facade\Captcha;
use think\facade\Db;
use think\facade\Request;
use think\facade\View;
use think\facade\Session;
use think\facade\Cookie;
use mall\utils\Hash;

class Users extends Common {

    protected function initialize(){
        parent::initialize();
        View::assign("oauth",Db::name("oauth")->where("status",0)->where("code",'in',["wechat"])->select()->toArray());
    }

    public function login(){
        if(!Request::isAjax()){
            return View::fetch();
        }

        $username = Request::param("username","","trim,htmlspecialchars");
        $password = Request::param("password","","trim,htmlspecialchars");
        $code = Request::param("code","","trim,htmlspecialchars");

        if (empty($code)) {
            return $this->returnAjax("请填写验证码", 0);
        }

        if(!captcha_check($code)){
            return $this->returnAjax("您填写的验证码不正确", 0);
        }

        if (empty($username)) {
            return $this->returnAjax("请填写用户名", 0);
        }

        if (empty($password)) {
            return $this->returnAjax("请填写密码", 0);
        }

        $condition = [];
        if(Check::mobile($username)){
            $condition["mobile"] = $username;
        }else if(Check::email($username)){
            $condition["email"] = $username;
        }else{
            $condition["username"] = $username;
        }

        $users = Db::name("users")->where($condition)->find();
        if(empty($users)){
            return $this->returnAjax("用户不存在或者密码错误",0);
        }

        if($users["password"] != md5($password)){
            return $this->returnAjax("您填写的密码不正确！",0);
        }

        if($users["status"] == 3){
            return $this->returnAjax("您的用户己被管理员禁止登录！",0);
        }

        if(in_array($users["status"],[1,2])){
            $status = \mall\basic\Users::statusInfo($users["status"]);
            return $this->returnAjax("您当前用户状态：" . $status . "，如有疑问请联系管理员。",0);
        }

        $data = [
            "last_ip"=>Request::ip(),
            "last_login"=>time()
        ];

        //关联推广
        if(\mall\basic\Spread::getConfig("type") != 0){
            $spread_id = Session::has("spread_id") ? Session::get("spread_id") : Cookie::get("spread_id");
            if($users["spread_id"] == 0 && ($r = Db::name("users")->where("id",(int)$spread_id)->find()) != false){
                if($r["id"] != $users["id"]){
                    $data["is_spread"] = 1;
                    $data["spread_id"] = $spread_id;
                    $data["spread_time"] = time();
                }
            }
        }

        Db::name("users")->where("id",$users["id"])->update($data);

        $auto_login = Request::post("auto_login","0","intval");
        if($auto_login){
            $hash = Hash::encrypt($users["username"],$users["id"]);
            Cookie::set("user",$hash,(60*60*24*30));
        }

        Session::delete("spread_id");
        Cookie::delete("spread_id");
        Session::set("user_id",$users["id"]);

        return $this->returnAjax("登录成功，正在为您跳转中…",1,createUrl("ucenter/index"));
    }

    public function register(){
        $setting = new Setting();

        if(!Request::isAjax()){

            return View::fetch("",[
                "reg"=>$setting->getConfigData("register",false)
            ]);
        }

        $username = Request::param("username","","trim,strip_tags");
        $phone = Request::param("phone","","trim,strip_tags");
        $password = Request::param("password","","trim,strip_tags");
        $confirm_password = Request::param("confirm_password","","trim,strip_tags");
        $code = Request::param("code","","trim,strip_tags");
        $sms_code = Request::param("sms_code","","trim,strip_tags");

        if (empty($code)) {
            return $this->returnAjax("请填写验证码", 0);
        }

        if(empty($sms_code)){
            return $this->returnAjax("请填写短信验证码",0);
        }

        if(!captcha_check($code)){
            return $this->returnAjax("您填写的验证码不正确", 0);
        }

        if (empty($username)) {
            return $this->returnAjax("请填写用户名", 0);
        }

        if (empty($password)) {
            return $this->returnAjax("请填写密码", 0);
        }

        if(Check::strlen($username) > 12){
            return $this->returnAjax("用户名请控制在12个字符内",0);
        }

        if(!Check::chsDash($username)){
            return $this->returnAjax("您填写的用户名不合法，只允许汉字 a-z 0-9 _-",0);
        }

        $config = $setting->getConfigData("users");
        if(!empty($config["username"])){
            $config["username"] = str_replace([",","，"],["|","|"],$config["username"]);
            if(preg_match("/({$config["username"]})/",$username)){
                return $this->returnAjax("您填写的用户名非法，请更换新的名称",0);
            }
        }


        if(!Check::mobile($phone)){
            return $this->returnAjax("您填写的手机号码不正确",0);
        }

        if($password != $confirm_password){
            return $this->returnAjax("您填写的两次不一致！",0);
        }else if(preg_match("/(\s)/i",$password)){
            return $this->returnAjax("密码不能包含空格字符！",0);
        }else if(!Check::password($password)){
            return $this->returnAjax("密码长度请控制在6-18字符！",0);
        }

        $sms = Db::name("users_sms")
            ->where("mobile",$phone)
            ->where("code",$sms_code)
            ->order("id","DESC")->find();
        if(empty($sms)){
            return $this->returnAjax("您填写的短信验证码错误",0);
        }


        $config = $setting->getConfigData("sms");
        if(($sms["create_time"] + (60 * $config["duration_time"])) < time()){
            return $this->returnAjax("您的验证码己过期，请重新发送。",0);
        }

        if(Db::name("users")->where("mobile",$phone)->count()){
            return $this->returnAjax("您填写的手机号码己存在！",0);
        }

        $group_id = Db::name("users_group")->order('minexp','ASC')->value("id");

        $data = [
            "group_id"=>$group_id,
            "username"=>$username,
            "mobile"=>$phone,
            "password"=>md5($password),
            "status"=>0,
            "create_ip"=>Request::ip(),
            "last_ip"=>Request::ip(),
            "create_time"=>time(),
            "last_login"=>time()
        ];

        if(\mall\basic\Spread::getConfig("type") != 0){
            $spread_id = Session::has("spread_id") ? Session::get("spread_id") : Cookie::get("spread_id");
            if(Db::name("users")->where("id",(int)$spread_id)->count()){
                $data["is_spread"] = 1;
                $data["spread_id"] = $spread_id;
                $data["spread_time"] = time();
            }else{
                if(\mall\basic\Spread::getConfig("type") == 1){
                    $data["is_spread"] = 1;
                    $data["spread_time"] = time();
                }
            }
        }

        try {
            Db::name("users")->insert($data);
            $user_id = Db::name("users")->getLastInsID();
        }catch (\Exception $ex){
            return $this->returnAjax("请求出错，请稍后在试",0);
        }

        $hash = Hash::encrypt($data["username"],$user_id);
        Cookie::set("user",$hash);

        Session::set("user_id",$user_id);
        Session::delete("spread_id");
        Cookie::delete("spread_id");
        Db::name("users_sms")->where("mobile",$phone)->delete();

        return $this->returnAjax("注册成功，正在为您跳转中…",1,createUrl("ucenter/index"));
    }

    public function forget(){
        if(!Request::isAjax()){
            return View::fetch();
        }

        $phone = Request::param("phone","","trim,strip_tags");
        $password = Request::param("password","","trim,strip_tags");
        $confirm_password = Request::param("confirm_password","","trim,strip_tags");
        $code = Request::param("code","","trim,strip_tags");
        $sms_code = Request::param("sms_code","","trim,strip_tags");

        if (empty($code)) {
            return $this->returnAjax("请填写验证码", 0);
        }

        if(empty($sms_code)){
            return $this->returnAjax("请填写短信验证码",0);
        }

        if(!captcha_check($code)){
            return $this->returnAjax("您填写的验证码不正确", 0);
        }

        if (empty($password)) {
            return $this->returnAjax("请填写密码", 0);
        }

        if(!Check::mobile($phone)){
            return $this->returnAjax("您填写的手机号码不正确",0);
        }

        if($password != $confirm_password){
            return $this->returnAjax("您填写的两次不一致！",0);
        }else if(preg_match("/(\s)/i",$password)){
            return $this->returnAjax("密码不能包含空格字符！",0);
        }else if(!Check::password($password)){
            return $this->returnAjax("密码长度请控制在6-18字符！",0);
        }

        $sms = Db::name("users_sms")
            ->where("mobile",$phone)
            ->where("code",$sms_code)
            ->order("id","DESC")->find();
        if(empty($sms)){
            return $this->returnAjax("您填写的短信验证码错误",0);
        }

        $setting = new Setting();
        $config = $setting->getConfigData("sms");
        if(($sms["create_time"] + (60 * $config["duration_time"])) < time()){
            return $this->returnAjax("您的验证码己过期，请重新发送。",0);
        }

        if(($users = Db::name("users")->where("mobile",$phone)->find()) == false){
            return $this->returnAjax("您填写的手机号码不存在！",0);
        }

        Db::name("users")->where("mobile",$phone)->update([
            "password"=>md5($password),
            "last_ip"=>Request::ip(),
            "last_login"=>time()
        ]);

        $hash = Hash::encrypt($users["username"],$users["id"]);
        Cookie::set("user",$hash);

        Session::set("user_id",$users["id"]);
        Db::name("users_sms")->where("mobile",$phone)->delete();

        return $this->returnAjax("修改密码成功，正在为您跳转中…",1,createUrl("ucenter/index"));
    }

    public function send_sms(){
        $username = Request::param("phone","","trim,strip_tags");
        $type = Request::param("type","","trim,strip_tags");

        if(!Check::mobile($username)){
            return $this->returnAjax("您填写的手机号码不正确",0);
        }

        if(empty($type)){
            return $this->returnAjax("非法操作",0);
        }else if(!in_array($type,["register","repassword"])){
            return $this->returnAjax("非法操作",0);
        }

        if($type == "repassword" && Db::name("users")->where("mobile",$username)->count() <= 0){
            return $this->returnAjax("您填写的手机号码不存在！",0);
        }

        if($this == "register" && Db::name("users")->where("mobile",$username)->count() > 0){
            return $this->returnAjax("您填写的手机号码己被使用！",0);
        }

        $setting = new Setting();
        $config = $setting->getConfigData("sms");
        $sms = Db::name("users_sms")->where("mobile",$username)->order("id","DESC")->find();
        if(!empty($sms) && ($sms["create_time"] + (60 * $config["duration_time"])) > time()){
            return $this->returnAjax("您的验证码己发送，请注意查收");
        }

        try{
            Sms::send(["mobile"=>$username],$type);
        }catch (\Exception $e){
            //return $this->returnAjax($e->getMessage());
        }

        return $this->returnAjax("发送成功，验证码".$config["duration_time"]."分钟内有效");
    }

    public function verify(){
        return Captcha::create();
    }

    public function logout(){
        Session::delete("user_id");
        Cookie::delete("user");
        return redirect(createUrl("index/index"));
    }
}