<!-- list -->
<div class="title-textbox">
    <a href="/">首页</a>&nbsp;<em>/</em>
    <a href="{:url('ucenter/index')}">会员中心</a>
    <a>我的推广</a>
</div>

<!-- 会员 -->
<div class="member-container clear">
    {include file="common/ucenter_menu" /}
    <div class="member-sideright">
        <div class="user-information">
            <div class="user-messages-tit">我的推广</div>
            <div class="user-messages-box clear">
                <div class="user-sculpture">
                    <img src="{$qrcode}" alt="" />
                </div>
                <div class="info-user">
                    <ul>
                        <li>一、推广时，可以使用左侧二维码来推广。</li>
                        <li>二、本网站任何一个连接只要添加上参数 u={:G("users.id")} 即可推广</li>
                        <li>三、网址后面如果带 ? 则以 & 拼接链接</li>
                        <li>例：{:createUrl('goods/view',["id"=>1,"u"=>G("users.id")],true,true)}</li>
                        <li>例：{:createUrl('index/index',["u"=>G("users.id")],true,true)}</li>
                    </ul>
                </div>
            </div>
            <div class="treat-member">
                <ul>
                    <li>可提现佣金：{:G("users.spread_amount")}<em>|</em></li>
                    <li>昨日收益：{$yesterday_amount}<em>|</em></li>
                    <li>累积己提：{$amount_count}</li>
                </ul>
            </div>
        </div>
        <!-- 我的订单 -->

    </div>
</div>