<?php

namespace app\admin\controller\products;

use app\admin\controller\Auth;
use mall\response\Response;
use think\facade\Db;
use think\facade\Request;
use think\facade\View;

class Card extends Auth {

    public function index(){
        if(Request::isAjax()){
            $limit = Request::get("limit");

            $count = Db::name("goods_card")->count();
            $data = Db::name("goods_card")->order('id','desc')->paginate($limit);

            $list = array_map(function ($res){
                $res["create_time"] = date("Y-m-d H:i:s",$res["create_time"]);
                return $res;
            },$data->items());


            if(empty($list)){
                return Response::returnArray("当前还没有数据哦！",1);
            }

            return Response::returnArray("ok",0,$list,$count);
        }

        return View::fetch();
    }

    public function editor(){
        if(!Request::isAjax()){
            $id = (int)Request::param("id");
            $result = empty($id) ? [] : Db::name("goods_card")->where("id",$id)->find();
            if(!empty($result)){
                $card = Db::name("goods_card_template")->where('card_id',$id)->order("sort","ASC")->select()->toArray();
            }
            return View::fetch("",[
                "card"=>$card??[],
                "data"=>$result
            ]);
        }

        $data = Request::post();
        try{
            if(Db::name("goods_card")->where("id",$data["id"])->count()){
                Db::name("goods_card")->where("id",$data["id"])->update($data);
            }else{
                unset($data["id"]);
                $data["create_time"] = time();
                $data["id"] = Db::name("goods_card")->insert($data,true);
            }
        }catch (\Exception $ex) {
            return Response::returnArray("服务器繁忙，请稍后在试",0);
        }

        $card = $data['card'];
        $i=0; $in = [];
        foreach($card['id'] as $key=>$value){
            $arr = [
                "card_id"=>$data['id'],
                "name"=>!empty($card["name"][$key]) ? $card["name"][$key] : "",
                "content"=>!empty($card["content"][$key]) ? $card["content"][$key] : "",
                "sort"=>$i,
            ];

            if(Db::name("goods_card_template")->where("id",$value)->count()){
                Db::name("goods_card_template")->where("id",$value)->update($arr);
                $in[] = $value;
            }else{
                $arr["create_time"] = time();
                $arr["start_time"] = time();
                $arr["end_time"] = strtotime("+30");
                $in[] = Db::name("goods_card_template")->insert($arr,true);
            }

            $i++;
        }

        if(!empty($in)){
            Db::name("goods_card_template")->where("card_id",$data['id'])->where("id","not in",$in)->delete();
        }

        return Response::returnArray("操作成功！");
    }

    public function get_card(){
        $id = Request::param("id","0","intval");
        if(Request::isAjax()){
            $limit = Request::get("limit");

            $count = Db::name("goods_card_template")->count();
            $data = Db::name("goods_card_template")->order('id','desc')->paginate($limit);

            $list = array_map(function ($res){
                $res["create_time"] = date("Y-m-d H:i:s",$res["create_time"]);
                return $res;
            },$data->items());


            if(empty($list)){
                return Response::returnArray("当前还没有数据哦！",1);
            }

            return Response::returnArray("ok",0,$list,$count);
        }

        return View::fetch("",[
            "id"=>$id
        ]);
    }

    public function delete(){
        try {
            $id = (int)Request::get("id");
            $row = Db::name("goods_card")->where('id',$id)->find();
            if(empty($row)){
                throw new \Exception("您要查找的数据不存在！",0);
            }

            if(!Db::name("goods_card")->delete($id)){
                throw new \Exception("删除失败，请重试！",0);
            }

            Db::name("goods_card_template")->where(["pid"=>$id])->delete();
            return Response::returnArray("ok");
        } catch (\Exception $ex) {
            return Response::returnArray("操作失败，请稍候在试。",0);
        }
    }

    public function card_delete(){
        $id = Request::param("id","0","intval");
        $row = Db::name("goods_card_template")->where("id",$id)->find();
        if(empty($row)){
            return Response::returnArray("您要查找的内容不存在",0);
        }

        Db::name("goods_card_template")->where("id",$id)->delete();
        return Response::returnArray("操作成功",1);
    }

    public function export(){
        $id = Request::param("id","0","intval");
        $data = [];
        $title = ['名称', '内容','发放状态',"生成时间"];
        $r = Db::name("goods_card_template")->where("card_id",$id)->select()->toArray();
        foreach($r as $v){
            $status = "未使用";
            if($v['status'] == 2){
                $status = "己使用";
            }else if($v["status"] == 3){
                $status = "己过期";
            }
            $data[] = [
                "title1"=>$v['name'],
                "title2"=>$v['content'],
                "title3"=>$status,
                "title4"=>date("Y-m-d H:i:s",$v['create_time']),
            ];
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
        header('Content-Disposition: attachment;filename="card.xlsx"');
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