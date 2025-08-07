<!-- list -->
<div class="title-textbox">
    <a href="/">首页</a>&nbsp;<em>/</em>
    <a href="{:url('ucenter/index')}">会员中心</a>&nbsp;<em>/</em>
    <a>订单列表</a>
</div>
<!-- 会员 -->
<div class="member-container clear">
    {include file="common/ucenter_menu" /}
    <div class="member-sideright">
        <!-- 优惠劵 -->
        <div class="order-container">
            <div class="packaging-title">
                <a {if $type == 0}class="called"{/if} href="{:url('order',['type'=>'0'])}">全部</a>
                <a {if $type == 1}class="called"{/if} href="{:url('order',['type'=>'1'])}">待付款</a>
                <a {if $type == 2}class="called"{/if} href="{:url('order',['type'=>'2'])}">待发货</a>
                <a {if $type == 3}class="called"{/if} href="{:url('order',['type'=>'3'])}">待收货</a>
                <a {if $type == 4}class="called"{/if} href="{:url('order',['type'=>'4'])}">待评价</a>
                <a {if $type == 5}class="called"{/if} href="{:url('order',['type'=>'5'])}">己完成</a>
            </div>
            <div class="morder-center">
                <table cellspacing="0" cellpadding="0" class="morder-table">
                    <tr>
                        <th width="530">商品</th>
                        <th width="100">单价（元）</th>
                        <th width="100">数量</th>
                        <th width="120">订单金额</th>
                        <th width="100">交易状态</th>
                        <th width="120">交易操作</th>
                    </tr>

                    {volist name="data" id="vo" empty="$empty"}
                    <tr class="order-table-th">
                        <th colspan="6">
                            <span>{$vo.type}</span>
                            <span>订单号：{$vo.order_no}</span>
                            <span>下单时间：{$vo.create_time}</span>
                        </th>
                    </tr>
                    <tr class="order-table-td">
                        <td colspan="3">
                            {volist name="vo['item']" id="goods"}
                            <div class="order-goods">
                                <div class="goods-info">
                                    <span class="goods-thumb">
                                        <a href="{:createUrl('goods/view',['id'=>$goods.goods_id])}" target="_blank">
                                            <img src="{$goods.thumb_image}">
                                        </a>
                                    </span>
                                    <span class="goods-title">
                                        <a href="{:createUrl('goods/view',['id'=>$goods.goods_id])}" target="_blank">
                                            {$goods.title}
                                        </a>
                                    </span>
                                </div>
                                <div class="goods-price">
                                    {$goods.price}
                                </div>
                                <div class="goods-number">
                                    {$goods.nums}
                                </div>
                            </div>
                            {/volist}
                        </td>
                        <td>￥{$vo.order_amount}</td>
                        <td class="order-list-dtl">
                            <div style="color: #F30">{$vo.order_status}</div>
                            <div><a href="{:createUrl('order_detail',['id'=>$vo.order_id])}">订单详情</a></div>
                        </td>
                        <td class="order-list-op">
                            {if $vo.active == 1}<div><a href="{:createUrl('order_cancel',['id'=>$vo.order_id])}" class="layui-btn layui-btn-xs layui-btn-primary">取消订单</a></div>{/if}
                            {if $vo.active == 1}<div><a href="{:createUrl('order/pay',['id'=>$vo.order_id])}" class="layui-btn layui-btn-xs layui-btn-normal" target="_blank">立即付款</a></div>{/if}
                            {if $vo.active == 2 || $vo.active==3 || $vo.active==4}<div><a href="{:createUrl('order_refund',['id'=>$vo.order_id])}" class="layui-btn layui-btn-xs layui-btn-primary">申请退款</a></div>{/if}
                            {if $vo.active == 11 || $vo.active == 12}<div><a href="{:createUrl('order_refund',['id'=>$vo.order_id])}" class="layui-btn layui-btn-xs layui-btn-primary">退款详情</a></div>{/if}
                            {if $vo.shipping_type == 1 && ($vo.active == 3 || $vo.active==4 || $vo.active == 12)}<div><a href="{:createUrl('order_express',['id'=>$vo.order_id])}" class="layui-btn layui-btn-xs">查看物流</a></div>{/if}
                            {if $vo.active == 2 || $vo.active==3 || $vo.active==4 || $vo.active == 12}<div><a data-href="{:createUrl('order_confirm',['id'=>$vo.order_id])}" class="layui-btn layui-btn-xs layui-btn-danger confirm-delivery">确认收货</a></div>{/if}
                            {if $vo.active == 5}<div><a href="{:createUrl('order_evaluate',['id'=>$vo.order_id])}" class="layui-btn layui-btn-xs">待评价</a></div>{/if}
                            {if $vo.active == 6}<div><a href="{:createUrl('order_detail',['id'=>$vo.order_id])}" class="layui-btn layui-btn-xs layui-btn-primary">商品详情</a></div>{/if}
                        </td>
                    </tr>
                    {/volist}
                </table>
            </div>
        </div>
        <div class="page-wrap">
            {$page|raw}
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