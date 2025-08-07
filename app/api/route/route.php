<?php
use think\facade\Route;
use think\facade\Request;
use think\Response;
use mall\middleware\AllowOrigin;
use mall\middleware\VerifyToken;
use mall\middleware\StoreAuth;

Route::group(function() {
    Route::any("pay/notify", "api/pay.index/notify");
    Route::any("wechat.index/", "api/wechat.index/index");
    Route::any("wechat/notify", "api/wechat.index/notify");
    Route::any("toutiao/notify", "api/wap.toutiao/notify");
    Route::any("qrcode", "api/wap.ajax/qrcode")->name("qrcode");
    //Route::get('test', 'api/wap.index/test');
});

Route::group(function(){
    Route::any("update", "api/wap.ajax/update");
    Route::any("copy", "api/wap.ajax/copy");
    Route::post('share/config','api/wechat.Index/config');
    Route::any('oauth', 'api/wechat.OAuth/index');
    Route::any("auth", "api/wechat.OAuth/auth");
    Route::any("login", "api/wechat.OAuth/login");
    Route::any("toutiao/login", "api/wap.toutiao/login");
    Route::any("toutiao/user", "api/wap.toutiao/user");
    Route::any("users", "api/wechat.OAuth/users");
    Route::any('config', 'api/wechat.index/config');
    Route::any('template', 'api/wechat.mini/template');
    Route::get('index', 'api/wap.index/index');
    Route::get('custom', 'api/wap.index/custom');
    Route::get('index/list', 'api/wap.index/get_list');
    Route::get('index/areas', 'api/wap.index/areas');
    Route::get('search', 'api/wap.search/index');
    Route::get('search/keywords', 'api/wap.search/keywords');
    Route::get('search/list', 'api/wap.search/get_list');
    Route::get('category', 'api/wap.category/index');
    Route::get('goods/list', 'api/wap.goods/index');
    Route::get('products/hot', 'api/wap.products/hot');
    Route::get('products/recommend', 'api/wap.products/recommend');
    Route::get('comments/list', 'api/wap.comments/index');
    Route::post('public/login', 'api/wap.users/login');
    Route::get('send_sms', 'api/wap.users/send_sms');
    Route::post('register', 'api/wap.users/register');
    Route::post('forget', 'api/wap.users/forget');
    Route::get('goods/view', 'api/wap.goods/view');
    Route::get('news', 'api/wap.news/index');
    Route::get('news/list', 'api/wap.news/get_list');
    Route::get('news/view', 'api/wap.news/view');
    Route::get('point', 'api/wap.point/index');
    Route::get('point/view', 'api/wap.point/view');
    Route::get('regiment', 'api/wap.regiment/index');
    Route::get('regiment/view', 'api/wap.regiment/view');
    Route::get('second', 'api/wap.second/index');
    Route::get('second/view', 'api/wap.second/view');
    Route::get('group', 'api/wap.group/index');
    Route::get('group/view', 'api/wap.group/view');
    Route::get('special', 'api/wap.special/index');
    Route::post('spread/qrcode', 'api/wap.spread/qrcode');
    Route::get('activity/index', 'api/wap.activity/index');
    Route::post('payment/index', 'api/wap.payment/index');
    Route::post("shop/uploadImg", "api/wap.shop/uploadImg");
    Route::get('areaList', 'api/wap.ajax/areaList');
    Route::get("shop/list", "api/wap.shop/list");
    Route::get("kefuPhone", "api/wap.ajax/kefuPhone");
    Route::get("getBranchList", "api/wap.users/getBranchList");
    Route::post("users/staffRegister", "api/wap.users/staffRegister");
    Route::get("users/my_sub", "api/wap.users/mySub");
    Route::post("users/update_spread", "api/wap.users/updateSpread");
    Route::get('get_show', 'api/wap.ajax/getShow');
})->middleware(AllowOrigin::class);

