<?php


namespace xzncit\payment\Tools\Coupon;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['coupon']) && $app['coupon'] = function ($app) {
            return new Coupon($app);
        };
    }

}