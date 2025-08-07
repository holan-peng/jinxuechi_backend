<?php


namespace xzncit\payment\Tools\Allocation;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['allocation']) && $app['allocation'] = function ($app) {
            return new Allocation($app);
        };
    }

}