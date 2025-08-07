<?php


namespace xzncit\wechat\Menus;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['menu']) && $app['menu'] = function ($app) {
            return new Menu($app);
        };
    }

}