<!-- list -->
<div class="title-textbox">
    <a href="/">首页</a>&nbsp;<em>/</em>
    <a href="{:url('ucenter/index')}">会员中心</a>&nbsp;<em>/</em>
    <a>我的建议</a>
</div>

<!-- 会员 -->
<div class="member-container clear">
    {include file="common/ucenter_menu" /}
    <div class="member-sideright">
        <div class="order-container">
            <div class="obder-bg">
                <span class="morder-title">我的建议</span>
                <a href="javascript:;" class="add-prop suggest-editor" data-href="{:url('suggest_editor')}">添加建议</a>
            </div>
            <div class="morder-center">
                <table cellspacing="0" cellpadding="0" class="morder-table">
                    <tr>
                        <th width="800">标题</th>
                        <th width="100">状态</th>
                        <th width="100">时间</th>
                        <th width="80">操作</th>
                    </tr>
                    {volist name="data" id="vo" empty="$empty"}
                    <tr>
                        <td>{$vo.title}</td>
                        <td>{if $vo.status}己回复{else}未回复{/if}</td>
                        <td>{$vo.create_time|date="Y-m-d H:i:s"}</td>
                        <td><a href="{:url('suggest_detail',['id'=>$vo.id])}">查看</a></td>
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
    layui.use(["layer","form"],function () {
        var layer = layui.layer;
        var form = layui.form;

        form.on('submit(layui-submit-filter)', function (data) {
            var index = layer.load(1, { shade: [0.2,'#fff'] });
            $.post('{:url("suggest_update")}', data.field, function (result) {
                if(result.status){
                    layer.msg(result.info,{ time : 3000, icon : 1 },function (){
                        window.location.reload();
                    });
                }else{
                    layer.close(index);
                    layer.msg(result.info,{ icon :2 });
                }
            }, "json");
            return false;
        });

        $(".suggest-editor").on("click", function () {
            var url = $(this).attr("data-href");
            $.get(url, function (result) {
                layer.open({
                    type: 1,
                    title: '编辑内容',
                    skin: 'layui-layer-rim',
                    area: ['850px', '300px'],
                    content: result.data
                });
                form.render();
            });
        });

    });
</script>