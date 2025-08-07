<!-- list -->
<div class="title-textbox">
    <a href="/">首页</a>&nbsp;<em>/</em>
    <a href="{:url('single/view',['id'=>$data['id']])}">{$data.title}</a>
</div>

<div class="member-container clear">
    <div class="help-support">
        <div class="member-sideleft">
            <div class="help-title"><span class="help-ico">帮助中心</span></div>
            <div class="m-box">
                {if !empty($footer)}
                {volist name="footer" id="item"}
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
        <div class="order-container">
            <div class="obder-bg"><span class="morder-title">{$data.title|raw}</span></div>
            <div class="logistics-box">
                {$data.content|raw}
            </div>
        </div>
    </div>
</div>

