<?php


namespace xzncit\wechat\Card;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['card']) && $app['card'] = function ($app) {
            return new Card($app);
        };
    }

}