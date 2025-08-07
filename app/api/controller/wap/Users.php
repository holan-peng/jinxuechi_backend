<?php

namespace app\api\controller\wap;

use app\common\model\system\Setting;
use mall\basic\Sms;
use mall\library\tools\jwt\Token;
use think\facade\Db;
use think\facade\Request;
use mall\utils\Check;

class Users extends Base {

    public function login(){
        $username = Request::param("username","","trim,strip_tags");
        $password = Request::param("password","","trim,strip_tags");

        if(empty($username)){
            return $this->returnAjax("请填写手机号码！",0);
        }else if(empty($password)){
            return $this->returnAjax("请填写密码！",0);
        }else if(!Check::mobile($username)){
            return $this->returnAjax("您填写的手机号码不正确！",0);
        }

        $users = Db::name("users")->where([
            "mobile"=>$username
        ])->find();

        if(empty($users)){
            return $this->returnAjax("用户不存在！",0);
        }

        if($users["status"] == 3){
            return $this->returnAjax("您的用户己被管理员禁止登录！",0);
        }

        if($users["password"] != md5($password)){
            return $this->returnAjax("您填写的密码不正确！",0);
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
            $spread_id = Request::param("spread_id","0","intval");
            if(($users["is_spread"] == 0 && $users["spread_id"] == 0) && ($r = Db::name("users")->where("id",(int)$spread_id)->find()) != false){
                if($r["id"] != $users["id"]){
                    $data["is_spread"] = 1;
                    $data["spread_id"] = $spread_id;
                    $data["spread_time"] = time();
                }
            }
        }

        Db::name("users")->where("id",$users["id"])->update($data);
        $token = Token::get("id",$users["id"]);
        $info = \mall\basic\Users::info($users["id"]);

        return $this->returnAjax("ok",1,[
            "id"=>$users["id"],
            "token"=>$token,
            "username"=>$info["username"],
            "nickname"=>$info["nickname"],
            "group_name"=>$info["group_name"],
            "shop_count"=>$info["shop_count"],
            "coupon_count"=>$info["coupon_count"],
            "mobile"=>$info["mobile"],
            "sex"=>$info["sex"],
            "point"=>$info["point"],
            "amount"=>$info["amount"],
            "last_ip"=>$info["last_ip"],
            "last_login"=>$info["last_login"]
        ]);
    }

    public function register(){
        $username = Request::param("username","","trim,strip_tags");
        $password = Request::param("password","","trim,strip_tags");
        $code = Request::param("code","","intval");
        $spread_id = Request::param("spread_id","0","intval");

        if(empty($username)){
            return $this->returnAjax("请填写手机号码！",0);
        }else if(empty($password)){
            return $this->returnAjax("请填写密码！",0);
        }else if(preg_match("/(\s)/i",$password)){
            return $this->returnAjax("密码不能包含空格字符！",0);
        }else if(!Check::password($password)){
            return $this->returnAjax("密码长度请控制在6-18字符！",0);
        } else if(!Check::mobile($username)){
            return $this->returnAjax("您填写的手机号码不正确！",0);
        }else if(empty($code)){
            return $this->returnAjax("请填写验证码！",0);
        }

        $sms = Db::name("users_sms")
            ->where("mobile",$username)
            ->where("code",$code)
            ->order("id","DESC")->find();
        if(empty($sms)){
            return $this->returnAjax("您填写的验证码错误",0);
        }

        $setting = new Setting();
        $config = $setting->getConfigData("sms");
        if(($sms["create_time"] + (60 * $config["duration_time"])) < time()){
            return $this->returnAjax("您的验证码己过期，请重新发送。",0);
        }

        if(Db::name("users")->where("mobile",$username)->count()){
            return $this->returnAjax("您填写的手机号码己存在！",0);
        }

        $group_id = Db::name("users_group")->order('minexp','ASC')->value("id");

        $data = [
            "group_id"=>$group_id,
            "username"=>$username,
            "mobile"=>$username,
            "password"=>md5($password),
            "status"=>0,
            "create_ip"=>Request::ip(),
            "last_ip"=>Request::ip(),
            "create_time"=>time(),
            "last_login"=>time()
        ];

        if(\mall\basic\Spread::getConfig("type") != 0){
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
            $token = Token::get("id",$user_id);
        }catch (\Exception $ex){
            return $this->returnAjax("请求出错，请稍后在试",0);
        }

        Db::name("users_sms")->where("mobile",$username)->delete();
        $info = \mall\basic\Users::info($user_id);

        return $this->returnAjax("注册成功！",1,[
            "id"=>$user_id,
            "token"=>$token,
            "username"=>$info["username"],
            "nickname"=>$info["nickname"],
            "group_name"=>$info["group_name"],
            "shop_count"=>$info["shop_count"],
            "coupon_count"=>$info["coupon_count"],
            "mobile"=>$info["mobile"],
            "sex"=>$info["sex"],
            "point"=>$info["point"],
            "amount"=>$info["amount"],
            "last_ip"=>$info["last_ip"],
            "last_login"=>$info["last_login"]
        ]);
    }

