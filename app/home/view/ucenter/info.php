<!-- list -->
<div class="title-textbox">
    <a href="/">首页</a>&nbsp;<em>/</em>
    <a href="{:url('ucenter/index')}">会员中心</a>&nbsp;<em>/</em>
    <a>个人资料</a>
</div>

<!-- 会员 -->
<div class="member-container clear">
    {include file="common/ucenter_menu" /}
    <div class="member-sideright">
        <!-- 个人资料 -->
        <div class="order-container">
            <div class="obder-bg"><span class="morder-title">个人资料</span></div>
            <div class="return-goods-table">
                <form action="" method="post" id="theForm">
                    <table cellspacing="0" cellpadding="0">
                        <tr>
                            <th>用户名：</th>
                            <td>
                                <span class="text-mess-center">
                                    <input class="text-mess-input" type="text" value="{$data.username}" readonly="readonly" />
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>会员名称：</th>
                            <td>
                                <span class="text-mess-center">
                                    <input class="text-mess-input" type="text" name="nickname" value="{$data.nickname|default=''}" />
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>性别：</th>
                            <td>
                                <label class="bel-margin">
                                    <input class="radio-select-btn" type="radio" name="sex" value="0" {if empty($data.sex)}checked="checked"{/if} />保密
                                </label>
                                <label class="bel-margin">
                                    <input class="radio-select-btn" type="radio" name="sex" value="1" {if $data.sex == 1}checked="checked"{/if} />男
                                </label>
                                <label class="bel-margin">
                                    <input class="radio-select-btn" type="radio" name="sex" value="2" {if $data.sex == 2}checked="checked"{/if} />女
                                </label>
                            </td>
                        </tr>
                        <tr>
                            <th>生日：</th>
                            <td>
                                <span class="text-mess-center m-personal">
                                    <input class="text-mess-input" type="text" id="date-box" name="birthday" value="{if $data.birthday > 0}{$data.birthday|date='Y-m-d'}{/if}" /><i class="fete-ico"></i>
                                </span>
                            </td>
                        </tr>
                        <tr class="text-seat">
                            <th></th>
                            <td>
                                <p class="reason-margin">
                                    <a class="ask-btn" href="javascript:;" id="user-info-btn">提交</a>
                                </p>
                            </td>
                        </tr>
                    </table>
                </form>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    layui.use(["laydate","layer"],function (){
        var laydate = layui.laydate;
        laydate.render({ elem: '#date-box' });

        $("#user-info-btn").on("click",function (){
            if($(this).is("on")){
                return false;
            }

            var that = $(this);
            $(this).addClass("on");
            var index = layer.load(1, { shade: [0.2,'#fff'] });
            $.post("{:url('info')}",$("#theForm").serialize(),function (result){
                if(result.status){
                    layer.msg(result.info,{ icon : 1, time : 3000 },function (){
                        window.location.reload();
                    });
                }else{
                    that.removeClass("on");
                    layer.close(index);
                    layer.msg(result.info,{ icon : 2 });
                }
            },"json");
        });
    });
</script>