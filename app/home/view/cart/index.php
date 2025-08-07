<!-- 商品列表 -->
<div class="cart-center-wrap">
    <div class="title-textbox">
        <a href="/">首页</a>&nbsp;<em>/</em>
        <a href="{:url('cart/index')}">我的购物车</a>
    </div>
    <div class="shopping-cart-flows">
        <ul>
            <li class="fc1"><span class="fcolor-color">1</span><em>我的购物车</em></li>
            <li class="flows-context2"><span>2</span><em>确认订单信息</em></li>
            <li class="flows-context3"><span>3</span><em>订购完成</em></li>
        </ul>
    </div>


    <form id="cartForm" action="{:url('order/confirm')}" method="post">
        <div class="payment-container" id="cart-box">
            {if !empty($order.promotion_explain)}
            <div class="promotion-wrap">
                <p>恭喜，您的订单已经满足了以下优惠活动！</p>
                <p>{$order.promotion_explain}</p>
            </div>
            {/if}
            <div class="payment-table">
                <table width='100%' cellspacing="0" cellpadding="0">
                    <tr>
                        <th width="90"><input type="checkbox" name="all"></th>
                        <th width="90">商品</th>
                        <th width="">名称</th>
                        <th width="138">数量</th>
                        <th width="145">单价</th>
                        <th width="148">小计</th>
                        <th width="123">操作</th>
                    </tr>
                    {if !empty($data)}
                    {volist name="data" id="item"}
                    <tr>
                        <td>
                            <input type="checkbox" name="id[]" value="{$item.id}">
                        </td>
                        <td>
                            <a href="{:createUrl('goods/view',['id'=>$item.goods_id])}"><img src="{$item.photo}" style='width:90px;margin-left:10px;' alt="" /></a>
                        </td>
                        <td>
                            <a class="color-blue" href="{:createUrl('goods/view',['id'=>$item.goods_id])}">
                                <p>{$item.title}</p>{if !empty($item.attr)}&nbsp;<span class="color-gray">{$item.attr}</span>{/if}
                            </a>
                        </td>
                        <td>
                            <div class="regulation-center regulat-margin" data-id="{$item.goods_id}" data-skuid="{$item.product_id}">
                                <div class="regu-input">
                                    <input class="input-regula" type="text" value="{$item.goods_nums}" placeholder="1" />
                                </div>
                                <div class="regu-submit">
                                    <span class="plus-sign-btn"></span>
                                    <span class="redu-sign-btn"></span>
                                </div>
                            </div>
                        </td>
                        <td>￥{$item.price}</td>
                        <td>￥{$item.price * $item.goods_nums}</td>
                        <td><a class='cart-delete' href="javascript:;" data-href="{:url('cart/delete',['id'=>$item.id])}">删除</a></td>
                    </tr>
                    {/volist}
                    {else}
                    <tr>
                        <td colspan="7">购物车为空，您可以去<a href="/" style="color: red;">首页</a>逛逛</td>
                    </tr>
                    {/if}
                </table>
            </div>
            {if !empty($data)}
            <div class="amount-payable">
                <div class="amount-center">
                    <div class="meet-tit">应付总额：</div>
                    <div class="meet-cent">
                        <span class="summ-rmb">￥</span>
                        <span class="summ-rmb" id="cart-total">0.00</span>
                    </div>
                </div>
            </div>
            {/if}
        </div>
        {if !empty($data)}
        <div class="information-cart clear">
            <div class="payment-submit">
                <a class="cancel-btn" href="{:url('home/index')}">继续购物</a>
                <a class="ask-btn" href="javascript:;">立即结算</a>
            </div>
        </div>
        {/if}
    </form>
</div>
<script type="text/javascript">
    layui.use("layer",function (){
        $(".ask-btn").on("click",function (){
            if($('[name="id[]"]:checked').size() <= 0){
                layer.msg("请选择需要结算的商品",{ icon : 2 });
                return false;
            }

            $("#cartForm").submit();
            return false;
        });

        var sumTotal = function (){
            var m = [];
            $(".payment-table tr:not(.payment-table tr:first-child)").each(function (index){
                if($('[name="id[]"]',this).is(":checked")){
                    m.push(parseFloat($("td:eq(5)",this).html().replace(/￥/g,"")));
                }
            });

            var sum = 0;
            for(var i=0; i<m.length; i++){
                sum += parseFloat(m[i]);
            }

            $("#cart-total").html(sum.toFixed(2));
        };

        var subtotal = function (obj){
            var total = parseFloat($("td:eq(4)",obj).html().replace(/￥/g,"")) * parseInt($("td:eq(3) input",obj).val());
            $("td:eq(5)",obj).html("￥"+total.toFixed(2))
            getCart();
        };

        $(document).on("click",'[name="id[]"]',function (){
            sumTotal();
        });

        $(document).on("click",'[name="all"]',function (){
            $('[name="id[]"]').prop("checked",$(this).is(":checked"));
            sumTotal();
        });

        $(document).on("click",".plus-sign-btn",function (){
            var pt = $(this).parent().parent();
            var num = parseInt($(".input-regula",pt).val()) + 1;
            $.post("{:url('change')}",{ 'id' : pt.attr("data-id"), 'sku_id' : pt.attr('data-skuid'),'num' : num },function (result){
                if(result.status){
                    $(".input-regula",pt).val(num);
                    subtotal(pt.parent().parent());
                }else{
                    layer.msg(result.info,{ icon : 2 });
                }
            },"json");
        });

        $(document).on("click",".redu-sign-btn",function (){
            var pt = $(this).parent().parent();
            var iNum = parseInt($(".input-regula",pt).val());
            if(iNum <= 1){
                return ;
            }

            var num = iNum - 1;
            $.post("{:url('change')}",{ 'id' : pt.attr("data-id"), 'sku_id' : pt.attr('data-skuid'),'num' : num },function (result){
                if(result.status){
                    $(".input-regula",pt).val(num);
                    subtotal(pt.parent().parent());
                }else{
                    layer.msg(result.info,{ icon : 2 });
                }
            },"json");
        });

        $(document).on("blur",".input-regula",function (){
            var num = parseInt($(this).val());
            if(num <= 1){
                return ;
            }

            var pt = $(this).parent().parent();
            $.post("{:url('change')}",{ 'id' : pt.attr("data-id"), 'sku_id' : pt.attr('data-skuid'),'num' : num },function (result){
                if(result.status){
                    $(".input-regula",pt).val(num);
                    subtotal(pt.parent().parent());
                }else{
                    layer.msg(result.info,{ icon : 2 });
                }
            },"json");
        });

        $(document).on("click",".cart-delete",function (){
            var url = $(this).attr("data-href");
            var that = $(this);

            layer.confirm('确定要删除吗？此操作不可以恢复！', {
                btn: ['确认','取消']
            }, function(j){
                layer.close(j);
                var index = layer.load(1, { shade: [0.2,'#fff'] });
                $.get(url,function (result){
                    if(result.status){
                        layer.close(index);
                        $(that).parent().parent().remove();
                        sumTotal();
                        if($(".cart-delete").length <= 0){
                            window.location.reload();
                        }
                    }else{
                        layer.close(index);
                        layer.msg(result.info,{ icon : 2 });
                    }
                },"json");
            }, function(){});
            return false;
        });
    });
</script>