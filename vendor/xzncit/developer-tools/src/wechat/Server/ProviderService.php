<?php


namespace xzncit\wechat\Server;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface{

    public function register(Container $app){
        !isset($app['server']) && $app['server'] = function ($app) {
            return new Server($app);
        };
    }

}