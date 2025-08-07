<template id="layout-menu">
    <div>
        <section class="content clearfix">
            <div class="layui-editor-box">
                <div class="shop-wrap clearfix">
                    <div class="shop-menu">
                        <div class="widget-wrap">
                            <div class="widget-title">
                                <div class="widget-text">组件库</div>
                            </div>

                            <div class="widget-list">
                                <div class="widget-item">
                                    <div class="widget-item-box">
                                        <ul>
                                            <li
                                                class="widget-item-li"
                                                v-for="(item, index) in menu.setting"
                                                :key="index"
                                                @click="settingWidget(item,index)"
                                            >
                                                <div><i class="fa" :class="item.icon"></i></div>
                                                <div class="text">{{ item.name }}</div>
                                            </li>
                                        </ul>
                                    </div>

                                    <div class="widget-item-title">媒体组件</div>
                                    <div class="widget-item-box">
                                        <ul>
                                            <draggable tag="ul" :list="menu.media"
                                                       :group="{name: 'widget', pull: 'clone', put: false}"
                                                       v-bind="{sort: false,ghostClass: 'ghost',animation: 150}">
                                                <li class="widget-item-li"
                                                    v-for="(item, index) in menu.media" :key="index"
                                                >
                                                    <div><i class="fa" :class="item.icon"></i></div>
                                                    <div class="text">{{ item.name }}</div>
                                                </li>
                                            </draggable>
                                        </ul>
                                    </div>

                                    <div class="widget-item-title">商城组件</div>
                                    <div class="widget-item-box">
                                        <ul>
                                            <draggable tag="ul" :list="menu.shop"
                                                       :group="{name: 'widget', pull: 'clone', put: false}"
                                                       v-bind="{sort: false,ghostClass: 'ghost',animation: 150}">
                                                <li class="widget-item-li"
                                                    v-for="(item, index) in menu.shop" :key="index"
                                                >
                                                    <div><i class="fa" :class="item.icon"></i></div>
                                                    <div class="text">{{ item.name }}</div>
                                                </li>
                                            </draggable>
                                        </ul>
                                    </div>

                                    <div class="widget-item-title">工具组件</div>
                                    <div class="widget-item-box">
                                        <ul>
                                            <draggable tag="ul" :list="menu.utils"
                                                       :group="{name: 'widget', pull: 'clone', put: false}"
                                                       v-bind="{sort: false,ghostClass: 'ghost',animation: 150}">
                                                <li class="widget-item-li"
                                                    v-for="(item, index) in menu.utils" :key="index"
                                                >
                                                    <div><i class="fa" :class="item.icon"></i></div>
                                                    <div class="text">{{ item.name }}</div>
                                                </li>
                                            </draggable>
                                        </ul>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>

                    <div class="shop-content">
                        <div class="shop-header"></div>
                        <div class="shop-main clear">
                            <div class="shop-mobile">
                                <draggable
                                    v-model="array"
                                    :group="{ name: 'widget'}"
                                    v-bind="{sort: true,ghostClass: 'ghost',dragClass:'dragItem',scroll: true,scrollSensitivity:100,scrollSpeed:1000,animation: 100}"
                                    class="layout-list"
                                    @add="draggableStart"
                                    @update="draggableEnd"
                                    @remove="draggableRemove"
                                    :style="settingStyle"
                                >
                                    <template v-for="(item, index) in array">
                                        <div
                                            class="layout-main clearfix"
                                            :key="item.key"
                                            @click="draggableWidget(index)"
                                            :class="{ active: editData.key === item.key}"
                                        >

                                            <!-- 幻灯片 -->
                                            <div v-if="item.type === 'slider'" class="drag lay-item lay-slider">
                                                <div class="block">
                                                    <div :style="'margin-top:'+item.value.marginTop+'px;margin-bottom:'+item.value.marginBottom+'px;margin-left:'+item.value.marginLeft+'px;margin-right:'+item.value.marginRight+'px;'">
                                                        <el-carousel :style="'border-radius:'+item.value.border+'px;'" arrow="never" trigger="click" :height="''+item.value.height+'px'" :interval="item.value.duration">
                                                            <el-carousel-item v-for="(value,j) in item.value.list" :key="j">
                                                                <h3 v-if="!value.thumb_image" class="small">请上传图片</h3>
                                                                <img v-if="value.thumb_image" :src="value.thumb_image" style="width: 100%; height: 100%;">
                                                            </el-carousel-item>
                                                        </el-carousel>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- 图片 -->
                                            <div v-if="item.type === 'images'" class="drag lay-item">
                                                <div :style="'margin-top:'+item.value.marginTop+'px;margin-bottom:'+item.value.marginBottom+'px;margin-left:'+item.value.marginLeft+'px;margin-right:'+item.value.marginRight+'px;'">
                                                    <div class="block lay-images" :style="'border-radius:'+item.value.border+'px;height:'+item.value.height+'px;min-height:'+item.value.height+'px;'">
                                                        <h3 v-if="!item.value.list[0].thumb_image" class="small">请上传图片</h3>
                                                        <img v-if="item.value.list[0].thumb_image" :src="item.value.list[0].thumb_image" style="width: 100%; height: 100%;" :style="'border-radius:'+item.value.border+'px;height:'+item.value.height+'px;min-height:'+item.value.height+'px;'">
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- 图片分组 -->
                                            <div v-if="item.type === 'image-group'" class="drag lay-item lay-image-group" :class="'image-group-row-'+item.value.style">
                                                <div class="clearfix">
                                                    <template v-if="item.value.style==0">
                                                        <div class="display">
                                                            <div class="image-group-left">
                                                                <img :src="item.value.list[0].thumb_image||'{__SYSTEM_PATH__}/images/a3mall.png'" alt="">
                                                            </div>
                                                            <div class="image-group-right">
                                                                <div class="image-group-right1">
                                                                    <img :src="item.value.list[1].thumb_image||'{__SYSTEM_PATH__}/images/a3mall.png'" alt="">
                                                                </div>
                                                                <div class="image-group-right2">
                                                                    <div class="left">
                                                                        <img :src="item.value.list[2].thumb_image||'{__SYSTEM_PATH__}/images/a3mall.png'" alt="">
                                                                    </div>
                                                                    <div class="right">
                                                                        <img :src="item.value.list[3].thumb_image||'{__SYSTEM_PATH__}/images/a3mall.png'" alt="">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </template>
                                                    <template v-else>
                                                        <div
                                                            class="image-group-wrap"
                                                            v-for="(img,key) in item.value.list"
                                                            :key="key"
                                                            :style="{padding:item.value.margin+'px'}"
                                                        >
                                                            <img :src="img.thumb_image||'{__SYSTEM_PATH__}/images/a3mall.png'" alt="">
                                                        </div>
                                                    </template>
                                                </div>
                                            </div>

                                            <!-- 视频 -->
                                            <div v-if="item.type === 'video'" class="drag lay-item lay-video">
                                                <div class="video-wrap" v-for="(video,key) in item.value.list">
                                                    <video :src="video.url" :poster="video.thumb_image" controls="controls" width="100%" height="200px;"></video>
                                                </div>
                                            </div>

                                            <!-- 文章 -->
                                            <div v-if="item.type === 'article'" class="drag lay-item lay-article">
                                                <div class="article-wrap clearfix" v-for="(article,key) in item.value.list">
                                                    <div class="article-left">
                                                        <div class="article-left-title">
                                                            {{article.title||'此处显示文章标题'}}
                                                        </div>
                                                    </div>
                                                    <div class="article-img">
                                                        <img :src="article.photo||'{__SYSTEM_PATH__}/images/a3mall.png'" alt="">
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- 内容分类 -->
                                            <div v-if="item.type === 'article-group'" class="drag lay-item lay-article">

                                                <div v-if="item.value.list.length > 0" class="article-wrap clearfix" v-for="(article,key) in item.value.list">
                                                    <div class="article-left">
                                                        <div class="article-left-title">
                                                            {{article.title||'此处显示文章标题'}}
                                                        </div>
                                                    </div>
                                                    <div class="article-img">
                                                        <img :src="article.photo||'{__SYSTEM_PATH__}/images/a3mall.png'" alt="">
                                                    </div>
                                                </div>

                                                <div v-if="item.value.list.length <= 0" class="article-wrap clearfix" v-for=" v in 2">
                                                    <div class="article-left">
                                                        <div class="article-left-title">
                                                            此处显示文章标题
                                                        </div>
                                                    </div>
                                                    <div class="article-img">
                                                        <span></span>
                                                    </div>
                                                </div>

                                            </div>

                                            <!-- 搜索 -->
                                            <div v-if="item.type === 'search'" class="drag lay-item lay-search">
                                                <div :style="'margin-top:'+item.value.marginTop+'px;margin-bottom:'+item.value.marginBottom+'px;padding-left:'+item.value.marginLeft+'px;padding-right:'+item.value.marginRight+'px;'">
                                                    <div class="lay-search-box">
                                                        <input v-model="item.value.keywords" class="lay-search-input" :style="'border-radius:'+item.value.border+'px'" />
                                                        <i class="fa fa-search"></i>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- 公告 -->
                                            <div v-if="item.type === 'notice'" class="drag lay-item lay-notice">
                                                <i class="fa fa-volume-off" :style="'color:'+item.value.color"></i>
                                                <div class="notice-right">
                                                    <div v-for="(notice,key) in item.value.list" :style="'color:'+item.value.color" class="notice-text">{{notice.title}}</div>
                                                </div>
                                            </div>

                                            <!-- 导航组 -->
                                            <div v-if="item.type === 'navbar'" class="drag lay-item lay-navbar" :class="'lay-navbar-row-'+item.value.limit">
                                                <div class="item" v-for="(nav,key) in item.value.list" :key="key">
                                                    <div class="item-image">
                                                        <img v-if="nav.thumb_image" :src="nav.thumb_image" alt="">
                                                        <span v-if="!nav.thumb_image"></span>
                                                    </div>
                                                    <p class="item-text">{{nav.text}}</p>
                                                </div>
                                            </div>

                                            <!-- 文字导航 -->
                                            <div v-if="item.type === 'textbar'" class="drag lay-item lay-tabbar" :class="'lay-tabbar-row-'+item.value.limit">
                                                <div class="item" v-for="(nav,key) in item.value.list" :key="key">
                                                    <p class="item-text">{{nav.text}}</p>
                                                </div>
                                            </div>

                                            <!-- 商品列表 -->
                                            <div v-if="item.type === 'goods'" class="drag lay-item lay-goods"  :class="item.value.display">
                                                <div v-if="item.value.layout==1">
                                                    <div class="goods-head">
                                                        <div>{{item.value.title}}</div>
                                                        <div v-if="item.value.lookMore == 'true'">查看更多></div>
                                                    </div>
                                                    <div
                                                        class="goods-item" v-for="(goods,key) in item.value.list"
                                                        :key="key"
                                                        :class="'column'+item.value.column"
                                                    >
                                                        <div class="goods-image">
                                                            <img :src="goods.photo||'{__SYSTEM_PATH__}/images/a3mall.png'" alt="">
                                                        </div>
                                                        <div class="goods-detail">
                                                            <p class="goods-name twolist-hidden">
                                                                {{goods.title||'此处显示商品名称'}}
                                                            </p>
                                                            <p class="goods-price">￥{{goods.sell_price||'199.00'}}</p>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div v-if="item.value.layout==2">
                                                    <div class="host-box">
                                                        <div class="host-title">
                                                            <span>{{item.value.title}}</span>
                                                            <span v-if="item.value.lookMore == 'true'">查看更多></span>
                                                        </div>
                                                        <div class="host-middle">
                                                            <div v-for="(goods,key) in item.value.list" :key="index" class="host-middle-box">
                                                                <span><img :src="goods.photo||'{__SYSTEM_PATH__}/images/a3mall.png'"></span>
                                                                <span>{{goods.title||'商品名称'}}</span>
                                                                <span>￥{{goods.sell_price||'199.00'}}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>

                                            <!-- 拼团 -->
                                            <div v-if="item.type === 'group'" class="drag lay-item lay-group lay-goods slide">
                                                <div class="goods-head">
                                                    <div>{{item.value.title}}</div>
                                                </div>
                                                <div class="group-item" v-for="(goods,key) in item.value.list" :key="key">
                                                    <div class="group-image">
                                                        <img :src="goods.photo||'{__SYSTEM_PATH__}/images/a3mall.png'" alt="">
                                                    </div>
                                                    <div class="group-detail">
                                                        <p class="group-name twolist-hidden">
                                                            {{goods.title||'此处显示商品名称'}}
                                                        </p>
                                                        <p class="group-price">￥{{goods.sell_price||'99.00'}}</p>
                                                        <p class="group-time"><span>剩余：</span><span class="time">21</span>:<span class="time">30</span>:<span class="time">45</span></p>
                                                        <span class="buy-icon"><i class="el-icon-shopping-cart-full"></i></span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- 团购 -->
                                            <div v-if="item.type === 'regiment'" class="drag lay-item lay-goods slide">
                                                <div class="goods-head">
                                                    <div>{{item.value.title}}</div>
                                                </div>
                                                <div class="group-item" v-for="(goods,key) in item.value.list" :key="key">
                                                    <div class="group-image">
                                                        <img :src="goods.photo||'{__SYSTEM_PATH__}/images/a3mall.png'" alt="">
                                                    </div>
                                                    <div class="group-detail">
                                                        <p class="group-name twolist-hidden">
                                                            {{goods.title||'此处显示商品名称'}}
                                                        </p>
                                                        <p class="group-price">￥{{goods.sell_price||'99.00'}}</p>
                                                        <p class="group-time"><span>剩余：</span><span class="time">21</span>:<span class="time">30</span>:<span class="time">45</span></p>
                                                        <span class="buy-icon"><i class="el-icon-shopping-cart-full"></i></span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- 秒杀 -->
                                            <div v-if="item.type === 'second'" class="drag lay-item lay-goods slide">
                                                <div class="goods-head">
                                                    <div>{{item.value.title}}</div>
                                                </div>
                                                <div class="group-item" v-for="(goods,key) in item.value.list" :key="key">
                                                    <div class="group-image">
                                                        <img :src="goods.photo||'{__SYSTEM_PATH__}/images/a3mall.png'" alt="">
                                                    </div>
                                                    <div class="group-detail">
                                                        <p class="group-name twolist-hidden">
                                                            {{goods.title||'此处显示商品名称'}}
                                                        </p>
                                                        <p class="group-price">￥{{goods.sell_price||'99.00'}}</p>
                                                        <p class="group-time"><span>剩余：</span><span class="time">21</span>:<span class="time">30</span>:<span class="time">45</span></p>
                                                        <span class="buy-icon"><i class="el-icon-shopping-cart-full"></i></span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- 优惠券 -->
                                            <div v-if="item.type === 'bonus'" class="drag lay-item lay-bonus">
                                                <!-- div class="bonus-item">
                                                    <div class="bonus-left">
                                                        <p>满300减30</p>
                                                    </div>
                                                    <div class="bonus-right">
                                                        <p class="bonus-f">订单减1.44元 减100元 </p>
                                                        <p>购买订单满2元 </p>
                                                        <p>{:date("Y-m-d H:i:s")} - {:date("Y-m-d H:i:s",strtotime("+5 day"))}</p>
                                                    </div>
                                                    <div class="bonus-btn">
                                                        立即领取
                                                    </div>
                                                </div -->
                                                <div class="bonus-wrap">
                                                    <div class="bonus-list">
                                                        <div class="bonus-box">
                                                            <div class="l">
                                                                <span><i>￥</i>10</span>
                                                            </div>
                                                            <div class="m">
                                                                <div class="mm">
                                                                    <span>10元红包</span>
                                                                    <span>无门槛</span>
                                                                    <div>
                                                                        <span>{:date("Y-m-d")} 至</span>
                                                                        <span>{:date("Y-m-d",strtotime("+5 day"))}</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="r"><span>立即领取</span></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- 头部 -->
                                            <div v-if="item.type === 'header'" class="drag lay-item lay-header">
                                                <div class="head-wrap clearfix">
                                                    <div class="head-left">
                                                        <span :style="'color:'+item.value.titleColor">{{item.value.title}}</span>
                                                        <span :style="'color:'+item.value.ctitleColor">{{item.value.ctitle}}</span>
                                                    </div>
                                                    <div class="head-right">
                                                        <i :style="'color:'+item.value.titleColor" class="el-icon-shopping-cart-1"></i>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- 辅助空白 -->
                                            <div v-if="item.type === 'blank'" class="drag lay-item lay-blank" :style="{height:item.value.height+'px',backgroundColor:item.value.backgroundColor}"></div>

                                            <!-- 文本域 -->
                                            <div v-if="item.type === 'textarea'" class="drag lay-item lay-textarea">
                                                <div class="lay-search-c" v-html="item.value"></div>
                                            </div>

                                            <div @click.stop="draggableDelete(index)" class="btn-delete" v-if="editData.key === item.key">删除</div>
                                        </div>
                                    </template>
                                </draggable>
                            </div>
                            <div class="shop-button">
                                <span @click="save">提交并保存</span>
                            </div>
                        </div>
                    </div>

                    <layout-editor></layout-editor>
                </div>
            </div>
        </section>
    </div>
