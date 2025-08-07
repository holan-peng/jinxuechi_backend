<!-- list -->
<div class="title-textbox">
    <a href="/">首页</a>&nbsp;<em>/</em>
    <a href="{:url('ucenter/index')}">会员中心</a>&nbsp;<em>/</em>
    <a>我的收藏</a>
</div>

<!-- 会员 -->
<div class="member-container clear">
    {include file="common/ucenter_menu" /}
    <div class="member-sideright">
        <!-- 我的收藏 -->
        <div class="order-container">
            <div class="obder-bg"><span class="morder-title">我的收藏</span></div>
            <div class="morder-center">
                <table cellspacing="0" cellpadding="0" class="morder-table">
                    <tr>
                        <th width="570">商品</th>
                        <th width="160">单价/元</th>
                        <th width="175">收藏时间</th>
                        <th width="165">操作</th>
                    </tr>
                    {volist name="data" id="vo" empty="$empty"}
                    <tr>
                        <td><a href="{:url('goods/view')}" target="_blank">{$vo.title}</a> </td>
                        <td>¥ {$vo.sell_price}</td>
                        <td>{$vo.add_time|date="Y-m-d H:i:s"}</td>
                        <td>
                            <a href="javascript:;" data-href="{:url('collect',['id'=>$vo.favorite_id])}">取消关注</a>
                            <em class="range"></em>
                            <a class="mqnu-btn" href="{:url('goods/view')}" target="_blank">去购买</a>
                        </td>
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
<script type="text/javascript">
    layui.use("layer",function(){
        var layer = layui.layer;
        $('[data-href]').on("click",function (){
            if($(this).is("on")) return ;
            var that = $(this);
            var url = $(this).attr("data-href");
            $(this).addClass("on");
            $.get(url,function (result){
                if(result.status){
                    layer.msg(result.info,{ icon : 1, time:3000 },function (){
                        window.location.reload();
                    });
                }else{
                    layer.msg(result.info,{ icon : 2 });
                    that.removeClass("on");
                }
            },"json");
        });
    });
</script>
