<?php


namespace xzncit\payment\Bill;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['bill']) && $app['bill'] = function ($app) {
            return new Bill($app);
        };
    }

}