<?php


namespace xzncit\wechat\Intelligent;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['intelligent']) && $app['intelligent'] = function ($app) {
            return new Intelligent($app);
        };
    }

}