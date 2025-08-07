<?php

namespace mall\basic;

use mall\utils\BC;
use think\facade\Config;
use mall\library\payment\alipay\Alipay;
use mall\library\payment\alipay\AlipayException;
use mall\library\wechat\chat\WeChat;
use mall\library\wechat\mini\WeMini;
use mall\utils\CString;
use think\facade\Db;
use think\facade\Request;
use mall\library\wechat\mini\payment\Order as MiniOrder;
use mall\library\microapp\MicroApp;

class Payment {

    public static function handle($order_id){
        if(($order = Db::name("order")->where("id",$order_id)->find()) == false){
            throw new \Exception("您要支付的订单不存在！",0);
        }

        if(($payment = Db::name("payment")->where("id",$order["pay_type"])->find()) == false){
            throw new \Exception("您选择的支付方式不存在！",0);
        }

        if($order["pay_status"] == 1){
            return [
                "pay"=>99,
                "order_id"=>$order["id"],
                "msg"=>"您的订单己支付，请勿重复支付。"
            ];
        }

        try{
            // 检查是否为积分订单
            if($order["type"] == 1){
                Db::name("users")->where("id",Users::get("id"))->update([
                    "point"=>Db::raw("point-".$order["real_point"])
                ]);

                Db::name("users_log")->insert([
                    "user_id"=>Users::get("id"),
                    "order_no"=>$order["order_no"],
                    "action"=>1,
                    "operation"=>1,
                    "point"=>$order["real_point"],
                    "description"=>"成功购买了订单号：{$order["order_no"]}中的商品,积分减少{$order["real_point"]}",
                    "create_time"=>time()
                ]);
            }

            // 如果订单金额小于等于0 支付成功
            if($order["order_amount"] <= 0){
                Db::name("order_log")->insert([
                    'order_id' => $order["id"],
                    'username' => "system",
                    'action' => '付款',
                    'result' => '成功',
                    'note' => '订单【' . $order["order_no"] . '】付款' . $order["order_amount"] . '元',
                    'create_time' => time()
                ]);
                Order::payment($order["order_no"]);
                return [
                    "pay"=>0,
                    "order_id"=>$order["id"],
                    "msg"=>"支付成功"
                ];
            }
        }catch (\Exception $ex){
            throw new \Exception($ex->getMessage(),-99);
        }

        $result = [];
        $users = Db::name("users")->where("id",$order["user_id"])->find();
        $goods_array = Db::name("order_goods")->where("order_id",$order_id)->order("id","asc")->value("goods_array");
        $goods_title = "";
        if(!empty($goods_array)){
            $goods_array = json_decode($goods_array,true);
            $goods_title = "-" . CString::msubstr($goods_array["title"],30,false);
        }

        switch($payment["code"]){
            case "balance":
                if($order["order_amount"] > $users["amount"]){
                    throw new \Exception("您的余额不足，请充值。",0);
                }

                Db::startTrans();
                try{
                    Db::name("users")
                        ->where("id",$order["user_id"])
                        ->dec("amount",$order["order_amount"])
                        ->update();

                    Order::payment($order["order_no"]);
                    Db::name("order_log")->insert([
                        'order_id' => $order["id"],
                        'username' => "system",
                        'action' => '付款',
                        'result' => '成功',
                        'note' => '订单【' . $order["order_no"] . '】付款' . $order["order_amount"] . '元',
                        'create_time' => time()
                    ]);

                    Db::commit();
                }catch(\Exception $e){
                    Db::rollback();
                    // throw new \Exception("支付失败，请稍后在试。",-99);
                    throw new \Exception($e->getMessage());
                }

                try{
                    Sms::send(
                        ["mobile"=>$order["mobile"],"order_no"=>$order["order_no"]],
                        "payment_success"
                    );
                }catch (\Exception $ex){}

                $result = [
                    "pay"=>0,
                    "order_id"=>$order["id"],
                    "msg"=>"支付成功"
                ];
                break;
            case "toutiao":
                $config = Setting::get("toutiao_pay");
                if(empty($config["app_id"]) || empty($config["secret"]) || empty($config["token"])){
                    $result = [
                        "pay"=>99,
                        "order_id"=>$order["id"],
                        "msg"=>"支付功能缺少配置。"
                    ];
                }else{
                    try{
                        $web_name = Setting::get("web_name",true);
                        $params = [
                            "app_id"=>$config["app_id"],
                            "out_order_no"=>$order["order_no"],
                            "total_amount"=>$order["order_amount"] * 100,
                            "subject"=>$goods_title,
                            "body"=>$web_name,
                            "valid_time"=>60*60*24*1,
                            "notify_url"=>createUrl("api/toutiao/notify",[],false,true)
                        ];

                        $params["sign"] = MicroApp::create()->payment->sign($params,$config["secret"]);
                        $result = MicroApp::create()->payment->createOrder($params);
                        if($result["err_no"] != 0){
                            throw new \Exception($result["err_tips"],0);
                        }

                        $result = [
                            "pay"=>2,
                            "order_id"=>$order["id"],
                            "msg"=>"ok",
                            "result"=>[ "orderInfo"=>$result["data"] ]
                        ];
                    }catch (\Exception $ex){
                        $result = [
                            "pay"=>99,
                            "order_id"=>$order["id"],
                            "msg"=>$ex->getMessage()
                        ];
                    }
                }
                break;
            case "wechat":
                $wecatUsers = Db::name("wechat_users")->where("user_id",$users["id"])->find();
                if(empty($wecatUsers["openid"])){
                    $result = [
                        "pay"=>99,
                        "order_id"=>$order["id"],
                        "msg"=>"用户授权获取OPENID失败。"
                    ];
                }else{
                    try{
                        $web_name = Setting::get("web_name",true);
                        $rs = WeChat::Payment()->createOrder([
                            'body'             => $web_name . $goods_title,
                            'openid'           => $wecatUsers["openid"],
                            'total_fee'        => $order["order_amount"] * 100,
                            'trade_type'       => 'JSAPI',
                            'notify_url'       => createUrl('api/wechat/notify', [], false, true),
                            'out_trade_no'     => $order["order_no"],
                            'spbill_create_ip' => Request::ip(),
                        ]);
                        $options = WeChat::Payment()->createParamsForJsApi($rs["prepay_id"]);
                        $result = [
                            "pay"=>1,
                            "order_id"=>$order["id"],
                            "msg"=>"ok",
                            "result"=>[
                                "options"=>$options,
                                "config"=>WeChat::Script()->getJsSign(Request::post("url","") ? Request::post("url","") : Request::domain())
                            ]
                        ];
                    }catch(\Exception $e){
                        $result = [
                            "pay"=>99,
                            "order_id"=>$order["id"],
                            "msg"=>$e->getMessage()
                        ];
                    }
                }
                break;
            case "wechat-h5":
                try{
                    $web_name = Setting::get("web_name",true);
                    $rs = WeChat::Payment()->createOrder([
                        'body'             => $web_name . $goods_title,
                        'total_fee'        => $order["order_amount"] * 100,
                        'trade_type'       => 'MWEB',
                        'notify_url'       => createUrl('api/wechat/notify', [], false, true),
                        'out_trade_no'     => $order["order_no"],
                        'spbill_create_ip' => Request::ip(),
                        'scene_info'       => json_encode([
                            "h5_info"=>[
                                "type"=>"Wap",
                                "wap_url"=>Request::domain(),
                                "wap_name"=>$web_name
                            ]
                        ],JSON_UNESCAPED_UNICODE)
                    ]);

                    $result = [
                        "pay"=>2,
                        "order_id"=>$order["id"],
                        "msg"=>"ok",
                        "result"=>[
                            "url"=>$rs["mweb_url"]
                        ]
                    ];
                }catch(\Exception $e){
                    $result = [
                        "pay"=>99,
                        "order_id"=>$order["id"],
                        "msg"=>$e->getMessage()
                    ];
                }
                break;
            case "wechat-app":
                try{
                    $web_name = Setting::get("web_name",true);

                    $config = Db::name("payment")->where("code","wechat-app")->find();
                    if(empty($config["config"])){
                        throw new \Exception("请配置微信支付");
                    }

                    $array = json_decode($config["config"],true);
                    if(empty($array["app_id"])){
                        throw new \Exception("请配置微信支付 - appid");
                    }

                    if(empty($array["mch_id"])){
                        throw new \Exception("请配置微信支付 - mch_id");
                    }

                    $rs = WeChat::Payment()->createOrder([
                        'appid'            => $array["app_id"],
                        'mch_id'           => $array["mch_id"],
                        'mch_key'          => $array["mch_key"],
                        'body'             => $web_name . $goods_title,
                        'total_fee'        => $order["order_amount"] * 100,
                        'trade_type'       => 'APP',
                        'notify_url'       => createUrl('api/wechat/notify', [], false, true),
                        'out_trade_no'     => $order["order_no"],
                        'spbill_create_ip' => Request::ip(),
                    ]);

                    $params = WeChat::Payment()->createParamsForApp($rs["prepay_id"],$array);
                    $result = [
                        "pay"=>1,
                        "order_id"=>$order["id"],
                        "msg"=>"ok",
                        "result"=>[
                            "params"=>$params
                        ]
                    ];
                }catch(\Exception $e){
                    $result = [
                        "pay"=>99,
                        "order_id"=>$order["id"],
                        "msg"=>$e->getMessage()
                    ];
                }
                break;
            case "wechat-mini":
                try{
                    $mini = Db::name("wechat_users")->where("user_id",Users::get("id"))->find();
                    $web_name = Setting::get("web_name",true);
                    $obj = new MiniOrder();
                    $rs = $obj->create([
                        'body'             => $web_name . $goods_title,
                        'total_fee'        => $order["order_amount"] * 100,
                        'trade_type'       => 'JSAPI',
                        'notify_url'       => createUrl('api/wechat/notify', [], false, true),
                        'out_trade_no'     => $order["order_no"],
                        'spbill_create_ip' => Request::ip(),
                        'openid'           => $mini["mp_openid"]
                    ]);
                    $params = $obj->createParamsWxApp($rs["prepay_id"]);
                    $result = [
                        "pay"=>1,
                        "order_id"=>$order["id"],
                        "msg"=>"ok",
                        "result"=>[
                            "params"=>$params
                        ]
                    ];
                }catch(\Exception $e){
                    $result = [
                        "pay"=>99,
                        "order_id"=>$order["id"],
                        "msg"=>$e->getMessage()
                    ];
                }
                break;
            case "wechat-qrcode":
                try{
                    $web_name = Setting::get("web_name",true);
                    $rs = WeChat::Payment()->createParamsForRuleQrc([
                        'body'             => $web_name . $goods_title,
                        'total_fee'        => $order["order_amount"] * 100,
                        'trade_type'       => 'NATIVE',
                        'product_id'       => $order["order_no"],
                        'notify_url'       => createUrl('api/wechat/notify', [], false, true),
                        'out_trade_no'     => $order["order_no"],
                        'spbill_create_ip' => Request::ip(),
                    ]);
                    if($rs["return_code"] != "SUCCESS"){
                        throw new \Exception($rs["return_msg"],0);
                    }

                    $result = [
                        "pay"=>1,
                        "order_id"=>$order["id"],
                        "msg"=>"ok",
                        "result"=>[
                            "url"=>urlencode($rs["code_url"])
                        ]
                    ];
                }catch(\Exception $e){
                    $result = [
                        "pay"=>99,
                        "order_id"=>$order["id"],
                        "msg"=>$e->getMessage()
                    ];
                }
                break;
            case "alipay-web":
                try{
                    $web_name = Setting::get("web_name",true);
                    $subject = empty($goods_title) ? $web_name : str_replace("-","",$goods_title);
                    $returnUrl = createUrl("home/payment/index",[],false,true);
                    $result = Alipay::instance()->pc($subject, $order, $returnUrl);
                }catch (AlipayException $ex){
                    $result = $ex->getRaw();
                }
                break;
            case "alipay-wap":
                try{
                    $web_name = Setting::get("web_name",true);
                    $subject = empty($goods_title) ? $web_name : str_replace("-","",$goods_title);
                    $domain = trim(Request::domain(),"/") . (in_array(Config::get("base.app_type"),["pc","page"]) ? "/wap" : "");
                    $returnUrl = $domain . "/order/detail/" . $order["id"];
                    $result = Alipay::instance()->wap($subject, $order, $domain, $returnUrl);
                }catch (AlipayException $ex){
                    $result = $ex->getRaw();
                }
                break;
            case "alipay-app":
                try{
                    $web_name = Setting::get("web_name",true);
                    $subject = empty($goods_title) ? $web_name : str_replace("-","",$goods_title);
                    $result = Alipay::instance()->app($subject, $order);
                }catch(AlipayException $ex){
                    $result = $ex->getRaw();
                }
                break;
        }

        return $result;
    }

