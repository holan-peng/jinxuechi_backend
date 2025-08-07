{__NOLAYOUT__}
<!DOCTYPE html>
<html>
<head>
    <title></title>
    <meta charset="UTF-8">
    <link href="{__FRONT_PATH__}/layui/css/layui.css" rel="stylesheet" type="text/css"/>
    <link href="{__FRONT_PATH__}/css/style.css" rel="stylesheet" type="text/css"/>
    <script src="{__FRONT_PATH__}/js/jquery.min.js" type="text/javascript"></script>
    <script src="{__FRONT_PATH__}/layui/layui.js" type="text/javascript"></script>
    <style>
        .spec-wrap-box { width: 450px; }
        .ch-text { width: 340px; }
    </style>
</head>
<body>

{if $data.attribute}
<div style="width: 100%;float:left;">
    {volist name="data['attribute']" id="item"}
    <div class="choice-box spec-wrap-box clear">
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
</div>
<div style="width:100%; height: 20px; float:left;"></div>
<div style="width:90%; margin: 0 5%; float:left;">
    <button type="button" class="layui-btn layui-btn-normal layui-btn-fluid">确认</button>
</div>
{/if}
<script type="text/javascript">
    layui.use(["layer"],function (){
        var layer = layui.layer;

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

        $('[type="button"]').on("click",function () {
            if(!checkSpecSelected()){
                layer.msg("请选择商品规格",{ icon : 2 });
                return false;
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

            window.parent.location.href = '{:createUrl("card/address")}?id={$data.goods.id}&sku_id='+sku;
        });

    });
</script>
</body>
</html>