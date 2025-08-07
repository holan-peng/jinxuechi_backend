<?php


namespace xzncit\wechat\Card\Member;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['card']) && $app['card'] = function ($app) {
            return new Member($app);
        };
    }

}