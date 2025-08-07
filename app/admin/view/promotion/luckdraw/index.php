<div class="row content-nav">
    <div class="col-xs-12">
        <ul>
            <li><a href="javascript:;"><i></i>&nbsp;营销活动</a></li>
            <li><a href="javascript:;">抽奖活动</a></li>
        </ul>
    </div>
</div>

<section class="content clearfix">
    <blockquote class="layui-elem-quote" style="font-size: 13px;background: #fff;border-left-color: #3c8dbc;">
        <p>奖品概率：单个奖品中奖概率(0%-100%)，为0时将不参加抽奖，但会在前台显示</p>
        <p>奖品图片：图片大小直接上传50 x 50,单位px</p>
<!--        <p>商品奖品：如果会员抽中的奖品是商品，直接生成订单</p>-->
<!--        <p>优惠劵：在添加优惠劵时，选择类型->系统触发</p>-->
<!--        <p>类型值：类型值对应选择的【奖品类型】字段，选择积分时直接输入积分数量，如果是商品或者优惠劵直接输入对应的ID</p>-->
        <p>类型值：类型值对应选择的【奖品类型】字段，选择积分时直接输入积分数量</p>
    </blockquote>
    <div class="layui-editor-box">
        <div class="layui-tab layui-tab-brief layui-tab-bg layui-tab-content-box">
            <ul class="layui-tab-title">
                <li class="layui-this">基本信息</li>
            </ul>
            <form action="" class="layui-form layui-form-pane">
                <div class="layui-tab-content">
                    <div class="layui-tab-item layui-show">

                        <div class="layui-form-item">

                            <div class="layui-form-item">
                                <label class="layui-form-label">消耗积分</label>
                                <div class="layui-input-block">
                                    <input type="text" name="luckdraw[point]" value="{$data.point|default='20'}" required  lay-verify="required" placeholder="请输入积分" autocomplete="off" class="layui-input">
                                </div>
                            </div>

                            <label class="layui-form-label">参与次数</label>
                            <div class="layui-input-inline" style="width:100px">
                                <select name="luckdraw[type]" lay-verify="required">
                                    <option value="0" {if empty($data.type) || $data.type==0}selected{/if}>一共</option>
                                    <option value="1" {if isset($data.type) && $data.type==1}selected{/if}>每天</option>
                                </select>
                            </div>
                            <div class="layui-input-inline">
                                <input type="text" name="luckdraw[num]" value="{$data.num|default='3'}" lay-reqtext="请填写抽奖次数" lay-verify="required" placeholder="抽奖次数" autocomplete="off" class="layui-input">
                            </div>
                            <div class="layui-form-mid layui-word-aux">次</div>
                        </div>

                        <div class="layui-form-item">
                            <button id="add-table-btn" type="button" class="layui-btn layui-bg-light-blue">添加</button>
                        </div>

                        <div>
                            <table class="layui-table">
                                <colgroup>
                                    <col width="150">
                                    <col>
                                    <col width="150">
                                    <col width="150">
                                    <col width="150">
                                    <col width="150">
                                    <col width="160">
                                </colgroup>
                                <thead>
                                <tr>
                                    <th style="text-align:center">图片</th>
                                    <th style="text-align:center">名称</th>
                                    <th style="text-align:center">奖品类型</th>
                                    <th style="text-align:center">类型值</th>
                                    <th style="text-align:center">奖品数量</th>
                                    <th style="text-align:center">概率(0-100)</th>
                                    <th style="text-align:center">操作</th>
                                </tr>
                                </thead>
                                <tbody>
                                {if !empty($data.data)}
                                {volist name="data['data']" id="item"}
                                <tr>
                                    <td>
                                        <button type="button" class="layui-btn layui-btn-primary layui-btn-sm link-upload-btn">
                                            <i class="layui-icon layui-icon-upload"></i>
                                        </button>
                                        <div class="link-upload-image-box">
                                            <input type="hidden" name="luckdraw[data][id][]" value="{$item.id|default=''}">
                                            <input type="hidden" name="luckdraw[data][photo][]" value="{$item.photo|default=''}">
                                            <img class="layui-upload-img" src="{$item.photo|default='/static/images/default.jpg'}" style="max-width: 60px; max-height: 60px;" alt="">
                                        </div>
                                    </td>
                                    <td>
                                        <input type="text" name="luckdraw[data][name][]"value="{$item.name|default=''}" placeholder="请输入名称" autocomplete="off" class="layui-input">
                                    </td>
                                    <td>
                                        <select name="luckdraw[data][type][]" lay-verify="required">
                                            <option value="0"{if isset($item.type) && $item.type == 0} selected{/if}>谢谢参与</option>
                                            <option value="1"{if isset($item.type) && $item.type == 1} selected{/if}>积分</option>
