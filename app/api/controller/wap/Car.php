<?php
namespace app\api\controller\wap;


use mall\response\Response;
use mall\utils\Tool;
use mall\utils\Check;
use think\facade\Db;
use think\facade\Request;
use think\facade\Session;


class Car extends Base {
    public function allModels(){
        $level = Request::get("level",1,"intval");
        $param = Request::get("param","");
        if($level == 1){
           $list = Db::table("cars_brand")->distinct(true)->field("letter")->select()->toArray();
            $data = [];
            foreach ($list as $key => $value) {
                $data[$key]["letter"] = $value["letter"];
                $data[$key]["data"] = Db::table("cars_brand")->where("letter",$value["letter"])->column("brand_name");
            }
            return $this->returnAjax("success",1,$data);
        }elseif($level == 2){
             // $data = Db::table("hema_car_set")->where("set_type_name",$param)->field("car_set_name as name,auto_home_carset_id as carset_id")->select()->toArray();
            // return $this->returnAjax("success",1,$data);
            //通过品牌名找到子品牌id
            $brand_id = Db::table("cars_brand")->where("brand_name",$param)->value("id");
            $data = Db::table("cars_set")->field("id,set_name as name,sub_brand_id")
                    ->where("sub_brand_id","IN",function($query)use($brand_id){
                        $query->table("cars_subbrand")->where("pid",$brand_id)->field("id");
                    })->select()->toArray();
            foreach($data as $k=>$v){
                $sub_brand_name = Db::table("cars_subbrand")->where("id",$v["sub_brand_id"])->value("brand_name");
               $data[$k]["name"] = $v["name"]."---".$sub_brand_name;
            }
            return $this->returnAjax("success",1,$data);
        }else{
            // $data = Db::table("hema_car_model")->where("car_set_id",$param)->field("car_model_name as name,type_name,id as carset_id")->select()->toArray();
            // foreach ($data as $key => $value) {
            //     $data["name"] = $value["name"]."--".$value["type_name"];
            // }
              $data = Db::table("cars_model")->where("set_id",$param)->field("id,model_name as name")->select()->toArray();
            return $this->returnAjax("success",1,$data);
        }
    }

    public function add(){
        $data["car_brand"] = Request::post("car_brand");
        $data["car_model"] = Request::post("car_model");
        $data["car_set"] = Request::post("car_set");
        $data["user_id"] = intval(Request::post("user_id"));
        try {
            Db::name("users_cars")->save($data);
            return $this->returnAjax("操作成功",1);
        } catch (\Exception $e) {
            return $this->returnAjax($e->getMessage(),1);
        }
        
    }

    public function myCars(){
        $user_id = Request::get("user_id",0,"intval");
        if($user_id == 0){
            return $this->returnAjax("参数错误",0);
        }
        $list = Db::name("users_cars")->where("user_id",$user_id)->order("as_default","desc")->select()->toArray();
        if(count($list)<1){
            return $this->returnAjax("请先添加车型",2);
        }
        $data = [];
        $pic_route = Request::domain()."/static/images/chebiao/";
        if(count($list)>=1){
            foreach ($list as $k => $v) {
                $data[$k]["car_brand"] = $v["car_brand"];
                $data[$k]["as_default"] = $v["as_default"];
                $data[$k]["car_brand"] = $v["car_brand"];
                $data[$k]["car_set"] = Db::table("cars_set")->where("id",$v["car_set"])->value("set_name");
                $model_info = Db::table("cars_model")->where("id",$v["car_model"])->find();
                // $data[$k]["car_model"] = Db::table("cars_model")->where("id",$v["car_model"])->value("model_name");
                $data[$k]["car_model"] = $model_info["model_name"];
                $data[$k]["car_model"] = Tool::carModelShortName($data[$k]["car_model"]);
                $data[$k]["level"] = $model_info["level"];
                $data[$k]["energy_type"] = $model_info["energy_type"];
                $data[$k]["sssj"] = $model_info["sssj"];
                $data[$k]["id"] = $v["id"];
                $sub_brand_id = Db::table("cars_set")->where("id",$v["car_set"])->value("sub_brand_id");
                $brand_id = Db::table("cars_subbrand")->where("id",$sub_brand_id)->value("pid");
                $chebiao = Db::table("cars_brand")->where("id",$brand_id)->value("pic_name");
                $data[$k]["chebiao"] = $pic_route.$chebiao;
                $data[$k]["xslc"] = $v["xslc"];
            }
        }
        return $this->returnAjax("success",1,$data);
    }
    
    /**
     * 获取当前用户的默认车辆
     * @param int $user_id
     * return json
     */
    public function myDefault(){
        $user_id = Request::get("user_id",0,"intval");
        if(!$user_id){
            return $this->returnAjax("参数错误",0);
        }
        $default_car = Db::name("users_cars")->where(["as_default"=>1,"user_id"=>$user_id])->findOrEmpty();
        if(empty($default_car)){
             $first_car = Db::name("users_cars")->where("user_id",$user_id)->findOrEmpty();
            if(empty($first_car)){
                return $this->returnAjax("暂无车辆",0);
            }
            $data = $this->thisCarInfo($first_car);
            return $this->returnAjax("success",1,$data);
        }
        $data = $this->thisCarInfo($default_car);
        return $this->returnAjax("success",1,$data);
    }

