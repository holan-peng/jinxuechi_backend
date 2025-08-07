<!-- list -->
<div class="title-textbox">
    <a href="/">首页</a>&nbsp;<em>/</em>
    <a href="{:url('ucenter/index')}">会员中心</a>&nbsp;<em>/</em>
    <a>交易记录</a>
</div>

<!-- 会员 -->
<div class="member-container clear">
    {include file="common/ucenter_menu" /}
    <div class="member-sideright">
        <!-- 交易记录 -->
        <div class="order-container">
            <div class="obder-bg"><span class="morder-title">交易记录</span></div>
            <div class="morder-center">
                <table cellspacing="0" cellpadding="0" class="morder-table">
                    <tr>
                        <th width="435">说明</th>
                        <th width="120">类型</th>
                        <th width="250">余额</th>
                        <th width="175">时间</th>
                    </tr>
                    {volist name="data" id="vo" empty="$empty"}
                    <tr>
                        <td>{$vo.description}</td>
                        <td>
                            {if $vo.action == 3}
                                退款
                            {else}
                                {if $vo.operation==0}充值{else}提现{/if}
                            {/if}
                        </td>
                        <td>{$vo.amount} 元</td>
                        <td>{$vo.create_time|date="Y-m-d H:i:s"}</td>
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

