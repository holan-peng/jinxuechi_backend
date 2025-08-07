<div class="card-banner"></div>

<div class="card-box clear">

    <div class="cart-setp">

        <div class="cart-setp-box">

            <div class="setp-line-box active">
                <span>1</span>
                <span>卡券校验</span>
            </div>
            <div class="setp-line-box active">
                <span>2</span>
                <span>兑换礼品</span>
            </div>
            <div class="setp-line-box active">
                <span>3</span>
                <span>收货信息</span>
            </div>
            <div class="setp-line-box active">
                <span>4</span>
                <span>完成提货</span>
            </div>

        </div>

    </div>

    <div>
        <div style="float: left; width:100%; height: 20px;"></div>
        <div class="template-wrap-box">
            <table class="layui-table">
                <colgroup>
                    <col>
                    <col width="200">
                    <col width="150">
                    <col width="150">
                </colgroup>
                <thead>
                <tr>
                    <th style="text-align: center;">商品名称</th>
                    <th style="text-align: center;">规格</th>
                    <th style="text-align: center;">销售价格</th>
                    <th style="text-align: center;">小计</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td style="text-align: center;">{$order.goods_info.title|default=""}</td>
                    <td style="text-align: center;">{$order.goods_info.attr|default=""}</td>
                    <td style="text-align: center;">{$order.goods_info.sell_price|default=""}</td>
                    <td style="text-align: center;">￥0.00</td>
                </tr>
                </tbody>
            </table>

            <div style="float: left; width:100%; height: 20px;"></div>

            <table class="layui-table">
                <colgroup>
                    <col width="200">
                    <col>
                </colgroup>
                <thead>
                <tr>
                    <th colspan="4" style="text-align: left;">订单信息</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td style="text-align: left;">订单编号</td>
                    <td style="text-align: left;">{$order.order_no|default=""}</td>
                </tr>
                <tr>
                    <td style="text-align: left;">订单金额</td>
                    <td style="text-align: left;">{$order.order_amount|default=""}</td>
                </tr>
                <tr>
                    <td style="text-align: left;">是否发货</td>
                    <td style="text-align: left;">{if isset($order.delivery_status) && $order.delivery_status == 1}己发货{else}未发货{/if}</td>
                </tr>
                {if isset($order.delivery_status) && $order.delivery_status == 1}
                <tr>
                    <td style="text-align: left;">物流单号</td>
                    <td style="text-align: left;">{$order.distribution_code|default=""}</td>
                </tr>
                {/if}
                <tr>
                    <td style="text-align: left;">下单时间</td>
                    <td style="text-align: left;">{$order.create_time|date="Y-m-d H:i:s"}</td>
                </tr>
                <tr>
                    <td style="text-align: left;">订单编号</td>
                    <td style="text-align: left;">{$order.order_no|default=""}</td>
                </tr>
                </tbody>
            </table>

            <div style="float: left; width:100%; height: 10px;"></div>

            <table class="layui-table">
                <colgroup>
                    <col width="200">
                    <col>
                </colgroup>
                <thead>
                <tr>
                    <th colspan="4" style="text-align: left;">用户信息</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td style="text-align: left;">收货人姓名</td>
                    <td style="text-align: left;">{$order.accept_name|default=""}</td>
                </tr>
                <tr>
                    <td style="text-align: left;">手机</td>
                    <td style="text-align: left;">{$order.mobile|default=""}</td>
                </tr>
                <tr>
                    <td style="text-align: left;">收货地址</td>
                    <td style="text-align: left;">{$order.area_name|default=""} {$order.address|default=""}</td>
                </tr>

                </tbody>
            </table>

            <div style="float: left; width:100%; height: 10px;"></div>
        </div>
    </div>

</div>

<script type="text/javascript">
    layui.use(["layer","form"],function () {
        var layer = layui.layer;
        var form = layui.form;

    });
</script>
