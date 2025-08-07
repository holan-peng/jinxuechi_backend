<?php


namespace xzncit\mini\Operation;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface{

    public function register(Container $app){
        !isset($app['operation']) && $app['operation'] = function ($app) {
            return new Operation($app);
        };
    }



}