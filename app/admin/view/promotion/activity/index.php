<div class="row content-nav">
    <div class="col-xs-12">
        <ul>
            <li><a href="javascript:;"><i></i>&nbsp;营销管理</a></li>
            <li><a href="javascript:;">营销中心</a></li>
        </ul>
    </div>
</div>

<section class="content clearfix">
    <div class="layui-list-box" style="border-radius: 5px;">
        <div class="layui-fluid">
            {volist name="data" id="value" key="k"}
            <div class="activity-title">{$k == 1 ? '店铺营销' : '会员活动'}</div>
            <div class="layui-row">
                {volist name="value" id="item"}
                <div class="layui-col-sm4 layui-col-md3" style="padding: 10px;">
                    <div class="activity-box">
                        <div class="activity-icon"><img src="{$item.icon}"></div>
                        <div class="activity-intro">
                            <div><a href="{:createUrl($item.url)}">{$item.title}</a></div>
                            <div>{$item.intro}</div>
                        </div>
                        <div class="activity-setting">
                            <a href="javascript:;" class="activity-setting">设置</a>
                        </div>
                    </div>
                </div>
                {/volist}
            </div>
            {/volist}
        </div>
    </div>
</section>

<script>
    layui.use(['table','form'], function () {
        var table = layui.table;
        var form = layui.form;
    });
</script>