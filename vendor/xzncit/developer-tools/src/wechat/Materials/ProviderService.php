<?php


namespace xzncit\wechat\Materials;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['materials']) && $app['materials'] = function ($app) {
            return new Materials($app);
        };
    }

}