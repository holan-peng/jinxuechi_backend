<!-- list -->
<div class="title-textbox">
    <a href="/">首页</a>&nbsp;<em>/</em>
    <a href="{:url('ucenter/index')}">会员中心</a>&nbsp;<em>/</em>
    <a>佣金结算</a>
</div>

<!-- 会员 -->
<div class="member-container clear">
    {include file="common/ucenter_menu" /}
    <div class="member-sideright">

        <div class="order-container">
            <div class="obder-bg"><span class="morder-title">佣金结算</span></div>
            <div class="return-goods-table">
                <form action="" method="post" id="theForm">
                    <table cellspacing="0" cellpadding="0">
                        <tr>
                            <th>可结算佣金：</th>
                            <td>
                                ￥{:G("users.spread_amount")} 元
                            </td>
                        </tr>
                        <tr>
                            <th>所在地址：</th>
                            <td>
                                <select class="withdr-select" name="bank_type">
                                    {volist name="data['bank']" id="vo"}
                                    <option value="{$vo}">{$vo}</option>
                                    {/volist}
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th>持卡人：</th>
                            <td>
                                <span class="text-mess-center">
                                    <input class="text-mess-input" type="text" name="name" />
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>卡号：</th>
                            <td>
                                <span class="text-mess-center">
                                    <input class="text-mess-input" type="text" name="code" />
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>提现金额：</th>
                            <td>
                                <span class="text-mess-center">
                                    <input class="text-mess-input" type="text" name="price" />
                                </span>
                            </td>
                        </tr>
                        <tr class="text-seat">
                            <th></th>
                            <td>
                                <p class="reason-margin">
                                    <a class="ask-btn" href="javascript:;">提交</a>
                                </p>
                            </td>
                        </tr>
                    </table>
                </form>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    layui.use(["layer"],function (){
        var layer = layui.layer;

        $(".ask-btn").on("click",function (){
            if($(this).is("on")){
                return false;
            }

            var that = $(this);
            $(this).addClass("on");
            var index = layer.load(1, { shade: [0.2,'#fff'] });
            $.post("{:url('settlement')}",$("#theForm").serialize(),function (result){
                if(result.status){
                    layer.msg(result.info,{ icon : 1, time : 3000 },function (){
                        window.location.reload();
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
