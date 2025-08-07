<!-- list -->
<div class="title-textbox">
    <a href="/">首页</a>&nbsp;<em>/</em>
    {volist name="nav" id="item"}
    <a href="{:url('category/index',['id'=>$item.id])}">{$item.title}</a>{if $i != count($nav)}<em>/</em>{/if}
    {/volist}
</div>

<div class="list-good-wrap">

    <div class="sort-wrap">
        <ul>
            <li><a href="{:url('category/index',['id'=>$category.id])}">默认排序</a></li>
            <li class="before-arrow"><span {if $order == 'asc' && $sort=='price'}class="arrow-ico"{/if}><a href="{:url('category/index',['sort'=>'price','order'=>$order,'id'=>$category.id])}">价格</a></span></li>
            <li class="before-arrow"><span {if $order == 'asc' && $sort=='salt'}class="arrow-ico"{/if}><a href="{:url('category/index',['sort'=>'salt','order'=>$order,'id'=>$category.id])}">销量</a></span></li>
        </ul>
    </div>
    <div class="list-good-container clear">
        <div class="list-goods-left">
            <div class="sales-ranking-tit">销量排行</div>
            <div class="sales-ranking-text">
                <ul>
                    {if !empty($salt)}
                    {volist name="salt" id="value"}
                    <li>
                        <span><a href="{$value.url}"><img src="{$value.thumb}" alt="" /></a></span>
                        <p class="price-text">￥{$value.sell_price}</p>
                        <em class="pro-tit"><a href="{$value.url}" class="list-title">{$value.title}</a></em>
                    </li>
                    {/volist}
                    {/if}
                </ul>
            </div>
        </div>
        <div class="list-goods-right">
            {if !empty($data)}
            <div class="list-wares clear">
                <ul>
                    {volist name="data" id="vo"}
                    <li>
                    <div class="wares-box">
                        <span><a href="{$vo.url}"><img class="lazy" src="{__FRONT_PATH_GREY__}" data-original="{$vo.photo}" alt="" /></a></span>
                        <em class="pro-tit"><a href="{$vo.url}" class="list-title">{$vo.title}</a></em>
                        <p class="price-text">￥{$vo.sell_price}</p>
                    </div>
                    <div class="wares-center">
                        <span class="sold">已售 {$vo.sale} 件</span>
                        <em class="exist">已有 <a href="{$vo.url}#comment-list">{$vo.comment_count}</a> 人评价</em>
                    </div>
                    </li>
                    {/volist}
                </ul>
            </div>
            {else}
            <div style="text-align: center;font-size: 16px;margin-top: 25px;">暂无内容</div>
            {/if}
            <div class="goods-page clear">{$page|raw}</div>
        </div>
    </div>
</div>