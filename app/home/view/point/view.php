<!-- list -->
<div class="title-textbox">
    <a href="/">首页</a>&nbsp;<em>/</em>
    <a href="{:url('point/index')}">积分商城</a>&nbsp;<em>/</em>
    <a href="{:url('goods/view',['id'=>$data.goods.id])}">{$data.goods.title}</a>
</div>

<!-- 商家产品详情 -->
<div class="business-details-wrap clear">
    <div class="business-details-container clear">
        <div class="product-left-details">
            <div class="carousel-box">
                <div class="carousel-picture">
                    {if !empty($data.photo.0.medium_image)}
                    <a href="javascript:;"><img class="image-zoom" src="{$data.photo.0.medium_image}" data-zoom-image="{$data.photo.0.origina_image}" alt="" /></a>
                    {/if}
                </div>
                <div class="details-small">
                    <a href="javascript:;" class="prev-btn"></a>
                    <a href="javascript:;" class="next-btn"></a>
                    <div class="details-hide">
                        <ul>
                            {if !empty($data.photo)}
                            {volist name="data['photo']" id="photo"}
                            <li><a href="javascript:;"><img src="{$photo.small_image}" data-image="{$photo.medium_image}" data-zoom-image="{$photo.origina_image}" alt="" /></a></li>
                            {/volist}
                            {/if}
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="product-right-details clear">
            <form action="{:url('order/confirm')}" method="post" id="goodsForm">
                <input type="hidden" name="num">
                <input type="hidden" name="sku_id">
                <input type="hidden" name="id" value="{$point.id}">
                <input type="hidden" name="type" value="point">
                <div class="details-product-center">
                    <div class="business-product-title">
                        <span>{$data.goods.title}</span>
                    </div>
                    {if $data.goods.briefly}
                    <div class="present-text">{$data.goods.briefly}</div>
                    {/if}

                    <div class="surplus-box">
                        <div class="surplus-left">
                            <span class="time" id="promotion" data-nowTime="{$point.now_time}" data-startTime="{$point.start_time}" data-endTime="{$point.end_time}">
                                <i class="before"></i>
                                <i class="day"></i>
                                <i class="hour"></i>
                                <i class="minute"></i>
                                <i class="second"></i>
                                <i class="after"></i>
                                <i class="tips"></i>
                            </span>
                        </div>
                        <div class="surplus-right">
                            己售 {$point.sum_count} 件
                        </div>
                    </div>
                    <div class="marked-price-box clear">
                        <div class="retails-text">
                            <div class="rates-value">积分：</div>
                            <div class="rates-number">{$point.point}</div>
                        </div>

                        <div class="retails-text">
                            <div class="rates-value">市场价：</div>
                            <div class="elide-price">￥<span id="sell-price-box">{$data.goods.sell_price}</span></div>
                        </div>

                        <div class="evtion">
                            <div class="ev-l">商品评价：</div>
                            <div class="evaluate-text" id="rate-box"></div>
                        </div>
                    </div>
                    <div class="alternatives-box">
                        {if $data.attribute}
                        {volist name="data['attribute']" id="item"}
                        <div class="choice-box clear">
                            <div class="ch-tit">{$item.name}：</div>
                            <div class="ch-text">
                                <ul>
                                    {volist name="item['list']" id="vo"}
                                    <li class="spec-values" data-keys="{$item.id}_{$vo.id}"><a href="javascript:;">{$vo.value}</a><span></span></li>
                                    {/volist}
                                </ul>
                            </div>
                        </div>
                        {/volist}
                        {/if}

                        <div class="regulation-join-box">
                            <div class="regulation-center">
                                <div class="regu-input"><input class="input-regula" id="store_nums" type="text" value="1" /></div>
                                <div class="regu-submit">
                                    <span class="plus-sign-btn"></span>
                                    <span class="redu-sign-btn"></span>
                                </div>
                            </div>
                            <div class="join-shopping-cart">
                                <span><a id="buy-cart" class="shop-btn" href="javascript:;">立即兑换</a></span>
                                <span class="stock-text">库存<i>{$point.store_nums}</i>件</span>
                            </div>
                        </div>

                        <div class="condition-text">
                            服务承诺：7天退货&nbsp;&nbsp;|&nbsp;&nbsp;
                            品质承诺&nbsp;&nbsp;|&nbsp;&nbsp;
                            破损补寄&nbsp;&nbsp;|&nbsp;&nbsp;急速物流
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script type="text/javascript">
    layui.use(["layer","rate"],function (){
        var layer = layui.layer;
        var rate = layui.rate;

        var isStatusBuy = false;

        $(".time").countdown({
            isStatus: function (status,index){
                isStatusBuy = status;
                if(status == 0 || status == 2){
                    $("#buy-cart").addClass("disabled");
                }else{
                    $("#buy-cart").removeClass("disabled");
                }
            }
        });

        var products = '{php}echo json_encode($data['products'],JSON_UNESCAPED_UNICODE){/php}';
        function checkSpecSelected(){
            if($('.choice-box').length == $('.choice-box .need').length){
                return true;
            }
            return false;
        }

        function check_status(){
            var specArray = [];
            $('.choice-box').each(function(index){
                var deta = $(this).find('li.need');
                if(deta.size() > 0){
                    specArray[index]=deta.attr("data-keys");
                }else{
                    specArray[index] = "[A-Za-z0-9_\:\,]+";
                }
            });

            var js = $.parseJSON(products);
            $('.choice-box').each(function(index){
                $(this).find("li").removeClass("disabled");
                var k = index;
                $(this).find("li").each(function(){
                    var temp = specArray.slice();
                    temp[k] = $(this).attr('data-keys');
                    var flage = false;
                    for(var obj in js){
                        var reg = new RegExp(temp.join("_"));
                        if(reg.test(obj) && js[obj].store_nums > 0) flage = true;
                    }
                    if(!flage) $(this).removeClass("need").addClass("disabled");
                });
            });
        }

        $(".spec-values").on("click",function (){
            var disabled = $(this).hasClass('disabled');
            if(disabled) return;
            var flage = $(this).hasClass('need');
            $(this).parent().parent().find("li").removeClass("need");
            if(!flage){
                $(this).addClass("need");
            }

            check_status();
            if(checkSpecSelected()){
                var specArray = [];
                $('.choice-box').each(function(){
                    specArray.push($(this).find('li.need').attr('data-keys'));
                });

                var js = $.parseJSON(products);
                var arr = js[specArray.join("_")];
                $(".rates-number").html(arr.sell_price);
                $(".elide-price").html("￥"+arr.market_price);
                $(".stock-text i").html(arr.store_nums);
            }
        });

        $(".redu-sign-btn").on("click",function (){
            var num = parseInt($.trim($(".input-regula").val()));
            if(num - 1 == 0){
                $(".input-regula").val(1);
            }else{
                $(".input-regula").val(num - 1);
            }
        });

        $(".plus-sign-btn").on("click",function (){
            var num = parseInt($.trim($(".input-regula").val()));
            var store = parseInt($.trim($('#store_nums').text()));
            var maxNum = parseInt('1');
            var n = num+1;
            if(n >= store){
                $(".input-regula").val(store);
            }else{
                $(".input-regula").val(n);
            }
        });

        $(".input-regula").on("change",function (){
            var maxNum = parseInt('1');
            var n = parseInt($(".input-regula").val());
            if(n > maxNum){
                $(".input-regula").val(maxNum);
                layer.msg("本商品只允许购买"+maxNum+"件",{ icon : 2 });
            }

            if(n == 0){
                $(".input-regula").val("1");
            }
        });

        function openBuy(){
            $('#buy-cart').removeClass('disabled');
        }

        function closeBuy(){
            $('#buy-cart').addClass('disabled');
        }

        function checkStoreNums(){
            var storeNums = parseInt($.trim($('#store_nums').text()));
            if(storeNums > 0){
                openBuy();
            }else{
                closeBuy();
            }
        }

        $("#buy-cart").on("click",function (){
            if(isStatusBuy == 0){
                layer.msg("活动己结束！");
                return false;
            }else if(isStatusBuy == 2){
                layer.msg("活动未开始！");
                return false;
            }

            if(!checkSpecSelected()){
                layer.msg("请选择商品规格",{ icon : 2 });
                $('#buy-cart').removeClass('disabled');
                return false;
            }else{
                $('#buy-cart').addClass('disabled');
            }

            var specArray = [];
            $('.choice-box').each(function(){
                specArray.push($(this).find('li.need').attr('data-keys'));
            });

            var sku = specArray.join("_");
            if(sku != ''){
                var js = $.parseJSON(products);
                sku = js[sku].product_id;
            }

            var num = parseInt($.trim($('#store_nums').val()));
            $('[name="num"]').val(num);
            $('[name="sku_id"]').val(sku);
            $("#goodsForm").submit();
            return false;
        });

        rate.render({ elem: '#rate-box' ,value: {$data.comment_point} ,readonly: true });

    });
