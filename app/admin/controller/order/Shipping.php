<?php

namespace app\admin\controller\order;

use app\admin\controller\Auth;
use mall\basic\Order;
use mall\response\Response;
use think\facade\Db;
use think\facade\Filesystem;
use think\facade\Request;
use think\facade\Session;
use think\facade\View;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Csv;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

class Shipping extends Auth {

    public function index(){
        if(Request::isAjax()){
            $count = Db::name("order_batch_shipping")->count();
            $data = Db::name("order_batch_shipping")->order('id','desc')->paginate(Request::get("limit"));
            $list = $data->items();

            if(empty($list)){
                return Response::returnArray("当前还没有数据哦！",1);
            }

            foreach($list as $key=>$value){
                $list[$key]["create_time"] = date("Y-m-d H:i:s",$value["create_time"]);
            }

            return Response::returnArray("ok",0,$list,$count);
        }

        return View::fetch("",[
            'download'=>Request::domain() . "/static/files/template.xlsx"
        ]);
    }

    public function upload(){
        $file = Request::file('file');
        try {
            if(!in_array($file->extension(),["csv","xls","xlsx"])){
                throw new \Exception("您所选择的文件不允许上传。",0);
            }

            $dir = "uploads";
            $uploadFile = Filesystem::putFile( 'file', $file);
            $filePath = $dir . '/' . $uploadFile;

            if('csv' == $file->extension()) {
                $reader = new \PhpOffice\PhpSpreadsheet\Reader\Csv();
            } else {
                $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
            }

            $spreadsheet = $reader->load($filePath);
            $sheetData = $spreadsheet->getActiveSheet()->ToArray();

            $array = [];
            $order_id = [];
            $success_total = 0;
            foreach($sheetData as $key=>$value){
                if($value[0] == "订单号" || $value[1] == "物流公司" || $value[2] == "物流单号"){
                    continue;
                }else if(empty($value[0]) || empty($value[1]) || empty($value[2])){
                    continue;
                }

                $order_id[] = $value[0];
                if($order = Db::name("order")->where("order_no",trim($value[0]))->find()){
                    try{
                        $orderGoods = Db::name("order_goods")->where("order_id",$order["id"])->select()->toArray();
                        $order_goods_id = [];
                        foreach($orderGoods as $goods){
                            $order_goods_id[] = $goods["id"];
                        }

                        $freight = Db::name("freight")->where("title",trim($value[1]))->find();
                        Request::withPost([
                            "distribution_code"=>trim($value[2]),
                            "freight_id"=>$freight["id"],
                            "name"=>$order["accept_name"]??"",
                            "zip"=>$order["zip"]??"",
                            "phone"=>$order["phone"]??"",
                            "province"=>$order["province"]??"",
                            "city"=>$order["city"]??"",
                            "area"=>$order["area"]??"",
                            "address"=>$order["address"]??"",
                            "mobile"=>$order["mobile"]??"",
                            "note"=>""
                        ]);

                        Db::startTrans();
                        Order::sendDistributionGoods($order["id"], $order_goods_id, Session::get("system_user_id"));
                        Db::commit();
                        $success_total++;
                    } catch (\Exception $ex) {
                        Db::rollback();
                        $array[$key] = $value;
                        $array[$key][] = $ex->getMessage();
                    }
                }else{
                    $array[$key] = $value;
                    $array[$key][] = "订单不存在";
                }
            }

            Db::name("order_batch_shipping")->insert([
                "order_sn"=>date("YmdHis") . mt_rand(100,1000),
                "order_ids"=>implode(",",$order_id),
                "order_total"=>count($order_id),
                "success_total"=>$success_total,
                "error_data"=>json_encode($array,JSON_UNESCAPED_UNICODE),
                "create_time"=>time()
            ]);

            file_exists($filePath) && unlink($filePath);
            return Response::returnArray("操作成功",0);
        } catch (\Exception $e) {
            return Response::returnArray($e->getMessage(),1);
        }

        return Response::returnArray("上传参数错误",1);
    }

    public function export(){
        $id = Request::param("id","0","intval");
        $row = Db::name("order_batch_shipping")->where("id",$id)->find();
        $r = Db::name("order")->select()->toArray();

        if(empty($row)){
            $this->error("您要访问的内容不存在");
        }

        $array = json_decode($row["error_data"],true);
        if(empty($array)){
            $this->error("您要访问的内容不存在");
        }

        $title = ["订单号","物流公司","物流号","错误原因"];
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        foreach ($title as $key => $value) {
            $sheet->setCellValueByColumnAndRow($key + 1, 1, $value);
        }

        $row = 2;
        foreach ($array as $item) {
            $column = 1;
            foreach ($item as $value) {
                $sheet->setCellValueByColumnAndRow($column, $row, ' ' . $value);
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
        foreach ($array as $item) {
            $dataCol = 'A';
            foreach ($item as $value) {
                $sheet->setCellValue($dataCol . $row, ' ' . $value);
                $dataCol++;
            }
            $row++;
        }

        // Redirect output to a client’s web browser (Xlsx)
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="错误记志.xlsx"');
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