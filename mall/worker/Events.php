<?php


namespace mall\worker;

use GatewayWorker\Lib\Gateway;
use mall\basic\Setting;
use mall\basic\Users;
use mall\library\tools\jwt\Token;
use mall\utils\Tool;
use think\facade\Db;
use Workerman\Worker;
use think\worker\Application;

/**
 * Worker 命令行服务类
 */
class Events {
    /**
     * onWorkerStart 事件回调
     * 当businessWorker进程启动时触发。每个进程生命周期内都只会触发一次
     *
     * @access public
     * @param  \Workerman\Worker    $businessWorker
     * @return void
     */
    public static function onWorkerStart(Worker $businessWorker){
        $app = new Application;
        $app->initialize();
    }

    /**
     * onConnect 事件回调
     * 当客户端连接上gateway进程时(TCP三次握手完毕时)触发
     *
     * @access public
     * @param  int       $client_id
     * @return void
     */
    public static function onConnect($client_id){
        // Gateway::sendToCurrentClient("Your client_id is $client_id");
    }

    /**
     * onWebSocketConnect 事件回调
     * 当客户端连接上gateway完成websocket握手时触发
     *
     * @param  integer  $client_id 断开连接的客户端client_id
     * @param  mixed    $data
     * @return void
     */
    public static function onWebSocketConnect($client_id, $data){
        //var_export($data);
    }

