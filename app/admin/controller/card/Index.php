<?php


namespace app\admin\controller\card;

use app\admin\controller\Auth;
use mall\response\Response;
use mall\utils\Tool;
use think\facade\Request;
use think\facade\View;
use think\facade\Db;

class Index extends Auth {

    public function index(){
        if(Request::isAjax()){
            $limit = Request::get("limit");
            
            $count = Db::name("card")->count();
            $data = Db::name("card")->order('id','desc')->paginate($limit);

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
            $id = Request::param("id","0","intval");
            $row = Db::name("card")->where("id",$id)->find();

            return View::fetch("editor",[
                "data"=>$row ?: []
            ]);
        }

        $data = Request::param();
        if(empty($data["goods_id"])){
            return Response::returnArray("请选择商品",0);
        }

        try{
            if(!empty($data["id"])){
                Db::name("card")->where("id",$data["id"])->update($data);
            }else{
                $data["create_time"] = time();
                Db::name("card")->insert($data);
            }
        }catch(\Exception $ex){
            return Response::returnArray($ex->getMessage(),0);
        }

        return Response::returnArray("操作成功");
    }

    public function create(){
        $id = Request::param("id","0","intval");
        $num = Request::param("num","0","intval");

        if($num <= 0){
            return Response::returnArray("请输入要生成的数量",0);
        }

        $row = Db::name("card")->where("id",$id)->find();
        if(empty($row)){
            return Response::returnArray("您要查找的内容不存在",0);
        }

        $r = Db::name("card_template")->where("tempate_id",$id)->order("id","DESC")->find();
        $array = [];
        $j = $r['id'];
        for($i=1;$i<=$num;$i++) {
            $j++;
            $sn=sprintf("%s",uniqid());
            $seek=mt_rand(0,9999).mt_rand(0,9999).mt_rand(0,9999);
            $start=mt_rand(0,20);
            $str=strtoupper(substr(md5($seek),$start,12));
            $str=str_replace("O",chr(mt_rand(65,78)),$str);
            $str=str_replace("0",chr(mt_rand(65,78)),$str);
            $array[] = [
                'tempate_id'=>$row["id"],
                'code'=>$j.$sn,
                'pwd'=>$str,
                'status'=>1,
                'start_time'=>intval($row['start_time']),
                'end_time'=>intval($row['end_time']),
                'create_time'=>time()
            ];
        }

        try {
            Db::name("card_template")->insertAll($array);
        }catch (\Exception $ex){
            return Response::returnArray($ex->getMessage(),0);
        }

        return Response::returnArray("操作成功",1);
    }

    public function get_card(){
        $id = Request::param("id","0","intval");
        if(Request::isAjax()){
            $limit = Request::get("limit");

            $count = Db::name("card_template")->count();
            $data = Db::name("card_template")->order('id','desc')->paginate($limit);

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

    public function card_delete(){
        $id = Request::param("id","0","intval");
        $row = Db::name("card_template")->where("id",$id)->find();
        if(empty($row)){
            return Response::returnArray("您要查找的内容不存在",0);
        }

        Db::name("card_template")->where("id",$id)->delete();
        return Response::returnArray("操作成功",1);
    }

    public function delete(){
        $id = Request::param("id","0","intval");
        $row = Db::name("card")->where("id",$id)->find();
        if(empty($row)){
            return Response::returnArray("您要查找的内容不存在",0);
        }

        if(Db::name("card")->where("id",$id)->delete()){
            Db::name("card_template")->where("tempate_id",$id)->delete();
        }

        return Response::returnArray("操作成功",1);
    }

    public function field(){
        if(!Request::isAjax()){
            return Response::returnArray("本页面不允许直接访问！",0);
        }

        $id = (int)Request::get("id");
        $name = strip_tags(trim(Request::get("name")));
        $value = (int)Request::get("value");

        $row = Db::name("card")->where('id',$id)->find();
        if(empty($row)){
            throw new \Exception("您要查找的数据不存在！",0);
        }

        try {
            Db::name("card")->where("id",$id)->update([$name=>$value]);
        } catch (\Exception $ex) {
            return Response::returnArray("操作失败，请稍候在试！",0);
        }

        return Response::returnArray("ok");
    }

    public function export(){
        $id = Request::param("id","0","intval");
        $data = [];
        $title = ['卡号', '卡密','发放状态',"生成时间"];
        $r = Db::name("card_template")->where("tempate_id",$id)->select()->toArray();
        foreach($r as $v){
            $status = "未使用";
            if($v['status'] == 2){
                $status = "己使用";
            }else if($v["status"] == 3){
                $status = "己过期";
            }
            $data[] = [
                "title1"=>$v['code'],
                "title2"=>$v['pwd'],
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