<!-- list -->
<div class="title-textbox">
    <a href="/">首页</a>&nbsp;<em>/</em>
    <a href="{:url('ucenter/index')}">会员中心</a>&nbsp;<em>/</em>
    <a>建议详情</a>
</div>

<!-- 会员 -->
<div class="member-container clear">
    {include file="common/ucenter_menu" /}
    <div class="member-sideright">
        <div class="order-container">
            <div class="obder-bg">
                <span class="morder-title">建议详情</span>
            </div>
            <div class="add-suggestions-box">

                <div class="add-sugg-cent">
                    <div class="sugge-text">商品标题：{$data.title}</div>
                    <div class="sugge-cent">{$data.content|raw}</div>
                </div>
                {if !empty($data.reply_content)}
                <div class="add-sugg-cent">
                    <div class="sugge-text sugg-bg">管理员回复：</div>
                    <div class="sugge-cent">{$data.reply_content|raw|default=""}</div>
                </div>
                {/if}
            </div>
        </div>
    </div>
</div>

