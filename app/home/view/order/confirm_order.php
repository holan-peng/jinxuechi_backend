{__NOLAYOUT__}
<div class="summation-container">
    <div class="shopping-together">
        <div class="together-left">商品总额：</div>
        <div class="together-right">
            <span class="insignia-rmb">￥</span>
            <span class="insignia-rmb" id="real-amount">{$order.real_amount}</span>
        </div>
    </div>

    {if !empty($order.real_point)}
    <div class="shopping-together">
        <div class="together-left">消耗积分：</div>
        <div class="together-right">
            <span class="insignia-rmb">-{$order.real_point}<i style="font-weight: normal; font-style: normal; font-size: 13px;"> 积分</i></span>
        </div>
    </div>
    {/if}

    {if !empty($order.promotions)}
    <div class="shopping-together">
        <div class="together-left">订单优惠：</div>
        <div class="together-right">
            <span class="insignia-rmb">-{$order.promotions}</span>
        </div>
    </div>
    {/if}

    {if !empty($order.discount)}
    <div class="shopping-together">
        <div class="together-left">订单折扣：</div>
        <div class="together-right">
            <span class="insignia-rmb">-{$order.discount}</span>
        </div>
    </div>
    {/if}

    {if !empty($order.point)}
    <div class="shopping-together">
        <div class="together-left">赠送积分：</div>
        <div class="together-right">
            <span class="insignia-rmb">+{$order.point}</span>
        </div>
    </div>
    {/if}

    {if !empty($order.exp)}
    <div class="shopping-together">
        <div class="together-left">赠送经验：</div>
        <div class="together-right">
            <span class="insignia-rmb">+{$order.exp}</span>
        </div>
    </div>
    {/if}

    {if !empty($order.real_point)}
    <div class="shopping-together">
        <div class="together-left">积分支付：</div>
        <div class="together-right">
            <span class="insignia-rmb">-{$order.real_point}</span>
        </div>
    </div>
    {/if}

    <div class="shopping-together">
        <div class="together-left">运费：</div>
        <div class="together-right">
            <span class="insignia-rmb" id="real-freight">+{$order.real_freight}</span>
        </div>
    </div>
</div>
<div class="summation-box">
    <div class="summation-container">
        <div class="shopping-together">
            <div class="together-left meet-size">应付总额：</div>
            <div class="together-right">
                <span class="summ-rmb">￥</span>
                <span class="summ-rmb" id="order-amount">{$order.order_amount}</span>
            </div>
        </div>
    </div>
</div>