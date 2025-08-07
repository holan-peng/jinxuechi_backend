<div class="cart-center-wrap">
    <div class="title-textbox">
        <a href="/">首页</a>&nbsp;<em>/</em>
        <a>订单完成</a>
    </div>
    <div class="shopping-cart-flows">
        <ul>
            <li class="fc1"><span class="fcolor-color">1</span><em>我的购物车</em></li>
            <li class="fc2"><span class="fcolor-color">2</span><em>确认订单信息</em></li>
            <li class="fc3"><span class="fcolor-color">3</span><em>订购完成</em></li>
        </ul>
    </div>

    <div class="submit-successfully">
        {if $order.pay_status}
        <span class="succe-ico">您的订单支付成功</span>
        <p><a href="{:url('ucenter/order_detail',['id'=>$order.id])}" class="immediate-pay">查看订单</a></p>
        {else}
        <span class="succe-ico">您的订单已生成</span>
        <p><a href="javascript:;" id="pay-btn" class="immediate-pay">立即支付</a></p>
        {/if}
    </div>

    {if $order.payment.code == 'alipay-web'}
    <div style="display: none;">
        {$payment.result|raw|default=""}
    </div>
    <script>
        $("#pay-btn").on("click",function (){
            document.forms['alipaysubmit'].submit();
        });
    </script>
    {/if}

    {if $order.payment.code == 'wechat-qrcode'}
    <div class="payment-layer"></div>
    <div id="payment-box">
        <div>
            <div class="fa fa-times payment-close"></div>
            <div class="payment-name">微信支付</div>
            <div class="qr-wrapper">
                <div id="qr-code" class="qr-code">
                    <img src="{:createUrl('ajax/qrcode',['data'=>isset($payment.result.url)?$payment.result.url:'生成qrcode失败'])}">
                </div>
            </div>
            <div class="payment-tips">您在支付完成后，请勿关闭此页面<br>程序将自动跳转</div>
        </div>
    </div>

    <script>
        var checkFlag = false;
        var timer = null;
        var checkOrder = function (){
            $.ajax('{:createUrl("order/check_pay")}',{ id: '{$order.id}' },function (res){
                if(res.status == 2){
                    clearInterval(timer);
                }else if(res.status == 1){
                    clearInterval(timer);
                    layer.confirm('您的订单支付成功！', {
                        btn: ['确定']
                    }, function(){
                        window.location.replace("{:url('ucenter/order_detail',['id'=>$order.id])}");
                    });
                }
            });
        };
        $("#pay-btn").on("click",function (){
            $(".payment-layer").fadeIn();
            $('#payment-box').fadeIn();
            if(!checkFlag){
                checkFlag = true;
                timer = setInterval(checkOrder,3000);
            }
        });

        $(".payment-close").on("click",function (){
            $(".payment-layer").fadeOut();
            $('#payment-box').fadeOut();
            if(checkFlag){
                clearInterval(timer);
            }
        });
    </script>
    {/if}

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
                <li class="seccess-border">支付方式：{$order.payment.alias_name}</li>
            </ul>
        </div>
    </div>

    {if $order.shipping_type == 2}
    <div class="message-box success-margin">
        <div class="title-payment">
            <span class="delivery-add">订单详细信息</span>
        </div>
        <div class="successfully-center">
            <ul>
                <li>核销码：{$order.shipping_code}</li>
                <li>门店名称：{$order.store.shop_name|default=""}</li>
                <li>手机号码：{$order.store.phone|default=""}</li>
                <li>送货地址：{$order.area_name|default=""} {$order.store.address|default=""}</li>
                <li class="seccess-border">用户附言：{$order.message|default=""}</li>
            </ul>
        </div>
    </div>
    {else}
    <div class="message-box success-margin">
        <div class="title-payment">
            <span class="delivery-add">订单详细信息</span>
        </div>
        <div class="successfully-center">
            <ul>
                <li>收货人名：{$order.accept_name}</li>
                <li>手机号码：{$order.mobile}</li>
                <li>送货地址：{$order.area_name} {$order.address}</li>
                <li class="seccess-border">用户附言：{$order.message}</li>
            </ul>
        </div>
    </div>
    {/if}

</div>