    public static function rechang($payment_code,$price=0){
        if(empty($price) || $price <= 0){
            throw new \Exception("请输入您要充值的金额！",0);
        }

        if(($payment = Db::name("payment")->where("code",$payment_code)->find()) == false){
            throw new \Exception("您选择的支付方式不存在！",0);
        }

        $orderNo = "P".Order::orderNo();
        $result = [];
        $users = Db::name("users")->where("id",Users::get("id"))->find();
        Db::name("users_rechange")->insert([
            "user_id"=>Users::get("id"),
            "pay_type"=>$payment["id"],
            "order_no"=>$orderNo,
            "order_amount"=>$price,
            "payment_name"=>$payment["name"],
            "status"=>0,
            "create_time"=>time()
        ]);
        $order_id = Db::name("users_rechange")->getLastInsID();
        switch($payment["code"]){
            case "wechat":
                $wecatUsers = Db::name("wechat_users")->where("user_id",$users["id"])->find();
                if(empty($wecatUsers["openid"])){
                    $result = [
                        "pay"=>99,
                        "msg"=>"用户授权获取OPENID失败。"
                    ];
                }else{
                    try{
                        $web_name = Setting::get("web_name",true);
                        $rs = WeChat::Payment()->createOrder([
                            'body'             => $web_name . "-会员充值",
                            'openid'           => $wecatUsers["openid"],
                            'total_fee'        => $price * 100,
                            'trade_type'       => 'JSAPI',
                            'notify_url'       => createUrl('api/wechat/notify', [], false, true),
                            'out_trade_no'     => $orderNo,
                            'spbill_create_ip' => Request::ip(),
                        ]);
                        $options = WeChat::Payment()->createParamsForJsApi($rs["prepay_id"]);
                        $result = [
                            "pay"=>1,
                            "order_id"=>$order_id,
                            "msg"=>"ok",
                            "result"=>[
                                "options"=>$options,
                                "order_no"=>$orderNo,
                                "config"=>WeChat::Script()->getJsSign(Request::post("url","") ? Request::post("url","") : Request::domain())
                            ]
                        ];

                    }catch(\Exception $e){
                        Db::name("users_rechange")->where("id",$order_id)->where("user_id",Users::get("id"))->update(["status"=>2]);
                        $result = [
                            "pay"=>99,
                            "order_id"=>$order_id,
                            "msg"=>$e->getMessage()
                        ];
                    }
                }
                break;
            case "toutiao":
                $config = Setting::get("toutiao_pay");
                if(empty($config["app_id"]) || empty($config["secret"]) || empty($config["token"])){
                    $result = [
                        "pay"=>99,
                        "order_id"=>$order_id,
                        "msg"=>"支付功能缺少配置。"
                    ];
                }else{
                    try{
                        $web_name = Setting::get("web_name",true);
                        $params = [
                            "app_id"=>$config["app_id"],
                            "out_order_no"=>$orderNo,
                            "total_amount"=>$price * 100,
                            "subject"=>"会员充值",
                            "body"=>$web_name,
                            "valid_time"=>60*60*24*1,
                            "notify_url"=>createUrl("api/toutiao/notify",[],false,true)
                        ];

                        $params["sign"] = MicroApp::create()->payment->sign($params,$config["secret"]);
                        $rs = MicroApp::create()->payment->createOrder($params);
                        if($rs["err_no"] != 0){
                            throw new \Exception($rs["err_tips"],0);
                        }

                        $result = [
                            "pay"=>2,
                            "order_id"=>$order_id,
                            "msg"=>"ok",
                            "result"=>[ "orderInfo"=>$rs["data"] ]
                        ];
                    }catch (\Exception $ex){
                        Db::name("users_rechange")->where("id",$order_id)->where("user_id",Users::get("id"))->update(["status"=>2]);
                        $result = [
                            "pay"=>99,
                            "order_id"=>$order_id,
                            "msg"=>$ex->getMessage()
                        ];
                    }
                }
                break;
            case "wechat-h5":
                try{
                    $web_name = Setting::get("web_name",true);
                    $rs = WeChat::Payment()->createOrder([
                        'body'             => $web_name . "-会员充值",
                        'total_fee'        => $price * 100,
                        'trade_type'       => 'MWEB',
                        'notify_url'       => createUrl('api/wechat/notify', [], false, true),
                        'out_trade_no'     => $orderNo,
                        'spbill_create_ip' => Request::ip(),
                        'scene_info'       => json_encode([
                            "h5_info"=>[
                                "type"=>"Wap",
                                "wap_url"=>Request::domain(),
                                "wap_name"=>$web_name
                            ]
                        ],JSON_UNESCAPED_UNICODE)
                    ]);

                    $result = [
                        "pay"=>2,
                        "order_id"=>$order_id,
                        "msg"=>"ok",
                        "result"=>[
                            "url"=>$rs["mweb_url"]
                        ]
                    ];
                }catch(\Exception $e){
                    Db::name("users_rechange")->where("id",$order_id)->where("user_id",Users::get("id"))->update(["status"=>2]);
                    $result = [
                        "pay"=>99,
                        "order_id"=>$order_id,
                        "msg"=>$e->getMessage()
                    ];
                }
                break;
            case "wechat-app":
                try{
                    $web_name = Setting::get("web_name",true);

                    $config = Db::name("payment")->where("code","wechat-app")->find();
                    if(empty($config["config"])){
                        throw new \Exception("请配置微信支付");
                    }

                    $array = json_decode($config["config"],true);
                    if(empty($array["app_id"])){
                        throw new \Exception("请配置微信支付 - appid");
                    }

                    if(empty($array["mch_id"])){
                        throw new \Exception("请配置微信支付 - mch_id");
                    }
                    $rs = WeChat::Payment()->createOrder([
                        'appid'            => $array["app_id"],
                        'mch_id'           => $array["mch_id"],
                        'mch_key'          => $array["mch_key"],
                        'body'             => $web_name . "-会员充值",
                        'total_fee'        => $price * 100,
                        'trade_type'       => 'APP',
                        'notify_url'       => createUrl('api/wechat/notify', [], false, true),
                        'out_trade_no'     => $orderNo,
                        'spbill_create_ip' => Request::ip(),
                    ]);

                    $params = WeChat::Payment()->createParamsForApp($rs["prepay_id"],$array);
                    $result = [
                        "pay"=>1,
                        "order_id"=>$order_id,
                        "msg"=>"ok",
                        "result"=>[
                            "params"=>$params
                        ]
                    ];
                }catch(\Exception $e){
                    $result = [
                        "pay"=>99,
                        "order_id"=>$order_id,
                        "msg"=>$e->getMessage()
                    ];
                }
                break;
            case "wechat-mini":
                try{
                    
                    $mini = Db::name("wechat_users")->where("user_id",Users::get("id"))->find();
                    $web_name = Setting::get("web_name",true);
                    $obj = new MiniOrder();
                    $rs = $obj->create([
                        'body'             => $web_name,
                        'total_fee'        => $price * 100,
                        'trade_type'       => 'JSAPI',
                        'notify_url'       => createUrl('api/wechat/notify', [], false, true),
                        'out_trade_no'     => $orderNo,
                        'spbill_create_ip' => Request::ip(),
                        'openid'                 => $mini['mp_openid']
                    ]);
                    
                    $params = $obj->createParamsWxApp($rs["prepay_id"]);
                    $result = [
                        "pay"=>1,
                        "order_id"=>$order_id,
                        "msg"=>"ok",
                        "result"=>[
                            "params"=>$params
                        ]
                    ];
                }catch(\Exception $e){
                    $result = [
                        "pay"=>99,
                        "order_id"=>$order_id,
                        "msg"=>$e->getMessage()
                    ];
                }
                break;
            case "wechat-qrcode":
                try{
                    $web_name = Setting::get("web_name",true);
                    $rs = WeChat::Payment()->createParamsForRuleQrc([
                        'body'             => $web_name . "-会员充值",
                        'total_fee'        => $price * 100,
                        'trade_type'       => 'NATIVE',
                        'product_id'       => $orderNo,
                        'notify_url'       => createUrl('api/wechat/notify', [], false, true),
                        'out_trade_no'     => $orderNo,
                        'spbill_create_ip' => Request::ip(),
                    ]);

                    if($rs["return_code"] != "SUCCESS"){
                        throw new \Exception($rs["return_msg"],0);
                    }

                    $result = [
                        "pay"=>1,
                        "order_id"=>$order_id,
                        "msg"=>"ok",
                        "result"=>[
                            "url"=>urlencode($rs["code_url"])
                        ]
                    ];
                }catch(\Exception $e){
                    $result = [
                        "pay"=>99,
                        "order_id"=>$order_id,
                        "msg"=>$e->getMessage()
                    ];
                }
                break;
            case "alipay-web":
                try{
                    $web_name = Setting::get("web_name",true);
                    $returnUrl = createUrl("home/payment/index",[],false,true);
                    $result = Alipay::instance()->pc($web_name . "-会员充值", [
                        "id"=>$order_id,
                        "order_no"=>$orderNo,
                        "order_amount"=>$price
                    ], $returnUrl,true);
                }catch (AlipayException $ex){
                    $result = $ex->getRaw();
                }
                break;
            case "alipay-wap":
                try{
                    $web_name = Setting::get("web_name",true);
                    $domain = trim(Request::domain(),"/") . (in_array(Config::get("base.app_type"),["pc","page"]) ? "/wap" : "");
                    $returnUrl = $domain . "/ucenter/bill/fund";
                    $result = Alipay::instance()->wap($web_name . "-会员充值", [
                        "id"=>$order_id,
                        "order_no"=>$orderNo,
                        "order_amount"=>$price
                    ], $domain, $returnUrl);
                }catch (AlipayException $ex){
                    $result = $ex->getRaw();
                }
                break;
            case "alipay-app":
                try{
                    $web_name = Setting::get("web_name",true);
                    $result = Alipay::instance()->app($web_name . "-会员充值", [
                        "id"=>$order_id,
                        "order_no"=>$orderNo,
                        "order_amount"=>$price
                    ]);
                }catch(AlipayException $ex){
                    $result = $ex->getRaw();
                }
                break;
        }

        return $result;
    }
}