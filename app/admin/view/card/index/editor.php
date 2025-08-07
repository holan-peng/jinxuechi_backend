<div class="row content-nav">
    <div class="col-xs-12">
        <ul>
            <li><a href="javascript:;"><i></i>&nbsp;卡劵管理</a></li>
            <li><a href="javascript:;">编辑卡劵</a></li>
        </ul>
    </div>
</div>

<section class="content clearfix">
    <div class="layui-editor-box">
        <form action="" class="layui-form layui-form-pane">
            <div class="layui-tab layui-tab-brief layui-tab-bg layui-tab-content-box">
                <ul class="layui-tab-title">
                    <li class="layui-this">基本信息</li>
                </ul>

                <div class="layui-tab-content">
                    <div class="layui-tab-item layui-show">

                        <div class="layui-form-item">
                            <label class="layui-form-label">名称</label>
                            <div class="layui-input-block">
                                <input type="text" name="name" value="{$data.name|default=''}" lay-reqtext="请填写名称" lay-verify="required" placeholder="请输入名称" autocomplete="off" class="layui-input">
                            </div>
                        </div>

                        <div class="">
                            <div class="layui-btn-group">
                                <button class="layui-btn goods-btn"><i class="layui-icon">&#xe654;</i> 添加商品</button>
                            </div>
                            <table id="goods-table-box" style='width: 100%;' class="layui-table">
                                <colgroup>
                                    <col>
                                    <col>
                                    <col>
                                    <col>
                                    <col>
                                    <col width="60">
                                </colgroup>
                                <thead>
                                <tr>
                                    <th style="text-align:center;">商品名称</th>
                                    <th style="text-align:center;">销售价格</th>
                                    <th style="text-align:center;">市场价格</th>
                                    <th style="text-align:center;">成本价格</th>
                                    <th style="text-align:center;">库存</th>
                                    <th style="text-align:center;">操作</th>
                                </tr>
                                </thead>
                                <tbody>
                                {if !empty($data["goods"])}
                                <tr>
                                    <td>{$data.goods.title|default=""}</td>
                                    <td>{$data.goods.sell_price|default=""}</td>
                                    <td>{$data.goods.market_price|default=""}</td>
                                    <td>{$data.goods.cost_price|default=""}</td>
                                    <td>{$data.goods.store_nums|default=""}</td>
                                    <td><button type="button" class="layui-btn layui-btn-primary layui-btn-sm layui-button-remove"><i class="layui-icon layui-icon-delete"></i></button></td>
                                </tr>
                                {/if}
                                </tbody>
                            </table>
                        </div>

                        <div class="layui-form-item">
                            <label class="layui-form-label">发放状态</label>
                            <div class="layui-input-block">
                                <input type="radio" name="status" title="己发放" value="0" {if empty($data.status) || $data.status==0}checked="checked"{/if}>
                                <input type="radio" name="status" title="未发放" value="1" {if isset($data.status) && $data.status==1}checked="checked"{/if}>
                            </div>
                        </div>

                    </div>

                </div>
                <div class="layui-form-item">
                    <div class="layui-input-block">
                        <input name="id" type="hidden" value="{$data.id|default='0'}">
                        <input name="goods_id" type="hidden" value="{$data.goods_id|default='0'}">
                        <button class="layui-btn layui-bg-light-blue" lay-filter="layui-submit-filter" lay-submit="">立即提交</button>
                        <button class="layui-btn layui-btn-primary" type="reset">重置</button>
                    </div>
                </div>

            </div>
        </form>
    </div>
</section>

<script type="text/javascript">
    var handleGoods = function (goods_id){
        var id = $('[name="goods_id"]').val();
        var a = id.split(",");
        var b = goods_id.split(",");
        var arr = a.concat(b);
        $.get("{:url('common.ajax/get_goods_list_data')}",{
            "id" : arr
        },function (result){
            if(result.code){
                var data = result.data;
                $("#goods-table-box tbody").html(data.content);
                $('[name="goods_id"]').val(data.goods_id);

            }else{
                layer.msg(result.msg,{ icon : 2 });
            }
        },"json");
    };
    {if !empty($data.goods_id)}
    handleGoods("{$data.goods_id}");
    {/if}
    $(function () {
        layui.use(["form", "element",'layer'], function () {
            var form = layui.form;
            var layer = layui.layer;

            $(document).on("click",".layui-button-remove",function (){
                if($(".layui-table tbody tr").length > 1){
                    $(this).parent().parent().parent().remove();
                }
                return false;
            });

            $(".goods-btn").on("click",function (){
                layer.open({
                    type: 2,
                    title: '查询商品',
                    shadeClose: true,
                    shade: 0.8,
                    area: ['80%', '90%'],
                    content: '{:createUrl("common.ajax/get_goods_list")}'
                });
                return false;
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