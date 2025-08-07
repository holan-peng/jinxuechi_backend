<link rel="stylesheet" href="{__SYSTEM_PATH__}/js/element-ui/index.css">
<script type="text/javascript" src="{__SYSTEM_PATH__}/js/ueditor/ueditor.config.js"></script>
<script type="text/javascript" src="{__SYSTEM_PATH__}/js/ueditor/ueditor.all.min.js"></script>
<script src="{__SYSTEM_PATH__}/js/vue/vue.js"></script>
<script src="{__SYSTEM_PATH__}/js/vue/sortable.min.js"></script>
<script src="{__SYSTEM_PATH__}/js/vue/vuedraggable.umd.min.js"></script>
<script src="{__SYSTEM_PATH__}/js/element-ui/index.js"></script>

<div id="app">
    <layout-menu></layout-menu>
</div>
{include file="platform/shop/layout/widget" /}
{include file="platform/shop/layout/main" /}
<script type="text/javascript">
    var app = new Vue({
        el: '#app',
        data: {},
        mounted() {
            var that = this;
            layui.use(['form','laytpl','layer'], function () {
                window.layer = layui.layer;
            });
        }
    })
</script>