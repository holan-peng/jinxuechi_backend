<!-- list -->
<div class="title-textbox">
    <a href="/">首页</a>&nbsp;<em>/</em>
    {volist name="nav" id="vo"}
    <a href="{$vo.url}">{$vo.title}</a>&nbsp;{if !$vo.last}<em>/</em>{/if}
    {/volist}
</div>

<div class="member-container clear">
    <div class="help-support">
        <div class="member-sideleft">
            <div class="help-title"><span class="help-ico">帮助中心</span></div>
            <div class="m-box">
                {if !empty($article_menu)}
                {volist name="article_menu" id="item"}
                <div class="member-text">
                    <div class="home-t">{$item.title}</div>
                    <div class="homt-c">
                        <ul>
                            {if !empty($item)}
                            {volist name="item['children']" id="v"}
                            <li><a href="{$v.url}">{$v.title}</a></li>
                            {/volist}
                            {/if}
                        </ul>
                    </div>
                </div>
                {/volist}
                {/if}
            </div>
        </div>
    </div>
    <div class="member-sideright">
        <!-- 帮助中心 -->
        <div class="order-container">
            <div class="obder-bg"><span class="morder-title">{$article_category.title}</span></div>
            <div class="common-problem-box">
                <ul>
                    {if !empty($data)}
                    {volist name="data" id="item"}
                    <li><a href="{$item.url}">{$item.title}</a><span>{$item.time}</span></li>
                    {/volist}
                    {else}
                    <li style="text-align: center;font-size: 15px;margin-top: 10px;">暂无内容</li>
                    {/if}
                </ul>
            </div>
        </div>
        <div class="page-wrap">{$page|raw}</div>
    </div>
</div>

