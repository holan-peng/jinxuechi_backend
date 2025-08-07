<!-- list -->
<div class="title-textbox">
    <a href="/">首页</a>&nbsp;<em>/</em>
    <a href="{:url('ucenter/index')}">会员中心</a>&nbsp;<em>/</em>
    <a>咨询管理</a>
</div>

<!-- 会员 -->
<div class="member-container clear">
    {include file="common/ucenter_menu" /}
    <div class="member-sideright">
        <!-- 咨询管理 -->
        <div class="order-container">
            <div class="obder-bg">
                <span class="morder-title">咨询管理</span>
            </div>
            <div class="morder-center">
                <table cellspacing="0" cellpadding="0" class="morder-table">
                    <tr>
                        <th width="800">商品名称</th>
                        <th width="100">状态</th>
                        <th width="100">时间</th>
                        <th width="80">操作</th>
                    </tr>
                    {volist name="data" id="vo" empty="$empty"}
                    <tr>
                        <td>{$vo.title}</td>
                        <td>{if $vo.status}己回复{else}未回复{/if}</td>
                        <td>{$vo.create_time|date="Y-m-d H:i:s"}</td>
                        <td><a href="{:url('consult_detail',['id'=>$vo.id])}">查看</a></td>
                    </tr>
                    {/volist}
                </table>
            </div>
        </div>
        <div class="page-wrap">
            {$page|raw}
        </div>
    </div>
</div>