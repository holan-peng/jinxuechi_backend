<?php


namespace xzncit\wechat\Card\CouponsMiniProgram;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['card_mini']) && $app['card_mini'] = function ($app) {
            return new CouponsMiniProgram($app);
        };
    }

}