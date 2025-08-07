<div class="row content-nav">
    <div class="col-xs-12">
        <ul>
            <li><a href="javascript:;"><i></i>&nbsp;门店管理</a></li>
            <li><a href="javascript:;">编辑门店</a></li>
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
                                <label class="layui-form-label">门店名称</label>
                                <div class="layui-input-block">
                                    <input type="text" name="shop_name" value="{$data.shop_name|default=''}" lay-reqtext="请填写门店名称" lay-verify="required" placeholder="请输入门店名称" autocomplete="off" class="layui-input">
                                </div>
                            </div>
                            
                            <div class="layui-form-item">
                                <label class="layui-form-label">门店简介</label>
                                <div class="layui-input-block">
                                    <input type="text" name="intro" value="{$data.intro|default=''}" lay-reqtext="请填写门店简介" lay-verify="required" placeholder="请输入门店简介" autocomplete="off" class="layui-input">
                                </div>
                            </div>
                            <div class="layui-form-item" pane>
                                <label class="layui-form-label">门店类别</label>
                                <div class="layui-input-block">
                                    <select name="type" id="">
                                        <option value="">请选择</option>
                                        {volist name="$data['store_types']" id="vo"}
                                        <option value="{$vo}" {if isset($data['type'])&&$data['type']==$vo}selected{/if}>{$vo}</option>
                                        {/volist}
                                    </select>
                                </div>
                            </div>

                            <div class="layui-form-item">
                                <label class="layui-form-label">联系手机</label>
                                <div class="layui-input-block">
                                    <input type="text" name="phone" value="{$data.phone|default=''}" lay-reqtext="请填写门店手机号" lay-verify="required|phone" placeholder="请输入门店手机号" autocomplete="off" class="layui-input">
                                </div>
                            </div>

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
                                <label class="layui-form-label">维度</label>
                                <div class="layui-input-inline">
                                    <input type="text" class="layui-input" name="lat" lay-verify="number" value="{$data.lat|default=0}">

                                </div>
                                <label class="layui-form-label">经度</label>
                                <div class="layui-input-inline">
                                    <input type="text" class="layui-input" name="lng" lay-verify="number" value="{$data.lng|default=0}">

                                </div>


                            </div>

                            <div class="layui-form-item">
                                <label class="layui-form-label">门店地址</label>
                                <div class="layui-input-block">
                                    <input type="text" name="address" value="{$data.address|default=''}" lay-reqtext="请填写门店地址" lay-verify="required" placeholder="请输入门店地址" autocomplete="off" class="layui-input">
                                </div>
                            </div>
                        
                            <div class="layui-form-item">
                                <label class="layui-form-label">营业时间</label>
                                <div class="layui-input-block">
                                    <input type="text" id="laydate-box" name="day_time" value="{$data.day_time|default=''}" lay-reqtext="请填写营业时间" lay-verify="required" placeholder="请输入营业时间" autocomplete="off" class="layui-input">
                                </div>
                            </div>
                            <div class="layui-form-item clearfix">
                            <div class="layui-upload clearfix">
                                <button type="button" class="layui-btn layui-bg-light-blue" id="uploadfiy-btn"><i class="layui-icon"></i>上传图片</button> 
                                <blockquote class="layui-elem-quote layui-quote-nm clearfix" style="margin-top: 10px;">
                                    预览图：
                                    <div class="layui-upload-list" id="uploadfiy-list-box">
                                        {if !empty($photo)}
                                        {volist name="photo" id="value"}
                                        <div class="uploadfiy-box">
                                            <input type="hidden" name="images[]" value="{$value}">
                                            <a class="upload-image"><img src="{$value}"></a>
                                            <div class="uploadfiy-button">
                                                <a href="javascript:;" class="n6-thumb active">选择</a>
                                                <a href="javascript:;"></a>
                                                <!-- <a href="javascript:;" class="n6-delete">删除</a> -->
                                            </div>
                                        </div>
                                        {/volist}
                                        {/if}
                                    </div>
                                </blockquote>
                            </div>
                        </div>
                            <div class="layui-form-item">
                            <input type="hidden" name="photo" value="{$data.photo|default=''}">
                                <input type="hidden" name="id" value="{$data.id|default=0}">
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

<script type="text/javascript">
    function photo(array){
        for(var i = 0; i < array.length; i++){
            var string = '<div class="uploadfiy-box">';
            string += '<input type="hidden" name="images[]" value="'+array[i]+'">';
            string += '<a class="upload-image"><img src="'+array[i]+'"></a>';
            string += '<div class="uploadfiy-button">';
            string += '<a href="javascript:;" class="n6-thumb">选择</a>';
            string += '<a href="javascript:;"></a>';
            // string += '<a href="javascript:;" class="n6-delete">删除</a>';
            string += '</div>';
            string += '</div>';
            $("#uploadfiy-list-box").append(string);
        }
        layui.layer.closeAll();
    }
    $(function () {
        layui.use(["form", "element",'layer','laydate'], function () {
            var form = layui.form;
            var layer = layui.layer;
            var laydate = layui.laydate;

            laydate.render({
                elem: '#laydate-box'
                ,type: 'time'
                ,range: true
            });

            form.on('select(province-filter)', function(data){
                if(data.value == ""){
                    return true;
                }

                $.get("{:url('common.ajax/get_area')}",{
                    "id" : data.value
                },function (result){
                    if(result.code){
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

                $.get("{:url('common.ajax/get_area')}",{
                    "id" : data.value
                },function (result){
                    if(result.code){
                        $('[name="area"]').html(result.data);
                        layui.form.render();
                    }else{
                        layer.msg(result.info,{ icon : 2 });
                    }
                },"json");
            });

            form.on('submit(layui-submit-filter)', function (data) {
                var index = layer.load(1, { shade: [0.2,'#fff'] });
                $.post('{:createUrl("editor")}', data.field, function (result) {
                    layer.close(index);
                    if(result.code){
                        layer.msg(result.msg, {
                            time: 0
                            ,btn: ['继续发布', '返回列表']
                            ,yes: function(index){
                                window.location.href = '{:createUrl("editor")}';
                            }
                            ,btn2: function (index, layero){
                                window.location.href = '{:createUrl("index")}';
                            }
                        });
                    }else{
                        layer.msg(result.msg,{ icon :2 });
                    }
                }, "json");
                return false;
            });
             //多图片上传
           $("#uploadfiy-btn").on("click",function (){
               layer.open({
                   type: 2,
                   title: '图库列表',
                   shadeClose: true,
                   shade: 0.3,
                   area: ['1100px', '600px'],
                   content: '{:createUrl("common.material/index",["type"=>"image","callback"=>"photo","module"=>"goods","method"=>"photo"])}'
               });
           });
           $(document).on("click",".n6-thumb",function (){
               if($(this).is(".active")){
                   $(this).removeClass("active");
                   $('[name="photo"]').val("");
                   return false;
               }
               
               $(".n6-thumb").removeClass("active");
               $(this).addClass("active");
               var pt = $(this).parent().parent();
               $('[name="photo"]').val(pt.find("img").attr("src"));
                return false;
           });
        });
    });
</script>