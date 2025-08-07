<div class="row content-nav">
    <div class="col-xs-12">
        <ul>
            <li><a href="javascript:;"><i></i>&nbsp;门店管理</a></li>
            <li><a href="javascript:;">申请列表</a></li>
        </ul>
    </div>
</div>

<section class="content clearfix">
    <div class="layui-list-box">
        <table class="layui-hide" id="list-box" lay-filter="list-box"></table>
    </div>
</section>

<div class="" id="modal" style="display:none">
<form action="" class="layui-form layui-form-pane">
    <div class="layui-form-item" pane>
        <label class="layui-form-label">申请人</label>
        <div class="layui-input-block">
            <input type="text" name="realname" value="" class="layui-input">
        </div>
    </div>
    <div class="layui-form-item" pane>
        <label class="layui-form-label">电话</label>
        <div class="layui-input-block">
            <input type="text" name="mobile" value="" class="layui-input" lay-verify="required|phone">
        </div>
    </div>
    <div class="layui-form-item" pane>
        <label class="layui-form-label">门店名称</label>
        <div class="layui-input-block">
            <input type="text" name="shop_name" value="" class="layui-input" lay-verify="required">
        </div>
    </div>
    <div class="layui-form-item" pane>
        <label class="layui-form-label">门店地址</label>
        <div class="layui-input-block">
        <input type="text" name="address" value="" class="layui-input" lay-verify="required">
        </div>
    </div>
    <div class="layui-form-item" pane>
        <label class="layui-form-label">门店简介</label>
        <div class="layui-input-block">
            <textarea name="intro" placeholder="请输入内容" class="layui-textarea"></textarea>
        </div>
    </div>
    <div class="layui-form-item" pane>
        <label class="layui-form-label">是否通过</label>
        <div class="layui-input-block">
        <input type="radio" name="passed" value="0" title="不通过" checked>
        <input type="radio" name="passed" value="1" title="通过">
        </div>
    </div>

</form>

</div>





<script type="text/html" id="list-toolbar">
    <div class="layui-btn-container">
        <button lay-event="url" type="button" class="layui-btn layui-btn-sm layui-bg-light-blue"><i class="layui-icon">&#xe61f;</i> 添加</button>
        <button lay-event="refresh" type="button" class="layui-btn layui-btn-sm layui-bg-red"><i class="layui-icon">&#xe9aa;</i> 刷新</button>
    </div>
</script>



<script type="text/html" id="list-bar">
    <a class="layui-btn layui-btn-xs" lay-event="edit">编辑</a>
    <!-- <a class="layui-btn layui-btn-xs layui-btn-danger" lay-event="del">删除</a> -->
</script>

<script>
    layui.use(['table','form'], function () {
        var table = layui.table;
        var form = layui.form;

        table.render({
            elem: '#list-box'
            , url: '{:createUrl("apply")}'
            , toolbar: '#list-toolbar'
            , defaultToolbar: []
            , title: '数据表'
            , cols: [[
                {field: 'id', title: 'ID',align: "center"}
                ,{field: 'realname', title: '申请人',align: "center"}
                ,{field: 'mobile', title: '电话',align: "center"}
                ,{field: 'shop_name', title: '门店名称',align: "center"}
                , {field: 'status', title: '状态',align: "center",width:220}
                // , {field: 'status', title: '状态', width: 110,templet: '#checkboxTpl',align:"center"}
                , {field: 'create_time', title: '申请时间',width:180, align: "center"}
                , {fixed: 'right', align: 'center', title: '操作', toolbar: '#list-bar', width: 120}
            ]]
            , page: true
            , height: 'full-200'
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
            } else if (obj.event === 'edit') {
                // window.location.href = "{:createUrl('editor')}?id="+data.id;
                layer.open({
                    type:2,
                    // content:$('#modal')
                    content:"{:createUrl('applyEdit')}?id="+obj.data.id,
                    area:["50%","75%"],
                    end:function(){
                        location.reload()
                    }
                })
            }
        });

        //监听锁定操作
        form.on('checkbox(status-filter)', function(obj){
            var that = this;
            $.get('{:createUrl("field")}',{
                name : that.name,
                value : (obj.elem.checked ? 0 : 1),
                id : that.value
            },function (result){
                if(!result.code){
                    layer.msg(result.msg,{ icon : 2 });
                }
            },"json");
        });
    });
</script>