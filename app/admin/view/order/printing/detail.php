{__NOLAYOUT__}
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Dashboard</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="stylesheet" href="{__SYSTEM_PATH__}/js/layui/css/layui.css">
    <link rel="stylesheet" href="{__SYSTEM_PATH__}/css/base.css">
    <script src="{__SYSTEM_PATH__}/js/jquery/jquery.min.js"></script>
    <script src="{__SYSTEM_PATH__}/js/bootstrap/js/bootstrap.min.js"></script>
    <script src="{__SYSTEM_PATH__}/js/layui/layui.js"></script>
    <script src="{__SYSTEM_PATH__}/js/common/common.js"></script>
    <style media="screen,print" type="text/css">
        body{ font:12px/1.5 "微软雅黑", Arial, Helvetica, sans-serif;color:#404040;background-color:#fff;text-align:center; }
        table{ border-collapse:collapse; }
        .container{ width:90%;margin:20px auto; }
        .ml_20{margin-left:20px;}
        .m_10{ margin-bottom: 5px;}
        .f14{font-size:14px;}
        .f18{ text-align: center; font-size:18px; padding: 0; }
        .gray{color:#979797}
        table.table.topBorder{border-top: 1px solid #b0b0b0;}
        table.table tr{_background-image:none}
        .btn_print{width:112px;height:31px;margin:20px auto;border:0;cursor: pointer;}
        @page {
            size: auto;
            margin: 0mm;
        }
        @media print
        {
            .notprint { display:none }
        }
    </style>
</head>
<body>

<div class="container">
    <table class="m_10" width="100%" cellspacing="0" cellpadding="0" border="0">
        <tr>
            <td class="f18" style="padding: 5px 0;">{$store.name}购物清单</td>
        </tr>
        <tr>
            <td valign="bottom" align="right" style="font-size: 14px;">
                <p>客户:{$order.accept_name} <span class="ml_20">地址: {$area}&nbsp;{$order.address}</span>
                    <span class="ml_20">电话: {$order.mobile}</span>
                </p>
            </td>
        </tr>
    </table>

    <table class="table" width="100%" cellspacing="0" cellpadding="0" border="1">
        <colgroup>
            <col width="370px"/>
            <col width="120px"/>
            <col width="120px"/>
            <col width="100px"/>
            <col width="60px"/>
            <col width="90px"/>
        </colgroup>

        <tr class="f14">
            <th>商品名称</th>
            <th>商品货号</th>
            <th>销售价格</th>
            <th>重量（G）</th>
            <th>数量</th>
            <th>小计</th>
        </tr>
        {if !empty($order.order_goods)}
        {volist name="order['order_goods']" id="vo"}
        <tr style="font-size: 14px; text-align: center">
            <td align="left">
                <label style="padding: 0 10px;">
                    {$vo.goods_info.title} &nbsp;
                    <span class="gray">{$vo.goods_info.spec}</span>
                </label>
            </td>
            <td style="text-align: center;">{$vo.goods_no}</td>
            <td style="text-align: center;">￥{$vo.sell_price}</td>
            <td style="text-align: center;">{$vo.goods_weight}</td>
            <td style="text-align: center;">{$vo.goods_nums}</td>
            <td style="text-align: center;">￥{$vo.sell_price * $vo.goods_nums}</td>
        </tr>
        {/volist}
        {/if}
    </table>

    <table class="table f14" width="100%" cellspacing="0" cellpadding="0" border="0">
        <tr>
            <td align="right">
                <span style="float: left;">商品总额：￥{$order.real_amount}</span>
                <span style="float: right;">联系方式：{$store.phone}</span>
            </td>
        </tr>
        <tr>
            <td align="right">
                <span style="float: left;">运费价格：￥{$order.real_freight}</span>
                <span style="float: right;">服务商：{$store.name}</span>
            </td>
        </tr>
        <tr>
            <td align="right">
                <span style="float: left;">订单附言：</span>
            </td>
        </tr>
    </table>

    <table class="m_10" width="100%" cellspacing="0" cellpadding="0" border="0">
        <tr>
            <td class="f18" style="padding: 5px 0;">配货清单</td>
        </tr>
        <tr>
            <td valign="bottom" align="right" style="font-size: 14px;">
                <div style="float:left;">
                    <span style="font-size: 14px;">订单号：{$order.order_no}</span>
                    <span class="ml_20" style="font-size: 14px;">订购日期：{$order.create_time|date="Y-m-d H:i:s"}</span>
                </div>
                <div style="float: right;;">客户:{$order.accept_name} <span class="ml_20">电话: {$order.mobile}</span></div>
            </td>
        </tr>
    </table>

    <table class="table" width="100%" cellspacing="0" cellpadding="0" border="1">
        <colgroup>
            <col width="370px"/>
            <col width="120px"/>
            <col width="120px"/>
            <col width="100px"/>
            <col width="60px"/>
            <col width="90px"/>
        </colgroup>

        <tr class="f14">
            <th>商品名称</th>
            <th>商品货号</th>
            <th>销售价格</th>
            <th>重量（G）</th>
            <th>数量</th>
            <th>小计</th>
        </tr>
        {if !empty($order.order_goods)}
        {volist name="order['order_goods']" id="vo"}
        <tr style="font-size: 14px; text-align: center">
            <td align="left">
                <label style="padding: 0 10px;">
                    {$vo.goods_info.title} &nbsp;
                    <span class="gray">{$vo.goods_info.spec}</span>
                </label>
            </td>
            <td style="text-align: center;">{$vo.goods_no}</td>
            <td style="text-align: center;">￥{$vo.sell_price}</td>
            <td style="text-align: center;">{$vo.goods_weight}</td>
            <td style="text-align: center;">{$vo.goods_nums}</td>
            <td style="text-align: center;">￥{$vo.sell_price * $vo.goods_nums}</td>
        </tr>
        {/volist}
        {/if}
    </table>

    <table class="table f14" width="100%" cellspacing="0" cellpadding="0" border="0">
        <tr>
            <td align="right">
                <span style="float: left;">配送地址：{$area}&nbsp;{$order.address}</span>
                <span style="float: right;">配送方式：{$delivery.freight|default=''}</span>
            </td>
        </tr>
        <tr>
            <td align="right">
                <span style="float: left;">配货备注：{$order.remarks}</span>
                <span style="float: right;">配送单号：{$delivery.distribution_code|default=''}</span>
            </td>
        </tr>
    </table>

    <table style="margin-top: 10px;" class="table topBorder" width="100%" cellspacing="0" cellpadding="0" border="0">
        <tr>
            <td class="f18" align="left"><b style="float: left;padding: 10px 0;">签字：</b></td>
        </tr>
    </table>

    <input type="submit" class="btn_print notprint" onclick="window.print()" value="打印"/>
</div>

</body>
</html>