<?php


namespace app\home\controller;


use mall\basic\Order;
use mall\utils\CString;
use think\facade\Db;
use think\facade\Request;
use think\facade\View;

class Comments extends Common {

    public function index(){
        if(!Request::isAjax()){
            return $this->_404();
        }

        $id = Request::param("id/d");
        $type = Request::param("type","");

        $type = $type == 'goods' ? 'buy' : $type;
        $type = Order::getOrderType($type);

        $result = Db::name("users_comment")
            ->field("c.*,u.username,g.name as group_name,u.avatar,u.mobile")
            ->alias("c")
            ->join("order o","c.order_no=o.order_no","LEFT")
            ->join("users u","c.user_id=u.id","LEFT")
            ->join("users_group g","u.group_id=g.id","LEFT")
            ->where("o.type",$type)
            ->where("c.goods_id",$id)
            ->where("c.status",1)
            ->order('c.id','DESC')->paginate([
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

}