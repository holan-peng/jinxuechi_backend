<?php

use think\facade\Route;

Route::group('ucenter', function () {
    Route::rule('index', 'ucenter/index');
    Route::rule('order', 'ucenter/order');
    Route::rule('order_detail', 'ucenter/order_detail');
    Route::rule('order_cancel', 'ucenter/order_cancel');
    Route::rule('order_confirm', 'ucenter/order_confirm');
    Route::rule('order_refund', 'ucenter/order_refund');
    Route::rule('order_express', 'ucenter/order_express');
    Route::rule('order_evaluate', 'ucenter/order_evaluate');
    Route::rule('point', 'ucenter/point');
    Route::rule('collect', 'ucenter/collect');
    Route::rule('consult', 'ucenter/consult');
    Route::rule('coupon', 'ucenter/coupon');
    Route::rule('consult_detail', 'ucenter/consult_detail');
    Route::rule('record_log', 'ucenter/record_log');
    Route::rule('recharge', 'ucenter/recharge');
    Route::rule('pay', 'ucenter/pay');
    Route::rule('check_pay', 'ucenter/check_pay');
    Route::rule('address', 'ucenter/address');
    Route::rule('address_update', 'ucenter/address_update');
    Route::rule('address_editor', 'ucenter/address_editor');
    Route::rule('address_delete', 'ucenter/address_delete');
    Route::rule('info', 'ucenter/info');
    Route::rule('password', 'ucenter/password');
    Route::rule('promotion_type', 'ucenter/promotion_type');
    Route::rule('promotion_list', 'ucenter/promotion_list');
    Route::rule('promotion_order', 'ucenter/promotion_order');
    Route::rule('commission', 'ucenter/commission');
    Route::rule('settlement', 'ucenter/settlement');
    Route::rule('cashrecord', 'ucenter/cashrecord');
})->middleware(\app\home\middleware\Auth::class);

Route::group('cart', function () {
    Route::rule('add', 'cart/add');
    Route::rule('change', 'cart/change');
    Route::rule('delete', 'cart/delete');
})->middleware(\app\home\middleware\Auth::class);

Route::group('order', function () {
    Route::rule('confirm', 'order/confirm');
    Route::rule('done', 'order/done');
    Route::rule('complete', 'order/complete');
    Route::rule('pay', 'order/pay');
    Route::rule('change', 'order/change');
    Route::rule('check_pay', 'order/check_pay');
})->middleware(\app\home\middleware\Auth::class);

Route::group(function (){
    Route::rule('login','users/login');
    Route::rule('register','users/register');
    Route::rule('forget','users/forget');
})->middleware(\app\home\middleware\Users::class);


Route::rule('index','index/index');
Route::rule('error','error/index');
Route::rule('logout','users/logout');
Route::rule('search','search/index');

//Route::miss(function () {
//    return view(app()->getRootPath() . 'public/index.html');
//});