<div class="row content-nav">
    <div class="col-xs-12">
        <ul>
            <li><a href="javascript:;"><i></i>&nbsp;订单管理</a></li>
            <li><a href="javascript:;">批量发货</a></li>
        </ul>
    </div>
</div>

<div class="layui-fluid" id="search-box">
    <div class="layui-card">
        <div class="layui-card-body" style="padding-bottom: 2px;">
            <blockquote class="layui-elem-quote" style="border-left: 5px solid #3c8dbc; font-size: 14px; background-color: #eee;">
                <p>批量发货注意事项：</p>
                <p>1. 请先下载发货模板填写订单号、物流公司、物流单号等信息（物流公司必须存在，可在商品->配送管理->物流列表里查看），物流单号不可写成E+22的科学计数法。</p>
                <p>2. 如果订单未发货成功的订单，可下载<a style="color: #ff0000">失败记录</a>查看详细的失败原因，修改后在次上传发货。</p>
                <p>3. 发货订单数据建议控制在500条内,支持csv、xls、xlsx等文件，文件大小请控制在2M内。</p>
                <p style="padding-top: 10px;">
                    <a href="{$download}" class="layui-btn layui-btn-danger" target="_blank">下载模板</a>
                    <a id="uploadfiy" href="javascript:;" class="layui-btn layui-btn-normal">批量发货</a>
                </p>
            </blockquote>
        </div>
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
    {{#  if(d.order_total != d.success_total){ }}
    <a class="layui-btn layui-btn-xs layui-btn-danger" lay-event="export">失败记录</a>
    {{#  } }}
</script>

<script>
    layui.use(['table','form','upload'], function () {
        var table = layui.table;
        var form = layui.form;
        var upload = layui.upload;

        upload.render({
            elem: '#uploadfiy'
            ,url: '{:createUrl("upload")}'
            ,exts: "csv|xls|xlsx"
            ,done: function(res){
                if(res.code == 0){

                }else{
                    layer.msg(res.msg,{ icon : 2 });
                }
            }
            ,error: function(){
                layer.msg("调用上传接口失败，请稍后在试。",{ icon : 2 });
            }
        });

        table.render({
            elem: '#list-box'
            , url: '{:createUrl("index")}'
            , toolbar: '#list-toolbar'
            , defaultToolbar: []
            , title: '数据表'
            , cols: [[
                {type: 'checkbox'}
                , {field: 'order_sn', title: '发货号',align:'center'}
                , {field: 'order_total', title: '发货订单数',width:280,align:'center'}
                , {field: 'success_total', title: '发货成功订单数',width:280,align:'center'}
                , {field: 'create_time', title: '创建时间',width:180,align:'center'}
                , {fixed: 'right', align: 'center', title: '操作', toolbar: '#list-bar', width: 90}
            ]]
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
            if (obj.event === 'export') {
                window.location.href = '{:createUrl("export")}?id='+data.id;
            }
        });

    });
</script>





