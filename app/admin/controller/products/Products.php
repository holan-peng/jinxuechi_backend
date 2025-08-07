<?php

namespace app\admin\controller\products;

use app\admin\controller\Auth;
use app\common\model\goods\GoodsExtends;
use app\common\model\goods\GoodsModel;
use mall\basic\Attachments;
use mall\response\Response;
use mall\utils\Data;
use think\facade\Db;
use think\facade\Env;
use think\facade\Request;
use think\facade\View;

class Products  extends Auth {

    public function index(){
        if(Request::isAjax()){
            $limit = Request::get("limit","1","intval");
            $key = Request::get("key/a","","trim,strip_tags");

            $condition = [];
            if(isset($key["cat_id"]) && $key["cat_id"] != '-1'){
                $condition["goods.cat_id"] = $key["cat_id"];
            }

            if(isset($key["status"]) && $key["status"] != '-1'){
                $condition["goods.status"] = $key["status"];
            }

            if(isset($key["brand_id"]) && $key["brand_id"] != '-1'){
                $condition["goods.brand_id"] = $key["brand_id"];
            }

            if(!empty($key["title"])){
                $condition[] = ["goods.title","like",'%'.$key["title"].'%'];
            }

            $condition[] = ["goods.goods_type","in","1,2,3"];
            $goods = new \app\common\model\goods\Goods();
            $list = $goods->getList($condition,$limit);

            if(empty($list['data'])){
                return Response::returnArray("当前还没有数据哦！",1);
            }

            return Response::returnArray("ok",0,$list['data'],$list['count']);
        }

        $cat = Db::name("category")->where(["status"=>0,"module"=>"goods"])->select()->toArray();
        return View::fetch("",[
            "cat"=>Data::analysisTree(Data::familyProcess($cat)),
            "brand"=>Db::name("products_brand")->where("status",0)->select()->toArray()
        ]);
    }

    public function editor(){
        if(!Request::isAjax()){
            $id = (int)Request::param("id");
            $rs = empty($id) ? [] : Db::name("goods")->where("id",$id)->find();

            $cat = Db::name("category")->where(["status"=>0,"module"=>"goods"])->select()->toArray();

            $goods_extends = Db::name("goods_extends")->where(['goods_id'=>$id])->select()->toArray();
            $goods_attribute = [];
            foreach($goods_extends as $val){
                $goods_attribute[] = $val["attribute"];
            }

            return View::fetch("",[
                "cat"=>Data::analysisTree(Data::familyProcess($cat)),
                "photo"=>Db::name("goods_image")->where([
                    'goods_id'=>$id
                ])->select()->toArray(),
                "brand"=>Db::name("products_brand")->where("status",0)->select()->toArray(),
                "distribution"=>Db::name("distribution")->where("status",0)->select()->toArray(),
                "model"=>Db::name("products_model")->select()->toArray(),
                "card"=>Db::name("goods_card")->select()->toArray(),
                "goods_extends"=>$goods_attribute,
                "data"=>$rs
            ]);
        }

        $data = Request::post();

        if(Db::name("distribution")->where(["id"=>$data["delivery_id"]])->count() <=0){
            return Response::returnArray("请设置运费模板",0);
        }

        $post = $data;
        $post['sell_price'] = $data['product_sell_price'];
        $post['market_price'] = $data['product_market_price'];
        $post['cost_price'] = $data['product_cost_price'];
        $post['goods_weight'] = $data['product_weight'];
        $post['store_nums'] = $data['product_store_nums'];
        if(empty($post['goods_number'])){
            $data['goods_number'] = $post['goods_number'] = \mall\basic\Goods::goods_number();
        }

        $goods = new \app\common\model\goods\Goods();
        try{
            if($goods->where("id",$data["id"])->count()){
                $goods->where("id",$data["id"])->save($post);
            }else{
                unset($data["id"],$post["id"]);
                $data["id"] = $goods->create($post)->id;
            }
        } catch (\Exception $ex) {
            return Response::returnArray("操作失败，请重试。",0);
        }

        $goodsExtendsModel = new GoodsExtends();
        $goodsExtendsModel::where(['goods_id' => $data['id']])->delete();
        $data['goods_extends'] = !empty($data['goods_extends']) ? $data['goods_extends'] : [];
        foreach ($data['goods_extends'] as $val) {
            $goodsExtendsModel->create([
                'attribute' => $val, 'goods_id' => $data['id']
            ]);
        }

        $attr = array();
        foreach ($_POST as $key => $val) {
            if (strpos($key, 'attr_id_') !== false) {
                $attr[ltrim($key, 'attr_id_')] = $val;
            }
        }

        $goodsModel = new GoodsModel();
        $goodsModel::where(['goods_id' => $data["id"]])->delete();
        $shop_goods_module = [];
        if ($data['model_id'] > 0 && !empty($attr)) {
            $sort = 0;
            foreach ($attr as $key => $val) {
                $shop_goods_module[] = [
                    'goods_id' => $data["id"],
                    'model_id' => $data['model_id'],
                    'attribute_id' => $key,
                    'attribute_value' => is_array($val) ? join(',', $val) : $val,
                    'sort' => $sort
                ];

                $sort++;
            }

            if(!empty($shop_goods_module)){
                $goodsModel->saveAll($shop_goods_module);
            }
        }

        $images = [];
        foreach($data["images"] as $value){
            $images[] = [
                "goods_id"      => $data["id"],
                "path"          => $value,
                "create_time"   => time()
            ];
        }

        Db::name("goods_image")->where("goods_id",$data["id"])->delete();
        if(!empty($images)){
            Db::name("goods_image")->insertAll($images);
        }

        return Response::returnArray("操作成功！");
    }

