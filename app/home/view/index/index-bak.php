<div class="slider-wrap">
    <div class="swiper-container">
        <div class="swiper-wrapper">
            {if $slider.children}
            {volist name="slider['children']" id="item"}
            <div class="swiper-slide" style="background-image:url({$item.photo}); background-position: center;"><a href="{if empty($item.url)}javascript:;{else}{$item.url}{/if}"></a></div>
            {/volist}
            {/if}
        </div>
        <div class="swiper-pagination"></div>
    </div>
</div>

<div class="welcome-notice">
    <div class="welcome-center">
        <div class="wel-portrait">
            <a href="{:url('ucenter/index')}">
                <img src="{__FRONT_PATH__}/images/portrait-ico.png" alt="" />
            </a>
        </div>
        <div class="wel-sing">
            {if G("users.id")}
            <span>您上次登录时间</span>
            <span>{:G("users.users_last_time")}</span>
            {else}
            <span>欢迎来到商城，请<a href="{:url('users/login')}">登录</a></span>
            <span>还没账号？免费<a href="{:url('users/register')}">注册</a></span>
            {/if}
        </div>
        <div class="wel-novel">
            <a href="{:url('ucenter/index')}">会员中心</a>
            <a href="{:url('ucenter/order')}">我的订单</a>
        </div>
    </div>
    <div class="notice-center">
        <div class="notice-title">商城公告</div>
        <div class="notice-text">
            <ul>
                {if !empty($article)}
                {volist name="article" id="item"}
                <li><a href="{$item.url}" class="list-title">{$item.title}</a></li>
                {/volist}
                {/if}
            </ul>
        </div>
    </div>
</div>

<div class="c-0 clear">
    <div class="d-0 clear">
        {if $ad.children}
        {volist name="ad['children']" id="item"}
        <div class="d-0-box">
            <a href="{if empty($item.url)}javascript:;{else}{$item.url}{/if}"><img src="{$item.photo}" alt="" /></a>
        </div>
        {/volist}
        {/if}
    </div>
</div>

<div class="e-0">
    <div class="e-1">
        <div class="e-t">
            <span>限时秒杀</span>
            <span><a href="{:createUrl('seckill/index')}">更多 ></a></span>
        </div>
        <div class="e-ls">
            {volist name="second" id="vo"}
            <div class="e-box">
                <div class="htumb-image"><a href="{$vo.url}"><img src="{$vo.photo}"></a></div>
                <div class="second-box">
                    <div>
                        <span><a href="{$vo.url}">{$vo.title}</a></span>
                        <span>￥{$vo.sell_price}</span>
                    </div>
                    <div>
                        <span class="time" data-nowTime="{$vo.now_time}" data-startTime="{$vo.start_time}" data-endTime="{$vo.end_time}">
                            <i class="before"></i>
                            <i class="day"></i>
                            <i class="hour"></i>
                            <i class="minute"></i>
                            <i class="second"></i>
                            <i class="after"></i>
                            <i class="tips"></i>
                        </span>
                        <span class="go"><a href="{$vo.url}">去抢</a></span>
                    </div>
                </div>
            </div>
            {/volist}
        </div>
    </div>
</div>
<script>
    $(".time").countdown({
        text: {
            after: {
                "day" : " : ","hour" : " : ", "minute" : " : ","second" : ""
            }
        },
        isStatus: function (status,index){
            isStatusBuy = status;
        }
    });
</script>
{if !empty($channel)}
<div class="recommend-wrap">
{volist name="channel" id="value" key="k"}
    <div class="center-box clear">
        <div class="ititle-bar">
            <div class="ftitle-box">
                <span class="ff">{$k}F</span>
                <span class="fff">{$value.title}</span>
            </div>
            <div class="ptitle-box">
                {if !empty($value.children)}
                    {volist name="value['children']" id="item"}
                    <a href="{$item.url}"><span>{$item.title}</span></a>
                    {/volist}
                {/if}
                <a href="{$value.url}">更多</a>
            </div>
        </div>
        <div class="imainstay-cet clear">
            <div class="imainstay-left">
                <div class="market">
                    {if !empty($value.a.photo)}<a href="{if !empty($value.a.url)}{$value.a.url}{else}javascript:;{/if}"><img src="{$value.a.photo}" alt="" /></a>{/if}
                </div>
            </div>

            <div class="imainstay-right clear">
                <ul class="clear">
                    {if !empty($value.goods)}
                    {volist name="value['goods']" id="v"}
                    <li>
                        <div class="fabric-pic">
                            <a href="{$v.url}"><img class="lazy" src="{__FRONT_PATH_GREY__}" data-original="{$v.photo}" alt="" /></a>
                        </div>
                        <div class="fabric-title">
                            <a href="{$v.url}">{$v.small_title}</a>
                        </div>
                        <div class="fabric-text">
                            <span class="fac-privce">￥{$v.sell_price}</span>
                            <a href="{$v.url}" class="fac-ico"></a>
                        </div>
                    </li>
                    {/volist}
                    {/if}
                </ul>
            </div>
        </div>
    </div>
{/volist}
</div>
{/if}
