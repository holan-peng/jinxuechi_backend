<!-- list -->
<div class="title-textbox">
    <a href="/">首页</a>&nbsp;<em>/</em>
    <a href="{:url('ucenter/index')}">会员中心</a>&nbsp;<em>/</em>
    <a>我的订单</a>
</div>

<!-- 会员 -->
<div class="member-container clear">
    {include file="common/ucenter_menu" /}
    <div class="member-sideright">
        <!-- 我的订单-订单明细 -->
        <div class="complete-table-wrap clear">
            <div class="obder-bg"><span class="morder-title">物流信息</span></div>
            <div class="track-details-table">
                <table cellspacing="0" cellpadding="0" class="order-tarck">
                    <tr>
                        <th width="200">订单信息</th>
                        <th width="800"></th>
                    </tr>
                    <tr>
                        <td class="infor-left">订单号：</td>
                        <td>{$order.order_no}</td>
                    </tr>
                    <tr>
                        <td class="infor-left">订单日期：</td>
                        <td>{$order.create_time|date="Y-m-d H:i:s"}</td>
                    </tr>
                </table>
            </div>
            <div class="track-details-table">
                <table cellspacing="0" cellpadding="0" class="order-tarck">
                    <tr>
                        <th width="200">客户信息</th>
                        <th width="800"></th>
                    </tr>
                    <tr>
                        <td class="infor-left">收货人：</td>
                        <td>{$order.accept_name}</td>
                    </tr>
                    <tr>
                        <td class="infor-left">地区信息：</td>
                        <td>{$order.region}</td>
                    </tr>
                    <tr>
                        <td class="infor-left">地址：</td>
                        <td>{$order.address}</td>
                    </tr>
                    <tr>
                        <td class="infor-left">手机号：</td>
                        <td>{$order.mobile}</td>
                    </tr>
                    <tr>
                        <td class="infor-left">快递公司：</td>
                        <td>{$express.expName}</td>
                    </tr>
                    <tr>
                        <td class="infor-left">运单编号：</td>
                        <td>{$express.number}</td>
                    </tr>
                    <tr>
                        <td class="infor-left">收货耗时：</td>
                        <td>{$express.takeTime}</td>
                    </tr>
                </table>
            </div>


            <div>
                <div class="track-details-table">
                    <table cellspacing="0" cellpadding="0" class="order-tarck">
                        <tr>
                            <th width="200">配送信息</th>
                            <th width="800"></th>
                        </tr>
                    </table>
                </div>

                <div class="ucenter-express-box">
                    <ul class="layui-timeline">
                        {volist name="express['list']" id="vo"}
                        <li class="layui-timeline-item">
                            <i class="layui-icon layui-timeline-axis">&#xe63f;</i>
                            <div class="layui-timeline-content layui-text">
                                <h3 class="layui-timeline-title">{$vo.time}</h3>
                                <p>{$vo.status}</p>
                            </div>
                        </li>
                        {/volist}
                    </ul>
                </div>

            </div>


        </div>
    </div>
</div>