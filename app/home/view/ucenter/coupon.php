<!-- list -->
<div class="title-textbox">
    <a href="/">首页</a>&nbsp;<em>/</em>
    <a href="{:url('ucenter/index')}">会员中心</a>&nbsp;<em>/</em>
    <a>优惠劵</a>
</div>
<!-- 会员 -->
<div class="member-container clear">
    {include file="common/ucenter_menu" /}
    <div class="member-sideright">
        <!-- 优惠劵 -->
        <div class="order-container">
            <div class="packaging-title">
                <a {if $type == 1}class="called"{/if} href="{:url('coupon',['type'=>'1'])}">未使用</a>
                <a {if $type == 2}class="called"{/if} href="{:url('coupon',['type'=>'2'])}">己使用/己过期</a>
            </div>
            <div class="morder-center">
                <table cellspacing="0" cellpadding="0" class="morder-table">
                    <tr>
                        <th width="380">名称</th>
                        <th width="225">面额（元）</th>
                        <th width="210">使用条件</th>
                        <th width="225">有效期</th>
                    </tr>
                    {volist name="data" id="vo" empty="$empty"}
                    <tr>
                        <td>{$vo.name|default=""}</td>
                        <td>{$vo.amount|default=""}</td>
                        <td>
                            {if $vo.price > 0}
                            满 {$vo.price|default=""} 元
                            {else}
                            无门槛
                            {/if}
                        </td>
                        <td>{$vo.end_time|default=""}</td>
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