<?php


namespace app\service\controller;


use app\service\middleware\Auth;
use GatewayWorker\Lib\Gateway;
use mall\basic\Attachments;
use mall\basic\Setting;
use mall\basic\Users;
use mall\library\oss\aliyun\AliyunOssClient;
use mall\response\Response;
use mall\utils\CString;
use mall\utils\Tool;
use think\exception\ValidateException;
use think\facade\Config;
use think\facade\Db;
use think\facade\Filesystem;
use think\facade\Request;
use think\facade\Session;
use think\facade\View;
use think\Image;

class Index extends Controller {

    protected $middleware = [Auth::class];

    public function index(){
        $chatService = Db::name("chat_service")->where("id",Session::get("service_user_id"))->find();
        $chatService["avatar"] = Users::avatar($chatService["avatar"]);
        return View::fetch("",[
            "websocket_url"=> env("websocket.websocket_protocol") . env("websocket.websocket_url") . ":" . env("websocket.websocket_port"),
            "service"=>$chatService
        ]);
    }

    public function get_goods(){
        $goods = Db::name("goods")->where(["status"=>0])->order(["sale"=>"desc","id"=>"desc"])->limit(20)->select()->toArray();
        $data = [];
        foreach($goods as $key=>$item){
            $data[] = [
                "id"=>$item["id"],
                "title"=>$item["title"],
                "sell_price"=>$item["sell_price"],
                "store_nums"=>$item["store_nums"],
                "sale"=>$item["sale"],
                "photo"=>Tool::thumb($item["photo"])
            ];
        }
        return json(["status"=>1,"info"=>"ok","data"=>$data]);
    }

    public function get_friends(){
        $id = Request::param("id","0","intval");
        $friends = Db::name("chat_friends")->alias("cf")
            ->field("cf.*,u.avatar")->join("users u","cf.user_id=u.id")
            ->where(["cf.service_id"=>$id,"cf.is_del"=>0])->select()->toArray();

        $data = [];
        foreach($friends as $key=>$value){
            $message = Db::name("chat_message")->where(["service_id"=>$value["service_id"],"user_id"=>$value["user_id"]])->order("id","DESC")->find();
            if(!empty($message)) {
                switch ($message["type"]) {
                    case "image":
                        $message["message"] = "[图片]";
                        break;
                    case "order":
                        $message["message"] = "[订单推送]";
                        break;
                    case "goods":
                        $message["message"] = "[商品推送]";
                        break;
                    case "text":
                        $message["message"] = CString::msubstr($message["content"], 50, false);
                        break;
                }
            }

            $data[] = [
                "uid"=>$value["user_id"],
                "online"=>$value["online"],
                "count"=>Db::name("chat_message")->where(["service_id"=>$value["service_id"],"user_id"=>$value["user_id"],"send_type"=>1,"is_read"=>0])->count(),
                "username"=>getUserName($value),
                "avatar"=>Users::avatar($value["avatar"]),
                "last_time"=>date("H:i",$message["create_time"]),
                "message"=>CString::msubstr($message["message"])
            ];
        }

        return json(["status"=>1,"info"=>"ok","data"=>$data]);
    }

    public function get_message_list(){
        $page = Request::param("page","0","intval");
        $uid = Request::param("uid","0","intval");
        $size = 10;

        if(empty($uid)){
            return json(["status"=>-1,"info"=>"ok","data"=>[]]);
        }

        $condition = "(service_id=" . Session::get("service_user_id") . " AND user_id=" . $uid . ")";
        if($page > 0){
            $condition .= " AND id < " . $page;
        }

        $result = Db::name("chat_message")
            ->where($condition)
            ->limit($size)->order("id","desc")->select()->toArray();

        $service = Db::name("chat_service")->where("id",Session::get("service_user_id"))->find();
        $users = Db::name("users")->where("id",$uid)->find();

        $data = [];
        foreach($result as $key=>$item){
            switch($item["type"]){
                case "goods":
                    $goods = Db::name("goods")->where(["status"=>0,"id"=>$item["goods_id"]])->find();
                    if(!empty($goods)){
                        $data[] = [
                            "id"=>$item["id"],
                            "type"=>"goods",
                            "avatar"=>Users::avatar($item["send_type"] == 1 ? $users["avatar"] : $service["avatar"]),
                            "goods_id"=>$item["goods_id"],
                            "sClass"=>$item["send_type"] == 0 ? "r" : "l",
                            "goods"=>[
                                "id"=>$goods["id"],
                                "goods_name"=>$goods["title"],
                                "sell_price"=>$goods["sell_price"],
                                "store_nums"=>$goods["store_nums"],
                                "sale"=>$goods["sale"],
                                "photo"=>Tool::thumb($goods["photo"],"medium",true)
                            ]
                        ];
                    }
                    break;
                case "text":
                    $data[] = [
                        "id"=>$item["id"],
                        "type"=>"text",
                        "avatar"=>Users::avatar($item["send_type"] == 1 ? $users["avatar"] : $service["avatar"]),
                        "content"=>$item["content"],
                        "sClass"=>$item["send_type"] == 0 ? "r" : "l"
                    ];
                    break;
                case "image":
                    $data[] = [
                        "id"=>$item["id"],
                        "type"=>"image",
                        "avatar"=>Users::avatar($item["send_type"] == 1 ? $users["avatar"] : $service["avatar"]),
                        "content"=>Tool::thumb($item["content"],null,true),
                        "sClass"=>$item["send_type"] == 0 ? "r" : "l"
                    ];
                    break;
            }
        }

        return json(["status"=>1,"info"=>"ok","data"=>array_reverse($data)]);
    }