Route::group(function(){
    Route::post('wx/info','api/wap.Ucenter/wxmini_userinfo');
    Route::get('share/index','api/wap.Share/index');
    Route::post('share/upload','api/wap.Share/upload');
    Route::get('sign/index','api/wap.UsersSign/index');
    Route::get('sign/send','api/wap.UsersSign/send');
    Route::get('sign/receive','api/wap.UsersSign/receive');
    Route::get('sign/point','api/wap.UsersSign/point');
    Route::get('goods/favorite', 'api/wap.goods/favorite');
    Route::get('special/view', 'api/wap.special/view');
    Route::get('cart', 'api/wap.cart/index');
    Route::post('cart/add', 'api/wap.cart/add');
    Route::post('cart/addList', 'api/wap.cart/addList');
    Route::post('cart/change', 'api/wap.cart/change');
    Route::post('cart/delete', 'api/wap.cart/delete');
    Route::get('ucenter/favorite', 'api/wap.ucenter/favorite');
    Route::get('ucenter/favorite_delete', 'api/wap.ucenter/favorite_delete');
    Route::get('ucenter/coupon', 'api/wap.ucenter/coupon');
    Route::get('ucenter/coupon/goods', 'api/wap.ucenter/goods');
    Route::get('ucenter/point', 'api/wap.ucenter/point');
    Route::get('ucenter/get_setting', 'api/wap.ucenter/get_setting');
    Route::post('ucenter/setting', 'api/wap.ucenter/setting');
    Route::get('ucenter/info', 'api/wap.ucenter/info');
    Route::get('ucenter/wallet', 'api/wap.ucenter/wallet');
    Route::get('ucenter/address', 'api/wap.ucenter/address');
    Route::get('ucenter/address/list', 'api/wap.ucenter/address_list');
    Route::post('ucenter/address/save', 'api/wap.ucenter/address_editor');
    Route::post('ucenter/address/set_address', 'api/wap.ucenter/set_default_address');
    Route::get('ucenter/address/delete', 'api/wap.ucenter/address_delete');
    Route::get('ucenter/help', 'api/wap.ucenter/help');
    Route::post('order/create', 'api/wap.order/create');
    Route::post('order/confirm', 'api/wap.order/confirm');
    Route::post('order/detail', 'api/wap.order/detail');
    Route::post('order/express', 'api/wap.order/express');
    Route::get('order/list', 'api/wap.order/get_list');
    Route::get('order/payment', 'api/wap.order/payment');
    Route::post('order/refund', 'api/wap.order/refund');
    Route::post('order/apply_refund', 'api/wap.order/apply_refund');
    Route::post('order/delivery', 'api/wap.order/delivery');
    Route::post('order/confirm_delivery', 'api/wap.order/confirm_delivery');
    Route::post('order/do_evaluate', 'api/wap.order/do_evaluate');
    Route::post('order/evaluate', 'api/wap.order/evaluate');
    Route::get('order/cancel', 'api/wap.order/cancel');
    Route::get('order/service', 'api/wap.order/service');
    Route::get('order/info', 'api/wap.order/info');
    Route::get('bonus', 'api/wap.bonus/index');
    Route::get('bonus/receive', 'api/wap.bonus/receive');
    Route::get('bonus/staff_bonus', 'api/wap.bonus/staffBonus');
    Route::post('bonus/add_for_client', 'api/wap.bonus/addForClient');
    Route::get('spread/index', 'api/wap.spread/index');
    Route::get('spread/promotion_list', 'api/wap.spread/promotion_list');
    Route::get('spread/promotion_order', 'api/wap.spread/promotion_order');
    Route::get('spread/commission', 'api/wap.spread/commission');
    Route::get('spread/cashrecord', 'api/wap.spread/cashrecord');
    Route::get('spread/settlement', 'api/wap.spread/settlement');
    Route::post('spread/settlement_save', 'api/wap.spread/settlement_save');
    Route::post('spread/poster', 'api/wap.spread/poster');
    Route::get('ucenter/wallet/fund', 'api/wap.ucenter/fund');
    Route::get('ucenter/wallet/cashlist', 'api/wap.ucenter/cashlist');
    Route::post('ucenter/rechange', 'api/wap.ucenter/rechange');
    Route::get('ucenter/rechange_price', 'api/wap.ucenter/rechange_price');
    Route::get('ucenter/settlement', 'api/wap.ucenter/settlement');
    Route::post('ucenter/settlement_save', 'api/wap.ucenter/settlement_save');
    Route::post('ucenter/avatar', 'api/wap.ucenter/avatar');
    Route::post('group/check', 'api/wap.group/check');
    Route::post('service_list', 'api/wap.service/index');
    Route::post('update_message', 'api/wap.service/update_message');
    Route::get('get_message_list', 'api/wap.service/get_message_list');
    Route::post('service/upload', 'api/wap.service/upload');
    Route::post('activity/prize', 'api/wap.activity/prize');
    Route::post('shop/apply', 'api/wap.shop/apply');
    Route::get('car/all_model', 'api/wap.car/allModels');
    Route::post('car/add', 'api/wap.car/add');
    Route::get('car/mycars', 'api/wap.car/myCars');
    Route::get('car/mycurrent', 'api/wap.car/myDefault');
    Route::post('car/updateXslc', 'api/wap.car/updateXslc');
    Route::post('car/delMyCar', 'api/wap.car/delMyCar');
    Route::get('car/makeDefault', 'api/wap.car/makeDefault');
    Route::get('car/recommendOil', 'api/wap.car/recommendOil');
})->middleware(AllowOrigin::class)->middleware(VerifyToken::class);

Route::group(function(){
    Route::get("shop/index", "api/wap.shop/index");
    Route::post("shop/check", "api/wap.shop/check");
    Route::post("shop/order_detail", "api/wap.shop/order_detail");
    Route::post("shop/order", "api/wap.shop/order");
    Route::get("shop/info_by_manager", "api/wap.shop/infoByManager");
    Route::get("shop/shopid_by_manager", "api/wap.shop/shopIdByManager");
    Route::post("shop/edit", "api/wap.shop/edit");
    Route::get("shop/staff_list", "api/wap.shop/staffList");
    Route::post("shop/staff_edit", "api/wap.shop/staffEdit");
    Route::post("shop/staff_del", "api/wap.shop/staffDel");
    Route::get("shop/staff_info", "api/wap.shop/staffInfo");
    
    

})->middleware(AllowOrigin::class)->middleware(StoreAuth::class);

Route::miss(function(){
    if(Request::isOptions()){
        return Response::create('ok')->code(200)->header([
            'Access-Control-Allow-Credentials' => 'true',
            'Access-Control-Allow-Origin'   => '*',
            'Access-Control-Allow-Headers'  => 'Auth-Token, Content-Type, If-Match, If-Modified-Since, If-None-Match, If-Unmodified-Since, X-Requested-With',
            'Access-Control-Allow-Methods'  => 'GET,POST,PATCH,PUT,DELETE,OPTIONS',
            'Access-Control-Max-Age'        =>  '1728000'
        ]);
    }else{
        return Response::create()->code(404);
    }
});