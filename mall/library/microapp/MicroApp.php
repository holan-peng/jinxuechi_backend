<?php

namespace mall\library\microapp;

use think\facade\Request;
use mall\library\tools\jwt\Token;
use think\facade\Db;
use xzncit\Factory;
use app\common\model\system\Setting as SettingConfig;

class MicroApp {

    public static function login($data=[]){
        if(empty($data["code"])){
            throw new \Exception("获取授权码信息失败",0);
        }

        $result = self::create()->oauth->code2Session($data["code"]);
        if(!isset($result["err_no"]) || $result["err_no"] != 0 || empty($result["data"]["openid"])){
            throw new \Exception($result["err_tips"].":".$result["err_no"],0);
        }

        $condition = [];
        if(isset($result["data"]["unionid"])){
            $condition["toutiao_unionid"] = $result["data"]["unionid"];
        }else{
            $condition["toutiao_openid"] = $result["data"]["openid"];
        }

        // 检测用户是否己注册
        $spread_id = $data["spread_id"] ?? 0;
        if($row=Db::name("wechat_users")->where($condition)->find()){
            //关联推广
            $users = Db::name("users")->where([ "id"=>$row["user_id"] ])->find();
            if(in_array($users["status"],[1,2])){
                $status = \mall\basic\Users::statusInfo($users["status"]);
                throw new \Exception("您当前用户状态：" . $status . "，如有疑问请联系管理员。",0);
            }

            if(\mall\basic\Spread::getConfig("type") != 0){
                if(($users["is_spread"] == 0 && $users["spread_id"] == 0) && ($r = Db::name("users")->where("id",(int)$spread_id)->find()) != false){
                    if($r["id"] != $users["id"]){
                        Db::name("users")->where("id",$users["id"])->update([
                            "is_spread"=>1,
                            "spread_id"=>$spread_id,
                            "spread_time"=>time()
                        ]);
                    }
                }
            }

            $token = Token::get("id",$row["user_id"]);
            $info = \mall\basic\Users::info($row["user_id"]);

            return [
                "id"=>$row["user_id"],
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
            ];
        }

        return $result["data"]["session_key"];
    }

    public static function user($data){
        if(empty($data["encrypted_data"]) || empty($data["session_key"]) || empty($data["iv"]) || empty($data["raw_data"]) || empty($data["signature"])){
            throw new \Exception("获取授权失败，请稍后在试",0);
        }

        // 验证sign
        $signature = sha1($data["raw_data"].$data["session_key"]);
        if($signature != $data["signature"]){
            throw new \Exception("获取授权信息失败，请稍后在试",0);
        }

        $user = json_decode(openssl_decrypt(base64_decode($data["encrypted_data"],true),"AES-128-CBC",base64_decode($data["session_key"]),OPENSSL_RAW_DATA,base64_decode($data["iv"])),true);
        if(empty($user)){
            throw new \Exception("获取授权信息失败，请稍后在试",0);
        }

        $condition = [];
        if(isset($user["unionId"])){
            $condition["toutiao_unionid"] = $user["unionId"];
        }else{
            $condition["toutiao_openid"] = $user['openId'];
        }

        // 如果己注册，返回会员信息
        $spread_id = $data["spread_id"] ?? 0;
        if($row=Db::name("wechat_users")->where($condition)->find()){
            //关联推广
            $users = Db::name("users")->where([ "id"=>$row["user_id"] ])->find();
            if(in_array($users["status"],[1,2])){
                $status = \mall\basic\Users::statusInfo($users["status"]);
                throw new \Exception("您当前用户状态：" . $status . "，如有疑问请联系管理员。",0);
            }

            if(\mall\basic\Spread::getConfig("type") != 0){
                if(($users["is_spread"] == 0 && $users["spread_id"] == 0) && ($r = Db::name("users")->where("id",(int)$spread_id)->find()) != false){
                    if($r["id"] != $users["id"]){
                        Db::name("users")->where("id",$users["id"])->update([
                            "is_spread"=>1,
                            "spread_id"=>$spread_id,
                            "spread_time"=>time()
                        ]);
                    }
                }
            }

            $token = Token::get("id",$row["user_id"]);
            $info = \mall\basic\Users::info($row["user_id"]);
            return [
                "id"=>$row["user_id"],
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
            ];
        }

        // 注册成会员
        $user_id = self::register($user);
        $users = Db::name("users")->where([ "id"=>$user_id ])->find();
        if(\mall\basic\Spread::getConfig("type") != 0){
            if(($users["is_spread"] == 0 && $users["spread_id"] == 0) && ($r = Db::name("users")->where("id",(int)$spread_id)->find()) != false){
                if($r["id"] != $users["id"]){
                    Db::name("users")->where("id",$users["id"])->update([
                        "is_spread"=>1,
                        "spread_id"=>$spread_id,
                        "spread_time"=>time()
                    ]);
                }
            }
        }

        $token = Token::get("id",$user_id);
        $info = \mall\basic\Users::info($user_id);
        return [
            "id"=>$row["user_id"],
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
        ];
    }

    public static function register($user){
        $user_id = 0;
        if($wechatUsers = Db::name("wechat_users")->where(["toutiao_openid"=>$user["openId"]])->find()){
            $user_id = $wechatUsers["user_id"];
        }

        $username = 'tt_'.uniqid();
        if($user_id == 0 || !Db::name("users")->where(["id"=>$user_id])->count()){
            $group_id = Db::name("users_group")->order('minexp','ASC')->value("id");
            $password = md5(time() . $user["openId"]);
            $data = [
                "group_id"=>$group_id,
                "username"=>$username,
                "nickname"=>$user["nickName"]=='用户'?$username:$user["nickName"],
                "mobile"=>"",
                "password"=>$password,
                "status"=>0,
                "create_ip"=>Request::ip(),
                "last_ip"=>Request::ip(),
                "create_time"=>time(),
                "last_time"=>time()
            ];

            $user_id = Db::name("users")->insert($data,true);
        }

        if(empty($wechatUsers)){
            Db::name("wechat_users")->insert([
                "subscribe_create_time"=>time(),
                "create_time"=>time(),
                "nickname"=>$user["nickName"]=='用户'?$username:$user["nickName"],
                "toutiao_openid"=>$user["openId"],
                "toutiao_unionid"=>$user["unionId"],
                "country"=>$user["country"],
                "headimgurl"=>$user["avatarUrl"],
                "sex"=>$user["gender"] ?? 0,
                'user_id'=>$user_id
            ]);
        }

        return $user_id;
    }

    public static function create($config=[]){
        if(empty($config)) $config = (new SettingConfig())->getConfigData("toutiao");
        return Factory::MicroApp([
            "mode"      => "microapp",
            "http"      => [
                "base_uri"  => "https://developer.toutiao.com/",
                "timeout"   => 30.0
            ],
            "appid"     => trim($config["appid"]),
            "appsecret" => trim($config["appsecret"])
        ]);
    }

}