<!--                                            <option value="2"{if isset($item.type) && $item.type == 2} selected{/if}>商品</option>-->
<!--                                            <option value="3"{if isset($item.type) && $item.type == 3} selected{/if}>优惠劵</option>-->
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" name="luckdraw[data][value][]" value="{$item.value|default='0'}" placeholder="请输入类型值" autocomplete="off" class="layui-input">
                                    </td>
                                    <td>
                                        <input type="text" name="luckdraw[data][num][]"value="{$item.store_nums|default='0'}" placeholder="请输入数量" autocomplete="off" class="layui-input">
                                    </td>
                                    <td>
                                        <input type="text" name="luckdraw[data][chance][]"value="{$item.chance|default='1'}" placeholder="请输入奖品概率" autocomplete="off" class="layui-input">
                                    </td>
                                    <td>
                                        <div class="layui-btn-group">
                                            <button type="button" class="layui-btn layui-btn-primary layui-btn-sm layui-button-up"><i class="layui-icon layui-icon-up"></i></button>
                                            <button type="button" class="layui-btn layui-btn-primary layui-btn-sm layui-button-down"><i class="layui-icon layui-icon-down"></i></button>
                                            <button type="button" class="layui-btn layui-btn-primary layui-btn-sm layui-button-remove"><i class="layui-icon layui-icon-delete"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                {/volist}
                                {/if}
                                </tbody>
                            </table>
                        </div>

                        <div class="layui-form-item">
                            <textarea name="luckdraw[content]" required lay-verify="required" placeholder="请输入" class="layui-textarea">{$data.content|raw|default=""}</textarea>
                            <div class="layui-form-mid layui-word-aux">苹果的条款声明需要放在最后</div>
                        </div>

                        <div class="layui-form-item">
                            <label class="layui-form-label">状态</label>
                            <div class="layui-input-block">
                                <input type="radio" name="luckdraw[status]" value="0" {if empty($data.status) || $data.status == 0}checked{/if} title="开启" checked>
                                <input type="radio" name="luckdraw[status]" value="1" {if isset($data.status) && $data.status == 1}checked{/if} title="关闭">
                            </div>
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

<div id="template-box" style="display: none;">
    <table>
        <tr>
            <td>
                <button type="button" class="layui-btn layui-btn-primary layui-btn-sm link-upload-btn">
                    <i class="layui-icon layui-icon-upload"></i>
                </button>
                <div class="link-upload-image-box">
                    <input type="hidden" name="luckdraw[data][id][]" value="0">
                    <input type="hidden" name="luckdraw[data][photo][]">
                    <img class="layui-upload-img" src="/static/images/default.jpg" style="max-width: 60px; max-height: 60px;" alt="">
                </div>
            </td>
            <td>
                <input type="text" name="luckdraw[data][name][]" placeholder="请输入名称" autocomplete="off" class="layui-input">
            </td>
            <td>
                <select name="luckdraw[data][type][]" lay-verify="required">
                    <option value="0">谢谢参与</option>
                    <option value="1">积分</option>
<!--                    <option value="2">商品</option>-->
<!--                    <option value="3">优惠劵</option>-->
                </select>
            </td>
            <td>
                <input type="text" name="luckdraw[data][value][]" placeholder="请输入类型值" autocomplete="off" class="layui-input">
            </td>
            <td>
                <input type="text" name="luckdraw[data][num][]" placeholder="请输入数量" autocomplete="off" class="layui-input">
            </td>
            <td>
                <input type="text" name="luckdraw[data][chance][]" placeholder="请输入奖品概率" autocomplete="off" class="layui-input">
            </td>
            <td>
                <div class="layui-btn-group">
                    <button type="button" class="layui-btn layui-btn-primary layui-btn-sm layui-button-up"><i class="layui-icon layui-icon-up"></i></button>
                    <button type="button" class="layui-btn layui-btn-primary layui-btn-sm layui-button-down"><i class="layui-icon layui-icon-down"></i></button>
                    <button type="button" class="layui-btn layui-btn-primary layui-btn-sm layui-button-remove"><i class="layui-icon layui-icon-delete"></i></button>
                </div>
            </td>
        </tr>
    </table>
</div>

<script type="text/javascript">
    function photo(array){
        var pt = $(".link-upload-btn.active").parent();
        $(".link-upload-image-box input",pt).val(array[0]);
        $(".link-upload-image-box img",pt).attr("src",array[0]);
        layui.layer.closeAll();
    }
    $(function () {
        layui.use(["form", "element",'layer'], function () {
            var form = layui.form;
            var layer = layui.layer;

            $(document).on("click",".link-upload-btn",function (){
                $(".link-upload-btn").removeClass("active");
                $(this).addClass("active");
                layer.open({
                    type: 2,
                    title: '图库列表',
                    shadeClose: true,
                    shade: 0.3,
                    area: ['1100px', '600px'],
                    content: '{:createUrl("common.material/index",["type"=>"image","callback"=>"photo","module"=>"luckdraw","method"=>"photo"])}'
                });
            });


            $("#add-table-btn").on("click",function (){
                if($(".layui-table tbody tr").length >= 8){
                    return ;
                }
                var tr = $("#template-box tr:first").clone();
                $(".layui-table tbody").append(tr);
                form.render('select');
            });

            if($(".layui-table tbody tr").length == 0){
                $("#add-table-btn").trigger("click");
            }

            $(document).on("click",".layui-button-remove",function (){
                if($(".layui-table tbody tr").length > 1){
                    $(this).parent().parent().parent().remove();
                }
                return false;
            });

            $(document).on("click", ".layui-button-down", function() {
                var current_tr = $(this).parent().parent().parent();
                current_tr.insertAfter(current_tr.next());
            });

            $(document).on("click", ".layui-button-up", function() {
                var current_tr = $(this).parent().parent().parent();
                if (current_tr.prev().html() != null) {
                    current_tr.insertBefore(current_tr.prev());
                }
            });

            form.on('submit(layui-submit-filter)', function (data) {
                var index = layer.load(1, { shade: [0.2,'#fff'] });
                $.post('{:createUrl("index")}', data.field, function (result) {
                    layer.close(index);
                    if(result.code){
                        layer.msg(result.msg, {
                            time: 0
                            ,btn: ['继续编辑']
                            ,yes: function(index){
                                window.location.reload();
                            }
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