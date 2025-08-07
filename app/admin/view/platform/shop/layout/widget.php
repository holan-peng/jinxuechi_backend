<template id="uploadfiy">
    <div>
        <a href="javascript:;" class="file">选择文件
            <input type="file" @change="upload($event)">
        </a>
        <div class="layui-upload-list">
            <img v-if="item.thumb_image" class="layui-upload-img" :src="item.thumb_image" style="width:auto;max-width:200px;height:90px;">
            <div v-if="!item.thumb_image" class="empty-image-box">
                请上传图片
            </div>
        </div>
    </div>
</template>

<template id="upload-video">
    <div>
        <a href="javascript:;" class="file">选择文件
            <input type="file" @change="upload($event)">
        </a>
        <div class="layui-upload-list">
            <el-input size="mini" placeholder="请输入视频地址" v-model="item.url"></el-input>
            <p style="font-size: 12px;">允许上传视频最大值：<?php echo ini_get('post_max_size'); ?></p>
        </div>
    </div>
</template>

<template id="select-box">
    <div>
        <el-form-item label="链接类型：">
            <el-select
                v-model="selectType"
                placeholder="请选择"
                @change="changeSelect"
            >
                <el-option
                    v-for="(val,key,i) in select"
                    :key="i"
                    :label="val"
                    :value="key"
                >
                </el-option>
            </el-select>
        </el-form-item>
        <el-form-item label="链接指向：">
            <div v-if="selectType==1">
                <el-input
                    style="height: 30px"
                    type="textarea"
                    autosize
                    placeholder="链接以http开头"
                    v-model="url"
                    @change="updateLinkValue"
                ></el-input>
            </div>
            <div v-if="selectType==2">
                <el-input
                    type="text"
                    v-model="id"
                    class="selectLinkVal"
                    :readonly="true"
                    @click.native ="selectLink"
                    placeholder="请选择"
                ></el-input>
            </div>
            <div v-if="selectType==3">
                <el-input
                    type="text"
                    v-model="id"
                    class="selectLinkVal"
                    :readonly="true"
                    @click.native="selectLink"
                    placeholder="请选择"
                ></el-input>
            </div>
            <div v-if="selectType==4">
                <select
                    v-model="id"
                    class="custom-select-box"
                    @change="updateSelect"
                >
                    <option disabled value="">请选择</option>
                    <template v-for="item in config.articleCategory">
                        <option :value="item.id" v-html="item.name">{{item.name}}</option>
                    </template>
                </select>
            </div>
            <div v-if="selectType==5">
                <select
                        v-model="id"
                        class="custom-select-box"
                        @change="updateSelect"
                >
                    <option disabled value="">请选择</option>
                    <template v-for="(v,k) in config.link">
                        <option :value="k" v-html="v">{{v}}</option>
                    </template>
                </select>
            </div>
            <div v-if="selectType==6">
                <select
                        v-model="id"
                        class="custom-select-box"
                        @change="updateSelect"
                >
                    <option disabled value="">请选择</option>
                    <template v-for="(v,k) in config.customPages">
                        <option :value="v.id">{{v.name}}</option>
                    </template>
                </select>
            </div>
        </el-form-item>
    </div>
</template>

<script type="text/javascript">
    Vue.prototype.bus = new Vue();
    Vue.component('uploadfiy',{
        template: '#uploadfiy',
        name:'uploadfiy',
        data: function () {
            return {};
        },
        props: ['index', "item"],
        methods: {
            upload: function (event) {
                this.$emit('uploadfiy',event);
            }
        }
    });

    Vue.component('upload-video',{
        template: '#upload-video',
        name:'upload-video',
        data: function () {
            return {};
        },
        props: ['index', "item"],
        methods: {
            upload: function (event) {
                this.$emit('uploadfiy',event);
            }
        }
    });

    Vue.component('select-box',{
        template: '#select-box',
        name:'selectBox',
        props: ['type', 'id'],
        data: function () {
            return {
                select: config.select, // 菜单类型
                url: this.id || '',
                selectType: this.type ? ''+this.type : Object.keys(config.select)[0] // 默认选中类型
            }
        },
        watch: {
            type(newData, oldData) {
                this.selectType = newData;
                if (newData == 1) {
                    this.url = this.id;
                }
            }
        },
        methods: {
            selectLink: function () {
                this.$emit('choose-link');
            },
            changeSelect: function () {
                this.$emit('update:type', this.selectType);
                this.$emit("update:id", '');
            },
            updateLinkValue: function () {
                this.$emit("update:id", this.url);
            },
            updateSelect: function (){
                this.$emit("update:id",this.id);
            }
        },
        mounted(){
            if(!this.type){
                this.$emit('update:type', Object.keys(config.select)[0]);
            }
        }
    });
</script>