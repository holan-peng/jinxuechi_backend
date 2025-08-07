<?php

namespace app\api\controller\wap;

use app\common\model\custom\Pages;
use mall\library\payment\alipay\Alipay;
use mall\utils\Tool;
use mall\basic\Area;
use think\facade\Db;
use think\facade\Request;

class Index extends Base {

    public function index(){
        $page = new Pages();
        $type = Request::param("type","","trim,strip_tags");
        if(!in_array($type,["h5","app","mini"])){
            return $this->returnAjax("请求出错，请稍后在试。",0);
        }

        if(!$row=$page::where("code",Request::param("code","","strip_tags,trim"))->where("type",$type)->find()){
            return $this->returnAjax("请求出错，请稍后在试。",0);
        }

        try{
            $data = $page->getLayoutData($row["id"],true);
            return $this->returnAjax("ok",1,$data);
        }catch (\Exception $ex){}

        return $this->returnAjax("请求出错，请稍后在试。",0);
    }

    public function get_list(){
        $page = Request::param("page","1","intval");
        $code = Request::param("code","","trim,strip_tags");
        $type = Request::param("type","h5","trim,strip_tags");
        $user_id = Request::param("user_id",0,"intval");
        $size = 10;
        $fenzu_id = 0;
        if($user_id > 0){
            $uinfo = Db::name('users')->where('id',$user_id)->field('fenzu_id,branch_id')->find();
            $branch_id = $uinfo['branch_id'];
            $fenzu_id = $uinfo['fenzu_id'];
        }
        $pages = Db::name("pages")->where("code",$code)->where('type',$type)->find();
        if(empty($pages)){
            return $this->returnAjax("empty",-1,[
                "list"=>[],
                "page"=>$page,
                "total"=>0,
                "size"=>$size
            ]);
        }

        $pagesItems = Db::name("pages_items")
            ->where("pid",$pages['id'])->where('widget_name','more')->find();

        $condition = ["status"=>0];
        if(!empty($pagesItems)){
            $params = json_decode($pagesItems["params"],true);
            if($params["status"] == 1){
                return $this->returnAjax("empty",-1,[
                    "list"=>[],
                    "page"=>$page,
                    "total"=>0,
                    "size"=>$size
                ]);
            }

            if(!empty($params["category_id"])){
                $condition["cat_id"] = $params["category_id"];
            }

            if(!empty($params["brand_id"])){
                $condition["brand_id"] = $params["brand_id"];
            }

            $size = isset($params["limit"]) ? intval($params["limit"]) : 10;
        }
        
        $count = Db::name("goods")->where($condition)->count();

        $total = ceil($count/$size);
        if($total == $page -1){
            return $this->returnAjax("empty",-1,[
                "list"=>[],
                "page"=>$page,
                "total"=>$total,
                "size"=>$size
            ]);
        }

        if($fenzu_id == 0){
            // $ids = Db::name('category')->where('fenzu',$fenzu_id)->field('pid,fenzu')->select()->toArray();
            // $arr = [];
            // foreach($ids as $k=>$v){
            //     if($v['pid'] !=0){
            //         array_push($arr,$v['fenzu']);
            //         continue;
            //     }else{
            //         $object = Db::name('category')->
            //     }
            // }
            $branch_id = Db::name('users')->where('id',$user_id)->value('branch_id');
            if($branch_id == 0){
                $ids = Db::name('category')->where('fenzu','NOT IN','(1,2)')->column('id');
                $ids = implode(',',$ids);
                $condition2[] = ["cat_id","not in","(".$ids.")"];
                $result = Db::name("goods")
                ->field("id,title,photo,sell_price as price,sale")
                ->where($condition)
                ->where($condition2)
                ->order('id','desc')->limit((($page - 1) * $size),$size)->select()->toArray();
            }else{
                $result = Db::name("goods")
                ->field("id,title,photo,sell_price as price,sale")
                ->where($condition)
                ->order('id','desc')->limit((($page - 1) * $size),$size)->select()->toArray();
            }
            // $ids = Db::name('category')->where('fenzu','NOT IN','(1,2)')->column('id');
            // $ids = implode(',',$ids);
            // $condition2[] = ["cat_id","not in","(".$ids.")"];
            // $result = Db::name("goods")
            // ->field("id,title,photo,sell_price as price,sale")
            // ->where($condition)
            // ->where($condition2)
            // ->order('id','desc')->limit((($page - 1) * $size),$size)->select()->toArray();
        }else{
            $ids = Db::name('category')->where('fenzu',$fenzu_id)->column('id');
            $ids = implode(',',$ids);
            $result = Db::name("goods")
            ->field("id,title,photo,sell_price as price,sale")
            ->where($condition)
            ->whereOr('cat_id','IN','('.$ids.')')
            ->order('id','desc')->limit((($page - 1) * $size),$size)->select()->toArray();
        }
        // $result = Db::name("goods")
        //     ->field("id,title,photo,sell_price as price,sale")
        //     ->where($condition)
        //     ->order('id','desc')->limit((($page - 1) * $size),$size)->select()->toArray();

        $data = array_map(function ($rs){
            $rs["photo"] = Tool::thumb($rs["photo"],"medium",true);
            return $rs;
        },$result);

        return $this->returnAjax("ok",1, [
            "list"=>$data,
            "page"=>$page,
            "total"=>$total,
            "size"=>$size
        ]);
    }
    
