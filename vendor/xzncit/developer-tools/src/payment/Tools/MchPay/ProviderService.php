<?php


namespace xzncit\payment\Tools\MchPay;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['mch_pay']) && $app['mch_pay'] = function ($app) {
            return new MchPay($app);
        };
    }

}