</script>

<!-- 商品列表 -->
<div class="list-good-container clear">
    <div class="list-goods-left">
        <div class="sales-ranking-tit">热销商品</div>
        <div class="sales-ranking-text">
            <ul>
                {if !empty($data.goods_salt)}
                {volist name="data['goods_salt']" id="value"}
                <li>
                    <span><a href="{$value.url}"><img src="{$value.thumb}" alt="" /></a></span>
                    <p class="price-text">￥{$value.sell_price}</p>
                    <em class="pro-tit"><a href="{$value.url}" class="list-title">{$value.title}</a></em>
                </li>
                {/volist}
                {/if}
            </ul>
        </div>
    </div>
    <div class="list-goods-right">
        <!-- 产品详情-商品详情  -->
        <div class="product-commodity">
            <div class="product-commodity-title">
                <ul>
                    <li><a href="javascript:;">商品详情</a></li>
                    <li><a href="javascript:;">商品评价( <em class="color-red">{$data.comment_count}</em> )</a></li>
                </ul>
            </div>
            <div class="product-commodity-text">
                <div class="goods-tab-box commodity-picture">
                    <ul class="parameter clear">
                        {volist name="data['model']" id="model"}
                        <li>{$model.data_name}：{$model.attribute_value}</li>
                        {/volist}
                    </ul>
                    {$data.goods.content|raw}
                </div>
                <div id="comments-list-box" class="goods-tab-box"></div>
                <script type="text/javascript">
                    $.get("{:url('comments/index',['id'=>$data.goods.id,'type'=>'point'])}",function (result){
                        $("#comments-list-box").html(result.data);
                    },"json");

                    $(document).on("click",".pagination a",function (){
                        if($(this).is(".disabled") || $(this).is(".active")){
                            return false;
                        }

                        var url = $(this).attr("href");
                        $.get(url,function (result){
                            $("#comments-list-box").html(result.data);
                        },"json");

                        return false;
                    });
                </script>
            </div>
        </div>
    </div>
</div>



