<?php


namespace app\home\controller;

use think\facade\Db;
use think\facade\Request;
use mall\utils\Tool;
use think\facade\Session;
use think\facade\View;
use mall\utils\CString;

class Goods extends Common {

    public function view(){
        $id = Request::param("id/d");
        $search = Request::param("search/s");
        if(($goods = Db::name("goods")->where(["id"=>$id,"status"=>0])->find()) == false){
            return $this->_404("您要查找的内容不存在！");
        }

        if(!empty($search)){
            $search = base64_decode($search);
            Db::name("statistics_search_goods")->insert([
                "goods_id"=>$id,
                "name"=>$search,"referer"=>0,
                "create_time"=>time()
            ]);
        }

        $data = [];
        $data['goods'] = $goods;

        $photo = Db::name("attachments")
            ->where(["pid"=>$id,"module"=>"goods","method"=>"photo"])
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
            ->where("g.goods_id",$id)->select()->toArray();

        // 商品规格
        $attr = Db::name("goods_attribute")->where("goods_id",$id)->select()->toArray();

        $goods_attr = [];
        foreach ($attr as $key=>$val){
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
                "value"=>$val["value"],
                "selected"=>false,
                "disable"=>false
            ];
        }

        $goods_attr = array_values($goods_attr);
        foreach($goods_attr as $key=>$val){
            $goods_attr[$key]['list'] = array_values($val["list"]);

        }
        $data["attribute"] = $goods_attr;


        $item = Db::name("goods_item")->where("goods_id",$id)->select()->toArray();
        $goods_item = [];
        $store_nums = 0;
        foreach($item as $key=>$val){
            $store_nums += $val["store_nums"];
            $sku_id = str_replace([",",":"],["_","_"], $val["spec_key"]);
            $goods_item[$sku_id]["key"] = $val["spec_key"];
            $goods_item[$sku_id]["sell_price"] = $val["sell_price"];
            $goods_item[$sku_id]["market_price"] = $goods["market_price"];
            $goods_item[$sku_id]["goods_weight"] = $val["goods_weight"];
            $goods_item[$sku_id]["store_nums"] = $val["store_nums"];
            $goods_item[$sku_id]["goods_no"] = $val["goods_number"];
            $goods_item[$sku_id]["product_id"] = $val["id"];
        }
        $data['products'] = $goods_item;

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

        $data["favorite_count"] = Db::name("users_favorite")->where(["goods_id"=>$id])->count();
        $data["favorite_flag"] = false;
        if(Session::has("user_id")){
            $data["favorite_flag"] = $data["favorite_count"] > 0;
        }

        $data["comment_count"] = $count = Db::name("users_comment")->alias("uc")
            ->join("order o","uc.order_no=o.order_no","LEFT")
            ->where("o.type",0)
            ->where("uc.goods_id",$goods["id"])
            ->where("uc.status",1)->count();


        $data["comment_point"] = $count = Db::name("users_comment")->alias("uc")
            ->join("order o","uc.order_no=o.order_no","LEFT")
            ->where("o.type",0)
            ->where("uc.goods_id",$goods["id"])
            ->where("uc.status",1)->avg("uc.point");

        $data["goods_salt"] = Db::name("goods")->where('id','<>',$id)->where("status",0)->order('sale','DESC')->limit(10)->select()->toArray();

        foreach ($data["goods_salt"] as $key=>$value){
            $data["goods_salt"][$key]['thumb'] = Tool::thumb($value["photo"],'medium');
            $data["goods_salt"][$key]['url'] = createUrl("view",["id"=>$value["id"]]);
        }

        $nav = [];
        $nav[] = $row = Db::name("category")->where("id",$goods["cat_id"])->find();
        while($row = Db::name("category")->where("id",$row["pid"])->find()){
            $nav[] = $row;
        }

        $nav = array_reverse($nav);
        foreach($nav as $k=>$v){
            $nav[$k]['url'] = createUrl("category/index",['id'=>$v["id"]]);
            $nav[$k]['last'] = count($nav) == $k+1 ? true : false;
        }


        return View::fetch("view",[
            "nav"=>$nav,
            "data"=>$data,
            "web_name"=>$goods["title"],
            "web_title"=>G("web_name")
        ]);
    }

    public function comments(){
        if(!Request::isAjax()){
            return $this->_404();
        }

        $id = Request::param("id/d");

        $result = Db::name("users_comment")
            ->field("c.*,u.username,g.name as group_name,u.avatar,u.mobile")
            ->alias("c")
            ->join("users u","c.user_id=u.id","LEFT")
            ->join("users_group g","u.group_id=g.id")
            ->where("goods_id",$id)->order('c.id','DESC')->paginate([
                'query'     => ["id"=>$id],
                'list_rows' => 15
            ]);

        $data = $result->items();
        $list = [];
        foreach($data as $k=>$v){
            if(!empty($v["username"])){
                $username = CString::msubstr($v["username"],2,false) . "***";
            }else{
                $username = preg_replace('/(1[3-9]{1}[0-9])[0-9]{4}([0-9]{4})/i','$1****$2',$v['mobile']);
            }
            $list[$k] = [
                "contents"=>$v["contents"],
                "comment_time"=>$v["comment_time"],
                "reply_content"=>$v["reply_content"],
                "reply_time"=>$v["reply_time"],
                // "username"=>$v["username"],
                "username"=>$username,
                "group_name"=>$v["group_name"],
                "avatar"=>\mall\basic\Users::avatar($v["avatar"]),
            ];
        }

        $html = View::fetch("goods/comments",[
            "data"=>$list,
            "page"=>$result->render(),
            "empty"=>"该商品暂无评论"
        ]);

        return $this->returnAjax("ok",1,$html);
    }

    public function favorite(){
        if(!Request::isAjax()){
            return $this->_404();
        }

        if(!Session::has("user_id")){
            return $this->returnAjax("您还没有登录，请先登录。",0);
        }

        $id = Request::param("id/d");

        $condition = ["user_id"=>Session::get("user_id"),"goods_id"=>$id];
        if(Db::name("users_favorite")->where($condition)->count()){
            Db::name("users_favorite")->where($condition)->delete();

            return $this->returnAjax("取消关注成功",1,"收藏商品（".Db::name("users_favorite")->where($condition)->count()."）");
        }else{
            Db::name("users_favorite")->insert([
                "user_id"=>Session::get("user_id"),"goods_id"=>$id,
                "create_time"=>time()
            ]);

            return $this->returnAjax("关注此商品成功成功",1,"己收藏（".Db::name("users_favorite")->where($condition)->count()."）");
        }

        return $this->returnAjax("操作操作失败，请稍后在试。",0);
    }

    public function report(){
        if(!Request::isAjax()){
            return $this->_404();
        }

        if(!Session::has("user_id")){
            return $this->returnAjax("您还没有登录，请先登录。",0);
        }

        $id = Request::param("id/d");
        $message = Request::param("message","","trim,strip_tags");

        $condition = ["user_id"=>Session::get("user_id"),"goods_id"=>$id];
        if(Db::name("users_report")->where($condition)->count()){
            return $this->returnAjax("该商品您己举报，请勿重复操作。",0);
        }

        try {
            Db::name("users_report")->insert([
                "user_id"=>Session::get("user_id"),
                "goods_id"=>$id,
                "content"=>$message,
                "status"=>0,
                "create_time"=>time()
            ]);
        }catch(\Exception $ex){
            return $this->returnAjax("操作操作失败，请稍后在试。",0);
        }

        return $this->returnAjax("操作成功，请等待管理员处理。");
    }

}