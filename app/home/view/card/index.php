<div class="card-banner"></div>

<div class="card-box">

    <div class="cart-setp">

        <div class="cart-setp-box">

            <div class="setp-line-box active">
                <span>1</span>
                <span>卡券校验</span>
            </div>
            <div class="setp-line-box">
                <span>2</span>
                <span>兑换礼品</span>
            </div>
            <div class="setp-line-box">
                <span>3</span>
                <span>收货信息</span>
            </div>
            <div class="setp-line-box">
                <span>4</span>
                <span>完成提货</span>
            </div>

        </div>

    </div>

    <div class="card-title">卡券兑换</div>

    <div class="card-form">
        <div class="card-form-box">
            <form id="cardForm" action="{:createUrl('card/index')}" method="post">
                <input type="text" name="sn" placeholder="卡号">
                <input type="password" name="pwd" placeholder="卡密">
                <input type="button" id="card-next" value="下一步">
            </form>
            <div class="card-tips">
                <p>尊敬的用户您好：</p>
                <p>已兑换过的卡号、密码可继续输入查询兑换状态。</p>
                <p>注：密码中所有的字母都为大写字母。</p>
            </div>
        </div>
    </div>

</div>

<script type="text/javascript">
    layui.use(["layer"],function (){
        var layer = layui.layer;
        $("#card-next").on("click",function (){
            $.post($("#cardForm").attr("action"),$("#cardForm").serialize(),function (res) {
                if(res.status){
                    window.location.href = res.data;
                }else{
                    layer.msg(res.info,{ icon : 2 });
                }
            },"json");
        });
    });
</script>