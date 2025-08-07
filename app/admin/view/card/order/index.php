<div class="row content-nav">
    <div class="col-xs-12">
        <ul>
            <li><a href="javascript:;"><i></i>&nbsp;卡劵管理</a></li>
            <li><a href="javascript:;">订单列表</a></li>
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
        <button lay-event="refresh" type="button" class="layui-btn layui-btn-sm layui-bg-red"><i class="layui-icon">&#xe9aa;</i> 刷新</button>
    </div>
</script>

<script type="text/html" id="list-bar">
    <a class="layui-btn layui-btn-xs layui-bg-gray" lay-event="detail">物流</a>
    <a class="layui-btn layui-btn-xs layui-btn-normal" lay-event="detail">详情</a>
    <a class="layui-btn layui-btn-danger layui-btn-xs" lay-event="del">删除</a>
</script>


<script>
    layui.use(['table','form'], function () {
        var table = layui.table;
        var form = layui.form;

        table.render({
            elem: '#list-box'
            , url: '{:createUrl("index")}'
            , toolbar: '#list-toolbar'
            , defaultToolbar: []
            , title: '数据表'
            , cols: [[
                {type: 'checkbox'}
                , {field: 'id', title: 'ID',align:"center",width: 80}
                , {field: 'order_no', title: '订单号',align:"center"}
                , {field: 'username', title: '会员名称',align:"center"}
                , {field: 'distribution_status', title: '发货状态',align:"center",templet: function (res) {
                    if(res.distribution_status == 0){
                        return "未发货";
                    }

                    return "己发货";
                }}
                , {field: 'status', title: '订单状态',align:"center",templet: function (res) {
                    switch (res.status.toString()) {
                        case "1":
                            return "用户下单";
                        case "2":
                            return "己发货";
                        case "3":
                            return "取消订单";
                        case "4":
                            return "作废订单";
                        case "5":
                            return "订单完成";
                    }
                }}
                , {field: 'create_time', title: '下单时间', width: 180, align: "center"}
                , {fixed: 'right', align: 'center', title: '操作', templet: function(res){
                        var str = '';
                        if(res.distribution_status == 1 && res.distribution_code != ''){
                            str += '<a class="layui-btn layui-btn-xs layui-btn-warm" lay-event="logistics">物流</a>';
                        }else{
                            str += '<a class="layui-btn layui-btn-xs layui-bg-gray">物流</a>';
                        }

                        str += '<a class="layui-btn layui-btn-xs" lay-event="detail">详情</a>\n' +
                            '<a class="layui-btn layui-btn-danger layui-btn-xs" lay-event="del">删除</a>'
                        return str;
                    }, width: 160}
            ]]
            , page: true
            , id: 'list-table'
            , height: 'full-255'
            // ,limit:30
        });

        //头工具栏事件
        table.on('toolbar(list-box)', function (obj) {
            switch (obj.event) {
                case 'url':
                    window.location.href = "{:createUrl('editor')}";
                    break;
                case 'refresh':
                    window.location.reload();
                    break;
            }
        });

        //监听行工具事件
        table.on('tool(list-box)', function (obj) {
            var data = obj.data;
            if (obj.event === 'del') {
                layer.confirm('你确定要删除吗？', function (index) {
                    $.get('{:createUrl("delete")}',{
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
            } else if(obj.event == "detail"){
                window.location.href = '{:createUrl("detail")}?id='+data.id;
            }else if(obj.event == 'logistics'){
                layer.open({
                    type: 2,
                    title: '物流查询',
                    shadeClose: true,
                    shade: 0.3,
                    area: ['60%', '58%'],
                    content: '{:createUrl("express")}?id='+data.id
                });
            }
        });

    });
</script>


