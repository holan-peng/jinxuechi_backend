<!DOCTYPE html>
<html>
<head>
    <title>{$web_name}{if !empty($web_title)} - {$web_title}{/if}</title>
    <meta charset="UTF-8">
    <meta name="keywords" content="{$web_keywords}" />
    <meta name="description" content="{$web_description}" />
    <link href="{__FRONT_PATH__}/layui/css/layui.css" rel="stylesheet" type="text/css"/>
    <link href="{__FRONT_PATH__}/Swiper/swiper.min.css" rel="stylesheet" type="text/css"/>
    <link href="{__FRONT_PATH__}/css/style.css" rel="stylesheet" type="text/css"/>
    <link href="{__FRONT_PATH__}/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css"/>
    <script src="{__FRONT_PATH__}/js/jquery.min.js" type="text/javascript"></script>
    <script src="{__FRONT_PATH__}/js/lazyload.min.js" type="text/javascript"></script>
    <script src="{__FRONT_PATH__}/Swiper/swiper.min.js" type="text/javascript"></script>
    <script src="{__FRONT_PATH__}/js/jquery.elevateZoom.min.js" type="text/javascript"></script>
    <script src="{__FRONT_PATH__}/layui/layui.js" type="text/javascript"></script>
    <script src="{__FRONT_PATH__}/js/countdown.js" type="text/javascript"></script>
    <script src="{__FRONT_PATH__}/js/common.js" type="text/javascript"></script>
</head>
<body>

<!-- 顶部 -->
<div class="top-wrap">
    <div class="top-container">
        <div class="top-left">
            <ul>
                {if !empty($web_qrcode.qrcode_wechat)}
                <li>
                    <a href="javascript:;">公众号商城</a>
                    <div class="top-dropdown"><img src="{$web_qrcode.qrcode_wechat}" alt="" /></div>
                </li>
                {/if}
                {if !empty($web_qrcode.qrcode_mini)}
                <li>
                    <a href="javascript:;">小程序商城</a>
                    <div class="top-dropdown"><img src="{$web_qrcode.qrcode_mini}" alt="" /></div>
                </li>
                {/if}
            </ul>
        </div>
        <div class="top-right">
            <ul>
                {if G("users.id")}
                <li><a href="{:url('ucenter/index')}">欢迎回来，{:G("users.username")}</a></li>
                <li><a href="{:url('users/logout')}">退出</a></li>
                {else}
                <li><a href="{:url('users/login')}">登录</a></li>
                <li><a href="{:url('users/register')}">注册</a></li>
                {/if}
                <li><a href="{:url('ucenter/index')}">会员中心</a></li>
                <li><a href="{:url('ucenter/order')}">我的订单</a></li>
                <li><a href="{:url('ucenter/recharge')}">我的充值</a></li>
                <li><a href="{:url('card/index')}">卡劵兑换</a></li>
            </ul>
        </div>
    </div>
</div>

<!-- 头部 -->
<div class="header-wrap">
    <!--<h1 id="logo"><a href="/"><img src="{:G('web_logo')}" alt="" /></a></h1>-->
    <div class="header-right">
        <div class="search-container">
            <form id="searchForm" action="{:url('search/index')}" method="get">
                <div class="header-search">
                    <input class="search-input" type="text" name="keywords" autocomplete="off" value="{if !empty($keywords)}{$keywords}{/if}" placeholder="请输入关键字" />
                </div>
                <div class="search-btn">
                    <input class="search-input-btn" type="button" value="" />
                </div>
            </form>
        </div>
    </div>
</div>
<script type="text/javascript">
    layui.use(["layer"],function (){
        $(".search-input-btn").on("click",function (){
            var keywords = $.trim($('.search-input').val());
            if(keywords.length <= 0) {
                layer.msg("请填写搜索关键词");
                return false;
            }

            $("#searchForm").submit();
        });
    });
</script>

