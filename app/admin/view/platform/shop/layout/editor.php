<template id="layout-editor">
    <div>
        <div v-if="editData && Object.keys(editData).length > 0">
            <div class="layout-editor">
                <div class="editor-title">
                    <span>{{getSelectWgName(editData.type)}}</span>
                </div>
                <el-form ref="form" label-width="100px" label-position="left">
                    <!-- 轮播图 -->
                    <template v-if="editData.type=='slider'">
                        <div>
                            <div class="content-item">
                                <span class="item-label">切换时间：</span>
                                <div class="number-content ml20">
                                    <el-input :step="500" v-model.number="editData.value.duration" :min="0" placeholder="请输入内容"></el-input>
                                    <p class="layout-tip">轮播图自动切换的间隔时间，单位：毫秒</p>
                                </div>
                            </div>
                            <div class="content-item">
                                <span class="item-label">高度：</span>
                                <div class="number-content ml20">
                                    <el-input :step="500" v-model.number="editData.value.height" :min="0" placeholder="请输入内容"></el-input>
                                    <p class="layout-tip">轮播图高度，不用填写单位，单位：px</p>
                                </div>
                            </div>
                            <div class="content-item">
                                <span class="item-label">边框样式：</span>
                                <div class="number-content ml20">
                                    <el-slider v-model="editData.value.border"></el-slider>
                                </div>
                            </div>

                            <div class="content-item">
                                <span class="item-label">设置上边距：</span>
                                <div class="number-content ml20">
                                    <el-slider v-model="editData.value.marginTop"></el-slider>
                                </div>
                            </div>

                            <div class="content-item">
                                <span class="item-label">设置下边距：</span>
                                <div class="number-content ml20">
                                    <el-slider v-model="editData.value.marginBottom"></el-slider>
                                </div>
                            </div>

                            <div class="content-item">
                                <span class="item-label">设置左边距：</span>
                                <div class="number-content ml20">
                                    <el-slider v-model="editData.value.marginLeft"></el-slider>
                                </div>
                            </div>

                            <div class="content-item">
                                <span class="item-label">设置右边距：</span>
                                <div class="number-content ml20">
                                    <el-slider v-model="editData.value.marginRight"></el-slider>
                                </div>
                            </div>

                            <draggable
                                tag="ul" :list="editData.value.list"
                                :group="{name:'slider-list'}"
                                v-bind="{ghostClass: 'ghost',animation: 150,handle:'.drag-block'}"
                            >
                                <li v-for="(item, index) in editData.value.list" :key="index">
                                    <div class="drag-block">
                                        <div class="handle-icon" title="删除这一项">
                                            <i class="fa fa-times" @click="sliderRemove(index)"></i>
                                        </div>
                                    </div>
                                    <div class="content">
                                        <div class="content-item">
                                            <el-form-item label="图片：">
                                                <uploadfiy @uploadfiy="upImage($event,index,item)" :index="index" :item="item"></uploadfiy>
                                            </el-form-item>
                                        </div>
                                        <select-box
                                            @choose-link="chooseLink(index,item.type)"
                                            :index="index"
                                            :type.sync="item.type"
                                            :id.sync="item.url"
                                        ></select-box>
                                    </div>
                                </li>
                            </draggable>
                            <div class="addImg" @click="addSlider">
                                <i class="fa fa-plus"></i>
                                <span>添加</span>
                            </div>
                        </div>
                    </template>

                    <!-- 图片 -->
                    <template v-if="editData.type=='images'">
                        <div>
                            <div class="content-item">
                                <span class="item-label">高度：</span>
                                <div class="number-content ml20">
                                    <el-input :step="500" v-model.number="editData.value.height" :min="0" placeholder="请输入内容"></el-input>
                                    <p class="layout-tip">轮播图高度，不用填写单位，单位：px</p>
                                </div>
                            </div>
                            <div class="content-item">
                                <span class="item-label">边框样式：</span>
                                <div class="number-content ml20">
                                    <el-slider v-model="editData.value.border"></el-slider>
                                </div>
                            </div>
                            <div class="content-item">
                                <span class="item-label">设置上边距：</span>
                                <div class="number-content ml20">
                                    <el-slider v-model="editData.value.marginTop"></el-slider>
                                </div>
                            </div>

                            <div class="content-item">
                                <span class="item-label">设置下边距：</span>
                                <div class="number-content ml20">
                                    <el-slider v-model="editData.value.marginBottom"></el-slider>
                                </div>
                            </div>

                            <div class="content-item">
                                <span class="item-label">设置左边距：</span>
                                <div class="number-content ml20">
                                    <el-slider v-model="editData.value.marginLeft"></el-slider>
                                </div>
                            </div>

                            <div class="content-item">
                                <span class="item-label">设置右边距：</span>
                                <div class="number-content ml20">
                                    <el-slider v-model="editData.value.marginRight"></el-slider>
                                </div>
                            </div>

                            <draggable
                                tag="ul" :list="editData.value.list"
                                :group="{name:'slider-list'}"
                                v-bind="{ghostClass: 'ghost',animation: 150,handle:'.drag-block'}"
                            >
                                <li v-for="(item, index) in editData.value.list" :key="index">
                                    <div class="content">
                                        <div class="content-item">
                                            <el-form-item label="图片：">
                                                <uploadfiy @uploadfiy="upImage($event,index,item)" :index="index" :item="item"></uploadfiy>
                                            </el-form-item>
                                        </div>
                                        <select-box
                                                @choose-link="chooseLink(index,item.type)"
                                                :index="index"
                                                :type.sync="item.type"
                                                :id.sync="item.url"
                                        ></select-box>
                                    </div>
                                </li>
                            </draggable>
                        </div>
                    </template>

                    <!-- 图片分组 -->
                    <template v-if="editData.type=='image-group'">
                        <div>
                            <div class="content-item">
                                <span class="item-label">布局方式:</span>
                                <div class="image-group-block">
                                    <div
                                        class="image-group-item"
                                        v-for="(item,i) in imageGroupStyle"
                                        :key="i"
                                        @click="selectImageGroup(item)"
                                        :class="{active:editData.value.style==item.value}"
                                    >
                                        <div class="image-group-item-image">
                                            <img :src="item.image" alt="">
                                        </div>
                                        <div class="image-group-item-text">
                                            {{item.title}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="content-item">
                                <span class="item-label">图片间距：</span>
                                <div class="number-content ml20">
                                    <el-slider v-model="editData.value.margin"></el-slider>
                                </div>
                            </div>
                            <draggable
                                tag="ul" :list="editData.value.list"
                                :group="{name:'slider-list'}"
                                v-bind="{ghostClass: 'ghost',animation: 150,handle:'.drag-block'}"
                            >
                                <li v-for="(item, index) in editData.value.list" :key="index">
                                    <div class="drag-block">
                                        <div class="handle-icon" title="删除这一项">
                                            <i class="fa fa-times" @click="sliderRemove(index)"></i>
                                        </div>
                                    </div>
                                    <div class="content">
                                        <div class="content-item">
                                            <el-form-item label="图片：">
                                                <uploadfiy @uploadfiy="upImage($event,index,item)" :index="index" :item="item"></uploadfiy>
                                            </el-form-item>
                                        </div>
                                        <select-box
                                                @choose-link="chooseLink(index,item.type)"
                                                :index="index"
                                                :type.sync="item.type"
                                                :id.sync="item.url"
                                        ></select-box>
                                    </div>
                                </li>
                            </draggable>
                            <div class="addImg" @click="addSlider">
                                <i class="fa fa-plus"></i>
                                <span>添加一个图片</span>
                            </div>
                        </div>
                    </template>

                    <!-- 视频 -->
                    <template v-if="editData.type=='video'">
                        <el-form-item label="自动播放">
                            <el-switch v-model="editData.value.autoplay" active-value="true" inactive-value="false"
                                       active-color="#13ce66" inactive-color="#ff4949">
                            </el-switch>
                        </el-form-item>
                        <li v-for="(item, index) in editData.value.list" :key="index">
                            <div class="content">
                                <div class="content-item">
                                    <span class="item-label">上传视频:</span>
                                    <upload-video @uploadfiy="upVideo($event,index,item)" :index="index" :item="item"></upload-video>
                                </div>
                            </div>
                        </li>
                    </template>

                    <!-- 文章 -->
                    <template v-if="editData.type=='article'">
                        <div>
                            <el-form-item label="栏目标题">
                                <el-input type="text" v-model.number="editData.value.title"></el-input>
                            </el-form-item>
                            <el-form-item label="选择文章">
                                <el-input
                                        v-model="editData.value.list[0].id"
                                        placeholder="请选择文章"
                                        readonly="readonly"
                                        @click.native="article_list"
                                ></el-input>
                            </el-form-item>
                        </div>
                    </template>

                    <!-- 内容分类 -->
                    <template v-if="editData.type=='article-group'">
                        <div>
                            <el-form-item label="栏目标题">
                                <el-input type="text" v-model.number="editData.value.title"></el-input>
                            </el-form-item>
                            <div class="layui-form-item">
                                <label class="layui-form-label">文章分类：</label>
                                <div class="layui-input-inline seller-inline-5">
                                    <select v-model="editData.value.article_id" class="custom-select-box">
                                        <option disabled value="">请选择</option>
                                        <template v-for="item in config.articleCategory">
                                            <option :value="item.id" v-html="item.name">{{item.name}}</option>
                                        </template>
                                    </select>
                                </div>

                            </div>
                            <el-form-item label="显示数量">
                                <el-input type="number" v-model.number="editData.value.limit" :min="1"></el-input>
                            </el-form-item>
                        </div>
                    </template>

                    <!-- 搜索框 -->
                    <template v-if="editData.type=='search'">
                        <el-form-item label="提示内容">
                            <el-input type="text" v-model.number="editData.value.keywords"></el-input>
                        </el-form-item>
                        <div class="content-item">
                            <span class="item-label">边框样式：</span>
                            <div class="number-content ml20">
                                <el-slider v-model="editData.value.border"></el-slider>
                            </div>
                        </div>
                        <div class="content-item">
                            <span class="item-label">设置上边距：</span>
                            <div class="number-content ml20">
                                <el-slider v-model="editData.value.marginTop"></el-slider>
                            </div>
                        </div>

                        <div class="content-item">
                            <span class="item-label">设置下边距：</span>
                            <div class="number-content ml20">
                                <el-slider v-model="editData.value.marginBottom"></el-slider>
                            </div>
                        </div>

                        <div class="content-item">
                            <span class="item-label">设置左边距：</span>
                            <div class="number-content ml20">
                                <el-slider v-model="editData.value.marginLeft"></el-slider>
                            </div>
                        </div>

                        <div class="content-item">
                            <span class="item-label">设置右边距：</span>
                            <div class="number-content ml20">
                                <el-slider v-model="editData.value.marginRight"></el-slider>
                            </div>
                        </div>
                    </template>

                    <!-- 公告 -->
                    <template v-if="editData.type=='notice'">
                        <div>
                            <el-form-item label="主标题颜色">
                                <el-color-picker v-model="editData.value.color"></el-color-picker>
                            </el-form-item>
                            <el-form-item label="选择文章">
                                <el-input
                                    v-model="editData.value.list[0].id"
                                    placeholder="请选择文章"
                                    readonly="readonly"
                                    @click.native="article_list"
                                ></el-input>
                            </el-form-item>
                        </div>
                    </template>

                    <!-- 图文导航 -->
                    <template v-if="editData.type=='navbar'">
                        <div>
                            <el-form-item label="每行数量">
                                <el-radio-group v-model="editData.value.limit">
                                    <el-radio :label="3">3个</el-radio>
                                    <el-radio :label="4">4个</el-radio>
                                    <el-radio :label="5">5个</el-radio>
                                </el-radio-group>
                            </el-form-item>
                            <draggable
                                tag="ul" :list="editData.value.list"
                                :group="{name:'slider-list'}"
                                v-bind="{ghostClass: 'ghost',animation: 150,handle:'.drag-block'}"
                            >
                                <li v-for="(item, index) in editData.value.list" :key="index">
                                    <div class="drag-block">
                                        <div class="handle-icon" title="删除这一项">
                                            <i class="fa fa-times" @click="sliderRemove(index)"></i>
                                        </div>
                                    </div>
                                    <div class="content">
                                        <div class="content-item">
                                            <el-form-item label="按钮文字：">
                                                <el-input v-model="item.text"></el-input>
                                            </el-form-item>
                                        </div>
                                        <div class="content-item">
                                            <el-form-item label="图片：">
                                                <uploadfiy @uploadfiy="upImage($event,index,item)" :index="index" :item="item"></uploadfiy>
                                            </el-form-item>
                                        </div>
                                        <select-box
                                                @choose-link="chooseLink(index,item.type)"
                                                :index="index"
                                                :type.sync="item.type"
                                                :id.sync="item.url"
                                        ></select-box>
                                    </div>
                                </li>
                            </draggable>
                            <div class="addImg" @click="addSlider">
                                <i class="fa fa-plus"></i>
                                <span>添加</span>
                            </div>
                        </div>
                    </template>

                    <!-- 文字导航 -->
                    <template v-if="editData.type=='textbar'">
                        <div>
                            <el-form-item label="每行数量">
                                <el-radio-group v-model="editData.value.limit">
                                    <el-radio :label="3">3个</el-radio>
                                    <el-radio :label="4">4个</el-radio>
                                    <el-radio :label="5">5个</el-radio>
                                </el-radio-group>
                            </el-form-item>
                            <draggable
                                tag="ul" :list="editData.value.list"
                                :group="{name:'slider-list'}"
                                v-bind="{ghostClass: 'ghost',animation: 150,handle:'.drag-block'}"
                            >
                                <li v-for="(item, index) in editData.value.list" :key="index">
                                    <div class="drag-block">
                                        <div class="handle-icon" title="删除这一项">
                                            <i class="fa fa-times" @click="sliderRemove(index)"></i>
                                        </div>
                                    </div>
                                    <div class="content">
                                        <div class="content-item">
                                            <el-form-item label="按钮文字：">
                                                <el-input v-model="item.text"></el-input>
                                            </el-form-item>
                                        </div>
                                        <select-box
                                                @choose-link="chooseLink(index,item.type)"
                                                :index="index"
                                                :type.sync="item.type"
                                                :id.sync="item.url"
                                        ></select-box>
                                    </div>
                                </li>
                            </draggable>
                            <div class="addImg" @click="addSlider">
                                <i class="fa fa-plus"></i>
                                <span>添加</span>
                            </div>
                        </div>
                    </template>

                    <!-- 商品列表 -->
                    <template v-if="editData.type=='goods'">
                        <div>
                            <el-form-item label="商品列表名称">
                                <el-input type="text" v-model="editData.value.title"></el-input>
                            </el-form-item>
                            <el-form-item label="显示类型">
                                <el-radio-group v-model="editData.value.display">
                                    <el-radio label="list" :disabled="editData.value.layout==2">列表平铺</el-radio>
                                    <el-radio label="slide" :disabled="editData.value.column==1">横向滚动</el-radio>
                                </el-radio-group>
                            </el-form-item>
                            <el-form-item label="分列数量">
                                <el-radio-group v-model="editData.value.column">
                                    <el-radio :label="1" :disabled="editData.value.display=='slide'||editData.value.layout==2">单列</el-radio>
                                    <el-radio :label="2" :disabled="editData.value.display=='slide'||editData.value.layout==2">两列</el-radio>
                                    <el-radio :label="3">三列</el-radio>
                                </el-radio-group>
                            </el-form-item>
                            <el-form-item label="查看更多">
                                <el-radio-group v-model="editData.value.lookMore">
                                    <el-radio :label="1" :disabled="editData.value.type=='choose'">是</el-radio>
                                    <el-radio :label="0">否</el-radio>
                                </el-radio-group>
                            </el-form-item>
                            <el-form-item label="布局">
                                <el-radio-group v-model="editData.value.layout">
                                    <el-radio :label="1">布局一</el-radio>
                                    <el-radio :label="2" :disabled="editData.value.display=='list'">布局二</el-radio>
                                </el-radio-group>
                            </el-form-item>
                            <el-form-item label="商品来源">
                                <el-radio-group v-model="editData.value.type" @change="updateGoodsLoadType">
                                    <el-radio label="auto">自动获取</el-radio>
                                    <el-radio label="choose">手动选择</el-radio>
                                </el-radio-group>
                            </el-form-item>
                            <div v-show="editData.value.type=='auto'">
                                <el-form-item label="商品分类">
                                    <select
                                        v-model="editData.value.category_id"
                                        class="custom-select-box"
                                    >
                                        <option disabled value="">请选择</option>
                                        <template v-for="item in config.categoryList">
                                            <option :value="item.id" v-html="item.name">{{item.name}}</option>
                                        </template>
                                    </select>
                                </el-form-item>
                                <el-form-item label="品牌分类">
                                    <select
                                        v-model="editData.value.brand_id"
                                        class="custom-select-box"
                                    >
                                        <option disabled value="">请选择</option>
                                        <template v-for="item in config.brandList">
                                            <option :value="item.id" v-html="item.name">{{item.name}}</option>
                                        </template>
                                    </select>
                                </el-form-item>
                                <el-form-item label="显示数量">
                                    <el-input type="text" v-model="editData.value.limit" :min="1"></el-input>
                                </el-form-item>
                            </div>
                            <div v-show="editData.value.type=='choose'">
                                <div class="select_seller_goods_box">
                                    <input type="hidden" name="params[goods_id]" value="">
                                    <ul id="selectGoods" class="sellect_seller_goods_list clearfix">
                                        <draggable tag="ul" :list="editData.value.list" :group="{name:'selectGoodsList'}" v-bind="{ghostClass: 'ghost',animation: 150}">
                                            <li v-for="(goods,key) in editData.value.list" :key="key">
                                                <i class="layui-icon layui-icon-close-fill icon-delete" @click="deleteGoods(key)"></i>
                                                <img :src="goods.photo||'{__SYSTEM_PATH__}/images/a3mall.png'" alt="">
                                                <p>{{goods.title}}</p>
                                            </li>
                                        </draggable>
                                    </ul>
                                    <div class="addImg" @click="selectGoods">
                                        <i class="fa fa-plus"></i>
                                        <span>选择商品</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>

                    <!-- 拼团 -->
                    <template v-if="editData.type=='group'">
                        <div>
                            <el-form-item label="拼团名称">
                                <el-input type="text" v-model="editData.value.title"></el-input>
                            </el-form-item>
                            <el-form-item label="显示数量">
                                <el-input type="text" v-model="editData.value.limit" :min="1"></el-input>
                            </el-form-item>
                            <div class="select_seller_goods_box">
                                <input type="hidden" name="params[goods_id]" value="">
                                <ul id="selectGoods" class="sellect_seller_goods_list clearfix">
                                    <draggable tag="ul" :list="editData.value.list" :group="{name:'selectGoodsList'}" v-bind="{ghostClass: 'ghost',animation: 150}">
                                        <li v-for="(goods,key) in editData.value.list" :key="key">
                                            <i class="layui-icon layui-icon-close-fill icon-delete" @click="deleteGoods(key)"></i>
                                            <img :src="goods.photo||'{__SYSTEM_PATH__}/images/a3mall.png'" alt="">
                                            <p>{{goods.title}}</p>
                                        </li>
                                    </draggable>
                                </ul>
                                <div class="addImg" @click="selectGroupGoods">
                                    <i class="fa fa-plus"></i>
                                    <span>选择商品</span>
                                </div>
                            </div>
                        </div>
                    </template>

                    <!-- 团购 -->
                    <template v-if="editData.type=='regiment'">
                        <div>
                            <el-form-item label="团购名称">
                                <el-input type="text" v-model="editData.value.title"></el-input>
                            </el-form-item>
                            <el-form-item label="显示数量">
                                <el-input type="text" v-model="editData.value.limit" :min="1"></el-input>
                            </el-form-item>
                            <div class="select_seller_goods_box">
                                <input type="hidden" name="params[goods_id]" value="">
                                <ul id="selectGoods" class="sellect_seller_goods_list clearfix">
                                    <draggable tag="ul" :list="editData.value.list" :group="{name:'selectGoodsList'}" v-bind="{ghostClass: 'ghost',animation: 150}">
                                        <li v-for="(goods,key) in editData.value.list" :key="key">
                                            <i class="layui-icon layui-icon-close-fill icon-delete" @click="deleteGoods(key)"></i>
                                            <img :src="goods.photo||'{__SYSTEM_PATH__}/images/a3mall.png'" alt="">
                                            <p>{{goods.title}}</p>
                                        </li>
                                    </draggable>
                                </ul>
                                <div class="addImg" @click="selectRegimentGoods">
                                    <i class="fa fa-plus"></i>
                                    <span>选择商品</span>
                                </div>
                            </div>
                        </div>
                    </template>

                    <!-- 秒杀 -->
                    <template v-if="editData.type=='second'">
                        <div>
                            <el-form-item label="秒杀名称">
                                <el-input type="text" v-model="editData.value.title"></el-input>
                            </el-form-item>
                            <el-form-item label="显示数量">
                                <el-input type="text" v-model="editData.value.limit" :min="1"></el-input>
                            </el-form-item>
                            <div class="select_seller_goods_box">
                                <input type="hidden" name="params[goods_id]" value="">
                                <ul id="selectGoods" class="sellect_seller_goods_list clearfix">
                                    <draggable tag="ul" :list="editData.value.list" :group="{name:'selectGoodsList'}" v-bind="{ghostClass: 'ghost',animation: 150}">
                                        <li v-for="(goods,key) in editData.value.list" :key="key">
                                            <i class="layui-icon layui-icon-close-fill icon-delete" @click="deleteGoods(key)"></i>
                                            <img :src="goods.photo||'{__SYSTEM_PATH__}/images/a3mall.png'" alt="">
                                            <p>{{goods.title}}</p>
                                        </li>
                                    </draggable>
                                </ul>
                                <div class="addImg" @click="selectSecondGoods">
                                    <i class="fa fa-plus"></i>
                                    <span>选择商品</span>
                                </div>
                            </div>
                        </div>
                    </template>

                    <!-- 优惠券 -->
                    <template v-if="editData.type=='bonus'">
                        <el-form-item label="显示数量">
                            <el-input type="text" v-model="editData.value.limit" :min="1"></el-input>
                        </el-form-item>
                    </template>

                    <!-- 头部 -->
                    <template v-if="editData.type=='header'">
                        <el-form-item label="主标题">
                            <el-input type="text" v-model="editData.value.title"></el-input>
                        </el-form-item>
                        <el-form-item label="主标题颜色">
                            <el-color-picker v-model="editData.value.titleColor"></el-color-picker>
                        </el-form-item>
                        <el-form-item label="副标题">
                            <el-input type="text" v-model="editData.value.ctitle"></el-input>
                        </el-form-item>
                        <el-form-item label="副标题颜色">
                            <el-color-picker v-model="editData.value.ctitleColor"></el-color-picker>
                        </el-form-item>
                    </template>

                    <!-- 辅助空白 -->
                    <template v-if="editData.type=='blank'">
                        <el-form-item label="背景颜色">
                            <el-color-picker v-model="editData.value.backgroundColor"></el-color-picker>
                        </el-form-item>
                        <el-form-item label="组件高度">
                            <el-slider v-model="editData.value.height" :min="1" :max="200"></el-slider>
                        </el-form-item>
                    </template>

                    <!-- 文本域 -->
                    <template v-if="editData.type=='textarea'">
                        <div>
                            <textarea id="container"></textarea>
                        </div>
                    </template>

                </el-form>
            </div>
        </div>

        <div v-if="settingEditor && Object.keys(settingEditor).length > 0">
            <div class="layout-editor">
                <div class="editor-title">
                    <span>{{getSettingWgName(settingEditor.type)}}</span>
                </div>
                <el-form ref="form" label-width="100px" label-position="left">

                    <!-- 设置背景 -->
                    <template v-if="settingEditor.type=='body'">
                        <div>
                            <el-form-item label="类型">
                                <el-radio v-model="settingEditor.value.type" label="1">颜色</el-radio>
                                <el-radio v-model="settingEditor.value.type" label="2">图片</el-radio>
                                <el-radio v-model="settingEditor.value.type" label="3">关闭</el-radio>
                            </el-form-item>
                            <el-form-item label="背景颜色" v-show="settingEditor.value.type == '1'">
                                <el-color-picker v-model="settingEditor.value.backgroundColor"></el-color-picker>
                            </el-form-item>
                            <el-form-item label="上传图片" v-show="settingEditor.value.type == '2'">
                                <uploadfiy @uploadfiy="upload($event,0,settingEditor.value)" :index="0" :item="settingEditor.value"></uploadfiy>
                            </el-form-item>
                        </div>
                    </template>

                    <!-- 加载更多 -->
                    <template v-if="settingEditor.type=='more'">
                        <div>
                            <el-form-item label="加载名称">
                                <el-input type="text" v-model="settingEditor.value.title"></el-input>
                            </el-form-item>
                            <el-form-item label="状态">
                                <el-radio-group v-model="settingEditor.value.status">
                                    <el-radio :label="0">开启</el-radio>
                                    <el-radio :label="1">关闭</el-radio>
                                </el-radio-group>
                            </el-form-item>
                            <el-form-item label="分列数量">
                                <el-radio-group v-model="settingEditor.value.column">
<!--                                    <el-radio :label="1">单列</el-radio>-->
                                    <el-radio :label="2">两列</el-radio>
                                </el-radio-group>
                            </el-form-item>
                            <div>
                                <el-form-item label="商品分类">
                                    <select
                                            v-model="settingEditor.value.category_id"
                                            class="custom-select-box"
                                    >
                                        <option disabled value="">请选择</option>
                                        <template v-for="item in config.categoryList">
                                            <option :value="item.id" v-html="item.name">{{item.name}}</option>
                                        </template>
                                    </select>
                                </el-form-item>
                                <el-form-item label="品牌分类">
                                    <select
                                            v-model="settingEditor.value.brand_id"
                                            class="custom-select-box"
                                    >
                                        <option disabled value="">请选择</option>
                                        <template v-for="item in config.brandList">
                                            <option :value="item.id" v-html="item.name">{{item.name}}</option>
                                        </template>
                                    </select>
                                </el-form-item>
                                <el-form-item label="显示数量">
                                    <el-input type="number" v-model.number="settingEditor.value.limit" :min="1"></el-input>
                                </el-form-item>
                            </div>
                        </div>
                    </template>

                </el-form>
            </div>
        </div>
    </div>
</template>

<script type="text/javascript">
    Vue.component('layout-editor',{
        template: '#layout-editor',
        name:'layoutEditor',
        data() {
            return {
                editor: null,
                currentItemIndex: 0,
                editData: {},
                settingEditor: {},
                maxSelectGoods: 10,
                loadGoodsList: [],
                imageGroupStyle:[
                    {
                        "title":'1行2个',
                        "value":2,
                        "image":"{__SYSTEM_PATH__}/images/image-one-column.png"
                    },
                    {
                        "title":'1行3个',
                        "value":3,
                        "image":"{__SYSTEM_PATH__}/images/image-three-column.png"
                    },
                    {
                        "title":'1行4个',
                        "value":4,
                        "image":"{__SYSTEM_PATH__}/images/image-four-column.png"
                    },
                    {
                        "title":'1左3右',
                        "value":0,
                        "image":"{__SYSTEM_PATH__}/images/image-one-left.png"
                    },
                ]
            }
        },
        methods: {
            updateGoodsLoadType: function(value){
                if (value == 'auto') {
                    this.loadGoodsList = this.editData.value.list;
                } else {
                    this.editData.value.lookMore = 0;
                    this.editData.value.list = this.loadGoodsList.length > 0 ? this.loadGoodsList : this.editData.value.list;
                    this.$forceUpdate();
                }
            },
            selectGoods: function (){
                var that = this;
                layui.use(['form', 'table'], function () {
                    $.ajax({
                        type: "get",
                        url: "{:createUrl('common.index/get_goods_data',[],false,true)}",
                        success: function (e) {
                            layui.layer.open({
                                type: 1,
                                content: e,
                                area: ["800px", "600px"],
                                title: "选择商品",
                                btn: ["完成", "取消"],
                                yes: function (index, layero) {
                                    //判断个数是否满足
                                    if (Object.getOwnPropertyNames(ids).length > that.maxSelectGoods) {
                                        layer.msg("最多只能选择" + that.maxSelectGoods + "个");
                                        return false;
                                    }
                                    var arr = []
                                    for (let i in ids) {
                                        arr.push(ids[i]);
                                    }

                                    that.loadGoodsList = arr;
                                    that.$set(that.editData.value, 'list', arr)

                                    layer.close(index);
                                }
                            });
                        }
                    });
                });
            },
            selectGroupGoods: function (){
                var that = this;
                layui.use(['form', 'table'], function () {
                    $.ajax({
                        type: "get",
                        url: "{:createUrl('common.index/get_group',[],false,true)}",
                        success: function (e) {
                            layui.layer.open({
                                type: 1,
                                content: e,
                                area: ["800px", "635px"],
                                title: "选择商品",
                                btn: ["完成", "取消"],
                                yes: function (index, layero) {
                                    if (Object.getOwnPropertyNames(ids).length > that.maxSelectGoods) {
                                        layer.msg("最多只能选择" + that.maxSelectGoods + "个");
                                        return false;
                                    }

                                    var arr = []
                                    for (let i in ids) {
                                        arr.push(ids[i]);
                                    }

                                    that.$set(that.editData.value, 'list', arr)
                                    layer.close(index);
                                }
                            });
                        }
                    });
                });
            },
            selectRegimentGoods: function (){
                var that = this;
                layui.use(['form', 'table'], function () {
                    $.ajax({
                        type: "get",
                        url: "{:createUrl('common.index/get_regiment',[],false,true)}",
                        success: function (e) {
                            layui.layer.open({
                                type: 1,
                                content: e,
                                area: ["800px", "635px"],
                                title: "选择商品",
                                btn: ["完成", "取消"],
                                yes: function (index, layero) {
                                    if (Object.getOwnPropertyNames(ids).length > that.maxSelectGoods) {
                                        layer.msg("最多只能选择" + that.maxSelectGoods + "个");
                                        return false;
                                    }

                                    var arr = []
                                    for (let i in ids) {
                                        arr.push(ids[i]);
                                    }

                                    that.$set(that.editData.value, 'list', arr)
                                    layer.close(index);
                                }
                            });
                        }
                    });
                });
            },
            selectSecondGoods: function (){
                var that = this;
                layui.use(['form', 'table'], function () {
                    $.ajax({
                        type: "get",
                        url: "{:createUrl('common.index/get_second',[],false,true)}",
                        success: function (e) {
                            layui.layer.open({
                                type: 1,
                                content: e,
                                area: ["800px", "635px"],
                                title: "选择商品",
                                btn: ["完成", "取消"],
                                yes: function (index, layero) {
                                    if (Object.getOwnPropertyNames(ids).length > that.maxSelectGoods) {
                                        layer.msg("最多只能选择" + that.maxSelectGoods + "个");
                                        return false;
                                    }

                                    var arr = []
                                    for (let i in ids) {
                                        arr.push(ids[i]);
                                    }

                                    that.$set(that.editData.value, 'list', arr)
                                    layer.close(index);
                                }
                            });
                        }
                    });
                });
            },
            deleteGoods: function (index){
                this.editData.value.list.splice(index, 1);
            },
            selectImageGroup:function(item){
                this.editData.value.style=item.value;
            },
            addSlider: function (){
                this.editData.value.list.push({
                    "thumb_image": '',
                    "type": '',
                    "url": ''
                })
            },
            sliderRemove: function (index){
                this.editData.value.list.splice(index, 1);
            },
            in_array: function(needle, haystack, argStrict) {
                var key = '', strict = !!argStrict;
                if (strict) {
                    for (key in haystack) {
                        if (haystack[key] === needle) {
                            return true;
                        }
                    }
                } else {
                    for (key in haystack) {
                        if (haystack[key] == needle) {
                            return true;
                        }
                    }
                }

                return false;
            },
            upload: function (event, index, item){
                var form = new FormData();
                var arr = event.target.value.split(".");
                var suffix = arr[arr.length-1];
                if(!this.in_array(suffix,["jpg","png","gif","jpeg","bmp"])){
                    layer.msg("您选择的图片中包含不支持的格式");
                    return false;
                }
                if(event.target.value){
                    form.append("module","shop");
                    form.append("method","decorate");
                    form.append("isthumb","0");
                    form.append("file",event.target.files[0]);
                    var that = this;
                    this.uploadfiy(form,"{:createUrl('common.uploadfiy/upload',[],false,true)}",function (res){
                        if(res.code == 0){
                            that.$set(that.settingEditor.value, 'thumb_image',res.data.src);
                        }else{
                            layer.msg(res.msg);
                        }
                    });
                }
            },
            upImage: function (event, index, item) {
                var form = new FormData();
                var arr = event.target.value.split(".");
                var suffix = arr[arr.length-1];
                if(!this.in_array(suffix,["jpg","png","gif","jpeg","bmp"])){
                    layer.msg("您选择的图片中包含不支持的格式");
                    return false;
                }
                if(event.target.value){
                    form.append("module","shop");
                    form.append("method","decorate");
                    form.append("isthumb","0");
                    form.append("file",event.target.files[0]);
                    var that = this;
                    this.uploadfiy(form,"{:createUrl('common.uploadfiy/upload',[],false,true)}",function (res){
                        if(res.code == 0){
                            that.$set(that.editData.value.list[index], 'thumb_image',res.data.src);
                        }else{
                            layer.msg(res.msg);
                        }
                    });
                }
            },
            upVideo: function(event, index, item){
                var form = new FormData();
                var arr = event.target.value.split(".");
                var suffix = arr[arr.length-1];
                if(!this.in_array(suffix,["mp4"])){
                    layer.msg("视频文件只支持mp4文件");
                    return false;
                }
                if(event.target.value){
                    form.append("module","shop");
                    form.append("method","decorate");
                    form.append("file",event.target.files[0]);
                    var that = this;
                    this.uploadfiy(form,"{:createUrl('common.uploadfiy/upload',[],false,true)}",function (res){
                        if(res.code == 0){
                            that.$set(that.editData.value.list[index], 'url',res.data.src);
                        }else{
                            layer.msg(res.msg);
                        }
                    });
                }
            },
            uploadfiy: function(form,url,fn){
                if(window.XMLHttpRequest){
                    var xhr = new XMLHttpRequest();
                }else{
                    var xhr = new ActiveXObject('Microsoft.XMLHTTP');
                }
                xhr.open('POST',url);
                xhr.send(form);
                xhr.onreadystatechange = function() {
                    if (xhr.readyState == 4){
                        var res = JSON.parse(xhr.response);
                        fn(res);
                    }
                };
            },
            chooseLink: function (index, type) {
                this.currentItemIndex = index;
                this.$set(this.editData.value.list[index], 'select', type);
                switch (+type) {
                    case 2:
                        this.goods_list();
                        break;
                    case 3:
                        this.article_list();
                        break;
                    default:
                        break;
                }
            },
            goods_list: function () {
                $.get("{:createUrl('common.index/get_goods',[],false,true)}", function (e) {
                    window.box = layer.open({
                        type: 1,
                        content: e,
                        area: ['95%', '80%'],
                        title: '商品列表'
                    });
                });
            },
            article_list: function () {
                $.get("{:createUrl('common.index/get_article',[],false,true)}", function (e) {
                    window.box = layer.open({
                        type: 1,
                        content: e,
                        area: ['85%', '80%'],
                        title: '文章列表'
                    });
                });
            }
        },
        mounted() {
            var that = this;
            this.bus.$on('changeSelectWidget', function (data) {
                that.settingEditor = {};
                that.editData = data;
            });

            this.bus.$on('changeSettingWidget', function (data) {
                that.editData = {};
                that.settingEditor = data;
            });

            layui.use(['table'], function () {
                var table = layui.table;
                // 文章列表页
                table.on('tool(article-list-box)', function (obj) {
                    var data = obj.data;
                    var layEvent = obj.event;
                    var tr = obj.tr;
                    if (layEvent === 'selectArticle') {
                        if (that.editData.type == 'article') {
                            that.$set(that.editData.value.list, 0, data);
                        } else if(that.editData.type == 'notice'){
                            that.$set(that.editData.value.list, 0, data);
                        } else {
                            that.$set(that.editData.value.list[that.currentItemIndex], 'url', data.id);
                        }
                        layer.close(window.box);
                    }
                });

                //商品列表页
                table.on('tool(goods-list-box)', function (obj) {
                    var data = obj.data;
                    var layEvent = obj.event;
                    var tr = obj.tr;
                    if (layEvent === 'selectGoods') {
                        that.$set(that.editData.value.list[that.currentItemIndex], 'url', data.id);
                        layer.close(window.box);
                    }
                });

            });
        },
        watch: {
            editData(newVal, oldVal) {
                if (newVal.type == 'textarea') {
                    var that = this;
                    this.$nextTick(function () {
                        if (!this.editor) {
                            this.editor = UE.getEditor('container');
                        }
                        this.editor.ready(function () {
                            if(that.editData.value.length > 0){
                                that.editor.setContent(that.editData.value);
                            }else{
                                that.editor.setContent("");
                            }
                            //that.editor.setContent(that.editData.value);
                            that.editor.addListener("contentChange", function () {
                                that.editData.value = that.editor.getContent();
                            }.bind(that));
                        }.bind(this));
                    });
                } else {
                    if (this.editor) {
                        this.editor.destroy();
                        this.editor = null;
                    }
                }
            }
        },
        computed: {
            getSelectWgName: function (type) {
                return function (type) {
                    switch (type) {
                        case 'slider':
                            return '图片轮播';
                        case 'images':
                            return '图片';
                        case 'image-group':
                            return '图片分组';
                        case 'video':
                            return '视频组';
                        case 'article':
                            return '文章内容';
                        case 'article-group':
                            return '文章分类';
                        case 'search':
                            return '搜索框';
                        case 'notice':
                            return '公告组';
                        case 'textbar':
                            return '导航组';
                        case 'tabbar':
                            return '文字导航组';
                        case 'goods':
                            return '商品';
                        case 'group':
                            return '拼团';
                        case 'regiment':
                            return '团购秒杀';
                        case 'second':
                            return '秒杀';
                        case 'bonus':
                            return '优惠券';
                        case 'header':
                            return '头部';
                        case 'blank':
                            return '辅助空白';
                        case 'textarea':
                            return '文本域';
                        default:
                            return '';
                    }
                }
            },
            getSettingWgName: function(type){
                return function (type) {
                    switch (type) {
                        case 'body':
                            return '设置背景';
                        default:
                            return '';
                    }
                }
            }
        }
    });
</script>