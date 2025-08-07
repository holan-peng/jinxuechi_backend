<!-- list -->
<div class="title-textbox">
    <a href="/">首页</a>&nbsp;<em>/</em>
    <a href="{:url('ucenter/index')}">会员中心</a>&nbsp;<em>/</em>
    <a>我的积分</a>
</div>

<!-- 会员 -->
<div class="member-container clear">
    {include file="common/ucenter_menu" /}
    <div class="member-sideright">
        <!-- 我的积分 -->
        <div class="points-container">
            <div class="points-text">我的积分：<span class="color-orage">{:G("users.point")} 积分</span></div>
            <div class="credits-box">
                <a href="{:url('point/index')}" class="credits-btn">积分兑换</a>
                <span class="witt">您可以使用积分兑换商品。</span>
            </div>
        </div>
        <!-- 我的订单 -->
        <div class="order-container">
            <div class="obder-bg"><span class="morder-title">我的积分</span></div>
            <div class="morder-center">
                <table cellspacing="0" cellpadding="0" class="morder-table">
                    <tr>
                        <th width="715">说明</th>
                        <th width="170">积分</th>
                        <th width="195">时间</th>
                    </tr>
                    {volist name="data" id="vo" empty="$empty"}
                    <tr>
                        <td>{$vo.description}</td>
                        <td><span class="color-gree">{$vo.point} 分</span></td>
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
