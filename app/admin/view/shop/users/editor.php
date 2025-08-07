<div class="row content-nav">
    <div class="col-xs-12">
        <ul>
            <li><a href="javascript:;"><i></i>&nbsp;员工管理</a></li>
            <li><a href="javascript:;">编辑员工</a></li>
        </ul>
    </div>
</div>

<section class="content clearfix">
    <div class="layui-editor-box">
        <div class="layui-tab layui-tab-brief layui-tab-bg layui-tab-content-box">
            <ul class="layui-tab-title">
                <li class="layui-this">基本信息</li>
            </ul>
            <form action="" class="layui-form layui-form-pane">
                <div class="layui-tab-content">
                    <div class="layui-tab-item layui-show">

                        <div class="layui-form-item">
                            <label class="layui-form-label">关联会员</label>
                            <div class="layui-input-inline">
                                <input type="text" id="username" value="{$data.users.username|default=''}" readonly="readonly" placeholder="请选择会员" autocomplete="off" class="layui-input">
                                <input type="hidden" name="user_id" value="{$data.users.user_id|default='0'}">
                            </div>
                            <button type="button" class="layui-btn layui-btn-normal" id="search-users">查找</button>
                        </div>

                        <div class="layui-form-item">
                            <label class="layui-form-label">绑定门店</label>
                            <div class="layui-input-block">
                                <select name="shop_id" lay-verify="required" lay-reqtext="请选择门店">
                                    <option value="">请选择门店</option>
                                    {if !empty($shop)}
                                    {volist name="shop" id="value"}
                                    <option value="{$value.id}"{if !empty($data.shop_id) && $value.id==$data.shop_id} selected{/if}>{$value.shop_name} - {$value.intro}</option>
                                    {/volist}
                                    {/if}
                                </select>
                            </div>
                        </div>

                        <div class="layui-form-item">
                            <label class="layui-form-label">状态</label>
                            <div class="layui-input-block">
                                <input type="radio" name="status" title="开启" value="0" {if empty($data.status) || $data.status==0}checked="checked"{/if}>
                                <input type="radio" name="status" title="关闭" value="1" {if isset($data.status) && $data.status==1}checked="checked"{/if}>
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">指定为店长</label>
                            <div class="layui-input-block">
                                <input type="radio" name="type" title="是" value="2" {if empty($data.type)||$data.type==2}checked="checked"{/if}>
                                <input type="radio" name="type" title="否" value="1" {if isset($data.type) && $data.type==1}checked="checked"{/if}>
                            </div>
                        </div>

                    </div>

                </div>
                <div class="layui-form-item">
                    <div class="layui-input-block">
                        <input type="hidden" name="id" value="{$data.id|default=0}">
                        <button class="layui-btn layui-bg-light-blue" lay-filter="layui-submit-filter" lay-submit="">立即提交</button>
                        <button class="layui-btn layui-btn-primary" type="reset">重置</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<script type="text/javascript">
    function handleUsers(data){
        $("#username").val(data.username);
        $('[name="user_id"]').val(data.id);
    }
    $(function () {
        layui.use(["form", "element",'layer','laydate'], function () {
            var form = layui.form;
            var layer = layui.layer;
            var laydate = layui.laydate;

            laydate.render({
                elem: '#laydate-box'
                ,type: 'time'
                ,range: true
            });

            form.on('select(province-filter)', function(data){
                if(data.value == ""){
                    return true;
                }

                $.get("{:url('common.ajax/get_area')}",{
                    "id" : data.value
                },function (result){
                    if(result.code){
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

                $.get("{:url('common.ajax/get_area')}",{
                    "id" : data.value
                },function (result){
                    if(result.code){
                        $('[name="area"]').html(result.data);
                        layui.form.render();
                    }else{
                        layer.msg(result.info,{ icon : 2 });
                    }
                },"json");
            });

            $("#search-users").on("click",function (){
                layer.open({
                    type: 2,
                    content: '{:createUrl("common.ajax/get_shop_users")}',
                    area: ['95%', '80%'],
                    title: '商品列表'
                });
            });

            form.on('submit(layui-submit-filter)', function (data) {
                var index = layer.load(1, { shade: [0.2,'#fff'] });
                $.post('{:createUrl("editor")}', data.field, function (result) {
                    layer.close(index);
                    if(result.code){
                        layer.msg(result.msg, {
                            time: 0
                            ,btn: ['继续发布', '返回列表']
                            ,yes: function(index){
                                window.location.href = '{:createUrl("editor")}';
                            }
                            ,btn2: function (index, layero){
                                window.location.href = '{:createUrl("index")}';
                            }
                        });
                    }else{
                        layer.msg(result.msg,{ icon :2 });
                    }
                }, "json");
                return false;
            });
        });
    });
</script>