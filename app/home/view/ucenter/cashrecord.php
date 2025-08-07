<!-- list -->
<div class="title-textbox">
    <a href="/">首页</a>&nbsp;<em>/</em>
    <a href="{:url('ucenter/index')}">会员中心</a>&nbsp;<em>/</em>
    <a>提现记录</a>
</div>

<!-- 会员 -->
<div class="member-container clear">
    {include file="common/ucenter_menu" /}
    <div class="member-sideright">
        <!-- 提现记录 -->
        <div class="order-container">
            <div class="morder-box  tit-bg"><span class="morder-title">提现记录</span></div>
            <div class="morder-center">
                <table cellspacing="0" cellpadding="0" class="morder-table">
                    <tr>
                        <th width="435">说明</th>
                        <th width="125">结算金额</th>
                        <th width="160">提现状态</th>
                        <th width="180">申请时间</th>
                        <th width="180">结算时间</th>
                    </tr>
                    {volist name="data" id="vo" empty="$empty"}
                    <tr>
                        <td>{$vo.msg|default="己处理"}</td>
                        <td>￥{$vo.price|default=""}</td>
                        <td>{$vo.status|default=""}</td>
                        <td>{$vo.create_time|default=""}</td>
                        <td>{$vo.update_time|default=""}</td>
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