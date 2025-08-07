<?php


namespace app\home\controller;

use mall\basic\Order;
use mall\basic\Sms;
use mall\library\payment\alipay\Alipay;
use think\facade\Db;
use think\facade\View;

class Payment extends Common {

    public function index(){
        if(Alipay::instance()->verifyNotify($_GET)){
                $data = $_GET;
                $prefix = substr($data["out_trade_no"],0,1);
                if($prefix == "P"){
                    if(($rs = Db::name("users_rechange")->where("order_no",$data["out_trade_no"])->find()) != false){
                        Db::startTrans();
                        try{
                            if($rs["status"] == 1){
                                return View::fetch("payment/rechange",[
                                    "order"=>$rs,
                                    "web_name"=>"支付订单",
                                    "web_title"=>G("web_name"),
                                    "web_keywords"=>"",
                                    "web_description"=>""
                                ]);
                            }

                            Db::name("users_rechange")->where("order_no",$data["out_trade_no"])->update([
                                "status"=>1,
                                "transaction_id"=>$data["trade_no"],
                                "pay_time"=>time()
                            ]);

                            Db::name("users")
                                ->where("id",$rs["user_id"])
                                ->inc("amount",$rs["order_amount"])
                                ->update();

                            Db::name("users_log")->insert([
                                "order_no"=>$data["out_trade_no"],
                                "user_id"=>$rs["user_id"],
                                "action"=>0,
                                "operation"=>0,
                                "amount"=>$rs["order_amount"],
                                "description"=>"充值成功，订单号：" . $data["out_trade_no"],
                                "create_time"=>time()
                            ]);

                            Db::commit();
                            $rs["status"] = 1;
                            return View::fetch("payment/rechange",[
                                "order"=>$rs,
                                "web_name"=>"支付订单",
                                "web_title"=>G("web_name"),
                                "web_keywords"=>"",
                                "web_description"=>""
                            ]);
                        }catch (\Exception $ex){
                            Db::rollback();
                            return $this->_404($ex->getMessage());
                        }
                    }
                }else{
                    try{
                        $order = Db::name("order")->where("order_no",$data["out_trade_no"])->find();
                        if(!empty($order)){
                            if($order["pay_status"] == 1){
                                return View::fetch("payment/order",[
                                    "order"=>$order,
                                    "web_name"=>"支付订单",
                                    "web_title"=>G("web_name"),
                                    "web_keywords"=>"",
                                    "web_description"=>""
                                ]);
                            }

                            Order::payment($data["out_trade_no"],0,"",$data["trade_no"]);
                            Db::name("order_log")->insert([
                                'order_id' => $order["id"],
                                'username' => "system",
                                'action' => '付款',
                                'result' => '成功',
                                'note' => '订单【' . $order["order_no"] . '】付款' . $order["order_amount"] . '元',
                                'create_time' => time()
                            ]);

                            Sms::send(
                                ["mobile"=>$order["mobile"],"order_no"=>$order["order_no"]],
                                "payment_success"
                            );

                            return View::fetch("payment/order",[
                                "order"=>$order,
                                "web_name"=>"支付订单",
                                "web_title"=>G("web_name"),
                                "web_keywords"=>"",
                                "web_description"=>""
                            ]);
                        }
                    }catch (\Exception $e){
                        return $this->_404($e->getMessage());
                    }
                }

        }else{
            return $this->_404("非法操作");
        }
    }

}