<!-- list -->
<div class="title-textbox">
    <a href="/">首页</a>&nbsp;<em>/</em>
    <a href="{:url('ucenter/index')}">会员中心</a>&nbsp;<em>/</em>
    <a>推广统计</a>
</div>
<!-- 会员 -->
<div class="member-container clear">
    {include file="common/ucenter_menu" /}
    <div class="member-sideright">
        <!-- 推广统计 -->
        <div class="order-container">
            <div class="packaging-title">
                <a {if $type == 1}class="called"{/if} href="{:url('promotion_list',['type'=>'1'])}">一级会员</a>
                <a {if $type == 2}class="called"{/if} href="{:url('promotion_list',['type'=>'2'])}">二级会员</a>
            </div>
            <div class="morder-center">
                <table cellspacing="0" cellpadding="0" class="morder-table">
                    <tr>
                        <th width="380">会员昵称</th>
                        <th width="225">订单金额</th>
                        <th width="225">订单数量</th>
                        <th width="210">加入时间</th>
                    </tr>
                    {volist name="data" id="vo" empty="$empty"}
                    <tr>
                        <td>{$vo.username|default=""}</td>
                        <td>{$vo.sum_order_amount|default=""}</td>
                        <td>{$vo.order_count|default=""}</td>
                        <td>{$vo.spread_time|default=""}</td>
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