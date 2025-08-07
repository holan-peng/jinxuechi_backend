<!-- 商品列表 -->
<div class="cart-center-wrap">
    <div class="title-textbox">
        <a href="/">首页</a>&nbsp;<em>/</em>
        <a>确认订单</a>
    </div>

    <div class="shopping-cart-flows">
        <ul>
            <li class="fc1"><span class="fcolor-color">1</span><em>我的购物车</em></li>
            <li class="fc2"><span class="fcolor-color">2</span><em>确认订单信息</em></li>
            <li class="flows-context3"><span>3</span><em>订购完成</em></li>
        </ul>
    </div>
    <form action="" method="post" id="theForm">
        {volist name="formData" id="vo"}
        <input type="hidden" name="{$key|raw}" value="{$vo}">
        {/volist}
        <div class="message-box">
            <div class="title-payment">
                <div class="tb-l">
                    <span class="delivery-add">确认收货地址</span>
                    <a href="javascript:;" data-href="{:url('ucenter/address_editor')}" class="other-add address-editor">使用其它地址</a>
                </div>
            </div>
            <div class="take-delivery">
                {volist name="$order['address']['list']" id="item"}
                <div><label for="address-{$item.id}"><input id="address-{$item.id}" class="radio-select-btn" type="radio" name="address_id" value="{$item.id}" {if !empty($order.address.default.id) && $order.address.default.id == $item.id}checked{/if} />{$item.name} {$item.tel} {$item.address}</label><a href="javascript:;" data-href="{:url('ucenter/address_editor',['id'=>$item.id])}" class="edit-btn address-editor">[ 编辑 ]</a></div>
                {/volist}
            </div>
        </div>
        {if $order.is_shipping}
        <div class="message-box">
            <div class="title-payment">
                <div class="tb-l">
                    <span class="delivery-add">到店自提</span>
                </div>
            </div>
            <div class="take-delivery">
                {volist name="$order['store']" id="item"}
                <div><label for="store-{$item.id}"><input id="store-{$item.id}" class="radio-select-btn" type="radio" name="store_id" value="{$item.id}" />{$item.name} {$item.tel} {$item.address}</label></div>
                {/volist}
            </div>
        </div>
        {/if}

        <div class="message-box">
            <div class="title-payment">
                <div class="tb-l">
                    <span class="delivery-add">选择支付方式</span>
                </div>
            </div>
            <div class="take-delivery">
                {volist name="payment" id="item"}
                {if $item.code=='balance'}
                    <div><label><input class="radio-select-btn" type="radio" name="payment" value="{$item.code}" />{$item.alias_name}（<i>可用余额: ￥{$order.users_price}元</i>）</label></div>
                {else}
                    <div><label><input class="radio-select-btn" type="radio" name="payment" value="{$item.code}" />{$item.alias_name}</label></div>
                {/if}
                {/volist}
            </div>
        </div>

        <div class="payment-container">
            {if !empty($order.promotion_explain)}
            <div class="promotion-wrap">
                <p>恭喜，您的订单已经满足了以下优惠活动！</p>
                <p>{$order.promotion_explain}</p>
            </div>
            {/if}
            <div class="payment-table">
                <table width='100%' cellspacing="0" cellpadding="0">
                    <tr>
                        <th width="90">商品</th>
                        <th width="">名称</th>
                        <th width="138">数量</th>
                        <th width="145">单价</th>
                        <th width="148">小计</th>
                    </tr>
                    {if !empty($order.item)}
                    {volist name="order['item']" id="item"}
                    <tr>
                        <td>
                            <a href="{:createUrl('goods/view',['id'=>$item.goods_id])}"><img src="{$item.thumb_image}" style='width:90px;margin-left:10px;' alt="" /></a>
                        </td>
                        <td>
                            <a class="color-blue" href="{:createUrl('goods/view',['id'=>$item.goods_id])}">
                                <p>{$item.title}</p>
                                {if !empty($item.goods_array)}
                                {volist name="item['goods_array']" id="goods_array"}
                                <span class="color-gray">{$goods_array.name}：{$goods_array.value}</span> &nbsp;&nbsp;
                                {/volist}
                                {/if}
                            </a>
                        </td>
                        <td>{$item.goods_nums}</td>
                        <td>￥{$item.sell_price}</td>
                        <td>￥{$item.sell_price * $item.goods_nums}</td>
                    </tr>
                    {/volist}
                    {/if}
                </table>
            </div>
            {if !empty($order.bonus)}
            <div class="bonus">
                <div class="bonus-right">
                    <div class="bonus-text">优惠劵：</div>
                    <div class="bonus-select">
                        <select name="bonus_id">
                            <option value="">请选择优惠劵</option>
                            {volist name="order['bonus']" id="bonus"}
                            <option value="{$bonus.id}">{$bonus.name} - {$bonus.condition}</option>
                            {/volist}
                        </select>
                    </div>
                </div>
            </div>
            {/if}
            <div class="payment-total" id="pay-order-box">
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
            </div>
        </div>

        <div class="information-cart clear">
            <div class="confirm-order-left">
                <div class="note">
                    <span class="the-information">订单备注信息：</span>
                    <span class="the-infor-input"><input type="text" class="the-msg" name="remarks" /></span>
                </div>
            </div>

            <div class="payment-submit">
                <a class="cancel-btn" href="/">继续购物</a>
                <a class="ask-btn" id="order-button" href="javascript:;">下一步</a>
            </div>
        </div>
    </form>
