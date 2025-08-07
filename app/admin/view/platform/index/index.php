<script src="{__SYSTEM_PATH__}/js/echarts/echarts.min.js"></script>
<script src="{__SYSTEM_PATH__}/js/echarts/theme/walden.js"></script>
<style type="text/css">
    .layui-card { border-radius: 10px; }
    .a3mall-card-body { padding: 20px; position: relative; width: 100%; box-sizing: border-box; }
    .a3mall-card-body { padding: 20px; position: relative; width: 100%; box-sizing: border-box; }
    .a3mall-card-body .img-box { vertical-align: middle; width: 50px; height: 50px; line-height: 50px; text-align: center; display: block; border-radius: 50%; color: #fff; opacity: .9; font-size: 24px; float: left; }
    .a3mall-card-body .img-box i { text-align: center; }
    .a3mall-card-body .cart-r { display: inline-block; vertical-align: middle; padding-left: 20px; }
    .a3mall-card-body .stat-text { color: #455a64; font-size: 24px; padding-bottom: 5px; }
    .a3mall-card-body .stat-heading { color: #99abb4; }
    .a3mall-card-title { color: #212529; font-size: 16px; padding-bottom: 20px; font-weight: bolder; }
    .small-box { border-radius: 10px; padding-bottom: 20px; }
    .small-box .inner p:first-child{ padding-top: 10px; }
    .small-box .inner p:last-child{ font-size: 12px; }
    .small-box .icon { font-size: 80px; top: 0px; }
    .small-box h3 { margin-top: 10px; }
    .wanlcard .small-box, .panel { border-radius: 10px; border: 0; padding: 0px 0; }
    .panel-statistics h3 { font-weight: 500; font-size: 15px; color: #333; margin-top: 9px; margin-bottom: 10px; }
    .panel-statistics h4 { color: #666; font-weight: 400; font-size: 14px; }
    .panel-btn { display: flex; align-items: center; justify-content: space-between; margin-top: -9px; padding: 10px 0; }
    .a3mall-quick-btn { text-align: center; }
    .a3mall-quick-icon-box {  }
    .a3mall-quick-icon-box i { border-radius: 10px; font-size: 35px; width: 60px; height: 60px; line-height: 60px; background-color: #01AAED; color: #fff; }
    .a3mall-quick-text-box { font-size: 13px; height: 25px; line-height: 25px; }
</style>
<!-- Main content -->
<section class="content clearfix">
    <div class="row">
        <div style="padding: 10px 0px 0px 0px" class="clearfix">
            <div class="col-lg-3 col-xs-6">
                <!-- small box -->
                <div class="small-box bg-aqua">
                    <div class="inner">
                        <p>订单总数</p>
                        <h3>{$order_total}</h3>
                        <p>订单总数量</p>
                    </div>
                    <div class="icon">
                        <i class="fa fa-sitemap"></i>
                    </div>
                </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-3 col-xs-6">
                <!-- small box -->
                <div class="small-box bg-green">
                    <div class="inner">
                        <p>商品</p>
                        <h3>{$goods_total}</h3>
                        <p>商城商品总和</p>
                    </div>
                    <div class="icon">
                        <i class="fa fa-shopping-cart"></i>
                    </div>
                </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-3 col-xs-6">
                <!-- small box -->
                <div class="small-box bg-yellow">
                    <div class="inner">
                        <p>会员</p>
                        <h3>{$users_total}</h3>
                        <p>平台注册会员总数</p>
                    </div>
                    <div class="icon">
                        <i class="fa fa-user-circle"></i>
                    </div>
                </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-3 col-xs-6">
                <!-- small box -->
                <div class="small-box bg-red">
                    <div class="inner">
                        <p>今日新增会员</p>
                        <h3>{$users_day_count|default=0}</h3>
                        <p>今日新增用户数量</p>
                    </div>
                    <div class="icon">
                        <i class="fa fa-user"></i>
                    </div>
                </div>
            </div>
            <!-- ./col -->
        </div>

        <div class="col-xs-12">
            <div class="row">
                <div class="col-xs-3">
                    <div class="panel panel-default panel-intro panel-statistics">
                        <div class="panel-body">
                            <h3>今日订单数(己支付)</h3>
                            <div class="panel-btn">
                                <h4>{$order_pay_day_count|default=0}</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-3">
                    <div class="panel panel-default panel-intro panel-statistics">
                        <div class="panel-body">
                            <h3>今日订单金额(元)</h3>
                            <div class="panel-btn">
                                <h4>￥{$order_total_price|default=0}</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-3">
                    <div class="panel panel-default panel-intro panel-statistics">
                        <div class="panel-body">
                            <h3>今日销售额(元)</h3>
                            <div class="panel-btn">
                                <h4>￥{$order_pay_total_price|default=0}</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-3">
                    <div class="panel panel-default panel-intro panel-statistics">
                        <div class="panel-body">
                            <h3>今日充值金额(充值成功)</h3>
                            <div class="panel-btn">
                                <h4>￥{$recharge_total|default=0}</h4>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="row">

                <div class="col-xs-3">
                    <div class="panel panel-default panel-intro panel-statistics">
                        <div class="panel-body">
                            <h3>待付款订单</h3>
                            <div class="panel-btn">
                                <h4>{$order_no_pay_count|default=0} 个</h4>
                                <a class="label label-success addtabsit" href="{:createUrl('order.index/index',['type'=>1])}">查看</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-3">
                    <div class="panel panel-default panel-intro panel-statistics">
                        <div class="panel-body">
                            <h3>待发货订单</h3>
                            <div class="panel-btn">
                                <h4>{$order_delivery_count|default=0} 个</h4>
                                <a class="label label-success addtabsit" href="{:createUrl('order.index/index',['type'=>2])}">查看</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-3">
                    <div class="panel panel-default panel-intro panel-statistics">
                        <div class="panel-body">
                            <h3>退款中订单</h3>
                            <div class="panel-btn">
                                <h4>{$order_refundment_count|default=0} 个</h4>
                                <a class="label label-success addtabsit" href="{:createUrl('order.refundment/index',['type'=>1])}">查看</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-3">
                    <div class="panel panel-default panel-intro panel-statistics">
                        <div class="panel-body">
                            <h3>会员提现</h3>
                            <div class="panel-btn">
                                <h4>{$users_bill_order_count|default=0} 个</h4>
                                <a class="label label-success addtabsit" href="{:createUrl('users.finance/apply',['type'=>1])}">查看</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


        </div>

        <div class="clearfix" style="padding: 10px 0px 10px 0px">
            <div class="clearfix">

                <div class="col-md-8">
                    <div class="layui-card">
                        <div class="layui-card-header">
                            <div class="a3mall-card-title">订单统计</div>
                        </div>
                        <div class="a3mall-card-body map-body">
                            <div id="echarts" style="width: 100%;height:300px;"></div>
                        </div>
                    </div>
                    <script type="text/javascript">
                        var myChart = echarts.init(document.getElementById('echarts'),'walden');
                        myChart.setOption({
                            title: {
                                text: ''
                            },
                            tooltip: {
                                trigger: 'axis'
                            },
                            legend: {
                                data: ['金额', '数量']
                            },
                            grid: {
                                left: '3%',
                                right: '4%',
                                bottom: '3%',
                                containLabel: true
                            },
                            toolbox: {
                                feature: {
                                    saveAsImage: {}
                                }
                            },
                            xAxis: {
                                type: 'category',
                                boundaryGap: false,
                                data: [<?php echo $days; ?>]
                            },
                            yAxis: {
                                type: 'value'
                            },
                            series: [
                                {
                                    name: '金额',
                                    type: 'line',
                                    stack: '总量',
                                    data: [<?php echo $order_amount; ?>]
                                },
                                {
                                    name: '数量',
                                    type: 'line',
                                    stack: '总量',
                                    data: [<?php echo $order_count; ?>]
                                }
                            ]
                        });
                    </script>
                </div>

                <div class="col-md-4">
                    <div class="layui-card">
                        <div class="a3mall-card-body map-body">
                            <div id="echarts-2" style="width: 100%;height:343px;"></div>
                        </div>
                    </div>
                    <script type="text/javascript">
                        var chart = echarts.init(document.getElementById('echarts-2'),'walden');
                        chart.setOption({
                            title: {
                                text: '订单金额分布',
                                subtext: '订单统计',
                                left: 'center'
                            },
                            tooltip: {
                                trigger: 'item',
                                formatter: '{a} <br/>{b} : {c} ({d}%)'
                            },
                            legend: {
                                orient: 'vertical',
                                left: 'left',
                                data: ['购物订单总额', '平均购物总额']
                            },
                            series: [
                                {
                                    name: '统计',
                                    type: 'pie',
                                    radius: '55%',
                                    center: ['50%', '60%'],
                                    data: [
                                        {value: {$e}, name: '购物订单总额'},
                                        {value: {$f}, name: '平均购物总额'}
                                    ],
                                    emphasis: {
                                        itemStyle: {
                                            shadowBlur: 10,
                                            shadowOffsetX: 0,
                                            shadowColor: 'rgba(0, 0, 0, 0.5)'
                                        }
                                    }
                                }
                            ]
                        });
                    </script>
                </div>

            </div>
        </div>

        <div class="clearfix" style="padding: 10px 15px 10px 15px;">
            <div class="layui-row" style="background: #fff;padding: 0 20px;">
                <div class="layui-col-md12">
                    <div style="text-align: center; font-size: 18px;padding: 15px;">
                        会员购买排行
                    </div>
                </div>

                <div class="layui-col-md12">
                    <table class="layui-table">
                        <colgroup>
                            <col width="150">
                            <col width="200">
                            <col width="200">
                            <col>
                        </colgroup>
                        <thead>
                        <tr>
                            <th>排行位置</th>
                            <th>会员名称</th>
                            <th>订单总数</th>
                            <th>订单总额</th>
                        </tr>
                        </thead>
                        <tbody>
                        {volist name="g" id="vo"}
                        <tr>
                            <td>{$vo.p}</td>
                            <td>{$vo.username}</td>
                            <td>{$vo.count} 个订单</td>
                            <td>{$vo.total}</td>
                        </tr>
                        {/volist}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