    public function forget(){
        $username = Request::param("username","","trim,strip_tags");
        $password = Request::param("password","","trim,strip_tags");
        $code = Request::param("code","","intval");

        if(empty($username)){
            return $this->returnAjax("请填写手机号码！",0);
        }else if(empty($password)){
            return $this->returnAjax("请填写密码！",0);
        }else if(!Check::mobile($username)){
            return $this->returnAjax("您填写的手机号码不正确！",0);
        }else if(empty($code)){
            return $this->returnAjax("请填写验证码！",0);
        }

        $sms = Db::name("users_sms")
            ->where("mobile",$username)
            ->where("code",$code)
            ->order("id","DESC")->find();
        if(empty($sms)){
            return $this->returnAjax("您填写的验证码错误",0);
        }

        $setting = new Setting();
        $config = $setting->getConfigData("sms");
        if(($sms["create_time"] + (60 * $config["duration_time"])) < time()){
            return $this->returnAjax("您的验证码己过期，请重新发送。",0);
        }

        if(($users = Db::name("users")->where("mobile",$username)->find()) == false){
            return $this->returnAjax("您填写的手机号码不存在！",0);
        }

        Db::name("users")->where("mobile",$username)->update([
            "password"=>md5($password),
            "last_ip"=>Request::ip(),
            "last_login"=>time()
        ]);

        $user_id = $users["id"];
        $token = Token::get("id",$users["id"]);
        Db::name("users_sms")->where("mobile",$username)->delete();
        $info = \mall\basic\Users::info($user_id);

        return $this->returnAjax("修改密码成功！",1,[
            "id"=>$info["id"],
            "token"=>$token,
            "username"=>$info["username"],
            "nickname"=>$info["nickname"],
            "group_name"=>$info["group_name"],
            "shop_count"=>$info["shop_count"],
            "coupon_count"=>$info["coupon_count"],
            "mobile"=>$info["mobile"],
            "sex"=>$info["sex"],
            "point"=>$info["point"],
            "amount"=>$info["amount"],
            "last_ip"=>$info["last_ip"],
            "last_login"=>$info["last_login"]
        ]);
    }

    public function send_sms(){
        $username = Request::param("username","","trim,strip_tags");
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

        if($type == "register" && Db::name("users")->where("mobile",$username)->count() > 0){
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


    /**
     * 获取分公司列表
     */
    public function getBranchList(){
        $list = Db::name("branch")->where("status",0)->select()->toArray();
        return $this->returnAjax("success",1,$list);
    }

    /**
     * 员工信息注册
     * 此时员工已经完成微信登录
     */
    public function staffRegister(){
        $realname = Request::post('realname','','trim');
        $mobile = Request::post('mobile','','trim');
        $user_id = Request::post('user_id',0,'intval');
        $branch_id = Request::post('branch_id',0,'intval');
        // $fenzu_id = Request::post('fenzu_id',0,'intval');
        if($realname == ''){
            return $this->returnAjax("请填写真实姓名",0);
        }
        if($mobile == ''){
            return $this->returnAjax("请填写手机号",0);
        }
        if( !Check::mobile($mobile)){
            return $this->returnAjax("请填写正确手机号",0);
        }
        if($user_id == 0){
            return $this->returnAjax("请先进行微信授权登录",0);
        }
        if($branch_id == 0){
            return $this->returnAjax("请选择所属分公司",0);
        }
        // if($fenzu_id == 0){
        //     return $this->returnAjax("请选择一个分组",0);
        //     $fenzu_id = 1;
        // }
        $gid = Db::name('users_group')->where('name','金雪驰员工')->value('id');
        try {
            Db::name('users')->where('id',$user_id)->update([
                'mobile'=>$mobile,
                'realname'=>$realname,
                'group_id'=>$gid,
                'branch_id'=>$branch_id,
                // 'fenzu_id'=>$fenzu_id
            ]);
            return $this->returnAjax("操作成功",1);
        } catch (\Exception $e) {
            return $this->returnAjax($e->getMessage(),0);
        }
        
    }


    /**
     * 获取当前用户的下级分销人员
     */
    public function mySub(){
        $user_id = Request::get('user_id',0,'intval');
        $page = Request::get('page',1,'intval');
        if(!$user_id){
            return $this->returnAjax("参数错误",0);
        }
        $list = Db::name('users')->where('spread_id',$user_id)->field('id,realname,nickname,avatar,mobile')
                ->page($page,6)->select()->toArray();
        foreach ($list as $key => $value) {
            $list[$key]["bonus_num"] = 1;
        }
        return $this->returnAjax("操作成功",1,$list);
    }

    /**
     * 更新上级分销
     * @param int $user_id 用户id
     * @param int $spread_id 上级用户ID
     * 
     */
    public function updateSpread(){
        $user_id = Request::post('user_id',0,'intval');
        $spread_id = Request::post('spread_id',0,'intval');
        if($user_id == 0 || $spread_id==0){
            return $this->returnAjax('参数错误',0);
        }
        try {
            //为了支持全员营销，顺便更新了分组情况
            Db::name('users')->where('id',$user_id)->update(['spread_id'=>$spread_id,'fenzu_id'=>1]);
            return $this->returnAjax("操作成功",1);
        } catch (\Exception $e) {
            return $this->returnAjax($e->getMessage(),0);
        }
    }






}