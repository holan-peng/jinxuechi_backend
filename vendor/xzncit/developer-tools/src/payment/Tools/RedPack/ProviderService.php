<?php


namespace xzncit\payment\Tools\RedPack;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['redpack']) && $app['redpack'] = function ($app) {
            return new RedPack($app);
        };
    }

}