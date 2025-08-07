<link rel="stylesheet" href="{__SYSTEM_PATH__}/js/layui/css/dropdown.css">
<div class="row content-nav">
    <div class="col-xs-12">
        <ul>
            <li><a href="javascript:;"><i></i>&nbsp;记录管理</a></li>
            <li><a href="javascript:;">评价列表</a></li>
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
    <button class="layui-btn layui-btn-xs layui-btn-danger lay-dropdown">
        <span>操作</span>
        <i class="layui-icon layui-icon-triangle-d"></i>
    </button>
</script>

<script>
    layui.config({
        base: "{__SYSTEM_PATH__}/js/layui/extend/"
    }).use(['table','form','dropdown'], function () {
        var table = layui.table;
        var form = layui.form;
        var dropdown = layui.dropdown;

        table.render({
            elem: '#list-box'
            , url: '{:createUrl("index")}'
            , toolbar: '#list-toolbar'
            , defaultToolbar: []
            , title: '数据表'
            , cols: [[
                {type: 'checkbox'}
                , {field: 'type', title: '类型',width:120,align:"center"}
                , {field: 'send_name', title: '发送者',width:140,align:"center"}
                , {field: 'to_name', title: '接收者',width:140,align:"center"}
                , {field: 'content', title: '内容',templet: function(res){
                        switch(res.type){
                            case "text":
                                return "<span>"+res.content+"</span>";
                            case "image":
                                return "<span><img src='"+res.content+"' style='max-width:30px; max-height:30px;'></span>";
                            case "goods":
                                return "<span>商品推送</span>";
                            case "order":
                                return "<span>订单推送</span>";
                        }
                    }}
                , {field:'is_read', title:'是否己读', width:120,align:"center",templet: function(res){
                        switch(res.is_read){
                            case 0:
                                return "<span>未读</span>";
                            case 1:
                                return "<span style='color:green;'>己读</span>";
                        }
                    }}
                , {field: 'format_create_time', title: '发送时间', width: 180, align: "center"}
                , {fixed: 'right', align: 'center', title: '操作', toolbar: '#list-bar', width: 110}
            ]]
            , done: function (res) {
                dropdown.suite(".lay-dropdown",{
                    align:'right',
                    menus: [
                        {layIcon: 'layui-icon-delete', txt: '删除', event:'del'}
                    ]
                });
            }
            , page: true
            , id: 'list-table'
            , height: 'full-255'
            // ,limit:30
        });

        //头工具栏事件
        table.on('toolbar(list-box)', function (obj) {
            switch (obj.event) {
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
            } else if (obj.event === 'edit') {
                window.location.href = '{:createUrl("editor")}?id='+data.id;
            }
        });


    });
</script>





