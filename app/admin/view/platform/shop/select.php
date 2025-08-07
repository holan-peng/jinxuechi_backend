<div class="row content-nav">
    <div class="col-xs-12">
        <ul>
            <li><a href="javascript:;"><i></i>&nbsp;店铺装修</a></li>
            <li><a href="javascript:;">店铺管理</a></li>
        </ul>
    </div>
</div>

<section class="content clearfix">
    <blockquote class="layui-elem-quote" style="font-size: 13px;background: #fff;border-left-color: #3c8dbc;">
        <p> ⚬ 装修漂亮的店铺能够提高顾客的驻留时间和提高订单成交量</p>
        <p> ⚬ 允许店铺在每个端上展示不同的数据，创建不同活动页面，实现线上推广转化，提升店铺的销量。</p>
        <p> ⚬ 满足不同用户在各种场景下页面的设计样式及推广方式。</p>
    </blockquote>
    <div class="template-list">
        {volist name="data" id="vo"}
        <div class="template-item">
            <div class="item-image">
                <img src="{__SYSTEM_PATH__}/images/{$vo.type}.jpg" alt="">
            </div>
            <div class="item-name">{$vo.name}</div>
            <div class="item-layer">
                <a href="{:createUrl('manage',['type'=>$vo.type,'code'=>'home'])}">去装修</a>
            </div>
        </div>
        {/volist}
    </div>
</section>


<script>
$(".template-item").on({
    mouseover: function (){
        $(this).find(".item-layer").show();
    },
    mouseout: function (){
        $(this).find(".item-layer").hide();
    }
});
</script>

<style type="text/css">
    .template-list {
        display: flex;
        flex-wrap: wrap;
        padding: 20px;
        background-color: #fff;
    }
    .template-list .template-item {
        overflow: hidden;
        box-sizing: border-box;
        position: relative;
        padding: 10px;
        margin-left: 30px;
        margin-bottom: 30px;
        width: 250px;
        height: 400px;
        border: 1px solid #e9e9e9;
        border-radius: 6px;
    }
    .template-list .item-image img{
        width: 228px;
        height: 350px;
    }
    .template-list .item-name{
        width: 100%;
        height: 40px;
        line-height: 40px;
        text-align: center;
    }
    .template-list .item-layer {
        display: none;
        position: absolute;
        left: 0;
        right: 0;
        top: 0;
        bottom: 0;
        background-color: rgba(0,0,0,.6);
        text-align: center;
    }
    .template-list .item-layer a {
        color: #fff;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%,-50%);
        font-size: 15px;
        border: 1px solid #fff;
        height: 40px;
        line-height: 40px;
        width: 100px;
        border-radius: 4px;
    }
</style>




