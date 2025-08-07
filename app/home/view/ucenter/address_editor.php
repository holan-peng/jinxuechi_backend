{__NOLAYOUT__}
<div>
    <div class="template-wrap-box">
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
            <div class="layui-form-item">
                <label class="layui-form-label">默认地址</label>
                <div class="layui-input-block">
                    <input type="checkbox" {if isset($data.is_default) && $data.is_default == 1}checked{/if} name="is_default" lay-skin="switch" lay-filter="switchTest" lay-text="ON|OFF">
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
                    <input type="hidden" name="id" value="{$data.id}">
                    <button class="layui-btn" lay-filter="layui-submit-filter" lay-submit="">立即提交</button>
                    <button type="reset" class="layui-btn layui-btn-primary">重置</button>
                </div>
            </div>
        </form>
    </div>
</div>