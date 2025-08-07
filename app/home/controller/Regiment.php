<?php


namespace app\home\controller;

use think\facade\Db;
use think\facade\Request;
use mall\utils\Tool;
use mall\utils\CString;
use think\facade\View;

class Regiment extends Common {

    public function index(){
        $sort = Request::param("sort","default","trim,strip_tags");
        $order = Request::param("order","desc","trim,strip_tags");
        if(!in_array($order, ["asc","desc"])){
            $order = 'desc';
        }

        switch($sort){
            case "default":
                $string = 'g.id DESC';
                break;
            case "price":
                $string = 'g.sell_price ' . $order;
                break;
            case "salt":
                $string = 'g.sale ' . $order;
                break;
            default :
                $string = 'g.id DESC';
        }

        $goods = Db::name("promotion_regiment")
            ->alias("p")->field("p.*,g.photo,g.id as goods_id,count(IF(c.status=1 and o.type=2,true,null)) as comment_count")
            ->join("goods g","p.goods_id=g.id","LEFT")
            ->join("users_comment c","g.id=c.goods_id","LEFT")
            ->join("order o","c.order_no=o.order_no","LEFT")
            ->where("p.status=0")
            ->group('g.id')
            ->order($string)
            ->paginate(44);

        $list = $goods->items();

        foreach ($list as $key=>$val){
            $list[$key]['photo'] = Tool::thumb($val["photo"],"medium");
            $list[$key]['url'] = createUrl("regiment/view",["id"=>$val['id']]);
        }

        $salt = Db::name("promotion_regiment")->alias('r')
            ->field("r.*,g.photo")
            ->join("goods g","r.goods_id=g.id","LEFT")
            ->where("r.status",0)->order('r.sum_count','DESC')->limit(10)->select()->toArray();

        foreach ($salt as $key=>$value){
            $salt[$key]['thumb'] = Tool::thumb($value["photo"],'medium');
            $salt[$key]['small_title'] = CString::msubstr($value["title"],30);
            $salt[$key]['url'] = url("regiment/view",["id"=>$value["id"]]);
        }

        return View::fetch("",[
            "sort"=>$sort,
            "order"=>($order == "asc" ? "desc" : "asc"),
            "data"=>$list,
            "salt"=>$salt,
            "page"=>$goods->render(),
            "web_name"=>"团购",
            "web_title"=>G("web_name"),
            "web_keywords"=>"",
            "web_description"=>""
        ]);
    }

