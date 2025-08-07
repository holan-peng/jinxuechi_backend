<!-- list -->
<div class="title-textbox">
    <a href="/">首页</a>&nbsp;<em>/</em>
    <a href="{:createUrl('group/index')}">拼团列表</a>
</div>

<div class="list-good-wrap">

    <div class="sort-wrap">
        <ul>
            <li><a href="{:createUrl('group/index')}">默认排序</a></li>
            <li class="before-arrow"><span {if $order == 'asc' && $sort=='price'}class="arrow-ico"{/if}><a href="{:url('regiment/index',['sort'=>'price','order'=>$order])}">价格</a></span></li>
            <li class="before-arrow"><span {if $order == 'asc' && $sort=='salt'}class="arrow-ico"{/if}><a href="{:url('regiment/index',['sort'=>'salt','order'=>$order])}">销量</a></span></li>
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
                        <div class="group-layer-box">
                            <img src="{$value.url}">
                        </div>
                        <span><a href="javascript:;"><img src="{$value.thumb}" alt="" /></a></span>
                        <p class="price-text">￥{$value.sell_price}</p>
                        <em class="pro-tit"><a href="javascript:;" class="list-title">{$value.title}</a></em>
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
                        <div class="group-layer-box">
                            <img src="{$vo.url}">
                        </div>
                    <div class="wares-box">
                        <span><a href="javascript:;"><img class="lazy" src="{__FRONT_PATH_GREY__}" data-original="{$vo.photo}" alt="" /></a></span>
                        <em class="pro-tit"><a href="javascript:;" class="list-title">{$vo.title}</a></em>
                        <p class="price-text">￥{$vo.sell_price}</p>
                    </div>
                    <div class="wares-center">
                        <span class="sold">已拼团 {$vo.sum_count} 件</span>
                        <em class="exist">已有 <a href="javascript:;">{$vo.comment_count}</a> 人评价</em>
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