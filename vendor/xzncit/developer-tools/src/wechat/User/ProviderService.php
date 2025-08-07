<?php


namespace xzncit\wechat\User;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['user']) && $app['user'] = function ($app) {
            return new User($app);
        };
    }

}