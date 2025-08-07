<!-- list -->
<div class="title-textbox">
    <a href="/">首页</a>&nbsp;<em>/</em>
    <a href="{:url('ucenter/index')}">会员中心</a>&nbsp;<em>/</em>
    <a>我的地址</a>
</div>

<!-- 会员 -->
<div class="member-container clear">
    {include file="common/ucenter_menu" /}
    <div class="member-sideright">
        <!-- 地址管理 -->
        <div class="order-container">
            <div class="obder-bg">
                <span class="morder-title">地址管理</span>
                <a href="javascript:;" class="add-prop address-editor" data-href="{:url('address_editor')}">添加地址</a>
            </div>
            <div class="morder-center">
                <table cellspacing="0" cellpadding="0" class="morder-table">
                    <tr>
                        <th width="115">收货人</th>
                        <th width="130">电话号码</th>
                        <th width="253">所在地址</th>
                        <th width="355">街道地址</th>
                        <th width="120">操作</th>
                    </tr>
                    {if !empty($data)}
                    {volist name="data" id="item"}
                    <tr>
                        <td>{if $item.is_default}<span style="color:red">【√】</span>{/if}{$item.accept_name}</td>
                        <td>{$item.mobile}</td>
                        <td>{$item.area_name}</td>
                        <td>{$item.address}</td>
                        <td>
                            <a class="address-editor" href="javascript:;" data-href="{:url('address_editor',['id'=>$item.id])}">编辑</a>
                            <em class="line"></em>
                            <a class="address-delete" href="javascript:;" data-href="{:url('address_delete',['id'=>$item.id])}">删除</a>
                        </td>
                    </tr>
                    {/volist}
                    {/if}
                </table>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    layui.use(["layer","form"],function (){
        var layer = layui.layer;
        var form = layui.form;

        form.on('select(province-filter)', function(data){
            if(data.value == ""){
                return true;
            }

            $.get("{:url('ajax/get_area')}",{
                "id" : data.value
            },function (result){
                if(result.status){
                    $('[name="city"]').html(result.data);
                    $('[name="area"]').html('<option value="">请选择</option>');
                    layui.form.render();
                }else{
                    layer.msg(result.info,{ icon : 2 });
                }
            },"json");
        });

        form.on('select(city-filter)', function(data){
            if(data.value == ""){
                return true;
            }

            $.get("{:url('ajax/get_area')}",{
                "id" : data.value
            },function (result){
                if(result.status){
                    $('[name="area"]').html(result.data);
                    layui.form.render();
                }else{
                    layer.msg(result.info,{ icon : 2 });
                }
            },"json");
        });

        form.on('submit(layui-submit-filter)', function (data) {
            var index = layer.load(1, { shade: [0.2,'#fff'] });
            $.post('{:url("address_update")}', data.field, function (result) {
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

        $(".address-editor").on("click",function (){
            var url = $(this).attr("data-href");
            $.get(url,function (result){
                layer.open({
                    type: 1,
                    title: '编辑地址',
                    skin: 'layui-layer-rim',
                    area: ['850px', '500px'],
                    content: result.data
                });
                form.render();
            });

        });

        $(".address-delete").on("click",function (){
            var url = $(this).attr('data-href');
            var that = $(this);

            layer.confirm('确定要删除吗？此操作不可以恢复！', {
                btn: ['确认','取消']
            }, function(){
                $.get(url,function(result){
                    if(result.status){
                        layer.msg(result.info,{ icon : 1, time : 3000 });
                        that.parent().parent().remove();
                    }else{
                        layer.msg(result.info,{ icon : 2 });
                    }
                },"json");
            }, function(){});

        });
    });
</script>