<?php


namespace xzncit\mini\Soter;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface{

    public function register(Container $app){
        !isset($app['soter']) && $app['soter'] = function ($app) {
            return new Soter($app);
        };
    }

}