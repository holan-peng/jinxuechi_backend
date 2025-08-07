<!-- list -->
<div class="title-textbox">
    <a href="/">首页</a>&nbsp;<em>/</em>
    <a href="{:url('ucenter/index')}">会员中心</a>&nbsp;<em>/</em>
    <a>在线充值</a>
</div>

<!-- 会员 -->
<div class="member-container clear">
    {include file="common/ucenter_menu" /}
    <div class="member-sideright">
        <div class="order-container">
            <div class="obder-bg"><span class="morder-title">在线充值</span></div>
            <div class="return-goods-table">
                <form action="{:url('ucenter/pay')}" method="post" id="theForm">
                    <table cellspacing="0" cellpadding="0">
                        <tr>
                            <th>充值金额：</th>
                            <td>
                                <span class="text-mess-center"><input class="text-mess-input" type="text" name="account" value="100" /></span>
                                <span class="money">请输入充值的金额</span>
                            </td>
                        </tr>
                        <tr>
                            <th>充值方式：</th>
                            <td>
                                {if !empty($payment)}
                                {volist name="payment" id="vo"}
                                <div><label class="bel-margin"><input class="radio-select-btn" type="radio" name="payment_id" value="{$vo.code}" {if $i==1}checked="checked"{/if}>{$vo.alias_name}</label></div>
                                {/volist}
                                {/if}
                            </td>
                        </tr>
                        <tr class="text-seat">
                            <th></th>
                            <td>
                                <p class="reason-margin"><a class="ask-btn" href="javascript:;">提交</a></p>
                            </td>
                        </tr>
                    </table>
                </form>
            </div>

            <div class="payment-layer"></div>
            <div id="payment-box">
                <div>
                    <div class="fa fa-times payment-close"></div>
                    <div class="payment-name">微信支付</div>
                    <div class="qr-wrapper">
                        <div id="qr-code" class="qr-code">
                            <img src="">
                        </div>
                    </div>
                    <div class="payment-tips">您在支付完成后，请勿关闭此页面<br>程序将自动跳转</div>
                </div>
            </div>

            {if !empty($data)}
            <div class="morder-center">
                <table cellspacing="0" cellpadding="0" class="morder-table">
                    <tr style="border-top:1px solid #ccc;">
                        <th width="267">订单号</th>
                        <th width="150">支付方式</th>
                        <th width="255">充值金额</th>
                        <th width="100">充值状态</th>
                        <th width="208">生成时间</th>
                    </tr>
                    {volist name="data" id="item"}
                    <tr>
                        <td>{$item.order_no}</td>
                        <td>{$item.payment_name}</td>
                        <td>{$item.order_amount}</td>
                        <td>{if $item.status == 1}充值成功{else}充值失败{/if}</td>
                        <td>{$item.create_time|date="Y-m-d H:i:s"}</td>
                    </tr>
                    {/volist}
                </table>
            </div>
            <div class="page-wrap">
                {$page|raw}
            </div>
            {/if}
        </div>
    </div>
</div>
<script typ="text/javascript">
    layui.use("layer",function(){
        var layer = layui.layer;

        var checkFlag = false;
        var timer = null;
        var order_id = 0;
        var checkOrder = function (){
            if(order_id <= 0){
                return false;
            }
            $.post('{:createUrl("ucenter/check_pay")}',{ id: order_id },function (res){
                if(res.status == 2){
                    clearInterval(timer);
                }else if(res.status == 1){
                    clearInterval(timer);
                    layer.confirm('您的订单支付成功！', {
                        btn: ['确定']
                    }, function(){
                        window.location.reload();
                    });
                }
            });
        };

        $(".payment-close").on("click",function (){
            $(".payment-layer").fadeOut();
            $('#payment-box').fadeOut();
            if(checkFlag){
                clearInterval(timer);
            }
        });

        $(".ask-btn").on("click",function (){
            var num = parseInt($('[name="account"]').val());
            if(num <= 0 || $('[name="account"]').val() == ''){
                layer.msg("请输入金额",{ icon : 2 });
                return false;
            }

            if(!$('[name="payment_id"]').is(":checked")){
                layer.msg("请选择支付方式",{ icon : 2 });
                return false;
            }

            if($('[name="payment_id"]:checked').val() == 'wechat-qrcode'){
                $.post($("#theForm").attr("action"),$("#theForm").serialize(),function (res){
                    order_id = res.data.id;
                    $("#qr-code img").attr("src",res.data.url);
                    $(".payment-layer").fadeIn();
                    $('#payment-box').fadeIn();
                    if(!checkFlag){
                        checkFlag = true;
                        timer = setInterval(checkOrder,3000);
                    }
                },"json");

                return false;
            }else{
                $("#theForm").submit();
            }

        });

    });
</script>