    public function update_message_status(){
        $id = Request::param("id","0","intval");
        $uid = Request::param("uid","0","intval");

        Db::name("chat_message")->where(["service_id"=>$id,"user_id"=>$uid,"send_type"=>1])->update([ "is_read"=>1 ]);
        return json(["status"=>1,"info"=>"ok","data"=>[]]);
    }

    public function upload(){
        $file = Request::file('file');
        try {
            if(!in_array($file->extension(),["jpg","png","gif","jpeg","bmp"])){
                throw new \Exception("您所选择的文件不允许上传。",0);
            }

            $client_id = Gateway::getClientIdByUid("kf_".Session::get("service_user_id"));
            if(empty($client_id[0])){
                throw new \Exception("您还没有登录，请先登录。",0);
            }

            if(!($user=Db::name("chat_service")->where("id",Session::get("service_user_id"))->find())){
                throw new \Exception("您还没有登录，请先登录。",0);
            }

            $uid = Request::param("uid","0","intval");
            if(!Db::name("users")->where("id",$uid)->count()){
                throw new \Exception("请选择用户后，在发送图片。",0);
            }

            $dir = "uploads";
            $uploadFile = Filesystem::putFile( 'images', $file);
            $name = basename($uploadFile);
            $filePath = str_replace('\\','/',$dir . '/' . $uploadFile);
            $lastId = Attachments::save($name,$filePath,$file->extension(),$file->getSize(),"online","image");

            //生成缩略图
            if(Config::get("base.is_thumb_image")){
                $thumb_image_list = Config::get("base.thumb_image_list");
                foreach($thumb_image_list as $key=>$val){
                    $image = Image::open($filePath);
                    $image->thumb($val[0], $val[1])->save(str_replace($name, $key . '_' . $name, $filePath));
                }

                $setting = Setting::get("upload");
                if(isset($setting["type"]) && $setting["type"] == 1){
                    try {
                        $client = new AliyunOssClient();
                        foreach($thumb_image_list as $key=>$val) {
                            $client->upload(str_replace($name, $key . '_' . $name, $filePath));
                        }
                    }catch (\Exception $ex){}
                }
            }

            $message = [
                "type"=>"image",
                "service_id"=>Session::get("service_user_id"),
                "content"=>trim($filePath,"/")
            ];

            $create_time = time();
            $message["id"] = Db::name("chat_message")->insert(array_merge($message,[
                "send_type"=>0,
                "user_id"=>$uid,"is_read"=>0,"create_time"=>$create_time
            ]),true);

            $message["content"] = Tool::thumb('/'.trim($filePath,"/"),null,true);
            $message["avatar"] = Users::avatar($user["avatar"]);
            Gateway::sendToClient($client_id[0],Response::returnJson("say","ok",1,array_merge($message,["sClass"=>"r"])));
            if(Gateway::isUidOnline(Session::get("service_user_id")."@".$uid)){
                Gateway::sendToUid(Session::get("service_user_id")."@".$uid,Response::returnJson("say","ok",1,array_merge($message,[
                    "service_id"=>Session::get("service_user_id"),"create_time"=>$create_time,"sClass"=>"l"
                ])));
            }

            Db::name("attachments")->where("id",$lastId)->update([ "pid"=>$message["id"] ]);
            return Response::returnArray("ok",0);
        } catch (ValidateException $e) {
            return Response::returnArray($e->getMessage(),1);
        }

        return Response::returnArray("上传参数错误",1);
    }

}