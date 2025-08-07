<!-- list -->
<div class="title-textbox">
    <a href="/">首页</a>&nbsp;<em>/</em>
    <a href="{:url('ucenter/index')}">会员中心</a>&nbsp;<em>/</em>
    <a>退款详情</a>
</div>

<!-- 会员 -->
<div class="member-container clear">
    {include file="common/ucenter_menu" /}
    <div class="member-sideright">
        <div class="order-container">
            <div class="obder-bg"><span class="morder-title">退款详情</span></div>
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
                    {if !empty($order.order_status)}
                    <tr>
                        <td class="infor-left">订单状态：</td>
                        <td>{$order.order_status}</td>
                    </tr>
                    {/if}
                    <tr>
                        <td class="infor-left">运费：</td>
                        <td>+{$order.real_freight}</td>
                    </tr>
                    <tr>
                        <td class="infor-left">订单金额：</td>
                        <td>{$order.order_amount}</td>
                    </tr>
                    {if !empty($refund.dispose_idea)}
                    <tr>
                        <td class="infor-left">处理结果：</td>
                        <td>{$refund.dispose_idea}</td>
                    </tr>
                    {/if}
                </table>
            </div>
            <div class="return-goods-table applicat-table">
                <form action="" method="post" id="theForm">
                    <table cellspacing="0" cellpadding="0">
                        <tr class="text-top">
                            <th>退款说明：</th>
                            <td>
                                <span class="reason-input">
                                    <textarea class="reason-text" name="message" {if $order.is_refund}disabled{/if}>{$refund.content|raw|default=""}</textarea>
                                </span>
                                <p class="app-mess">必须大于5个字符，小于120个字符</p>
                            </td>
                        </tr>
                        {if !$order.is_refund}
                        <tr class="text-seat">
                            <th></th>
                            <td>
                                <p class="reason-margin">
                                    <input type="hidden" name="id" value="{$order.id}">
                                    <a class="ask-btn" href="javascript:;" id="user-info-btn">提交</a>
                                </p>
                            </td>
                        </tr>
                        {/if}
                    </table>
                </form>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    layui.use(["layer"],function (){
        var layer = layui.layer;

        $("#user-info-btn").on("click",function (){
            if($(this).is("on")){
                return false;
            }

            var that = $(this);
            $(this).addClass("on");
            var index = layer.load(1, { shade: [0.2,'#fff'] });
            $.post("{:url('order_refund')}",$("#theForm").serialize(),function (result){
                if(result.status){
                    layer.msg(result.info,{ icon : 1, time : 3000 },function (){
                        window.location.href = result.data;
                    });
                }else{
                    that.removeClass("on");
                    layer.close(index);
                    layer.msg(result.info,{ icon : 2 });
                }
            },"json");
        });
    });
</script>