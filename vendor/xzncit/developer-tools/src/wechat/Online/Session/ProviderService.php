<?php


namespace xzncit\wechat\Online\Session;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['kfsession']) && $app['kfsession'] = function ($app) {
            return new Session($app);
        };
    }

}