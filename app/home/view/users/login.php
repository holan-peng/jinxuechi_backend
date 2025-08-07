<div class="register-wrap clear">
    <div class="register-container clear">
        <div class="register-box">
            <div class="register-title">
                <span class="reg-new">会员登录</span>
                <span class="exist-login">还没帐号？<a href="{:url('users/register')}" class="login-btn">注册</a></span>
            </div>
            <div class="registration-box">
                <form action="" method="post" id="theForm">
                    <div class="reg-center">
                        <span class="reg-left">用户名：</span>
                        <span class="register-input"><input type="text" class="regi-input" name="username" placeholder="手机/邮箱/用户名" autocomplete="off"></span>
                    </div>
                    <div class="reg-center">
                        <span class="reg-left">密码：</span>
                        <span class="register-input"><input type="password" class="regi-input" name="password" placeholder="请输入密码" autocomplete="off"></span>
                    </div>
                    <div class="code-center">
                        <span class="reg-left">验证码：</span>
                        <span class="logincode-input"><input type="text" class="c-input-text" name="code" placeholder="请输入验证码" autocomplete="off"></span>
                        <span class="code-img"><img src="{:url('users/verify')}" alt="code" /></span>
                    </div>
                    <div class="agree-clause">
                        <span class="bear-pass"><label><input class="check" type="checkbox" name="auto_login" value='1' />记住密码</label></span>
                        <a href="{:url('users/forget')}" class="forget-pass">忘记密码？</a>
                    </div>
                    <div class="finish-registration">
                        <a class="finish-btn" href="javascript:;">登&nbsp;录</a>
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

            $('[alt="code"]').on("click",function (){
                var timenow = new Date().getTime();
                var url = "{:url('verify')}" + '?t=' + timenow;
                $(this).attr('src', url);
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

                $(that).addClass("on");
                $.post('{:url("users/login")}',$("#theForm").serialize(),function(result){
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
