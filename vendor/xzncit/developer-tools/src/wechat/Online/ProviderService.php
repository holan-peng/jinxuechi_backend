<?php


namespace xzncit\wechat\Online;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['online']) && $app['online'] = function ($app) {
            return new Online($app);
        };
    }

}