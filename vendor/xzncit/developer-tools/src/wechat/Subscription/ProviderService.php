<?php


namespace xzncit\wechat\Subscription;

use Pimple\Container;
use Pimple\ServiceProviderInterface;


class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['subscription']) && $app['subscription'] = function ($app) {
            return new Subscription($app);
        };
    }

}