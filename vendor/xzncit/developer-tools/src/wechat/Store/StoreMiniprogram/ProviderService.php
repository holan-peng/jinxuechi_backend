<?php


namespace xzncit\wechat\Store\StoreMiniprogram;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['store_mini']) && $app['store_mini'] = function ($app) {
            return new StoreMiniprogram($app);
        };
    }

}