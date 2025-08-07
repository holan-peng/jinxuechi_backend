<div class="register-wrap clear">
    <div class="register-container clear">
        <div class="register-box">
            <div class="register-title">
                <span class="reg-new">会员注册</span>
                <span class="exist-login">还没帐号？<a href="{:url('users/login')}" class="login-btn">登录</a></span>
            </div>
            <div class="registration-box">
                <form action="" method="post" id="theForm">
                    <div class="reg-center">
                        <span class="reg-left">用户名：</span>
                        <span class="register-input"><input class="regi-input" type="text" name="username" autocomplete="off" /></span>
                    </div>
                    <div class="reg-center">
                        <span class="reg-left">手机：</span>
                        <span class="register-input"><input class="regi-input" type="text" name="phone" autocomplete="off" /></span>
                    </div>
                    <div class="reg-center">
                        <span class="reg-left">密码：</span>
                        <span class="register-input"><input class="regi-input" type="password" name="password" autocomplete="off" /></span>
                    </div>
                    <div class="reg-center">
                        <span class="reg-left">确认密码：</span>
                        <span class="register-input"><input class="regi-input" type="password" name="confirm_password" autocomplete="off" /></span>
                    </div>
                    <div class="code-center">
                        <span class="reg-left">验证码：</span>
                        <span class="logincode-input"><input type="text" class="c-input-text" name="code" placeholder="请输入验证码" autocomplete="off" /></span>
                        <span class="code-img">
                            <img src="{:url('users/verify')}" alt="code" />
                        </span>
                    </div>
                    <div class="code-center">
                        <span class="reg-left">短信验证码：</span>
                        <span class="logincode-input"><input type="text" class="c-input-text" name="sms_code" placeholder="请输入短信验证码" autocomplete="off" /></span>
                        <span class="code-img">
                            <input type="button" class="sms-btn" value="发送">
                        </span>
                    </div>
                    <div class="agree-clause">
                        <span class="bear-pass"><label><input class="check agree" type="checkbox" /></label>同意《<a href="javascript:;" id="agree-btn">用户条款&条件</a>》</span>
                    </div>
                    <div class="finish-registration">
                        <a class="finish-btn" href="javascript:;">注&nbsp;册</a>
                    </div>
                </form>
            </div>
        </div>
        <div class="register-center">
            <div class="register-text">
                <span class="charge-cent">使用其它帐号登录</span>
                {volist name="oauth" id="item"}
                <div class="contact-submit enroll-btn"><a class="oauth-btn" href="{:url('oauth/index',['id'=>$item.id])}"><i class="{$item.icon} fa-oauth-box"></i>{$item.name}</a></div>
                {/volist}
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(function (){
        $('[name="username"]').focus();
        layui.use(["layer"],function(){
            var layer = layui.layer;

            $("#agree-btn").click(function (){
                layer.open({
                    title: "用户条款&条件",
                    type: 1,
                    skin: 'layui-layer-rim', //加上边框
                    area: ['820px', '540px'], //宽高
                    content: '<div style="padding: 10px;">{$reg|raw}</div>'
                });
            });


            $('[alt="code"]').on("click",function (){
                var timenow = new Date().getTime();
                var url = "{:url('verify')}" + '?t=' + timenow;
                $(this).attr('src', url);
            });

            var time = 60;
            var timer = null;
            var sendTime = function (){
                timer = setInterval(function () {
                    if(time <= 0){
                        clearInterval(timer);
                        time = 60;
                        $(".sms-btn").removeClass("send-on").css("color","#333").val("发送");
                    }else{
                        $(".sms-btn").addClass("send-on").css("color","#999").val(""+(--time)+"秒后重发");
                    }
                },1000);
            };

            $(".sms-btn").on("click",function (){
                if($(this).is(".send-on")){
                    return ;
                }

                var username = $.trim($('[name="username"]').val());
                var phone = $.trim($('[name="phone"]').val());
                var password = $.trim($('[name="password"]').val());
                var confirm_password = $.trim($('[name="confirm_password"]').val());
                var code = $.trim($('[name="code"]').val());

                if(username.length <= 0){
                    layer.msg("请填写用户名");
                    return false;
                }else if(password.length <= 0){
                    layer.msg("请填写用密码");
                    return false;
                }else if(confirm_password.length <= 0){
                    layer.msg("请填写用确认密码");
                    return false;
                }else if(code.length <= 0){
                    layer.msg("请填写用验证码");
                    return false;
                }else if(phone.length <= 0){
                    layer.msg("请填写用验证码");
                    return false;
                }

                $.post("{:createUrl('send_sms')}",{
                    phone: phone,
                    type: "register"
                },function (res) {
                    if(res.status){
                        layer.msg(res.info,{ icon : 1 });
                        sendTime();
                    }else{
                        layer.msg(res.info,{ icon : 2 });
                    }
                },"json");
            });

            $(document).keypress(function(e) {
                if (e.ctrlKey && e.which == 13 || e.which == 10) {
                    $('.finish-btn').click();
                    document.body.focus();
                } else if (e.shiftKey && e.which == 13 || e.which == 10) {
                    $('.finish-btn').click();
                } else if (e.which == 13) {
                    $('.finish-btn').click();
                }
            });

            $('.finish-btn').on("click",function (){
                var that = $(this);
                if($(that).is(".on")){
                    return false;
                }
                if(!$('.agree').is(":checked")){
                    layer.msg("请接受服务条款",{ icon : 2 });
                    return false;
                }

                $(that).addClass("on");
                $.post('{:url("users/register")}',$("#theForm").serialize(),function(result){
                    if(result.status){
                        layer.msg(result.info,{ time:3000 },function (){
                            window.location.href = result.data;
                        });
                    }else{
                        layer.msg(result.info,{ icon : 2 });
                        $(that).removeClass("on");
                        $('[alt="code"]').trigger("click");
                    }
                },"json");
                return false;
            });
        });
    });
</script>