</div>
<script type="text/javascript">
    layui.use(["layer","form"],function (){
        var layer = layui.layer;
        var form = layui.form;

        $('[name="payment"]').first().attr("checked","checked");

        $('[name="address_id"]').on("click",function (){
            if(!$('[name="address_id"]').is(":checked")){
                return false;
            }

            if(!$('[name="payment"]').is(":checked")){
                return false;
            }

            $('[name="store_id"]').removeAttr("checked");
            $('[name="shipping_type"]').val("1");
            $.post('{:url("change")}',$("#theForm").serialize(),function(result){
                if(result.status){
                    $("#pay-order-box").html(result.data);
                }
            },"json");
        });

        $('[name="store_id"]').on("click",function (){
            if(!$('[name="store_id"]').is(":checked")){
                return false;
            }

            if(!$('[name="payment"]').is(":checked")){
                return false;
            }

            $('[name="address_id"]').removeAttr("checked");
            $('[name="shipping_type"]').val("2");
            $.post('{:url("change")}',$("#theForm").serialize(),function(result){
                if(result.status){
                    $("#pay-order-box").html(result.data);
                }
            },"json");
        });

        $('[name="bonus_id"]').on("change",function (){
            $.post('{:url("change")}',$("#theForm").serialize(),function(result){
                if(result.status){
                    $("#pay-order-box").html(result.data);
                }
            },"json");
        });

        var resultOrderData = function(data){
            switch (data.pay+"") {
                case "0":
                case "2":
                case "99":
                    window.location.replace(data.url);
                    break;

            }
        };

        $("#order-button").on("click",function (){
            var that = $(this);
            var shipping_type = parseInt($('[name="shipping_type"]').val());

            if(shipping_type == 2){
                if(!$('[name="store_id"]').is(":checked")){
                    layer.msg("请选择自提地址！",{ icon : 2 });
                    return false;
                }
            }else{
                if(!$('[name="address_id"]').is(":checked")){
                    layer.msg("请选择收货地址！",{ icon : 2 });
                    return false;
                }
            }

            if(!$('[name="payment"]').is(":checked")){
                layer.msg("请选择支付方式！",{ icon : 2 });
                return false;
            }

            $(that).css({ "background" : "#ccc" }).addClass("on");
            var index = layer.load(1, { shade: [0.2,'#fff'] });
            $.post('{:url("done")}',$("#theForm").serialize(),function(result){
                if(result.status){
                    resultOrderData(result.data);
                }else{
                    layer.close(index);
                    $(that).removeAttr("style").removeClass("on");
                    layer.msg(result.info,{ icon : 2 });
                }
            },"json");
        });

        form.on('select(province-filter)', function(data){
            if(data.value == ""){
                return true;
            }

            $.get("{:url('ajax/get_area')}",{
                "id" : data.value
            },function (result){
                if(result.status){
                    $('[name="city"]').html(result.data);
                    $('[name="area"]').html('<option value="">请选择</option>');
                    layui.form.render();
                }else{
                    layer.msg(result.info,{ icon : 2 });
                }
            },"json");
        });

        form.on('select(city-filter)', function(data){
            if(data.value == ""){
                return true;
            }

            $.get("{:url('ajax/get_area')}",{
                "id" : data.value
            },function (result){
                if(result.status){
                    $('[name="area"]').html(result.data);
                    layui.form.render();
                }else{
                    layer.msg(result.info,{ icon : 2 });
                }
            },"json");
        });

        form.on('submit(layui-submit-filter)', function (data) {
            var index = layer.load(1, { shade: [0.2,'#fff'] });
            $.post('{:url("ucenter/address_update")}', data.field, function (result) {
                if(result.status){
                    layer.msg(result.info,{ time : 3000, icon : 1 },function (){
                        window.location.reload();
                    });
                }else{
                    layer.close(index);
                    layer.msg(result.info,{ icon :2 });
                }
            }, "json");
            return false;
        });

        $(".address-editor").on("click",function (){
            var url = $(this).attr("data-href");
            $.get(url,function (result){
                layer.open({
                    type: 1,
                    title: '编辑地址',
                    skin: 'layui-layer-rim',
                    area: ['850px', '500px'],
                    content: result.data
                });
                form.render();
            });

        });

    });
</script>