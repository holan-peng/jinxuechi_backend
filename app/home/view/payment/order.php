<div class="cart-center-wrap">
    <div class="title-textbox">
        <a href="/">首页</a>&nbsp;<em>/</em>
        <a>订单完成</a>
    </div>

    <div class="submit-successfully">
        {if $order.pay_status}
        <span class="succe-ico">您的订单支付成功</span>
        <p><a href="{:url('ucenter/order_detail',['id'=>$order.id])}" class="immediate-pay">查看订单</a></p>
        {else}
        <span class="succe-ico">您的订单支付失败</span>
        <p><a href="{:url('order/pay',['id'=>$order.id])}" id="pay-btn" class="immediate-pay">重新支付</a></p>
        {/if}
    </div>

    <div class="message-box">
        <div class="title-payment">
            <span class="delivery-add">订单信息</span>
        </div>
        <div class="successfully-center">
            <ul>
                <li>订单编号：{$order.order_no}</li>
                <li>订单金额：￥{$order.order_amount}</li>
                {if $order.real_point > 0}
                <li>支付积分：￥{$order.real_point}</li>
                {/if}
            </ul>
        </div>
    </div>

</div>
