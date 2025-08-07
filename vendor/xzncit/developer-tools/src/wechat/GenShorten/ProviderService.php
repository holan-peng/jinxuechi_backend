<?php


namespace xzncit\wechat\GenShorten;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['shorten']) && $app['shorten'] = function ($app) {
            return new GenShorten($app);
        };
    }

}