    public function thisCarInfo($car){
        $domain = Request::domain()."/static/images/chebiao/";
        $data["car_brand"] = $car["car_brand"];
        $set_info = Db::table("cars_set")->where("id",$car["car_set"])->field("set_name,sub_brand_id")->find();
        $data["car_set"] = $set_info["set_name"];
        $data["car_model"] = Db::table("cars_model")->where("id",$car["car_model"])->value("model_name");
        $data["car_model"] = Tool::carModelShortName($data["car_model"]);
        $sub_brand_id = $set_info["sub_brand_id"];
        $brand_id = Db::table("cars_subbrand")->where("id",$sub_brand_id)->value("pid");
        $pic_name = Db::table("cars_brand")->where("id",$brand_id)->value("pic_name");
        $data["chebiao"] = $domain.$pic_name;
        return $data;
    }
    
    /**
     * 更新用户车型的行驶里程
     * @param int $id
     * @param int $xslc
     */
    public function updateXslc(){
        $id = Request::post("id",0,"intval");
        $xslc = Request::post("xslc",0,"intval");
        if($id == 0 ||$xslc == 0){
            return $this->returnAjax("参数错误",0);
        }
        Db::name("users_cars")->where('id',$id)->update(["xslc"=>$xslc]);
        return $this->returnAjax("操作成功",1);
    }
    
    /**
     * 根据id删除用户车型
     * @param int $id
     */
    public function delMyCar(){
        $id = Request::post("id",0,"intval");
        if(!$id){
            return $this->returnAjax("参数错误",0);
        }
        Db::name("users_cars")->where("id",$id)->delete();
        return $this->returnAjax("操作成功",1);
    }
    
    /**
     * 根据id把用户某车型设为默认
     * @param int $id
     */
    public function makeDefault(){
        $id = Request::get("id",0,"intval");
        if(!$id){
            return $this->returnAjax("参数错误",0);
        }
        Db::name("users_cars")->where("id",$id)->update(["as_default"=>1]);
        Db::name("users_cars")->where("id","<>",$id)->update(["as_default"=>0]);
        return $this->returnAjax("操作成功",1);
    }
    
    
    /**
     * 根据用户ID推荐油品
     * @param int $user_id
     * return array
     */
    public function recommendOil(){
        $user_id = Request::get("user_id",0,"intval");
        if(!$user_id){
            return $this->returnAjax("参数错误",0);
        }
        $default_car = Db::name("users_cars")->where("user_id",$user_id)->where("as_default",1)->find();
        if(is_null($default_car)){
            $default_car = Db::name("users_cars")->where("user_id",$user_id)->find();
        }
        if(is_null($default_car)){
            $data = [];
            return $this->returnAjax("没有匹配的产品",1,$data);
        }
        //开始匹配油
        $model_info = Db::table("cars_model")->where("id",$default_car["car_model"])->find();
        if($model_info["energy_type"] == "纯电动"){
            $data = [];
            return $this->returnAjax("没有匹配的产品",1,$data);
        }
        //从国标匹配
        $guobiao = Tool::transGuoBiao($model_info["standard"]);
        $zyfs = $model_info["jqxs"];
        if($guobiao != ""){
            /*
            $where[] = ["a.attribute_value","like",$guobiao."%"];
            $where[] = ["b.store_nums",">=",1];
            $where[] = ["b.status","=",0];
            // $where[] = ["a.attribute_value","=",$guobiao];
            $data = Db::table("goods_link_model")
            ->alias("a")
            ->field("a.goods_id,a.goods_title,b.id,b.title,b.photo,b.store_nums,b.sell_price as price,b.market_price")
            ->join("mall_goods b","a.goods_id = b.id","LEFT")
            ->where($where)
            ->order("a.goods_id","DESC")
            ->limit(4)
            ->select()->toArray();
            */
            // $sql1 = "select goods_id,attribute_value from goods_link_model where attribute_id = 19";
            $sql1 = Db::table("goods_link_model")->where("attribute_id",19)->field("goods_id,attribute_value")->buildSql();
            // $sql2 = "select goods_id,attribute_value from goods_link_model where attribute_id = 20";
            $sql2 = Db::table("goods_link_model")->where("attribute_id",20)->field("goods_id,attribute_value")->buildSql();
            $where[] = ["a.store_nums",">=",1];
            $where[] = ["a.status","=",0];
            $where[] = ["b.attribute_value","like",$guobiao."%"];
            if($zyfs == "自然吸气"){
                $where[] = ["c.attribute_value","like",$zyfs."%"];
            }else{
                $where[] = ["c.attribute_value","like","%".$zyfs];
            }
            $data = Db::name("goods")
                    ->alias("a")
                    ->field("a.id,a.title,a.photo,a.sell_price as price,a.market_price,a.cost_price,a.goods_weight,a.store_nums")
                    ->join("$sql1 b","a.id = b.goods_id","LEFT")
                    ->join("$sql2 c","a.id = c.goods_id","LEFT")
                    ->where($where)
                    ->order("a.id","DESC")
                    ->limit(4)
                    ->select()->toArray();
            
            //给图片添加网址
            $website = Request::domain();
            foreach ($data as $key => $value) {
                $data[$key]["photo"] = $website.$value["photo"];
                $data[$key]["goods_nums"] = 1;
                $data[$key]["nums"] = $value["store_nums"];
            }
        }else{
            //
            $data = [];
        }
        
        return $this->returnAjax("操作成功",1,$data);
    }
} 





?>