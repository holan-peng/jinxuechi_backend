<?php

namespace app\admin\controller\platform;

use app\admin\controller\Auth;
use app\common\model\base\Attachments;
use app\common\model\custom\PagesWidget;
use app\common\model\products\Brand;
use app\common\model\custom\Pages;
use app\common\model\custom\PagesItems;
use mall\response\Response;
use mall\utils\Data;
use think\facade\Db;
use think\facade\Request;
use think\facade\View;
use app\common\model\base\Category;

class Shop extends Auth {

    private $link = [
        '1' => 'URL链接',
        '2' => '商品',
        '3' => '文章',
        '4' => '文章分类',
        '5' => '固定链接',
        '6' => '自定义页'
    ];

    private $linkCategory = [
        'category'=>'分类',
        'coupon'=>'优惠劵',
        'hot'=>'热销排行',
        'recommend'=>'精品推荐',
        'group'=>'拼团',
        'regiment'=>'团购',
        'second'=>'秒杀',
        'point'=>'积分商品',
        'special'=>'会员特价',
        'collect'=>'我的收藏',
        'news'=>'平台资讯',
        'sign'=>'我要签到',
        'luckdraw'=>'转盘抽奖',
    ];

    public function index(){
        if(Request::isAjax()){
            $type = Request::get("type","","strip_tags,trim");
            $limit = Request::get("limit");

            if(!in_array($type,["h5","app","mini"])){
                $type = "h5";
            }

            $condition = ["type"=>$type,"is_lock"=>0];
            $count = Db::name("pages")->where($condition)->count();
            $data = Db::name("pages")->where($condition)->order('id','DESC')->paginate($limit);


            if($data->isEmpty()){
                return Response::returnArray("当前还没有数据哦！",1);
            }

            $list = $data->items();

            return Response::returnArray("ok",0,$list,$count);
        }

        View::engine()->layout("main/shop");
        return View::fetch("");
    }

    public function select(){
        return View::fetch("",[
            "data"=>Db::name("pages_type")->where("type","in",["h5","mini","app"])->select()->toArray()
        ]);
    }

    public function manage(){
        $code = Request::param("code","","strip_tags,trim");
        $type = Request::param("type","","strip_tags,trim");

        $pageModel = new Pages();
        if(($obj = $pageModel->where(["code"=>$code,"type"=>$type])->find()) == false){
            $this->error("非法操作！");
        }

        View::assign("linkType",json_encode($this->link, JSON_UNESCAPED_UNICODE));
        View::assign("linkCategory",json_encode($this->linkCategory, JSON_UNESCAPED_UNICODE));
        View::assign("pageId",$obj["id"]);

        $widget = new PagesWidget();
        View::assign("widget",$widget->getWidgetData(["type"=>$obj["type"]]));

        try{
            $result = $pageModel->getLayoutData($obj["id"]);
        }catch (\Exception $e){
            $this->error($e->getMessage().$e->getFile().$e->getLine());
        }

        $pageConfig = [];
        $settingData = [];
        $i = $j = 0;
        if (!empty($result)) {
            foreach ($result as $key => $value) {
                if(in_array($value["widget_name"],['body','more'])){
                    $settingData[$j]['type']  = $value['widget_name'];
                    $settingData[$j]['value'] = $value['params'];
                    $j++;
                }else{
                    $pageConfig[$i]['type']  = $value['widget_name'];
                    $pageConfig[$i]['value'] = $value['params'];
                    $i++;
                }
            }
        }

        $pageConfig = json_encode($pageConfig,JSON_NUMERIC_CHECK|JSON_UNESCAPED_UNICODE);
        $pageConfig = str_replace('"true', 'true', $pageConfig);
        $pageConfig = str_replace('true"', 'true', $pageConfig);
        View::assign('pageConfig', $pageConfig);

        $settingData = json_encode($settingData, JSON_UNESCAPED_UNICODE);
        View::assign('settingData', $settingData);

        //取出所有商品分类
        $goods = Data::analysisTree(Data::familyProcess(Category::where(["status"=>0,"module"=>"goods"])->select()->toArray()));
        foreach($goods as $k=>$v){
            $goods[$k]['name'] = $v['level'] . $v['title'];
        }
        View::assign("catList",json_encode($goods,JSON_UNESCAPED_UNICODE));

        //文章分类
        $category = Data::analysisTree(Data::familyProcess(Category::where(["status"=>0,"module"=>"article"])->select()->toArray()));
        foreach($category as $k=>$v){
            $category[$k]['name'] = $v['level'] . $v['title'];
        }
        View::assign("articleTypeList",json_encode($category,JSON_UNESCAPED_UNICODE));

        // 品牌
        $brand = Brand::where("status",0)->select()->toArray();
        View::assign("brandList",json_encode($brand,JSON_UNESCAPED_UNICODE));

        // 自定义页
        $customPage = Db::name("pages")->where(["is_lock"=>0])->where("type",$type)->select()->toArray();
        View::assign("customPage",json_encode($customPage,JSON_UNESCAPED_UNICODE));

        View::engine()->layout("main/shop");
        return View::fetch();
    }

    public function save(){
        $data            = Request::post('data/a', []);
        $id              = Request::post('id/s', '0');
        try{
            $PagesItemsModel = new PagesItems();
            $PagesItemsModel->saveItemData($data, $id);
        }catch (\Exception $e){
            return Response::returnArray($e->getMessage(),$e->getCode());
        }

        Attachments::where(["pid"=>0,"module"=>"shop","method"=>"decorate"])->save(["pid"=>$id]);
        return Response::returnArray("保存成功",1);
    }

    public function category(){
        View::engine()->layout("main/shop");
        return View::fetch();
    }

    public function editor(){
        if(!Request::isAjax()){
            $id = (int)Request::param("id");
            $rs = empty($id) ? [] : Db::name("pages")->where("id",$id)->find();

            View::engine()->layout("main/shop");
            return View::fetch("editor",[
                "data"=>$rs
            ]);
        }

        $data = Request::post();
        $pages = new Pages();
        if(($obj = $pages::where(["id"=>$data["id"],"is_lock"=>0])->find()) != false){
            try {
                $obj->save($data);
            }catch (\Exception $e){
                return Response::returnArray("操作失败，请重试。",0);
            }
        }else{
            try {
                $pages->save($data);
            }catch (\Exception $e){
                return Response::returnArray("操作失败，请重试。",0);
            }
        }

        return Response::returnArray("操作成功！");
    }

    public function delete(){
        if(!Request::isAjax()){
            return Response::returnArray("本页面不允许直接访问！",0);
        }

        $id = (int)Request::get("id");
        try{
            $row = Db::name("pages")->where('id',$id)->find();
            if(empty($row)){
                throw new \Exception("您要查找的数据不存在！",0);
            }

            Db::name("pages")->delete($id);
            Db::name("pages_items")->where(["pid"=>$id])->delete();
        }catch(\Exception $ex) {
            return Response::returnArray("操作失败，请稍候在试。",0);
        }

        return Response::returnArray("ok");
    }

}