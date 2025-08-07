<?php


namespace app\home\controller;

use mall\library\oauth\wechat\WeChat;
use mall\utils\Hash;
use think\facade\Cookie;
use think\facade\Db;
use think\facade\Request;
use think\facade\Session;

class Oauth extends Common {

    public function index(){
        $id = Request::param("id","0","intval");
        $row = Db::name("oauth")->where("id",$id)->where("status",0)->find();
        if(empty($row) || empty($row['config'])){
            return $this->_404();
        }

        $config = json_decode($row["config"],true);

        switch ($row["code"]){
            case "wechat":
                if(empty($config["appid"]) || empty($config["secret"])){
                    return $this->_404();
                }

                $state = uniqid();
                Session::set("oauth","wechat");
                Session::set("state",$state);
                return redirect(WeChat::qrconnect(
                    $config["appid"],
                    createUrl("home/oauth/binding",[],false,true),
                    $state
                ));
                break;
            default:
                return $this->_404();
        }
    }

    public function binding(){
        $data= Request::param();

        if(empty($data["state"]) || $data["state"] != Session::get("state")){
            return $this->_404("非法调用，该页面不允许直接访问！");
        }

        switch (Session::get("oauth")){
            case "wechat":
                return $this->bind_wechat($data["code"]);
            default:
                return $this->_404();
        }
    }

    private function bind_wechat($code=""){
        if(empty($code)){
            return $this->_404();
        }

        $row = Db::name("oatuh")->where("code","wechat")->find();
        $config = json_decode($row["config"],true);


        $data = WeChat::access_token($config["appid"],$config["secret"],$code);
        if(isset($data["errcode"]) && !empty($data["errmsg"])){
            return $this->_404($data["errcode"] . " : " . $data["errmsg"]);
        }

        $userinfo = WeChat::userinfo($data["access_token"],$data["openid"]);
        if(isset($userinfo["errcode"]) && !empty($userinfo["errmsg"])){
            return $this->_404($userinfo["errcode"] . " : " . $userinfo["errmsg"]);
        }

        $condition = [];
        if(isset($userinfo["unionid"])){
            $condition["unionid"] = $userinfo["unionid"];
        }else{
            $condition["open_weixin"] = $userinfo['openid'];
        }

        $spread_id = Cookie::has("spread_id") ? Cookie::get("spread_id") : Session::get("spread_id",0);
        if(($row=Db::name("wechat_users")->where($condition)->find()) != false){
            if($row["user_id"] == 0){
                $group_id = Db::name("users_group")->order('minexp','ASC')->value("id");
                $password = md5($config["appid"] . $userinfo["openid"]);
                $username = 'wx_'.uniqid();
                $data = [
                    "group_id"=>$group_id,
                    "username"=>$username,
                    "nickname"=>$userinfo["nickname"],
                    "mobile"=>"",
                    "password"=>$password,
                    "status"=>0,
                    "create_ip"=>Request::ip(),
                    "last_ip"=>Request::ip(),
                    "create_time"=>time(),
                    "last_login"=>time()
                ];

                if(Db::name("users")->where("id",(int)$spread_id)->count()){
                    $data["is_spread"] = 1;
                    $data["spread_id"] = $spread_id;
                    $data["spread_time"] = time();
                }

                Db::name("users")->insert($data);

                $row["user_id"] = Db::name("users")->getLastInsID();
                Db::name("wechat_users")->where([
                    'open_weixin' => $userinfo['openid']
                ])->update(["user_id"=>$row["user_id"]]);
            }else{
                $users = Db::name("users")->where('id',$row["user_id"])->find();
                $username = $users["username"];
                if($users["spread_id"] == 0 && ($r = Db::name("users")->where("id",(int)$spread_id)->find()) != false){
                    if($r["id"] != $users["id"]){
                        Db::name("users")->where('id',$row["user_id"])->update([
                            "is_spread"=>1,
                            "spread_id"=>$spread_id,
                            "spread_time"=>time()
                        ]);
                    }
                }
            }

            $hash = Hash::encrypt($username,$row["user_id"]);
            Cookie::set("user",$hash,(60*60*24*30));
            Session::delete("spread_id");
            Cookie::delete("spread_id");
            Session::set("user_id",$row["user_id"]);
            return redirect(createUrl("ucenter/index"));
        }


        $group_id = Db::name("users_group")->order('minexp','ASC')->value("id");
        $password = md5($config["appid"] . $userinfo["openid"]);

        $username = 'wx_'.uniqid();
        $data = [
            "group_id"=>$group_id,
            "username"=>$username,
            "nickname"=>$userinfo["nickname"],
            "mobile"=>"",
            "password"=>$password,
            "status"=>0,
            "create_ip"=>Request::ip(),
            "last_ip"=>Request::ip(),
            "create_time"=>time(),
            "last_login"=>time()
        ];

        if(Db::name("users")->where("id",(int)$spread_id)->count()){
            $data["is_spread"] = 1;
            $data["spread_id"] = $spread_id;
            $data["spread_time"] = time();
        }

        Db::name("users")->insert($data);

        $user_id = Db::name("users")->getLastInsID();

        $userinfo["open_weixin"] = $userinfo["openid"];
        unset($userinfo['privilege'], $userinfo['openid']);
        Db::name("wechat_users")->insert(array_merge($userinfo,[
            'create_time' => time(), 'appid' => $config["appid"],
            'user_id'=>$user_id
        ]));

        $hash = Hash::encrypt($username,$user_id);
        Cookie::set("user",$hash,(60*60*24*30));
        Session::delete("spread_id");
        Cookie::delete("spread_id");
        Session::set("user_id",$user_id);
        return redirect(createUrl("ucenter/index"));
    }

}