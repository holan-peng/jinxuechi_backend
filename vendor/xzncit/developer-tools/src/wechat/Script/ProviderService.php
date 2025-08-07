<?php


namespace xzncit\wechat\Script;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['script']) && $app['script'] = function ($app) {
            return new Script($app);
        };
    }

}