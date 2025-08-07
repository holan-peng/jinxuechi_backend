<?php


namespace xzncit\wechat\OAuth;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface{

    public function register(Container $app){
        !isset($app['oauth']) && $app['oauth'] = function ($app) {
            return new OAuth($app);
        };
    }

}