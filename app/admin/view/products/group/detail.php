<div class="row content-nav">
    <div class="col-xs-12">
        <ul>
            <li><a href="javascript:;"><i></i>&nbsp;拼团管理</a></li>
            <li><a href="javascript:;">拼团详情</a></li>
        </ul>
    </div>
</div>

<section class="content clearfix">
    <div class="layui-editor-box">
        <form action="" class="layui-form layui-form-pane">
            <div class="layui-tab layui-tab-brief layui-tab-bg layui-tab-content-box">
                <ul class="layui-tab-title">
                    <li class="layui-this">拼团信息</li>
                </ul>

                <div class="layui-tab-content">

                    <div class="layui-tab-item layui-show">
                        <table class="layui-table" align="center">
                            <colgroup>
                                <col width="100">
                                <col width="100">
                                <col>
                                <col width="150">
                                <col width="150">
                                <col width="100">
                                <col width="180">
                                <col width="100">
                            </colgroup>
                            <thead>
                            <tr>
                                <th>ID</th>
                                <th>会员名称</th>
                                <th>产品名称</th>
                                <th>产品单价</th>
                                <th>订单总额</th>
                                <th>是否退款</th>
                                <th>创建时间</th>
                                <th>操作</th>
                            </tr>
                            </thead>
                            <tbody>
                            {if !empty($data)}
                            {volist name="data" id="vo"}
                            <tr>
                                <td>{$vo.id}</td>
                                <td>{$vo.username}</td>
                                <td>{$vo.goods_title}</td>
                                <td>{$vo.order_amount}</td>
                                <td>{$vo.sell_price}</td>
                                <td>{$vo.is_refund==0?"未退款":"已退款"}</td>
                                <td>{$vo.create_time}</td>
                                <td><a href="{$vo.url}">查看订单</a></td>
                            </tr>
                            {/volist}
                            {/if}
                            </tbody>
                        </table>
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

        });
    });
</script>