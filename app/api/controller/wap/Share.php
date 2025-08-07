<?php


namespace app\api\controller\wap;

use mall\basic\Setting;
use mall\basic\Users;
use mall\library\wechat\mini\WeMini;
use mall\utils\Tool;
use think\facade\Db;
use think\facade\Filesystem;
use think\facade\Request;
use mall\library\microapp\MicroApp;

class Share extends Base {

    public function index(){
        $type = Request::param("type","h5","strip_tags,trim");
        $data = Setting::get("share");

        if(empty($data)){
            return $this->returnAjax("error",0);
        }

        $array = [];
        foreach($data["share"] as $k=>$v){
            $array[] = Tool::thumb($v["photo"],null,true);
        }

        $domain = trim(Request::domain(),"/") . "/wap";
        $domain .= "?u=" . Users::get("id");
        $shareData = [
            "title"=>$data["share_title"],
            "url"=>$data["share_url"],
            "content"=>$data["share_content"],
            "qrcode"=>(string)url("qrcode",["data"=>$domain],false,true),
            "images"=>$array
        ];

        switch($type){
            case "mp-toutiao":
                $users = Db::name("wechat_qrcode")->where(["user_id"=>Users::get("id"),"client_type"=>"toutiao"])->order("id","DESC")->find();
                if(!empty($users) && file_exists(Tool::getRootPath() . "public" . $users["path"])){
                    $shareData["qrcode"] = Tool::thumb($users["path"],"",true);
                }else{
                    $result = MicroApp::create()->qrcode->create([
                        "appname"=>"douyin",
                        "path"=>"encode(pages/index/index?u=".Users::get("id").")"
                    ]);

                    if(!is_null(json_decode($result))){
                        return $this->returnAjax("获取小程序码出错，请稍后在试。",0);
                    }

                    $path = Tool::getRootPath() . "public/uploads/qrcode/" . date("Ymd") . '/' . Users::get("id") . ".jpg";
                    if(!is_dir(dirname($path))){
                        mkdir(dirname($path),0777,true);
                    }

                    $file = fopen($path,"w");
                    fwrite($file,$result);
                    fclose($file);

                    $qrcode = str_replace(Tool::getRootPath() . "public","",$path);
                    Db::name("wechat_qrcode")->insert([
                        "user_id"=>Users::get("id"),
                        "path"=>$qrcode,
                        "client_type"=>"toutiao",
                        "create_time"=>time()
                    ]);

                    $shareData["qrcode"] = Tool::thumb($qrcode,"",true);
                }
                break;
            case "mp-weixin":
                $users = Db::name("wechat_qrcode")->where(["user_id"=>Users::get("id"),"type"=>"mp"])->order("id","DESC")->find();

                if(!empty($users) && file_exists(Tool::getRootPath() . "public" . $users["path"])){
                    $shareData["qrcode"] = Tool::thumb($users["path"],"",true);
                }else{
                    $result = (WeMini::QRCode()->getUnlimited([
                        "scene"=>"u=" . Users::get("id")
                    ]));

                    if(!is_null(json_decode($result))){
                        return $this->returnAjax("获取小程序码出错，请稍后在试。",0);
                    }

                    $path = Tool::getRootPath() . "public/uploads/qrcode/" . date("Ymd") . '/' . Users::get("id") . ".jpg";
                    if(!is_dir(dirname($path))){
                        mkdir(dirname($path),0777,true);
                    }

                    $file = fopen($path,"w");
                    fwrite($file,$result);
                    fclose($file);

                    $qrcode = str_replace(Tool::getRootPath() . "public","",$path);
                    Db::name("wechat_qrcode")->insert([
                        "user_id"=>Users::get("id"),
                        "path"=>$qrcode,
                        "client_type"=>"mp",
                        "create_time"=>time()
                    ]);

                    $shareData["qrcode"] = Tool::thumb($qrcode,"",true);
                }
                break;
        }

        return $this->returnAjax("ok",1,$shareData);
    }

    public function upload() {
        $file = Request::file('file');
        try {
            if(!in_array($file->extension(),["jpg","png","gif","jpeg","bmp"])){
                return $this->returnAjax("您所选择的文件不允许上传。",0);
            }

            $dir = "uploads";
            $uploadFile = Filesystem::putFile( 'images', $file);

            //生成缩略图
            $thumb = $dir . '/' . $uploadFile;
            Db::name("users_share_temp")->insert([
                "user_id"=>Users::get("id"),
                "type"=>1,
                "path"=>'/' . $thumb,
                "create_time"=>time()
            ]);

            return $this->returnAjax("ok",1,Tool::thumb('/'.trim($thumb,"/"),'',true));
        } catch (\Exception $e) {
            return $this->returnAjax("上传出错，请稍后在试",0);
        }

        return $this->returnAjax("上传参数错误",0);
    }
}