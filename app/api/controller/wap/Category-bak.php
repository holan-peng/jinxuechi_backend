<?php

namespace app\api\controller\wap;

use mall\utils\Data;
use mall\utils\Tool;
use think\facade\Cache;
use think\facade\Db;
use think\facade\Request;


class Category extends Base {

    public function index(){
        // $spread_id  = Request::get('spread_id',0,'intval');
        $user_id  = Request::get('user_id',0,'intval');
        $array = Cache::get("api_category");
        $array = [];
        if(empty($array)){

            // $category = Data::familyProcess(Db::name("category")
            //     ->where('module','goods')
            //     ->where('is_menu',0)
            //     ->select()->toArray());

            /**
             * 实现分组可见
             * 分组用户可以看见分组的类目
             */
            if($user_id > 0){
                $fenzu_id = Db::name('users')->where('id',$user_id)->value('fenzu_id');
            }else{
                $fenzu_id = 0;
            }
            
            if(!$fenzu_id){
                $brand_id = Db::name('users')->where('id',$user_id)->value('branch_id');
                if($brand_id >0){
                    $category = Data::familyProcess(Db::name("category")
                    ->where('module','goods')
                    ->where('is_menu',0)
                    ->select()->toArray());
                }else{
                    $category = Data::familyProcess(Db::name("category")
                    ->where('module','goods')
                    ->where('is_menu',0)
                    ->where('fenzu',0)
                    ->select()->toArray());
                }
                // $category = Data::familyProcess(Db::name("category")
                // ->where('module','goods')
                // ->where('is_menu',0)
                // ->where('fenzu',0)
                // ->select()->toArray());
            }else{
                $category = Data::familyProcess(Db::name("category")
                ->where('module','goods')
                ->where('is_menu',0)
                ->whereOr('fenzu',$fenzu_id)
                ->select()->toArray());
                // $category = Data::familyProcess(Db::name("category")
                // ->where('module','goods')
                // ->where('is_menu',0)
                // ->whereOr('fenzu',0)
                // ->select()->toArray());
                // $category2 = Data::familyProcess(Db::name("category")
                // ->where('module','goods')
                // ->where('fenzu',$fenzu_id)
                // ->select()->toArray());
                // $category = array_merge($category,$category2);
            }

            $data = [];
            foreach($category as $key=>$value){
                $data[$value['id']]["title"] = $value["title"];
                foreach($value["children"] as $val){
                    $data[$value['id']]["children"][] = [
                        "id"=>$val["id"],
                        "name"=>$val["title"],
                        "thumb_img"=>Tool::thumb($val["photo"],"medium",true)
                    ];

                    foreach($val["children"] as $v){
                        $data[$value['id']]["children"][] = [
                            "id"=>$v["id"],
                            "name"=>$v["title"],
                            "thumb_img"=>Tool::thumb($v["photo"],"medium",true)
                        ];
                    }
                }
            }

            $i = 0;
            $array = [];
            foreach($data as $value){
                $array[$i] = $value;
                $i++;
            }

            Cache::set("api_category",$array,strtotime("+1 day"));
        }
        
        //为了实现金雪驰全员营销实现的方法，
        //如果有上级分销，判断分销人是不是公司的人
        //如果是公司的人就增加显示指定的栏目
        /*
        if($user_id){
            $a = Db::name('users')->where('id',$user_id)->value('branch_id');
            $b = Db::name('users')->where('id',$user_id)->value('spread_id');
            $c = 0;
            if($b !=0){
                $c = Db::name('users')->where('id',$b)->value('branch_id');
            }
            if($a || $c){
                $attach = [];
                $attach['title'] = Db::name('category')->where('id',121)->value('title');
                $attach['children'] = Db::name('category')->where('pid',121)
                        ->field('id,title as name,photo as thumb_img')->select()->toArray();
                array_push($array,$attach);
            }
        }*/

        return $this->returnAjax("ok",1,$array);
    }
}