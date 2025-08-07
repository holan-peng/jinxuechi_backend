<div class="row content-nav">
    <div class="col-xs-12">
        <ul>
            <li><a href="javascript:;"><i></i>&nbsp;卡劵管理</a></li>
            <li><a href="javascript:;">订单信息</a></li>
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
                            <table id="goods-table-box" class="layui-table">
                                <colgroup>
                                    <col>
                                    <col>
                                    <col width="90">
                                    <col width="90">
                                    <col width="90">
                                    <col width="90">
                                </colgroup>
                                <thead>
                                <tr>
                                    <th style="text-align:center;">商品名称</th>
                                    <th style="text-align:center;">规格</th>
                                    <th style="text-align:center;">销售价格</th>
                                    <th style="text-align:center;">购买数量</th>
                                    <th style="text-align:center;">库存数量</th>
                                    <th style="text-align:center;">金额</th>
                                </tr>
                                </thead>
                                <tbody>
                                {if !empty($data.goods)}
                                {volist name="data['goods']" id="item"}
                                <tr>
                                    <td>
                                        <input type="hidden" name="order_goods_id[]" value="{$item.id}">
                                        <input type="hidden" data-field="{$item.goods_id}" name="goods_id[]" value="{$item.goods_id}">
                                        <input type="hidden" name="product_id[]" value="{$item.product_id}">
                                        {$item.goods_array.title}
                                    </td>
                                    <td>{if !empty($item.goods_array.spec)}{$item.goods_array.spec}{/if}</td>
                                    <td>{$item.sell_price}</td>
                                    <td>X {$item.goods_nums}</td>
                                    <td>{$item.store_nums}</td>
                                    <td>{$item.order_price}</td>
                                </tr>
                                {/volist}
                                {/if}
                                </tbody>
                            </table>
                        </div>

                        <div class="layui-form-item">
                            <table class="layui-table">
                                <colgroup>
                                    <col width="8%">
                                    <col width="27%">
                                    <col width="8%">
                                    <col width="27%">
                                </colgroup>
                                <thead>
                                <tr>
                                    <th colspan="4">购买人信息：</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <th style="text-align:right;">会员：</th>
                                    <td>{$data.username|default=""}</td>
                                    <th style="text-align:right;">姓名：</th>
                                    <td>{$data.accept_name|default=""}</td>
                                </tr>
                                <tr>
                                    <th style="text-align:right;">手机：</th>
                                    <td colspan="3">{$data.mobile|default=""}</td>
                                </tr>
                                {if !empty($data.distribution_code)}
                                <tr>
                                    <th style="text-align:right;">物流单号：</th>
                                    <td colspan="3">{$data.distribution_code|default=""}</td>
                                </tr>
                                {/if}
                                <tr>
                                    <th style="text-align:right;">地址：</th>
                                    <td colspan="3">{$data.area_name|default=""} {$data.address|default=""}</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="layui-form-item">
                            <table class="layui-table">
                                <colgroup>
                                    <col width="10%">
                                    <col width="25%">
                                    <col width="10%">
                                    <col width="25%">
                                </colgroup>
                                <thead>
                                <tr>
                                    <th colspan="4">订单信息：</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <th style="text-align:right;">订单编号：</th>
                                    <td>{$data.order_no|default=""}</td>
                                    <th style="text-align:right;">当前状态：</th>
                                    <td>{$data.order_status_text|default=""}</td>
                                </tr>

                                <tr>
                                    <th style="text-align:right;">商品总额：</th>
                                    <td colspan="3"><span style="color:#ff6600">￥{$data.payable_amount|default=""}</span></td>
                                </tr>
                                <tr>
                                    <th style="text-align:right;">订单总额：</th>
                                    <td colspan="3"><span style="color:#ff6600">￥0.00</span></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>


                        <div class="layui-form-item">
                            <table class="layui-table">
                                <colgroup>
                                    <col width="10%">
                                    <col width="25%">
                                    <col width="10%">
                                    <col width="25%">
                                </colgroup>
                                <thead>
                                <tr>
                                    <th colspan="4">操作：</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <th style="text-align:right;">订单状态：</th>
                                        <td colspan="3">
                                            <select name="status">
                                                <option value="2" {if $data.status == 2}selected{/if}>发货订单</option>
                                                <option value="3" {if $data.status == 3}selected{/if}>取消订单</option>
                                                <option value="4" {if $data.status == 4}selected{/if}>作废订单</option>
                                                <option value="5" {if $data.status == 5}selected{/if}>完成订单</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th style="text-align:right;">物流公司：</th>
                                        <td colspan="3">
                                            <select name="freight_id">
                                                {if !empty($data.freight)}
                                                {volist name="data['freight']" id="value"}
                                                <option value="{$value.id}">{$value.title}</option>
                                                {/volist}
                                                {/if}
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th style="text-align:right;">物流单号：</th>
                                        <td colspan="3">
                                            <input type="text" name="distribution_code" value="{$data.distribution_code|default=''}" required  lay-verify="required" placeholder="请输入配送单号" autocomplete="off" class="layui-input">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="layui-form-item">
                            <textarea name="remarks" placeholder="请输入备注" class="layui-textarea">{$data.remarks|default=""}</textarea>
                            <div class="layui-form-mid layui-word-aux">发货单备注</div>
                        </div>

                    </div>


                    <div class="layui-form-item">
                        <div class="layui-input-block">
                            <input name="id" type="hidden" value="{$data.id|default='0'}">
                            <button class="layui-btn layui-bg-light-blue" lay-filter="layui-submit-filter" lay-submit="">立即提交</button>
                            <button class="layui-btn layui-btn-primary" type="reset">重置</button>
                        </div>
                    </div>
                </div>


            </div>
        </form>
    </div>
</section>

<script type="text/javascript">
    $(function () {
        layui.use(["form", "element",'layer'], function () {
            var form = layui.form;
            var layer = layui.layer;


            form.on('submit(layui-submit-filter)', function (data) {
                var index = layer.load(1, { shade: [0.2,'#fff'] });
                $.post('{:createUrl("detail")}', data.field, function (result) {
                    layer.close(index);
                    if(result.code){
                        layer.msg(result.msg, {
                            time: 3000,
                            icon : 1
                        },function (){
                            window.location.href = result.data;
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