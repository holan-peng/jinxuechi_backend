<!-- list -->
<div class="title-textbox">
    <a href="/">首页</a>&nbsp;<em>/</em>
    <a href="">搜索结果</a>
</div>

<div class="list-good-wrap">

    <div class="sort-wrap">
        <ul>
            <li><a href="{:url('search/index')}?keywords={$keywords}">默认排序</a></li>
            <li class="before-arrow"><span {if $order == 'asc' && $sort=='price'}class="arrow-ico"{/if}><a href="{:url('search/index',['sort'=>'price','order'=>$order])}&keywords={$keywords}">价格</a></span></li>
            <li class="before-arrow"><span {if $order == 'asc' && $sort=='salt'}class="arrow-ico"{/if}><a href="{:url('search/index',['sort'=>'salt','order'=>$order])}&keywords={$keywords}">销量</a></span></li>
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
                        <em class="pro-tit"><a class="list-title" href="{$vo.url}">{$vo.title}</a></em>
                        <p class="price-text">￥{$vo.sell_price}</p>
                    </div>
                    <div class="wares-center">
                        <span class="sold">已售 {$vo.sale}</span>
                        <em class="exist">已有 <a href="{$vo.url}#comment-list">{$vo.comment_count}</a> 人评价</em>
                    </div>
                    </li>
                    {/volist}
                </ul>
            </div>
            {/if}
            <div class="goods-page clear">{$page}</div>
        </div>
    </div>
</div>