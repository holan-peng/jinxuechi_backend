<div class="row content-nav">
    <div class="col-xs-12">
        <ul>
            <li><a href="javascript:;"><i></i>&nbsp;站点管理</a></li>
            <li><a href="javascript:;">上传设置</a></li>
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
                            <label class="layui-form-label">存储类型</label>
                            <div class="layui-input-block">
                                <input type="radio" lay-filter="type" name="type" title="本地存储" value="0" {if empty($data.type) || $data.type==0}checked="checked"{/if}>
                                <input type="radio" lay-filter="type" name="type" title="阿里云" value="1" {if isset($data.type) && $data.type==1}checked="checked"{/if}>
                            </div>
                        </div>

                        <div class="layui-form-item layui-form-item-type-1">
                            <label class="layui-form-label">存储类型</label>
                            <div class="layui-input-block">
                                <input type="radio" name="protocol" title="http" value="http" {if empty($data.protocol) || $data.protocol=="http"}checked="checked"{/if}>
                                <input type="radio" name="protocol" title="https" value="https" {if isset($data.protocol) && $data.protocol=="https"}checked="checked"{/if}>
                                <input type="radio" name="protocol" title="auto" value="auto" {if isset($data.protocol) && $data.protocol=="auto"}checked="checked"{/if}>
                            </div>
                        </div>

                        <div class="layui-form-item layui-form-item-type-1">
                            <label class="layui-form-label">存储区域</label>
                            <div class="layui-input-block">
                                <select name="endpoint" lay-verify="required">
                                    {volist name="city" id="vo"}
                                    <option value="{$key}" {if isset($data.endpoint) && $key == $data.endpoint}selected{/if}>{$vo}</option>
                                    {/volist}
                                </select>
                            </div>
                        </div>

                        <div class="layui-form-item layui-form-item-type-1">
                            <label class="layui-form-label">访问密钥</label>
                            <div class="layui-input-block">
                                <input type="text" name="accessKeyId" value="{$data.accessKeyId|default=''}" placeholder="请输入accessKeyId" autocomplete="off" class="layui-input">
                            </div>
                            <div class="layui-form-mid layui-word-aux">accessKeyId</div>
                        </div>

                        <div class="layui-form-item layui-form-item-type-1">
                            <label class="layui-form-label">安全密钥</label>
                            <div class="layui-input-block">
                                <input type="text" name="accessKeySecret" value="{$data.accessKeySecret|default=''}" placeholder="请输入accessKeySecret" autocomplete="off" class="layui-input">
                            </div>
                            <div class="layui-form-mid layui-word-aux">accessKeySecret</div>
                        </div>

                        <div class="layui-form-item layui-form-item-type-1">
                            <label class="layui-form-label">存储空间</label>
                            <div class="layui-input-block">
                                <input type="text" name="bucket" value="{$data.bucket|default=''}" required  lay-verify="required" placeholder="请输入存储空间" autocomplete="off" class="layui-input">
                            </div>
                            <div class="layui-form-mid layui-word-aux">存储空间名称</div>
                        </div>

                        <div class="layui-form-item layui-form-item-type-1">
                            <label class="layui-form-label">访问域名</label>
                            <div class="layui-input-block">
                                <input type="text" name="domain" value="{$data.domain|default=''}" placeholder="请输入存储空间" autocomplete="off" class="layui-input">
                            </div>
                            <div class="layui-form-mid layui-word-aux">可以通过添加CNAME记录将自定义域名绑定到指定的存储空间上，从而使用自己的域名访问OSS资源。输入的域名需要带http|https（域名需要在阿里云并且备案）</div>
                        </div>

                    </div>

                </div>
                <div class="layui-form-item">
                    <div class="layui-input-block">
                        <button class="layui-btn layui-bg-light-blue" lay-filter="layui-submit-filter" lay-submit="">立即提交</button>
                        <button class="layui-btn layui-btn-primary" type="reset">重置</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
<style type="text/css">
    .layui-form-item-type-1 { display: none; }
</style>
<script type="text/javascript">
    $(function () {
        layui.use(["form", "element",'layer'], function () {
            var form = layui.form;
            var layer = layui.layer;

            {if $data.type == 1}
            $(".layui-form-item-type-1").show();
            {else}
            $(".layui-form-item-type-1").hide();
            {/if}

            form.on('radio(type)', function(data){
                switch(data.value){
                    case "0":
                        $(".layui-form-item-type-1").hide();
                        break;
                    case "1":
                        $(".layui-form-item-type-1").show();
                        break;
                }
            });

            form.on('submit(layui-submit-filter)', function (data) {
                var index = layer.load(1, { shade: [0.2,'#fff'] });
                $.post('{:createUrl("upload")}', data.field, function (result) {
                    layer.close(index);
                    if(result.code){
                        layer.msg(result.msg, {
                            time: 3000
                        },function (){
                            window.location.reload();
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