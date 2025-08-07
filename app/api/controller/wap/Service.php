<?php


namespace app\api\controller\wap;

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
use think\Image;

class Service extends Base {

    public function index(){
        $page = Request::param("page","1","intval");
        $size = 10;
        $count = Db::name("chat_service")
            ->where('is_del',0)->where("status",0)->count();
        $total = ceil($count / $size);

        if($total == $page -1){
            return $this->returnAjax("empty",-1,[]);
        }

        $result = Db::name("chat_service")
            ->field("id,nickname,avatar")
            ->where('is_del',0)->where("status",0)
            ->limit((($page - 1) * $size),$size)->select()->toArray();

        $data = array_map(function ($rs){
            $rs["avatar"] = Users::avatar($rs["avatar"]);
            $rs["count"] = Db::name("chat_message")->where(["send_type"=>0,"service_id"=>$rs["id"],"user_id"=>Users::get("id"),"is_read"=>0])->count();
            $message = Db::name("chat_message")->where(["service_id"=>$rs["id"],"user_id"=>Users::get("id")])->order("id","desc")->find();
            if(!empty($message)){
                switch($message["type"]){
                    case "image":
                        $rs["message"] = "[图片]";
                        break;
                    case "order":
                        $rs["message"] = "[订单推送]";
                        break;
                    case "goods":
                        $rs["message"] = "[商品推送]";
                        break;
                    case "text":
                        $rs["message"] = CString::msubstr($message["content"],50,false);
                        break;
                }
                $rs["last_time"] = date("H:i:s",$message["create_time"]);
            }
            return $rs;
        },$result);

        return $this->returnAjax("ok",1, [
            "list"=>$data,
            "page"=>$page,
            "total"=>$total,
            "size"=>$size
        ]);
    }

    public function get_message_list(){
        $page = Request::param("page","0","intval");
        $kf_id = Request::param("kf_id","0","intval");
        $size = 10;

        if(empty($kf_id)){
            return $this->returnAjax("ok",-1,[]);
        }

        $condition = "(service_id=" . $kf_id . " AND user_id=" . Users::get("id") . ")";
        if($page > 0){
            $condition .= " AND id < " . $page;
        }

        $result = Db::name("chat_message")
            ->where($condition)
            ->limit($size)->order("id","desc")->select()->toArray();

        $service = Db::name("chat_service")->where("id",$kf_id)->find();

        $data = [];
        foreach($result as $key=>$item){
            switch($item["type"]){
                case "goods":
                    $goods = Db::name("goods")->where(["status"=>0,"id"=>$item["goods_id"]])->find();
                    if(!empty($goods)){
                        $data[] = [
                            "id"=>$item["id"],
                            "type"=>"goods",
                            "avatar"=>Users::avatar($item["send_type"] == 1 ? Users::get("avatar") : $service["avatar"]),
                            "goods_id"=>$item["goods_id"],
                            "sClass"=>$item["send_type"] == 1 ? "r" : "l",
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
                        "avatar"=>Users::avatar($item["send_type"] == 1 ? Users::get("avatar") : $service["avatar"]),
                        "content"=>$item["content"],
                        "sClass"=>$item["send_type"] == 1 ? "r" : "l"
                    ];
                    break;
                case "image":
                    $data[] = [
                        "id"=>$item["id"],
                        "type"=>"image",
                        "avatar"=>Users::avatar($item["send_type"] == 1 ? Users::get("avatar") : $service["avatar"]),
                        "content"=>Tool::thumb($item["content"],null,true),
                        "sClass"=>$item["send_type"] == 1 ? "r" : "l"
                    ];
                    break;
            }
        }

        return $this->returnAjax("ok",1, array_reverse($data));
    }

    public function update_message(){
        $kf_id= Request::param("kf_id","0","intval");
        if(empty($kf_id)){
            return $this->returnAjax("ok",0);
        }

        Db::name("chat_message")->where(["service_id"=>$kf_id,"user_id"=>Users::get("id"),"send_type"=>0])->update([ "is_read"=>1 ]);
        return $this->returnAjax("ok",1);
    }

    public function upload(){
        $file = Request::file('file');
        $kf_id = Request::param("kf_id","0","intval");
        try {
            if(!in_array($file->extension(),["jpg","png","gif","jpeg"])){
                throw new \Exception("您所选择的文件不允许上传。",0);
            }

            $client_id = Gateway::getClientIdByUid($kf_id."@".Users::get("id"));
            if(empty($client_id[0])){
                throw new \Exception("您还没有登录，请先登录。",0);
            }

            $dir = "uploads";
            $uploadFile = Filesystem::putFile( 'images', $file);
            $name = basename($uploadFile);
            $filePath = str_replace('\\','/',$dir . '/' . $uploadFile);
            $last_id = Attachments::save($name,$filePath,$file->extension(),$file->getSize(),"online","image");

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

            $session = Gateway::getSession($client_id[0]);
            $message = [
                "type"=>"image",
                "service_id"=>$session["service_id"],
                "content"=>Tool::thumb('/'.trim($filePath,"/"))
            ];

            $create_time = time();
            $message["id"] = Db::name("chat_message")->insert(array_merge($message,[
                "send_type"=>1,
                "user_id"=>Users::get("id"),"is_read"=>0,"create_time"=>$create_time
            ]),true);

            $message["content"] = Tool::thumb('/'.trim($filePath,"/"),null,true);
            $message["avatar"] = Users::avatar(Users::get("avatar"));
            Gateway::sendToClient($client_id[0],Response::returnJson("say","ok",1,array_merge($message,["sClass"=>"r"])));
            if(Gateway::isUidOnline("kf_".$session["service_id"])){
                Gateway::sendToUid("kf_".$session["service_id"],Response::returnJson("say","ok",1,array_merge($message,[
                    "user_id"=>$session["user_id"],"create_time"=>$create_time,"sClass"=>"l"
                ])));
            }

            Db::name("attachments")->where("id",$last_id)->update([ "pid"=>$message["id"] ]);
            return Response::returnArray("ok",0);
        } catch (ValidateException $e) {
            return Response::returnArray($e->getMessage(),1);
        }

        return Response::returnArray("上传参数错误",1);
    }

}