    public function custom(){
        $page = new Pages();
        if(!$row=$page::where("id",Request::param("code","0","intval"))->where("type",Request::param("type","h5","strip_tags,trim"))->find()){
            return $this->returnAjax("请求出错，请稍后在试。",0);
        }

        try{
            $data = $page->getLayoutData($row["id"],true);
            return $this->returnAjax("ok",1,$data);
        }catch (\Exception $ex){}

        return $this->returnAjax("请求出错，请稍后在试。",0);
    }

    /**
     * 生成APP 三级联动
     * @return \think\response\Json
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     */
    private function city(){
        $data = [];
        $result = Db::name("area")->where(["pid"=>0])->select()->toArray();
        foreach($result as $key=>$value){
            $data[$key]['value'] = $value["id"];
            $data[$key]['label'] = $value['name'];
            $children = Db::name("area")->where(["pid"=>$value['id']])->select()->toArray();
            foreach($children as $k=>$v){
                $data[$key]["children"][$k]['value'] = $v['id'];
                $data[$key]["children"][$k]['label'] = $v['name'];
                $child = Db::name("area")->where(["pid"=>$v['id']])->select()->toArray();
                foreach($child as $_k=>$_v){
                    $data[$key]["children"][$k]['children'][$_k]['value'] = $_v['id'];
                    $data[$key]["children"][$k]['children'][$_k]['label'] = $_v['name'];
                }
            }
        }

        return json($data);
    }

    private function area(){
        $result = Db::name("area")->where(["pid"=>0])->select()->toArray();
        $province = $city = $area = [];
        foreach($result as $value){
            $province['1'][$value['id']+1] = $value["name"];
            $children = Db::name("area")->where(["pid"=>$value['id']])->select()->toArray();
            foreach($children as $k=>$v){
                $city[$value['id']+1][$v['id']+1] = $v['name'];
                $child = Db::name("area")->where(["pid"=>$v['id']])->select()->toArray();
                foreach($child as $_k=>$_v){
                    $area[$v['id']+1][$_v['id']+1] = $_v['name'];
                }
            }
        }

        $data = [];

        foreach($area as $key=>$value){
            foreach($value as $k=>$v){
                $data[$key][$k] = $v;
            }
        }

        foreach($city as $key=>$value){
            foreach($value as $k=>$v){
                $data[$key][$k] = $v;
            }
        }

        foreach($province as $key=>$value){
            foreach($value as $k=>$v){
                $data[$key][$k] = $v;
            }
        }

        return json_encode($data,JSON_NUMERIC_CHECK|JSON_UNESCAPED_UNICODE);
    }

    public function areas(){
        $data = Area::get_area();
        return $this->returnAjax("",1,$data); 
    }

}
