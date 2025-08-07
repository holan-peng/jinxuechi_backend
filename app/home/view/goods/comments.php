{__NOLAYOUT__}
<div class="estimate-box">
    <div class="estimate-title">全部评价</div>
    <div class="estimate-cent">
        {if !empty($data)}
        {volist name="data" id="vo"}
        <div class="criticism-container clear">
            <div class="commentary-left">
                <div class="statement-comm">{$vo.contents|raw}</div>
                <div class="review-date">{$vo.comment_time|date="Y-m-d H:i:s"}</div>
                {if !empty($vo.reply_content)}
                <div class="administrator-reply">
                    <div class="admi-title">管理员回复： </div>
                    <div class="admi-text">
                        <div>{$vo.reply_content|raw}</div>
                        <div class="response-comm">{$vo.reply_time|date="Y-m-d H:i:s"}</div>
                    </div>
                </div>
                {/if}
            </div>
            <div class="commentary-right">
                <div class="review-picture"><img src="{$vo.avatar}" alt="" /></div>
                <div class="grade-box">
                    <div>{$vo.username}</div>
                    <span class="gold">{$vo.group_name}</span>
                </div>
            </div>
        </div>
        {/volist}
        {else}
        <div style="text-align: center; padding: 20px 0; font-size: 14px;">{$empty}</div>
        {/if}
    </div>
</div>
<div class="page-wrap evaluate-page clear">
    {$page|raw}
</div>