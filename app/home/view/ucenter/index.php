<!-- list -->
<div class="title-textbox">
    <a href="/">首页</a>&nbsp;<em>/</em>
    <a href="{:url('ucenter/index')}">会员中心</a>
</div>

<!-- 会员 -->
<div class="member-container clear">
    {include file="common/ucenter_menu" /}
    <div class="member-sideright">
        <div class="user-information">
            <div class="user-messages-tit">用户信息</div>
            <div class="user-messages-box clear">
                <div class="user-sculpture"><img src="{__FRONT_PATH__}/images/user-img.gif" alt="" /></div>
                <div class="info-user">
                    <ul>
                        <li>您好，{:G("users.username")} 欢迎回来！上一次登录时间：{:G("users.last_login_time")}</li>
                        <li>我的积分：<span class="color-orage">{:G("users.point")} 积分</span><em class="mline">|</em>经验值：<span class="color-orage">{:G("users.exp")}</span></li>
                        <li>订单交易总数量：{$count} 笔<span class="color-ash"><a href="{:url('ucenter/order')}">进入订单列表</a></span></li>
                        <li>账户余额：<span class="color-black">¥ {:G("users.amount")}</span></li>
                    </ul>
                </div>
            </div>
            <div class="treat-member">
                <ul>
                    <li>待付款：<a href="{:url('order',['type'=>'1'])}">{$order_1}</a><em>|</em></li>
                    <li>待发货：<a href="{:url('order',['type'=>'2'])}">{$order_2}</a><em>|</em></li>
                    <li>待收货：<a href="{:url('order',['type'=>'3'])}">{$order_3}</a><em>|</em></li>
                    <li>待评价：<a href="{:url('order',['type'=>'4'])}">{$order_4}</a><em>|</em></li>
                    <li>己完成：<a href="{:url('order',['type'=>'5'])}">{$order_5}</a></li>
                </ul>
            </div>
        </div>
        <!-- 我的订单 -->
        <div class="order-container">
            <div class="morder-box"><span class="morder-title">我的订单</span></div>
            <div class="morder-center">
                <table cellspacing="0" cellpadding="0" class="morder-table">
                    <tr>
                        <th width="245">订单编号</th>
                        <th width="320">下单日期</th>
                        <th width="225">实付款/元</th>
                        <th width="189">订单状态</th>
                    </tr>
                    {if !empty($order)}
                    {volist name="order" id="vo"}
                    <tr>
                        <td>{$vo.order_no}</td>
                        <td>{$vo.create_time|date="Y-m-d H:i:s"}</td>
                        <td>￥{$vo.order_amount}</td>
                        <td>{$vo.order_status_text}</td>
                    </tr>
                    {/volist}
                    {else}
                    <tr><td colspan="4">暂无内容</td></tr>
                    {/if}
                </table>
            </div>
        </div>
    </div>
</div>