    public function view(){
        $id = Request::instance()->param("id/d");
        if(($group = Db::name("promotion_regiment")->where(["id"=>$id,"status"=>0])->find()) == false){
            return $this->_404("您要查找的内容不存在！");
        }

        if(($goods = Db::name("goods")->where(["id"=>$group["goods_id"],"status"=>0])->find()) == false){
            return $this->_404("您要查找的内容不存在！");
        }

        $data = [];

        $data['goods'] = $goods;
        $group['now_time'] = time();

        $photo = Db::name("attachments")
            ->where(["pid"=>$goods["id"],"module"=>"goods","method"=>"photo"])
            ->order("sort ASC, id ASC")
            ->select()->toArray();

        $data["photo"] = [];
        foreach($photo as $key=>$val){
            $data["photo"][$key]["origina_image"] = Tool::thumb($val["path"]);
            $data["photo"][$key]["small_image"] = Tool::thumb($val["path"],"small");
            $data["photo"][$key]["medium_image"] = Tool::thumb($val["path"],"medium");
        }

        if(empty($data["photo"])){
            $data["photo"][0]["origina_image"] = Tool::thumb($goods["photo"]);
            $data["photo"][0]["small_image"] = Tool::thumb($goods["photo"],"small");
            $data["photo"][0]["medium_image"] = Tool::thumb($goods["photo"],"medium");
        }

        $data['model'] = Db::name("goods_model")
            ->alias("g")
            ->field("g.*,m.name as model_name,d.name as data_name")
            ->join("products_model m","g.model_id=m.id","LEFT")
            ->join("products_model_data d","g.attribute_id=d.id","LEFT")
            ->where("g.goods_id",$goods["id"])->select()->toArray();

        $promotionGroupItem = Db::name("promotion_regiment_item")
            ->where("pid",$id)->select()->toArray();

        $spec_key = [];
        $groupItems = [];
        foreach($promotionGroupItem as $v){
            $groupItems[$v["spec_key"]] = $v;
            $spec_key[] = $v["spec_key"];
        }

        $goods_item = Db::name("goods_item")
            ->where("spec_key",'in',$spec_key)
            ->where("goods_id",$goods['id'])->select()->toArray();

        $goods_attribute = [];
        $___attr = [];
        foreach($goods_item as $val){
            $spec = explode(",",$val["spec_key"]);
            foreach($spec as $v){
                $spec_Key = explode(":",$v);
                if(!in_array($spec_Key[0].'_'.$spec_Key[1],$___attr)){
                    $___attr[] = $spec_Key[0].'_'.$spec_Key[1];
                    $goods_attribute[] = Db::name("goods_attribute")->where([
                        "goods_id"=>$goods["id"],
                        "attr_id"=>$spec_Key[0],
                        "attr_data_id"=>$spec_Key[1],
                    ])->find();
                }
            }
        }

        $goods_attr = [];
        foreach ($goods_attribute as $key=>$val){
            if(!in_array($val["attr_id"],array_keys($goods_attr))){
                $goods_attr[$val["attr_id"]] = [
                    "id"=>$val["attr_id"],
                    "name"=>$val["name"],
                    "list"=>[]
                ];
            }

            $goods_attr[$val["attr_id"]]["list"][$val["attr_data_id"]] = [
                "id"=>$val["attr_data_id"],
                "pid"=>$val["attr_id"],
                "value"=>$val["value"]
            ];
        }

        $goods_attr = array_values($goods_attr);
        foreach($goods_attr as $key=>$val){
            $goods_attr[$key]['list'] = array_values($val["list"]);
        }

        $data["attribute"] = $goods_attr;

        $item = [];
        $store_nums = 0;
        foreach($goods_item as $key=>$val){
            $value = $groupItems[$val["spec_key"]];
            $store_nums += $val["store_nums"];
            $sku_id = str_replace([",",":"],["_","_"], $val["spec_key"]);
            $item[$sku_id]["key"] = $val["spec_key"];
            $item[$sku_id]["sell_price"] = $value["sell_price"];
            $item[$sku_id]["market_price"] = $value["market_price"];
            $item[$sku_id]["goods_weight"] = $val["goods_weight"];
            $item[$sku_id]["store_nums"] = $value["store_nums"];
            $item[$sku_id]["goods_no"] = $val["goods_number"];
            $item[$sku_id]["product_id"] = $val["id"];
        }
        $data['products'] = $item;

        $data["store_nums"] = $store_nums > 0 ? $store_nums : $goods['store_nums'];

        $goods['content'] = preg_replace( '/(<img.*?)(alt=.+?[\'|"])|(style=.+?[\'|"])|((width)=[\'"]+[0-9]+[\'"]+)|((height)=[\'"]+[0-9]+[\'"]+)/i', '$1' , $goods['content']);

        $matches = [];
        preg_match_all('/<img([ ]+)src="([^\"]+)"/i', $goods['content'], $matches);
        foreach($matches[2] as $val){
            $string = trim(Request::domain(),'/') . '/static/front/images/loading.gif' . '" data-original="'.Tool::thumb($val,null,true);
            $string .= '" class="lazy aligncenter';
            $goods['content'] = str_replace($val, $string, $goods['content']);
        }

        $data["goods"]["content"] = $goods['content'];

        $data["comment_count"] = $count = Db::name("users_comment")->alias("uc")
            ->join("order o","uc.order_no=o.order_no","LEFT")
            ->where("o.type",2)
            ->where("uc.goods_id",$goods["id"])
            ->where("uc.status",1)->count();


        $data["comment_point"] = $count = Db::name("users_comment")->alias("uc")
            ->join("order o","uc.order_no=o.order_no","LEFT")
            ->where("o.type",2)
            ->where("uc.goods_id",$goods["id"])
            ->where("uc.status",1)->avg("uc.point");

        $data["goods_salt"] = Db::name("goods")->where('id','<>',$goods["id"])->where("status",0)->order('sale','DESC')->limit(10)->select()->toArray();

        foreach ($data["goods_salt"] as $key=>$value){
            $data["goods_salt"][$key]['thumb'] = Tool::thumb($value["photo"],'medium');
            $data["goods_salt"][$key]['url'] = url("view",["id"=>$value["id"]]);
        }

        return View::fetch("view",[
            "data"=>$data,
            "group"=>$group,
            "web_name"=>$goods["title"],
            "web_title"=>G("web_name")
        ]);
    }

}