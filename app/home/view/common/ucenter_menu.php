<div class="member-sideleft">
    <div class="m-title">会员中心</div>
    <div class="m-box">
        {volist name="ucenter_menu" id="menu"}
        <div class="member-text">
            <div class="home-t">{$menu.name}</div>
            <div class="homt-c">
                <ul>
                    {volist name="menu['children']" id="item"}
                    <li><a href="{$item.url}" {if in_array($Request.action,$item.active)}class="bestow"{/if}>{$item.name}</a></li>
                    {/volist}
                </ul>
            </div>
        </div>
        {/volist}

    </div>
</div>