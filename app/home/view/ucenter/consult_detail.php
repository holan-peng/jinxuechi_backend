<!-- list -->
<div class="title-textbox">
    <a href="/">首页</a>&nbsp;<em>/</em>
    <a href="{:url('ucenter/index')}">会员中心</a>&nbsp;<em>/</em>
    <a>咨询详情</a>
</div>

<!-- 会员 -->
<div class="member-container clear">
    {include file="common/ucenter_menu" /}
    <div class="member-sideright">
        <!-- 添加咨询 -->
        <div class="order-container">
            <div class="obder-bg">
                <span class="morder-title">咨询详情</span>
            </div>
            <div class="add-suggestions-box">

                <div class="add-sugg-cent">
                    <div class="sugge-text">商品标题：{$data.title}</div>
                    <div class="sugge-cent">{$data.content|raw}</div>
                </div>

                {volist name="data['children']" id="vo"}
                <div class="add-sugg-cent">
                    <div class="sugge-text sugg-bg">管理员回复：</div>
                    <div class="sugge-cent">{$vo.content|raw}</div>
                </div>
                {/volist}

            </div>
        </div>
    </div>
</div>

