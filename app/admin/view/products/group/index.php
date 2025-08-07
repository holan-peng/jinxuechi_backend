<div class="row content-nav">
    <div class="col-xs-12">
        <ul>
            <li><a href="javascript:;"><i></i>&nbsp;拼团管理</a></li>
            <li><a href="javascript:;">拼团列表</a></li>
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
    <a class="layui-btn layui-btn-xs" lay-event="detail">查看</a>
</script>

<script>
layui.use(['table','form'], function () {
    var table = layui.table;
    var dropdown = layui.dropdown;
    var form = layui.form;

    table.render({
        elem: '#list-box'
        , url: '{:createUrl("index")}'
        , toolbar: '#list-toolbar'
        , defaultToolbar: []
        , title: '数据表'
        , cols: [[
                  {type: 'checkbox'}
                , {field: 'id', title: 'ID', width: 80, unresize: true, sort: true,align:"center"}
                , {field:"username",title:"开团团长",width:120,align:"center"}
                , {field:"start_time",title:"开团时间",width:180,align:"center"}
                , {field: 'goods_title', title: '拼团产品'}
                , {field: 'people', title: '几人团',width:100,align:'center',templet: function(res){
                    return res.people+"人";
                }}
                , {field: 'people_count', title: '几人参加', width: 100, align:"center",templet: function(res){
                    return res.people_count + "人";
                }}
                , {field: 'end_time', title: '结束时间', edit:true, width: 180, align:"center"}
                , {field: 'status', title: '状态',width:80,align:'center',templet: function(res){
                    var str = '';
                    if(res.status == 1){
                        str = '进行中';
                    }else if(res.status == 1){
                        str = '已完成';
                    }else{
                        str = '未完成';
                    }
                    return str;
                }}
                , {fixed: 'right', align: 'center', title: '操作', toolbar: '#list-bar', width: 100}
            ]]
        , page: true
        , id: 'list-table'
        , height: 'full-190'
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
        if (obj.event === 'detail') {
            window.location.href = '{:createUrl("detail")}?id='+data.id;
        }
    });

});
</script>





