<div class="card-banner"></div>

<div class="card-box clear">

    <div class="cart-setp">

        <div class="cart-setp-box">

            <div class="setp-line-box active">
                <span>1</span>
                <span>卡券校验</span>
            </div>
            <div class="setp-line-box active">
                <span>2</span>
                <span>兑换礼品</span>
            </div>
            <div class="setp-line-box active">
                <span>3</span>
                <span>收货信息</span>
            </div>
            <div class="setp-line-box">
                <span>4</span>
                <span>完成提货</span>
            </div>

        </div>

    </div>

    <div>
        <div style="float: left; width:100%; height: 20px;"></div>
        <div class="template-wrap-box">
            <table class="layui-table">
                <colgroup>
                    <col>
                    <col width="200">
                    <col width="150">
                    <col width="150">
                </colgroup>
                <thead>
                <tr>
                    <th style="text-align: center;">商品名称</th>
                    <th style="text-align: center;">规格</th>
                    <th style="text-align: center;">销售价格</th>
                    <th style="text-align: center;">小计</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td style="text-align: center;">{$goods.title|default=""}</td>
                    <td style="text-align: center;">{$goods.attr|default=""}</td>
                    <td style="text-align: center;">{$goods.sell_price|default=""}</td>
                    <td style="text-align: center;">￥0.00</td>
                </tr>
                </tbody>
            </table>
            <form action="" method="post" class="layui-form">
                <div class="layui-form-item">
                    <label class="layui-form-label">所在地区</label>
                    <div class="layui-input-inline">
                        <select name="province" lay-filter="province-filter">
                            <option value="">请选择</option>
                            {if !empty($province)}
                            {volist name="province" id="value"}
                            <option value="{$value.id}"{if !empty($data.province) && $value.id==$data.province} selected{/if}>{$value.name}</option>
                            {/volist}
                            {/if}
                        </select>
                    </div>
                    <div class="layui-input-inline">
                        <select name="city" lay-filter="city-filter">
                            <option value="">请选择</option>
                            {if !empty($city)}
                            {volist name="city" id="value"}
                            <option value="{$value.id}"{if !empty($data.city) && $value.id==$data.city} selected{/if}>{$value.name}</option>
                            {/volist}
                            {/if}
                        </select>
                    </div>
                    <div class="layui-input-inline">
                        <select name="area" lay-filter="area-filter">
                            <option value="">请选择</option>
                            {if !empty($area)}
                            {volist name="area" id="value"}
                            <option value="{$value.id}"{if !empty($data.area) && $value.id==$data.area} selected{/if}>{$value.name}</option>
                            {/volist}
                            {/if}
                        </select>
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">收货人姓名</label>
                    <div class="layui-input-block">
                        <input type="text" name="accept_name" value="{$data.accept_name|default=''}" required  lay-verify="required" placeholder="请输入收货人姓名" autocomplete="off" class="layui-input">
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">手机号码</label>
                    <div class="layui-input-block">
                        <input type="text" name="mobile" value="{$data.mobile|default=''}" required  lay-verify="required" placeholder="请输入手机号码" autocomplete="off" class="layui-input">
                    </div>
                </div>
                <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">街道地址</label>
                    <div class="layui-input-block">
                        <textarea name="address" required  lay-verify="required" placeholder="请输入街道地址" class="layui-textarea">{$data.address|default=""}</textarea>
                    </div>
                </div>
                <div class="layui-form-item">
                    <div class="layui-input-block">
                        <input type="hidden" name="goods_id" value="{$goods.id|default='0'}">
                        <input type="hidden" name="sku_id" value="{$goods.sku_id|default='0'}">
                        <button class="layui-btn" lay-filter="layui-submit-filter" lay-submit="">立即提交</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>

<script type="text/javascript">
layui.use(["layer","form"],function () {
    var layer = layui.layer;
    var form = layui.form;

    form.on('submit(layui-submit-filter)', function (data) {
        var index = layer.load(1, { shade: [0.2,'#fff'] });
        $.post('{:createUrl("card/address")}',data.field,function (res) {

            if(res.status){
                window.location.href = res.data;
            }else{
                layer.close(index);
                layer.msg(res.info, { icon : 2 });
            }
        },"json");
        return false;
    });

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

    form.render();
});
</script>
