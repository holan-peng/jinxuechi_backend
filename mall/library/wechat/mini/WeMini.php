<?php

namespace mall\library\wechat\mini;

use think\Container;

class WeMini {

    public static function __callStatic($method, $params = []){
        $class = __NAMESPACE__ . '\\module\\' . $method;
        return Container::getInstance()->make($class, $params, true);
    }

}