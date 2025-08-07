<?php


namespace xzncit\wechat\Store;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['store']) && $app['store'] = function ($app) {
            return new Store($app);
        };
    }

}