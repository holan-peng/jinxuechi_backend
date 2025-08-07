{__NOLAYOUT__}
{if !empty($data)}
<div class="shop-piece">
    {volist name="data" id="item"}
    <div class="piece-center">
        <div class="piece-picture">
            <a href="{:createUrl('goods/view',['id'=>$item.goods_id])}"><img src="{$item.photo}" style='width:55px; height:55px;' alt="" /></a>
        </div>
        <div class="piece-text">
            <span class="pie-title"><a href="{:createUrl('goods/view',['id'=>$item.goods_id])}" class="list-title">{$item.title}</a>{if !empty($item.attr)}&nbsp;<span class="color-gray">{$item.attr}</span>{/if}</span>
            <p class="pie-price">￥{$item.price}</p>
        </div>
    </div>
    {/volist}
</div>
<div class="see-more"><a href="{:url('cart/index')}">查看更多&gt;</a></div>
{else}
<span class='is-empty-cart'>您还没有添加商品哦！</span>
{/if}