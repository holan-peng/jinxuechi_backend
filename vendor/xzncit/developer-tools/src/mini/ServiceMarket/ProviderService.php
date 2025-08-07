<?php


namespace xzncit\mini\ServiceMarket;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface{

    public function register(Container $app){
        !isset($app['service_market']) && $app['service_market'] = function ($app) {
            return new ServiceMarket($app);
        };
    }

}