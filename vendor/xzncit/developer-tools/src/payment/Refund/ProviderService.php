<?php


namespace xzncit\payment\Refund;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['refund']) && $app['refund'] = function ($app) {
            return new Refund($app);
        };
    }

}