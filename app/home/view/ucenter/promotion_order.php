<!-- list -->
<div class="title-textbox">
    <a href="/">首页</a>&nbsp;<em>/</em>
    <a href="{:url('ucenter/index')}">会员中心</a>&nbsp;<em>/</em>
    <a>订单统计</a>
</div>

<!-- 会员 -->
<div class="member-container clear">
    {include file="common/ucenter_menu" /}
    <div class="member-sideright">
        <!-- 订单统计 -->
        <div class="order-container">
            <div class="morder-box  tit-bg"><span class="morder-title">订单统计</span></div>
            <div class="morder-center">
                <table cellspacing="0" cellpadding="0" class="morder-table">
                    <tr>
                        <th width="300">会员昵称</th>
                        <th width="305">订单号</th>
                        <th width="205">返佣</th>
                        <th width="210">下单时间</th>
                    </tr>
                    {volist name="data" id="vo" empty="$empty"}
                    <tr>
                        <td>{$vo.username|default=""}</td>
                        <td>{$vo.order_no|default=""}</td>
                        <td>￥{$vo.amount|default=""}</td>
                        <td>{$vo.order_time|default=""}</td>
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