    public function delete(){
        if(!Request::isAjax()){
            return Response::returnArray("本页面不允许直接访问！",0);
        }

        $arr = Request::get("id","");
        try {
            $array = array_map("intval",explode(",",$arr));
            foreach($array as $id) {
                $row = Db::name("goods")->where('id', $id)->find();
                if (empty($row)) {
                    continue;
                }

                Db::name("goods")->delete($id);
                Db::name("goods_extends")->where(['goods_id' => $id])->delete();
                Db::name("goods_item")->where(['goods_id' => $id])->delete();
                Db::name("goods_model")->where(['goods_id' => $id])->delete();
                Attachments::clear(["pid" => $id, "module" => "goods", "method" => "photo"]);
                Attachments::clear(["pid" => $id, "module" => "goods", "method" => "image"]);

                if ($promotion_price = Db::name("promotion_price")->where("goods_id", $id)->find()) {
                    Db::name("promotion_price")->delete($promotion_price["id"]);
                    Db::name("promotion_price_item")->where(["pid" => $promotion_price['id']])->delete();
                }
            }
        } catch (\Exception $ex) {
            return Response::returnArray("操作失败，请稍候在试。",0);
        }

        return Response::returnArray("ok");
    }

    public function field(){
        if(!Request::isAjax()){
            return Response::returnArray("本页面不允许直接访问！",0);
        }

        $id = (int)Request::get("id");
        $name = strip_tags(trim(Request::get("name")));
        $value = (int)Request::get("value");

        try {
            Db::name("goods")->where("id",$id)->update([$name=>$value]);
        } catch (\Exception $ex) {
            return Response::returnArray("操作失败，请稍候在试！",0);
        }

        return Response::returnArray("ok");
    }

    public function export(){
        $data = [];
        $title = [];

        $prefix = Env::get("DATABASE_PREFIX");
        $fields = Db::query("show COLUMNS FROM {$prefix}goods");
        foreach($fields as $item){
            $title[] = $item["Field"];
        }

        $r = Db::name("goods")->select()->toArray();
        foreach($r as $key=>$item){
            $arr = [];
            foreach ($item as $k=>$v){
                $arr[$k] = ' ' . $v;
            }
            $data[] = $arr;
        }

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        foreach ($title as $key => $value) {
            $sheet->setCellValueByColumnAndRow($key + 1, 1, $value);
        }

        $row = 2;
        foreach ($data as $item) {
            $column = 1;
            foreach ($item as $value) {
                $sheet->setCellValueByColumnAndRow($column, $row, $value);
                $column++;
            }
            $row++;
        }

        $titCol = 'A';
        foreach ($title as $key => $value) {
            $sheet->setCellValue($titCol . '1', $value);
            $titCol++;
        }
        $row = 2;
        foreach ($data as $item) {
            $dataCol = 'A';
            foreach ($item as $value) {
                $sheet->setCellValue($dataCol . $row, $value);
                $dataCol++;
            }
            $row++;
        }

        // Redirect output to a client’s web browser (Xlsx)
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="goods.xlsx"');
        header('Cache-Control: max-age=0');
        // If you're serving to IE 9, then the following may be needed
        header('Cache-Control: max-age=1');

        // If you're serving to IE over SSL, then the following may be needed
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
        header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
        header('Pragma: public'); // HTTP/1.0

        $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
        $writer->save('php://output');
        exit;
    }

}