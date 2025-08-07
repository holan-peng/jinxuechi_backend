<?php


namespace app\home\controller;

use app\BaseController;
use mall\basic\Setting;
use mall\utils\Check;
use mall\utils\Tool;
use think\facade\Cache;
use think\facade\Request;
use think\facade\Session;
use think\facade\View;
use think\facade\Db;
use mall\basic\Users;
use function Stringy\create;

class Common extends BaseController {

    protected function initialize(){
        // 如果是手机访问，跳转至手机页面
        if(checkMobile()){
            $this->redirect(Request::domain() . "/wap");
        }

        Users::init();
        $navigation = Db::name("navigation")->where(["status"=>0,"pid"=>0])->order("sort","ASC")->select()->toArray();

        $controller = Request::controller(true);
        $action = Request::action(true);
        foreach($navigation as $key=>$value){
            $parseUrl = parse_url($value["url"]);
            $path = explode(".",$parseUrl['path'])[0];
            $array = explode("/",$path);
            $controllers = isset($array[0]) ? $array[0] : "";
            $actions = isset($array[1]) ? $array[1] : "";
            $navigation[$key]['active'] = false;

            if($controllers == $controller && $actions == $action){
                $navigation[$key]['active'] = true;
            }

            $query = [];
            if(!empty($parseUrl["query"])){
                parse_str($parseUrl["query"],$query);
                $isFlag = false;
                foreach($query as $k=>$v){
                    if(Request::param($k) == $v){
                        $isFlag = true;
                    }
                }

                $navigation[$key]['active'] = $isFlag;
            }

            $navigation[$key]['url'] = createUrl($path,$query);
        }

        foreach(["web_name","web_title","web_keywords","web_description","web_copyright","web_logo"] as $value){
            G([$value=>Db::name("setting")->where(["name"=>$value])->value("value")]);
        }

        if(!Request::isAjax()){
            if(!$getMenuCategoryGoods = Cache::get("getMenuCategoryGoods")){
                $getMenuCategoryGoods = $this->getMenuCategory(0,'goods');
                Cache::set("getMenuCategoryGoods",$getMenuCategoryGoods);
            }

            View::assign('products_category',$getMenuCategoryGoods);
            if(!$getMenuCategoryPage = Cache::get("getMenuCategoryPage")){
                $getMenuCategoryPage = $this->getMenuCategory(0,'page');
                Cache::set("getMenuCategoryPage",$getMenuCategoryPage);
            }

            View::assign('footer',$getMenuCategoryPage);
        }

        $spread_id = Request::param("u");
        if((isset($spread_id) && is_numeric($spread_id)) && $spread_id > 0){
            Cookie::set("spread_id",$spread_id);
            Session::set("spread_id",$spread_id);
        }

        $version = Db::name("version")->where(["type"=>3,"status"=>0])->select()->toArray();
        $arr = [];
        foreach ($version as $value){
            if(Check::url($value["url"])){
                $arr["qrcode_".$value["sign"]] = createUrl("ajax/qrcode",["data"=>urlencode($value["url"])],false,true);
            }else{
                $arr["qrcode_".$value["sign"]] = Tool::thumb($value["url"]);
            }
        }

        View::assign([
            "web_top_nav"=>$navigation,
            "web_name"=>G("web_name"),
            "web_title"=>G("web_title"),
            "web_keywords"=>G("web_keywords"),
            "web_description"=>G("web_description"),
            "web_copyright"=>G("web_copyright"),
            "copyright_info"=>Setting::get("copyright")["copyright"]??[],
            "web_qrcode"=>$arr
        ]);
    }

    protected function getMenuCategory($id="0",$sign="",$res=[]){
        $result = Db::name("category")->where(["status"=>0,"module"=>$sign,"is_recommend"=>0,"pid"=>$id])->order("id","ASC")->order("sort","ASC")->select()->toArray();
        foreach($result as $item){
            if($item["module"] == "goods"){
                $item["url"] = createUrl("category/index",["id"=>$item["id"]]);
            }else if($item["module"] == "page"){
                $item["url"] = createUrl("single/view",["id"=>$item["id"]]);
            }else if($item["module"] == "article"){
                $item["url"] = createUrl("article/index",["id"=>$item["id"]]);
            }

            $res[$item['id']] = $item;
            $res[$item['id']]['children'] = $this->getMenuCategory($item["id"],$sign);
        }

        return $res;
    }

    protected function  getCategoryChildren($id,$res=array()){
        $row = Db::name("category")->where(["pid"=>$id,"status"=>0])->select()->toArray();
        foreach($row as $val){
            $res[] = $val["id"];
            $res = array_merge($res,$this->getCategoryChildren($val["id"]));
        }

        return $res;
    }

    public function returnAjax($msg = "", $code = 1, $data = []){
        return json(["status" => $code, "info" => $msg, "data" => $data]);
    }

    protected function _404($title="",$content=""){
        Session::set("error_title",$title);
        Session::set("error_content",$content);
        return redirect(createUrl("error/index"));
    }
}