</template>
<style>
    .el-carousel__item h3 {
        color: #475669;
        font-size: 14px;
        opacity: 0.75;
        line-height: 150px;
        margin: 0;
        text-align: center;
    }

    .el-carousel__item:nth-child(2n) {
        background-color: #99a9bf;
    }

    .el-carousel__item:nth-child(2n+1) {
        background-color: #d3dce6;
    }
</style>
<script type="text/javascript">
    window.config = {
        array: {$pageConfig|raw|default="[]"}, // 页面默认数据
        settingData: {$settingData|raw|default="[]"}, // 页面默认数据
        articleCategory: {$articleTypeList|raw|default='[]'},
        categoryList: {$catList|raw|default='[]'},
        brandList: {$brandList|raw|default='[]'},
        select: {$linkType|raw|default='[]'},
        link: {$linkCategory|raw|default='[]'},
        customPages: {$customPage|raw|default='[]'},
        media:{$widget.media|raw|default='[]'},
        shop: {$widget.shop|raw|default='[]'},
        utils: {$widget.utils|raw|default='[]'},
        setting:{$widget.setting|raw|default='[]'}
    };
    Vue.component('layout-menu',{
        template: '#layout-menu',
        name:'layoutMenu',
        data() {
            return {
                array: [],
                editData: {},
                settingEditor:{},
                settingData:[],
                menu: {
                    media: config.media,
                    shop:  config.shop,
                    utils: config.utils,
                    setting: config.setting
                },
                settingStyle: {}
            }
        },
        methods: {
            settingWidget: function (item,index){
                if(this.settingData[index] == undefined){
                    this.settingData[index] = item;
                }

                this.setSettingWidget(this.settingData[index]);
            },
            setSettingWidget: function (data){
                this.settingEditor = data;
                this.bus.$emit('changeSettingWidget',data);
            },
            setSelectWidegt: function (data){
                this.editData = data;
                this.bus.$emit('changeSelectWidget', data);
            },
            deepClone: function (obj) {
                let result = Array.isArray(obj) ? [] : {}
                for (let key in obj) {
                    if (obj.hasOwnProperty(key)) {
                        if (typeof obj[key] === 'object') {
                            result[key] = this.deepClone(obj[key]) //递归复制
                        } else {
                            result[key] = obj[key]
                        }
                    }
                }
                return result;
            },
            draggableRemove:function(ev){
                this.setSelectWidegt({});
            },
            draggableStart:function(ev){
                var newIndex = ev.newIndex;
                var elKey = Date.now() + '_' + Math.ceil(Math.random() * 1000000);
                var newObj = this.deepClone(this.array[newIndex]);
                newObj.key = this.array[newIndex].type + '_' + elKey;
                this.$set(this.array, newIndex, newObj);
                this.setSelectWidegt(this.array[newIndex]);
            },
            draggableEnd:function(ev){},
            draggableWidget:function(index) {
                this.setSelectWidegt(this.array[index]);
            },
            deleteWidget(index) {
                if (this.array.length - 1 === index) {
                    if (index === 0) {
                        this.setSelectWidegt([]);
                    } else {
                        this.setSelectWidegt(this.array[index - 1]);
                    }
                } else {
                    this.setSelectWidegt(this.array[index + 1]);
                }
                this.$nextTick(() => {
                    this.array.splice(index, 1);
                })
            },
            draggableDelete:function(index){
                var that = this;
                layer.open({
                    title: '提示',
                    content: '确定要删除吗？',
                    btn: ['确定', '取消'],
                    yes: function (layIndex, layero) {
                        that.deleteWidget(index);
                        layer.close(layIndex)
                    },
                    btn2: function () {
                        return;
                    }
                });
            },
            save: function (){
                var params = [];
                if(this.settingData.length > 0){
                    params = this.array.concat(this.settingData);
                }else{
                    params = this.array;
                }

                var data = {
                    id: "{$pageId}",
                    data: params
                };

                $.post("{:createUrl('save',[],false,true)}", data, function (res) {
                    if (res.code) {
                        layer.msg(res.msg, { time: 1300 }, function () {});
                    } else {
                        layer.msg(res.msg);
                    }
                })
            }
        },
        watch:{
            settingEditor:{
                handler:function(val,oldval){
                    if(val.type == 'body'){
                        if(val.value.type == "1"){
                            this.settingStyle = {
                                backgroundColor: val.value.backgroundColor
                            }
                        }else if(val.value.type == "2"){
                            this.settingStyle = {
                                "background-color": "transparent",
                                "background-image": 'url('+val.value.thumb_image+')',
                                "background-repeat": "repeat-x"
                            }
                        }else{
                            this.settingStyle = {};
                        }
                    }
                },
                deep:true
            }
        },
        mounted() {
            if (config.array.length > 0) {
                for (var i = 0; i < config.array.length; i++) {
                    var item = config.array[i];
                    var elKey = Date.now() + '_' + Math.ceil(Math.random() * 1000000)
                    item.key = item.type + '_' + elKey
                }
                this.array = config.array;
            }

            if (config.settingData.length > 0) {
                for (var i = 0; i < config.settingData.length; i++) {
                    var item = config.settingData[i];
                    var elKey = Date.now() + '_' + Math.ceil(Math.random() * 1000000)
                    item.key = item.type + '_' + elKey
                    if(item.type=="body"){
                        this.settingEditor = item;
                    }
                }

                this.settingData = config.settingData;
            }
        }
    });
</script>

{include file="platform/shop/layout/editor" /}