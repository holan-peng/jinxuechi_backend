{__NOLAYOUT__}
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title></title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="stylesheet" href="{__SYSTEM_PATH__}/js/layui/css/layui.css">
    <link rel="stylesheet" href="{__SYSTEM_PATH__}/css/base.css">
    <script src="{__SYSTEM_PATH__}/js/jquery/jquery.min.js"></script>
    <script src="{__SYSTEM_PATH__}/js/layui/layui.js"></script>
</head>
<body>
<div class="layui-container">
<div class="layui-row" >
<form action="" class="layui-form layui-form-pane">
    <div class="layui-form-item" pane>
        <label class="layui-form-label">申请人</label>
        <div class="layui-input-block">
            <input type="text" name="realname" value="{$realname}" class="layui-input" lay-verify="required">
        </div>
    </div>
    <div class="layui-form-item" pane>
        <label class="layui-form-label">电话</label>
        <div class="layui-input-block">
            <input type="text" name="mobile" value="{$mobile}" class="layui-input" lay-verify="required|phone">
        </div>
    </div>
    <div class="layui-form-item" pane>
        <label class="layui-form-label">门店名称</label>
        <div class="layui-input-block">
            <input type="text" name="shop_name" value="{$shop_name}" class="layui-input" lay-verify="required">
        </div>
    </div>
    <div class="layui-form-item" pane>
        <label class="layui-form-label">门店地址</label>
        <div class="layui-input-block">
        <input type="text" name="address" value="{$address}" class="layui-input" lay-verify="required">
        <input type="hidden" name="lat" value="{$lat}" class="layui-input" lay-verify="required">
        <input type="hidden" name="lng" value="{$lng}" class="layui-input" lay-verify="required">
        </div>
    </div>
    <div class="layui-form-item" pane>
    <label class="layui-form-label">门店位置</label>
        <div class="layui-input-block">
            <input type="text" name="location" value="{$location}" class="layui-input" lay-verify="required">
        </div>
    </div>
    <div class="layui-form-item" pane>
        <label class="layui-form-label">门店简介</label>
        <div class="layui-input-block">
            <textarea name="intro" placeholder="请输入内容" class="layui-textarea">{$intro}</textarea>
        </div>
    </div>
    <div class="layui-form-item" pane>
        <label class="layui-form-label">门店类别</label>
        <div class="layui-input-block">
            <select name="type" id="">
                <option value="">请选择</option>
                {volist name="$store_types" id="vo"}
                <option value="{$vo}">{$vo}</option>
                {/volist}
            </select>
        </div>
    </div>
    <div class="layui-form-item" pane>
        <label class="layui-form-label">是否通过</label>
        <div class="layui-input-block">
        {if $passed == 0}
        <input type="radio" name="passed" value="0" title="不通过" checked>
        <input type="radio" name="passed" value="1" title="通过">
        {else}
        <input type="radio" name="passed" value="0" title="不通过" >
        <input type="radio" name="passed" value="1" title="通过" checked>
        {/if}
        </div>
    </div>
    <input type="hidden" name="id" value="{$id}">
    <input type="hidden" name="user_id" value="{$user_id}">
    <div class="layui-form-item">
    <div class="layui-input-block">
      <button class="layui-btn" lay-submit lay-filter="submit" {if $passed == 1}disabled{/if}>立即提交</button>
    </div>
  </div>

</form>

</div>
</div>
<script>
layui.use(['table','form','layer'], function () {
    var table = layui.table;
    var form = layui.form;
    var layer = layui.layer;
    form.on('submit(submit)', function(data){
        $.post("{:createUrl('applyEdit')}",{data:data.field},
        function(res){
            console.log(res)
            layer.msg(res.msg)
        })
        return false;
  });
});
</script>
</body>

</html>