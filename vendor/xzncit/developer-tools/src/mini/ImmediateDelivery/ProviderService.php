<?php


namespace xzncit\mini\ImmediateDelivery;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface{

    public function register(Container $app){
        !isset($app['immediate_delivery']) && $app['immediate_delivery'] = function ($app) {
            return new ImmediateDelivery($app);
        };
    }

}