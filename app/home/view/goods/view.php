<!-- list -->
<div class="title-textbox">
    <a href="/">首页</a>&nbsp;<em>/</em>
    {volist name="nav" id="item"}
    <a href="{:url('category/index',['id'=>$item.id])}">{$item.title}</a>&nbsp;<em>/</em>
    {/volist}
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
            <div class="cosy-box">
                <div class="cosy-cent">
                    <a href="javascript:;" id="favorite-button" class="collect-ico">{if $data.favorite_flag}己收藏{else}收藏商品{/if}（{$data.favorite_count}）</a>
                </div>
                <div class="report"><a class="report-btn" href="javascript:;">举报</a></div>
            </div>
        </div>

        <div class="product-right-details clear">
            <form action="{:url('order/confirm')}" method="post" id="goodsForm">
                <input type="hidden" name="num">
                <input type="hidden" name="sku_id">
                <input type="hidden" name="id" value="{$data.goods.id}">
                <input type="hidden" name="type" value="buy">
                <div class="details-product-center">
                    <div class="business-product-title">
                        <span>{$data.goods.title}</span>
                    </div>
                    <div class="present-text">{$data.goods.briefly}</div>
                    <div class="marked-price-box clear">
                        <div class="retails-text">
                            <div class="rates-value">商城价：</div>
                            <div class="rates-number"><span class="p-size">￥</span><span id="sell-price-box">{$data.goods.sell_price}</span></div>
                        </div>
                        <div class="retails-text">
                            <div class="rates-value">市场价：</div>
                            <div class="elide-price">￥{$data.goods.market_price}</div>
                        </div>
                        <div class="evtion">
                            <div class="ev-l">商品评价：</div>
                            <div class="evaluate-text" id="rate-box">

                            </div>
                            <span class="part-in"><a>共有{$data.comment_count}个评价</a></span>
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
                                <span><a id="buy-cart" class="shop-btn" href="javascript:;">立即购买</a></span>
                                <span><a id="add-cart" class="shop-btn" href="javascript:;">加入购物车</a></span>
                                <span class="stock-text">库存<i>{$data.store_nums}</i>件</span>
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
                $("#sell-price-box").html(arr.sell_price);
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
            if(num+1 >= store){
                $(".input-regula").val(store);
            }else{
                $(".input-regula").val(num+1);
            }
        });

        $(".input-regula").on("change",function (){
            var num = parseInt($.trim($(".input-regula").val()));
            var store = parseInt($.trim($('#store_nums').text()));
            if(num - 1 == 0){
                $(".input-regula").val(1);
            }

            if(num > store){
                $(".input-regula").val(store);
            }
        });

        function openBuy(){
            $('#add-cart').removeClass('disabled');
        }

        function closeBuy(){
            $('#add-cart').addClass('disabled');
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

        $("#add-cart").on("click",function (){
            if(!checkSpecSelected()){
                layer.msg("请选择商品规格",{ icon : 2 });
                closeBuy();
                return false;
            }else{
                openBuy();
            }

            var specArray = [];
            $('.choice-box').each(function(){
                specArray.push($(this).find('li.need').attr('data-keys'));
            });

            var sku = specArray.join("_");
            var num = parseInt($.trim($('#store_nums').val()));
            if(sku != ''){
                var js = $.parseJSON(products);
                sku = js[sku].product_id;
            }
            $.post("{:url('cart/add')}",{ num : num,sku_id : sku, id : {$data.goods.id} },function (result){
                if(result.status){
                    getCart();
                    layer.msg(result.info,{ icon : 1 });
                }else{
                    layer.msg(result.info,{ icon : 2 });
                }
            },"json");
        });

        rate.render({ elem: '#rate-box' ,value: {$data.comment_point} ,readonly: true });

        $("#favorite-button").on("click",function (){
            $.get("{:url('favorite',['id'=>$data.goods.id])}",function(result){
                if(result.status){
                    $("#favorite-button").html(result.data);
                    layer.msg(result.info,{ icon : 1 });
                }else{
                    layer.msg(result.info,{ icon : 2 });
                }
            },"json");
        });

        $(".report-btn").on("click",function (){
            layer.prompt({title: '举报信息', formType: 2}, function(text, index){
                $.post("{:url('report',['id'=>$data.goods.id])}",{ message : text },function (result){
                    if(result.status){
                        layer.close(index);
                        layer.msg(result.info,{ icon : 1 });
                    }else{
                        layer.msg(result.info,{ icon : 2 });
                    }
                },"json");
            });
        });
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
                    {$data.goods.content|raw|default=""}
                </div>
                <div id="comments-list-box" class="goods-tab-box"></div>
                <script type="text/javascript">
                    $.get("{:url('comments/index',['id'=>$data.goods.id,'type'=>'goods'])}",function (result){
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