    /**
     * onMessage 事件回调
     * 当客户端发来数据(Gateway进程收到数据)后触发
     *
     * @access public
     * @param  int       $client_id
     * @param  mixed     $data
     * @return void
     */
    public static function onMessage($client_id, $data){

        // 客户端传递的是json数据
        $result = json_decode($data, true);
        if(empty($result)) {
            return ;
        }

        // 根据类型执行不同的业务
        switch($result['type']) {
            // 客户端回应服务端的心跳
            case 'pong':
                return;
            case 'kf':
                $result["service_id"] = isset($result["kf_id"]) ? intval($result["kf_id"]) : 0;

                $session = Gateway::getSession($client_id);
                if(empty($session)){
                    Gateway::sendToClient($client_id,self::returnJson("bind","您还未登录，请先登录",0));
                }

                if(!($service = Db::name("chat_service")->where("id",$result["service_id"])->find())){
                    $result["service_id"] = 0;
                }

                $setting = Setting::get("service");
                if($setting["type"] == 0 && $result["service_id"] <= 0){
                    $service = Db::name("chat_service")->where("online",0)->orderRaw("rand(),id DESC")->find();
                }else{
                    $service = Db::name("chat_service")->where("id",$result["service_id"])->find();
                }

                $service_id = isset($service["id"]) ? $service["id"] : 0;
                if($service_id > 0){
                    if(!Db::name("chat_friends")->where(["service_id"=>$service_id,"user_id"=>$session["user_id"]])->count()){
                        Db::name("chat_friends")->insert([
                            "service_id"=>$service_id,"user_id"=>$session["user_id"],"online"=>0,
                            "create_time"=>time(),"last_online_time"=>time()
                        ]);
                    }
                }

                Gateway::updateSession($client_id,["service_id"=>$service_id]);
                Gateway::sendToClient($client_id,self::returnJson("bind","ok",1));
                return ;
            case 'login':
                $result["service_id"] = isset($result["service_id"]) ? intval($result["service_id"]) : 0;
                if(empty($result["auth"])){
                    Gateway::sendToClient($client_id,self::returnJson("bind","您还未登录，请先登录",0));
                    return ;
                }

                try{
                    $token = Token::check($result["auth"]);
                    $aToken  = Token::parse($token,"id");
                    $res = ["user_id"=>$aToken["value"]];
                }catch (\Exception $ex){
                    Gateway::sendToClient($client_id,self::returnJson("bind","您还未登录，请先登录",0));
                    return ;
                }

//                $res = Db::name("users_token")->where("token",$result["auth"])->find();
//                if(empty($res)){
//                    Gateway::sendToClient($client_id,self::returnJson("bind","您还未登录，请先登录",0));
//                    return ;
//                }

                if(!Db::name("users")->where("id",$res["user_id"])->count()){
                    Gateway::sendToClient($client_id,self::returnJson("bind","您还未登录，请先登录",0));
                    return ;
                }

                $setting = Setting::get("service");
                if($setting["type"] == 0 && $result["service_id"] <= 0){
                    $service = Db::name("chat_service")->where("online",0)->orderRaw("rand(),id DESC")->find();
                }else{
                    $service = Db::name("chat_service")->where("id",$result["service_id"])->find();
                }

                $service_id = isset($service["id"]) ? $service["id"] : 0;
                if($service_id > 0){
                    if(!Db::name("chat_friends")->where(["service_id"=>$service_id,"user_id"=>$res["user_id"]])->count()){
                        Db::name("chat_friends")->insert([
                            "service_id"=>$service_id,"user_id"=>$res["user_id"],"online"=>0,
                            "create_time"=>time(),"last_online_time"=>time()
                        ]);
                    }
                }

                if(Db::name("chat_friends")->where(["user_id"=>$res["user_id"]])->count()){
                    Db::name("chat_friends")->where(["user_id"=>$res["user_id"]])->update(["online"=>0]);
                }

                Gateway::setSession($client_id,["user_id"=>$res["user_id"],"type"=>1,"service_id"=>$service_id]);
                Gateway::bindUid($client_id,$result["service_id"]."@".$res["user_id"]);
                Gateway::sendToClient($client_id,self::returnJson("bind","登录成功",1));
                return ;
            case "say":
                if(empty($result["content"])){
                    Gateway::sendToClient($client_id,self::returnJson("error","请输入内容",0));
                    return ;
                }

                $array = Gateway::getSession($client_id);
                if(empty($array["user_id"])){
                    Gateway::sendToClient($client_id,self::returnJson("bind","您还未登录，请先登录",0));
                    return ;
                }

                if(!($user = Db::name("users")->where("id",$array["user_id"])->find())){
                    Gateway::sendToClient($client_id,self::returnJson("bind","您还未登录，请先登录",0));
                    return ;
                }

                $message = [
                    "type"=>"text",
                    "service_id"=>$array["service_id"],
                    "content"=>$result["content"]
                ];

                $create_time = time();
                $message["id"] = Db::name("chat_message")->insert(array_merge($message,[
                    "send_type"=>1,
                    "user_id"=>$array["user_id"],"is_read"=>0,"create_time"=>$create_time
                ]),true);

                $message["avatar"] = Users::avatar($user["avatar"]);

                Gateway::sendToClient($client_id,self::returnJson("say","ok",1,array_merge($message,["sClass"=>"r"])));
                if(Gateway::isUidOnline("kf_".$array["service_id"])){
                    Gateway::sendToUid("kf_".$array["service_id"],self::returnJson("say","ok",1,array_merge($message,[
                        "user_id"=>$array["user_id"],"create_time"=>$create_time,"sClass"=>"l"
                    ])));
                }
                return ;
            case "online":
                if(empty($result["auth"])){
                    Gateway::sendToClient($client_id,self::returnJson("bind","您还未登录，请先登录",0));
                    return ;
                }

                $res = Db::name("chat_session")->where("session_id",$result["auth"])->find();
                if(empty($res)){
                    Gateway::sendToClient($client_id,self::returnJson("bind","您还未登录，请先登录",0));
                    return ;
                }

                Db::name("chat_service")->where("id",$res["user_id"])->update(["online"=>0,"last_online_time"=>time()]);
                Gateway::setSession($client_id,["user_id"=>$res["user_id"],"type"=>0]);
                Gateway::bindUid($client_id,"kf_".$res["user_id"]);
                Gateway::sendToClient($client_id,self::returnJson("bind","登录成功",1));
                return ;
            case "send":
                if(empty($result["content"])){
                    Gateway::sendToClient($client_id,self::returnJson("error","请输入内容",0));
                    return ;
                }

                $array = Gateway::getSession($client_id);
                if(empty($array["user_id"])){
                    Gateway::sendToClient($client_id,self::returnJson("bind","您还未登录，请先登录",0));
                    return ;
                }

                if(!($user=Db::name("chat_service")->where("id",$array["user_id"])->find())){
                    Gateway::sendToClient($client_id,self::returnJson("bind","您还未登录，请先登录",0));
                    return ;
                }

                $message = [
                    "type"=>"text",
                    "service_id"=>$array["user_id"],
                    "content"=>$result["content"]
                ];

                $create_time = time();
                $message["id"] = Db::name("chat_message")->insert(array_merge($message,[
                    "send_type"=>0,
                    "user_id"=>$result["uid"],"is_read"=>0,"create_time"=>$create_time
                ]),true);

                $message["avatar"] = Users::avatar($user["avatar"]);

                Gateway::sendToClient($client_id,self::returnJson("say","ok",1,array_merge($message,["sClass"=>"r"])));
                if(Gateway::isUidOnline($array["user_id"]."@".$result["uid"])){
                    Gateway::sendToUid($array["user_id"]."@".$result["uid"],self::returnJson("say","ok",1,array_merge($message,[
                        "service_id"=>$array["user_id"],"create_time"=>$create_time,"sClass"=>"l"
                    ])));
                }
                return ;
            case "goods":
                $array = Gateway::getSession($client_id);
                if(empty($array["user_id"])){
                    Gateway::sendToClient($client_id,self::returnJson("bind","您还未登录，请先登录",0));
                    return ;
                }

                if(!($user = Db::name("chat_service")->where("id",$array["user_id"])->find())){
                    Gateway::sendToClient($client_id,self::returnJson("bind","您还未登录，请先登录",0));
                    return ;
                }

                $goods = Db::name("goods")->where(["status"=>0,"id"=>$result["goods_id"]])->find();
                if(empty($goods)){
                    Gateway::sendToClient($client_id,self::returnJson("error","您推送的商品不存在！",0));
                    return ;
                }

                $message = [
                    "type"=>"goods",
                    "service_id"=>$array["user_id"],
                    "goods_id"=>$result["goods_id"]
                ];

                $create_time = time();
                $message["id"] = Db::name("chat_message")->insert(array_merge($message,[
                    "send_type"=>0,
                    "user_id"=>$result["uid"],"is_read"=>0,"create_time"=>$create_time
                ]),true);

                $message["goods"] = [
                    "id"=>$goods["id"],
                    "goods_name"=>$goods["title"],
                    "sell_price"=>$goods["sell_price"],
                    "store_nums"=>$goods["store_nums"],
                    "sale"=>$goods["sale"],
                    "photo"=>Tool::thumb($goods["photo"],"medium",true)
                ];

                $message["avatar"] = Users::avatar($user["avatar"]);

                Gateway::sendToClient($client_id,self::returnJson("goods","ok",1,array_merge($message,["sClass"=>"r"])));
                if(Gateway::isUidOnline($array["user_id"]."@".$result["uid"])){
                    Gateway::sendToUid($array["user_id"]."@".$result["uid"],self::returnJson("goods","ok",1,array_merge($message,[
                        "service_id"=>$array["user_id"],"create_time"=>$create_time,"sClass"=>"l"
                    ])));
                }
                return ;
            default:
                self::onClose($client_id);
        }
    }

    /**
     * onClose 事件回调 当用户断开连接时触发的方法
     *
     * @param  integer $client_id 断开连接的客户端client_id
     * @return void
     */
    public static function onClose($client_id){
        $array = $_SESSION;
        if(!empty($array) && isset($array["type"])){
            if($array["type"] == 0){
                Db::name("chat_service")->where("id",$array["user_id"])->update(["online"=>1]);
            }else{
                Db::name("chat_friends")->where(["user_id"=>$array["user_id"]])->update(["online"=>1]);
            }
        }

        Gateway::closeClient($client_id);
    }

    /**
     * onWorkerStop 事件回调
     * 当businessWorker进程退出时触发。每个进程生命周期内都只会触发一次。
     *
     * @param  \Workerman\Worker    $businessWorker
     * @return void
     */
    public static function onWorkerStop(Worker $businessWorker){
        echo "WorkerStop\n";
    }

    private static function returnJson($type,$info="",$status=0,$data=[]){
        return json_encode(["type"=>$type,"info"=>$info,"status"=>$status,"data"=>$data],JSON_UNESCAPED_UNICODE);
    }
}
