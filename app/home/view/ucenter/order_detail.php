<!-- list -->
<div class="title-textbox">
    <a href="/">首页</a>&nbsp;<em>/</em>
    <a href="{:url('ucenter/index')}">会员中心</a>&nbsp;<em>/</em>
    <a>我的订单</a>
</div>

<!-- 会员 -->
<div class="member-container clear">
    {include file="common/ucenter_menu" /}
    <div class="member-sideright">
        <!-- 我的订单-订单明细 -->
        <div class="complete-table-wrap clear">
            <div class="obder-bg"><span class="morder-title">我的订单</span></div>
            <div class="track-details-table">
                <table class="layui-table" style="margin: 0;">
                    <colgroup>
                        <col width="90">
                        <col>
                        <col width="100">
                        <col width="80">
                        <col width="100">
                    </colgroup>
                    <thead>
                    <tr>
                        <th>封面</th>
                        <th>商品名称</th>
                        <th>销售价格</th>
                        <th>数量</th>
                        <th>小计</th>
                    </tr>
                    </thead>
                    <tbody>
                    {if !empty($order.item)}
                    {volist name="order['item']" id="v"}
                    <tr>
                        <td><a href="{:createUrl('goods/view',['id'=>$v.goods_id])}"><img src="{$v.thumb_image}" style="width:60px; height: 60px;"></a></td>
                        <td><a href="{:createUrl('goods/view',['id'=>$v.goods_id])}">{$v.title} {$v.spec}</a></td>
                        <td>￥{$v.sell_price}</td>
                        <td>{$v.nums}</td>
                        <td>￥{$v.sell_price * $v.nums}</td>
                    </tr>
                    {/volist}
                    {/if}
                    </tbody>
                </table>
                {if !empty($order.goods_info)}
                {volist name="order['goods_info']" id="v"}
                <table cellspacing="0" cellpadding="0" class="order-tarck">
                    <tr>
                        <th width="200">商品信息</th>
                        <th width="800"></th>
                    </tr>
                    <tr>
                        <td class="infor-left">商品标题</td>
                        <td>{$v.title}</td>
                    </tr>
                    {if $v.type==1}
                    <tr>
                        <td class="infor-left">卡密信息</td>
                        <td>{$v.content}</td>
                    </tr>
                    {/if}
                    {if $v.type==2}
                    <tr>
                        <td class="infor-left">商品内容</td>
                        <td>{$v.content}</td>
                    </tr>
                    {/if}
                    {if $v.type==3}
                    <tr>
                        <td class="infor-left">商品内容</td>
                        <td><div><a href="{$v.content}" class="layui-btn layui-btn-xs layui-btn-primary">下载附件</a></div></td>
                    </tr>
                    {/if}
                </table>
                {/volist}
                {/if}
                <table cellspacing="0" cellpadding="0" class="order-tarck">
                    <tr>
                        <th width="200">订单信息</th>
                        <th width="800"></th>
                    </tr>
                    <tr>
                        <td class="infor-left">订单号：</td>
                        <td>{$order.order_no}</td>
                    </tr>
                    <tr>
                        <td class="infor-left">订单日期：</td>
                        <td>{$order.create_time|date="Y-m-d H:i:s"}</td>
                    </tr>
                    <tr>
                        <td class="infor-left">支付状态：</td>
                        <td>{$order.pay_status}</td>
                    </tr>
                    <tr>
                        <td class="infor-left">订单状态：</td>
                        <td>{$order.order_status}</td>
                    </tr>
                    <tr>
                        <td class="infor-left">操作：</td>
                        <td class="order-detail-op">
                            {if $order.active == 1}<div><a href="{:createUrl('order_cancel',['id'=>$order.id])}" class="layui-btn layui-btn-xs layui-btn-primary">取消订单</a></div>{/if}
                            {if $order.active == 1}<div><a href="{:createUrl('order/pay',['id'=>$order.id])}" class="layui-btn layui-btn-xs layui-btn-normal" target="_blank">立即付款</a></div>{/if}
                            {if $order.active == 2 || $order.active==3 || $order.active==4}<div><a href="{:createUrl('order_refund',['id'=>$order.id])}" class="layui-btn layui-btn-xs layui-btn-primary">申请退款</a></div>{/if}
                            {if $order.active == 11 || $order.active==12}<div><a href="{:createUrl('order_refund',['id'=>$order.id])}" class="layui-btn layui-btn-xs layui-btn-primary">退款详情</a></div>{/if}
                            {if $order.shipping_type == 1 && ($order.active == 3 || $order.active==4 || $order.active==12)}<div><a href="{:createUrl('order_express',['id'=>$order.id])}" class="layui-btn layui-btn-xs">查看物流</a></div>{/if}
                            {if $order.active == 2 || $order.active==3 || $order.active==4 || $order.active==12}<div><a data-href="{:createUrl('order_confirm',['id'=>$order.id])}" class="layui-btn layui-btn-xs layui-btn-danger confirm-delivery">确认收货</a></div>{/if}
                            {if $order.active == 5}<div><a href="{:createUrl('order_evaluate',['id'=>$order.id])}" class="layui-btn layui-btn-xs">待评价</a></div>{/if}
                        </td>
                    </tr>
                </table>
            </div>
            <div class="track-details-table">
                {if $order.shipping_type == 2}
                <table cellspacing="0" cellpadding="0" class="order-tarck">
                    <tr>
                        <th width="200">门店自提</th>
                        <th width="800"></th>
                    </tr>
                    <tr>
                        <td class="infor-left">门店名称：</td>
                        <td>{$order.store.shop_name}</td>
                    </tr>
                    <tr>
                        <td class="infor-left">地区信息：</td>
                        <td>{$order.area_name}</td>
                    </tr>
                    <tr>
                        <td class="infor-left">地址：</td>
                        <td>{$order.store.address}</td>
                    </tr>
                    <tr>
                        <td class="infor-left">手机号：</td>
                        <td>{$order.store.phone}</td>
                    </tr>
                    <tr>
                        <td class="infor-left">订单备注：</td>
                        <td>{$order.message}</td>
                    </tr>
                </table>
                {else}
                <table cellspacing="0" cellpadding="0" class="order-tarck">
                    <tr>
                        <th width="200">配送信息</th>
                        <th width="800"></th>
                    </tr>
                    <tr>
                        <td class="infor-left">收货人：</td>
                        <td>{$order.accept_name}</td>
                    </tr>
                    <tr>
                        <td class="infor-left">地区信息：</td>
                        <td>{$order.region}</td>
                    </tr>
                    <tr>
                        <td class="infor-left">地址：</td>
                        <td>{$order.address}</td>
                    </tr>
                    <tr>
                        <td class="infor-left">手机号：</td>
                        <td>{$order.mobile}</td>
                    </tr>
                    <tr>
                        <td class="infor-left">订单备注：</td>
                        <td>{$order.message}</td>
                    </tr>
                </table>
                {/if}
            </div>

            {if !empty($order.order_delivery)}
            <div class="track-details-table">
                <table cellspacing="0" cellpadding="0" class="order-tarck">
                    <tr>
                        <th width="200">支付及配送方式</th>
                        <th width="800"></th>
                    </tr>
                    <tr>
                        <td class="infor-left">支付方式：</td>
                        <td>{$order.payment_name}</td>
                    </tr>
                    <tr>
                        <td class="infor-left">运费：</td>
                        <td>{$order.order_delivery.freight}</td>
                    </tr>
                    <tr>
                        <td class="infor-left">物流公司：</td>
                        <td>{$order.freight_name}</td>
                    </tr>
                    <tr>
                        <td class="infor-left">快递单号：</td>
                        <td>{$order.order_delivery.distribution_code}</td>
                    </tr>
                </table>
            </div>
            {/if}

            <div class="track-sum-box clear">
                <div class="summation-container">
                    <div class="shopping-order">
                        <div class="together-left">商品总额：</div>
                        <div class="together-right">
                            <span class="insignia-rmb">￥</span>
                            <span class="insignia-rmb">{$order.real_amount}</span>
                        </div>
                    </div>

                    <div class="shopping-order">
                        <div class="together-left">订单优惠：</div>
                        <div class="together-right">
                            <span class="insignia-rmb">-0 </span>
                        </div>
                    </div>

                    <div class="shopping-order">
                        <div class="together-left">运费：</div>
                        <div class="together-right">
                            <span class="insignia-rmb">+{$order.real_freight}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="payment-tarack">
                <div class="summation-container">
                    <div class="shopping-together">
                        <div class="together-left">订单支付金额：</div>
                        <div class="together-right">
                            <span class="insignia-rmb">￥{$order.order_amount}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(".confirm-delivery").on("click",function (){
        var url = $(this).attr("data-href");
        layer.confirm('您是否确认已经收到商品了吗？', {
            btn: ['确认','取消'],
            title: "确认收货"
        }, function(){
            window.location.href = url;
        }, function(){});
    });
</script>