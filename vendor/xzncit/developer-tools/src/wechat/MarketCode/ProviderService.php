<?php


namespace xzncit\wechat\MarketCode;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['market_code']) && $app['market_code'] = function ($app) {
            return new MarketCode($app);
        };
    }

}