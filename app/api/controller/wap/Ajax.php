<?php


namespace app\api\controller\wap;

use Endroid\QrCode\QrCode;
use mall\basic\Setting;
use mall\utils\Check;
use think\facade\Db;
use think\facade\Request;

class Ajax {

    public function copy(){
        return json(["status"=>1,"info"=>"ok","data"=>Setting::get("copyright")["copyright"]??[]]);
    }

    public function qrcode(){
        $data = trim(Request::param("data","","urldecode"));
        $content = empty($data) ? "text" : $data;

        $qr = new QrCode();
        $qr->setText($content)->setSize(300)->setPadding(10)->setImageType('png');
        return \think\Response::create($qr->get(),"html", 200, [
            'Content-Type' => $qr->getContentType()
        ])->send();
    }

    public function update(){
        $ver = Request::param("ver","","trim,strip_tags");
        $type = Request::param("type","1","intval");
        if(empty($ver)){
            return json(["status"=>0,"info"=>"ok"]);
        }

        $row = Db::name("version")->where("type='{$type}' AND version > '" . $ver . "'")->order("version","ASC")->find();
        if(empty($row)){
            return json(["status"=>0,"info"=>"ok"]);
        }

        if(!Check::url($row["url"])){
            $row["url"] = str_replace("\\", "/", Request::domain() . "/" . trim($row["url"],"/"));
        }

        return json([
            "status"=>1,"info"=>"ok",
            "data"=>[
                "url"=>$row["url"],
                "content"=>$row["content"]
            ]
        ]);
    }
    
    
     /**
     * 获取地区列表
     * @param int $level
     * @param int $pid
     * return json
     */
    public function areaList(){
        $level = Request::get("level",0,"intval");
        $pid = Request::get("pid",0,"intval");
      
        if($level == 0){
            $list = Db::name("area")->select()->toArray();
        }elseif ($level == 1) {
            $list = Db::name("area")->where("level",$level)->select()->toArray();
        }else{
            if($pid){
                $list = Db::name("area")->where("pid",$pid)->select()->toArray();
            }else{
                return json(["info"=>"参数错误","status"=>0,"data"=>[]]);
            }
        }
        $rst["status"] = 1;
        $rst["data"] = $list;
        if(count($list)>=1){
            $rst["info"] = "操作成功";
        }else{
            $rst["info"] = "没有符合条件的数据";
        }
        return json($rst);
    }
    
    /**
     * 获取客服电话
     * 
     */
    public function kefuPhone(){
        $info =  Db::name("setting")->where("name","kefu_phone")->findOrEmpty();
        return json(["status"=>1,"info"=>"success","data"=>["phone"=>$info["value"]]]);
    }

    /**
     * 控制某些元素的显示
     */
    public function getShow(){
        $v = Db::name('setting')->where('name','show_1')->value('value');
        return json(['status'=>1,'info'=>'','data'=>$v]);
    }

}