<!-- 导航 -->
<div class="navigation-wrap">
    <div class="product-categories">
        <div class="categories-title">全部商品分类</div>
        <!-- 二级菜单 -->
        <div class="categories-drop{if $Request.controller != 'Index'} category-menu-box{/if}">
            <!-- 左侧 -->
            <div class="assortment-box">
                {if !empty($products_category)}
                {volist name="products_category" id="cat"}
                <div class="wares-cent">
                    <div class="wares-title">
                        <div class="wartCcenDot">
                            <a href="{$cat.url}">{$cat.title}</a>
                        </div>
                    </div>
                    <div class="carte-combobox">
                        <div class="taxonomy-left">
                            {if !empty($cat.children)}
                            {volist name="cat['children']" id="vo"}
                            <div class="sorts-box">
                                <div class="s-title"><a href="{$vo.url}">{$vo.title}&nbsp;&gt;</a></div>
                                <div class="s-cent clear">
                                    {if !empty($vo.children)}
                                    {volist name="vo['children']" id="v"}
                                    <a href="{$v.url}">{$v.title}</a>
                                    {/volist}
                                    {/if}
                                </div>
                            </div>
                            {/volist}
                            {/if}
                        </div>
                    </div>
                </div>
                {/volist}
                {/if}
            </div>
        </div>
    </div>
    <div class="nav-wrap">
        <ul>
            <li><a {if request()->controller(true) == 'index' && request()->action(true) == 'index'}class="active"{/if} href="/">首页</a></li>
            {volist name="web_top_nav" id="item"}
            <li><a {if $item.active}class="active"{/if} href="{$item.url}" {if $item.target}target="_blank"{/if}>{$item.name}</a></li>
            {/volist}
        </ul>
    </div>
    <div class="navright-cart">
        <div class="ico-cart"></div>
        <div class="settlement-cart">
            <a class="nav-settcart" href="{:url('cart/index')}">￥0.00</a>
            <div class="shopping-drop">
                <span class="sdot-ico"></span>
                <div class="drop-down"></div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    var getCart = function (){
        $.get("{:url('ajax/get_cart')}",function(result){
            if(result.status){
                $(".nav-settcart").html("￥"+result.data.total);
                $(".drop-down").html(result.data.content);
            }
        },"json");
    };

    getCart();
</script>

{__CONTENT__}

<!-- 尾部 -->
<div class="footer-wrap">
    <div class="footer-container">
        <div class="footer-text-center">
            <ul>
                <li class="ft-ico">
                    <span class="ensure-tit">正品保障</span>
                    <p>正品行货 放心选购</p>
                </li>
                <li class="ft-ico ft-ico-2">
                    <span class="ensure-tit">担保交易</span>
                    <p>支付宝担保，交易更安全</p>
                </li>
                <li class="ft-ico ft-ico-3">
                    <span class="ensure-tit">无忧退货</span>
                    <p>7+15无理由退换货</p>
                </li>
                <li class="ft-ico ft-ico-4">
                    <span class="ensure-tit">真品货源</span>
                    <p>正品，优质，放心</p>
                </li>
            </ul>
        </div>
        <div class="footer-center">
            {if !empty($footer)}
            {volist name="footer" id="item"}
            <div class="footer-box">
                <p>{$item.title}</p>
                {if !empty($item)}
                {volist name="item['children']" id="v"}
                <span><a href="{$v.url}">{$v.title}</a></span>
                {/volist}
                {/if}
            </div>
            {/volist}
            {/if}
            {if !empty($web_qrcode.qrcode_mini)}
            <div class="footer-box">
                <p>小程序商城</p>
                <span><img style="width: 88px; height: 88px;" src="{$web_qrcode.qrcode_mini}" alt="" /></span>
            </div>
            {/if}
            {if !empty($web_qrcode.qrcode_wechat)}
            <div class="footer-box">
                <p>公众号商城</p>
                <span><img style="width: 88px; height: 88px;" src="{$web_qrcode.qrcode_wechat}" alt="" /></span>
            </div>
            {/if}
        </div>
        <div class="copy-box">
            <span>{$web_copyright|default=""}</span>
            {if isset($copyright_info.is_pc) && $copyright_info.is_pc==1}
            {if !empty($copyright_info.icp)}&nbsp;&nbsp;<span>备案信息：<a target="_blank" href="https://beian.miit.gov.cn/">{$copyright_info.icp|default=''}</a></span>{/if}
            {if !empty($copyright_info.gov_record)}&nbsp;&nbsp;<span class="gov-icon"><a target="_blank" href="{$copyright_info.gov_link|default=''}">公安备案：{$copyright_info.gov_record|default=''}</a></span>{/if}
            {if !empty($copyright_info.supervision_url)}&nbsp;&nbsp;<span>{$copyright_info.supervision_url|default=''}</span>{/if}
            {/if}
        </div>
    </div>
</div>

</body>
</html>
