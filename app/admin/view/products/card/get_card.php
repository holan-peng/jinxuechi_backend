<div class="row content-nav">
    <div class="col-xs-12">
        <ul>
            <li><a href="javascript:;"><i></i>&nbsp;卡密管理</a></li>
            <li><a href="javascript:;">卡密列表</a></li>
        </ul>
    </div>
</div>

<section class="content clearfix">
    <div class="layui-list-box">
        <table class="layui-hide" id="list-box" lay-filter="list-box"></table>
    </div>
</section>

<script type="text/html" id="list-toolbar">
    <div class="layui-btn-container">
        <button lay-event="export" type="button" class="layui-btn layui-btn-sm layui-bg-red"><i class="layui-icon">&#xe67d;</i> 导出excel</button>
    </div>
</script>

<script type="text/html" id="list-bar">
    <a class="layui-btn layui-btn-danger layui-btn-xs" lay-event="del">删除</a>
</script>

<script>
    layui.use(['table','form'], function () {
        var table = layui.table;
        var form = layui.form;

        table.render({
            elem: '#list-box'
            , url: '{:createUrl("get_card")}?id={$id}'
            , toolbar: '#list-toolbar'
            , defaultToolbar: []
            , title: '数据表'
            , cols: [[
                {type: 'checkbox'}
                , {field: 'id', title: 'ID',align:"center",width: 80}
                , {field: 'name', title: '名称',align:"center"}
                , {field: 'content', title: '内容',align:"center"}
                , {field: 'status', title: '发放状态', align: "center", width: 110,templet: function(d){
                    switch (d.status.toString()) {
                        case "1":
                            return "未使用";
                            break;
                        case "2":
                            return "己使用";
                            break;
                        case "3":
                            return "己过期";
                            break;
                        default:
                            return "未知";
                    }
                }}
                , {field: 'create_time', title: '生成时间', width: 180, align: "center"}
                , {fixed: 'right', align: 'center', title: '操作', toolbar: '#list-bar', width: 80}
            ]]
            , page: true
            , id: 'list-table'
            , height: 'full-255'
            // ,limit:30
        });

        //头工具栏事件
        table.on('toolbar(list-box)', function (obj) {
            switch (obj.event) {
                case 'export':
                    window.location.href = '{:createUrl("export")}?id={$id}';
                    break;
            }
        });

        //监听行工具事件
        table.on('tool(list-box)', function (obj) {
            var data = obj.data;
            if (obj.event === 'del') {
                layer.confirm('你确定要删除吗？', function (index) {
                    $.get('{:createUrl("card_delete")}',{
                        id : data.id
                    },function(result){
                        layer.close(index);
                        if(result.code){
                            obj.del();
                        }else{
                            layer.msg(result.msg,{ icon : 2 });
                        }
                    },"json");
                });
            }
        });

    });
</script>
