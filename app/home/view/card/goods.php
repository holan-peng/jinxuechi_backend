<div class="card-banner"></div>

<div class="card-box clear">

    <div class="cart-setp">

        <div class="cart-setp-box">

            <div class="setp-line-box active">
                <span>1</span>
                <span>卡券校验</span>
            </div>
            <div class="setp-line-box active">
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

    <div class="card-goods clear">
        <div class="card-goods-box clear">
            {volist name="list" id="vo"}
            <div class="card-goods-item">
                <div class="card-photo">
                    <img src="{$vo.photo}">
                </div>
                <div class="card-goods-info">
                    <div class="list-title">{$vo.title}</div>
                    <div>￥{$vo.sell_price}</div>
                </div>
                <div class="card-goods-selected">
                    <a href="javascript:;" data-id="{$vo.id}">选择此商品</a>
                </div>
            </div>
            {/volist}
        </div>
    </div>

</div>

<script type="text/javascript">
    layui.use(["layer"],function (){
        var layer = layui.layer;
        $(".card-goods-selected a").on("click",function (){
            $.post('{:createUrl("card/goods")}',{ id: $(this).attr("data-id") },function (res) {
                if(res.status == 1){
                    window.location.href = res.data;
                }else if(res.status == 2) {
                    layer.open({
                        type: 2,
                        title: '请选择商品规格',
                        shadeClose: true,
                        shade: 0.2,
                        area: ['480px', '350px'],
                        content: res.data
                    });
                }else{
                    layer.msg(res.info,{ icon : 2 });
                }
            },"json");
        });
    });
</script>