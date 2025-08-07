<div class="nonentity-wrap">
    <div class="nonentity-container">
        <div class="nonent-center">
            <span class="nonent-ico">{if !empty($title)}{$title}{else}您访问的内容不存在！{/if}</span>
        </div>
        <div class="nonent-text">
            {if !empty($content)}
            <p>{$content}</p>
            {else}
            <p>你可以：</p>
            <p>1.检查刚才的输入；或者到<a href="{:url('article/index')}">帮助中心</a>寻求帮助；</p>
            <p>2.去其他地方逛逛： <a href="/">网站首页</a> <a href="{:url('ucenter/order')}">我的订单</a><a href="{:url('cart/index')}">我的购物车</a></p>
            {/if}
        </div>
    </div>
</div>